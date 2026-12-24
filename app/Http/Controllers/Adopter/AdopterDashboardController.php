<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Models\SpeciesDefaultNote;
use App\Models\Tree;
use App\Services\BarcodeService;
use App\Services\CarbonCalculatorService;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdopterDashboardController extends Controller
{
    public function __construct(
        protected CarbonCalculatorService $carbonCalculator,
        protected BarcodeService $barcodeService,
        protected CertificateService $certificateService
    ) {}

    /**
     * Display Adopter's personal dashboard with live weekly tree monitoring
     */
    public function dashboard(Request $request): View
    {
        $user = Auth::user();

        // 1. Get all trees strictly linked to this user
        $trees = Tree::with(['species', 'measurements'])
            ->where('user_id', $user->id)
            ->orderBy('tree_code')
            ->get();

        // Fallback: If not linked via user_id, check adopter_name match
        if ($trees->isEmpty()) {
            $trees = Tree::with(['species', 'measurements'])
                ->where('adopter_name', 'LIKE', '%' . $user->name . '%')
                ->orderBy('tree_code')
                ->get();
        }

        // If user is Admin, they can view all trees if they don't have their own adopted tree
        if ($trees->isEmpty() && $user->isAdmin()) {
            $trees = Tree::with(['species', 'measurements'])->orderBy('tree_code')->get();
        }

        // If the user truly has no trees assigned
        if ($trees->isEmpty()) {
            return view('adopter.no-trees', [
                'user' => $user,
            ]);
        }

        // 2. Select active tree (from query parameter or default to first tree)
        $selectedTreeId = $request->query('tree_id');
        $selectedTree = null;
        if ($selectedTreeId) {
            $selectedTree = $trees->firstWhere('id', (int) $selectedTreeId);
        }
        if (!$selectedTree) {
            $selectedTree = $trees->first();
        }

        // 3. Calculate combined totals across all user's trees
        $totalCO2 = $trees->sum(function (Tree $t) {
            $latest = $t->measurements->sortByDesc('week_number')->first();
            $measurement = $latest ? $latest->measurement_cm : $t->species->expectedHeight($t->current_week);
            return $this->carbonCalculator->calculateTotalCO2($t, $measurement);
        });

        $totalLeaves = $trees->sum(function (Tree $t) {
            $latest = $t->measurements->sortByDesc('week_number')->first();
            return $latest ? ($latest->leaf_count ?? 0) : 0;
        });

        // 4. Prepare monthly data for the selected tree
        $species = $selectedTree->species;
        $measurements = $selectedTree->measurements()->where('is_published', true)->get()->keyBy('week_number');
        $defaultNotes = SpeciesDefaultNote::where('species_id', $species->id)->get()->keyBy('week_number');

        $totalMonths = (int) ($selectedTree->total_weeks ?: CarbonCalculatorService::TOTAL_MONTHS);
        $monthlyData = [];

        for ($m = 1; $m <= $totalMonths; $m++) {
            $isUnlocked = ($m <= $selectedTree->current_week);
            $hasReal = $measurements->has($m);
            $real = $measurements->get($m);

            $measurementCm = $hasReal ? $real->measurement_cm : $species->expectedHeight($m);
            $leafCount = $hasReal ? $real->leaf_count : null;
            $note = $hasReal && !empty($real->note)
                ? $real->note
                : ($defaultNotes->get($m)?->note ?? __('app.default_monthly_note'));
            $photoUrl = $hasReal ? $real->photo_url : null;
            $health = $hasReal ? $real->health : 'good';

            $dryBiomass = $this->carbonCalculator->calculateDryBiomass($species, $measurementCm);
            $totalCO2Tree = $this->carbonCalculator->calculateStandingCO2($species, $measurementCm);
            $loggedDate = ($hasReal && $real->logged_at)
                ? $real->logged_at
                : $selectedTree->planted_date->copy()->addMonths(max(0, $m - 1));
            $healthLabel = match ($health) {
                'watch' => __('app.health_watch_short'),
                'poor' => __('app.health_poor_short'),
                default => __('app.health_very_good'),
            };
            $measurementShort = $measurementCm >= 100
                ? '~' . rtrim(rtrim(number_format($measurementCm / 100, 2, '.', ''), '0'), '.') . 'm'
                : rtrim(rtrim(number_format($measurementCm, 1, '.', ''), '0'), '.') . ' cm';

            $monthlyData[$m] = [
                'month' => $m,
                'week' => $m, // alias for backwards compatibility
                'is_unlocked' => $isUnlocked,
                'has_real' => $hasReal,
                'measurement_cm' => $measurementCm,
                'measurement_short' => $measurementShort,
                'leaf_count' => $leafCount,
                'note' => $note,
                'photo_url' => $photoUrl,
                'health' => $health,
                'health_label' => $healthLabel,
                'dry_biomass_kg' => $dryBiomass,
                'total_co2_kg' => $totalCO2Tree,
                'total_co2_formatted' => $this->carbonCalculator->formatCO2($totalCO2Tree),
                'logged_at' => $hasReal && $real->logged_at ? $real->logged_at->translatedFormat('d M Y') : null,
                'logged_at_month' => $loggedDate->translatedFormat('F Y'),
            ];
        }

        $activeMonth = max(1, min($selectedTree->current_week, $totalMonths));
        $activeData = $monthlyData[$activeMonth];

        $certCodesLabel = CertificateService::formatTreeCodesRange(
            $trees->pluck('tree_code')->all(),
            __('app.cert_range_sep')
        );

        return view('adopter.dashboard', [
            'user' => $user,
            'trees' => $trees,
            'selectedTree' => $selectedTree,
            'species' => $species,
            'totalTrees' => $trees->count(),
            'certCodesLabel' => $certCodesLabel,
            'totalCO2Formatted' => $this->carbonCalculator->formatCO2($totalCO2),
            'totalLeaves' => $totalLeaves,
            'totalWeeks' => $totalMonths, // alias
            'totalMonths' => $totalMonths,
            'weeklyData' => $monthlyData, // alias
            'monthlyData' => $monthlyData,
            'activeWeek' => $activeMonth, // alias
            'activeMonth' => $activeMonth,
            'activeData' => $activeData,
        ]);
    }

    /**
     * Display consolidated official Certificate of Adoption for the adopter
     */
    public function certificate(Tree $tree): View
    {
        $user = Auth::user();

        // Ensure user is authorized: admin OR tree owner
        if ($user->role !== 'admin' && $tree->user_id !== $user->id && !str_contains(strtolower($tree->adopter_name), strtolower($user->name))) {
            abort(403, __('app.forbidden_certificate'));
        }

        $adopterTrees = $this->certificateService->resolveAdopterTrees($tree);
        $certificateData = $this->certificateService->buildCertificateData($adopterTrees, $tree);

        return view('certificates.show', $certificateData);
    }

    /**
     * Show Adopter Profile Panel
     */
    public function profile(): View
    {
        $user = Auth::user();
        $trees = Tree::with(['species', 'measurements'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('adopter_name', 'LIKE', '%' . $user->name . '%');
            })
            ->get();

        $totalCO2 = $trees->sum(function (Tree $t) {
            $latest = $t->measurements->sortByDesc('week_number')->first();
            $measurement = $latest ? $latest->measurement_cm : $t->species->expectedHeight($t->current_week);
            return $this->carbonCalculator->calculateTotalCO2($t, $measurement);
        });

        return view('adopter.profile', [
            'user' => $user,
            'totalTrees' => $trees->count(),
            'totalCO2Formatted' => $this->carbonCalculator->formatCO2($totalCO2),
        ]);
    }

    /**
     * Update Adopter Profile (name, contact, city, bio, photo, optional password)
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'remove_photo' => 'nullable|boolean',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'city' => !empty($validated['city']) ? trim($validated['city']) : null,
            'bio' => !empty($validated['bio']) ? trim($validated['bio']) : null,
        ];

        $mediaDisk = config('filesystems.media_disk', 'public');

        if ($request->boolean('remove_photo') && $user->photo_path) {
            Storage::disk($mediaDisk)->delete($user->photo_path);
            $data['photo_path'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($user->photo_path) {
                Storage::disk($mediaDisk)->delete($user->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('adopter-avatars/' . $user->id, $mediaDisk);
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('user.profile')
            ->with('success', __('app.flash_profile_updated'));
    }
}

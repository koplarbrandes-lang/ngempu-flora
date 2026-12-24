<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tree;
use App\Models\User;
use App\Services\CarbonCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminAdopterController extends Controller
{
    public function __construct(
        protected CarbonCalculatorService $carbonCalculator
    ) {}

    /**
     * Display list of all registered adopters
     */
    public function index(): View
    {
        $adopters = User::where('role', 'user')
            ->with(['trees.species', 'trees.measurements'])
            ->withCount('trees')
            ->orderBy('name')
            ->get();

        // Calculate metrics for each adopter
        $adopters->transform(function ($adopter) {
            $adopter->total_co2_kg = $adopter->trees->sum(function (Tree $t) {
                $latest = $t->measurements->sortByDesc('week_number')->first();
                $measurement = $latest ? $latest->measurement_cm : $t->species->expectedHeight($t->current_week);
                return $this->carbonCalculator->calculateTotalCO2($t, $measurement);
            });
            $adopter->total_co2_formatted = $this->carbonCalculator->formatCO2($adopter->total_co2_kg);
            return $adopter;
        });

        return view('admin.adopters.index', [
            'adopters' => $adopters,
        ]);
    }

    /**
     * Show form to create new adopter
     */
    public function create(Request $request): View
    {
        return view('admin.adopters.form', [
            'adopter' => new User(),
            'isEdit' => false,
            'redirectTo' => $request->query('redirect_to'),
        ]);
    }

    /**
     * Store new adopter
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ? trim($validated['phone']) : null,
            'city' => $validated['city'] ? trim($validated['city']) : null,
            'bio' => !empty($validated['bio']) ? trim($validated['bio']) : null,
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        if ($request->hasFile('photo')) {
            $disk = config('filesystems.media_disk', 'public');
            $path = $request->file('photo')->store('adopter-avatars/' . $user->id, $disk);
            $user->update(['photo_path' => $path]);
        }

        $redirectTo = $request->input('redirect_to');
        if ($redirectTo === 'trees_create') {
            return redirect()->route('admin.trees.create', ['user_id' => $user->id])
                ->with('success', __('app.flash_adopter_created_tree', ['name' => $user->name]));
        }

        return redirect()->route('admin.adopters.index')
            ->with('success', __('app.flash_adopter_created', ['name' => $user->name, 'email' => $user->email]));
    }

    /**
     * Show form to edit adopter
     */
    public function edit(User $adopter): View
    {
        abort_if($adopter->role !== 'user', 404);

        return view('admin.adopters.form', [
            'adopter' => $adopter,
            'isEdit' => true,
            'redirectTo' => null,
        ]);
    }

    /**
     * Update adopter info
     */
    public function update(Request $request, User $adopter): RedirectResponse
    {
        abort_if($adopter->role !== 'user', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $adopter->id,
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ? trim($validated['phone']) : null,
            'city' => $validated['city'] ? trim($validated['city']) : null,
            'bio' => !empty($validated['bio']) ? trim($validated['bio']) : null,
        ];

        if ($request->hasFile('photo')) {
            $disk = config('filesystems.media_disk', 'public');
            if ($adopter->photo_path) {
                Storage::disk($disk)->delete($adopter->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('adopter-avatars/' . $adopter->id, $disk);
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $adopter->update($data);

        return redirect()->route('admin.adopters.index')
            ->with('success', __('app.flash_adopter_updated', ['name' => $adopter->name]));
    }

    /**
     * Delete adopter
     */
    public function destroy(User $adopter): RedirectResponse
    {
        abort_if($adopter->role !== 'user', 404);

        $name = $adopter->name;

        // Unlink trees so trees are preserved
        $adopter->trees()->update(['user_id' => null]);
        $adopter->delete();

        return redirect()->route('admin.adopters.index')
            ->with('success', __('app.flash_adopter_deleted', ['name' => $name]));
    }

    /**
     * Bulk Delete Adopters
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->input('ids');

        if (is_string($ids)) {
            $ids = array_filter(explode(',', $ids));
        }

        if (empty($ids) || !is_array($ids)) {
            return redirect()->route('admin.adopters.index')
                ->with('error', __('app.flash_no_adopters_selected'));
        }

        // Only delete users with role 'user' (never delete admin)
        $adopters = User::where('role', 'user')->whereIn('id', $ids)->get();
        $count = $adopters->count();

        foreach ($adopters as $adopter) {
            $adopter->trees()->update(['user_id' => null]);
            $adopter->delete();
        }

        return redirect()->route('admin.adopters.index')
            ->with('success', __('app.flash_bulk_adopters_deleted', ['count' => $count]));
    }
}

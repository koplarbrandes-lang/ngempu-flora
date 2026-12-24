<?php

namespace App\Http\Controllers;

use App\Models\Species;
use App\Models\Tree;
use App\Models\User;
use App\Services\CarbonCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __construct(
        protected CarbonCalculatorService $carbonCalculator
    ) {}

    /**
     * Show the main informative Landing Page
     */
    public function index(): View
    {
        $trees = Tree::with(['species', 'measurements', 'user'])->get();
        $totalTrees = $trees->count();

        // Calculate total cumulative CO2 across all trees
        $totalCO2 = $trees->sum(function (Tree $t) {
            $latest = $t->measurements->sortByDesc('week_number')->first();
            $measurement = $latest ? $latest->measurement_cm : $t->species->expectedHeight($t->current_week);
            return $this->carbonCalculator->calculateTotalCO2($t, $measurement);
        });

        $species = Species::all();
        $sampleTrees = $trees->take(4);
        $adopterProfiles = $this->buildPublicAdopterProfiles($trees);

        return view('landing', [
            'totalTrees' => $totalTrees,
            'totalAdopters' => $adopterProfiles->count(),
            'sampleAdopters' => $adopterProfiles->take(4),
            'totalCO2Formatted' => $this->carbonCalculator->formatCO2($totalCO2),
            'species' => $species,
            'sampleTrees' => $sampleTrees,
        ]);
    }

    /**
     * Show Public Adopter Profiles Directory Page
     */
    public function adopters(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $trees = Tree::with(['species', 'measurements', 'user'])
            ->orderBy('planted_date', 'desc')
            ->get();

        $allProfiles = $this->buildPublicAdopterProfiles($trees);

        $totalCO2All = $trees->sum(function (Tree $t) {
            $latest = $t->measurements->sortByDesc('week_number')->first();
            $measurement = $latest ? $latest->measurement_cm : $t->species->expectedHeight($t->current_week);
            return $this->carbonCalculator->calculateTotalCO2($t, $measurement);
        });

        $profiles = $allProfiles;
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $profiles = $allProfiles->filter(function (object $profile) use ($needle) {
                if (str_contains(mb_strtolower($profile->name), $needle)) {
                    return true;
                }
                if ($profile->city && str_contains(mb_strtolower($profile->city), $needle)) {
                    return true;
                }
                foreach ($profile->trees as $t) {
                    if (
                        str_contains(mb_strtolower($t->tree_code), $needle) ||
                        str_contains(mb_strtolower($t->species->name), $needle)
                    ) {
                        return true;
                    }
                }
                return false;
            })->values();
        }

        return view('adopters-public', [
            'profiles' => $profiles,
            'totalAdopters' => $allProfiles->count(),
            'totalTrees' => $trees->count(),
            'totalCO2Formatted' => $this->carbonCalculator->formatCO2($totalCO2All),
            'search' => $search,
        ]);
    }

    /**
     * Aggregate public adopter profiles across both linked user accounts and manual adopter names.
     */
    protected function buildPublicAdopterProfiles(Collection $trees): Collection
    {
        $groups = [];

        foreach ($trees as $tree) {
            $user = $tree->user;
            if ($user) {
                $groupKey = 'user:' . $user->id;
                $displayName = $user->name;
                $city = $user->city;
                $photoUrl = $user->photo_url;
                $bio = $user->bio;
                $initials = $user->initials;
                $joinedAt = $user->created_at;
            } else {
                $parts = array_map('trim', explode(',', (string) $tree->adopter_name, 2));
                $displayName = $parts[0] ?: 'Adopter';
                $city = $parts[1] ?? null;
                $groupKey = 'name:' . mb_strtolower($displayName);
                $photoUrl = null;
                $bio = null;
                $initials = $this->extractInitials($displayName);
                $joinedAt = $tree->planted_date;
            }

            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = (object) [
                    'name' => $displayName,
                    'city' => $city,
                    'photo_url' => $photoUrl,
                    'bio' => $bio,
                    'initials' => $initials,
                    'joined_at' => $joinedAt,
                    'trees' => collect(),
                    'total_co2_kg' => 0.0,
                    'total_co2_formatted' => '0 g',
                ];
            }

            $groups[$groupKey]->trees->push($tree);

            $latest = $tree->measurements->sortByDesc('week_number')->first();
            $measurement = $latest ? $latest->measurement_cm : $tree->species->expectedHeight($tree->current_week);
            $groups[$groupKey]->total_co2_kg += $this->carbonCalculator->calculateTotalCO2($tree, $measurement);
        }

        return collect($groups)
            ->map(function (object $profile) {
                $profile->total_co2_formatted = $this->carbonCalculator->formatCO2($profile->total_co2_kg);
                return $profile;
            })
            ->sortByDesc(fn (object $p) => $p->trees->count())
            ->values();
    }

    protected function extractInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'NF';
    }
}

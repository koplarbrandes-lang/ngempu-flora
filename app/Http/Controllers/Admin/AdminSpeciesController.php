<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Species;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminSpeciesController extends Controller
{
    /**
     * Display list of all tree species
     */
    public function index(): View
    {
        $speciesList = Species::withCount('trees')->orderBy('id')->get();

        return view('admin.species.index', [
            'speciesList' => $speciesList,
        ]);
    }

    /**
     * Show form to create a new tree species
     */
    public function create(Request $request): View
    {
        $species = new Species([
            'label' => app()->getLocale() === 'en' ? 'Height' : 'Tinggi',
            'start' => 20,
            'gain' => 190,
            'tau' => 12,
            'param_a' => 0.00004,
            'param_b' => 1.9,
            'root_share' => 0.25,
            'has_pruning' => false,
        ]);

        return view('admin.species.form', [
            'species' => $species,
            'isEdit' => false,
            'redirectTo' => $request->query('redirect_to'),
        ]);
    }

    /**
     * Store a newly created tree species
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSpecies($request);
        $validated['key'] = $this->resolveUniqueKey($validated['key'] ?? null, $validated['name']);

        $species = Species::create($validated);

        if ($request->input('redirect_to') === 'trees_create') {
            return redirect()->route('admin.trees.create', ['species_id' => $species->id])
                ->with('success', __('app.flash_species_created_tree', ['name' => $species->name]));
        }

        return redirect()->route('admin.species.index')
            ->with('success', __('app.flash_species_created', ['name' => $species->name]));
    }

    /**
     * Show form to edit an existing tree species
     */
    public function edit(Species $species): View
    {
        return view('admin.species.form', [
            'species' => $species,
            'isEdit' => true,
            'redirectTo' => null,
        ]);
    }

    /**
     * Update an existing tree species
     */
    public function update(Request $request, Species $species): RedirectResponse
    {
        $validated = $this->validateSpecies($request, $species->id);
        $validated['key'] = $this->resolveUniqueKey($validated['key'] ?? null, $validated['name'], $species->id);

        $species->update($validated);

        return redirect()->route('admin.species.index')
            ->with('success', __('app.flash_species_updated', ['name' => $species->name]));
    }

    /**
     * Delete a tree species (blocked if still referenced by existing trees)
     */
    public function destroy(Species $species): RedirectResponse
    {
        $treeCount = $species->trees()->count();
        if ($treeCount > 0) {
            return redirect()->route('admin.species.index')
                ->with('error', __('app.flash_species_in_use', [
                    'name' => $species->name,
                    'count' => $treeCount,
                ]));
        }

        $name = $species->name;
        $species->defaultNotes()->delete();
        $species->delete();

        return redirect()->route('admin.species.index')
            ->with('success', __('app.flash_species_deleted', ['name' => $name]));
    }

    /**
     * Validate and normalize species payload
     */
    protected function validateSpecies(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId
            ? 'nullable|string|max:50|alpha_dash|unique:species,key,' . $ignoreId
            : 'nullable|string|max:50|alpha_dash|unique:species,key';

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'display_name' => 'required|string|max:150',
            'key' => $uniqueRule,
            'label' => 'required|string|max:50',
            'start' => 'required|numeric|min:0',
            'gain' => 'required|numeric|min:0',
            'tau' => 'required|numeric|min:0.1',
            'param_a' => 'required|numeric|min:0',
            'param_b' => 'required|numeric|min:0',
            'root_share' => 'required|numeric|min:0|max:5',
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['display_name'] = trim($validated['display_name']);
        $validated['label'] = trim($validated['label']);
        $validated['has_pruning'] = $request->boolean('has_pruning');

        return $validated;
    }

    /**
     * Resolve or auto-generate a unique slug key for the species
     */
    protected function resolveUniqueKey(?string $inputKey, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim((string) ($inputKey ?: $name)), '_');
        if ($base === '') {
            $base = 'species';
        }

        $candidate = $base;
        $suffix = 2;

        while (
            Species::where('key', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base . '_' . $suffix;
            $suffix++;
        }

        return $candidate;
    }
}

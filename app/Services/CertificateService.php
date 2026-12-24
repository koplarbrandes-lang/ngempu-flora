<?php

namespace App\Services;

use App\Models\Tree;
use Illuminate\Support\Collection;

class CertificateService
{
    public function __construct(
        protected CarbonCalculatorService $carbonCalculator
    ) {}

    public static function extractAdopterBaseName(?string $rawName): string
    {
        $name = trim((string) $rawName);
        if ($name === '') {
            return '';
        }

        $parts = explode(',', $name, 2);
        return trim($parts[0]);
    }

    /**
     * Resolve all trees belonging to the same adopter as the given tree.
     * Ensures 1 adopter receives 1 consolidated certificate covering all their adopted trees.
     */
    public function resolveAdopterTrees(Tree $tree): Collection
    {
        $tree->loadMissing(['species', 'user']);

        if ($tree->user_id) {
            $trees = Tree::with('species')
                ->where('user_id', $tree->user_id)
                ->get();
        } else {
            $baseName = self::extractAdopterBaseName($tree->adopter_name);
            $trees = Tree::with('species')
                ->whereNull('user_id')
                ->where(function ($q) use ($baseName) {
                    $q->where('adopter_name', $baseName)
                      ->orWhere('adopter_name', 'LIKE', $baseName . ',%');
                })
                ->get();
        }

        if (!$trees->contains('id', $tree->id)) {
            $trees->push($tree);
        }

        return $trees
            ->sortBy('tree_code', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * Format an array of tree codes into concise ranges when sequential (e.g. "MR-01 s.d MR-05").
     */
    public static function formatTreeCodesRange(array $codes, string $rangeWord = 's.d'): string
    {
        $sorted = collect($codes)
            ->filter()
            ->unique()
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();

        if (count($sorted) === 0) {
            return '-';
        }
        if (count($sorted) === 1) {
            return $sorted[0];
        }

        $parsed = array_map(function (string $code) {
            if (preg_match('/^([A-Za-z-]+?)(\d+)$/', trim($code), $m)) {
                return [
                    'raw' => trim($code),
                    'prefix' => strtoupper($m[1]),
                    'num' => (int) $m[2],
                    'hasNum' => true,
                ];
            }

            return [
                'raw' => trim($code),
                'prefix' => '',
                'num' => null,
                'hasNum' => false,
            ];
        }, $sorted);

        $segments = [];
        $i = 0;
        $n = count($parsed);

        while ($i < $n) {
            $start = $i;
            $end = $i;

            if ($parsed[$i]['hasNum']) {
                while (
                    $end + 1 < $n
                    && $parsed[$end + 1]['hasNum']
                    && $parsed[$end + 1]['prefix'] === $parsed[$end]['prefix']
                    && $parsed[$end + 1]['num'] === $parsed[$end]['num'] + 1
                ) {
                    $end++;
                }
            }

            if ($end - $start >= 1) {
                $segments[] = $parsed[$start]['raw'] . ' ' . $rangeWord . ' ' . $parsed[$end]['raw'];
            } else {
                $segments[] = $parsed[$start]['raw'];
            }

            $i = $end + 1;
        }

        return implode(', ', $segments);
    }

    /**
     * Build consolidated certificate view data for an adopter's tree collection.
     */
    public function buildCertificateData(Collection $trees, ?Tree $fallbackTree = null): array
    {
        $sorted = $trees->sortBy('tree_code', SORT_NATURAL | SORT_FLAG_CASE)->values();
        $representative = $sorted->last() ?? $fallbackTree;

        $treeCount = $sorted->count();
        $rangeWord = __('app.cert_range_sep');
        $codesLabel = self::formatTreeCodesRange($sorted->pluck('tree_code')->all(), $rangeWord);

        $adopterName = $representative->user?->name
            ?: self::extractAdopterBaseName($representative->adopter_name);

        $speciesCollection = $sorted
            ->map(fn (Tree $t) => $t->species)
            ->filter()
            ->unique('id')
            ->values();

        if ($speciesCollection->isEmpty() && $representative->species) {
            $speciesCollection = collect([$representative->species]);
        }

        $speciesNamesUpper = strtoupper($speciesCollection->pluck('name')->implode(' & '));
        $speciesScientificText = $speciesCollection->pluck('display_name')->implode(' & ');
        $speciesBodyHtml = $speciesCollection->map(function ($sp) {
            return '<em>' . e($sp->name) . '</em> (<em>' . e($sp->display_name) . '</em>)';
        })->implode(' &amp; ');

        $plantedDates = $sorted->pluck('planted_date')->filter()->sort()->values();
        $primaryPlantedDate = $plantedDates->first() ?? $representative->planted_date;
        $plantedDateShort = strtoupper($primaryPlantedDate->translatedFormat('d M Y'));
        $plantedDateFull = $primaryPlantedDate->translatedFormat('d F Y');

        $monitoringMonths = (int) ($sorted->max('total_weeks') ?: 12);

        $totalCO2 = $sorted->sum(function (Tree $t) {
            $latest = $t->measurements->sortByDesc('week_number')->first();
            $measurement = $latest ? $latest->measurement_cm : $t->species->expectedHeight($t->current_week);
            return $this->carbonCalculator->calculateTotalCO2($t, $measurement);
        });

        return [
            'tree' => $representative,
            'trees' => $sorted,
            'species' => $speciesCollection->first(),
            'speciesCollection' => $speciesCollection,
            'treeCount' => $treeCount,
            'codesLabel' => $codesLabel,
            'isSeries' => $treeCount > 1 && str_contains($codesLabel, " {$rangeWord} "),
            'certificateNumber' => $representative->certificate_number,
            'adopterName' => $adopterName,
            'speciesNamesUpper' => $speciesNamesUpper,
            'speciesScientificText' => $speciesScientificText,
            'speciesBodyHtml' => $speciesBodyHtml,
            'plantedDateShort' => $plantedDateShort,
            'plantedDateFull' => $plantedDateFull,
            'monitoringMonths' => $monitoringMonths,
            'totalCO2Formatted' => $this->carbonCalculator->formatCO2($totalCO2),
            'verificationUrl' => route('certificate.verify', ['codeAndToken' => $representative->full_code_token]),
        ];
    }

    /**
     * Group a collection of trees into 1 consolidated certificate entry per adopter.
     */
    public function groupTreesByAdopter(Collection $trees): Collection
    {
        return $trees
            ->groupBy(function (Tree $tree) {
                if ($tree->user_id) {
                    return 'user:' . $tree->user_id;
                }
                return 'name:' . mb_strtolower(self::extractAdopterBaseName($tree->adopter_name));
            })
            ->map(function (Collection $group) {
                $data = $this->buildCertificateData($group);
                $data['adopter_display'] = $group->first()->adopter_name;
                $data['current_week_max'] = (int) $group->max('current_week');
                return (object) $data;
            })
            ->values();
    }
}

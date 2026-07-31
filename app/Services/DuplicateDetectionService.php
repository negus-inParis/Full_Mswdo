<?php

namespace App\Services;

use App\Models\EnrollmentDraft;
use App\Models\Faced;
use App\Models\FacedMember;
use App\Models\ProgramBeneficiary;
use App\Models\Program;

class DuplicateDetectionService
{
    // =========================================================================
    // CONSTANTS
    // =========================================================================

    const CONFIDENCE_HIGH   = 'high';
    const CONFIDENCE_MEDIUM = 'medium';
    const CONFIDENCE_LOW    = 'low';

    // =========================================================================
    // PUBLIC API
    // =========================================================================

    /**
     * Validate a draft for duplicates and conflicts.
     *
     * Only called at the preview/confirmation step (never during browsing).
     *
     * @return array [ 'warnings' => [...], 'has_blockers' => bool ]
     */
    public function validateDraft(EnrollmentDraft $draft): array
    {
        $warnings = [];
        $program = Program::findOrFail($draft->program_id);
        $isHousehold = $draft->eligibility_type === Program::MODE_HOUSEHOLD;

        // 1. Check for already-enrolled records
        $enrolledWarnings = $this->checkAlreadyEnrolled($draft);
        $warnings = array_merge($warnings, $enrolledWarnings);

        // 2. Check for fuzzy name duplicates within the draft scope
        $fuzzyWarnings = $this->checkFuzzyDuplicates($draft, $isHousehold);
        $warnings = array_merge($warnings, $fuzzyWarnings);

        // 3. Check for internal draft conflicts (if manual selections exist)
        $conflictWarnings = $this->checkInternalConflicts($draft);
        $warnings = array_merge($warnings, $conflictWarnings);

        $hasBlockers = collect($warnings)->contains(fn($w) => $w['confidence'] === self::CONFIDENCE_HIGH);

        return [
            'warnings'     => $warnings,
            'has_blockers' => $hasBlockers,
            'total_checks' => count($warnings),
        ];
    }

    // =========================================================================
    // CHECK: ALREADY ENROLLED
    // =========================================================================

    /**
     * Detect records that are already enrolled in this program.
     */
    private function checkAlreadyEnrolled(EnrollmentDraft $draft): array
    {
        $warnings = [];
        $programId = $draft->program_id;

        // Get the set of family_ids the strategy will target
        $strategyService = app(EnrollmentStrategyService::class);
        $query = $strategyService->buildSelectionQuery($draft);
        $targetFamilyIds = $query->pluck('family_id')->toArray();

        if (empty($targetFamilyIds)) {
            return [];
        }

        // Find which are already enrolled
        $alreadyEnrolled = ProgramBeneficiary::where('program_id', $programId)
            ->whereIn('family_id', $targetFamilyIds)
            ->with('family:family_id,last_name,first_name,middle_name,barangay')
            ->get();

        foreach ($alreadyEnrolled as $pb) {
            $name = $pb->family ? $pb->family->full_name : "Family #{$pb->family_id}";
            $warnings[] = [
                'type'       => 'already_enrolled',
                'confidence' => self::CONFIDENCE_HIGH,
                'message'    => "\"{$name}\" is already enrolled in this program.",
                'family_id'  => $pb->family_id,
                'member_id'  => $pb->member_id,
                'details'    => [
                    'enrolled_at'  => $pb->created_at?->toDateTimeString(),
                    'claim_status' => $pb->claim_status,
                ],
            ];
        }

        return $warnings;
    }

    // =========================================================================
    // CHECK: FUZZY NAME DUPLICATES
    // =========================================================================

    /**
     * Detect possible name duplicates within the enrollment scope.
     *
     * Uses normalized name comparison to detect:
     *   - Reversed first/last names
     *   - Missing middle names
     *   - Near-exact matches
     */
    private function checkFuzzyDuplicates(EnrollmentDraft $draft, bool $isHousehold): array
    {
        $warnings = [];

        $strategyService = app(EnrollmentStrategyService::class);
        $query = $strategyService->buildSelectionQuery($draft);

        // Limit the scope to avoid performance issues on very large registries
        $records = $query->select(['family_id', 'last_name', 'first_name', 'middle_name', 'barangay'])
            ->limit(5000)
            ->get();

        if ($records->count() < 2) {
            return [];
        }

        // Build normalized name index
        $nameIndex = [];
        foreach ($records as $record) {
            $normalized = $this->normalizeName($record->last_name, $record->first_name, $record->middle_name);
            $nameIndex[] = [
                'family_id'  => $record->family_id,
                'full_name'  => trim("{$record->last_name}, {$record->first_name}" . ($record->middle_name ? " {$record->middle_name}" : '')),
                'normalized' => $normalized,
                'tokens'     => $this->tokenizeName($record->last_name, $record->first_name, $record->middle_name),
                'barangay'   => $record->barangay,
            ];
        }

        // Compare pairs (capped at reasonable limit)
        $count = count($nameIndex);
        $maxComparisons = min($count, 2000); // Cap to prevent O(n²) explosion

        for ($i = 0; $i < $maxComparisons; $i++) {
            for ($j = $i + 1; $j < $maxComparisons; $j++) {
                $a = $nameIndex[$i];
                $b = $nameIndex[$j];

                // Skip if same record
                if ($a['family_id'] === $b['family_id']) continue;

                // Check exact normalized match
                if ($a['normalized'] === $b['normalized']) {
                    $warnings[] = [
                        'type'       => 'exact_duplicate',
                        'confidence' => self::CONFIDENCE_HIGH,
                        'message'    => "Possible exact duplicate: \"{$a['full_name']}\" and \"{$b['full_name']}\"",
                        'family_id'  => $a['family_id'],
                        'details'    => [
                            'record_a' => $a['full_name'],
                            'record_b' => $b['full_name'],
                            'family_id_a' => $a['family_id'],
                            'family_id_b' => $b['family_id'],
                        ],
                    ];
                    continue;
                }

                // Check token-based similarity (catches reversed names)
                $similarity = $this->calculateTokenSimilarity($a['tokens'], $b['tokens']);

                if ($similarity >= 0.85) {
                    $warnings[] = [
                        'type'       => 'possible_duplicate',
                        'confidence' => $similarity >= 0.95 ? self::CONFIDENCE_HIGH : self::CONFIDENCE_MEDIUM,
                        'message'    => "Possible duplicate ({$this->formatPercent($similarity)} similarity): \"{$a['full_name']}\" and \"{$b['full_name']}\"",
                        'family_id'  => $a['family_id'],
                        'details'    => [
                            'record_a'   => $a['full_name'],
                            'record_b'   => $b['full_name'],
                            'family_id_a' => $a['family_id'],
                            'family_id_b' => $b['family_id'],
                            'similarity' => round($similarity, 3),
                        ],
                    ];
                }
            }
        }

        return $warnings;
    }

    // =========================================================================
    // CHECK: INTERNAL CONFLICTS
    // =========================================================================

    /**
     * Check for household conflicts within the draft.
     */
    private function checkInternalConflicts(EnrollmentDraft $draft): array
    {
        $warnings = [];
        $exemptions = $draft->exemption_data ?? [];

        // Check if any exempted family_ids don't exist
        foreach ($exemptions as $ex) {
            $familyExists = Faced::where('family_id', $ex['family_id'])->active()->exists();
            if (!$familyExists) {
                $warnings[] = [
                    'type'       => 'invalid_exemption',
                    'confidence' => self::CONFIDENCE_HIGH,
                    'message'    => "Exempted record Family #{$ex['family_id']} no longer exists in the registry.",
                    'family_id'  => $ex['family_id'],
                    'details'    => ['exemption' => $ex],
                ];
            }
        }

        return $warnings;
    }

    // =========================================================================
    // NAME NORMALIZATION & COMPARISON UTILITIES
    // =========================================================================

    /**
     * Normalize a name for comparison: lowercase, strip diacritics, collapse spaces.
     */
    public function normalizeName(?string $last, ?string $first, ?string $middle = null): string
    {
        $parts = array_filter([
            $this->cleanString($last),
            $this->cleanString($first),
            $this->cleanString($middle),
        ]);

        sort($parts); // Sort so order doesn't matter
        return implode(' ', $parts);
    }

    /**
     * Tokenize name parts for similarity comparison.
     */
    private function tokenizeName(?string $last, ?string $first, ?string $middle = null): array
    {
        $all = $this->cleanString($last) . ' ' . $this->cleanString($first);
        if ($middle) {
            $all .= ' ' . $this->cleanString($middle);
        }

        $tokens = preg_split('/\s+/', trim($all));
        sort($tokens);

        return array_values(array_filter($tokens, fn($t) => strlen($t) > 1));
    }

    /**
     * Calculate token-based similarity between two name token arrays.
     */
    private function calculateTokenSimilarity(array $tokensA, array $tokensB): float
    {
        if (empty($tokensA) || empty($tokensB)) return 0;

        $intersection = count(array_intersect($tokensA, $tokensB));
        $union = count(array_unique(array_merge($tokensA, $tokensB)));

        return $union > 0 ? $intersection / $union : 0;
    }

    /**
     * Clean a string for comparison.
     */
    private function cleanString(?string $value): string
    {
        if ($value === null) return '';

        $value = mb_strtolower(trim($value));
        // Remove accents/diacritics
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
        // Collapse multiple spaces
        $value = preg_replace('/\s+/', ' ', $value);
        // Remove non-alphanumeric (except spaces)
        $value = preg_replace('/[^a-z0-9\s]/', '', $value);

        return trim($value);
    }

    /**
     * Format a float as a percentage string.
     */
    private function formatPercent(float $value): string
    {
        return round($value * 100) . '%';
    }
}

<?php

namespace App\Services;

use App\Models\Faced;
use App\Models\FacedMember;
use Illuminate\Pagination\LengthAwarePaginator;

class BeneficiarySearchService
{
    /**
     * Search the FACED registry for potential beneficiaries.
     *
     * Supports searching by: full name, family_id, barangay, contact,
     * ID number, and other indexed fields.
     *
     * @param  string      $query       Search term
     * @param  string      $mode        'household' or 'individual'
     * @param  int|null    $excludeProgramId  Exclude families already enrolled in this program
     * @param  int         $perPage
     * @return LengthAwarePaginator
     */
    public function search(
        string $query,
        string $mode = 'household',
        ?int $excludeProgramId = null,
        int $perPage = 20
    ): LengthAwarePaginator {
        $q = Faced::active()
            ->select([
                'family_id', 'last_name', 'first_name', 'middle_name', 'suffix',
                'barangay', 'purok', 'address', 'contact_primary',
                'sex', 'birthdate', 'age', 'civil_status',
                'is_4ps_beneficiary', 'is_ip',
            ]);

        // Eager load members count (always useful for display)
        $q->withCount('members');

        // If excluding already-enrolled families for a specific program
        if ($excludeProgramId) {
            $q->whereDoesntHave('programBeneficiaries', function ($sub) use ($excludeProgramId) {
                $sub->where('program_id', $excludeProgramId);
            });
        }

        // Apply search across multiple fields
        $searchTerm = trim($query);
        if ($searchTerm !== '') {
            $q->where(function ($sub) use ($searchTerm) {
                // Name search (handles "last first" and "first last" patterns)
                $sub->where('last_name', 'like', "%{$searchTerm}%")
                    ->orWhere('first_name', 'like', "%{$searchTerm}%")
                    ->orWhere('middle_name', 'like', "%{$searchTerm}%")
                    ->orWhereRaw("CONCAT(last_name, ', ', first_name) LIKE ?", ["%{$searchTerm}%"])
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$searchTerm}%"]);

                // Exact match on family_id (numeric)
                if (is_numeric($searchTerm)) {
                    $sub->orWhere('family_id', $searchTerm);
                }

                // Location search
                $sub->orWhere('barangay', 'like', "%{$searchTerm}%")
                    ->orWhere('purok', 'like', "%{$searchTerm}%")
                    ->orWhere('address', 'like', "%{$searchTerm}%");

                // ID / contact search
                $sub->orWhere('contact_primary', 'like', "%{$searchTerm}%")
                    ->orWhere('id_number', 'like', "%{$searchTerm}%")
                    ->orWhere('philhealth_no', 'like', "%{$searchTerm}%")
                    ->orWhere('fourps_no', 'like', "%{$searchTerm}%");
            });
        }

        return $q->orderBy('last_name')
                  ->orderBy('first_name')
                  ->paginate($perPage)
                  ->withQueryString();
    }

    /**
     * Search individual household members (for individual-mode programs).
     *
     * @param  string   $query
     * @param  int|null $familyId  Optionally filter to a specific family
     * @param  int      $perPage
     * @return LengthAwarePaginator
     */
    public function searchMembers(
        string $query,
        ?int $familyId = null,
        int $perPage = 20
    ): LengthAwarePaginator {
        $q = FacedMember::select([
            'member_id', 'family_id', 'last_name', 'first_name', 'middle_name',
            'suffix', 'relationship', 'birthdate', 'age', 'sex',
        ]);

        // Eager load the parent family (for barangay/location display)
        $q->with('family:family_id,last_name,first_name,barangay,purok');

        if ($familyId) {
            $q->where('family_id', $familyId);
        }

        $searchTerm = trim($query);
        if ($searchTerm !== '') {
            $q->where(function ($sub) use ($searchTerm) {
                $sub->where('last_name', 'like', "%{$searchTerm}%")
                    ->orWhere('first_name', 'like', "%{$searchTerm}%")
                    ->orWhere('middle_name', 'like', "%{$searchTerm}%")
                    ->orWhereRaw("CONCAT(last_name, ', ', first_name) LIKE ?", ["%{$searchTerm}%"]);

                if (is_numeric($searchTerm)) {
                    $sub->orWhere('member_id', $searchTerm)
                        ->orWhere('family_id', $searchTerm);
                }
            });
        }

        return $q->orderBy('last_name')
                  ->orderBy('first_name')
                  ->paginate($perPage)
                  ->withQueryString();
    }

    /**
     * Advanced workspace search for the Beneficiary Selection Workspace.
     *
     * Features:
     *   - Barangay filter
     *   - Enrolled-status tagging (marks records already in this program)
     *   - Configurable sorting
     *   - Optimized column selection
     */
    public function workspaceSearch(
        string $query,
        string $mode,
        int $programId,
        ?string $barangay = null,
        int $perPage = 25,
        int $page = 1,
        string $sortBy = 'last_name',
        string $sortDir = 'asc',
    ): LengthAwarePaginator {
        $allowedSorts = ['last_name', 'first_name', 'barangay', 'age', 'family_id'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'last_name';
        }
        $sortDir = strtolower($sortDir) === 'desc' ? 'desc' : 'asc';

        $q = Faced::active()
            ->select([
                'family_id', 'last_name', 'first_name', 'middle_name', 'suffix',
                'barangay', 'purok', 'contact_primary',
                'sex', 'birthdate', 'age', 'civil_status',
                'is_4ps_beneficiary', 'is_ip',
                'occupation', 'monthly_income',
            ]);

        // Eager load member count
        $q->withCount('members');

        // Tag whether the family is already enrolled in THIS program
        $q->withCount(['programBeneficiaries as enrolled_in_program' => function ($sub) use ($programId) {
            $sub->where('program_id', $programId);
        }]);

        // Barangay filter
        if ($barangay && $barangay !== '') {
            $q->where('barangay', $barangay);
        }

        // Text search
        $searchTerm = trim($query);
        if ($searchTerm !== '') {
            $q->where(function ($sub) use ($searchTerm) {
                $sub->where('last_name', 'like', "%{$searchTerm}%")
                    ->orWhere('first_name', 'like', "%{$searchTerm}%")
                    ->orWhere('middle_name', 'like', "%{$searchTerm}%")
                    ->orWhereRaw("CONCAT(last_name, ', ', first_name) LIKE ?", ["%{$searchTerm}%"])
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$searchTerm}%"]);

                if (is_numeric($searchTerm)) {
                    $sub->orWhere('family_id', $searchTerm);
                }

                $sub->orWhere('barangay', 'like', "%{$searchTerm}%")
                    ->orWhere('purok', 'like', "%{$searchTerm}%")
                    ->orWhere('contact_primary', 'like', "%{$searchTerm}%")
                    ->orWhere('id_number', 'like', "%{$searchTerm}%");
            });
        }

        return $q->orderBy($sortBy, $sortDir)
                  ->paginate($perPage, ['*'], 'page', $page)
                  ->withQueryString();
    }
}

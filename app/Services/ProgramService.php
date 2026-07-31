<?php

namespace App\Services;

use App\Models\Program;
use App\Models\ProgramActivityLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProgramService
{
    // =========================================================================
    // CRUD OPERATIONS
    // =========================================================================

    /**
     * Create a new program from validated data.
     *
     * @param  array $data  Validated input from StoreProgramRequest
     * @return Program
     */
    public function create(array $data): Program
    {
        // Handle file uploads
        $data = $this->handleUploads($data);

        // Set the creator
        $data['created_by'] = auth()->id();

        $program = Program::create($data);

        // Log the creation
        ProgramActivityLog::record(
            $program->id,
            ProgramActivityLog::ACTION_CREATED,
            "Program \"{$program->name}\" created."
        );

        return $program;
    }

    /**
     * Update an existing program with validated data.
     *
     * @param  Program $program
     * @param  array   $data     Validated input from UpdateProgramRequest
     * @return Program
     */
    public function update(Program $program, array $data): Program
    {
        // Track status change for logging
        $oldStatus = $program->status;

        // Handle file uploads (replace old files if new ones provided)
        $data = $this->handleUploads($data, $program);

        $program->update($data);

        // Log status change specifically
        if (isset($data['status']) && $data['status'] !== $oldStatus) {
            ProgramActivityLog::record(
                $program->id,
                ProgramActivityLog::ACTION_STATUS_CHANGED,
                "Status changed from \"{$oldStatus}\" to \"{$data['status']}\"."
            );
        } else {
            ProgramActivityLog::record(
                $program->id,
                ProgramActivityLog::ACTION_UPDATED,
                "Program details updated."
            );
        }

        return $program;
    }

    /**
     * Delete a program (and cascade-delete beneficiaries + logs via FK).
     *
     * @param  Program $program
     * @return void
     */
    public function delete(Program $program): void
    {
        // Clean up uploaded files
        if ($program->banner_path) {
            Storage::disk('public')->delete($program->banner_path);
        }
        if ($program->cover_path) {
            Storage::disk('public')->delete($program->cover_path);
        }

        $program->delete();
    }

    // =========================================================================
    // FILE UPLOAD HANDLING
    // =========================================================================

    /**
     * Process banner and cover file uploads.
     * Replaces old files when updating.
     *
     * @param  array        $data
     * @param  Program|null $existing  The existing program (for updates)
     * @return array                   Data with file paths replaced
     */
    private function handleUploads(array $data, ?Program $existing = null): array
    {
        // Banner image
        if (isset($data['banner']) && $data['banner'] instanceof UploadedFile) {
            if ($existing && $existing->banner_path) {
                Storage::disk('public')->delete($existing->banner_path);
            }
            $data['banner_path'] = $data['banner']->store('programs/banners', 'public');
            unset($data['banner']);
        }

        // Cover photo
        if (isset($data['cover']) && $data['cover'] instanceof UploadedFile) {
            if ($existing && $existing->cover_path) {
                Storage::disk('public')->delete($existing->cover_path);
            }
            $data['cover_path'] = $data['cover']->store('programs/covers', 'public');
            unset($data['cover']);
        }

        // Decode JSON fields that arrive as strings from the form
        foreach (['banner_position', 'cover_position', 'theme_colors'] as $jsonField) {
            if (isset($data[$jsonField]) && is_string($data[$jsonField])) {
                $decoded = json_decode($data[$jsonField], true);
                $data[$jsonField] = $decoded ?: null;
            }
        }

        // Strip commas from budget (formatted input: "150,000.00" → 150000.00)
        if (isset($data['budget']) && is_string($data['budget'])) {
            $data['budget'] = str_replace(',', '', $data['budget']);
        }

        return $data;
    }

    // =========================================================================
    // QUERY HELPERS
    // =========================================================================

    /**
     * Get a paginated list of programs with beneficiary counts.
     *
     * @param  array $filters  Optional filters: status, program_type, search
     * @param  int   $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 12)
    {
        $query = Program::withCount('beneficiaries')
            ->latest();

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by type
        if (!empty($filters['program_type'])) {
            $query->where('program_type', $filters['program_type']);
        }

        // Search by name
        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get all distinct program types currently in use (for filter dropdowns).
     *
     * @return \Illuminate\Support\Collection
     */
    public function getDistinctTypes(): \Illuminate\Support\Collection
    {
        return Program::whereNotNull('program_type')
            ->distinct()
            ->pluck('program_type')
            ->sort()
            ->values();
    }
}

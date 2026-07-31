<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Services\ProgramService;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    private ProgramService $programService;

    public function __construct(ProgramService $programService)
    {
        $this->programService = $programService;
    }

    // =========================================================================
    // LIST / DASHBOARD
    // =========================================================================

    /**
     * Programs dashboard — hero banner + program cards grid.
     */
    public function index(Request $request)
    {
        $programs = $this->programService->list([
            'status'       => $request->query('status'),
            'program_type' => $request->query('type'),
            'search'       => $request->query('search'),
        ]);

        $distinctTypes = $this->programService->getDistinctTypes();

        // Stats for the dashboard header
        $stats = [
            'total'  => Program::count(),
            'active' => Program::where('status', Program::STATUS_ACTIVE)->count(),
            'draft'  => Program::where('status', Program::STATUS_DRAFT)->count(),
            'closed' => Program::where('status', Program::STATUS_CLOSED)->count(),
        ];

        return view('programs.index', compact('programs', 'distinctTypes', 'stats'));
    }

    // =========================================================================
    // CREATE
    // =========================================================================

    /**
     * Show the program creation form.
     * Admin only (enforced by StoreProgramRequest::authorize).
     */
    public function create()
    {
        // Block non-admins at the view level too
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can create programs.');
        }

        return view('programs.create');
    }

    /**
     * Store a new program.
     */
    public function store(StoreProgramRequest $request)
    {
        $program = $this->programService->create($request->validated());

        return redirect()
            ->route('programs.show', $program)
            ->with('success', "Program \"{$program->name}\" created successfully.");
    }

    // =========================================================================
    // SHOW (DETAIL PAGE)
    // =========================================================================

    /**
     * Program detail page with tabs: Overview, Beneficiaries, Activity Log.
     */
    public function show(Program $program)
    {
        $program->loadCount('beneficiaries');

        // Claim statistics for the overview tab
        $claimStats = $program->beneficiaries()
            ->selectRaw('claim_status, COUNT(*) as count')
            ->groupBy('claim_status')
            ->pluck('count', 'claim_status')
            ->toArray();

        // Recent activity (latest 20)
        $recentActivity = $program->activityLogs()
            ->with('user:id,name')
            ->limit(20)
            ->get();

        return view('programs.show', compact('program', 'claimStats', 'recentActivity'));
    }

    // =========================================================================
    // EDIT / UPDATE
    // =========================================================================

    /**
     * Show the program edit form.
     */
    public function edit(Program $program)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can edit programs.');
        }

        return view('programs.edit', compact('program'));
    }

    /**
     * Update a program.
     */
    public function update(UpdateProgramRequest $request, Program $program)
    {
        $this->programService->update($program, $request->validated());

        return redirect()
            ->route('programs.show', $program)
            ->with('success', "Program \"{$program->name}\" updated successfully.");
    }

    // =========================================================================
    // DELETE
    // =========================================================================

    /**
     * Delete a program.
     */
    public function destroy(Program $program)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete programs.');
        }

        $name = $program->name;
        $this->programService->delete($program);

        return redirect()
            ->route('programs.index')
            ->with('success', "Program \"{$name}\" deleted successfully.");
    }
}

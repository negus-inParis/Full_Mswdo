<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * UserController
 *
 * Handles all user management operations:
 *   - Listing users with stats and activity summaries
 *   - Creating new users
 *   - Updating existing users (name, email, role, status, password)
 *   - Deactivating and reactivating users (soft-deactivation via is_active flag)
 *   - Returning per-user activity log data as JSON (for the modal)
 *
 * Access to this controller is restricted to authenticated users via
 * the 'auth' middleware defined in routes/web.php. Additional Admin-only
 * protection can be added via a role middleware if needed in future.
 */
class UserController extends Controller
{
    // =========================================================================
    // INDEX
    // =========================================================================

    /**
     * Display the User Management page with summary stats and recent activity.
     *
     * Performance note: activityLogs are eager-loaded once per user, so that
     * computed attributes (login_count, last_login, is_online) on the User model
     * can filter in memory rather than firing extra queries per row.
     */
    public function index(Request $request)
    {
        // Eager-load activity logs so computed attributes don't cause N+1 queries.
        // The activityLogs relationship is ordered by performed_at DESC already.
        $users = User::with('activityLogs')->orderBy('name')->get();

        // --- Summary stats ---
        $totalUsers  = $users->count();
        $activeUsers = $users->where('is_active', true)->count();
        $adminCount  = $users->where('role', 'Admin')->count();
        $staffCount  = $users->where('role', 'Staff')->count();

        // Logins recorded today (app timezone aware, since APP_TIMEZONE = Asia/Manila)
        $todayLogins = ActivityLog::where('action', 'login')
            ->whereDate('performed_at', today())
            ->count();

        // Recent activity feed shown at the bottom of the page (last 15 actions)
        $recentActivity = ActivityLog::with('user')
            ->latest('performed_at')
            ->take(15)
            ->get();

        return view('users.index', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'adminCount',
            'staffCount',
            'todayLogins',
            'recentActivity'
        ));
    }

    // =========================================================================
    // STORE (Create)
    // =========================================================================

    /**
     * Create a brand-new user account.
     *
     * Validation rules:
     *   - name: required, string, max 255 chars
     *   - email: required, valid email, must be unique in users table
     *   - password: required, minimum 6 characters
     *   - role: must be Admin or Staff
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'role'          => 'required|in:Admin,Staff',
            'avatar_type'   => 'nullable|in:initial,cat,dog,capybara,monkey,upload',
            'accent_color'  => 'nullable|string|max:7',
            'pet_type'      => 'nullable|in:cat,dog,capybara,monkey,dino,rubber_duck,panda,totoro',
            'avatar_upload' => 'nullable|image|max:2048',
        ]);

        $data['password'] = Hash::make($data['password']);

        // Handle uploaded avatar image
        if ($request->hasFile('avatar_upload')) {
            $data['avatar_path'] = $request->file('avatar_upload')->store('avatars', 'public');
            $data['avatar_type'] = 'upload';
        }
        unset($data['avatar_upload']);

        // Set defaults for missing optional fields
        $data['avatar_type']  = $data['avatar_type'] ?? 'initial';
        $data['accent_color'] = $data['accent_color'] ?? '#6366f1';

        $user = User::create($data);

        ActivityLog::log('create', 'users', "Created user account: {$user->name}");

        return redirect()->route('users.index')
            ->with('success', "User account for {$user->name} created successfully.");
    }

    // =========================================================================
    // UPDATE (Edit)
    // =========================================================================

    /**
     * Update an existing user's details.
     *
     * Supports optional password reset: if 'new_password' is provided and
     * non-empty, it will be hashed and saved. Otherwise password is unchanged.
     *
     * The 'is_active' field is treated as a checkbox: present = true, absent = false.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $id,
            'role'          => 'required|in:Admin,Staff',
            'is_active'     => 'nullable|boolean',
            'new_password'  => 'nullable|min:6',
            'avatar_type'   => 'nullable|in:initial,cat,dog,capybara,monkey,upload',
            'accent_color'  => 'nullable|string|max:7',
            'pet_type'      => 'nullable|in:cat,dog,capybara,monkey,dino,rubber_duck,panda,totoro',
            'avatar_upload' => 'nullable|image|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
        }
        unset($data['new_password']);

        // Handle uploaded avatar — delete old upload if replacing
        if ($request->hasFile('avatar_upload')) {
            if ($user->avatar_type === 'upload' && $user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar_upload')->store('avatars', 'public');
            $data['avatar_type'] = 'upload';
        } elseif (isset($data['avatar_type']) && $data['avatar_type'] !== 'upload') {
            // Switching from upload to preset — clean up old file
            if ($user->avatar_type === 'upload' && $user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = null;
        }
        unset($data['avatar_upload']);

        // Allow clearing pet (empty string from form)
        if ($request->has('pet_type') && empty($request->pet_type)) {
            $data['pet_type'] = null;
        }

        $user->update($data);

        ActivityLog::log('update', 'users', "Updated user account: {$user->name}");

        return redirect()->route('users.index')
            ->with('success', "User account for {$user->name} updated successfully.");
    }

    // =========================================================================
    // DESTROY (Deactivate)
    // =========================================================================

    /**
     * Soft-deactivate a user by setting is_active = false.
     *
     * We intentionally do NOT hard-delete users to preserve data integrity
     * and audit trail. A deactivated user cannot log in (enforced by AuthController).
     *
     * Self-deactivation is blocked to prevent admins from locking themselves out.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => false]);

        ActivityLog::log('update', 'users', "Deactivated user account: {$user->name}");

        return redirect()->route('users.index')
            ->with('success', "{$user->name}'s account has been deactivated.");
    }

    // =========================================================================
    // FORCE DELETE (Permanent Delete)
    // =========================================================================

    /**
     * Permanently delete a user from the system.
     */
    public function forceDelete($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Delete custom uploaded avatar if exists
        if ($user->avatar_type === 'upload' && $user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::log('delete', 'users', "Permanently deleted user account: {$name}");

        return redirect()->route('users.index')
            ->with('success', "User account for {$name} has been permanently deleted.");
    }

    // =========================================================================
    // REACTIVATE
    // =========================================================================

    /**
     * Reactivate a previously deactivated user account.
     */
    public function reactivate($id)
    {
        $user = User::findOrFail($id);

        $user->update(['is_active' => true]);

        ActivityLog::log('update', 'users', "Reactivated user account: {$user->name}");

        return redirect()->route('users.index')
            ->with('success', "{$user->name}'s account has been reactivated.");
    }

    // =========================================================================
    // ACTIVITY LOGS (AJAX)
    // =========================================================================

    /**
     * Return activity log data for a specific user as JSON.
     *
     * Used by the activity modal on the User Management page.
     * Returns the last 50 log entries along with summary stats.
     *
     * Route: GET /users/{id}/activity-logs
     * Response: JSON { user, stats, logs }
     */
    public function activityLogs($id)
    {
        $user = User::with('activityLogs')->findOrFail($id);

        // Summary stats
        $lastAction = $user->activityLogs->first(); // Most recent log of ANY type

        $stats = [
            'total_logins'  => $user->activityLogs->where('action', 'login')->count(),
            'total_actions' => $user->activityLogs->whereNotIn('action', ['login', 'logout'])->count(),
            'last_login'    => $user->last_login?->performed_at?->format('M d, Y h:i A'),
            'last_action'   => $lastAction ? $lastAction->performed_at->format('M d, Y h:i A') : null,
            'last_action_desc' => $lastAction ? $lastAction->description : null,
            'is_online'     => $user->is_online,
        ];

        // Last 50 log entries, formatted for the frontend
        $logs = $user->activityLogs
            ->take(50)
            ->map(fn ($log) => [
                'action'       => $log->action,
                'module'       => $log->module,
                'description'  => $log->description,
                'ip_address'   => $log->ip_address,
                'performed_at' => $log->performed_at->format('M d, Y h:i A'),
                'time_ago'     => $log->performed_at->diffForHumans(),
            ]);

        return response()->json([
            'user'  => [
                'name'         => $user->name,
                'email'        => $user->email,
                'role'         => $user->role,
                'avatar_type'  => $user->avatar_type,
                'avatar_url'   => $user->avatar_type === 'upload' && $user->avatar_path
                    ? asset('storage/' . $user->avatar_path)
                    : ($user->avatar_type !== 'initial' ? asset('img/avatars/' . $user->avatar_type . '.png') : null),
                'accent_color' => $user->accent_color,
                'pet_type'     => $user->pet_type,
            ],
            'stats' => $stats,
            'logs'  => $logs,
        ]);
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * TrackActivity Middleware
 *
 * Automatically records CRUD actions performed by authenticated users
 * across all system modules, without requiring manual logging calls
 * in every controller.
 *
 * HOW IT WORKS:
 *   After each mutating HTTP request (POST, PUT, PATCH, DELETE) that
 *   completes successfully (2xx or 3xx redirect), this middleware
 *   inspects the matched route name and maps it to a module + action.
 *
 * WHAT IT TRACKS:
 *   - create  → routes ending in .store
 *   - update  → routes ending in .update, .updateStatus, .fixAmount,
 *               .renew, .reactivate, .overrideGlobalDate
 *   - delete  → routes ending in .destroy
 *
 * WHAT IT DOES NOT TRACK:
 *   - GET requests (read operations)
 *   - login / logout (tracked in AuthController for accuracy)
 *   - Unauthenticated requests
 *   - Failed requests (HTTP 400+)
 *
 * ADDING A NEW MODULE:
 *   Add an entry to $moduleMap with the route prefix and module name.
 *   e.g. 'orders' => 'orders'
 *
 * ADDING A NEW ACTION:
 *   Add an entry to $actionMap with the route suffix and action type.
 *   e.g. 'archive' => 'update'
 *
 * Registered in: bootstrap/app.php → web middleware group
 */
class TrackActivity
{
    /**
     * Maps route name prefixes to human-friendly module identifiers.
     *
     * Key   = the prefix before the dot in a route name (e.g. 'pwd' in 'pwd.store')
     * Value = the module slug stored in activity_logs.module
     */
    private array $moduleMap = [
        'faced'       => 'faced',
        'aics'        => 'aics',
        'senior'      => 'senior',
        'solo-parent' => 'solo-parent',
        'eccd'        => 'eccd',
        'pwd'         => 'pwd',
        'users'       => 'users',
    ];

    /**
     * Maps route name suffixes to activity action types.
     *
     * Key   = the suffix after the module prefix dot (e.g. 'store' in 'pwd.store')
     * Value = the action stored in activity_logs.action
     */
    private array $actionMap = [
        'store'              => ActivityLog::ACTION_CREATE,
        'update'             => ActivityLog::ACTION_UPDATE,
        'updateStatus'       => ActivityLog::ACTION_UPDATE,
        'fixAmount'          => ActivityLog::ACTION_UPDATE,
        'renew'              => ActivityLog::ACTION_UPDATE,
        'reactivate'         => ActivityLog::ACTION_UPDATE,
        'overrideGlobalDate' => ActivityLog::ACTION_UPDATE,
        'storeExisting'      => ActivityLog::ACTION_CREATE,
        'destroy'            => ActivityLog::ACTION_DELETE,
    ];

    /**
     * Handle an incoming request.
     *
     * Runs AFTER the controller response is generated (post-middleware).
     * This ensures we only log actions that actually succeeded.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Guard: only track mutating methods for logged-in users
        if (! auth()->check()) {
            return $response;
        }

        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Guard: only track successful responses (2xx or 3xx redirect)
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        $routeName = $request->route()?->getName();

        // Guard: skip unnamed routes
        if (! $routeName) {
            return $response;
        }

        // Guard: login/logout are tracked with more context in AuthController
        if (in_array($routeName, ['login', 'logout'])) {
            return $response;
        }

        // Resolve module and action from the route name
        [$module, $action] = $this->resolveModuleAndAction($routeName);

        if ($module && $action) {
            $description = $this->buildDescription($action, $module);
            ActivityLog::log($action, $module, $description);
        }

        return $response;
    }

    /**
     * Parse a route name (e.g. "pwd.store") into a [module, action] pair.
     *
     * Returns [null, null] if the route doesn't match any known module/action.
     */
    private function resolveModuleAndAction(string $routeName): array
    {
        foreach ($this->moduleMap as $prefix => $module) {
            if (str_starts_with($routeName, $prefix . '.')) {
                $suffix = substr($routeName, strlen($prefix) + 1);
                $action = $this->actionMap[$suffix] ?? null;

                return [$module, $action];
            }
        }

        return [null, null];
    }

    /**
     * Build a human-readable description for the activity log entry.
     *
     * Examples:
     *   create + pwd    → "Created a record in PWD"
     *   update + users  → "Updated a record in USERS"
     *   delete + aics   → "Deleted a record in AICS"
     */
    private function buildDescription(string $action, string $module): string
    {
        $verb = match ($action) {
            ActivityLog::ACTION_CREATE => 'Created',
            ActivityLog::ACTION_UPDATE => 'Updated',
            ActivityLog::ACTION_DELETE => 'Deleted',
            default                    => ucfirst($action) . 'd',
        };

        return "{$verb} a record in " . strtoupper($module);
    }
}

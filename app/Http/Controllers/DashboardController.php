<?php

namespace App\Http\Controllers;

use App\Models\Faced;
use App\Models\Aics;
use App\Models\Senior;
use App\Models\SoloParent;
use App\Models\Eccd;
use App\Models\Pwd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $barangay = $request->query('barangay');

        // ─── REGISTRY COUNTS ─────────────────────────────────────────────────
        // Cache for 10 minutes — these are expensive COUNT queries.
        // On a slow government server with thousands of records, running
        // 7+ COUNT(*) queries on every dashboard load would be brutal.
        $cacheKey = 'dashboard_stats_' . ($barangay ?: 'all');

        $stats = Cache::remember($cacheKey, 600, function () use ($barangay) {
            return [
                'totalFamilies'       => Faced::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count(),
                'totalAics'           => Aics::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count(),
                'totalSenior'         => Senior::active()->where('status', 'Active')->when($barangay, fn($q) => $q->where('barangay', $barangay))->count(),
                'totalDeceased'       => Senior::active()->where('status', 'Deceased')->when($barangay, fn($q) => $q->where('barangay', $barangay))->count(),
                'totalSolo'           => SoloParent::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count(),
                'totalEccd'           => Eccd::active()->when($barangay, fn($q) => $q->where('child_barangay', $barangay))->count(),
                'totalPwd'            => Pwd::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count(),
                'totalPending'        => Aics::active()->where('status', 'Pending')->count(),
                'totalApproved'       => Aics::active()->where('status', 'Approved')->count(),
                'totalReleased'       => Aics::active()->where('status', 'Released')->count(),
                'totalRejected'       => Aics::active()->where('status', 'Rejected')->count(),
                'totalAmountReleased' => Aics::active()->where('status', 'Released')->sum('amount'),
                'totalAmountPending'  => Aics::active()->where('status', 'Pending')->sum('amount'),
            ];
        });

        extract($stats);

        // ─── MONTHLY CHART DATA ───────────────────────────────────────────────
        // One single GROUP BY query instead of 12 separate queries.
        $monthlyData = Cache::remember('dashboard_monthly', 600, function () {
            $cutoff = now()->subMonths(5)->startOfMonth()->format('Y-m-d');

            $driverName = DB::connection()->getDriverName();
            $dateExpr = $driverName === 'sqlite'
                ? "strftime('%Y-%m', date)"
                : "DATE_FORMAT(date, '%Y-%m')";

            $rows = Aics::active()
                ->selectRaw("{$dateExpr} as ym, COUNT(*) as applications")
                ->whereRaw("date >= ?", [$cutoff])
                ->groupBy('ym')
                ->orderBy('ym')
                ->pluck('applications', 'ym');

            $result = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $key   = $month->format('Y-m');
                $result[] = [
                    'label'        => $month->format('M Y'),
                    'short'        => $month->format('M'),
                    'applications' => $rows[$key] ?? 0,
                ];
            }
            return $result;
        });

        // ─── ASSISTANCE TYPE BREAKDOWN (single GROUP BY — already fast) ─────
        $assistanceTypes = Aics::active()
            ->selectRaw('assistance_type, COUNT(*) as count')
            ->whereNotNull('assistance_type')
            ->groupBy('assistance_type')
            ->orderByDesc('count')
            ->get();

        // ─── RECENT AICS (no cache — must be fresh) ───────────────────────────
        $recentAics = Aics::active()->orderBy('date', 'desc')->limit(8)->get();

        // ─── TOP BARANGAYS (single GROUP BY — already fast) ───────────────────
        $barangayStats = Faced::active()
            ->selectRaw('barangay, COUNT(*) as families')
            ->groupBy('barangay')
            ->orderByDesc('families')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalFamilies', 'totalAics', 'totalSenior', 'totalDeceased',
            'totalSolo', 'totalEccd', 'totalPwd',
            'totalPending', 'totalApproved', 'totalReleased', 'totalRejected',
            'totalAmountReleased', 'totalAmountPending',
            'recentAics', 'barangayStats', 'barangay',
            'monthlyData', 'assistanceTypes'
        ));
    }
}

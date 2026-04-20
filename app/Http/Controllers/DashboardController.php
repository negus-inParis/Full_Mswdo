<?php

namespace App\Http\Controllers;

use App\Models\Faced;
use App\Models\Aics;
use App\Models\Senior;
use App\Models\SoloParent;
use App\Models\Eccd;
use App\Models\Pwd;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $barangay = $request->query('barangay');

        $totalFamilies = Faced::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count();
        $totalAics = Aics::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count();
        $totalSenior = Senior::active()->where('status', 'Active')->when($barangay, fn($q) => $q->where('barangay', $barangay))->count();
        $totalDeceased = Senior::active()->where('status', 'Deceased')->when($barangay, fn($q) => $q->where('barangay', $barangay))->count();
        $totalSolo = SoloParent::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count();
        $totalEccd = Eccd::active()->when($barangay, fn($q) => $q->where('child_barangay', $barangay))->count();
        $totalPwd = Pwd::active()->when($barangay, fn($q) => $q->where('barangay', $barangay))->count();

        $totalPending = Aics::active()->where('status', 'Pending')->count();
        $totalApproved = Aics::active()->where('status', 'Approved')->count();
        $totalReleased = Aics::active()->where('status', 'Released')->count();
        $totalRejected = Aics::active()->where('status', 'Rejected')->count();

        $recentAics = Aics::active()->orderBy('date', 'desc')->limit(6)->get();
        $recentAssistance = Aics::active()->with('family')->orderBy('date', 'desc')->limit(8)->get();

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
            'recentAics', 'recentAssistance', 'barangayStats', 'barangay'
        ));
    }
}

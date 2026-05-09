@extends('layouts.app')
@section('title', 'Senior Citizens — Trash')

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
</style>
@endpush

@section('page_title')
<div class="flex justify-between items-center w-full" style="width:100%;display:flex;justify-content:space-between;align-items:center;">
    <div class="flex items-center gap-4" style="display:flex;align-items:center;gap:16px;">
        <div style="width:52px;height:52px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#dc2626,#991b1b);color:#fff;box-shadow:0 4px 6px rgba(220,38,38,.2);">
            <i class="fas fa-trash-alt" style="font-size:24px;"></i>
        </div>
        <div>
            <h2 style="margin:0;font-size:24px;font-weight:800;color:var(--text-primary);letter-spacing:-.5px;">Deceased Records — Trash</h2>
            <p style="margin:0;font-size:14px;font-weight:600;color:var(--text-secondary);opacity:.8;">Records auto-delete after 30 days. Click a row to view & restore.</p>
        </div>
    </div>
    <a href="{{ route('senior.index') }}" class="btn btn-outline" style="font-weight:bold;padding:12px 24px;">
        <i class="fas fa-arrow-left" style="margin-right:6px;"></i> Back to Registry
    </a>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-clock" style="color:#dc2626;margin-right:8px;"></i> Awaiting Permanent Deletion</span>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;">
            <thead>
                <tr><th>OSCA ID</th><th>Name</th><th>Age</th><th>Barangay</th><th>Trashed On</th><th>Days Left</th></tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                @php $daysLeft = $r->days_until_purge; @endphp
                <tr style="cursor:pointer;transition:background .2s;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'" onclick="window.location='{{ route('senior.trashShow', $r->senior_id) }}'">
                    <td style="font-family:monospace;font-weight:600;color:#475569;">{{ $r->osca_id ?? '—' }}</td>
                    <td><strong>{{ $r->full_name }}</strong></td>
                    <td>{{ $r->age ?? '—' }}</td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td style="font-size:13px;color:#64748b;">{{ $r->trashed_at?->format('M d, Y') }}</td>
                    <td>
                        @if($daysLeft <= 5)
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:20px;font-weight:700;font-size:12px;background:#fef2f2;color:#dc2626;border:1.5px solid #fecaca;">
                                <i class="fas fa-exclamation-triangle"></i> {{ $daysLeft }} days
                            </span>
                        @elseif($daysLeft <= 15)
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:20px;font-weight:700;font-size:12px;background:#fffbeb;color:#92400e;border:1.5px solid #fde68a;">{{ $daysLeft }} days</span>
                        @else
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:20px;font-weight:700;font-size:12px;background:#f0fdf4;color:#166534;border:1.5px solid #bbf7d0;">{{ $daysLeft }} days</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted" style="padding:24px">
                    <i class="fas fa-check-circle" style="color:#10b981;font-size:20px;margin-bottom:8px;display:block;"></i>
                    Trash is empty — no deceased records pending deletion.
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination-wrapper">{{ $records->withQueryString()->links() }}</div>
@endsection

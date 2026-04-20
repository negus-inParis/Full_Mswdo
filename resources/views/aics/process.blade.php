@extends('layouts.app')
@section('title', 'Process AICS')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <div class="page-header-icon senior" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-clipboard-check" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">Process Application</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Record #{{ $record->intake_reference_no ?? $record->aics_id }}</p>
        </div>
    </div>
    <a href="{{ route('aics.show', $record->aics_id) }}" class="btn btn-outline" style="font-weight: bold; padding: 10px 20px;"><i class="fas fa-arrow-left"></i> Back to History</a>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
</style>
@endpush

@section('content')



<div class="card mb-4">
    <div class="card-header"><span class="card-title">Application Summary</span></div>
    <div class="card-body" style="padding: 0;">

        <!-- Client Overview -->
        <div style="padding: 20px 24px; border-bottom: 1px solid #f1f5f9;">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px;">
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Client Name</div>
                    <div style="font-size: 15px; color: #0f172a;">{{ $record->client_full_name }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Date Applied</div>
                    <div style="font-size: 15px; color: #0f172a;">{{ $record->date ? \Carbon\Carbon::parse($record->date)->format('M d, Y') : '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Mode of Admission</div>
                    <div style="font-size: 15px; color: #0f172a;">{{ $record->mode_of_admission ?? '—' }}</div>
                </div>
            </div>
        </div>

        <!-- IV. Assessment -->
        <div style="padding: 12px 24px; background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">IV. Assessment</div>
        </div>
        <div style="padding: 20px 24px; border-bottom: 1px solid #f1f5f9;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 20px;">
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Problem/s Presented</div>
                    <div style="font-size: 14px; color: #0f172a; line-height: 1.5;">{{ $record->problem_presented ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Social Worker's Assessment</div>
                    <div style="font-size: 14px; color: #0f172a; line-height: 1.5;">{{ $record->social_worker_assessment ?? '—' }}</div>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Client Category</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->client_category ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Sub Category</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->client_sub_category ?? '—' }}</div>
                </div>
            </div>
        </div>

        <!-- V. Recommended Services -->
        <div style="padding: 12px 24px; background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">V. Recommended Services & Assistance</div>
        </div>
        <div style="padding: 20px 24px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 20px;">
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Service / Assistance</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->assistance_type ?? '—' }}@if($record->assistance_type_specify) — {{ $record->assistance_type_specify }}@endif</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Amount</div>
                    <div style="font-size: 14px; color: #0f172a;">₱{{ number_format($record->amount ?? 0, 2) }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Mode</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->mode_of_financial_assistance ?? '—' }}</div>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px;">
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Source</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->source_of_assistance ?? '—' }}@if($record->source_of_assistance_specify) — {{ $record->source_of_assistance_specify }}@endif</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Interviewed By</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->interviewed_by ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Reviewed & Approved By</div>
                    <div style="font-size: 14px; color: #0f172a;">{{ $record->reviewed_approved_by ?? '—' }}</div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="card mb-4" style="border: 2px solid #e2e8f0; max-width: 600px; margin: 0 auto; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
    <div class="card-header" style="background: #f8fafc;"><span class="card-title" style="font-size: 16px;"><i class="fas fa-cog text-primary"></i> Process Status</span></div>
    <div class="card-body">
        @if($record->status === 'Released')
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 20px; border-radius: 8px; text-align: center;">
                <i class="fas fa-lock" style="font-size: 24px; margin-bottom: 8px;"></i>
                <div style="font-weight: bold; font-size: 16px;">This record has been officially Released.</div>
                <div style="font-size: 14px; margin-top: 4px;">The application is locked and cannot be edited further.</div>
            </div>
        @else
            <form method="POST" action="{{ route('aics.updateStatus', $record->aics_id) }}">
                @csrf
                @method('PUT')
                <div class="form-group mb-4">
                    <label>Update Status <span style="color:red">*</span></label>
                    <select name="status" id="statusSelect" class="form-control" required style="font-size: 16px; padding: 10px;">
                        <option value="Pending" {{ $record->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Under Review" {{ $record->status == 'Under Review' ? 'selected' : '' }}>Under Review</option>
                        <option value="Approved" {{ $record->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Released" {{ $record->status == 'Released' ? 'selected' : '' }}>Released</option>
                        <option value="Rejected" {{ $record->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="Cancelled" {{ $record->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="form-group mb-4" id="releasedAmountDiv" style="display: {{ $record->status == 'Released' ? 'block' : 'none' }};">
                    <label>Released Amount (₱) <span style="color:red">*</span></label>
                    <input type="number" step="0.01" name="amount" class="form-control" value="{{ $record->amount ?? 0 }}" style="font-size: 16px; font-weight: bold; color: #047857;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; font-weight: bold; font-size: 16px; padding: 14px;"><i class="fas fa-save"></i> Save Status Update</button>
            </form>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('statusSelect');
        const releasedAmountDiv = document.getElementById('releasedAmountDiv');
        const amountInput = releasedAmountDiv.querySelector('input');

        statusSelect.addEventListener('change', function() {
            if (this.value === 'Released') {
                releasedAmountDiv.style.display = 'block';
                amountInput.required = true;
            } else {
                releasedAmountDiv.style.display = 'none';
                amountInput.required = false;
            }
        });
        
        // Trigger on load
        if (statusSelect.value === 'Released') {
            amountInput.required = true;
        } else {
            amountInput.required = false;
        }
    });
</script>
@endpush

@endsection

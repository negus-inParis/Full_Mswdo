@extends('layouts.app')
@section('title', 'AICS Details')
@section('page_title')
<div style="display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 6px 0;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <!-- Back Arrow -->
        <a href="{{ route('aics.index') }}" class="btn btn-outline" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 18px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back to Dashboard">
            <i class="fas fa-arrow-left"></i>
        </a>
        <!-- Icon -->
        <div style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-file-alt" style="font-size: 24px;"></i>
        </div>
        <!-- Text -->
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">Citizen Record</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8; margin-top: 2px;">Record #{{ $record->intake_reference_no ?? $record->aics_id }}</p>
        </div>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('aics.edit', $record->aics_id) }}" class="btn btn-outline" style="font-weight: bold; padding: 10px 24px; font-size: 14px; background: #fff; letter-spacing: 0.5px; border-radius: 8px;">
            <i class="fas fa-edit" style="margin-right: 8px;"></i> Edit Form
        </a>
        <a href="{{ route('aics.createExisting', $record->aics_id) }}" class="btn btn-primary" style="font-weight: bold; padding: 10px 24px; font-size: 14px; box-shadow: 0 4px 8px rgba(16,185,129,.3); letter-spacing: 0.5px; border-radius: 8px; text-decoration: none;">
            <i class="fas fa-plus" style="margin-right: 8px;"></i> NEW AICS
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100% !important; font-size: unset !important; font-weight: unset !important; }
</style>
@endpush

@section('content')



<div style="display: flex; flex-direction: column; gap: 24px;">

    <!-- Details -->
    <div>
        <div class="card mb-4">
            <div class="card-header"><span class="card-title">I. Client's Identifying Information</span></div>
            <div class="card-body" style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px 24px;">
                    <div style="grid-column: span 3;">
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Full Name</div>
                        <div style="font-size: 18px; font-weight: bold; color: #0f172a;">{{ $record->client_last_name }}, {{ $record->client_first_name }} {{ $record->client_middle_name }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Date of Birth</div>
                        <div style="font-size: 15px; color: #334155;">{{ $record->birthdate ? \Carbon\Carbon::parse($record->birthdate)->format('M d, Y') : '—' }} <span style="color: #64748b; font-size: 13px;">({{ $record->birthdate ? \Carbon\Carbon::parse($record->birthdate)->age : '—' }} yrs)</span></div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Sex</div>
                        <div style="font-size: 15px; color: #334155;">{{ $record->sex ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Civil Status</div>
                        <div style="font-size: 15px; color: #334155;">{{ $record->civil_status ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Contact Number</div>
                        <div style="font-size: 15px; color: #334155;">{{ $record->contact ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Occupation</div>
                        <div style="font-size: 15px; color: #334155;">{{ $record->occupation ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Monthly Income</div>
                        <div style="font-size: 15px; color: #334155;">₱{{ number_format($record->estimated_monthly_income ?? 0, 2) }}</div>
                    </div>
                    <div style="grid-column: span 3;">
                        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px;">Complete Address</div>
                        <div style="font-size: 15px; color: #334155;">{{ collect([$record->address, $record->barangay, $record->municipality, $record->province, $record->region])->filter()->implode(', ') ?: '—' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($record->beneficiary_last_name || $record->beneficiary_first_name)
        <div class="card mb-4" style="border: 2px solid #38bdf8; background: #f0f9ff;">
            <div class="card-header" style="background: transparent; border-bottom: 1px solid #bae6fd;"><span class="card-title" style="color: #0369a1;"><i class="fas fa-user-tag"></i> II. Beneficiary Information</span></div>
            <div class="card-body">
                <div class="form-grid mb-3" style="grid-template-columns: 1fr 1fr;">
                    <div><label>Beneficiary Name</label><div style="font-weight: bold;">{{ $record->beneficiary_first_name }} {{ $record->beneficiary_middle_name }} {{ $record->beneficiary_last_name }} {{ $record->beneficiary_suffix }}</div></div>
                    <div><label>Date of Birth</label><div>{{ $record->beneficiary_dob ? \Carbon\Carbon::parse($record->beneficiary_dob)->format('M d, Y') : '—' }}</div></div>
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                    <div><label>Sex</label><div>{{ $record->beneficiary_sex ?? '—' }}</div></div>
                    <div><label>Place of Birth</label><div>{{ $record->beneficiary_place_of_birth ?? '—' }}</div></div>
                </div>
            </div>
        </div>
        @endif

        <div class="card mb-4">
            <div class="card-header"><span class="card-title">III. Family Composition</span></div>
            <div class="card-body" style="padding: 0; overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                    <thead style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                        <tr>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Full Name</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Relationship</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Sex</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Birthdate</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Age</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Occupation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($record->familyCompositions as $fc)
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 12px 16px; font-weight: 500; font-size: 14px;">{{ $fc->first_name }} {{ $fc->middle_name }} {{ $fc->last_name }}</td>
                            <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->relationship }}</td>
                            <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->sex ?? '—' }}</td>
                            <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->birth_date ? \Carbon\Carbon::parse($fc->birth_date)->format('M d, Y') : '—' }}</td>
                            <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->birth_date ? \Carbon\Carbon::parse($fc->birth_date)->age : '—' }}</td>
                            <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->occupation }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="padding: 24px; text-align: center; color: #64748b;">No family members listed.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>

    <!-- History of Assistance -->
    <div>
        <div class="card mb-4">
            <div class="card-header"><span class="card-title"><i class="fas fa-history text-secondary"></i> Application History</span></div>
            <div class="card-body" style="padding: 0;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                        <tr>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Ref #</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Date Applied</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Assistance Requested</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Amount Granted</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $h)
                        <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s; cursor: pointer;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'" onclick="window.location='{{ route('aics.process', $h->aics_id) }}'">
                            <td style="padding: 12px 16px; font-weight: bold; font-size: 13px;">{{ $h->intake_reference_no ?? 'AICS-'.$h->aics_id }}</td>
                            <td style="padding: 12px 16px; font-size: 13px;">{{ $h->date ? \Carbon\Carbon::parse($h->date)->format('M d, Y') : '—' }}</td>
                            <td style="padding: 12px 16px; font-size: 13px;">{{ $h->assistance_type }} @if($h->assistance_type_specify) ({{ $h->assistance_type_specify }}) @endif</td>
                            <td style="padding: 12px 16px; font-size: 13px; font-weight: 600; color: #047857;">₱{{ number_format($h->amount ?? 0, 2) }}</td>
                            <td style="padding: 12px 16px;"><span class="badge badge-{{ strtolower($h->status) }}">{{ $h->status }}</span></td>
                            <td style="padding: 12px 16px; text-align: right;">
                                @if($h->status === 'Released')
                                    <button class="btn btn-sm" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:bold;"><i class="fas fa-eye"></i> View</button>
                                @else
                                    <button class="btn btn-primary btn-sm"><i class="fas fa-cog"></i> Process</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="padding: 24px; text-align: center; color: #64748b;">No history records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection

@extends('layouts.app')
@section('title', 'Edit OSCA Registration')
@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

.osca-form-header { text-align: center; margin-bottom: 24px; font-family: 'Sora', sans-serif; }
.osca-form-header h2 { font-size: 18px; font-weight: 800; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 1px; }
.required-err { color: #dc2626; font-size: 11px; font-weight: 700; margin-left: 4px; background: #fee2e2; padding: 2px 6px; border-radius: 4px; }
.dynamic-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
.dynamic-table th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; padding: 8px; border: 1px solid var(--border); }
.dynamic-table td { padding: 4px; border: 1px solid var(--border); }
.dynamic-table tr:last-child td { border-bottom: 1px solid var(--border); }
.dynamic-table input, .dynamic-table select { width: 100%; border: none; padding: 6px; background: transparent; outline: none; font-size: 13px; }
.dynamic-table input:focus, .dynamic-table select:focus { background: #fff; box-shadow: 0 0 0 2px var(--accent) inset; border-radius: 4px; }
.btn-remove-row { background: #fee2e2; color: #dc2626; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; transition: background 0.2s; font-size: 11px; font-weight: bold; }
.btn-remove-row:hover { background: #fca5a5; }

.status-box-highlighted { 
    background: linear-gradient(135deg, #fffbeb, #fef3c7); 
    border: 2px solid #fde68a; 
    padding: 24px; 
    border-radius: 16px; 
    margin-bottom: 32px; 
    display: flex; 
    align-items: center; 
    justify-content: space-between;
    box-shadow: 0 10px 15px -3px rgba(251, 191, 36, 0.2);
}
</style>
@endpush

@section('page_title')
<div class="flex items-center gap-4 w-full">
    <div class="page-header-icon senior" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, var(--senior), #5b21b6); color: #fff; box-shadow: 0 4px 6px rgba(124,58,237,.2);">
        <i class="fas fa-edit" style="font-size: 24px;"></i>
    </div>
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">Edit Senior Citizen Record</h2>
        <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">OSCA Form No. 1</p>
    </div>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('senior.update', $record->senior_id) }}" id="seniorForm">
    @csrf @method('PUT')
    
    <input type="hidden" name="height" id="hiddenHeight" value="{{ old('height', $record->height) }}">
    <input type="hidden" name="weight" id="hiddenWeight" value="{{ old('weight', $record->weight) }}">

    <div class="status-box-highlighted">
        <div>
            <h3 style="font-family: 'Sora', sans-serif; font-size: 20px; font-weight: 800; color: #b45309; margin-bottom: 4px;"><i class="fas fa-heartbeat"></i> Vital Status Declaration</h3>
            <p style="font-size: 14px; color: #92400e; margin: 0; font-weight: 500;">Please correctly declare the current vital status of this registered senior citizen.</p>
        </div>
        <div style="width: 280px;">
            <select name="status" class="form-control" style="font-weight: 800; font-size: 16px; border-width: 3px; border-color: #fcd34d; padding: 10px; height: auto;">
                <option value="ALIVE" {{ $record->status == 'ALIVE' ? 'selected' : '' }}>🟢 ALIVE</option>
                <option value="DECEASED" {{ $record->status == 'DECEASED' ? 'selected' : '' }}>⚫ DECEASED</option>
                <option value="MISSING" {{ $record->status == 'MISSING' ? 'selected' : '' }}>🟠 MISSING</option>
            </select>
        </div>
    </div>

    <!-- No card/box wrapper -->
    <div style="margin-bottom: 40px;">
        <div class="osca-form-header">
            <div style="font-size: 10px; font-weight: bold; text-align: left; margin-bottom: 10px;">OSCA Form No. 1</div>
            <h2>REGISTRATION FORM (EDIT)</h2>
            <div style="display: flex; justify-content: space-between; align-items: flex-end; font-weight: 600; font-size: 14px; margin-top: 16px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span>Barangay:</span>
                    <select name="barangay" class="form-control" required style="width: 200px; font-weight: bold; display: inline-block;">
                        @include('partials.barangay_options', ['selected' => old('barangay', $record->barangay)])
                    </select>
                    @error('barangay')<span class="required-err">Please fill up</span>@enderror
                </div>
                <div style="text-align: right; line-height: 1.4;">
                    Municipality of Balilihan<br>
                    <span style="font-weight: 800; letter-spacing: 1px;">REGION VII</span>
                </div>
            </div>
        </div>

        <hr class="mb-4" style="border: none; border-top: 3px solid var(--text-primary);">

        <!-- Identifying Information -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 14px; font-weight: bold;">IDENTIFYING INFORMATION:</h3>
            <div class="flex items-center gap-2" style="width: 250px;">
                <label style="font-weight: bold; font-size: 13px; white-space: nowrap;">Date of Registration:</label>
                <div style="flex:1;">
                    <input type="date" name="date_of_registration" max="9999-12-31" class="form-control @error('date_of_registration') is-invalid @enderror" value="{{ old('date_of_registration', $record->date_of_registration?->format('Y-m-d')) }}" onclick="this.showPicker()" required>
                    @error('date_of_registration')<div class="required-err">Please fill up</div>@enderror
                </div>
            </div>
        </div>

        <div class="form-grid mb-4" style="grid-template-columns: 2fr 2fr 1.5fr 0.7fr 0.7fr;">
            <div class="form-group">
                <label>1. Family Name <span class="required">*</span> @error('last_name')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $record->last_name) }}" required>
            </div>
            <div class="form-group">
                <label>First Name <span class="required">*</span> @error('first_name')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $record->first_name) }}" required>
            </div>
            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $record->middle_name) }}">
            </div>
            <div class="form-group">
                <label>Age <span class="required">*</span> @error('age')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="number" name="age" id="ageInput" min="60" class="form-control" value="{{ old('age', $record->age) }}" required>
            </div>
            <div class="form-group">
                <label>Sex <span class="required">*</span> @error('sex')<span class="required-err">Please fill up</span>@enderror</label>
                <select name="sex" class="form-control" required>
                    <option value="">--</option>
                    <option value="Male" {{ old('sex', $record->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex', $record->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
        </div>

        <div class="form-grid mb-4" style="grid-template-columns: 2fr 1.2fr 1.5fr 0.8fr 0.8fr;">
            <div class="form-group">
                <label>2. Address <span class="required">*</span> @error('address')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $record->address) }}" required>
            </div>
            <div class="form-group">
                <label>3. Date of Birth <span class="required">*</span> @error('birthdate')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="date" name="birthdate" id="birthdateInput" max="9999-12-31" class="form-control" value="{{ old('birthdate', $record->birthdate?->format('Y-m-d')) }}" onclick="this.showPicker()" required>
            </div>
            <div class="form-group">
                <label>4. Place of Birth <span class="required">*</span> @error('place_of_birth')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="text" name="place_of_birth" class="form-control" value="{{ old('place_of_birth', $record->place_of_birth) }}" required>
            </div>
            <div class="form-group">
                <label>Height</label>
                @php
                    $hVal = ''; $hUnit = 'cm';
                    if ($record->height) {
                        if(preg_match('/([\d\.]+)\s*([a-zA-Z]+)/', $record->height, $m)) { $hVal = $m[1]; $hUnit = $m[2]; }
                        else { $hVal = $record->height; }
                    }
                @endphp
                <div style="display:flex;">
                    <input type="number" step="0.01" id="height_val" class="form-control" value="{{ $hVal }}" style="border-radius: 4px 0 0 4px; border-right: none;">
                    <select id="height_unit" class="form-control" style="border-radius: 0 4px 4px 0; width: 75px; padding-left: 8px;">
                        <option value="cm" {{ $hUnit=='cm' ? 'selected':'' }}>cm</option>
                        <option value="m" {{ $hUnit=='m' ? 'selected':'' }}>m</option>
                        <option value="ft" {{ $hUnit=='ft' ? 'selected':'' }}>ft</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Weight</label>
                @php
                    $wVal = ''; $wUnit = 'kg';
                    if ($record->weight) {
                        if(preg_match('/([\d\.]+)\s*([a-zA-Z]+)/', $record->weight, $m)) { $wVal = $m[1]; $wUnit = $m[2]; }
                        else { $wVal = $record->weight; }
                    }
                @endphp
                <div style="display:flex;">
                    <input type="number" step="0.01" id="weight_val" class="form-control" value="{{ $wVal }}" style="border-radius: 4px 0 0 4px; border-right: none;">
                    <select id="weight_unit" class="form-control" style="border-radius: 0 4px 4px 0; width: 75px; padding-left: 8px;">
                        <option value="kg" {{ $wUnit=='kg' ? 'selected':'' }}>kg</option>
                        <option value="lbs" {{ $wUnit=='lbs' ? 'selected':'' }}>lbs</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr 1.5fr 1.5fr;">
            <div class="form-group">
                <label>Civil Status <span class="required">*</span> @error('civil_status')<span class="required-err">Please fill up</span>@enderror</label>
                <select name="civil_status" class="form-control" required>
                    <option value="">--</option>
                    @foreach(['Single', 'Married', 'Widowed', 'Divorced', 'Separated'] as $cs)
                        <option value="{{ $cs }}" {{ old('civil_status', $record->civil_status) == $cs ? 'selected' : '' }}>{{ $cs }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Citizenship <span class="required">*</span> @error('citizenship')<span class="required-err">Please fill up</span>@enderror</label>
                <input type="text" name="citizenship" class="form-control" value="{{ old('citizenship', $record->citizenship) }}" required>
            </div>
            <div class="form-group">
                <label>5. Educational Attainment</label>
                <input type="text" name="educational_attainment" class="form-control" value="{{ old('educational_attainment', $record->educational_attainment) }}">
            </div>
            <div class="form-group">
                <label>Skills</label>
                <input type="text" name="skills" class="form-control" value="{{ old('skills', $record->skills) }}">
            </div>
        </div>

        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1fr 1fr 1.5fr;">
            <div class="form-group">
                <label>6. Occupation</label>
                <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $record->occupation) }}">
            </div>
            <div class="form-group">
                <label>Annual Income</label>
                <input type="text" name="annual_income" class="form-control" value="{{ old('annual_income', $record->annual_income) }}">
            </div>
            <div class="form-group">
                <label>TIN</label>
                <input type="text" name="tin" class="form-control" value="{{ old('tin', $record->tin) }}">
            </div>
            <div class="form-group">
                <label>7. Name of Spouse</label>
                <input type="text" name="spouse_name" class="form-control" value="{{ old('spouse_name', $record->spouse_name) }}">
            </div>
        </div>

        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 2fr;">
            <div class="form-group">
                <label>Occupation (Spouse)</label>
                <input type="text" name="spouse_occupation" class="form-control" value="{{ old('spouse_occupation', $record->spouse_occupation) }}">
            </div>
            <div class="form-group">
                <label>8. Address of Spouse</label>
                <input type="text" name="spouse_address" class="form-control" value="{{ old('spouse_address', $record->spouse_address) }}">
            </div>
        </div>

        <!-- Family Composition -->
        <div class="mt-8 mb-2">
            <h3 style="font-size: 13px; font-weight: bold;">FAMILY COMPOSITION: <span style="font-weight: normal; font-style: italic;">(include all members of the family)</span></h3>
        </div>
        <table class="dynamic-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th style="width:60px">Age</th>
                    <th style="width:80px">Sex</th>
                    <th>Status</th>
                    <th>Relationship</th>
                    <th>Education</th>
                    <th style="width: 50px;"></th>
                </tr>
            </thead>
            <tbody id="familyTable">
                @php $fCount = max(2, $record->familyCompositions->count()); @endphp
                @for($i=0; $i<$fCount; $i++)
                @php $f = $record->familyCompositions[$i] ?? null; @endphp
                <tr>
                    <td><input type="text" name="family[{{$i}}][name]" value="{{ $f->name ?? '' }}"></td>
                    <td><input type="number" name="family[{{$i}}][age]" value="{{ $f->age ?? '' }}"></td>
                    <td>
                        <select name="family[{{$i}}][sex]">
                            <option value=""></option>
                            <option value="M" {{ ($f->sex ?? '') == 'M' ? 'selected' : '' }}>M</option>
                            <option value="F" {{ ($f->sex ?? '') == 'F' ? 'selected' : '' }}>F</option>
                        </select>
                    </td>
                    <td><input type="text" name="family[{{$i}}][status]" value="{{ $f->status ?? '' }}"></td>
                    <td><input type="text" name="family[{{$i}}][relationship]" value="{{ $f->relationship ?? '' }}"></td>
                    <td><input type="text" name="family[{{$i}}][education]" value="{{ $f->education ?? '' }}"></td>
                    <td style="text-align:center;"><button type="button" class="btn-remove-row" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                </tr>
                @endfor
            </tbody>
        </table>
        <button type="button" class="btn btn-outline btn-sm mb-6" onclick="addFamilyRow()"><i class="fas fa-plus"></i> Add Row</button>

        <!-- Membership -->
        <div class="mt-6 mb-2">
            <h3 style="font-size: 13px; font-weight: bold;">MEMBERSHIP IN ORGANIZATION/CLUB/ASSOCIATION</h3>
        </div>
        <table class="dynamic-table">
            <thead>
                <tr>
                    <th>Name of Organization</th>
                    <th>Position</th>
                    <th>Period of Membership</th>
                    <th style="width: 50px;"></th>
                </tr>
            </thead>
            <tbody id="orgTable">
                @php $oCount = max(2, $record->organizations->count()); @endphp
                @for($i=0; $i<$oCount; $i++)
                @php $o = $record->organizations[$i] ?? null; @endphp
                <tr>
                    <td><input type="text" name="orgs[{{$i}}][name]" value="{{ $o->name ?? '' }}"></td>
                    <td><input type="text" name="orgs[{{$i}}][position]" value="{{ $o->position ?? '' }}"></td>
                    <td><input type="text" name="orgs[{{$i}}][period]" value="{{ $o->period ?? '' }}"></td>
                    <td style="text-align:center;"><button type="button" class="btn-remove-row" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                </tr>
                @endfor
            </tbody>
        </table>
        <button type="button" class="btn btn-outline btn-sm mb-6" onclick="addOrgRow()"><i class="fas fa-plus"></i> Add Row</button>

    </div>

    <div class="flex gap-2 mb-8">
        <button type="submit" class="btn btn-purple" style="font-size: 16px; padding: 12px 30px; font-weight: bold;"><i class="fas fa-save"></i> Save Changes</button>
        <a href="{{ route('senior.index') }}" class="btn btn-outline" style="padding: 12px 30px; font-weight: bold;">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
let famCount = {{ $fCount }};
function addFamilyRow() {
    const tbody = document.getElementById('familyTable');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="family[${famCount}][name]"></td>
        <td><input type="number" name="family[${famCount}][age]"></td>
        <td><select name="family[${famCount}][sex]"><option value=""></option><option value="M">M</option><option value="F">F</option></select></td>
        <td><input type="text" name="family[${famCount}][status]"></td>
        <td><input type="text" name="family[${famCount}][relationship]"></td>
        <td><input type="text" name="family[${famCount}][education]"></td>
        <td style="text-align:center;"><button type="button" class="btn-remove-row" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
    famCount++;
}

let orgCount = {{ $oCount }};
function addOrgRow() {
    const tbody = document.getElementById('orgTable');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="orgs[${orgCount}][name]"></td>
        <td><input type="text" name="orgs[${orgCount}][position]"></td>
        <td><input type="text" name="orgs[${orgCount}][period]"></td>
        <td style="text-align:center;"><button type="button" class="btn-remove-row" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
    orgCount++;
}

document.getElementById('seniorForm').addEventListener('submit', function() {
    const hVal = document.getElementById('height_val').value;
    const hUnit = document.getElementById('height_unit').value;
    document.getElementById('hiddenHeight').value = hVal ? (hVal + ' ' + hUnit) : '';

    const wVal = document.getElementById('weight_val').value;
    const wUnit = document.getElementById('weight_unit').value;
    document.getElementById('hiddenWeight').value = wVal ? (wVal + ' ' + wUnit) : '';
});

// Age scaling logic
const ageInput = document.getElementById('ageInput');
const birthdateInput = document.getElementById('birthdateInput');

ageInput.addEventListener('input', function() {
    if(this.value && parseInt(this.value) >= 60) {
        const currentYear = new Date().getFullYear();
        const birthYear = currentYear - parseInt(this.value);
        let dateVal = birthdateInput.value;
        if(dateVal) {
            const parts = dateVal.split('-');
            if(parts.length === 3) {
                birthdateInput.value = `${birthYear}-${parts[1]}-${parts[2]}`;
            }
        } else {
            birthdateInput.value = `${birthYear}-01-01`;
        }
    }
});

birthdateInput.addEventListener('change', function() {
    if(this.value) {
        const birthYear = new Date(this.value).getFullYear();
        const currentYear = new Date().getFullYear();
        const calculatedAge = currentYear - birthYear;
        if (calculatedAge >= 60) {
            ageInput.value = calculatedAge;
        } else {
            ageInput.value = '';
            alert("Age must be 60 or above for Senior Citizens!");
        }
    }
});
</script>
@endpush
@endsection

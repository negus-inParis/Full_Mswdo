<?php
// Fix edit.blade.php - remove duplicate content and merge into one clean file

$editPath = __DIR__ . '/resources/views/eccd/edit.blade.php';
$showPath = __DIR__ . '/resources/views/eccd/show.blade.php';

// Read edit file
$edit = file_get_contents($editPath);

// The file has duplicate @section('content') and @push('styles') blocks.
// Strategy: Keep lines 1-18 (page_title), take the CSS from lines 174-241,
// take Form1 from lines 50-158, take Form2 from lines 421-598,
// take scripts from lines 600-921.

// Let's rebuild from the good parts.
$lines = explode("\n", $edit);

// Extract Form1 body (lines 50-158, 0-indexed: 49-157)
$form1Lines = array_slice($lines, 49, 109);
$form1 = implode("\n", $form1Lines);

// Extract Form2 body (lines 421-601, 0-indexed: 420-600)
$form2Lines = array_slice($lines, 420, 181);
$form2 = implode("\n", $form2Lines);

// Extract JS from lines 663-921 (0-indexed: 662-920) - the record population + functions
$jsLines = array_slice($lines, 662, 259);
$js = implode("\n", $jsLines);

// Build the clean edit file
$editContent = '@extends(\'layouts.app\')
@section(\'title\', \'Edit ECCD Record\')

@section(\'page_title\')
<div class="flex items-center gap-4 py-2 w-full">
    <a href="{{ route(\'eccd.index\') }}" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0; transition: all 0.5s ease;" title="Back">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: var(--theme-dark) !important; color: #fff; box-shadow: 0 4px 15px var(--theme-shadow); transition: background 0.8s ease, box-shadow 0.8s ease;">
        <i class="fas fa-edit" style="font-size: 28px;"></i>
    </div>
    <div>
        <h2 id="themeHeader" style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">Edit ECCD Record</h2>
        <p style="margin: 0; font-size: 16px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Update Early Childhood Care details</p>
    </div>
</div>
@endsection

@push(\'styles\')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

:root {
    --theme-light: #fbbf24;
    --theme-dark: #f59e0b;
    --theme-bg: #fef3c7;
    --theme-border: #fde68a;
    --theme-shadow: rgba(245, 158, 11, 0.3);
}

body[data-theme="male"] {
    --theme-light: #3b82f6;
    --theme-dark: #1d4ed8;
    --theme-bg: #eff6ff;
    --theme-border: #bfdbfe;
    --theme-shadow: rgba(29, 78, 216, 0.3);
}

body[data-theme="female"] {
    --theme-light: #ec4899;
    --theme-dark: #be185d;
    --theme-bg: #fdf2f8;
    --theme-border: #fbcfe8;
    --theme-shadow: rgba(190, 24, 93, 0.3);
}

.section-card { border: 2px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; overflow: hidden; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: border-color 0.5s ease; }
.section-header { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 16px 24px; font-weight: 800; color: #334155; font-size: 15px; letter-spacing: 0.5px; text-transform: uppercase; transition: all 0.5s ease; }
.section-body { padding: 24px; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #475569; }
.form-control { width: 100%; border: 2px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; font-size: 14px; transition: border-color 0.2s, box-shadow 0.2s; background: #fff; }
.form-control:focus { border-color: var(--theme-dark); outline: none; box-shadow: 0 0 0 3px var(--theme-border); }

.radio-group-badge { display: flex; gap: 10px; flex-wrap: wrap; }
.radio-badge { position: relative; }
.radio-badge input[type="radio"] { opacity: 0; position: absolute; width: 0; height: 0; }
.radio-badge label { display: inline-block; padding: 8px 24px; border-radius: 50px; font-weight: 700; cursor: pointer; transition: all 0.3s; border: 2px solid transparent; background: #e2e8f0; color: #64748b; margin: 0; font-size: 14px; }
.radio-badge.yes input[type="radio"]:checked + label, .radio-badge.green input[type="radio"]:checked + label { background: #dcfce7; color: #166534; border-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.2); }
.radio-badge.no input[type="radio"]:checked + label, .radio-badge.red input[type="radio"]:checked + label { background: #fee2e2; color: #991b1b; border-color: #ef4444; box-shadow: 0 0 10px rgba(239, 68, 68, 0.2); }

.checkbox-badge { position: relative; display: inline-block; margin-right: 8px; margin-bottom: 8px; }
.checkbox-badge input[type="checkbox"], .checkbox-badge input[type="radio"] { opacity: 0; position: absolute; width: 0; height: 0; }
.checkbox-badge label, .radio-badge label { user-select: none; -webkit-user-select: none; }
.checkbox-badge label { display: inline-block; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; border: 2px solid #cbd5e1; background: #fff; color: #64748b; margin: 0; font-size: 13px; }
.checkbox-badge input[type="checkbox"]:checked + label, .checkbox-badge input[type="radio"]:checked + label { background: #dcfce7; color: #166534; border-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.2); }

.contact-row { display: flex; gap: 10px; margin-bottom: 10px; }
.remove-contact-btn { background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; padding: 0 16px; cursor: pointer; font-weight: bold; }

.theme-icon-text { color: var(--theme-dark); transition: color 0.5s ease; }
.btn-theme { background: var(--theme-dark); border-color: var(--theme-dark); transition: all 0.5s ease; color: #fff; }
.btn-theme:hover { background: var(--theme-light); border-color: var(--theme-light); color: #fff;}

.box-mother { border-color: #fbcfe8; }
.box-mother .section-header { background: #fdf2f8; color: #be185d; border-bottom-color: #fbcfe8; }
.box-father { border-color: #bfdbfe; }
.box-father .section-header { background: #eff6ff; color: #1d4ed8; border-bottom-color: #bfdbfe; }

.form-tab-bar { display: flex; gap: 12px; margin-bottom: 24px; }
.form-tab { flex: 1; padding: 14px; font-weight: 700; border-radius: 10px; font-size: 15px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b; cursor: pointer; transition: all 0.3s; text-align: center; }
.form-tab.active { background: var(--theme-bg, #fef3c7); color: var(--theme-dark, #f59e0b); border-color: var(--theme-border, #fde68a); box-shadow: 0 4px 10px var(--theme-shadow, rgba(245,158,11,0.2)); }
.form-tab:hover:not(.active) { background: #e2e8f0; }

/* Custom discard modal */
.discard-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; }
.discard-overlay.show { display: flex; }
.discard-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
.discard-box h3 { margin: 0 0 12px; font-size: 20px; color: #1e293b; }
.discard-box p { margin: 0 0 24px; color: #64748b; font-size: 14px; }
.discard-box .btn-row { display: flex; gap: 12px; justify-content: center; }
.discard-box .btn-keep { padding: 10px 24px; border-radius: 8px; font-weight: 700; border: 2px solid #e2e8f0; background: #fff; color: #475569; cursor: pointer; }
.discard-box .btn-discard { padding: 10px 24px; border-radius: 8px; font-weight: 700; border: none; background: #ef4444; color: #fff; cursor: pointer; }
</style>
@endpush

@section(\'content\')

<!-- Discard Changes Modal -->
<div class="discard-overlay" id="discardModal">
    <div class="discard-box">
        <h3><i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i> Unsaved Changes</h3>
        <p>You have unsaved changes. Are you sure you want to leave? Your changes will be lost.</p>
        <div class="btn-row">
            <button class="btn-keep" onclick="closeDiscardModal()"><i class="fas fa-edit"></i> Keep Editing</button>
            <button class="btn-discard" onclick="confirmDiscard()"><i class="fas fa-trash"></i> Discard</button>
        </div>
    </div>
</div>

<!-- Form Tabs (outside <form> so they never get disabled) -->
<div class="form-tab-bar">
    <button type="button" id="tab_form1" class="form-tab active" onclick="switchToForm(1)">
        <i class="fas fa-clipboard-list"></i> Form 1: Registration
    </button>
    <button type="button" id="tab_form2" class="form-tab" onclick="switchToForm(2)">
        <i class="fas fa-child"></i> Form 2: Children\'s Profile
    </button>
</div>

<form id="eccdForm" action="{{ route(\'eccd.update\', $record->eccd_id) }}" method="POST" novalidate>
    @csrf
    @method(\'PUT\')

' . $form1 . '

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
            <button type="button" class="btn btn-theme" style="padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 16px; box-shadow: 0 4px 10px var(--theme-shadow);" onclick="switchToForm(2)">Next Form <i class="fas fa-arrow-right ml-2"></i></button>
        </div>
    </div>

' . $form2 . '

        <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
            <button type="button" class="btn btn-outline" style="padding: 12px 24px; font-weight: 700; border-radius: 8px;" onclick="switchToForm(1)"><i class="fas fa-arrow-left mr-2"></i> Previous Form</button>
            <button type="submit" class="btn btn-theme" style="padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 16px; box-shadow: 0 4px 10px var(--theme-shadow); background: #16a34a; border-color: #16a34a;"><i class="fas fa-save mr-2"></i> Save Changes</button>
        </div>
    </div>
</form>
@endsection

@push(\'scripts\')
<script>
' . $js . '

function switchToForm(num) {
    if(num === 2) {
        document.getElementById(\'form1\').style.display = \'none\';
        document.getElementById(\'form2\').style.display = \'block\';
        document.getElementById(\'tab_form1\').classList.remove(\'active\');
        document.getElementById(\'tab_form2\').classList.add(\'active\');

        // Sync data to Form 2
        var ln = document.querySelector(\'input[name="child_last_name"]\');
        if(ln) document.getElementById(\'f2_last_name\').value = ln.value;
        var fn = document.querySelector(\'input[name="child_first_name"]\');
        if(fn) document.getElementById(\'f2_first_name\').value = fn.value;
        var mn = document.querySelector(\'input[name="child_middle_name"]\');
        if(mn) document.getElementById(\'f2_middle_name\').value = mn.value || \'\';
        document.getElementById(\'f2_dob\').value = document.getElementById(\'birthdateInput\').value;
        document.getElementById(\'f2_age\').value = document.getElementById(\'ageInput\').value;
        document.getElementById(\'f2_sex\').value = document.getElementById(\'sexSelect\').value;

        var regChecked = document.querySelector(\'input[name="is_registered"]:checked\');
        if(regChecked) {
            if(regChecked.value === "1") { document.getElementById(\'f2_reg_yes\').checked = true; }
            else { document.getElementById(\'f2_reg_no\').checked = true; }
        }
    } else {
        document.getElementById(\'form2\').style.display = \'none\';
        document.getElementById(\'form1\').style.display = \'block\';
        document.getElementById(\'tab_form2\').classList.remove(\'active\');
        document.getElementById(\'tab_form1\').classList.add(\'active\');
    }
    window.scrollTo(0, 0);
}

// Dirty form tracking
let isDirty = false;
let pendingHref = null;

document.addEventListener(\'DOMContentLoaded\', function() {
    document.querySelectorAll(\'#eccdForm input, #eccdForm select, #eccdForm textarea\').forEach(el => {
        el.addEventListener(\'input\', () => { isDirty = true; });
        el.addEventListener(\'change\', () => { isDirty = true; });
    });

    document.getElementById(\'eccdForm\').addEventListener(\'submit\', () => { isDirty = false; });

    // Intercept back button clicks
    document.querySelectorAll(\'a.btn-outline, a[title="Back"]\').forEach(link => {
        link.addEventListener(\'click\', function(e) {
            if(isDirty) {
                e.preventDefault();
                pendingHref = this.href;
                document.getElementById(\'discardModal\').classList.add(\'show\');
            }
        });
    });
});

function closeDiscardModal() { document.getElementById(\'discardModal\').classList.remove(\'show\'); }
function confirmDiscard() { isDirty = false; if(pendingHref) window.location.href = pendingHref; }
</script>

@include(\'partials.psgc_script\')
@endpush
';

file_put_contents($editPath, $editContent);
echo "edit.blade.php rebuilt successfully.\n";

// Now build show.blade.php from edit, but read-only
$showContent = str_replace(
    ['@section(\'title\', \'Edit ECCD Record\')',
     '<i class="fas fa-edit" style="font-size: 28px;"></i>',
     'Edit ECCD Record</h2>',
     'Update Early Childhood Care details</p>',
     'action="{{ route(\'eccd.update\', $record->eccd_id) }}" method="POST" novalidate>
    @csrf
    @method(\'PUT\')',
     '<!-- Discard Changes Modal -->
<div class="discard-overlay" id="discardModal">',
     '<button type="submit" class="btn btn-theme" style="padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 16px; box-shadow: 0 4px 10px var(--theme-shadow); background: #16a34a; border-color: #16a34a;"><i class="fas fa-save mr-2"></i> Save Changes</button>',
     "// Dirty form tracking\nlet isDirty = false;",
    ],
    ['@section(\'title\', \'View ECCD Record\')',
     '<i class="fas fa-eye" style="font-size: 28px;"></i>',
     'View ECCD Record</h2>',
     'Read-only view of child details</p>',
     'action="#" onsubmit="return false;">',
     '<div style="margin-bottom: 20px;"><a href="{{ route(\'eccd.edit\', $record->eccd_id) }}" class="btn btn-theme" style="font-weight: 700; border-radius: 8px; padding: 10px 24px;"><i class="fas fa-edit mr-2"></i> Edit Record</a></div>

<!-- Discard Changes Modal (hidden in view) -->
<div class="discard-overlay" id="discardModal" style="display:none !important;">',
     '<!-- no save in view mode -->',
     "// View mode - no dirty tracking needed\nlet isDirty = false;",
    ],
    $editContent
);

// Add JS to disable all form inputs after population
$showContent = str_replace(
    "function closeDiscardModal()",
    "// Disable all form inputs for read-only view
setTimeout(function() {
    document.querySelectorAll('#eccdForm input, #eccdForm select, #eccdForm textarea').forEach(function(el) {
        el.disabled = true;
        el.style.cursor = 'not-allowed';
        el.style.opacity = '0.8';
    });
    // Hide add/remove contact buttons inside the form
    document.querySelectorAll('#eccdForm .btn-theme, #eccdForm .remove-contact-btn').forEach(function(btn) {
        if(btn.innerHTML.indexOf('fa-plus') > -1 || btn.innerHTML.indexOf('fa-minus') > -1) {
            btn.style.display = 'none';
        }
    });
}, 500);

function closeDiscardModal()",
    $showContent
);

file_put_contents($showPath, $showContent);
echo "show.blade.php rebuilt successfully.\n";
echo "Done!\n";

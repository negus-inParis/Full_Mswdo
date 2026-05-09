<?php
// Fix the broken JS blocks in edit.blade.php and show.blade.php

foreach (['edit', 'show'] as $type) {
    $path = __DIR__ . "/resources/views/eccd/{$type}.blade.php";
    $c = file_get_contents($path);
    
    // 1. Remove duplicate footer (the old goToPrevForm one before the new switchToForm one)
    $c = preg_replace(
        '/<button type="button" class="btn btn-outline"[^>]*onclick="goToPrevForm\(\)"[^<]*<[^<]*<\/button>\s*\n\s*<button type="submit"[^<]*Save Changes<\/button>\s*\n\s*<\/div>\s*\n\s*<\/div>\s*\n\s*/',
        '',
        $c,
        1
    );
    
    // 2. Fix the broken script block - replace from @push('scripts') to @endif
    $jsReplacement = '@push(\'scripts\')
<script>
@if(isset($record))
document.addEventListener(\'DOMContentLoaded\', function() {
    const recordData = @json($record);

    // Mother tongue Others
    if (recordData.mother_tongue === \'Others\' && recordData.mother_tongue_other) {
        document.getElementById(\'mt_others\').checked = true;
        document.getElementById(\'mt_others_specify\').style.display = \'inline-block\';
        document.getElementById(\'mt_others_specify\').value = recordData.mother_tongue_other;
    }

    // Dynamic contact arrays
    const contactFields = [\'mother_contact_home\', \'mother_contact_work\', \'father_contact_home\', \'father_contact_work\'];
    contactFields.forEach(key => {
        if (recordData[key]) {
            let numbers = recordData[key].split(\', \');
            let wrappers = {
                \'mother_contact_home\': \'motherHomeWrapper\',
                \'mother_contact_work\': \'motherWorkWrapper\',
                \'father_contact_home\': \'fatherHomeWrapper\',
                \'father_contact_work\': \'fatherWorkWrapper\'
            };
            
            let wrapper = document.getElementById(wrappers[key]);
            if(!wrapper) return;
            wrapper.innerHTML = \'\';
            numbers.forEach((num, i) => {
                const div = document.createElement(\'div\');
                div.className = \'contact-row\';
                if(i === 0) {
                    div.innerHTML = \'<input type="text" name="\' + key + \'[]" class="form-control" value="\' + num + \'"><button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow(\\\'\' + wrappers[key] + \'\\\', \\\'\' + key + \'[]\\\')">\' + \'<i class="fas fa-plus"></i></button>\';
                } else {
                    div.innerHTML = \'<input type="text" name="\' + key + \'[]" class="form-control" value="\' + num + \'"><button type="button" class="remove-contact-btn" onclick="this.parentElement.remove()"><i class="fas fa-minus"></i></button>\';
                }
                wrapper.appendChild(div);
            });
        }
    });

    // PSGC Map values
    document.getElementById(\'regionName\').value = recordData.region_name || \'\';
    document.getElementById(\'provinceName\').value = recordData.province_name || \'\';
    document.getElementById(\'cityName\').value = recordData.municipality_name || \'\';
    document.getElementById(\'barangayName\').value = recordData.child_barangay || \'\';

    // Form 2 fields
    var bo = document.querySelector(\'input[name="birth_order"]\');
    if(bo) bo.value = recordData.birth_order || \'\';
    var od = document.querySelector(\'input[name="other_dialects"]\');
    if(od) od.value = recordData.other_dialects || \'\';
    var hc = document.querySelector(\'input[name="height_cm"]\');
    if(hc) hc.value = recordData.height_cm || \'\';
    var wk = document.querySelector(\'input[name="weight_kg"]\');
    if(wk) wk.value = recordData.weight_kg || \'\';

    // Place of birth
    if(recordData.place_of_birth_type) {
        document.querySelectorAll(\'input[name="place_of_birth_type"]\').forEach(r => { if(r.value === recordData.place_of_birth_type) r.checked = true; });
    }
    // Mother tongue radio
    if(recordData.mother_tongue && recordData.mother_tongue !== \'Others\') {
        document.querySelectorAll(\'input[name="mother_tongue"]\').forEach(r => { if(r.value === recordData.mother_tongue) r.checked = true; });
    }
    // Child has items
    if(recordData.child_has_items) {
        recordData.child_has_items.split(\', \').forEach(item => {
            var cb = document.querySelector(\'input[name="child_has_items[]"][value="\' + item + \'"]\');
            if(cb) cb.checked = true;
            if(item === \'Others\') document.getElementById(\'has_others_specify\').style.display = \'inline-block\';
        });
    }
    // Vaccination
    [\'vac_bcg\',\'vac_dpt\',\'vac_polio\',\'vac_hepa\',\'vac_measles\',\'vac_others\'].forEach(v => {
        if(recordData[v]) {
            document.querySelectorAll(\'input[name="\'+v+\'"]\').forEach(r => { if(r.value === recordData[v]) r.checked = true; });
        }
    });
    // Physical attributes
    if(recordData.physical_deformity) {
        recordData.physical_deformity.split(\', \').forEach(d => {
            var cb = document.querySelector(\'input[name="physical_deformity[]"][value="\'+d+\'"]\');
            if(cb) cb.checked = true;
        });
    }
    if(recordData.problems_with) {
        recordData.problems_with.split(\', \').forEach(p => {
            var cb = document.querySelector(\'input[name="problems_with[]"][value="\'+p+\'"]\');
            if(cb) cb.checked = true;
        });
    }
    if(recordData.is_left_handed !== null) {
        document.querySelectorAll(\'input[name="is_left_handed"]\').forEach(r => { if(r.value == recordData.is_left_handed) r.checked = true; });
    }

    // Trigger theme update
    changeTheme(recordData.child_sex);
';

    // For show mode, add the disable-all block
    if ($type === 'show') {
        $jsReplacement .= '
    // Disable all form inputs for read-only
    document.querySelectorAll(\'#eccdForm input, #eccdForm select, #eccdForm textarea\').forEach(el => {
        el.disabled = true;
        el.style.cursor = \'not-allowed\';
        el.style.opacity = \'0.8\';
    });
    document.querySelectorAll(\'#eccdForm .btn-theme, #eccdForm .remove-contact-btn\').forEach(btn => {
        if(btn.innerHTML.indexOf(\'fa-plus\') > -1 || btn.innerHTML.indexOf(\'fa-minus\') > -1) {
            btn.style.display = \'none\';
        }
    });
';
    }

    $jsReplacement .= '});
@endif

';

    // Replace the broken block: from "@push('scripts')" + "<script>" up to and including "@endif"
    $c = preg_replace(
        "/@push\('scripts'\)\s*\n<script>\s*\n\s*if \(recordData\.mother_tongue.*?@endif/s",
        $jsReplacement,
        $c,
        1
    );
    
    file_put_contents($path, $c);
    echo "{$type}.blade.php fixed. Size: " . strlen($c) . "\n";
}

echo "Done!\n";

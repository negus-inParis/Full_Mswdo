<script>
// ========== Smart Dirty Form Tracking ==========
var originalFormState = '';
var pendingHref = null;
var isSubmitting = false;
var formIsDirty = false; // explicit flag

function serializeForm() {
    var form = document.getElementById('seniorForm');
    if (!form) return '';
    var data = new FormData(form);
    var parts = [];
    for (var pair of data.entries()) {
        if (pair[0] === '_token' || pair[0] === '_method') continue;
        parts.push(pair[0] + '=' + pair[1]);
    }
    form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(function(el) {
        parts.push(el.name + ':' + el.checked);
    });
    return parts.sort().join('&');
}

function isFormDirty() {
    return formIsDirty;
}

function markDirty() {
    formIsDirty = true;
}

function handleBack() {
    if (isFormDirty()) {
        pendingHref = '{{ route("senior.index") }}';
        document.getElementById('discardModal').classList.add('show');
    } else {
        window.location.href = '{{ route("senior.index") }}';
    }
}

function closeDiscardModal() { document.getElementById('discardModal').classList.remove('show'); }
function confirmDiscard() {
    isSubmitting = true;
    formIsDirty = false;
    if (pendingHref) window.location.href = pendingHref;
}

// ========== Theme Switching ==========
function changeTheme(sex) {
    markDirty();
    if (sex === 'Male') document.body.setAttribute('data-theme', 'male');
    else if (sex === 'Female') document.body.setAttribute('data-theme', 'female');
    else document.body.removeAttribute('data-theme');
    requestAnimationFrame(function() { requestAnimationFrame(function() {
        var icon = document.getElementById('themeIcon');
        if (icon) {
            var cs = getComputedStyle(document.body);
            icon.style.backgroundColor = cs.getPropertyValue('--sc-primary').trim();
            icon.style.boxShadow = '0 4px 15px ' + cs.getPropertyValue('--sc-shadow').trim();
        }
    }); });
}

// ========== MM/DD/YYYY Date Input ==========
function formatDateInput(input) {
    var v = input.value.replace(/\D/g, '');
    if (v.length > 2) v = v.slice(0,2) + '/' + v.slice(2);
    if (v.length > 5) v = v.slice(0,5) + '/' + v.slice(5,9);
    input.value = v;
}

function calculateAge() {
    var val = document.getElementById('birthdateInput').value;
    if (!val || val.length < 10) return;
    var parts = val.split('/');
    if (parts.length !== 3) return;
    var dob = new Date(parts[2], parts[0]-1, parts[1]);
    if (isNaN(dob.getTime())) return;
    var today = new Date(), age = today.getFullYear() - dob.getFullYear();
    var m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    document.getElementById('ageInput').value = age < 0 ? 0 : age;
}

// ========== Dynamic Table Rows ==========
var famCount = document.querySelectorAll('#familyTable tr').length || 4;
function addFamilyRow() {
    var tbody = document.getElementById('familyTable');
    var tr = document.createElement('tr');
    tr.innerHTML = '<td><input type="text" name="family['+famCount+'][name]" placeholder="Full Name"></td><td><input type="number" name="family['+famCount+'][age]" style="width:100%;"></td><td><select name="family['+famCount+'][sex]" style="width:100%;"><option value=""></option><option value="Male">Male</option><option value="Female">Female</option></select></td><td><input type="text" name="family['+famCount+'][status]"></td><td><input type="text" name="family['+famCount+'][relationship]"></td><td><input type="text" name="family['+famCount+'][education]"></td><td style="text-align:center"><button type="button" class="btn-remove-row" onclick="this.closest(\'tr\').remove();markDirty();"><i class="fas fa-times"></i></button></td>';
    tbody.appendChild(tr);
    famCount++;
    markDirty();
}

var orgCount = document.querySelectorAll('#orgTable tr').length || 3;
function addOrgRow() {
    var tbody = document.getElementById('orgTable');
    var tr = document.createElement('tr');
    tr.innerHTML = '<td><input type="text" name="orgs['+orgCount+'][name]"></td><td><input type="text" name="orgs['+orgCount+'][position]"></td><td><input type="text" name="orgs['+orgCount+'][period]"></td><td style="text-align:center"><button type="button" class="btn-remove-row" onclick="this.closest(\'tr\').remove();markDirty();"><i class="fas fa-times"></i></button></td>';
    tbody.appendChild(tr);
    orgCount++;
    markDirty();
}

// ========== Height/Weight Combiner ==========
function combineHeightWeight() {
    var hVal = document.getElementById('height_val');
    var hUnit = document.getElementById('height_unit');
    var hidH = document.getElementById('hiddenHeight');
    if (hVal && hUnit && hidH) hidH.value = hVal.value ? (hVal.value + ' ' + hUnit.value) : '';
    var wVal = document.getElementById('weight_val');
    var wUnit = document.getElementById('weight_unit');
    var hidW = document.getElementById('hiddenWeight');
    if (wVal && wUnit && hidW) hidW.value = wVal.value ? (wVal.value + ' ' + wUnit.value) : '';
}

// ========== Address Combiner ==========
function combineAddress() {
    var purok = document.querySelector('input[name="purok"]');
    var brgy = document.getElementById('barangayName');
    var city = document.getElementById('cityName');
    var prov = document.getElementById('provinceName');
    var reg = document.getElementById('regionName');
    var full = document.getElementById('fullAddress');
    if (purok && brgy && city && prov && reg && full) {
        full.value = purok.value + ', ' + brgy.value + ', ' + city.value + ', ' + prov.value + ', ' + reg.value;
    }
}

// ========== PWD-Style Validation (scroll + red highlight) ==========
function highlightInvalidFields(form) {
    var invalidFields = form.querySelectorAll('input:invalid, select:invalid, textarea:invalid');
    var firstTarget = null;
    invalidFields.forEach(function(field) {
        field.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
        field.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.2)';
        field.style.borderColor = '#ef4444';
        var clearFn = function() {
            if (field.checkValidity()) {
                field.style.boxShadow = '';
                field.style.borderColor = '';
                field.removeEventListener('input', clearFn);
                field.removeEventListener('change', clearFn);
            }
        };
        field.addEventListener('input', clearFn);
        field.addEventListener('change', clearFn);
        if (!firstTarget) firstTarget = field;
    });
    return firstTarget;
}

function showTooltip(el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    var old = document.getElementById('validationTooltip');
    if (old) old.remove();
    document.body.insertAdjacentHTML('beforeend', '<div id="validationTooltip" style="position:absolute;background:#ef4444;color:#fff;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:700;z-index:10000;box-shadow:0 4px 15px rgba(239,68,68,0.4);pointer-events:none;opacity:0;transform:translateY(10px);transition:all 0.3s ease;"><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i> Please fill this out</div>');
    var tip = document.getElementById('validationTooltip');
    var rect = el.getBoundingClientRect();
    tip.style.top = (rect.top + window.scrollY - 40) + 'px';
    tip.style.left = (rect.left + window.scrollX) + 'px';
    requestAnimationFrame(function() { tip.style.opacity = '1'; tip.style.transform = 'translateY(0)'; });
    setTimeout(function() { if(tip) { tip.style.opacity = '0'; setTimeout(function() { tip.remove(); }, 300); } }, 3500);
}

// ========== INIT ==========
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('seniorForm');
    if (!form) return;

    // Listen for ANY input/change on the form to mark dirty
    form.addEventListener('input', function() { formIsDirty = true; });
    form.addEventListener('change', function() { formIsDirty = true; });

    // *** BEFOREUNLOAD — Browser "Leave site?" popup ***
    window.addEventListener('beforeunload', function(e) {
        if (!isSubmitting && formIsDirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Intercept sidebar/nav link clicks
    document.querySelectorAll('a[href]').forEach(function(link) {
        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:') || link.closest('#seniorForm') || link.closest('.validation-overlay')) return;
        link.addEventListener('click', function(ev) {
            if (!isSubmitting && formIsDirty) {
                ev.preventDefault();
                pendingHref = href;
                document.getElementById('discardModal').classList.add('show');
            }
        });
    });

    // Theme init
    var sexSelect = document.getElementById('sexSelect');
    if (sexSelect && sexSelect.value) {
        if (sexSelect.value === 'Male') document.body.setAttribute('data-theme', 'male');
        else if (sexSelect.value === 'Female') document.body.setAttribute('data-theme', 'female');
        // Don't call changeTheme() — that would mark dirty on page load
        var icon = document.getElementById('themeIcon');
        if (icon) {
            var cs = getComputedStyle(document.body);
            icon.style.backgroundColor = cs.getPropertyValue('--sc-primary').trim();
            icon.style.boxShadow = '0 4px 15px ' + cs.getPropertyValue('--sc-shadow').trim();
        }
    }

    var birthdateVal = document.getElementById('birthdateInput');
    if (birthdateVal && birthdateVal.value) calculateAge();

    // Form submit: PWD-style validate + combine hidden fields
    form.addEventListener('submit', function(e) {
        var firstInvalid = highlightInvalidFields(this);
        if (firstInvalid) {
            e.preventDefault();
            showTooltip(firstInvalid);
            return false;
        }
        isSubmitting = true;
        formIsDirty = false;
        combineHeightWeight();
        combineAddress();
    });

    // Reset dirty flag AFTER everything loads (PSGC cascade etc.)
    // formIsDirty starts as false, so no need to snapshot
});
</script>

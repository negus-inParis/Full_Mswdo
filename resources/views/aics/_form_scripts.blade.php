<script>
var formIsDirty = false;
var isSubmitting = false;
var pendingHref = null;

function markDirty() { formIsDirty = true; }

function handleBack() {
    if (formIsDirty) {
        pendingHref = '{{ route("aics.index") }}';
        document.getElementById('discardModal').classList.add('show');
    } else {
        window.location.href = '{{ route("aics.index") }}';
    }
}
function closeDiscardModal() { document.getElementById('discardModal').classList.remove('show'); }
function confirmDiscard() {
    isSubmitting = true;
    formIsDirty = false;
    if (pendingHref) window.location.href = pendingHref;
}

// PWD-style validation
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

// Dynamic family rows
var famCount = document.querySelectorAll('#familyTable tr').length || 3;
function addFamilyRow() {
    var tbody = document.getElementById('familyTable');
    var tr = document.createElement('tr');
    tr.innerHTML = '<td><input type="text" name="family['+famCount+'][last_name]" placeholder="Last Name"></td><td><input type="text" name="family['+famCount+'][first_name]" placeholder="First Name"></td><td><input type="text" name="family['+famCount+'][middle_name]" placeholder="Middle"></td><td><select name="family['+famCount+'][relationship]"><option value="">Select</option><option>Spouse</option><option>Son</option><option>Daughter</option><option>Mother</option><option>Father</option><option>Brother</option><option>Sister</option><option>Other</option></select></td><td><select name="family['+famCount+'][sex]"><option value="">-</option><option>Male</option><option>Female</option></select></td><td><input type="date" name="family['+famCount+'][birth_date]"></td><td><input type="text" name="family['+famCount+'][occupation]" placeholder="Occupation"></td><td style="text-align:center"><button type="button" class="btn-remove-row" onclick="this.closest(\'tr\').remove();markDirty();"><i class="fas fa-times"></i></button></td>';
    tbody.appendChild(tr);
    famCount++;
    markDirty();
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('aicsForm');
    if (!form) return;

    form.addEventListener('input', function() { formIsDirty = true; });
    form.addEventListener('change', function() { formIsDirty = true; });

    // beforeunload — browser "Leave site?" popup
    window.addEventListener('beforeunload', function(e) {
        if (!isSubmitting && formIsDirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Intercept sidebar nav clicks
    document.querySelectorAll('a[href]').forEach(function(link) {
        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:') || link.closest('#aicsForm') || link.closest('.validation-overlay')) return;
        link.addEventListener('click', function(ev) {
            if (!isSubmitting && formIsDirty) {
                ev.preventDefault();
                pendingHref = href;
                document.getElementById('discardModal').classList.add('show');
            }
        });
    });

    // Form submit: validate + prevent unload
    form.addEventListener('submit', function(e) {
        var firstInvalid = highlightInvalidFields(this);
        if (firstInvalid) {
            e.preventDefault();
            showTooltip(firstInvalid);
            return false;
        }
        isSubmitting = true;
        formIsDirty = false;
    });
});
</script>

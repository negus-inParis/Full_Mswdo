// ==================================
// TOAST — MapLibre-compatible
// ==================================
function showMapToast(msg, type) {
    var toast = document.getElementById('mapToast');
    var icon = toast.querySelector('.toast-icon i');
    document.getElementById('mapToastMsg').textContent = msg;
    toast.className = 'map-toast ' + type;
    icon.className = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
    toast.classList.add('show');
    setTimeout(function() { toast.classList.remove('show'); }, 3500);
}

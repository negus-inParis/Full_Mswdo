/**
 * ============================================================================
 * IMAGE EDITOR MODULE — Programs & Events
 * ============================================================================
 * Provides drag-to-reposition for banner and cover images.
 * Stores position as {x: 0-100, y: 0-100} percentages.
 *
 * Usage:
 *   PgmImageEditor.init('banner', { container, input, fileInput, positionInput })
 *   PgmImageEditor.init('cover',  { container, input, fileInput, positionInput })
 * ============================================================================
 */
window.PgmImageEditor = (function () {
    'use strict';

    // Registry of editor instances
    var editors = {};

    /**
     * Initialize an image editor for a given slot ('banner' or 'cover').
     *
     * @param {string} key      Unique key for this editor
     * @param {Object} config   Configuration object
     *   - container:     {HTMLElement} The preview container div
     *   - fileInput:     {HTMLElement} The hidden file input
     *   - positionInput: {HTMLElement} Hidden input for storing JSON position
     *   - uploadArea:    {HTMLElement} The clickable upload area
     *   - existingUrl:   {string|null} URL of existing image (for edit page)
     *   - existingPos:   {Object|null} Existing position {x, y}
     */
    function init(key, config) {
        var editor = {
            key: key,
            container: config.container,
            fileInput: config.fileInput,
            positionInput: config.positionInput,
            uploadArea: config.uploadArea,
            imageEl: null,
            isDragging: false,
            startX: 0,
            startY: 0,
            startObjX: 50,
            startObjY: 50,
            posX: 50,
            posY: 50,
            imageNaturalW: 0,
            imageNaturalH: 0,
            loaded: false,
        };

        // Load existing position if available
        if (config.existingPos) {
            editor.posX = config.existingPos.x || 50;
            editor.posY = config.existingPos.y || 50;
        }

        // Load existing image if available (edit page)
        if (config.existingUrl) {
            _showPreview(editor, config.existingUrl);
        }

        // Click to upload
        if (config.uploadArea) {
            config.uploadArea.addEventListener('click', function () {
                config.fileInput.click();
            });
        }

        // File selected
        config.fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    editor.posX = 50;
                    editor.posY = 50;
                    _showPreview(editor, e.target.result);
                    _updatePosition(editor);
                    // Mark form as dirty
                    if (window.PgmFormProtection) {
                        window.PgmFormProtection.markDirty();
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        editors[key] = editor;
        return editor;
    }

    /**
     * Display the image preview and enable drag-to-reposition.
     */
    function _showPreview(editor, src) {
        var container = editor.container;

        // Clear previous content
        container.innerHTML = '';
        container.classList.add('pgmc-img-active');

        // Create image element
        var img = document.createElement('img');
        img.src = src;
        img.className = 'pgmc-img-preview';
        img.draggable = false;
        img.style.objectPosition = editor.posX + '% ' + editor.posY + '%';

        // Drag hint overlay
        var hint = document.createElement('div');
        hint.className = 'pgmc-img-hint';
        hint.innerHTML = '<i class="fas fa-arrows-alt"></i> Drag to reposition';

        container.appendChild(img);
        container.appendChild(hint);
        editor.imageEl = img;
        editor.loaded = true;

        // Get natural dimensions once loaded
        img.onload = function () {
            editor.imageNaturalW = img.naturalWidth;
            editor.imageNaturalH = img.naturalHeight;
        };

        // ---- Drag events ----
        container.addEventListener('mousedown', function (e) { _onDragStart(editor, e); });
        container.addEventListener('touchstart', function (e) { _onDragStart(editor, e); }, { passive: false });
        document.addEventListener('mousemove', function (e) { _onDragMove(editor, e); });
        document.addEventListener('touchmove', function (e) { _onDragMove(editor, e); }, { passive: false });
        document.addEventListener('mouseup', function () { _onDragEnd(editor); });
        document.addEventListener('touchend', function () { _onDragEnd(editor); });
    }

    function _onDragStart(editor, e) {
        if (!editor.loaded) return;
        e.preventDefault();
        editor.isDragging = true;
        editor.container.classList.add('pgmc-img-dragging');

        var point = e.touches ? e.touches[0] : e;
        editor.startX = point.clientX;
        editor.startY = point.clientY;
        editor.startObjX = editor.posX;
        editor.startObjY = editor.posY;
    }

    function _onDragMove(editor, e) {
        if (!editor.isDragging) return;
        e.preventDefault();

        var point = e.touches ? e.touches[0] : e;
        var dx = point.clientX - editor.startX;
        var dy = point.clientY - editor.startY;

        // Convert pixel delta to percentage (relative to container size)
        var containerRect = editor.container.getBoundingClientRect();
        var pctX = (dx / containerRect.width) * 100;
        var pctY = (dy / containerRect.height) * 100;

        // Invert: dragging right moves the image LEFT (object-position decreases)
        var newX = Math.max(0, Math.min(100, editor.startObjX - pctX));
        var newY = Math.max(0, Math.min(100, editor.startObjY - pctY));

        editor.posX = Math.round(newX * 10) / 10;
        editor.posY = Math.round(newY * 10) / 10;

        editor.imageEl.style.objectPosition = editor.posX + '% ' + editor.posY + '%';
    }

    function _onDragEnd(editor) {
        if (!editor.isDragging) return;
        editor.isDragging = false;
        editor.container.classList.remove('pgmc-img-dragging');
        _updatePosition(editor);
    }

    /**
     * Write position data to the hidden input.
     */
    function _updatePosition(editor) {
        if (editor.positionInput) {
            editor.positionInput.value = JSON.stringify({
                x: editor.posX,
                y: editor.posY
            });
        }
    }

    /**
     * Get the current position for an editor.
     */
    function getPosition(key) {
        if (editors[key]) {
            return { x: editors[key].posX, y: editors[key].posY };
        }
        return { x: 50, y: 50 };
    }

    return { init: init, getPosition: getPosition };
})();

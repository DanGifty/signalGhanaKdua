window.initMobileFilters = function(tableId) {
    var offcanvasId = 'mobileFilters' + tableId;
    var applyBtnId = 'apply-filters-' + tableId;
    var clearBtnId = 'clear-filters-' + tableId;
    var formId = 'mobile-filters-form-' + tableId;

    function getDataTableInstance() {
        if (window.LaravelDataTables && window.LaravelDataTables[tableId]) {
            return window.LaravelDataTables[tableId];
        }
        return null;
    }

    function getColumnIndexByName(dt, colName) {
        var idx = dt.settings()[0].aoColumns.findIndex(function(col) {
            return col.data === colName || col.name === colName;
        });
        return idx;
    }

    function closeOffcanvas() {
        var offcanvasEl = document.getElementById(offcanvasId);
        if (offcanvasEl && offcanvasEl.classList.contains('show') && typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
            var bsOffcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
            bsOffcanvas.hide();
            setTimeout(function() {
                document.querySelectorAll('.offcanvas-backdrop, .modal-backdrop').forEach(function(el) {
                    el.parentNode.removeChild(el);
                });
                document.body.classList.remove('offcanvas-backdrop', 'modal-open');
                document.body.style.overflow = '';
            }, 400);
        }
    }

    function attachFilterHandlers() {
        var dt = getDataTableInstance();
        if (!dt) return;
        var form = document.getElementById(formId);
        if (!form) return;

        var newApplyBtn = document.getElementById(applyBtnId);
        var newClearBtn = document.getElementById(clearBtnId);
        if (!newApplyBtn || !newClearBtn) return;
        newApplyBtn.onclick = null;
        newClearBtn.onclick = null;

        newApplyBtn.addEventListener('click', function() {
            var inputs = form.querySelectorAll('input[data-column]');
            inputs.forEach(function(input) {
                var colName = input.getAttribute('data-column');
                var val = input.value;
                var colIdx = getColumnIndexByName(dt, colName);
                if (colIdx !== -1) {
                    dt.column(colIdx).search(val);
                }
            });
            dt.draw();
        });

        newClearBtn.addEventListener('click', function() {
            var inputs = form.querySelectorAll('input[data-column]');
            inputs.forEach(function(input) {
                input.value = '';
                var colName = input.getAttribute('data-column');
                var colIdx = getColumnIndexByName(dt, colName);
                if (colIdx !== -1) {
                    dt.column(colIdx).search('');
                }
            });
            dt.draw();
        });

        dt.on('draw', function() {
            closeOffcanvas();
            // Always expand all child rows (+ icon) after search/filter
            var api = dt;
            api.rows().every(function() {
                if (!this.child.isShown()) {
                    this.child.show();
                    this.nodes().to$().addClass('shown');
                }
            });
        });
    }

    // Wait for DataTable to be ready
    var dtReadyInterval = setInterval(function() {
        var dt = getDataTableInstance();
        if (dt && dt.settings()[0]._bInitComplete) {
            clearInterval(dtReadyInterval);
            attachFilterHandlers();
        }
    }, 100);
};
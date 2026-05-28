<style>
    .room-feats { display: flex; flex-direction: column; gap: 0.5rem; margin: 0.4rem 0 0.6rem; }
    .room-feat__row { display: flex; gap: 0.5rem; align-items: center; }
    .room-feat__row select { flex: 0 0 200px; }
    .room-feat__row input[type="text"] { flex: 1; }
    .room-feat__remove { flex: 0 0 auto; width: 32px; height: 32px; border-radius: 8px; background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1; border: 0; cursor: pointer; }
    .room-feat__remove:hover { background: #ecdede; }
</style>
<script>
(function () {
    var esc = function (s) { return (s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;'); };

    // Cada formulario de habitación gestiona su propio repetidor de características,
    // de forma independiente (el icono se replica entre los idiomas de ESA habitación).
    document.querySelectorAll('[data-room-form]').forEach(function (form) {
        var lists = form.querySelectorAll('[data-rfeat-list]');
        if (!lists.length) return;
        var firstSelect = form.querySelector('[data-rfeat-icon]');
        var iconOptionsHtml = firstSelect ? firstSelect.innerHTML : '<option value=""></option>';

        function buildRow(name, idx, icon, text) {
            var row = document.createElement('div');
            row.className = 'room-feat__row';
            row.innerHTML =
                '<select data-rfeat-icon name="' + name + '[' + idx + '][icon]">' + iconOptionsHtml + '</select>' +
                '<input type="text" name="' + name + '[' + idx + '][text]" value="' + esc(text) + '" placeholder="Ej: Wifi gratuito" maxlength="200">' +
                '<button type="button" class="room-feat__remove" aria-label="quitar">×</button>';
            if (icon) { var s = row.querySelector('select'); if (s) s.value = icon; }
            return row;
        }
        function rowIndex(row) { return Array.prototype.indexOf.call(row.parentNode.children, row); }
        function addAll() {
            lists.forEach(function (list) {
                var n = list.querySelectorAll('.room-feat__row').length;
                list.appendChild(buildRow(list.getAttribute('data-rfeat-name'), n, '', ''));
            });
        }
        function removeAt(i) {
            lists.forEach(function (list) {
                var rows = list.querySelectorAll('.room-feat__row');
                if (rows[i]) rows[i].remove();
                if (!list.querySelectorAll('.room-feat__row').length) list.appendChild(buildRow(list.getAttribute('data-rfeat-name'), 0, '', ''));
            });
        }
        function mirrorIcon(i, value) {
            lists.forEach(function (list) {
                var row = list.querySelectorAll('.room-feat__row')[i];
                if (row) { var s = row.querySelector('[data-rfeat-icon]'); if (s) s.value = value; }
            });
        }
        lists.forEach(function (list) {
            list.addEventListener('change', function (e) {
                if (e.target.matches('[data-rfeat-icon]')) mirrorIcon(rowIndex(e.target.closest('.room-feat__row')), e.target.value);
            });
            list.addEventListener('click', function (e) {
                if (e.target.matches('.room-feat__remove')) removeAt(rowIndex(e.target.closest('.room-feat__row')));
            });
        });
        form.querySelectorAll('[data-rfeat-add]').forEach(function (b) { b.addEventListener('click', addAll); });

        // Al cargar: iguala nº de filas e iconos al del primer idioma, conservando los textos de cada uno.
        var SRC = lists[0];
        var srcRows = SRC.querySelectorAll('.room-feat__row');
        var count = srcRows.length;
        var icons = Array.prototype.map.call(srcRows, function (r) { var s = r.querySelector('[data-rfeat-icon]'); return s ? s.value : ''; });
        lists.forEach(function (list) {
            if (list === SRC) return;
            var name = list.getAttribute('data-rfeat-name');
            var texts = Array.prototype.map.call(list.querySelectorAll('.room-feat__row input[type=text]'), function (i) { return i.value; });
            list.innerHTML = '';
            for (var k = 0; k < Math.max(count, 1); k++) list.appendChild(buildRow(name, k, icons[k] || '', texts[k] || ''));
        });
    });
})();
</script>

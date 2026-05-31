{{-- Modal "Comprobar disponibilidad": solo se incluye cuando el botón está en modo
     modal y hay una URL base de Booking. Arma la búsqueda y abre la plataforma. --}}
@php $r = $reserve ?? []; @endphp
@if(($r['mode'] ?? null) === 'modal' && ! empty($r['bookingBase']))
    @php
        $loc = $currentLocale ?? 'es';
        $M = [
            'es' => ['title' => 'Comprueba la disponibilidad', 'checkin' => 'Entrada', 'checkout' => 'Salida', 'adults' => 'Adultos', 'children' => 'Niños', 'childAge' => 'Edad niño', 'years' => 'años', 'submit' => 'Comprobar disponibilidad', 'close' => 'Cerrar', 'dateErr' => 'La fecha de salida debe ser posterior a la de entrada.'],
            'en' => ['title' => 'Check availability', 'checkin' => 'Check-in', 'checkout' => 'Check-out', 'adults' => 'Adults', 'children' => 'Children', 'childAge' => 'Child age', 'years' => 'yrs', 'submit' => 'Check availability', 'close' => 'Close', 'dateErr' => 'Check-out must be after check-in.'],
            'it' => ['title' => 'Verifica la disponibilità', 'checkin' => 'Check-in', 'checkout' => 'Check-out', 'adults' => 'Adulti', 'children' => 'Bambini', 'childAge' => 'Età bambino', 'years' => 'anni', 'submit' => 'Verifica disponibilità', 'close' => 'Chiudi', 'dateErr' => 'Il check-out deve essere dopo il check-in.'],
            'fr' => ['title' => 'Vérifier la disponibilité', 'checkin' => 'Arrivée', 'checkout' => 'Départ', 'adults' => 'Adultes', 'children' => 'Enfants', 'childAge' => 'Âge enfant', 'years' => 'ans', 'submit' => 'Vérifier la disponibilité', 'close' => 'Fermer', 'dateErr' => 'Le départ doit être après l’arrivée.'],
            'de' => ['title' => 'Verfügbarkeit prüfen', 'checkin' => 'Anreise', 'checkout' => 'Abreise', 'adults' => 'Erwachsene', 'children' => 'Kinder', 'childAge' => 'Alter Kind', 'years' => 'J.', 'submit' => 'Verfügbarkeit prüfen', 'close' => 'Schließen', 'dateErr' => 'Die Abreise muss nach der Anreise liegen.'],
            'nl' => ['title' => 'Beschikbaarheid bekijken', 'checkin' => 'Aankomst', 'checkout' => 'Vertrek', 'adults' => 'Volwassenen', 'children' => 'Kinderen', 'childAge' => 'Leeftijd kind', 'years' => 'jr', 'submit' => 'Beschikbaarheid bekijken', 'close' => 'Sluiten', 'dateErr' => 'Vertrek moet na aankomst zijn.'],
            'pt' => ['title' => 'Ver disponibilidade', 'checkin' => 'Entrada', 'checkout' => 'Saída', 'adults' => 'Adultos', 'children' => 'Crianças', 'childAge' => 'Idade criança', 'years' => 'anos', 'submit' => 'Ver disponibilidade', 'close' => 'Fechar', 'dateErr' => 'A saída deve ser depois da entrada.'],
        ];
        $t = $M[$loc] ?? $M['es'];
    @endphp
    <div class="b-avail" data-availability hidden
         data-booking-base="{{ $r['bookingBase'] }}"
         data-str-childage="{{ $t['childAge'] }}" data-str-years="{{ $t['years'] }}" data-str-dateerr="{{ $t['dateErr'] }}">
        <div class="b-avail__overlay" data-availability-close></div>
        <div class="b-avail__box" role="dialog" aria-modal="true" aria-label="{{ $t['title'] }}">
            <button type="button" class="b-avail__x" data-availability-close aria-label="{{ $t['close'] }}">&times;</button>
            <p class="b-avail__title">{{ $t['title'] }}</p>
            <div class="b-avail__row">
                <label class="b-avail__field"><span>{{ $t['checkin'] }}</span><input type="date" data-av-checkin></label>
                <label class="b-avail__field"><span>{{ $t['checkout'] }}</span><input type="date" data-av-checkout></label>
            </div>
            <div class="b-avail__row">
                <label class="b-avail__field"><span>{{ $t['adults'] }}</span><input type="number" min="1" max="30" value="2" data-av-adults></label>
                <label class="b-avail__field"><span>{{ $t['children'] }}</span><input type="number" min="0" max="10" value="0" data-av-children></label>
            </div>
            <div class="b-avail__ages" data-av-ages hidden></div>
            <p class="b-avail__err" data-av-err hidden></p>
            <button type="button" class="b-btn b-btn--primary b-btn--lg b-avail__submit" data-av-submit>{{ $t['submit'] }}</button>
        </div>
    </div>

    <style @nonce>
        .b-avail{position:fixed;inset:0;z-index:1000;display:flex;align-items:center;justify-content:center;padding:1rem}
        .b-avail[hidden]{display:none}
        .b-avail__overlay{position:absolute;inset:0;background:rgba(20,22,28,.55)}
        .b-avail__box{position:relative;background:#fff;border-radius:16px;max-width:460px;width:100%;padding:1.8rem;box-shadow:0 30px 80px -20px rgba(0,0,0,.5);max-height:92vh;overflow:auto}
        .b-avail__x{position:absolute;top:.5rem;right:.8rem;border:0;background:transparent;font-size:1.8rem;line-height:1;cursor:pointer;color:#8a8f98}
        .b-avail__title{margin:0 0 1.1rem;font-size:1.25rem;font-weight:700;color:#1a1d24}
        .b-avail__row{display:flex;gap:.8rem;margin-bottom:.9rem}
        .b-avail__field{flex:1;display:flex;flex-direction:column;gap:.3rem;font-size:.82rem;font-weight:600;color:#4a4a4a}
        .b-avail__field input{font:inherit;padding:.6rem .7rem;border:1px solid #dcd8cf;border-radius:8px;width:100%}
        .b-avail__ages{display:grid;grid-template-columns:1fr 1fr;gap:.6rem;margin-bottom:.9rem}
        .b-avail__ages[hidden]{display:none}
        .b-avail__age{display:flex;flex-direction:column;gap:.3rem;font-size:.78rem;font-weight:600;color:#4a4a4a}
        .b-avail__age select{font:inherit;padding:.5rem;border:1px solid #dcd8cf;border-radius:8px}
        .b-avail__err{color:#b2342b;font-size:.85rem;margin:.2rem 0 .8rem}
        .b-avail__err[hidden]{display:none}
        .b-avail__submit{width:100%;justify-content:center;margin-top:.3rem}
    </style>

    <script @nonce>
    (function () {
        const root = document.querySelector('[data-availability]');
        if (!root) return;
        const base = root.getAttribute('data-booking-base');
        const sChildAge = root.getAttribute('data-str-childage') || 'Age';
        const sYears = root.getAttribute('data-str-years') || '';
        const sDateErr = root.getAttribute('data-str-dateerr') || '';
        const open = () => { root.hidden = false; document.body.style.overflow = 'hidden'; };
        const close = () => { root.hidden = true; document.body.style.overflow = ''; };
        // Delegación: los botones que abren el modal (header y hero) pueden estar
        // más abajo en el DOM que este script, así que escuchamos en document.
        document.addEventListener('click', (e) => { if (e.target.closest('[data-availability-open]')) { e.preventDefault(); open(); } });
        root.querySelectorAll('[data-availability-close]').forEach((b) => b.addEventListener('click', close));
        document.addEventListener('keydown', (e) => { if (!root.hidden && e.key === 'Escape') close(); });

        const childrenInput = root.querySelector('[data-av-children]');
        const agesWrap = root.querySelector('[data-av-ages]');
        const renderAges = () => {
            const n = Math.max(0, Math.min(10, parseInt(childrenInput.value, 10) || 0));
            const cur = Array.prototype.map.call(agesWrap.querySelectorAll('select'), (s) => s.value);
            agesWrap.innerHTML = '';
            for (let i = 0; i < n; i++) {
                const lab = document.createElement('label');
                lab.className = 'b-avail__age';
                let opts = '';
                for (let a = 0; a <= 17; a++) { opts += '<option value="' + a + '"' + ((cur[i] || '8') === String(a) ? ' selected' : '') + '>' + a + '</option>'; }
                lab.innerHTML = '<span>' + sChildAge + ' ' + (i + 1) + (sYears ? ' (' + sYears + ')' : '') + '</span><select data-av-age>' + opts + '</select>';
                agesWrap.appendChild(lab);
            }
            agesWrap.hidden = (n === 0);
        };
        childrenInput.addEventListener('input', renderAges);

        const err = root.querySelector('[data-av-err]');
        root.querySelector('[data-av-submit]').addEventListener('click', () => {
            const ci = root.querySelector('[data-av-checkin]').value;
            const co = root.querySelector('[data-av-checkout]').value;
            const adults = Math.max(1, parseInt(root.querySelector('[data-av-adults]').value, 10) || 1);
            const children = Math.max(0, parseInt(childrenInput.value, 10) || 0);
            const ages = Array.prototype.map.call(agesWrap.querySelectorAll('[data-av-age]'), (s) => parseInt(s.value, 10) || 0);
            err.hidden = true;
            if (ci && co && co <= ci) { err.textContent = sDateErr; err.hidden = false; return; }
            const p = [];
            if (ci) p.push('checkin=' + ci);
            if (co) p.push('checkout=' + co);
            p.push('group_adults=' + adults, 'req_adults=' + adults);
            p.push('group_children=' + children, 'req_children=' + children);
            ages.forEach((a) => { p.push('age=' + a, 'req_age=' + a); });
            const sep = base.indexOf('?') === -1 ? '?' : '&';
            window.open(base + sep + p.join('&'), '_blank', 'noopener');
            close();
        });
    })();
    </script>
@endif

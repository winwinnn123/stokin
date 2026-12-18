/** Demo buku stok di beranda — hanya contoh di browser, tidak menyimpan data. */
(function () {
    var root = document.getElementById('stock-demo');
    if (!root) return;

    var seed = [
        { sku: 'BRS-5KG', name: 'Beras premium 5 kg', unit: 'karung', stock: 24, min: 10, price: 68000 },
        { sku: 'MYK-2L', name: 'Minyak goreng 2 L', unit: 'pouch', stock: 12, min: 8, price: 38000 },
        { sku: 'GLA-1KG', name: 'Gula pasir 1 kg', unit: 'pak', stock: 11, min: 10, price: 17500 },
        { sku: 'MIE-DUS', name: 'Mi goreng (dus)', unit: 'dus', stock: 3, min: 5, price: 112000 }
    ];
    var items, step = 1, seq = 0, log = [];

    var rowsEl = root.querySelector('[data-rows]');
    var valueEl = root.querySelector('[data-value]');
    var msgEl = root.querySelector('[data-msg]');
    var logEl = root.querySelector('[data-log]');

    function reset() {
        items = seed.map(function (i) { return Object.assign({}, i); });
        seq = 0; log = [];
        say('Coba catat barang keluar atau masuk.', false);
        render();
    }

    function status(i) {
        if (i.stock <= 0) return { k: 'habis', t: 'Habis' };
        if (i.stock <= i.min) return { k: 'menipis', t: 'Menipis' };
        return { k: 'aman', t: 'Aman' };
    }
    function rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); }
    function say(t, err) { msgEl.textContent = t; msgEl.classList.toggle('err', !!err); }
    function pad(n) { return String(n).padStart(4, '0'); }

    function render() {
        rowsEl.innerHTML = '';
        var total = 0;
        items.forEach(function (i, idx) {
            var s = status(i);
            total += i.stock * i.price;
            var li = document.createElement('li');
            li.className = 'sk-row';
            li.dataset.idx = idx;
            li.innerHTML =
                '<div class="sk-row-name">' + i.name + '<span class="sk-row-sku">' + i.sku + ' · min. ' + i.min + '</span></div>' +
                '<div class="sk-row-qty">' + i.stock + '<small>' + i.unit + '</small></div>' +
                '<span class="sk-chip ' + s.k + '">' + s.t + '</span>' +
                '<div class="sk-row-act">' +
                '<button type="button" class="sk-mini out" data-act="out" aria-label="Catat ' + i.name + ' keluar ' + step + '">− Keluar ' + step + '</button>' +
                '<button type="button" class="sk-mini in" data-act="in" aria-label="Catat ' + i.name + ' masuk ' + step + '">+ Masuk ' + step + '</button>' +
                '</div>';
            rowsEl.appendChild(li);
        });
        valueEl.textContent = rupiah(total);
        logEl.innerHTML = log.slice(0, 3).map(function (l) {
            return '<li><b class="' + (l.t === 'in' ? 'tag-in' : 'tag-out') + '">' + l.no + '</b><span>' + l.name + '</span><span style="margin-left:auto">' + l.before + ' → ' + l.after + '</span></li>';
        }).join('') || '<li><span>Belum ada transaksi.</span></li>';
    }

    function flash(idx, cls) {
        var el = rowsEl.children[idx];
        if (!el) return;
        el.classList.add(cls);
        setTimeout(function () { el.classList.remove(cls); }, 450);
    }

    rowsEl.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-act]');
        if (!btn) return;
        var idx = +btn.closest('.sk-row').dataset.idx;
        var it = items[idx], act = btn.dataset.act, before = it.stock;

        if (act === 'out' && step > it.stock) {
            say('Ditolak: stok ' + it.name + ' hanya ' + it.stock + ', tidak cukup untuk keluar ' + step + '.', true);
            flash(idx, 'is-reject');
            return;
        }
        it.stock += act === 'in' ? step : -step;
        seq++;
        log.unshift({ t: act, no: (act === 'in' ? 'MSK-' : 'KLR-') + pad(seq), name: it.name, before: before, after: it.stock });
        var s = status(it);
        say(act === 'in' ? 'Tercatat: ' + it.name + ' bertambah ' + step + '.' : 'Tercatat: ' + it.name + ' berkurang ' + step + '. Status kini ' + s.t + '.', false);
        render();
        flash(idx, 'is-flash');
        var again = rowsEl.children[idx] && rowsEl.children[idx].querySelector('[data-act="' + act + '"]');
        if (again) again.focus(); // jaga fokus keyboard setelah baris digambar ulang
    });

    root.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function () {
            step = +b.dataset.step;
            root.querySelectorAll('[data-step]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
            render();
        });
    });
    root.querySelector('[data-reset]').addEventListener('click', reset);

    reset();
})();

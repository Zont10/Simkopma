(function () {
  const cart = {}; // id -> {b, qty}
  const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
  const cari = document.getElementById('cari'), hasil = document.getElementById('hasil');
  const tbody = document.querySelector('#tabelKeranjang tbody');

  function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

  function tampil() {
    const q = cari.value.trim().toLowerCase();
    hasil.innerHTML = '';
    BARANG.filter(b => !q || b.nama.toLowerCase().includes(q) || b.kode.toLowerCase().includes(q)).forEach(b => {
      const a = document.createElement('button');
      a.type = 'button';
      a.className = 'list-group-item list-group-item-action d-flex justify-content-between' + (b.stok < 1 ? ' disabled' : '');
      a.innerHTML = '<span>' + esc(b.nama) + '<br><small class="text-muted">' + esc(b.kode) + ' &middot; stok ' + b.stok + '</small></span><b>' + fmt(b.harga) + '</b>';
      a.onclick = () => tambah(b);
      hasil.appendChild(a);
    });
  }

  function tambah(b) {
    const it = cart[b.id] || (cart[b.id] = { b, qty: 0 });
    if (it.qty + 1 > b.stok) { alert('Stok ' + b.nama + ' tidak mencukupi (tersisa ' + b.stok + ').'); return; }
    it.qty++;
    gambar();
  }

  function gambar() {
    tbody.innerHTML = '';
    let total = 0;
    Object.values(cart).forEach(it => {
      const sub = it.qty * it.b.harga; total += sub;
      const tr = document.createElement('tr');
      tr.innerHTML = '<td>' + esc(it.b.nama) + '<input type="hidden" name="id_barang[]" value="' + it.b.id + '"></td>' +
        '<td class="num">' + fmt(it.b.harga) + '</td>' +
        '<td><input type="number" name="jumlah[]" class="form-control form-control-sm" min="1" max="' + it.b.stok + '" value="' + it.qty + '"></td>' +
        '<td class="num">' + fmt(sub) + '</td>' +
        '<td><button type="button" class="btn btn-sm btn-outline-danger">&times;</button></td>';
      tr.querySelector('input[type=number]').onchange = e => {
        let v = parseInt(e.target.value) || 1;
        if (v > it.b.stok) { alert('Melebihi stok (' + it.b.stok + ').'); v = it.b.stok; }
        it.qty = Math.max(1, v); gambar();
      };
      tr.querySelector('button').onclick = () => { delete cart[it.b.id]; gambar(); };
      tbody.appendChild(tr);
    });
    document.getElementById('total').textContent = fmt(total);
    document.getElementById('btnSimpan').disabled = Object.keys(cart).length === 0;
  }

  cari.addEventListener('input', tampil);
  cari.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); const f = hasil.querySelector('button:not(.disabled)'); if (f) f.click(); } });
  tampil();
})();

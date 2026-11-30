(function () {
  const cart = {}; // id -> {b, qty}
  const fmt = n => Math.round(n).toLocaleString('id-ID');
  const cari = document.getElementById('cari');
  const tbBarang = document.querySelector('#tabelBarang tbody');
  const tbCart = document.querySelector('#tabelKeranjang tbody');

  function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

  function tampil() {
    const q = cari.value.trim().toLowerCase();
    tbBarang.innerHTML = '';
    BARANG.filter(b => !q || b.nama.toLowerCase().includes(q) || b.kode.toLowerCase().includes(q)).forEach(b => {
      const tr = document.createElement('tr');
      if (b.stok < 1) tr.className = 'habis';
      tr.innerHTML = '<td>' + esc(b.kode) + '</td><td>' + esc(b.nama) + '</td><td>' + fmt(b.harga) + '</td><td>' + b.stok + '</td>';
      tr.onclick = () => { if (b.stok > 0) tambah(b); };
      tbBarang.appendChild(tr);
    });
  }

  function tambah(b) {
    const it = cart[b.id] || (cart[b.id] = { b, qty: 0 });
    if (it.qty + 1 > b.stok) { alert('Stok ' + b.nama + ' tidak mencukupi (tersisa ' + b.stok + ').'); return; }
    it.qty++;
    gambar();
  }

  function gambar() {
    tbCart.innerHTML = '';
    let total = 0;
    Object.values(cart).forEach(it => {
      const sub = it.qty * it.b.harga; total += sub;
      const tr = document.createElement('tr');
      tr.innerHTML = '<td>' + esc(it.b.nama) + '<input type="hidden" name="id_barang[]" value="' + it.b.id + '"></td>' +
        '<td><input type="number" name="jumlah[]" class="form-control form-control-sm" min="1" max="' + it.b.stok + '" value="' + it.qty + '"></td>' +
        '<td>' + fmt(sub) + '</td>' +
        '<td><button type="button" class="btn btn-sm btn-aksi-merah">&times;</button></td>';
      tr.querySelector('input[type=number]').onchange = e => {
        let v = parseInt(e.target.value) || 1;
        if (v > it.b.stok) { alert('Melebihi stok (' + it.b.stok + ').'); v = it.b.stok; }
        it.qty = Math.max(1, v); gambar();
      };
      tr.querySelector('button').onclick = () => { delete cart[it.b.id]; gambar(); };
      tbCart.appendChild(tr);
    });
    if (!Object.keys(cart).length) tbCart.innerHTML = '<tr><td colspan="4" class="text-muted">Keranjang kosong.</td></tr>';
    document.getElementById('total').textContent = 'Rp ' + fmt(total);
    document.getElementById('btnSimpan').disabled = Object.keys(cart).length === 0;
  }

  cari.addEventListener('input', tampil);
  cari.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); const f = tbBarang.querySelector('tr:not(.habis)'); if (f) f.click(); } });
  tampil(); gambar();
})();

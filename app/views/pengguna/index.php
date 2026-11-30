<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Kelola Pengguna</h3>
<a href="<?= url('pengguna/form') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah</a></div>
<form class="mb-3 d-flex gap-2"><input type="hidden" name="r" value="pengguna/index"><input name="q" class="form-control" placeholder="Cari nama / email" value="<?= e($q) ?>"><button class="btn btn-outline-success">Cari</button></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Nama</th><th>Identitas</th><th>Email</th><th>Peran</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $u): ?><tr><td><?= e($u['nama']) ?></td><td><?= e($u['identitas']) ?></td><td><?= e($u['email']) ?></td><td><span class="badge text-bg-dark"><?= e($u['role']) ?></span></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('pengguna/form', ['id' => $u['id_user']]) ?>">Ubah</a>
<form method="post" action="<?= url('pengguna/hapus') ?>" class="d-inline" data-confirm="Hapus pengguna ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id_user'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div>

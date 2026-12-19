<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Data Mahasiswa</title><link rel="stylesheet" href="<?= e(asset_url('assets/style.css')) ?>"></head>
<body><main class="container"><h1>Daftar Mahasiswa</h1><p><a href="<?= e(app_url('/')) ?>" class="link">Beranda</a></p><a class="button" href="<?= e(app_url('/mahasiswa/create')) ?>">+ Tambah Mahasiswa</a>
<div class="table-wrap"><table><thead><tr><th>No.</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Email</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$mahasiswa): ?><tr><td colspan="6">Belum ada data mahasiswa.</td></tr><?php else: ?>
<?php foreach ($mahasiswa as $i => $m): ?><tr><td><?= e($i + 1) ?></td><td><?= e($m['nim']) ?></td><td><?= e($m['nama']) ?></td><td><?= e($m['prodi']) ?></td><td><?= e($m['email']) ?></td><td class="actions"><a href="<?= e(app_url('/mahasiswa/edit?id=' . (int) $m['id'])) ?>">Ubah</a><form method="post" action="<?= e(app_url('/mahasiswa/delete')) ?>" onsubmit="return confirm('Yakin ingin menghapus data ini?')"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($m['id']) ?>"><button class="danger" type="submit">Hapus</button></form></td></tr><?php endforeach; ?>
<?php endif; ?></tbody></table></div></main></body></html>

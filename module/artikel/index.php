<!-- module/artikel/index.php -->
<h2>Daftar Artikel</h2>
<p>Konten daftar artikel ditampilkan di sini.</p>
<a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
<!-- module/artikel/tambah.php -->
<h2>Tambah Artikel</h2>
<form method="post">
    <label>Judul</label>
    <input type="text" name="judul" required>
    <label>Isi</label>
    <textarea name="isi" required></textarea>
    <button type="submit">Simpan</button>
</form>
<!--- module/artikel/ubah.php -->
<a href="/lab10_php_oop/artikel/ubah">Ubah Artikel</a>
<h2>Ubah Artikel</h2>
<form method="post">
    <label>Judul</label>
    <input type="text" name="judul" required>
    <label>Isi</label>
    <textarea name="isi" required></textarea>
    <button type="submit">Simpan</button>
</form>

<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
Data akan dimuat...
</div>
<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>
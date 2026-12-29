<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

$keyword = trim($_GET['keyword'] ?? '');
$like = "%$keyword%";

$stmt = $conn->prepare("SELECT * FROM artikel WHERE judul LIKE ? OR isi LIKE ? ORDER BY id DESC");
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$hasil = $stmt->get_result();

if ($hasil->num_rows === 0) {
    echo '<p class="text-center">Data tidak ditemukan.</p>';
}

while ($row = $hasil->fetch_assoc()) :
?>
<div class="col">
    <div class="card article-card h-100 text-center">
        <img class="card-img-top" src="gambar/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
        <div class="card-body">
            <h3 class="h6 fw-bold"><?= htmlspecialchars($row['judul']) ?></h3>
            <p class="card-text small"><?= htmlspecialchars($row['isi']) ?></p>

            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
        </div>
        <div class="card-footer text-body-secondary"><?= $row['tanggal'] ?></div>
    </div>
</div>
<?php endwhile; ?>
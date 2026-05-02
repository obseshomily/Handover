<?php
require 'function.php';

if (!isset($_POST['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_POST['id']);
$query = "SELECT * FROM handover WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Data tidak ditemukan.";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Export sebagai dokumen Word
header("Content-Type: application/vnd.ms-word");
header("Content-Disposition: attachment; filename=handover_{$id}.doc");
header("Pragma: no-cache");
header("Expires: 0");

echo "<html><body>";
echo "<h2>Detail Handover</h2>";
echo "<strong>Judul:</strong> " . htmlspecialchars($data['title']) . "<br>";
echo "<strong>Deskripsi:</strong> " . nl2br(htmlspecialchars($data['description'])) . "<br><br>";
echo "<strong>Konten:</strong><pre>" . htmlspecialchars($data['content']) . "</pre><br>";
echo "<strong>Dibuat oleh:</strong> " . htmlspecialchars($data['created_by']) . "<br>";
echo "<strong>Tanggal:</strong> " . htmlspecialchars($data['created_at']) . "<br>";
echo "<strong>Acknowledged:</strong> " . htmlspecialchars($data['acknowledged_by']) . "<br>";
echo "</body></html>";
?>

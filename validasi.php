<?php
require 'function.php';

redirect_if_not_logged_in();
redirect_if_not_role('senior');

$koneksi = $GLOBALS['koneksi'] ?? null;

$query = "SELECT h.*, u.username AS creator_name
          FROM handover h
          LEFT JOIN users u ON h.created_by = u.id
          WHERE h.status = 'Need Validation Senior'
          ORDER BY h.created_at DESC";

$result_validation = mysqli_query($koneksi, $query);
if (!$result_validation) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Validasi Handover</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid mt-4">
    <h1 class="h3 mb-4 text-gray-800">Validasi Handover oleh Senior</h1>
    <a href="index.php" class="btn btn-sm btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>

    <?php if (mysqli_num_rows($result_validation) > 0): ?>
        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($result_validation)): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card shadow border-left-primary">
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold text-primary"><?= htmlspecialchars($row['title']) ?></h5>
                            <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                            <p><strong>HEX & Washtank Checklist:</strong><br>
                                <div class="p-2 bg-light border rounded small"><?= nl2br(htmlspecialchars($row['content'])) ?></div>
                            </p>
                            <p><strong>Dibuat oleh:</strong> <?= htmlspecialchars($row['creator_name'] ?? 'Unknown') ?></p>
                            <p><strong>Tanggal Dibuat:</strong> <?= htmlspecialchars($row['created_at']) ?></p>
                            <div class="text-right">
                                <a href="process_validation.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Validasi handover ini?')">
                                    ✅ Validasi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Tidak ada handover yang perlu divalidasi saat ini.</div>
    <?php endif; ?>
</div>

<!-- JS -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

</body>
</html>

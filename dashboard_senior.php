<?php
require 'function.php';

redirect_if_not_logged_in();
redirect_if_not_role('senior');

$koneksi = $GLOBALS['koneksi'] ?? null;

// Statistik Umum (tanpa filter created_by)
$total_created = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM handover");
$total_outstanding = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM handover WHERE status = 'Outstanding Handover'");
$total_done = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM handover WHERE status = 'Done'");
$total_need_approval = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM handover WHERE status = 'Need Validation Senior'");

$created = mysqli_fetch_assoc($total_created)['total'];
$outstanding = mysqli_fetch_assoc($total_outstanding)['total'];
$done = mysqli_fetch_assoc($total_done)['total'];
$need_approval = mysqli_fetch_assoc($total_need_approval)['total'];

// Recent Handover dari semua user
$query_recent = "SELECT h.*, u.username FROM handover h JOIN users u ON h.created_by = u.id ORDER BY h.created_at DESC LIMIT 5";
$result_recent = mysqli_query($koneksi, $query_recent);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard Operator</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="operator_dashboard.php">
            <div class="sidebar-brand-text mx-3">HANDOVER SHIFT</div>
        </a>
        <hr class="sidebar-divider my-0">

        <li class="nav-item">
            <a class="nav-link" href="validasi.php">
                <i class="fas fa-fw fa-check-circle"></i>
                <span>Validation</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="history.php">
                <i class="fas fa-fw fa-history"></i>
                <span>History</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 large">
                                <?= htmlspecialchars($_SESSION['username']) ?>
                            </span>
                            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <!-- End Topbar -->

            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Dashboard Senior</h1>

                <!-- Statistic Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Handover</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $created ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Outstanding</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $outstanding ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Need Validation</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $need_approval ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed (Done)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $done ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Handover Table -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Handover (All Users)</h6>
                        <a href="history.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($result_recent) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Created By</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($result_recent)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['title']) ?></td>
                                                <td><?= htmlspecialchars($row['status']) ?></td>
                                                <td><?= htmlspecialchars($row['username']) ?></td>
                                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p>No recent handover entries.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="text-center my-auto">
                    <span>Copyright &copy; Handover App <?= date('Y') ?></span>
                </div>
            </div>
        </footer>

    </div>
</div>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">Click "Logout" to end your session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="login.php">Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

</body>
</html>

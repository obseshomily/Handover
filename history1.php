<?php
require 'function.php';
redirect_if_not_logged_in();

$koneksi = $GLOBALS['koneksi'] ?? null;

$query = "SELECT h.*, u.username AS creator_name 
          FROM handover h 
          LEFT JOIN users u ON h.created_by = u.id
          WHERE h.status = 'Done' 
          ORDER BY h.id DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Handover</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f6f9;
            padding: 30px;
            color: #333;
        }

        h1 {
            color: #134e5e;
        }

        .nav {
            margin-bottom: 20px;
        }

        .nav a {
            display: inline-block;
            margin-right: 10px;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .nav a:hover {
            background-color: #0056b3;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .content-cell {
            max-width: 300px;
            white-space: pre-line;
            word-wrap: break-word;
        }

        button.view-btn {
            background-color: #1ca7ec;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        button.view-btn:hover {
            background-color: #178ad1;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
            overflow-y: auto;
        }

        .modal-content {
            background-color: #ffffff;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 12px;
            right: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #888;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: #e53e3e;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: 600;
            color: #555;
            display: block;
            margin-bottom: 6px;
        }

        textarea.content-textarea {
            width: 100%;
            height: 250px;
            resize: vertical;
            padding: 10px;
            font-family: monospace, monospace;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
            white-space: pre-wrap;
            overflow-wrap: break-word;
        }
    </style>
</head>
<body>

    <h1>Riwayat Handover (Status: Done)</h1>
    <p>Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <div class="nav">
        <a href="index.php">⬅️ Kembali ke Dashboard</a>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Konten</th>
                    <th>Pembuat</th>
                    <th>Dibuat Pada</th>
                    <th>Acknowledged</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td class="content-cell"><?= nl2br(htmlspecialchars($row['content'])) ?></td>
                    <td><?= htmlspecialchars($row['creator_name'] ?? 'Unknown') ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td><?= $row['acknowledged_at'] ?></td>
                    <td>
                        <button class="view-btn" 
                            data-id="<?= $row['id'] ?>" 
                            data-title="<?= htmlspecialchars($row['title'], ENT_QUOTES) ?>"
                            data-description="<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>"
                            data-content="<?= htmlspecialchars($row['content'], ENT_QUOTES) ?>"
                            data-creator="<?= htmlspecialchars($row['creator_name'] ?? 'Unknown', ENT_QUOTES) ?>"
                            data-createdat="<?= htmlspecialchars($row['created_at'], ENT_QUOTES) ?>"
                            data-acknowledged="<?= htmlspecialchars($row['acknowledged_at'], ENT_QUOTES) ?>"
                        >View</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada riwayat handover yang selesai.</p>
    <?php endif; ?>

    <!-- Modal -->
    <div id="modalView" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="modalClose">&times;</span>
            <h2>Detail Handover</h2>
            <div class="form-group">
                <label>Judul:</label>
                <div id="modalTitle"></div>
            </div>
            <div class="form-group">
                <label>Deskripsi:</label>
                <div id="modalDescription" style="white-space: pre-wrap;"></div>
            </div>
            <div class="form-group">
                <label>Konten:</label>
                <textarea class="content-textarea" id="modalContent" readonly></textarea>
            </div>
            <div class="form-group">
                <label>Pembuat:</label>
                <div id="modalCreator"></div>
            </div>
            <div class="form-group">
                <label>Dibuat Pada:</label>
                <div id="modalCreatedAt"></div>
            </div>
            <div class="form-group">
                <label>Acknowledged:</label>
                <div id="modalAcknowledged"></div>
            </div>
            
            <div style="margin-top: 20px; text-align: right;">
                <button class="view-btn" id="printBtn">🖨️ Print</button>
                <form id="exportForm" action="export_handover.php" method="POST" style="display: inline;">
                    <input type="hidden" name="id" id="exportId">
                    <button type="submit" class="view-btn">⬇️ Export</button>
                </form>
            </div>
        </div>
    </div>


    <script>
        // Modal element refs
        const modal = document.getElementById('modalView');
        const modalCloseBtn = document.getElementById('modalClose');

        // Elements inside modal to fill
        const modalTitle = document.getElementById('modalTitle');
        const modalDescription = document.getElementById('modalDescription');
        const modalContent = document.getElementById('modalContent');
        const modalCreator = document.getElementById('modalCreator');
        const modalCreatedAt = document.getElementById('modalCreatedAt');
        const modalAcknowledged = document.getElementById('modalAcknowledged');

        // Attach click event to all view buttons
        document.querySelectorAll('button.view-btn').forEach(button => {
            button.addEventListener('click', () => {
                // Ambil data atribut
                modalTitle.textContent = button.getAttribute('data-title');
                modalDescription.textContent = button.getAttribute('data-description');
                modalContent.value = button.getAttribute('data-content');
                modalCreator.textContent = button.getAttribute('data-creator');
                modalCreatedAt.textContent = button.getAttribute('data-createdat');
                modalAcknowledged.textContent = button.getAttribute('data-acknowledged');

                modal.style.display = 'block';
            });
        });

        // Close modal
        modalCloseBtn.onclick = () => {
            modal.style.display = 'none';
        };

        // Close modal saat klik di luar modal content
        window.onclick = (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };

        document.querySelectorAll('button.view-btn').forEach(button => {
            button.addEventListener('click', () => {
                modalTitle.textContent = button.getAttribute('data-title');
                modalDescription.textContent = button.getAttribute('data-description');
                modalContent.value = button.getAttribute('data-content');
                modalCreator.textContent = button.getAttribute('data-creator');
                modalCreatedAt.textContent = button.getAttribute('data-createdat');
                modalAcknowledged.textContent = button.getAttribute('data-acknowledged');

                // Set ID untuk export
                document.getElementById('exportId').value = button.getAttribute('data-id');

                modal.style.display = 'block';
            });
        });

        // Print tombol
        document.getElementById('printBtn').addEventListener('click', () => {
            const printContent = `
                <h2>Detail Handover</h2>
                <strong>Judul:</strong> ${modalTitle.textContent}<br>
                <strong>Deskripsi:</strong><br>${modalDescription.textContent}<br><br>
                <strong>Konten:</strong><pre>${modalContent.value}</pre><br>
                <strong>Pembuat:</strong> ${modalCreator.textContent}<br>
                <strong>Dibuat Pada:</strong> ${modalCreatedAt.textContent}<br>
                <strong>Acknowledged:</strong> ${modalAcknowledged.textContent}
            `;
            const newWin = window.open('', '_blank');
            newWin.document.write(`<html><head><title>Cetak Handover</title></head><body>${printContent}</body></html>`);
            newWin.document.close();
            newWin.print();
        });

    </script>

</body>
</html>

<?php
require 'function.php';
redirect_if_not_logged_in();
redirect_if_not_role('operator');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $user_id = $_SESSION['user_id'];

    // HEX checklist
    $hexes = ['a','c','d','e','f','g','h','j','k','l','m'];
    $hex_status = [];
    foreach ($hexes as $hex) {
        $key = 'hex_' . $hex;
        $label = strtoupper($hex);
        $hex_status[] = isset($_POST[$key]) ? "☑ $label" : "☐ $label";
    }

    // HEX remark
    $hex_remark = $_POST['hex_remark'] ?? '';

    // Washtank checklist
    $washtankA = isset($_POST['washtank_a']) ? '☑ Washtank A' : '☐ Washtank A';
    $washtankB = isset($_POST['washtank_b']) ? '☑ Washtank B' : '☐ Washtank B';
    $washtank_remark = $_POST['washtank_remark'] ?? '';

    // Content formatting
    $content = "HEX Status: " . implode(' ', $hex_status);
    $content .= "\nRemark HEX: " . trim($hex_remark);
    $content .= "\n\nWashtank:\n$washtankA\n$washtankB";
    $content .= "\nRemark Washtank: " . trim($washtank_remark);

    if ($title && $description && $content) {
        insert_handover($title, $description, $content, $user_id);
        header("Location: dashboard_operator.php");
        exit;
    } else {
        $error = "Judul, deskripsi, dan isi detail wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Handover - Operator</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7fafc;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            align-items: flex-start;
        }

        .container {
            background-color: white;
            border-radius: 10px;
            padding: 30px 40px;
            max-width: 720px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            color: #1a202c;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2d3748;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            border: 1.5px solid #cbd5e0;
            border-radius: 7px;
            box-sizing: border-box;
            font-family: inherit;
            transition: border-color 0.3s ease;
            resize: vertical;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #3182ce;
            box-shadow: 0 0 6px #63b3ed;
        }

        .checkbox-group {
            margin: 10px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .checkbox-group label {
            display: flex;
            align-items: center;
            font-weight: normal;
        }

        .checkbox-group input {
            margin-right: 6px;
        }

        .error-message {
            background-color: #fed7d7;
            border-left: 5px solid #f56565;
            color: #9b2c2c;
            padding: 10px 15px;
            margin-bottom: 25px;
            border-radius: 5px;
            font-weight: 600;
        }

        button {
            width: 100%;
            background-color: #3182ce;
            color: white;
            font-size: 18px;
            font-weight: 700;
            padding: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2c5282;
        }

        p a {
            display: inline-block;
            margin-top: 20px;
            color: #3182ce;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        p a:hover {
            color: #2c5282;
        }

        .remark-textarea {
            margin-top: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Input Handover Baru</h2>

    <?php if (!empty($error)) : ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="title">Judul:</label>
        <input type="text" id="title" name="title" required autocomplete="off" autofocus>

        <label for="description">Deskripsi Singkat:</label>
        <textarea id="description" name="description" required placeholder="Contoh: Shift sore ke malam, semua berjalan normal."></textarea>

        <label>Checklist HEX:</label>
        <div class="checkbox-group">
            <?php foreach (['a','c','d','e','f','g','h','j','k','l','m'] as $hex): ?>
                <label><input type="checkbox" name="hex_<?= $hex ?>"> HEX <?= strtoupper($hex) ?></label>
            <?php endforeach; ?>
        </div>
        <textarea class="remark-textarea" name="hex_remark" placeholder="Remark HEX"></textarea>

        <label>Checklist Washtank:</label>
        <div class="checkbox-group">
            <label><input type="checkbox" name="washtank_a"> Washtank A</label>
            <label><input type="checkbox" name="washtank_b"> Washtank B</label>
        </div>
        <textarea class="remark-textarea" name="washtank_remark" placeholder="Remark Washtank"></textarea>

        <button type="submit">Kirim Handover</button>
    </form>

    <p><a href="index.php">← Kembali ke Dashboard</a></p>
</div>

</body>
</html>

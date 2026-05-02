<?php
session_start();

// Koneksi ke database MySQL
$koneksi = mysqli_connect('localhost', 'root', '', 'db_handover');
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function login($username, $password) {
    global $koneksi;

    $username = mysqli_real_escape_string($koneksi, $username);
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);

        // Cek langsung password tanpa hash
        if ($password === $data['password']) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['full_name'] = $data['full_name'];
            return true;
        }
    }
    return false;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}



/**
 * Cek login user, kembalikan data user jika benar, else null
 * @param string $username
 * @param string $password
 * @return array|null
 */
function check_login($username, $password) {
    global $koneksi;
    $username = escape($username);
    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }
    return null;
}

/**
 * Redirect ke login jika belum login
 */
function redirect_if_not_logged_in() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Cek role dan redirect jika tidak sesuai
 */
function redirect_if_not_role($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("Location: index.php");
        exit;
    }
}

/**
 * Escape string aman untuk query
 */
function escape($str) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, $str);
}

/**
 * Ambil semua handover berdasarkan status dan optional user_id
 * @param string $status
 * @param int|null $user_id
 * @return mysqli_result
 */
function get_handover_by_status($status, $user_id = null) {
    global $koneksi;
    $status = escape($status);
    if ($user_id !== null) {
        $user_id = (int)$user_id;
        $query = "SELECT * FROM handover WHERE status='$status' AND created_by=$user_id ORDER BY id DESC";
    } else {
        $query = "SELECT * FROM handover WHERE status='$status' ORDER BY id DESC";
    }
    return mysqli_query($koneksi, $query);
}

/**
 * Ambil detail handover berdasar ID dan optional user_id (security)
 * @param int $id
 * @param int|null $user_id
 * @return array|null
 */
function get_handover_detail($id, $user_id = null) {
    global $koneksi;
    $id = (int)$id;
    if ($user_id !== null) {
        $user_id = (int)$user_id;
        $query = "SELECT * FROM handover WHERE id=$id AND created_by=$user_id LIMIT 1";
    } else {
        $query = "SELECT * FROM handover WHERE id=$id LIMIT 1";
    }
    $result = mysqli_query($koneksi, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

/**
 * Insert handover baru
 * @param string $title
 * @param string $description
 * @param int $created_by
 * @return bool
 */
/**
 * Menyimpan data handover baru
 * @param string $title
 * @param string $description
 * @param string $content
 * @param int $created_by
 * @return bool
 */
function insert_handover($title, $description, $content, $created_by) {
    global $koneksi;

    // Escape dan sanitasi input
    $title = mysqli_real_escape_string($koneksi, $title);
    $description = mysqli_real_escape_string($koneksi, $description);
    $content = mysqli_real_escape_string($koneksi, $content);
    $created_by = (int) $created_by;

    $query = "INSERT INTO handover (title, description, content, status, created_by, created_at) 
              VALUES ('$title', '$description', '$content', 'Need Validation Senior', $created_by, NOW())";

    return mysqli_query($koneksi, $query);
}

/**
 * Proses validasi handover oleh senior
 * @param int $handover_id
 * @param int $senior_id
 * @return bool
 */
function validate_handover_by_senior($handover_id, $senior_id) {
    global $koneksi;

    $handover_id = (int)$handover_id;
    $senior_id = (int)$senior_id;

    $query = "UPDATE handover 
              SET status = 'Outstanding Handover', 
                  validated_by = $senior_id, 
                  validated_at = NOW() 
              WHERE id = $handover_id";

    return mysqli_query($koneksi, $query);
}

/**
 * Proses acknowledge handover oleh operator
 * @param int $handover_id
 * @param int $operator_id
 * @return bool
 */
function acknowledge_handover_by_operator($handover_id, $operator_id) {
    global $koneksi;

    $handover_id = (int)$handover_id;
    $operator_id = (int)$operator_id;

    $query = "UPDATE handover 
              SET status = 'Done', 
                  acknowledged_by = $operator_id, 
                  acknowledged_at = NOW() 
              WHERE id = $handover_id AND status = 'Outstanding Handover'";

    return mysqli_query($koneksi, $query);
}

function export_handover_detail($id) {
    global $koneksi;
    $id = intval($id);
    $query = "SELECT h.*, u.username AS creator_name 
              FROM handover h 
              LEFT JOIN users u ON h.created_by = u.id 
              WHERE h.id = $id LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    return mysqli_fetch_assoc($result);
}


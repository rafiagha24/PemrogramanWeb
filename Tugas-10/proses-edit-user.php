<?php

session_start();
include("config.php");

if (isset($_POST['simpan'])) {

    $id            = (int)$_POST['id'];
    $nama          = mysqli_real_escape_string($db, $_POST['nama']);
    $email         = mysqli_real_escape_string($db, $_POST['email']);
    $password_baru = $_POST['password_baru'];

    // Cek apakah email sudah dipakai oleh user lain
    $cek_email = mysqli_query($db, "SELECT id FROM users WHERE email = '$email' AND id != $id");
    if (mysqli_num_rows($cek_email) > 0) {
        header("Location: edit-user.php?id=$id&error=email_exists");
        exit;
    }

    // Ambil data foto lama user
    $q_lama    = mysqli_query($db, "SELECT foto_profil FROM users WHERE id = $id");
    $data_lama = mysqli_fetch_assoc($q_lama);
    $foto_lama = $data_lama ? $data_lama['foto_profil'] : null;
    $nama_foto = $foto_lama;

    // Jika centang "Hapus foto profil saat ini" dipilih
    if (isset($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1') {
        if (!empty($foto_lama) && file_exists('uploads/' . $foto_lama)) {
            unlink('uploads/' . $foto_lama);
        }
        $nama_foto = null;
    }

    // Jika user memilih file foto profil baru
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto_profil']['error'] !== UPLOAD_ERR_OK) {
            header("Location: edit-user.php?id=$id&error=upload_failed");
            exit;
        }

        $tmp_file  = $_FILES['foto_profil']['tmp_name'];
        $ukuran    = $_FILES['foto_profil']['size'];
        $nama_asli = $_FILES['foto_profil']['name'];
        $ekstensi  = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        $izin_tipe = ['jpg', 'jpeg', 'png', 'webp'];

        // Validasi format file gambar
        if (!in_array($ekstensi, $izin_tipe) || @getimagesize($tmp_file) === false) {
            header("Location: edit-user.php?id=$id&error=invalid_type");
            exit;
        }

        // Validasi ukuran maksimal 2 MB
        if ($ukuran > 2 * 1024 * 1024) {
            header("Location: edit-user.php?id=$id&error=file_too_large");
            exit;
        }

        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }

        $foto_baru = 'profil_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ekstensi;

        if (!move_uploaded_file($tmp_file, 'uploads/' . $foto_baru)) {
            header("Location: edit-user.php?id=$id&error=upload_failed");
            exit;
        }

        // Hapus file foto lama agar tidak menumpuk di folder uploads
        if (!empty($foto_lama) && file_exists('uploads/' . $foto_lama)) {
            unlink('uploads/' . $foto_lama);
        }

        $nama_foto = $foto_baru;
    }

    // Siapkan nilai kolom foto_profil untuk SQL
    if ($nama_foto !== null) {
        $foto_sql = "'" . mysqli_real_escape_string($db, $nama_foto) . "'";
    } else {
        $foto_sql = "NULL";
    }

    // Jika password baru diisi, update password juga
    if (!empty($password_baru)) {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nama = '$nama', email = '$email', password = '$password_hash', foto_profil = $foto_sql WHERE id = $id";
    } else {
        // Jika password baru dikosongkan, hanya update nama, email, dan foto_profil
        $sql = "UPDATE users SET nama = '$nama', email = '$email', foto_profil = $foto_sql WHERE id = $id";
    }

    $query = mysqli_query($db, $sql);

    if ($query) {
        // Jika user yang diedit adalah user yang sedang login, perbarui session juga
        if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === $id) {
            $_SESSION['user_nama']  = $_POST['nama'];
            $_SESSION['user_email'] = $_POST['email'];
            $_SESSION['user_foto']  = $nama_foto;
        }

        header('Location: list-users.php?status=sukses_edit');
        exit;
    } else {
        header('Location: list-users.php?status=gagal');
        exit;
    }

} else {
    die("Akses dilarang...");
}

?>

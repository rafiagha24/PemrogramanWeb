<?php

include("config.php");

if (isset($_POST['simpan'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($db, $_POST['nama']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password_baru = $_POST['password_baru'];

    // Cek apakah email sudah dipakai oleh user lain
    $cek_email = mysqli_query($db, "SELECT id FROM users WHERE email = '$email' AND id != $id");
    if (mysqli_num_rows($cek_email) > 0) {
        header("Location: edit-user.php?id=$id&error=email_exists");
        exit;
    }

    // Jika password baru diisi, update password juga
    if (!empty($password_baru)) {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nama = '$nama', email = '$email', password = '$password_hash' WHERE id = $id";
    } else {
        // Jika password baru dikosongkan, hanya update nama dan email
        $sql = "UPDATE users SET nama = '$nama', email = '$email' WHERE id = $id";
    }

    $query = mysqli_query($db, $sql);

    if ($query) {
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

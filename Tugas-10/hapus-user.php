<?php

include("config.php");

if (isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    // Ambil nama file foto profil sebelum user dihapus
    $cek_foto = mysqli_query($db, "SELECT foto_profil FROM users WHERE id = $id");
    $data     = mysqli_fetch_assoc($cek_foto);

    $sql   = "DELETE FROM users WHERE id = $id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        // Hapus file foto dari folder uploads jika ada
        if ($data && !empty($data['foto_profil']) && file_exists('uploads/' . $data['foto_profil'])) {
            unlink('uploads/' . $data['foto_profil']);
        }

        header('Location: list-users.php?status=sukses_hapus');
        exit;
    } else {
        header('Location: list-users.php?status=gagal');
        exit;
    }

} else {
    die("Akses dilarang...");
}

?>

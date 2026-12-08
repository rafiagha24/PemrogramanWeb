<?php

include("config.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql = "DELETE FROM users WHERE id = $id";
    $query = mysqli_query($db, $sql);

    if ($query) {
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

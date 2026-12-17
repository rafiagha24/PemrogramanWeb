<?php
// Memanggil library FPDF (pastikan fpdf.php dan folder font/ ada di folder yang sama)
if (!file_exists(__DIR__ . '/fpdf.php')) {
    die('File fpdf.php tidak ditemukan. Silakan ekstrak library FPDF ke folder ini terlebih dahulu.');
}
require('fpdf.php');

// Instance object dan memberikan pengaturan halaman PDF (Landscape, mm, A5)
$pdf = new FPDF('L', 'mm', 'A5');

// Membuat halaman baru
$pdf->AddPage();

// Setting jenis font yang akan digunakan
$pdf->SetFont('Arial', 'B', 16);
// Mencetak judul laporan
$pdf->Cell(190, 7, 'SEKOLAH MENENGAH KEJURUAN NEGERI 2 LANGSA', 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK', 0, 1, 'C');

// Memberikan space ke bawah agar tidak terlalu rapat
$pdf->Cell(10, 7, '', 0, 1);

// Header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(25, 6, 'NIM', 1, 0, 'C');
$pdf->Cell(85, 6, 'NAMA MAHASISWA', 1, 0, 'C');
$pdf->Cell(35, 6, 'NO HP', 1, 0, 'C');
$pdf->Cell(35, 6, 'TANGGAL LHR', 1, 1, 'C');

// Isi tabel dari database MySQL
$pdf->SetFont('Arial', '', 10);

include 'koneksi.php';
$mahasiswa = mysqli_query($connect, "SELECT * FROM mahasiswa ORDER BY nim ASC");
while ($row = mysqli_fetch_array($mahasiswa)) {
    $pdf->Cell(25, 6, $row['nim'], 1, 0);
    $pdf->Cell(85, 6, $row['nama_lengkap'], 1, 0);
    $pdf->Cell(35, 6, $row['no_hp'], 1, 0);
    $pdf->Cell(35, 6, $row['tanggal_lahir'], 1, 1);
}

$pdf->Output();
?>

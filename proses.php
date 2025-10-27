<?php
// Tangkap data dari form
$nama = $_POST["nama"];
$password = $_POST["password"];

// Data login yang benar (contoh)
$valid_nama = "fadhlan";
$valid_password = "12345";

// Cek validasi
if ($nama == $valid_nama && $password == $valid_password) {
    // Jika benar, arahkan ke halaman success
    header("Location: sukses.php");
    exit;
} else {
    // Jika salah, tampilkan pesan error
    echo '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Login Gagal</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-danger text-white text-center p-5">
        <h1>Nama atau Password salah!</h1>
        <a href="index.html" class="btn btn-light mt-3">Kembali</a>
    </body>
    </html>';
}
?>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

$message = "";
$status = "";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $pass = $_POST['password']; 
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);

    $q_user = "INSERT INTO users (username, password, role) VALUES ('$nama', '$pass', 'user')";
    
    if (mysqli_query($koneksi, $q_user)) {
        
        $q_alumni = "INSERT INTO alumni (nama, jurusan, angkatan) 
                    VALUES ('$nama', '$jurusan', '$angkatan')";
        
        if (mysqli_query($koneksi, $q_alumni)) {
            $message = "Registrasi Berhasil!";
            $status = "success";
        } else {
            $message = "Error Alumni: " . mysqli_error($koneksi);
            $status = "error";
        }
    } else {
        $message = "Error Users: " . mysqli_error($koneksi);
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-red-600 flex items-center justify-center min-h-screen">

<div class="bg-white rounded-2xl shadow-xl w-[900px] flex overflow-hidden">

    <!-- LEFT (FORM) -->
    <div class="w-1/2 p-10">

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">Daftar Alumni</h2>
            <p class="text-gray-500 text-sm">Buat akun baru</p>
        </div>

        <?php if ($message != ""): ?>
            <div class="mb-4 p-3 rounded text-sm <?= $status == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">

            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>

            <input type="password" name="password" placeholder="Password"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>

            <select name="jurusan"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>
                <option value="">Pilih Jurusan</option>
                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                <option value="Animasi">Animasi</option>
                <option value="Teknik Komputer dan Jaringan">TKJ</option>
                <option value="TJAT">TJAT</option>
            </select>

            <input type="number" name="angkatan" placeholder="Angkatan"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>

            <button type="submit" name="register"
                class="w-full bg-indigo-700 text-white py-2 rounded-lg hover:bg-indigo-800 transition">
                Daftar
            </button>

        </form>

        <p class="text-sm text-center mt-4">
            Sudah punya akun?
            <a href="login.php" class="text-red-500 font-semibold">Login</a>
        </p>

    </div>

    <!-- RIGHT (ILUSTRASI TELKOM) -->
    <div class="w-1/2 bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center">

        <div class="text-center text-white">

            <!-- LOGO -->
            <img src="https://smktelkom-pwt.sch.id/wp-content/uploads/2019/02/logo-telkom-schools-vertikal-749x1024.png"
                class="w-40 mx-auto mb-4 drop-shadow-lg">

            <h2 class="text-xl font-semibold">PPDB Telkom Schools</h2>
            <p class="text-sm opacity-80">Form Registrasi Alumni</p>

        </div>

    </div>

</div>

</body>
</html>
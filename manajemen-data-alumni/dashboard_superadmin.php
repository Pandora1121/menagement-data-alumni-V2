<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if ($role != 'admin' && $role != 'superadmin') {
    header("Location: dashboard_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Alumni</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body class="bg-gray-100 flex">

<!-- SIDEBAR -->
<aside class="w-64 min-h-screen flex flex-col justify-between relative">

    <!-- BACKGROUND GEDUNG -->
    <div class="absolute inset-0 bg-cover bg-center"
        style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585');">
    </div>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-red-900/80"></div>

    <!-- CONTENT -->
    <div class="relative p-5 text-white">

        <!-- LOGO TELKOM -->
        <div class="flex flex-col items-center text-center mb-8">
            <img src="https://smktelkom-pwt.sch.id/wp-content/uploads/2019/02/logo-telkom-schools-vertikal-749x1024.png"
                 class="w-24 mb-3 drop-shadow-lg">
            <h1 class="font-bold text-lg">Telkom</h1>
            <p class="text-sm opacity-80">Information</p>
        </div>

        <!-- MENU -->
        <nav class="space-y-2 text-sm">

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-table-cells-large mr-2"></i> Dashboard
            </a>

            <div>
                <a href="#" class="block bg-white/20 px-4 py-2 rounded-lg">
                    <i class="fa fa-user-group mr-2"></i> Alumni
                </a>

                <div class="ml-6 mt-1 space-y-1">
                    <a href="#" class="block hover:underline">Basic Info</a>
                    <a href="#" class="block font-semibold">Alumni Info</a>
                    <a href="#" class="block hover:underline">Professional Info</a>
                    <a href="#" class="block hover:underline">Engagement</a>
                </div>
            </div>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-briefcase mr-2"></i> Guru
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-calendar mr-2"></i> Event
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-comments mr-2"></i> Forum
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-folder-open mr-2"></i> Resource
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-chart-simple mr-2"></i> Report
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-users mr-2"></i> Users
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-gear mr-2"></i> Settings
            </a>

        </nav>
    </div>

    <!-- LOGOUT -->
    <a href="logout.php" class="relative m-4 bg-white text-red-600 text-center py-2 rounded-lg font-semibold">
        Logout
    </a>

</aside>

<!-- MAIN -->
<main class="flex-1 p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <div class="flex items-center bg-white px-4 py-2 rounded-lg shadow w-[350px]">
            <i class="fa fa-search text-gray-400 mr-2"></i>
            <input type="text" placeholder="Search something..." class="outline-none w-full">
        </div>

        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name=<?= $role ?>&background=4f46e5&color=fff"
                 class="w-10 h-10 rounded-full">
            <div>
                <p class="font-semibold">Guru Telkom</p>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($role) ?></p>
            </div>
        </div>

    </div>

    <!-- TITLE -->
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-bold">Alumni Information</h2>
            <?php if ($role == 'superadmin') { ?>
                <span class="text-indigo-600 font-semibold text-sm">Mode Superadmin 🔥</span>
            <?php } ?>
        </div>

        <div class="flex gap-2">
            <button class="bg-gray-200 px-4 py-2 rounded-lg text-sm">
                <i class="fa fa-file-csv mr-1"></i> Import
            </button>

            <a href="tambah.php" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                <i class="fa fa-plus mr-1"></i> Add Alumni
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow p-4 overflow-x-auto">

        <table class="w-full text-sm text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2"><input type="checkbox"></th>
                    <th class="p-2">No</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Angkatan</th>
                    <th class="p-2">Jurusan</th>
                    <th class="p-2">Status</th>
                    <th class="p-2 text-center">Action</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM alumni");
            while ($d = mysqli_fetch_assoc($data)) {
            ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2"><input type="checkbox"></td>
                    <td class="p-2"><?= $no++ ?></td>
                    <td class="p-2 font-semibold"><?= htmlspecialchars($d['nama']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($d['angkatan']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($d['jurusan']) ?></td>
                    <td class="p-2">
                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">
                            Saved
                        </span>
                    </td>
                    <td class="p-2 text-center space-x-2">
                        <a href="#" class="text-blue-500"><i class="fa fa-eye"></i></a>
                        <a href="edit.php?id=<?= $d['id_alumni'] ?>" class="text-yellow-500"><i class="fa fa-pen"></i></a>

                        <?php if ($role == 'superadmin') { ?>
                            <a href="delete.php?id=<?= $d['id_alumni'] ?>" 
                               onclick="return confirm('Hapus?')" 
                               class="text-red-500">
                               <i class="fa fa-trash"></i>
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>

        <div class="mt-4 text-sm text-gray-500">
            Total: <?= mysqli_num_rows($data) ?> alumni
        </div>

    </div>
    

</main>
<script>
const searchInput = document.querySelector('input[type="text"]');
const rows = document.querySelectorAll("tbody tr");

searchInput.addEventListener("keyup", function () {
    const value = this.value.toLowerCase();

    rows.forEach(row => {
        const nama = row.children[2].textContent.toLowerCase();
        const angkatan = row.children[3].textContent.toLowerCase();
        const jurusan = row.children[4].textContent.toLowerCase();

        if (nama.includes(value) || angkatan.includes(value) || jurusan.includes(value)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Proteksi role
if ($_SESSION['role'] != 'user') {
    header("Location: dashboard_admin.php");
    exit;
}

$username = $_SESSION['username'] ?? "User";
$initials = strtoupper(substr($username, 0, 2));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="bg-gray-100 flex">

<!-- SIDEBAR -->
<aside class="w-64 min-h-screen p-5 flex flex-col justify-between relative">

    <!-- BACKGROUND GEDUNG -->
    <div class="absolute inset-0 bg-cover bg-center"
        style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585');">
    </div>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-red-900/70"></div>

    <!-- CONTENT -->
    <div class="relative text-white">

        <!-- LOGO TELKOM -->
        <div class="flex flex-col items-center mb-8 text-center">

            <img src="https://smktelkom-pwt.sch.id/wp-content/uploads/2019/02/logo-telkom-schools-vertikal-749x1024.png"
                 class="w-24 mb-3 drop-shadow-lg">

            <h1 class="font-bold text-lg">INFORMATION</h1>
            <p class="text-sm opacity-80">Alumni</p>

        </div>

        <!-- MENU -->
        <nav class="space-y-2">
            <a href="#" class="block bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-home mr-2"></i> Dashboard
            </a>
            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-user-graduate mr-2"></i> Alumni
            </a>
            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-briefcase mr-2"></i> Job
            </a>
            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-calendar mr-2"></i> Event
            </a>
        </nav>

    </div>

    <!-- LOGOUT -->
    <a href="logout.php" onclick="return confirm('Keluar?')" 
       class="relative bg-white text-red-600 text-center py-2 rounded-lg font-semibold">
        Logout
    </a>

</aside>

<!-- MAIN -->
<main class="flex-1 p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <!-- SEARCH -->
        <div class="flex items-center bg-white px-4 py-2 rounded-lg shadow">
            <i class="fa fa-search text-gray-400 mr-2"></i>
            <input type="text" placeholder="Cari alumni..." class="outline-none">
        </div>

        <!-- USER -->
        <div class="flex items-center gap-4">
            <span class="font-semibold"><?= htmlspecialchars($username) ?></span>
            <div class="w-10 h-10 bg-green-500 text-white flex items-center justify-center rounded-full">
                <?= $initials ?>
            </div>
        </div>

    </div>

    <!-- TITLE -->
    <h2 class="text-xl font-bold mb-4">Data Alumni</h2>

    <!-- CARD TABLE -->
    <div class="bg-white rounded-xl shadow p-4">

        <!-- SEARCH TABLE -->
        <div class="mb-4 flex items-center border rounded-lg px-3 py-2">
            <i class="fa fa-search text-gray-400 mr-2"></i>
            <input type="text" id="searchTable" placeholder="Filter data..." class="w-full outline-none">
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2">No</th>
                        <th class="p-2">Nama</th>
                        <th class="p-2">Angkatan</th>
                        <th class="p-2">Jurusan</th>
                        <th class="p-2">Status</th>
                    </tr>
                </thead>

                <tbody id="tableBody">
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM alumni");
                while ($d = mysqli_fetch_array($data)) {
                ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2"><?= $no++ ?></td>
                        <td class="p-2 font-semibold"><?= htmlspecialchars($d['nama']) ?></td>
                        <td class="p-2"><?= htmlspecialchars($d['angkatan']) ?></td>
                        <td class="p-2"><?= htmlspecialchars($d['jurusan']) ?></td>
                        <td class="p-2">
                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">
                                Aktif
                            </span>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

</main>

<!-- SEARCH SCRIPT -->
<script>
const search = document.getElementById("searchTable");

search.addEventListener("keyup", function() {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableBody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
    });
});
</script>

</body>
</html>
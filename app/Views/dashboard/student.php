<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Dashboard Mahasiswa</title>

    <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="<?= base_url("assets/js/dashboard.js") ?>"></script>
</head>

<body class="bg-gray-100">

    <!-- MOBILE TOP NAV -->
    <header class="md:hidden bg-white shadow px-4 py-3 flex justify-between items-center">
        <h1 class="font-semibold text-lg">Mahasiswa</h1>
        <button onclick="toggleSidebar()" class="p-2 bg-gray-200 rounded-md">☰</button>
    </header>

    <div class="flex">

        <!-- SIDEBAR -->
        <aside id="sidebar"
            class="fixed md:static inset-y-0 left-0 w-64 bg-white shadow-lg transform -translate-x-full 
                   md:translate-x-0 transition-all duration-300 z-40">

            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold"><?= $data["user"]["name"] ?></h2>
                <p class="text-gray-500 text-sm"><?= $data["user"]["email"] ?></p>
            </div>

            <nav class="flex flex-col gap-1 p-4">
                <a class="px-4 py-2 rounded hover:bg-blue-100" 
                   href="<?= base_url("dashboard/mahasiswa") ?>">Dashboard</a>

                <a class="px-4 py-2 rounded hover:bg-blue-100" 
                   href="<?= base_url("pairing/inbox") ?>">Pairing Inbox</a>

                <a class="px-4 py-2 rounded bg-red-500 text-white mt-4 text-center"
                   href="<?= base_url("auth/logout") ?>">Logout</a>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 md:ml-64">

            <h1 class="text-3xl font-bold mb-6">Dashboard Mahasiswa</h1>

            <!-- BALANCE -->
            <section class="bg-blue-600 text-white rounded-xl p-6 shadow-lg mb-6">
                <p>Saldo Saat Ini</p>
                <h2 class="text-4xl font-bold"><?= number_format($data["summary"]["balance"], 2) ?></h2>
            </section>

            <!-- SUMMARY CARDS -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

                <div class="bg-white p-6 rounded-xl shadow flex flex-col">
                    <span class="text-gray-500 text-sm">Pemasukan</span>
                    <span class="text-3xl font-bold text-green-600">
                        +<?= number_format($data["summary"]["income"], 2) ?>
                    </span>
                </div>

                <div class="bg-white p-6 rounded-xl shadow flex flex-col">
                    <span class="text-gray-500 text-sm">Pengeluaran</span>
                    <span class="text-3xl font-bold text-red-600">
                        <?= number_format($data["summary"]["expense"], 2) ?>
                    </span>
                </div>

            </section>

            <!-- CHART -->
            <section class="bg-white p-6 rounded-xl shadow mb-10">
                <h2 class="text-xl font-bold mb-4">Grafik Aktivitas</h2>
                <div class="h-64">
                    <canvas id="chartStudent"></canvas>
                </div>
            </section>

            <script>
                loadChart("chartStudent", "Transaksi Harian", <?= json_encode($data["chartData"]) ?>);
            </script>

            <!-- HISTORY TABLE -->
            <section class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-xl font-bold mb-4">Riwayat Topup</h2>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Jumlah</th>
                            <th class="py-2">Dari</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data["historyTopup"] as $x): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2"><?= $x["created_at"] ?></td>
                            <td class="py-2 text-green-600 font-semibold">
                                +<?= $x["amount_converted"] ?>
                            </td>
                            <td class="py-2">Orangtua #<?= $x["parent_id"] ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </section>

        </main>

    </div>

</body>

</html>

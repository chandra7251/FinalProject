<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Orangtua</title>

    <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="<?= base_url("assets/js/dashboard.js") ?>"></script>
</head>

<body class="bg-gray-100">

    <!-- MOBILE NAV -->
    <header class="md:hidden bg-white shadow px-4 py-3 flex justify-between items-center">
        <h1 class="font-semibold text-lg">Orangtua</h1>
        <button onclick="toggleSidebar()" class="p-2 bg-gray-200 rounded">☰</button>
    </header>

    <div class="flex">

        <!-- SIDEBAR -->
        <aside id="sidebar"
            class="fixed md:static inset-y-0 left-0 w-64 bg-white shadow-lg transform -translate-x-full 
                   md:translate-x-0 transition-all duration-300 z-40">

            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold"><?= $data["parent"]["name"] ?></h2>
                <p class="text-gray-500 text-sm"><?= $data["parent"]["email"] ?></p>
            </div>

            <nav class="flex flex-col gap-1 p-4">
                <a class="px-4 py-2 rounded hover:bg-blue-100"
                   href="<?= base_url("dashboard/orangtua") ?>">Dashboard</a>

                <a class="px-4 py-2 rounded hover:bg-blue-100"
                   href="<?= base_url("pairing/request") ?>">Request Pairing</a>

                <a class="px-4 py-2 mt-4 bg-red-500 text-white rounded text-center"
                   href="<?= base_url("auth/logout") ?>">Logout</a>
            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-6 md:ml-64">

            <h1 class="text-3xl font-bold mb-6">Dashboard Orangtua</h1>

            <?php if (!$data["student"]): ?>

                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <h2 class="text-xl font-bold mb-2">Belum Terhubung</h2>
                    <p class="text-gray-500 mb-4">
                        Lakukan permintaan pairing terlebih dahulu.
                    </p>

                    <a href="<?= base_url("pairing/request") ?>"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                        Request Pairing
                    </a>
                </div>

            <?php else: ?>

                <!-- STUDENT CARD -->
                <section class="bg-white p-6 rounded-xl shadow mb-8">
                    <h2 class="text-2xl font-bold mb-1"><?= $data["student"]["student_name"] ?></h2>
                    <p class="text-gray-600"><?= $data["student"]["student_email"] ?></p>

                    <div class="mt-4">
                        <p class="text-gray-500 text-sm">Saldo Anak</p>
                        <p class="text-4xl text-blue-600 font-bold">
                            <?= number_format($data["summary"]["balance"], 2) ?>
                        </p>
                    </div>

                    <a href="<?= base_url("topup/form") ?>"
                       class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg">
                        + Transfer / Topup
                    </a>
                </section>

                <!-- SUMMARY -->
                <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-xl shadow">
                        <p class="text-gray-500 text-sm">Pemasukan</p>
                        <p class="text-3xl font-bold text-green-600">
                            +<?= number_format($data["summary"]["income"], 2) ?>
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow">
                        <p class="text-gray-500 text-sm">Pengeluaran</p>
                        <p class="text-3xl font-bold text-red-600">
                            <?= number_format($data["summary"]["expense"], 2) ?>
                        </p>
                    </div>
                </section>

                <!-- CHART -->
                <section class="bg-white p-6 rounded-xl shadow mb-10">
                    <h2 class="text-xl font-bold mb-4">Grafik Keuangan Anak</h2>
                    <div class="h-64">
                        <canvas id="chartParent"></canvas>
                    </div>
                </section>

                <script>
                    loadChart("chartParent", "Transaksi Anak", <?= json_encode($data["chartData"]) ?>);
                </script>

                <!-- HISTORY -->
                <section class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-xl font-bold mb-4">Riwayat Transfer</h2>

                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Jumlah</th>
                                <th class="py-2">Mata Uang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data["history"] as $t): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2"><?= $t["created_at"] ?></td>
                                <td class="py-2 text-blue-600 font-semibold">
                                    +<?= $t["amount_converted"] ?>
                                </td>
                                <td class="py-2"><?= $t["currency_original"] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>

            <?php endif; ?>

        </main>

    </div>

</body>
</html>

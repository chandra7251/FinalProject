<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="<?= base_url("assets/js/dashboard.js") ?>"></script>
</head>

<body class="bg-gray-100">

    <!-- MOBILE TOP NAV -->
    <header class="md:hidden bg-white shadow px-4 py-3 flex justify-between items-center">
        <h1 class="font-semibold text-lg">Admin</h1>
        <button onclick="toggleSidebar()" class="p-2 bg-gray-200 rounded-md">☰</button>
    </header>

    <div class="flex">

        <!-- SIDEBAR -->
        <aside id="sidebar"
            class="fixed md:static inset-y-0 left-0 w-64 bg-white shadow-lg transform
                   -translate-x-full md:translate-x-0 transition-all duration-300 z-40">

            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold">Administrator</h2>
                <p class="text-gray-500 text-sm">Panel Kontrol</p>
            </div>

            <nav class="flex flex-col gap-1 p-4">
                <a class="px-4 py-2 rounded hover:bg-blue-100 
                   <?php if(true) echo 'bg-blue-200 font-semibold'; ?>"
                    href="<?= base_url("dashboard/admin") ?>">Dashboard</a>

                <a class="px-4 py-2 rounded hover:bg-blue-100"
                    href="<?= base_url("pairing/request") ?>">Request Pairing</a>

                <a class="px-4 py-2 rounded hover:bg-blue-100"
                    href="<?= base_url("dashboard/orangtua") ?>">Orangtua</a>

                <a class="px-4 py-2 rounded hover:bg-blue-100"
                    href="<?= base_url("dashboard/mahasiswa") ?>">Mahasiswa</a>

                <a class="px-4 py-2 mt-4 bg-red-500 text-white rounded text-center"
                    href="<?= base_url("auth/logout") ?>">Logout</a>
            </nav>
        </aside>

        <!-- MAIN -->
        <main class="flex-1 p-6 md:ml-64">

            <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

            <!-- SUMMARY CARDS -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

                <div class="bg-white shadow-md p-6 rounded-xl flex flex-col">
                    <span class="text-gray-500">Total User</span>
                    <span class="text-4xl font-bold text-blue-600 mt-2">
                        <?= $data["totalUsers"] ?>
                    </span>
                </div>

                <div class="bg-white shadow-md p-6 rounded-xl flex flex-col">
                    <span class="text-gray-500">Total Pairing</span>
                    <span class="text-4xl font-bold text-green-600 mt-2">
                        <?= $data["totalPairing"] ?>
                    </span>
                </div>

                <div class="bg-white shadow-md p-6 rounded-xl flex flex-col">
                    <span class="text-gray-500">Log Terbaru</span>
                    <span class="text-4xl font-bold text-purple-600 mt-2">
                        <?= count($data["auditLogs"]) ?>
                    </span>
                </div>

            </section>

            <!-- OPTIONAL: CHART -->
            <section class="bg-white p-6 rounded-xl shadow mb-10">
                <h2 class="text-xl font-bold mb-4">Activity Overview</h2>
                <div class="h-64">
                    <canvas id="chartAdmin"></canvas>
                </div>
            </section>

            <script>
                // Dummy chart admin
                loadChart("chartAdmin", "Activity", [
                    { tgl: "2025-01-01", total: 5 },
                    { tgl: "2025-01-02", total: 8 },
                    { tgl: "2025-01-03", total: 4 },
                ]);
            </script>

            <!-- AUDIT TABLE -->
            <section class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-xl font-bold mb-4">Audit Logs</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[600px]">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-2">User</th>
                                <th class="py-2">Aksi</th>
                                <th class="py-2">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php foreach ($data["auditLogs"] as $log): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2">
                                        <?= $log["name"] ?? "Unknown" ?>
                                    </td>
                                    <td class="py-2"><?= $log["action"] ?></td>
                                    <td class="py-2 text-gray-500"><?= $log["created_at"] ?></td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            </section>

        </main>

    </div>

</body>

</html>

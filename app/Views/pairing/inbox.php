<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pairing Inbox</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="bg-gray-100 p-6">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">

        <h2 class="text-2xl font-bold mb-6">Permintaan Pairing</h2>

        <?php if (empty($pendings)) : ?>
            <p class="text-gray-500">Tidak ada permintaan pairing.</p>
        <?php else: ?>

        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="py-2 px-2">Orangtua</th>
                    <th class="py-2 px-2">Email</th>
                    <th class="py-2 px-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($pendings as $p): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-2"><?= $p['parent_name'] ?></td>
                    <td class="py-2 px-2"><?= $p['parent_email'] ?></td>
                    <td class="py-2 px-2 flex gap-2">

                        <button 
                            class="bg-green-600 text-white px-4 py-1 rounded"
                            onclick="pairApprove(<?= $p['id'] ?>)">
                            Approve
                        </button>

                        <button 
                            class="bg-red-600 text-white px-4 py-1 rounded"
                            onclick="pairReject(<?= $p['id'] ?>)">
                            Reject
                        </button>

                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php endif; ?>

        <div id="response" class="mt-4"></div>

    </div>

<script>
function pairApprove(id) {
    let form = new FormData();
    form.append("pairing_id", id);

    fetch("<?= rtrim(base_url(), '/') ?>/pairing/approve", {
        method: "POST",
        body: form
    })
    .then(r => r.json())
    .then(res => {
        console.log("RES:", res);

        let div = document.getElementById("response");

        if (!res.success) {
            div.innerHTML = `<p class='bg-red-100 p-3 text-red-700 rounded'>${res.error}</p>`;
            return;
        }

        div.innerHTML = `<p class='bg-green-100 p-3 text-green-700 rounded'>Berhasil di-approve!</p>`;
        setTimeout(() => location.reload(), 800);
    })
    .catch(err => console.error("FETCH ERROR:", err));
}


function pairReject(id) {
    let form = new FormData();
    form.append("pairing_id", id);

    fetch("<?= base_url('pairing/reject') ?>", {
        method: "POST",
        body: form
    })
    .then(r => r.json())
    .then(res => {
        document.getElementById("response").innerHTML = 
            `<p class="mt-3 p-3 rounded bg-red-100 text-red-700">
                ${res.success ? 'Berhasil ditolak!' : res.error}
            </p>`;
        setTimeout(() => location.reload(), 900);
    });
}
</script>

</body>
</html>

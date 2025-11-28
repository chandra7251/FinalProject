<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Pairing</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script defer src="<?= base_url('assets/js/dashboard.js') ?>"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg p-8 rounded-xl w-full max-w-md">

        <h2 class="text-2xl font-bold mb-4">Request Pairing</h2>
        <p class="text-gray-500 mb-4">Masukkan email mahasiswa untuk menghubungkan akun.</p>

        <form id="pairForm" class="flex flex-col gap-4">

            <input 
                type="email" 
                name="student_email" 
                placeholder="Email Mahasiswa"
                class="border px-4 py-2 rounded-lg w-full"
                required
            >

            <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                Kirim Request
            </button>

        </form>

        <div id="result" class="mt-4 text-sm"></div>

    </div>

<script>
document.getElementById("pairForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const form = new FormData(e.target);

    let res = await fetch("<?= base_url('pairing/request') ?>", {
        method: "POST",
        body: form
    });

    let data = await res.json();

    document.getElementById("result").innerHTML =
        `<div class="mt-3 p-3 rounded 
            ${data.success ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">
            ${data.success ? 'Pairing request berhasil dikirim!' : data.error}
        </div>`;
});
</script>

</body>
</html>

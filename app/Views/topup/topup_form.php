<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Topup ke Mahasiswa</title>

    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .card {
            background: #fff; padding: 20px; border-radius: 8px;
            width: 350px; margin: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }
        label, input, select { width: 100%; margin-bottom: 10px; }
        button {
            padding: 10px; background: #3498db;
            color: #fff; border: none;
            width: 100%; cursor: pointer; border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Topup Untuk Anak</h2>

    <form id="topForm">
        <label>Jumlah</label>
        <input type="number" name="amount" required>

        <label>Mata Uang</label>
        <select name="currency">
            <option value="IDR">IDR</option>
        </select>

        <button type="submit">Kirim Topup</button>
    </form>

    <p id="result"></p>
</div>

<script>
document.getElementById("topForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    let form = new FormData(e.target);

    let res = await fetch("<?= base_url('topup/submit') ?>", {
        method: "POST",
        body: form
    });

    let out = await res.json();

    document.getElementById("result").style.color = out.success ? "green" : "red";
    document.getElementById("result").innerText = out.success ? 
        "Topup berhasil!" : (out.error ?? "Gagal");
});
</script>

</body>
</html>

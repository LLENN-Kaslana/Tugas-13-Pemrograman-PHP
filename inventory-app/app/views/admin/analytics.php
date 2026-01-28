<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Data Analis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; }
        .sidebar { background: #0f172a; width: 260px; min-height: 100vh; position: fixed; }
        .main { margin-left: 260px; width: calc(100% - 260px); }
    </style>
</head>
<body class="flex">
    <?php include 'app/views/layouts/sidebar.php'; ?>
    <main class="main p-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Analisis Performa</h1>
        <p class="text-slate-400 mb-10">Visualisasi data aset perusahaan secara mendalam.</p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm">
                <h3 class="font-bold mb-6">Perbandingan Harga</h3>
                <canvas id="bar"></canvas>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm">
                <h3 class="font-bold mb-6">Distribusi Stok</h3>
                <canvas id="pie"></canvas>
            </div>
        </div>

        <script>
            const d = <?= json_encode($data) ?>;
            new Chart(document.getElementById('bar'), {
                type: 'bar',
                data: {
                    labels: d.map(x => x.name),
                    datasets: [{ label: 'Harga', data: d.map(x => x.price), backgroundColor: '#6366f1', borderRadius: 10 }]
                }
            });
            new Chart(document.getElementById('pie'), {
                type: 'doughnut',
                data: {
                    labels: d.map(x => x.name),
                    datasets: [{ data: d.map(x => x.stock), backgroundColor: ['#4f46e5','#818cf8','#c7d2fe'] }]
                }
            });
        </script>
    </main>
</body>
</html>
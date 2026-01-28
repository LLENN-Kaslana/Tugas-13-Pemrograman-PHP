<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dash UI - Enterprise Analytics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar { background: #0f172a; width: 260px; min-height: 100vh; position: fixed; z-index: 50; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; }
        .card-glass { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px); border: 1px solid rgba(226, 232, 240, 0.8); }
        .btn-indigo { background: #4f46e5; transition: all 0.3s ease; }
        .btn-indigo:hover { background: #4338ca; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4); }
    </style>
</head>
<body class="flex">

    <aside class="sidebar p-6 hidden md:block">
        <div class="flex items-center text-white text-xl font-bold mb-10">
            <div class="p-2 bg-indigo-500 rounded-lg mr-3"><i class="fas fa-chart-line"></i></div>
            Enterprise AI
        </div>
        <nav class="space-y-2">
            <a href="#" class="flex items-center space-x-3 p-3 text-gray-400 hover:text-white rounded-xl transition">
                <i class="fas fa-columns w-5"></i> <span>Dashboard</span>
            </a>
            <div class="pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase">Analisis</div>
            <a href="index.php" class="flex items-center space-x-3 p-3 bg-indigo-600 text-white rounded-xl shadow-lg">
                <i class="fas fa-database w-5"></i> <span>Data Analis</span>
            </a>
            <a href="#" class="flex items-center space-x-3 p-3 text-gray-400 hover:text-white transition">
                <i class="fas fa-project-diagram w-5"></i> <span>Market Share</span>
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="h-16 bg-white/80 border-b flex items-center justify-between px-8 sticky top-0 backdrop-blur-md z-40">
            <div class="flex items-center bg-gray-100 rounded-full px-4 py-1.5 w-80">
                <i class="fas fa-search text-gray-400 text-xs mr-2"></i>
                <input type="text" placeholder="Cari data produk..." class="bg-transparent border-none text-xs focus:ring-0 w-full">
            </div>
            <div class="flex items-center space-x-4">
                <i class="far fa-bell text-gray-400 cursor-pointer"></i>
                <img src="https://ui-avatars.com/api/?name=Admin&background=4f46e5&color=fff" class="w-8 h-8 rounded-full ring-2 ring-indigo-50">
            </div>
        </div>

        <div class="bg-indigo-700 px-8 pt-10 pb-36">
            <div class="flex justify-between items-end">
                <div class="animate__animated animate__fadeIn">
                    <h1 class="text-3xl font-bold text-white mb-2">Pusat Analisis Data</h1>
                    <p class="text-indigo-100 opacity-80">Monitor harga, stok, dan performa aset Anda secara real-time.</p>
                </div>
                <button onclick="handleOpenModal()" class="bg-white text-indigo-700 font-bold px-6 py-3 rounded-2xl shadow-xl hover:bg-indigo-50 transition active:scale-95">
                    <i class="fas fa-plus mr-2"></i> Tambah Data Baru
                </button>
            </div>
        </div>

        <div class="px-8 -mt-24 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="card-glass p-6 rounded-3xl shadow-sm animate__animated animate__fadeInUp">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6 text-center">Distribusi Kategori</h3>
                    <canvas id="chartPie" height="250"></canvas>
                </div>
                <div class="card-glass p-6 rounded-3xl shadow-sm lg:col-span-2 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Analisis Perbandingan Harga (IDR)</h3>
                    <canvas id="chartBar" height="110"></canvas>
                </div>
            </div>

            <div class="card-glass rounded-3xl shadow-sm overflow-hidden mb-10 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <div class="p-6 border-b flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-lg">Rincian Aset Produk</h2>
                    <div class="flex space-x-2">
                        <span class="p-2 bg-gray-50 rounded-lg text-xs font-bold text-gray-500 border">Total: <?= count($chartData) ?> Item</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/50 text-xs font-bold text-gray-400 uppercase italic">
                            <tr>
                                <th class="px-6 py-4">Informasi Produk</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Harga Unit</th>
                                <th class="px-6 py-4">Stok Terkini</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach($chartData as $p): ?>
                            <tr class="hover:bg-indigo-50/40 transition group">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-700"><?= $p['name'] ?></div>
                                    <div class="text-[10px] text-gray-400 uppercase tracking-tighter">ID: #PROD-00<?= $p['id'] ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[11px] font-bold"><?= $p['category'] ?></span>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-600">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 rounded-full mr-2 <?= $p['stock'] < 5 ? 'bg-red-500' : 'bg-emerald-500' ?>"></div>
                                        <span class="text-sm font-semibold"><?= $p['stock'] ?> Pcs</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <button onclick='handleEdit(<?= json_encode($p) ?>)' class="w-8 h-8 rounded-lg flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition shadow-sm">
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                        <a href="index.php?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus data ini?')" class="w-8 h-8 rounded-lg flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition shadow-sm">
                                            <i class="fas fa-trash text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div id="modalForm" class="fixed inset-0 bg-slate-900/80 backdrop-blur-md hidden z-[100] flex items-center justify-center p-4">
        <div class="bg-white rounded-[2rem] p-8 w-full max-w-lg shadow-2xl animate__animated animate__zoomIn">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Manajemen Aset</h2>
                    <p class="text-sm text-gray-400">Silakan lengkapi parameter data analis.</p>
                </div>
                <button onclick="handleCloseModal()" class="text-gray-300 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
            </div>
            
            <form action="index.php?action=add" method="POST" class="space-y-4">
                <input type="hidden" name="id" id="f_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Nama Produk</label>
                        <input type="text" name="name" id="f_name" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none border transition" placeholder="Contoh: MacBook Pro M3" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Kategori</label>
                        <select name="category" id="f_category" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none border transition">
                            <option value="Elektronik">Elektronik</option>
                            <option value="Furniture">Furniture</option>
                            <option value="Fashion">Fashion</option>
                            <option value="Aksesoris">Aksesoris</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Stok (Unit)</label>
                        <input type="number" name="stock" id="f_stock" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none border transition" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Harga Unit (IDR)</label>
                        <input type="number" name="price" id="f_price" class="w-full px-4 py-3 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none border transition font-bold text-indigo-600" required>
                    </div>
                </div>
                <div class="flex space-x-3 pt-6">
                    <button type="button" onclick="handleCloseModal()" class="flex-1 py-4 text-gray-400 font-bold hover:bg-gray-50 rounded-2xl transition">Batal</button>
                    <button type="submit" class="flex-1 py-4 btn-indigo text-white font-bold rounded-2xl shadow-lg">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- DATA ANALYST LOGIC (CHART.JS) ---
        const dataMaster = <?= json_encode($chartData) ?>;
        
        // Bar Chart - Harga
        new Chart(document.getElementById('chartBar'), {
            type: 'bar',
            data: {
                labels: dataMaster.map(d => d.name),
                datasets: [{
                    label: 'Harga',
                    data: dataMaster.map(d => d.price),
                    backgroundColor: '#6366f1',
                    borderRadius: 12,
                    borderSkipped: false,
                }]
            },
            options: { 
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
            }
        });

        // Pie Chart - Stok
        new Chart(document.getElementById('chartPie'), {
            type: 'doughnut',
            data: {
                labels: dataMaster.map(d => d.name),
                datasets: [{
                    data: dataMaster.map(d => d.stock),
                    backgroundColor: ['#4f46e5', '#818cf8', '#c7d2fe', '#e0e7ff', '#6366f1'],
                    borderWidth: 0,
                }]
            },
            options: { cutout: '75%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } } }
        });

        // --- INTERACTION LOGIC (MODAL) ---
        const modal = document.getElementById('modalForm');

        function handleOpenModal() {
            document.getElementById('modalTitle').innerText = "Tambah Data Baru";
            document.getElementById('f_id').value = "";
            document.getElementById('f_name').value = "";
            document.getElementById('f_price').value = "";
            document.getElementById('f_stock').value = "";
            modal.classList.remove('hidden');
        }

        function handleCloseModal() {
            modal.classList.add('hidden');
        }

        function handleEdit(data) {
            document.getElementById('modalTitle').innerText = "Edit Analisis Data";
            document.getElementById('f_id').value = data.id;
            document.getElementById('f_name').value = data.name;
            document.getElementById('f_category').value = data.category;
            document.getElementById('f_price').value = data.price;
            document.getElementById('f_stock').value = data.stock;
            modal.classList.remove('hidden');
        }

        // Tutup modal jika klik di luar area modal
        window.onclick = function(event) {
            if (event.target == modal) handleCloseModal();
        }
    </script>
</body>
</html>
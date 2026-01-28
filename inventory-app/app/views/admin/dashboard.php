<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar { background: #0f172a; width: 260px; min-height: 100vh; position: fixed; }
        .main { margin-left: 260px; width: calc(100% - 260px); }
    </style>
</head>
<body class="flex">
    <?php include 'app/views/layouts/sidebar.php'; ?>
    
    <main class="main p-8">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-bold text-slate-800">Admin Dashboard</h1>
            <button onclick="openAddModal()" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition active:scale-95">
                <i class="fas fa-plus mr-2"></i> Item Baru
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <p class="text-gray-400 text-xs font-bold uppercase mb-2">Total Produk</p>
                <h2 class="text-4xl font-bold text-slate-800"><?= count($data) ?></h2>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden animate__animated animate__fadeIn">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-400 text-[11px] uppercase font-bold tracking-widest">
                    <tr>
                        <th class="p-6">Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php foreach($data as $p): ?>
                    <tr class="hover:bg-indigo-50/30 transition group">
                        <td class="p-6 font-semibold text-slate-700"><?= $p['name'] ?></td>
                        <td><span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[10px] font-bold"><?= $p['category'] ?></span></td>
                        <td class="font-bold text-slate-800">Rp <?= number_format($p['price'],0,',','.') ?></td>
                        <td class="text-sm text-slate-500"><?= $p['stock'] ?> Pcs</td>
                        <td class="text-center">
                            <div class="flex justify-center space-x-2">
                                <button onclick='showDetail(<?= json_encode($p) ?>)' class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition"><i class="fas fa-eye text-xs"></i></button>
                                <button onclick='openEditModal(<?= json_encode($p) ?>)' class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition"><i class="fas fa-edit text-xs"></i></button>
                                <a href="index.php?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus item ini?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition"><i class="fas fa-trash text-xs"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalForm" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-[2.5rem] p-8 w-full max-w-md shadow-2xl animate__animated animate__zoomIn">
            <h2 id="modalTitle" class="text-2xl font-bold mb-6 text-gray-800">Tambah Produk</h2>
            <form action="index.php?action=add" method="POST" class="space-y-4">
                <input type="hidden" name="id" id="f_id">
                <input type="text" name="name" id="f_name" placeholder="Nama Produk" class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none" required>
                <select name="category" id="f_category" class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="Fashion">Fashion</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Makanan">Makanan</option>
                </select>
                <div class="flex gap-4">
                    <input type="number" name="price" id="f_price" placeholder="Harga" class="w-1/2 px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    <input type="number" name="stock" id="f_stock" placeholder="Stok" class="w-1/2 px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none" required>
                </div>
                <div class="flex space-x-3 pt-4">
                    <button type="button" onclick="closeModal('modalForm')" class="flex-1 py-3 text-gray-400 font-bold hover:bg-gray-100 rounded-2xl transition">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg hover:bg-indigo-700 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalDetail" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-[2.5rem] p-10 w-full max-w-sm shadow-2xl animate__animated animate__fadeInUp">
            <div class="text-center mb-6">
                <div class="w-20 h-20 bg-indigo-100 text-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 id="d_name" class="text-2xl font-bold text-gray-800">Nama Produk</h3>
                <p id="d_category" class="text-indigo-500 font-semibold text-sm">Kategori</p>
            </div>
            <div class="space-y-4 border-t border-b border-gray-100 py-6 mb-6">
                <div class="flex justify-between"><span class="text-gray-400">Harga Satuan</span><span id="d_price" class="font-bold text-gray-800">Rp 0</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Stok Gudang</span><span id="d_stock" class="font-bold text-gray-800">0 Pcs</span></div>
            </div>
            <button onclick="closeModal('modalDetail')" class="w-full py-4 bg-gray-100 text-gray-600 font-bold rounded-2xl hover:bg-gray-200 transition">Tutup Detail</button>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerText = "Tambah Produk";
            document.getElementById('f_id').value = "";
            document.getElementById('f_name').value = "";
            document.getElementById('f_price').value = "";
            document.getElementById('f_stock').value = "";
            document.getElementById('modalForm').classList.remove('hidden');
        }

        function openEditModal(p) {
            document.getElementById('modalTitle').innerText = "Edit Produk";
            document.getElementById('f_id').value = p.id;
            document.getElementById('f_name').value = p.name;
            document.getElementById('f_category').value = p.category;
            document.getElementById('f_price').value = p.price;
            document.getElementById('f_stock').value = p.stock;
            document.getElementById('modalForm').classList.remove('hidden');
        }

        function showDetail(p) {
            document.getElementById('d_name').innerText = p.name;
            document.getElementById('d_category').innerText = p.category;
            document.getElementById('d_price').innerText = "Rp " + parseInt(p.price).toLocaleString('id-ID');
            document.getElementById('d_stock').innerText = p.stock + " Pcs";
            document.getElementById('modalDetail').classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>
</body>
</html>
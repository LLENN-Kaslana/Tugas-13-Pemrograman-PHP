<aside class="sidebar p-6 hidden md:block">
    <div class="flex items-center text-white text-xl font-bold mb-10">
        <div class="p-2 bg-indigo-500 rounded-lg mr-3"><i class="fas fa-shield-alt"></i></div>
        Admin Core
    </div>
    <nav class="space-y-2">
        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest px-3 mb-2">Main Menu</p>
        <a href="index.php?page=dashboard" class="flex items-center space-x-3 p-3 <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-400 hover:text-white' ?> rounded-xl transition">
            <i class="fas fa-home w-5"></i> <span>Dashboard</span>
        </a>
        <a href="index.php?page=analytics" class="flex items-center space-x-3 p-3 <?= (isset($_GET['page']) && $_GET['page'] == 'analytics') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-400 hover:text-white' ?> rounded-xl transition">
            <i class="fas fa-chart-pie w-5"></i> <span>Data Analis</span>
        </a>
        <div class="pt-6 text-[10px] font-bold text-gray-500 uppercase tracking-widest px-3 mb-2">System</div>
        <a href="#" class="flex items-center space-x-3 p-3 text-gray-400 hover:text-white transition">
            <i class="fas fa-users-cog w-5"></i> <span>User Management</span>
        </a>
        <a href="#" class="flex items-center space-x-3 p-3 text-gray-400 hover:text-white transition">
            <i class="fas fa-cog w-5"></i> <span>Settings</span>
        </a>
    </nav>
</aside>
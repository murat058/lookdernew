<?php
// Simulation der Admin-Daten
$total_revenue = "142.500,00 €";
$pending_withdrawals = 12;
$pending_uploads = 8;
$reports_count = 3;

$users = [
    ['id' => 1, 'name' => 'Max Mustermann', 'role' => 'User', 'status' => 'Aktiv'],
    ['id' => 2, 'name' => 'Julia Bloom', 'role' => 'Creator', 'status' => 'Verifizierung ausstehend'],
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Panel | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-sidebar { width: 280px; min-height: 100vh; }
        .stat-card:hover { transform: translateY(-5px); transition: all 0.3s ease; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 font-sans flex">

    <aside class="admin-sidebar bg-slate-900 text-white flex flex-col sticky top-0 h-screen overflow-y-auto">
        <div class="p-8 text-2xl font-black italic tracking-tighter text-blue-500 border-b border-slate-800">
            lookder <span class="text-xs font-bold text-slate-500 block uppercase tracking-widest">Admin Control</span>
        </div>

        <nav class="flex-grow p-6 space-y-2">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4">Management</p>
            <a href="#users" class="flex items-center space-x-3 px-4 py-3 bg-blue-600 rounded-xl font-bold"><i class="fas fa-users w-5"></i> <span>User & Creator</span></a>
            <a href="#uploads" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-cloud-upload-alt w-5"></i> <span>Uploads</span> <span class="ml-auto bg-red-500 text-[10px] px-2 py-0.5 rounded-full text-white">8</span></a>
            <a href="#payouts" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-money-check-alt w-5"></i> <span>Auszahlungen</span></a>
            <a href="#reports" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-exclamation-triangle w-5"></i> <span>Reports</span></a>
            
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mt-8 mb-4">Kommunikation</p>
            <a href="#broadcast" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-bullhorn w-5"></i> <span>Massen-Nachricht</span></a>
            <a href="#tips" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-lightbulb w-5"></i> <span>Creator Tipps</span></a>

            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mt-8 mb-4">System-Einstellungen</p>
            <a href="#settings" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-cog w-5"></i> <span>Konfiguration</span></a>
            <a href="#security" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-800 rounded-xl transition"><i class="fas fa-shield-alt w-5"></i> <span>IP Sperren</span></a>
        </nav>

        <div class="p-6 border-t border-slate-800">
            <a href="logout.php" class="text-red-400 text-sm font-bold flex items-center space-x-2"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </aside>

    <main class="flex-grow p-10">
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 stat-card">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Gesamteinnahmen</p>
                <p class="text-2xl font-black text-green-600"><?php echo $total_revenue; ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 stat-card">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Auszahlungen offen</p>
                <p class="text-2xl font-black text-orange-500"><?php echo $pending_withdrawals; ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 stat-card text-blue-600">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Neue Reports</p>
                <p class="text-2xl font-black"><?php echo $reports_count; ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 stat-card">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Kommission</p>
                <p class="text-2xl font-black text-slate-800">20%</p>
            </div>
        </div>

        <section id="users" class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden mb-12">
            <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-black italic text-lg uppercase tracking-tight">User & Creator Management</h3>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-xl text-xs font-bold">+ User anlegen</button>
            </div>
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-8 py-4">Name</th>
                        <th class="px-8 py-4">Rolle</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4 text-right">Aktionen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php foreach($users as $user): ?>
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-8 py-4 font-bold text-sm"><?php echo $user['name']; ?></td>
                        <td class="px-8 py-4"><span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-bold"><?php echo $user['role']; ?></span></td>
                        <td class="px-8 py-4"><span class="text-xs font-medium text-green-500"><?php echo $user['status']; ?></span></td>
                        <td class="px-8 py-4 text-right space-x-2">
                            <button title="Medien ansehen" class="p-2 text-slate-400 hover:text-blue-600"><i class="fas fa-images"></i></button>
                            <button title="Nachricht" class="p-2 text-slate-400 hover:text-blue-600"><i class="fas fa-envelope"></i></button>
                            <button title="Passwort ändern" class="p-2 text-slate-400 hover:text-yellow-600"><i class="fas fa-key"></i></button>
                            <button title="Sperren" class="p-2 text-slate-400 hover:text-red-600"><i class="fas fa-ban"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section id="settings" class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="font-black italic text-lg uppercase mb-6"><i class="fab fa-stripe text-blue-500 mr-2"></i> Payment Settings</h3>
                <form class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Plattform Kommission (%)</label>
                        <input type="number" value="20" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Stripe Mode</label>
                        <select class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl font-bold text-sm">
                            <option>Test Mode</option>
                            <option>Live Mode</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" placeholder="Public Key" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-xs">
                        <input type="password" placeholder="Secret Key" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-xs">
                    </div>
                    <button class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold text-sm">Einstellungen speichern</button>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="font-black italic text-lg uppercase mb-6"><i class="fas fa-paper-plane text-purple-500 mr-2"></i> SMTP / Email</h3>
                <form class="space-y-4">
                    <input type="text" placeholder="SMTP Host" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" placeholder="User" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm">
                        <input type="password" placeholder="Passwort" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm">
                    </div>
                    <div class="flex space-x-4">
                        <button class="flex-grow py-3 bg-slate-900 text-white rounded-xl font-bold text-sm">Speichern</button>
                        <button class="px-6 py-3 bg-purple-100 text-purple-600 rounded-xl font-bold text-sm">Test Mail</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="font-black italic text-lg uppercase mb-6"><i class="fab fa-google text-red-500 mr-2"></i> Google Auth</h3>
                <div class="flex items-center justify-between mb-4 bg-slate-50 p-4 rounded-2xl">
                    <span class="text-sm font-bold">Anmeldung via Google erlauben</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                    </label>
                </div>
                <input type="text" placeholder="Google Client ID" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-xs mb-3">
                <input type="password" placeholder="Google Client Secret" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-xs">
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="font-black italic text-lg uppercase mb-6"><i class="fas fa-lightbulb text-yellow-500 mr-2"></i> Creator Dashboard Tipps</h3>
                <textarea class="w-full h-32 bg-slate-50 border border-slate-100 rounded-xl p-4 text-sm outline-none focus:ring-2 focus:ring-blue-500" placeholder="Schreibe Tipps, die Creatoren in ihrem Dashboard sehen..."></textarea>
                <button class="w-full mt-4 py-3 bg-yellow-500 text-white rounded-xl font-bold text-sm shadow-lg shadow-yellow-100">Tipps aktualisieren</button>
            </div>
        </section>
    </main>

</body>
</html>
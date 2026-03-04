<?php
// Admin Simulation
$ticket_id = 102;
$user_info = ['name' => 'Julia Bloom', 'id' => 45, 'role' => 'Creator'];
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


<div class="flex flex-col lg:flex-row gap-8">
    <div class="flex-grow space-y-6">
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col h-[600px]">
            <div class="p-6 border-b border-slate-50 font-black italic text-lg uppercase tracking-tight">
                Konversation mit <?php echo $user_info['name']; ?>
            </div>
            
            <div class="flex-grow p-6 overflow-y-auto space-y-4 bg-slate-50/20">
                <div class="flex justify-start">
                    <div class="bg-white border border-slate-100 p-4 rounded-2xl rounded-tl-none max-w-md shadow-sm">
                        <p class="text-sm text-slate-600">Meine Auszahlung vom 01.03. ist noch nicht da.</p>
                        <span class="text-[9px] text-slate-400 font-bold uppercase block mt-2">Vor 4 Stunden</span>
                    </div>
                </div>
                <div class="flex justify-end">
                    <div class="bg-slate-900 text-white p-4 rounded-2xl rounded-tr-none max-w-md shadow-sm">
                        <p class="text-sm">Wir prüfen das aktuell. Bitte gedulde dich.</p>
                        <span class="text-[9px] text-slate-500 font-bold uppercase block mt-2">Vor 2 Stunden</span>
                    </div>
                </div>
            </div>

            <div class="p-6 border-t border-slate-50">
                <textarea class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm mb-4 resize-none h-24" placeholder="Antwort schreiben..."></textarea>
                <div class="flex justify-between items-center">
                    <button class="text-xs font-bold text-slate-400 hover:text-blue-600 transition"><i class="fas fa-paperclip mr-2"></i> Anhang hinzufügen</button>
                    <button class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black text-xs shadow-lg shadow-blue-100">ANTWORT SENDEN</button>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-80 space-y-6">
        <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm">
            <h4 class="font-black text-[10px] uppercase tracking-widest text-slate-400 mb-4">Ticket Status</h4>
            <select class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-bold mb-4">
                <option>Offen</option>
                <option selected>In Bearbeitung</option>
                <option>Wartet auf User</option>
                <option>Geschlossen</option>
            </select>
            <button class="w-full py-3 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">Update Status</button>
        </div>

        <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm">
            <h4 class="font-black text-[10px] uppercase tracking-widest text-slate-400 mb-4">Nutzer Info</h4>
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 font-black">J</div>
                <div>
                    <p class="text-sm font-bold"><?php echo $user_info['name']; ?></p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest"><?php echo $user_info['role']; ?></p>
                </div>
            </div>
            <a href="admin_user_detail.php?id=45" class="block text-center py-2 border border-slate-100 rounded-lg text-[10px] font-black text-slate-400 hover:bg-slate-50 transition uppercase">Profil ansehen</a>
        </div>
    </div>
</div>
    </main>

</body>
</html>
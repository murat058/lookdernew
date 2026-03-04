        <?php
// Simulation der Admin-Ticket-Liste
$admin_tickets = [
    ['id' => 102, 'user' => 'Julia Bloom', 'subject' => 'Auszahlung verzögert', 'status' => 'Neu', 'priority' => 'Hoch'],
    ['id' => 101, 'user' => 'Fan_99', 'subject' => 'Login Probleme', 'status' => 'Wartet auf User', 'priority' => 'Normal']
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


<section id="admin-tickets" class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-8 border-b border-slate-50 flex justify-between items-center">
        <h3 class="font-black italic text-xl uppercase tracking-tight">Support <span class="text-blue-600">Inbox</span></h3>
        <div class="flex space-x-2">
            <span class="px-3 py-1 bg-red-100 text-red-600 text-[10px] font-black rounded-lg">2 NEUE TICKETS</span>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">
                <tr>
                    <th class="px-8 py-5">Ticket #</th>
                    <th class="px-8 py-5">Nutzer</th>
                    <th class="px-8 py-5">Betreff</th>
                    <th class="px-8 py-5">Status</th>
                    <th class="px-8 py-5 text-right">Aktion</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($admin_tickets as $at): ?>
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-8 py-5 font-black text-slate-400 italic">#<?php echo $at['id']; ?></td>
                    <td class="px-8 py-5 font-bold text-sm"><?php echo $at['user']; ?></td>
                    <td class="px-8 py-5 text-sm font-medium"><?php echo $at['subject']; ?></td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase
                            <?php echo $at['status'] == 'Neu' ? 'bg-red-50 text-red-600' : 'bg-orange-50 text-orange-600'; ?>">
                            <?php echo $at['status']; ?>
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <button class="bg-slate-900 text-white px-4 py-2 rounded-xl text-[10px] font-black hover:bg-blue-600 transition">BEARBEITEN</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
    </main>

</body>
</html>
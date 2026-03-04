<?php
// Simulation der Tickets eines Users
$user_tickets = [
    ['id' => 102, 'subject' => 'Auszahlung verzögert', 'status' => 'In Bearbeitung', 'date' => '02.03.2026', 'priority' => 'Hoch'],
    ['id' => 95, 'subject' => 'Profilbild lässt sich nicht ändern', 'status' => 'Geschlossen', 'date' => '25.02.2026', 'priority' => 'Normal']
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support-Center | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 h-16 flex items-center px-6 sticky top-0 z-50">
        <a href="dashboard.php" class="text-2xl font-black text-blue-600 italic tracking-tighter">lookder</a>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-black italic uppercase tracking-tight">Support <span class="text-blue-600">Center</span></h1>
                <p class="text-slate-500 text-sm">Brauchst du Hilfe? Wir sind für dich da.</p>
            </div>
            <button onclick="document.getElementById('ticketModal').classList.remove('hidden')" class="bg-blue-600 text-white px-8 py-4 rounded-[2rem] font-black text-sm shadow-xl shadow-blue-100 hover:scale-105 transition">
                + NEUES TICKET
            </button>
        </div>

        <div class="space-y-4">
            <?php foreach($user_tickets as $ticket): ?>
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex items-center justify-between hover:border-blue-200 transition">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800">#<?php echo $ticket['id']; ?> - <?php echo $ticket['subject']; ?></h4>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Erstellt am <?php echo $ticket['date']; ?></p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest 
                        <?php echo $ticket['status'] == 'Geschlossen' ? 'bg-gray-100 text-gray-500' : 'bg-blue-50 text-blue-600'; ?>">
                        <?php echo $ticket['status']; ?>
                    </span>
                    <a href="ticket_view.php?id=<?php echo $ticket['id']; ?>" class="text-slate-300 hover:text-blue-600 transition">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="ticketModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-xl rounded-[3rem] p-10 shadow-2xl relative">
            <button onclick="document.getElementById('ticketModal').classList.add('hidden')" class="absolute top-8 right-8 text-slate-300 hover:text-slate-900"><i class="fas fa-times text-xl"></i></button>
            <h2 class="text-2xl font-black italic uppercase mb-8">Problem melden</h2>
            <form action="create_ticket.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kategorie</label>
                    <select class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-sm">
                        <option>Zahlung & Guthaben</option>
                        <option>Profil & Account</option>
                        <option>Technischer Fehler</option>
                        <option>Sonstiges</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Betreff</label>
                    <input type="text" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-sm" placeholder="Kurze Beschreibung">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nachricht</label>
                    <textarea class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-sm h-32 resize-none" placeholder="Wie können wir helfen?"></textarea>
                </div>
                <button class="w-full bg-slate-900 text-white py-5 rounded-[2rem] font-black text-lg">TICKET SENDEN</button>
            </form>
        </div>
    </div>

</body>
</html>
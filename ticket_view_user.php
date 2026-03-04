<?php
// Simulation der Ticket-Details und Nachrichten
$ticket = ['id' => 102, 'subject' => 'Auszahlung verzögert', 'status' => 'In Bearbeitung'];
$messages = [
    ['sender' => 'User', 'text' => 'Hallo Support, meine Auszahlung vom 01.03. ist noch nicht angekommen. Könnt ihr das prüfen?', 'time' => '02.03. 10:00'],
    ['sender' => 'Admin', 'text' => 'Hallo! Wir prüfen das aktuell mit unserem Zahlungsanbieter. Bitte gedulde dich noch 24 Stunden.', 'time' => '02.03. 14:30']
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?php echo $ticket['id']; ?> | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-900 font-sans min-h-screen">

    <main class="max-w-3xl mx-auto px-4 py-12">
        <div class="mb-8 flex items-center justify-between">
            <a href="support.php" class="text-slate-400 hover:text-blue-600 font-bold text-sm transition">
                <i class="fas fa-arrow-left mr-2"></i> Zurück zur Übersicht
            </a>
            <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                Status: <?php echo $ticket['status']; ?>
            </span>
        </div>

        <div class="bg-white rounded-[3rem] shadow-xl border border-gray-100 overflow-hidden flex flex-col h-[700px]">
            <div class="p-8 border-b border-gray-50">
                <h1 class="text-2xl font-black italic uppercase tracking-tight">#<?php echo $ticket['id']; ?> - <?php echo $ticket['subject']; ?></h1>
            </div>

            <div class="flex-grow p-8 overflow-y-auto space-y-6 bg-slate-50/30">
                <?php foreach($messages as $msg): ?>
                    <div class="flex <?php echo $msg['sender'] == 'User' ? 'justify-end' : 'justify-start'; ?>">
                        <div class="max-w-[80%] <?php echo $msg['sender'] == 'User' ? 'bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl' : 'bg-white border border-gray-100 text-slate-700 rounded-r-2xl rounded-tl-2xl'; ?> p-5 shadow-sm">
                            <p class="text-sm leading-relaxed"><?php echo $msg['text']; ?></p>
                            <p class="text-[9px] mt-2 opacity-60 font-bold uppercase tracking-widest"><?php echo $msg['time']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="p-8 border-t border-gray-100 bg-white">
                <form action="reply_ticket.php" method="POST" class="flex gap-4">
                    <input type="text" placeholder="Deine Nachricht..." class="flex-grow bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <button class="bg-slate-900 text-white w-14 h-14 rounded-2xl flex items-center justify-center hover:bg-blue-600 transition shadow-lg">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
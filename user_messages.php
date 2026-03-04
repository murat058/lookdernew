<?php
$dm_status = 'paid'; // 'free', 'paid', oder 'disabled'
$dm_price = '5.00';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat mit Julia | lookder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-white h-screen flex flex-col">

    <nav class="h-16 border-b border-slate-100 px-6 flex items-center justify-between">
        <a href="profile.php"><i class="fas fa-chevron-left text-slate-400"></i></a>
        <div class="text-center">
            <h3 class="text-sm font-black uppercase italic">Julia Bloom</h3>
            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Zuletzt online: 5 Min.</span>
        </div>
        <div class="w-6"></div>
    </nav>

    <div class="flex-grow overflow-y-auto p-6 space-y-6">
        <div class="flex justify-start">
            <div class="bg-slate-100 rounded-3xl p-1 w-64 shadow-inner">
                <div class="relative aspect-square rounded-[1.4rem] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400" class="w-full h-full object-cover blur-[20px]">
                    <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center p-4 text-center">
                        <i class="fas fa-lock text-white text-2xl mb-3"></i>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-xl text-[10px] font-black shadow-lg">FÜR 15.00€ FREISCHALTEN</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 border-t border-slate-50 bg-white">
        <?php if($dm_status == 'disabled'): ?>
            <div class="bg-slate-50 p-4 rounded-2xl text-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">Dieser Creator hat DMs deaktiviert.</p>
            </div>
        <?php elseif($dm_status == 'paid'): ?>
            <div class="flex flex-col space-y-4">
                <div class="flex items-center space-x-3 bg-blue-50/50 p-3 rounded-xl border border-blue-100">
                    <i class="fas fa-coins text-blue-600 text-xs"></i>
                    <p class="text-[10px] font-bold text-blue-700">Diese Nachricht kostet <?php echo $dm_price; ?>€ Guthaben.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <input type="text" placeholder="Schreibe Julia etwas..." class="flex-grow bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm outline-none">
                    <button class="bg-blue-600 text-white px-6 py-4 rounded-2xl font-black text-sm shadow-xl shadow-blue-100">SENDEN</button>
                </div>
            </div>
        <?php else: ?>
            <div class="flex items-center space-x-4">
                <input type="text" placeholder="Schreibe eine Nachricht..." class="flex-grow bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm outline-none">
                <button class="bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-sm">SENDEN</button>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
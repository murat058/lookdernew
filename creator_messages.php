<?php
$chats = [
    ['id' => 1, 'user' => 'Fan_Marc', 'last_msg' => 'Hey, danke für das Bild!', 'status' => 'paid', 'unread' => 2],
    ['id' => 2, 'user' => 'Support_Anna', 'last_msg' => 'Wann kommt das neue Video?', 'status' => 'sub', 'unread' => 0]
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creator Messages | lookder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden">

    <aside class="w-full md:w-80 bg-white border-r border-slate-100 flex flex-col">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center">
            <h2 class="text-xl font-black italic italic uppercase tracking-tighter text-blue-600">Inbox</h2>
            <i class="fas fa-edit text-slate-300"></i>
        </div>
        <div class="flex-grow overflow-y-auto">
            <?php foreach($chats as $chat): ?>
            <div class="p-4 border-b border-slate-50 flex items-center space-x-4 hover:bg-slate-50 cursor-pointer transition">
                <div class="relative">
                    <div class="w-12 h-12 bg-slate-200 rounded-2xl flex items-center justify-center font-bold"><?php echo substr($chat['user'], 0, 1); ?></div>
                    <?php if($chat['unread'] > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-blue-600 text-white text-[8px] px-1.5 py-0.5 rounded-full border-2 border-white"><?php echo $chat['unread']; ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex-grow min-w-0">
                    <div class="flex justify-between items-center">
                        <h4 class="text-sm font-black truncate"><?php echo $chat['user']; ?></h4>
                        <span class="text-[8px] font-black uppercase <?php echo $chat['status'] == 'paid' ? 'text-green-500' : 'text-blue-400'; ?>">
                            <?php echo $chat['status'] == 'paid' ? 'Paid' : 'Abo'; ?>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 truncate"><?php echo $chat['last_msg']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </aside>

    <main class="hidden md:flex flex-grow flex-col bg-white">
        <div class="h-20 border-b border-slate-50 px-8 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-slate-100 rounded-xl"></div>
                <div>
                    <h3 class="font-black text-sm uppercase italic">Fan_Marc</h3>
                    <p class="text-[9px] text-green-500 font-bold uppercase tracking-widest">Aktiviert für DMs</p>
                </div>
            </div>
            <button class="text-slate-300 hover:text-red-500 transition"><i class="fas fa-ban"></i></button>
        </div>

        <div class="flex-grow overflow-y-auto p-8 space-y-6 bg-slate-50/20">
            <div class="flex justify-start">
                <div class="bg-white border border-slate-100 p-4 rounded-2xl rounded-tl-none max-w-sm shadow-sm">
                    <p class="text-sm">Hey Julia, das Set von gestern war der Wahnsinn!</p>
                </div>
            </div>
            <div class="flex justify-end">
                <div class="bg-slate-900 text-white p-2 rounded-2xl rounded-tr-none max-w-sm overflow-hidden shadow-xl">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400" class="w-full h-32 object-cover rounded-xl opacity-50 blur-[2px]">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="bg-blue-600 px-3 py-1 rounded-full text-[10px] font-black">LOCKED: 15.00€</span>
                        </div>
                    </div>
                    <p class="p-3 text-xs italic">Hier ist das versprochene Video...</p>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-slate-50 flex items-center space-x-4">
            <button class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 hover:bg-blue-100 transition" title="Locked Content senden">
                <i class="fas fa-lock"></i>
            </button>
            <input type="text" placeholder="Nachricht schreiben..." class="flex-grow bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-blue-100 outline-none">
            <button class="w-12 h-12 rounded-2xl bg-slate-900 text-white hover:bg-blue-600 transition shadow-lg">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </main>
</body>
</html>
<?php
session_start();
require_once 'db_connect.php';

// Admin only CMS
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'Admin') {
    header("Location: index.php"); 
    exit;
}

$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$eventCount = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$photoCount = $pdo->query("SELECT COUNT(*) FROM photos")->fetchColumn();

$logStmt = $pdo->query("SELECT l.*, u.username FROM login_records l 
                        JOIN users u ON l.user_id = u.id 
                        ORDER BY l.login_time DESC LIMIT 20");
$logs = $logStmt->fetchAll();


$eventStmt = $pdo->query("SELECT e.*, u.username as creator FROM events e 
                          JOIN users u ON e.creator_id = u.id 
                          ORDER BY e.created_at DESC LIMIT 5");
$events = $eventStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EventSnap Admin CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 min-h-screen p-6 text-white hidden md:block">
        <div class="flex items-center gap-2 font-bold text-xl mb-10 text-blue-400">
            <i data-lucide="shield-check"></i> Admin Panel
        </div>
        <nav class="space-y-4">
            <a href="#" class="flex items-center gap-3 text-white bg-blue-600 p-3 rounded-lg"><i data-lucide="layout-dashboard"></i> Dashboard</a>
            <a href="index.php" class="flex items-center gap-3 text-gray-400 p-3 hover:text-white"><i data-lucide="home"></i> View Site</a>
            <a href="logout.php" class="flex items-center gap-3 text-red-400 p-3 hover:text-red-300"><i data-lucide="log-out"></i> Logout</a>
        </nav>
    </aside>


    <main class="flex-1 p-8">
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-slate-800">System Overview</h1>
            <div class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold">
                Admin Mode Active
            </div>
        </header>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Total Users</p>
                <p class="text-3xl font-bold mt-2"><?php echo $userCount; ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Events Created</p>
                <p class="text-3xl font-bold mt-2"><?php echo $eventCount; ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Photos Shared</p>
                <p class="text-3xl font-bold mt-2"><?php echo $photoCount; ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="font-bold flex items-center gap-2"><i data-lucide="list"></i> Login History (CMS)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-xs text-gray-400 uppercase">
                            <tr>
                                <th class="p-4">User</th>
                                <th class="p-4">Time</th>
                                <th class="p-4">IP</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="p-4 font-semibold"><?php echo $log['username']; ?></td>
                                <td class="p-4 text-gray-500"><?php echo date('M d, H:i', strtotime($log['login_time'])); ?></td>
                                <td class="p-4 font-mono text-xs text-blue-600"><?php echo $log['ip_address']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>


            <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="font-bold flex items-center gap-2"><i data-lucide="credit-card"></i> Recent Payments</h2>
                </div>
                <div class="p-6 space-y-4">
                    <?php foreach ($events as $e): ?>
                    <div class="flex justify-between items-center p-3 rounded-xl bg-gray-50">
                        <div>
                            <p class="font-bold text-slate-700"><?php echo $e['event_name']; ?></p>
                            <p class="text-xs text-gray-400">By: <?php echo $e['creator']; ?></p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-[10px] font-bold uppercase">
                                <?php echo $e['payment_status']; ?>
                            </span>
                            <p class="text-xs font-bold mt-1">$<?php echo $e['amount_paid']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>
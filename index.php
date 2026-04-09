<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.html");
    exit;
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Default to Event ID 1 if none is selected in the session
$current_event_id = $_SESSION['current_event_id'] ?? 1;

// Fetch current event details
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$current_event_id]);
$event = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EventSnap - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-white border-b px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-2 font-bold text-2xl text-blue-600">
            <i data-lucide="aperture"></i> EventSnap
        </div>
        <div class="flex items-center gap-6">
            <!-- CMS/Admin Link: Only visible to 'Admin' user -->
            <?php if ($username === 'Admin'): ?>
                <a href="admin.php" class="flex items-center gap-1 text-purple-600 font-bold hover:text-purple-800">
                    <i data-lucide="shield-check" class="w-5 h-5"></i> Admin CMS
                </a>
            <?php endif; ?>
            
            <span class="text-sm font-medium text-gray-600">@<?php echo $username; ?></span>
            <a href="logout.php" class="text-red-500 text-sm flex items-center gap-1">
                <i data-lucide="log-out" class="w-4 h-4"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Header Actions -->
    <header class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between bg-white p-6 rounded-2xl shadow-sm border">
            <div>
                <h1 class="text-2xl font-bold text-gray-900"><?php echo $event['event_name'] ?? 'No Event Selected'; ?></h1>
                <p class="text-sm text-gray-500">Current Code: <span class="font-mono font-bold text-blue-600"><?php echo $event['event_code'] ?? 'N/A'; ?></span></p>
            </div>
            
            <div class="flex gap-3">
                <!-- Join Button -->
                <button onclick="openModal('joinModal')" class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 font-medium">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Join Event
                </button>
                <!-- Create/Pay Button -->
                <button onclick="openModal('paymentModal')" class="flex items-center gap-2 px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800 font-medium">
                    <i data-lucide="credit-card" class="w-4 h-4"></i> Create New ($99)
                </button>
            </div>
        </div>
    </header>

    <!-- Photo Grid -->
    <main class="max-w-5xl mx-auto px-4 pb-24">
        <div id="photo-grid" class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- AJAX loaded photos -->
        </div>
    </main>

    <!-- Floating Upload Button -->
    <button onclick="openModal('uploadModal')" class="fixed bottom-8 right-8 bg-blue-600 text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition-transform">
        <i data-lucide="camera" class="w-6 h-6"></i>
    </button>

    <!-- MODAL: JOIN EVENT -->
    <div id="joinModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[60]">
        <div class="bg-white p-6 rounded-2xl w-80">
            <h3 class="font-bold text-lg mb-4">Join an Event</h3>
            <form id="joinForm" class="space-y-3">
                <input type="text" name="event_code" placeholder="Enter 6-digit code" required class="w-full border p-3 rounded-xl uppercase font-mono">
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold">Switch Gallery</button>
                <button type="button" onclick="closeModal('joinModal')" class="w-full text-gray-400 text-sm">Cancel</button>
            </form>
        </div>
    </div>

    <!-- MODAL: CREATE & PAY -->
    <div id="paymentModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[60]">
        <div class="bg-white p-8 rounded-3xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-2">New Premium Event</h2>
            <p class="text-gray-500 text-sm mb-6">Simulation: Use any card starting with "4".</p>
            <form id="paymentForm" class="space-y-4">
                <input type="text" name="event_name" placeholder="Event Name" required class="w-full border p-3 rounded-xl">
                <div class="bg-gray-50 p-4 rounded-xl border">
                    <input type="text" name="card_number" placeholder="Card: 4242..." required class="w-full bg-transparent p-2 outline-none">
                </div>
                <button type="submit" id="payBtn" class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold">Pay $99.00 & Create</button>
                <button type="button" onclick="closeModal('paymentModal')" class="w-full text-gray-400 text-sm">Cancel</button>
            </form>
        </div>
    </div>

    <!-- MODAL: UPLOAD (From previous round) -->
    <div id="uploadModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[60]">
        <div class="bg-white p-6 rounded-2xl w-full max-w-sm">
            <h2 class="text-xl font-bold mb-4">Upload Photo</h2>
            <form id="uploadForm">
                <input type="hidden" name="event_id" value="<?php echo $current_event_id; ?>">
                <input type="file" name="photo" required class="mb-4 w-full text-sm">
                <input type="text" name="caption" placeholder="Caption..." class="w-full border p-2 rounded mb-4 text-sm">
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold">Post Now</button>
                <button type="button" onclick="closeModal('uploadModal')" class="w-full text-gray-400 text-sm mt-2">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }

        // 1. Fetch Photos
        async function fetchPhotos() {
            const res = await fetch('get_photos.php?event_id=<?php echo $current_event_id; ?>');
            const data = await res.json();
            const grid = document.getElementById('photo-grid');
            grid.innerHTML = data.photos.length ? data.photos.map(p => `
                <div class="bg-white rounded-xl overflow-hidden shadow-sm border">
                    <img src="${p.file_path}" class="w-full aspect-square object-cover">
                    <div class="p-2 text-[10px] text-gray-600"><strong>@${p.username}</strong> ${p.caption}</div>
                </div>
            `).join('') : '<p class="col-span-full text-center py-10 text-gray-400 italic text-sm">This gallery is empty.</p>';
        }

        // 2. Handle Join Event
        document.getElementById('joinForm').onsubmit = async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            const res = await fetch('join_event.php', { method: 'POST', body: fd });
            const result = await res.json();
            if(result.success) location.reload();
            else alert(result.message);
        };

        // 3. Handle Payment & Create
        document.getElementById('paymentForm').onsubmit = async (e) => {
            e.preventDefault();
            const btn = document.getElementById('payBtn');
            btn.innerText = "Processing...";
            const fd = new FormData(e.target);
            const res = await fetch('process_payment.php', { method: 'POST', body: fd });
            const result = await res.json();
            if(result.success) { alert("Created! Code: " + result.event_code); location.reload(); }
            else { alert(result.message); btn.innerText = "Pay $99.00 & Create"; }
        };

        // 4. Handle Upload
        document.getElementById('uploadForm').onsubmit = async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            const res = await fetch('upload.php', { method: 'POST', body: fd });
            const result = await res.json();
            if(result.success) { closeModal('uploadModal'); fetchPhotos(); }
            else alert(result.message);
        };

        fetchPhotos();
        setInterval(fetchPhotos, 5000);
    </script>
</body>
</html>
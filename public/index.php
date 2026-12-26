<?php
/**
 * Sanatan Jeevan — Live Admin Dashboard & REST API Server (PHP 8.5 + Real SQLite SQL DB)
 * Uses 100% PDO prepared statements (SQLi-safe), bcrypt password_hash/verify, and live uploads.
 * Auto-creates & seeds database/sanatan_jeevan.sqlite on first request.
 * Default Admin Login: admin@sanatanjeevan.com / admin123
 */
session_start();

$root = dirname(__DIR__);
$dbDir = $root . '/database';
if (!is_dir($dbDir)) mkdir($dbDir, 0777, true);
$dbPath = $dbDir . '/sanatan_jeevan.sqlite';
$mandirsJson = $root . '/data/mandirs.json';
$assetsRoot = dirname($root) . '/sanatan-life/assets';
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Connect to real SQL database via PDO
$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Auto-create SQL tables
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user',
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS deities (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    sanskrit TEXT,
    mantra TEXT,
    image_url TEXT,
    sort_order INTEGER DEFAULT 0
);
CREATE TABLE IF NOT EXISTS temples (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    city TEXT NOT NULL,
    state TEXT NOT NULL,
    deity TEXT NOT NULL,
    category TEXT DEFAULT 'General',
    darshan_timings TEXT,
    aarti_timings TEXT,
    rating REAL DEFAULT 4.8,
    image_url TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS mantras (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    deity TEXT NOT NULL,
    category TEXT DEFAULT 'Peace',
    sanskrit TEXT NOT NULL,
    duration TEXT DEFAULT '03:00',
    recommended_count INTEGER DEFAULT 108,
    audio_url TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
");

// Seed default admin user securely (bcrypt)
if ((int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() === 0) {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Super Admin', 'admin@sanatanjeevan.com', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
}

// Seed deities into SQL
if ((int) $pdo->query("SELECT COUNT(*) FROM deities")->fetchColumn() === 0) {
    $seedDeities = [
        ['shiva', 'Lord Shiva', 'श्री शिव', 'ॐ नमः शिवाय', '/assets/gods/shiva.jpg', 1],
        ['krishna', 'Lord Krishna', 'श्री कृष्ण', 'हरे कृष्ण महामंत्र', '/assets/gods/krishna.jpg', 2],
        ['ganesha', 'Lord Ganesha', 'श्री गणेश', 'वक्रतुण्ड महाकाय', '/assets/gods/ganesha.jpg', 3],
        ['hanuman', 'Lord Hanuman', 'श्री हनुमान', 'श्री हनुमान चालीसा', '/assets/gods/hanuman.jpg', 4],
        ['durga', 'Maa Durga', 'माँ दुर्गा', 'या देवी सर्वभूतेषु', '/assets/gods/durga.jpg', 5],
    ];
    $stmt = $pdo->prepare("INSERT INTO deities (slug, name, sanskrit, mantra, image_url, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($seedDeities as $d) $stmt->execute($d);
}

// Seed temples from mandirs.json into SQL
if ((int) $pdo->query("SELECT COUNT(*) FROM temples")->fetchColumn() === 0 && is_file($mandirsJson)) {
    $list = json_decode(file_get_contents($mandirsJson), true) ?: [];
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO temples (slug, name, city, state, deity, category, darshan_timings, aarti_timings, rating, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($list as $t) {
        $img = '/assets/temples/ram-mandir.jpg';
        if (str_contains($t['slug'] ?? '', 'kashi')) $img = '/assets/temples/kashi-vishwanath.jpg';
        elseif (str_contains($t['slug'] ?? '', 'kedarnath')) $img = '/assets/temples/kedarnath.jpg';
        $stmt->execute([
            $t['slug'], $t['name'], $t['city'], $t['state'], $t['deity'],
            $t['category'] ?? 'General', $t['darshan_timings'] ?? '', $t['aarti_timings'] ?? '',
            $t['rating'] ?? 4.8, $img,
        ]);
    }
}

// Seed mantras into SQL
if ((int) $pdo->query("SELECT COUNT(*) FROM mantras")->fetchColumn() === 0) {
    $seedMantras = [
        ['Gayatri Mantra', 'Surya Dev', 'Wisdom', 'ॐ भूर्भुवः स्वः तत्सवितुर्वरेण्यं', '04:30', 108, '/assets/audio/durga_ya_devi.wav'],
        ['Om Namah Shivaya', 'Lord Shiva', 'Peace', 'ॐ नमः शिवाय', '03:20', 108, '/assets/audio/shiva_om_namah_shivaya.wav'],
        ['Hare Krishna Mahamantra', 'Lord Krishna', 'Morning', 'हरे कृष्ण हरे कृष्ण कृष्ण कृष्ण हरे हरे', '06:00', 108, '/assets/audio/krishna_hare_krishna.wav'],
        ['Vakratunda Mahakaya', 'Lord Ganesha', 'Strength', 'वक्रतुण्ड महाकाय सूर्यकोटि समप्रभ', '02:45', 27, '/assets/audio/ganesha_vakratunda.wav'],
        ['Shri Hanuman Chalisa', 'Lord Hanuman', 'Strength', 'जय हनुमान ज्ञान गुन सागर', '08:20', 11, '/assets/audio/hanuman_chalisa.wav'],
    ];
    $stmt = $pdo->prepare("INSERT INTO mantras (title, deity, category, sanskrit, duration, recommended_count, audio_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($seedMantras as $m) $stmt->execute($m);
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Serve static assets & uploaded media
if (str_starts_with($uri, '/assets/')) {
    $rel = str_replace('..', '', substr($uri, 8));
    $file = $assetsRoot . '/' . $rel;
    if (is_file($file)) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
            'wav' => 'audio/wav', 'mp3' => 'audio/mpeg', default => 'application/octet-stream',
        };
        header('Content-Type: ' . $mime);
        readfile($file);
        exit;
    }
    http_response_code(404); exit;
}
if (str_starts_with($uri, '/uploads/')) {
    $rel = str_replace('..', '', substr($uri, 9));
    $file = $uploadDir . '/' . $rel;
    if (is_file($file)) {
        header('Content-Type: ' . (mime_content_type($file) ?: 'application/octet-stream'));
        readfile($file);
        exit;
    }
    http_response_code(404); exit;
}

// Live JSON REST APIs powered directly by SQLite SQL
if (str_starts_with($uri, '/api/')) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization');
    if ($method === 'OPTIONS') { http_response_code(204); exit; }

    if ($uri === '/api/v1/temples') {
        $rows = $pdo->query("SELECT * FROM temples ORDER BY id DESC")->fetchAll();
        echo json_encode(['status' => true, 'source' => 'sqlite', 'count' => count($rows), 'data' => $rows], JSON_UNESCAPED_UNICODE); exit;
    }
    if ($uri === '/api/v1/deities') {
        $rows = $pdo->query("SELECT * FROM deities ORDER BY sort_order")->fetchAll();
        echo json_encode(['status' => true, 'source' => 'sqlite', 'data' => $rows], JSON_UNESCAPED_UNICODE); exit;
    }
    if ($uri === '/api/v1/mantras') {
        $rows = $pdo->query("SELECT * FROM mantras ORDER BY id DESC")->fetchAll();
        echo json_encode(['status' => true, 'source' => 'sqlite', 'data' => $rows], JSON_UNESCAPED_UNICODE); exit;
    }
    if ($uri === '/api/v1/home') {
        echo json_encode([
            'status' => true,
            'source' => 'sqlite',
            'data' => [
                'deities' => $pdo->query("SELECT * FROM deities ORDER BY sort_order")->fetchAll(),
                'featured_temples' => $pdo->query("SELECT * FROM temples ORDER BY id DESC LIMIT 4")->fetchAll(),
                'mantras' => $pdo->query("SELECT * FROM mantras ORDER BY id DESC LIMIT 6")->fetchAll(),
            ],
        ], JSON_UNESCAPED_UNICODE); exit;
    }
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'Not found']); exit;
}

// Auth
$loginError = '';
if ($uri === '/admin/logout') {
    session_destroy();
    header('Location: /admin/login'); exit;
}
if ($uri === '/admin/login' && $method === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' AND is_active = 1 LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        header('Location: /admin/dashboard'); exit;
    }
    $loginError = 'Invalid admin email or password.';
}

if ($uri === '/' || $uri === '/admin') {
    header('Location: ' . (isset($_SESSION['admin_id']) ? '/admin/dashboard' : '/admin/login')); exit;
}

if ($uri === '/admin/login') {
    ?><!DOCTYPE html>
    <html lang="en"><head>
      <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Admin Login — Sanatan Jeevan</title><script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-white via-orange-50 to-red-50 flex items-center justify-center p-4">
      <div class="w-full max-w-md bg-white border border-orange-100 rounded-3xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-red-800 via-red-600 to-orange-500 px-8 py-7 text-center">
          <img src="/assets/sanatan-jeevan-logo.jpg" alt="Sanatan Jeevan" class="mx-auto w-20 h-20 rounded-2xl bg-white p-1 shadow-lg mb-3 object-cover" />
          <h1 class="text-2xl font-black text-white">Sanatan Jeevan</h1>
          <p class="text-orange-100 text-sm mt-1">Secure SQL Admin CMS Panel</p>
        </div>
        <form method="POST" action="/admin/login" class="p-8 space-y-4">
          <?php if ($loginError): ?><div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 font-semibold"><?= htmlspecialchars($loginError) ?></div><?php endif; ?>
          <div class="rounded-xl bg-orange-50 border border-orange-200 px-4 py-2.5 text-xs text-orange-800">
            <strong>SQL Auth:</strong> admin@sanatanjeevan.com &nbsp;|&nbsp; <strong>Pass:</strong> admin123
          </div>
          <div><label class="block text-xs font-bold text-stone-600 mb-1">Admin Email</label>
            <input type="email" name="email" value="admin@sanatanjeevan.com" required class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" /></div>
          <div><label class="block text-xs font-bold text-stone-600 mb-1">Password</label>
            <input type="password" name="password" value="admin123" required class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" /></div>
          <button type="submit" class="w-full rounded-full bg-gradient-to-r from-red-700 to-orange-500 py-3 text-white font-extrabold text-sm shadow-lg">Sign In to Admin Panel</button>
        </form>
      </div>
    </body></html><?php exit;
}

if (!isset($_SESSION['admin_id'])) { header('Location: /admin/login'); exit; }

// CRUD Actions (100% SQL Prepared Statements)
if ($uri === '/admin/temples/store' && $method === 'POST') {
    $imgUrl = '/assets/temples/ram-mandir.jpg';
    if (!empty($_FILES['image']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $name = 'mandir-' . bin2hex(random_bytes(5)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $name);
            $imgUrl = '/uploads/' . $name;
        }
    }
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $_POST['name'] ?? 'temple'), '-')) . '-' . rand(100, 999);
    $stmt = $pdo->prepare("INSERT INTO temples (slug, name, city, state, deity, category, darshan_timings, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$slug, trim($_POST['name']), trim($_POST['city']), trim($_POST['state']), trim($_POST['deity']), trim($_POST['category']), trim($_POST['darshan_timings']), $imgUrl]);
    header('Location: /admin/temples?msg=Mandir+saved+to+SQL+database'); exit;
}
if ($uri === '/admin/temples/delete' && $method === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM temples WHERE id = ?");
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    header('Location: /admin/temples?msg=Mandir+deleted'); exit;
}
if ($uri === '/admin/mantras/store' && $method === 'POST') {
    $audioUrl = '/assets/audio/shiva_om_namah_shivaya.wav';
    if (!empty($_FILES['audio']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['audio']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['mp3', 'wav', 'm4a', 'aac'], true)) {
            $name = 'mantra-' . bin2hex(random_bytes(5)) . '.' . $ext;
            move_uploaded_file($_FILES['audio']['tmp_name'], $uploadDir . '/' . $name);
            $audioUrl = '/uploads/' . $name;
        }
    }
    $stmt = $pdo->prepare("INSERT INTO mantras (title, deity, category, sanskrit, duration, recommended_count, audio_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([trim($_POST['title']), trim($_POST['deity']), trim($_POST['category']), trim($_POST['sanskrit']), trim($_POST['duration'] ?: '03:00'), (int) ($_POST['recommended_count'] ?: 108), $audioUrl]);
    header('Location: /admin/mantras?msg=Mantra+and+audio+saved+to+SQL'); exit;
}
if ($uri === '/admin/mantras/delete' && $method === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM mantras WHERE id = ?");
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    header('Location: /admin/mantras?msg=Mantra+deleted'); exit;
}
if ($uri === '/admin/deities/image' && $method === 'POST') {
    if (!empty($_FILES['image']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $name = 'god-' . bin2hex(random_bytes(5)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $name);
            $stmt = $pdo->prepare("UPDATE deities SET image_url = ? WHERE id = ?");
            $stmt->execute(['/uploads/' . $name, (int) ($_POST['id'] ?? 0)]);
        }
    }
    header('Location: /admin/deities?msg=Deity+image+updated+in+SQL'); exit;
}

$temples = $pdo->query("SELECT * FROM temples ORDER BY id DESC")->fetchAll();
$deities = $pdo->query("SELECT * FROM deities ORDER BY sort_order")->fetchAll();
$mantras = $pdo->query("SELECT * FROM mantras ORDER BY id DESC")->fetchAll();
$flash = $_GET['msg'] ?? '';
$page = match ($uri) { '/admin/temples' => 'temples', '/admin/temples/create' => 'create', '/admin/deities' => 'deities', '/admin/mantras' => 'mantras', default => 'dashboard' };
?><!DOCTYPE html>
<html lang="en"><head>
  <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sanatan Jeevan — SQL Admin Dashboard</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-stone-900 min-h-screen flex">
  <aside class="w-64 shrink-0 bg-gradient-to-b from-red-900 via-red-800 to-orange-700 text-white p-5 flex flex-col shadow-xl">
    <div class="flex items-center gap-3 pb-6">
      <img src="/assets/sanatan-jeevan-logo.jpg" class="w-11 h-11 rounded-xl bg-white p-0.5 object-cover shadow" />
      <div><div class="font-black text-base tracking-tight">Sanatan Jeevan</div><div class="text-xs text-orange-200">SQL Admin CMS</div></div>
    </div>
    <nav class="mt-2 space-y-1.5 flex-1 text-sm font-semibold">
      <a href="/admin/dashboard" class="flex items-center gap-3 rounded-xl px-4 py-2.5 transition <?= $page === 'dashboard' ? 'bg-white text-red-800 shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' ?>">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z"/></svg>
        <span>Overview</span>
      </a>
      <a href="/admin/temples" class="flex items-center gap-3 rounded-xl px-4 py-2.5 transition <?= $page === 'temples' ? 'bg-white text-red-800 shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' ?>">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L4 9h16L12 2zm-6 7v11m12-11v11M9 20v-6h6v6M3 20h18"/></svg>
        <span>Mandirs (<?= count($temples) ?>)</span>
      </a>
      <a href="/admin/temples/create" class="flex items-center gap-3 rounded-xl px-4 py-2.5 transition <?= $page === 'create' ? 'bg-white text-red-800 shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' ?>">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <span>Upload Mandir</span>
      </a>
      <a href="/admin/deities" class="flex items-center gap-3 rounded-xl px-4 py-2.5 transition <?= $page === 'deities' ? 'bg-white text-red-800 shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' ?>">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.9 5.8h6.1l-4.9 3.6 1.9 5.8-5-3.6-5 3.6 1.9-5.8-4.9-3.6h6.1L12 3z"/></svg>
        <span>Deities & Images</span>
      </a>
      <a href="/admin/mantras" class="flex items-center gap-3 rounded-xl px-4 py-2.5 transition <?= $page === 'mantras' ? 'bg-white text-red-800 shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' ?>">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13M9 18a3 3 0 11-6 0 3 3 0 016 0zm12-2a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span>Mantras & Audio (<?= count($mantras) ?>)</span>
      </a>
      <div class="pt-5 mt-5 text-[10px] text-orange-200 uppercase tracking-widest px-3 font-bold">Live SQL APIs</div>
      <a href="/api/v1/home" target="_blank" class="flex items-center gap-2.5 rounded-xl px-4 py-1.5 text-xs text-white/85 hover:bg-white/10">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        <span>/api/v1/home</span>
      </a>
      <a href="/api/v1/temples" target="_blank" class="flex items-center gap-2.5 rounded-xl px-4 py-1.5 text-xs text-white/85 hover:bg-white/10">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        <span>/api/v1/temples</span>
      </a>
      <a href="/api/v1/deities" target="_blank" class="flex items-center gap-2.5 rounded-xl px-4 py-1.5 text-xs text-white/85 hover:bg-white/10">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        <span>/api/v1/deities</span>
      </a>
      <a href="/api/v1/mantras" target="_blank" class="flex items-center gap-2.5 rounded-xl px-4 py-1.5 text-xs text-white/85 hover:bg-white/10">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        <span>/api/v1/mantras</span>
      </a>
    </nav>
    <a href="/admin/logout" class="flex items-center justify-center gap-2 rounded-xl bg-white/15 hover:bg-white/25 py-2.5 text-sm font-bold transition">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/></svg>
      <span>Logout</span>
    </a>
  </aside>
  <main class="flex-1 bg-gradient-to-br from-white via-orange-50/30 to-red-50/20 p-8 overflow-auto">
    <?php if ($flash): ?><div class="mb-5 rounded-2xl bg-green-50 px-5 py-3 text-sm text-green-800 font-semibold shadow-sm"><?= htmlspecialchars($flash) ?></div><?php endif; ?>

    <?php if ($page === 'dashboard'): ?>
      <div class="flex items-center justify-between mb-7">
        <div><h1 class="text-2xl font-black tracking-tight">Dashboard Overview</h1><p class="text-sm text-stone-500">Live Sanatan Jeevan CMS powered by SQLite SQL.</p></div>
        <a href="/admin/temples/create" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-5 py-2.5 text-white text-sm font-extrabold shadow-md hover:opacity-95 transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
          Upload Mandir
        </a>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-700 flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L4 9h16L12 2zm-6 7v11m12-11v11M9 20v-6h6v6M3 20h18"/></svg></div>
          <div><div class="text-xs font-bold uppercase text-stone-400">Mandirs</div><div class="text-3xl font-black text-red-700"><?= count($temples) ?></div></div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.9 5.8h6.1l-4.9 3.6 1.9 5.8-5-3.6-5 3.6 1.9-5.8-4.9-3.6h6.1L12 3z"/></svg></div>
          <div><div class="text-xs font-bold uppercase text-stone-400">Deities</div><div class="text-3xl font-black text-orange-600"><?= count($deities) ?></div></div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13M9 18a3 3 0 11-6 0 3 3 0 016 0zm12-2a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
          <div><div class="text-xs font-bold uppercase text-stone-400">Audio Mantras</div><div class="text-3xl font-black text-red-700"><?= count($mantras) ?></div></div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
          <div><div class="text-xs font-bold uppercase text-stone-400">SQL Status</div><div class="text-lg font-black text-green-600">Live Sync</div></div>
        </div>
      </div>

      <h2 class="text-lg font-black mb-4">Spiritual Gallery (Deities)</h2>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <?php foreach ($deities as $d): ?>
          <div class="bg-white rounded-2xl overflow-hidden shadow-sm">
            <img src="<?= htmlspecialchars($d['image_url']) ?>" class="h-40 w-full object-cover" />
            <div class="p-3"><div class="font-extrabold text-sm"><?= htmlspecialchars($d['name']) ?></div><div class="text-xs text-orange-600 font-semibold"><?= htmlspecialchars($d['sanskrit']) ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>

      <h2 class="text-lg font-black mb-4">Featured Sacred Mandirs</h2>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <?php foreach (array_slice($temples, 0, 4) as $t): ?>
          <div class="bg-white rounded-2xl overflow-hidden shadow-sm">
            <img src="<?= htmlspecialchars($t['image_url']) ?>" class="h-36 w-full object-cover" />
            <div class="p-3.5"><div class="font-bold text-sm"><?= htmlspecialchars($t['name']) ?></div><div class="text-xs text-orange-600 font-semibold mt-0.5"><?= htmlspecialchars($t['city'] . ', ' . $t['state']) ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif ($page === 'temples'): ?>
      <div class="flex items-center justify-between mb-6"><h1 class="text-2xl font-black">Mandirs in SQL (<?= count($temples) ?>)</h1><a href="/admin/temples/create" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-5 py-2.5 text-white text-sm font-extrabold">+ Add Mandir</a></div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <?php foreach ($temples as $t): ?>
          <div class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
            <img src="<?= htmlspecialchars($t['image_url']) ?>" class="h-40 w-full object-cover" />
            <div class="p-4">
              <div class="font-extrabold"><?= htmlspecialchars($t['name']) ?></div>
              <div class="text-xs font-bold text-red-700"><?= htmlspecialchars($t['deity']) ?></div>
              <div class="text-xs text-stone-500 mt-1"><?= htmlspecialchars($t['city'] . ', ' . $t['state']) ?></div>
              <form method="POST" action="/admin/temples/delete" class="mt-3" onsubmit="return confirm('Delete from SQL?')">
                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>" />
                <button class="text-xs font-bold text-red-600 hover:underline">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif ($page === 'create'): ?>
      <h1 class="text-2xl font-black mb-4">Upload Mandir (Saves to SQL)</h1>
      <form method="POST" action="/admin/temples/store" enctype="multipart/form-data" class="max-w-xl bg-white border border-orange-100 rounded-2xl p-6 space-y-4 shadow-sm">
        <input name="name" required placeholder="Temple Name" class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" />
        <input name="deity" required placeholder="Main Deity" class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" />
        <div class="grid grid-cols-2 gap-3">
          <input name="city" required placeholder="City" class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" />
          <input name="state" required placeholder="State" class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" />
        </div>
        <select name="category" class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm"><option>Jyotirlinga</option><option>Vaishnava</option><option>Shakti</option><option>Swaminarayan</option><option>General</option></select>
        <input name="darshan_timings" placeholder="05:00 AM – 09:00 PM" class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm" />
        <input type="file" name="image" accept="image/*" class="w-full text-sm" />
        <button type="submit" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-6 py-3 text-white font-extrabold text-sm shadow">Save to SQL Database</button>
      </form>
    <?php elseif ($page === 'deities'): ?>
      <h1 class="text-2xl font-black mb-4">Deities & God Images (SQL)</h1>
      <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <?php foreach ($deities as $d): ?>
          <div class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
            <img src="<?= htmlspecialchars($d['image_url']) ?>" class="h-44 w-full object-cover" />
            <div class="p-3">
              <div class="font-extrabold text-sm"><?= htmlspecialchars($d['name']) ?></div>
              <div class="text-xs font-bold text-orange-600"><?= htmlspecialchars($d['sanskrit']) ?></div>
              <form method="POST" action="/admin/deities/image" enctype="multipart/form-data" class="mt-2 space-y-1.5">
                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>" />
                <input type="file" name="image" accept="image/*" required class="w-full text-[11px]" />
                <button class="w-full rounded-full bg-red-700 text-white py-1 text-xs font-bold">Update Image</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif ($page === 'mantras'): ?>
      <h1 class="text-2xl font-black mb-4">Mantras & Audio (SQL)</h1>
      <form method="POST" action="/admin/mantras/store" enctype="multipart/form-data" class="max-w-2xl bg-white border border-orange-100 rounded-2xl p-5 space-y-3 shadow-sm mb-6">
        <div class="grid grid-cols-2 gap-3">
          <input name="title" required placeholder="Mantra Title" class="rounded-xl border border-orange-200 px-3 py-2 text-sm" />
          <input name="deity" required placeholder="Deity" class="rounded-xl border border-orange-200 px-3 py-2 text-sm" />
          <select name="category" class="rounded-xl border border-orange-200 px-3 py-2 text-sm"><option>Peace</option><option>Morning</option><option>Wisdom</option><option>Health</option><option>Strength</option></select>
          <input name="duration" placeholder="03:20" class="rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        </div>
        <input name="sanskrit" required placeholder="Sanskrit Mantra Text" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        <input type="hidden" name="recommended_count" value="108" />
        <input type="file" name="audio" accept="audio/*" class="w-full text-xs" />
        <button type="submit" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-5 py-2 text-white font-extrabold text-xs">+ Upload Mantra & Audio</button>
      </form>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php foreach ($mantras as $m): ?>
          <div class="bg-white border border-orange-100 rounded-2xl p-4 shadow-sm">
            <div class="flex justify-between items-start">
              <div><div class="font-extrabold"><?= htmlspecialchars($m['title']) ?></div><div class="text-xs font-bold text-orange-600"><?= htmlspecialchars($m['deity'] . ' · ' . $m['category'] . ' · ' . $m['duration']) ?></div></div>
              <form method="POST" action="/admin/mantras/delete"><input type="hidden" name="id" value="<?= (int) $m['id'] ?>" /><button class="text-xs font-bold text-red-600">Delete</button></form>
            </div>
            <p class="text-sm font-semibold text-red-900 mt-1"><?= htmlspecialchars($m['sanskrit']) ?></p>
            <?php if (!empty($m['audio_url'])): ?><audio controls class="w-full mt-2 h-8"><source src="<?= htmlspecialchars($m['audio_url']) ?>" /></audio><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</body></html>

<?php
// File: index.php
require_once 'Mahasiswa.php';
require_once 'Dosen.php';
require_once 'MataKuliah.php';

session_start();

// ==========================================
// 1. SISTEM LOGIN & LOGOUT
// ==========================================

// Logika Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

$login_error = '';

// Logika Proses Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $login_error = 'Username atau password salah!';
    }
}

// Jika BELUM LOGIN, tampilkan Halaman Login dan hentikan proses (exit)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD Polije</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg-dark: #050505; --accent-primary: #6366f1; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-dark); color: #e2e8f0; min-height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .mesh-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; background-color: #0f172a; background-image: radial-gradient(at 10% 20%, rgba(99, 102, 241, 0.4) 0px, transparent 50%), radial-gradient(at 90% 10%, rgba(168, 85, 247, 0.4) 0px, transparent 50%), radial-gradient(at 80% 90%, rgba(236, 72, 153, 0.3) 0px, transparent 50%), radial-gradient(at 20% 80%, rgba(14, 165, 233, 0.4) 0px, transparent 50%); animation: pulseBg 15s ease-in-out infinite alternate; }
        @keyframes pulseBg { 0% { opacity: 0.8; } 100% { opacity: 1; } }
        .main-title { font-family: 'Outfit', sans-serif; font-weight: 800; background: linear-gradient(135deg, #e2e8f0 0%, #a855f7 50%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; filter: drop-shadow(0 4px 25px rgba(168, 85, 247, 0.5)); }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        input { background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; color: white !important; }
        input:focus { border-color: var(--accent-primary) !important; outline: none; box-shadow: 0 0 0 2px rgba(99,102,241,0.3); }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .float-anim { animation: float 6s ease-in-out infinite; }
    </style>
</head>
<body>
    <div class="mesh-bg"></div>
    <div class="w-full max-w-md p-6">
        <div class="glass-card p-10 text-center">
            <div class="flex justify-center mb-6">
                <div class="p-3 bg-white/10 rounded-2xl border border-white/20 float-anim shadow-xl">
                    <img src="logopolije.png" alt="Logo" class="w-14 h-14">
                </div>
            </div>
            <h1 class="main-title text-3xl mb-2">SIAKAD</h1>
            <p class="text-slate-300 tracking-[0.2em] uppercase text-[10px] font-semibold mb-8">Login Sistem Akademik</p>
            <?php if ($login_error): ?>
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-xl mb-6 text-sm"><?= $login_error ?></div>
            <?php endif; ?>
            <form method="POST" class="space-y-4">
                <input type="text" name="username" placeholder="Username" required class="w-full p-4 rounded-xl text-sm transition-all">
                <input type="password" name="password" placeholder="Password" required class="w-full p-4 rounded-xl text-sm transition-all">
                <button type="submit" name="login_submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-xl mt-4 transition-all shadow-lg shadow-indigo-500/30">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php
    exit; // Hentikan script di sini agar halaman dashboard tidak ikut ter-render
}
// ==========================================
// AKHIR SISTEM LOGIN & LOGOUT
// ==========================================


// ==========================================
// 2. SISTEM UTAMA SIAKAD (DASHBOARD)
// ==========================================

if (!isset($_SESSION['mahasiswa'])) $_SESSION['mahasiswa'] = [];
if (!isset($_SESSION['matakuliah'])) $_SESSION['matakuliah'] = [];

$tab = $_GET['tab'] ?? 'mahasiswa';

// Logika Hapus Data
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'delete_mhs' && isset($_GET['nim'])) {
        unset($_SESSION['mahasiswa'][$_GET['nim']]);
        header("Location: index.php?tab=mahasiswa");
        exit;
    }
    if ($action === 'delete_mk' && isset($_GET['kode'])) {
        unset($_SESSION['matakuliah'][$_GET['kode']]);
        header("Location: index.php?tab=matakuliah");
        exit;
    }
}

// Logika Tambah Data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_mhs'])) {
        $mhs = new Mahasiswa($_POST['nim'], $_POST['nama'], $_POST['email'], $_POST['jurusan']);
        $_SESSION['mahasiswa'][$_POST['nim']] = $mhs;
        header("Location: index.php?tab=mahasiswa");
        exit;
    } 
    elseif (isset($_POST['add_mk'])) {
        $mk = new MataKuliah($_POST['kode'], $_POST['nama_mk'], $_POST['sks']);
        $_SESSION['matakuliah'][$_POST['kode']] = $mk;
        header("Location: index.php?tab=matakuliah");
        exit;
    } 
    elseif (isset($_POST['add_nilai'])) {
        $nim = $_POST['nim'];
        $kode_mk = $_POST['kode_mk'];
        $nilai = (int)$_POST['nilai'];
        if (isset($_SESSION['mahasiswa'][$nim]) && isset($_SESSION['matakuliah'][$kode_mk])) {
            $mhs = $_SESSION['mahasiswa'][$nim];
            $mk = $_SESSION['matakuliah'][$kode_mk];
            $mhs->tambahNilai($mk, $nilai);
            $_SESSION['mahasiswa'][$nim] = $mhs; 
        }
        header("Location: index.php?tab=nilai");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik - Polije Bisnis Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg-dark: #050505; --accent-primary: #6366f1; --accent-secondary: #a855f7; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-dark); color: #e2e8f0; overflow-x: hidden; }
        .mesh-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; background-color: #0f172a; background-image: radial-gradient(at 10% 20%, rgba(99, 102, 241, 0.4) 0px, transparent 50%), radial-gradient(at 90% 10%, rgba(168, 85, 247, 0.4) 0px, transparent 50%), radial-gradient(at 80% 90%, rgba(236, 72, 153, 0.3) 0px, transparent 50%), radial-gradient(at 20% 80%, rgba(14, 165, 233, 0.4) 0px, transparent 50%); animation: pulseBg 15s ease-in-out infinite alternate; }
        @keyframes pulseBg { 0% { opacity: 0.8; } 100% { opacity: 1; } }
        .main-title { font-family: 'Outfit', sans-serif; font-weight: 800; background: linear-gradient(135deg, #e2e8f0 0%, #a855f7 50%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; filter: drop-shadow(0 4px 25px rgba(168, 85, 247, 0.5)); letter-spacing: -0.02em; line-height: 1.2; }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; transition: all 0.3s ease; }
        .glass-card:hover { border-color: rgba(255, 255, 255, 0.3); background: rgba(255, 255, 255, 0.08); box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        input, select { background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; color: white !important; }
        input:focus, select:focus { border-color: var(--accent-primary) !important; outline: none; box-shadow: 0 0 0 2px rgba(99,102,241,0.3); }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .float-anim { animation: float 6s ease-in-out infinite; }
        @media print { body { background: white !important; color: black !important; } .mesh-bg, header, nav, footer, .print-hide { display: none !important; } .glass-card { background: transparent !important; border: none !important; box-shadow: none !important; padding: 0 !important; } .glass-card * { color: black !important; } .p-6 { padding: 10px 0 !important; border: 1px solid #ccc !important; margin-bottom: 20px !important; page-break-inside: avoid; } }
    </style>
</head>
<body>
    <div class="mesh-bg"></div>
    <div class="max-w-6xl mx-auto px-6 py-12">
        <header class="text-center mb-16 print-hide">
            <div class="flex justify-center mb-6">
                <div class="p-3 bg-white/10 rounded-2xl border border-white/20 float-anim shadow-xl">
                    <img src="logopolije.png" alt="Logo" class="w-14 h-14">
                </div>
            </div>
            <h1 class="main-title text-4xl md:text-6xl mb-4">Sistem Informasi Akademik</h1>
            <p class="text-slate-300 tracking-[0.3em] uppercase text-xs font-semibold">
                Politeknik Negeri Jember <span class="mx-2 text-white/20">|</span> Kampus Bondowoso
            </p>
        </header>

        <nav class="flex flex-wrap justify-center gap-3 mb-12 print-hide">
            <a href="?tab=mahasiswa" class="px-6 py-3 rounded-full text-sm font-medium transition-all border <?= $tab == 'mahasiswa' ? 'bg-indigo-500 text-white shadow-[0_0_15px_rgba(99,102,241,0.6)] border-indigo-400' : 'bg-indigo-500/10 text-indigo-300 border-indigo-500/30 hover:bg-indigo-500/20' ?>">Mahasiswa</a>
            
            <a href="?tab=matakuliah" class="px-6 py-3 rounded-full text-sm font-medium transition-all border <?= $tab == 'matakuliah' ? 'bg-amber-500 text-black shadow-[0_0_15px_rgba(245,158,11,0.6)] border-amber-400' : 'bg-amber-500/10 text-amber-300 border-amber-500/30 hover:bg-amber-500/20' ?>">Mata Kuliah</a>
            
            <a href="?tab=nilai" class="px-6 py-3 rounded-full text-sm font-medium transition-all border <?= $tab == 'nilai' ? 'bg-fuchsia-500 text-white shadow-[0_0_15px_rgba(217,70,239,0.6)] border-fuchsia-400' : 'bg-fuchsia-500/10 text-fuchsia-300 border-fuchsia-500/30 hover:bg-fuchsia-500/20' ?>">Input Nilai</a>
            
            <a href="?tab=laporan" class="px-6 py-3 rounded-full text-sm font-medium transition-all border <?= $tab == 'laporan' ? 'bg-emerald-500 text-black shadow-[0_0_15px_rgba(16,185,129,0.6)] border-emerald-400' : 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30 hover:bg-emerald-500/20' ?>">Cetak KHS</a>
            
            <a href="?action=logout" class="px-6 py-3 rounded-full text-sm font-medium border bg-red-500/10 text-red-400 border-red-500/30 hover:bg-red-500 hover:text-white shadow-lg hover:shadow-red-500/40 transition-all ml-4">Logout</a>
        </nav>

        <main class="glass-card p-8 md:p-12 min-h-[500px]">
            <?php if ($tab === 'mahasiswa'): ?>
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-2xl font-bold mb-8 flex items-center gap-3"><span class="w-8 h-1 bg-indigo-500 rounded-full"></span>Manajemen Mahasiswa</h2>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-12">
                        <input type="text" name="nim" placeholder="NIM" required class="p-4 rounded-xl focus:border-indigo-500">
                        <input type="text" name="nama" placeholder="Nama Lengkap" required class="p-4 rounded-xl focus:border-indigo-500">
                        <input type="email" name="email" placeholder="Email" required class="p-4 rounded-xl focus:border-indigo-500">
                        <input type="text" name="jurusan" value="Bisnis Digital" required class="p-4 rounded-xl focus:border-indigo-500">
                        <button type="submit" name="add_mhs" class="md:col-span-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-indigo-500/30">Simpan Data Mahasiswa</button>
                    </form>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($_SESSION['mahasiswa'] as $mhs): ?>
                            <div class="p-6 border border-white/10 bg-white/[0.05] rounded-2xl flex justify-between items-center group hover:bg-white/[0.08] transition-all">
                                <div>
                                    <p class="text-[10px] text-indigo-300 font-bold uppercase tracking-wider mb-1"><?= $mhs->getId() ?></p>
                                    <h4 class="font-semibold text-white"><?= $mhs->getNama() ?></h4>
                                </div>
                                <a href="?action=delete_mhs&nim=<?= $mhs->getId() ?>" class="opacity-0 group-hover:opacity-100 p-2 text-red-400 hover:bg-red-400/20 rounded-lg transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php elseif ($tab === 'matakuliah'): ?>
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-2xl font-bold mb-8 flex items-center gap-3"><span class="w-8 h-1 bg-amber-500 rounded-full"></span>Daftar Mata Kuliah</h2>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-12">
                        <input type="text" name="kode" placeholder="Kode MK" required class="p-4 rounded-xl focus:border-amber-500">
                        <input type="text" name="nama_mk" placeholder="Nama MK" required class="p-4 rounded-xl focus:border-amber-500">
                        <input type="number" name="sks" placeholder="SKS" required class="p-4 rounded-xl focus:border-amber-500">
                        <button type="submit" name="add_mk" class="md:col-span-3 bg-amber-500 hover:bg-amber-400 text-black font-bold py-4 rounded-xl transition-all shadow-lg shadow-amber-500/20">Tambah Mata Kuliah</button>
                    </form>
                    <div class="space-y-3">
                        <?php foreach ($_SESSION['matakuliah'] as $mk): ?>
                            <div class="flex items-center justify-between p-4 bg-white/[0.05] border border-white/10 rounded-xl hover:bg-white/[0.08] transition-all">
                                <div><span class="text-xs font-mono text-amber-400"><?= $mk->getKode() ?></span><h4 class="font-medium"><?= $mk->getNamaMK() ?></h4></div>
                                <span class="bg-white/10 px-3 py-1 rounded-md text-xs font-semibold"><?= $mk->getSks() ?> SKS</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php elseif ($tab === 'nilai'): ?>
                <div class="max-w-xl mx-auto py-10">
                    <h2 class="text-2xl font-bold mb-8 text-center">Input Nilai Akademik</h2>
                    <form method="POST" class="space-y-4">
                        <select name="nim" required class="w-full p-4 rounded-xl focus:border-fuchsia-500"><option value="" class="text-black">Pilih Mahasiswa</option><?php foreach ($_SESSION['mahasiswa'] as $mhs): ?><option value="<?= $mhs->getId() ?>" class="text-black"><?= $mhs->getNama() ?></option><?php endforeach; ?></select>
                        <select name="kode_mk" required class="w-full p-4 rounded-xl focus:border-fuchsia-500"><option value="" class="text-black">Pilih Mata Kuliah</option><?php foreach ($_SESSION['matakuliah'] as $mk): ?><option value="<?= $mk->getKode() ?>" class="text-black"><?= $mk->getNamaMK() ?></option><?php endforeach; ?></select>
                        <input type="number" name="nilai" placeholder="Nilai (0-100)" required class="w-full p-4 rounded-xl focus:border-fuchsia-500">
                        <button type="submit" name="add_nilai" class="w-full bg-fuchsia-600 hover:bg-fuchsia-500 py-4 rounded-xl font-bold transition-all shadow-lg shadow-fuchsia-500/30">Input Nilai</button>
                    </form>
                </div>

            <?php elseif ($tab === 'laporan'): ?>
                <div class="max-w-5xl mx-auto">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 print-hide gap-4">
                        <h2 class="text-2xl font-bold flex items-center gap-3"><span class="w-8 h-1 bg-green-500 rounded-full"></span>Kartu Hasil Studi (KHS)</h2>
                        <button onclick="window.print()" class="bg-emerald-500 hover:bg-emerald-400 text-black font-bold py-2 px-6 rounded-xl flex items-center gap-2 transition-all shadow-lg shadow-emerald-500/20"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>Print KHS</button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php 
                        if (empty($_SESSION['mahasiswa'])) { echo "<p class='col-span-2 text-center text-slate-400 print-hide'>Belum ada data KHS yang dapat dicetak.</p>"; } 
                        else { foreach ($_SESSION['mahasiswa'] as $mhs) { echo $mhs->cetakLaporan(); } }
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>
        <footer class="mt-12 text-center print-hide"><p class="text-slate-400 text-xs tracking-widest uppercase">&copy; 2026 Digital Business Laboratory</p></footer>
    </div>
</body>
</html>
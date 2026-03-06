<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

// --- İŞLEMLER (Action) ---

// 1. Yeni Görev Ekle
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ekle'])) {
    $gorev = temizle($_POST['gorev']);
    $oncelik = $_POST['oncelik'];
    
    if(!empty($gorev)) {
        $db->prepare("INSERT INTO tasks (gorev, oncelik, durum) VALUES (?, ?, 'bekliyor')")
           ->execute([$gorev, $oncelik]);
    }
}

// 2. Görevi Tamamla
if (isset($_GET['tamamla'])) {
    $id = $_GET['tamamla'];
    $db->query("UPDATE tasks SET durum = 'tamamlandi' WHERE id = $id");
    header("Location: tasks.php");
    exit;
}

// 3. Görevi Geri Al (Yanlışlıkla bitirdiysen)
if (isset($_GET['geri_al'])) {
    $id = $_GET['geri_al'];
    $db->query("UPDATE tasks SET durum = 'bekliyor' WHERE id = $id");
    header("Location: tasks.php");
    exit;
}

// 4. Görevi Sil
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $db->query("DELETE FROM tasks WHERE id = $id");
    header("Location: tasks.php");
    exit;
}

// --- VERİLERİ ÇEKME ---

// Bekleyenler (Önceliğe göre sıralı: Önce Yüksek, Sonra Orta, Sonra Düşük)
$bekleyenler = $db->query("
    SELECT * FROM tasks 
    WHERE durum != 'tamamlandi' 
    ORDER BY 
    CASE 
        WHEN oncelik = 'yuksek' THEN 1 
        WHEN oncelik = 'orta' THEN 2 
        ELSE 3 
    END ASC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Tamamlananlar (Son 10 tanesi)
$bitenler = $db->query("SELECT * FROM tasks WHERE durum = 'tamamlandi' ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Yapılacaklar Listesi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Görev Yöneticisi</h1>

        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <form method="POST" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label class="block text-sm text-gray-500 mb-1">Yapılacak İş</label>
                    <input type="text" name="gorev" placeholder="Örn: Müşteriye revize gönderilecek..." class="w-full border p-3 rounded focus:outline-none focus:border-indigo-500" required>
                </div>
                
                <div class="w-full md:w-48">
                    <label class="block text-sm text-gray-500 mb-1">Önem Derecesi</label>
                    <select name="oncelik" class="w-full border p-3 rounded bg-white">
                        <option value="yuksek">🔥 Yüksek (Acil)</option>
                        <option value="orta" selected>⚡ Orta</option>
                        <option value="dusuk">☕ Düşük</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" name="ekle" class="bg-indigo-600 text-white px-8 py-3 rounded hover:bg-indigo-700 w-full md:w-auto font-bold">
                        <i class="fas fa-plus mr-2"></i> Ekle
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <div>
                <h2 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fas fa-hourglass-half text-orange-500 mr-2"></i> 
                    Bekleyenler (<?= count($bekleyenler) ?>)
                </h2>
                
                <div class="space-y-3">
                    <?php if (count($bekleyenler) == 0): ?>
                        <div class="bg-green-100 text-green-700 p-4 rounded text-center border border-green-200">
                            Harika! Yapılacak iş kalmadı. 🎉
                        </div>
                    <?php endif; ?>

                    <?php foreach ($bekleyenler as $is): ?>
                        <?php 
                            // Öncelik Renk Ayarları
                            if($is['oncelik'] == 'yuksek') { $border = 'border-l-4 border-red-500'; $bg = 'bg-red-50'; }
                            elseif($is['oncelik'] == 'orta') { $border = 'border-l-4 border-yellow-400'; $bg = 'bg-white'; }
                            else { $border = 'border-l-4 border-green-400'; $bg = 'bg-white'; }
                        ?>
                        
                        <div class="bg-white shadow rounded p-4 flex justify-between items-center group hover:shadow-md transition <?= $border ?>">
                            <div>
                                <p class="text-gray-800 font-medium text-lg"><?= $is['gorev'] ?></p>
                                <span class="text-xs text-gray-400 uppercase font-bold tracking-wider"><?= $is['oncelik'] ?> Öncelik</span>
                            </div>
                            
                            <div class="flex gap-2 opacity-100 lg:opacity-50 group-hover:opacity-100 transition">
                                <a href="?tamamla=<?= $is['id'] ?>" class="bg-green-100 text-green-600 hover:bg-green-600 hover:text-white p-2 rounded-full w-10 h-10 flex items-center justify-center transition" title="Tamamlandı İşaretle">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="?sil=<?= $is['id'] ?>" onclick="return confirm('Bu görevi silmek istediğine emin misin?')" class="bg-gray-100 text-gray-400 hover:bg-red-500 hover:text-white p-2 rounded-full w-10 h-10 flex items-center justify-center transition" title="Sil">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-400 mb-4 flex items-center">
                    <i class="fas fa-check-circle mr-2"></i> 
                    Son Tamamlananlar
                </h2>

                <div class="space-y-2 opacity-75">
                    <?php foreach ($bitenler as $biten): ?>
                        <div class="bg-gray-100 p-3 rounded flex justify-between items-center border border-gray-200">
                            <span class="text-gray-500 line-through italic"><?= $biten['gorev'] ?></span>
                            
                            <div class="flex gap-2">
                                <a href="?geri_al=<?= $biten['id'] ?>" class="text-blue-400 hover:text-blue-600 text-sm" title="Geri Al (Tekrar Aktif Et)">
                                    <i class="fas fa-undo"></i>
                                </a>
                                <a href="?sil=<?= $biten['id'] ?>" class="text-red-300 hover:text-red-500 text-sm" title="Kalıcı Sil">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($bitenler) == 0): ?>
                        <p class="text-gray-400 text-sm italic">Henüz tamamlanan görev yok.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
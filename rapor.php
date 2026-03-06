<?php
require_once 'inc/db.php';

// Aktif müşterileri çekelim (Select kutusu için)
$musteriler = $db->query("SELECT * FROM clients WHERE durum='aktif'")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Müşteri Raporu Oluştur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Aylık Performans Raporu</h1>

        <form action="rapor_yazdir.php" method="POST" target="_blank" class="bg-white p-8 rounded-lg shadow-lg">
            
            <div class="grid grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Müşteri Seç</label>
                    <select name="musteri_adi" class="w-full border p-3 rounded bg-white" required>
                        <option value="">Seçiniz...</option>
                        <?php foreach ($musteriler as $m): ?>
                            <option value="<?= $m['firma_adi'] ?>"><?= $m['firma_adi'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Rapor Dönemi</label>
                    <input type="text" name="donem" placeholder="Örn: OCAK 2026" class="w-full border p-3 rounded" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Genel Puan/Durum</label>
                    <select name="genel_durum" class="w-full border p-3 rounded">
                        <option value="Mükemmel">🚀 Mükemmel (Yükselişte)</option>
                        <option value="İyi">✅ İyi (Stabil)</option>
                        <option value="Geliştirilmeli">⚠️ Geliştirilmeli</option>
                    </select>
                </div>
            </div>

            <div class="mb-8 border-t pt-6">
                <h3 class="text-lg font-bold text-indigo-600 mb-2">📊 1. Önemli Veriler (KPI)</h3>
                <p class="text-xs text-gray-400 mb-4">Müşterinin en çok merak ettiği sayıları buraya gir (Örn: Harcanan Bütçe, Yeni Takipçi, Ciro).</p>
                
                <div id="veri_alani" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex gap-2">
                        <input type="text" name="veri_baslik[]" placeholder="Veri Adı (Örn: Gösterim)" class="flex-1 border p-2 rounded">
                        <input type="text" name="veri_deger[]" placeholder="Değer (Örn: 150.000)" class="w-32 border p-2 rounded font-bold">
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="veri_baslik[]" placeholder="Veri Adı (Örn: Harcama)" class="flex-1 border p-2 rounded">
                        <input type="text" name="veri_deger[]" placeholder="Değer (Örn: 5.000 TL)" class="w-32 border p-2 rounded font-bold">
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="veri_baslik[]" placeholder="Veri Adı (Örn: Tıklama)" class="flex-1 border p-2 rounded">
                        <input type="text" name="veri_deger[]" placeholder="Değer" class="w-32 border p-2 rounded font-bold">
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="veri_baslik[]" placeholder="Veri Adı (Örn: Mesaj)" class="flex-1 border p-2 rounded">
                        <input type="text" name="veri_deger[]" placeholder="Değer" class="w-32 border p-2 rounded font-bold">
                    </div>
                </div>
            </div>

            <div class="mb-8 border-t pt-6">
                <h3 class="text-lg font-bold text-indigo-600 mb-2">✅ 2. Bu Ay Yapılanlar</h3>
                
                <table class="w-full text-left" id="islerTablosu">
                    <tbody id="is_satirlari">
                        <tr>
                            <td class="p-2"><input type="text" name="isler[]" placeholder="Örn: Google Harita kaydı güncellendi." class="w-full border p-2 rounded"></td>
                            <td class="w-10 text-center"><button type="button" onclick="sil(this)" class="text-red-500"><i class="fas fa-trash"></i></button></td>
                        </tr>
                        <tr>
                            <td class="p-2"><input type="text" name="isler[]" placeholder="Örn: 12 adet Instagram postu paylaşıldı." class="w-full border p-2 rounded"></td>
                            <td class="w-10 text-center"><button type="button" onclick="sil(this)" class="text-red-500"><i class="fas fa-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" onclick="isEkle()" class="mt-2 text-sm text-indigo-600 font-bold hover:underline">+ Yeni Madde Ekle</button>
            </div>

            <div class="mb-8 border-t pt-6">
                <h3 class="text-lg font-bold text-indigo-600 mb-2">🚀 3. Gelecek Ay Planı & Notlar</h3>
                <textarea name="notlar" rows="4" class="w-full border p-3 rounded" placeholder="Önümüzdeki ay reklam bütçesini %20 artırmayı öneriyoruz..."></textarea>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold shadow hover:bg-indigo-700 transition">
                    <i class="fas fa-file-invoice mr-2"></i> RAPORU OLUŞTUR
                </button>
            </div>

        </form>
    </div>

    <script>
        function isEkle() {
            const satir = `<tr><td class="p-2"><input type="text" name="isler[]" class="w-full border p-2 rounded"></td><td class="w-10 text-center"><button type="button" onclick="sil(this)" class="text-red-500"><i class="fas fa-trash"></i></button></td></tr>`;
            document.getElementById('is_satirlari').insertAdjacentHTML('beforeend', satir);
        }
        function sil(btn) { btn.closest('tr').remove(); }
    </script>
</body>
</html>
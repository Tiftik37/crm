<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Teklif Oluşturucu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Yeni Teklif Oluştur</h1>

        <form action="teklif_yazdir.php" method="POST" target="_blank" class="bg-white p-8 rounded-lg shadow-lg">
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Sayın (Müşteri / Firma Adı)</label>
                    <input type="text" name="musteri_adi" placeholder="Örn: Paşaoğulları Hafriyat" class="w-full border-2 border-gray-200 p-3 rounded focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Teklif Tarihi</label>
                    <input type="date" name="tarih" value="<?= date('Y-m-d') ?>" class="w-full border-2 border-gray-200 p-3 rounded" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-500 font-bold mb-2">Hizmetler & Ürünler</label>
                
                <table class="w-full text-left" id="kalemTablosu">
                    <thead class="bg-gray-100 text-gray-600 text-sm">
                        <tr>
                            <th class="p-3">Hizmet Adı</th>
                            <th class="p-3">Açıklama</th>
                            <th class="p-3 w-24">Miktar</th>
                            <th class="p-3 w-32">Birim Fiyat</th>
                            <th class="p-3 w-10"></th>
                        </tr>
                    </thead>
                    <tbody id="satirlar">
                        <tr>
                            <td class="p-2"><input type="text" name="hizmet[]" placeholder="Örn: Web Tasarım" class="w-full border p-2 rounded" required></td>
                            <td class="p-2"><input type="text" name="aciklama[]" placeholder="Detay..." class="w-full border p-2 rounded"></td>
                            <td class="p-2"><input type="number" name="adet[]" value="1" class="w-full border p-2 rounded text-center"></td>
                            <td class="p-2"><input type="number" name="fiyat[]" placeholder="0.00" class="w-full border p-2 rounded text-right" required></td>
                            <td class="p-2 text-center"><button type="button" onclick="satirSil(this)" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
                
                <button type="button" onclick="satirEkle()" class="mt-3 text-indigo-600 font-bold text-sm hover:underline">
                    <i class="fas fa-plus-circle"></i> Yeni Satır Ekle
                </button>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-8 border-t pt-6">
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Geçerlilik Süresi</label>
                    <select name="gecerlilik" class="w-full border p-3 rounded">
                        <option value="7 Gün">7 Gün</option>
                        <option value="15 Gün">15 Gün</option>
                        <option value="30 Gün">30 Gün</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-500 font-bold mb-2">Notlar / Şartlar</label>
                    <textarea name="notlar" rows="3" class="w-full border p-3 rounded" placeholder="Eklemek istediğiniz özel şartlar..."></textarea>
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold shadow hover:bg-indigo-700 transition">
                    <i class="fas fa-print mr-2"></i> TEKLİFİ OLUŞTUR & YAZDIR
                </button>
            </div>

        </form>
    </div>

    <script>
        function satirEkle() {
            const satir = `
                <tr>
                    <td class="p-2"><input type="text" name="hizmet[]" placeholder="Hizmet..." class="w-full border p-2 rounded" required></td>
                    <td class="p-2"><input type="text" name="aciklama[]" placeholder="Detay..." class="w-full border p-2 rounded"></td>
                    <td class="p-2"><input type="number" name="adet[]" value="1" class="w-full border p-2 rounded text-center"></td>
                    <td class="p-2"><input type="number" name="fiyat[]" placeholder="0.00" class="w-full border p-2 rounded text-right" required></td>
                    <td class="p-2 text-center"><button type="button" onclick="satirSil(this)" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button></td>
                </tr>`;
            document.getElementById('satirlar').insertAdjacentHTML('beforeend', satir);
        }

        function satirSil(btn) {
            const row = btn.parentNode.parentNode;
            if(document.querySelectorAll('#satirlar tr').length > 1) {
                row.remove();
            } else {
                alert("En az bir satır olmalı!");
            }
        }
    </script>
</body>
</html>
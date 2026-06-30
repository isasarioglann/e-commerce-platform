<?php include "../header.php"; ?>

<div class="container">

    <div class="page-header">
        <h1>Ürün Listesi</h1>
    </div>

    <?php
    // veritabanı bağlantı dosyasını çağır
    include '../../config/vtabani.php';

    // gelen kategori parametresini oku
    $id = isset($_GET['id']) ? $_GET['id'] : "";

    // Kategoriyi bul
    $sorgu = "SELECT id, kategoriadi FROM kategoriler WHERE id = ?";
    $stmt = $con->prepare($sorgu);
    $stmt->bindParam(1, $id);
    $stmt->execute();
    $kategori = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($kategori) {
        echo "<a href='liste.php' class='btn btn-danger m-b-1em'>Kategori listesi</a>";
        echo "<h2>" . $kategori['kategoriadi'] . "</h2>";

        // Kategorideki ürünleri sayfalamak için kullanılacak değişkenler
        $urunSayisi = 3;
        $sayfa = isset($_GET['sayfa']) ? $_GET['sayfa'] : 1;
        $baslangic = ($sayfa - 1) * $urunSayisi;

        // Kategorideki toplam ürün sayısı
        $sorguToplamUrun = "SELECT COUNT(*) AS toplam FROM urunler WHERE kategori_id = ?";
        $stmtToplamUrun = $con->prepare($sorguToplamUrun);
        $stmtToplamUrun->bindParam(1, $id);
        $stmtToplamUrun->execute();
        $toplamUrun = $stmtToplamUrun->fetch(PDO::FETCH_ASSOC)['toplam'];

        // Toplam sayfa sayısını hesapla
        $toplamSayfa = ceil($toplamUrun / $urunSayisi);

        // Kategorideki ürünleri seç
        $sorguUrunler = "SELECT id, urunadi, aciklama, fiyat FROM urunler WHERE kategori_id = ? ORDER BY id DESC LIMIT ?, ?";
        $stmtUrunler = $con->prepare($sorguUrunler);
        $stmtUrunler->bindParam(1, $id);
        $stmtUrunler->bindParam(2, $baslangic, PDO::PARAM_INT);
        $stmtUrunler->bindParam(3, $urunSayisi, PDO::PARAM_INT);
        $stmtUrunler->execute();

        // Geriye dönen kayıt sayısı
        $sayi = $stmtUrunler->rowCount();

        // Kayıt varsa listele
        if ($sayi > 0) {

            echo "<table class='table table-hover table-responsive table-bordered'>"; // Tablo başlangıcı

            // Tablo başlıkları
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Ürün adı</th>";
            echo "<th>Açıklama</th>";
            echo "<th>Fiyat</th>";
            echo "</tr>";

            // Tablo verilerinin okunması
            while ($kayit = $stmtUrunler->fetch(PDO::FETCH_ASSOC)) {
                // Tablo alanlarını değişkene dönüştürür
                // $row['urunadi'] => $urunadi
                extract($kayit);

                // Her kayıt için yeni bir tablo satırı oluştur
                echo "<tr>";
                echo "<td>{$id}</td>";
                echo "<td>{$urunadi}</td>";
                echo "<td>{$aciklama}</td>";
                echo "<td>{$fiyat} ₺</td>"; // ₺ simgesi
                echo "</tr>";
            }

            echo "</table>"; // Tablo sonu

            // Sayfalama bağlantıları
            echo "<ul class='pagination'>";

            // Önceki sayfa bağlantısı
            if ($sayfa > 1) {
                echo "<li><a href='?id={$id}&sayfa=1'>İlk</a></li>";
                $oncekiSayfa = $sayfa - 1;
                echo "<li><a href='?id={$id}&sayfa={$oncekiSayfa}'>Önceki</a></li>";
            }

            // Sayfa numaraları
            for ($i = 1; $i <= $toplamSayfa; $i++) {
                echo "<li><a href='?id={$id}&sayfa={$i}'>{$i}</a></li>";
            }

            // Sonraki sayfa bağlantısı
            if ($sayfa < $toplamSayfa) {
                $sonrakiSayfa = $sayfa + 1;
                echo "<li><a href='?id={$id}&sayfa={$sonrakiSayfa}'>Sonraki</a></li>";
                echo "<li><a href='?id={$id}&sayfa={$toplamSayfa}'>Son</a></li>";
            }

            echo "</ul>";
        } else {
            echo "<div class='alert alert-danger'>Bu kategoride listelenecek ürün bulunamadı.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Kategori bulunamadı.</div>";
    }
    ?>

</div> <!-- /container -->

<?php include "../footer.php";?>

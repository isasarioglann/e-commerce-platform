<?php include "../header.php"; ?>

<div class="container">

    <div class="page-header">
        <h1>Kategori Listesi</h1>
    </div>

    <?php
    // Veritabanı bağlantı dosyasını çağır
    include '../../config/vtabani.php';

    // Sayfa numarasını al, varsayılan olarak 1
    $sayfa = isset($_GET['sayfa']) ? $_GET['sayfa'] : 1;

    // Her sayfada kaç kategori gösterileceği
    $kategoriSayisi = 3;

    // Başlangıç kaydı
    $baslangic = ($sayfa - 1) * $kategoriSayisi;

    $islem = isset($_GET['islem']) ? $_GET['islem'] : "";

    // Eğer silme (sil.php) sayfasından yönlendirme yapıldıysa
    if ($islem == 'silindi') {
        echo "<div class='alert alert-success'>Kayıt silindi.</div>";
    } else if ($islem == 'silinemedi') {
        echo "<div class='alert alert-danger'>Kayıt silinemedi.</div>";
    }

    // Kategori arama değerini al
    $aranan = isset($_GET['aranan']) ? $_GET['aranan'] : "";
    $aramaSarti = "%" . $aranan . "%";

    // Bütün kategorileri seç
    $sorgu = "SELECT id, kategoriadi, aciklama FROM kategoriler WHERE kategoriadi LIKE :aranan ORDER BY id DESC LIMIT :baslangic, :kategoriSayisi";
    $stmt = $con->prepare($sorgu);
    $stmt->bindParam(':baslangic', $baslangic, PDO::PARAM_INT);
    $stmt->bindParam(':kategoriSayisi', $kategoriSayisi, PDO::PARAM_INT);
    $stmt->bindParam(':aranan', $aramaSarti);
    $stmt->execute();

    // Geriye dönen kayıt sayısı
    $sayi = $stmt->rowCount();

    // Kategori ekleme sayfasının linki
    echo "<a href='ekle.php' class='btn btn-primary m-b-1em'>Yeni Kategori</a>";

    // Kategori arama formu
    echo "<form action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' method='get'>"; 
    echo "<div class='row'>";
    echo "<div class='col-xs-6 col-md-4 pull-right'>";
    echo "<div class='input-group'>";
    echo "<input type='text' class='form-control' placeholder='Kategori Ara' name='aranan' value='" . $aranan . "'/>"; 
    echo "<div class='input-group-btn'>";
    echo "<button class='btn btn-primary' type='submit'>";
    echo "<span class='glyphicon glyphicon-search'></span>";
    echo "</button>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</form>";

    // Kategori varsa listele
    if ($sayi > 0) {

        echo "<table class='table table-hover table-responsive table-bordered'>"; // Tablo başlangıcı

        // Tablo başlıkları
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Kategori adı</th>";
        echo "<th>Açıklama</th>";
        echo "<th>İşlem</th>";
        echo "</tr>";

        // Tablo verilerinin okunması
        while ($kayit = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Tablo alanlarını değişkene dönüştürür
            // $kayit['kategoriadi'] => $kategoriadi
            extract($kayit);

            // Her kayıt için yeni bir tablo satırı oluştur
            echo "<tr>";
            echo "<td>{$id}</td>";
            echo "<td>{$kategoriadi}</td>";
            echo "<td>{$aciklama}</td>";
            echo "<td>";
            // Kategori ürünleri sayfa bağlantısı 
            echo "<a href='urunler.php?id={$id}' class='btn btn-warning m-r-1em'>Ürünler</a>";
            // Kayıt detay sayfa bağlantısı 
            echo "<a href='detay.php?id={$id}' class='btn btn-info m-r-1em'><span 
                      class='glyphicon glyphicon glyphicon-eye-open'></span> Detay</a>";
            // Kayıt güncelleme sayfa bağlantısı
            echo "<a href='duzelt.php?id={$id}' class='btn btn-primary m-r-1em'><span 
                      class='glyphicon glyphicon glyphicon-edit'></span> Düzelt</a>";
            // Kayıt silme butonu
            echo "<a href='#' onclick='silme_onay({$id});'  class='btn btn-danger'><span 
class='glyphicon glyphicon glyphicon-remove-circle'></span> Sil</a>";
            echo "</td>";
            echo "</tr>";
        }

        echo "</table>"; // Tablo sonu

        // Sayfalama bağlantıları
        $sorgu2 = "SELECT COUNT(*) AS toplam FROM kategoriler WHERE kategoriadi LIKE :aranan";
        $stmt2 = $con->prepare($sorgu2);
        $stmt2->bindParam(':aranan', $aramaSarti);
        $stmt2->execute();
        $row = $stmt2->fetch(PDO::FETCH_ASSOC);
        $toplamKategori = $row['toplam'];
        $toplamSayfa = ceil($toplamKategori / $kategoriSayisi);

        echo "<ul class='pagination'>";

        // Önceki sayfa bağlantısı
        if ($sayfa > 1) {
            $oncekiSayfa = $sayfa - 1;
            echo "<li><a href='?sayfa={$oncekiSayfa}&aranan={$aranan}'>Önceki</a></li>";
        }

        // Sayfa numaraları
        for ($i = 1; $i <= $toplamSayfa; $i++) {
            echo "<li><a href='?sayfa={$i}&aranan={$aranan}'>{$i}</a></li>";
        }

        // Sonraki sayfa bağlantısı
        if ($sayfa < $toplamSayfa) {
            $sonrakiSayfa = $sayfa + 1;
            echo "<li><a href='?sayfa={$sonrakiSayfa}&aranan={$aranan}'>Sonraki</a></li>";
        }

        echo "</ul>";
    } else {
        echo "<div class='alert alert-danger'>Listelenecek kayıt bulunamadı.</div>";
    }
    ?>


</div> <!-- /container -->

<?php include "../footer.php"; ?>

<script type='text/javascript'>
    // Kayıt silme işlemini onayla
    function silme_onay(id) {

        var cevap = confirm('Kaydı silmek istiyor musunuz?');
        if (cevap) {
            // Kullanıcı evet derse, 
            // id bilgisini sil.php sayfasına yönlendirir
            window.location = 'sil.php?id=' + id;
        }
    }
</script>

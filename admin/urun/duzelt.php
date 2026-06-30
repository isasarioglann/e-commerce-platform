<?php include "../header.php"; ?>
<div class="container">
    <div class="page-header">
        <h1>Ürün Güncelleme</h1>
    </div>

    <?php
    // gelen parametre değerini oku, bizim örneğimizde bu Id bilgisidir
    $id = isset($_GET['id']) ? $_GET['id'] : die('HATA: Id bilgisi bulunamadı.');

    // veritabanı bağlantı dosyasını dahil et
    include '../../config/vtabani.php';

    // aktif kayıt bilgilerini oku
    try {
        // seçme sorgusunu hazırla
        $sorgu = "SELECT id, urunadi, aciklama, fiyat, kategori_id, resim FROM urunler WHERE id = ?";
        $stmt = $con->prepare($sorgu);

        // id parametresini bağla (? işaretini id değeri ile değiştir)
        $stmt->bindParam(1, $id);

        // sorguyu çalıştır
        $stmt->execute();

        // okunan kayıt bilgilerini bir değişkene kaydet
        $kayit = $stmt->fetch(PDO::FETCH_ASSOC);

        // formu dolduracak değişken bilgileri
        $urunadi = $kayit['urunadi'];
        $aciklama = $kayit['aciklama'];
        $fiyat = $kayit['fiyat'];
        $kategori_id = $kayit['kategori_id'];
        $eski_resim = $kayit['resim'];
    } catch (PDOException $exception) {
        die('HATA: ' . $exception->getMessage());
    }
    ?>

    <?php
    // Kaydet butonu tıklanmışsa
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        try {
            // güncelleme sorgusu
            $sorgu = "UPDATE urunler  
            SET urunadi=:urunadi, aciklama=:aciklama, fiyat=:fiyat, 
            kategori_id=:kategori_id, resim=:resim  
            WHERE id = :id";

            // sorguyu hazırla
            $stmt = $con->prepare($sorgu);

            // gelen bilgileri değişkenlere kaydet
            $urunadi = htmlspecialchars(strip_tags($_POST['urunadi']));
            $aciklama = htmlspecialchars(strip_tags($_POST['aciklama']));
            $fiyat = htmlspecialchars(strip_tags($_POST['fiyat']));
            $kategori_id = htmlspecialchars(strip_tags($_POST['kategori_id']));

            // yeni resim dosyası var mı kontrol et
            if (!empty($_FILES["resim"]["name"])) {
                // eski resmi sil
                if (!empty($eski_resim)) {
                    unlink("../../content/images/" . $eski_resim);
                }

                // yeni resim dosyasını yükle
                $resim = uniqid() . "-" . basename($_FILES["resim"]["name"]);
                $resim_hedef = "../../content/images/" . $resim;
                move_uploaded_file($_FILES["resim"]["tmp_name"], $resim_hedef);
            } else {
                // resim dosyası değişmediyse eski resim kullanılsın
                $resim = $eski_resim;
            }

            // parametreleri bağla
            $stmt->bindParam(':urunadi', $urunadi);
            $stmt->bindParam(':aciklama', $aciklama);
            $stmt->bindParam(':fiyat', $fiyat);
            $stmt->bindParam(':kategori_id', $kategori_id);
            $stmt->bindParam(':resim', $resim);
            $stmt->bindParam(':id', $id);

            // sorguyu çalıştır
            if ($stmt->execute()) {
                echo "<div class='alert alert-success'>Kayıt güncellendi.</div>";
            } else {
                echo "<div class='alert alert-danger'>Kayıt güncellenemedi.</div>";
            }
        } catch (PDOException $exception) {
            die('HATA: ' . $exception->getMessage());
        }
    }
    ?>

    <!-- kayıt bilgilerini güncelleyebileceğimiz HTML formu -->
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id={$id}"); ?>" method="post" enctype="multipart/form-data">
        <table class='table table-hover table-responsive table-bordered'>
            <tr>
                <td>Ürün adı</td>
                <td><input type='text' name='urunadi' value="<?php echo htmlspecialchars($urunadi, ENT_QUOTES); ?>" class='form-control' /></td>
            </tr>
            <tr>
                <td>Açıklama</td>
                <td><textarea name='aciklama' class='form-control'><?php echo htmlspecialchars($aciklama, ENT_QUOTES); ?></textarea></td>
            </tr>
            <tr>
                <td>Fiyat</td>
                <td><input type='text' name='fiyat' value="<?php echo htmlspecialchars($fiyat, ENT_QUOTES); ?>" class='form-control' /></td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>
                    <?php
                    // kayıt listeleme sorgusu
                    $sorgu = 'select id, kategoriadi from kategoriler';
                    $stmt = $con->prepare($sorgu); // sorguyu hazırla
                    $stmt->execute(); // sorguyu çalıştır
                    $veri = $stmt->fetchAll(PDO::FETCH_ASSOC); // tablo verilerini oku
                    ?>
                    <select name='kategori_id' class='form-control'>
                        <?php foreach ($veri as $kayit) { ?>
                            <option value="<?php echo $kayit["id"] ?>" <?php if ($kayit["id"] == $kategori_id) echo " selected" ?>>
                                <?php echo $kayit["kategoriadi"] ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Resim</td>
                <td><input type="file" name="resim" /></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" class='btn btn-primary'><span class="glyphicon glyphicon-ok"></span> Kaydet</button>
                    <a href='liste.php' class='btn btn-danger'><span class='glyphicon glyphicon glyphicon-list'></span> Ürün listesi</a>
                </td>
            </tr>
        </table>
    </form>

</div> <!-- container -->

<?php include "../footer.php";?>

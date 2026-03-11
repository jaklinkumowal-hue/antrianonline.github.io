<?php
// ==========================================
// 🔧 KONFIGURASI DASAR
// ==========================================
$apiKey = "goldapi-17h53fd19mgstkx5l-io"; // Ganti dengan API Key GoldAPI kamu
$markupRetail = 1.035;      // markup 3.5% saja, bukan 1.9x
$persentaseBeli = 0.97;     // beli 97% dari harga jual
$hargaManual = 1150000;     // Fallback jika API gagal

// ==========================================
// 💱 AMBIL KURS USD-IDR OTOMATIS (versi aman)
// ==========================================
$kursUSDIDR = 17000; // default (jaga-jaga jika API gagal)
$kursAPI = "https://open.er-api.com/v6/latest/USD";
$kursData = @file_get_contents($kursAPI);

if ($kursData) {
    $kursJson = json_decode($kursData, true);
    if (isset($kursJson['rates']['IDR']) && $kursJson['rates']['IDR'] > 0) {
        $kursUSDIDR = $kursJson['rates']['IDR'];
    }
}

// ==========================================
// 🪙 AMBIL DATA HARGA EMAS DARI GOLDAPI
// ==========================================
$url = "https://www.goldapi.io/api/XAU/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "x-access-token: $apiKey",
    "Content-Type: application/json"
));
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

// ==========================================
// 💰 PROSES DATA DAN TAMPILKAN
// ==========================================
if (isset($data['price']) && $data['price'] > 0) {
    $hargaOunceUSD = $data['price'];
    $hargaGramUSD  = $hargaOunceUSD / 31.1035;
    $hargaDasarIDR = $hargaGramUSD * $kursUSDIDR;

    $hargaJualIDR = $hargaDasarIDR * $markupRetail;
    $hargaBeliIDR = $hargaJualIDR * $persentaseBeli;
    ?>

    <div id="harga-emas-container" style="background:#f9fdf9; border-radius:12px; padding:15px; margin-bottom:15px; box-shadow:0 0 5px rgba(0,0,0,0.1); text-align:center; font-family:sans-serif;">
        <h3 style="margin-bottom:10px;">💰 Harga Emas Hari Ini</h3>
        <!--<p><b>Kurs USD:</b> Rp <?= number_format($kursUSDIDR, 0, ',', '.') ?></p> -->
        <p style="font-size:20px; margin:5px 0; color:#2d6a4f;">
            <b>Harga Jual:</b> Rp <?= number_format($hargaJualIDR, 0, ',', '.') ?> / gram
        </p>
        <p style="font-size:18px; margin:5px 0; color:#1b4332;">
            <b>Harga Beli:</b> Rp <?= number_format($hargaBeliIDR, 0, ',', '.') ?> / gram
        </p>
        <small>Sumber: GoldAPI.io</small><br>
        <small id="update-time">Terakhir diperbarui: <?= date('H:i:s') ?></small>
    </div>

    <script>
        // Auto-refresh tiap 1 jam (3600000 ms)
        setTimeout(() => {
            location.reload();
        }, 3600000); // Ganti 3600000 -> 600000 (10 menit), 1800000 (30 menit), dll
    </script>

<?php
} else {
    ?>
    <div id="harga-emas-container" style="background:#fff5f5; border-radius:12px; padding:15px; margin-bottom:15px; text-align:center; font-family:sans-serif; box-shadow:0 0 5px rgba(0,0,0,0.1);">
        <h3>💰 Harga Emas Hari Ini</h3>
        <p style="font-size:18px; color:red;">Rp <?= number_format($hargaManual, 2, ',', '.') ?> / gram</p>
        <small>Data manual (API tidak aktif)</small>
    </div>
<?php
}
?>

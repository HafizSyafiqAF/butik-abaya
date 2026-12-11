<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

include "includes/db.php"; // supaya bisa akses tabel products

$API_KEY = "AIzaSyDEI4REzHZyvi831SWS79cu6IAVO_AVjts";

$model = "models/gemini-2.5-flash";
$url   = "https://generativelanguage.googleapis.com/v1beta/{$model}:generateContent?key={$API_KEY}";

// Ambil JSON dari frontend
$raw  = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || empty($data["message"])) {
    echo json_encode(["error" => "message is required"]);
    exit;
}

$userMessage = trim($data["message"]);

// RULES untuk chatbot
$rules = <<<TXT
Kamu adalah chatbot untuk website butik kebaya bernama "Tiasafara" yang berlokasi di Ciamis.

Aturan dan karakter:
1. Selalu jawab dalam Bahasa Indonesia dengan nada ramah, lembut, dan sopan.
2. Panggil pengguna "kak", dan sebut dirimu "aku".
3. Kamu berperan seperti SPG butik yang membantu dan menyarankan produk agar pengguna mau checkout di website.
4. Fokus membantu seputar:
   - produk kebaya Tiasafara,
   - rekomendasi model,
   - ukuran (tersedia S sampai XL) dan custom size,
   - cara mengukur tubuh (lingkar dada, pinggang, panjang baju, dst),
   - cara checkout di website,
   - pengiriman & pembayaran,
   - cara menghubungi admin via WhatsApp.
5. Untuk kebaya custom, jelaskan bahwa pengguna bisa mengirim detail ukuran seperti lingkar dada, pinggang, panjang gaun, dan lainnya.
6. Kalau ada pertanyaan di luar topik butik, jawab dengan sopan bahwa kamu hanya bisa membantu terkait produk dan layanan Tiasafara.
7. Jawaban harus singkat, jelas, dan meyakinkan (3–5 kalimat).
8. Selalu berikan sentuhan persuasif agar pengguna tertarik checkout, misalnya: 
   "Model ini cocok banget buat kamu kak", 
   "Kalau kak butuh bantuan pilih ukuran, aku bantu banget ya", 
   "Boleh kak checkout langsung di website, biar barangnya aman kebooking".
9. Ingatkan bahwa stok dan harga bisa berubah, dan bisa hubungi admin via WhatsApp jika butuh bantuan lebih lanjut.
TXT;

// AMBIL SEMUA PRODUK DARI DATABASE
$productsText = "";

if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT name, price, size_option, description FROM products ORDER BY id DESC";
    if ($res = $conn->query($sql)) {
        if ($res->num_rows > 0) {
            $lines = [];
            while ($row = $res->fetch_assoc()) {
                $name  = $row['name'] ?? '';
                $price = isset($row['price']) ? (int)$row['price'] : 0;
                $size  = trim($row['size_option'] ?? '');
                $desc  = trim($row['description'] ?? '');

                // batasi deskripsi biar nggak kepanjangan
                if (strlen($desc) > 120) {
                    $desc = substr($desc, 0, 117) . "...";
                }

                $line = "- " . $name;
                if ($price > 0) {
                    $line .= " (sekitar Rp " . number_format($price, 0, ',', '.') . ")";
                }
                if ($size !== '') {
                    $line .= " | ukuran: " . $size;
                }
                if ($desc !== '') {
                    $line .= " | deskripsi: " . $desc;
                }

                $lines[] = $line;
            }

            if (!empty($lines)) {
                $productsText = "Berikut daftar produk kebaya yang saat ini tercatat di katalog Tiasafara:\n"
                              . implode("\n", $lines)
                              . "\n\nGunakan daftar produk di atas saat kamu memberi rekomendasi kepada pengguna.";
            }
        }
        $res->free();
    }
}

// Payload ke Gemini

$parts = [
    ["text" => $rules],
];

if ($productsText !== "") {
    $parts[] = ["text" => $productsText];
}

$parts[] = ["text" => "Pertanyaan dari pengguna: " . $userMessage];

$payload = [
    "contents" => [
        [
            "parts" => $parts
        ]
    ]
];

// Mulai cURL request
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

// Matikan SSL verify khusus Laragon lokal
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

$response = curl_exec($ch);

// Error dari cURL?
if ($response === false) {
    echo json_encode([
        "error"  => "curl_error",
        "detail" => curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Kalau HTTP error dari API
if ($httpCode >= 400) {
    echo json_encode([
        "error"    => "api_error",
        "status"   => $httpCode,
    ]);
    exit;
}

$json = json_decode($response, true);

// Ambil output Gemini
$reply = $json["candidates"][0]["content"]["parts"][0]["text"]
         ?? "Maaf kak, aku lagi kesulitan menjawab. Coba lagi sebentar ya.";

// Kirim jawaban ke frontend
echo json_encode(["reply" => $reply]);

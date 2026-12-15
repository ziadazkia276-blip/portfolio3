<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Ambil data formulir
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validasi
if ($name === "" || $email === "" || $message === "") {
    exit("Semua kolom harus diisi.");
}

if (
    mb_strlen($name) > 100 ||
    mb_strlen($email) > 254 ||
    mb_strlen($message) > 3000
) {
    exit("Data yang dikirim terlalu panjang.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Format email tidak valid.");
}

// Data pesan
$data = [
    "name" => $name,
    "email" => $email,
    "message" => $message,
    "date" => date("Y-m-d H:i:s")
];

// Folder penyimpanan
$storage = __DIR__ . "/storage";

if (!is_dir($storage)) {
    mkdir($storage, 0750, true);
}

// Simpan sebagai JSON
$file = $storage . "/messages.json";

$oldData = [];

if (file_exists($file)) {
    $content = file_get_contents($file);
    $oldData = json_decode($content, true) ?? [];
}

$oldData[] = $data;

$result = file_put_contents(
    $file,
    json_encode(
        $oldData,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE
    ),
    LOCK_EX
);

if ($result === false) {
    exit("Pesan gagal disimpan.");
}

echo "<!DOCTYPE html>";
echo '<html lang="id"><meta charset="UTF-8">';
echo "<title>Pesan Berhasil</title>";
echo "<body style='background:#070714;color:white;";
echo "font-family:Arial;text-align:center;padding:60px'>";
echo "<h1 style='color:#00e5ff'>MESSAGE SENT!</h1>";
echo "<p>Terima kasih, pesan berhasil disimpan.</p>";
echo '<a style="color:#00e5ff" href="index.html">';
echo "Kembali ke Portfolio</a>";
echo "</body></html>";

?>

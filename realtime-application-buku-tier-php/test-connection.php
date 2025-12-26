<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Test Koneksi Database (Perpustakaan)</h2>";

// =====================
// 1. Cek File Exists
// =====================
echo "<h3>1. Cek File Exists</h3>";
$files = [
    'app/config/Config.php',
    'app/config/Database.php',
];

foreach ($files as $file) {
    echo file_exists($file)
        ? "✅ {$file} - EXISTS<br>"
        : "❌ {$file} - NOT FOUND<br>";
}

// =====================
// 2. Load Files
// =====================
echo "<h3>2. Load Files</h3>";
try {
    require_once 'app/config/Config.php';
    require_once 'app/config/Database.php';
    echo "✅ Config & Database loaded<br>";
} catch (Exception $e) {
    die("❌ Load error: " . $e->getMessage());
}

// =====================
// 3. Test Database Connection
// =====================
echo "<h3>3. Test Database Connection</h3>";
try {
    $db = new Database();
    $conn = $db->getConnection();

    echo "✅ Connected to database: " . Config::$DB_NAME . "<br>";

    // ✅ QUERY YANG BENAR
    $stmt = $conn->query("SELECT COUNT(*) as total FROM buku");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "✅ Total buku: " . $result['total'] . "<br>";

} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage();
}

// =====================
// 4. Test Model Buku
// =====================
echo "<h3>4. Test Model Buku</h3>";
try {
    require_once 'app/core/Model.php';
    require_once 'app/models/Buku.php';

    $buku = new Buku($conn);
    $stmt = $buku->getAll();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "✅ Model Buku works!<br><pre>";
    print_r($data);
    echo "</pre>";

} catch (Exception $e) {
    echo "❌ Model Error: " . $e->getMessage();
}

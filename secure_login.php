<?php
// =================================================================
// KODE AMAN: Menggunakan Prepared Statements untuk Mencegah SQL Injection
// =================================================================

// Ambil input (jika ada)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Proses hanya saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi input
    if (empty($username) || empty($password)) {
        echo "<h2 style='color:red;'>❌ Input tidak boleh kosong.</h2>";
    } else {

        // Simulasi logika aman (tanpa database)
        $valid_user = "admin"; 
        $valid_pass = "1234";

        // (Contoh Prepared Statement - hanya konsep, tidak dijalankan)
        /*
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        */

        // Simulasi login
        if ($username === $valid_user && $password === $valid_pass) {
            echo "<h2 style='color:green;'>✅ Login Berhasil! Selamat datang, Admin.</h2>";
        } else {
            echo "<h2 style='color:red;'>❌ Username/Password Salah.</h2>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Secure - Pert 9 Lab</title>
</head>
<body>

    <h3>🔐 Form Login (Secure Version)</h3>

    <form method="POST">
        Username: <input name="username" required><br><br>
        Password: <input name="password" type="password" required><br><br>
        <button type="submit">Login</button>
    </form>

    <p>
        <small>
            <i>Coba payload: <code>' OR 1=1 --</code> (seharusnya gagal)</i>
        </small>
    </p>

</body>
</html>
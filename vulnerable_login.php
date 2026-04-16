<?php
// =================================================================
// PERINGATAN: KODE INI RENTAN TERHADAP SQL INJECTION!
// HANYA UNTUK TUJUAN PEMBELAJARAN DI LINGKUNGAN LOKAL.
// Referensi: Secure_Software_Maintenance.pdf - Bedah Kasus SQL Injection
// =================================================================

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ⚠️ VULNERABLE QUERY: String concatenation dengan input user
// Celah keamanan OWASP Top 10: A03:2021 – Injection
$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";

// Simulasi logika autentikasi (untuk praktikum tanpa setup DB kompleks)
$valid_user = "admin"; 
$valid_pass = "1234";

if ($username === $valid_user && $password === $valid_pass) {
    echo "<h2 style='color:green;'>✅ Login Berhasil! Selamat datang, Admin.</h2>";
} else {
    echo "<h2 style='color:red;'>❌ Username/Password Salah.</h2>";
}
?>

<!DOCTYPE html>
<html>
<head><title>Login Vulnerable - Pert 9 Lab</title></head>
<body>
    <h3>🔐 Form Login (Vulnerable Version)</h3>
    <form method="POST">
        Username: <input name="username" required><br><br>
        Password: <input name="password" type="password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <p><small><i>Catatan: Coba payload: <code>' OR 1=1 --</code></i></small></p>
</body>
</html>

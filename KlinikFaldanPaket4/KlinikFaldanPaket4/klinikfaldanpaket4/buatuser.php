<?php
// Membuat / memperbaiki akun login Faldan (password otomatis di-hash).
// Aman dijalankan berulang kali: jika akun sudah ada, passwordnya di-update.
$koneksi = require __DIR__ . '/koneksi.php';

$namauser = 'Faldan';
$username = 'faldanuser';
$password = 'faldanuser';

echo "<h2>Hasil</h2>";

$hash = password_hash($password, PASSWORD_DEFAULT);

$cek = $koneksi->prepare("SELECT iduser FROM user WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$ada = $cek->get_result()->num_rows > 0;
$cek->close();

if ($ada) {
    $stmt = $koneksi->prepare("UPDATE user SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hash, $username);
    $aksi = 'password diperbarui';
} else {
    $stmt = $koneksi->prepare(
        "INSERT INTO user (namauser, username, password, nohp, alamat, foto)
         VALUES (?, ?, ?, '', '', '')"
    );
    $stmt->bind_param("sss", $namauser, $username, $hash);
    $aksi = 'akun dibuat';
}

if ($stmt->execute()) {
    echo "<p>Username: <b>" . htmlspecialchars($username) . "</b> | Password: <b>"
       . htmlspecialchars($password) . "</b> ({$aksi})</p>";
} else {
    echo "<p>Gagal untuk {$username}: " . htmlspecialchars($stmt->error) . "</p>";
}
$stmt->close();

$koneksi->close();
echo "<p>Selesai. Silakan login, lalu hapus file buatuser.php.</p>";

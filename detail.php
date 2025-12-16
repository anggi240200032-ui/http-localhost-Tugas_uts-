<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM persons WHERE id = $id");
    $person = $result->fetch_assoc();
} else {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Identitas</title>
</head>
<body>
    <h2>Detail Identitas</h2>
    <?php if ($person): ?>
        <p><b>Nama Lengkap:</b> <?= htmlspecialchars($person['full_name']) ?></p>
        <p><b>Tanggal Lahir:</b> <?= htmlspecialchars($person['birth_date']) ?></p>
        <p><b>Jenis Kelamin:</b> <?= htmlspecialchars($person['gender']) ?></p>
        <p><b>NIK:</b> <?= htmlspecialchars($person['national_id']) ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($person['email']) ?></p>
        <p><b>No HP:</b> <?= htmlspecialchars($person['phone']) ?></p>
        <p><b>Alamat:</b> <?= htmlspecialchars($person['address']) ?></p>
        <p><b>Kota:</b> <?= htmlspecialchars($person['city']) ?></p>
        <p><b>Kode Pos:</b> <?= htmlspecialchars($person['postal_code']) ?></p>
        <a href="index.php">Kembali</a>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>

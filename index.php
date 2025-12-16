<?php
include 'config.php';

$result = $conn->query("SELECT * FROM persons");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Identitas</title>
</head>
<body>
    <h2>Daftar Identitas</h2>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <a href="detail.php?id=<?= $row['id'] ?>">
                    <?= htmlspecialchars($row['full_name']) ?>
                </a>
            </li>
        <?php endwhile; ?>
    </ul>
</body>
</html>

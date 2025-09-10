<?php
$pdo = new PDO("mysql:host=localhost;dbname=testdb", "root", "");
$search = isset($_GET['search']) ? $_GET['search'] : "";

if ($search) {
    $stmt = $pdo->prepare("
        SELECT h.hobi, COUNT(DISTINCT p.id) AS jumlah_person
        FROM hobi h
        JOIN person p ON p.id = h.person_id
        WHERE h.hobi LIKE :search
        GROUP BY h.hobi
        ORDER BY jumlah_person DESC
    ");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("
        SELECT h.hobi, COUNT(DISTINCT p.id) AS jumlah_person
        FROM hobi h
        JOIN person p ON p.id = h.person_id
        GROUP BY h.hobi
        ORDER BY jumlah_person DESC
    ");
}
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>
</head>
<body>
    <form method="get">
        <label>Cari Hobi:</label>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>

    <h3>Laporan Hobi</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['hobi']) ?></td>
                <td><?= $row['jumlah_person'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
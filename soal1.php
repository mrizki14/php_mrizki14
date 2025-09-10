<?php
// Cek step
$step = 1;
if (isset($_POST['submit1'])) {
    $baris = (int)$_POST['baris'];
    $kolom = (int)$_POST['kolom'];
    $step = 2;
} elseif (isset($_POST['submit2'])) {
    $baris = (int)$_POST['baris'];
    $kolom = (int)$_POST['kolom'];
    $data = $_POST['data'];
    $step = 3;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soal 1</title>
</head>
<body>
    <?php if ($step == 1): ?>
        <!-- STEP 1 -->
        <form method="post">
            <label>Inputkan Jumlah Baris: </label>
            <input type="number" name="baris" required>
            Contoh: 1<br><br>

            <label>Inputkan Jumlah Kolom: </label>
            <input type="number" name="kolom" required>
            Contoh: 3<br><br>

            <button type="submit" name="submit1">Submit</button>
        </form>

    <?php elseif ($step == 2): ?>
        <!-- STEP 2 -->
        <form method="post">
            <?php for ($i = 1; $i <= $baris; $i++): ?>
                <?php for ($j = 1; $j <= $kolom; $j++): ?>
                    <?= $i.".".$j ?>:
                    <input type="text" name="data[<?= $i ?>][<?= $j ?>]">
                <?php endfor; ?>
                <br>
            <?php endfor; ?>
            <input type="hidden" name="baris" value="<?= $baris ?>">
            <input type="hidden" name="kolom" value="<?= $kolom ?>">
            <button type="submit" name="submit2">Submit</button>
        </form>

    <?php elseif ($step == 3): ?>
        <!-- STEP 3 -->
        <h3>Hasil Input:</h3>
        <ul>
        <?php
            for ($i = 1; $i <= $baris; $i++) {
                for ($j = 1; $j <= $kolom; $j++) {
                    echo "<li>".$i.".".$j." : ".$data[$i][$j]."</li>";
                }
            }
        ?>
        </ul>
    <?php endif; ?>
</body>
</html>

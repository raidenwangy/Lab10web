<?php
// Latihan 2 - halaman penerima POST
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Dikirim</h2>
<?php if ($_SERVER["REQUEST_METHOD"] !== "POST"): ?>
    <p>Tidak ada data. <a href="form_input.php">Kembali ke form</a></p>
<?php else: ?>
    <table border="1" cellpadding="6">
    <?php foreach ($_POST as $k => $v): ?>
        <?php if ($k === "pass") $v = str_repeat("*", strlen((string)$v)); ?>
        <tr>
            <td><?= e($k) ?></td>
            <td><?= e(is_array($v) ? implode(", ", $v) : $v) ?></td>
        </tr>
    <?php endforeach; ?>
    </table>
    <p><a href="form_input.php">Kembali</a></p>
<?php endif; ?>
</body>
</html>

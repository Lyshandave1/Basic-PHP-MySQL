<?php
$files = glob("*.php");
sort($files);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Index of /TOMO</title>
</head>
<body>
    <h1>Index of / CS328_TOMO</h1>
    <ul>
        <?php foreach ($files as $file): ?>
            <?php if ($file === "index.php") continue; ?>
            <li><a href="<?php echo htmlspecialchars($file, ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($file, ENT_QUOTES, "UTF-8"); ?></a></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>

<?php
$file = "adatok.json";
if (file_exists($file)) {
    $json = file_get_contents($file);
    $data = json_decode($json, true);
} 
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fórum</title>
</head>
<body>
    <h1>Témák</h1>
    <form method="post" action="save.php">
    <textarea name="tema" id="list" rows="20" colls="30"><?php echo htmlspecialchars($data['tema'] ?? ''); ?></textarea>
    <input type="submit" value="save">
    </form>
</body>
</html>
<?php
$file = "adatok.json";

if (file_exists($file)) {
    $jsonData = file_get_contents($file);
    $data = json_decode($jsonData, true);
} else {
    $data = [];
}

$topic = trim($_POST["topic"] ?? "");
if ($topic !== "") {
    $data[] = $topic;
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

header("Location: forum.php");
exit;
?>

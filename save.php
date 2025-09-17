<?php
$file ="adatok.json";
$data =$_POST;
$data["utolso-modositas"] =date("U");
$json = json_encode($data,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
if (file_put_contents($file,$json)){
    echo"<script>
    document.location='/saveit/'
    </script>";
}
else{
    echo"Hiba történt a mentés közben!";
}
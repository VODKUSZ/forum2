<?php
$file ="adatok.json";
if(file_exists($fileName)){
    $jsonData=file_get_contents($fileName);
    $data = json_decode($jsonData);
} else{
    $data=[];
}
array_push($data, $_POST('topic'))  
?>
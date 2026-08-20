<?php
$films = array("avatar", "Prestige", "avatar", "Prestige");
$keyword = "avatar";
$count = 0;

for ($i = 0; $i < count($films); $i++) {
    if (strtolower($films[$i]) == strtolower($keyword)) {
        $count++;
    }
}

echo $count;
?>
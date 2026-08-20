<?php
$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";

$found = false;

for ($i = 0; $i < count($films); $i++) {
    if (strtolower($films[$i]) == strtolower($keyword)) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "yes";
} else {
    echo "no";
}
?>
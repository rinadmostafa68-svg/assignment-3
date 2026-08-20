<?php
function RouteBubble($arr)
{
    for ($i = 0; $i < count($arr) - 1; $i++) {
        for ($j = 0; $j < count($arr) - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }

    return $arr;
}

$tests = array(6, 4, 9, 3, 12, 8, 7);
$result = RouteBubble($tests);

for ($i = 0; $i < count($result); $i++) {
    echo $result[$i] . " ";
}
?>
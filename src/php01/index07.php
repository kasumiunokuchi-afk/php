<?php
// function hantei($score1, $score2, $score3){
//     $total = ($score1 + $score2 + $score3);
//     $result = ($total > 210) ? "合格" : "不合格";
//     echo "合計点は" . $total . "なので" . $result . "です";
// }

// hantei(70, 70, 71);

function triangle($width, $height){
    return ($width * $height / 2);
}

function square($width, $height){
    return ($width * $height);
}

function trapezoid($upper_base, $lower_base, $height){
    return (($upper_base + $lower_base) * $height / 2);
}

echo triangle(10, 10);
echo "<br />";
echo square(10, 10);
echo "<br />";
echo trapezoid(10, 10, 5);
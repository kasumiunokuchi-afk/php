<?php
// for
// for($i = 1; $i <=5; $i++ ){
//     echo $i * 2;
//     echo "<br />";
// }
// while
// $count = 0;
// while($count < 20){
//     echo ++$count . "<br />";
// }
// break & continue
// $count = 0;
// while($count <= 100){
//     $count++;
//     if($count % 3 == 0){
//         continue;
//     }
//     if($count == 20){
//         break;
//     }
//     echo $count . "<br />";
// }
// do-while
// $num = 0;
// do {
//     echo "num = " . $num . "<br />";
//     $num++;
// }while($num < 3);
// FizzBuzz
// for($i = 1; $i <= 50; $i++){
//     if(($i % 3 === 0) && ($i % 5 === 0)){
//         echo "FizzBuzz" . "<br />";
//     }else if($i % 3 === 0){
//         echo "Fizz" . "<br />";
//     }else if($i % 5 === 0){
//         echo "Buzz" . "<br />";
//     }else{
//         echo $i . "<br />";
//     }
// }
for($row = 0; $row < 5; $row++){
    for($col = 0; $col < 5; $col++){
        echo "●";
    }
    echo "<br />";
}
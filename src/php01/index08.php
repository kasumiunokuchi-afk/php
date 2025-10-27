<?php
// $people = array('Taro', 'Jiro', 'Saburo');
// $people = array(
//     'person1' => 'Taro',
//     'person2' => 'Jiro',
//     'person3' => 'Saburo'
// );


// var_dump($people);
// echo $people['person1'];

$people = [
    ['Taro', 25,'men'],
    ['Jiro',20,'men'],
    ['hanako',15,'women']
    ];

foreach($people as $parson){
    echo $parson[0] . "(" . $parson[1] . '歳' . $parson[2]. ")<br />";
}
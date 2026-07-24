<?php

//----Create an associative array
$person=[
    'name' => 'Brad', /// name is called  key and its value is Brad
    'surname' => 'Traversy',
    'age' => 30,
    'hobbies' =>['Tennis','Video Game']
];

echo '<pre>';
var_dump($person);
echo '</pre>';

// Get element by key 
echo   $person['name'].'<br>';
echo   $person['age'].'<br>';
# echo   $person['class'].'<br>';// Undefined array key "class"

// set element by key 
$person['channel']='TraversyMedia';
echo '<pre>';
print_r($person);
echo '</pre>';

// Null coalescing assignment operater

// if(!isset($person['address'])){
//     $person['address']='unknow';
// };

$person['address']??=$person['address']??'unknow';

echo '<pre>';
print_r($person);
echo '</pre>';

// Print  the keys of the array

echo '<pre>';
var_dump(array_keys($person));
echo '</pre>';

// Print the values of the array 
echo '<pre>';
var_dump(array_values($person));
echo '</pre>';

// Sorting associative array by values 
ksort($person);
echo '<pre>';
var_dump($person)   ;
echo '</pre>';

// sort() - sorts an indexed array in ascending order
// rsort() - sorts an indexed array in descending order
// asort() - sorts an associative array in ascending order, according to the value
// ksort() - sorts an associative array in ascending order, according to the key
// arsort() - sorts an associative array in descending order, according to the value
// krsort() - sorts an associative array in descending order, according to the key

// Two dimensional arrays

$todos=[
    ['title' => 'Todo title 1', 'complete'=> true],
    ['title' => 'Todo title 2', 'complete'=> false]
];
echo '<pre>';
var_dump($todos)   ;
echo '</pre>';

?>

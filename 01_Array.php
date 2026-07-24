<?php 

$numbers = [1,22,33,445,88];
$fruits = array('Apple', 'Banana', 'Mango','Pears');
// var_dump($numbers);

echo $numbers[0];
echo '<br>';
echo $fruits[0];
echo '<br>';

// Associative Array 

$colors=[
    1 =>'red',
    4 =>'blue',
    6 =>'green'
];

#echo $colors[3]; // Undefined array key 3 so here find ERROR
echo $colors[1];
echo '<br>';
echo $colors[4];
echo '<br>';
echo $colors[6];
echo '<br>';

$hex =[
    'red'=>'#f00',
    # 'blue' = '#0f0', >>> Undefined array key "red"  kyu PHP mein array ko key aur  value  dono attach karne k liye => kka use karte hai 
    'green'=>'#00f'
];

echo $hex['red'];
echo '<br>';

$people=[
    [
        'first_name'=>'Brad',
        'last_name'=>'Traversy',
        'email'=>'brad@gmail.com',
    ],
     [
        'first_name'=>'John',
        'last_name'=>'Doe',
        'email'=>'john@gmail.com',
    ],
     [
        'first_name'=>'jane',
        'last_name'=>'Doe',
        'email'=>'jane@gmail.com',
    ],
];

echo $people[0]['email'];
echo '<br>';
echo $people[0]['first_name'];
echo '<br>';
echo $people[0]['last_name'];
echo '<br>';

#echo json_encode($people);
echo '<br>';

var_dump(json_encode($people)); #converts PHP data structures (such as arrays or objects) into a valid JSON string format. 





?>
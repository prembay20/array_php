<?php


// Create an Array 
$Arr=['Apple','Banana','Mango','pears'];
// echo $Arr[2];

// print the whole Array 
echo '<pre>';
var_dump($Arr);
echo '</pre>';

// Get element by Index
echo $Arr[0].'<br>';
echo $Arr[1].'<br>';

// Set element by Index
$Arr[0]='Peach';
echo '<pre>';
var_dump($Arr);
echo '</pre>';


// Set new element by new Index
$Arr[6]='Grapes';
echo '<pre>';
var_dump($Arr);
echo '</pre>';

// echo $Arr[5]; // aab ye joo 5 index hai uuse access karne pe erorr ko dega kyu ki ye index 5 pe hamne kux nhi  diya hai 


// Check if array has element at index
echo isset($Arr[2]); // if it is write will we find 1 else nooooo...        

// Append element 
$Arr[]='Watermelon';// --- adds a single item to the end of an array
echo '<pre>';
var_dump($Arr);
echo '</pre>';

// Print the length of the array
echo count($Arr).'<br>'; // Count the number of elements in an array:

// Add element at the end of the array 
echo array_push($Arr,'Orange');
echo '<pre>';
var_dump($Arr);
echo '<br>';

// Remove element from the last of the array
echo array_pop($Arr);
echo '<pre>';
var_dump($Arr);
echo '<br>';

// Add element at the beginning of the array
array_unshift($Arr,'Pineapple');
echo '<pre>';
var_dump($Arr);
echo '</pre>';

// Remove element at the beginning of the array
array_shift($Arr);
echo '<pre>';
var_dump($Arr); 
echo '</pre>';

// Split the strings into array
$str = "Banana,Apple,Peach";
echo '<pre>';
var_dump(explode(" ",$str)); // NOTE --->> "" ||they are not same || " " 
echo '</pre>';

// Combine array element into string 
$ARR= array("prem","ktm","study");
echo (implode(" ",$str));
    


// Check if element  exist in the array
echo '<pre>';
var_dump(in_array('Apple',$Arr));
var_dump(in_array('Mango',$Arr));
echo '</pre>';

// Search element index in the array
echo '<pre>';
var_dump(array_search('Mango',$Arr));
echo '</pre>';

// Merge two array
$veg=['Patato','Tomato','Cucumber'];
echo '<pre>';
var_dump(array_merge($veg,$Arr));
var_dump([...$veg, ...$Arr]); // ... that is called speared operater
echo '</pre>';

// Sorting of array (Reverse order also);

sort($veg);
var_dump($veg);

rsort($veg);
var_dump($veg);





?>

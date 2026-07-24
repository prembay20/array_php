
// Multinational Array

    // $emp = [
    //     [1,"Ram","Manager",54000],
    //     [2,"Shayam","Salesman",32000],  
    //     [3,"Ganesh","Driver",10000],
    //     [4,"Shiv","Computer Operater",50000]
    // ];

    // // one by one output
    // echo $emp[0][0]." ";
    // echo $emp[0][1]." ";
    // echo $emp[0][2]." ";
    // echo $emp[0][3]." ";

    // // Show All ouput
    // echo '<pre>';
    // print_r($emp);
    // echo '</pre>';

    // Find output using loops
//     for($i=0; $i < 4; $i++){
//          for($j=0; $j < 4; $j++){
//         echo $emp[$i][$j]." ";
         
//     }
// echo ".<br>";
//     };


    // Using foreach loop ( Iteration in php )
    // foreach($emp as $value ){
    // foreach($value as $value1 ){
    //     echo $value1." ";
    // }
    // echo "<br>";
    // }


    // Using foreach loop ( Iteration in php ) output tabal  form
    // echo "<table border='2px solid black' cellpadding='5px' cellspacing='0'> ";
    // foreach($emp as $value ){
    //     echo '<tr>';
    // foreach($value as $value1 ){
    //     echo '<td>'.$value1.'</td>';
    // }   
    // echo '</tr>';
    // }
    // echo "</table> ";


// Multidimensional Associative Array  // iss me ham khud key aur va;lue ko dete hai aur isse access kar ne k liye ham misska mki ko use karte hai // isme ham loop ko v use kar sakte hai.

// How to make Multidimensional Associative array 
// $student = [

//     "Ram"=>[
//         "Math"=>36,
//         "English"=>45,
//         "Computer"=>86,
//     ],
//     "Shyam"=>[
//         "Math"=>56,
//         "English"=>45,
//         "Computer"=>76,
//     ],
//     "Rajesh"=>[
//         "Math"=>76,
//         "English"=>85,
//         "Computer"=>96,
//     ],
// ];

// Print the output using print_er funvtion 
// echo '<pre>';
// print_r($student);
// echo '</pre>';

// Print the output one by one 
// echo '<pre>';
// print_r($student['Ram']);
// echo '</pre>';


// Using Foreach loop in Multidimasional Associative Array

// cho  $key; // ye sirf key ko print karega pahele then 
// fforeach($student as $key => $val){
// eoreach($val as $val1){
// echo  $val1.' '; // yaha se uus key kaa value print hona start hoga 
// }
// echo  '<br>';

// }

// Using Foreach loop in Multidimasional Associative Array

// echo "<table border='2px'  cellpadding='5px' cellspacing='0px'>
// <tr> 
//     <th>Student name </th>
//     <th>Maths</th>
//     <th>English</th>
//     <th>Computer</th>
// </tr>
// ";
// foreach($student as $key => $val){
//     echo "<tr>
//  <td>  $key </td>";
// foreach($val as $val1){
// echo "<td>  $val1 </td>";
// }
// echo  '<tr>';

// }
// echo '</table>';

//  Foreach loop with list() in php 


    // $emp = [
    //     [1,"Ram","Manager",54000],
    //     [2,"Shayam","Salesman",32000],  
    //     [3,"Ganesh","Driver",10000],
    //     [4,"Shiv","Computer Operatosr",50000]
    // ];

    //     echo "<table border='2px' cellpadding='5px'  cellspacing='0px'>  
    //         <tr> 
    //         <th>Emp Id.</th>
    //         <th>Name</th>
    //         <th>Post</th>
    //         <th>Salary</th>
    //         </tr> 
    //     ";

    //     foreach($emp as list($id, $name, $post, $salary)){
    //     echo "<tr> <td>$id</td> <td>$name</td> <td>$post</td> <td>$salary</td>   </tr>";

    //     }
    //     echo "</table>";


    $emp =[
        [
            "id"=>1,
            "name"=>"Ram",
            "post"=>"Manager",
            "salary"=>25000,
        ],
        [
            "id"=>2,
            "name"=>"Shyam",
            "post"=>"Salesman",
            "salary"=>15000,
        ],
        [
            "id"=>3,
            "name"=>"Hari",
            "post"=>"Computer Operator",
            "salary"=>20000,
        ],
        [
            "id"=>4,
            "name"=>"Sonu",
            "post"=>"Driver",
            "salary"=>10000,
        ],
        [
            "id"=>5,
            "name"=>"Monu",
            "post"=>"Driver",
            "salary"=>10000,
        ]

    ];


        echo "<table border='2px' cellpadding='5px'  cellspacing='0px'>  
            <tr> 
            <th>Emp Id.</th>
            <th>Name</th>
            <th>Post</th>
            <th>Salary</th>
            </tr> ";

        foreach($emp as list("id" => $id, "name" => $name, "post" => $post, "salary" => $salary)){
        echo "<tr> <td>$id</td> <td>$name</td> <td>$post</td> <td>$salary</td>  </tr>";

        };
        echo "</table>";

<?php

$b=5552;  //global variable or scope

// function Number(){
//     $a=500;  //Local Variable
//      global $b;
//     echo "  $b </br> ";
//     echo $a;
// }

// Number();


// function new1(){
//    echo  $GLOBALS['b'] .       "</br>" ;
//    echo "This is a GLOBALS Array". $GLOBALS['b'];
// }
//  new1();

function number1(){
    // echo "Hello";
 static $a=1;
echo $a . "</br>";
$a+=5;

}

number1();
number1();
number1();


?>
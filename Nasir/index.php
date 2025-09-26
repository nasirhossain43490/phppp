<!DOCTYPE html>
<html>
<body>
<pre>
<?php


//task 1 //

$x = 5; // global scope
 
function myTest() {
  // using x inside this function will generate an error

  echo ("Variable x inside function is: " $x );
} 
myTest();

echo "<p>Variable x outside function is: $x</p>";


// task 2 //
$y = 100;
var_dump($y);

$m = 5;       // Integer
$n = 5.34;    // Float
$o = "hello"; // String
$p = true;    // Boolean
$q = NULL;    // NULL

//To verify the type of any object in PHP, use the var_dump() function:
var_dump($m);
var_dump($n);
var_dump($o);
var_dump($p);
var_dump($q);

//task constant
class goodbye {
  const LEAVING_MESSAGE = "Thank you ";
}

echo Goodbye::LEAVING_MESSAGE;





  






?>
</pre>

</html>
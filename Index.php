<?php

echo "<h2>PHP Basics - Part 2 Exercises</h2>";
echo "<h3>Part 1: Functions</h3>";

// Exercise 1.1: greetUser()
function greetUser($name){
    return "Hello, $name! Welcome to PHP.";
}
echo "<b>Exercise 1.1:</b> " . greetUser("Swastika") . "<br><br>";

// Exercise 1.2: calculateArea()
function calculateArea($length, $width){
    return $length * $width;
}
echo "<b>Exercise 1.2:</b> Area of 5x20: " . calculateArea(5,10) . "<br><br>";

// Exercise 1.3: Variable Scope
$globalVar = "I am global";
function scopeTestWrong(){
    echo "Inside function (wrong): cannot access globalVar<br>";
}
function scopeTestCorrect(){
    global $globalVar;
    echo "Inside function (correct): $globalVar<br>";
}
echo "<b>Exercise 1.3:</b><br>";
scopeTestWrong();
scopeTestCorrect();
echo "<br>";
echo "<h3>Part 2: String Handling</h3>";

// Exercise 2.1: Common String Functions
$str = "Full Stack Development with PHP";
echo "<b>Exercise 2.1:</b><br>";
echo "Length: " . strlen($str) . "<br>";
echo "Word Count: " . str_word_count($str) . "<br>";
echo "Reversed: " . strrev($str) . "<br>";
echo "Position of 'PHP': " . strpos($str, "PHP") . "<br>";
echo "Replace PHP->JavaScript: " . str_replace("PHP","JavaScript",$str) . "<br><br>";

// Exercise 2.2: Explode & Implode
$fruits = "apple,banana,grape,orange";
$fruitArray = explode(",",$fruits);
echo "<b>Exercise 2.2:</b><br>";
foreach($fruitArray as $fruit){
    echo $fruit . "<br>";
}
echo "Imploded: " . implode(" | ", $fruitArray) . "<br><br>";

// Exercise 2.3: String Security
$userInput = "<script>alert('hack');</script> Welcome";
$safeOutput = htmlspecialchars($userInput);
echo "<b>Exercise 2.3:</b><br>";
echo "Safe Output: $safeOutput<br>";

$trimStr = "  Hello World  ";
echo "Before trim: '$trimStr'<br>";
echo "After trim: '" . trim($trimStr) . "'<br><br>";
//PART 3: FILE HANDLING
echo "<h3>Part 3: File Handling</h3>";

// Exercise 3.1: Create and Write to file
$file = fopen("note.txt","w");
fwrite($file,"This is line one.\n");
fwrite($file,"This is line two.\n");
fclose($file);
echo "<b>Exercise 3.1:</b> File created and written.<br>";

// Exercise 3.2: Read file content
$file = fopen("note.txt","r");
$content = fread($file, filesize("note.txt"));
fclose($file);
echo "<b>Exercise 3.2:</b><br>" . nl2br($content) . "<br>";

// Exercise 3.3: Read line by line
$file = fopen("note.txt","r");
echo "<b>Exercise 3.3:</b><br>";
while(!feof($file)){
    $line = fgets($file);
    if($line) echo $line . "<br>";
}
fclose($file);

// Exercise 3.4: Append to file
$file = fopen("note.txt","a");
fwrite($file,"Appended via PHP tutorial.\n");
fclose($file);
echo "<b>Exercise 3.4:</b> Appended new line.<br>";
$file = fopen("note.txt","r");
echo nl2br(fread($file, filesize("note.txt")));
fclose($file);
//PART 4: INCLUDES & ERROR HANDLING
echo "<h3>Part 4: Includes & Error Handling</h3>";
if(!file_exists("header.php")){
    file_put_contents("header.php","<h1>Welcome to PHP Tutorial</h1><hr>");
}
if(!file_exists("footer.php")){
    file_put_contents("footer.php","<hr><p>© 2025 Tutorial Session</p>");
}

// Exercise 4.1: Include & Require
echo "<b>Exercise 4.1:</b><br>";
require("header.php");
echo "<p>Main content between header and footer.</p>";
include("footer.php");

// Exercise 4.2: Error Handling with die()
echo "<b>Exercise 4.2:</b><br>";
echo "Simulated missing file example (line commented).<br>";

// Exercise 4.3: Try...Catch
echo "<b>Exercise 4.3:</b><br>";
try{
    $x = 10; $y = 0;
    if($y == 0) throw new Exception("Cannot divide by zero!");
    echo $x/$y;
}catch(Exception $e){
    echo "Caught Exception: " . $e->getMessage() . "<br>";
}

echo "<h3>Bonus: Contact Form Logger</h3>";

$name = "Swastika Karki";
$email = "np02cs240054@bicnepal.edu.np";
$message = "Hello there!";

$name = htmlspecialchars(trim($name));
$email = htmlspecialchars(trim($email));
$message = htmlspecialchars(trim($message));

$timestamp = date("Y-m-d H:i:s");
$line = "$timestamp,$name,$email,$message\n";

file_put_contents("contacts.csv", $line, FILE_APPEND);

$rows = file("contacts.csv");

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Date</th><th>Name</th><th>Email</th><th>Message</th></tr>";
foreach($rows as $row){
    $cols = explode(",", $row);
    echo "<tr>";
    foreach($cols as $col){
        echo "<td>".trim(htmlspecialchars($col))."</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>

<?php
//Basics (Syntax, Variables, Operators)

//1. Print "Hello, World!" using PHP.
echo "Hello World </br>";

//2. Declare variables for name, age, and city, then print them.
$name ="Ahmad";
$age = 28;
$city = "Amman";
echo "Name: = $name  Age: = $age  City = $city </br>"; 

//3. Swap two numbers without using a third variable.
$a = 8;
$b = 1;
[$a, $b] = [$b, $a];
echo "a = $a b = $b </br>";

//4. Find the sum of two numbers.
$num1 = 10;
$num2 = 14;
$sum = $num1 + $num2;
echo "sum = $sum </br>"; 

//5.Find the product of two numbers.
$x = 4;
$y = 8;
$product = $x * $y;
echo "Product = $product </br>"; 

//6. Find the remainder when dividing two numbers.
$x = 17;
$y = 4;
$remainder = $x % $y;
echo "Remainder = $remainder </br>"; 

//7. Calculate the average of three numbers.
$a = 8;
$b = 14;
$c = 8;
$average = ($a + $b + $c) / 3;
echo "Average = $average </br>"; 

//8. Convert Celsius to Fahrenheit.
$celsius = 24; 
$fahrenheit = ($celsius * 9 / 5) + 32;
echo "$celsius C = $fahrenheit F </br>";

//9.Convert hours into minutes and seconds.
$hours = 2;
$minutes = $hours * 60;       
$seconds = $hours * 60 * 60;
echo "$hours hours = $minutes minutes = $seconds seconds </br>";

//10. Find the square and cube of a number.
$number = 4;
$square = $number * $number;
$cube = $number * $number * $number;
echo "Number = $number Square = $square Cube = $cube </br>";


//Conditions (if, else, switch)

//11. Check if a number is even or odd.
$number = 10; 
if ($number % 2 == 0) {
    echo $number . " is an even number.</br>";
} else {
    echo $number . " is an odd number.</br>";
}
$number = 1;
if ($number % 2 == 0) {
    echo $number . " is an even number.</br>";
} else {
    echo $number . " is an odd number.</br>";
}

//12. Check if a number is positive, negative, or zero.
$num = -8;
if ($num > 0) {
    echo "The number is positive </br>";
} elseif ($num < 0) {
    echo "The number is negative </br>";
} else {
    echo "The number is zero </br>";
}

//13. Find the largest of three numbers.
$x = 14;
$y = 28;
$z = 8;
if ($x >= $y && $x >= $z) {
    echo "The largest number is: $x </>";
} elseif ($y >= $x && $y >= $z) {
    echo "The largest number is: $y </br>";
} else {
    echo "The largest number is: $z </br>";
}

//14. Check if a year is a leap year.
$year = 2024; 
if (($year % 400 == 0) || ($year % 4 == 0 && $year % 100 != 0)) {
    echo "$year is a Leap Year </br>";
} else {
    echo "$year is NOT a Leap Year </br>";
}

//15. Check if a person is eligible to vote (age ≥ 18).
$age = 20; 
if ($age >= 18) {
    echo "You are eligible to vote.</br>";
} else {
    echo "You are not eligible to vote.</br>";
}

//16. Print grade based on marks (A, B, C, F).
$marks = 80;
if ($marks >= 90) {
    echo "Grade: A </br>";
} elseif ($marks >= 75) {
    echo "Grade: B </br>";
} elseif ($marks >= 50) {
    echo "Grade: C </br>";
} else {
    echo "Grade: F </br>";
}

//17. Check if a character is a vowel or consonant.
$char = 'u';
$char = strtolower($char);
if ($char == 'a' || $char == 'e' || $char == 'i' || $char == 'o' || $char == 'u') {
    echo "$char is a vowel. </br>";
} else {
    echo "$char is a consonant. </br>";
}

//18. Use a switch statement to print the day of the week.
$dayNum = 1;
switch ($dayNum) {
    case 1:
        echo "Sunday </br>";
        break;
    case 2:
        echo "Monday </br>";
        break;
    case 3:
        echo "Tuesday </br>";
        break;
    case 4:
        echo "Wednesday </br>";
        break;
    case 5:
        echo "Thursday </br>";
        break;
    case 6:
        echo "Friday </br>";
        break;
    case 7:
        echo "Saturday </br>";
        break;
    default:
        echo "Invalid dayNum </br>";
}

//19. Check if a number is divisible by 5 and 11.
$number = 80;
if ($number % 5 == 0 && $number % 11 == 0) {
    echo "$number is divisible by both 5 and 11. </br>";
} else {
    echo "$number is NOT divisible by both 5 and 11. </br>";
}

//20. Find the absolute value of a number.
$number = -14; 
$absoluteValue = abs($number);
echo "The absolute value of $number is $absoluteValue. </br>";


//Loops (for, while, do-while)

//21.Print numbers from 1 to 10.
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "<br>";

//22. Print even numbers between 1 and 50.
for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) { 
        echo $i . " ";
    }
}
echo "<br>";

//23. Print odd numbers between 1 and 50.
for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 != 0) { 
        echo $i . " ";
    }
}
echo "<br>";

//24. Print the multiplication table of a given number.
$number = 2;
for ($i = 1; $i <= 10; $i++) {
    $result = $number * $i;
    echo "$number x $i = $result <br>";
}

//25. Find the sum of first 100 natural numbers.
$sum = 0;
for ($i = 1; $i <= 100; $i++) {
    $sum += $i;
}
echo "The sum of first 100 natural numbers is $sum. </br>";

//26. Find the factorial of a number.
$number = 8;
$factorial = 1;
for ($i = 1; $i <= $number; $i++) {
    $factorial *= $i;
}
echo "The factorial of $number is $factorial. </br>";

//27. Print the Fibonacci series up to n terms.
$n = 8; 
$x = 0;  
$y = 1;
for ($i = 1; $i <= $n; $i++) {
    echo $x . " ";     
    $nextNum = $x + $y;    
    $x = $y;         
    $y = $nextNum;     
}
echo "<br>";

//28. Reverse a given number.
$num = 1234;
$revers = strrev((string)$num);
echo "The reverse of $num is $revers. </br>";

//29. Count the number of digits in a number.
$number = 1234;
$count = 0;
if ($number == 0) {
    $count = 1;
} else {
    $numStore = $number;
    while ($number != 0) {
        $count++;
        $number = floor($number / 10);
    }
}
echo "The number of digits in $numStore is $count. <br>";

//30. Find the sum of digits of a number.
$number = 1234; 
$sum = 0;
$storeNum = abs($number); 
while ($storeNum > 0) {
    $digit = $storeNum % 10; 
    $sum += $digit;      
    $storeNum = floor($storeNum / 10);
}
echo "The sum of digits of $number is $sum. <br>";


//Arrays

//31. Create an array of numbers and print them.
$numbers = array(1, 2, 3, 4);
echo "The numbers in the array are: ";
foreach ($numbers as $numarr) {
    echo $numarr . " ";
}
echo "<br>";

//32. Find the maximum number in an array.
$numbers = array(10, 15, 24, 90, 82);
$maxnum = max($numbers);
echo "The maximum number in the array is: $maxnum <br>";

//33. Find the minimum number in an array.
$numbers = array(10, 15, 24, 90, 82);
$minnum = min($numbers);
echo "The minimum number in the array is: $minnum <br>";

//34. Find the sum of elements in an array.
$numbers = array(10, 14, 4, 18, 21);
$sum = 0;
foreach ($numbers as $num) {
    $sum += $num;
}
echo "The sum of elements in the array is: $sum <br>";

//35. Find the average of array elements.
$numbers = array(10, 14, 4, 18, 21);
$sum = 0;
foreach ($numbers as $num) {
    $sum += $num;
}
$count = count($numbers);
$average = $sum / $count;
echo "The average of elements in the array is: $average <br>";

//36. Count the number of even and odd elements in an array.
$numbers = array(10, 15, 24, 93, 82, 20);
$evenCount = 0;
$oddCount = 0;
foreach ($numbers as $num) {
    if ($num % 2 == 0) {
        $evenCount++;
    } else {
        $oddCount++;  
    }
}
echo "The number of even elements: $evenCount <br>";
echo "The number of odd elements: $oddCount <br>";

//37. Sort an array in ascending order.
$numbers = array( 93, 82, 20, 10, 15, 24);
sort($numbers);
echo "Array in ascending order: ";
foreach ($numbers as $num) {
    echo $num . " ";
}
echo "<br>";

//38. Sort an array in descending order. 
$numbers = array( 10, 15, 24, 93, 82, 20);
rsort($numbers);
echo "Array in descending order: ";
foreach ($numbers as $num) {
    echo $num . " ";
}
echo "<br>";

//39. Search for an element in an array.
$numbers = array( 10, 24, 93, 82, 20);
$searchElement = 82;
if (in_array($searchElement, $numbers)) {
    echo "The element $searchElement was found in the array. <br>";
} else {
    echo "The element $searchElement was NOT found in the array. <br>";
}

//40. Remove duplicate elements from an array.
$numbers = array(10, 82, 24, 24, 82, 20);
$removeDuplicate = array_unique($numbers);
echo "Array after removing duplicates: ";
foreach ($removeDuplicate as $num) {
    echo $num . " ";
}
echo "<br>";


//Strings

//41. Find the length of a string.
$str = "Hello World";
$length = strlen($str);
echo "The length of the string is: $length <br>";

//42. Count the number of vowels in a string.
$str = "Hello World";
$vowels = array('a', 'e', 'i', 'o', 'u');
$count = 0;
$str = strtolower($str);
for ($i = 0; $i < strlen($str); $i++) {
    if (in_array($str[$i], $vowels)) {
        $count++;
    }
}
echo "The number of vowels in the string is: $count <br>";

//43. Reverse a string without using built-in functions.
$str = "Hello World";
$reversed = strrev($str);
echo "Reversed string: $reversed <br>";

//44. Check if a string is a palindrome.
$text = "Hello";
$lowerText = strtolower($text);
$reversed = strrev($lowerText);
if ($lowerText === $reversed) {
    echo " $lowerText is a palindrome. <br>";
} else {
    echo "$lowerText is NOT a palindrome. <br>";
}

//45. Convert a string to uppercase and lowercase.
$text = "Hello World";
$upper = strtoupper($text);
$lower = strtolower($text);
echo "Uppercase: $upper <br>";
echo "Lowercase: $lower <br>";

//46. Replace all spaces in a string with underscores.
$text = "Hello World";
$strUnderscore = str_replace(" ", "_", $text);
echo "Modified text: $strUnderscore <br>";

//47. Count the number of words in a string.
$text = "Hello World, welcome to PHP";
$count = str_word_count($text);
echo "Number of words: $count <br>";

//48. Find the first occurrence of a word in a string.
$str = "Welcome to PHP";
$arr = explode(' ', trim($str));
echo "The first word of string is: $arr[0] <br>";

//49. Concatenate two strings.
$str1 = "Hello";
$str2 = "World";
$ConcatenateStr = $str1 . " " . $str2;
echo "Concatenated string: $ConcatenateStr <br>";

//50. Check if a string contains a specific substring.
$str = "Welcome to PHP programming";
$specificStr = "PHP";
if (strpos($str, $specificStr) == true) {
    echo "The string contains $specificStr <br>";
} else {
    echo "The string does NOT contain $specificStr <br>";
}

?> 
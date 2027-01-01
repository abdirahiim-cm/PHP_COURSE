<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php     

for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 5; $j++) {
        echo "Row is $i and column $j result is = " . ($i * $j) . "<br>";
    }
}






$num1 = 15;
$num2 = 42;
$num3 = 7;

// Finding the largest
if ($num1 >= $num2 && $num1 >= $num3) {
    $largest = $num1;
} elseif ($num2 >= $num1 && $num2 >= $num3) {
    $largest = $num2;
} else {
    $largest = $num3;
}

// Finding the smallest
if ($num1 <= $num2 && $num1 <= $num3) {
    $smallest = $num1;
} elseif ($num2 <= $num1 && $num2 <= $num3) {
    $smallest = $num2;
} else {
    $smallest = $num3;
}

echo "Numbers: $num1, $num2, $num3\n";
echo "Largest: $largest\n";
echo "Smallest: $smallest\n";







$number = 15;

if ($number % 3 == 0 && $number % 5 == 0) {
    echo "$number is divisible by both 3 and 5\n";
} elseif ($number % 3 == 0) {
    echo "$number is divisible by 3\n";
} elseif ($number % 5 == 0) {
    echo "$number is divisible by 5\n";
} else {
    echo "$number is divisible by none of them\n";
}





echo "Odd numbers from 2 to 20:\n";
for ($i = 2; $i <= 20; $i++) {
    if ($i % 2 != 0) {
        echo $i . " ";
    }
}

echo "\n\nEven numbers from 35 to 7:\n";
for ($j = 35; $j >= 7; $j--) {
    if ($j % 2 == 0) {
        echo $j . " ";
    }
}
echo "\n";





echo "Numbers divisible by 2 and 5 from 50 to 2:\n";
for ($i = 50; $i >= 2; $i--) {
    if ($i % 2 == 0 && $i % 5 == 0) {
        echo $i . " ";
    }
}
echo "\n";






$original = 12345;
$num = $original;
$reverse = 0;

while ($num > 0) {
    $lastDigit = $num % 10;
    $reverse = ($reverse * 10) + $lastDigit;
    $num = (int)($num / 10); // Cast to int to drop decimal part
}

echo "Original number: $original\n";
echo "Reversed number: $reverse\n";





    ?>

</body>
</html>
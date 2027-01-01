<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

    <?php

// question 1

// $a = 10;
// $b = 25;
// $c = 15;

// if ($a >= $b && $a >= $c) {
//     $greatest = $a;
// } elseif ($b >= $a && $b >= $c) {
//     $greatest = $b;
// } else {
//     $greatest = $c;
// }

// if ($a <= $b && $a <= $c) {
//     $smallest = $a;
// } elseif ($b <= $a && $b <= $c) {
//     $smallest = $b;
// } else {
//     $smallest = $c;
// }

// echo "Greatest = " . $greatest . "<br>";
// echo "Smallest = " . $smallest;





// // question 2

// $number = 15;

// if ($number % 3 == 0 && $number % 5 == 0) {
//     echo "The number is divisible by both 3 and 5";
// } elseif ($number % 3 == 0) {
//     echo "The number is divisible by 3";
// } elseif ($number % 5 == 0) {
//     echo "The number is divisible by 5";
// } else {
//     echo "The number is not divisible by 3 or 5";
// }



// // question 3

// //Odd numbers from 2 to 20

// for ($i = 2; $i <= 20; $i++) {
//     if ($i % 2 != 0) {
//         echo $i . " ";
//     }
// }

// // Even numbers from 35 to 7

// for ($i = 35; $i >= 7; $i--) {
//     if ($i % 2 == 0) {
//         echo $i . " ";
//     }
// }



// // question 4

// for ($i = 50; $i >= 2; $i--) {
//     if ($i % 2 == 0 && $i % 5 == 0) {
//         echo $i . " ";
//     }
// }



// // question 5

// $number = 12345;
// $reverse = 0;

// while ($number > 0) {
//     $digit = $number % 10;
//     $reverse = ($reverse * 10) + $digit;
//     $number = (int)($number / 10);
// }

// echo "Reverse = " . $reverse;


// // question 6

// $a = 8;
// $b = 12;

// $lcm = $a;

// while ($lcm % $a != 0 || $lcm % $b != 0) {
//     $lcm++;
// }

// echo "LCM = " . $lcm;



// // question 7

// $a = 18;
// $b = 24;

// $hcf = 1;

// for ($i = 1; $i <= $a && $i <= $b; $i++) {
//     if ($a % $i == 0 && $b % $i == 0) {
//         $hcf = $i;
//     }
// }

// echo "HCF = " . $hcf;



// // question 8

// for ($i = 1; $i <= 12; $i++) {

//     for ($j = 1; $j <= 12; $j++) {
//         echo ($i * $j) . "\t";
//     }

//     echo "<br>";
// }



// // question 9

// $number = 17;
// $isPrime = true;

// if ($number <= 1) {
//     $isPrime = false;
// }

// for ($i = 2; $i < $number; $i++) {
//     if ($number % $i == 0) {
//         $isPrime = false;
//         break;
//     }
// }

// if ($isPrime) {
//     echo $number . " is a prime number";
// } else {
//     echo $number . " is not a prime number";
// }


// // question 10

// for ($number = 10; $number <= 50; $number++) {

//     $isPrime = true;

//     for ($i = 2; $i < $number; $i++) {

//         if ($number % $i == 0) {
//             $isPrime = false;
//             break;
//         }
//     }

//     if ($isPrime) {
//         echo $number . " ";
//     }
// }






$numbers = array(5, -7, 12, 10, -7, 11, -6, 12, 1, -7, 2, 9);

$total = 0;
$evenTotal = 0;
$oddTotal = 0;

$min = $numbers[0];
$max = $numbers[0];

echo "All elements:<br>";

for ($i = 0; $i < count($numbers); $i++) {

    echo $numbers[$i] . " ";

    // Total
    $total = $total + $numbers[$i];

    // Even numbers
    if ($numbers[$i] % 2 == 0) {
        $evenTotal = $evenTotal + $numbers[$i];
    }

    // Odd numbers
    if ($numbers[$i] % 2 != 0) {
        $oddTotal = $oddTotal + $numbers[$i];
    }

    // Minimum
    if ($numbers[$i] < $min) {
        $min = $numbers[$i];
    }

    // Maximum
    if ($numbers[$i] > $max) {
        $max = $numbers[$i];
    }
}

echo "<br><br>";

echo "Total = " . $total . "<br>";
echo "Total of even numbers = " . $evenTotal . "<br>";
echo "Total of odd numbers = " . $oddTotal . "<br>";

echo "Minimum = " . $min . "<br>";

echo "Minimum positions: ";
for ($i = 0; $i < count($numbers); $i++) {
    if ($numbers[$i] == $min) {
        echo $i . " ";
    }
}

echo "<br>";

echo "Maximum = " . $max . "<br>";

echo "Maximum positions: ";
for ($i = 0; $i < count($numbers); $i++) {
    if ($numbers[$i] == $max) {
        echo $i . " ";
    }
}












$colors = array(

    "Light" => array(
        "Red" => "Light Red",
        "Green" => "Light Green",
        "Blue" => "Light Blue"
    ),

    "Normal" => array(
        "Red" => "Normal Red",
        "Green" => "Normal Green",
        "Blue" => "Normal Blue"
    ),

    "Dark" => array(
        "Red" => "Dark Red",
        "Green" => "Dark Green",
        "Blue" => "Dark Blue"
    )
);

echo "<table border='1'>";

echo "<tr>";
echo "<th></th>";
echo "<th>Red</th>";
echo "<th>Green</th>";
echo "<th>Blue</th>";
echo "</tr>";

foreach ($colors as $row => $values) {

    echo "<tr>";

    echo "<th>" . $row . "</th>";

    echo "<td>" . $values["Red"] . "</td>";
    echo "<td>" . $values["Green"] . "</td>";
    echo "<td>" . $values["Blue"] . "</td>";

    echo "</tr>";
}

echo "</table>";













$students = array(

    "CA221" => array(
        "Name" => "Mohamed Ahmed Ali",
        "Phone" => "0648440403",
        "Address" => "Laba Dhagax, Wardhiigley"
    ),

    "CA223" => array(
        "Name" => "Ahmed Abdi Jama",
        "Phone" => "0647223201",
        "Address" => "Taleex, Hodan"
    ),

    "CA221_2" => array(
        "Name" => "Amina Nur Adan",
        "Phone" => "0646990276",
        "Address" => "Macmacaanka, Dharkeynley"
    )
);

echo "<table border='1'>";

echo "<tr>";
echo "<th>ID</th>";
echo "<th>Name</th>";
echo "<th>Phone</th>";
echo "<th>Address</th>";
echo "</tr>";

foreach ($students as $id => $student) {

    echo "<tr>";

    echo "<td>" . $id . "</td>";
    echo "<td>" . $student["Name"] . "</td>";
    echo "<td>" . $student["Phone"] . "</td>";
    echo "<td>" . $student["Address"] . "</td>";

    echo "</tr>";
}

echo "</table>";







?>

</body>
</html>
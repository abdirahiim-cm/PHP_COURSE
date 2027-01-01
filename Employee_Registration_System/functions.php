<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
   <?php

// 1. Calculate gross salary.
function calculateGrossSalary($basicSalary, $allowance)
{
    return $basicSalary + $allowance;
}

// 2. Calculate bonus using basic salary.
function calculateBonus($basicSalary)
{
    if ($basicSalary >= 1000) {
        return $basicSalary * 0.10;
    } elseif ($basicSalary >= 500) {
        return $basicSalary * 0.05;
    } else {
        return 0;
    }
}

// 3. Calculate service benefit.
function calculateServiceBenefit($basicSalary, $yearsOfService)
{
    if ($yearsOfService >= 5) {
        return $basicSalary * 0.08;
    } elseif ($yearsOfService >= 3) {
        return $basicSalary * 0.05;
    } else {
        return 0;
    }
}

// 4. Calculate employment allowance.
function calculateEmploymentAllowance($basicSalary, $employmentType)
{
    if ($employmentType == "Full-Time") {
        return $basicSalary * 0.06;
    } elseif ($employmentType == "Part-Time") {
        return $basicSalary * 0.03;
    } else {
        return 0;
    }
}

// 5. Calculate total benefits.
function calculateTotalBenefits(
    $bonus,
    $serviceBenefit,
    $employmentAllowance
) {
    return $bonus + $serviceBenefit + $employmentAllowance;
}

// 6. Calculate net salary.
function calculateNetSalary($grossSalary, $totalBenefits, $deduction)
{
    return $grossSalary + $totalBenefits - $deduction;
}

// 7. Determine salary status.
function checkSalaryStatus($netSalary)
{
    if ($netSalary >= 1500) {
        return "High Salary";
    } elseif ($netSalary >= 800) {
        return "Medium Salary";
    } else {
        return "Low Salary";
    }
}

// 8. Calculate annual salary.
// The default argument is 12 months.
function calculateAnnualSalary($netSalary, $months = 12)
{
    return $netSalary * $months;
}

?>

</body>
</html>
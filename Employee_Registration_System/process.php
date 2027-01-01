<?php

// Include the salary functions from functions.php.
require_once "functions.php";

// Check that the form was submitted.
if (!isset($_POST["submit"])) {
    echo "Please submit the registration form.";
    echo '<p><a href="index.html">Back to Form</a></p>';
    exit;
}




// Get employee information using POST.
$employeeName = isset($_POST["employee_name"])
    ? $_POST["employee_name"] : "";

$employeeId = isset($_POST["employee_id"])
    ? $_POST["employee_id"] : "";

$gender = isset($_POST["gender"])
    ? $_POST["gender"] : "";

$department = isset($_POST["department"])
    ? $_POST["department"] : "";

$employmentType = isset($_POST["employment_type"])
    ? $_POST["employment_type"] : "";

$basicText = isset($_POST["basic_salary"])
    ? $_POST["basic_salary"] : "";

$allowanceText = isset($_POST["allowance"])
    ? $_POST["allowance"] : "";

$deductionText = isset($_POST["deduction"])
    ? $_POST["deduction"] : "";

$yearsText = isset($_POST["years_of_service"])
    ? $_POST["years_of_service"] : "";


// Validate required fields.
if (empty($employeeName)) {
    echo "Employee name is required.";
    exit;
} elseif (empty($employeeId)) {
    echo "Employee ID is required.";
    exit;
} elseif (empty($gender)) {
    echo "Please select gender.";
    exit;
} elseif (empty($department)) {
    echo "Please select a department.";
    exit;
} elseif (empty($employmentType)) {
    echo "Please select employment type.";
    exit;
}


// Validate selected options.
if ($gender != "Male" && $gender != "Female") {
    echo "Invalid gender.";
    exit;
} elseif (
    $department != "Human Resources" &&
    $department != "Finance" &&
    $department != "Information Technology" &&
    $department != "Administration"
) {
    echo "Invalid department.";
    exit;
} elseif (
    $employmentType != "Full-Time" &&
    $employmentType != "Part-Time"
) {
    echo "Invalid employment type.";
    exit;
}


// Check that number fields were provided.
// Do not use empty() for these fields because zero is allowed.
if ($basicText === "") {
    echo "Basic salary is required.";
    exit;
} elseif ($allowanceText === "") {
    echo "Allowance is required.";
    exit;
} elseif ($deductionText === "") {
    echo "Deduction is required.";
    exit;
} elseif ($yearsText === "") {
    echo "Years of service is required.";
    exit;
}


// Convert the submitted values into numbers.
$basicSalary = $basicText + 0;
$allowance = $allowanceText + 0;
$deduction = $deductionText + 0;
$yearsOfService = $yearsText + 0;


// Validate the numbers.
if ($basicSalary <= 0) {
    echo "Basic salary must be greater than zero.";
    exit;
} elseif ($allowance < 0) {
    echo "Allowance cannot be negative.";
    exit;
} elseif ($deduction < 0) {
    echo "Deduction cannot be negative.";
    exit;
} elseif (
    $yearsOfService < 0 ||
    $yearsOfService != (int)$yearsOfService
) {
    echo "Years of service must be a non-negative whole number.";
    exit;
}


// Calculate salary using functions.php.
$grossSalary = calculateGrossSalary(
    $basicSalary,
    $allowance
);

$bonus = calculateBonus($basicSalary);

$serviceBenefit = calculateServiceBenefit(
    $basicSalary,
    $yearsOfService
);

$employmentAllowance = calculateEmploymentAllowance(
    $basicSalary,
    $employmentType
);

$totalBenefits = calculateTotalBenefits(
    $bonus,
    $serviceBenefit,
    $employmentAllowance
);


// Check the deduction limit.
$maximumDeduction = $grossSalary + $totalBenefits;

if ($deduction > $maximumDeduction) {
    echo "Deduction cannot exceed gross salary plus total benefits.";
    exit;
}


// Calculate net salary and annual salary.
$netSalary = calculateNetSalary(
    $grossSalary,
    $totalBenefits,
    $deduction
);

$salaryStatus = checkSalaryStatus($netSalary);

$annualSalary = calculateAnnualSalary($netSalary);


// Get the uploaded document information.
if (!isset($_FILES["employee_document"])) {
    echo "Please select an employee document.";
    exit;
}

$documentName = $_FILES["employee_document"]["name"];
$documentSize = $_FILES["employee_document"]["size"];
$documentType = $_FILES["employee_document"]["type"];
$temporaryLocation = $_FILES["employee_document"]["tmp_name"];

// Check that a document was selected.
if (empty($documentName)) {
    echo "An employee document is required.";
    exit;
}

// Reject files larger than 2 MB.
if ($documentSize > 2 * 1024 * 1024) {
    echo "The document cannot be larger than 2 MB.";
    exit;
}

// Check whether a file with the same name already exists.
$destination = "uploads/" . $documentName;

if (file_exists($destination)) {
    echo "A document with this name already exists.";
    exit;
}

// Move the uploaded document to the uploads folder.
if (move_uploaded_file($temporaryLocation, $destination)) {
    $uploadStatus = "Upload successful";
} else {
    echo "The document could not be uploaded.";
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Registration Results</title>
    <style>
        body {
            font-family: Arial;
            background-color: #eeeeee;
            padding: 20px;
        }

        .container {
            background-color: white;
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eaf1f8;
        }
    </style>
</head>
<body>




<div class="container">

    <h1>Employee Registration Results</h1>

    <h2>Employee Information</h2>

    <table>
        <tr>
            <th>Employee Name</th>
            <td><?php echo $employeeName; ?></td>
        </tr>
        <tr>
            <th>Employee ID</th>
            <td><?php echo $employeeId; ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?php echo $gender; ?></td>
        </tr>
        <tr>
            <th>Department</th>
            <td><?php echo $department; ?></td>
        </tr>
        <tr>
            <th>Employment Type</th>
            <td><?php echo $employmentType; ?></td>
        </tr>
        <tr>
            <th>Years of Service</th>
            <td><?php echo $yearsOfService; ?></td>
        </tr>
    </table>


    <h2>Salary Results</h2>

    <table>
        <tr>
            <th>Basic Salary</th>
            <td><?php echo $basicSalary; ?></td>
        </tr>
        <tr>
            <th>Allowance</th>
            <td><?php echo $allowance; ?></td>
        </tr>
        <tr>
            <th>Gross Salary</th>
            <td><?php echo $grossSalary; ?></td>
        </tr>
        <tr>
            <th>Bonus</th>
            <td><?php echo $bonus; ?></td>
        </tr>
        <tr>
            <th>Service Benefit</th>
            <td><?php echo $serviceBenefit; ?></td>
        </tr>
        <tr>
            <th>Employment Allowance</th>
            <td><?php echo $employmentAllowance; ?></td>
        </tr>
        <tr>
            <th>Total Benefits</th>
            <td><?php echo $totalBenefits; ?></td>
        </tr>
        <tr>
            <th>Deduction</th>
            <td><?php echo $deduction; ?></td>
        </tr>
        <tr>
            <th>Net Salary</th>
            <td><?php echo $netSalary; ?></td>
        </tr>
        <tr>
            <th>Salary Status</th>
            <td><?php echo $salaryStatus; ?></td>
        </tr>
        <tr>
            <th>Annual Salary</th>
            <td><?php echo $annualSalary; ?></td>
        </tr>
    </table>


    <h2>Employee Document</h2>

    <table>
        <tr>
            <th>Document Name</th>
            <td><?php echo $documentName; ?></td>
        </tr>
        <tr>
            <th>Document Type</th>
            <td><?php echo $documentType; ?></td>
        </tr>
        <tr>
            <th>Document Size</th>
            <td><?php echo $documentSize / 1024; ?> KB</td>
        </tr>
        <tr>
            <th>Temporary Location</th>
            <td><?php echo $temporaryLocation; ?></td>
        </tr>
        <tr>
            <th>Upload Status</th>
            <td><?php echo $uploadStatus; ?></td>
        </tr>
    </table>

    <a href="index.html">Back to Registration Form</a>

</div>

</body>
</html>
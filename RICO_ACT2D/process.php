<?php

echo"========================================================================================= <br> ";
echo"EMPLOYEE PAYROLL SYSTEM <br>";
echo"========================================================================================= <br> ";

$name = $_POST["name"];
$rate = $_POST["rate"];
$hoursework = $_POST["hoursework"];
$overtimehours = $_POST["overtimehours"];

$overtimerate = number_format ($rate * 1.5, 2);

    echo "Employee Name: $name <br>";
    echo "Hourly Rate: P".number_format($rate, 2). "<br>";
    echo "Overtime Rate: P$overtimerate <br>";
    echo "Hourse Worked: $hoursework <br>";
    echo "Overtime Hourse: $overtimehours <br>";

echo"========================================================================================= <br> ";
    echo"PAYROLL SUMARRY <br>"; 
echo"========================================================================================= <br> ";

$basicsalary = $rate * $hoursework;
$overtimepay = $overtimerate * $overtimehours;

    echo "Basic Salary: P".number_format($basicsalary, 2). "<br>"; 
    echo "Overtime Pay: P".number_format($overtimepay, 2). "<br>";

echo"----------------------------------------------------------------------------------------
--------------------------------------------------------------- <br> ";

$grosspay = $basicsalary + $overtimepay;

    echo "Gross Pay: P".number_format($grosspay, 2)."<br> <br>";

$tax = $grosspay * 0.03;
$sss = $grosspay * 0.02;
$philhealth = 150;
$pagibig = 850;

    echo "Tax (3%): P".number_format($tax, 2). "<br>";
    echo "sss (2%): P".number_format($sss, 2). "<br>";
    echo "PhilHealth: P150.00 <br>" ;
    echo "Pag-IBIG: P850.00 <br>" ;

echo"-------------------------------------------------------------------------------------
------------------------------------------------------------------ <br> ";

$totaldeduction = $tax + $sss + $philhealth + $pagibig;

    echo "Total Deduction: P".number_format($totaldeduction, 2). "<br>";

echo"========================================================================================= <br> ";

$netpay = $grosspay - $totaldeduction;

    echo "Net Pay: P".number_format($netpay, 2). "<br>";

echo "========================================================================================= <br> ";


?>
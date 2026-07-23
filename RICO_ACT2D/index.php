<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity 1</title>
</head>
<body>
<form action="process.php" method="post">

    <h1 ><u>EMPLOYEE PAYROLL SYSTEM</u></h1>

    <label >Employee Name: </label><br>
    <input type="text" name="name" id=""><br>

    <label >Hourly Rate:</label><br>
    <select name="rate" id="">
        <option >500</option>
        <option >650</option>
        <option >800</option>
    </select><br>

    <label >hours worked:</label><br>
    <input type="text" name="hoursework"><br>
    
    <label>overtime Hours:</label><br>
    <input type="text" name="overtimehours" id=""><br>

    <input type="submit" value="Compute Payroll" >


</form>

    
</body>
</html>
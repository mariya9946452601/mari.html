
<html>
<head>
<title>Electricity Bill</title>
<style>
body {
    background: lightblue;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: white;
    padding: 25px;
    width: 350px;
    border-radius: 10px;
}
input, select, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    box-sizing: border-box;
}
button {
    background: lightblue;
    border: none;
    color: white;
}
.result {
    background: lightblue;
    padding: 15px;
    margin-top: 15px;
}
</style>
</head>
<body>
<div class="container">
<h2>Electricity Bill Calculator</h2>
<form method="post">
<label>Consumer Name:</label>
<input type="text" name="name" required>
<label>Units Consumed:</label>
<input type="number" name="units" min="0" required>
<label>Connection Type:</label>
<select name="phase">
<option value="single">Single Phase</option>
<option value="three">Three Phase</option>
</select>
<button type="submit" name="submit">Calculate Bill</button>
</form>
<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $units = $_POST['units'];
    $phase = $_POST['phase'];
    // Calculate energy charge
    if($units <= 50)
        $bill = $units * 3.35;
    else if($units <= 100)
        $bill = (50 * 3.35) + (($units-50) * 4.25);
    else if($units <= 150)
        $bill = (50 * 3.35) + (50 * 4.25) + (($units-100) * 5.35);
    else if($units <= 200)
        $bill = (50 * 3.35) + (50 * 4.25) + (50 * 5.35) + (($units-150) * 7.20);
    else if($units <= 250)
        $bill = (50 * 3.35) + (50 * 4.25) + (50 * 5.35) + (50 * 7.20) + (($units-200) * 8.50);
    else if($units <= 300)
        $bill = $units * 6.75;
    else if($units <= 350)
        $bill = $units * 7.60;
    else if($units <= 400)
        $bill = $units * 7.95;
    else if($units <= 500)
        $bill = $units * 8.25;
    else
        $bill = $units * 9.20;
    // Fixed charge
    if($phase == "single")
        $fixed = 50;
    else
        $fixed = 130;
    // Total bill
    $total = $bill + $fixed;
         "<div class='result'>";
    echo "<h3>Bill Details</h3>";
    echo "Consumer Name: $name <br>";
    echo "Units Consumed: $units <br>";
    echo "Connection: $phase <br>";
    echo "Energy Charge: ₹" . number_format($bill,2) . "<br>";
    echo "Fixed Charge: ₹$fixed <hr>";
    echo "<b>Total Bill: ₹" . number_format($total,2) . "</b>";
    echo "</div>";
}
?>
</div>
</body>
</html>


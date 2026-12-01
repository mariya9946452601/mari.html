<?php
if (isset($_POST['register'])) {
    $n = $_POST['name'];
    $e = $_POST['email'];
    $p = $_POST['pass'];
    $cp = $_POST['cpass'];
    $ph = $_POST['phone'];
 if (empty($n) || empty($e) || empty($p) || empty($cp) || empty($ph))
echo "<script>alert('All fields are required');</script>";
elseif (!filter_var($e, FILTER_VALIDATE_EMAIL))
echo "<script>alert('Enter valid email');</script>";
elseif (strlen($p) <= 6)
echo "<script>alert('Password must have more than 6 characters');</script>";
 elseif ($p != $cp)
echo "<script>alert('Passwords do not match');</script>";
elseif (!preg_match("/^[0-9]{10}$/", $ph))
echo "<script>alert('Enter valid phone number');</script>";
else
echo "<script>alert('Registration Successful!');</script>";
}
?>
<html>
<head><title>Registration Form</title>
<style>
body {
background: purple;
text-align: center;
font-family: Arial;
}
form {
background: white;
width: 300px;
margin: 50px auto;
padding: 20px;
border-radius: 10px;
}
h2 { color: purple; }
input {
padding: 8px;
margin: 8px;
border: 1px solid gray;
border-radius: 5px;
}
.warning {
color: red;
font-size: 12px;
}
input[type="submit"] {
background: purple;
color: white;
cursor: pointer;
}
</style>
</head>
<body>
<form method="POST" onsubmit="return validate()">
<h2>Registration Form</h2>
<input type="text" id="name" name="name" placeholder="Name"
onblur="checkName()"><br>
<span class="warning" id="nameWarning"></span><br>
<input type="text" id="email" name="email" placeholder="Email"
onblur="checkEmail()"><br>
<span class="warning" id="emailWarning"></span><br>
<input type="password" id="pass" name="pass" placeholder="Password"
onblur="checkPass()"><br>
<span class="warning" id="passWarning"></span><br>
<input type="password" id="cpass" name="cpass" placeholder="Confirm Password"
onblur="checkCpass()"><br>
<span class="warning" id="cpassWarning"></span><br>
<input type="text" id="phone" name="phone" placeholder="Phone Number"
onblur="checkPhone()"><br>
<span class="warning" id="phoneWarning"></span><br>
<input type="submit" name="register" value="Register"></form>
<script>
function checkName() {
    var n = document.getElementById("name").value;
    document.getElementById("nameWarning").innerHTML =
    n.trim() == "" ? "Name is required" : "";
}
function checkEmail() {
    var e = document.getElementById("email").value;
    document.getElementById("emailWarning").innerHTML =
    !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(e)
    ? "Enter valid email address" : "";
}
function checkPass() {
    var p = document.getElementById("pass").value;
    document.getElementById("passWarning").innerHTML =
    p.length <= 6 ? "Password must have more than 6 characters" : "";
}
function checkCpass() {
    var p = document.getElementById("pass").value;
    var cp = document.getElementById("cpass").value;
    document.getElementById("cpassWarning").innerHTML =
    cp == "" ? "Confirm password is required" :
    p != cp ? "Passwords do not match" : "";
}
function checkPhone() {
    var ph = document.getElementById("phone").value;
    document.getElementById("phoneWarning").innerHTML =
    !/^\d{10}$/.test(ph) ? "Enter valid 10 digit phone number" : "";
}
function validate() {
checkName();
checkEmail();
checkPass();
checkCpass();
checkPhone();
    return document.querySelectorAll(".warning:not(:empty)").length == 0;
}
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Output 1</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    padding:30px;
}

h1{
    text-align:center;
    color:#333;
}

fieldset{
    border:1px solid #ccc;
    border-radius:8px;
    padding:20px;
    margin:auto;
    width:500px;
    background:white;
}

legend{
    font-weight:bold;
    padding:5px 10px;
}

table{
    width:100%;
}

td{
    padding:8px;
}

input, textarea, select{
    width:100%;
    padding:8px;
    border:1px solid #ccc;
    border-radius:5px;
}

input[type="submit"]{
    background:#007BFF;
    color:white;
    border:none;
    cursor:pointer;
}

input[type="submit"]:hover{
    background:#0056b3;
}

input[type="reset"]{
    background:#dc3545;
    color:white;
    border:none;
    cursor:pointer;
}

input[type="reset"]:hover{
    background:#a71d2a;
}

.button-group{
    display:flex;
    gap:10px;
}

</style>

</head>

<body>

<h1>PHP Output No. 1</h1>

<!-- GET FORM -->

<fieldset>
<legend>This form uses GET request</legend>

<form action="redirect.php" method="GET">

<table>

<tr>
<td>First Name</td>
<td>
<input type="text" name="fname" placeholder="Enter First Name" required>
</td>
</tr>

<tr>
<td>Middle Name</td>
<td>
<input type="text" name="mname" placeholder="Enter Middle Name" required>
</td>
</tr>

<tr>
<td>Last Name</td>
<td>
<input type="text" name="lname" placeholder="Enter Last Name" required>
</td>
</tr>

<tr>
<td>Age</td>
<td>
<input type="number" name="age" min="1" max="120" required>
</td>
</tr>

<tr>
<td>Gender</td>
<td>
<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Other">Other</option>
</select>
</td>
</tr>

<tr>
<td>Email</td>
<td>
<input type="email" name="email" placeholder="example@email.com" required>
</td>
</tr>

<tr>
<td>Address</td>
<td>
<textarea name="address" rows="3" required></textarea>
</td>
</tr>

<tr>
<td>Contact Number</td>
<td>
<input type="tel" name="contact" pattern="[0-9]{11}" placeholder="09XXXXXXXXX" required>
</td>
</tr>

<tr>
<td></td>
<td class="button-group">
<input type="submit" value="Submit Data">
<input type="reset" value="Cancel">
</td>
</tr>

</table>

</form>
</fieldset>

<!-- POST FORM -->

<fieldset style="margin-top:20px;">
<legend>This form uses POST request</legend>

<form action="redirect.php" method="POST">

<table>

<tr>
<td>First Name</td>
<td>
<input type="text" name="fname" placeholder="Enter First Name" required>
</td>
</tr>

<tr>
<td>Middle Name</td>
<td>
<input type="text" name="mname" placeholder="Enter Middle Name" required>
</td>
</tr>

<tr>
<td>Last Name</td>
<td>
<input type="text" name="lname" placeholder="Enter Last Name" required>
</td>
</tr>

<tr>
<td>Age</td>
<td>
<input type="number" name="age" min="1" max="120" required>
</td>
</tr>

<tr>
<td>Gender</td>
<td>
<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Other">Other</option>
</select>
</td>
</tr>

<tr>
<td>Email</td>
<td>
<input type="email" name="email" placeholder="example@email.com" required>
</td>
</tr>

<tr>
<td>Address</td>
<td>
<textarea name="address" rows="3" required></textarea>
</td>
</tr>

<tr>
<td>Contact Number</td>
<td>
<input type="tel" name="contact" pattern="[0-9]{11}" placeholder="09XXXXXXXXX" required>
</td>
</tr>

<tr>
<td></td>
<td class="button-group">
<input type="submit" value="Submit Data">
<input type="reset" value="Cancel">
</td>
</tr>

</table>

</form>
</fieldset>

</body>
</html>
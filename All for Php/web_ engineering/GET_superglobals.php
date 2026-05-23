<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="recieve_data_from_GET.php" method="GET">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name"><br><br>
        <label for="mail">Email:</label>
        <input type="email" id="mail" name="mail">
        <input type="submit">
    </form>

    <br><hr><br>
    <form action="recieve_data_from_GET.php" method="GET">
        <p>enter your name:</p>
        <label for="fname">first name:</label>
        <input type="text" id="fname" name="fname">
        <label for="mname">middle name:</label>
        <input type="text" id="mname" name="mname">
        <label for="lname">Last name:</label>
        <input type="text" id="lname" name="lname">
        <br>
        <label for="dob">Enter your Date of Birth:</label>
        <input type="date" id="dob" name="dob">
        <br>
        <label for="age">Age:</label>
        <input type="Number" id="age" name="age"> 
        <br>
        <input type="submit" value="click here to complete registration">
    </form>
</body>
</html>
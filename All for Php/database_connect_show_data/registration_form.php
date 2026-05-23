<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form</title>
</head>
<body>
    <form action="submit.php" method="GET">
    <p>
        <label for="name"><b>Name:</b></label>
        <input type="text" id="name" name="name">
    </p>

    <p> 
        <label for="gender"><b>Gender:</b></label><br>
        <input type="radio" name="gender" value="male">male
        <br>
        <input type="radio" name="gender" value="female">female
    </p>

    <p> 
        <label for="crs1"><b> Course1</b> </label>
        <input type="text" name="crs1">
        <br>
        <label for="crs2"><b> Course 2</b> </label>
        <input type="text" name="crs2">
    
        <br>
        <label for="crs3"><b> Course 3</b> </label>
        <input type="text" name="crs3">
    </p>
    <input type="submit" value="submit">
</form>
</body>
</html>
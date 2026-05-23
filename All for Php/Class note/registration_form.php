<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="submit.php" method="get">
<!-- <form> -->
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" ><br>
        
        <label for="gender">Gender:</label><br>
        male<input type="radio" name="gender" value="male"><br>
        female<input type="radio" name="gender" value="female"><br>
        <label for="crs1">Course 1</label>
        <input type="text" name="crs1" placeholder="Enter marks"><br>
        <label for="crs2">Course 2</label>
        <input type="text" name="crs2" placeholder="Enter marks"><br>
        <label for="crs3">Course 3</label>
        <input type="text" name="crs3" placeholder="Enter marks">
        <br>
        <br>
        <input type="submit" value="submit">
    </form>
</body>
</html>
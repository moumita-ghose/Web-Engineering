<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Teacher details</h1>
    <form action="submit.php" method="post">
        <p> 
            <label>Name:</label>
            <input type="text" name="name"> 
        </p>
        <p>
            <label >Designation: </label> 
            <select name="designation" id="designation" required>
                <option value="lecturer">Lecturer</option>
                <option value="assistant professor">Assistant Professor</option>
                <option value="associate professor">Associate Professor</option>
                <option value="professor">Professor</option>
            </select>
        </p>
        
       

        <p>
            <label>salary:</label>
            <input type="number" name="salary" >
        </p>
        <p>
            <label>Role:</label><br>
            <input type="checkbox" name="role[]" value="instructor">Instructor
            <br>
            <input type="checkbox" name="role[]" value="head">Head
            <br>
            <input type="checkbox" name="role[]" value="advisor">advisor
            <br>
            <input type="checkbox" name="role[]" value="student">student
        </p>
        
        <br>
        <br>
        <input  type="submit" id="submit" value="submit">
    </form>
</body>
</html>
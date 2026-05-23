<?php
include "dbconnect.php";
?>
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
            <select name="designation_id" id="designation_id" required>
               <option value="">Select</option>
                <?php
                    $res=$conn->query("SELECT *FROM add_designation");
                    while($row=$res->fetch_assoc()){
                        echo"<option value='{$row['id']}'> {$row['designation_name']} </option>";
                    }
                ?>
            </select>
        </p>
       <a href="new_designation.php">add new designation</a>
        <p>
            <label>salary:</label>
            <input type="number" name="salary" >
        </p>
        <p>
            <br>
            <label>Role:</label><br>
            <?php
                $res=$conn->query("select *from roles");
                while($row=$res->fetch_assoc()){
                    echo"<input type='checkbox' name='role[]' value='{$row['id']}'> {$row['role_name']}<br>";
                }
            ?>
        </p>
        <a href="new_role.php">Add new role</a>
        <br>
        <br>
        <input  type="submit" id="submit" value="submit">
    </form>
</body>
</html>
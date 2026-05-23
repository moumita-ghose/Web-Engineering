<?php
    
    $id=$_GET['editid'];
    include "dbconnect.php";
    $sql="select *from teachers where id=$id";
    $result= $conn->query($sql);
    $data=$result->fetch_assoc();
    // $gen=$data['gender'];
    $des=$data['designation'];
    $role = explode(",", $data['role']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher form</title>
</head>
<body>
        <h1 class="">Update data</h1>

    <form action="update_action.php" method="post">
        <input type="hidden" id="id" name="id" value="<?php echo$data['id'];?>"><br>

<!-- <form> -->
    <p>        
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo$data['name'];?>" ><br>
    </p>
    <p>    
        <label>Designation</label>
        <select  name="designation" required>
            <option value="lecturer" <?php if($des=="lecturer") echo"selected"; ?>  >Lecturer</option>
            <option value="associate professor" <?php if($des=="associate professor")echo"selected"; ?> >Associate Professor</option>
            <option value="assistant professor" <?php if($des=="assistant professor")echo"selected"; ?>>Assistant Professor</option>
            <option value="professor" <?php if($des=="professor") echo"selected"; ?>>Professor</option>
        </select>
    </p>
    <p>
        <label for="salary">Salary</label>
        <input type="text" name="salary"value="<?php echo$data['salary'];?>">
    </p>

    <p>
        <label>Role:</label><br>
        <input type="checkbox" id="ins" name="role[]" value="instructor" 
            <?php if(in_array("instructor",$role)==true)echo"checked";?> 
        >Instructor<br>

        <input type="checkbox" id="head" name="role[]" value="head"
            <?php if(in_array("head",$role)==true)echo"checked"?>
        >Head<br>        
        <input type="checkbox" id="student" name="role[]" value="student"
            <?php if(in_array("student",$role)==true)echo"checked"; ?>
        >Student<br>
        <input type="checkbox" id="advisor" name="role[]" value="advisor"
            <?php if(in_array("advisor",$role)==true) echo"checked"; ?>
        >Advisor<br>

    </p>
        <input type="submit" value="submit">
    </form>
</body>
</html>
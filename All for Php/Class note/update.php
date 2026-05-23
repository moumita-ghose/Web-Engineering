<?php
    
    $id=$_GET['editid'];
    include "dbconnect.php";
    $sql="select *from result where id=$id";
    $result= $conn->query($sql);
    $data=$result->fetch_assoc();
    $gen=$data['gender'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
    <h1 class="">Update data</h1>
    <form action="update_action.php" method="POST">
<!-- <form> -->
        <input type="hidden" id="id" name="id" value="<?php echo$data['id'];?>"><br>
        
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo$data['name'];?>"><br>
        
        <label for="gender">Gender:</label><br>
        male<input type="radio" name="gender" value="male" <?php if($gen=="male") echo"checked"; ?> ><br>
        female<input type="radio" name="gender" value="female" <?php if($gen=="female") echo"checked"; ?> ><br>
        <label for="crs1">Course 1</label>
        <input type="text" name="crs1"  value="<?php echo$data['mark1'];?>"><br>
        <label for="crs2">Course 2</label>
        <input type="text" name="crs2" value="<?php echo$data['mark2'];?>"><br>
        <label for="crs3">Course 3</label>
        <input type="text" name="crs3" value="<?php echo$data['mark3'];?>">
        <br>
        <br>
        <input type="submit" value="submit">
    </form>
</body>
</html>
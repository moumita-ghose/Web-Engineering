<?php
    include "db_connect.php";
    $id=$_GET['editid'];
    $query="SELECT *from users where id='$id'";
    $data=$conn->query($query);
    $result=$data->fetch_assoc();
    $username=$result['username'];
    $gender=$result['gender'];
    $color=$result['color'];
    $skill=explode(",",$result['skill']);
    $image=$result['image'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

<form action="insert_database.php" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required value="<?php echo $username; ?>"> </td>
            </tr>
    
        </table>
        <p>Gender : </p>
        <input type="radio" name="gender" value="male" <?php if($gender=="male") echo"checked";?>>Male
        <input type="radio" name="gender" value="female" <?php if($gender=="female") echo"checked";?>>Female
        <input type="radio" name="gender" value="other" <?php if($gender=="other") echo"checked";?>>Others 
        <br>

        <p>Skills : </p>
        <input type="checkbox" name="skill[]" value="php" <?php if(in_array("php",$skill)==true) echo"checked";?>>PHP<br>
        <input type="checkbox" name="skill[]" value="html" <?php if(in_array("html",$skill)==true)echo "checked"; ?>>HTML<br>
        <input type="checkbox" name="skill[]" value="css" <?php if(in_array("css",$skill)==true) echo"checked";?>>CSS<br>
        <input type="checkbox" name="skill[]" value="javascript" <?php if(in_array("javascript",$skill)==true)echo"checked";?>>Javascript<br>
        <p>
            Favourite color:
            <select name="color" required>
                <option value="red" <?php if($color=="red") echo"selected";?>>Red</option>
                <option value="green" <?php if($color=="green")echo "selected"; ?>>Green</option>
                <option value="blue" <?php if($color=="blue")echo"selected";?>>Blue</option>
                <option value="pink"<?php if($color=="pink")echo"selected";?>>Pink</option>
            </select>
        </p> 
        <p>
           image : <input type="file" name="image">
        </p>
        <input type="submit" name="submit" value="submit">
        <input type="reset" value="clear"> 
    </form>
</body>
</html>
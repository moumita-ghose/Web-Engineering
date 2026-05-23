<!-- databse er column varchar dite hobe. enum deoya jabe na -->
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
                <td><input type="text" name="username" required> </td>
            </tr>
    
        </table>
        <p>Gender : </p>
        <input type="radio" name="gender" value="male">Male
        <input type="radio" name="gender" value="female">Female
        <input type="radio" name="gender" value="other">Others 
        <br>

        <p>Skills : </p>
        <input type="checkbox" name="skill[]" value="php">PHP<br>
        <input type="checkbox" name="skill[]" value="html">HTML<br>
        <input type="checkbox" name="skill[]" value="css">CSS<br>
        <input type="checkbox" name="skill[]" value="javascript">Javascript<br>
        <p>
            Favourite color:
            <select name="color" required>
                <option value="red">Red</option>
                <option value="green">Green</option>
                <option value="blue">Blue</option>
                <option value="pink">Pink</option>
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

<?php
    if (isset($_POST['submit'])){
        echo "Welcome , ".$_POST['username']."<br>";
        echo "You Gender is : ".$_POST['gender']."<br>";
        $skills=$_POST['skill'];
        foreach($skills as $lang=>$value){
            echo $value." , ";
        }
        $color=$_POST['color'];
        echo"<br>Your favourite colo is : ".$color."<br>";
    }
?>
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        td,th{
            border:1px solid black;
            border-collapse:collapse;
            padding:5px;
        }
        </style>
</head>
<body>
    //<?php 
    //    $name=$_POST['username'];
    //    $gender=$_POST['gender'];
    //    $skill=$_POST['skill'];
    //    $color=$_POST['color'];
    //?>
    <table >
        <tr>
            <th>Name</th>
            <th>Gender</th>
            <th>skills</th>
            <th>Fvourite color</th>
        </tr>
        <tr>
            <td>
               // <?php echo$name; ?>
            </td>
            <td> //<?php echo $gender; ?></td>
            <td><?php
                foreach($skill as $res=>$val){
                    echo $val." , ";
                }
            ?> </td>
            <td><?php echo $color; ?> </td>
        </tr>
    </table>
</body>
</html> -->
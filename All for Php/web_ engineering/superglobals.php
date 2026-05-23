<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuPer</title>
</head>
<body>
    <?php
       echo $_SERVER["DOCUMENT_ROOT"];
       echo"<br>";
       echo $_SERVER['PHP_SELF'];
       echo"<br>";
       echo $_SERVER['SERVER_NAME']."<BR>". $_SERVER['SERVER_PORT'];
       echo"<br>".$_SERVER['REQUEST_METHOD']."<BR>".$_SERVER['REQUEST_URI']."<BR>".$_SERVER['HTTP_USER_AGENT']."<BR>";
       echo $_SERVER['DOCUMENT_ROOT']."<BR>".$_SERVER['SCRIPT_FILENAME']."<BR>";
       ECHO $_SERVER['PHP_SELF']."<BR>";

    ?>
    <br><hr> <br>
    <p>this is form using post method</p>
    <form method="get" action="<?php $_SERVER['PHP_SELF'];?>" >
        <label for="fname">Name:</label>
        <input type="text" name="fname">
        <input type="submit">
    </form>

    <?php
        echo"<br>checking if the name if found or not by php"."<br>";
        if($_SERVER['REQUEST_METHOD']=='get'){
            $name=htmlspecialchars($_REQUEST['fname']);
            if(empty($name)==true){
                echo"The name is empty<br>";
            }else{
                echo"user name is:". $name."<br>";
            }
        }
    ?>
</body>
</html>
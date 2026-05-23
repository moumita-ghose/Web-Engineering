<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        function myMessage()
        {
            echo("Hello world!\n");
        }
        function recursion($cnt,$limit)
        {
            if($limit<$cnt){
                return 0;
            }
            if($cnt==$limit){
                return 0;
            }
            echo"this is".$cnt."<br>";
            $cnt++;
            recursion($cnt,$limit);

        }

    ?>
    <p>this is a paragraph in html 
        <?php
        echo"<br> and this is inside php  ";
        myMessage();
        echo "<br>"; 
        recursion(1,5);
        echo"<br>";
        $cars = array("Volvo","BMW","Toyota");
        foreach($cars as $x){
            echo $x." <br>"." ";
        }

        $persons=array(
                        array("Name"=>"Moumita Ghose" ,"birth_year"=>2003,"hometown"=>"Rajbari"),
                        array("Name"=>"Alice","birth_year"=>1997,"hometown"=>"London"),
                        array("Name"=>"Bob","birth_year"=>1999,"hometown"=>"CANADA")
                       );
        foreach($persons as $p){
            foreach($p as $val){
                echo $val.", ";
            }
            echo"<br>";
        }

        echo"<br><br>This is new array: ";
        $cat=array(
                    array("Name"=>"Luci","breed"=>"X","age"=>2),
                    array("Name"=>"tela","breed"=>"B","age"=>1),
                    array("Name"=>"Lucifer","breed"=>"X","age"=>2),
                    array("Name"=>"jenefa","breed"=>"Z","age"=>5),
                    array("Name"=>"luca","breed"=>"Y","age"=>3)
                
                  );
                  foreach($cat as $c){
                    foreach($c as $i){
                        echo $i." , ";
                    }
                    echo"<br>";
                  }
        ?>
    </p>
</body>
</html>
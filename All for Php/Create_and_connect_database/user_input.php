<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  action="db_connect.php" method="GET">
        <label for="name">Enter your name:</label>
        <input type="text" id="name" name="name">
          <br> <br> 
        <label for="mail">Enter your mail:</label>
        <input type="email" id="mail" name="mail">
        <br><br>
        <label for="dob">Enter your dob:</label>
        <input type="date" id="dob" name="dob">
       
        <br><br><p>Enter your favourite animals:</p>
        <input type="checkbox" id="cat" name="animals[]" value="Cat">
        <label for="cat">I love cats</label>
        <br>

        <input type="checkbox" id="dog" name="animals[]" value="Dog">
        <label for="dog">I love dogs</label>
        <br>

        <input type="checkbox" id="cow" name="animals[]" value="Cow">
        <label for="cow">I love cows</label>
        <br>

        <input type="checkbox" id="horse" name="animals[]" value="Horse">
        <label for="horse">I love horses</label>
        <br><br>

   
    <br><hr><br><p>Enter your course details:</p>
   
        <p>
            <label for="ctitle">Course name:</label>
            <input type="text" id="ctitle" name="ctitle">
        </p>
        <p>
        <label for="ccode">Course code: </label>
        <input type="text" id="ccode" name="ccode">
        </p>
        <p>
            <label for="credit">Enter credit:</label>
            <select id="credit" name="credit">
                <option value="3.00">3.00</option>
                <option value="0.75">0.75</option>
                <option value="1.50">1.50</option>
                <option value="2.50">2.50</option>
            </select>
        </p>
        
        <p>
        <label for="level">Level</label>
        <select id="level" name="level">
            <option value="ung">Undergraduate</option>
            <option value="postgrad">Post Graduate</option>
            <option value="phd">PhD</option>
        </select>
    </p>

    <hr><br>
    <p>for multiple values:</p>
    <p>
     <label for="gender"> Gender:</label><br>
        <input type="radio" id="female" name="gender" value="female" >
        <label for="female">female</label><br>
        <input type="radio" id="male" name="gender" value="male">
        <label for="male">male</label>
        <br>
        <input type="radio" id="others" name="gender" value="others">
        <label for="others">others</label>
    </p>
    
    <p><h2>
       <label for="animals[]"> favourite animals(checkbox):</label></h2>
        <input type="checkbox" id="animals[]" name="animals[]" value="cat">
        <label for="animals[]">cat</lable><br>
        <input type="checkbox" id="animals[]" name="animals[]" value="dog">
        <label for="animals[]">Dog</label>
        <br>
        <input type="checkbox" id="animals[]" name="animals[]" values="horse">
        <label for="animals[]">horse</label>
        <br>

        <input type="checkbox" id="animals[]" name="animals[]" values="cow">
        <label for="animals[]">cow</label>
        <br>

        <input type="checkbox" id="animals[]"  name="animals[]" value="parrot">
        <label for="animals[]">Parrot</label>
    </p>
    <p>
        <h2>enter country(single dropdown)</h2>
        <select name="country">
            <option value="usa">USA</option>
            <option value="uk">UK</option>
            <option value="japan">japan</option>
            <option value="bangladesh">bangladesh</label>
        </select>
    </p>

    <p> 
        <h3>skills(multiple dropdown):</h3>
        <select name="skills[]" multiple>
             <option value="html">HTML</option>
             <option value="css">CSS</option>
             <option value="php">PhP</option>
             <option value="js">js</option>
                <option value="react">react</option>
                <option value="nodejs">nodejs</option>
        </select>
    </p>
     <input type="submit" value="submit">
    </form>
   
</body>
</html>
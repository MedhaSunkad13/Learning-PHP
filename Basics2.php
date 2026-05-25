<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditional Statements</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .container{
        background-color: purple;
        color: white;
        max-width: 30%;
        max-height: 80%;
        text-align: center;
        border: 1px, solid, black;
        margin: auto;
        padding: 20px;
    }
</style>
<body>
    <div class="container">
        <h2>Let's learn about PHP.</h2>
        <p>Your eligibility criteria is here:</p>
        <?php
            $age = 22;
            if($age > 18) {
                echo "You are eligible to vote";
            }
            else{
                echo "You are not eligible to vote";
            }

            //Arrays in PHP
            echo "<br>";
            $languages = array("Python", "Java", "PHP", "C", "C++");
            echo $languages[1];
            echo "<br>";
            $len = count($languages);
            echo "Length of an array: ", $len;

            // Loops in PHP
            echo "<br>";
            $a = 1;
            while($a <= 10) {
                echo $a;
                echo "<br>";
                // echo " ";
                $a++;
            }

            //Iterating on the arrays
            echo "<br>";
            $i = 0;
            while($i < $len) {
                echo $languages[$i];
                echo " ";
                $i++;
            }

            //Do-while loop
            echo "<br>";
            $a = 50;
            do{
                echo "The value of a is ", $a;
                echo " ";
                $a++;
            } while($a <= 10);

            //For loop
            echo "<br>";
            echo "<br>";
            echo "Using For Loop: ";
            echo "<br>";
            for($i = 0; $i < $len; $i++) {
                echo $languages[$i], " ";
            }

            foreach ($languages as $value) {
                echo "<br> The value using for-each loop is ";
                echo $value;
            }

            echo "<br>";
            function print5() {
                echo "FIVE";
            }
            print5();

            function printNumber($number) {
                echo "<br> Your Number is ", $number;
            }

            printNumber(21);
            printNumber(42);
        ?>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Getting Started: PHP</title>
</head>
<body>
    <div class="container">
        <p>This is my first PHP website!</p>

        <?php
            define("PI", 3.142);

            echo "Hello World and this is printed using PHP.";
            
            // Single Line comment

               echo "<br>";
                $variable1 = 36;
                $variable2 = 12;

                $sum = $variable1 + $variable2;

                // Arithmetic Operators
                echo "The value of ", $variable1, " and ", $variable2, " is ";
                echo $sum;
                echo "<br>";

                echo "The difference of ", $variable1, " and ", $variable2, " is ";
                echo $variable1 - $variable2;
                echo "<br>";

                echo "The product of ", $variable1, " and ", $variable2, " is ";
                echo $variable1 * $variable2;
                echo "<br>";

                echo "The division of ", $variable1, " and ", $variable2, " is ";
                echo $variable1 / $variable2;
                echo "<br>";

                // Assignment Operators
                $newVar = $variable1;
                $newVar += 1;
                echo "The value of new variable is ", $newVar;
                echo "<br>";

                // Comparison Operators
                echo "Comparison Operators";
                echo "<br>";
                echo "The value of 1 == 4 ";
                echo var_dump(1==4);
                echo "<br>";
                echo "The value of 1 <= 4 ";
                echo var_dump(1<=4);
                echo "<br>";
                echo "The value of 1 >= 4 ";
                echo var_dump(1 > 4);
                echo "<br>";
                echo "The value of 4 == 4 ";
                echo var_dump(4==4);
                echo "<br>";
                echo "The value of 1 < 4 ";
                echo var_dump(1 < 4);
                echo "<br>";
                echo "The value of 1 > 4 ";
                echo var_dump(1 > 4);
                echo "<br>";
                echo "The value of 1 != 4 ";
                echo var_dump(1 != 4);

                // Increment/Decrement Operators
                echo "<br>";
                echo $variable1++; //Post Increment
                echo "<br>";
                echo ++$variable1; //Pre Increment
                echo "<br>";
                echo $variable1--; //Post Decrement
                echo "<br>";
                echo --$variable1; //Pre Decrement

                // Logical Operators
                // and(&&)
                   echo "<br>";
                  $myVar = (true && true);
                  echo $myVar;
                  var_dump($myVar);
                // or(||)
                    echo "<br>";
                    $myVar = (true || false);
                    echo $myVar;
                    echo var_dump($myVar);
                // xor (^)
                    echo "<br>";
                    $myVar = (true xor true);
                    echo $myVar;
                    echo var_dump($myVar);
                //not (!)
                    echo "<br>";
                    $myVar = (!(false));
                    echo $myVar;
                    echo var_dump($myVar);

                //Data types in PHP
                // 1. String
                // 2. Integer
                // 3. Float
                // 4. Boolean
                // 5. Array
                // 6. Object

                //String
                echo "<br>";
                echo "Data Types:";
                echo "<br>";
                $str = "This is a string";
                echo var_dump($str);
                echo "<br>";
                $integer = 13;
                echo var_dump($integer);
                echo "<br>";
                $decimal_var = 3.142;
                echo var_dump($decimal_var);
                echo "<br>";
                $bool_var = false;
                echo var_dump($bool_var);

                echo "<br>";
                echo PI;
        ?>
    </div>
</body>
</html>
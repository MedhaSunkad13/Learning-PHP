<?php
    $str = "Hello World!";
    echo $str;
    echo "<br>";
    $len = strlen($str);
    echo "The length of " .$str. " is ".$len;
    //.(Dot is used for concatenation)
    echo "<br>";
    echo "The number of words in the string is ".str_word_count($str)."<br>";
    echo "This is a reversed String:".strrev($str)."<br>";
    echo "The search for Wor in the String is ".strpos($str, "Wor")."<br>";
    echo "The replaced string ".$str. " will be ".str_replace("World", "India", $str)."<br>";
?>
<?php

//Set connection variables
$insert = false;
$server = "localhost";
$username = "root";
$password = "";
$dbname = "trip";

//Create database connection
$con = mysqli_connect($server, $username, $password, $dbname);

//Check for connection success
if(!$con) {
    die("Connection to the database failed due to " . mysqli_connect_error());
}

if(isset($_POST['Name'])) {

    //Collect POST variables
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Gender = $_POST['Gender'];
    $Phone = $_POST['Phone'];
    $Description = $_POST['Description'];

    $sql = "INSERT INTO `trip`
    (`Name`, `Email`, `Gender`, `Phone`, `Description`, `Date`) 
    VALUES
    ('$Name', '$Email', '$Gender', '$Phone', '$Description', current_timestamp())";

    if($con->query($sql) == true) {
        // echo "Successfully inserted!";
        $$insert = true;
    }
    else{
        echo "ERROR: $sql <br> $con->error";
    }

    $con->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <!-- <img src="bg_img.jpg" alt="KLS VDIT" class="bg"/> -->

        <h2>Welcome to VDIT Kerala Trip Form</h2>

        <p>
            Enter your details and submit this form to confirm your participation in the trip
        </p>

        <?php
        if($insert == true) {
            echo "<p class='grateful'>Thank you for fillig the form and we hope you will enjoy the trip!</p>";
        }
        ?>

        <form action="index.php" method="POST">

            <div class="form-group">
                <label for="name">Name:</label>

                <input type="text"
                       name="Name"
                       id="name"
                       placeholder="Enter your name"
                       autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>

                <input type="email"
                       name="Email"
                       id="email"
                       placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label>Gender:</label>

                <div class="gender-group">

                    <label>
                        <input type="radio" name="Gender" value="Male">
                        Male
                         <input type="radio" name="Gender" value="Female">
                        Female
                    </label>

                </div>
            </div>

            <div class="form-group">
                <label for="phone">Phone No.:</label>

                <input type="number"
                       name="Phone"
                       id="phone"
                       placeholder="Enter your phone number">
            </div>

            <div class="form-group">
                <label for="desc">Description:</label>

                <textarea name="Description"
                          id="desc"
                          cols="30"
                          rows="10"
                          placeholder="Enter any other information you want"></textarea>
            </div>

            <button class="btn" type="submit">Submit</button>

            <button class="btn" type="reset">Reset</button>

        </form>

    </div>
    <script src="app.js"></script>

</body>

</html>
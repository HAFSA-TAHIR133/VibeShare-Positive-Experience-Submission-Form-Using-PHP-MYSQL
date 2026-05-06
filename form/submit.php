<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "good_vibes_form";

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $scale       = isset($_POST['scale']) ? $_POST['scale'] : 0;
    $place       = $_POST['place'];
    $time_of_day = isset($_POST['time_of_day']) ? $_POST['time_of_day'] : '';

    $emotions = isset($_POST['emotions']) ? implode(", ", $_POST['emotions']) : "";
    $experience = $_POST['experience'];

    $sql = "INSERT INTO form 
    (name, email, scale, place, time_of_day, emotions, experience, created_at)
    VALUES 
    ('$name', '$email', '$scale', '$place', '$time_of_day', '$emotions', '$experience', NOW())";

    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "<script>
            alert('Thank you for sharing your experience!');
            window.location.href = 'forum.php';
        </script>";
    } else {
        echo "SQL Error: " . mysqli_error($con);
    }


}


?>


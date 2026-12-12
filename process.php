
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);

} else {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2 style="color:green;">Registration Successful!</h2>

    <h3 style="text-align:center;">
        You have registered successfully! 
    </h3>

    <hr>

    <h3>Submitted Details</h3>

    <p><b>Name:</b> <?php echo $name; ?></p>

    <p><b>Email:</b> <?php echo $email; ?></p>

    <p><b>Phone:</b> <?php echo $phone; ?></p>

    <p><b>Gender:</b> <?php echo $gender; ?></p>

    <p><b>Course:</b> <?php echo $course; ?></p>

    <button onclick="window.location.href='index.php'">
        Back to Registration
    </button>

</div>

</body>
</html>
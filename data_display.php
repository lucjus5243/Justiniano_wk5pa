
<?php
// Resume the existing session.
session_start();

// Retrieve the name stored in the cookie.
$name = $_COOKIE["name"] ?? "";

// Retrieve the birthdate stored in the session.
$birthdate = $_SESSION["birthdate"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lucas Justiniano Wk 5 Performance Assessment</title>
</head>
<body>

    <!-- Display the name retrieved from the cookie. -->
    <h2>The Name in the Cookie is:
        <?php echo htmlspecialchars($name); ?>
    </h2>

    <!-- Display the birthdate retrieved from the session. -->
    <h2>The Birthdate in the Session is:
        <?php echo htmlspecialchars($birthdate); ?>
    </h2>

    <br>

    <!-- Return to the data entry page. -->
    <a href="data_entry.php">Back to Data Entry Page</a>

</body>
</html>


<?php
// Start the session to store and retrieve the birthdate.
session_start();

// Process the information when the form is submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $birthdate = trim($_POST["birthdate"] ?? "");

    // Store the name in a cookie for 30 days.
    setcookie("name", $name, time() + (86400 * 30));

    // Store the birthdate in the session.
    $_SESSION["birthdate"] = $birthdate;

    // Reload the page so the saved cookie can be retrieved.
    header("Location: data_entry.php");
    exit();
}

// Retrieve previously stored information.
$name = $_COOKIE["name"] ?? "";
$birthdate = $_SESSION["birthdate"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lucas Justiniano Wk 5 Performance Assessment</title>
</head>
<body>

    <h2>Store your name in a cookie and birthdate in the Session</h2>

    <!-- Form for collecting the user's information. -->
    <form method="post" action="data_entry.php">

        <p>
            <label for="name"><strong>Name:</strong></label>
            <input type="text" id="name" name="name"
                   value="<?php echo htmlspecialchars($name); ?>"
                   required>
        </p>

        <p>
            <label for="birthdate"><strong>Date of Birth:</strong></label>
            <input type="text" id="birthdate" name="birthdate"
                   value="<?php echo htmlspecialchars($birthdate); ?>"
                   placeholder="YYYY-MM-DD" required>
        </p>

        <input type="submit" value="Submit">

    </form>

    <br>

    <!-- Navigate to the second page. -->
    <a href="data_display.php">Show Data Display Page</a>

</body>
</html>

<?php
// variables
$fullName = $userEmail = "";
$nameError = $emailError = $passError = $confirmError = "";
$successMessage = $fileError = "";

$dataFile = "users.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // NAME
    if (trim($_POST["name"]) === "") {
        $nameError = "Name cannot be empty";
    } else {
        $fullName = htmlspecialchars(trim($_POST["name"]));
    }

    // EMAIL
    if (trim($_POST["email"]) === "") {
        $emailError = "Email is required";
    } else {
        $userEmail = htmlspecialchars(trim($_POST["email"]));
        if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Email format is not valid";
        }
    }

    // PASSWORD
    if ($_POST["password"] === "") {
        $passError = "Password is required";
    } else {
        if (strlen($_POST["password"]) < 6) {
            $passError = "Password must be at least 6 characters";
        }
    }

    // CONFIRM PASSWORD
    if ($_POST["confirm_password"] === "") {
        $confirmError = "Please retype password";
    } else if ($_POST["password"] !== $_POST["confirm_password"]) {
        $confirmError = "Passwords do not match";
    }

    // IF NO ERRORS
    if ($nameError === "" && $emailError === "" && $passError === "" && $confirmError === "") {

        $usersList = [];

        // READ FILE
        if (file_exists($dataFile)) {
            $jsonText = file_get_contents($dataFile);

            if ($jsonText === false) {
                $fileError = "Could not read user file";
            } else {
                $usersList = json_decode($jsonText, true);
                if (!is_array($usersList)) {
                    $usersList = [];
                }
            }
        }

        // SAVE DATA
        if ($fileError === "") {
            $usersList[] = [
                "name" => $fullName,
                "email" => $userEmail,
                "password" => password_hash($_POST["password"], PASSWORD_DEFAULT)
            ];

            $encoded = json_encode($usersList, JSON_PRETTY_PRINT);

            if (file_put_contents($dataFile, $encoded) === false) {
                $fileError = "Failed to save user data";
            } else {
                $successMessage = "Registration completed successfully!";
                $fullName = $userEmail = "";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>User Registration</h2>

<?php if ($successMessage) echo "<p style='color:green'>$successMessage</p>"; ?>
<?php if ($fileError) echo "<p style='color:red'>$fileError</p>"; ?>

<form method="POST">

    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo $fullName; ?>">
    <span style="color:red"><?php echo $nameError; ?></span><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo $userEmail; ?>">
    <span style="color:red"><?php echo $emailError; ?></span><br><br>

    <label>Password</label><br>
    <input type="password" name="password">
    <span style="color:red"><?php echo $passError; ?></span><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password">
    <span style="color:red"><?php echo $confirmError; ?></span><br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Intern</title>
</head>

<body>
    <form method="post">
        <input type="text" name="firstName"><br>
        <input type="text" name="lastName"><br>
        <input type="text" name="subject"><br>
        <input type="submit" name="add" value="Add">
    </form>

    <?php
    if (isset($_POST["add"])) {
        $firstName = htmlspecialchars($_POST["firstName"]);
        $lastName = htmlspecialchars($_POST["lastName"]);
        $subject = htmlspecialchars($_POST["subject"]);

        if (!empty($firstName) && !empty($lastName) && !empty($subject)) {
            require_once("db.php");
            $query = "INSERT INTO stagiaires(firstname, lastName, subject) VALUES(?, ?, ?);";
            $result = $pdo->prepare($query);
            $result->execute([$firstName, $lastName, $subject]);
            echo "Data added successfully!";
            header("Location: index.php");
        }
        echo "All fields are required!";
    }
    ?>
</body>

</html>
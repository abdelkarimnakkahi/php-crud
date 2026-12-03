<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Intern</title>
</head>

<body>
    <form method="post">
        <input type="text" name="fname">
        <hr>
        <input type="text" name="lname">
        <hr>
        <input type="text" name="subject">
        <hr>
        <input type="submit" value="Save" name="save">
    </form>
    <?php
    // require_once("db.php") ;
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!empty($_POST["fname"]) && !empty($_POST["lname"]) && !empty($_POST["subject"])) {
            $value = $_GET['id'] ?? null;
            $validInt = filter_var($value, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1]
            ]);
            if ($validInt) {
                $id = $_GET["id"];
                $fname = $_POST["fname"];
                $lname = $_POST["lname"];
                $subject = $_POST["subject"];
                require_once("db.php");
                $query = "SELECT * FROM stagiaires WHERE id=?;";
                $prep = $pdo->prepare($query);
                $res = $prep->execute([$id]);
                $student = $prep->fetch(PDO::FETCH_ASSOC);
                if ($student) {
                    $query = "UPDATE stagiaires SET firstName=? , lastName=?, subject=? WHERE id=?;";
                    $prep = $pdo->prepare($query);
                    $prep->execute([$fname, $lname, $subject, $id]);
                    header("Location: index.php");
                    exit();
                } else echo "This intern not exist";
            } else echo "Invalid id";
        } else echo "All fields are required";
    }

    ?>
</body>

</html>
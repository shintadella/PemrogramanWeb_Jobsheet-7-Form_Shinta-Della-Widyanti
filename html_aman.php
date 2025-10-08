<!DOCTYPE html>
<html>
<head>
    <title>HTML Aman</title>
</head>
<body>
    <h2>HTML Injection Aman</h2>

    <form method="post" action="">
        <label for="input">Nama:</label><br>
        <input type="text" name="input" id="input" required><br><br>

        <label for="email">Email:</label><br>
        <input type="text" name="email" id="email" required><br><br>

        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

        $email = $_POST['email'];
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<h3>Data Berhasil Diproses!</h3>";
            echo "Nama: " . $input . "<br>";
            echo "Email: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        } else {
            echo "<h3>Format email tidak valid!</h3>";
        }
    }
    ?>
</body>
</html>

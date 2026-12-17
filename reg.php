<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Регистрация</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Petrona:ital,wght@0,100..900;1,100..900&family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <?php require 'header.html'; ?>
    <header>
        <div class="input0range">
        <h1>Регистрация</h1>
        </div>
    </header>
    <?php
    $host = 'localhost';
    $db = 'web1_iziv';
    $user = 'root'; 
    $pass = '';

    $mysqli = new mysqli($host, $user, $pass, $db);

            if ($mysqli->connect_error) {
                die("Ошибка подключения: " . $mysqli->connect_error);
            }

            if (isset($_POST['LOGIN']) && isset($_POST['PASSWORD'])) {
                $p = $_POST['PASSWORD'];
                $l = $_POST['LOGIN'];
                
                $sql = "INSERT INTO auth (LOGIN, PASSWORD) VALUES ('$l', '$p')";
                $mysqli->query($sql);
            }
            $result = $mysqli->query("SELECT * FROM auth");
                if ($result) {
                ?>
                <div class="messages">
                    <table>
                        <?php
                        while ($tablerows = $result->fetch_row()) {
                            echo "<tr><td class='row'>$tablerows[1]</td><td>$tablerows[2]</td></tr>";
                        }
                        $result->close();
                        ?>
                    </table>
                </div>  
                <?php
            }
    $mysqli->close();
            ?>
    <?php require 'footer.html'; ?>
</body>
</html>

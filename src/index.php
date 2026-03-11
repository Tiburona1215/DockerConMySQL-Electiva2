<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Un hola mundo con docker y php</title>

    <style>
        body {
            background-color: #0a0a0a;
            color: #00ff88;
            font-family: 'Press Start 2P', cursive;

            display: flex;
            justify-content: center;
            align-items: center;

            height: 100vh;
            margin: 0;
            text-align: center;
        }

        .container {
            max-width: 700px;
        }


        h1 {
            font-size: 28px;

            text-shadow:
                0 0 5px #00ff88,
                0 0 10px #00ff88,
                0 0 20px #00ff88,
                0 0 40px #00ff88;

            margin-bottom: 30px;
        }

        p {
            font-size: 12px;

            text-shadow:
                0 0 5px #00ff88,
                0 0 10px #00ff88;

            line-height: 1.6;
        }

        @keyframes flicker {

            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.92;
            }

            100% {
                opacity: 1;
            }

        }

        h1,
        p {
            animation: flicker 2s infinite;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
        $host = "db";
        $user = "root";
        $password = "root";
        $database = "testdb";

        $conn = new mysqli($host, $user, $password, $database);

        if ($conn->connect_error) {
            die("Error de conecxion: " . $conn->connect_error);
        }

        echo "<h1>Hola mundo con Docker otra vez pipol !!!</h1>";

        $result = $conn->query("SELECT NOW() as fecha");

        $row = $result->fetch_assoc();

        echo "<p>connectado a MySQL correctamente</p>";
        echo "<p>Fecha del servidor MysQL:" . $row["fecha"] . "</p>";

        $conn->close();

        ?>
    </div>
</body>

</html>
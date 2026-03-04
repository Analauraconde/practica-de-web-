<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hora restante</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .caja {
            background: #1f2a40;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            text-align: center;
            width: 320px;
            color: white;
        }

        h2 {
            margin-bottom: 20px;
            font-weight: 700;
            color: #00c6ff;
        }

        input {
            width: 90%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 10px;
            border: none;
            outline: none;
            background: #2e3b55;
            color: white;
            font-size: 14px;
        }

        input:focus {
            box-shadow: 0 0 8px #00c6ff;
        }

        button {
            margin-top: 20px;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            color: white;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 198, 255, 0.4);
        }

        h3 {
            margin-top: 25px;
            font-weight: 500;
            color: #00ffcc;
        }
    </style>
</head>

<body>

<div class="caja">
    <h2>Calcular la hora</h2>

    <form method="post">
        Hora:<br>
        <input type="number" name="hora" required><br><br>

        Minutos:<br>
        <input type="number" name="minuto" required><br>

        <button type="submit">Calcular</button>
    </form>

<?php
if ($_POST) {
    $total = (11 * 60) - (($_POST["hora"] * 60) + $_POST["minuto"]);
    if ($total < 0) $total += 720;

    echo "La hora exacta es: "
        . intdiv($total, 60) . ":"
        . ($total % 60);
}
?>
</div>

</body>
</html>
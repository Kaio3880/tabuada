<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http -equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TABUADA </title> 
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #11c26f;
            padding: 20px;
        }
        .box_form {
            background-color: #8bb628;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(16, 172, 211, 0.1);
            max-width: 400px;
            margin: auto;
        }
        h1 {
            text-align: center;
        }
        form div {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #e2e9f0;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font_family: Arial, sans-serif;
        }
        button:hover {
            background-color: #06e737;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            background-color: #b1ca23;
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Tabuada</h1>
   <div class="box_form">
    <form action="index.php">
        <div>
            <label for="num">Digite um número:</label>
            <input type="number" name="num" id="num">
        </div>
        <button type="submit">Gerar Tabuada</button>
    </form>
    <?php
    if (isset($_GET['num'])) {
        $number = $_GET['num'];
        echo "<h2>Tabuada do $number:</h2>";
        echo "<ul>";
        for ($i = 1; $i <= 10; $i++) {
            $result = $number * $i;
            echo "<li>$number x $i = $result</li>";
        }
        echo "</ul>";
    }

    ?>
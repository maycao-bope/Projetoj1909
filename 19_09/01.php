<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Madara Uchiha - Planejamento Numérico</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('guerra_ninja.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #e0e0e0;
      text-align: center;
    }

    header {
      background-color: rgba(0, 0, 0, 0.8);
      padding: 20px;
      border-bottom: 2px solid #6a0dad;
    }

    h1 {
      font-size: 2em;
      color: #ff0000;
      text-shadow: 0 0 10px #6a0dad;
    }

    form {
      margin: 30px auto;
      background-color: rgba(0, 0, 0, 0.6);
      padding: 20px;
      width: 300px;
      border-radius: 10px;
      box-shadow: 0 0 20px #6a0dad;
    }

    input[type="number"] {
      width: 80%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
    }

    input[type="submit"] {
      background-color: #6a0dad;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .resultado {
      margin-top: 20px;
      background-color: rgba(255, 0, 0, 0.2);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ff0000;
    }

    .susanoo {
      font-weight: bold;
      color: #6a0dad;
      text-shadow: 0 0 5px #ff0000;
    }
  </style>
</head>
<body>
  <header>
    <h1>Madara Uchiha: Controle os Números como o Susanoo</h1>
  </header>

  <form method="post">
    <label for="num1">Digite o primeiro número:</label><br>
    <input type="number" name="num1" required><br>
    <label for="num2">Digite o segundo número:</label><br>
    <input type="number" name="num2" required><br>
    <input type="submit" value="Mostrar Números">
  </form>

  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $num1 = intval($_POST["num1"]);
      $num2 = intval($_POST["num2"]);

      if ($num1 >= $num2) {
        echo "<div class='resultado'><p class='susanoo'>Erro: O primeiro número deve ser menor que o segundo!</p></div>";
      } else {
        echo "<div class='resultado'>";
        echo "<h2 class='susanoo'>Usando FOR:</h2><p>";
        for ($i = $num1 + 1; $i < $num2; $i++) {
          echo "$i ";
        }
        echo "</p>";

        echo "<h2 class='susanoo'>Usando WHILE:</h2><p>";
        $i = $num1 + 1;
        while ($i < $num2) {
          echo "$i ";
          $i++;
        }
        echo "</p></div>";
      }
    }
  ?>
</body>
</html>
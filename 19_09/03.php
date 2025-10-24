<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Intervalo Sombrio - FNAF 4</title>
  <style>
    body {
      margin: 0;
      font-family: 'Courier New', Courier, monospace;
      background: url('fnaf4_bg.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #ff0000;
      text-align: center;
    }

    header {
      background-color: rgba(0, 0, 0, 0.9);
      padding: 20px;
      border-bottom: 3px solid #ff0000;
      box-shadow: 0 0 20px #ff0000;
    }

    h1 {
      font-size: 2.5em;
      color: #ff0000;
      text-shadow: 2px 2px #000000;
    }

    form {
      margin: 30px auto;
      background-color: rgba(0, 0, 0, 0.8);
      padding: 20px;
      width: 300px;
      border-radius: 10px;
      box-shadow: 0 0 15px #ff0000;
    }

    input[type="number"] {
      width: 80%;
      padding: 10px;
      margin: 10px 0;
      border: 2px solid #ff0000;
      border-radius: 5px;
      background-color: #111;
      color: #fff;
    }

    input[type="submit"] {
      background-color: #ff0000;
      color: #000;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .resultado {
      margin: 20px auto;
      width: 80%;
      background-color: rgba(0, 0, 0, 0.7);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ff0000;
      text-align: left;
    }

    .linha {
      padding: 5px;
      border-bottom: 1px dashed #ff0000;
      font-size: 1.2em;
    }

    .alerta {
      color: #ffff00;
      font-weight: bold;
      text-shadow: 0 0 5px #ff0000;
    }
  </style>
</head>
<body>
  <header>
    <h1>FNAF 4: Intervalo Sombrio</h1>
  </header>

  <form method="post">
    <label for="inicio">Valor Inicial:</label><br>
    <input type="number" name="inicio" required><br>
    <label for="fim">Valor Final:</label><br>
    <input type="number" name="fim" required><br>
    <input type="submit" value="Verificar Intervalo">
  </form>

  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $inicio = intval($_POST["inicio"]);
      $fim = intval($_POST["fim"]);

      echo "<div class='resultado'>";
      if ($inicio <= $fim) {
        echo "<p class='alerta'>⚠️ O valor inicial deve ser MAIOR que o final para ativar o modo sombrio.</p>";
      } else {
        echo "<h2>Valores entre $inicio e $fim:</h2>";
        $i = $inicio;
        while ($i >= $fim) {
          echo "<div class='linha'>👁️ $i</div>";
          $i--;
        }
      }
      echo "</div>";
    }
  ?>
</body>
</html>
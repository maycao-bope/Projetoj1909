<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Metal Slug - Contador de Missão</title>
  <style>
    body {
      margin: 0;
      font-family: 'Courier New', Courier, monospace;
      background: url('metal_slug_bg.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #f0f0f0;
      text-align: center;
    }

    header {
      background-color: #222;
      padding: 20px;
      border-bottom: 4px solid #ffcc00;
    }

    h1 {
      font-size: 2.5em;
      color: #ffcc00;
      text-shadow: 2px 2px #000;
    }

    form {
      margin: 30px auto;
      background-color: rgba(0, 0, 0, 0.7);
      padding: 20px;
      width: 300px;
      border-radius: 10px;
      box-shadow: 0 0 15px #ffcc00;
    }

    input[type="number"] {
      width: 80%;
      padding: 10px;
      margin: 10px 0;
      border: 2px solid #ffcc00;
      border-radius: 5px;
      background-color: #333;
      color: #fff;
    }

    input[type="submit"] {
      background-color: #ffcc00;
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
      background-color: rgba(0, 0, 0, 0.6);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ffcc00;
      text-align: left;
    }

    .linha {
      padding: 5px;
      border-bottom: 1px dashed #ffcc00;
    }

    .linha span {
      color: #00ffcc;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <header>
    <h1>Metal Slug: Contador de Missão</h1>
  </header>

  <form method="post">
    <label for="valor">Digite um número:</label><br>
    <input type="number" name="valor" required><br>
    <input type="submit" value="Iniciar Missão">
  </form>

  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $valor = intval($_POST["valor"]);
      echo "<div class='resultado'>";
      echo "<h2>Missão: Imprimir 50 números após $valor</h2>";
      for ($i = 1; $i <= 50; $i++) {
        $num = $valor + $i;
        $dataHora = date("d/m/Y H:i:s");
        echo "<div class='linha'>Número: <span>$num</span> — Data/Hora: <span>$dataHora</span></div>";
      }
      echo "</div>";
    }
  ?>
</body>
</html>                 
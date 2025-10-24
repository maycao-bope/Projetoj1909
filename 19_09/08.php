<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Tabuada Glitch</title>
  <style>
    body {
      background: black;
      color: #0ff;
      font-family: 'Courier New', Courier, monospace;
      padding: 20px;
    }

    h1, h2 {
      text-shadow: 0 0 5px #f0f, 0 0 10px #0ff;
    }

    .glitch {
      font-size: 1.5em;
      color: #f0f;
      text-shadow: 1px 0 red, -1px 0 blue;
      animation: glitch 1s infinite;
    }

    @keyframes glitch {
      0% { text-shadow: 2px 0 red, -2px 0 blue; }
      50% { text-shadow: -2px 0 red, 2px 0 blue; }
      100% { text-shadow: 2px 0 red, -2px 0 blue; }
    }

    .section {
      margin-bottom: 40px;
      border-bottom: 1px dashed #0ff;
      padding-bottom: 20px;
    }

    input[type="number"] {
      background: #111;
      color: #0ff;
      border: 1px solid #0ff;
      padding: 5px;
    }

    input[type="submit"] {
      background: #0ff;
      color: black;
      border: none;
      padding: 5px 10px;
      cursor: pointer;
    }

    .result {
      font-size: 1.2em;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <h1 class="glitch">Tabuada Estilo Pibby Glitch 🧠</h1>

  <!-- i. Apenas os resultados da tabuada do 7 -->
  <div class="section">
    <h2>Resultados da Tabuada do 7</h2>
    <div class="result">
      <?php
        for ($i = 1; $i <= 10; $i++) {
          echo 7 * $i . "<br>";
        }
      ?>
    </div>
  </div>

  <!-- ii. Tabuada completa do 7 -->
  <div class="section">
    <h2>Tabuada Completa do 7</h2>
    <div class="result">
      <?php
        for ($i = 1; $i <= 10; $i++) {
          echo "7 x $i = " . (7 * $i) . "<br>";
        }
      ?>
    </div>
  </div>

  <!-- iii. Tabuada personalizada com estilo glitch -->
  <div class="section">
    <h2>Digite um número para ver sua tabuada</h2>
    <form method="post">
      <input type="number" name="numero" required>
      <input type="submit" value="Ver Tabuada">
    </form>

    <div class="result glitch">
      <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numero"])) {
          $num = intval($_POST["numero"]);
          for ($i = 1; $i <= 10; $i++) {
            echo "$num x $i = " . ($num * $i) . "<br>";
          }
        }
      ?>
    </div>
  </div>

</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Call of Duty Zombies - Ritual dos Números</title>
  <style>
    body {
      margin: 0;
      font-family: 'Garamond', serif;
      background: url('origins_zombies_bg.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #d4cfc7;
      text-align: center;
    }

    header {
      background-color: rgba(20, 20, 20, 0.95);
      padding: 20px;
      border-bottom: 4px solid #5c5c5c;
      box-shadow: 0 0 20px #2a2a2a;
    }

    h1 {
      font-size: 2.8em;
      color: #bfa76f;
      text-shadow: 2px 2px #000;
      font-family: 'Garamond', serif;
    }

    .container {
      margin: 30px auto;
      background-color: rgba(30, 30, 30, 0.85);
      padding: 20px;
      width: 500px;
      border-radius: 10px;
      box-shadow: 0 0 25px #3b3b3b;
    }

    .btn {
      background-color: #5c5c5c;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 10px;
      font-family: 'Garamond', serif;
    }

    .btn:hover {
      background-color: #7a7a7a;
    }

    .resultado {
      margin-top: 20px;
      background-color: rgba(60, 60, 60, 0.7);
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 0 10px #2a2a2a;
      font-size: 1.2em;
      color: #e0e0e0;
      font-family: 'Garamond', serif;
      text-align: left;
    }

    .linha {
      padding: 5px;
      border-bottom: 1px dashed #bfa76f;
    }

    .final {
      color: #ff4444;
      font-weight: bold;
      text-shadow: 0 0 5px #ff0000;
    }
  </style>
</head>
<body>
  <header>
    <h1>Origens: Ritual dos Números Elementais</h1>
  </header>

  <div class="container">
    <form method="post">
      <input type="submit" class="btn" value="Iniciar Ritual">
    </form>

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<div class='resultado'>";
        echo "<h2>🧟‍♂️ Números sorteados até invocar o 37:</h2>";
        do {
          $num = rand(0, 50);
          if ($num == 37) {
            echo "<div class='linha final'>⚔️ Número invocado: <strong>$num</strong> — Ritual encerrado!</div>";
            break;
          } else {
            echo "<div class='linha'>🔮 Número sorteado: $num</div>";
          }
        } while (true);
        echo "</div>";
      }
    ?>
  </div>
</body>
</html>
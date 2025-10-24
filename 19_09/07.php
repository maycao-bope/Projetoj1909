<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Manicômio Abandonado - Ritual da Loucura</title>
  <style>
    body {
      margin: 0;
      font-family: 'Creepster', 'Georgia', serif;
      background-color: #0a0a0a;
      color: #ff4444;
      text-align: center;
      overflow-x: hidden;
    }

    @import url('https://fonts.googleapis.com/css2?family=Creepster&display=swap');

    header {
      background-color: #1a1a1a;
      padding: 20px;
      border-bottom: 4px solid #ff0000;
      box-shadow: 0 0 20px #ff0000;
    }

    h1 {
      font-size: 3em;
      color: #ff0000;
      text-shadow: 2px 2px #000;
      font-family: 'Creepster', cursive;
    }

    .container {
      margin: 30px auto;
      background-color: #111;
      padding: 20px;
      width: 600px;
      border-radius: 10px;
      box-shadow: 0 0 25px #ff0000;
    }

    .linha {
      font-size: 1.4em;
      padding: 8px;
      border-bottom: 1px dashed #ff4444;
      color: #fff;
      text-shadow: 0 0 5px #ff0000;
      font-family: 'Creepster', cursive;
    }

    .btn {
      background-color: #ff0000;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1em;
      margin-top: 10px;
      box-shadow: 0 0 10px #ff0000;
      font-family: 'Creepster', cursive;
    }

    .btn:hover {
      background-color: #cc0000;
    }

    .ghost-emoji {
      font-size: 5em;
      margin: 20px 0;
      animation: floatGhost 3s infinite ease-in-out;
    }

    @keyframes floatGhost {
      0% { transform: translateY(0); opacity: 0.8; }
      50% { transform: translateY(-20px); opacity: 1; }
      100% { transform: translateY(0); opacity: 0.8; }
    }
  </style>
</head>
<body>
  <header>
    <h1>👻 Ritual da Loucura: Sombras do Manicômio</h1>
  </header>

  <div class="container">
    <form method="post">
      <input type="submit" class="btn" value="Iniciar Ritual">
    </form>

    <div class="ghost-emoji">👻</div>

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $soma = 0;
        echo "<div class='resultado'>";
        while ($soma <= 1000) {
          $num = rand(0, 100);
          $soma += $num;
          echo "<div class='linha'>🩸 Número sorteado: $num — Soma acumulada: $soma</div>";
        }
        echo "<div class='linha' style='color:#ffcc00;'>⚠️ Ritual encerrado: soma ultrapassou 1000!</div>";
        echo "</div>";
      }
    ?>
  </div>
</body>
</html>
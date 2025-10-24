<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Corrida Ilegal - Turbo Countdown</title>
  <style>
    body {
      margin: 0;
      font-family: 'Impact', 'Arial Black', sans-serif;
      background-color: #0a0a0a;
      color: #00ffff;
      text-align: center;
    }

    header {
      background: linear-gradient(to right, #000000, #1a1a1a);
      padding: 20px;
      border-bottom: 4px solid #ff0000;
      box-shadow: 0 0 20px #ff0000;
    }

    h1 {
      font-size: 3em;
      color: #ffcc00;
      text-shadow: 2px 2px #000;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    .container {
      margin: 30px auto;
      background: linear-gradient(to bottom, #111, #222);
      padding: 20px;
      width: 600px;
      border-radius: 10px;
      box-shadow: 0 0 25px #00ffff;
    }

    .linha {
      font-size: 1.5em;
      padding: 8px;
      border-bottom: 1px dashed #ff0000;
      color: #fff;
      text-shadow: 0 0 5px #00ffff;
      font-family: 'Impact', sans-serif;
    }

    .linha span {
      font-size: 1.8em;
      font-weight: bold;
      color: #ffcc00;
      text-shadow: 0 0 10px #ffcc00;
    }

    .emoji {
      margin-right: 10px;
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
      text-transform: uppercase;
      box-shadow: 0 0 10px #ff0000;
    }

    .btn:hover {
      background-color: #cc0000;
    }
  </style>
</head>
<body>
  <header>
    <h1>🏁 TURBO DESCIDA 500 ➡️ 10 🏎️</h1>
  </header>

  <div class="container">
    <form method="post">
      <input type="submit" class="btn" value="Iniciar Corrida">
    </form>

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<div class='resultado'>";
        for ($i = 500; $i >= 10; $i--) {
          echo "<div class='linha'><span class='emoji'>💨</span><span>$i</span> 🔥</div>";
        }
        echo "</div>";
      }
    ?>
  </div>
</body>
</html>
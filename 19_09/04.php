<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Resident Evil 7 - Soma dos Pares</title>
  <style>
    body {
      margin: 0;
      font-family: 'Georgia', serif;
      background: url('re7_bg.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #c0c0a0;
      text-align: center;
    }

    header {
      background-color: rgba(20, 20, 20, 0.9);
      padding: 20px;
      border-bottom: 3px solid #4a5a3f;
      box-shadow: 0 0 15px #2f3f2f;
    }

    h1 {
      font-size: 2.5em;
      color: #a0b080;
      text-shadow: 2px 2px #000;
      font-family: 'Georgia', serif;
    }

    .container {
      margin: 30px auto;
      background-color: rgba(30, 30, 30, 0.8);
      padding: 20px;
      width: 400px;
      border-radius: 10px;
      box-shadow: 0 0 20px #4a5a3f;
    }

    .resultado {
      margin-top: 20px;
      background-color: rgba(60, 60, 60, 0.7);
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 0 10px #3f4f3f;
      font-size: 1.2em;
      color: #d0d0b0;
    }

    .label {
      font-weight: bold;
      color: #b0c090;
      margin-bottom: 10px;
      display: block;
    }

    .btn {
      background-color: #4a5a3f;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 10px;
    }

    .btn:hover {
      background-color: #5f6f4f;
    }
  </style>
</head>
<body>
  <header>
    <h1>Resident Evil 7: Ritual dos Números Pares</h1>
  </header>

  <div class="container">
    <form method="post">
      <span class="label">Clique para calcular a soma dos pares de 10 a 500:</span>
      <input type="submit" class="btn" value="Executar Ritual">
    </form>

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $soma = 0;
        for ($i = 10; $i <= 500; $i++) {
          if ($i % 2 == 0) {
            $soma += $i;
          }
        }
        echo "<div class='resultado'>🧬 A soma dos números pares entre 10 e 500 é: <strong>$soma</strong></div>";
      }
    ?>
  </div>
</body>
</html>
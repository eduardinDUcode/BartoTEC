<?php
session_start();

if(isset($_SESSION['logado'])){
    $logado = $_SESSION['logado'];
}else{
    $logado = 0;
}

if($logado != 1){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GymHub | Área do Usuário</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      width: 100%;
      font-family: Arial, sans-serif;
    }

    
    body {
      background: url("imagens/fundoIMG.png") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    
    .container {
      background: rgba(255, 255, 255, 0.9);
      padding: 40px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      backdrop-filter: blur(4px);
    }

    h1 {
      color: #8600bc;
      margin-bottom: 20px;
    }

    .botao {
      background: #8600bc;
      color: #fff;
      border: none;
      padding: 13px 25px;
      margin: 20px 0;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .botao:hover {
      background: rgb(76, 1, 106);
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Usuário logado com sucesso!</h1>
    <p>Bem-vindo à sua área exclusiva da GymHub 💪</p>
    <form action="objUsuario.php" method="post">
      <a href="objUsuario.php"><button type="submit" class="botao">Cadastrar Objetivo</button></a>
    </form>
  </div>
</body>
</html>

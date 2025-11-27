<?php
session_start();

if(!isset($_SESSION['objetivo']) || !isset($_SESSION['nome'])){
    echo "<script>alert('Acesso negado! Faça o cadastro primeiro.')</script>";
    echo "<script>window.location.href = 'objUsuario.php';</script>";
    exit;
}

$nome = $_SESSION['nome'];
$objetivo = $_SESSION['objetivo'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GymHub | Dieta Personalizada</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .conteudo {
      padding: 40px 20px;
      background-color: #fff;
      margin: 20px 0;
      border-radius: 8px;
    }
    .conteudo h2 {
      color: #8600bc;
    }
    .conteudo ul {
      list-style: none;
      padding: 0;
    }
    .conteudo li {
      background: #f8f8f8;
      margin: 8px 0;
      padding: 10px;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="container">

    <div class="cabecalho">
      <a href="index.html">
        <img class="logo" src="imagens/logoFull.png" alt="Logo GymHub">
      </a>
      <nav class="menu">
        <a href="sobre.html" class="nav-btn">Sobre</a>
        <a href="treinos.php" class="nav-btn">Treinos</a>
        <a href="dietas.php" class="nav-btn">Dieta</a>
        <a href="contato.html" class="nav-btn">Contato</a>
        <a href="login.php" class="login-btn">
          <img class="loginIMG" src="imagens/loginIMG.png" alt="Login">
        </a>
      </nav>
    </div>

    <div class="conteudo">
     <h2>Olá, <?php echo htmlspecialchars($nome); ?>!</h2>
<p>Seu objetivo: <strong><?php echo htmlspecialchars($objetivo); ?></strong></p>
<p>Confira a dieta recomendada para você:</p>
<ul>
  <?php
  if($objetivo == "Perder Peso"){
      echo "<li>🍗 Proteínas magras (frango, peixe, ovos) — ajudam na saciedade e preservação muscular</li>";
      echo "<li>🥗 Legumes e vegetais à vontade — ricos em fibras e nutrientes com baixo teor calórico</li>";
      echo "<li>🚫 Evitar açúcares e ultraprocessados — reduzem picos de insulina e acúmulo de gordura</li>";
      echo "<li>🥛 Laticínios desnatados moderados — fontes de cálcio com menos gordura</li>";
      echo "<li>🕒 Refeições a cada 3 horas — para manter o metabolismo ativo e controlar a fome</li>";
      echo "<li>💧 Hidratação: pelo menos 2 litros de água por dia</li>";
      echo "<li>🧠 Dica extra: mantenha um diário alimentar para monitorar seus hábitos</li>";
  } elseif($objetivo == "Ganhar Peso"){
      echo "<li>🍗 Proteínas de qualidade (carne, frango, ovos) — essenciais para construção muscular</li>";
      echo "<li>🍚 Carboidratos complexos (arroz, batata, aveia) — fornecem energia sustentada</li>";
      echo "<li>🥜 Oleaginosas e frutas secas — calóricas e nutritivas, ótimas para lanches</li>";
      echo "<li>🥛 Suplementos se necessário (whey protein) — complementam a ingestão proteica</li>";
      echo "<li>🕒 Comer de 5 a 6 vezes ao dia — para garantir superávit calórico</li>";
      echo "<li>🍽️ Dica extra: adicione azeite, pasta de amendoim ou abacate para aumentar calorias saudáveis</li>";
      echo "<li>🛌 Sono de qualidade — fundamental para recuperação e crescimento muscular</li>";
  } else { 
      echo "<li>🥗 Dieta equilibrada com todos os grupos — proteínas, carboidratos, gorduras boas e fibras</li>";
      echo "<li>🍗 Proteínas magras + carboidratos complexos — para energia e manutenção muscular</li>";
      echo "<li>🍎 Frutas e vegetais variados — fontes de vitaminas, minerais e antioxidantes</li>";
      echo "<li>💧 Hidratação adequada diariamente — pelo menos 2 litros de água</li>";
      echo "<li>🕒 Refeições regulares — evite longos períodos de jejum</li>";
      echo "<li>🧘 Dica extra: mantenha uma rotina alimentar flexível e prazerosa para facilitar a adesão</li>";
  }
  ?>
</ul>

    </div>

    
    <div class="rodape">
      <h2>GymHub 2025 © | <a href="index.html" style="color:white; text-decoration:none;">Voltar ao Início</a></h2>
    </div>

  </div>
</body>
</html>

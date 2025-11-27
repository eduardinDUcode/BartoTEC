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
  <title>GymHub | Treinos Personalizados</title>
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
 <h2>Bem-vindo, <?php echo htmlspecialchars($nome); ?>!</h2>
<p>Seu objetivo: <strong><?php echo htmlspecialchars($objetivo); ?></strong></p>
<p>Confira abaixo o treino recomendado para você:</p>
<ul>
  <?php
  if($objetivo == "Perder Peso"){
      echo "<li>🔥 HIIT para queima de gordura — sessões intensas de 20 a 30 minutos, 3x por semana</li>";
      echo "<li>Cardio moderado 4x por semana — corrida, bicicleta ou elíptico por 45 minutos</li>";
      echo "<li>Treino funcional com peso corporal — foco em agilidade e resistência</li>";
      echo "<li>🍽️ Alimentação: dieta hipocalórica rica em proteínas e fibras, com baixo teor de açúcares e gorduras</li>";
      echo "<li>💧 Hidratação: pelo menos 2 litros de água por dia</li>";
      echo "<li>🧘 Dica extra: pratique meditação ou yoga para reduzir o estresse, que pode impactar o emagrecimento</li>";
  } elseif($objetivo == "Ganhar Peso"){
      echo "<li>🏋️ Musculação 5x por semana — priorize exercícios compostos como agachamento, supino e levantamento terra</li>";
      echo "<li>Séries de força e sobrecarga progressiva — aumente gradualmente os pesos e volume de treino</li>";
      echo "<li>Treino de core e alongamento leve — para estabilidade e prevenção de lesões</li>";
      echo "<li>🍽️ Alimentação: dieta hipercalórica com foco em proteínas, carboidratos complexos e gorduras boas</li>";
      echo "<li>🛌 Recuperação: durma pelo menos 7 a 8 horas por noite para otimizar o crescimento muscular</li>";
      echo "<li>📈 Dica extra: registre seus treinos e alimentação para acompanhar a evolução</li>";
  } else { 
      echo "<li>🏃 Corrida leve ou caminhada 3x por semana — ideal para manter a saúde cardiovascular</li>";
      echo "<li>Treino funcional equilibrado — combinação de força, resistência e coordenação</li>";
      echo "<li>Alongamento e mobilidade — 10 a 15 minutos após cada treino para prevenir lesões</li>";
      echo "<li>🍽️ Alimentação: dieta balanceada com variedade de nutrientes e controle de porções</li>";
      echo "<li>🧠 Bem-estar: mantenha uma rotina ativa e inclua momentos de lazer e descanso</li>";
      echo "<li>🩺 Dica extra: faça check-ups regulares para monitorar sua saúde geral</li>";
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

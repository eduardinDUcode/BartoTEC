<?php
session_start();
$con = mysqli_connect('localhost', 'root', '1234', 'Gymhub');
?>

<style>
    body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    height: 100vh;
    background: url('imagens/fundoIMG.png') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    }

    .login {
        width: 320px;
        margin: 80px auto;
        padding: 24px;
        background: #9b9494ff;
        border-radius: 20px;
        font-family: Arial, sans-serif;
    }
    .usuario,
    .senha {
        width: 100%;
        padding: 8px;
        margin: 8px 0 16px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .botao{
        width: 100%;
        padding: 10px;
        background: #8600bc;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }
    .botao:hover {
        background: rgb(76, 1, 106);
    }
    .login label {
        font-weight: bold;
    }
    .login h2,
    .redirecionamento a {
        color: #8600bc;
        text-decoration: none;
        font-weight: bold;
        text-align: center;
    }

    .redirecionamento a:hover {
        text-decoration: underline;
    }
    select {
    padding: 10px;
    width: 100%;
    border: 2px solid rgb(251, 244, 255);
    border-radius: 4px;
    background-color: rgb(255, 255, 255);
    color: rgb(0, 0, 0);
    font-size: 11px;
    font-family: Arial, sans-serif;
    text-align: center;
    margin: 8px 0 16px 0;
    }

    select:hover {
        background-color:rgb(211, 201, 212);
        cursor: pointer;
    }

</style>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GymHub | Objetivo do Usuário</title>
</head>
<body>
 
<div class="login">
<h2>Objetivo Usuario</h2>
    <form action="objUsuario.php" method='post'>
        <label  for="nome">Digite seu nome</label>
        <input class="usuario" type="text" name='nome' id="nome" required placeholder="digite seu nome"/>
        <label for="objetivo"> Selecione o objetivo desejado</label>        
        <select id="objetivo" name="objetivo">
          <option value="Perder Peso">Perder Peso</option>
          <option value="Manter Peso">Manter Peso</option>
          <option value="Ganhar Peso">Ganhar peso</option>
        </select>
        <label  for="peso">Digite seu peso (em Kg)</label>
        <input class="usuario" type="number" min="1" max="600" required placeholder="80kg" name='peso' id="peso" />
        <label  for="altura">Digite sua Altura (em centimetros)</label>
        <input class="usuario" type="number" min="0" max="300" required placeholder="180cm" name='altura' id="altura" />
        <label for="sexo"> Selecione seu gênero</label>        
        <select id="sexo" name="sexo">
          <option value="masculino">Masculino</option>
          <option value="feminino">Feminino</option>
        </select>
        <label  for="idade">Digite sua idade</label>
        <input class="usuario" type="number" min="1" max="100" required placeholder="25" name="idade" id="idade" />

        <input class="botao" type="submit" value="Enviar Informações"/>

        <p class="redirecionamento">Quer cancelar o formulario?<a href="index.html"> CLIQUE AQUI</a></p>
    </form>
</div>
</body>
</html>


<?php
if(!empty($_POST)){
    $nome = $_POST['nome'];
    $objetivo = $_POST['objetivo'];
    $peso = $_POST['peso'];
    $altura = $_POST['altura'];
    $sexo = $_POST['sexo'];
    $idade = $_POST['idade'];

    mysqli_query($con, "INSERT INTO usuario (nome_usuario, peso, altura, sexo, idade, objetivo) 
                    VALUES ('$nome', '$peso', '$altura', '$sexo', '$idade', '$objetivo')"); 

    $_SESSION['nome'] = $nome;
    $_SESSION['objetivo'] = $objetivo;

    echo "<script>alert('Cadastro realizado com sucesso!')</script>"; 
    echo "<script>window.location.href = 'treinos.php';</script>";  
}

?>
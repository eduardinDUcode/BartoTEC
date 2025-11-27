<?php
session_start();
$con = mysqli_connect('localhost', 'root', '1234', 'Gymhub');
?>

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


    .login {
        width: 320px;
        padding: 30px;
        background: rgba(166, 166, 166, 0.9);
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        text-align: center;
        backdrop-filter: blur(4px);
    }

    .login h2 {
        color: #222;
        margin-bottom: 20px;
        font-size: 24px;
    }

    .login label {
        display: block;
        text-align: left;
        font-weight: bold;
        margin-top: 10px;
        color: #222;
    }

    .usuario,
    .senha {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    .botao {
        width: 100%;
        padding: 12px;
        background: #8600bc;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background 0.3s ease;
    }

    .botao:hover {
        background: rgb(76, 1, 106);
    }


    .redirecionamento {
        margin-top: 15px;
        font-size: 14px;
        color: #222;
    }

    .redirecionamento a {
        color: #8600bc;
        text-decoration: none;
        font-weight: bold;
    }

    .redirecionamento a:hover {
        text-decoration: underline;
    }
</style>

<div class="login">
    <h2>Cadastro</h2>
    <form action="cadastro.php" method='post'>
        <label for="usuario">Usuário</label>
        <input class="usuario" type="text" required name='usuario' id="usuario" placeholder="usuario@gmail.com"/>

        <label for="senha">Senha</label>
        <input class="senha" type="password" required name='senha' id="senha" placeholder="Digite sua senha"/>

        <input class="botao" type="submit" value="Realizar Cadastro"/>

        <p class="redirecionamento">
            Já tem uma conta?
            <a href="login.php">CLIQUE AQUI</a>
        </p>
    </form>
</div>

<?php
if(!empty($_POST)){
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $verifica = mysqli_query($con, "SELECT * FROM cadastro WHERE email_usuario = '$usuario'");
    if(mysqli_num_rows($verifica) > 0){
        echo "<script>alert('Usuário já cadastrado!')</script>";
    } else {
        mysqli_query($con, "INSERT INTO cadastro (email_usuario, senha_usuario) VALUES ('$usuario', '$senha')");
        echo "<script>alert('Cadastro realizado com sucesso!')</script>";
        echo "<script>window.location.href = 'login.php';</script>";
    }
}
?>

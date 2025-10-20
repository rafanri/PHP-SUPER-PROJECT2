<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">

<style>

    body {
        background: #f8f8e0e5;
    }
    h2 {
    
      text-align: row;
      color: #7c009bff;
      margin-bottom: 15px;
    }

    input, textarea {
      width: 40%;
      margin: 10px 0;
      padding: 5px;
      border: 1px solid #000;
    }

    textarea {
      height: 30px;
      resize: none;
    }

    
</style>

<title>Página Inicial</title>
</head>
<body>
<h2>Login </h2>

<form method="POST" action="login2.php"> 
Usuário: <br> <input type="text" name="usuario" placeholder="Insira o seu usuário"><br> 
Senha: <br> <input type="password" name="senha"placeholder="Insira a sua senha"><br>
<select name="tema">
<option value="claro">Claro</option>
<option value="escuro">Escuro</option>
</select><br>
<input type="submit" value="Entrar">
</form>


</body>
</html>
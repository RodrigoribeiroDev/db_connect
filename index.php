<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conexão com banco</title>
</head>
<body>
    
    <div>
     <form action="conexao.php" method="POST">
        <h1>Formulário de login</h1>
        <label for="nome">Nome</label>
        <input type="text" placeholder='Digite seu nome' name="nome" required> <br> <br>
        <label for="email">E-mail</label>
        <input type="text" placeholder='Digite seu e-mail' name="email" required> <br> <br>
        <label for="password">Senha</label>
        <input type="paswword" placeholder="Digite sua senha" name="password" required> <br> <br>
        <input type="submit" value="Cadastrar">
     </form>
      
    </div>
</body>
</html>
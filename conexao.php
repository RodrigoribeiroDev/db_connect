<?php


// Variaveis de conexão
$servidor = 'localhost';
$user = 'root';
$password = '';
$db_name = 'meu_banco';

//conectando com o formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['password'];

//criptografando a senha do usuario
$senha_user = password_hash($senha, PASSWORD_DEFAULT);


//conectando com o banco
$conn = mysqli_connect($servidor, $user, $password, $db_name);

//verificando a conexão
if($conn){
    echo 'Conexão realizada!';
}else{
    echo 'Erro!';
};

//inserindo os valores do formulario no banco
//INSERT INTO insere os valores nas respectivas colunas da tabela
mysqli_query($conn, "INSERT INTO users (first_name, email, senha) VALUES ('$nome','$email', '$senha_user')");

//fecha o banco
mysqli_close($conn);
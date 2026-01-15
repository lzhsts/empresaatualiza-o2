<!-- Inicando o PHP -->
<?php
// Criando Variável


$server = "localhost"; //"aso estivesse hospedado na web ou em um servidor, eu informaria a URL.
$user = "luiz"; //Estou colocando ROOT porque este usuário pode ser mudado
$pass = '123456'; //Caso nosso banco tivesse senha colocaria mas como ñ tem.
$bd = "empresa"; //Se conectando com o Banco de Dados

// Usando uma função do PHP para se conectar com o Banco de Dados
// Passando parametros pa a função mysqli_connect()
//Usando o IF() estamos verificando se foi ou não conectado
$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){

die("falha de conexão: " . $conn->connect_error);




}

echo "conectado com sucesso";
?>
<!-- //Finalizando o PHP -->

<!-- 



-->
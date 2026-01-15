<!-- captura os dados do formulario
 função trim() remove espaço branco desnecessario
 // ?? é o operador "nullcoalescing", evita erro se o campo vier em branco

 -->

<!-- criando variavel no php -->
<?

include 'conexao.php';
include 'menu.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

$nome = trim($_post['nome'] ?? '');
$marca = trim($_post['marca'] ?? '');
$voltagem = trim($_post['$voltagem'] ?? '');
// <!-- substituindo a , por ponto ultilizando a função str_replace()-->
$preco = str_replace(',', '.', trim($_post['precp'] ?? ''));

// <!-- validação basica dos campos essenciais -->
// <!-- ultilizando o operador ou and -->
if (empty($nome) || empty($marca) || empty($voltagem)) {
    $mensagem = "<p> preencha todos os campos obrigatorios </p>";
} else {
    // <!-- prepara a QUERY SQL usando a palceholders (?) por segurança (Evita SQL injection) -->
    $stmt = $conn->prepare("
     
        INSERT INTO produtos (nome, marca, voltagem, preco)
        VALUES (?, ?, ?, ?)
     
     ");
    // <!-- sssd  -->
    $stmt->bind_param("sssd", $nome, $marca, $voltagem, $preco);

    if ($stmt->execute()) {
        $mensagem = "<p style='color: green'>produto cadastrado com sucesso!</p>";
    } else {
        $mensagem = "<p style='color: red'>erro ao cadastrar: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
}


?>
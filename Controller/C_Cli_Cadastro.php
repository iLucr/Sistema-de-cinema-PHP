<?php
require_once __DIR__ . '/../Model/M_Cliente.php';
session_start();

function voltarComAviso($mensagem, $destino)
{
    $mensagem = json_encode($mensagem, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    $destino  = json_encode($destino);
    echo "<script>alert($mensagem); location.href = $destino;</script>";
    exit;
}

$campos = ['firstname', 'lastname', 'nascimento', 'phone', 'estado', 'cidade', 'bairro',
           'log', 'lognome', 'cpf', 'login', 'senha', 'numero'];
$dados = [];
foreach ($campos as $campo) {
    $dados[$campo] = trim($_POST[$campo] ?? '');
    if ($dados[$campo] === '') {
        voltarComAviso('Preencha todos os campos.', '../View/Cadastrar.php');
    }
}

$cliente = new M_Cliente('', '', '', '', '', '', '', '', '', '', '', '', '', '', '');

if ($cliente->loginExiste($dados['login'])) {
    voltarComAviso('Este e-mail já está cadastrado.', '../View/Cadastrar.php');
}

// Foto de perfil (opcional): até 500 KB, só imagens de verdade
$imagem = 'usuariosemfoto.jpg';
if (!empty($_FILES['fileToUpload']['name'])) {
    $arquivo   = $_FILES['fileToUpload'];
    $permitidas = ['jpg', 'jpeg', 'png', 'gif'];
    $extensao  = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if ($arquivo['error'] !== UPLOAD_ERR_OK
        || $arquivo['size'] > 500000
        || !in_array($extensao, $permitidas, true)
        || @getimagesize($arquivo['tmp_name']) === false) {
        voltarComAviso('A foto precisa ser JPG, PNG ou GIF de até 500 KB.', '../View/Cadastrar.php');
    }

    $imagem = bin2hex(random_bytes(16)) . '.' . $extensao;
    if (!move_uploaded_file($arquivo['tmp_name'], __DIR__ . '/../perfisUsuarios/' . $imagem)) {
        voltarComAviso('Não foi possível salvar a foto.', '../View/Cadastrar.php');
    }
}

$cliente->cadastro(
    $dados['firstname'], $dados['lastname'], $dados['nascimento'], $dados['phone'],
    $dados['estado'], $dados['cidade'], $dados['bairro'], $dados['log'], $dados['lognome'],
    $dados['cpf'], $dados['login'], $dados['senha'], $dados['numero'], $imagem
);

voltarComAviso('Cadastrado com sucesso!', '../View/index.php');

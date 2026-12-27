<?php
require_once __DIR__ . '/../Model/M_Cliente.php';
session_start();

function voltarComAviso($mensagem)
{
    $mensagem = json_encode($mensagem, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    echo "<script>alert($mensagem); location.href = '../View/index.php';</script>";
    exit;
}

if (isset($_POST['sair'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ../View/index.php');
    exit;
}

$login = trim($_POST['Email'] ?? '');
$senha = $_POST['Senha'] ?? '';

if ($login === '' || $senha === '') {
    voltarComAviso('Preencha e-mail e senha.');
}

$cliente = new M_Cliente('', '', '', '', '', '', '', '', '', '', '', '', '', '', '');
$dados = $cliente->login($login, $senha);

if ($dados === null) {
    voltarComAviso('E-mail ou senha incorretos.');
}

// Novo id de sessão após o login, para evitar sequestro de sessão (session fixation)
session_regenerate_id(true);
$_SESSION['cli']  = $dados['cli_id'];
$_SESSION['nome'] = $dados['cli_nome'];
$_SESSION['img']  = $dados['cli_img'];

header('Location: ../View/adm/index.php');
exit;

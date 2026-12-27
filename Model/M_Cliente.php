<?php

require_once __DIR__ . '/conexao.php';

class M_Cliente{
   
private  $id; 
private  $nome;
private  $sobrenome;
private  $login;
private  $senha;
private  $cpf;
private  $telefone;
private  $estado;
private  $cidade;
private  $bairro;
private  $logradouro;
private  $nomelogra;
private  $numero;
private  $nasc;
private  $img;

function __construct($id, $nome, $sobrenome, $login, $senha, $cpf, $telefone, $estado, $cidade, $bairro, $logradouro, $nomelogra, $numero,  $nasc, $img) {
    $this->id = $id;
    $this->nome = $nome;
    $this->sobrenome = $sobrenome;
    $this->login = $login;
    $this->senha = $senha;
    $this->cpf = $cpf;
    $this->telefone = $telefone;
    $this->estado = $estado;
    $this->cidade = $cidade;
    $this->bairro = $bairro;
    $this->logradouro = $logradouro;
    $this->nomelogra = $nomelogra;
    $this->numero = $numero;
    $this->nasc = $nasc;
    $this->img = $img;
}

function getImg() {
    return $this->img;
}

function setImg($img) {
    $this->img = $img;
}

function getSobrenome() {
    return $this->sobrenome;
}

function getNasc() {
    return $this->nasc;
}

function setSobrenome($sobrenome) {
    $this->sobrenome = $sobrenome;
}

function setNasc($nasc) {
    $this->nasc = $nasc;
}

function getId() {
    return $this->id;
}

function getNome() {
    return $this->nome;
}

function getCpf() {
    return $this->cpf;
}

function getTelefone() {
    return $this->telefone;
}

function getEstado() {
    return $this->estado;
}

function getCidade() {
    return $this->cidade;
}

function getBairro() {
    return $this->bairro;
}

function getLogradouro() {
    return $this->logradouro;
}

function getNomelogra() {
    return $this->nomelogra;
}

function getNumero() {
    return $this->numero;
}

function setId($id) {
    $this->id = $id;
}

function setNome($nome) {
    $this->nome = $nome;
}

function setCpf($cpf) {
    $this->cpf = $cpf;
}

function setTelefone($telefone) {
    $this->telefone = $telefone;
}

function setEstado($estado) {
    $this->estado = $estado;
}

function setCidade($cidade) {
    $this->cidade = $cidade;
}

function setBairro($bairro) {
    $this->bairro = $bairro;
}

function setLogradouro($logradouro) {
    $this->logradouro = $logradouro;
}

function setNomelogra($nomelogra) {
    $this->nomelogra = $nomelogra;
}

function setNumero($numero) {
    $this->numero = $numero;
}
function getLogin() {
    return $this->login;
}

function getSenha() {
    return $this->senha;
}

function setLogin($login) {
    $this->login = $login;
}

function setSenha($senha) {
    $this->senha = $senha;
}

/**
     * Busca o cliente pelo login e confere a senha com password_verify.
     * Retorna os dados do cliente (sem a senha) ou null se o login falhar.
     */
    function login($login, $senha) {
        $Conexao = new Conexao();
        $Conexao->conectar();
        $result = $Conexao->executar(
            "SELECT cli_id, cli_nome, cli_img, cli_senha FROM tb_cliente WHERE cli_login = ? LIMIT 1",
            [$login]
        );
        $cliente = $result->fetch_assoc();
        $Conexao->desconectar();

        if (!$cliente || !password_verify($senha, $cliente['cli_senha'])) {
            return null;
        }
        unset($cliente['cli_senha']);
        return $cliente;
    }

    function foto($login) {
        $Conexao = new Conexao();
        $Conexao->conectar();
        $result = $Conexao->executar("SELECT cli_img FROM tb_cliente WHERE cli_login = ?", [$login]);
        $Conexao->desconectar();
        return $result;
    }

    function loginExiste($login) {
        $Conexao = new Conexao();
        $Conexao->conectar();
        $result = $Conexao->executar("SELECT 1 FROM tb_cliente WHERE cli_login = ? LIMIT 1", [$login]);
        $existe = $result->num_rows > 0;
        $Conexao->desconectar();
        return $existe;
    }

    /**
     * Cadastra o cliente. A senha é salva como hash (password_hash), nunca em texto puro.
     */
    function cadastro($nome, $sobrenome, $nascimento, $telefone,
            $estado, $cidade, $bairro, $logradouro, $lognome, $cpf, $login, $senha, $numero, $img) {
        $sql = "INSERT INTO tb_cliente (cli_nome, cli_sobrenome, cli_login, cli_senha, cli_cpf,
                    cli_telefone, cli_estado, cli_cidade, cli_bairro, cli_logradouro, cli_nomelogra,
                    cli_numero, cli_img, cli_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '1')";
        $Conexao = new Conexao();
        $Conexao->conectar();
        $Conexao->executar($sql, [
            $nome, $sobrenome, $login, password_hash($senha, PASSWORD_DEFAULT), $cpf,
            $telefone, $estado, $cidade, $bairro, $logradouro, $lognome, $numero, $img,
        ]);
        $Conexao->desconectar();
    }

}

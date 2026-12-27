<?php
/**
 * Conexão com o MySQL.
 *
 * As credenciais vêm de variáveis de ambiente (DB_HOST, DB_USER, DB_PASS, DB_NAME).
 * Sem elas, usa os padrões do XAMPP/WAMP: localhost, root, sem senha, banco bd_cinema.
 */
class Conexao
{
    private $conexao;

    public function conectar()
    {
        $servidor = getenv('DB_HOST') ?: 'localhost';
        $usuario  = getenv('DB_USER') ?: 'root';
        $senha    = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
        $banco    = getenv('DB_NAME') ?: 'bd_cinema';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conexao = new mysqli($servidor, $usuario, $senha, $banco);
            $this->conexao->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log('Erro ao conectar no banco: ' . $e->getMessage());
            http_response_code(500);
            exit('Não foi possível conectar ao banco de dados.');
        }
    }

    /**
     * Executa uma consulta com prepared statement.
     * Os valores em $parametros nunca são colados no SQL, o que impede SQL injection.
     *
     * @return mysqli_result|bool resultado de um SELECT, ou true em INSERT/UPDATE/DELETE
     */
    public function executar($sql, array $parametros = [])
    {
        $stmt = $this->conexao->prepare($sql);
        if ($parametros) {
            $stmt->bind_param(str_repeat('s', count($parametros)), ...$parametros);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado === false ? true : $resultado;
    }

    public function desconectar()
    {
        $this->conexao->close();
    }
}

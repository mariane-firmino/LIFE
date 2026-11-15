<?php
class Database
{
    // dados padrão para acessar o banco de dados
    private $host = "127.0.0.1";
    private $usuario = "root";
    private $senha = "Mariane@2026";
    private $banco = "bd_life";
    private $porta = "3306"; // porta do MariaDB do XAMPP (o MySQL 8 do Windows ocupa a 3306)
    private $charset = "utf8mb4";
    private $dbh;
    private $stmt;

    public function __construct()
    {
        // fonte de dados (DSN) com as informações para conectar ao banco de dados.
        $dsn = 'mysql:host=' . $this->host . ';port=' . $this->porta . ';dbname=' . $this->banco . ';charset=' . $this->charset;

        $opcoes = [
            // armazena em cache a conexão para ser reutilizada, evitando sobrecarga de uma nova conexão.
            PDO::ATTR_PERSISTENT => true,
            // lança um PDOException se ocorrer um erro
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];
        try {
            // cria a instância do PDO
            $this->dbh = new PDO($dsn, $this->usuario, $this->senha, $opcoes);
        } catch (PDOException $error) {
            error_log('Erro ao conectar ao banco: ' . $error->getMessage());
            http_response_code(500);
            print 'Erro ao conectar ao banco de dados: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
            die();
        } //fim do catch
    } //fim do método construtor

    // prepara o statement com query
    public function query($sql)
    {
        //prepara a consulta sql
        $this->stmt = $this->dbh->prepare($sql);
    } //fim da função query
    //vincula um valor a um parâmetro

    public function bind($parametro, $valor, $tipo = null)
    {
        if (is_null($tipo)):
            switch (true):
                case is_int($valor):
                    $tipo = PDO::PARAM_INT;
                    break;
                case is_bool($valor):
                    $tipo = PDO::PARAM_BOOL;
                    break;
                case is_null($valor):
                    $tipo = PDO::PARAM_NULL;
                    break;
                default:
                    $tipo = PDO::PARAM_STR;
            endswitch;
        endif;
        $this->stmt->bindValue($parametro, $valor, $tipo);
    } //fim da função bind
    //executa prepared statement

    public function executa()
    {
        return $this->stmt->execute();
    } //fim da função executa

    //obtem um único registro
    public function resultado()
    {
        $this->executa();
        return $this->stmt->fetch(PDO::FETCH_OBJ);
    } //fim da função resultados

    //obtem um conjunto de registros
    public function resultados()
    {
        $this->executa();
        return $this->stmt->fetchAll(PDO::FETCH_OBJ);
    } //fim da função resultados
    //retorna o número de linhas afetadas pela última instrução SQL
    public function totalResultados()
    {
        return $this->stmt->rowCount();
    } //fim da função totalResultados
    //retorna o ultimo ID inserido no banco de dados
    public function ultimoIdInserido()
    {
        return $this->dbh->lastInsertId();
    } //fim da função ultimoIdInserido
    // Inicia uma transação
    public function beginTransaction()
    {
        return $this->dbh->beginTransaction();
    }

    // Confirma a transação
    public function commit()
    {
        return $this->dbh->commit();
    }

    // Desfaz a transação
    public function rollBack()
    {
        if ($this->dbh->inTransaction()) {
            return $this->dbh->rollBack();
        }

        return false;
    }

    // Prepara uma consulta e permite passar parâmetros diretamente
    public function prepare($sql)
    {
        return $this->dbh->prepare($sql);
    }

    // Retorna o último ID inserido
    public function lastInsertId()
    {
        return $this->dbh->lastInsertId();
    }
}//fim da classe Database
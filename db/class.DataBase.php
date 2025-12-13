<?php
// db/class.DataBase.php
require_once __DIR__ . '/config.db.php';
require_once __DIR__ . '/class.DataBaseExceptions.php';

/**
 * Clase para gestionar la conexión y consultas a la DB utilizando PDO
 */
class DataBase {
    /**
     * @var PDO|null
     */
    private $pdo = null;

    /**
     * Conecta a la base de datos y establece $this->pdo
     * @throws DBConnectionException
     */
    public function conectar(): void {
        if ($this->pdo !== null) return; // ya conectado

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            $this->logError($e);
            throw new DBConnectionException("Error conectando con la base de datos");
        }
    }

    /**
     * Ejecuta una consulta SELECT y devuelve todas las filas.
     * @param string $sql
     * @param array $params
     * @return array
     * @throws DBQueryException|DBConnectionException
     */
    public function ejecutarConsulta(string $sql, array $params = []): array {
        $this->conectar();
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError($e, $sql);
            throw new DBQueryException("Error ejecutando consulta");
        }
    }

    /**
     * Ejecuta INSERT/UPDATE/DELETE. Devuelve número de filas afectadas.
     * @param string $sql
     * @param array $params
     * @return int
     * @throws DBQueryException|DBConnectionException
     */
    public function ejecutarNonQuery(string $sql, array $params = []): int {
        $this->conectar();
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            $this->logError($e, $sql);
            throw new DBQueryException("Error ejecutando operación en la base de datos");
        }
    }

    /**
     * Devuelve el lastInsertId tras un INSERT; lanzar excepción si no conectado.
     * @return string
     * @throws DBConnectionException
     */
    public function lastInsertId(): string {
        $this->conectar();
        return $this->pdo->lastInsertId();
    }

    // Transacciones
    public function beginTransaction(): void { $this->pdo->beginTransaction(); }
    public function commit(): void { $this->pdo->commit(); }
    public function rollBack(): void { $this->pdo->rollBack(); }

    /**
     * Registra errores de PDO en el fichero de log definido en config.db.php
     * @param PDOException $e
     * @param string|null $sql
     */
    private function logError(PDOException $e, ?string $sql = null): void {
        $mensaje  = "[" . date("Y-m-d H:i:s") . "] ";
        $mensaje .= "Error: " . $e->getMessage();
        $mensaje .= " (Código: " . $e->getCode() . ")";
        if ($sql !== null) $mensaje .= " | Consulta: " . $sql;
        $mensaje .= PHP_EOL;
        @file_put_contents(DB_LOG_FILE, $mensaje, FILE_APPEND);
    }
}

<?php

require_once __DIR__ . '/config.db.php';
require_once __DIR__ . '/class.DataBaseExceptions.php';
class DataBase {

    private $pdo = null;

    public function conectar(): void {

        if ($this->pdo !== null) {
            return;
        }

        $dsn = "mysql:host=" . DB_HOST .
               ";port=" . DB_PORT .
               ";dbname=" . DB_NAME .
               ";charset=" . DB_CHARSET;

        try {

            $this->pdo = new PDO(
                $dsn,
                DB_USER,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

        } catch (PDOException $e) {

            die($e->getMessage());
        }
    }

    public function ejecutarConsulta(
        string $sql,
        array $params = []
    ): array {

        $this->conectar();

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function ejecutarNonQuery(
        string $sql,
        array $params = []
    ): int {

        $this->conectar();

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->rowCount();
    }

    public function lastInsertId(): string {

        $this->conectar();

        return $this->pdo->lastInsertId();
    }
}
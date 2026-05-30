<?php

try{

    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3306;dbname=fp_programacion;charset=utf8mb4",
        "root",
        ""
    );

    $sql = "ALTER TABLE pacientes
            ADD foto VARCHAR(255) DEFAULT NULL";

    $pdo->exec($sql);

    echo "COLUMNA FOTO CREADA OK";

}catch(PDOException $e){

    echo $e->getMessage();
}
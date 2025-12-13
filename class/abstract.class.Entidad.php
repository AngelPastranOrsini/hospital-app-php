<?php

// abstract.class.Entidad.php

require_once __DIR__.'/../db/class.DataBase.php';

/**
 * Clase abstracta que sirve como padre para todas las entidades (producto, usuario, cliente...)
 * Implementa la lógica CRUD básica
 *
 * Las clases hijas DEBEN:
 * 1. Definir sus propios campos
 * 2. Implementar un método abstracto getNombreTabla();
 */

abstract class Entidad {
    /**
     * Método abstracto que OBLIGA a las clases hijas a definir el nombre de su tabla
     */
    abstract protected static function getNombreTabla(): string;

    public function __construct() {

    }
}

<?php
// class.DataBaseExceptions.php

// Excepciones para la gestión con la base de datos

/**
 * Excepción para errores al intentar conectar con la DB
 */
class DBConnectionException extends Exception{}

/**
 * Excepción para errores al intentar ejecutar una consulta con la DB
 */
class DBQueryException extends Exception{}
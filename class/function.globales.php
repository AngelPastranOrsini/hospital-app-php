<?php
// class/function.globales.php

/**
 * Valida el DNI español (8 dígitos + letra)
 * @param string $dni
 * @return bool
 */
function validarDNI(string $dni): bool {
    $dni = strtoupper(trim($dni));
    if (!preg_match('/^\d{8}[A-Z]$/', $dni)) return false;
    $letters = "TRWAGMYFPDXBNJZSQVHLCKE";
    $num = intval(substr($dni, 0, 8));
    $expected = $letters[$num % 23];
    return $expected === substr($dni, -1);
}

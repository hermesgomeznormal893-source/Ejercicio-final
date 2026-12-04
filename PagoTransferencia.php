<?php

require_once __DIR__ . '/MetodoPago.php';

class PagoTransferencia implements MetodoPago
{
    public function getNombre(): string
    {
        return 'Transferencia (0% ajuste)';
    }

    public function calcularAjuste(float $montoBase): float
    {
        return 0.00;
    }

    public function calcularTotal(float $montoBase): float
    {
        return round($montoBase, 2);
    }
}

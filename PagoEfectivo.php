<?php

require_once __DIR__ . '/MetodoPago.php';

class PagoEfectivo implements MetodoPago
{
    private const PORCENTAJE_DESCUENTO = 0.03;

    public function getNombre(): string
    {
        return 'Efectivo (-3% descuento)';
    }

    public function calcularAjuste(float $montoBase): float
    {
        return round(-($montoBase * self::PORCENTAJE_DESCUENTO), 2);
    }

    public function calcularTotal(float $montoBase): float
    {
        return round($montoBase + $this->calcularAjuste($montoBase), 2);
    }
}
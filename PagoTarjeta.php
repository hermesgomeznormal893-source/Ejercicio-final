<?php

require_once __DIR__ . '/MetodoPago.php';

class PagoTarjeta implements MetodoPago
{
    private const PORCENTAJE_RECARGO = 0.05;

    public function getNombre(): string
    {
        return 'Tarjeta (+5% recargo)';
    }

    public function calcularAjuste(float $montoBase): float
    {
        return round($montoBase * self::PORCENTAJE_RECARGO, 2);
    }

    public function calcularTotal(float $montoBase): float
    {
        return round($montoBase + $this->calcularAjuste($montoBase), 2);
    }
}
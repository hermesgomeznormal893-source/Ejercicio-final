<?php

interface MetodoPago
{
    public function getNombre(): string;
    public function calcularAjuste(float $montoBase): float;
    public function calcularTotal(float $montoBase): float;
}
<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RutChileno implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$this->validarRut($value)) {
            $fail('El :attribute no es un RUT válido o el dígito verificador es incorrecto.');
        }
    }

    private function validarRut(string $rut): bool
    {
        // Limpiar el RUT de puntos y guiones
        $rut = preg_replace('/[^0-9kK]/i', '', $rut);

        if (strlen($rut) < 8) {
            return false;
        }

        // Separar cuerpo y dígito verificador
        $cuerpo = substr($rut, 0, -1);
        $dv = strtoupper(substr($rut, -1));

        // Algoritmo Módulo 11
        $suma = 0;
        $multiplo = 2;

        for ($i = strlen($cuerpo) - 1; $i >= 0; $i--) {
            $suma += $multiplo * $cuerpo[$i];
            $multiplo = $multiplo < 7 ? $multiplo + 1 : 2;
        }

        $dvEsperado = 11 - ($suma % 11);

        if ($dvEsperado == 11) {
            $dvEsperado = '0';
        } elseif ($dvEsperado == 10) {
            $dvEsperado = 'K';
        } else {
            $dvEsperado = (string)$dvEsperado;
        }

        return $dv === $dvEsperado;
    }
}

<?php

namespace App\Libraries;

class Integridad
{
    private function obtenerClave(): string
    {
        $clave = env('HASH_SECRET');

        if (empty($clave)) {
            throw new \RuntimeException(
                'No está configurada la clave HASH_SECRET en el archivo .env'
            );
        }

        return $clave;
    }

    private function prepararDatos(array $cliente): string
    {
        // El orden de los campos debe mantenerse siempre igual.
        $datos = [
            'id'              => $cliente['id'] ?? null,
            'apellido'        => $cliente['apellido'] ?? null,
            'nombre'          => $cliente['nombre'] ?? null,
            'telefono'        => $cliente['telefono'] ?? null,
            'domicilio'       => $cliente['domicilio'] ?? null,
            'email'           => $cliente['email'] ?? null,
            'cuenta'          => $cliente['cuenta'] ?? null,
            'fecha_registro'  => $cliente['fecha_registro'] ?? null,
            'fecha_borrado'   => $cliente['fecha_borrado'] ?? null,
            'fecha_edicion'   => $cliente['fecha_edicion'] ?? null,
        ];

        return json_encode(
            $datos,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    public function generarHash(array $cliente): string
    {
        return hash_hmac(
            'sha256',
            $this->prepararDatos($cliente),
            $this->obtenerClave()
        );
    }

    public function verificarHash(array $cliente, ?string $hashGuardado): bool
    {
        if (empty($hashGuardado)) {
            return false;
        }

        $hashCalculado = $this->generarHash($cliente);

        return hash_equals($hashGuardado, $hashCalculado);
    }
}
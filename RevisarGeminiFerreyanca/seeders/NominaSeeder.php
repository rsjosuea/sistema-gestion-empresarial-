<?php

namespace Database\Seeders;

use App\Models\Nomina;
use App\Models\Empleado; // Importa el modelo Empleado
use Illuminate\Database\Seeder;

class NominaSeeder extends Seeder
{
    public function run(): void
    {
        // Obtén los empleados (asegúrate de que los empleados existan en la base de datos)
        $empleados = Empleado::all(); // O puedes usar un método más específico para obtener los empleados que necesitas

        foreach ($empleados as $empleado) {
            Nomina::create([
                'empleado_id' => $empleado->id,
                'fecha' => now(), // Puedes usar una fecha específica o now() para la fecha actual
                'monto' => $this->generarMontoAleatorio(), // Genera un monto aleatorio (ver función abajo)
            ]);
        }
    }

    // Función para generar un monto aleatorio (puedes personalizarla)
    private function generarMontoAleatorio()
    {
        return rand(1000, 5000); // Genera un número aleatorio entre 1000 y 5000
    }
}
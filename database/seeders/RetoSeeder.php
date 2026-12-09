<?php

namespace Database\Seeders;

use App\Models\Reto;
use Illuminate\Database\Seeder;

class RetoSeeder extends Seeder
{
    /**
     * Crea un reto por puerta. La respuesta correcta es la salida esperada del programa.
     */
    public function run(): void
    {
        foreach ($this->retos() as $reto) {
            Reto::updateOrCreate(
                ['nivel' => $reto['nivel'], 'enunciado' => $reto['enunciado']],
                $reto,
            );
        }
    }

    private function retos(): array
    {
        return [
            [
                'nivel' => 1,
                'tipo' => 'completar',
                'tema' => 'variables',
                'dificultad' => 1,
                'enunciado' => 'Completa el espacio ___ para calcular el área del laboratorio.',
                'codigo' => <<<'PY'
                    largo = 6
                    ancho = 4
                    area = ___
                    print(area)
                    PY,
                'respuesta_correcta' => '24',
                'pista' => 'El área de un rectángulo es largo por ancho.',
            ],
            [
                'nivel' => 2,
                'tipo' => 'corregir_if',
                'tema' => 'condicionales',
                'dificultad' => 1,
                'enunciado' => 'Desde las 22 el pasillo está cerrado, pero el programa dice lo contrario. Corrige el if/elif/else.',
                'codigo' => <<<'PY'
                    hora = 22
                    if hora >= 6:
                        print("Abierto")
                    elif hora >= 22:
                        print("Cerrado")
                    else:
                        print("Madrugada")
                    PY,
                'respuesta_correcta' => 'Cerrado',
                'pista' => 'Python usa la primera condición verdadera. Revisa el orden.',
            ],
            [
                'nivel' => 3,
                'tipo' => 'predecir',
                'tema' => 'bucles',
                'dificultad' => 2,
                'enunciado' => '¿Qué imprime el siguiente código? Escribe la salida exacta.',
                'codigo' => <<<'PY'
                    total = 0
                    for i in range(1, 4):
                        total += i
                    print(total)
                    PY,
                'respuesta_correcta' => '6',
                'pista' => 'range(1, 4) no incluye el 4.',
            ],
            [
                'nivel' => 4,
                'tipo' => 'corregir_indice',
                'tema' => 'listas',
                'dificultad' => 2,
                'enunciado' => 'El candado falla con IndexError. Corrige el bucle para imprimir todas las notas.',
                'codigo' => <<<'PY'
                    notas = [7, 8, 10]
                    for i in range(len(notas) + 1):
                        print(notas[i])
                    PY,
                'respuesta_correcta' => "7\n8\n10",
                'pista' => 'El índice máximo válido es len(notas) - 1.',
            ],
            [
                'nivel' => 5,
                'tipo' => 'completar',
                'tema' => 'funciones',
                'dificultad' => 3,
                'enunciado' => 'Completa la condición ___ para que la función cuente los números pares.',
                'codigo' => <<<'PY'
                    def contar_pares(numeros):
                        total = 0
                        for n in numeros:
                            if ___:
                                total += 1
                        return total

                    print(contar_pares([2, 5, 8, 10]))
                    PY,
                'respuesta_correcta' => '3',
                'pista' => 'Un número es par si el residuo de dividirlo para 2 es 0.',
            ],
        ];
    }
}

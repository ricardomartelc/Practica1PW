<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Mensaje;
use App\Models\Vendedor;
use Illuminate\Database\Seeder;

// Práctica 6: mensajes de demostración. Solo se crean si ya existen vendedores y clientes.
class MensajesSeeder extends Seeder
{
    public function run(): void
    {
        $vendedores = Vendedor::orderBy('id')->pluck('id')->all();
        $clientes = Cliente::orderBy('id')->pluck('id')->all();

        if (count($vendedores) >= 3) {
            $this->crear('vendedores', $vendedores[0], 'Tomates recién cogidos', 'Mañana tendremos tomates de la huerta y lechugas frescas en el puesto.', 3);
            $this->crear('vendedores', $vendedores[1], 'Queso curado de cabra', 'Nueva tanda de queso curado de cabra, disponible desde el viernes.', 2);
            $this->crear('vendedores', $vendedores[2], 'Pan de masa madre', 'Esta semana horneamos pan de masa madre los martes y los sábados.', 1);
        }

        if (count($clientes) >= 3) {
            $this->crear('usuarios', $clientes[0], '¿Alguien conoce el mercado de Teror?', 'Quiero ir el domingo, ¿merece la pena? Gracias.', 3);
            $this->crear('usuarios', $clientes[1], 'Recomiendo los quesos', 'Probé el queso curado del puesto de Lácteos y Quesos Artesanos. Muy bueno.', 2);
            $this->crear('usuarios', $clientes[2], 'Fruta de temporada', 'Qué buenas las naranjas de esta semana, mucho mejor que en el súper.', 1);
        }
    }

    private function crear(string $muro, int $userId, string $titulo, string $cuerpo, int $diasAtras): void
    {
        $mensaje = new Mensaje(['muro' => $muro, 'user_id' => $userId, 'titulo' => $titulo, 'cuerpo' => $cuerpo]);
        $mensaje->created_at = now()->subDays($diasAtras);
        $mensaje->updated_at = now()->subDays($diasAtras);
        $mensaje->save();
    }
}

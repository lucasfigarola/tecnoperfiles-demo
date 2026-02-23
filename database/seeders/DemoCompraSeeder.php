<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Obra;
use App\Models\Piso;
use App\Models\Item;
use App\Models\Tipologia;
use App\Models\Proveedor;
use App\Models\Cotizacion;
use App\Models\Compra;
use App\Models\CompraDetalle;

class DemoCompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear tipologías
        $tipologias = collect([
            ['LAM 3+3 / CAM 9 / LAM 3+3', 'Doble laminado', 'Vidrio laminado doble cámara', 35.00],
            ['LAM 3+3 / CAM 12 / LAM 3+3', 'Doble laminado', 'Vidrio laminado doble cámara 12mm', 36.50],
            ['LAM 3+3 / CAM 9 / TEM 6', 'Laminado + Templado', 'Vidrio laminado con templado 6mm', 34.20],
            ['LAM 3+3 / CAM 12 / TEMP 4', 'Laminado + Templado', 'Vidrio doble con templado 4mm', 33.10],
            ['LAM 3+3 / INCOLORO', 'Laminado simple', 'Vidrio laminado simple incoloro', 32.00],
            ['LAM 4+4 / CAM 12 / LAM 4+4', 'Doble laminado', 'Vidrio laminado doble cámara reforzado', 42.80],
        ])->map(fn($t) => Tipologia::create([
            'codigo' => $t[0],
            'tipo_vidrio' => $t[1],
            'descripcion' => $t[2],
            'peso_m2' => $t[3],
        ]));

        // Crear proveedores
        $provA = Proveedor::create(['nombre' => 'Kalciyan']);
        $provB = Proveedor::create(['nombre' => 'North Glass']);
        $provC = Proveedor::create(['nombre' => 'Trento']);

        // Crear obras
        foreach (['Belvedere', 'Qiub'] as $obraNombre) {
            $obra = Obra::create([
                'nombre' => $obraNombre,
                'cliente' => 'Cliente de ' . $obraNombre,
                'direccion' => 'Dirección de ' . $obraNombre,
            ]);

            // 2 pisos por obra
            for ($p = 1; $p <= 2; $p++) {
                $piso = Piso::create([
                    'obra_id' => $obra->id,
                    'numero' => $p,
                    'nombre' => "Piso $p",
                ]);

                $total = 0;

                // 2 ítems por piso
                for ($i = 0; $i < 2; $i++) {
                    $tipologia = $tipologias->random();
                    $ancho = rand(800, 1400);
                    $alto = rand(1000, 2000);
                    $peso = rand(30, 60);
                    $cantidad = rand(5, 15);

                    $item = Item::create([
                        'piso_id' => $piso->id,
                        'tipologia_id' => $tipologia->id,
                        'cantidad' => $cantidad,
                        'ancho' => $ancho,
                        'alto' => $alto,
                        'peso' => $peso,
                    ]);

                    $cotizaciones = collect([
                        ['proveedor' => $provA, 'precio' => rand(10000, 14000)],
                        ['proveedor' => $provB, 'precio' => rand(10000, 14000)],
                        ['proveedor' => $provC, 'precio' => rand(10000, 14000)],
                    ]);

                    foreach ($cotizaciones as $cot) {
                        Cotizacion::create([
                            'item_id' => $item->id,
                            'proveedor_id' => $cot['proveedor']->id,
                            'precio_unitario' => $cot['precio'],
                            'precio_kg' => $cot['precio'] / $peso,
                        ]);
                    }

                    $mejor = $cotizaciones->sortBy('precio')->first();

                    CompraDetalle::create([
                        'compra_id' => $compraId = Compra::firstOrCreate(
                            ['piso_id' => $piso->id],
                            ['fecha' => now(), 'total' => 0]
                        )->id,
                        'item_id' => $item->id,
                        'proveedor_id' => $mejor['proveedor']->id,
                        'precio_final' => $mejor['precio'],
                    ]);

                    $total += $mejor['precio'];
                }

                // Actualizar total de compra
                Compra::where('piso_id', $piso->id)->update(['total' => $total]);
            }
        }
    }
}

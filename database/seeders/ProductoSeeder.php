<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        Producto::create(['codigo' => 'A', 'nombre' => 'Café solo', 'precio' => 1.20]);
        Producto::create(['codigo' => 'B', 'nombre' => 'Café con leche', 'precio' => 1.50]);
        Producto::create(['codigo' => 'C', 'nombre' => 'Bocadillo', 'precio' => 2.80]);
        Producto::create(['codigo' => 'D', 'nombre' => 'Agua', 'precio' => 1.00]);
    }
}

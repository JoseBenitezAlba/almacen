<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DemoProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Solo si no hay productos: no pisa lo que ya exista
        if (Product::count() > 0) {
            return;
        }

        // [código, nombre, categoría, ubicación, unidad, precio en céntimos, stock, stock mínimo]
        $productos = [
            ['0012345678905', 'Galletas Oreo 154 g', 'Dulces', 'Pasillo 1', 'ud', 189, 40, 10],
            ['8410000000011', 'Leche entera 1 L', 'Lácteos', 'Frío 1', 'ud', 95, 120, 30],
            ['8410000000028', 'Yogur natural pack 4', 'Lácteos', 'Frío 1', 'ud', 135, 8, 12],
            ['8410000000035', 'Arroz redondo 1 kg', 'Despensa', 'Pasillo 3', 'ud', 149, 60, 15],
            ['8410000000042', 'Pasta espagueti 500 g', 'Despensa', 'Pasillo 3', 'ud', 109, 75, 20],
            ['8410000000059', 'Aceite de oliva 1 L', 'Despensa', 'Pasillo 4', 'ud', 899, 5, 10],
            ['8410000000066', 'Agua mineral 1,5 L', 'Bebidas', 'Pasillo 6', 'ud', 55, 200, 50],
            ['8410000000073', 'Refresco cola 2 L', 'Bebidas', 'Pasillo 6', 'ud', 175, 35, 20],
            ['8410000000080', 'Detergente líquido 2 L', 'Limpieza', 'Pasillo 8', 'ud', 649, 18, 6],
            ['8410000000097', 'Papel higiénico 12 rollos', 'Limpieza', 'Pasillo 8', 'ud', 449, 0, 8],
        ];

        foreach ($productos as [$code, $name, $categoria, $location, $unit, $price, $stock, $min]) {
            $category = Category::firstOrCreate(['name' => $categoria]);

            Product::create([
                'code' => $code,
                'name' => $name,
                'category_id' => $category->id,
                'location' => $location,
                'unit' => $unit,
                'price_cents' => $price,
                'stock' => $stock,
                'min_stock' => $min,
            ]);
        }
    }
}

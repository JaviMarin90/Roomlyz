<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'nombre' => 'Basic boutique',
                'plan' => 'basic',
                'blade_file' => 'public.basic.index',
                'activo' => true,
                'descripcion' => 'Una página, sobrio y elegante. Hero grande, CTA Booking destacado.',
            ],
            [
                'nombre' => 'Standard editorial',
                'plan' => 'standard',
                'blade_file' => 'public.standard.index',
                'activo' => true,
                'descripcion' => 'Multi-sección estilo magazine: hero, servicios, galería, mapa, contacto.',
            ],
            [
                'nombre' => 'Premium cinematic',
                'plan' => 'premium',
                'blade_file' => 'public.premium.index',
                'activo' => true,
                'descripcion' => 'Refinado, animaciones sutiles, schema.org completo, dominio custom.',
            ],
        ];

        foreach ($templates as $tpl) {
            Template::firstOrCreate(
                ['plan' => $tpl['plan'], 'blade_file' => $tpl['blade_file']],
                $tpl
            );
        }
    }
}

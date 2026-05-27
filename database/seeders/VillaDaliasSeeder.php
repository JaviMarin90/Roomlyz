<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Models\Room;
use App\Models\RoomTranslation;
use Illuminate\Database\Seeder;

/**
 * Hotel demo nº2 — Villa Dalias.
 * Tipo: villa (alquiler vacacional). Plan premium activo.
 * Sirve como punto de partida para que Javier rellene los datos reales.
 */
class VillaDaliasSeeder extends Seeder
{
    public function run(): void
    {
        $domain = 'villadalias.com';

        $hotel = Hotel::firstOrCreate(
            ['dominio_demo' => $domain],
            [
                'slug' => 'villa-dalias',
                'nombre' => 'Villa Dalias',
                'property_type' => 'villa',
                'email_contacto' => 'info@villadalias.com',
                'telefono' => '+34 600 000 000',
                'dominio_original' => $domain,
                'plan_activo' => 'premium',
                'estado' => 'demo',
                'idioma_default' => 'es',
                'pais' => 'ES',
                'demo_expires_at' => now()->addDays((int) config('roomlyz.trial_days', 7)),
                'notas_internas' => 'Villa de alquiler vacacional. Plan premium activo desde el inicio.',

                // Capacidad por defecto de la villa entera
                'capacity' => 8,
                'bedrooms' => 4,
                'beds' => 5,
                'bathrooms' => 3,

                // Botón Reservar configurable (placeholder hasta tener la URL real)
                'reservation_platform' => 'airbnb',
                'reservation_url' => 'https://www.airbnb.es/rooms/00000000',
                'reservation_button_text' => 'Reservar en Airbnb',

                // Idiomas iniciales: español + inglés
                'languages_enabled' => ['es', 'en'],
            ]
        );

        // Branding del header de la básica (solo rellena lo que esté vacío,
        // para no pisar la configuración real de Javier si re-ejecuta el seeder).
        $hotel->logo_type = $hotel->logo_type ?: 'icon';
        $hotel->logo_icon = $hotel->logo_icon ?: 'flower';
        $hotel->logo_icon_color = $hotel->logo_icon_color ?: '#bf6a3a';
        $hotel->logo_text_color = $hotel->logo_text_color ?: '#20232a';
        $hotel->nav_house_label = $hotel->nav_house_label ?: 'la_casa';
        $hotel->save();

        // Destacados del hero (3-5) y tarjetas de características (4-8), por idioma.
        $heroFeatures = [
            'es' => [
                ['icon' => 'pool', 'text' => 'Piscina privada'],
                ['icon' => 'garden', 'text' => 'Jardín entre pinos'],
                ['icon' => 'beach', 'text' => 'A 10 min de la playa'],
                ['icon' => 'wifi', 'text' => 'WiFi fibra'],
                ['icon' => 'parking', 'text' => 'Aparcamiento privado'],
            ],
            'en' => [
                ['icon' => 'pool', 'text' => 'Private pool'],
                ['icon' => 'garden', 'text' => 'Garden among pines'],
                ['icon' => 'beach', 'text' => '10 min to the beach'],
                ['icon' => 'wifi', 'text' => 'Fibre WiFi'],
                ['icon' => 'parking', 'text' => 'Private parking'],
            ],
        ];
        $featureCards = [
            'es' => [
                ['icon' => 'bed', 'text' => '4 dormitorios'],
                ['icon' => 'shower', 'text' => '3 baños'],
                ['icon' => 'pool', 'text' => 'Piscina privada'],
                ['icon' => 'bbq', 'text' => 'Barbacoa'],
                ['icon' => 'ac', 'text' => 'Aire acondicionado'],
                ['icon' => 'fireplace', 'text' => 'Chimenea'],
                ['icon' => 'mountains', 'text' => 'Vistas al Peñón'],
                ['icon' => 'pets', 'text' => 'Mascotas bienvenidas'],
            ],
            'en' => [
                ['icon' => 'bed', 'text' => '4 bedrooms'],
                ['icon' => 'shower', 'text' => '3 bathrooms'],
                ['icon' => 'pool', 'text' => 'Private pool'],
                ['icon' => 'bbq', 'text' => 'Barbecue'],
                ['icon' => 'ac', 'text' => 'Air conditioning'],
                ['icon' => 'fireplace', 'text' => 'Fireplace'],
                ['icon' => 'mountains', 'text' => 'Ifach views'],
                ['icon' => 'pets', 'text' => 'Pets welcome'],
            ],
        ];

        // === Contenido por idioma (plan premium) ===
        $base = [
            'color_primario' => '#a8693f',   // terracota cálido
            'color_acento' => '#d4af6a',     // dorado oliva
            'direccion' => 'Camino de las Dalias',
            'ciudad' => 'Calp',
            'codigo_postal' => '03710',
            'latitud' => 38.6446,
            'longitud' => 0.0512,
            'galeria_fotos' => [
                'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=2000&q=85&auto=format',
                'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1600&q=85&auto=format',
                'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=1600&q=85&auto=format',
                'https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=1600&q=85&auto=format',
                'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=85&auto=format',
                'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1600&q=85&auto=format',
                'https://images.unsplash.com/photo-1599809275671-b5942cabc7a2?w=1600&q=85&auto=format',
                'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=1600&q=85&auto=format',
            ],
            'publicado' => true,
        ];

        $textos = [
            'es' => [
                'hero_titulo' => 'Una villa con vistas al Mediterráneo, junto al Peñón de Ifach',
                'hero_subtitulo' => 'Cuatro dormitorios, piscina privada y terraza con barbacoa. A diez minutos andando del mar.',
                'descripcion' => "Villa Dalias es una casa de vacaciones en Calp, en la Costa Blanca alicantina. Está pensada para escapadas familiares o entre amigos: cuatro dormitorios, tres baños, piscina privada, terraza amplia con barbacoa y una cocina abierta que invita a hacer las comidas en casa.\n\nLa villa está rodeada de pinos y mira al Peñón de Ifach. Las playas de la Fossa y l'Arenal-Bol están a diez minutos andando. El casco antiguo, los restaurantes y el mercado local quedan a un paseo corto.\n\nIdeal para hasta ocho personas. Mascotas bienvenidas.",
                'meta_title' => 'Villa Dalias · Casa de vacaciones en Calp (Alicante)',
                'meta_description' => 'Villa de 4 dormitorios en Calp, con piscina privada y vistas al Peñón de Ifach. A diez minutos de la playa. Hasta 8 personas, mascotas bienvenidas.',
                'restaurant_info' => null,
            ],
            'en' => [
                'hero_titulo' => 'A Mediterranean villa next to the Peñón de Ifach',
                'hero_subtitulo' => 'Four bedrooms, private pool and terrace with BBQ. Ten minutes walk from the sea.',
                'descripcion' => "Villa Dalias is a holiday home in Calp, on Alicante's Costa Blanca. It's set up for family getaways and trips with friends: four bedrooms, three bathrooms, a private pool, a generous terrace with a barbecue, and an open kitchen that makes you want to cook in.\n\nThe villa sits among pines, facing the Peñón de Ifach. La Fossa and Arenal-Bol beaches are a ten-minute walk away. The old town, restaurants and the local market are just down the road.\n\nUp to eight guests. Pets welcome.",
                'meta_title' => 'Villa Dalias · Holiday villa in Calpe (Alicante)',
                'meta_description' => 'Four-bedroom villa in Calpe with private pool and Peñón de Ifach views. Ten minutes walk from the beach. Sleeps 8, pets welcome.',
                'restaurant_info' => null,
            ],
        ];

        foreach (['es', 'en'] as $idioma) {
            HotelContent::updateOrCreate(
                [
                    'hotel_id' => $hotel->id,
                    'plan' => 'premium',
                    'idioma' => $idioma,
                ],
                array_merge($base, $textos[$idioma], [
                    'servicios' => [],  // En premium villa, los amenities van por la tabla nueva
                ])
            );

            // Y también una versión basic para que /basico funcione
            HotelContent::updateOrCreate(
                [
                    'hotel_id' => $hotel->id,
                    'plan' => 'basic',
                    'idioma' => $idioma,
                ],
                array_merge($base, $textos[$idioma], [
                    'servicios' => [],
                    'hero_features' => $heroFeatures[$idioma] ?? [],
                    'features' => $featureCards[$idioma] ?? [],
                    // Limitar galería a 5 fotos en basic
                    'galeria_fotos' => array_slice($base['galeria_fotos'], 0, 5),
                ])
            );
        }

        // === Habitaciones (en una villa = la propia villa como única "room") ===
        $this->seedRoom($hotel, [
            'slug' => 'villa-completa',
            'orden' => 10,
            'capacity' => 8,
            'beds' => 5,
            'bathrooms' => 3,
            'area_m2' => 220,
            'photos' => [
                $base['galeria_fotos'][0],
                $base['galeria_fotos'][1],
            ],
            'translations' => [
                'es' => [
                    'nombre' => 'Villa completa',
                    'subtitulo' => '4 dormitorios · 3 baños · 220 m²',
                    'descripcion_html' => '<p>La villa entera para tu grupo. Cuatro dormitorios distribuidos en dos plantas, salón con chimenea, comedor amplio y cocina abierta totalmente equipada.</p><p>El dormitorio principal tiene baño en suite y balcón con vistas al Peñón. Las otras tres habitaciones comparten dos baños completos. Una de ellas se puede configurar como cuarto infantil con literas.</p>',
                ],
                'en' => [
                    'nombre' => 'Whole villa',
                    'subtitulo' => '4 bedrooms · 3 bathrooms · 220 m²',
                    'descripcion_html' => '<p>The whole villa for your group. Four bedrooms across two floors, living room with fireplace, large dining area and a fully-equipped open kitchen.</p><p>The master bedroom has an en-suite bathroom and a balcony with views of the Peñón. The other three bedrooms share two full bathrooms. One of them can be set up as a kids room with bunk beds.</p>',
                ],
            ],
        ]);

        // === Amenities asociados (selección razonable para una villa de Calp) ===
        $amenitySlugs = [
            'panoramic_views', 'pool_views', 'sea_views',
            'bathtub', 'hairdryer', 'shampoo', 'shower_gel', 'hot_water', 'outdoor_shower',
            'washer', 'iron', 'hangers', 'linens', 'towels', 'blackout_curtains',
            'kitchen', 'fridge', 'microwave', 'oven', 'dishwasher', 'coffee_maker', 'kettle',
            'cooking_basics', 'dishes_silverware', 'dining_table',
            'tv', 'sound_system', 'books', 'board_games',
            'crib', 'high_chair',
            'air_conditioning', 'central_heating', 'fireplace',
            'smoke_alarm', 'extinguisher', 'first_aid_kit',
            'wifi', 'workspace',
            'private_pool', 'garden', 'balcony', 'terrace', 'bbq', 'outdoor_dining', 'sunbeds',
            'free_parking_property',
            'pets_allowed', 'long_stays', 'self_checkin',
        ];
        $ids = Amenity::whereIn('slug', $amenitySlugs)->pluck('id', 'slug')->toArray();

        $sync = [];
        $orden = 10;
        foreach ($amenitySlugs as $slug) {
            if (isset($ids[$slug])) {
                $sync[$ids[$slug]] = ['disponible' => true, 'orden' => $orden];
                $orden += 10;
            }
        }
        $hotel->amenities()->sync($sync);

        $this->command->info('  Hotel demo: '.$hotel->nombre.'  ('.$hotel->dominio_demo.')');
        $this->command->info('    → '.count($sync).' amenities asignados, '.$hotel->rooms()->count().' room(s)');
    }

    private function seedRoom(Hotel $hotel, array $data): void
    {
        $room = Room::updateOrCreate(
            ['hotel_id' => $hotel->id, 'slug' => $data['slug']],
            [
                'orden' => $data['orden'],
                'capacity' => $data['capacity'] ?? null,
                'beds' => $data['beds'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'area_m2' => $data['area_m2'] ?? null,
                'photos' => $data['photos'] ?? [],
                'publicado' => true,
            ],
        );

        foreach ($data['translations'] as $idioma => $tr) {
            RoomTranslation::updateOrCreate(
                ['room_id' => $room->id, 'idioma' => $idioma],
                $tr,
            );
        }
    }
}

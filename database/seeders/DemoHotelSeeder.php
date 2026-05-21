<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\HotelContent;
use Illuminate\Database\Seeder;

class DemoHotelSeeder extends Seeder
{
    public function run(): void
    {
        $domain = config('roomlyz.demo_hotel_domain', 'acquazzurraholidays.com');

        $hotel = Hotel::firstOrCreate(
            ['dominio_demo' => $domain],
            [
                'slug' => 'acquazzurra-holidays',
                'nombre' => 'Acquazzurra Guest House',
                'email_contacto' => 'info@acquazzurraholidays.com',
                'telefono' => '+39 333 456 7890',
                'dominio_original' => $domain,
                'plan_activo' => 'none',
                'estado' => 'demo',
                'idioma_default' => 'it',
                'pais' => 'IT',
                'demo_expires_at' => now()->addDays((int) config('roomlyz.demo_expiry_days', 15)),
                'notas_internas' => 'Hotel real en Tortolì (Sardegna). B&B de 5 habitaciones gestionado por Fabiola y Adriano. 8.8/10 en Booking.',
            ]
        );

        // Estilo común y galería (Unsplash, ambiente Mediterráneo sardo)
        $base = [
            'booking_url' => 'https://www.booking.com/hotel/it/acquazzurra-guest-house.it.html',
            'color_primario' => '#0e3a5f',  // azul mar
            'color_acento' => '#c9a84c',    // dorado sol mediterráneo
            'direccion' => 'Viale Europa',
            'ciudad' => 'Tortolì',
            'codigo_postal' => '08048',
            'latitud' => 39.927200,
            'longitud' => 9.658300,
            'galeria_fotos' => [
                // Hero principal: vista mar Cerdeña
                'https://images.unsplash.com/photo-1602002418082-a4443e081dd1?w=2000&q=85&auto=format',
                // Habitación luminosa B&B
                'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1600&q=85&auto=format',
                // Costa de Cerdeña / Arbatax
                'https://images.unsplash.com/photo-1559599189-fe84dea4eb79?w=1600&q=85&auto=format',
                // Desayuno italiano
                'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=1600&q=85&auto=format',
                // Cala mediterránea aguamarina
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=85&auto=format',
                // Detalle exterior mediterráneo
                'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1600&q=85&auto=format',
                // Habitación con terraza
                'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=1600&q=85&auto=format',
            ],
            'publicado' => true,
        ];

        // Servicios traducidos
        $services = [
            'it' => [
                ['nombre' => 'Spiagge a 5 minuti', 'descripcion' => 'Riva di Ponente, Porto Frailis e San Gemiliano a passeggio.'],
                ['nombre' => 'Aria condizionata', 'descripcion' => 'In tutte le cinque camere, anche d\'estate.'],
                ['nombre' => 'Wi-Fi gratuito', 'descripcion' => 'Connessione veloce in tutta la struttura.'],
                ['nombre' => 'Parcheggio in loco', 'descripcion' => 'Posti auto direttamente davanti al B&B.'],
                ['nombre' => 'Colazione fatta in casa', 'descripcion' => 'Dolci preparati ogni mattina da Fabiola.'],
                ['nombre' => 'Accoglienza familiare', 'descripcion' => 'Fabiola e Adriano disponibili 7/7 per consigli sul territorio.'],
            ],
            'en' => [
                ['nombre' => 'Beaches in 5 minutes', 'descripcion' => 'Riva di Ponente, Porto Frailis and San Gemiliano on foot.'],
                ['nombre' => 'Air conditioning', 'descripcion' => 'In every one of the five rooms, even in summer.'],
                ['nombre' => 'Free Wi-Fi', 'descripcion' => 'Fast connection throughout the property.'],
                ['nombre' => 'On-site parking', 'descripcion' => 'Free spots right in front of the B&B.'],
                ['nombre' => 'Homemade breakfast', 'descripcion' => 'Pastries baked every morning by Fabiola.'],
                ['nombre' => 'Family welcome', 'descripcion' => 'Fabiola and Adriano available 7/7 for local tips.'],
            ],
            'es' => [
                ['nombre' => 'Playas a 5 minutos', 'descripcion' => 'Riva di Ponente, Porto Frailis y San Gemiliano andando.'],
                ['nombre' => 'Aire acondicionado', 'descripcion' => 'En todas las habitaciones, también en verano.'],
                ['nombre' => 'Wi-Fi gratuito', 'descripcion' => 'Conexión rápida en toda la propiedad.'],
                ['nombre' => 'Parking en el alojamiento', 'descripcion' => 'Plazas gratuitas justo delante del B&B.'],
                ['nombre' => 'Desayuno casero', 'descripcion' => 'Repostería preparada cada mañana por Fabiola.'],
                ['nombre' => 'Trato familiar', 'descripcion' => 'Fabiola y Adriano disponibles 7/7 para recomendaciones locales.'],
            ],
            'fr' => [
                ['nombre' => 'Plages à 5 minutes', 'descripcion' => 'Riva di Ponente, Porto Frailis et San Gemiliano à pied.'],
                ['nombre' => 'Climatisation', 'descripcion' => 'Dans les cinq chambres, même en été.'],
                ['nombre' => 'Wi-Fi gratuit', 'descripcion' => 'Connexion rapide dans tout l\'établissement.'],
                ['nombre' => 'Parking sur place', 'descripcion' => 'Places gratuites juste devant le B&B.'],
                ['nombre' => 'Petit-déjeuner maison', 'descripcion' => 'Pâtisseries préparées chaque matin par Fabiola.'],
                ['nombre' => 'Accueil familial', 'descripcion' => 'Fabiola et Adriano disponibles 7/7 pour vous conseiller.'],
            ],
            'de' => [
                ['nombre' => 'Strände in 5 Minuten', 'descripcion' => 'Riva di Ponente, Porto Frailis und San Gemiliano zu Fuß erreichbar.'],
                ['nombre' => 'Klimaanlage', 'descripcion' => 'In allen fünf Zimmern, auch im Sommer.'],
                ['nombre' => 'Kostenloses WLAN', 'descripcion' => 'Schnelle Verbindung im gesamten Haus.'],
                ['nombre' => 'Parkplatz vor Ort', 'descripcion' => 'Kostenlose Stellplätze direkt vor dem B&B.'],
                ['nombre' => 'Hausgemachtes Frühstück', 'descripcion' => 'Gebäck täglich frisch von Fabiola zubereitet.'],
                ['nombre' => 'Familiäre Atmosphäre', 'descripcion' => 'Fabiola und Adriano stehen 7/7 mit Tipps zur Verfügung.'],
            ],
        ];

        $textos = [
            'it' => [
                'hero_titulo' => 'Una casa a due passi dal mare di Sardegna',
                'hero_subtitulo' => 'Un piccolo B&B di cinque camere in Viale Europa, Tortolì. Le spiagge di Arbatax e l\'Ogliastra a portata di passeggiata.',
                'descripcion' => "Acquazzurra è il piccolo B&B di Fabiola e Adriano, nel cuore di Tortolì. Cinque camere curate, una colazione fatta in casa ogni mattina e l'aria di una vacanza autentica nell'Ogliastra.\n\nLa nostra posizione è strategica: in pochi minuti a piedi si arriva alle spiagge di Riva di Ponente, Porto Frailis e San Gemiliano, simbolo del mare di Arbatax. Parcheggio davanti alla struttura, Wi-Fi veloce e una gestione familiare attenta a ogni dettaglio.",
                'meta_title' => 'Acquazzurra Guest House · B&B a Tortolì, Sardegna',
                'meta_description' => 'B&B familiare a Tortolì, cinque camere curate a 5 minuti dalle spiagge di Arbatax. Colazione fatta in casa, parcheggio, Wi-Fi gratuito.',
            ],
            'en' => [
                'hero_titulo' => 'A home steps from the Sardinian sea',
                'hero_subtitulo' => 'A small five-room B&B in Viale Europa, Tortolì. The beaches of Arbatax and Ogliastra a short walk away.',
                'descripcion' => "Acquazzurra is the small B&B run by Fabiola and Adriano, in the heart of Tortolì. Five well-kept rooms, a home-baked breakfast every morning and the feeling of a real Ogliastra holiday.\n\nThe location couldn\u{2019}t be better: a few minutes on foot bring you to Riva di Ponente, Porto Frailis and San Gemiliano, the iconic beaches of Arbatax. Parking right in front, fast Wi-Fi, and a family-run hospitality that takes care of every detail.",
                'meta_title' => 'Acquazzurra Guest House · B&B in Tortolì, Sardinia',
                'meta_description' => 'Family-run B&B in Tortolì, five rooms a 5-minute walk from the Arbatax beaches. Homemade breakfast, parking and free Wi-Fi.',
            ],
            'es' => [
                'hero_titulo' => 'Una casa a dos pasos del mar de Cerdeña',
                'hero_subtitulo' => 'Un pequeño B&B de cinco habitaciones en Viale Europa, Tortolì. Las playas de Arbatax y la Ogliastra a un paseo.',
                'descripcion' => "Acquazzurra es el pequeño B&B de Fabiola y Adriano, en el corazón de Tortolì. Cinco habitaciones cuidadas, desayuno casero cada mañana y el aire de unas vacaciones auténticas en la Ogliastra.\n\nLa ubicación es inmejorable: andando llegas en pocos minutos a las playas de Riva di Ponente, Porto Frailis y San Gemiliano, las más emblemáticas del mar de Arbatax. Parking delante del alojamiento, Wi-Fi rápido y una gestión familiar atenta a cada detalle.",
                'meta_title' => 'Acquazzurra Guest House · B&B en Tortolì, Cerdeña',
                'meta_description' => 'B&B familiar en Tortolì, cinco habitaciones a 5 minutos andando de las playas de Arbatax. Desayuno casero, parking y Wi-Fi gratuito.',
            ],
            'fr' => [
                'hero_titulo' => 'Une maison à deux pas de la mer sarde',
                'hero_subtitulo' => 'Un petit B&B de cinq chambres Viale Europa, Tortolì. Les plages d\'Arbatax et de l\'Ogliastra à quelques pas.',
                'descripcion' => "Acquazzurra est le petit B&B de Fabiola et Adriano, au cœur de Tortolì. Cinq chambres soignées, un petit-déjeuner fait maison chaque matin et l\u{2019}atmosphère d\u{2019}un vrai séjour en Ogliastra.\n\nLa situation est idéale : quelques minutes à pied suffisent pour rejoindre Riva di Ponente, Porto Frailis et San Gemiliano, les plages emblématiques d\u{2019}Arbatax. Parking devant l\u{2019}établissement, Wi-Fi rapide et une hospitalité familiale attentive aux détails.",
                'meta_title' => 'Acquazzurra Guest House · B&B à Tortolì, Sardaigne',
                'meta_description' => 'B&B familial à Tortolì, cinq chambres à 5 minutes à pied des plages d\'Arbatax. Petit-déjeuner maison, parking et Wi-Fi gratuit.',
            ],
            'de' => [
                'hero_titulo' => 'Ein Haus direkt am sardischen Meer',
                'hero_subtitulo' => 'Ein kleines B&B mit fünf Zimmern in der Viale Europa, Tortolì. Die Strände von Arbatax und der Ogliastra in Gehweite.',
                'descripcion' => "Acquazzurra ist das kleine B&B von Fabiola und Adriano, mitten im Herzen von Tortolì. Fünf gepflegte Zimmer, hausgemachtes Frühstück jeden Morgen und die Atmosphäre eines echten Urlaubs in der Ogliastra.\n\nDie Lage könnte nicht besser sein: in wenigen Gehminuten erreichen Sie Riva di Ponente, Porto Frailis und San Gemiliano, die bekanntesten Strände von Arbatax. Parkplatz direkt vor dem Haus, schnelles WLAN und eine familiäre Gastfreundschaft mit Liebe zum Detail.",
                'meta_title' => 'Acquazzurra Guest House · B&B in Tortolì, Sardinien',
                'meta_description' => 'Familiengeführtes B&B in Tortolì, fünf Zimmer in 5 Gehminuten zu den Stränden von Arbatax. Hausgemachtes Frühstück, Parkplatz und gratis WLAN.',
            ],
        ];

        // 3 planes × 5 idiomas = 15 entradas
        foreach (['basic', 'standard', 'premium'] as $plan) {
            foreach (['es', 'it', 'fr', 'de', 'en'] as $idioma) {
                HotelContent::updateOrCreate(
                    [
                        'hotel_id' => $hotel->id,
                        'plan' => $plan,
                        'idioma' => $idioma,
                    ],
                    array_merge($base, $textos[$idioma], [
                        'servicios' => $services[$idioma],
                    ])
                );
            }
        }

        $this->command->info('  Hotel demo: '.$hotel->nombre.'  ('.$hotel->dominio_demo.')');
        $this->command->info("  → https://basic.{$hotel->dominio_demo}");
        $this->command->info("  → https://standard.{$hotel->dominio_demo}");
        $this->command->info("  → https://premium.{$hotel->dominio_demo}");
    }
}

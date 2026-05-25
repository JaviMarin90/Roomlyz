<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\AmenityCategory;
use App\Models\AmenityCategoryTranslation;
use App\Models\AmenityTranslation;
use Illuminate\Database\Seeder;

/**
 * Catálogo de amenities (servicios) tipo Airbnb.
 *
 * Estructura: categorías → items dentro. Cada item tiene un SVG inline
 * (path d="...") y 5 traducciones (es/it/fr/de/en).
 *
 * Idempotente: usa firstOrCreate / updateOrCreate.
 */
class AmenitiesCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // SVGs minimalistas estilo Lucide (path data simplificado)
        $svg = [
            'eye' => 'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
            'tree' => 'M12 22v-4 M12 18l-4-4h8l-4-4 M12 10l-4-4h8l-4-4 M9 22h6',
            'pool' => 'M2 20h20 M2 17h20 M5 14V4h4v10 M15 14V4h4v10 M9 9h6',
            'bath' => 'M9 6a3 3 0 0 1 6 0v4 M5 10h14 M5 10v4a4 4 0 0 0 4 4h6a4 4 0 0 0 4-4v-4 M7 18l-1 3 M17 18l1 3',
            'shower' => 'M4 4l16 16 M14 4l-3 3 M16 6l3-3 M13 11l-3 3 M11 13l3 3 M3 21l18-18',
            'wifi' => 'M5 13a10 10 0 0 1 14 0 M8 17a5 5 0 0 1 8 0 M12 21h.01 M2 9a15 15 0 0 1 20 0',
            'tv' => 'M2 6h20v12H2z M7 22h10 M12 18v4',
            'sound' => 'M3 18v-6a9 9 0 0 1 18 0v6 M21 19a2 2 0 0 1-2 2h-1v-7h3v5 M3 19a2 2 0 0 0 2 2h1v-7H3v5',
            'kitchen' => 'M3 3h18v18H3z M3 9h18 M9 21V9 M14 5h2 M14 7h2',
            'fridge' => 'M5 2h14v20H5z M5 10h14 M8 6h.01 M8 14h.01',
            'coffee' => 'M2 8h16v8a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z M18 8h2a2 2 0 1 1 0 4h-2 M6 1v3 M10 1v3 M14 1v3',
            'oven' => 'M3 3h18v18H3z M3 9h18 M7 14v3 M11 14v3 M15 14v3',
            'parking' => 'M5 3h9a5 5 0 0 1 0 10h-4v8H5V3z M10 7h4a1 1 0 0 1 0 2h-4V7z',
            'ac' => 'M5 12h14 M6 5h12 M6 19h12 M9 5l-2 2 M15 5l2 2 M9 19l-2-2 M15 19l2-2 M12 8v8',
            'heating' => 'M9 22V12a3 3 0 1 1 6 0v10 M12 22v-7 M9 7s.5-3 3-3 3 3 3 3-.5 3-3 3-3-3-3-3z',
            'fireplace' => 'M4 21h16 M6 21V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13 M9 15s1-2 3-2 3 2 3 2 M12 10v3',
            'smoke' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M3 21c2-3 4-4 9-4s7 1 9 4 M9 8h.01 M15 8h.01 M12 6v.01',
            'extinguisher' => 'M12 2v2 M10 4h4 M9 6h6v2H9z M9 8a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-8a3 3 0 0 0-3-3 M16 11h4 M16 14h4',
            'firstaid' => 'M3 7h18v14H3z M12 11v6 M9 14h6 M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2',
            'workspace' => 'M3 3h18v12H3z M3 21h18 M8 15v6 M16 15v6 M9 21h6',
            'bed' => 'M3 18V8h10a4 4 0 0 1 4 4v6 M3 14h18 M3 21v-3 M21 21v-3 M7 11h2',
            'washer' => 'M5 3h14v18H5z M9 7h.01 M13 7h.01 M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
            'dryer' => 'M5 3h14v18H5z M9 7h.01 M13 7h.01 M9 13a3 3 0 0 1 6 0 3 3 0 0 0 0 0 3 3 0 0 0-6 0z',
            'iron' => 'M4 17l-1-3a9 9 0 0 1 9-9h8v7H4z M4 17h16v2H4z',
            'hanger' => 'M12 4a2 2 0 1 0 0 4l-9 11h18L12 8',
            'towels' => 'M4 4h16v6H4z M4 12h16v8H4z M8 8h.01 M16 8h.01',
            'soap' => 'M9 4h6v4H9z M7 8h10v12H7z M9 12h6 M9 16h6',
            'hairdryer' => 'M4 8c0-3 4-5 8-5s8 2 8 5-4 5-8 5h-4l-4 4v-9z M14 8h.01',
            'baby' => 'M9 8a3 3 0 1 0 6 0 3 3 0 0 0-6 0z M5 21v-3a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v3 M9 6l-2-3 M15 6l2-3',
            'crib' => 'M3 9V5h18v4 M3 21h18 M5 9v12 M19 9v12 M3 12h18 M3 15h18 M3 18h18',
            'highchair' => 'M9 9h6v6H9z M10 15v6 M14 15v6 M11 9V3h2v6',
            'playarea' => 'M4 20l4-4 4 4 4-4 4 4 M4 12s2-4 8-4 8 4 8 4 M12 4v4 M9 6h6',
            'pets' => 'M11 5a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M19 5a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M5 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M19 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M12 22c-4 0-6-2-6-5s3-5 6-5 6 2 6 5-2 5-6 5z',
            'smoking' => 'M3 16h18v3H3z M3 14h12v2H3z M17 7v7 M19 5v9 M21 7v7',
            'longstay' => 'M3 4h18v18H3z M3 10h18 M8 15h.01 M12 15h.01 M16 15h.01 M8 19h.01 M12 19h.01 M16 19h.01',
            'keypad' => 'M5 3h14v18H5z M9 7h.01 M13 7h.01 M9 11h.01 M13 11h.01 M9 15h.01 M13 15h.01',
            'beach' => 'M12 22v-7 M8 15s2-3 4-3 4 3 4 3 M2 22c0-2 4-3 10-3s10 1 10 3 M14 7a4 4 0 1 0-8 0',
            'mountain' => 'M2 22l8-14 6 10 3-5 3 9z',
            'garden' => 'M12 22v-9 M5 11s2-7 7-7 7 7 7 7v0a4 4 0 0 1-7 2 4 4 0 0 1-7-2z',
            'balcony' => 'M3 18v-6h18v6 M3 21h18 M7 18V8 M12 18V8 M17 18V8 M3 8h18',
            'terrace' => 'M3 21h18 M5 21v-9h14v9 M9 21v-5h6v5 M5 12V8h14v4',
            'bbq' => 'M5 11h14 M5 11v3a4 4 0 0 0 4 4h6a4 4 0 0 0 4-4v-3 M9 18l-1 3 M15 18l1 3 M9 7v4 M12 5v6 M15 7v4',
            'hammock' => 'M3 12c4-3 14-3 18 0 M3 12h18 M5 12v3 M19 12v3',
            'gameroom' => 'M6 9h.01 M6 13h.01 M6 17h.01 M18 9h.01 M18 13h.01 M18 17h.01 M2 7h20v14H2z M12 7v14',
            'books' => 'M4 4h6v16H4z M14 4h6v16h-6z M10 4l4 16',
            'pingpong' => 'M5 12a7 7 0 1 0 14 0 7 7 0 0 0-14 0z M14 9l5 5 M8 12h.01',
        ];

        // Estructura del catálogo: categoría => [items con traducciones]
        $catalog = [
            'views' => [
                'icon' => 'eye',
                'labels' => ['es' => 'Vistas', 'it' => 'Viste', 'fr' => 'Vues', 'de' => 'Aussicht', 'en' => 'Views'],
                'items' => [
                    'panoramic_views' => ['icon' => 'eye', 'labels' => ['es' => 'Vistas panorámicas', 'it' => 'Vista panoramica', 'fr' => 'Vue panoramique', 'de' => 'Panoramablick', 'en' => 'Panoramic views']],
                    'garden_views' => ['icon' => 'tree', 'labels' => ['es' => 'Vistas al jardín', 'it' => 'Vista sul giardino', 'fr' => 'Vue sur jardin', 'de' => 'Gartenblick', 'en' => 'Garden views']],
                    'pool_views' => ['icon' => 'pool', 'labels' => ['es' => 'Vistas a la piscina', 'it' => 'Vista piscina', 'fr' => 'Vue sur piscine', 'de' => 'Poolblick', 'en' => 'Pool views']],
                    'sea_views' => ['icon' => 'eye', 'labels' => ['es' => 'Vistas al mar', 'it' => 'Vista mare', 'fr' => 'Vue sur la mer', 'de' => 'Meerblick', 'en' => 'Sea views']],
                    'mountain_views' => ['icon' => 'mountain', 'labels' => ['es' => 'Vistas a la montaña', 'it' => 'Vista montagna', 'fr' => 'Vue montagne', 'de' => 'Bergblick', 'en' => 'Mountain views']],
                ],
            ],
            'bathroom' => [
                'icon' => 'bath',
                'labels' => ['es' => 'Baño', 'it' => 'Bagno', 'fr' => 'Salle de bain', 'de' => 'Badezimmer', 'en' => 'Bathroom'],
                'items' => [
                    'bathtub' => ['icon' => 'bath', 'labels' => ['es' => 'Bañera', 'it' => 'Vasca da bagno', 'fr' => 'Baignoire', 'de' => 'Badewanne', 'en' => 'Bathtub']],
                    'hairdryer' => ['icon' => 'hairdryer', 'labels' => ['es' => 'Secador de pelo', 'it' => 'Asciugacapelli', 'fr' => 'Sèche-cheveux', 'de' => 'Föhn', 'en' => 'Hair dryer']],
                    'shampoo' => ['icon' => 'soap', 'labels' => ['es' => 'Champú', 'it' => 'Shampoo', 'fr' => 'Shampooing', 'de' => 'Shampoo', 'en' => 'Shampoo']],
                    'shower_gel' => ['icon' => 'soap', 'labels' => ['es' => 'Gel de ducha', 'it' => 'Bagnoschiuma', 'fr' => 'Gel douche', 'de' => 'Duschgel', 'en' => 'Shower gel']],
                    'hot_water' => ['icon' => 'shower', 'labels' => ['es' => 'Agua caliente', 'it' => 'Acqua calda', 'fr' => 'Eau chaude', 'de' => 'Warmes Wasser', 'en' => 'Hot water']],
                    'outdoor_shower' => ['icon' => 'shower', 'labels' => ['es' => 'Ducha exterior', 'it' => 'Doccia esterna', 'fr' => 'Douche extérieure', 'de' => 'Außendusche', 'en' => 'Outdoor shower']],
                    'bidet' => ['icon' => 'bath', 'labels' => ['es' => 'Bidé', 'it' => 'Bidet', 'fr' => 'Bidet', 'de' => 'Bidet', 'en' => 'Bidet']],
                ],
            ],
            'bedroom' => [
                'icon' => 'bed',
                'labels' => ['es' => 'Dormitorio y lavandería', 'it' => 'Camera e lavanderia', 'fr' => 'Chambre et buanderie', 'de' => 'Schlafzimmer & Wäscherei', 'en' => 'Bedroom & laundry'],
                'items' => [
                    'washer' => ['icon' => 'washer', 'labels' => ['es' => 'Lavadora', 'it' => 'Lavatrice', 'fr' => 'Lave-linge', 'de' => 'Waschmaschine', 'en' => 'Washer']],
                    'dryer' => ['icon' => 'dryer', 'labels' => ['es' => 'Secadora', 'it' => 'Asciugatrice', 'fr' => 'Sèche-linge', 'de' => 'Trockner', 'en' => 'Dryer']],
                    'iron' => ['icon' => 'iron', 'labels' => ['es' => 'Plancha', 'it' => 'Ferro da stiro', 'fr' => 'Fer à repasser', 'de' => 'Bügeleisen', 'en' => 'Iron']],
                    'hangers' => ['icon' => 'hanger', 'labels' => ['es' => 'Perchas', 'it' => 'Grucce', 'fr' => 'Cintres', 'de' => 'Kleiderbügel', 'en' => 'Hangers']],
                    'linens' => ['icon' => 'towels', 'labels' => ['es' => 'Ropa de cama', 'it' => 'Biancheria da letto', 'fr' => 'Linge de lit', 'de' => 'Bettwäsche', 'en' => 'Bed linen']],
                    'towels' => ['icon' => 'towels', 'labels' => ['es' => 'Toallas', 'it' => 'Asciugamani', 'fr' => 'Serviettes', 'de' => 'Handtücher', 'en' => 'Towels']],
                    'blackout_curtains' => ['icon' => 'bed', 'labels' => ['es' => 'Cortinas opacas', 'it' => 'Tende oscuranti', 'fr' => 'Rideaux occultants', 'de' => 'Verdunkelungsvorhänge', 'en' => 'Blackout curtains']],
                ],
            ],
            'kitchen' => [
                'icon' => 'kitchen',
                'labels' => ['es' => 'Cocina y comedor', 'it' => 'Cucina e sala da pranzo', 'fr' => 'Cuisine et salle à manger', 'de' => 'Küche & Esszimmer', 'en' => 'Kitchen & dining'],
                'items' => [
                    'kitchen' => ['icon' => 'kitchen', 'labels' => ['es' => 'Cocina equipada', 'it' => 'Cucina attrezzata', 'fr' => 'Cuisine équipée', 'de' => 'Voll ausgestattete Küche', 'en' => 'Equipped kitchen']],
                    'fridge' => ['icon' => 'fridge', 'labels' => ['es' => 'Frigorífico', 'it' => 'Frigorifero', 'fr' => 'Réfrigérateur', 'de' => 'Kühlschrank', 'en' => 'Refrigerator']],
                    'microwave' => ['icon' => 'oven', 'labels' => ['es' => 'Microondas', 'it' => 'Microonde', 'fr' => 'Micro-ondes', 'de' => 'Mikrowelle', 'en' => 'Microwave']],
                    'oven' => ['icon' => 'oven', 'labels' => ['es' => 'Horno', 'it' => 'Forno', 'fr' => 'Four', 'de' => 'Ofen', 'en' => 'Oven']],
                    'dishwasher' => ['icon' => 'kitchen', 'labels' => ['es' => 'Lavavajillas', 'it' => 'Lavastoviglie', 'fr' => 'Lave-vaisselle', 'de' => 'Geschirrspüler', 'en' => 'Dishwasher']],
                    'coffee_maker' => ['icon' => 'coffee', 'labels' => ['es' => 'Cafetera', 'it' => 'Macchina del caffè', 'fr' => 'Cafetière', 'de' => 'Kaffeemaschine', 'en' => 'Coffee maker']],
                    'kettle' => ['icon' => 'coffee', 'labels' => ['es' => 'Hervidor de agua', 'it' => 'Bollitore', 'fr' => 'Bouilloire', 'de' => 'Wasserkocher', 'en' => 'Kettle']],
                    'cooking_basics' => ['icon' => 'kitchen', 'labels' => ['es' => 'Utensilios básicos', 'it' => 'Utensili da cucina', 'fr' => 'Ustensiles de cuisine', 'de' => 'Grundausstattung Küche', 'en' => 'Cooking basics']],
                    'dishes_silverware' => ['icon' => 'kitchen', 'labels' => ['es' => 'Platos y cubiertos', 'it' => 'Stoviglie e posate', 'fr' => 'Vaisselle et couverts', 'de' => 'Geschirr & Besteck', 'en' => 'Dishes and silverware']],
                    'dining_table' => ['icon' => 'kitchen', 'labels' => ['es' => 'Mesa de comedor', 'it' => 'Tavolo da pranzo', 'fr' => 'Table à manger', 'de' => 'Esstisch', 'en' => 'Dining table']],
                ],
            ],
            'entertainment' => [
                'icon' => 'tv',
                'labels' => ['es' => 'Ocio', 'it' => 'Intrattenimento', 'fr' => 'Loisirs', 'de' => 'Unterhaltung', 'en' => 'Entertainment'],
                'items' => [
                    'tv' => ['icon' => 'tv', 'labels' => ['es' => 'Televisión', 'it' => 'TV', 'fr' => 'Télévision', 'de' => 'Fernseher', 'en' => 'TV']],
                    'sound_system' => ['icon' => 'sound', 'labels' => ['es' => 'Equipo de sonido', 'it' => 'Impianto audio', 'fr' => 'Système audio', 'de' => 'Soundsystem', 'en' => 'Sound system']],
                    'board_games' => ['icon' => 'gameroom', 'labels' => ['es' => 'Juegos de mesa', 'it' => 'Giochi da tavolo', 'fr' => 'Jeux de société', 'de' => 'Brettspiele', 'en' => 'Board games']],
                    'books' => ['icon' => 'books', 'labels' => ['es' => 'Libros y material de lectura', 'it' => 'Libri', 'fr' => 'Livres', 'de' => 'Bücher', 'en' => 'Books']],
                    'pingpong' => ['icon' => 'pingpong', 'labels' => ['es' => 'Mesa de ping-pong', 'it' => 'Ping pong', 'fr' => 'Ping-pong', 'de' => 'Tischtennis', 'en' => 'Ping-pong table']],
                ],
            ],
            'family' => [
                'icon' => 'baby',
                'labels' => ['es' => 'Familiares', 'it' => 'Famiglia', 'fr' => 'Famille', 'de' => 'Familie', 'en' => 'Family'],
                'items' => [
                    'crib' => ['icon' => 'crib', 'labels' => ['es' => 'Cuna', 'it' => 'Culla', 'fr' => 'Lit bébé', 'de' => 'Babybett', 'en' => 'Crib']],
                    'high_chair' => ['icon' => 'highchair', 'labels' => ['es' => 'Trona', 'it' => 'Seggiolone', 'fr' => 'Chaise haute', 'de' => 'Hochstuhl', 'en' => 'High chair']],
                    'kids_books_toys' => ['icon' => 'baby', 'labels' => ['es' => 'Libros y juguetes para niños', 'it' => 'Libri e giochi per bambini', 'fr' => 'Livres et jouets enfants', 'de' => 'Bücher & Spielzeug für Kinder', 'en' => 'Books and toys for kids']],
                    'playground' => ['icon' => 'playarea', 'labels' => ['es' => 'Parque infantil', 'it' => 'Area giochi bambini', 'fr' => 'Aire de jeux', 'de' => 'Spielplatz', 'en' => 'Outdoor playground']],
                ],
            ],
            'heating' => [
                'icon' => 'heating',
                'labels' => ['es' => 'Calefacción y climatización', 'it' => 'Riscaldamento e climatizzazione', 'fr' => 'Chauffage et climatisation', 'de' => 'Heizung & Klima', 'en' => 'Heating & cooling'],
                'items' => [
                    'air_conditioning' => ['icon' => 'ac', 'labels' => ['es' => 'Aire acondicionado', 'it' => 'Aria condizionata', 'fr' => 'Climatisation', 'de' => 'Klimaanlage', 'en' => 'Air conditioning']],
                    'central_heating' => ['icon' => 'heating', 'labels' => ['es' => 'Calefacción central', 'it' => 'Riscaldamento centralizzato', 'fr' => 'Chauffage central', 'de' => 'Zentralheizung', 'en' => 'Central heating']],
                    'fireplace' => ['icon' => 'fireplace', 'labels' => ['es' => 'Chimenea interior', 'it' => 'Camino', 'fr' => 'Cheminée', 'de' => 'Kamin', 'en' => 'Indoor fireplace']],
                ],
            ],
            'safety' => [
                'icon' => 'extinguisher',
                'labels' => ['es' => 'Seguridad', 'it' => 'Sicurezza', 'fr' => 'Sécurité', 'de' => 'Sicherheit', 'en' => 'Safety'],
                'items' => [
                    'smoke_alarm' => ['icon' => 'smoke', 'labels' => ['es' => 'Detector de humo', 'it' => 'Rilevatore di fumo', 'fr' => 'Détecteur de fumée', 'de' => 'Rauchmelder', 'en' => 'Smoke alarm']],
                    'extinguisher' => ['icon' => 'extinguisher', 'labels' => ['es' => 'Extintor', 'it' => 'Estintore', 'fr' => 'Extincteur', 'de' => 'Feuerlöscher', 'en' => 'Fire extinguisher']],
                    'first_aid_kit' => ['icon' => 'firstaid', 'labels' => ['es' => 'Botiquín', 'it' => 'Kit pronto soccorso', 'fr' => 'Trousse de secours', 'de' => 'Erste-Hilfe-Set', 'en' => 'First aid kit']],
                ],
            ],
            'internet_office' => [
                'icon' => 'wifi',
                'labels' => ['es' => 'Internet y oficina', 'it' => 'Internet e ufficio', 'fr' => 'Internet et bureau', 'de' => 'Internet & Büro', 'en' => 'Internet & office'],
                'items' => [
                    'wifi' => ['icon' => 'wifi', 'labels' => ['es' => 'Wi-Fi', 'it' => 'Wi-Fi', 'fr' => 'Wi-Fi', 'de' => 'WLAN', 'en' => 'Wi-Fi']],
                    'workspace' => ['icon' => 'workspace', 'labels' => ['es' => 'Zona para trabajar', 'it' => 'Spazio di lavoro', 'fr' => 'Espace de travail', 'de' => 'Arbeitsbereich', 'en' => 'Dedicated workspace']],
                ],
            ],
            'outdoor' => [
                'icon' => 'garden',
                'labels' => ['es' => 'Exterior', 'it' => 'Esterno', 'fr' => 'Extérieur', 'de' => 'Außenbereich', 'en' => 'Outdoor'],
                'items' => [
                    'private_pool' => ['icon' => 'pool', 'labels' => ['es' => 'Piscina privada', 'it' => 'Piscina privata', 'fr' => 'Piscine privée', 'de' => 'Privater Pool', 'en' => 'Private pool']],
                    'garden' => ['icon' => 'garden', 'labels' => ['es' => 'Jardín', 'it' => 'Giardino', 'fr' => 'Jardin', 'de' => 'Garten', 'en' => 'Garden']],
                    'balcony' => ['icon' => 'balcony', 'labels' => ['es' => 'Balcón', 'it' => 'Balcone', 'fr' => 'Balcon', 'de' => 'Balkon', 'en' => 'Balcony']],
                    'terrace' => ['icon' => 'terrace', 'labels' => ['es' => 'Terraza', 'it' => 'Terrazza', 'fr' => 'Terrasse', 'de' => 'Terrasse', 'en' => 'Terrace']],
                    'bbq' => ['icon' => 'bbq', 'labels' => ['es' => 'Barbacoa', 'it' => 'Barbecue', 'fr' => 'Barbecue', 'de' => 'Grill', 'en' => 'BBQ grill']],
                    'outdoor_dining' => ['icon' => 'bbq', 'labels' => ['es' => 'Comedor exterior', 'it' => 'Pranzo all\'aperto', 'fr' => 'Repas extérieur', 'de' => 'Essbereich draußen', 'en' => 'Outdoor dining']],
                    'sunbeds' => ['icon' => 'hammock', 'labels' => ['es' => 'Tumbonas', 'it' => 'Lettini', 'fr' => 'Transats', 'de' => 'Sonnenliegen', 'en' => 'Sun loungers']],
                    'hammock' => ['icon' => 'hammock', 'labels' => ['es' => 'Hamaca', 'it' => 'Amaca', 'fr' => 'Hamac', 'de' => 'Hängematte', 'en' => 'Hammock']],
                ],
            ],
            'parking' => [
                'icon' => 'parking',
                'labels' => ['es' => 'Aparcamiento', 'it' => 'Parcheggio', 'fr' => 'Parking', 'de' => 'Parkplatz', 'en' => 'Parking'],
                'items' => [
                    'free_parking_property' => ['icon' => 'parking', 'labels' => ['es' => 'Aparcamiento gratuito en la propiedad', 'it' => 'Parcheggio gratuito in struttura', 'fr' => 'Parking gratuit sur place', 'de' => 'Kostenloser Parkplatz', 'en' => 'Free parking on premises']],
                    'free_parking_street' => ['icon' => 'parking', 'labels' => ['es' => 'Aparcamiento gratuito en la calle', 'it' => 'Parcheggio gratuito in strada', 'fr' => 'Parking gratuit en rue', 'de' => 'Kostenlose Parkplätze auf der Straße', 'en' => 'Free street parking']],
                ],
            ],
            'location' => [
                'icon' => 'beach',
                'labels' => ['es' => 'Ubicación', 'it' => 'Posizione', 'fr' => 'Emplacement', 'de' => 'Lage', 'en' => 'Location features'],
                'items' => [
                    'beachfront' => ['icon' => 'beach', 'labels' => ['es' => 'Junto al mar', 'it' => 'In riva al mare', 'fr' => 'Bord de mer', 'de' => 'Direkt am Meer', 'en' => 'Beachfront']],
                    'beach_access' => ['icon' => 'beach', 'labels' => ['es' => 'Acceso a la playa', 'it' => 'Accesso alla spiaggia', 'fr' => 'Accès à la plage', 'de' => 'Strandzugang', 'en' => 'Beach access']],
                    'private_entrance' => ['icon' => 'keypad', 'labels' => ['es' => 'Entrada privada', 'it' => 'Ingresso privato', 'fr' => 'Entrée privée', 'de' => 'Privater Eingang', 'en' => 'Private entrance']],
                ],
            ],
            'services' => [
                'icon' => 'longstay',
                'labels' => ['es' => 'Servicios', 'it' => 'Servizi', 'fr' => 'Services', 'de' => 'Services', 'en' => 'Services'],
                'items' => [
                    'pets_allowed' => ['icon' => 'pets', 'labels' => ['es' => 'Se admiten mascotas', 'it' => 'Animali ammessi', 'fr' => 'Animaux acceptés', 'de' => 'Haustiere erlaubt', 'en' => 'Pets allowed']],
                    'smoking_allowed' => ['icon' => 'smoking', 'labels' => ['es' => 'Permitido fumar', 'it' => 'Si può fumare', 'fr' => 'Fumeurs acceptés', 'de' => 'Rauchen erlaubt', 'en' => 'Smoking allowed']],
                    'long_stays' => ['icon' => 'longstay', 'labels' => ['es' => 'Estancias largas (28+ días)', 'it' => 'Soggiorni lunghi (28+ giorni)', 'fr' => 'Longs séjours (28+ jours)', 'de' => 'Langzeitaufenthalte (28+ Tage)', 'en' => 'Long stays (28+ days)']],
                    'self_checkin' => ['icon' => 'keypad', 'labels' => ['es' => 'Auto check-in con cerradura electrónica', 'it' => 'Check-in autonomo', 'fr' => 'Arrivée autonome', 'de' => 'Selbst-Check-in', 'en' => 'Self check-in']],
                    'luggage_dropoff' => ['icon' => 'longstay', 'labels' => ['es' => 'Custodia de equipaje', 'it' => 'Deposito bagagli', 'fr' => 'Dépôt des bagages', 'de' => 'Gepäckaufbewahrung', 'en' => 'Luggage drop-off allowed']],
                ],
            ],
        ];

        // Persistir
        $orden = 10;
        $itemOrden = 10;
        foreach ($catalog as $catSlug => $cat) {
            $category = AmenityCategory::updateOrCreate(
                ['slug' => $catSlug],
                ['orden' => $orden, 'icon_svg' => $svg[$cat['icon']] ?? null],
            );
            foreach ($cat['labels'] as $loc => $label) {
                AmenityCategoryTranslation::updateOrCreate(
                    ['amenity_category_id' => $category->id, 'idioma' => $loc],
                    ['label' => $label],
                );
            }
            $orden += 10;

            foreach ($cat['items'] as $itemSlug => $item) {
                $amenity = Amenity::updateOrCreate(
                    ['slug' => $itemSlug],
                    [
                        'category' => $catSlug,
                        'icon_svg' => $svg[$item['icon']] ?? null,
                        'orden' => $itemOrden,
                        'activo' => true,
                    ],
                );
                foreach ($item['labels'] as $loc => $label) {
                    AmenityTranslation::updateOrCreate(
                        ['amenity_id' => $amenity->id, 'idioma' => $loc],
                        ['label' => $label],
                    );
                }
                $itemOrden += 10;
            }
        }

        $this->command->info('  Catálogo de amenities: '.Amenity::count().' items en '.AmenityCategory::count().' categorías.');
    }
}

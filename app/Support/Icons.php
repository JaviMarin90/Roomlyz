<?php

namespace App\Support;

/**
 * Catálogo de iconos SVG de línea (estilo Lucide) para las plantillas de hotel.
 *
 * Todos comparten viewBox 0 0 24 24, fill:none y stroke:currentColor, de forma
 * que el color se controla por CSS (el del icono del logo, el dorado del hero,
 * el verde de las tarjetas de características, etc.).
 *
 * - AMENITY_KEYS: iconos que el hotel puede elegir para hero_features y features.
 * - LOGO_KEYS:    subconjunto pensado como marca/logotipo cuando no hay imagen.
 */
class Icons
{
    /** Iconos disponibles en los selects de características del panel. */
    public const AMENITY_KEYS = [
        'bed', 'shower', 'bathtub', 'wifi', 'parking', 'pool', 'garden', 'beach',
        'mountains', 'house', 'table-tennis', 'playground', 'bbq', 'ac', 'heating',
        'kitchen', 'tv', 'washer', 'pets', 'terrace', 'sun', 'key', 'coffee',
        'fireplace', 'elevator', 'accessible', 'view', 'location', 'wine', 'users',
        'star', 'ruler',
    ];

    /** Iconos pensados como logotipo/marca cuando el hotel no sube imagen. */
    public const LOGO_KEYS = [
        'flower', 'leaf', 'palm', 'wave', 'house', 'mountains', 'key', 'sun',
        'anchor', 'building', 'star',
    ];

    /**
     * name => contenido interno del <svg> (paths, circles…).
     */
    private const MAP = [
        // --- Alojamiento / habitaciones ---
        'bed' => '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M2 17h20"/><path d="M6 10V7a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v3"/><path d="M2 20v-2M22 20v-2"/>',
        'shower' => '<path d="m4 4 3 3"/><path d="M13.5 6.5a4.95 4.95 0 0 0-7 7"/><path d="M15 5 5.5 14.5"/><path d="M11 19v.01M14 16v.01M17 13v.01M8 21v.01M14 21v.01M20 13v.01"/>',
        'bathtub' => '<path d="M8 6 6 4a1.5 1.5 0 0 0-2.5 1V14"/><path d="M3 14h18a1 1 0 0 1 1 1 5 5 0 0 1-5 5H7a5 5 0 0 1-5-5 1 1 0 0 1 1-1Z"/><path d="M7 6h.01M6 20l-1 2M19 20l1 2"/>',
        'house' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        'kitchen' => '<path d="M7 2v8a2 2 0 0 0 2 2 2 2 0 0 0 2-2V2M9 2v20"/><path d="M16 2c-1.7 0-3 2.2-3 5s1.3 4.2 3 4.2V22"/>',
        'tv' => '<rect x="3" y="5" width="18" height="13" rx="2"/><path d="M8 21h8M12 18v3"/>',
        'washer' => '<rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="13" r="4"/><path d="M8 6h.01M11 6h.01"/>',
        'fireplace' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M8 21v-4a4 4 0 0 1 8 0v4"/><path d="M12 9c1.3 1 1.3 2.2 0 3.2-1.5-1-1.5-2.2 0-3.2Z"/>',
        'elevator' => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M12 3v18M9 9l-1.5 2h3zM15 15l1.5-2h-3z"/>',

        // --- Baño / clima ---
        'ac' => '<rect x="3" y="6" width="18" height="6" rx="1"/><path d="M6 9h.01M9 9h.01M12 9h.01"/><path d="M7 15a2 2 0 0 0 2 2M12 14v4M17 15a2 2 0 0 1-2 2"/>',
        'heating' => '<path d="M12 2C9 6 7.5 8.5 7.5 12a4.5 4.5 0 0 0 9 0c0-1.4-.5-2.7-1.4-3.7.1 1.5-.9 2.2-1.6 2.2.6-2.6-.7-5.7-1.5-8.5Z"/>',

        // --- Exterior ---
        'pool' => '<path d="M2 17c1.6 0 1.6-1.2 3.2-1.2S6.8 17 8.4 17s1.6-1.2 3.2-1.2S13.2 17 14.8 17s1.6-1.2 3.2-1.2S19.6 17 21.2 17"/><path d="M2 21c1.6 0 1.6-1.2 3.2-1.2S6.8 21 8.4 21s1.6-1.2 3.2-1.2S13.2 21 14.8 21s1.6-1.2 3.2-1.2S19.6 21 21.2 21"/><path d="M8 13V6a2 2 0 0 1 4 0v7M8 9.5h4"/>',
        'garden' => '<path d="M7 21h10M12 21V9"/><path d="M12 9C12 6 9.5 4 6.5 5 5.5 8 8 10.5 12 9Z"/><path d="M12 11.5c0-2.6 2.5-4.5 5.5-3.5 1 2.7-1.5 4.8-5.5 3.5Z"/>',
        'beach' => '<path d="M22 12a10 10 0 0 0-20 0Z"/><path d="M12 12v8a2 2 0 0 0 4 0"/><path d="M12 4v-1"/>',
        'mountains' => '<path d="m8 4 5 9 3-3 5 11H3z"/>',
        'view' => '<path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'terrace' => '<path d="M3 21h18M4 11l8-6 8 6M6 21V11M18 21V11M10 21v-4h4v4"/>',
        'bbq' => '<path d="M5 8h14l-1.6 6.2A4 4 0 0 1 13.5 17h-3A4 4 0 0 1 6.6 14.2L5 8Z"/><path d="M8.5 17 7 22M15.5 17 17 22"/><path d="M9.5 4.5c0 1-1 1.2-1 2M12 3.5c0 1-1 1.2-1 2M14.5 4.5c0 1-1 1.2-1 2"/>',
        'table-tennis' => '<circle cx="9.5" cy="9.5" r="6"/><circle cx="9.5" cy="9.5" r="1.4"/><path d="m14 14 6 6"/>',
        'playground' => '<circle cx="12" cy="4.5" r="2"/><path d="M12 6.5v6M9 21l3-8 3 8M7.5 11h9"/>',
        'pets' => '<ellipse cx="12" cy="15.5" rx="4.5" ry="3.5"/><circle cx="6" cy="11" r="1.6"/><circle cx="10" cy="8" r="1.6"/><circle cx="14" cy="8" r="1.6"/><circle cx="18" cy="11" r="1.6"/>',

        // --- Servicios ---
        'wifi' => '<path d="M12 20h.01"/><path d="M2 8.8a15 15 0 0 1 20 0"/><path d="M5 12.3a10 10 0 0 1 14 0"/><path d="M8.5 15.8a5 5 0 0 1 7 0"/>',
        'parking' => '<path d="M19 17h2a1 1 0 0 0 1-1v-3c0-.9-.6-1.7-1.5-1.9L18 10s-1.3-1.4-2.2-2.3a2.5 2.5 0 0 0-1.8-.7H5a1.5 1.5 0 0 0-1.4.9l-1.4 3A3.7 3.7 0 0 0 2 12v4a1 1 0 0 0 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5.5 5.5l1.4 1.4M17.1 17.1l1.4 1.4M18.5 5.5l-1.4 1.4M6.9 17.1l-1.4 1.4"/>',
        'key' => '<circle cx="7.5" cy="15.5" r="5"/><path d="m11 12 9-9M16.5 7.5l3 3"/>',
        'coffee' => '<path d="M16 8h2a3 3 0 0 1 0 6h-1"/><path d="M3 8h13v6a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Z"/><path d="M6 2v2.5M10 2v2.5M14 2v2.5M3 21h14"/>',
        'wine' => '<path d="M8 22h8M12 15v7"/><path d="M7 3h10l-.8 6.5A4.2 4.2 0 0 1 12 13a4.2 4.2 0 0 1-4.2-3.5L7 3Z"/>',
        'accessible' => '<circle cx="12" cy="4" r="1.6"/><path d="M11 6.5v5h4l2.5 5.5M11 9h3"/><path d="M15 13.5A5 5 0 1 1 8 16.5"/>',

        // --- Genéricos / contacto ---
        'location' => '<path d="M12 21s-6-5.7-6-10.5A6 6 0 0 1 18 10.5C18 15.3 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.4"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.08 4.18 2 2 0 0 1 4.07 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'users' => '<path d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19"/><circle cx="10" cy="8" r="3.2"/><path d="M20 19v-1.5a3.5 3.5 0 0 0-2.6-3.4M16 5.2a3.2 3.2 0 0 1 0 6"/>',
        'star' => '<path d="m12 3 2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.9 6.6 19.5l1.2-6-4.5-4.2 6.1-.7z"/>',
        'ruler' => '<path d="M5 3h4v18H5zM5 7h2M5 11h3M5 15h2"/><path d="M9 8h11a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H9M13 9v2M17 9v2"/>',

        // --- Logotipo / marca ---
        'flower' => '<circle cx="12" cy="12" r="2.4"/><path d="M12 9.6V4.5M12 14.4v5.1M9.6 12H4.5M14.4 12h5.1"/><path d="m10.2 10.2-3-3M16.8 7.2l-3 3M10.2 13.8l-3 3M16.8 16.8l-3-3"/>',
        'leaf' => '<path d="M4 20c-1-7 3-15 16-16C21 11 17 21 9 21a6 6 0 0 1-5-3Z"/><path d="M4 20C8 14 12 11 17 9"/>',
        'palm' => '<path d="M12 22V9"/><path d="M12 9c-1-2.8-4-3.8-7-2.8C6 9 9 10 12 9Z"/><path d="M12 9c1-2.8 4-3.8 7-2.8C18 9 15 10 12 9Z"/><path d="M12 9c-.4-2.8 1.5-5.3 4.5-5.3C17.3 6.5 15 9 12 9Z"/><path d="M12 9c.4-2.8-1.5-5.3-4.5-5.3C6.7 6.5 9 9 12 9Z"/>',
        'wave' => '<path d="M2 11c1.6 0 1.6-1.5 3.2-1.5S6.8 11 8.4 11s1.6-1.5 3.2-1.5S13.2 11 14.8 11s1.6-1.5 3.2-1.5S19.6 11 21.2 11"/><path d="M2 16c1.6 0 1.6-1.5 3.2-1.5S6.8 16 8.4 16s1.6-1.5 3.2-1.5S13.2 16 14.8 16s1.6-1.5 3.2-1.5S19.6 16 21.2 16"/>',
        'anchor' => '<circle cx="12" cy="5" r="2"/><path d="M12 7v13M5 12a7 7 0 0 0 14 0M3 12h4M17 12h4"/>',
        'building' => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M9 7h.01M12 7h.01M15 7h.01M9 11h.01M12 11h.01M15 11h.01M10 21v-3.5h4V21"/>',
    ];

    /**
     * Devuelve el <svg> completo del icono, o cadena vacía si no existe.
     */
    public static function svg(string $name, string $class = ''): string
    {
        $inner = self::MAP[$name] ?? null;
        if ($inner === null) {
            return '';
        }

        $classAttr = $class !== '' ? ' class="'.e($class).'"' : '';

        return '<svg'.$classAttr.' viewBox="0 0 24 24" fill="none" stroke="currentColor" '
            .'stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" '
            .'aria-hidden="true" focusable="false">'.$inner.'</svg>';
    }

    public static function exists(string $name): bool
    {
        return isset(self::MAP[$name]);
    }

    /**
     * Mapa completo name => contenido interno del SVG.
     * Útil para inyectarlo en JS y pintar previews en el panel.
     */
    public static function all(): array
    {
        return self::MAP;
    }

    /**
     * Opciones para los selects de iconos del panel: clave => etiqueta legible (ES).
     * Solo incluye los iconos pensados como características de alojamiento.
     */
    public static function amenityOptions(): array
    {
        $labels = [
            'bed' => 'Cama / Dormitorio',
            'shower' => 'Ducha / Baño',
            'bathtub' => 'Bañera',
            'wifi' => 'WiFi',
            'parking' => 'Aparcamiento',
            'pool' => 'Piscina',
            'garden' => 'Jardín',
            'beach' => 'Playa',
            'mountains' => 'Montañas',
            'house' => 'Casa',
            'table-tennis' => 'Ping-pong',
            'playground' => 'Zona infantil',
            'bbq' => 'Barbacoa',
            'ac' => 'Aire acondicionado',
            'heating' => 'Calefacción',
            'kitchen' => 'Cocina',
            'tv' => 'TV',
            'washer' => 'Lavadora',
            'pets' => 'Mascotas',
            'terrace' => 'Terraza',
            'sun' => 'Sol / Solárium',
            'key' => 'Check-in / Llave',
            'coffee' => 'Café',
            'fireplace' => 'Chimenea',
            'elevator' => 'Ascensor',
            'accessible' => 'Accesible',
            'view' => 'Vistas',
            'location' => 'Ubicación',
            'wine' => 'Bodega / Vino',
            'users' => 'Capacidad',
            'star' => 'Destacado',
            'ruler' => 'Tamaño (m²)',
        ];

        // Garantiza que solo devolvemos claves que existen realmente en el mapa.
        $out = [];
        foreach (self::AMENITY_KEYS as $key) {
            $out[$key] = $labels[$key] ?? ucfirst($key);
        }

        natcasesort($out);   // orden alfabético A-Z por etiqueta (conserva las claves)

        return $out;
    }

    /**
     * Opciones para el select del icono de marca (logotipo): clave => etiqueta ES.
     */
    public static function logoOptions(): array
    {
        $labels = [
            'flower' => 'Flor',
            'leaf' => 'Hoja',
            'palm' => 'Palmera',
            'wave' => 'Ola',
            'house' => 'Casa',
            'mountains' => 'Montañas',
            'key' => 'Llave',
            'sun' => 'Sol',
            'anchor' => 'Ancla',
            'building' => 'Edificio',
            'star' => 'Estrella',
        ];

        $out = [];
        foreach (self::LOGO_KEYS as $key) {
            $out[$key] = $labels[$key] ?? ucfirst($key);
        }

        natcasesort($out);   // orden alfabético A-Z por etiqueta

        return $out;
    }
}

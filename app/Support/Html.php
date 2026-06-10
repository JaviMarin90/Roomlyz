<?php

namespace App\Support;

/**
 * Saneador de HTML enriquecido del editor del cliente (descripciones, etc.).
 *
 * Defensa en profundidad: aunque la CSP con nonce ya bloquea la ejecucion de
 * scripts inline en las webs publicas, aqui limpiamos el HTML a una lista blanca
 * de etiquetas/atributos para que NUNCA llegue al navegador un <script>, un
 * onclick, un iframe ni un href "javascript:".
 *
 * Sin dependencias externas: usa la extension DOM de PHP.
 */
class Html
{
    /** Etiquetas permitidas (las que produce el editor WYSIWYG). */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup',
        'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'a', 'blockquote', 'span', 'div',
    ];

    /** Atributos permitidos por etiqueta. */
    private const ALLOWED_ATTRS = [
        'a' => ['href', 'target', 'rel'],
    ];

    /**
     * Para textos cortos donde SOLO se permite la negrita (descripciones de
     * restaurantes recomendados): escapa todo el HTML y vuelve a habilitar
     * únicamente <strong>/</strong>. Cualquier otra etiqueta queda como texto
     * literal escapado, así que es seguro frente a XSS.
     */
    public static function onlyStrong(?string $text): string
    {
        $escaped = e((string) $text);

        return preg_replace('/&lt;(\/?)strong&gt;/i', '<$1strong>', $escaped);
    }

    public static function clean(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        $doc = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);

        // Forzamos UTF-8 y un contenedor raiz; sin doctype/html/body implicitos.
        $wrapped = '<?xml encoding="UTF-8"?><div id="__rmlz_root">'.$html.'</div>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new \DOMXPath($doc);

        // Snapshot en orden de documento (evita problemas al modificar el arbol).
        foreach (iterator_to_array($xpath->query('//*')) as $node) {
            // Nodo ya separado del arbol en una iteracion anterior.
            if (! $node->parentNode) {
                continue;
            }

            $tag = strtolower($node->nodeName);

            if ($tag === '__rmlz_root') {
                continue; // contenedor auxiliar
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'svg', 'math'], true)) {
                    // Peligrosa: se elimina con todo su contenido.
                    $node->parentNode->removeChild($node);
                } else {
                    // Desconocida pero inofensiva: se "desenvuelve" (se conserva el texto/hijos).
                    while ($node->firstChild) {
                        $node->parentNode->insertBefore($node->firstChild, $node);
                    }
                    $node->parentNode->removeChild($node);
                }
                continue;
            }

            if ($node->hasAttributes()) {
                $allowed = self::ALLOWED_ATTRS[$tag] ?? [];
                foreach (iterator_to_array($node->attributes) as $attr) {
                    $name = strtolower($attr->name);

                    // Fuera cualquier atributo no permitido (incluye on*, style, etc.).
                    if (! in_array($name, $allowed, true)) {
                        $node->removeAttribute($attr->name);
                        continue;
                    }

                    // href: solo esquemas seguros.
                    if ($name === 'href') {
                        $val = trim($attr->value);
                        if (! preg_match('#^(https?:|mailto:|tel:|/|\#)#i', $val)) {
                            $node->removeAttribute('href');
                        }
                    }
                }

                // Los enlaces externos siempre con rel seguro.
                if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
                    $node->setAttribute('rel', 'noopener nofollow');
                }
            }
        }

        // Devolvemos solo el contenido interior del contenedor raiz (el div envoltorio).
        $root = $doc->documentElement;
        if (! $root) {
            return '';
        }

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }
}

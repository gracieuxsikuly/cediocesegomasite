<?php

namespace App\Support;

use App\Models\BlogPost;

/**
 * Met en forme le contenu d'un article pour l'affichage public :
 * - place les photos supplémentaires à la place des repères [photo1]…[photo4]
 *   (photo verticale à droite du texte, photo horizontale en pleine largeur,
 *   photos qui se suivent regroupées en grille) ;
 * - regroupe les lignes de citation consécutives en une seule citation ;
 * - rétablit les listes à puces de l'éditeur et retire les lignes vides finales.
 */
class BlogContentRenderer
{
    private const MARKER = '\[\s*photo\s*([1-9])\s*\]';

    private const TOKEN = "\x1APHOTO%d\x1A";

    public function __construct(private BlogPost $post)
    {
    }

    /**
     * @return array{html:string, gallery:string} le contenu et la galerie des photos non placées
     */
    public static function render(BlogPost $post): array
    {
        return (new self($post))->build();
    }

    private function build(): array
    {
        $photos = $this->post->photos;
        $html = HtmlSanitizer::clean($this->post->contenu);
        $html = $this->tidy($html);

        // 1. Chaque bloc contenant un repère est remplacé (bloc vide) ou suivi par la photo.
        $html = preg_replace_callback('#<(p|h[1-6]|blockquote|pre)\b[^>]*>(.*?)</\1>#isu', function ($m) use ($photos) {
            if (! preg_match_all('#'.self::MARKER.'#iu', $m[2], $found)) {
                return $m[0];
            }
            $tokens = '';
            foreach ($found[1] as $numero) {
                if (isset($photos[(int) $numero])) {
                    $tokens .= sprintf(self::TOKEN, (int) $numero);
                }
            }
            $rest = preg_replace('#'.self::MARKER.'#iu', '', $m[0]);

            return (self::isEmptyBlock($rest) ? '' : $rest).$tokens;
        }, $html);

        // Repère ailleurs (liste, tableau…) : retiré, la photo ira dans la galerie.
        $html = preg_replace('#'.self::MARKER.'#iu', '', $html);

        // 2. Les photos qui se suivent forment un groupe.
        $used = [];
        $html = preg_replace_callback('#(?:\x1APHOTO\d\x1A\s*)+#', function ($m) use ($photos, &$used) {
            preg_match_all('#\x1APHOTO(\d)\x1A#', $m[0], $found);
            $group = [];
            foreach (array_unique(array_map('intval', $found[1])) as $numero) {
                if (! isset($used[$numero])) {
                    $used[$numero] = true;
                    $group[] = $photos[$numero];
                }
            }

            return $this->photosHtml($group);
        }, $html);

        $remaining = array_values(array_diff_key($photos, $used));

        return [
            'html' => $html,
            'gallery' => $remaining ? $this->photosHtml($remaining, true) : '',
        ];
    }

    /** @param array<int, array{url:string, legende:?string, portrait:bool}> $photos */
    private function photosHtml(array $photos, bool $gallery = false): string
    {
        if ($photos === []) {
            return '';
        }

        if (count($photos) === 1 && ! $gallery) {
            $photo = $photos[0];
            // Verticale : à droite du texte (les puces des listes restent libres à gauche).
            $class = $photo['portrait'] ? 'blog-photo-side is-right' : 'blog-photo-wide';

            return $this->figure($photo, $class);
        }

        $count = count($photos);
        $portraits = count(array_filter($photos, fn ($p) => $p['portrait']));
        $shape = $portraits * 2 >= $count ? 'is-portrait' : 'is-landscape';
        $columns = $count === 3 ? 3 : 2;

        $figures = implode('', array_map(fn ($p) => $this->figure($p), $photos));

        return '<div class="blog-photo-group cols-'.$columns.' '.$shape.($gallery ? ' is-gallery' : '').'">'.$figures.'</div>';
    }

    private function figure(array $photo, string $class = ''): string
    {
        $url = e($photo['url']);
        $alt = e($photo['legende'] ?: $this->post->titre);
        $caption = $photo['legende'] ? '<figcaption>'.e($photo['legende']).'</figcaption>' : '';

        return '<figure class="blog-inline-photo '.$class.'">'
            .'<a href="'.$url.'" class="blog-photo-link" data-caption="'.e((string) $photo['legende']).'">'
            .'<img src="'.$url.'" alt="'.$alt.'" loading="lazy"></a>'
            .$caption.'</figure>';
    }

    /** Corrections du HTML produit par l'éditeur (Quill). */
    private function tidy(string $html): string
    {
        // Éléments d'interface de l'éditeur.
        $html = preg_replace('#<span class="ql-ui"[^>]*>\s*</span>#iu', '', $html);

        // Listes : Quill met toutes les listes dans <ol>, les puces sont marquées data-list="bullet".
        $html = preg_replace_callback('#<ol\b[^>]*>(.*?)</ol>#isu', function ($m) {
            if (! str_contains($m[1], 'data-list="bullet"')) {
                return $m[0];
            }
            // Découpe en suites d'éléments du même type.
            preg_match_all('#<li\b([^>]*)>(.*?)</li>#isu', $m[1], $items, PREG_SET_ORDER);
            $out = '';
            $current = null;
            foreach ($items as $item) {
                $type = str_contains($item[1], 'data-list="bullet"') ? 'ul' : 'ol';
                if ($type !== $current) {
                    $out .= ($current ? '</'.$current.'>' : '').'<'.$type.'>';
                    $current = $type;
                }
                $out .= '<li>'.$item[2].'</li>';
            }

            return $out.($current ? '</'.$current.'>' : '');
        }, $html);

        // Lignes de citation consécutives : une seule citation, une ligne par paragraphe.
        $html = preg_replace_callback('#(?:<blockquote\b[^>]*>.*?</blockquote>\s*){2,}#isu', function ($m) {
            preg_match_all('#<blockquote\b[^>]*>(.*?)</blockquote>#isu', $m[0], $lines);

            return '<blockquote>'.implode('', array_map(fn ($line) => '<p>'.$line.'</p>', $lines[1])).'</blockquote>';
        }, $html);

        // Paragraphes vides en fin d'article.
        return preg_replace('#(?:\s*<p\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</p>)+\s*$#iu', '', $html);
    }

    private static function isEmptyBlock(string $html): bool
    {
        $text = html_entity_decode(strip_tags($html, '<img><iframe>'), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return preg_replace('/[\s\x{00A0}]+/u', '', $text) === '';
    }
}

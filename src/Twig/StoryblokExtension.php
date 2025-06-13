<?php
// src/Twig/StoryblokExtension.php
namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Twig\Markup;

class StoryblokExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('storyblok_editable', [$this, 'editable'], ['is_safe' => ['html']]),
        ];
    }

    public function editable(mixed $block): Markup
    {
        // 1) récupère le commentaire brut
        $raw = is_array($block) && isset($block['_editable'])
            ? $block['_editable']
            : (is_object($block) && property_exists($block, 'editable')
                ? $block->editable
                : '');

        if (!$raw || !preg_match('/<!--#storyblok#(.*?)-->/', $raw, $m)) {
            return new Markup('', 'UTF-8');
        }

        $data = json_decode($m[1], true);
        if (!\is_array($data) || !isset($data['id'], $data['uid'])) {
            return new Markup('', 'UTF-8');
        }

        // 3) re-encoder en JSON valide
        $json = json_encode($data, JSON_UNESCAPED_SLASHES);

        // 4) construire les attributs, non-échappés
        $c = '<!--#storyblok#' . $json . '-->';
        $uid = $data['id'] . '-' . $data['uid'];

        $html = sprintf(
            "data-blok-c='%s' data-blok-uid='%s'",
            $c,
            $uid
        );

        return new Markup($html, 'UTF-8');
    }
}

<?php
/**
 * Logo LeHavre & Moi
 *
 * @var string      $variant 'dark' (défaut, sur fond clair) | 'light' (sur fond bleu)
 * @var string      $size    'md' (défaut, 34×38) | 'lg' (grand format de la charte)
 * @var string|null $href    Lien (défaut : accueil). Passer false pour ne pas mettre de lien.
 */
$light   = ($variant ?? 'dark') === 'light';
$classes = 'lh-logo' . ($light ? ' lh-logo-light' : '') . (($size ?? 'md') === 'lg' ? ' lh-logo-lg' : '');
$src     = base_url('assets/img/logo/' . ($light ? 'phare-clair.svg' : 'phare-fonce.svg'));
$tag     = ($href ?? null) === false ? 'div' : 'a';
?>
<<?= $tag ?> class="<?= $classes ?>"<?= $tag === 'a' ? ' href="' . esc($href ?? site_url('/'), 'attr') . '"' : '' ?> aria-label="LeHavre &amp; Moi – accueil">
    <img src="<?= esc($src, 'attr') ?>" alt="" width="34" height="38">
    <span class="lh-logo-name">
        <span class="lh-logo-title">LeHavre</span>
        <span class="lh-logo-sub">&amp; Moi</span>
    </span>
</<?= $tag ?>>

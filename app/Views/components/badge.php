<?php
/**
 * Badge / étiquette
 *
 * @var string $label
 * @var string $variant 'category' (défaut, bleu pâle) | 'free' (turquoise) | 'white' | 'promo' (jaune, ex. -50%) | 'sun' (jaune pâle, ex. avis)
 * @var string $class
 */
$variants = ['category' => '', 'free' => 'lh-badge-free', 'white' => 'lh-badge-white', 'promo' => 'lh-badge-promo', 'sun' => 'lh-badge-sun'];
?>
<span class="<?= esc(trim('lh-badge ' . ($variants[$variant ?? 'category'] ?? '') . ' ' . ($class ?? '')), 'attr') ?>"><?= esc($label) ?></span>

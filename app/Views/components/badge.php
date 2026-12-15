<?php
/**
 * Badge / étiquette
 *
 * @var string $label
 * @var string $variant 'category' (défaut, bleu pâle) | 'free' (turquoise) | 'white' | 'promo' (jaune, ex. -50%)
 * @var string $class
 */
$variants = ['category' => '', 'free' => 'lh-badge-free', 'white' => 'lh-badge-white', 'promo' => 'lh-badge-promo'];
?>
<span class="<?= esc(trim('lh-badge ' . ($variants[$variant ?? 'category'] ?? '') . ' ' . ($class ?? '')), 'attr') ?>"><?= esc($label) ?></span>

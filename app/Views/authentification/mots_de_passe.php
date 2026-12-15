<label class="champ">
    <?= esc($libelle) ?>
    <input type="password" name="mot_de_passe" autocomplete="new-password" required
           minlength="8" pattern="(?=.*[A-ZÀ-ÖØ-Þ])(?=.*[0-9]).{8,}" placeholder="••••••••••"
           aria-describedby="regles">
    <small id="regles">8 caractères minimum, avec au moins une majuscule et un chiffre.</small>
</label>
<label class="champ">
    Confirmer le mot de passe<?= esc($asterisque ?? '') ?>
    <input type="password" name="confirmation" autocomplete="new-password" required placeholder="••••••••••">
</label>

<footer class="lh-footer">
    <div class="lh-container">
        <div class="lh-footer-grid">
            <div>
                <?= component('logo', ['variant' => 'light']) ?>
                <p class="lh-footer-tagline">Guide étudiant des activités à petit prix<br>pour découvrir Le Havre.</p>
            </div>

            <nav aria-label="Explorer">
                <p class="lh-footer-title">Explorer</p>
                <ul class="lh-footer-links">
                    <li><a href="<?= site_url('activites') ?>">Activités</a></li>
                    <li><a href="<?= site_url('carte') ?>">Carte</a></li>
                    <li><a href="<?= site_url('evenements') ?>">Événements</a></li>
                    <li><a href="<?= site_url('bons-plans') ?>">Bons plans</a></li>
                </ul>
            </nav>

            <nav aria-label="Informations">
                <p class="lh-footer-title">Infos</p>
                <ul class="lh-footer-links">
                    <li><a href="<?= site_url('contact') ?>">Contact</a></li>
                    <li><a href="<?= site_url('a-propos') ?>">À propos</a></li>
                    <li><a href="<?= site_url('mentions-legales') ?>">Mentions légales</a></li>
                    <li><a href="<?= site_url('accessibilite') ?>">Accessibilité</a></li>
                    <li><a class="lh-footer-admin" href="<?= site_url('admin/connexion') ?>">Espace administrateur</a></li>
                </ul>
            </nav>

            <div>
                <p class="lh-footer-title">Suivez-nous</p>
                <div class="lh-footer-social">
                    <?= component('bouton_icone', ['icon' => 'reseaux/insta', 'label' => 'Instagram', 'variant' => 'dark', 'href' => '#']) ?>
                    <?= component('bouton_icone', ['icon' => 'reseaux/share', 'label' => 'Partager', 'variant' => 'dark', 'href' => '#']) ?>
                    <?= component('bouton_icone', ['icon' => 'reseaux/mail', 'label' => 'Nous écrire', 'variant' => 'dark', 'href' => site_url('contact')]) ?>
                </div>
                <p class="lh-script mb-0">Le Havre à portée de main !</p>
            </div>
        </div>

        <div class="lh-footer-bottom">© <?= date('Y') ?> LeHavre &amp; Moi - Projet SAE 5.01 - IUT du Havre</div>
    </div>
</footer>

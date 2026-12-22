<?php $contactInfo = $site->contact(); ?>
<section class="section contact-section hu-contact" id="contact">
    <span class="hu-section-number" aria-hidden="true">07</span>
    <div class="container contact-layout">
        <div class="contact-copy reveal" data-motion="left">
            <span class="section-eyebrow"><?= e($contactSection['eyebrow'] ?? '') ?></span>
            <h2 class="hu-section-title">
                <span class="hu-title-solid">Parlons</span>
                <span class="hu-title-script">ensemble.</span>
            </h2>
            <p><?= e($contactSection['lead'] ?? '') ?></p>

            <figure class="contact-visual reveal" data-motion="down" style="--delay: 130ms">
                <?= $this->partial('partials/editorial-image', [
                    'image' => ['contact', 'Une conseillère et un entrepreneur discutent de son projet dans un bureau.'],
                    'class' => 'contact-photo',
                ]) ?>
                <figcaption>
                    <span>Disponible à Dakar</span>
                    <strong>Réponse sous 24h ouvrées</strong>
                </figcaption>
            </figure>

            <div class="contact-cards">
                <a href="tel:<?= e(preg_replace('/\s+/', '', $contactInfo['phone'] ?? '')) ?>">
                    <span>Téléphone</span>
                    <strong><?= e($contactInfo['phone'] ?? '') ?></strong>
                </a>
                <a href="mailto:<?= e($contactInfo['email'] ?? '') ?>">
                    <span>Email</span>
                    <strong><?= e($contactInfo['email'] ?? '') ?></strong>
                </a>
                <div>
                    <span>Adresse</span>
                    <strong><?= e($contactInfo['address'] ?? '') ?></strong>
                </div>
                <div>
                    <span>Horaires</span>
                    <strong><?= e($contactInfo['hours'] ?? '') ?></strong>
                </div>
            </div>
        </div>

        <div class="contact-form-shell">
            <span class="contact-outline-word" aria-hidden="true">contact</span>
            <span class="contact-shape contact-shape-red" aria-hidden="true"></span>
            <span class="contact-shape contact-shape-blue" aria-hidden="true"></span>

            <form class="contact-form reveal" method="post" action="<?= e(url('/api/v1/contact')) ?>" data-contact-form data-motion="right" style="--delay: 120ms">
                <div class="form-header">
                    <span>Consultation initiale</span>
                    <strong>Un premier cadrage clair</strong>
                </div>

                <input class="hp-field" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

                <label>
                    <span>Nom complet</span>
                    <input type="text" name="name" autocomplete="name" maxlength="120" required placeholder="Votre nom">
                </label>

                <label>
                    <span>Adresse email</span>
                    <input type="email" name="email" autocomplete="email" maxlength="160" required placeholder="vous@exemple.com">
                </label>

                <label>
                    <span>Objet de la demande</span>
                    <select name="subject" required>
                        <?php foreach (($contactSection['subjects'] ?? []) as $subject): ?>
                            <option value="<?= e($subject) ?>"><?= e($subject) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>
                    <span>Votre projet</span>
                    <textarea name="message" rows="5" maxlength="3000" required placeholder="Décrivez votre besoin, vos objectifs et votre calendrier…"></textarea>
                </label>

                <button class="button button-primary" type="submit">
                    Envoyer la demande
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 12 16-7-5 16-3-7-8-2Z"/></svg>
                </button>
                <p class="form-note">Vos informations restent confidentielles et servent uniquement au traitement de votre demande.</p>
            </form>
        </div>
    </div>
</section>

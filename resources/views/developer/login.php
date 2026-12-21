<?php
$devSession = $devSession ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mode développeur — Taysir Group Services</title>
    <meta name="robots" content="noindex,nofollow,noarchive">
    <link rel="icon" type="image/png" href="<?= e(asset('img/taysir-favicon.png')) ?>">
    <style>
        :root {
            --nuit: #101a33;
            --nuit-2: #1b2a4d;
            --or: #c9a24b;
            --ivoire: #f7f5f0;
            --texte: #26314d;
            --mute: #6b7690;
            --erreur: #b3372f;
            --succes: #1e7c4f;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            background: linear-gradient(140deg, #0d1530 0%, #16224a 55%, #1c2f5e 100%);
            color: var(--texte);
        }
        .dev-login {
            width: min(460px, 100%);
            background: rgba(255, 255, 255, .97);
            border-radius: 22px;
            padding: 38px 34px 30px;
            box-shadow: 0 30px 80px rgba(4, 10, 30, .5);
        }
        .dev-login__badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--or);
            margin-bottom: 14px;
        }
        .dev-login__badge::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--or);
        }
        .dev-login h1 {
            font-size: 25px;
            line-height: 1.2;
            color: var(--nuit);
            margin-bottom: 10px;
        }
        .dev-login p {
            font-size: 14.5px;
            line-height: 1.6;
            color: var(--mute);
            margin-bottom: 22px;
        }
        .dev-login label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--nuit);
            margin-bottom: 7px;
        }
        .dev-login input {
            width: 100%;
            padding: 13px 15px;
            font-size: 15px;
            border: 1.5px solid #d8deeb;
            border-radius: 12px;
            margin-bottom: 16px;
            transition: border-color .2s, box-shadow .2s;
        }
        .dev-login input:focus {
            outline: none;
            border-color: var(--nuit-2);
            box-shadow: 0 0 0 3px rgba(27, 42, 77, .12);
        }
        .dev-login input[name="code"] {
            letter-spacing: .35em;
            font-size: 19px;
            text-align: center;
            font-weight: 700;
        }
        .dev-login button {
            width: 100%;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--nuit-2), var(--nuit));
            border: 0;
            border-radius: 12px;
            cursor: pointer;
            transition: transform .15s, box-shadow .2s;
        }
        .dev-login button:hover { transform: translateY(-1px); box-shadow: 0 10px 24px rgba(16, 26, 51, .3); }
        .dev-login button:disabled { opacity: .55; cursor: wait; transform: none; }
        .dev-login button.secondary {
            background: transparent;
            color: var(--nuit-2);
            border: 1.5px solid #ccd4e4;
            margin-top: 10px;
        }
        .dev-login__message {
            display: none;
            font-size: 13.5px;
            line-height: 1.5;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .dev-login__message.visible { display: block; }
        .dev-login__message.erreur { background: #fdecea; color: var(--erreur); }
        .dev-login__message.info { background: #eaf3ec; color: var(--succes); }
        .dev-login__step[data-hidden] { display: none; }
        .dev-login__lien-retour {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: var(--mute);
            text-decoration: none;
        }
        .dev-login__lien-retour:hover { color: var(--nuit); }
        .dev-login__etat {
            background: #eaf3ec;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 14px;
            color: var(--succes);
            margin-bottom: 18px;
            line-height: 1.5;
        }
        .dev-login__etat strong { color: var(--nuit); }
    </style>
</head>
<body>
    <div class="dev-login" data-base="<?= e(app_base_path()) ?>">
        <span class="dev-login__badge">Accès restreint</span>
        <h1>Mode développeur</h1>

        <?php if ($devSession): ?>
            <div class="dev-login__etat">
                Le mode développeur est déjà actif pour <strong><?= e($devSession['email']) ?></strong>.
                Retournez sur le site : une barre d’édition vous permet de modifier textes et images directement sur chaque page.
            </div>
            <button type="button" data-action="retour">Ouvrir le site en mode édition</button>
            <button type="button" class="secondary" data-action="logout">Désactiver le mode développeur</button>
        <?php else: ?>
            <p>
                Saisissez votre adresse e-mail. Si elle n’a jamais été autorisée, un code de
                confirmation est envoyé à l’adresse principale de validation. Une fois le code
                saisi, votre adresse est autorisée durablement sur cet appareil.
            </p>

            <div class="dev-login__message" data-message role="alert"></div>

            <form data-dev-login novalidate>
                <div class="dev-login__step" data-step="email">
                    <label for="dev-email">Adresse e-mail</label>
                    <input type="email" id="dev-email" name="email" autocomplete="email" required placeholder="vous@exemple.com">
                    <button type="submit" data-submit-email>Continuer</button>
                </div>

                <div class="dev-login__step" data-step="code" data-hidden>
                    <label for="dev-code">Code de confirmation (6 chiffres)</label>
                    <input type="text" id="dev-code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" placeholder="••••••">
                    <button type="submit" data-submit-code>Activer le mode développeur</button>
                    <button type="button" class="secondary" data-action="renvoyer">Renvoyer un code</button>
                </div>
            </form>
        <?php endif; ?>

        <a class="dev-login__lien-retour" href="<?= e(url('/')) ?>">← Retour au site</a>
    </div>

    <script src="<?= e(versioned_asset('js/dev-login.js')) ?>" defer></script>
</body>
</html>

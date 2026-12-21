(function () {
    'use strict';

    var root = document.querySelector('.dev-login');
    if (!root) {
        return;
    }

    var base = root.getAttribute('data-base') || '';
    var messageBox = root.querySelector('[data-message]');
    var form = document.querySelector('[data-dev-login]');

    function apiUrl(path) {
        return base + '/api/v1/developer/' + path;
    }

    function showMessage(text, kind) {
        if (!messageBox) {
            return;
        }
        messageBox.textContent = text;
        messageBox.className = 'dev-login__message visible ' + (kind === 'erreur' ? 'erreur' : 'info');
    }

    function post(path, payload) {
        return fetch(apiUrl(path), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(payload || {})
        }).then(function (res) {
            return res.json().catch(function () {
                return { ok: false, message: 'Réponse serveur invalide.' };
            }).then(function (data) {
                data._status = res.status;
                return data;
            });
        }).catch(function () {
            return { ok: false, message: 'Connexion impossible. Vérifiez votre réseau.' };
        });
    }

    function homeUrl() {
        return base === '' ? '/' : base + '/';
    }

    function bindLogout(button) {
        button.addEventListener('click', function () {
            button.disabled = true;
            post('logout', {}).then(function () {
                window.location.reload();
            });
        });
    }

    var logoutBtn = document.querySelector('[data-action="logout"]');
    if (logoutBtn) {
        bindLogout(logoutBtn);
    }

    var retourBtn = document.querySelector('[data-action="retour"]');
    if (retourBtn) {
        retourBtn.addEventListener('click', function () {
            window.location.href = homeUrl();
        });
    }

    if (!form) {
        return;
    }

    var emailInput = form.querySelector('input[name="email"]');
    var codeInput = form.querySelector('input[name="code"]');
    var stepEmail = form.querySelector('[data-step="email"]');
    var stepCode = form.querySelector('[data-step="code"]');
    var resendBtn = form.querySelector('[data-action="renvoyer"]');
    var mode = 'email';

    function setStep(step) {
        mode = step;
        if (step === 'code') {
            stepEmail.setAttribute('data-hidden', '');
            stepCode.removeAttribute('data-hidden');
            codeInput.focus();
        } else {
            stepCode.setAttribute('data-hidden', '');
            stepEmail.removeAttribute('data-hidden');
            emailInput.focus();
        }
    }

    function currentButton() {
        return mode === 'code'
            ? form.querySelector('[data-submit-code]')
            : form.querySelector('[data-submit-email]');
    }

    function requestCode() {
        var email = emailInput.value.trim();
        if (!email) {
            showMessage('Saisissez votre adresse e-mail.', 'erreur');
            return;
        }
        var button = form.querySelector('[data-submit-email]');
        button.disabled = true;
        post('request', { email: email }).then(function (data) {
            button.disabled = false;
            if (!data.ok) {
                showMessage(data.message || 'Une erreur est survenue.', 'erreur');
                return;
            }
            if (data.status === 'authorized') {
                showMessage('Adresse déjà autorisée : activation immédiate…', 'info');
                window.setTimeout(function () {
                    window.location.href = homeUrl();
                }, 900);
                return;
            }
            showMessage(data.message || 'Code envoyé à l’adresse principale de validation.', 'info');
            setStep('code');
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        var button = currentButton();

        if (mode === 'email') {
            requestCode();
            return;
        }

        var email = emailInput.value.trim();
        var code = codeInput.value.trim();
        if (!/^\d{6}$/.test(code)) {
            showMessage('Saisissez le code à 6 chiffres.', 'erreur');
            return;
        }

        button.disabled = true;
        post('verify', { email: email, code: code }).then(function (data) {
            button.disabled = false;
            if (!data.ok) {
                showMessage(data.message || 'Code incorrect.', 'erreur');
                return;
            }
            showMessage('Mode développeur activé. Redirection…', 'info');
            window.setTimeout(function () {
                window.location.href = homeUrl();
            }, 900);
        });
    });

    if (resendBtn) {
        resendBtn.addEventListener('click', function () {
            setStep('email');
            requestCode();
        });
    }
})();

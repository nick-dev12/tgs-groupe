(function () {
    'use strict';

    var config = document.getElementById('tgs-dev-config');
    if (!config) {
        return;
    }

    var csrf = config.getAttribute('data-csrf') || '';
    var page = config.getAttribute('data-page') || '/';
    var base = config.getAttribute('data-base') || '';
    var email = config.getAttribute('data-email') || '';

    try {
        var initialOverrides = JSON.parse(config.getAttribute('data-overrides') || '[]');
    } catch (e) {
        initialOverrides = [];
    }

    var overriddenPaths = {};
    initialOverrides.forEach(function (entry) {
        if (entry && entry.domPath) {
            overriddenPaths[entry.domPath] = entry.type;
        }
    });

    var TEXT_TAGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'strong', 'em', 'li', 'a',
        'small', 'dt', 'dd', 'figcaption', 'label', 'button', 'blockquote', 'summary', 'b', 'i', 'u', 'td', 'th'];

    function apiUrl(path) {
        return base + '/api/v1/developer/' + path;
    }

    function post(path, payload, isFormData) {
        var options = {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'x-dev-csrf': csrf }
        };
        if (isFormData) {
            options.body = payload;
        } else {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload || {});
        }
        return fetch(apiUrl(path), options).then(function (res) {
            return res.json().catch(function () {
                return { ok: false, message: 'Réponse serveur invalide.' };
            }).then(function (data) {
                data._status = res.status;
                return data;
            });
        }).catch(function () {
            return { ok: false, message: 'Connexion impossible.' };
        });
    }

    function postPublic(path, payload) {
        return fetch(apiUrl(path), {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload || {})
        }).then(function (res) {
            return res.json().catch(function () { return { ok: false }; });
        }).catch(function () {
            return { ok: false };
        });
    }

    function domPath(el) {
        var segments = [];
        var node = el;
        while (node && node.nodeType === 1 && node.tagName.toLowerCase() !== 'html') {
            var tag = node.tagName.toLowerCase();
            var index = 1;
            var sibling = node.previousElementSibling;
            while (sibling) {
                if (sibling.tagName && sibling.tagName.toLowerCase() === tag) {
                    index++;
                }
                sibling = sibling.previousElementSibling;
            }
            segments.unshift(tag + '[' + index + ']');
            node = node.parentElement;
        }
        return 'html[1]/' + segments.join('/');
    }

    function resolveDomPath(path) {
        var segments = path.split('/').filter(Boolean);
        if (!segments.length || segments[0] !== 'html[1]') {
            return null;
        }
        var current = document.documentElement;
        for (var i = 1; i < segments.length; i++) {
            var match = /^([a-z0-9-]+)\[(\d+)\]$/.exec(segments[i]);
            if (!match) {
                return null;
            }
            var tag = match[1];
            var wanted = parseInt(match[2], 10);
            var count = 0;
            var found = null;
            var children = current.children;
            for (var j = 0; j < children.length; j++) {
                if (children[j].tagName.toLowerCase() === tag) {
                    count++;
                    if (count === wanted) {
                        found = children[j];
                        break;
                    }
                }
            }
            if (!found) {
                return null;
            }
            current = found;
        }
        return current;
    }

    function isDevUi(el) {
        return !!(el && el.closest && el.closest('[data-dev-ui]'));
    }

    function editableTarget(el) {
        if (!el || el.nodeType !== 1 || isDevUi(el)) {
            return null;
        }
        if (el.closest('script,style,template,noscript,head')) {
            return null;
        }

        var img = el.closest ? el.closest('img') : null;
        if (img && !isDevUi(img)) {
            return { el: img, type: 'image' };
        }

        var node = el;
        while (node && node !== document.body) {
            var tag = node.tagName ? node.tagName.toLowerCase() : '';
            if (TEXT_TAGS.indexOf(tag) !== -1) {
                var text = (node.textContent || '').trim();
                if (text !== '' && !isDevUi(node)) {
                    return { el: node, type: 'text' };
                }
            }
            node = node.parentElement;
        }
        return null;
    }

    /* ---------- Interface ---------- */

    var toolbar = document.createElement('div');
    toolbar.className = 'tgsdev-toolbar';
    toolbar.setAttribute('data-dev-ui', '');
    toolbar.innerHTML =
        '<span class="tgsdev-toolbar__dot" aria-hidden="true"></span>' +
        '<span class="tgsdev-toolbar__label">Mode développeur — <strong></strong></span>' +
        '<span class="tgsdev-toolbar__hint">Survolez puis cliquez un titre, un texte ou une image pour le modifier.</span>' +
        '<button type="button" class="tgsdev-toolbar__quit">Quitter</button>';
    toolbar.querySelector('strong').textContent = email;
    document.body.appendChild(toolbar);

    toolbar.querySelector('.tgsdev-toolbar__quit').addEventListener('click', function () {
        postPublic('logout', {}).then(function () {
            window.location.reload();
        });
    });

    var highlighter = document.createElement('div');
    highlighter.className = 'tgsdev-highlight';
    highlighter.setAttribute('data-dev-ui', '');
    highlighter.hidden = true;
    document.body.appendChild(highlighter);

    var currentTarget = null;

    function moveHighlight(el, kind) {
        if (!el) {
            highlighter.hidden = true;
            return;
        }
        var rect = el.getBoundingClientRect();
        if (rect.width < 4 || rect.height < 4) {
            highlighter.hidden = true;
            return;
        }
        highlighter.hidden = false;
        highlighter.style.top = (rect.top + window.scrollY) + 'px';
        highlighter.style.left = (rect.left + window.scrollX) + 'px';
        highlighter.style.width = rect.width + 'px';
        highlighter.style.height = rect.height + 'px';
        highlighter.setAttribute('data-kind', kind || '');
    }

    document.addEventListener('mouseover', function (event) {
        if (modalOpen || isDevUi(event.target)) {
            moveHighlight(null);
            return;
        }
        var target = editableTarget(event.target);
        if (target) {
            moveHighlight(target.el, target.type);
        } else {
            moveHighlight(null);
        }
    }, true);

    document.addEventListener('scroll', function () {
        if (!modalOpen) {
            moveHighlight(null);
        }
    }, { passive: true, capture: true });

    /* ---------- Bulle d'action ---------- */

    var bubble = null;

    function closeBubble() {
        if (bubble) {
            bubble.remove();
            bubble = null;
        }
        currentTarget = null;
    }

    function openBubble(target) {
        closeBubble();
        currentTarget = target;

        bubble = document.createElement('div');
        bubble.className = 'tgsdev-bubble';
        bubble.setAttribute('data-dev-ui', '');

        var path = domPath(target.el);
        var hasOverride = !!overriddenPaths[path];

        var title = target.type === 'image' ? 'Image' : 'Texte';
        var buttons = '';
        if (target.type === 'image') {
            buttons += '<button type="button" data-act="edit-image">Changer l’image</button>';
        } else {
            buttons += '<button type="button" data-act="edit-text">Modifier le texte</button>';
        }
        if (hasOverride) {
            buttons += '<button type="button" data-act="reset" class="tgsdev-bubble__reset">Réinitialiser</button>';
        }
        buttons += '<button type="button" data-act="close" class="tgsdev-bubble__close" aria-label="Fermer">×</button>';

        bubble.innerHTML = '<span class="tgsdev-bubble__type">' + title + (hasOverride ? ' · modifié' : '') + '</span>' + buttons;
        document.body.appendChild(bubble);

        var rect = target.el.getBoundingClientRect();
        var top = rect.top + window.scrollY - bubble.offsetHeight - 12;
        if (top < window.scrollY + 8) {
            top = rect.bottom + window.scrollY + 12;
        }
        var left = rect.left + window.scrollX;
        left = Math.max(10, Math.min(left, window.scrollX + document.documentElement.clientWidth - bubble.offsetWidth - 10));
        bubble.style.top = top + 'px';
        bubble.style.left = left + 'px';

        bubble.addEventListener('click', function (event) {
            var act = event.target.getAttribute('data-act');
            if (!act) {
                return;
            }
            event.stopPropagation();
            if (act === 'close') {
                closeBubble();
            } else if (act === 'edit-text') {
                openTextModal(target);
            } else if (act === 'edit-image') {
                openImageModal(target);
            } else if (act === 'reset') {
                resetOverride(target);
            }
        });
    }

    document.addEventListener('click', function (event) {
        if (isDevUi(event.target)) {
            return;
        }
        var target = editableTarget(event.target);
        if (!target) {
            closeBubble();
            return;
        }
        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();
        openBubble(target);
    }, true);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeBubble();
            closeModal();
        }
    });

    /* ---------- Modales ---------- */

    var modalOpen = false;
    var modal = null;

    function closeModal() {
        if (modal) {
            modal.remove();
            modal = null;
        }
        modalOpen = false;
    }

    function buildModal(title, bodyHtml) {
        closeModal();
        modalOpen = true;
        modal = document.createElement('div');
        modal.className = 'tgsdev-modal-backdrop';
        modal.setAttribute('data-dev-ui', '');
        modal.innerHTML =
            '<div class="tgsdev-modal" role="dialog" aria-modal="true">' +
            '<div class="tgsdev-modal__head"><h2></h2>' +
            '<button type="button" class="tgsdev-modal__close" aria-label="Fermer">×</button></div>' +
            '<div class="tgsdev-modal__body">' + bodyHtml + '</div>' +
            '<div class="tgsdev-modal__status" data-status></div>' +
            '</div>';
        modal.querySelector('h2').textContent = title;
        document.body.appendChild(modal);

        modal.querySelector('.tgsdev-modal__close').addEventListener('click', closeModal);
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
        return modal;
    }

    function setStatus(text, kind) {
        if (!modal) {
            return;
        }
        var status = modal.querySelector('[data-status]');
        status.textContent = text || '';
        status.className = 'tgsdev-modal__status' + (kind ? ' is-' + kind : '');
    }

    function openTextModal(target) {
        closeBubble();
        var path = domPath(target.el);
        var currentText = target.el.innerText.trim();

        buildModal('Modifier le texte',
            '<label class="tgsdev-field"><span>Contenu</span>' +
            '<textarea rows="4" data-text-value></textarea></label>' +
            '<div class="tgsdev-modal__actions"><button type="button" class="tgsdev-btn" data-save>Enregistrer</button></div>');

        var textarea = modal.querySelector('[data-text-value]');
        textarea.value = currentText;
        textarea.focus();

        var hasChildren = target.el.children.length > 0;
        if (hasChildren) {
            setStatus('Attention : cet élément contient de la mise en forme interne qui sera remplacée par le texte.', 'warn');
        }

        modal.querySelector('[data-save]').addEventListener('click', function () {
            var value = textarea.value.replace(/\s+/g, ' ').trim();
            if (!value) {
                setStatus('Le texte ne peut pas être vide.', 'error');
                return;
            }
            setStatus('Enregistrement…', 'info');
            post('save', { page: page, domPath: path, type: 'text', value: value }).then(function (data) {
                if (!data.ok) {
                    setStatus(data.message || 'Échec de l’enregistrement.', 'error');
                    return;
                }
                target.el.textContent = value;
                overriddenPaths[path] = 'text';
                markOverridden();
                setStatus('Enregistré. Le texte est désormais visible par tous les visiteurs.', 'ok');
                window.setTimeout(closeModal, 900);
            });
        });
    }

    function openImageModal(target) {
        closeBubble();
        var path = domPath(target.el);

        buildModal('Changer l’image',
            '<div class="tgsdev-image-preview"><img data-preview alt=""></div>' +
            '<label class="tgsdev-field"><span>Nouvelle image (jpg, png, webp, gif — 4 Mo max)</span>' +
            '<input type="file" accept="image/jpeg,image/png,image/webp,image/gif" data-file></label>' +
            '<div class="tgsdev-modal__actions"><button type="button" class="tgsdev-btn" data-save disabled>Téléverser et appliquer</button></div>');

        var preview = modal.querySelector('[data-preview]');
        preview.src = target.el.currentSrc || target.el.src;
        var fileInput = modal.querySelector('[data-file]');
        var saveBtn = modal.querySelector('[data-save]');

        fileInput.addEventListener('change', function () {
            var file = fileInput.files && fileInput.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                saveBtn.disabled = false;
                setStatus('', '');
            }
        });

        saveBtn.addEventListener('click', function () {
            var file = fileInput.files && fileInput.files[0];
            if (!file) {
                setStatus('Choisissez une image.', 'error');
                return;
            }
            if (file.size > 4 * 1024 * 1024) {
                setStatus('Image trop lourde (4 Mo max).', 'error');
                return;
            }
            saveBtn.disabled = true;
            setStatus('Téléversement…', 'info');

            var formData = new FormData();
            formData.append('image', file);

            post('upload', formData, true).then(function (up) {
                if (!up.ok) {
                    saveBtn.disabled = false;
                    setStatus(up.message || 'Téléversement impossible.', 'error');
                    return;
                }
                setStatus('Application…', 'info');
                post('save', { page: page, domPath: path, type: 'image', value: up.url }).then(function (data) {
                    if (!data.ok) {
                        saveBtn.disabled = false;
                        setStatus(data.message || 'Échec de l’enregistrement.', 'error');
                        return;
                    }
                    target.el.removeAttribute('srcset');
                    target.el.removeAttribute('sizes');
                    target.el.src = base + up.url;
                    overriddenPaths[path] = 'image';
                    markOverridden();
                    setStatus('Enregistré. L’image est désormais visible par tous les visiteurs.', 'ok');
                    window.setTimeout(closeModal, 900);
                });
            });
        });
    }

    function resetOverride(target) {
        var path = domPath(target.el);
        post('reset', { page: page, domPath: path }).then(function (data) {
            closeBubble();
            if (data.ok) {
                delete overriddenPaths[path];
                window.location.reload();
            }
        });
    }

    /* ---------- Marquage des éléments modifiés ---------- */

    function markOverridden() {
        document.querySelectorAll('.tgsdev-overridden').forEach(function (el) {
            el.classList.remove('tgsdev-overridden');
        });
        Object.keys(overriddenPaths).forEach(function (path) {
            var el = resolveDomPath(path);
            if (el) {
                el.classList.add('tgsdev-overridden');
            }
        });
    }

    document.body.classList.add('tgsdev-active');
    markOverridden();
})();

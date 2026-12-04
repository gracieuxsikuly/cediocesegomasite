/* Scripts propres au site (hors template). */
(function () {
    'use strict';

    /* ---------- Un seul audio / vidéo joué à la fois ---------- */
    document.addEventListener('play', function (event) {
        document.querySelectorAll('audio, video').forEach(function (media) {
            if (media !== event.target && !media.paused) { media.pause(); }
        });
    }, true);

    /* ---------- Défilement demandé par un composant Livewire ---------- */
    document.addEventListener('livewire:init', function () {
        window.Livewire.on('scroll-to', function (payload) {
            var data = Array.isArray(payload) ? payload[0] : payload;
            // Attendre la mise à jour du DOM par Livewire avant de défiler.
            setTimeout(function () {
                var target = data && document.getElementById(data.target);
                if (target) { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            }, 50);
        });
    });
})();

(function () {
    'use strict';

    /* ---------- Lecteur de ressources (modal #resourceViewer) ---------- */
    var modalEl = document.getElementById('resourceViewer');
    if (!modalEl || !window.bootstrap) {
        return;
    }

    var q = function (sel) { return modalEl.querySelector(sel); };
    var stage = q('[data-rv-stage]');
    var openBtn = q('[data-rv-open]');
    var downloadBtn = q('[data-rv-download]');

    function el(tag, attrs, text) {
        var node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) { node.setAttribute(k, attrs[k]); });
        if (text) { node.textContent = text; }
        return node;
    }

    function notice(icon, message) {
        var box = el('div', { 'class': 'text-center py-4' });
        box.appendChild(el('i', { 'class': 'fas ' + icon + ' fa-3x text-secondary mb-3' }));
        box.appendChild(el('p', { 'class': 'text-muted mb-0' }, message));
        return box;
    }

    function buildPreview(type, url, title) {
        if (!url) {
            return notice('fa-triangle-exclamation', 'Le fichier de cette ressource est introuvable pour le moment.');
        }
        switch (type) {
            case 'pdf':
                // Les navigateurs mobiles n'affichent souvent pas les PDF intégrés.
                if (navigator.pdfViewerEnabled === false) {
                    return notice('fa-file-pdf', 'Aperçu PDF indisponible sur cet appareil : utilisez « Ouvrir » ou « Télécharger ».');
                }
                return el('iframe', { src: url + '#toolbar=1&navpanes=0&view=FitH', title: title, 'class': 'resource-viewer-pdf' });
            case 'audio':
                return el('audio', { src: url, controls: '', preload: 'metadata', 'class': 'w-100' });
            case 'video':
                return el('video', { src: url, controls: '', preload: 'metadata', playsinline: '', 'class': 'w-100 h-100 rounded resource-viewer-video' });
            case 'image':
                return el('img', { src: url, alt: title, 'class': 'img-fluid rounded d-block mx-auto resource-viewer-image' });
            default:
                return notice('fa-file', 'Aperçu non disponible pour ce type de fichier.');
        }
    }

    function buildShare(shareUrl, title) {
        var enc = encodeURIComponent;
        var box = el('div', { 'class': 'social-share-box mb-3' });
        box.appendChild(el('span', { 'class': 'social-share-label' }, 'Partager'));
        [
            ['whatsapp', 'fa-whatsapp', 'https://wa.me/?text=' + enc(title + ' ' + shareUrl)],
            ['facebook', 'fa-facebook-f', 'https://www.facebook.com/sharer/sharer.php?u=' + enc(shareUrl)],
            ['x-twitter', 'fa-x-twitter', 'https://twitter.com/intent/tweet?url=' + enc(shareUrl) + '&text=' + enc(title)]
        ].forEach(function (s) {
            var a = el('a', { 'class': 'social-share-btn ' + s[0], href: s[2], target: '_blank', rel: 'noopener', 'aria-label': 'Partager' });
            a.appendChild(el('i', { 'class': 'fa-brands ' + s[1] }));
            box.appendChild(a);
        });
        var copy = el('button', { type: 'button', 'class': 'social-share-btn copy-link', 'aria-label': 'Copier le lien' });
        copy.appendChild(el('i', { 'class': 'fa-solid fa-link' }));
        copy.addEventListener('click', function () {
            if (navigator.clipboard) { navigator.clipboard.writeText(shareUrl); }
        });
        box.appendChild(copy);
        return box;
    }

    function recordView(trigger, id) {
        var root = trigger.closest('[wire\\:id]');
        if (!root || !window.Livewire) { return; }
        var component = window.Livewire.find(root.getAttribute('wire:id'));
        if (component) { component.call('recordView', id); }
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-resource-open]');
        if (!trigger) { return; }
        event.preventDefault();

        var d = trigger.dataset;
        var title = d.title || 'Ressource';

        var heading = q('#resourceViewerTitle');
        heading.textContent = ' ' + title;
        heading.prepend(el('i', { 'class': 'fas ' + (d.icon || 'fa-file') + ' me-1' }));

        q('[data-rv-views]').innerHTML = '';
        q('[data-rv-views]').appendChild(el('i', { 'class': 'fa-solid fa-eye me-1' }));
        q('[data-rv-views]').append((d.views || '0') + ' vue(s)');

        var share = q('[data-rv-share]');
        share.innerHTML = '';
        if (d.share) { share.appendChild(buildShare(d.share, title)); }

        stage.innerHTML = '';
        stage.appendChild(buildPreview(d.type, d.url, title));
        q('[data-rv-filename]').textContent = d.url && d.filename ? 'Fichier : ' + d.filename : '';

        [openBtn, downloadBtn].forEach(function (btn) {
            btn.classList.toggle('d-none', !d.url);
            btn.setAttribute('href', d.url || '#');
        });

        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        recordView(trigger, d.resourceOpen);
    });

    // Vide le lecteur à la fermeture : coupe l'audio / la vidéo en cours.
    modalEl.addEventListener('hidden.bs.modal', function () {
        stage.innerHTML = '';
    });
})();

(function () {
    'use strict';

    /* ---------- Visionneuse de la galerie (#galleryViewer) ---------- */
    var modalEl = document.getElementById('galleryViewer');
    if (!modalEl || !window.bootstrap) {
        return;
    }

    var stage = modalEl.querySelector('[data-gv-stage]');
    var counter = modalEl.querySelector('[data-gv-counter]');
    var caption = modalEl.querySelector('[data-gv-caption]');
    var prevBtn = modalEl.querySelector('[data-gv-prev]');
    var nextBtn = modalEl.querySelector('[data-gv-next]');
    var items = [];
    var current = 0;

    // Relu à chaque ouverture : suit la pagination Livewire.
    function collectItems() {
        return Array.prototype.map.call(document.querySelectorAll('.gallery-items a.gallery-popup'), function (a) {
            return { url: a.getAttribute('href'), type: a.dataset.type || 'image', title: a.getAttribute('title') || '' };
        });
    }

    function render() {
        var item = items[current];
        stage.innerHTML = '';
        var media;
        if (item.type === 'video') {
            media = document.createElement('video');
            media.controls = true;
            media.autoplay = true;
            media.playsInline = true;
        } else {
            media = document.createElement('img');
            media.alt = item.title;
            stage.classList.add('is-loading');
            media.addEventListener('load', function () { stage.classList.remove('is-loading'); });
            media.addEventListener('error', function () { stage.classList.remove('is-loading'); });
        }
        media.src = item.url;
        media.className = 'gallery-viewer-media';
        stage.appendChild(media);

        caption.textContent = item.title;
        counter.textContent = (current + 1) + ' / ' + items.length;
        var single = items.length < 2;
        prevBtn.hidden = single;
        nextBtn.hidden = single;

        // Précharge les images voisines pour une navigation instantanée.
        [current - 1, current + 1].forEach(function (i) {
            var n = items[(i + items.length) % items.length];
            if (n && n.type === 'image') { new Image().src = n.url; }
        });
    }

    function go(step) {
        if (items.length < 2) { return; }
        current = (current + step + items.length) % items.length;
        render();
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('.gallery-items a.gallery-popup');
        if (!link) { return; }
        event.preventDefault();
        items = collectItems();
        current = Math.max(0, items.findIndex(function (it) { return it.url === link.getAttribute('href'); }));
        render();
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });

    prevBtn.addEventListener('click', function () { go(-1); });
    nextBtn.addEventListener('click', function () { go(1); });

    // Clic sur le fond (hors photo et hors boutons) : ferme la visionneuse.
    stage.addEventListener('click', function (event) {
        if (event.target === stage) { bootstrap.Modal.getInstance(modalEl).hide(); }
    });

    // Flèches du clavier (Échap est géré par Bootstrap).
    document.addEventListener('keydown', function (event) {
        if (!modalEl.classList.contains('show')) { return; }
        if (event.key === 'ArrowLeft') { go(-1); }
        if (event.key === 'ArrowRight') { go(1); }
    });

    // Balayage sur mobile.
    var startX = null;
    stage.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener('touchend', function (e) {
        if (startX === null) { return; }
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) { go(dx < 0 ? 1 : -1); }
        startX = null;
    });

    // Coupe une vidéo en cours à la fermeture.
    modalEl.addEventListener('hidden.bs.modal', function () { stage.innerHTML = ''; });
})();

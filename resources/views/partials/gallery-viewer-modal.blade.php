{{-- Visionneuse de la galerie (précédent / suivant), remplie par site.js. Hors du composant Livewire. --}}
<div class="modal fade gallery-viewer-modal" id="galleryViewer" tabindex="-1" aria-label="Visionneuse de photos" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="gallery-viewer-top">
                <span class="gallery-viewer-counter" data-gv-counter></span>
                <button type="button" class="gallery-viewer-close" data-bs-dismiss="modal" aria-label="Fermer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="gallery-viewer-stage" data-gv-stage></div>

            <button type="button" class="gallery-viewer-nav prev" data-gv-prev aria-label="Photo précédente">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="gallery-viewer-nav next" data-gv-next aria-label="Photo suivante">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <p class="gallery-viewer-caption" data-gv-caption></p>
        </div>
    </div>
</div>

{{-- Modal unique de lecture des ressources, rempli par site.js (hors des composants Livewire pour ne jamais être « morphé »). --}}
<div class="modal fade resource-viewer-modal" id="resourceViewer" tabindex="-1" aria-labelledby="resourceViewerTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resourceViewerTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3" data-rv-views></p>
                <div data-rv-share></div>
                <div class="resource-viewer-stage" data-rv-stage></div>
                <p class="small text-muted mt-3 mb-0 text-break" data-rv-filename></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" target="_blank" rel="noopener" class="btn btn-outline-primary d-none" data-rv-open>
                    <i class="fas fa-up-right-from-square"></i> Ouvrir
                </a>
                <a href="#" download class="btn btn-primary d-none" data-rv-download>
                    <i class="fas fa-download"></i> Télécharger
                </a>
            </div>
        </div>
    </div>
</div>

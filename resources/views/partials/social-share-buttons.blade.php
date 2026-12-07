@php
    $shareUrl = $shareUrl ?? url()->current();
    $shareTitle = $shareTitle ?? 'Croisade Eucharistique - Diocèse de Goma';
    $shareDescription = $shareDescription ?? '';
    $shareCompact = $shareCompact ?? false;
    $shareLabel = $shareLabel ?? 'Partager';
    $shareText = trim($shareTitle . ($shareDescription ? ' - ' . $shareDescription : ''));
    $whatsappUrl = 'https://wa.me/?text=' . rawurlencode(trim($shareText . ' ' . $shareUrl));
    $facebookUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($shareUrl);
    $xUrl = 'https://twitter.com/intent/tweet?url=' . rawurlencode($shareUrl) . '&text=' . rawurlencode($shareText);
@endphp

<div class="social-share-box{{ $shareCompact ? ' is-compact' : '' }}" aria-label="Partager sur les réseaux sociaux">
    @if (! $shareCompact)
        <span class="social-share-label">{{ $shareLabel }}</span>
    @endif
    <a class="social-share-btn whatsapp" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="Partager sur WhatsApp" title="Partager sur WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <a class="social-share-btn facebook" href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="Partager sur Facebook" title="Partager sur Facebook">
        <i class="fa-brands fa-facebook-f"></i>
    </a>
    <a class="social-share-btn x-twitter" href="{{ $xUrl }}" target="_blank" rel="noopener" aria-label="Partager sur X" title="Partager sur X">
        <i class="fa-brands fa-x-twitter"></i>
    </a>
    <button class="social-share-btn copy-link" type="button" onclick="if (navigator.clipboard) { navigator.clipboard.writeText(@js($shareUrl)); this.classList.add('copied'); setTimeout(() => this.classList.remove('copied'), 1500); }" aria-label="Copier le lien" title="Copier le lien">
        <i class="fa-solid fa-link"></i>
    </button>
</div>
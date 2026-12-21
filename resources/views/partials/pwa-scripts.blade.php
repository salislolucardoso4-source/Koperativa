<!-- PWA Service Worker & Install Prompt -->
<div id="pwa-install-banner" style="display:none; position:fixed; bottom:18px; right:18px; z-index:9999; background:#064e3b; color:#ffffff; border:1px solid rgba(167,243,208,0.4); border-radius:14px; padding:12px 14px; box-shadow:0 14px 32px rgba(0,0,0,0.28); max-width:310px; font-family:inherit;">
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="{{ asset('icons/icon-192x192.png') }}" alt="KSP-TL" style="width:40px; height:40px; border-radius:10px; background:#fff; padding:2px; flex-shrink:0;">
        <div style="flex:1; min-width:0;">
            <div style="font-size:13px; font-weight:700; line-height:1.2;">Instala App KSP-TL</div>
            <div style="font-size:11px; color:#d1fae5; line-height:1.3;">Asesu lalais husi ekran prinsipál</div>
        </div>
        <button type="button" id="pwa-install-btn" style="background:#fbbf24; color:#064e3b; border:none; border-radius:999px; padding:6px 12px; font-size:12px; font-weight:700; cursor:pointer; white-space:nowrap;">
            Instala
        </button>
        <button type="button" id="pwa-dismiss-btn" aria-label="Taka" style="background:transparent; color:#a7f3d0; border:none; font-size:18px; line-height:1; cursor:pointer; padding:0 2px;">
            &times;
        </button>
    </div>
</div>
<script>
(function () {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register("{{ asset('sw.js') }}", {
                scope: "{{ rtrim(url('/'), '/') }}/"
            }).catch(function (err) {
                console.warn('PWA SW registration skipped:', err);
            });
        });
    }

    let deferredPrompt = null;
    const banner = document.getElementById('pwa-install-banner');
    const installBtn = document.getElementById('pwa-install-btn');
    const dismissBtn = document.getElementById('pwa-dismiss-btn');

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        if (banner && !sessionStorage.getItem('ksp_pwa_dismissed')) {
            banner.style.display = 'block';
        }
    });

    if (installBtn) {
        installBtn.addEventListener('click', async function () {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            if (banner) banner.style.display = 'none';
        });
    }

    if (dismissBtn) {
        dismissBtn.addEventListener('click', function () {
            sessionStorage.setItem('ksp_pwa_dismissed', '1');
            if (banner) banner.style.display = 'none';
        });
    }

    window.addEventListener('appinstalled', function () {
        deferredPrompt = null;
        if (banner) banner.style.display = 'none';
    });
})();
</script>

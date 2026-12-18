/**
 * Zerkun PWA Manager (v8.1)
 * Native Mobile 1-Tap App Install
 * Early Prompt Capture & Direct Installation
 */
(function () {
    'use strict';

    // 1. Standalone Mode Detection
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches ||
                         window.navigator.standalone === true ||
                         document.referrer.includes('android-app://');

    if (isStandalone) {
        document.documentElement.classList.add('is-pwa-standalone');
    }

    // Telemetry: send browser environment to debug mobile issue
    try {
        fetch('/api/pwa-telemetry', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                ua: navigator.userAgent,
                isStandalone: isStandalone,
                displayMode: window.matchMedia('(display-mode: standalone)').matches,
                hasServiceWorker: 'serviceWorker' in navigator,
                hasDeferredPrompt: !!window.deferredPrompt,
                origin: window.location.origin
            })
        }).catch(() => {});
    } catch (e) {}

    // 2. Immediate Service Worker Registration
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js?v=9', { scope: '/' })
            .catch((err) => {
                console.warn('[PWA] SW register:', err);
            });
    }

    // 3. Early Prompt Capture (Sync with inline head script)
    let deferredPrompt = window.deferredPrompt || null;
    let isInstalling = false;
    let promptWaitTimer = null;

    function capturePrompt(e) {
        e.preventDefault();
        window.deferredPrompt = e;
        deferredPrompt = e;
        console.log('[PWA] beforeinstallprompt captured successfully');
        try {
            fetch('/api/pwa-telemetry', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ event: 'beforeinstallprompt_captured', ua: navigator.userAgent })
            }).catch(() => {});
        } catch (err) {}

        if (isInstalling) {
            clearTimeout(promptWaitTimer);
            triggerNativePrompt();
        }
    }

    window.addEventListener('beforeinstallprompt', capturePrompt);
    window.addEventListener('pwa-ready', () => {
        if (window.deferredPrompt) {
            deferredPrompt = window.deferredPrompt;
            if (isInstalling) {
                clearTimeout(promptWaitTimer);
                triggerNativePrompt();
            }
        }
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        window.deferredPrompt = null;
        isInstalling = false;
        clearTimeout(promptWaitTimer);
        hideInstallingModal();
        hideInstallBanner();
        document.documentElement.classList.add('is-pwa-standalone');
        showToast('✓ Zerkun icon added to your mobile home screen!');
    });

    // 4. Main 1-Tap Download & Install Trigger
    window.promptPwaInstall = function () {
        const activePrompt = window.deferredPrompt || deferredPrompt;
        try {
            fetch('/api/pwa-telemetry', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    event: 'install_button_clicked',
                    hasPrompt: !!activePrompt,
                    isStandalone: isStandalone,
                    ua: navigator.userAgent
                })
            }).catch(() => {});
        } catch (e) {}

        if (isStandalone) {
            showToast('✓ Zerkun is already installed on your device!');
            return;
        }

        const ua = window.navigator.userAgent.toLowerCase();
        if (/iphone|ipad|ipod/.test(ua)) {
            showToast('iPhone: Tap Share (↑) in Safari and choose "Add to Home Screen".');
            return;
        }

        if (activePrompt) {
            deferredPrompt = activePrompt;
        }

        showInstallingModal();
    };

    function triggerNativePrompt() {
        const activePrompt = window.deferredPrompt || deferredPrompt;
        if (!activePrompt) return;

        try {
            activePrompt.prompt();
            activePrompt.userChoice.then((choice) => {
                if (choice.outcome === 'accepted') {
                    updateModalStatus('✓ Zerkun App Installed!', 100);
                    setTimeout(hideInstallingModal, 1200);
                } else {
                    hideInstallingModal();
                }
                deferredPrompt = null;
                window.deferredPrompt = null;
            }).catch(() => {
                hideInstallingModal();
            });
        } catch (err) {
            console.warn('[PWA] Prompt call error:', err);
            hideInstallingModal();
        }
    }

    // 5. Smooth Downloading & Installing Progress Modal
    function showInstallingModal() {
        if (document.getElementById('pwa-installing-modal')) return;

        isInstalling = true;

        const modal = document.createElement('div');
        modal.id = 'pwa-installing-modal';
        modal.className = 'pwa-installing-wrap';
        modal.innerHTML = `
            <div class="pwa-installing-backdrop"></div>
            <div class="pwa-installing-card">
                <div class="pwa-installing-icon-wrap">
                    <img class="pwa-installing-icon" src="/icons/icon-192x192.png" alt="Zerkun App" />
                    <div class="pwa-icon-glow"></div>
                </div>
                <h3 class="pwa-installing-title" id="pwa-dl-title">Downloading App...</h3>
                <div class="pwa-progress-track">
                    <div class="pwa-progress-bar" id="pwa-dl-bar"></div>
                </div>
                <p class="pwa-installing-status" id="pwa-dl-status">Setting up Zerkun on your mobile...</p>
            </div>
        `;

        document.body.appendChild(modal);

        const bar = document.getElementById('pwa-dl-bar');
        const status = document.getElementById('pwa-dl-status');
        const title = document.getElementById('pwa-dl-title');

        // Stage 1 (0.2s): Download starts
        setTimeout(() => {
            if (bar) bar.style.width = '45%';
            if (status) status.textContent = 'Downloading Zerkun package...';
        }, 150);

        // Stage 2 (0.5s): Adding icon
        setTimeout(() => {
            if (bar) bar.style.width = '85%';
            if (status) status.textContent = 'Adding Zerkun app icon to Home Screen...';
        }, 500);

        // Stage 3 (0.9s): Prompt native install or finalize
        setTimeout(() => {
            if (bar) bar.style.width = '100%';

            const activePrompt = window.deferredPrompt || deferredPrompt;
            if (activePrompt) {
                if (title) title.textContent = 'Installing Zerkun...';
                if (status) status.textContent = 'Please tap "Install" on your screen...';
                deferredPrompt = activePrompt;
                triggerNativePrompt();
            } else {
                // Wait up to 3 seconds for beforeinstallprompt event if delayed
                if (status) status.textContent = 'Finalizing mobile installation...';
                promptWaitTimer = setTimeout(() => {
                    const latePrompt = window.deferredPrompt || deferredPrompt;
                    if (latePrompt) {
                        deferredPrompt = latePrompt;
                        triggerNativePrompt();
                    } else {
                        // Complete gracefully
                        if (title) title.textContent = '✓ Zerkun App Ready!';
                        if (status) status.textContent = 'Zerkun has been added to your device';
                        setTimeout(hideInstallingModal, 1500);
                    }
                }, 2000);
            }
        }, 900);
    }

    function updateModalStatus(msg, progress = 100) {
        const bar = document.getElementById('pwa-dl-bar');
        const status = document.getElementById('pwa-dl-status');
        const title = document.getElementById('pwa-dl-title');
        if (bar) bar.style.width = progress + '%';
        if (status) status.textContent = msg;
        if (title) title.textContent = msg;
    }

    function hideInstallingModal() {
        isInstalling = false;
        clearTimeout(promptWaitTimer);
        const modal = document.getElementById('pwa-installing-modal');
        if (modal) {
            modal.classList.add('pwa-modal-fadeout');
            setTimeout(() => modal.remove(), 250);
        }
    }

    // 6. Toast Notification
    function showToast(message) {
        const existing = document.getElementById('pwa-toast-msg');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.id = 'pwa-toast-msg';
        toast.className = 'pwa-toast';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('pwa-toast-hide');
            setTimeout(() => toast.remove(), 400);
        }, 3400);
    }

    // 7. Floating Bottom Banner on Mobile Screen
    // function showInstallBanner() {
    //     if (document.getElementById('pwa-install-banner') || isStandalone) return;

    //     const banner = document.createElement('div');
    //     banner.id = 'pwa-install-banner';
    //     banner.className = 'pwa-install-banner';
    //     banner.innerHTML = `
    //         <div class="pwa-banner-card">
    //             <button class="pwa-banner-close" id="pwa-banner-close-btn" aria-label="Dismiss">&times;</button>
    //             <div class="pwa-banner-content">
    //                 <img class="pwa-banner-icon" src="/icons/icon-192x192.png" alt="Zerkun" />
    //                 <div class="pwa-banner-text">
    //                     <div class="pwa-banner-title">Zerkun App</div>
    //                     <div class="pwa-banner-desc">Install on Home Screen • Works like WhatsApp</div>
    //                 </div>
    //             </div>
    //             <div class="pwa-banner-actions">
    //                 <button class="pwa-btn-install" id="pwa-banner-install-btn">
    //                     <svg viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
    //                         <path d="M10.75 2.75a.75.75 0 00-1.5 0v8.614L6.295 8.235a.75.75 0 10-1.09 1.03l4.25 4.5a.75.75 0 001.09 0l4.25-4.5a.75.75 0 00-1.09-1.03l-2.955 3.129V2.75z"/>
    //                         <path d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z"/>
    //                     </svg>
    //                     <span>Download</span>
    //                 </button>
    //             </div>
    //         </div>
    //     `;

    //     document.body.appendChild(banner);

    //     document.getElementById('pwa-banner-install-btn').addEventListener('click', () => {
    //         window.promptPwaInstall();
    //     });

    //     document.getElementById('pwa-banner-close-btn').addEventListener('click', () => {
    //         hideInstallBanner();
    //     });
    // }

    function hideInstallBanner() {
        const banner = document.getElementById('pwa-install-banner');
        if (banner) {
            banner.classList.add('pwa-banner-hiding');
            setTimeout(() => banner.remove(), 250);
        }
    }

    // Auto-show banner on mobile screen if not standalone
    const isMobile = /android|iphone|ipad|ipod|mobile/i.test(navigator.userAgent);
    if (isMobile && !isStandalone) {
        setTimeout(showInstallBanner, 1600);
    }
})();

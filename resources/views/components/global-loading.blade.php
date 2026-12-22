<div id="global-loading-overlay" class="global-loading-overlay" role="status" aria-live="polite"
    aria-hidden="true">
    <div class="global-loading-content">
        <span class="spinner-border" aria-hidden="true"></span>
        <span>Loading...</span>
    </div>
</div>

<style>
    .global-loading-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        visibility: hidden;
        opacity: 0;
        background: rgba(0, 0, 0, 0.55);
        transition: opacity 0.15s ease, visibility 0.15s ease;
    }

    .global-loading-overlay.is-visible {
        visibility: visible;
        opacity: 1;
    }

    .global-loading-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        border-radius: 0.75rem;
        color: #fff;
        background: rgba(33, 37, 41, 0.95);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.35);
        font-size: 1rem;
        font-weight: 600;
    }
</style>

<script>
    (() => {
        const overlay = document.getElementById('global-loading-overlay');
        if (!overlay) return;

        let activeLivewireRequests = 0;
        let fallbackTimer;

        const showLoading = () => {
            clearTimeout(fallbackTimer);
            overlay.classList.add('is-visible');
            overlay.setAttribute('aria-hidden', 'false');
        };

        const hideLoading = () => {
            if (activeLivewireRequests > 0) return;
            overlay.classList.remove('is-visible');
            overlay.setAttribute('aria-hidden', 'true');
        };

        const startLoading = () => {
            showLoading();
            fallbackTimer = window.setTimeout(hideLoading, 800);
        };

        document.addEventListener('click', (event) => {
            const control = event.target.closest(
                'button, a, [role="button"], input[type="button"], input[type="submit"]'
            );

            if (!control || control.disabled || control.getAttribute('aria-disabled') === 'true') return;
            if (control.hasAttribute('data-no-loading')) return;

            startLoading();
        }, true);

        document.addEventListener('submit', (event) => {
            if (event.defaultPrevented) return;
            startLoading();
        }, true);

        document.addEventListener('livewire:init', () => {
            Livewire.hook('commit', ({
                succeed,
                fail
            }) => {
                activeLivewireRequests += 1;
                showLoading();

                const finishRequest = () => {
                    activeLivewireRequests = Math.max(0, activeLivewireRequests - 1);
                    if (activeLivewireRequests === 0) hideLoading();
                };

                succeed(finishRequest);
                fail(finishRequest);
            });
        });

        window.addEventListener('pageshow', hideLoading);
    })();
</script>

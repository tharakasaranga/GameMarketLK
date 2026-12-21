<x-layouts.app title="Contact Us - LK Game Market">
    <div class="container py-5" style="max-width: 700px;">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body p-4 p-md-5">
                <h2 class="fw-bold mb-3"><i class="bi bi-headset text-primary me-2"></i>Contact Us / Report Scam</h2>
                <p class="text-body-secondary mb-4">
                    Have a question about credit top-ups, ad banners, or want to report a suspicious listing? Reach out
                    to our admin team on WhatsApp.
                </p>

                <div class="mb-4">
                    <span class="badge bg-info-subtle text-info px-3 py-2">
                        <i class="bi bi-clock me-1"></i>Operating Hours: 8:00 AM – 10:00 PM (SLST)
                    </span>
                </div>

                <a href="https://wa.me/{{ env('ADMIN_WHATSAPP_NUMBER', '94700000000') }}?text={{ urlencode('Hi LK Game Market Admin, I need help / want to report a listing.') }}"
                    target="_blank" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-whatsapp me-2"></i>Chat with Admin on WhatsApp
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>

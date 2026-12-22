<div class="container py-4">
    {{-- Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-wallet2 text-primary me-2"></i>Wallet & Credit Top-Up</h3>
            <small class="text-body-secondary">Manual Bank Transfer / LankaQR — 0% gateway fees, approved within 5–15
                mins.</small>
        </div>
        <div class="card border-0 shadow-sm rounded-3 px-4 py-2 text-center bg-warning-subtle">
            <small class="text-body-secondary d-block">Current Balance</small>
            <span class="fs-4 fw-bold text-warning-emphasis">
                <i class="bi bi-coin text-warning me-1"></i>{{ auth()->user()->credits }} Credits
            </span>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Select Package + Bank Details --}}
        <div class="col-lg-7">
            {{-- 1. Select Credit Package --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4 bg-body">
                <div class="card-header bg-body-tertiary fw-bold">
                    1. Select a Credit Pack
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($packages as $key => $pack)
                            <div class="col-12 col-sm-6">
                                <div wire:click="selectPack('{{ $key }}')"
                                    class="card h-100 cursor-pointer border-2 rounded-3 {{ $selectedPack === $key ? 'border-primary bg-primary-subtle' : 'border-secondary-subtle bg-body' }}">
                                    <div class="card-body text-center">
                                        <h6 class="fw-bold mb-1">{{ $pack['name'] }}</h6>
                                        <div class="fs-3 fw-bold text-primary">Rs. {{ $pack['price'] }}</div>
                                        <div class="badge bg-success mb-2">{{ $pack['credits'] }} Post Credits</div>
                                        <div class="small text-body-secondary">{{ $pack['per_post'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 2. Bank Transfer Details --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4 bg-body">
                <div class="card-header bg-body-tertiary fw-bold">
                    2. Transfer Rs. {{ $activePack['price'] }} to This Account
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        <li
                            class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 px-0">
                            <span class="text-body-secondary">Bank</span>
                            <span class="fw-semibold">Peoples Bank</span>
                        </li>
                        <li
                            class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 px-0">
                            <span class="text-body-secondary">Branch</span>
                            <span class="fw-semibold">Veyangoda Branch</span>
                        </li>
                        <li
                            class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 px-0">
                            <span class="text-body-secondary">Account Name</span>
                            <span class="fw-semibold">K.A.Tharaka Saranga</span>
                        </li>
                        <li
                            class="gm-copy-box list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 px-3 py-3 rounded-3">
                            <span class="text-body-secondary">Account Number</span>
                            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                                <span class="fw-bold fs-5 text-primary" id="bank-acc-no">079200277681766</span>
                                <button type="button"
                                    class="btn btn-outline-primary btn-sm w-100 w-sm-auto touch-target"
                                    onclick="copyBankAccount(this)">
                                    <i class="bi bi-clipboard me-1"></i>Copy
                                </button>
                            </div>
                        </li>
                    </ul>

                    <div class="alert alert-info small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Transfer කරද්දී Reference/Remark එකට ඔයාගේ <strong>Email</strong> එක හෝ <strong>WhatsApp
                            Number</strong> එක දාන්න.
                    </div>
                </div>
            </div>

            {{-- 3. Send Receipt on WhatsApp --}}
            <div class="card border-0 shadow-sm rounded-3 bg-body">
                <div class="card-header bg-body-tertiary fw-bold">
                    3. Send Receipt for Approval
                </div>
                <div class="card-body text-center">
                    <p class="small text-body-secondary mb-3">
                        ගෙවීම කළ පසු Slip / Screenshot එක පහත බට්න් එක ක්ලික් කර WhatsApp හරහා එවන්න.
                        <strong>(Operating hours: {{ $topupOperatingHours }})</strong>
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                        <button wire:click="createPendingRequest" wire:target="createPendingRequest"
                            wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                            class="btn btn-outline-secondary w-100 w-sm-auto touch-target">
                            <span wire:loading.remove wire:target="createPendingRequest"><i
                                    class="bi bi-journal-plus me-1"></i>Log Request</span>
                            <span wire:loading wire:target="createPendingRequest"><span
                                    class="spinner-border spinner-border-sm me-1"></span>Logging...</span>
                        </button>
                        <a href="{{ $this->whatsappReceiptUrl }}" target="_blank"
                            class="btn btn-success w-100 w-sm-auto touch-target fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i>Send Receipt on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: LankaQR --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 text-center mb-4 bg-body">
                <div class="card-header bg-body-tertiary fw-bold">
                    <i class="bi bi-qr-code-scan me-1"></i>Scan & Pay via LankaQR
                </div>
                <div class="card-body p-4">
                    <img src="{{ asset('images/lankaQr.jpeg') }}"
                        onerror="this.src='https://placehold.co/280x280?text=Add+Your+LankaQR+Here'" alt="LankaQR"
                        class="gm-qr-image img-fluid rounded border mb-3">
                    <p class="small text-body-secondary mb-0">
                        Use any Sri Lankan banking app (BOC, Sampath, Commercial, HNB, FriMi, Genie, etc.) to scan and
                        pay <strong>Rs. {{ $activePack['price'] }}</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Transactions Table --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden mt-4 bg-body">
        <div class="card-header bg-body-tertiary fw-bold">
            Recent Top-Up History
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-body-tertiary">
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Credits</th>
                        <th class="d-none d-md-table-cell">Note</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $tx)
                        <tr>
                            <td class="small">{{ $tx->created_at->format('Y-m-d h:i A') }}</td>
                            <td class="fw-bold">Rs. {{ number_format($tx->amount_lkr) }}</td>
                            <td>+{{ $tx->credits_added }}</td>
                            <td class="d-none d-md-table-cell small text-body-secondary">
                                {{ $tx->reference_note ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $tx->status->color() }}">
                                    {{ $tx->status->toString() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-body-secondary small">
                                No top-up transactions yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        async function copyBankAccount(button) {
            const accNo = document.getElementById('bank-acc-no').innerText.trim();
            const originalHtml = button.innerHTML;
            button.disabled = true;
            button.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Copying...';

            try {
                await navigator.clipboard.writeText(accNo);
                button.innerHTML = '<i class="bi bi-check-lg me-1"></i>Copied!';
                button.classList.remove('btn-outline-primary');
                button.classList.add('btn-success');
                showToast('success', 'Account number copied: ' + accNo);
                setTimeout(() => {
                    button.innerHTML = originalHtml;
                    button.classList.remove('btn-success');
                    button.classList.add('btn-outline-primary');
                }, 1800);
            } catch (error) {
                showToast('error', 'Unable to copy account number: ' + error.message);
                button.innerHTML = originalHtml;
            } finally {
                button.disabled = false;
            }
        }
    </script>
</div>

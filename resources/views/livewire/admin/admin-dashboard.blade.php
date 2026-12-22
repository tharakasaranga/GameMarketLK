<div class="container py-4">
    {{-- Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-shield-lock text-danger me-2"></i>Admin Dashboard</h3>
            <small class="text-body-secondary">Manage credit approvals, moderate reported posts, and ban
                scammers.</small>
        </div>
        <span class="badge rounded-pill {{ !$postApprovalRequired ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-body-secondary' }} px-3 py-2">
            <i class="bi bi-lightning-charge me-1"></i>{{ __('messages.auto_approval') }}:
            {{ !$postApprovalRequired ? __('messages.on') : __('messages.off') }}
        </span>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-body admin-kpi">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                    <div>
                        <small class="text-body-secondary">Pending Top-ups</small>
                        <div class="fs-3 fw-bold text-warning">{{ $pendingTxCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-body admin-kpi">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger-subtle text-danger-emphasis p-3">
                        <i class="bi bi-flag fs-4"></i>
                    </div>
                    <div>
                        <small class="text-body-secondary">Reported Posts</small>
                        <div class="fs-3 fw-bold text-danger">{{ $reportedPostsCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-body admin-kpi">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success-emphasis p-3">
                        <i class="bi bi-controller fs-4"></i>
                    </div>
                    <div>
                        <small class="text-body-secondary">Active Posts</small>
                        <div class="fs-3 fw-bold text-success">{{ $activePostsCount }}</div>
                        <div class="small text-body-secondary">
                            {{ $pendingPostsCount }} pending · {{ $expiredPostsCount }} expired
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-body admin-kpi">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <small class="text-body-secondary">Total Users</small>
                        <div class="fs-3 fw-bold text-primary">{{ $totalUsers }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation Tabs --}}
    <ul class="nav nav-pills flex-nowrap overflow-auto gap-2 mb-4">
        <li class="nav-item">
            <button wire:click="switchTab('credits')" wire:target="switchTab" wire:loading.attr="disabled"
                wire:loading.class="opacity-75 cursor-wait"
                class="nav-link touch-target {{ $activeTab === 'credits' ? 'active fw-bold' : '' }}">
                <i class="bi bi-coin me-1"></i>Credit Approvals
                @if ($pendingTxCount > 0)
                    <span class="badge bg-warning text-dark ms-1">{{ $pendingTxCount }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item">
            <button wire:click="switchTab('posts')" wire:target="switchTab" wire:loading.attr="disabled"
                wire:loading.class="opacity-75 cursor-wait"
                class="nav-link touch-target {{ $activeTab === 'posts' ? 'active fw-bold' : '' }}">
                <i class="bi bi-flag me-1"></i>Post Moderation
                @if ($reportedPostsCount > 0)
                    <span class="badge bg-danger ms-1">{{ $reportedPostsCount }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item">
            <button wire:click="switchTab('users')" wire:target="switchTab" wire:loading.attr="disabled"
                wire:loading.class="opacity-75 cursor-wait"
                class="nav-link touch-target {{ $activeTab === 'users' ? 'active fw-bold' : '' }}">
                <i class="bi bi-people me-1"></i>User Management
            </button>
        </li>
        <li class="nav-item">
            <button wire:click="switchTab('settings')" wire:target="switchTab"
                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                class="nav-link touch-target {{ $activeTab === 'settings' ? 'active fw-bold' : '' }}">
                <i class="bi bi-gear me-1"></i>{{ __('messages.settings') }}
            </button>
        </li>
    </ul>

    {{-- TAB 1: Credit Approvals & Manual Top-up --}}
    @if ($activeTab === 'credits')
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4 bg-body">
            <div class="card-header bg-body-tertiary fw-bold">
                Pending Top-up Requests
            </div>
            <div class="d-md-none p-3 d-grid gap-3">
                @forelse ($pendingTx as $tx)
                    <article class="gm-list-card card border border-secondary-subtle rounded-4">
                        <div class="card-body">
                            <div class="fw-bold">{{ $tx->user->name }}</div>
                            <div class="small text-body-secondary mb-3">{{ $tx->user->email }}</div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Rs. {{ number_format($tx->amount_lkr) }}</span>
                                <span class="fw-bold text-warning">+{{ $tx->credits_added }} credits</span>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button wire:click="approveTransaction({{ $tx->id }})" wire:target="approveTransaction"
                                    wire:loading.attr="disabled" class="btn btn-success btn-sm touch-target">
                                    <span wire:loading.remove wire:target="approveTransaction"><i class="bi bi-check-lg me-1"></i>Approve</span>
                                    <span wire:loading wire:target="approveTransaction"><span class="spinner-border spinner-border-sm me-1"></span>Approve</span>
                                </button>
                                <button wire:click="rejectTransaction({{ $tx->id }})" wire:target="rejectTransaction"
                                    wire:loading.attr="disabled" class="btn btn-outline-danger btn-sm touch-target">
                                    <span wire:loading.remove wire:target="rejectTransaction"><i class="bi bi-x-lg me-1"></i>Reject</span>
                                    <span wire:loading wire:target="rejectTransaction"><span class="spinner-border spinner-border-sm me-1"></span>Reject</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="text-center py-5 text-body-secondary">No pending credit requests.</div>
                @endforelse
            </div>
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th>User</th>
                            <th class="d-none d-md-table-cell">Amount</th>
                            <th class="d-none d-md-table-cell">Credits</th>
                            <th class="d-none d-md-table-cell">Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendingTx as $tx)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $tx->user->name }}</div>
                                    <small class="text-body-secondary">{{ $tx->user->email }} •
                                        {{ $tx->user->whatsapp_number }}</small>
                                    <div class="d-md-none small text-body-secondary mt-1">
                                        Rs. {{ number_format($tx->amount_lkr) }} ·
                                        +{{ $tx->credits_added }} credits ·
                                        {{ $tx->created_at->format('Y-m-d') }}
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell fw-bold">Rs.
                                    {{ number_format($tx->amount_lkr) }}</td>
                                <td class="d-none d-md-table-cell"><span
                                        class="badge bg-warning text-dark">+{{ $tx->credits_added }}</span></td>
                                <td class="d-none d-md-table-cell small">
                                    {{ $tx->created_at->format('Y-m-d h:i A') }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button wire:click="approveTransaction({{ $tx->id }})"
                                            wire:target="approveTransaction" wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-success touch-target">
                                            <span wire:loading.remove wire:target="approveTransaction"><i
                                                    class="bi bi-check-lg me-1"></i>Approve</span>
                                            <span wire:loading wire:target="approveTransaction"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                        <button wire:click="rejectTransaction({{ $tx->id }})"
                                            wire:target="rejectTransaction" wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-danger touch-target">
                                            <span wire:loading.remove wire:target="rejectTransaction">Reject</span>
                                            <span wire:loading wire:target="rejectTransaction"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-body-secondary small">
                                    No pending credit requests.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- TAB 2: Post Moderation --}}
    @if ($activeTab === 'posts')
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-body">
            <div class="card-header bg-body-tertiary fw-bold">
                All Posts (Reported First)
            </div>
            <div class="d-md-none p-3 d-grid gap-3">
                @forelse ($posts as $post)
                    <article class="gm-list-card card border border-secondary-subtle rounded-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $post->title }}</h6>
                            <div class="small text-body-secondary mb-3">{{ $post->game->name }} · Rs. {{ number_format($post->price_lkr) }} · {{ $post->reports_count }} reports</div>
                            <div class="d-flex flex-wrap gap-2">
                                <button wire:click="approvePost({{ $post->id }})" wire:target="approvePost"
                                    wire:loading.attr="disabled" class="btn btn-outline-success btn-sm touch-target">
                                    <span wire:loading.remove wire:target="approvePost"><i class="bi bi-check-lg me-1"></i>Approve</span>
                                    <span wire:loading wire:target="approvePost"><span class="spinner-border spinner-border-sm me-1"></span>Approve</span>
                                </button>
                                <button wire:click="removePost({{ $post->id }})" wire:target="removePost"
                                    wire:loading.attr="disabled" class="btn btn-outline-danger btn-sm touch-target">
                                    <span wire:loading.remove wire:target="removePost"><i class="bi bi-trash me-1"></i>Remove</span>
                                    <span wire:loading wire:target="removePost"><span class="spinner-border spinner-border-sm me-1"></span>Remove</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="text-center py-5 text-body-secondary">No posts found.</div>
                @endforelse
            </div>
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th>Post</th>
                            <th class="d-none d-md-table-cell">Seller</th>
                            <th class="d-none d-md-table-cell">Reports</th>
                            <th class="d-none d-md-table-cell">Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $post->title }}</div>
                                    <small class="text-body-secondary">{{ $post->game->name }} • Rs.
                                        {{ number_format($post->price_lkr) }}</small>
                                    <div class="d-md-none small text-body-secondary mt-1">
                                        {{ $post->user->name }} · {{ $post->reports_count }} reports ·
                                        {{ $post->status->toString() }}
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <div class="small">{{ $post->user->name }}</div>
                                    <small class="text-body-secondary">{{ $post->whatsapp_contact }}</small>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if ($post->reports_count > 0)
                                        <span class="badge bg-danger">{{ $post->reports_count }} Reports</span>
                                    @else
                                        <span class="small text-body-secondary">0</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge bg-{{ $post->status->color() }}">
                                        {{ $post->status->toString() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button wire:click="approvePost({{ $post->id }})"
                                            wire:target="approvePost" wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-success touch-target">
                                            <span wire:loading.remove wire:target="approvePost">Approve</span>
                                            <span wire:loading wire:target="approvePost"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                        <button wire:click="removePost({{ $post->id }})" wire:target="removePost"
                                            wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-danger touch-target">
                                            <span wire:loading.remove wire:target="removePost">Remove</span>
                                            <span wire:loading wire:target="removePost"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-body-secondary small">No posts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $posts->links() }}</div>
        </div>
    @endif

    {{-- TAB 3: User Management & Manual Top-up --}}
    @if ($activeTab === 'users')
        @if ($selectedUserId)
            <div class="card border-primary shadow-sm rounded-3 mb-4 bg-body">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Add Manual Credits (User ID: #{{ $selectedUserId }})</h6>
                    <form wire:submit="addManualCredits" class="row g-2 align-items-end">
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small">Credits to Add</label>
                            <input type="number" wire:model="manualCredits" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small">Amount (LKR)</label>
                            <input type="number" wire:model="manualAmountLkr" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label small">Reference Note</label>
                            <input type="text" wire:model="manualNote" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-sm-6 col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-success btn-sm w-100 touch-target"
                                wire:loading.attr="disabled" wire:target="addManualCredits"
                                wire:loading.class="opacity-75 cursor-wait">
                                <span wire:loading.remove wire:target="addManualCredits">Add</span>
                                <span wire:loading wire:target="addManualCredits"><span
                                        class="spinner-border spinner-border-sm"></span></span>
                            </button>
                            <button type="button" wire:click="$set('selectedUserId', null)"
                                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                class="btn btn-outline-secondary btn-sm touch-target">×</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-body">
            <div
                class="card-header bg-body-tertiary d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <span class="fw-bold">Users List</span>
                <div class="gm-search-group input-group input-group-sm w-100">
                    <input type="text" wire:model.live.debounce.300ms="userSearch" class="form-control"
                        placeholder="Search email / WhatsApp...">
                    @if ($userSearch !== '')
                        <button type="button" wire:click="$set('userSearch', '')" class="btn btn-outline-secondary"
                            aria-label="{{ __('messages.clear_search') }}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    @endif
                    <span wire:loading wire:target="userSearch" class="input-group-text bg-body-tertiary"><span
                            class="spinner-border spinner-border-sm text-primary"></span></span>
                </div>
            </div>
            @if ($userSearch !== '')
                <div class="card-body border-top py-2 d-flex flex-wrap align-items-center gap-2 small">
                    <span class="text-body-secondary">{{ __('messages.active_filters') }}:</span>
                    <span class="badge bg-primary-subtle text-primary">“{{ $userSearch }}”</span>
                    <button type="button" wire:click="$set('userSearch', '')"
                        class="btn btn-link btn-sm text-decoration-none p-0">
                        {{ __('messages.reset_filters') }}
                    </button>
                </div>
            @endif
            <div class="d-md-none p-3 d-grid gap-3">
                @foreach ($users as $user)
                    <article class="gm-list-card card border border-secondary-subtle rounded-4">
                        <div class="card-body">
                            <div class="fw-bold">{{ $user->name }}</div>
                            <div class="small text-body-secondary mb-3">{{ $user->email }} · {{ $user->credits }} credits</div>
                            <div class="d-flex flex-wrap gap-2">
                                <button wire:click="selectUserForTopup({{ $user->id }})"
                                    wire:target="selectUserForTopup" wire:loading.attr="disabled"
                                    class="btn btn-outline-primary btn-sm touch-target">
                                    <span wire:loading.remove wire:target="selectUserForTopup"><i class="bi bi-plus-lg me-1"></i>Credits</span>
                                    <span wire:loading wire:target="selectUserForTopup"><span class="spinner-border spinner-border-sm me-1"></span>Credits</span>
                                </button>
                                <button wire:click="toggleBan({{ $user->id }})" wire:target="toggleBan"
                                    wire:loading.attr="disabled"
                                    class="btn btn-sm touch-target {{ $user->is_banned ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                    <span wire:loading.remove wire:target="toggleBan"><i class="bi bi-{{ $user->is_banned ? 'unlock' : 'ban' }} me-1"></i>{{ $user->is_banned ? 'Unban' : 'Ban' }}</span>
                                    <span wire:loading wire:target="toggleBan"><span class="spinner-border spinner-border-sm me-1"></span>{{ $user->is_banned ? 'Unban' : 'Ban' }}</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th>User</th>
                            <th class="d-none d-md-table-cell">Role</th>
                            <th class="d-none d-md-table-cell">Credits</th>
                            <th class="d-none d-md-table-cell">Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <small class="text-body-secondary">{{ $user->email }} •
                                        {{ $user->whatsapp_number ?? 'No WA' }}</small>
                                    <div class="d-md-none small text-body-secondary mt-1">
                                        {{ $user->role->toString() }} · {{ $user->credits }} credits ·
                                        {{ $user->is_banned ? 'Banned' : 'Active' }}
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span
                                        class="badge bg-{{ $user->role->color() }}">{{ $user->role->toString() }}</span>
                                </td>
                                <td class="d-none d-md-table-cell fw-bold">{{ $user->credits }}</td>
                                <td class="d-none d-md-table-cell">
                                    @if ($user->is_banned)
                                        <span class="badge bg-danger">Banned</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button wire:click="selectUserForTopup({{ $user->id }})"
                                            wire:target="selectUserForTopup" wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-primary touch-target">
                                            <span wire:loading.remove wire:target="selectUserForTopup">+ Credits</span>
                                            <span wire:loading wire:target="selectUserForTopup"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                        <button wire:click="toggleBan({{ $user->id }})" wire:target="toggleBan"
                                            wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                            class="btn touch-target {{ $user->is_banned ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                            <span wire:loading.remove wire:target="toggleBan">
                                                {{ $user->is_banned ? 'Unban' : 'Ban' }}
                                            </span>
                                            <span wire:loading wire:target="toggleBan"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $users->links() }}</div>
        </div>
    @endif

    @if ($activeTab === 'settings')
        <form wire:submit="saveSettings">
            <div class="row g-4">
                <div class="col-12 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100 bg-body">
                        <div class="card-header bg-body-tertiary rounded-top-3 py-3">
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-shield-check text-primary me-2"></i>
                                {{ __('messages.post_moderation_rules') }}
                            </h5>
                            <small class="text-body-secondary">{{ __('messages.post_moderation_help') }}</small>
                        </div>
                        <div class="card-body d-flex flex-column gap-4">
                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" role="switch"
                                    id="postApprovalRequired" wire:model="postApprovalRequired">
                                <label class="form-check-label fw-semibold" for="postApprovalRequired">
                                    {{ __('messages.post_approval_required') }}
                                </label>
                                <div class="form-text">{{ __('messages.post_approval_help') }}</div>
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="postMaxDays">
                                    {{ __('messages.post_max_days') }}
                                </label>
                                <input type="number" id="postMaxDays" wire:model="postMaxDays"
                                    class="form-control @error('postMaxDays') is-invalid @enderror"
                                    min="1" max="365">
                                <div class="form-text">{{ __('messages.post_max_days_help') }}</div>
                                @error('postMaxDays')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="autoHideReportThreshold">
                                    {{ __('messages.auto_hide_report_threshold') }}
                                </label>
                                <input type="number" id="autoHideReportThreshold"
                                    wire:model="autoHideReportThreshold"
                                    class="form-control @error('autoHideReportThreshold') is-invalid @enderror"
                                    min="0" max="100">
                                <div class="form-text">{{ __('messages.auto_hide_report_help') }}</div>
                                @error('autoHideReportThreshold')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="maxImagesPerPost">
                                    {{ __('messages.max_images_per_post') }}
                                </label>
                                <input type="number" id="maxImagesPerPost" wire:model="maxImagesPerPost"
                                    class="form-control @error('maxImagesPerPost') is-invalid @enderror"
                                    min="1" max="20">
                                @error('maxImagesPerPost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" role="switch"
                                    id="requireWhatsappToPost" wire:model="requireWhatsappToPost">
                                <label class="form-check-label fw-semibold" for="requireWhatsappToPost">
                                    {{ __('messages.require_whatsapp_to_post') }}
                                </label>
                                <div class="form-text">{{ __('messages.require_whatsapp_help') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100 bg-body">
                        <div class="card-header bg-body-tertiary rounded-top-3 py-3">
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-coin text-warning me-2"></i>
                                {{ __('messages.credits_boost_pricing') }}
                            </h5>
                            <small class="text-body-secondary">{{ __('messages.credits_boost_help') }}</small>
                        </div>
                        <div class="card-body d-flex flex-column gap-4">
                            <div>
                                <label class="form-label fw-semibold" for="postCreditCost">
                                    {{ __('messages.post_credit_cost') }}
                                </label>
                                <input type="number" id="postCreditCost" wire:model="postCreditCost"
                                    class="form-control @error('postCreditCost') is-invalid @enderror"
                                    min="0" max="100">
                                <div class="form-text">{{ __('messages.post_credit_cost_help') }}</div>
                                @error('postCreditCost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="boostCreditCost">
                                    {{ __('messages.boost_credit_cost') }}
                                </label>
                                <input type="number" id="boostCreditCost" wire:model="boostCreditCost"
                                    class="form-control @error('boostCreditCost') is-invalid @enderror"
                                    min="0" max="100">
                                <div class="form-text">{{ __('messages.boost_credit_cost_help') }}</div>
                                @error('boostCreditCost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="boostDurationDays">
                                    {{ __('messages.boost_duration_days') }}
                                </label>
                                <input type="number" id="boostDurationDays" wire:model="boostDurationDays"
                                    class="form-control @error('boostDurationDays') is-invalid @enderror"
                                    min="1" max="365">
                                @error('boostDurationDays')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="welcomeFreeCredits">
                                    {{ __('messages.welcome_free_credits') }}
                                </label>
                                <input type="number" id="welcomeFreeCredits" wire:model="welcomeFreeCredits"
                                    class="form-control @error('welcomeFreeCredits') is-invalid @enderror"
                                    min="0" max="1000">
                                <div class="form-text">{{ __('messages.welcome_free_credits_help') }}</div>
                                @error('welcomeFreeCredits')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100 bg-body">
                        <div class="card-header bg-body-tertiary rounded-top-3 py-3">
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-globe2 text-success me-2"></i>
                                {{ __('messages.general_contact') }}
                            </h5>
                            <small class="text-body-secondary">{{ __('messages.general_contact_help') }}</small>
                        </div>
                        <div class="card-body d-flex flex-column gap-4">
                            <div>
                                <label class="form-label fw-semibold" for="adminWhatsappNumber">
                                    {{ __('messages.admin_whatsapp_number') }}
                                </label>
                                <input type="text" id="adminWhatsappNumber" wire:model="adminWhatsappNumber"
                                    inputmode="numeric"
                                    class="form-control @error('adminWhatsappNumber') is-invalid @enderror"
                                    placeholder="94700000000">
                                <div class="form-text">{{ __('messages.admin_whatsapp_help') }}</div>
                                @error('adminWhatsappNumber')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="topupOperatingHours">
                                    {{ __('messages.topup_operating_hours') }}
                                </label>
                                <input type="text" id="topupOperatingHours" wire:model="topupOperatingHours"
                                    class="form-control @error('topupOperatingHours') is-invalid @enderror"
                                    placeholder="8:00 AM – 10:00 PM">
                                @error('topupOperatingHours')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" role="switch"
                                    id="maintenanceMode" wire:model="maintenanceMode">
                                <label class="form-check-label fw-semibold" for="maintenanceMode">
                                    {{ __('messages.maintenance_mode') }}
                                </label>
                                <div class="form-text">{{ __('messages.maintenance_mode_help') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 bg-body-tertiary position-sticky bottom-0 z-3 mt-4">
                <div class="card-body d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div>
                        <div class="fw-semibold">{{ __('messages.settings_saved_notice') }}</div>
                        <small class="text-body-secondary">{{ __('messages.settings_saved_help') }}</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 w-sm-auto touch-target"
                        wire:loading.attr="disabled" wire:target="saveSettings"
                        wire:loading.class="opacity-75 cursor-wait">
                        <span wire:loading.remove wire:target="saveSettings">
                            <i class="bi bi-check2-circle me-1"></i>{{ __('messages.save_settings') }}
                        </span>
                        <span wire:loading wire:target="saveSettings">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            {{ __('messages.saving_settings') }}
                        </span>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>

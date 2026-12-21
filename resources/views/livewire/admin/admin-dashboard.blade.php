<div class="container py-4">
    {{-- Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-shield-lock text-danger me-2"></i>Admin Dashboard</h3>
            <small class="text-body-secondary">Manage credit approvals, moderate reported posts, and ban
                scammers.</small>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-body-secondary">Pending Top-ups</small>
                <div class="fs-3 fw-bold text-warning">{{ $pendingTxCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-body-secondary">Reported Posts</small>
                <div class="fs-3 fw-bold text-danger">{{ $reportedPostsCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-body-secondary">Active Posts</small>
                <div class="fs-3 fw-bold text-success">{{ $activePostsCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-body-secondary">Total Users</small>
                <div class="fs-3 fw-bold text-primary">{{ $totalUsers }}</div>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Navigation Tabs --}}
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <button wire:click="switchTab('credits')" wire:target="switchTab"
                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                class="nav-link {{ $activeTab === 'credits' ? 'active fw-bold' : '' }}">
                <i class="bi bi-coin me-1"></i>Credit Approvals
                @if ($pendingTxCount > 0)
                    <span class="badge bg-warning text-dark ms-1">{{ $pendingTxCount }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item">
            <button wire:click="switchTab('posts')" wire:target="switchTab"
                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                class="nav-link {{ $activeTab === 'posts' ? 'active fw-bold' : '' }}">
                <i class="bi bi-flag me-1"></i>Post Moderation
                @if ($reportedPostsCount > 0)
                    <span class="badge bg-danger ms-1">{{ $reportedPostsCount }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item">
            <button wire:click="switchTab('users')" wire:target="switchTab"
                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                class="nav-link {{ $activeTab === 'users' ? 'active fw-bold' : '' }}">
                <i class="bi bi-people me-1"></i>User Management
            </button>
        </li>
    </ul>

    {{-- TAB 1: Credit Approvals & Manual Top-up --}}
    @if ($activeTab === 'credits')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-body-tertiary fw-bold">
                Pending Top-up Requests
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Credits</th>
                            <th>Date</th>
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
                                </td>
                                <td class="fw-bold">Rs. {{ number_format($tx->amount_lkr) }}</td>
                                <td><span class="badge bg-warning text-dark">+{{ $tx->credits_added }}</span></td>
                                <td class="small">{{ $tx->created_at->format('Y-m-d h:i A') }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button wire:click="approveTransaction({{ $tx->id }})"
                                            wire:target="approveTransaction"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-success">
                                            <i class="bi bi-check-lg me-1"></i>Approve
                                        </button>
                                        <button wire:click="rejectTransaction({{ $tx->id }})"
                                            wire:target="rejectTransaction"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-danger">
                                            Reject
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
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body-tertiary fw-bold">
                All Posts (Reported First)
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Post</th>
                            <th>Seller</th>
                            <th>Reports</th>
                            <th>Status</th>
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
                                </td>
                                <td>
                                    <div class="small">{{ $post->user->name }}</div>
                                    <small class="text-body-secondary">{{ $post->whatsapp_contact }}</small>
                                </td>
                                <td>
                                    @if ($post->reports_count > 0)
                                        <span class="badge bg-danger">{{ $post->reports_count }} Reports</span>
                                    @else
                                        <span class="small text-body-secondary">0</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $post->status->color() }}">
                                        {{ $post->status->toString() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button wire:click="approvePost({{ $post->id }})"
                                            wire:target="approvePost"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-success">Approve</button>
                                        <button wire:click="removePost({{ $post->id }})"
                                            wire:target="removePost"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-danger">Remove</button>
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
            <div class="card border-primary shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Add Manual Credits (User ID: #{{ $selectedUserId }})</h6>
                    <form wire:submit="addManualCredits" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small">Credits to Add</label>
                            <input type="number" wire:model="manualCredits" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Amount (LKR)</label>
                            <input type="number" wire:model="manualAmountLkr" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Reference Note</label>
                            <input type="text" wire:model="manualNote" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-success btn-sm w-100"
                                wire:loading.attr="disabled" wire:target="addManualCredits"
                                wire:loading.class="opacity-75 cursor-wait">Add</button>
                            <button type="button" wire:click="$set('selectedUserId', null)"
                                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                class="btn btn-outline-secondary btn-sm">×</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div
                class="card-header bg-body-tertiary d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <span class="fw-bold">Users List</span>
                <input type="text" wire:model.live.debounce.300ms="userSearch"
                    class="form-control form-control-sm" style="max-width: 260px;"
                    placeholder="Search email / WhatsApp...">
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Credits</th>
                            <th>Status</th>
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
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $user->role->color() }}">{{ $user->role->toString() }}</span>
                                </td>
                                <td class="fw-bold">{{ $user->credits }}</td>
                                <td>
                                    @if ($user->is_banned)
                                        <span class="badge bg-danger">Banned</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button wire:click="selectUserForTopup({{ $user->id }})"
                                            wire:target="selectUserForTopup"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-primary">
                                            + Credits
                                        </button>
                                        <button wire:click="toggleBan({{ $user->id }})"
                                            wire:target="toggleBan"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-75 cursor-wait"
                                            class="btn {{ $user->is_banned ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                            {{ $user->is_banned ? 'Unban' : 'Ban' }}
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
</div>

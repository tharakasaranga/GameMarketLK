<div class="container py-4">
    {{-- Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-0">My Account Posts</h3>
            <small class="text-body-secondary">Manage your listings, edit details, or mark accounts as sold.</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge bg-warning-subtle text-warning-emphasis py-2 px-3">
                <i class="bi bi-coin me-1"></i>Credits: {{ auth()->user()->credits }}
            </span>
            <button wire:click="openCreateForm" wire:target="openCreateForm" wire:loading.attr="disabled"
                wire:loading.class="opacity-75 cursor-wait"                 class="btn btn-primary btn-sm touch-target">
                <i class="bi bi-plus-lg me-1"></i>Add New Post
            </button>
        </div>
    </div>

    {{-- Create / Edit Form Card --}}
    @if ($showForm)
        <div class="card border-0 shadow-sm rounded-3 mb-4 bg-body">
            <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    {{ $editingPostId ? 'Edit Post' : 'Create New Account Post (Uses 1 Credit)' }}
                </h6>
                <button wire:click="closeForm" wire:target="closeForm" type="button" wire:loading.attr="disabled"
                    wire:loading.class="opacity-75 cursor-wait" class="btn-close"></button>
            </div>
            <div class="card-body">
                <form wire:submit="savePost">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Game</label>
                            <select wire:model.live="game_id"
                                class="form-select @error('game_id') is-invalid @enderror">
                                <option value="">Select Game</option>
                                @foreach ($games as $game)
                                    <option value="{{ $game->id }}">{{ $game->name }}</option>
                                @endforeach
                            </select>
                            @error('game_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">{{ $attributeLabel }}</label>
                            <input type="text" wire:model="game_attribute_value"
                                class="form-control @error('game_attribute_value') is-invalid @enderror"
                                placeholder="e.g. TH 15 / Heroic">
                            @error('game_attribute_value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Login Type</label>
                            <select wire:model="login_type" class="form-select">
                                <option value="Google">Google</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Supercell ID">Supercell ID</option>
                                <option value="Konami ID">Konami ID</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Post Title</label>
                            <input type="text" wire:model="title"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="Maxed TH15 Account with Rare Skins">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label">Price (LKR)</label>
                            <input type="number" wire:model="price_lkr"
                                class="form-control @error('price_lkr') is-invalid @enderror" placeholder="5000">
                            @error('price_lkr')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" wire:model="whatsapp_contact"
                                class="form-control @error('whatsapp_contact') is-invalid @enderror"
                                placeholder="0771234567">
                            @error('whatsapp_contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea wire:model="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                placeholder="Account skins, rank, weapons, etc..."></textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Screenshots (Cloudinary Upload)</label>
                            <input type="file" id="screenshot-input" multiple accept="image/*"
                                class="form-control @error('newImages.*') is-invalid @enderror">
                            <div id="compress-status" hidden class="small text-primary mt-1">
                                <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                                Compressing & uploading images...
                            </div>
                            @error('newImages.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            {{-- Existing Images Preview (When Editing) --}}
                            @if (!empty($existingImages))
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($existingImages as $index => $imgUrl)
                                        <div class="position-relative">
                                            <img src="{{ $imgUrl }}" class="gm-image-preview rounded border">
                                            <button type="button"
                                                wire:click="removeExistingImage({{ $index }})"
                                                wire:target="removeExistingImage" wire:loading.attr="disabled"
                                                wire:loading.class="opacity-75 cursor-wait"
                                                class="gm-image-remove btn btn-danger btn-sm position-absolute top-0 end-0 p-0">×</button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="col-12 d-flex flex-column flex-sm-row justify-content-end gap-2 mt-3">
                            <button type="button" wire:click="closeForm" wire:target="closeForm"
                                wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                class="btn btn-outline-secondary w-100 w-sm-auto touch-target">Cancel</button>
                            <button type="submit" id="save-post-button"
                                class="btn btn-success w-100 w-sm-auto touch-target"
                                wire:loading.attr="disabled" wire:target="savePost"
                                wire:loading.class="opacity-75 cursor-wait">
                                <span wire:loading.remove wire:target="savePost">
                                    {{ $editingPostId ? 'Update Post' : 'Publish Post' }}
                                </span>
                                <span wire:loading wire:target="savePost">
                                    <span class="spinner-border spinner-border-sm me-1"></span>Saving...
                                </span>
                            </button>
                        </div>

                        @script
                            <script>
                                setTimeout(() => {
                                    const input = document.getElementById('screenshot-input');
                                    if (!input || input.dataset.compressionBound === 'true') {
                                        return;
                                    }

                                    input.dataset.compressionBound = 'true';
                                    input.addEventListener('change', async (event) => {
                                        const files = Array.from(event.target.files);
                                        if (files.length === 0) {
                                            return;
                                        }

                                        const status = document.getElementById('compress-status');
                                        const submitButton = document.getElementById('save-post-button');

                                        status.hidden = false;
                                        submitButton.disabled = true;

                                        try {
                                            const compressedFiles = await Promise.all(files.map(async (file) => {
                                                const compressed = await imageCompression(file, {
                                                    maxSizeMB: 0.15,
                                                    maxWidthOrHeight: 1200,
                                                    useWebWorker: true,
                                                    fileType: 'image/webp',
                                                });

                                                return new File(
                                                    [compressed],
                                                    file.name.replace(/\.[^.]+$/, '') + '.webp', {
                                                        type: 'image/webp',
                                                        lastModified: Date.now()
                                                    },
                                                );
                                            }));

                                            @this.uploadMultiple(
                                                'newImages',
                                                compressedFiles,
                                                () => {
                                                    status.hidden = true;
                                                    submitButton.disabled = false;
                                                },
                                                (error) => {
                                                    status.hidden = true;
                                                    submitButton.disabled = false;
                                                    showToast('error', 'Image upload failed: ' + error);
                                                },
                                            );
                                        } catch (error) {
                                            status.hidden = true;
                                            submitButton.disabled = false;
                                            showToast('error', 'Image compression failed: ' + error.message);
                                        }
                                    });
                                }, 0);
                            </script>
                        @endscript
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- User Posts --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-body">
        <div class="d-md-none p-3 d-grid gap-3">
            @forelse ($posts as $post)
                <article class="gm-list-card card border border-secondary-subtle rounded-4 bg-body">
                    <div class="card-body">
                        <div class="d-flex gap-3 mb-3">
                            <img src="{{ $post->images[0] ?? 'https://placehold.co/80x80?text=Game' }}"
                                class="rounded-3 object-fit-cover" width="72" height="72" alt="">
                            <div class="min-w-0">
                                <h6 class="fw-bold mb-1 text-truncate">{{ $post->title }}</h6>
                                <div class="small text-body-secondary">{{ $post->game->name }}</div>
                                <div class="fw-bold text-success">Rs. {{ number_format($post->price_lkr) }}</div>
                                <span class="badge bg-{{ $post->status->color() }}">{{ $post->status->toString() }}</span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button wire:click="editPost({{ $post->id }})" wire:target="editPost"
                                wire:loading.attr="disabled" class="btn btn-outline-primary btn-sm touch-target">
                                <span wire:loading.remove wire:target="editPost"><i class="bi bi-pencil me-1"></i>Edit</span>
                                <span wire:loading wire:target="editPost"><span class="spinner-border spinner-border-sm me-1"></span>Edit</span>
                            </button>
                            @if (!$post->is_featured)
                                <button wire:click="boostPost({{ $post->id }})" wire:target="boostPost"
                                    wire:loading.attr="disabled" wire:confirm="Boost this post for 7 days? This uses 2 credits."
                                    class="btn btn-outline-warning btn-sm touch-target">
                                    <span wire:loading.remove wire:target="boostPost"><i class="bi bi-lightning-charge me-1"></i>Boost</span>
                                    <span wire:loading wire:target="boostPost"><span class="spinner-border spinner-border-sm me-1"></span>Boost</span>
                                </button>
                            @endif
                            @if ($post->status->value === \App\Enums\PostStatusEnum::ACTIVE->value)
                                <button wire:click="markAsSold({{ $post->id }})" wire:target="markAsSold"
                                    wire:loading.attr="disabled" class="btn btn-outline-info btn-sm touch-target">
                                    <span wire:loading.remove wire:target="markAsSold"><i class="bi bi-check2-circle me-1"></i>Sold</span>
                                    <span wire:loading wire:target="markAsSold"><span class="spinner-border spinner-border-sm me-1"></span>Sold</span>
                                </button>
                            @endif
                            <button wire:click="deletePost({{ $post->id }})" wire:target="deletePost"
                                wire:loading.attr="disabled" wire:confirm="Are you sure you want to delete this post?"
                                class="btn btn-outline-danger btn-sm touch-target">
                                <span wire:loading.remove wire:target="deletePost"><i class="bi bi-trash me-1"></i>Delete</span>
                                <span wire:loading wire:target="deletePost"><span class="spinner-border spinner-border-sm me-1"></span>Delete</span>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="text-center py-5 text-body-secondary">You haven't posted any game accounts yet.</div>
            @endforelse
        </div>
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-body-tertiary">
                    <tr>
                        <th>Account</th>
                        <th class="d-none d-md-table-cell">Game</th>
                        <th class="d-none d-md-table-cell">Price</th>
                        <th class="d-none d-md-table-cell">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $post->images[0] ?? 'https://placehold.co/80x80?text=Game' }}"
                                        class="gm-table-thumb rounded">
                                    <div>
                                        <div class="fw-semibold">{{ $post->title }}</div>
                                        <small class="text-body-secondary">{{ $post->game_attribute_value }}</small>
                                        <div class="d-md-none small text-body-secondary mt-1">
                                            {{ $post->game->name }} · Rs. {{ number_format($post->price_lkr) }}
                                            · {{ $post->status->toString() }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $post->game->name }}</td>
                            <td class="d-none d-md-table-cell fw-bold text-success">Rs.
                                {{ number_format($post->price_lkr) }}</td>
                            <td class="d-none d-md-table-cell">
                                <span class="badge bg-{{ $post->status->color() }}">
                                    {{ $post->status->toString() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <button wire:click="editPost({{ $post->id }})" wire:target="editPost"
                                        wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                        class="btn btn-outline-primary touch-target" title="Edit">
                                        <span wire:loading.remove wire:target="editPost"><i
                                                class="bi bi-pencil me-1"></i>Edit</span>
                                        <span wire:loading wire:target="editPost"><span
                                                class="spinner-border spinner-border-sm"></span></span>
                                    </button>
                                    @if (!$post->is_featured)
                                        <button wire:click="boostPost({{ $post->id }})" wire:target="boostPost"
                                            wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                            wire:confirm="Boost this post for 7 days? This uses 2 credits."
                                            class="btn btn-outline-warning touch-target" title="Boost for 7 days">
                                            <span wire:loading.remove wire:target="boostPost"><i
                                                    class="bi bi-lightning-charge me-1"></i>Boost</span>
                                            <span wire:loading wire:target="boostPost"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                    @endif
                                    @if ($post->status->value === \App\Enums\PostStatusEnum::ACTIVE->value)
                                        <button wire:click="markAsSold({{ $post->id }})" wire:target="markAsSold"
                                            wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                            class="btn btn-outline-info touch-target" title="Mark as Sold">
                                            <span wire:loading.remove wire:target="markAsSold"><i
                                                    class="bi bi-check2-circle me-1"></i>Sold</span>
                                            <span wire:loading wire:target="markAsSold"><span
                                                    class="spinner-border spinner-border-sm"></span></span>
                                        </button>
                                    @endif
                                    <button wire:click="deletePost({{ $post->id }})" wire:target="deletePost"
                                        wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-wait"
                                        wire:confirm="Are you sure you want to delete this post?"
                                        class="btn btn-outline-danger touch-target" title="Delete">
                                        <span wire:loading.remove wire:target="deletePost"><i
                                                class="bi bi-trash me-1"></i>Delete</span>
                                        <span wire:loading wire:target="deletePost"><span
                                                class="spinner-border spinner-border-sm"></span></span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-body-secondary">
                                You haven't posted any game accounts yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($posts->hasPages())
            <div class="card-footer">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>

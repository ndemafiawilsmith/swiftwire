<div>
    <!-- Beautiful Bootstrap Modal -->
    <div class="modal fade @if($showModal) show d-block @endif"
         tabindex="-1"
         @if($showModal) style="background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px);" @endif
         @keydown.escape.window="$set('showModal', false)"
         role="dialog" aria-modal="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeInUp"
                 style="background: linear-gradient(145deg, #d5c7c7, #3f6e9c); position: relative;">

                <!-- Soft accent border -->
                <div style="position:absolute; inset:0; border:2px solid rgba(0,123,255,0.2); border-radius:1rem; pointer-events:none;"></div>

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title w-100 text-center fw-bold text-dark">
                        <i class="fa-solid fa-bell text-primary me-2"></i>
                        Be the First to Know
                    </h5>
                    <button type="button" class="btn-close shadow-none" wire:click="$set('showModal', false)"></button>
                </div>

                <div class="modal-body pt-3">
                    <div class="text-center mb-3 text-dark">
                        <h6 class="text-muted">Get notified when our {{ ucfirst($source) }} app launches 🚀</h6>
                    </div>

                    <form wire:submit.prevent="submit" class="px-2">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">
                                Email Address
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="fa-solid fa-envelope text-primary"></i>
                                </span>
                                <input type="email" wire:model="email" class="form-control border-0 shadow-sm"
                                       placeholder="your@email.com" required>
                            </div>
                            @error('email')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid mb-2 text-dark">
                            <button class="btn btn-primary btn-lg fw-semibold" type="submit">
                                <i class="fa-solid fa-paper-plane me-2"></i> Notify Me
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
        <div id="subscribeToast"
             class="toast align-items-center text-bg-success border-0 shadow-lg fade"
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-semibold" id="subscribeToastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Toast + Animation Script -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('notify', e => {
                const toastEl = document.getElementById('subscribeToast');
                const toastBody = document.getElementById('subscribeToastMessage');
                toastBody.innerHTML = `<i class='fa-solid fa-circle-check me-2'></i>${e.message}`;
                const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
                toast.show();
            });
        });
    </script>

    <!-- Optional: subtle modal animations using Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</div>

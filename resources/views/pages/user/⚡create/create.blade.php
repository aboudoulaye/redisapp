<div class="min-h-screen flex flex-col items-center justify-center bg-base-200 px-4 py-8">
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    <div class="card w-full max-w-md bg-base-100 shadow-lg border border-base-300 rounded-lg">
        <div class="card-body p-6 sm:p-8">
            <h2 class="card-title text-xl sm:text-2xl font-bold text-center mb-6">
                Créer un compte
            </h2>

            <form wire:submit="register">
                <!-- Name -->
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Nom complet</span>
                    </label>
                    <input type="text" wire:model="name"
                        class="input input-bordered input-primary w-full focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                        placeholder="Votre nom" />
                    @error('name')
                    <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Email</span>
                    </label>
                    <input type="email" wire:model="email"
                        class="input input-bordered input-primary w-full focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                        placeholder="email@example.com" />
                    @error('email')
                    <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Mot de passe</span>
                    </label>
                    <input type="password" wire:model="password"
                        class="input input-bordered input-primary w-full focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                        placeholder="••••••••" />
                    @error('password')
                    <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Confirmation du mot de passe</span>
                    </label>
                    <input type="password" wire:model="password_confirmation"
                        class="input input-bordered input-primary w-full focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                        placeholder="••••••••" />
                    @error('password_confirmation')
                    <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="form-control mt-6">
                    <button type="submit" class="btn btn-primary btn-block hover:shadow-md transition-shadow"
                        wire:loading.attr="disabled" wire:target="register">
                        <span wire:loading.remove wire:target="register">S'inscrire</span>
                        <span wire:loading wire:target="register">Patientez...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
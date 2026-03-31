<!-- Formulaire centré & agrandi -->
<div class="card w-full max-w-lg lg:max-w-xl xl:max-w-2xl shadow-2xl bg-base-100 border-0">
    <div class="card-body p-12 lg:p-16 xl:p-20">
        <div class="card-title justify-center mb-8">
            <h1
                class="text-4xl lg:text-5xl xl:text-6xl font-bold text-center bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent tracking-tight">
                Connexion
            </h1>
        </div>

        <form class="space-y-6" wire:submit.prevent="log" method="POST">
            @csrf
            <!-- Email -->
            <div class="form-control w-full">
                <label class="label">
                    <span class="label-text font-semibold text-lg">Email</span>
                </label>
                <input type="email" wire:model="email" name="email" class="input input-bordered input-lg w-full text-xl placeholder:text-lg
                              focus:input-primary transition-all duration-300
                              @error('email') input-error @enderror" placeholder="votre@email.com" required />

                @error('email')
                <label class="label">
                    <span class="label-text-alt text-error">{{ $message }}</span>
                </label>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-control w-full">
                <label class="label">
                    <span class="label-text font-semibold text-lg">Mot de passe</span>
                </label>
                <input type="password" name="password" wire:model="password" class="input input-bordered input-lg w-full text-xl placeholder:text-lg 
                            focus:input-primary transition-all duration-300
                            @error('password') input-error @enderror" placeholder="••••••••" required />
                @error('password')
                <label class="label">
                    <span class="label-text-alt text-error">{{ $message }}</span>
                </label>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="card-actions justify-center space-y-3 pt-4">
                <button type="submit"
                    class="btn btn-primary btn-lg w-full h-14 text-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition-all duration-300">
                    Se connecter
                </button>
            </div>
        </form>
    </div>
</div>
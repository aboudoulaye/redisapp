<div class="w-[80%] mx-auto mt-5">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Users </h2>
        <button wire:click="refreshCache" class="btn btn-ghost btn-sm">
            🔄 Refresh Cache
        </button>
        <button wire:click="videCache" class="btn btn-ghost btn-sm">
            🔄 vider Cache
        </button>
    </div>
    <div class="w-full">
        @if (session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
        @endif
    </div>

    {{-- Loading --}}
    @if($loading)
    <div class="flex justify-center py-12">
        <span class="loading loading-spinner loading-lg"></span>
        <span class="ml-2">Chargement depuis cache...</span>
    </div>
    @endif

    {{-- Liste Cache --}}
    @if(count($users) > 0)
    <div class="grid gap-4">
        @foreach ($users as $user)
        <div class="card bg-base-100 shadow-xl">
            <div class="card-body">
                <h3 class="card-title">{{ $user['name'] }}</h3>
                <p class="text-gray-500">{{ $user['email'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="w-[80%] mx-auto mt-5">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Users </h2>
            <button wire:click="refreshCache" class="btn btn-ghost btn-sm">
                🔄 Refresh Cache
            </button>
            <button wire:click="videCache" class="btn btn-ghost btn-sm">
                🔄 vider Cache
            </button>
        </div>
        <div class="w-full">
            @if (session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
            @endif
        </div>

        {{-- Loading --}}
        @if($loading)
        <div class="flex justify-center py-12">
            <span class="loading loading-spinner loading-lg"></span>
            <span class="ml-2">Chargement depuis cache...</span>
        </div>
        @endif

        {{-- Liste Cache --}}
        @if(count($users) > 0)
        <div class="grid gap-4">
            @foreach ($users as $user)
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h3 class="card-title">{{ $user['name'] }}</h3>
                    <p class="text-gray-500">{{ $user['email'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 text-center">
            <p class="text-sm text-gray-500">
                📊 {{ count($users) }} users | 0 DB Query | Cache TTL: 3min
            </p>
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-xl">Cache vide</p>
        </div>
        @endif
    </div>
    @else
    <div class="text-center py-12">
        <p class="text-xl">Cache vide</p>
    </div>
    @endif
</div>
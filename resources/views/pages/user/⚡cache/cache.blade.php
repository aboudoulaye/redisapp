<div class="w-[80%] mx-auto mt-5">
    <x-select label="Search a in cache" placeholder="Select some user" wire:model.live="user_id"
        :async-data="route('api.users.cache')" option-label="name" option-value="id" hide-empty-message>
    </x-select>

    <x-slot name="beforeOptions" option-description="email" class="flex justify-center mb-8 p-2"
        x-show="displayOptions.length === 0">
        <x-button x-on:click="close; $wireui.notify({ title: 'Not implemented yet', icon: 'info' })" primary flat full>
            <span x-html="`Create user <b>${search}</b>`"></span>
        </x-button>
    </x-slot>

    @foreach ($users as $user)
    <x-card class="mb-4 mt-4" :title="$user['name']" :description="$user['email']">
        <x-slot name="actions">
            <x-button primary flat full x-on:click="$wireui.notify({ title: 'Not implemented yet', icon: 'info' })">
                <span x-html="`Edit <b>${$user['name']}</b>`"></span>
            </x-button>
        </x-slot>
    </x-card>
    @endforeach
</div>
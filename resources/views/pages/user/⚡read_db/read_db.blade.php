<div class="w-[80%] mx-auto mt-5">
    <x-select label="Search a User" placeholder="Select some user" wire:model.defer="user_id"
        :async-data="route('api.users.index')" option-label="name" option-value="id" hide-empty-message />

    <x-slot name="beforeOptions" option-description="email" class="flex justify-center mb-8 p-2"
        x-show="displayOptions.length === 0">
        <x-button x-on:click="close; $wireui.notify({ title: 'Not implemented yet', icon: 'info' })" primary flat full>
            <span x-html="`Create user <b>${search}</b>`"></span>
        </x-button>
    </x-slot>

    @if(count($users) > 0)
    @foreach ($users as $user)
    <x-card class="mb-4">
        <x-slot name="title">{{ $user['name'] }}</x-slot>
        <x-slot name="description">{{ $user['email'] }}</x-slot>
        <x-slot name="actions"></x-slot>
    </x-card>
    @endforeach
    @else
    <div class="text-center py-12">
        <p class="text-xl text-gray-500 mb-4">📋 Aucun utilisateur chargé</p>
        <p class="text-sm text-gray-400">Cliquez "Load Users from DB"</p>
    </div>
    @endif
</div>
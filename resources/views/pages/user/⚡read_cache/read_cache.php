<?php

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    public $user_id;
    public $users = [];
    public $loading = false;

    public function mount()
    {
        $this->loadFromCache();
    }

    public function loadFromCache()
    {
        $this->loading = true;
        
        // uniquement le cache 
        $this->users = Cache::get('users_array');
        
        if (!$this->users) {
            $this->users = [];
            session()->flash('warning', 'Cache vide - rechargez les données');
        }
        
        $this->loading = false;
    }

        public function refreshCache()
    {
            $this->users = cache()->remember('users_array', 60, function () {$users = User::select('id', 'name', 'email')->get()->toArray();
            return $users;
        });
    }

    public function videCache()
    {
        Cache::forget('users_array');
        $this->loadFromCache();
    }
};
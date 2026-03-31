<?php

use App\Models\User;
use Livewire\Component;
use Symfony\Component\HttpKernel\Attribute\Cache;

new class extends Component
{
    public $user_id; 
    public $users;
    public function mount()
    {
        $this->user_id = null; 
        
        $this->users = cache()->remember('users_array', 180, function () {
            $users = User::select('id', 'name', 'email')->get();
            return $users->toArray();
        });
    }
};
<?php

use App\Models\User;
use Livewire\Component;

new class extends Component
{
    public $user_id; 
    public $users;

    public function loadUsers()
    {
        $this->users = User::select('id','name','email')->get();    
    }
    public function mount()
    {
        // $this->user_id = null; 
        
        $this->loadUsers();
    }
};
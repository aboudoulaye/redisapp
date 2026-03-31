<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Livewire\Attributes\Layout;

//composant sans layout

new #[Layout('layouts.blank')] class extends Component
{
    public $email = '';
    public $password = '';

    public function log()
    {
        //Validation 
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Rate Limiting (DB 1)
        $throttleKey = 'login_attempts:' . strtolower($this->email) . ':' . request()->ip();

        $attempts = Redis::connection('cache')->incr($throttleKey);

        if ($attempts === 1) {
            Redis::connection('cache')->expire($throttleKey, 60);
        }

        if ($attempts > 5) {
            $seconds = Redis::connection('cache')->ttl($throttleKey);
            
            $this->addError('email', "Trop de tentatives. Réessayez dans {$seconds} secondes.");
            return;
        }

        // AUTHENTIFICATION MYSQL (La vraie connexion)
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            
            
            Redis::connection('cache')->del($throttleKey);

            
            request()->session()->regenerate();
            $sessionId = session()->getId();

            // ÉCRITURE EXPLICITE DANS REDIS DB 2 (Pour notre test)
            $redisSession = Redis::connection('session');
            $customKey = 's:' . $sessionId . ':custom_login_time';
            
            $redisSession->set($customKey, now()->toDateTimeString());
            $redisSession->expire($customKey, config('session.lifetime', 120) * 60);

            
            return redirect()->route('users.read_cache');
        }

        // c'est que le mot de passe est faux
        $this->addError('email', 'Les identifiants fournis ne correspondent pas.');
    }
};
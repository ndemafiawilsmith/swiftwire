<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Request;

class SubscribePopup extends Component
{
    public $showModal = false;
    public $email;
    public $source;

    #[On('open-subscribe-modal')]
    public function open($platform = 'android')
    {
        $this->reset('email');
        $this->source = $platform;
        $this->showModal = true;
    }

    public function submit()
    {
        $this->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);

        Subscriber::create([
            'email' => $this->email,
            'source' => $this->source,
            'ip_address' => Request::ip(),
            'referrer' => Request::header('referer'),
        ]);

        $this->showModal = false;
        $this->dispatch('feedback', feedback: 'Thanks! We’ll notify you when the app is live on ' . ucfirst($this->source). ' Store');
    }

    public function render()
    {
        return view('livewire.subscribe-popup');
    }
}

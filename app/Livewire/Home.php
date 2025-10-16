<?php

namespace App\Livewire;

use App\Models\Subscriber;
use Livewire\Component;
use Illuminate\Support\Facades\Request;

class Home extends Component
{
    public $showModal = false;
    public $email;
    public $source;
    public $name;

    protected $rules = [
        'email' => 'required|email|unique:subscribers,email',
    ];


    public function submit()
    {
        $this->validate();

        Subscriber::create([
            'email' => $this->email,
            'source' => 'android',
            'ip_address' => Request::ip(),
            'referrer' => Request::header('referer'),
        ]);

        $this->reset();
        $this->dispatch(
            'feedback',
            feedback: 'Thanks! We’ll notify you when the app is live',
        );
    }

    public function render()
    {
        return view('livewire.home');
    }
}

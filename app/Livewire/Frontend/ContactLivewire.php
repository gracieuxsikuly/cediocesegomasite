<?php

namespace App\Livewire\Frontend;

use App\Livewire\Concerns\ThrottlesSubmissions;
use Livewire\Component;
use App\Models\Contact;

class ContactLivewire extends Component
{
    use ThrottlesSubmissions;
    public $name, $email, $subject, $message;
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|string|min:3|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|min:3|max:255',
        'message' => 'required|string|min:5|max:5000',
    ];

    public function submitForm()
    {
        $this->validate();
        $this->throttleSubmission('contact', 'message');

        // Enregistrement dans la base de données
        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);
        $this->reset(['name', 'email', 'subject', 'message']);
        $this->successMessage = "Merci, ton message a été envoyé avec succès !";
    }

    public function render()
    {
        return view('livewire.frontend.contact-livewire')
            ->layout('layouts.defaultfrontend', ['title' => 'Contact']);
    }
}

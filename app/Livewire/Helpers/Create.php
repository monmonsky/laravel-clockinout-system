<?php

namespace App\Livewire\Helpers;

use App\Models\Helper;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('nullable|string|max:20')]
    public $phone = '';

    #[Validate('nullable|string')]
    public $address = '';

    #[Validate('required|digits:6|unique:helpers,pin')]
    public $pin = '';

    #[Validate('required|numeric|min:0')]
    public $salary_amount = 120000;

    #[Validate('required|date')]
    public $join_date = '';

    #[Validate('required|in:active,inactive')]
    public $status = 'active';

    public function mount()
    {
        $this->join_date = now()->format('Y-m-d');
        $this->generatePin();
    }

    public function generatePin()
    {
        do {
            $this->pin = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Helper::where('pin', $this->pin)->exists());
    }

    public function save()
    {
        $this->validate();

        Helper::create([
            'user_id' => auth()->id(),
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'pin' => $this->pin,
            'salary_amount' => $this->salary_amount,
            'join_date' => $this->join_date,
            'status' => $this->status,
        ]);

        session()->flash('message', 'ART berhasil ditambahkan.');

        return redirect()->route('helpers.index');
    }

    public function render()
    {
        return view('livewire.helpers.create');
    }
}

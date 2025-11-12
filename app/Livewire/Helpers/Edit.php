<?php

namespace App\Livewire\Helpers;

use App\Models\Helper;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Edit extends Component
{
    public Helper $helper;

    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('nullable|string|max:20')]
    public $phone = '';

    #[Validate('nullable|string')]
    public $address = '';

    #[Validate('required|digits:6')]
    public $pin = '';

    #[Validate('required|numeric|min:0')]
    public $salary_amount = 0;

    #[Validate('required|date')]
    public $join_date = '';

    #[Validate('required|in:active,inactive')]
    public $status = 'active';

    public function mount(Helper $helper)
    {
        // Check authorization
        if ($helper->user_id !== auth()->id()) {
            abort(403);
        }

        $this->helper = $helper;
        $this->name = $helper->name;
        $this->phone = $helper->phone;
        $this->address = $helper->address;
        $this->pin = $helper->pin;
        $this->salary_amount = $helper->salary_amount;
        $this->join_date = $helper->join_date->format('Y-m-d');
        $this->status = $helper->status;
    }

    public function generatePin()
    {
        do {
            $this->pin = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Helper::where('pin', $this->pin)->where('id', '!=', $this->helper->id)->exists());
    }

    public function save()
    {
        // Custom validation for PIN uniqueness (excluding current helper)
        $this->validate([
            'pin' => 'required|digits:6|unique:helpers,pin,' . $this->helper->id,
        ]);

        $this->helper->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'pin' => $this->pin,
            'salary_amount' => $this->salary_amount,
            'join_date' => $this->join_date,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Data ART berhasil diperbarui.');

        return redirect()->route('helpers.index');
    }

    public function render()
    {
        return view('livewire.helpers.edit');
    }
}

<?php

namespace App\Livewire\User;

use App\Enums\TransactionStatus;
use App\Enums\TransactionStatusEnum;
use App\Models\CreditTransaction;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class WalletTopUp extends Component
{
    public string $selectedPack = 'standard'; // 'standard' or 'reseller'

    public array $packages = [
        'standard' => [
            'name' => 'Standard Pack',
            'price' => 100,
            'credits' => 5,
            'per_post' => 'Rs. 20 / post',
        ],
        'reseller' => [
            'name' => 'Reseller Pack',
            'price' => 250,
            'credits' => 15,
            'per_post' => 'Rs. 16.60 / post',
        ],
    ];

    public function selectPack(string $pack): void
    {
        if (array_key_exists($pack, $this->packages)) {
            $this->selectedPack = $pack;
        }
    }

    public function createPendingRequest(): void
    {
        $pack = $this->packages[$this->selectedPack];

        CreditTransaction::create([
            'user_id' => auth()->id(),
            'amount_lkr' => $pack['price'],
            'credits_added' => $pack['credits'],
            'reference_note' => "Requested {$pack['name']} via WhatsApp",
            'status' => TransactionStatusEnum::PENDING->value,
        ]);

        session()->flash('success', "Top-up request logged! Please send your Rs. {$pack['price']} payment receipt via WhatsApp for quick approval.");
        $this->dispatch('toast', type: 'success', message: "Top-up request logged! Please send your Rs. {$pack['price']} payment receipt via WhatsApp for quick approval.");
    }

    public function getWhatsappReceiptUrlProperty(): string
    {
        $user = auth()->user();
        $pack = $this->packages[$this->selectedPack];
        $adminNumber = preg_replace(
            '/[^0-9]/',
            '',
            (string) Setting::get('admin_whatsapp_number', '94700000000')
        );

        $message = "Hi LK Game Market Admin!\n\n"
            . "I would like to top up my credits.\n"
            . "Name: {$user->name}\n"
            . "Email: {$user->email}\n"
            . "Package: {$pack['name']} (Rs. {$pack['price']} = {$pack['credits']} Credits)\n\n"
            . "I have attached my payment receipt below.";

        return "https://wa.me/{$adminNumber}?text=" . urlencode($message);
    }

    public function render()
    {
        $transactions = CreditTransaction::where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.user.wallet-top-up', [
            'transactions' => $transactions,
            'activePack' => $this->packages[$this->selectedPack],
            'topupOperatingHours' => (string) Setting::get(
                'topup_operating_hours',
                '8:00 AM – 10:00 PM'
            ),
        ]);
    }
}

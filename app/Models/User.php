<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'currency',
        'timezone',
        'initial_cash',
        'initial_bank',
        'initial_ewallet',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=6366f1&color=fff&size=128";
    }

    public function getWalletBalances(): array
    {
        $sums = Transaction::withoutGlobalScopes()
            ->where('transactions.user_id', $this->id)
            ->selectRaw('wallet, type, SUM(amount) as total')
            ->groupBy('wallet', 'type')
            ->get();

        $cashIncome = 0; $cashExpense = 0;
        $bankIncome = 0; $bankExpense = 0;
        $ewalletIncome = 0; $ewalletExpense = 0;

        foreach ($sums as $sum) {
            $w = $sum->wallet ?: 'Cash';
            if ($w === 'Cash') {
                if ($sum->type === 'income') $cashIncome = (float) $sum->total;
                else $cashExpense = (float) $sum->total;
            } elseif ($w === 'Bank') {
                if ($sum->type === 'income') $bankIncome = (float) $sum->total;
                else $bankExpense = (float) $sum->total;
            } elseif ($w === 'E-Wallet') {
                if ($sum->type === 'income') $ewalletIncome = (float) $sum->total;
                else $ewalletExpense = (float) $sum->total;
            }
        }

        $cash = (float)$this->initial_cash + $cashIncome - $cashExpense;
        $bank = (float)$this->initial_bank + $bankIncome - $bankExpense;
        $ewallet = (float)$this->initial_ewallet + $ewalletIncome - $ewalletExpense;

        return [
            'Cash' => $cash,
            'Bank' => $bank,
            'E-Wallet' => $ewallet,
            'total' => $cash + $bank + $ewallet,
        ];
    }
}

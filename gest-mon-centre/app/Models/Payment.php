<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle représentant un paiement
 */
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'amount',
        'method',
        'reference',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Relation : Le paiement appartient à une facture
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Obtient le libellé de la méthode de paiement
     */
    public function getMethodLabelAttribute(): string
    {
        $methods = [
            'cash' => 'Espèces',
            'card' => 'Carte bancaire',
            'transfer' => 'Virement',
            'check' => 'Chèque',
        ];
        
        return $methods[$this->method] ?? $this->method;
    }

    /**
     * Vérifie si le paiement est en espèces
     */
    public function isCash(): bool
    {
        return $this->method === 'cash';
    }

    /**
     * Vérifie si le paiement est par carte
     */
    public function isCard(): bool
    {
        return $this->method === 'card';
    }

    /**
     * Vérifie si le paiement est par virement
     */
    public function isTransfer(): bool
    {
        return $this->method === 'transfer';
    }

    /**
     * Vérifie si le paiement est par chèque
     */
    public function isCheck(): bool
    {
        return $this->method === 'check';
    }
}

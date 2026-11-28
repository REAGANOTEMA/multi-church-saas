<?php

namespace App\Models;

class JournalLine extends TenantModel
{
    protected $fillable = ['church_id', 'journal_entry_id', 'account_id', 'debit', 'credit', 'memo'];

    protected function casts(): array
    {
        return ['debit' => 'decimal:2', 'credit' => 'decimal:2'];
    }
}

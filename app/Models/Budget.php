<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Budget extends Model
{
    use HasFactory;

    protected $table = 'budgets_tbl';

    protected $fillable = [
        'id_reference',
        'budget_type',
        'budget_title',
        'budget_date',
        'budget_year',
        'budget_description',
        'budget_amount_khr',
        'budget_amount_usd',
        'budget_attach',
        'holder',
        'created_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

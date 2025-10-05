<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MutationDetail extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function mutationRequest()
    {
        return $this->belongsTo(MutationRequest::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'address', 'phone'])]
class Company extends Model
{
    public function files(): HasMany
    {
        return $this->hasMany(CompanyFile::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(CompanyConversation::class);
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(CompanyFileChunk::class);
    }
}

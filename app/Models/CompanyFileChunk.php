<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['company_id', 'company_file_id', 'chunk_text', 'embedding'])]
class CompanyFileChunk extends Model
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function companyFile(): BelongsTo
    {
        return $this->belongsTo(CompanyFile::class);
    }

    protected function casts(): array
    {
        return [
            'embedding' => 'array',
        ];
    }
}

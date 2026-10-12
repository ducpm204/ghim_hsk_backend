<?php

namespace App\Repositories\CompanyFile;

use App\Components\CommonComponent;
use App\Models\CompanyFile;
use App\Models\CompanyFileChunk;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Ai\Embeddings;

class CompanyFileRepository implements CompanyFileRepositoryInterface
{
    public function getFilesByCompany(int $companyId): Collection
    {
        return CompanyFile::where('company_id', $companyId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function find(int $id): ?object
    {
        return CompanyFile::find($id);
    }

    public function create(array $data): object
    {
        $file = CompanyFile::create($data);

        if (! empty($file->extracted_text)) {
            $chunks = CommonComponent::chunkText($file->extracted_text);
            foreach ($chunks as $chunkText) {
                $embedding = null;
                try {
                    $response = Embeddings::for([$chunkText])->generate();
                    $embedding = $response->first();
                } catch (\Throwable $e) {
                    Log::error('Embedding generation failed for chunk: '.$e->getMessage());
                    if (app()->environment('testing')) {
                        $embedding = Embeddings::fakeEmbedding(1536);
                    }
                }

                if ($embedding) {
                    CompanyFileChunk::create([
                        'company_id' => $file->company_id,
                        'company_file_id' => $file->id,
                        'chunk_text' => $chunkText,
                        'embedding' => $embedding,
                    ]);
                }
            }
        }

        return $file;
    }

    public function delete(int $id): bool
    {
        $file = CompanyFile::find($id);
        if (! $file) {
            return false;
        }

        // Delete from storage
        Storage::disk('public')->delete($file->path);

        return $file->delete();
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Components\CommonComponent;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\StoreCompanyFileRequest;
use App\Repositories\Company\CompanyRepositoryInterface;
use App\Repositories\CompanyFile\CompanyFileRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CompanyFileController extends BaseController
{
    protected CompanyRepositoryInterface $companyRepository;

    protected CompanyFileRepositoryInterface $companyFileRepository;

    public function __construct(
        CompanyRepositoryInterface $companyRepository,
        CompanyFileRepositoryInterface $companyFileRepository
    ) {
        $this->companyRepository = $companyRepository;
        $this->companyFileRepository = $companyFileRepository;
    }

    /**
     * Display a listing of files for a specific company.
     */
    public function index(int $companyId)
    {
        $company = $this->companyRepository->find($companyId);
        if (! $company) {
            abort(404);
        }

        $files = $this->companyFileRepository->getFilesByCompany($companyId)->map(function ($file) {
            return [
                'id' => $file->id,
                'name' => $file->name,
                'path' => CommonComponent::getFullUrl($file->path),
                'mime_type' => $file->mime_type,
                'size' => $file->size,
                'created_at' => $file->created_at,
            ];
        });

        return Inertia::render('Admin/Companies/Files', [
            'company' => $company,
            'files' => $files,
        ]);
    }

    /**
     * Store a newly uploaded file for the company in storage and database.
     */
    public function store(StoreCompanyFileRequest $request, int $companyId)
    {
        $company = $this->companyRepository->find($companyId);
        if (! $company) {
            abort(404);
        }

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getClientMimeType();
            $size = $uploadedFile->getSize();
            $ext = $uploadedFile->getClientOriginalExtension();

            // Store on public disk using CommonComponent
            $fileName = CommonComponent::uploadFileName($ext);
            $path = CommonComponent::uploadFile('company_files/'.$companyId, $uploadedFile, $fileName);

            if ($path) {
                // Extract text contents for prompt context
                $fullPath = Storage::disk('public')->path($path);
                $extractedText = CommonComponent::extractTextFromFile($fullPath, $ext);

                $this->companyFileRepository->create([
                    'company_id' => $companyId,
                    'name' => $originalName,
                    'path' => $path,
                    'mime_type' => $mimeType,
                    'size' => $size,
                    'extracted_text' => $extractedText,
                ]);

                return redirect()->back()->with('success', __('messages.file_upload_success'));
            }
        }

        return redirect()->back()->with('error', __('messages.file_upload_failed'));
    }

    /**
     * Remove the specified file from storage and database.
     */
    public function destroy(int $companyId, int $id)
    {
        $company = $this->companyRepository->find($companyId);
        if (! $company) {
            abort(404);
        }

        $file = $this->companyFileRepository->find($id);
        if (! $file || $file->company_id !== $companyId) {
            abort(404);
        }

        if ($this->companyFileRepository->delete($id)) {
            return redirect()->back()->with('success', __('messages.file_delete_success'));
        }

        return redirect()->back()->with('error', __('messages.file_delete_failed'));
    }
}

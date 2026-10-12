<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Repositories\Company\CompanyRepositoryInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyController extends BaseController
{
    protected CompanyRepositoryInterface $companyRepository;

    public function __construct(CompanyRepositoryInterface $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $companies = $this->companyRepository->getPaginated($request->all(), $perPage);

        return Inertia::render('Admin/Companies/Index', [
            'companies' => $companies,
            'filters' => [
                'search' => $request->input('search'),
                'per_page' => $perPage,
                'sort' => $request->input('sort', 'created_at'),
                'direction' => $request->input('direction', 'desc'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Companies/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        $company = $this->companyRepository->create($request->validated());

        if ($company) {
            return redirect()->route('admin.companies.index')->with('success', __('messages.company_create_success'));
        }

        return redirect()->back()->withInput()->with('error', __('messages.company_create_failed'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $company = $this->companyRepository->find($id);

        if (! $company) {
            abort(404);
        }

        return Inertia::render('Admin/Companies/Edit', [
            'company' => $company,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, int $id)
    {
        $updated = $this->companyRepository->update($id, $request->validated());

        if ($updated) {
            return redirect()->route('admin.companies.index')->with('success', __('messages.company_edit_success'));
        }

        return redirect()->back()->withInput()->with('error', __('messages.company_edit_failed'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if ($this->companyRepository->delete($id)) {
            return redirect()->route('admin.companies.index')->with('success', __('messages.company_delete_success'));
        }

        return redirect()->back()->with('error', __('messages.company_delete_failed'));
    }
}

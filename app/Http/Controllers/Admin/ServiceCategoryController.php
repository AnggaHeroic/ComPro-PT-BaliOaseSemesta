<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ActionBlockedException;
use App\Helpers\FilterHelper;
use App\Helpers\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListFilterRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Requests\Admin\StoreServiceCategoryRequest;
use App\Http\Requests\Admin\UpdateServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Services\ActivityLogService;
use App\Services\ServiceCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ServiceCategoryController extends Controller
{
    private const FIELDS = ['name', 'description', 'icon', 'is_published'];

    public function __construct(
        private ServiceCategoryService $categoryService,
        private ActivityLogService $logService,
    ) {}

    public function index(ListFilterRequest $request): View
    {
        $filters = array_filter($request->safe()->only(['q', 'status']));
        $counts = $this->categoryService->statusCounts();

        // Mode atur urutan hanya untuk daftar utuh (tanpa pencarian/filter) dan minimal dua kategori.
        $reorderable = $filters === [] && $counts['all'] > 1;

        return view('admin.categories.index', [
            'categories' => $this->categoryService->all($filters),
            'filters' => $filters,
            'tabs' => FilterHelper::statusTabs('admin.categories.index', $filters, $counts),
            'reorderable' => $reorderable,
            'reorder' => $reorderable && $request->boolean('reorder'),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => new ServiceCategory(['is_published' => true])]);
    }

    public function store(StoreServiceCategoryRequest $request): RedirectResponse
    {
        try {
            $category = $this->categoryService->store($request->safe()->only(self::FIELDS), $request->file('image'), $request->file('icon_image'));
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal menyimpan kategori.', true);
        }

        return RedirectHelper::afterSave('admin.categories.index', $category->is_published, 'Kategori berhasil ditambahkan.');
    }

    public function edit(ServiceCategory $category): View
    {
        return view('admin.categories.edit', ['category' => $category, 'lastChange' => $this->logService->lastChange($category)]);
    }

    public function update(UpdateServiceCategoryRequest $request, ServiceCategory $category): RedirectResponse
    {
        try {
            $category = $this->categoryService->update(
                $category,
                $request->safe()->only(self::FIELDS),
                $request->file('image'),
                $request->file('icon_image'),
                $request->boolean('remove_image'),
                $request->boolean('remove_icon_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal memperbarui kategori.', true);
        }

        return RedirectHelper::afterSave('admin.categories.index', $category->is_published, 'Kategori berhasil diperbarui.');
    }

    public function destroy(ServiceCategory $category): RedirectResponse
    {
        try {
            $this->categoryService->delete($category);
        } catch (ActionBlockedException $e) {
            return RedirectHelper::failure($e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal menghapus kategori.');
        }

        return RedirectHelper::success('admin.categories.index', 'Kategori berhasil dihapus.');
    }

    public function reorder(ReorderRequest $request): RedirectResponse
    {
        try {
            $this->categoryService->reorder($request->validated('order'));
        } catch (ValidationException $e) {
            return RedirectHelper::failureTo('admin.categories.index', $e->validator->errors()->first('order'));
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failureTo('admin.categories.index', 'Gagal menyimpan urutan kategori.');
        }

        return RedirectHelper::success('admin.categories.index', 'Urutan kategori disimpan.');
    }
}

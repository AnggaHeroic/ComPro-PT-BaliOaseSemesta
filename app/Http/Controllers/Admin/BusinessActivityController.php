<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FilterHelper;
use App\Helpers\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListFilterRequest;
use App\Http\Requests\Admin\ReorderActivitiesRequest;
use App\Http\Requests\Admin\StoreBusinessActivityRequest;
use App\Http\Requests\Admin\UpdateBusinessActivityRequest;
use App\Models\BusinessActivity;
use App\Services\ActivityLogService;
use App\Services\BusinessActivityService;
use App\Services\ServiceCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class BusinessActivityController extends Controller
{
    private const FIELDS = ['service_category_id', 'name', 'summary', 'detail', 'is_published'];

    public function __construct(
        private BusinessActivityService $activityService,
        private ServiceCategoryService $categoryService,
        private ActivityLogService $logService,
    ) {}

    public function index(ListFilterRequest $request): View
    {
        $filters = array_filter($request->safe()->only(['q', 'category', 'status']));
        $counts = $this->activityService->statusCounts();

        // Mode atur urutan hanya untuk daftar utuh (tanpa pencarian/filter) dan minimal dua aktivitas.
        $reorderable = $filters === [] && $counts['all'] > 1;
        $reorder = $reorderable && $request->boolean('reorder');

        $activities = $reorder ? null : $this->activityService->paginate($filters);

        return view('admin.activities.index', [
            'listQuery' => $this->listQuery($request),
            'activities' => $activities,
            'groups' => $reorder ? $this->activityService->groupedByCategory() : [],
            'categories' => $this->categoryService->all(),
            'filters' => $filters,
            'tabs' => FilterHelper::statusTabs('admin.activities.index', $filters, $counts),
            'total' => $activities?->total() ?? $counts['all'],
            'reorderable' => $reorderable,
            'reorder' => $reorder,
        ]);
    }

    public function create(Request $request): View
    {
        // ?category= dari tombol di daftar: kategori langsung terpilih.
        $activity = new BusinessActivity(['service_category_id' => $request->integer('category') ?: null, 'is_published' => true]);

        return view('admin.activities.create', [
            'activity' => $activity,
            'categories' => $this->categoryService->all(),
            'listQuery' => $this->listQuery($request),
        ]);
    }

    public function store(StoreBusinessActivityRequest $request): RedirectResponse
    {
        try {
            $activity = $this->activityService->store($request->safe()->only(self::FIELDS), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal menyimpan aktivitas.', true);
        }

        return RedirectHelper::afterSave('admin.activities.index', $activity->is_published, 'Aktivitas berhasil ditambahkan.', $this->listQuery($request));
    }

    public function edit(Request $request, BusinessActivity $activity): View
    {
        return view('admin.activities.edit', [
            'listQuery' => $this->listQuery($request),
            'activity' => $activity,
            'categories' => $this->categoryService->all(),
            'lastChange' => $this->logService->lastChange($activity),
        ]);
    }

    public function update(UpdateBusinessActivityRequest $request, BusinessActivity $activity): RedirectResponse
    {
        try {
            $activity = $this->activityService->update(
                $activity,
                $request->safe()->only(self::FIELDS),
                $request->file('image'),
                $request->boolean('remove_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal memperbarui aktivitas.', true);
        }

        return RedirectHelper::afterSave('admin.activities.index', $activity->is_published, 'Aktivitas berhasil diperbarui.', $this->listQuery($request));
    }

    public function destroy(Request $request, BusinessActivity $activity): RedirectResponse
    {
        try {
            $this->activityService->delete($activity);
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal menghapus aktivitas.');
        }

        return RedirectHelper::success('admin.activities.index', 'Aktivitas berhasil dihapus.', $this->listQuery($request));
    }

    /** Filter daftar (pencarian, kategori, status, halaman) yang dibawa lewat query string agar daftar kembali persis seperti sebelum admin membuka form. */
    private function listQuery(Request $request): array
    {
        return array_filter(Arr::only($request->query(), ['q', 'category', 'status', 'page']), 'is_string');
    }

    public function reorder(ReorderActivitiesRequest $request): RedirectResponse
    {
        try {
            $this->activityService->reorder($request->validated('orders'));
        } catch (ValidationException $e) {
            return RedirectHelper::failureTo('admin.activities.index', $e->validator->errors()->first('order'));
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failureTo('admin.activities.index', 'Gagal menyimpan urutan aktivitas.');
        }

        return RedirectHelper::success('admin.activities.index', 'Urutan aktivitas disimpan.');
    }
}

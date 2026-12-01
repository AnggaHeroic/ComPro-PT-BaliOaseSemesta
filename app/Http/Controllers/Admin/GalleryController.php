<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ActionBlockedException;
use App\Helpers\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListFilterRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Requests\Admin\StoreGalleryPhotosRequest;
use App\Http\Requests\Admin\UpdateGalleryRequest;
use App\Models\BusinessActivity;
use App\Models\Gallery;
use App\Services\BusinessActivityService;
use App\Services\GalleryService;
use App\Services\ServiceCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

/** Galeri dikelola per aktivitas: index = daftar aktivitas, show = foto milik satu aktivitas. */
class GalleryController extends Controller
{
    public function __construct(
        private GalleryService $galleryService,
        private BusinessActivityService $activityService,
        private ServiceCategoryService $categoryService,
    ) {}

    public function index(ListFilterRequest $request): View
    {
        $filters = array_filter($request->safe()->only(['q', 'category']));
        $activities = $this->activityService->paginate($filters);

        return view('admin.galleries.index', [
            'activities' => $activities,
            'categories' => $this->categoryService->all(),
            'filters' => $filters,
            'max' => config('images.gallery_max_per_activity'),
        ]);
    }

    public function show(ListFilterRequest $request, BusinessActivity $activity): View
    {
        $activity->load('category');
        $photos = $this->galleryService->forActivity($activity);

        // Mode atur urutan butuh minimal dua foto.
        $reorderable = $photos->count() > 1;

        return view('admin.galleries.show', [
            'activity' => $activity,
            'photos' => $photos,
            'max' => config('images.gallery_max_per_activity'),
            'maxPerUpload' => config('images.gallery_max_per_upload'),
            'reorderable' => $reorderable,
            'reorder' => $reorderable && $request->boolean('reorder'),
        ]);
    }

    public function store(StoreGalleryPhotosRequest $request, BusinessActivity $activity): RedirectResponse
    {
        try {
            $added = $this->galleryService->store($activity, $request->file('images'));
        } catch (ActionBlockedException $e) {
            return RedirectHelper::failure($e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal mengunggah foto.');
        }

        return RedirectHelper::success('admin.galleries.show', $added->count().' foto berhasil ditambahkan.', ['activity' => $activity]);
    }

    public function update(UpdateGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        try {
            $this->galleryService->update($gallery, $request->safe()->only('title'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal memperbarui foto.');
        }

        return RedirectHelper::successBack('Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        try {
            $this->galleryService->delete($gallery);
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failure('Gagal menghapus foto.');
        }

        return RedirectHelper::successBack('Foto berhasil dihapus.');
    }

    public function reorder(ReorderRequest $request, BusinessActivity $activity): RedirectResponse
    {
        try {
            $this->galleryService->reorder($activity, $request->validated('order'));
        } catch (ValidationException $e) {
            return RedirectHelper::failureTo('admin.galleries.show', $e->validator->errors()->first('order'), ['activity' => $activity]);
        } catch (Throwable $e) {
            report($e);

            return RedirectHelper::failureTo('admin.galleries.show', 'Gagal menyimpan urutan foto.', ['activity' => $activity]);
        }

        return RedirectHelper::success('admin.galleries.show', 'Urutan foto disimpan.', ['activity' => $activity]);
    }
}

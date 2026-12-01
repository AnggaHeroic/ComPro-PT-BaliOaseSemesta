<?php

namespace App\Services;

use App\Exceptions\ActionBlockedException;
use App\Helpers\OrderHelper;
use App\Helpers\UploadHelper;
use App\Models\BusinessActivity;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class GalleryService
{
    public function count(): int
    {
        return Gallery::count();
    }

    public function latest(int $limit = 4): Collection
    {
        return Gallery::latest()->limit($limit)->get();
    }

    /** Seluruh foto satu aktivitas sesuai urutan tampil. */
    public function forActivity(BusinessActivity $activity): Collection
    {
        return $activity->galleries()->get();
    }

    /**
     * Tambah beberapa foto sekaligus ke satu aktivitas, di urutan paling akhir. Batas total per aktivitas dari config/images.php.
     * Semua-atau-tidak-sama-sekali: bila ada yang gagal, file yang sudah terunggah dibersihkan.
     *
     * @param  array<int, UploadedFile>  $files
     *
     * @throws ActionBlockedException
     */
    public function store(BusinessActivity $activity, array $files): Collection
    {
        $this->ensureWithinLimit($activity, count($files));

        $paths = [];
        $order = OrderHelper::next(Gallery::where('business_activity_id', $activity->id));

        try {
            return DB::transaction(function () use ($activity, $files, &$paths, &$order): Collection {
                $created = new Collection;

                foreach ($files as $file) {
                    $paths[] = $path = UploadHelper::storeImage($file, 'galleries');
                    $created->push(Gallery::create(['business_activity_id' => $activity->id, 'image' => $path, 'sort_order' => $order++]));
                }

                return $created;
            });
        } catch (Throwable $e) {
            foreach ($paths as $path) {
                UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            }

            throw $e;
        }
    }

    /** Ubah keterangan dan/atau ganti gambar satu foto. */
    public function update(Gallery $gallery, array $data, ?UploadedFile $image = null): Gallery
    {
        $oldPath = $gallery->image;
        $newPath = $image ? UploadHelper::storeImage($image, 'galleries') : null;

        try {
            $gallery->update($newPath ? [...$data, 'image' => $newPath] : $data);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath) {
            UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil
        }

        return $gallery;
    }

    public function delete(Gallery $gallery): void
    {
        $gallery->delete();
        UploadHelper::delete($gallery->image);
    }

    /** @param  array<int, int|string>  $ids  id foto satu aktivitas dari atas ke bawah */
    public function reorder(BusinessActivity $activity, array $ids): void
    {
        OrderHelper::apply(Gallery::where('business_activity_id', $activity->id), $ids, 'foto');
    }

    /** @throws ActionBlockedException */
    private function ensureWithinLimit(BusinessActivity $activity, int $adding): void
    {
        $max = config('images.gallery_max_per_activity');
        $remaining = $max - $activity->galleries()->count();

        if ($adding <= $remaining) {
            return;
        }

        throw new ActionBlockedException($remaining <= 0
            ? "Galeri aktivitas ini sudah penuh (maksimal {$max} foto). Hapus foto lama terlebih dahulu."
            : "Galeri hanya bisa menampung {$remaining} foto lagi (maksimal {$max} per aktivitas).");
    }
}

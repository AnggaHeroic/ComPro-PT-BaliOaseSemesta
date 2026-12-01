<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderHelper
{
    /** Nomor urut berikutnya (terbesar + 1) untuk sekumpulan data. */
    public static function next(Builder $query): int
    {
        return ((int) $query->max('sort_order')) + 1;
    }

    /**
     * Terapkan urutan baru ($ids, dari atas ke bawah) pada data dalam lingkup $scope.
     * Daftar harus persis sama dengan isi lingkup saat ini; bila ada yang bertambah/berkurang, urutan ditolak.
     * Nomor urut lama dibagikan ulang sesuai posisi baru, sehingga urutan relatif terhadap data di luar lingkup tetap terjaga.
     *
     * @param  array<int, int|string>  $ids
     *
     * @throws ValidationException
     */
    public static function apply(Builder $scope, array $ids, string $noun): void
    {
        $ids = array_map('intval', $ids);
        $rows = (clone $scope)->orderBy('sort_order')->orderBy('id')->get(['id', 'sort_order']);

        $current = $rows->pluck('id')->sort()->values()->all();
        $sent = collect($ids)->sort()->values()->all();

        if ($current !== $sent) {
            throw ValidationException::withMessages(['order' => "Daftar {$noun} sudah berubah. Muat ulang halaman lalu coba lagi."]);
        }

        $orders = $rows->pluck('sort_order')->all();

        // Nomor urut kembar (data lama) tidak bisa dibagikan ulang; beri nomor berurutan mulai dari yang terkecil.
        if (count(array_unique($orders)) !== count($orders)) {
            $orders = range($orders[0], $orders[0] + count($orders) - 1);
        }

        DB::transaction(function () use ($scope, $ids, $orders): void {
            foreach ($ids as $position => $id) {
                $scope->getModel()->newQuery()->whereKey($id)->update(['sort_order' => $orders[$position]]);
            }
        });
    }
}

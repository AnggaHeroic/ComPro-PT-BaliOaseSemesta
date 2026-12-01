<?php

namespace App\Helpers;

class FilterHelper
{
    /**
     * Tab status (Semua / Terbit / Draft) beserta hitungan dan tautan yang mempertahankan filter lain.
     *
     * @param  array<string, mixed>  $filters  filter aktif (q, category, status)
     * @param  array{all: int, published: int, draft: int}  $counts
     * @return array<int, array{label: string, count: int, url: string, active: bool}>
     */
    public static function statusTabs(string $routeName, array $filters, array $counts): array
    {
        $tabs = [];

        foreach (['all' => 'Semua', 'published' => 'Terbit', 'draft' => 'Draft'] as $key => $label) {
            $query = array_filter([...$filters, 'status' => $key === 'all' ? null : $key]);

            $tabs[] = [
                'label' => $label,
                'count' => $counts[$key],
                'url' => route($routeName, $query),
                'active' => ($filters['status'] ?? 'all') === $key || ($key === 'all' && empty($filters['status'])),
            ];
        }

        return $tabs;
    }
}

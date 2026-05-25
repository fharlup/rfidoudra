<?php
namespace App\Providers;

use App\Models\EvaluationCategory;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Filament::serving(function () {
            try {
                if (!Schema::hasTable('evaluation_categories')) {
                    return;
                }

                $items = EvaluationCategory::orderBy('id')
                    ->get()
                    ->map(function (EvaluationCategory $cat, int $index) {
                        return NavigationItem::make($cat->nama_kategori)
                            ->url(
                                '/admin/employee-evaluations?tableFilters[evaluation_category_id][value]=' . $cat->id
                            )
                            ->group('Penilaian Kinerja')
                            ->sort($index + 10)
                            ->isActiveWhen(fn () =>
                                str_contains(request()->getRequestUri(), 'employee-evaluations')
                                && (request()->query('tableFilters')['evaluation_category_id']['value'] ?? null) == $cat->id
                            );
                    })
                    ->toArray();

                Filament::registerNavigationItems($items);

            } catch (\Exception $e) {
                // Silent fail saat migrate/seed
            }
        });
    }
}
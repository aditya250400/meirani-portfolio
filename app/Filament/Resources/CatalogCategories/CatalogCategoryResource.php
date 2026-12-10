<?php

namespace App\Filament\Resources\CatalogCategories;

use App\Filament\Resources\CatalogCategories\Pages\CreateCatalogCategory;
use App\Filament\Resources\CatalogCategories\Pages\EditCatalogCategory;
use App\Filament\Resources\CatalogCategories\Pages\ListCatalogCategories;
use App\Filament\Resources\CatalogCategories\Schemas\CatalogCategoryForm;
use App\Filament\Resources\CatalogCategories\Tables\CatalogCategoriesTable;
use App\Models\CatalogCategory;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use UnitEnum;

class CatalogCategoryResource extends Resource
{
    protected static ?string $model = CatalogCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = 'Katalog';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'kategori katalog';

    protected static ?string $pluralModelLabel = 'Kategori Katalog';

    protected static ?string $navigationLabel = 'Kategori Katalog';

    public static function form(Schema $schema): Schema
    {
        return CatalogCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatalogCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCatalogCategories::route('/'),
            'create' => CreateCatalogCategory::route('/create'),
            'edit' => EditCatalogCategory::route('/{record}/edit'),
        ];
    }

    /**
     * Dipanggil di before() aksi hapus (satu baris, bulk, dan halaman edit).
     * Membatalkan penghapusan dan menampilkan pesan kalau kategori masih punya item.
     *
     * @param  CatalogCategory|Collection<int, CatalogCategory>  $records
     */
    public static function guardDelete(Action $action, CatalogCategory|Collection $records): void
    {
        $ids = $records instanceof CatalogCategory ? [$records->getKey()] : $records->pluck('id')->all();

        $blocked = CatalogCategory::query()
            ->whereIn('id', $ids)
            ->withCount('items')
            ->get()
            ->filter(fn ($c) => $c->items_count > 0);

        if ($blocked->isEmpty()) {
            return;
        }

        $body = count($ids) === 1
            ? "Maaf, kategori katalog ini tidak bisa dihapus karena mempunyai {$blocked->first()->items_count} katalog item yang sedang dipakai oleh kategori ini."
            : 'Maaf, kategori berikut tidak bisa dihapus karena masih dipakai katalog item: '
                .$blocked->map(fn ($c) => "{$c->name} ({$c->items_count} item)")->implode(', ')
                .'. Tidak ada kategori yang dihapus.';

        Notification::make()
            ->danger()
            ->title('Kategori tidak bisa dihapus')
            ->body($body)
            ->persistent()
            ->send();

        $action->cancel();
    }
}

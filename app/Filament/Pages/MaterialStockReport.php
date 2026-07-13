<?php

namespace App\Filament\Pages;

use App\Models\Material;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class MaterialStockReport extends Page
{
    protected static ?string $navigationLabel = 'Stock Report';

    protected static ?int $navigationSort = 3;

    public string $search = '';

    public string $filter = 'all';

    public static function getNavigationIcon(): string | BackedEnum | null
    {
        return Heroicon::OutlinedArchiveBox;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'PRODUKSI';
    }

    public function getView(): string
    {
        return 'filament.pages.material-stock-report';
    }

    public function getMaterials()
    {
        $query = Material::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->filter === 'aman') {
            $query->whereRaw('stock > min_stock');
        } elseif ($this->filter === 'menipis') {
            $query->whereRaw('stock <= min_stock AND stock > 0');
        } elseif ($this->filter === 'habis') {
            $query->where('stock', '<=', 0);
        }

        return $query
            ->orderBy('stock')
            ->get();
    }

    public function getTotalMaterials(): int
    {
        return Material::count();
    }

    public function getLowStockCount(): int
    {
        return Material::whereRaw('stock <= min_stock')->count();
    }

    public function getSafeStockCount(): int
    {
        return Material::whereRaw('stock > min_stock')->count();
    }
}
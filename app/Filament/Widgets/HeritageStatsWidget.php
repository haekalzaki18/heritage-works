<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HeritageStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Produk aktif di katalog')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'),

            Stat::make('Total Kategori', Category::count())
                ->description('Kategori produk')
                ->descriptionIcon('heroicon-m-tag')
                ->color('info'),

            Stat::make('Total Order', Order::count())
                ->description('Semua transaksi masuk')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success'),

            Stat::make('Order Pending', Order::where('status', 'pending')->count())
                ->description('Menunggu diproses')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),

            Stat::make('Pendapatan (Paid+)', 'Rp ' . number_format(
                Order::whereIn('status', ['paid', 'shipped'])->sum('total_amount'),
                0, ',', '.'
            ))
                ->description('Total dari order terbayar')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
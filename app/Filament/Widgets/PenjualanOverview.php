<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Penjualans\Pages\ListPenjualans;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PenjualanOverview extends StatsOverviewWidget
{
    use InteractsWithPageTable;

    protected function getTablePage(): string
    {
        return ListPenjualans::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();

        $totalTransaksi = (clone $query)
            ->where('status', 'lunas')
            ->count();

        $totalMobilTerjual = (clone $query)
            ->where('status', 'lunas')
            ->distinct('mobil_id')
            ->count('mobil_id');

        $totalPendapatan = (clone $query)
            ->where('status', 'lunas')
            ->sum('total_harga');

        return [
            Stat::make('Total Transaksi', $totalTransaksi)
                ->description('Jumlah transaksi yang lunas')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success'),

            Stat::make('Mobil Terjual', $totalMobilTerjual)
                ->description('Jumlah mobil berstatus terjual')
                ->descriptionIcon('heroicon-m-truck')
                ->color('info'),

            Stat::make(
                'Total Pendapatan',
                'Rp ' . number_format($totalPendapatan, 0, ',', '.')
            )
                ->description('Pendapatan dari transaksi lunas')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}

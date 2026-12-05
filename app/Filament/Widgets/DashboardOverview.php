<?php

namespace App\Filament\Widgets;

use App\Models\Mobil;
use App\Models\Booking;
use App\Models\TestDrive;
use App\Models\Penjualan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Mobil Tersedia',
                Mobil::where('status', 'tersedia')->count()
            )
                ->description('Kendaraan siap dijual')
                ->icon('heroicon-o-truck'),

            Stat::make(
                'Booking Menunggu',
                Booking::where('status', 'menunggu')->count()
            )
                ->description('Menunggu persetujuan admin')
                ->icon('heroicon-o-calendar'),

            Stat::make(
                'Test Drive Menunggu',
                TestDrive::where('status', 'menunggu')->count()
            )
                ->description('Menunggu konfirmasi admin')
                ->icon('heroicon-o-clock'),

            Stat::make(
                'Mobil Terjual',
                Mobil::where('status', 'terjual')->count()
            )
                ->description('Total kendaraan terjual')
                ->icon('heroicon-o-check-circle'),
        ];
    }
}

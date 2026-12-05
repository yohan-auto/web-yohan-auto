<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Penjualans\Pages\ListPenjualans;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class PenjualanChart extends ChartWidget
{
    use InteractsWithPageTable;

    protected ?string $heading = 'Grafik Pendapatan Penjualan';

    protected function getTablePage(): string
    {
        return ListPenjualans::class;
    }

    protected function getData(): array
    {
        $data = $this->getPageTableQuery()
            ->reorder()
            ->where('status', 'lunas')
            ->selectRaw("DATE_FORMAT(tanggal_penjualan, '%Y-%m') as periode")
            ->selectRaw('SUM(total_harga) as total')
            ->groupByRaw("DATE_FORMAT(tanggal_penjualan, '%Y-%m')")
            ->orderBy('periode')
            ->pluck('total', 'periode');

        $labels = [];
        $values = [];

        foreach ($data as $periode => $total) {
            $tanggal = \Illuminate\Support\Carbon::createFromFormat(
                'Y-m',
                $periode
            );

            $labels[] = $tanggal->translatedFormat('M Y');
            $values[] = (float) $total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan',
                    'data' => $values,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

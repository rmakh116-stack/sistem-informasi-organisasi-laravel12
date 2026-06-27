<?php

namespace App\Exports;

use App\Models\CashTransaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Maatwebsite\Excel\Events\AfterSheet;

class KasExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithCustomStartCell, WithEvents
{
    protected $filters;
    protected $collectionData;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = CashTransaction::with(['kategoriKas', 'tipeKas', 'member']);

        if (!empty($this->filters['start_date'])) {
            $query->whereDate('tanggal', '>=', $this->filters['start_date']);
        }
        if (!empty($this->filters['end_date'])) {
            $query->whereDate('tanggal', '<=', $this->filters['end_date']);
        }
        if (!empty($this->filters['type']) && $this->filters['type'] !== 'all') {
            $tipeStr = $this->filters['type'] === 'income' ? 'Masuk' : 'Keluar';
            $query->whereHas('tipeKas', function ($q) use ($tipeStr) {
                $q->where('nama_tipe', $tipeStr);
            });
        }
        if (!empty($this->filters['kategori'])) {
            $query->whereHas('kategoriKas', function ($q) {
                $q->where('nama_kategori', $this->filters['kategori']);
            });
        }

        $this->collectionData = $query->orderByDesc('tanggal')->orderByDesc('id')->get();
        return $this->collectionData;
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Kategori',
            'Tipe',
            'Jumlah',
            'Keterangan',
            'Anggota',
        ];
    }

    public function map($trx): array
    {
        return [
            $trx->id,
            $trx->tanggal ? $trx->tanggal->format('Y-m-d') : '',
            ucwords(strtolower(trim(preg_replace('/\b20\d{2}\b/', '', $trx->kategoriKas->nama_kategori ?? '-')))),
            $trx->tipeKas->nama_tipe ?? '-',
            $trx->jumlah,
            $trx->keterangan,
            $trx->member->nama ?? '-',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastDataRow = ($this->collectionData ? $this->collectionData->count() : 0) + 4;
                $tableRange = 'A4:G' . max($lastDataRow, 4);

                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue('A1', 'LAPORAN KAS');
                
                $periode = 'Semua Periode';
                if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
                    $periode = $this->filters['start_date'] . ' s/d ' . $this->filters['end_date'];
                }
                $sheet->setCellValue('A2', 'Periode: ' . $periode . ' | Export: ' . now()->format('d-m-Y H:i'));

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                        'color' => ['rgb' => '1F2937'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 12,
                        'color' => ['rgb' => '4B5563'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A4:G4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4F46E5'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle($tableRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBD5E1'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A5:A' . max($lastDataRow, 5))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B5:B' . max($lastDataRow, 5))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D5:D' . max($lastDataRow, 5))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('E5:E' . max($lastDataRow, 5))->getNumberFormat()->setFormatCode('"Rp" #,##0');
                $sheet->getStyle('E5:E' . max($lastDataRow, 5))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle('F5:F' . max($lastDataRow, 5))->getAlignment()->setWrapText(true);

                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(4)->setRowHeight(22);

                $sheet->getColumnDimension('A')->setWidth(8);
                $sheet->getColumnDimension('B')->setWidth(16);
                $sheet->getColumnDimension('C')->setWidth(28);
                $sheet->getColumnDimension('D')->setWidth(12);
                $sheet->getColumnDimension('E')->setWidth(16);
                $sheet->getColumnDimension('F')->setWidth(30);
                $sheet->getColumnDimension('G')->setWidth(22);

                $sheet->freezePane('A5');
                $sheet->setAutoFilter('A4:G4');
                $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setHorizontalCentered(true);
                $sheet->getPageMargins()->setTop(0.4);
                $sheet->getPageMargins()->setRight(0.25);
                $sheet->getPageMargins()->setLeft(0.25);
                $sheet->getPageMargins()->setBottom(0.4);
                $sheet->getPageMargins()->setHeader(0.2);
                $sheet->getPageMargins()->setFooter(0.2);
                $sheet->getPageSetup()->setPrintArea('A1:G' . max($lastDataRow, 4));
            },
        ];
    }
}

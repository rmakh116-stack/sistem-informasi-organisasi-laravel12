<?php

namespace App\Exports;

use App\Models\Management;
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
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class ManagementExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithCustomStartCell, WithEvents, WithColumnFormatting
{
    protected $filters;
    protected $collectionData;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $jabatan = $this->filters['jabatan'] ?? null;

        $query = Management::with(['member.subRanting', 'member.tingkat', 'member.jenisKelamin']);

        if ($jabatan) {
            $query->where('jabatan', $jabatan);
        }

        $this->collectionData = $query->orderBy('jabatan')->get();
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
            'Nama Pengurus',
            'No Induk',
            'Jabatan',
            'Sub Ranting',
            'Tingkat',
            'Gender',
        ];
    }

    public function map($mg): array
    {
        return [
            $mg->id,
            optional($mg->member)->nama ?? '-',
            optional($mg->member)->no_induk ? (string) $mg->member->no_induk : '-',
            $mg->jabatan,
            optional($mg->member->subRanting)->nama_sub_ranting ?? '-',
            optional($mg->member->tingkat)->nama_tingkat ?? '-',
            optional($mg->member->jenisKelamin)->nama ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => '@',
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
                $sheet->setCellValue('A1', 'LAPORAN DATA PENGURUS');
                
                $periode = 'Seluruh Jabatan';
                if (!empty($this->filters['jabatan'])) $periode = 'Jabatan: ' . $this->filters['jabatan'];
                
                $sheet->setCellValue('A2', $periode . ' | Export: ' . now()->format('d-m-Y H:i'));

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => '1F2937']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 11, 'color' => ['rgb' => '4B5563']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A4:G4')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle($tableRange)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                ]);

                $sheet->getColumnDimension('B')->setWidth(30);
                $sheet->getColumnDimension('C')->setWidth(15);
                $sheet->getColumnDimension('D')->setWidth(25);
                $sheet->getColumnDimension('E')->setWidth(20);
                
                $sheet->setAutoFilter('A4:G4');
                $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
            },
        ];
    }
}

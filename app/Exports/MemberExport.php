<?php

namespace App\Exports;

use App\Models\Member;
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

class MemberExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithCustomStartCell, WithEvents, WithColumnFormatting
{
    protected $filters;
    protected $collectionData;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $q = trim((string) ($this->filters['q'] ?? ''));
        $desa = $this->filters['desa'] ?? null;
        $tingkat = $this->filters['tingkat'] ?? null;
        $jk = $this->filters['jk'] ?? null;
        $angkatan = $this->filters['angkatan'] ?? null;
        $tahun = $this->filters['tahun'] ?? null;

        $query = Member::leftJoin('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->leftJoin('jabatan', 'anggota.jabatan_id', '=', 'jabatan.id')
            ->leftJoin('tingkat', 'anggota.tingkat_id', '=', 'tingkat.id')
            ->leftJoin('jenis_kelamin', 'anggota.jenis_kelamin_id', '=', 'jenis_kelamin.id')
            ->select('anggota.*', 
                'sub_ranting.nama_sub_ranting as sub_ranting_name',
                'jabatan.nama_jabatan as jabatan_name',
                'tingkat.nama_tingkat as tingkat_name',
                'jenis_kelamin.nama as gender_name'
            );

        if ($q !== '') {
            $query->where(function($sq) use ($q) {
                $sq->where('anggota.nama', 'like', "%$q%")
                  ->orWhere('anggota.no_induk', 'like', "%$q%");
            });
        }
        if ($desa) $query->where('sub_ranting.nama_sub_ranting', $desa);
        if ($tingkat) $query->where('tingkat.nama_tingkat', $tingkat);
        if ($jk) $query->where('jenis_kelamin.nama', $jk);
        if ($angkatan) $query->where('anggota.angkatan', $angkatan);
        if ($tahun) $query->where('anggota.tahun_pengesahan', $tahun);

        $this->collectionData = $query->orderBy('anggota.nama')->get();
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
            'Nama Lengkap',
            'No Induk',
            'Sub Ranting',
            'Jabatan',
            'Tingkat',
            'Angkatan',
            'Tahun Pengesahan',
            'Gender',
        ];
    }

    public function map($m): array
    {
        return [
            $m->id,
            $m->nama,
            $m->no_induk ? (string) $m->no_induk : '-',
            $m->sub_ranting_name ?? '-',
            $m->jabatan_name ?? 'Warga (Biasa)',
            $m->tingkat_name ?? '-',
            $m->angkatan ?? '-',
            $m->tahun_pengesahan ?? '-',
            $m->gender_name ?? '-',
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
                $tableRange = 'A4:I' . max($lastDataRow, 4);

                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A1', 'LAPORAN DATA ANGGOTA');
                
                $periode = 'Semua Data';
                if (!empty($this->filters['desa'])) $periode .= ' | Desa: ' . $this->filters['desa'];
                if (!empty($this->filters['tingkat'])) $periode .= ' | Tingkat: ' . $this->filters['tingkat'];
                if (!empty($this->filters['jk'])) $periode .= ' | Gender: ' . $this->filters['jk'];
                
                $sheet->setCellValue('A2', $periode . ' | Export: ' . now()->format('d-m-Y H:i'));

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => '1F2937']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 11, 'color' => ['rgb' => '4B5563']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A4:I4')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle($tableRange)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                ]);

                $sheet->getColumnDimension('B')->setWidth(30);
                $sheet->getColumnDimension('C')->setWidth(15);
                $sheet->getColumnDimension('D')->setWidth(20);
                $sheet->getColumnDimension('E')->setWidth(25);
                
                $sheet->setAutoFilter('A4:I4');
                $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
            },
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanExport implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize, WithColumnFormatting
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function columnFormats(): array
    {
        return [
            'F' => '"Rp" #,##0', // Harga
            'G' => '"Rp" #,##0', // Denda Kerusakan
            'H' => '"Rp" #,##0', // Denda Telat
            'K' => '"Rp" #,##0', // PPN
        ];
    }

    public function collection()
    {
        $query = Peminjaman::with(['user', 'alat', 'denda'])
            ->whereIn('status', [
                'selesai',
                'diperiksa',
                'bermasalah',
                'dikembalikan',
                'dikonfirmasi_mekanik',
                'menunggu_update_selesai'
            ]);

        if ($this->request->bulan) {
            $query->whereMonth('tgl_pinjam', $this->request->bulan);
        }

        if ($this->request->tahun) {
            $query->whereYear('tgl_pinjam', $this->request->tahun);
        }

        return $query->orderBy('tgl_pinjam', 'asc')
            ->get()
            ->values()
            ->map(function ($item, $index) {

                $harga = $item->harga ?? 0;

                $dendaKerusakan = optional($item->denda)->nominal ?? 0;

                $dendaTelat = $item->denda_telat ?? 0;

                $hariTelat = $item->hari_telat ?? 0;

                $kerusakan = optional($item->denda)->deskripsi ?? '-';

                $ppn = $item->ppn ?? 0;

                return [
                    $index + 1,
                    $item->user->name ?? '-',
                    $item->alat->nama_alat ?? '-',
                    $item->tgl_pinjam ?? '-',
                    $item->tgl_kembali ?? '-',
                    $harga,
                    $dendaKerusakan,
                    $dendaTelat,
                    $hariTelat,
                    $kerusakan,
                    $ppn,
                    ucfirst(str_replace('_', ' ', $item->status)),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'Peminjam',
            'Alat',
            'Tgl Pinjam',
            'Tgl Kembali',
            'Harga',
            'Denda Kerusakan',
            'Denda Telat',
            'Hari Telat',
            'Kerusakan',
            'PPN',
            'Status',
        ];
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function ($event) {

                $sheet = $event->sheet->getDelegate();

                $sheet->insertNewRowBefore(1, 2);

                $judul = 'REKAPITULASI PEMINJAMAN ALAT MEDIS';

                if ($this->request->bulan && $this->request->tahun) {
                    $bulan = date('F', mktime(0, 0, 0, $this->request->bulan, 1));
                    $judul .= " BULAN $bulan {$this->request->tahun}";
                } elseif ($this->request->tahun) {
                    $judul .= " TAHUN {$this->request->tahun}";
                }

                $sheet->setCellValue('A1', $judul);
                $sheet->mergeCells('A1:L1');

                $sheet->setCellValue('A2', 'CV. BIO MITRA MANDIRI');
                $sheet->mergeCells('A2:L2');

                $lastRow = $sheet->getHighestRow();

                $sheet->getStyle('A1:L2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A3:L3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);

                $sheet->getStyle('A3:L' . $lastRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('J4:J' . $lastRow)
                    ->getAlignment()
                    ->setWrapText(true);

                // Baris tanda tangan / penanggung jawab di bawah tabel
                $penanggungJawab = $this->request->penanggung_jawab ?: '(...........................)';
                $dicetakOleh = auth()->user()->name ?? '(...........................)';

                $barisTtdAtas = $lastRow + 2;
                $barisTanggal = $barisTtdAtas;
                $barisLabel = $barisTtdAtas + 1;
                $barisSpasi = $barisTtdAtas + 2;
                $barisNama = $barisTtdAtas + 6;
                $barisJabatan = $barisTtdAtas + 7;

                $sheet->setCellValue('C' . $barisTanggal, 'Medan, ' . now()->translatedFormat('d F Y'));
                $sheet->setCellValue('C' . $barisLabel, 'Dicetak oleh,');
                $sheet->setCellValue('C' . $barisNama, $dicetakOleh);
                $sheet->setCellValue('C' . $barisJabatan, 'Admin');

                $sheet->setCellValue('I' . $barisLabel, 'Mengetahui,');
                $sheet->setCellValue('I' . $barisNama, $penanggungJawab);
                $sheet->setCellValue('I' . $barisJabatan, 'Penanggung Jawab');

                $sheet->getStyle('C' . $barisNama)->getFont()->setBold(true)->setUnderline(true);
                $sheet->getStyle('I' . $barisNama)->getFont()->setBold(true)->setUnderline(true);

                $sheet->getColumnDimension('A')->setWidth(8);
                $sheet->getColumnDimension('B')->setWidth(25);
                $sheet->getColumnDimension('C')->setWidth(35);
                $sheet->getColumnDimension('D')->setWidth(18);
                $sheet->getColumnDimension('E')->setWidth(18);
                $sheet->getColumnDimension('F')->setWidth(18);
                $sheet->getColumnDimension('G')->setWidth(22);
                $sheet->getColumnDimension('H')->setWidth(18);
                $sheet->getColumnDimension('I')->setWidth(15);
                $sheet->getColumnDimension('J')->setWidth(35);
                $sheet->getColumnDimension('K')->setWidth(20);
                $sheet->getColumnDimension('L')->setWidth(25);

                for ($i = 1; $i <= $lastRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(24);
                }
            }
        ];
    }
}
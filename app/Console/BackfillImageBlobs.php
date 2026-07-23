<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillImageBlobs extends Command
{
    /**
     * Command ini HARUS dijalankan di server yang sama tempat folder
     * storage/app/public asli berada (yaitu hosting), karena command
     * ini membaca file fisik dari situ dan memindahkannya jadi data
     * BLOB di database.
     *
     * Aman dijalankan berkali-kali: kalau baris tertentu sudah berisi
     * data biner asli (bukan lagi path teks), file_exists() untuk path
     * itu otomatis akan false dan baris tersebut dilewati.
     */
    protected $signature = 'images:backfill-blob';

    protected $description = 'Pindahkan file gambar lama (path di storage) menjadi data BLOB di database';

    /**
     * tabel => [ 'kolom_primary_key' => ..., 'kolom_gambar' => [daftar kolom] ]
     */
    private array $target = [
        'alat' => [
            'pk' => 'id_alat',
            'kolom' => ['gambar'],
        ],
        'denda' => [
            'pk' => 'id_denda',
            'kolom' => ['foto'],
        ],
        'peminjaman' => [
            'pk' => 'id_peminjaman',
            'kolom' => ['foto_proses', 'foto_dipinjam', 'foto_pengecekan', 'foto_pengembalian'],
        ],
        'pengajuan' => [
            'pk' => 'id_pengajuan',
            'kolom' => ['surat'],
        ],
    ];

    public function handle(): int
    {
        $totalBerhasil = 0;
        $totalDilewati = 0;
        $totalErrorBaca = 0;

        foreach ($this->target as $tabel => $info) {

            $pk = $info['pk'];

            foreach ($info['kolom'] as $kolom) {

                $kolomMime = $kolom . '_mime';

                $this->info("Memproses {$tabel}.{$kolom} ...");

                $rows = DB::table($tabel)->select($pk, $kolom)->get();

                foreach ($rows as $row) {

                    $nilai = $row->{$kolom};

                    if (empty($nilai)) {
                        continue;
                    }

                    // Kalau nilai sekarang bukan lagi berupa path yang valid
                    // ke file (misal sudah data biner asli), lewati.
                    $pathAsli = storage_path('app/public/' . $nilai);

                    if (!is_string($nilai) || !file_exists($pathAsli)) {
                        $totalDilewati++;
                        continue;
                    }

                    $binary = @file_get_contents($pathAsli);

                    if ($binary === false) {
                        $this->warn("Gagal baca file: {$pathAsli}");
                        $totalErrorBaca++;
                        continue;
                    }

                    $mime = @mime_content_type($pathAsli) ?: 'application/octet-stream';

                    DB::table($tabel)
                        ->where($pk, $row->{$pk})
                        ->update([
                            $kolom => $binary,
                            $kolomMime => $mime,
                        ]);

                    $totalBerhasil++;
                }
            }
        }

        $this->info("Selesai. Berhasil dipindahkan: {$totalBerhasil}, dilewati (tidak ada file/sudah blob): {$totalDilewati}, gagal baca: {$totalErrorBaca}.");

        return self::SUCCESS;
    }
}

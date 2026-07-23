<?php

namespace App\Models\Concerns;

trait HasBlobImages
{
    /**
     * Ubah isi kolom mediumblob menjadi data URI (base64) yang bisa
     * langsung dipakai di <img src="...">.
     *
     * Data lama (sebelum kolom diganti ke mediumblob) masih berupa
     * path string seperti "alat/xxx.jpg", bukan binary gambar asli.
     * Untuk data seperti itu, method ini akan mengembalikan null
     * supaya tidak menampilkan gambar rusak.
     */
    protected function blobToDataUri(?string $data): ?string
    {
        if (!$data) {
            return null;
        }

        // Cek signature file gambar (JPEG/PNG) di awal data.
        // Kalau tidak cocok, kemungkinan besar ini masih path lama (varchar),
        // bukan data binary gambar.
        $isJpeg = str_starts_with($data, "\xFF\xD8");
        $isPng  = str_starts_with($data, "\x89PNG");

        if (!$isJpeg && !$isPng) {
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->buffer($data) ?: 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }
}

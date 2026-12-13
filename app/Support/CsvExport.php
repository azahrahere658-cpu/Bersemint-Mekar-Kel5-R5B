<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Export CSV memakai fputcsv bawaan PHP — tanpa package Composer tambahan.
 *
 * File ditulis dengan BOM UTF-8 dan pemisah koma (standar CSV, sama dengan
 * list separator Microsoft Excel) supaya langsung rapi saat dibuka lewat
 * klik ganda di Excel: satu kolom per kolom, bukan menumpuk jadi satu.
 */
class CsvExport
{
    /**
     * Buat response unduhan CSV dari kumpulan baris.
     *
     * @param  string  $filename  Nama file unduhan (ekstensi .csv ditambahkan bila belum ada)
     * @param  array<int, array<int, mixed>>  $rows  Tiap elemen = satu baris berisi daftar kolom
     */
    public static function download(string $filename, array $rows): StreamedResponse
    {
        if (! str_ends_with(strtolower($filename), '.csv')) {
            $filename .= '.csv';
        }

        return response()->streamDownload(static function () use ($rows) {
            $out = fopen('php://output', 'w');

            // BOM UTF-8: agar Excel membaca karakter non-ASCII (é, dsb) dengan benar.
            fwrite($out, "\xEF\xBB\xBF");

            foreach ($rows as $row) {
                // null -> string kosong supaya tidak ada "Array" / error tipe di Excel.
                fputcsv($out, array_map(static fn ($v) => $v ?? '', array_values($row)));
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

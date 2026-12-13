<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;

/**
 * Normalisasi foto SEBELUM validasi:
 *
 * 1. HEIC/HEIF (format bawaan foto iPhone) dikonversi ke JPG memakai `sips`
 *    (bawaan macOS). Tanpa ini foto iPhone ditolak aturan validasi `image`
 *    Laravel yang hanya mengenal jpg/png/gif/bmp/webp.
 * 2. Foto yang masih lebih besar dari limit upload (≈2 MB) dikompres ulang
 *    lewat `sips` (hemat memori), dengan fallback GD bila `sips` tidak ada.
 *
 * Hasilnya selalu berupa UploadedFile JPEG siap validasi, sehingga aturan
 * validasi & penyimpanan di controller tidak perlu berubah.
 */
class PhotoUpload
{
    private const HEIC_MIMES = ['image/heic', 'image/heif', 'image/heic-sequence', 'image/heif-sequence'];

    /** Batas aman sedikit di bawah limit `max:2048` (KB) di rule validasi. */
    private const DEFAULT_MAX_BYTES = 1900 * 1024;

    /** Kualitas JPEG & sisi maksimum saat kompres (sama dengan kompresi browser). */
    private const QUALITIES = [85, 75, 65, 55];
    private const MAX_SIDE = 1920;

    /**
     * Normalisasi satu field file di request SEBELUM validasi.
     *
     * Penting: jangan pakai $request->hasFile()/file() untuk membaca file di sini —
     * keduanya memanggil allFiles() yang MENG-CACHE hasil konversi pada properti
     * protected `convertedFiles`, sehingga validasi membaca file LAMA (HEIC apa
     * adanya) walau FileBag sudah diganti. Karena itu kita baca FileBag langsung
     * lalu mereset cache-nya.
     */
    public static function normalizeField(Request $request, string $field): void
    {
        $raw = $request->files->get($field);

        if ($raw instanceof SymfonyUploadedFile && $raw->isValid()) {
            $request->files->set($field, self::normalize($raw));
        }

        $cache = new \ReflectionProperty($request, 'convertedFiles');
        $cache->setAccessible(true);
        $cache->setValue($request, null); // paksa allFiles() membaca ulang dari FileBag
    }

    /**
     * @param  int  $maxBytes  target ukuran maksimum hasil (default 1,9 MB)
     */
    public static function normalize(SymfonyUploadedFile $file, int $maxBytes = self::DEFAULT_MAX_BYTES): SymfonyUploadedFile
    {
        if (! $file->isValid()) {
            return $file;
        }

        $src = $file->getRealPath();
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($src) ?: (string) $file->getMimeType();

        // Bukan gambar → biarkan validasi yang menolak dengan pesan yang jelas.
        if (! str_starts_with($mime, 'image/')) {
            return $file;
        }

        $work = $src;
        $tempPaths = [];

        // 1) HEIC/HEIF → JPG.
        if (in_array($mime, self::HEIC_MIMES, true)) {
            $converted = self::sips($work, 0, 85);
            if ($converted !== null) {
                $work = $converted;
                $tempPaths[] = $converted;
            }
            // Gagal konversi → biarkan; validasi `image` akan menolak HEIC.
        }

        // 2) Masih kebesaran (limit upload PHP) → kompres.
        if (is_file($work) && filesize($work) > $maxBytes) {
            $smaller = self::compress($work, $maxBytes, $tempPaths);
            if ($smaller !== null) {
                $work = $smaller;
            }
        }

        // Tidak ada perubahan → kirim file asli apa adanya.
        if ($work === $src) {
            return $file;
        }

        // Bersihkan file temp saat request selesai.
        // (Bila file dipakai & dipindah oleh controller, unlink ini batal sendiri.)
        foreach ($tempPaths as $path) {
            register_shutdown_function(static fn () => @unlink($path));
        }

        $name = preg_replace('/\.[^.]+$/', '', $file->getClientOriginalName()) ?: 'foto';
        $name .= '.jpg';

        return new UploadedFile($work, $name, 'image/jpeg', null, true);
    }

    /** Kompres file gambar agar <= $maxBytes. Mengembalikan path final atau null. */
    private static function compress(string $src, int $maxBytes, array &$tempPaths): ?string
    {
        $work = $src;
        $side = self::MAX_SIDE;

        // a) sips (macOS) — jauh lebih hemat memori daripada GD untuk foto besar.
        foreach (self::QUALITIES as $quality) {
            if (is_file($work) && filesize($work) <= $maxBytes) {
                return $work;
            }
            $out = self::sips($work, $side, $quality);
            if ($out !== null) {
                $tempPaths[] = $out;
                $work = $out;
            }
            $side = (int) round($side * 0.8);
        }

        if (is_file($work) && filesize($work) <= $maxBytes) {
            return $work;
        }

        // b) Fallback GD bila sips tidak tersedia (mis. di Linux).
        $gd = self::gdCompress($work, $maxBytes);
        if ($gd !== null) {
            $tempPaths[] = $gd;
            return $gd;
        }

        return is_file($work) ? $work : null;
    }

    /** Jalankan sips: konversi ke JPEG (+ resize bila $side > 0). */
    private static function sips(string $src, int $side, int $quality): ?string
    {
        if (! function_exists('exec') || ! is_executable('/usr/bin/sips')) {
            return null;
        }

        $out = self::tempPath();
        $resize = $side > 0 ? ' -Z ' . $side : '';
        $cmd = 'sips -s format jpeg -s formatOptions ' . $quality . $resize
            . ' ' . escapeshellarg($src) . ' --out ' . escapeshellarg($out) . ' 2>/dev/null';

        exec($cmd, $output, $code);
        if ($code === 0 && is_file($out) && @getimagesize($out)) {
            return $out;
        }

        @unlink($out);

        return null;
    }

    /** Fallback kompresi memakai GD (dipakai hanya bila sips tidak ada). */
    private static function gdCompress(string $src, int $maxBytes): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $previousLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M'); // foto 12–48 MP butuh memori besar saat didekode

        $data = @file_get_contents($src);
        $img = $data === false ? false : @imagecreatefromstring($data);
        if ($img === false) {
            ini_set('memory_limit', (string) $previousLimit);

            return null;
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $side = min(1.0, self::MAX_SIDE / max($w, $h));
        $out = self::tempPath();

        for ($round = 0; $round < 5; $round++) {
            $nw = max(1, (int) round($w * $side));
            $nh = max(1, (int) round($h * $side));
            $canvas = imagecreatetruecolor($nw, $nh);
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
            imagecopyresampled($canvas, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

            foreach (self::QUALITIES as $quality) {
                imagejpeg($canvas, $out, $quality);
                if (is_file($out) && filesize($out) <= $maxBytes) {
                    imagedestroy($canvas);
                    imagedestroy($img);
                    ini_set('memory_limit', (string) $previousLimit);

                    return $out;
                }
            }
            imagedestroy($canvas);
            $side *= 0.8;
        }

        imagedestroy($img);
        @unlink($out);
        ini_set('memory_limit', (string) $previousLimit);

        return null;
    }

    /** File temp di dalam project (satu volume dengan public/ supaya move() aman). */
    private static function tempPath(): string
    {
        $dir = storage_path('framework/photo-tmp');
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        return $dir . '/' . uniqid('p', true) . '.jpg';
    }
}

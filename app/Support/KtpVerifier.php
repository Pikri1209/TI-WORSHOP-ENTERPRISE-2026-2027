<?php

namespace App\Support;

class KtpVerifier
{
    private const MIN_WIDTH = 420;
    private const MIN_HEIGHT = 260;
    private const MIN_ASPECT = 1.20;
    private const MAX_ASPECT = 2.15;

    /**
     * Verifikasi apakah biner gambar adalah foto KTP asli berwarna (bukan fotokopi hitam-putih/monokrom,
     * bukan selfie portrait, dan bukan gambar polos/sembarang).
     *
     * @return array{valid:bool, code:string, reason:string, metrics:array<string,mixed>}
     */
    public static function verify(string $imageBytes): array
    {
        $info = @getimagesizefromstring($imageBytes);
        if ($info === false || empty($info[0]) || empty($info[1])) {
            return self::fail(
                'invalid_image',
                'File foto KTP bukan gambar yang valid. Silakan ambil ulang foto KTP.'
            );
        }

        $width = (int) $info[0];
        $height = (int) $info[1];
        $mime = (string) ($info['mime'] ?? '');

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (! in_array($mime, $allowedMimes, true)) {
            return self::fail(
                'invalid_mime',
                'Foto KTP harus berformat JPG, PNG, atau WEBP.'
            );
        }

        $orientation = self::readJpegOrientation($imageBytes, $mime);
        if (in_array($orientation, [5, 6, 7, 8], true)) {
            [$width, $height] = [$height, $width];
        }

        if ($width < self::MIN_WIDTH || $height < self::MIN_HEIGHT) {
            return self::fail(
                'resolusi_rendah',
                'Resolusi foto KTP terlalu kecil atau buram. Pastikan KTP difoto jelas dan memenuhi bingkai.'
            );
        }

        $aspect = $width / max(1, $height);
        if ($aspect < self::MIN_ASPECT) {
            return self::fail(
                'orientasi_salah',
                'Posisi foto KTP harus mendatar (landscape) seperti bentuk kartu asli, bukan berdiri (portrait).'
            );
        }
        if ($aspect > self::MAX_ASPECT) {
            return self::fail(
                'rasio_tidak_sesuai',
                'Rasio foto tidak sesuai proporsi kartu KTP. Pastikan seluruh KTP berada di dalam bingkai.'
            );
        }

        $pixelMetrics = self::analyzePixels($imageBytes, $mime);
        if ($pixelMetrics === null) {
            return self::fail(
                'engine_unavailable',
                'Sistem tidak dapat memproses piksel gambar KTP saat ini. Gunakan format JPG/PNG yang valid.'
            );
        }

        return self::evaluateMetrics($pixelMetrics, $width, $height, $aspect);
    }

    private static function evaluateMetrics(array $m, int $width, int $height, float $aspect): array
    {
        $meanLuma = (float) ($m['mean_luma'] ?? 0);
        $nearWhite = (float) ($m['near_white_ratio'] ?? 0);
        $coreColorful = (float) ($m['core_colorful_ratio'] ?? 0);
        $ktpBlueData = (float) ($m['ktp_blue_data_ratio'] ?? 0);
        $innerBlueData = (float) ($m['inner_blue_data_ratio'] ?? 0);
        $photoColor = (float) ($m['photo_zone_color_ratio'] ?? 0);
        $normSpread = (float) ($m['norm_color_spread'] ?? 0);
        $innerNormSpread = (float) ($m['inner_norm_spread'] ?? 0);
        $textEdge = (float) ($m['text_edge_ratio'] ?? 0);
        $sharpnessVar = (float) ($m['sharpness_lap_var'] ?? 0);
        $lumaStd = (float) ($m['core_luma_std'] ?? 0);
        $darkInk = (float) ($m['data_dark_ink_ratio'] ?? 0);

        $summaryMetrics = [
            'width' => $width,
            'height' => $height,
            'aspect' => round($aspect, 2),
            'mean_luma' => round($meanLuma, 1),
            'core_colorful_pct' => round($coreColorful * 100, 1),
            'ktp_blue_pct' => round($ktpBlueData * 100, 1),
            'inner_blue_pct' => round($innerBlueData * 100, 1),
            'pasfoto_color_pct' => round($photoColor * 100, 1),
            'norm_color_spread' => round($normSpread, 3),
            'inner_norm_spread' => round($innerNormSpread, 3),
            'text_edge_pct' => round($textEdge * 100, 1),
            'sharpness_score' => round($sharpnessVar, 1),
        ];

        if ($meanLuma < 42.0) {
            return self::fail(
                'terlalu_gelap',
                'Foto KTP terlalu gelap. Ambil ulang di tempat yang terang agar tulisan & warna KTP terlihat jelas.',
                $summaryMetrics
            );
        }

        if ($meanLuma > 246.0 && $nearWhite > 0.80) {
            return self::fail(
                'terlalu_silau',
                'Foto KTP terlalu silau atau kosong. Hindari pantulan lampu flash langsung di permukaan kartu.',
                $summaryMetrics
            );
        }

        // Cek 1: Monokrom / fotokopi B&W (kebal terhadap lampu kuning/biru karena memakai rasio warna ternormalisasi)
        if ($normSpread < 0.22 || $innerNormSpread < 0.12) {
            // Bedakan antara fotokopi (ada struktur teks/garis) vs gambar polos (tidak ada teks)
            if ($textEdge < 0.05 || $lumaStd < 17.0) {
                return self::fail(
                    'teks_tidak_terbaca',
                    'Foto tampak polos atau terlalu buram (tidak terlihat kartu KTP). Pastikan memfoto KTP fisik asli dengan jelas.',
                    $summaryMetrics
                );
            }

            return self::fail(
                'terdeteksi_fotokopi',
                'Foto terdeteksi sebagai fotokopi atau dokumen monokrom hitam-putih. Wajib gunakan foto KTP fisik asli berwarna, bukan fotokopi.',
                $summaryMetrics
            );
        }

        if ($ktpBlueData < 0.12 && $coreColorful < 0.14) {
            return self::fail(
                'terdeteksi_fotokopi',
                'Foto terdeteksi seperti fotokopi atau gambar hitam-putih (kurang warna asli e-KTP). Wajib gunakan foto KTP fisik asli.',
                $summaryMetrics
            );
        }

        // Cek 2: Fotokopi ditaruh di atas meja/taplak berwarna (area dalam kartu tidak biru & tidak berwarna)
        if ($innerBlueData < 0.12 && $coreColorful < 0.20) {
            return self::fail(
                'terdeteksi_fotokopi',
                'Bagian dalam kartu tidak memiliki warna biru khas e-KTP asli (kemungkinan kertas fotokopi). Harap foto langsung KTP fisik asli.',
                $summaryMetrics
            );
        }

        // Cek 3: Latar biru/cyan khas e-KTP pada zona data kiri-tengah
        if ($ktpBlueData < 0.14 || $innerBlueData < 0.12) {
            return self::fail(
                'bukan_ekTP',
                'Latar belakang biru khas e-KTP asli tidak terdeteksi di area data. Pastikan yang difoto adalah kartu e-KTP fisik asli secara penuh dan jelas.',
                $summaryMetrics
            );
        }

        // Cek 4: Ketajaman teks dokumen KTP (mencegah dinding/langit/karton biru polos dan foto buram lolos)
        if ($textEdge < 0.05 || $sharpnessVar < 35.0 || $lumaStd < 17.0 || $darkInk < 0.015) {
            return self::fail(
                'teks_tidak_terbaca',
                'Tulisan/struktur data pada KTP tidak terdeteksi atau terlalu buram. Pastikan bukan gambar polos dan fokus kamera tajam ke KTP.',
                $summaryMetrics
            );
        }

        // Cek 5: Area pasfoto berwarna di sisi kanan KTP
        if ($photoColor < 0.06) {
            return self::fail(
                'pasfoto_tidak_terdeteksi',
                'Area pasfoto berwarna di sisi kanan KTP tidak terdeteksi (kemungkinan fotokopi, KTP terbalik/terpotong, atau bukan kartu KTP).',
                $summaryMetrics
            );
        }

        return [
            'valid' => true,
            'code' => 'ktp_asli_valid',
            'reason' => 'KTP asli berwarna terverifikasi (latar e-KTP, struktur teks, dan area pasfoto sesuai).',
            'metrics' => $summaryMetrics,
        ];
    }

    private static function analyzePixels(string $imageBytes, string $mime): ?array
    {
        if (function_exists('imagecreatefromstring')) {
            $gd = self::analyzeWithGd($imageBytes, $mime);
            if ($gd !== null) {
                return $gd;
            }
        }

        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $tmpFile = tempnam(sys_get_temp_dir(), 'ktp_') . '.' . $ext;
        if (@file_put_contents($tmpFile, $imageBytes) === false) {
            return null;
        }

        try {
            $pyMetrics = self::analyzeWithPython($tmpFile);
            if ($pyMetrics !== null) {
                return $pyMetrics;
            }

            if ($mime !== 'image/webp' && DIRECTORY_SEPARATOR === '\\') {
                $psMetrics = self::analyzeWithPowerShell($tmpFile);
                if ($psMetrics !== null) {
                    return $psMetrics;
                }
            }
        } finally {
            @unlink($tmpFile);
        }

        return null;
    }

    private static function analyzeWithGd(string $imageBytes, string $mime): ?array
    {
        $src = @imagecreatefromstring($imageBytes);
        if (! $src) {
            return null;
        }

        $orientation = self::readJpegOrientation($imageBytes, $mime);
        if ($orientation > 1 && function_exists('imagerotate')) {
            $rotated = match ($orientation) {
                3 => @imagerotate($src, 180, 0),
                6 => @imagerotate($src, -90, 0),
                8 => @imagerotate($src, 90, 0),
                default => null,
            };
            if ($rotated) {
                imagedestroy($src);
                $src = $rotated;
            }
        }

        $w = 480;
        $h = 304;
        $dst = imagecreatetruecolor($w, $h);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, imagesx($src), imagesy($src));
        imagedestroy($src);

        $rgbGrid = [];
        for ($y = 0; $y < $h; $y++) {
            $row = [];
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($dst, $x, $y);
                $row[] = [($rgb >> 16) & 0xFF, ($rgb >> 8) & 0xFF, $rgb & 0xFF];
            }
            $rgbGrid[] = $row;
        }
        imagedestroy($dst);

        return self::computePixelMetrics($rgbGrid, $w, $h);
    }

    /**
     * Hitung metrik piksel seragam untuk analisis keaslian e-KTP (digunakan oleh GD fallback).
     *
     * @param array<int, array<int, array{0:int,1:int,2:int}>> $grid
     */
    public static function computePixelMetrics(array $grid, int $w, int $h): array
    {
        $coreLuma = [];
        $normBrCore = [];
        $normBrInner = [];
        $normGrCore = [];
        $whiteCount = 0;
        $colorfulCount = 0;
        $ktpBlueDataCount = 0;
        $dataCount = 0;
        $innerBlueCount = 0;
        $innerCount = 0;
        $photoColorCount = 0;
        $photoCount = 0;
        $textEdgeCount = 0;
        $darkInkCount = 0;
        $lapValues = [];

        $x0 = (int) floor($w * 0.10);
        $x1 = (int) ceil($w * 0.90);
        $y0 = (int) floor($h * 0.12);
        $y1 = (int) ceil($h * 0.88);

        $dataX0 = (int) floor($w * 0.10);
        $dataX1 = (int) ceil($w * 0.68);
        $dataY0 = (int) floor($h * 0.16);
        $dataY1 = (int) ceil($h * 0.86);

        $inX0 = (int) floor($w * 0.20);
        $inX1 = (int) ceil($w * 0.64);
        $inY0 = (int) floor($h * 0.24);
        $inY1 = (int) ceil($h * 0.78);

        $inFullX1 = (int) ceil($w * 0.86);

        $phX0 = (int) floor($w * 0.62);
        $phX1 = (int) ceil($w * 0.94);
        $phY0 = (int) floor($h * 0.18);
        $phY1 = (int) ceil($h * 0.84);

        $edgeStep = max(1, (int) round($w / 240));
        for ($y = $y0; $y < $y1; $y++) {
            for ($x = $x0; $x < $x1; $x++) {
                [$r, $g, $b] = $grid[$y][$x];
                $l = 0.299 * $r + 0.587 * $g + 0.114 * $b;
                $coreLuma[] = $l;
                if ($r > 235 && $g > 235 && $b > 235) {
                    $whiteCount++;
                }

                $denom = max(40.0, $l);
                $nbr = ($b - $r) / $denom;
                $ngr = ($g - $r) / $denom;
                $normBrCore[] = $nbr;
                $normGrCore[] = $ngr;

                $maxc = max($r, $g, $b);
                $minc = min($r, $g, $b);
                $chroma = $maxc - $minc;
                $sat = $maxc > 0 ? $chroma / $maxc : 0.0;
                $val = $maxc / 255.0;
                $hue = self::rgbToHue($r, $g, $b, $maxc, $chroma);

                if ($chroma >= 18.0 && $sat >= 0.11 && $val >= 0.16) {
                    $colorfulCount++;
                }

                // Toleran terhadap pencahayaan lampu hangat maupun KTP agak pudar (cyan-aqua-biru)
                $cyanPush = ($b - $r) + 0.5 * ($g - $r);
                $isKtpBlue = ($hue >= 148.0 && $hue <= 248.0 && $sat >= 0.075 && $chroma >= 12.0 && $val >= 0.25 && $cyanPush >= 10.0);

                if ($x >= $dataX0 && $x < $dataX1 && $y >= $dataY0 && $y < $dataY1) {
                    $dataCount++;
                    if ($isKtpBlue) {
                        $ktpBlueDataCount++;
                    }
                    if ($l < 98.0) {
                        $darkInkCount++;
                    }
                    if ($x + $edgeStep < $w && $y + $edgeStep < $h) {
                        [$rR, $gR, $bR] = $grid[$y][$x + $edgeStep];
                        [$rD, $gD, $bD] = $grid[$y + $edgeStep][$x];
                        $lR = 0.299 * $rR + 0.587 * $gR + 0.114 * $bR;
                        $lD = 0.299 * $rD + 0.587 * $gD + 0.114 * $bD;
                        if (abs($l - $lR) + abs($l - $lD) >= 26.0) {
                            $textEdgeCount++;
                        }
                    }
                    if ($x > 0 && $x + 1 < $w && $y > 0 && $y + 1 < $h) {
                        [$rL, $gL, $bL] = $grid[$y][$x - 1];
                        [$rR, $gR, $bR] = $grid[$y][$x + 1];
                        [$rU, $gU, $bU] = $grid[$y - 1][$x];
                        [$rD, $gD, $bD] = $grid[$y + 1][$x];
                        $lL = 0.299 * $rL + 0.587 * $gL + 0.114 * $bL;
                        $lR = 0.299 * $rR + 0.587 * $gR + 0.114 * $bR;
                        $lU = 0.299 * $rU + 0.587 * $gU + 0.114 * $bU;
                        $lD = 0.299 * $rD + 0.587 * $gD + 0.114 * $bD;
                        $lapValues[] = (4.0 * $l) - $lL - $lR - $lU - $lD;
                    }
                }

                if ($x >= $inX0 && $x < $inX1 && $y >= $inY0 && $y < $inY1) {
                    $innerCount++;
                    if ($isKtpBlue) {
                        $innerBlueCount++;
                    }
                }

                if ($x >= $inX0 && $x < $inFullX1 && $y >= $inY0 && $y < $inY1) {
                    $normBrInner[] = $nbr;
                }

                if ($x >= $phX0 && $x < $phX1 && $y >= $phY0 && $y < $phY1) {
                    $photoCount++;
                    $isPhotoTone = $chroma >= 16.0 && $sat >= 0.13 && $val >= 0.16 && (
                        $hue <= 42.0 || $hue >= 320.0 || ($hue >= 190.0 && $hue <= 255.0)
                    );
                    if ($isPhotoTone) {
                        $photoColorCount++;
                    }
                }
            }
        }

        $coreCount = count($coreLuma);
        if ($coreCount === 0) {
            return [];
        }

        $meanLuma = array_sum($coreLuma) / $coreCount;
        $var = 0.0;
        foreach ($coreLuma as $lv) {
            $d = $lv - $meanLuma;
            $var += $d * $d;
        }
        $coreLumaStd = sqrt($var / $coreCount);

        $normSpread = max(
            self::percentile($normBrCore, 0.90) - self::percentile($normBrCore, 0.10),
            self::percentile($normGrCore, 0.90) - self::percentile($normGrCore, 0.10)
        );
        $innerNormSpread = count($normBrInner) > 0
            ? (self::percentile($normBrInner, 0.90) - self::percentile($normBrInner, 0.10))
            : 0.0;

        $lapCount = count($lapValues);
        $lapVar = 0.0;
        if ($lapCount > 0) {
            $lapMean = array_sum($lapValues) / $lapCount;
            foreach ($lapValues as $lv) {
                $d = $lv - $lapMean;
                $lapVar += $d * $d;
            }
            $lapVar /= $lapCount;
        }

        return [
            'mean_luma' => $meanLuma,
            'near_white_ratio' => $whiteCount / $coreCount,
            'core_luma_std' => $coreLumaStd,
            'core_colorful_ratio' => $colorfulCount / $coreCount,
            'ktp_blue_data_ratio' => $dataCount > 0 ? $ktpBlueDataCount / $dataCount : 0.0,
            'inner_blue_data_ratio' => $innerCount > 0 ? $innerBlueCount / $innerCount : 0.0,
            'photo_zone_color_ratio' => $photoCount > 0 ? $photoColorCount / $photoCount : 0.0,
            'norm_color_spread' => $normSpread,
            'inner_norm_spread' => $innerNormSpread,
            'text_edge_ratio' => $dataCount > 0 ? $textEdgeCount / $dataCount : 0.0,
            'sharpness_lap_var' => $lapVar,
            'data_dark_ink_ratio' => $dataCount > 0 ? $darkInkCount / $dataCount : 0.0,
        ];
    }

    private static function analyzeWithPython(string $filePath): ?array
    {
        $script = app_path('Support/ktp_verify.py');
        if (! is_file($script)) {
            return null;
        }

        $pythonBins = [
            'C:\\Users\\ASUS\\AppData\\Local\\Python\\bin\\python.exe',
            'python',
            'py',
        ];

        $chosen = null;
        foreach ($pythonBins as $bin) {
            if (str_contains($bin, '\\')) {
                if (is_file($bin)) {
                    $chosen = $bin;
                    break;
                }
            } else {
                $chosen = $bin;
                break;
            }
        }

        if (! $chosen) {
            return null;
        }

        $raw = self::runProcess([$chosen, $script, $filePath]);
        if (! $raw) {
            return null;
        }

        $decoded = json_decode($raw, true);
        return (is_array($decoded) && isset($decoded['mean_luma'])) ? $decoded : null;
    }

    private static function analyzeWithPowerShell(string $filePath): ?array
    {
        $script = app_path('Support/ktp_verify.ps1');
        if (! is_file($script)) {
            return null;
        }

        $cmd = ['powershell', '-NoProfile', '-ExecutionPolicy', 'Bypass', '-File', $script, $filePath];
        $raw = self::runProcess($cmd);
        if (! $raw) {
            return null;
        }

        $decoded = json_decode($raw, true);
        return (is_array($decoded) && isset($decoded['mean_luma'])) ? $decoded : null;
    }

    private static function runProcess(array $cmd): ?string
    {
        $spec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $proc = @proc_open($cmd, $spec, $pipes);
        if (! is_resource($proc)) {
            return null;
        }
        fclose($pipes[0]);
        $stdout = stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $code = proc_close($proc);

        if ($code !== 0 || ! is_string($stdout)) {
            return null;
        }

        return trim($stdout);
    }

    private static function readJpegOrientation(string $imageBytes, string $mime): int
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return 1;
        }
        $stream = @fopen('php://memory', 'rb+');
        if (! $stream) {
            return 1;
        }
        fwrite($stream, $imageBytes);
        rewind($stream);
        $exif = @exif_read_data($stream);
        fclose($stream);

        return (int) ($exif['Orientation'] ?? 1);
    }

    private static function rgbToHue(float $r, float $g, float $b, float $maxc, float $chroma): float
    {
        if ($chroma <= 0.0001) {
            return 0.0;
        }
        if ($maxc === $r) {
            $h = 60.0 * fmod(($g - $b) / $chroma, 6.0);
        } elseif ($maxc === $g) {
            $h = 60.0 * (($b - $r) / $chroma + 2.0);
        } else {
            $h = 60.0 * (($r - $g) / $chroma + 4.0);
        }
        return $h < 0.0 ? $h + 360.0 : $h;
    }

    private static function percentile(array $values, float $q): float
    {
        $n = count($values);
        if ($n === 0) {
            return 0.0;
        }
        sort($values);
        $idx = min($n - 1, max(0, (int) floor($q * ($n - 1))));
        return (float) $values[$idx];
    }

    private static function fail(string $code, string $reason, array $metrics = []): array
    {
        return [
            'valid' => false,
            'code' => $code,
            'reason' => $reason,
            'metrics' => $metrics,
        ];
    }
}

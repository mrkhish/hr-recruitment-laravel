<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;

class ExamCardPdf
{
    /** مکان آزمون برای استان متقاضی؛ در نبود آن، مکان پیش‌فرض */
    public static function locationFor(JobApplication $app): string
    {
        $rows = json_decode((string) Setting::get('exam_locations', '[]'), true) ?: [];

        // کارشناسان تخصصی ستادی: همیشه استان تهران
        $province = $app->province;
        $app->loadMissing('position');
        if (str_contains((string) ($app->position->title ?? ''), 'ستادی')) {
            $province = 'تهران';
        }

        foreach ($rows as $row) {
            if (($row['province'] ?? null) === $province && !empty($row['location'])) {
                return (string) $row['location'];
            }
        }

        return (string) Setting::get('exam_default_location', '');
    }

    /** برش مرکزی عکس به نسبت ۳ به ۴ و تبدیل به JPEG (نیازمند افزونه GD) */
    public static function cropPhoto(string $binary): string
    {
        $src = @imagecreatefromstring($binary);
        if (!$src) {
            throw new \RuntimeException('فایل تصویر معتبر نیست.');
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $targetRatio = 3 / 4;

        if ($w / $h > $targetRatio) {
            $cw = (int) round($h * $targetRatio);
            $ch = $h;
        } else {
            $cw = $w;
            $ch = (int) round($w / $targetRatio);
        }
        $cx = (int) (($w - $cw) / 2);
        $cy = (int) (($h - $ch) / 2);

        $dst = imagecreatetruecolor(600, 800);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, $cx, $cy, 600, 800, $cw, $ch);

        ob_start();
        imagejpeg($dst, null, 88);
        return (string) ob_get_clean();
    }

    /** حذف پس‌زمینه‌ی سفید لوگو (اگر لوگو از قبل شفاف باشد، همان را برمی‌گرداند) */
    private static function transparentLogo(string $binary): string
    {
        $src = @imagecreatefromstring($binary);
        if (!$src) {
            return $binary;
        }

        $w = imagesx($src);
        $h = imagesy($src);

        // اگر گوشه‌ی تصویر از قبل شفاف است، نیازی به پردازش نیست
        if (((imagecolorat($src, 0, 0) >> 24) & 127) > 0) {
            return $binary;
        }

        $out = imagecreatetruecolor($w, $h);
        imagealphablending($out, false);
        imagesavealpha($out, true);

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($src, $x, $y);
                $r = ($c >> 16) & 255;
                $g = ($c >> 8) & 255;
                $b = $c & 255;
                $a = max(0, min(255, (255 - min($r, $g, $b) - 18) * 1.9));

                if ($a < 2) {
                    $px = imagecolorallocatealpha($out, 0, 0, 0, 127);
                } else {
                    $f = $a / 255;
                    $px = imagecolorallocatealpha(
                        $out,
                        (int) max(0, min(255, ($r - 255 * (1 - $f)) / $f)),
                        (int) max(0, min(255, ($g - 255 * (1 - $f)) / $f)),
                        (int) max(0, min(255, ($b - 255 * (1 - $f)) / $f)),
                        127 - (int) round($a / 255 * 127)
                    );
                }
                imagesetpixel($out, $x, $y, $px);
            }
        }

        ob_start();
        imagepng($out);
        return (string) ob_get_clean();
    }

    private static function dataUri(string $binary, string $mime): string
    {
        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    /**
     * کارت همیشه در یک صفحه چاپ می‌شود: اگر نشانی طولانی باشد، اندازه‌ی فونت
     * مرحله‌به‌مرحله کوچک می‌شود و در نهایت در صورت لزوم متن کوتاه می‌شود.
     */
    public static function make(JobApplication $app): string
    {
        $pdf = '';

        foreach ([[14, null], [12, null], [11, null], [10, 220], [9, 160], [8, 110]] as [$pt, $max]) {
            [$pdf, $pages] = self::render($app, $pt, $max);

            if ($pages <= 1) {
                return $pdf;
            }
        }

        return $pdf;
    }

    /** @return array{0:string,1:int} [محتوای PDF, تعداد صفحات] */
    private static function render(JobApplication $app, int $fieldPt, ?int $maxChars): array
    {
        $e = fn ($v) => e((string) $v);

        $time = (string) Setting::get('exam_time', '');
        $date = (string) Setting::get('exam_date', '');
        $location = trim(preg_replace('/\s+/u', ' ', self::locationFor($app)));
        if ($maxChars && mb_strlen($location) > $maxChars) {
            $location = rtrim(mb_substr($location, 0, $maxChars)) . '…';
        }

        $fa = fn ($v) => strtr((string) $v, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);

        $dateTime = trim(($date !== '' ? $date : '') . ($date !== '' && $time !== '' ? ' — ساعت ' : '') . $time);
        $fields = [
            ['نام', $app->first_name],
            ['نام خانوادگی', $app->last_name],
            ['کد ملی', $fa($app->national_code)],
            ['تاریخ و ساعت آزمون', $dateTime !== '' ? $fa($dateTime) : '—'],
            ['محل آزمون', $location !== '' ? $location : '—'],
        ];

        $tr = '';
        foreach ($fields as [$label, $value]) {
            $tr .= '<tr><td class="f"><b>' . $e($label) . ':</b> ' . $e($value) . '</td></tr>';
        }

        // لوگو و عکس
        $logoFile = resource_path('images/logo.png');
        $logo = is_file($logoFile)
            ? '<img src="' . self::dataUri(self::transparentLogo(file_get_contents($logoFile)), 'image/png') . '" style="width:36mm;">'
            : '';

        $photo = '<div class="photo-empty"></div>';
        if ($app->photo_path && Storage::disk('local')->exists($app->photo_path)) {
            $photo = '<img class="photo" src="' . self::dataUri(Storage::disk('local')->get($app->photo_path), 'image/jpeg') . '">';
        }

        // فونت‌ها: اگر فایل B Nazanin / B Titr در storage/fonts باشد استفاده می‌شود
        $fontDir = storage_path('fonts');
        $nazanin = is_file($fontDir . '/BNazanin.ttf');
        $titr = is_file($fontDir . '/BTitr.ttf');
        $bodyFont = $nazanin ? 'bnazanin' : 'xbriyaz';
        $titleFont = $titr ? 'btitr' : ($nazanin ? 'bnazanin' : 'xbriyaz');

        $html = '
        <style>
            body { font-family: ' . $bodyFont . '; direction: rtl; font-size: 14pt; color: #1e293b; }
            h1 { font-family: ' . $titleFont . '; font-size: 22pt; color: #1e3a5f; margin: 0; text-align: right; }
            .sub { color: #475569; font-size: 12pt; text-align: right; }
            table.fields { border-collapse: separate; border-spacing: 0 6px; width: 100%; }
            table.fields td { background: #ffffff; border: 1px solid #94a3b8; padding: 5px 10px; border-radius: 3mm; font-size: ' . $fieldPt . 'pt; }
            td.l { width: 36%; font-weight: bold; color: #1e3a5f; }
            td.v { text-align: right; }
            .photo { width: 35mm; height: 47mm; border: 1.5px solid #94a3b8; }
            .photo-empty { width: 35mm; height: 47mm; border: 1.5px solid #94a3b8; background: #ffffff; }
            .note { font-size: 10.5pt; white-space: nowrap; color: #475569; text-align: center; vertical-align: bottom; }
        </style>
        <div style="position:absolute; top:5mm; right:7mm; width:38mm;">' . $logo . '</div>
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="width:44mm; vertical-align:middle;"></td>
                <td style="vertical-align:middle;"><h1>کارت ورود به جلسه آزمون</h1></td>
            </tr>
        </table>
        <table style="width:100%; border-collapse:collapse; margin-top:2mm;">
            <tr>
                <td style="width:37.8mm; vertical-align:top; text-align:right; padding-top:14mm;">' . $photo . '<div style="width:35mm; text-align:center; font-size:9pt; color:#94a3b8; margin-top:2mm;"><span dir="ltr">' . $e($app->tracking_code) . '</span></div></td>
                <td style="vertical-align:top; padding-top:14mm; padding-left:5.8mm;"><table class="fields">' . $tr . '</table></td>
            </tr>
        </table>
        <table style="width:100%; border-collapse:collapse; margin-top:5mm;"><tr>
            <td style="width:32mm;"></td>
            <td class="note">همراه داشتن این کارت و کارت ملی در جلسه آزمون الزامی است.<br>درب سالن برگزاری آزمون راس ساعت ۸:۳۰ بسته خواهد شد.</td>
            <td style="width:32mm;"></td>
        </tr></table>';

        $dir = storage_path('app/mpdf');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $config = [
            'mode' => 'utf-8',
            'format' => [210, 118],
            'tempDir' => $dir,
            'default_font' => $bodyFont,
            'margin_left' => 14, 'margin_right' => 14, 'margin_top' => 12, 'margin_bottom' => 3,
        ];

        if ($nazanin || $titr) {
            $fontData = (new FontVariables())->getDefaults()['fontdata'];
            $regular = $nazanin ? 'BNazanin.ttf' : null;
            $bold = is_file($fontDir . '/BNazaninBold.ttf') ? 'BNazaninBold.ttf' : $regular;

            if ($nazanin) {
                $fontData['bnazanin'] = ['R' => $regular, 'B' => $bold, 'useOTL' => 0xFF, 'useKashida' => 75];
            }
            if ($titr) {
                $fontData['btitr'] = ['R' => 'BTitr.ttf', 'B' => 'BTitr.ttf', 'useOTL' => 0xFF, 'useKashida' => 75];
            }

            $config['fontDir'] = array_merge((new ConfigVariables())->getDefaults()['fontDir'], [$fontDir]);
            $config['fontdata'] = $fontData;
        } else {
            $config['autoScriptToLang'] = true;
            $config['autoLangToFont'] = true;
        }

        $mpdf = new Mpdf($config);
        $bgFile = resource_path('images/card-bg.png');
        if (is_file($bgFile)) {
            $mpdf->SetDefaultBodyCSS('background', "url('" . $bgFile . "')");
            $mpdf->SetDefaultBodyCSS('background-image-resize', 6);
        }
        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);

        return [$mpdf->Output('', 'S'), (int) $mpdf->page];
    }
}

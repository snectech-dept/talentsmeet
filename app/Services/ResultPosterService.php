<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Setting;
use App\Models\Student;
use GdImage;
use Illuminate\Support\Collection;

class ResultPosterService
{
    public const WIDTH = 1080;
    public const HEIGHT = 1350;

    protected string $fontBold;
    protected string $fontSemiBold;
    protected string $fontRegular;
    protected string $fontMalayalam;

    public function __construct()
    {
        $this->fontBold = public_path('fonts/Poppins-Bold.ttf');
        $this->fontSemiBold = public_path('fonts/Poppins-SemiBold.ttf');
        $this->fontRegular = public_path('fonts/Poppins-Regular.ttf');
        $this->fontMalayalam = public_path('fonts/AnekMalayalam-Regular.ttf');
    }

    public function getTemplatePath(): string
    {
        return public_path('assets/images/posters/result-poster-template.png');
    }

    /**
     * Ensure the sample template image exists on disk.
     */
    public function ensureTemplateExists(): string
    {
        $path = $this->getTemplatePath();
        if (!file_exists($path)) {
            $this->generateSampleTemplate($path);
        }

        return $path;
    }

    /**
     * Generate a clean 1080x1350 sample poster template PNG using brand assets.
     */
    public function generateSampleTemplate(?string $outputPath = null, ?string $siteName = null): string
    {
        $outputPath = $outputPath ?? $this->getTemplatePath();
        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $img = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagealphablending($img, true);
        imagesavealpha($img, true);

        // Background: soft slate-white
        $bg = $this->color($img, 241, 245, 249);
        imagefilledrectangle($img, 0, 0, self::WIDTH, self::HEIGHT, $bg);

        // Decorative corner geometric accents
        $tealSoft = $this->color($img, 204, 251, 241);
        $goldSoft = $this->color($img, 254, 243, 199);
        $this->drawFilledCircle($img, 1020, 420, 180, $tealSoft);
        $this->drawFilledCircle($img, 60, 1180, 170, $goldSoft);

        // Top White Header Bar
        $white = $this->color($img, 255, 255, 255);
        imagefilledrectangle($img, 0, 0, self::WIDTH, 166, $white);

        // 4-color brand stripe under header
        $stripeColors = [
            $this->color($img, 225, 74, 78),   // Coral Red
            $this->color($img, 29, 176, 168),  // Teal
            $this->color($img, 150, 194, 39),  // Lime Green
            $this->color($img, 247, 189, 53),  // Amber Gold
        ];
        $segW = self::WIDTH / 4;
        foreach ($stripeColors as $idx => $c) {
            imagefilledrectangle($img, (int) ($idx * $segW), 166, (int) (($idx + 1) * $segW), 174, $c);
        }

        // Brand Logo on Top Left
        $logoPath = public_path('assets/images/1-01.png');
        if (file_exists($logoPath)) {
            $logo = @imagecreatefrompng($logoPath);
            if ($logo) {
                $lw = imagesx($logo);
                $lh = imagesy($logo);
                $targetH = 108;
                $targetW = (int) round(($lw / $lh) * $targetH);
                imagecopyresampled($img, $logo, 55, 28, 0, 0, $targetW, $targetH, $lw, $lh);
                imagedestroy($logo);
            }
        }

        // Official Results Pill on Top Right
        $pillBg = $this->color($img, 15, 118, 110);
        $this->drawFilledRoundedRect($img, 705, 42, 1025, 92, 24, $pillBg);
        $this->drawCenteredText($img, 'OFFICIAL RESULTS', $this->fontBold, 17, 865, 75, $white);

        $subColor = $this->color($img, 71, 85, 105);
        $siteLabel = strtoupper($siteName ?? "SNEC TALENTSMEET '26");
        $this->drawCenteredText($img, $siteLabel, $this->fontSemiBold, 13, 865, 122, $subColor);

        // Event Title Banner Frame
        $bannerBg = $this->color($img, 15, 118, 110);
        $this->drawFilledRoundedRect($img, 55, 192, 1025, 330, 22, $bannerBg);

        // Winner Cards (1st top wide card, 2nd & 3rd bottom side-by-side cards)
        $cardBorder = $this->color($img, 203, 213, 225);
        $gold = $this->color($img, 245, 158, 11);
        $silver = $this->color($img, 100, 116, 139);
        $bronze = $this->color($img, 180, 83, 9);

        // 1st Place Card
        $this->drawFilledRoundedRect($img, 63, 353, 1017, 727, 26, $gold);
        $this->drawFilledRoundedRect($img, 67, 357, 1013, 723, 23, $white);

        // 2nd Place Card
        $this->drawFilledRoundedRect($img, 63, 750, 525, 1235, 24, $silver);
        $this->drawFilledRoundedRect($img, 66, 753, 522, 1232, 22, $white);

        // 3rd Place Card
        $this->drawFilledRoundedRect($img, 555, 750, 1017, 1235, 24, $bronze);
        $this->drawFilledRoundedRect($img, 558, 753, 1014, 1232, 22, $white);

        // Footer Bar
        $footerBg = $this->color($img, 15, 23, 42);
        imagefilledrectangle($img, 0, 1265, self::WIDTH, self::HEIGHT, $footerBg);
        $mint = $this->color($img, 153, 246, 228);
        $this->drawCenteredText($img, '#snectalentsmeetedition3  •  CONGRATULATIONS TO ALL WINNERS', $this->fontSemiBold, 14, self::WIDTH / 2, 1314, $mint);

        imagepng($img, $outputPath, 6);
        imagedestroy($img);

        return $outputPath;
    }

    /**
     * Render a full PNG poster for the given event with 1st, 2nd, and 3rd winners.
     */
    public function renderPosterBytes(Event $event): string
    {
        $event->loadMissing(['result', 'categories', 'pointsCategory']);

        $templatePath = $this->ensureTemplateExists();
        $img = @imagecreatefrompng($templatePath);
        if (!$img) {
            $this->generateSampleTemplate($templatePath);
            $img = imagecreatefrompng($templatePath);
        }

        imagealphablending($img, true);
        imagesavealpha($img, true);

        // 1. Event Title & Metadata in Banner (x: 55..1025, y: 192..330)
        $white = $this->color($img, 255, 255, 255);
        $goldLight = $this->color($img, 253, 230, 138);

        $eventTitle = mb_strtoupper(trim($event->name));
        $titleFont = $this->selectFont($eventTitle, $this->fontBold);
        $titleLines = $this->wrapText($eventTitle, $titleFont, 28, 900, 2);

        $titleStartY = count($titleLines) > 1 ? 236 : 254;
        foreach ($titleLines as $idx => $line) {
            $this->drawCenteredText($img, $line, $titleFont, 28, 540, $titleStartY + ($idx * 38), $white);
        }

        $metaParts = [];
        if ($event->categories->isNotEmpty()) {
            $metaParts[] = strtoupper($event->categories->pluck('name')->join(', '));
        }
        if ($event->pointsCategory?->point_category) {
            $metaParts[] = strtoupper($event->pointsCategory->point_category);
        }
        if ($event->event_mode) {
            $metaParts[] = strtoupper($event->event_mode);
        }
        $metaText = implode('  •  ', $metaParts) ?: 'COMPETITION RESULT';
        $metaFont = $this->selectFont($metaText, $this->fontSemiBold);
        $this->drawCenteredText($img, $metaText, $metaFont, 14, 540, 308, $goldLight);

        // 2. Load Winner Students
        $result = $event->result;
        $firstIds = $result?->first ?? [];
        $secondIds = $result?->second ?? [];
        $thirdIds = $result?->third ?? [];

        $allIds = array_values(array_unique(array_merge($firstIds, $secondIds, $thirdIds)));
        $students = !empty($allIds)
            ? Student::with('institution')->whereIn('id', $allIds)->get()->keyBy('id')
            : collect();

        $firstWinners = collect($firstIds)->map(fn($id) => $students->get($id))->filter()->values();
        $secondWinners = collect($secondIds)->map(fn($id) => $students->get($id))->filter()->values();
        $thirdWinners = collect($thirdIds)->map(fn($id) => $students->get($id))->filter()->values();

        // 3. Draw 1st, 2nd, 3rd Cards
        $this->drawFirstPlaceCard($img, $firstWinners);
        $this->drawSecondaryCard($img, $secondWinners, 66, 753, 522, 1232, '2ND PLACE', [100, 116, 139]);
        $this->drawSecondaryCard($img, $thirdWinners, 558, 753, 1014, 1232, '3RD PLACE', [180, 83, 9]);

        ob_start();
        imagepng($img, null, 6);
        $bytes = ob_get_clean();
        imagedestroy($img);

        return $bytes ?: '';
    }

    protected function drawFirstPlaceCard(GdImage $img, Collection $winners): void
    {
        $gold = $this->color($img, 245, 158, 11);
        $goldDark = $this->color($img, 180, 83, 9);
        $dark = $this->color($img, 15, 23, 42);
        $muted = $this->color($img, 71, 85, 105);
        $white = $this->color($img, 255, 255, 255);

        if ($winners->isEmpty()) {
            $this->drawFilledRoundedRect($img, 430, 415, 650, 463, 22, $gold);
            $this->drawCenteredText($img, '1ST PLACE', $this->fontBold, 17, 540, 447, $white);
            $this->drawCenteredText($img, 'Not Awarded', $this->fontSemiBold, 22, 540, 560, $muted);
            return;
        }

        if ($winners->count() === 1) {
            /** @var Student $student */
            $student = $winners->first();

            // Left Circular Photo (cx=220, cy=540, diameter=228)
            $this->drawCircularStudentPhoto($img, $student, 220, 540, 228, $gold, 8);

            // Right Side Details (x=370..985)
            $this->drawFilledRoundedRect($img, 370, 405, 575, 453, 22, $gold);
            $this->drawCenteredText($img, '1ST PLACE', $this->fontBold, 17, 472, 437, $white);

            if ($student->chest_no) {
                $this->drawLeftText($img, 'CHEST NO: ' . strtoupper($student->chest_no), $this->fontSemiBold, 14, 595, 437, $goldDark);
            }

            $name = strtoupper($student->name);
            $nameFont = $this->selectFont($name, $this->fontBold);
            $nameLines = $this->wrapText($name, $nameFont, 27, 600, 2);
            $y = 505;
            foreach ($nameLines as $line) {
                $this->drawLeftText($img, $line, $nameFont, 27, 370, $y, $dark);
                $y += 40;
            }

            $college = strtoupper($student->institution?->name ?? 'N/A');
            $collegeFont = $this->selectFont($college, $this->fontSemiBold);
            $collegeLines = $this->wrapText($college, $collegeFont, 16, 600, 3);
            $y += 12;
            foreach ($collegeLines as $line) {
                $this->drawLeftText($img, $line, $collegeFont, 16, 370, $y, $muted);
                $y += 26;
            }
            return;
        }

        // Multiple tied 1st place winners: side-by-side columns
        $this->drawFilledRoundedRect($img, 430, 375, 650, 419, 20, $gold);
        $this->drawCenteredText($img, '1ST PLACE', $this->fontBold, 16, 540, 405, $white);

        $cardLeft = 80;
        $cardWidth = 920;
        $count = min($winners->count(), 4);
        $colW = $cardWidth / $count;

        foreach ($winners->take(4) as $idx => $student) {
            $cx = (int) round($cardLeft + ($idx + 0.5) * $colW);
            $photoSize = $count >= 3 ? 130 : 160;
            $this->drawCircularStudentPhoto($img, $student, $cx, 505, $photoSize, $gold, 6);

            $nameFont = $this->selectFont($student->name, $this->fontBold);
            $nameLines = $this->wrapText(strtoupper($student->name), $nameFont, $count >= 3 ? 14 : 17, (int) ($colW - 24), 2);
            $y = $count >= 3 ? 602 : 614;
            foreach ($nameLines as $line) {
                $this->drawCenteredText($img, $line, $nameFont, $count >= 3 ? 14 : 17, $cx, $y, $dark);
                $y += 24;
            }

            $college = strtoupper($student->institution?->name ?? 'N/A');
            $colFont = $this->selectFont($college, $this->fontRegular);
            $colLines = $this->wrapText($college, $colFont, 12, (int) ($colW - 24), 2);
            $y += 4;
            foreach ($colLines as $line) {
                $this->drawCenteredText($img, $line, $colFont, 12, $cx, $y, $muted);
                $y += 18;
            }
        }
    }

    protected function drawSecondaryCard(
        GdImage $img,
        Collection $winners,
        int $x1,
        int $y1,
        int $x2,
        int $y2,
        string $positionLabel,
        array $accentRgb
    ): void {
        $accent = $this->color($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $dark = $this->color($img, 15, 23, 42);
        $muted = $this->color($img, 71, 85, 105);
        $white = $this->color($img, 255, 255, 255);

        $cx = (int) round(($x1 + $x2) / 2);
        $cardW = $x2 - $x1;

        // Position Pill at top of card
        $this->drawFilledRoundedRect($img, $cx - 95, $y1 + 26, $cx + 95, $y1 + 70, 20, $accent);
        $this->drawCenteredText($img, $positionLabel, $this->fontBold, 15, $cx, $y1 + 56, $white);

        if ($winners->isEmpty()) {
            $this->drawCenteredText($img, 'Not Awarded', $this->fontSemiBold, 18, $cx, (int) round(($y1 + $y2) / 2) + 20, $muted);
            return;
        }

        if ($winners->count() === 1) {
            /** @var Student $student */
            $student = $winners->first();

            // Circular Photo centered
            $this->drawCircularStudentPhoto($img, $student, $cx, $y1 + 185, 178, $accent, 6);

            // Student Name
            $name = strtoupper($student->name);
            $nameFont = $this->selectFont($name, $this->fontBold);
            $nameLines = $this->wrapText($name, $nameFont, 20, $cardW - 56, 2);
            $y = $y1 + 312;
            foreach ($nameLines as $line) {
                $this->drawCenteredText($img, $line, $nameFont, 20, $cx, $y, $dark);
                $y += 30;
            }

            // College / Institution
            $college = strtoupper($student->institution?->name ?? 'N/A');
            $collegeFont = $this->selectFont($college, $this->fontSemiBold);
            $collegeLines = $this->wrapText($college, $collegeFont, 13, $cardW - 56, 3);
            $y += 8;
            foreach ($collegeLines as $line) {
                $this->drawCenteredText($img, $line, $collegeFont, 13, $cx, $y, $muted);
                $y += 22;
            }
            return;
        }

        // Multiple tied winners for 2nd or 3rd: vertical compact rows
        $startY = $y1 + 98;
        $maxDisplay = min($winners->count(), 3);
        $rowH = (int) floor((($y2 - $startY) - 16) / $maxDisplay);

        foreach ($winners->take(3) as $idx => $student) {
            $rowCy = (int) round($startY + ($idx + 0.5) * $rowH);
            $photoX = $x1 + 74;
            $this->drawCircularStudentPhoto($img, $student, $photoX, $rowCy, 84, $accent, 4);

            $textX = $photoX + 58;
            $maxTextW = $x2 - $textX - 24;
            $nameFont = $this->selectFont($student->name, $this->fontBold);
            $nameLines = $this->wrapText(strtoupper($student->name), $nameFont, 14, $maxTextW, 1);
            $this->drawLeftText($img, $nameLines[0] ?? '', $nameFont, 14, $textX, $rowCy - 6, $dark);

            $college = strtoupper($student->institution?->name ?? 'N/A');
            $colFont = $this->selectFont($college, $this->fontRegular);
            $colLines = $this->wrapText($college, $colFont, 11, $maxTextW, 2);
            $cy = $rowCy + 16;
            foreach ($colLines as $line) {
                $this->drawLeftText($img, $line, $colFont, 11, $textX, $cy, $muted);
                $cy += 16;
            }
        }
    }

    protected function drawCircularStudentPhoto(
        GdImage $canvas,
        Student $student,
        int $cx,
        int $cy,
        int $diameter,
        int $ringColor,
        int $ringWidth = 6
    ): void {
        // Outer colored ring
        $outerR = (int) round($diameter / 2) + $ringWidth;
        $this->drawFilledCircle($canvas, $cx, $cy, $outerR, $ringColor);

        $src = null;
        if (!empty($student->profile_photo)) {
            $fullPath = storage_path('app/public/' . $student->profile_photo);
            if (file_exists($fullPath)) {
                $raw = @file_get_contents($fullPath);
                if ($raw) {
                    $src = @imagecreatefromstring($raw);
                }
            }
        }

        $innerR = (int) round($diameter / 2);

        if (!$src) {
            // Crisp initials placeholder inside circle
            $slate = $this->color($canvas, 30, 41, 59);
            $this->drawFilledCircle($canvas, $cx, $cy, $innerR, $slate);

            $words = preg_split('/\s+/', trim($student->name ?? 'ST')) ?: ['ST'];
            $initials = strtoupper(mb_substr($words[0], 0, 1) . (isset($words[1]) ? mb_substr($words[1], 0, 1) : ''));
            $white = $this->color($canvas, 255, 255, 255);
            $fontSize = max(18, (int) round($diameter * 0.28));
            $this->drawCenteredText($canvas, $initials, $this->fontBold, $fontSize, $cx, $cy + (int) round($fontSize * 0.35), $white);
            return;
        }

        $sw = imagesx($src);
        $sh = imagesy($src);
        $cropSize = min($sw, $sh);
        $srcX = (int) floor(($sw - $cropSize) / 2);
        $srcY = (int) floor(($sh - $cropSize) / 2);

        $square = imagecreatetruecolor($diameter, $diameter);
        imagealphablending($square, true);
        imagesavealpha($square, true);
        imagecopyresampled($square, $src, 0, 0, $srcX, $srcY, $diameter, $diameter, $cropSize, $cropSize);
        imagedestroy($src);

        // Apply circular mask pixel-by-pixel onto canvas
        $rSq = $innerR * $innerR;
        $startX = $cx - $innerR;
        $startY = $cy - $innerR;

        for ($y = 0; $y < $diameter; $y++) {
            $dy = $y - $innerR + 0.5;
            for ($x = 0; $x < $diameter; $x++) {
                $dx = $x - $innerR + 0.5;
                if (($dx * $dx + $dy * $dy) <= $rSq) {
                    $rgb = imagecolorat($square, $x, $y);
                    imagesetpixel($canvas, $startX + $x, $startY + $y, $rgb);
                }
            }
        }

        imagedestroy($square);
    }

    protected function selectFont(string $text, string $preferredFont): string
    {
        if (preg_match('/[\x{0D00}-\x{0D7F}]/u', $text) && file_exists($this->fontMalayalam)) {
            return $this->fontMalayalam;
        }

        return file_exists($preferredFont) ? $preferredFont : $this->fontBold;
    }

    protected function wrapText(string $text, string $font, float $size, int $maxWidth, int $maxLines = 3): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [''];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : ($current . ' ' . $word);
            $bbox = imagettfbbox($size, 0, $font, $candidate);
            $w = $bbox ? abs($bbox[2] - $bbox[0]) : 0;

            if ($w <= $maxWidth || $current === '') {
                $current = $candidate;
            } else {
                $lines[] = $current;
                $current = $word;
                if (count($lines) >= $maxLines) {
                    break;
                }
            }
        }

        if ($current !== '' && count($lines) < $maxLines) {
            $lines[] = $current;
        }

        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
        }

        return $lines;
    }

    protected function drawCenteredText(GdImage $img, string $text, string $font, float $size, float $cx, float $baselineY, int $color): void
    {
        $bbox = imagettfbbox($size, 0, $font, $text);
        $w = $bbox ? ($bbox[2] - $bbox[0]) : 0;
        $x = (int) round($cx - ($w / 2) - ($bbox[0] ?? 0));
        imagettftext($img, $size, 0, $x, (int) round($baselineY), $color, $font, $text);
    }

    protected function drawLeftText(GdImage $img, string $text, string $font, float $size, float $x, float $baselineY, int $color): void
    {
        imagettftext($img, $size, 0, (int) round($x), (int) round($baselineY), $color, $font, $text);
    }

    protected function drawFilledCircle(GdImage $img, int $cx, int $cy, int $radius, int $color): void
    {
        imagefilledellipse($img, $cx, $cy, $radius * 2, $radius * 2, $color);
    }

    protected function drawFilledRoundedRect(GdImage $img, int $x1, int $y1, int $x2, int $y2, int $r, int $color): void
    {
        imagefilledrectangle($img, $x1 + $r, $y1, $x2 - $r, $y2, $color);
        imagefilledrectangle($img, $x1, $y1 + $r, $x2, $y2 - $r, $color);
        imagefilledellipse($img, $x1 + $r, $y1 + $r, $r * 2, $r * 2, $color);
        imagefilledellipse($img, $x2 - $r, $y1 + $r, $r * 2, $r * 2, $color);
        imagefilledellipse($img, $x1 + $r, $y2 - $r, $r * 2, $r * 2, $color);
        imagefilledellipse($img, $x2 - $r, $y2 - $r, $r * 2, $r * 2, $color);
    }

    protected function color(GdImage $img, int $r, int $g, int $b): int
    {
        return imagecolorallocate($img, $r, $g, $b);
    }
}

<?php

namespace App\Services\Koperasi;

class CaptchaService
{
    protected const CHARACTERS = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    public static function generate(int $length = 5): string
    {
        $charactersLength = strlen(self::CHARACTERS);
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= self::CHARACTERS[random_int(0, $charactersLength - 1)];
        }

        session(['captcha_code' => $code]);

        return $code;
    }

    public static function validate(?string $input): bool
    {
        $expected = session('captcha_code');

        session()->forget('captcha_code');

        if (empty($expected) || empty($input)) {
            return false;
        }

        return hash_equals(strtoupper(trim($expected)), strtoupper(trim($input)));
    }

    public static function renderSvg(?string $code = null): string
    {
        if (empty($code)) {
            $code = self::generate();
        }

        $width = 180;
        $height = 46;

        if (function_exists('imagecreatetruecolor')) {
            $png = self::renderRasterPng($code, $width, $height);
            if ($png !== null) {
                $b64 = base64_encode($png);
                return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}" style="border-radius: 8px; user-select: none;">
    <image href="data:image/png;base64,{$b64}" width="{$width}" height="{$height}" />
</svg>
SVG;
            }
        }

        // Fallback tanpa <text> jika ekstensi GD tidak tersedia
        $length = strlen($code);
        $colors = ['#1D4ED8', '#2563EB', '#0D9488', '#0284C7', '#4F46E5', '#7C3AED', '#0369A1'];
        $lines = '';
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(5, 30);
            $y1 = random_int(5, $height - 5);
            $x2 = random_int($width - 30, $width - 5);
            $y2 = random_int(5, $height - 5);
            $stroke = $colors[array_rand($colors)];
            $lines .= "<line x1='{$x1}' y1='{$y1}' x2='{$x2}' y2='{$y2}' stroke='{$stroke}' stroke-width='1.5' stroke-opacity='0.35' />";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}" style="background-color: #F8FAFC; border-radius: 8px;">
    <rect width="{$width}" height="{$height}" fill="#E2E8F0" rx="8" />
    {$lines}
</svg>
SVG;
    }

    private static function renderRasterPng(string $code, int $width, int $height): ?string
    {
        $img = @imagecreatetruecolor($width, $height);
        if (!$img) {
            return null;
        }

        $bg = imagecolorallocate($img, 241, 245, 249);
        imagefill($img, 0, 0, $bg);

        for ($i = 0; $i < 6; $i++) {
            $lineColor = imagecolorallocate($img, random_int(120, 190), random_int(130, 200), random_int(160, 220));
            imageline($img, random_int(0, 40), random_int(0, $height), random_int($width - 40, $width), random_int(0, $height), $lineColor);
        }

        for ($i = 0; $i < 60; $i++) {
            $dotColor = imagecolorallocate($img, random_int(140, 200), random_int(140, 200), random_int(140, 200));
            imagesetpixel($img, random_int(0, $width - 1), random_int(0, $height - 1), $dotColor);
        }

        $length = strlen($code);
        $step = (int) floor(($width - 28) / max(1, $length));
        for ($i = 0; $i < $length; $i++) {
            $textColor = imagecolorallocate($img, random_int(15, 70), random_int(40, 110), random_int(120, 210));
            $x = 14 + ($i * $step) + random_int(-2, 3);
            $y = random_int(10, 20);
            imagestring($img, 5, $x, $y, $code[$i], $textColor);
        }

        ob_start();
        imagepng($img);
        $pngData = ob_get_clean();
        imagedestroy($img);

        return is_string($pngData) ? $pngData : null;
    }
}

<?php

namespace App\Services;

class BarcodeService
{
    /**
     * Generate an SVG Code 128 barcode representation.
     */
    public function generateCode128Svg(string $code, int $height = 50, int $scale = 2): string
    {
        $code = trim($code);
        if (empty($code)) {
            $code = '00000000';
        }

        // Code 128 B Character Set Patterns (weights 1-4 for bar/space widths)
        $patterns = [
            '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
            '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
            '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
            '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
            '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
            '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
            '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
            '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
            '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
            '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
            '114131', '311141', '411131', '211412', '211214', '211232', '2331112'
        ];

        // Start B is code 104
        $sequence = [104];
        $checksum = 104;

        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $charVal = ord($code[$i]) - 32;
            if ($charVal < 0 || $charVal > 95) {
                $charVal = 0;
            }
            $sequence[] = $charVal;
            $checksum += $charVal * ($i + 1);
        }

        $checkChar = $checksum % 103;
        $sequence[] = $checkChar;
        $sequence[] = 106; // Stop character

        // Convert pattern numbers into bar widths
        $svgBars = '';
        $x = 10;
        foreach ($sequence as $charIndex) {
            $pattern = $patterns[$charIndex] ?? $patterns[0];
            $isBar = true;
            $pLen = strlen($pattern);
            for ($p = 0; $p < $pLen; $p++) {
                $width = (int)$pattern[$p] * $scale;
                if ($isBar) {
                    $svgBars .= "<rect x=\"{$x}\" y=\"5\" width=\"{$width}\" height=\"{$height}\" fill=\"#1B2B45\" />";
                }
                $x += $width;
                $isBar = !$isBar;
            }
        }

        $totalWidth = $x + 10;
        $svgHeight = $height + 25;

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$totalWidth} {$svgHeight}\" width=\"100%\" height=\"{$svgHeight}\">"
             . "<rect width=\"100%\" height=\"100%\" fill=\"#FFFFFF\" />"
             . $svgBars
             . "<text x=\"" . ($totalWidth / 2) . "\" y=\"" . ($height + 20) . "\" font-family=\"monospace\" font-size=\"12\" font-weight=\"bold\" fill=\"#1B2B45\" text-anchor=\"middle\">{$code}</text>"
             . "</svg>";
    }
}

<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    public function png(string $data, int $size = 600): string
    {
        $result = (new Builder(
            writer: new PngWriter,
            data: $data,
            size: $size,
            margin: 24,
            errorCorrectionLevel: ErrorCorrectionLevel::High,
        ))->build();

        return $result->getString();
    }

    public function dataUri(string $data, int $size = 600): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($data, $size));
    }
}

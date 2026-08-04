<?php

namespace App\Modules\Catalog\Services;

use App\Models\Product;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BarcodeService
{
    /**
     * Generate a unique barcode string for a new product.
     * Format: KB-{timestamp}-{random4}
     */
    public function generateUniqueBarcode(): string
    {
        do {
            $code = 'KB-' . strtoupper(base_convert((string) time(), 10, 36)) . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        } while (Product::where('barcode', $code)->exists());

        return $code;
    }

    /**
     * Generate QR code as SVG data URI for display/print.
     */
    public function generateQrSvg(string $value): string
    {
        return (string) QrCode::format('svg')
            ->size(200)
            ->generate($value);
    }

    /**
     * Validate barcode format (whitelist regex).
     */
    public function isValidFormat(string $barcode): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9\-_]{4,64}$/', $barcode);
    }
}

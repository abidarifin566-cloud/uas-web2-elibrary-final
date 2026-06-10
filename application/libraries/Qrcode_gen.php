<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom Library: Qrcode_gen
 * Generate QR Code PNG menggunakan TCPDF QRcode (sudah ada di vendor).
 */
class Qrcode_gen {

    /**
     * Generate QR Code PNG dan simpan ke uploads/qrcode/
     *
     * @param string $data     Data/URL yang di-encode
     * @param string $filename Nama file output (mis. elibrary_qrcode.png)
     * @param int    $size     Ukuran gambar dalam piksel (persegi)
     * @return string|false    Path absolut file jika berhasil, false jika gagal
     */
    public function generate($data, $filename = 'elibrary_qrcode.png', $size = 250) {
        $qrcode_lib = FCPATH . 'vendor/tecnickcom/tcpdf/include/barcodes/qrcode.php';
        if (!file_exists($qrcode_lib)) {
            log_message('error', 'Qrcode_gen: TCPDF QRcode library tidak ditemukan.');
            return false;
        }

        if (!class_exists('QRcode', false)) {
            require_once $qrcode_lib;
        }

        $qr      = new QRcode($data, 'L');
        $barcode = $qr->getBarcodeArray();

        if (empty($barcode['bcode'])) {
            log_message('error', 'Qrcode_gen: Gagal membuat data QR Code.');
            return false;
        }

        $upload_dir = FCPATH . 'uploads/qrcode/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $filepath = $upload_dir . $filename;
        $saved    = $this->_render_png($barcode['bcode'], $filepath, (int) $size);

        return $saved ? $filepath : false;
    }

    /**
     * Render matriks QR ke file PNG (250x250)
     *
     * @param array  $matrix   Matriks 0/1 dari TCPDF QRcode
     * @param string $filepath Path file output
     * @param int    $size     Ukuran piksel (persegi)
     * @return bool
     */
    protected function _render_png(array $matrix, $filepath, $size) {
        if (extension_loaded('gd')) {
            return $this->_render_png_gd($matrix, $filepath, $size);
        }

        return $this->_render_png_pure($matrix, $filepath, $size);
    }

    /**
     * Render PNG menggunakan ekstensi GD (jika tersedia)
     */
    protected function _render_png_gd(array $matrix, $filepath, $size) {
        $rows  = count($matrix);
        $cols  = count($matrix[0]);
        $scale = $size / max($rows, $cols);

        $img   = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefilledrectangle($img, 0, 0, $size, $size, $white);

        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                if (!empty($matrix[$r][$c])) {
                    $x1 = (int) round($c * $scale);
                    $y1 = (int) round($r * $scale);
                    $x2 = (int) round(($c + 1) * $scale) - 1;
                    $y2 = (int) round(($r + 1) * $scale) - 1;
                    imagefilledrectangle($img, $x1, $y1, $x2, $y2, $black);
                }
            }
        }

        $result = imagepng($img, $filepath);
        imagedestroy($img);

        return (bool) $result;
    }

    /**
     * Render PNG tanpa GD (pure PHP) agar tetap jalan di XAMPP default
     */
    protected function _render_png_pure(array $matrix, $filepath, $size) {
        $rows = count($matrix);
        $cols = count($matrix[0]);
        $raw  = '';

        for ($y = 0; $y < $size; $y++) {
            $mr = (int) floor($y * $rows / $size);
            for ($x = 0; $x < $size; $x++) {
                $mc   = (int) floor($x * $cols / $size);
                $raw .= chr(!empty($matrix[$mr][$mc]) ? 0 : 255);
            }
        }

        return $this->_save_grayscale_png($raw, $size, $size, $filepath);
    }

    /**
     * Simpan data grayscale ke file PNG
     */
    protected function _save_grayscale_png($data, $width, $height, $filepath) {
        $png = "\x89PNG\r\n\x1a\n";
        $png .= $this->_png_chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 0, 0, 0, 0));

        $filtered = '';
        for ($y = 0; $y < $height; $y++) {
            $filtered .= "\x00" . substr($data, $y * $width, $width);
        }

        $png .= $this->_png_chunk('IDAT', gzcompress($filtered));
        $png .= $this->_png_chunk('IEND', '');

        return file_put_contents($filepath, $png) !== false;
    }

    /**
     * Buat chunk PNG
     */
    protected function _png_chunk($type, $data) {
        return pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
    }
}

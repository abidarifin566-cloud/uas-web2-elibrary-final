<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Custom Library: Pdf_gen
 * P12 - Custom Library pembungkus Dompdf
 * Digunakan oleh Laporan controller untuk generate PDF via view
 */
class Pdf_gen {

    /**
     * Generate PDF dari sebuah view CodeIgniter
     *
     * @param string $view        Nama view (e.g. 'laporan/pdf_peminjaman_view')
     * @param array  $data        Data yang dikirim ke view
     * @param string $filename    Nama file PDF yang dihasilkan
     * @param string $paper       Ukuran kertas: 'A4', 'letter', dll
     * @param string $orientation 'portrait' atau 'landscape'
     */
    public function generate($view, $data = [], $filename = 'Laporan', $paper = 'A4', $orientation = 'portrait') {
        $CI =& get_instance();

        $autoload = FCPATH . 'vendor/autoload.php';
        if (!file_exists($autoload)) {
            show_error('Dompdf belum terinstall. Jalankan: composer require dompdf/dompdf');
        }
        require_once $autoload;

        $options = new Options();
        $options->set('isRemoteEnabled', TRUE);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $html   = $CI->load->view($view, $data, TRUE);

        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        $dompdf->stream($filename . '.pdf', ['Attachment' => 0]);
        exit;
    }
}

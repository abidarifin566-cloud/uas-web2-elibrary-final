<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_admin();
        $this->load->model(['Peminjaman_model', 'Denda_model', 'Buku_model']);
    }

    // ============================================================
    // INDEX - Ringkasan laporan
    // ============================================================
    public function index() {
        $data['title']            = 'Laporan';
        $data['total_peminjaman'] = $this->Peminjaman_model->count_all();
        $data['total_dipinjam']   = $this->Peminjaman_model->count_aktif();
        $data['total_terlambat']  = $this->Peminjaman_model->count_terlambat();
        $data['total_denda']      = $this->Denda_model->total_belum_bayar();
        $this->render('laporan/index', $data);
    }

    // ============================================================
    // PDF PEMINJAMAN - TCPDF (P11)
    // ============================================================
    public function pdf_peminjaman() {
        $peminjaman = $this->Peminjaman_model->get_all_for_report();

        if (!file_exists(FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php')) {
            // Fallback: HTML printable
            $data['title']      = 'Laporan Peminjaman';
            $data['peminjaman'] = $peminjaman;
            $this->load->view('laporan/pdf_view', $data);
            return;
        }

        require_once(FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php');
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('E-Library');
        $pdf->SetTitle('Laporan Peminjaman');
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'LAPORAN PEMINJAMAN BUKU - E-LIBRARY', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, 'Dicetak: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $pdf->Ln(5);

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(26, 39, 68);
        $pdf->SetTextColor(255);
        $pdf->Cell(10, 7, 'No',           1, 0, 'C', true);
        $pdf->Cell(30, 7, 'No Anggota',   1, 0, 'C', true);
        $pdf->Cell(55, 7, 'Nama Anggota', 1, 0, 'C', true);
        $pdf->Cell(70, 7, 'Judul Buku',   1, 0, 'C', true);
        $pdf->Cell(30, 7, 'Tgl Pinjam',   1, 0, 'C', true);
        $pdf->Cell(30, 7, 'Tgl Kembali',  1, 0, 'C', true);
        $pdf->Cell(30, 7, 'Status',       1, 1, 'C', true);

        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetTextColor(0);
        $no = 1;
        foreach ($peminjaman as $row) {
            $fill = ($no % 2 == 0);
            $pdf->SetFillColor(235, 245, 251);
            $pdf->Cell(10, 6, $no++,                                                     1, 0, 'C', $fill);
            $pdf->Cell(30, 6, $row->no_anggota,                                          1, 0, 'C', $fill);
            $pdf->Cell(55, 6, $row->nama_anggota,                                        1, 0, 'L', $fill);
            $pdf->Cell(70, 6, $row->judul,                                               1, 0, 'L', $fill);
            $pdf->Cell(30, 6, date('d/m/Y', strtotime($row->tgl_pinjam)),               1, 0, 'C', $fill);
            $pdf->Cell(30, 6, $row->tgl_due ? date('d/m/Y', strtotime($row->tgl_due)) : '-', 1, 0, 'C', $fill);
            $pdf->Cell(30, 6, strtoupper($row->status),                                  1, 1, 'C', $fill);
        }
        $pdf->Output('laporan_peminjaman.pdf', 'D');
    }

    // ============================================================
    // PDF DENDA - TCPDF (P11)
    // ============================================================
    public function pdf_denda() {
        $denda = $this->Denda_model->get_all_for_report();

        if (!file_exists(FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php')) {
            $data['title'] = 'Laporan Denda';
            $data['denda'] = $denda;
            $this->load->view('laporan/pdf_denda_view', $data);
            return;
        }

        require_once(FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php');
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Laporan Denda');
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'LAPORAN DENDA KETERLAMBATAN - E-LIBRARY', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, 'Dicetak: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $pdf->Ln(5);

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(26, 39, 68);
        $pdf->SetTextColor(255);
        $pdf->Cell(10, 7, 'No',           1, 0, 'C', true);
        $pdf->Cell(50, 7, 'Nama Anggota', 1, 0, 'C', true);
        $pdf->Cell(70, 7, 'Judul Buku',   1, 0, 'C', true);
        $pdf->Cell(20, 7, 'Hari',         1, 0, 'C', true);
        $pdf->Cell(30, 7, 'Total Denda',  1, 0, 'C', true);
        $pdf->Cell(20, 7, 'Status',       1, 1, 'C', true);

        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetTextColor(0);
        $no = 1; $total = 0;
        foreach ($denda as $row) {
            $fill = ($no % 2 == 0);
            $pdf->SetFillColor(235, 245, 251);
            $pdf->Cell(10, 6, $no++,                                                          1, 0, 'C', $fill);
            $pdf->Cell(50, 6, $row->nama_anggota,                                             1, 0, 'L', $fill);
            $pdf->Cell(70, 6, $row->judul,                                                    1, 0, 'L', $fill);
            $pdf->Cell(20, 6, $row->hari_terlambat . ' hari',                                 1, 0, 'C', $fill);
            $pdf->Cell(30, 6, 'Rp ' . number_format($row->total_denda, 0, ',', '.'),          1, 0, 'R', $fill);
            $pdf->Cell(20, 6, ucfirst($row->status_bayar),                                    1, 1, 'C', $fill);
            $total += $row->total_denda;
        }
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->Cell(150, 7, 'TOTAL DENDA', 1, 0, 'R');
        $pdf->Cell(30,  7, 'Rp ' . number_format($total, 0, ',', '.'), 1, 1, 'R');
        $pdf->Output('laporan_denda.pdf', 'D');
    }

    // ============================================================
    // EXCEL PEMINJAMAN - PhpSpreadsheet (P11)
    // ============================================================
    public function excel_peminjaman() {
        $peminjaman = $this->Peminjaman_model->get_all_for_report();

        if (!file_exists(FCPATH . 'vendor/autoload.php')) {
            $this->session->set_flashdata('error', 'PhpSpreadsheet belum terinstall. Jalankan: composer require phpoffice/phpspreadsheet');
            redirect('laporan');
            return;
        }
        require_once FCPATH . 'vendor/autoload.php';

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet()->setTitle('Laporan Peminjaman');
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'LAPORAN PEMINJAMAN BUKU - E-LIBRARY');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->setCellValue('A2', 'Dicetak: ' . date('d/m/Y H:i'));
        $sheet->mergeCells('A2:G2');

        $headers = ['No', 'No Anggota', 'Nama Anggota', 'Judul Buku', 'Tgl Pinjam', 'Tgl Kembali', 'Status'];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '4', $h);
            $sheet->getStyle($col . '4')->getFont()->setBold(true);
            $sheet->getStyle($col . '4')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('1A2744');
            $sheet->getStyle($col . '4')->getFont()->getColor()->setRGB('FFFFFF');
            $col++;
        }

        $row = 5; $no = 1;
        foreach ($peminjaman as $p) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $p->no_anggota);
            $sheet->setCellValue('C'.$row, $p->nama_anggota);
            $sheet->setCellValue('D'.$row, $p->judul);
            $sheet->setCellValue('E'.$row, date('d/m/Y', strtotime($p->tgl_pinjam)));
            $sheet->setCellValue('F'.$row, $p->tgl_due ? date('d/m/Y', strtotime($p->tgl_due)) : '-');
            $sheet->setCellValue('G'.$row, strtoupper($p->status));
            if ($p->status === 'terlambat') {
                $sheet->getStyle('G'.$row)->getFont()->getColor()->setRGB('C0392B');
            }
            $row++;
        }
        foreach (range('A','G') as $c) { $sheet->getColumnDimension($c)->setAutoSize(true); }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_peminjaman.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // ============================================================
    // EXCEL DENDA - PhpSpreadsheet (P11)
    // ============================================================
    public function excel_denda() {
        $denda = $this->Denda_model->get_all_for_report();

        if (!file_exists(FCPATH . 'vendor/autoload.php')) {
            $this->session->set_flashdata('error', 'PhpSpreadsheet belum terinstall.');
            redirect('laporan');
            return;
        }
        require_once FCPATH . 'vendor/autoload.php';

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet()->setTitle('Laporan Denda');
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'LAPORAN DENDA KETERLAMBATAN - E-LIBRARY');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->setCellValue('A2', 'Dicetak: ' . date('d/m/Y H:i'));
        $sheet->mergeCells('A2:G2');

        $headers = ['No', 'No Anggota', 'Nama Anggota', 'Judul Buku', 'Hari Terlambat', 'Total Denda', 'Status Bayar'];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '4', $h);
            $sheet->getStyle($col . '4')->getFont()->setBold(true);
            $sheet->getStyle($col . '4')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('1A2744');
            $sheet->getStyle($col . '4')->getFont()->getColor()->setRGB('FFFFFF');
            $col++;
        }

        $row = 5; $no = 1; $total = 0;
        foreach ($denda as $d) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $d->no_anggota);
            $sheet->setCellValue('C'.$row, $d->nama_anggota);
            $sheet->setCellValue('D'.$row, $d->judul);
            $sheet->setCellValue('E'.$row, $d->hari_terlambat . ' hari');
            $sheet->setCellValue('F'.$row, $d->total_denda);
            $sheet->getStyle('F'.$row)->getNumberFormat()->setFormatCode('"Rp "#,##0');
            $sheet->setCellValue('G'.$row, ucfirst($d->status_bayar));
            if ($d->status_bayar === 'belum') {
                $sheet->getStyle('G'.$row)->getFont()->getColor()->setRGB('C0392B');
            }
            $total += $d->total_denda;
            $row++;
        }
        $sheet->setCellValue('E'.$row, 'TOTAL');
        $sheet->getStyle('E'.$row)->getFont()->setBold(true);
        $sheet->setCellValue('F'.$row, $total);
        $sheet->getStyle('F'.$row)->getFont()->setBold(true);
        $sheet->getStyle('F'.$row)->getNumberFormat()->setFormatCode('"Rp "#,##0');
        foreach (range('A','G') as $c) { $sheet->getColumnDimension($c)->setAutoSize(true); }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_denda.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // ============================================================
    // QR CODE - Generate QR akses e-Library (P11)
    // ============================================================
    public function qrcode() {
        $this->load->library('qrcode_gen');

        $app_url  = base_url();
        $filename = 'elibrary_qrcode.png';
        $qr_path  = $this->qrcode_gen->generate($app_url, $filename, 250);

        if ($qr_path === false) {
            $this->session->set_flashdata('error', 'Gagal membuat QR Code.');
            redirect('laporan');
            return;
        }

        $data['title']    = 'QR Code E-Library';
        $data['qr_url']   = base_url('uploads/qrcode/' . $filename);
        $data['site_url'] = $app_url;
        $this->render('laporan/qrcode', $data);
    }

    // ============================================================
    // PDF via Pdf_gen Custom Library (P12)
    // ============================================================
    public function pdf_peminjaman_gen() {
        $this->load->library('pdf_gen');
        $data['peminjaman'] = $this->Peminjaman_model->get_all_for_report();
        $data['title']      = 'Laporan Peminjaman Buku';
        $this->pdf_gen->generate('laporan/pdf_view', $data, 'Laporan_Peminjaman', 'A4', 'landscape');
    }

    public function pdf_denda_gen() {
        $this->load->library('pdf_gen');
        $data['denda'] = $this->Denda_model->get_all_for_report();
        $data['title'] = 'Laporan Denda Keterlambatan';
        $this->pdf_gen->generate('laporan/pdf_denda_view', $data, 'Laporan_Denda');
    }
}

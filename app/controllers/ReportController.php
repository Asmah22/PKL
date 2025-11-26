<?php
// app/controllers/ReportController.php

require_once __DIR__ . '/../models/ReportModel.php';
require_once __DIR__ . '/../config/config.php'; // untuk BASE_URL
require_once __DIR__ . '/../libs/dompdf/autoload.inc.php'; // Dompdf manual load

use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController {
    private $model;

    public function __construct() {
        $this->model = new ReportModel();
    }

    /* ====================================================
     * 🔹 HALAMAN UTAMA REPORT
     * ==================================================== */
    public function index() {
        include __DIR__ . '/../views/report/index.php';
    }

    /* ====================================================
     * 🔹 REPORT 1–5 (HTML VIEW)
     * ==================================================== */
    public function report1() {
        $judul = "Laporan Data Tempat & Instansi";
        $data  = $this->model->getTempatInstansi();
        include __DIR__ . '/../views/report/report1.php';
    }

    public function report2() {
        $judul = "Laporan Daftar Layanan Per Instansi";
        $data  = $this->model->getLayananPerInstansi();
        include __DIR__ . '/../views/report/report2.php';
    }

    public function report3() {
        $judul = "Laporan Riwayat Video Layanan";
        $data  = $this->model->getRiwayatVideo();
        include __DIR__ . '/../views/report/report3.php';
    }

    public function report4() {
        $judul = "Laporan Aktivitas Pengguna";
        $data  = $this->model->getAktivitasPengguna();
        include __DIR__ . '/../views/report/report4.php';
    }

    public function report5() {
        $judul = "Laporan Rekap Instansi – Layanan – Video";
        $data  = $this->model->getRekapILV();
        include __DIR__ . '/../views/report/report5.php';
    }

    /* ====================================================
     * 🔹 DOWNLOAD / CETAK PDF (FINAL FIXED)
     * ==================================================== */
    public function downloadReport() {
        try {
            // 🧹 Bersihkan buffer dan error agar respons JSON bersih
            while (ob_get_level()) ob_end_clean();
            error_reporting(0);
            header_remove();

            $reportNumber = $_GET['report'] ?? 1;

            $data  = $this->getReportData($reportNumber);
            $judul = $this->getReportTitle($reportNumber);

            // 🔹 Cek jika tidak ada data
            if (empty($data)) {
                http_response_code(200);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'Tidak ada data untuk diunduh.']);
                exit;
            }

            // 🔹 Render HTML ke PDF
            ob_start();
            include __DIR__ . '/../views/report/template_pdf.php';
            $html = ob_get_clean();

            // ⚠️ Jangan tambahkan tanda tangan di sini (sudah ada di template_pdf.php)

            // 🔹 Konfigurasi Dompdf
            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait'); // ubah ke portrait agar 1 halaman
            $dompdf->render();

            $filename = strtolower(str_replace([' ', '–'], '_', $judul)) . '.pdf';
            $pdfOutput = $dompdf->output();
            $base64Pdf = base64_encode($pdfOutput);

            // ✅ Kirim JSON aman ke fetch()
            http_response_code(200);
            header('Content-Type: application/json; charset=utf-8');
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');

            echo json_encode([
                'ok' => true,
                'filename' => $filename,
                'pdf_base64' => $base64Pdf
            ]);
            exit;
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            exit;
        }
    }

    /* ====================================================
     * 🔹 HELPER UNTUK DATA & JUDUL
     * ==================================================== */
    private function getReportData($reportNumber) {
        return match ((int)$reportNumber) {
            1 => $this->model->getTempatInstansi(),
            2 => $this->model->getLayananPerInstansi(),
            3 => $this->model->getRiwayatVideo(),
            4 => $this->model->getAktivitasPengguna(),
            5 => $this->model->getRekapILV(),
            default => []
        };
    }

    private function getReportTitle($reportNumber) {
        return match ((int)$reportNumber) {
            1 => 'Laporan Data Tempat & Instansi',
            2 => 'Laporan Daftar Layanan Per Instansi',
            3 => 'Laporan Riwayat Video Layanan',
            4 => 'Laporan Aktivitas Pengguna',
            5 => 'Laporan Rekap Instansi – Layanan – Video',
            default => 'Laporan Data'
        };
    }
}
?>

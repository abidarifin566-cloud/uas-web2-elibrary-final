<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login'] = 'Auth/login';
$route['logout'] = 'Auth/logout';
$route['register'] = 'Auth/register';

// Profile (P12)
$route['profile'] = 'Profile/index';
$route['profile/update'] = 'Profile/update';
$route['profile/upload_foto'] = 'Profile/upload_foto';

// Dashboard
$route['dashboard'] = 'Dashboard/index';

// Buku
$route['buku'] = 'Buku/index';
$route['buku/tambah'] = 'Buku/tambah';
$route['buku/simpan'] = 'Buku/simpan';
$route['buku/edit/(:num)'] = 'Buku/edit/$1';
$route['buku/update/(:num)'] = 'Buku/update/$1';
$route['buku/hapus/(:num)'] = 'Buku/hapus/$1';
$route['buku/detail/(:num)'] = 'Buku/detail/$1';

// Anggota
$route['anggota'] = 'Anggota/index';
$route['anggota/tambah'] = 'Anggota/tambah';
$route['anggota/simpan'] = 'Anggota/simpan';
$route['anggota/edit/(:num)'] = 'Anggota/edit/$1';
$route['anggota/update/(:num)'] = 'Anggota/update/$1';
$route['anggota/hapus/(:num)'] = 'Anggota/hapus/$1';

// Peminjaman
$route['peminjaman'] = 'Peminjaman/index';
$route['peminjaman/tambah'] = 'Peminjaman/tambah';
$route['peminjaman/simpan'] = 'Peminjaman/simpan';
$route['peminjaman/kembali/(:num)'] = 'Peminjaman/kembali/$1';
$route['peminjaman/proses_kembali/(:num)'] = 'Peminjaman/proses_kembali/$1';

// Kategori
$route['kategori'] = 'Kategori/index';
$route['kategori/tambah'] = 'Kategori/tambah';
$route['kategori/simpan'] = 'Kategori/simpan';
$route['kategori/edit/(:num)'] = 'Kategori/edit/$1';
$route['kategori/update/(:num)'] = 'Kategori/update/$1';
$route['kategori/hapus/(:num)'] = 'Kategori/hapus/$1';

// Denda
$route['denda'] = 'Denda/index';
$route['denda/bayar/(:num)'] = 'Denda/bayar/$1';
$route['denda/proses_bayar/(:num)'] = 'Denda/proses_bayar/$1';

// Laporan
$route['laporan'] = 'Laporan/index';
$route['laporan/pdf_peminjaman'] = 'Laporan/pdf_peminjaman';
$route['laporan/pdf_peminjaman_gen'] = 'Laporan/pdf_peminjaman_gen';
$route['laporan/excel_peminjaman'] = 'Laporan/excel_peminjaman';
$route['laporan/pdf_denda'] = 'Laporan/pdf_denda';
$route['laporan/pdf_denda_gen'] = 'Laporan/pdf_denda_gen';
$route['laporan/excel_denda'] = 'Laporan/excel_denda';
$route['laporan/qrcode'] = 'Laporan/qrcode';

// QR Code Akses E-Library
$route['qrcode'] = 'Akses_qrcode/index';

// Pagination (P12)
$route['pagination'] = 'Pagination/index';
$route['pagination/index/(:num)'] = 'Pagination/index/$1';
$route['pagination/export_pdf'] = 'Pagination/export_pdf';

// Upload File (P12)
$route['upload_file'] = 'Upload_file/index';
$route['upload_file/do_upload'] = 'Upload_file/do_upload';

// REST API
$route['api/buku/(:num)'] = 'Api/buku/$1';
$route['api/buku'] = 'Api/buku';
$route['api/peminjaman'] = 'Api/peminjaman';
$route['api/anggota'] = 'Api/anggota';
$route['api/katalog'] = 'Api/katalog';
$route['api/docs'] = 'Api/docs';

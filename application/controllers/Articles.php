<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Articles extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
    }

    // Halaman Home - Menampilkan daftar artikel
    public function index() {
        $data['articles'] = [
            [
                'id' => 1,
                'judul' => 'Pengenalan CodeIgniter Framework',
                'konten' => 'CodeIgniter adalah framework PHP yang ringan dan mudah digunakan...',
                'tanggal_publikasi' => '2024-04-15',
                'penulis' => 'Melisa Fajri Rosa'
            ],
               [
        'id' => 2,
        'judul' => ' Penggunakan konsep MVC (Model–View–Controller)',
        'konten' => 'Konten artikel kedua berisi informasi menarik.',
        'tanggal_publikasi' => '2024-04-14',
        'penulis' => 'Rahil Putri Maharani'
    ]
        ];

        $this->load->view('articles/list', $data);
    }

    // Halaman Detail Artikel
    public function detail($id = null) {
        if ($id === null || !is_numeric($id)) {
            show_404();
            return;
        }

        $articles = [
            [
                'id' => 1,
                'judul' => 'Pengenalan CodeIgniter Framework',
                'konten' => 'Konten lengkap artikel...',
                'tanggal_publikasi' => '2024-04-15',
                'penulis' => 'Melisa Fajri Rosa'
            ],
        ];

        $article = null;
        foreach ($articles as $item) {
            if ($item['id'] == $id) {
                $article = $item;
                break;
            }
        }

        if ($article === null) {
            show_404();
            return;
        }

        $data['article'] = $article;
        $data['all_articles'] = $articles;

        $this->load->view('articles/detail', $data);
    }

    // Halaman Tentang Website
    public function about() {
        $data['website_name'] = 'Website Manajemen Artikel';
        $data['website_description'] = 'Website ini adalah platform untuk mempelajari konsep MVC...';
        $data['created_date'] = '2026-04-15';
        $data['author'] = 'Melisa Fajri Rosa';
        $data['purpose'] = 'Website TUGAS PERTEMUAN 4 ';

        $this->load->view('articles/about', $data);
    }

    // Halaman Form Tambah Artikel
    public function add() {
        $data['page_title'] = 'Tambah Artikel Baru';
        $data['form_action'] = site_url('articles/save');

        $this->load->view('articles/add_form', $data);
    }

    // Method untuk handle submit form
    public function save() {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404();
            return;
        }

        $judul = $this->input->post('judul');
        $konten = $this->input->post('konten');
        $penulis = $this->input->post('penulis');

        if (empty($judul) || empty($konten) || empty($penulis)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi!');
            redirect('articles/add');
            return;
        }

        $this->session->set_flashdata('success', 'Artikel berhasil ditambahkan!');
        redirect('articles/index');
    }
}
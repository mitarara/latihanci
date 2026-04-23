<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index()
    {
        $artikel = [];

        // ambil dari session
        $artikel_baru = $this->session->userdata('artikel_baru');

        if ($artikel_baru) {
            $artikel = $artikel_baru;
        }

        $data['artikel'] = $artikel;

        $this->load->view('home', $data);
    }

    public function detail($id)
    {
        $artikel = $this->session->userdata('artikel_baru') ?? [];

        if (empty($artikel)) {
            echo "Belum ada artikel. Silakan tambah dulu.";
            return;
        }

        $data_detail = null;

        foreach ($artikel as $a) {
            if ($a['id'] == $id) {
                $data_detail = $a;
                break;
            }
        }

        if (!$data_detail) {
            echo "Artikel tidak ditemukan.";
            return;
        }

        $this->load->view('detail', ['data' => $data_detail]);
    }

    public function tentang()
    {
        $this->load->view('tentang');
    }

    public function tambah()
    {
        $this->load->view('tambah');
    }

    public function simpan()
    {
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');

        // ambil data lama dari session
        $artikel = $this->session->userdata('artikel_baru') ?? [];

        // tambah data baru
        $artikel[] = [
            'id' => count($artikel) + 3,
            'judul' => $judul,
            'isi' => $isi
        ];

        // simpan ke session
        $this->session->set_userdata('artikel_baru', $artikel);

        redirect('artikel');
    }

    public function hapus($id)
    {
        $artikel = $this->session->userdata('artikel_baru') ?? [];

        $artikel = array_filter($artikel, function($a) use ($id) {
            return $a['id'] != $id;
        });

        $this->session->set_userdata('artikel_baru', $artikel);

        redirect('artikel');
    }
}
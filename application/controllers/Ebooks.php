<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ebooks extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Ebook_model');
        $this->load->library('pagination');
    }

    public function index()
    {
        $data['active_page'] = 'ebooks';

        $search = trim($this->input->get('search', true));
        $category = trim($this->input->get('category', true));

        $config['base_url'] = base_url('ebooks');
        $config['total_rows'] = $this->Ebook_model
            ->count_ebooks($search, $category);

        $config['per_page'] = 12;
        $config['page_query_string'] = false;
        $config['uri_segment'] = 2;

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';

        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link">';
        $config['cur_tag_close'] = '</a></li>';

        $config['attributes'] = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        $offset = (int) $this->uri->segment(2, 0);

        $data['ebooks'] = $this->Ebook_model->get_ebooks(
            $config['per_page'],
            $offset,
            $search,
            $category
        );

        $data['categories'] = $this->Ebook_model->get_categories();

        $data['total_ebooks'] = $config['total_rows'];

        $data['search'] = $search;
        $data['selected_category'] = $category;

        $data['pagination'] = $this->pagination->create_links();

        $data['sort'] = 'latest';

        $this->load->view('frontend/ebooks', $data);
    }

    // Online PDF Reader
    public function read($id = null)
    {
        if (!$id || !is_numeric($id)) {
            show_404();
        }

        $ebook = $this->Ebook_model->get_ebook_by_id($id);

        if (!$ebook) {
            show_404();
        }

        $pdf_path = FCPATH . 'uploads/ebooks/' . $ebook->pdf_file;

        if (!is_file($pdf_path)) {
            show_404();
        }

        $data['ebook'] = $ebook;

        $data['pdf_url'] = base_url(
            'uploads/ebooks/' . rawurlencode($ebook->pdf_file)
        );

        $this->load->view('frontend/ebook_reader', $data);
    }
}

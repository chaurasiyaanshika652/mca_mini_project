<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Ebooks Controller
 * Handles eBook PDF listing, cover upload, PDF upload, and preview.
 */
class Ebooks extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $search = trim((string) $this->input->get('search', TRUE));
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('title', $search);
            $this->db->or_like('author', $search);
            $this->db->or_like('category', $search);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'DESC');
        $ebooks = $this->db->get('ebooks')->result();

        $data = [
            'page_title'    => 'eBook Library',
            'page_subtitle' => 'Upload, manage, and preview PDF eBooks',
            'ebooks'        => $ebooks,
            'search'        => $search
        ];

        $this->load->view('admin/ebooks/index', $data);
    }

    public function add()
    {
        $data = [
            'page_title'    => 'Upload eBook',
            'page_subtitle' => 'Add a new PDF eBook with cover image'
        ];

        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'eBook Title', 'required|trim');
            $this->form_validation->set_rules('author', 'Author', 'required|trim');
            $this->form_validation->set_rules('category', 'Category', 'required|trim');

            if ($this->form_validation->run() === TRUE) {
                $ebook_dir = FCPATH . 'uploads/ebooks/';
                $cover_dir = FCPATH . 'uploads/covers/';
                if (!is_dir($ebook_dir)) {
                    mkdir($ebook_dir, 0777, TRUE);
                }
                if (!is_dir($cover_dir)) {
                    mkdir($cover_dir, 0777, TRUE);
                }

                // Upload PDF (required)
                $this->load->library('upload');
                $pdf_config = [
                    'upload_path'   => $ebook_dir,
                    'allowed_types' => 'pdf',
                    'max_size'      => 20480, // 20 MB
                    'encrypt_name'  => TRUE
                ];
                $this->upload->initialize($pdf_config);

                if (!$this->upload->do_upload('pdf_file')) {
                    $this->session->set_flashdata('error', 'PDF Upload Error: ' . strip_tags($this->upload->display_errors()));
                } else {
                    $pdf_data = $this->upload->data();
                    $cover_name = NULL;

                    // Optional Cover Image Upload
                    if (!empty($_FILES['cover_image']['name'])) {
                        $cover_config = [
                            'upload_path'   => $cover_dir,
                            'allowed_types' => 'jpg|jpeg|png|webp',
                            'max_size'      => 5120,
                            'encrypt_name'  => TRUE
                        ];
                        $this->upload->initialize($cover_config);
                        if ($this->upload->do_upload('cover_image')) {
                            $cover_data = $this->upload->data();
                            $cover_name = $cover_data['file_name'];
                        }
                    }

                    $this->db->insert('ebooks', [
                        'title'       => $this->input->post('title', TRUE),
                        'author'      => $this->input->post('author', TRUE),
                        'category'    => $this->input->post('category', TRUE),
                        'description' => $this->input->post('description', TRUE),
                        'cover_image' => $cover_name,
                        'pdf_file'    => $pdf_data['file_name']
                    ]);

                    $this->session->set_flashdata('success', 'eBook uploaded successfully.');
                    redirect('admin/ebooks');
                }
            }
        }

        $this->load->view('admin/ebooks/form', $data);
    }

    public function preview($id)
    {
        $ebook = $this->db->get_where('ebooks', ['id' => $id])->row();
        if (!$ebook) {
            show_404();
        }

        $data = [
            'page_title'    => 'Preview eBook',
            'page_subtitle' => $ebook->title,
            'ebook'         => $ebook
        ];

        $this->load->view('admin/ebooks/preview', $data);
    }

    public function delete($id)
    {
        $ebook = $this->db->get_where('ebooks', ['id' => $id])->row();
        if ($ebook) {
            if (!empty($ebook->pdf_file) && file_exists(FCPATH . 'uploads/ebooks/' . $ebook->pdf_file)) {
                @unlink(FCPATH . 'uploads/ebooks/' . $ebook->pdf_file);
            }
            if (!empty($ebook->cover_image) && file_exists(FCPATH . 'uploads/covers/' . $ebook->cover_image)) {
                @unlink(FCPATH . 'uploads/covers/' . $ebook->cover_image);
            }
            $this->db->where('id', $id)->delete('ebooks');
            $this->session->set_flashdata('success', 'eBook deleted successfully.');
        }
        redirect('admin/ebooks');
    }
}

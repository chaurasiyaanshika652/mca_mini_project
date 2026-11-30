<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Books Controller
 * Handles Book Management (Add, Edit, Delete, Search, Availability).
 */
class Books extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Book_model');
        $this->load->model('Issue_model');
    }

    public function index()
    {
        $keyword = $this->input->get('search', TRUE);
        $data['title']   = 'Book Management';
        $data['keyword'] = $keyword;
        $data['books']   = $this->Book_model->get_all($keyword);

        $this->load->view('layout/header', $data);
        $this->load->view('books/index', $data);
        $this->load->view('layout/footer');
    }

    public function add()
    {
        $data['title'] = 'Add New Book';
        $data['book']  = NULL;

        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'Book Title', 'required|trim');
            $this->form_validation->set_rules('author', 'Author', 'required|trim');
            $this->form_validation->set_rules('category', 'Category', 'required|trim');
            $this->form_validation->set_rules('isbn', 'ISBN', 'required|trim|is_unique[books.isbn]');
            $this->form_validation->set_rules('total_copies', 'Total Copies', 'required|integer|greater_than[0]');

            if ($this->form_validation->run() === TRUE) {
                $total_copies = (int)$this->input->post('total_copies');
                $insert_data = array(
                    'title'            => $this->input->post('title', TRUE),
                    'author'           => $this->input->post('author', TRUE),
                    'category'         => $this->input->post('category', TRUE),
                    'isbn'             => $this->input->post('isbn', TRUE),
                    'total_copies'     => $total_copies,
                    'available_copies' => $total_copies,
                    'shelf_location'   => $this->input->post('shelf_location', TRUE)
                );

                $this->Book_model->insert($insert_data);
                $this->session->set_flashdata('success', 'Book added successfully.');
                redirect('books');
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('books/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id)
    {
        $book = $this->Book_model->get_by_id($id);
        if (!$book) {
            show_404();
        }

        $data['title'] = 'Edit Book';
        $data['book']  = $book;

        if ($this->input->post()) {
            $isbn_rule = ($this->input->post('isbn', TRUE) !== $book->isbn)
                ? 'required|trim|is_unique[books.isbn]'
                : 'required|trim';

            $this->form_validation->set_rules('title', 'Book Title', 'required|trim');
            $this->form_validation->set_rules('author', 'Author', 'required|trim');
            $this->form_validation->set_rules('category', 'Category', 'required|trim');
            $this->form_validation->set_rules('isbn', 'ISBN', $isbn_rule);
            $this->form_validation->set_rules('total_copies', 'Total Copies', 'required|integer|greater_than[0]');

            if ($this->form_validation->run() === TRUE) {
                $new_total = (int)$this->input->post('total_copies');
                $issued_count = $book->total_copies - $book->available_copies;

                if ($new_total < $issued_count) {
                    $this->session->set_flashdata('error', 'Total copies cannot be less than currently issued copies (' . $issued_count . ').');
                } else {
                    $update_data = array(
                        'title'            => $this->input->post('title', TRUE),
                        'author'           => $this->input->post('author', TRUE),
                        'category'         => $this->input->post('category', TRUE),
                        'isbn'             => $this->input->post('isbn', TRUE),
                        'total_copies'     => $new_total,
                        'available_copies' => $new_total - $issued_count,
                        'shelf_location'   => $this->input->post('shelf_location', TRUE)
                    );

                    $this->Book_model->update($id, $update_data);
                    $this->session->set_flashdata('success', 'Book updated successfully.');
                    redirect('books');
                }
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('books/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id)
    {
        if ($this->Issue_model->has_active_issue_for_book($id)) {
            $this->session->set_flashdata('error', 'Cannot delete book because copies are currently issued.');
            redirect('books');
        }

        $this->Book_model->delete($id);
        $this->session->set_flashdata('success', 'Book deleted successfully.');
        redirect('books');
    }
}

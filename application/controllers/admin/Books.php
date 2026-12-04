<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Books Controller
 * Handles Book Listing, Search, Filters, Add, Edit, and Delete.
 */
class Books extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
        $this->load->model('Book_model');
        $this->load->model('Issue_model');

        if (!$this->db->field_exists('cover_image', 'books')) {
            $this->db->query("ALTER TABLE books ADD COLUMN cover_image VARCHAR(255) DEFAULT NULL AFTER shelf_location");
        }
    }

    private function _upload_cover()
    {
        if (empty($_FILES['cover_image']['name'])) {
            return ['status' => TRUE, 'file_name' => NULL];
        }

        $upload_dir = FCPATH . 'uploads/book_covers/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, TRUE);
        }

        $this->load->library('upload');
        $this->upload->initialize([
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 5120,
            'encrypt_name'  => TRUE
        ]);

        if ($this->upload->do_upload('cover_image')) {
            $data = $this->upload->data();
            return ['status' => TRUE, 'file_name' => $data['file_name']];
        }

        return ['status' => FALSE, 'error' => strip_tags($this->upload->display_errors())];
    }

    public function index()
    {
        $search   = trim((string) $this->input->get('search', TRUE));
        $category = trim((string) $this->input->get('category', TRUE));
        $stock    = trim((string) $this->input->get('stock', TRUE));

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('title', $search);
            $this->db->or_like('author', $search);
            $this->db->or_like('isbn', $search);
            $this->db->or_like('category', $search);
            $this->db->group_end();
        }

        if (!empty($category)) {
            $this->db->where('category', $category);
        }

        if ($stock === 'available') {
            $this->db->where('available_copies >', 0);
        } elseif ($stock === 'out') {
            $this->db->where('available_copies <=', 0);
        }

        $this->db->order_by('id', 'DESC');
        $books = $this->db->get('books')->result();

        // Distinct categories for filter dropdown
        $categories = $this->db->select('category')->distinct()->order_by('category', 'ASC')->get('books')->result();

        $data = [
            'page_title'    => 'Books Management',
            'page_subtitle' => 'Search, filter, and manage library book stock',
            'books'         => $books,
            'categories'    => $categories,
            'search'        => $search,
            'category'      => $category,
            'stock'         => $stock
        ];

        $this->load->view('admin/books/index', $data);
    }

    public function add()
    {
        $data = [
            'page_title'    => 'Add New Book',
            'page_subtitle' => 'Register a new book into the library catalogue',
            'book'          => NULL
        ];

        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'Book Title', 'required|trim');
            $this->form_validation->set_rules('author', 'Author', 'required|trim');
            $this->form_validation->set_rules('isbn', 'ISBN', 'required|trim|is_unique[books.isbn]');
            $this->form_validation->set_rules('category', 'Category', 'required|trim');
            $this->form_validation->set_rules('total_copies', 'Total Copies', 'required|integer|greater_than[0]');

            if ($this->form_validation->run() === TRUE) {
                $upload = $this->_upload_cover();
                if (!$upload['status']) {
                    $this->session->set_flashdata('error', 'Cover Upload Error: ' . $upload['error']);
                } else {
                    $total_copies = (int) $this->input->post('total_copies');
                    $this->Book_model->insert([
                        'title'            => $this->input->post('title', TRUE),
                        'author'           => $this->input->post('author', TRUE),
                        'isbn'             => $this->input->post('isbn', TRUE),
                        'category'         => $this->input->post('category', TRUE),
                        'total_copies'     => $total_copies,
                        'available_copies' => $total_copies,
                        'shelf_location'   => $this->input->post('shelf_location', TRUE),
                        'cover_image'      => $upload['file_name']
                    ]);

                    $this->session->set_flashdata('success', 'Book added successfully.');
                    redirect('admin/books');
                }
            }
        }

        $this->load->view('admin/books/form', $data);
    }

    public function edit($id)
    {
        $book = $this->Book_model->get_by_id($id);
        if (!$book) {
            show_404();
        }

        $data = [
            'page_title'    => 'Edit Book',
            'page_subtitle' => 'Update book details and copy count',
            'book'          => $book
        ];

        if ($this->input->post()) {
            $isbn_rule = ($this->input->post('isbn', TRUE) !== $book->isbn)
                ? 'required|trim|is_unique[books.isbn]'
                : 'required|trim';

            $this->form_validation->set_rules('title', 'Book Title', 'required|trim');
            $this->form_validation->set_rules('author', 'Author', 'required|trim');
            $this->form_validation->set_rules('isbn', 'ISBN', $isbn_rule);
            $this->form_validation->set_rules('category', 'Category', 'required|trim');
            $this->form_validation->set_rules('total_copies', 'Total Copies', 'required|integer|greater_than[0]');

            if ($this->form_validation->run() === TRUE) {
                $new_total = (int) $this->input->post('total_copies');
                $issued_count = $book->total_copies - $book->available_copies;

                if ($new_total < $issued_count) {
                    $this->session->set_flashdata('error', 'Total copies cannot be less than currently issued copies (' . $issued_count . ').');
                } else {
                    $upload = $this->_upload_cover();
                    if (!$upload['status']) {
                        $this->session->set_flashdata('error', 'Cover Upload Error: ' . $upload['error']);
                    } else {
                        $update_data = [
                            'title'            => $this->input->post('title', TRUE),
                            'author'           => $this->input->post('author', TRUE),
                            'isbn'             => $this->input->post('isbn', TRUE),
                            'category'         => $this->input->post('category', TRUE),
                            'total_copies'     => $new_total,
                            'available_copies' => $new_total - $issued_count,
                            'shelf_location'   => $this->input->post('shelf_location', TRUE)
                        ];

                        if (!empty($upload['file_name'])) {
                            if (!empty($book->cover_image) && file_exists(FCPATH . 'uploads/book_covers/' . $book->cover_image)) {
                                @unlink(FCPATH . 'uploads/book_covers/' . $book->cover_image);
                            }
                            $update_data['cover_image'] = $upload['file_name'];
                        }

                        $this->Book_model->update($id, $update_data);
                        $this->session->set_flashdata('success', 'Book updated successfully.');
                        redirect('admin/books');
                    }
                }
            }
        }

        $this->load->view('admin/books/form', $data);
    }

    public function delete($id)
    {
        if ($this->Issue_model->has_active_issue_for_book($id)) {
            $this->session->set_flashdata('error', 'Cannot delete book because copies are currently issued.');
            redirect('admin/books');
        }

        $book = $this->Book_model->get_by_id($id);
        if ($book && !empty($book->cover_image) && file_exists(FCPATH . 'uploads/book_covers/' . $book->cover_image)) {
            @unlink(FCPATH . 'uploads/book_covers/' . $book->cover_image);
        }

        $this->Book_model->delete($id);
        $this->session->set_flashdata('success', 'Book deleted successfully.');
        redirect('admin/books');
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PreprocessingController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('PreprocessingModel');
        $this->load->library('pagination');
    }

    public function index()
    {
        $this->load->library('pagination');

        $sort = $this->input->get('sort') ?? 'id_preprocessing';
        $order = $this->input->get('order') ?? 'asc';

        $allowed_sort = [
            'id_preprocessing',
            'text',
            'cleaning',
            'case_folding',
            'normalization',
            'tokenizing',
            'stopword_removal',
            'stemming'
        ];

        if (!in_array($sort, $allowed_sort)) {
            $sort = 'id_preprocessing';
        }

        $order = ($order === 'desc') ? 'desc' : 'asc';

        $config['base_url'] = base_url('PreprocessingController/index') . "?sort=$sort&order=$order";
        $config['total_rows'] = $this->PreprocessingModel->get_total_rows();
        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';

        $config['full_tag_open'] = '<nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';

        $this->pagination->initialize($config);

        $page = $this->input->get('page') ? (int) $this->input->get('page') : 0;

        $data['preprocessing'] = $this->PreprocessingModel->get_paginated_data($config['per_page'], $page, $sort, $order);
        $data['pagination'] = $this->pagination->create_links();
        $data['page_title'] = 'Preprocessing';

        $data['sort'] = $sort;
        $data['order'] = $order;
        
        $data['page'] = $page + 1;

        $this->load->view('templates/header', ['page_title' => $data['page_title']]);
        $this->load->view('PreprocessingView', $data);
        $this->load->view('templates/footer');
    }
}

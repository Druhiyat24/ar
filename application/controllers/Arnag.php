<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Arnag extends CI_Controller
{
    /**
     * Alamat program pengiriman - dipakai modal detail invoice untuk menautkan
     * PDF Surat Jalan (lihat _sj_dokumen()). Cadangan kalau sj_luar.php belum
     * ada; yang dibaca lebih dulu berkas pengaturan itu.
     *
     * ERP pakai alamat ddns karena itu TAUTAN YANG DIKLIK PEMAKAI di browser.
     * Dua alamat, dipilih menurut cara AR sendiri dibuka - lihat
     * _sj_erp_alamat().
     *
     * Knitting & WIP sebaliknya alamat LAN: yang menembaknya server AR, dan
     * server AR tidak bisa memakai nama ddns-nya sendiri (hairpin NAT -
     * lihat sj_luar.php).
     */
    const SJ_URL_ERP = array(
        'https://nag.ddns.net:8343/erp/pages/forms/',
        'http://nag.ddns.net:8080/erp/pages/forms/',
    );
    const SJ_URL_KNITTING = 'http://10.10.5.60:8888/knitting/public/index.php/';
    const SJ_URL_WIP      = 'http://10.10.5.62:8000/nds_wip/public/index.php/';

    public function __construct()
    {
        parent::__construct();
        //is_logged_in();
    }

    //Master TOP

    public function index()
    {

        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $data['title'] = 'Master TOP';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['customer'] = $this->Model_nag->cari_customer();
        $data['master_top'] = $this->Model_nag->master_top();
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/mastertop', $data);
        $this->load->view('templates/footer', $data);
    }

    public function simpan_master_top()
    {
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $status = "Active";
        $data = [
            'id_customer' => $this->input->post('customer'),
            'type'        => $this->input->post('top'),
            'top'         => $this->input->post('txtop'),
            'status'      => $status
        ];
        $this->Model_nag->simpan_master_top($data, 'tbl_master_top');
        redirect('arnag');
    }

    public function edit_master_top()
    {
        $id     = $this->input->post('id_top');
        $status = $this->input->post('status_mdl');
        $this->Model_nag->edit_master_top($id, $status);
        redirect('arnag');
    }

    public function bookinvoice()
    {
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        //
        $kode_inv = "";
        $data['kode_book_invoice'] = $this->Model_nag->get_kode_book_invoice($kode_inv);
        $data['title'] = 'Booking Invoice';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['customer'] = $this->Model_nag->cari_customer();
        $data['profit_center'] = $this->Model_nag->cari_profit_center();
        $data['book_customer'] = $this->Model_nag->cari_customer();
        $data['type'] = $this->db->get('tbl_type')->result_array();
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/bookinvoice', $data);
        $this->load->view('templates/footer', $data);
    }

    public function create_kwitansi()
    {
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $data['title'] = 'Kwitansi';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['customer'] = $this->Model_nag->cari_customer();
        $data['kode_kwt'] = $this->Model_nag->get_kode_kwt();
        $data['type'] = $this->db->get('tbl_type')->result_array();
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/create_kwitansi', $data);
        $this->load->view('templates/footer', $data);
    }

    //ubah september
    public function create_debitnote()
    {
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $data['title'] = 'Create Debit Note';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['profit_center'] = $this->Model_nag->cari_profit_center();
        $data['customer'] = $this->Model_nag->cari_customer();
        $data['data_req'] = $this->Model_nag->cari_no_req();
        $data['nm_memo'] = $this->Model_nag->cari_nm_memo();
        $data['supplier'] = $this->Model_nag->cari_supplier();
        $data['bank'] = $this->Model_nag->get_bank();
        $data['cost_center'] = $this->Model_nag->cari_cost();
        $data['coa'] = $this->Model_nag->cari_coa();
        $data['kode_alokasi'] = $this->Model_nag->get_kode_debitnote();
        $data['rate'] = $this->Model_nag->get_rate();
        $data['kode_kwt'] = $this->Model_nag->get_kode_kwt();
        $data['type'] = $this->db->get('tbl_type')->result_array();
        $data['isi_bank'] = $this->Model_nag->load_bank();
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
        // $data['nm_memo'] = $this->Model_nag->cari_nm_memo_temp();
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        // Ukuran potongan upload supporting document (ikut batas upload PHP).
        $data['dn_doc_chunk'] = $this->_dn_doc_chunk_size();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/create_debitnote', $data);
        $this->load->view('templates/footer', $data);
    }


    public function kwitansi_ar()
    {
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $data['title'] = 'Kwitansi';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['customer'] = $this->Model_nag->cari_customer();
        $data['type'] = $this->db->get('tbl_type')->result_array();
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/kwitansi_ar', $data);
        $this->load->view('templates/footer', $data);
    }

    public function loadbookinvoice($dt_dari, $dt_sampai, $id_customer, $status)
    {
        $data =  $this->Model_nag->loadbookinvoice($dt_dari, $dt_sampai, $id_customer, $status);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_credit($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        $data = $this->Model_nag->getcoa_credit($type_so,$shipp,$cust_ctg,$grade, $kode_pc);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_dp($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        $data = $this->Model_nag->getcoa_dp($type_so,$shipp,$cust_ctg,$grade, $kode_pc);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_pot($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        $data = $this->Model_nag->getcoa_pot($type_so,$shipp,$cust_ctg,$grade, $kode_pc);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_ppn($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        $data = $this->Model_nag->getcoa_ppn($type_so,$shipp,$cust_ctg,$grade, $kode_pc);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        $data = $this->Model_nag->getcoa($type_so,$shipp,$cust_ctg,$grade,$kode_pc);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_ppn4($shipp)
    {
        $data = $this->Model_nag->getcoa_ppn4($shipp);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa4($shipp)
    {
        $data = $this->Model_nag->getcoa4($shipp);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_credit2($type_so,$shipp,$cust_ctg)
    {
        $data = $this->Model_nag->getcoa_credit2($type_so,$shipp,$cust_ctg);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_dp2($type_so,$shipp,$cust_ctg)
    {
        $data = $this->Model_nag->getcoa_dp2($type_so,$shipp,$cust_ctg);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_pot2($type_so,$shipp,$cust_ctg)
    {
        $data = $this->Model_nag->getcoa_pot2($type_so,$shipp,$cust_ctg);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa_ppn2($type_so,$shipp,$cust_ctg)
    {
        $data = $this->Model_nag->getcoa_ppn2($type_so,$shipp,$cust_ctg);
        echo json_encode($data);
    }


    //ubah desember
    public function getcoa2($type_so,$shipp,$cust_ctg)
    {
        $data = $this->Model_nag->getcoa2($type_so,$shipp,$cust_ctg);
        echo json_encode($data);
    }

    //ubah desember
    public function getcoa3($cust_ctg)
    {
        $data = $this->Model_nag->getcoa3($cust_ctg);
        echo json_encode($data);
    }

    //ubah akhir
    public function getbuyer($id_cust)
    {
        $data = $this->Model_nag->getbuyer($id_cust);
        echo json_encode($data);
    }

    //ubah desember
    public function getrate($inv_date)
    {
        $data = $this->Model_nag->getrate($inv_date);
        echo json_encode($data);
    }

    //ubah desember
    public function at_debit_inv()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_debit_inv($data);
        echo json_encode(array("status" => TRUE));
    }

    //ubah desember
    public function at_pot_inv()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_pot_inv($data);
        echo json_encode(array("status" => TRUE));
    }

     //ubah desember
    public function at_dp_inv()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_dp_inv($data);
        echo json_encode(array("status" => TRUE));
    }

    //ubah desember
    public function at_credit_inv()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_credit_inv($data);
        echo json_encode(array("status" => TRUE));
    }

    //ubah desember
    public function at_credit_dpcbd()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_credit_dpcbd($data);
        echo json_encode(array("status" => TRUE));
    }

    //ubah desember
    public function at_dp_dpcbd()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_dp_dpcbd($data);
        echo json_encode(array("status" => TRUE));
    }

    //ubah desember
    public function at_ppn_inv()
    {
        $data = $this->input->post('data_table');
        $this->Model_nag->at_ppn_inv($data);
        echo json_encode(array("status" => TRUE));
    }

    //ubah desember
    public function update_coaname()
    {
        $this->Model_nag->update_coaname();
    }

    //ubah desember
    public function approval_invoice_dpcbd()
    {
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $data['title'] = 'Approval Invoice DP & CBD';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/approval_invoice_dpcbd', $data);
        $this->load->view('templates/footer', $data);
    }

    //ubah desember
    public function cari_dpcbd_invoice_post($dt_dari_inv, $dt_sampai_inv)
    {
        $data =  $this->Model_nag->cari_dpcbd_invoice_post($dt_dari_inv, $dt_sampai_inv);
        echo json_encode($data);
    }

    //ubah desember
    public function approve_invoicedp()
    {
        $id = $this->input->post('id_inv');
        $this->Model_nag->approve_invoicedp($id);
    }

    public function approve_invoicedp_second()
    {
        $id = $this->input->post('id_inv');
        $this->Model_nag->approve_invoicedp_second($id);
    }

    public function cari_dpcbd_invoice_second_approv($dt_dari_inv, $dt_sampai_inv)
    {
        $data = $this->Model_nag->cari_dpcbd_invoice_second_approv($dt_dari_inv, $dt_sampai_inv);
        echo json_encode($data);
    }

    public function first_approval_invoice_dpcbd()
    {
        if (!$this->session->userdata('username')) { redirect('auth'); }
        $data['title'] = 'First Approval Invoice DP & CBD';
        $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['profit_center'] = $this->Model_nag->cari_profit_center();
        $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/first_approval_invoice_dpcbd', $data);
        $this->load->view('templates/footer', $data);
    }

    public function get_kode_book_invoice($kode_inv)
    { {
        $data = $this->Model_nag->get_kode_book_invoice($kode_inv);
        echo json_encode($data);
    }
}

public function getType($id)
{
    $data = $this->Model_nag->getType($id);
    echo json_encode($data);
}

public function simpan_booking_invoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //Cek nomor invoice di database
    $no_invoice = $this->input->post('id_inv');
    $query = $this->db->query("SELECT no_invoice FROM tbl_book_invoice WHERE no_invoice = '$no_invoice' ");

    if ($query->num_rows() > 0) {
        ?>
        <script type="text/javascript">
            alert("Sorry..terdapat nomor invoice yang sama di database, system akan melakukan reload page");
            window.location.href = ".../../bookinvoice";
        </script>
        <?php

    } else {
            //Tidak terdapat nomor invoice yang sama, lanjut input data
        $status = "DRAFT";
        $date = date('Y-m-d');
        $created_by = $this->session->userdata('username');
        $created_dated = date('Y-m-d H:i:s');
        $data = [
            'no_invoice'   => $this->input->post('id_inv'),
            'id_customer'  => $this->input->post('id_cust'),
            'id_customer_ship' => $this->input->post('id_cust_ship') ?: $this->input->post('id_cust'),
            'shipp'        => $this->input->post('type_shipp'),
            'id_type'      => $this->input->post('type_comm'),
            'tgl_book_inv' => $date,
            'status'       => $status,
            'value'        => $this->input->post('type_val'),
            'doc_type'    => $this->input->post('type_doc'),
            'doc_number'  => $this->input->post('type_doc_number'),
            'profit_center'  => $this->input->post('mdl_pc'),
            'reff_number'  => $this->input->post('reff_num'),
            'booking_by' => $created_by,
            'booking_date'       => $created_dated
        ];
        $this->Model_nag->simpan_booking_invoice($data, 'tbl_book_invoice');
            // Simpan Log
        $activity   = "Booking invoice";
        $doc_number = $this->input->post('id_inv');
        $status     = "DRAFT";
        $this->log_booking_invoice($activity, $doc_number, $status);
            // End Simpan Log
        redirect('arnag/bookinvoice');
    }
}

public function cancel_booking_invoice()
{
    $id = $this->input->post('id_book_inv');
    $this->Model_nag->cancel_booking_invoice($id);
        // Simpan Log
    $activity   = "Cancel booking invoice";
    $doc_number = $this->input->post('book_inv_number');
    $status     = "DRAFT";
    $this->log_booking_invoice($activity, $doc_number, $status);
        // End Simpan Log
    redirect('arnag/bookinvoice');
}


/**
 * Kirim PDF invoice ke browser, disambung dengan supporting document-nya.
 *
 * Cetakan dari List Invoice ikut membawa lampirannya, sama seperti pratinjau
 * di layar Create Invoice dan cetakan Debit Note - jadi yang dikirim ke
 * customer memang satu berkas utuh.
 *
 * mPDF tidak bisa mengimpor halaman dari PDF lain, jadi hasil mPDF ditulis ke
 * berkas sementara dulu, lalu disambung library Dn_pdf_gabung (FPDI + TCPDF).
 * Kalau invoice-nya belum punya lampiran, PDF-nya dikirim langsung dari mPDF
 * tanpa singgah ke berkas sementara. Gagal menyambung tidak membatalkan
 * cetakan - invoice-nya sendiri tetap keluar.
 */
private function _inv_cetak($mpdf, $id_inv, $nama_file, $judul = '')
{
    $docs = $this->Model_nag->get_inv_docs($id_inv);
    if (!$docs) {
        $mpdf->Output($nama_file, \Mpdf\Output\Destination::INLINE);
        return;
    }

    $folder_tmp = FCPATH . 'uploads/invoice/tmp';
    if (!is_dir($folder_tmp)) {
        @mkdir($folder_tmp, 0755, true);
    }
    $tmp_inv   = $folder_tmp . '/cetak_' . (int) $id_inv . '_' . uniqid() . '.pdf';
    $tmp_hasil = $folder_tmp . '/gabung_' . (int) $id_inv . '_' . uniqid() . '.pdf';
    $mpdf->Output($tmp_inv, \Mpdf\Output\Destination::FILE);

    $kirim = $tmp_inv;
    try {
        $lampiran = array();
        foreach ($docs as $doc) {
            $lampiran[] = array(
                'path' => FCPATH . $doc['file_path'],
                'nama' => $doc['original_name'],
            );
        }
        $this->load->library('Dn_pdf_gabung');
        $this->dn_pdf_gabung->gabung($tmp_inv, $lampiran, $tmp_hasil, $judul);
        if (is_file($tmp_hasil) && filesize($tmp_hasil) > 0) {
            $kirim = $tmp_hasil;
        }
    } catch (\Exception $e) {
        log_message('error', 'Gabung PDF invoice gagal: ' . $e->getMessage());
    }

    if (is_file($kirim) && filesize($kirim) > 0) {
        while (ob_get_level()) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nama_file . '"');
        header('Content-Length: ' . filesize($kirim));
        header('X-Content-Type-Options: nosniff');
        readfile($kirim);
    }

    foreach (array($tmp_inv, $tmp_hasil) as $sampah) {
        if (is_file($sampah)) {
            @unlink($sampah);
        }
    }
    exit;
}

/**
 * Angka rekap untuk cetakan Invoice Export.
 *
 * Yang dipakai adalah angka yang berlaku di AR: tbl_invoice_pot untuk invoice
 * yang sudah tersimpan, atau angka dari layar waktu pratinjau. DP/CBD tidak
 * punya kolom di tbl_invoice_pot (sama seperti layar lama), jadi baris itu
 * diambil dari rekap booking-nya di menu Invoice EXIM.
 */
/**
 * Invoice knitting ditagihkan ke KONSUMEN-nya, bukan ke customer booking -
 * berlaku untuk pengiriman mulai 01-08-2026.
 *
 * Yang EXPORT dikecualikan: pembelinya memang perusahaan luar negeri yang
 * tercatat di booking (mis. TEEJAY MAURITIUS), bukan konsumen knitting di
 * dalam negeri - jadi "To"-nya tetap customer booking-nya.
 *
 * Mengembalikan baris invoice yang sudah disesuaikan, bukan mengubah di
 * tempat, supaya aturannya cuma ditulis sekali dan dipakai semua cetakan.
 */
private function _inv_tagih_ke_konsumen($id_inv, $inv)
{
    if (!$inv
        || strtoupper(trim((string) $inv['profit_center'])) !== 'NAK'
        || (string) $inv['sj_date'] < '2026-08-01'
        || strtolower(trim((string) (isset($inv['shipp']) ? $inv['shipp'] : ''))) === 'export') {
        return $inv;
    }

    $konsumen = $this->Model_nag->get_konsumen_invoice($id_inv);
    if ($konsumen) {
        $inv['customer'] = $konsumen['supplier'];
        $inv['alamat']   = $konsumen['alamat'];
    }
    return $inv;
}

/**
 * Bentuk dokumen export untuk satu invoice - null kalau tidak dipakai.
 *
 * Invoice EXPORT biasanya dicetak sebagai Commercial Invoice, mengikuti
 * menu Invoice EXIM. KNITTING tidak: di AR, invoice knitting (NAK)
 * dicetak dengan bentuk yang sama dengan invoice lokalnya - baik yang
 * lokal maupun yang export - karena isinya memang baris SJ knitting
 * (style, color, product item, qty) dan bukan booking Invoice EXIM.
 * Cetakan Commercial Invoice-nya sendiri tetap ada di menu Invoice EXIM.
 */
private function _cetak_export($id_inv)
{
    $cetak = $this->Model_nag->data_cetak_export($id_inv);
    if ($cetak && strtoupper(trim((string) $cetak['header']['profit_center'])) === 'NAK') {
        return null;
    }
    return $cetak;
}

/**
 * Baris invoice untuk cetakan bentuk lokal.
 *
 * Biasanya dari tbl_invoice_detail. Invoice knitting yang dibooking lewat
 * menu Invoice EXIM tidak punya baris di sana - barisnya ada di Invoice
 * Summary booking exportnya, jadi diambil dari situ dan dibentuk sama
 * supaya cetakan bentuk lokalnya tidak keluar dengan tabel kosong.
 *
 * Pemetaannya: satu baris summary = satu baris invoice. Nama warna jadi
 * kolom Color, Product Description dari Shipment Details jadi Product
 * Item, dan Extended Line Total jadi Total - angka yang sama persis
 * dengan yang dicetak Commercial Invoice-nya.
 */
private function _inv_baris_lokal($id_inv, $baris)
{
    if ($baris) {
        return $baris;
    }

    $cetak = $this->Model_nag->data_cetak_export($id_inv);
    if (!$cetak || empty($cetak['summary'])) {
        return $baris;
    }

    // Product Description & Style NO ada di Shipment Details - dipakai yang
    // pertama terisi, karena satu invoice satu produk.
    $pertama = function ($kunci) use ($cetak) {
        foreach ((array) $cetak['kirim'] as $k) {
            $isi = trim((string) (isset($k[$kunci]) ? $k[$kunci] : ''));
            if ($isi !== '') {
                return $isi;
            }
        }
        return '';
    };
    $produk = $pertama('product_description');
    $gaya   = $pertama('style_no');
    $curr   = isset($cetak['header']['curr']) ? (string) $cetak['header']['curr'] : '';

    $hasil = array();
    foreach ((array) $cetak['summary'] as $r) {
        $warna = trim((string) $r['color_name']);
        $hasil[] = array(
            'styleno'       => $gaya !== '' ? $gaya : '-',
            'product_group' => '',
            'product_item'  => $produk !== '' ? $produk : '-',
            'color'         => $warna !== '' ? $warna : '-',
            'size'          => '',
            'qty'           => number_format((float) $r['qty'], 2),
            'unit_price'    => number_format((float) $r['unit_cost'], 3),
            'disc'          => 0,
            'total_price'   => number_format((float) $r['extended'], 2),
            'uom'           => (string) $r['satuan'],
            'curr'          => $curr,
            'id_bppb'       => 0,
        );
    }
    return $hasil;
}

private function _rekap_export($cetak, $pot)
{
    $pot = is_array($pot) ? $pot : array();
    $booking = isset($cetak['pot_booking']) && is_array($cetak['pot_booking'])
        ? $cetak['pot_booking'] : array();

    $nilai = function ($sumber, $kunci) {
        return isset($sumber[$kunci])
            ? (float) str_replace(',', '', (string) $sumber[$kunci]) : 0.0;
    };
    $pakai = function ($kunci, $kunci_booking = null) use ($pot, $booking, $nilai) {
        if (isset($pot[$kunci])) {
            return $nilai($pot, $kunci);
        }
        return $nilai($booking, $kunci_booking === null ? $kunci : $kunci_booking);
    };

    return array(
        'total'    => $pakai('total'),
        'discount' => $pakai('discount'),
        'dp'       => $pakai('dp'),
        'dp_cbd'   => $pakai('dp_cbd'),
        'retur'    => $pakai('retur'),
        'twot'     => $pakai('twot'),
        'vat'      => $pakai('vat'),
        'grand'    => $pakai('grand_total'),
    );
}

/* =====================================================================
 * Edit Invoice - alurnya dibuat sama persis dengan Create Invoice:
 * layar & JS-nya memang yang sama, cuma dijalankan dalam "mode edit".
 * Endpoint lama (edit_invoice, hapus_detail_invoice_edit, dst.) tidak
 * disentuh - layar edit yang lama masih bisa dipakai lewat URL-nya.
 * ===================================================================== */

/** Layar Edit Invoice - memakai layar Create Invoice dalam mode edit. */
public function edit_invoice_v2($id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
    $id = (int) $id;
    $inv = $id ? $this->Model_nag->edit_invoice_data($id) : null;
    if (!$inv) {
        show_404();
    }

    // Invoice yang sudah FIRST APPROVED tidak boleh diubah isinya lagi -
    // layar ini cuma dipakai melengkapi supporting document, karena sesudah
    // approval kedua dokumennya memang tidak bisa ditambah lagi.
    $status = strtoupper(trim((string) $inv['header']['status']));
    $dok_saja = ($status === 'FIRST APPROVED');

    $data = $this->_data_layar_invoice($dok_saja ? 'Supporting Document' : 'Edit Invoice');
    $data['mode'] = 'edit';
    $data['id_edit'] = $id;
    $data['dok_saja'] = $dok_saja;
    $data['no_invoice_edit'] = $inv['header']['no_invoice'];

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/create_invoice', $data);
    $this->load->view('templates/footer', $data);
}

/** Isi layar Edit Invoice (kepala, baris SJ, rekap, lampiran). */
public function edit_invoice_json($id = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id = (int) $id;
    $isi = $id ? $this->Model_nag->edit_invoice_data($id) : null;
    if (!$isi) {
        echo json_encode(array('status' => FALSE, 'message' => 'Invoice not found.'));
        return;
    }

    $lampiran = array();
    foreach ($isi['lampiran'] as $d) {
        $lampiran[] = array(
            'id'     => $d['id'],
            'nama'   => $d['original_name'],
            'ukuran' => $d['file_size'],
            'url'    => base_url('arnag/lihat_inv_doc/' . $d['id']),
        );
    }
    $isi['lampiran'] = $lampiran;
    $isi['status'] = TRUE;

    echo json_encode($isi);
}

/**
 * Kepala invoice waktu diubah. Sama dengan update_invoice_header_json()
 * milik Create, bedanya: status & tanggal invoice tidak disentuh, dan
 * log-nya dicatat sebagai "Edit invoice".
 */
public function update_invoice_header_edit_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id_inv = (int) $this->input->post('id_inv');
    $no_inv = $this->input->post('inv_number1');
    if (!$id_inv) {
        echo json_encode(array('status' => FALSE, 'message' => 'Invoice not found.'));
        return;
    }

    $this->Model_nag->update_invoice_header_edit(
        $id_inv,
        $this->input->post('pph'),
        $this->input->post('id_pph'),
        $this->input->post('id_top'),
        $this->input->post('id_bank'),
        $this->input->post('type_so'),
        $this->input->post('no_coa_deb'),
        $this->input->post('nama_coa_deb'),
        $this->session->userdata('username'),
        date('Y-m-d H:i:s')
    );

    $this->log_booking_invoice('Edit invoice', $no_inv, 'POST');

    echo json_encode(array('status' => TRUE));
}

/**
 * Bersihkan isi invoice sebelum ditulis ulang.
 *
 * Baris & rekapnya diarsipkan dulu ke tabel _edit (sama seperti layar edit
 * lama), SJ-nya dibebaskan lewat lepas_sj_invoice() - yang membebaskan
 * garment maupun knitting berdasarkan daftar barisnya sendiri - lalu baris
 * detail & rekapnya dihapus, termasuk tabel knitting yang dulu terlewat.
 */
public function edit_hapus_detail_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id = (int) $this->input->post('id_book_invoice');
    $inv = $id ? $this->Model_nag->getType($id) : null;
    if (!$inv) {
        echo json_encode(array('status' => FALSE, 'message' => 'Invoice not found.'));
        return;
    }

    $hasil = $this->Model_nag->edit_bersihkan_invoice($id, $this->session->userdata('username'));

    echo json_encode(array('status' => TRUE, 'sj' => $hasil['sj'], 'baris' => $hasil['baris']));
}

/**
 * Tulis ulang baris SJ invoice yang sedang diubah.
 *
 * Bentuk kirimannya sama dengan simpan_invoice_detail/ milik Create; yang
 * berbeda cuma penanda log-nya: "Edit Invoice", bukan "Create Invoice".
 */
public function edit_simpan_detail_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_edit(is_array($data) ? $data : array(),
        $this->session->userdata('username'));

    echo json_encode(array('status' => TRUE));
}

/**
 * Isi modal detail invoice di List Invoice (satu permintaan untuk semuanya).
 *
 * Endpoint lama cari_inv_detail/ & cari_inv_pot/ tidak disentuh - layar lain
 * (Kartu AR, Reverse, dsb.) masih memakainya. Yang ini khusus modal baru:
 * kepala invoice, baris SJ, rekap angka, dan lampirannya sekaligus.
 */
public function inv_detail_json($id = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id = (int) $id;
    $header = $id ? $this->Model_nag->inv_detail_header($id) : null;
    if (!$header) {
        echo json_encode(array('status' => FALSE, 'message' => 'Invoice not found - please refresh the list.'));
        return;
    }

    $pot = $this->Model_nag->cari_inv_pot($id);

    // Lampiran dibuka lewat lihat_inv_doc/ (bukan path file langsung) supaya
    // berkasnya tetap di balik pemeriksaan sesi.
    // (SJ-nya menyusul di bawah - itu tautan luar, bukan lampiran.)
    $lampiran = array();
    foreach ($this->Model_nag->get_inv_docs($id) as $d) {
        $lampiran[] = array(
            'id'     => $d['id'],
            'nama'   => $d['original_name'],
            'ukuran' => $d['file_size'],
            'oleh'   => $d['uploaded_by'],
            'url'    => base_url('arnag/lihat_inv_doc/' . $d['id']),
        );
    }

    echo json_encode(array(
        'status'    => TRUE,
        'header'    => $header,
        'baris'     => $this->Model_nag->cari_inv_detail($id),
        'pot'       => $pot ? $pot[0] : null,
        // Uang muka yang memotong invoice ini - dari PI mana, DP atau
        // Advance, berapa. Penyetuju kedua perlu melihatnya di sini.
        'uang_muka' => $this->Model_nag->alokasi_pi_invoice($id),
        'lampiran'  => $lampiran,
        'sj_dok'    => $this->_sj_dokumen($id),
    ));
}

/**
 * Jurnal yang akan terbentuk kalau invoice ini di-approve kedua.
 *
 * Dipakai tab Journal di modal detail, dan cuma dibuka dari layar Second
 * Approval - isinya sekadar pratinjau, tidak menulis apa pun.
 */
public function jurnal_pratinjau_json($id = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $baris = $this->Model_nag->jurnal_pratinjau($id);

    // Mata uang invoicenya - dibaca dari baris pertama, sama seperti judul
    // kolom Total di layarnya.
    $curr_inv = '';
    foreach ($baris as $b) {
        $curr_inv = strtoupper(trim((string) (isset($b['curr']) ? $b['curr'] : '')));
        break;
    }

    $debit = 0;
    $credit = 0;
    $debit_idr = 0;
    $credit_idr = 0;
    foreach ($baris as $b) {
        $c = strtoupper(trim((string) (isset($b['curr']) ? $b['curr'] : '')));
        // Kolom mata uang asing cuma menjumlah baris yang memang mata uang
        // itu. Baris selisih kurs uang muka ditulis dalam rupiah, jadi kalau
        // ikut dijumlah, total dolarnya jadi angka campuran yang tidak berarti
        // - dan totalnya kelihatan tidak seimbang padahal jurnalnya benar.
        if ($curr_inv === '' || $c === $curr_inv) {
            $debit  += (float) $b['debit'];
            $credit += (float) $b['credit'];
        }
        $debit_idr  += (float) $b['debit_idr'];
        $credit_idr += (float) $b['credit_idr'];
    }

    echo json_encode(array(
        'status'     => TRUE,
        'baris'      => $baris,
        'debit'      => $debit,
        'credit'     => $credit,
        'debit_idr'  => $debit_idr,
        'credit_idr' => $credit_idr,
    ));
}

/**
 * Tautan PDF Surat Jalan di program pengiriman.
 *
 * Ini BUKAN supporting document: berkasnya tidak diunggah ke sini, tidak
 * dihitung sebagai lampiran, dan tidak ikut digabung ke PDF invoice. Modal
 * detail cuma menampilkan tautannya supaya SJ-nya bisa dibuka tanpa pindah
 * aplikasi.
 *
 * Alamatnya ikut jenis nomor internal SJ-nya:
 *   FG/OUT                 -> cetaksj_fg.php?mode=Out&noid={no SJ}   (ERP)
 *   GACC/OUT               -> pdfDO.php?mode=Out&noid={no SJ}        (ERP)
 *   GEN/WIP/SCR/SPCK/OUT   -> cetaksj.php?mode=Out&noid={no SJ}      (ERP)
 *   GK/OUT                 -> lewat AR: lihat_sj_material/{id whs_bppb_h}
 *   OFC/OUT (knitting)     -> lewat AR: lihat_sj_knitting/{id pengeluaran}
 *
 * Dua yang terakhir cetakannya dijaga login, jadi AR yang mengambilkannya
 * (lihat _sj_cetakan). Jenis di luar daftar itu tetap ditampilkan, tapi tanpa
 * tautan - lebih baik mati daripada membuka halaman cetak yang salah.
 */
private function _sj_dokumen($id)
{
    $hasil = array();
    $baris = $this->Model_nag->inv_sj_dokumen($id);

    // SJ material (GK/OUT) dicetak nds_wip dengan id baris whs_bppb_h, bukan
    // nomornya - id-nya dicari sekalian untuk seluruh baris invoice ini.
    $gk = array();
    foreach ($baris as $r) {
        $no = strtoupper(trim((string) $r['shipp_number']));
        if (strpos($no, 'GK/OUT') === 0) { $gk[] = $no; }
    }
    $idMaterial = $gk ? $this->Model_nag->id_material_sj($gk) : array();

    foreach ($baris as $r) {
        $intern = strtoupper(trim((string) $r['shipp_number']));
        $sj     = trim((string) $r['bppb_number']);
        $jenis  = preg_match('~^([A-Z]+)/OUT~', $intern, $m) ? $m[1] : '';

        $url = '';
        if ($jenis === 'OFC') {
            // Knitting: yang dipakai id pengeluarannya (official_out_h),
            // bukan nomor SJ-nya - itu yang diminta halaman cetaknya.
            //
            // Halaman cetaknya dijaga login dan cookie sesinya samesite=lax,
            // jadi kalau ditaruh langsung di iframe yang keluar malah halaman
            // login. Yang dipakai layar alamat AR sendiri (lihat_sj_knitting),
            // yang mengambilkan PDF-nya dengan akun layanan.
            if ((int) $r['id_bppb']) {
                $url = base_url('arnag/lihat_sj_knitting/' . (int) $r['id_bppb']);
            }
        } elseif ($jenis === 'GK') {
            // Material: cetakannya pindah ke nds_wip dan ikut dijaga login,
            // jadi lewat AR juga - id-nya id baris whs_bppb_h.
            if (isset($idMaterial[$intern])) {
                $url = base_url('arnag/lihat_sj_material/' . $idMaterial[$intern]);
            }
        } elseif ($sj !== '') {
            // Daftarnya sengaja ditulis satu per satu: jenis yang belum
            // dikenal lebih baik tanpa tautan daripada menebak halaman
            // cetak yang salah.
            $cetakan = array(
                'FG'   => 'cetaksj_fg.php',
                'GACC' => 'pdfDO.php',
                'GEN'  => 'cetaksj.php',
                'WIP'  => 'cetaksj.php',
                'SCR'  => 'cetaksj.php',
                'SPCK' => 'cetaksj.php',
            );
            if (isset($cetakan[$jenis])) {
                $url = $this->_sj_erp_alamat() . $cetakan[$jenis] . '?mode=Out&noid=' . rawurlencode($sj);
            }
        }

        $hasil[] = array(
            'sj'     => $sj !== '' ? $sj : $intern,
            'intern' => $intern,
            'jenis'  => $jenis,
            'so'     => trim((string) $r['so_number']),
            'url'    => $url,
        );
    }

    return $hasil;
}

/* =========================================================================
 * Cetakan Surat Jalan dari program lain (modal detail invoice)
 *
 * Dua program ini halaman cetaknya dijaga login dan cookie sesinya
 * samesite=lax - cookie itu tidak pernah ikut terkirim dari iframe lintas
 * origin, jadi kalau ditaruh langsung di modal yang muncul halaman login.
 * Karena itu AR yang mengambilkan PDF-nya dengan akun layanan (lihat
 * application/config/sj_luar.php), lalu mengalirkannya dari alamat AR
 * sendiri - satu origin, tidak ada urusan cookie lagi.
 *
 *   knitting  OFC/OUT  -> delivery/{id pengeluaran}/print
 *   wip       GK/OUT   -> out-material/print-pdf-outmaterial/{id whs_bppb_h}
 *
 * SJ garment lain (FG/OUT, GACC/OUT, ...) tidak lewat sini: halaman cetaknya
 * memang terbuka dan sudah langsung mengembalikan PDF.
 * ====================================================================== */

/**
 * Alamat halaman cetak SJ di ERP, dipilih menurut cara AR sendiri dibuka.
 *
 * Cetakan ini TIDAK lewat AR - alamatnya langsung dipasang di <iframe> pada
 * modal detail invoice (inv_detail_lihat_sj). Karena itu skemanya WAJIB ikut
 * halaman AR: iframe http di dalam halaman https diblokir browser sebagai
 * mixed content, tanpa pesan apa pun selain kotak kosong. Itu yang terjadi
 * sejak AR pindah ke https://nag.ddns.net:8243/ar - jadi alamat https-nya
 * bukan cuma supaya tembus dari luar, tapi supaya tautannya hidup lagi.
 *
 * Sebaliknya waktu AR dibuka http (lokal), yang dipakai alamat http - tidak
 * ada gunanya memunculkan peringatan sertifikat di situ.
 *
 * Daftarnya boleh ditimpa lewat sj_luar.php atau environment SJ_ERP_URL
 * (dipisah titik koma). Kalau tidak ada yang skemanya cocok, yang pertama
 * yang dipakai - lebih baik satu peringatan sertifikat daripada tidak ada
 * tautan sama sekali.
 */
private function _sj_erp_alamat()
{
    $env = getenv('SJ_ERP_URL');
    if ($env !== FALSE && trim($env) !== '') {
        $daftar = explode(';', trim($env));
    } else {
        // fail_gracefully: berkas pengaturannya belum ada = pakai bawaan.
        $this->config->load('sj_luar', TRUE, TRUE);
        $daftar = $this->config->item('sj_erp_url', 'sj_luar');
        if ($daftar === NULL || $daftar === '') {
            $daftar = self::SJ_URL_ERP;
        }
        if (!is_array($daftar)) {
            $daftar = explode(';', (string) $daftar);
        }
    }

    $rapi = array();
    foreach ($daftar as $u) {
        $u = trim((string) $u);
        if ($u !== '') {
            $rapi[] = rtrim($u, '/') . '/';
        }
    }
    if (!$rapi) {
        $rapi = array(rtrim(self::SJ_URL_ERP[0], '/') . '/');
    }

    // X-Forwarded-Proto ikut dilihat: kalau suatu saat 8243 jadi proxy, PHP
    // di belakangnya melihat http padahal browsernya https.
    $aman = (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])
            && strcasecmp(trim($_SERVER['HTTP_X_FORWARDED_PROTO']), 'https') === 0)
        || stripos((string) base_url(), 'https://') === 0;

    foreach ($rapi as $u) {
        if ($aman === (stripos($u, 'https://') === 0)) {
            return $u;
        }
    }
    return $rapi[0];
}

/**
 * Keterangan satu program: nama pengaturannya, halaman login & nama kotak
 * user-nya - dua aplikasi ini Laravel, tapi form login-nya tidak sama.
 */
private function _sj_app($app)
{
    $daftar = array(
        'knitting' => array(
            'cfg'    => 'sj_knitting',
            'login'  => '',              // halaman login = akar aplikasinya
            'kirim'  => 'actionlogin',
            'kolom'  => 'email',         // kotak user-nya bernama email
            'bawaan' => self::SJ_URL_KNITTING,
        ),
        'wip' => array(
            'cfg'    => 'sj_wip',
            'login'  => 'login',
            'kirim'  => 'login',
            'kolom'  => 'username',
            'bawaan' => self::SJ_URL_WIP,
        ),
    );

    return isset($daftar[$app]) ? $daftar[$app] : null;
}

/** Satu nilai pengaturan akun layanan (environment lebih dulu). */
private function _sj_cfg($app, $nama)
{
    $set = $this->_sj_app($app);
    if (!$set) {
        return '';
    }

    $env = getenv(strtoupper($set['cfg']) . '_' . strtoupper($nama));
    if ($env !== FALSE && trim($env) !== '') {
        return trim($env);
    }

    // fail_gracefully: kalau berkas pengaturannya belum ada, yang dipakai
    // bawaan di bawah - bukan error 500 di tengah layar.
    $this->config->load('sj_luar', TRUE, TRUE);
    $isi = $this->config->item($set['cfg'] . '_' . $nama, 'sj_luar');
    if ($isi !== NULL && trim((string) $isi) !== '') {
        return trim((string) $isi);
    }

    return $nama === 'url' ? $set['bawaan'] : '';
}

/** Ambil satu alamat, sesinya disimpan di cookie jar. */
private function _sj_minta($alamat, $jar, $post = null)
{
    $ch = curl_init($alamat);
    curl_setopt_array($ch, array(
        CURLOPT_RETURNTRANSFER => TRUE,
        CURLOPT_FOLLOWLOCATION => TRUE,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => 25,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_USERAGENT      => 'AR-NAG/1.0 (+invoice detail)',
    ));
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }

    $isi  = curl_exec($ch);
    $hasil = array(
        'isi'   => $isi === FALSE ? '' : $isi,
        'kode'  => (int) curl_getinfo($ch, CURLINFO_HTTP_CODE),
        'tipe'  => (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE),
        'salah' => $isi === FALSE ? curl_error($ch) : '',
    );
    curl_close($ch);

    return $hasil;
}

/** Isi balasannya PDF atau bukan (halaman login pasti bukan). */
private function _sj_pdf($r)
{
    return $r['kode'] === 200
        && (strpos(strtolower($r['tipe']), 'application/pdf') !== FALSE
            || substr($r['isi'], 0, 4) === '%PDF');
}

/** Token CSRF dari halaman login Laravel-nya. */
private function _sj_token($html)
{
    if (preg_match('~name="_token"[^>]*value="([^"]+)"~i', $html, $m)) {
        return $m[1];
    }
    if (preg_match('~value="([^"]+)"[^>]*name="_token"~i', $html, $m)) {
        return $m[1];
    }
    return '';
}

/** Login ke program itu - TRUE kalau berhasil, kalau tidak pesannya. */
private function _sj_login($app, $jar)
{
    $set   = $this->_sj_app($app);
    $dasar = rtrim($this->_sj_cfg($app, 'url'), '/') . '/';
    $user  = $this->_sj_cfg($app, 'user');
    $sandi = $this->_sj_cfg($app, 'pass');

    $halaman = $this->_sj_minta($dasar . $set['login'], $jar);
    if ($halaman['salah'] !== '') {
        return 'The delivery system could not be reached (' . $halaman['salah'] . ').';
    }
    $token = $this->_sj_token($halaman['isi']);
    if ($token === '') {
        return 'The login form of the delivery system could not be read.';
    }

    $masuk = $this->_sj_minta($dasar . $set['kirim'], $jar, array(
        '_token'      => $token,
        $set['kolom'] => $user,
        'password'    => $sandi,
    ));
    if ($masuk['salah'] !== '') {
        return 'The delivery system could not be reached (' . $masuk['salah'] . ').';
    }
    // Gagal login: dikembalikan ke halaman login, jadi kotak sandinya ada lagi.
    if (stripos($masuk['isi'], 'name="password"') !== FALSE
        || stripos($masuk['isi'], "name='password'") !== FALSE) {
        return 'The service account for the delivery system was rejected - please check '
            . 'application/config/sj_luar.php.';
    }

    return TRUE;
}

/** Ambil satu cetakan: sesi lama dipakai ulang, login cuma kalau perlu. */
private function _sj_cetakan($app, $ruas)
{
    $set = $this->_sj_app($app);
    if (!$set) {
        return array('ok' => FALSE, 'pesan' => 'Unknown delivery system.');
    }
    if (!function_exists('curl_init')) {
        return array('ok' => FALSE, 'pesan' => 'PHP cURL is not enabled on this server, so AR '
            . 'cannot fetch the delivery note.');
    }
    if ($this->_sj_cfg($app, 'user') === '' || $this->_sj_cfg($app, 'pass') === '') {
        return array('ok' => FALSE, 'pesan' => 'The service account for the delivery system is '
            . 'not filled in yet (application/config/sj_luar.php).');
    }

    $jar    = APPPATH . 'cache/' . $set['cfg'] . '.cookie';
    $alamat = $this->_sj_alamat($app, $ruas);

    // Sesi sebelumnya dicoba dulu - kalau masih hidup, tidak perlu login lagi.
    $r = $this->_sj_minta($alamat, $jar);
    if (!$this->_sj_pdf($r)) {
        $masuk = $this->_sj_login($app, $jar);
        if ($masuk !== TRUE) {
            return array('ok' => FALSE, 'pesan' => $masuk);
        }
        $r = $this->_sj_minta($alamat, $jar);
    }

    if (!$this->_sj_pdf($r)) {
        return array('ok' => FALSE, 'pesan' => $r['salah'] !== ''
            ? 'The delivery system could not be reached (' . $r['salah'] . ').'
            : 'The delivery system did not return a PDF for this SJ (HTTP ' . $r['kode'] . ').');
    }

    return array('ok' => TRUE, 'pdf' => $r['isi']);
}

/** Alamat cetakan di program aslinya. */
private function _sj_alamat($app, $ruas)
{
    return rtrim($this->_sj_cfg($app, 'url'), '/') . '/' . ltrim($ruas, '/');
}

/**
 * Alirkan cetakan SJ knitting (OFC/OUT) ke layar.
 *
 * Yang boleh diambilkan cuma SJ yang memang dipakai invoice di sini - supaya
 * endpoint ini tidak jadi pintu untuk membuka seluruh pengeluaran knitting.
 */
public function lihat_sj_knitting($id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $id = (int) $id;
    if (!$id || !$this->Model_nag->sj_knitting_dipakai($id)) {
        show_404();
    }

    $this->_sj_alirkan('knitting', 'delivery/' . $id . '/print', 'SJ-KNIT-' . $id);
}

/**
 * Alirkan cetakan SJ material (GK/OUT) dari nds_wip ke layar.
 *
 * id-nya id whs_bppb_h - lihat Model_nag::id_material_sj(). Penjaganya sama:
 * hanya SJ yang dipakai invoice di sini.
 */
public function lihat_sj_material($id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $id = (int) $id;
    if (!$id || !$this->Model_nag->sj_material_dipakai($id)) {
        show_404();
    }

    $this->_sj_alirkan('wip', 'out-material/print-pdf-outmaterial/' . $id, 'SJ-GK-' . $id);
}

/** Ambil cetakannya lalu kirim ke layar - kalau gagal, halaman keterangan. */
private function _sj_alirkan($app, $ruas, $nama)
{
    $hasil = $this->_sj_cetakan($app, $ruas);
    if (!$hasil['ok']) {
        $this->_sj_gagal($hasil['pesan'], $this->_sj_alamat($app, $ruas));
        return;
    }

    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: application/pdf');
    header('Content-Length: ' . strlen($hasil['pdf']));
    header('Content-Disposition: inline; filename="' . $nama . '.pdf"');
    header('X-Content-Type-Options: nosniff');
    echo $hasil['pdf'];
    exit;
}

/** Halaman kecil kalau cetakannya gagal diambil - tampil di dalam iframe. */
private function _sj_gagal($pesan, $alamat)
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Delivery note</title><style>'
        . 'body{margin:0;padding:28px;font-family:"Segoe UI",Arial,sans-serif;background:#f8fafc;color:#334155}'
        . '.kotak{max-width:520px;margin:0 auto;padding:22px 24px;background:#fff;border:1px solid #e2e8f0;'
        . 'border-radius:12px}h1{margin:0 0 8px;font-size:15px;color:#0f172a}'
        . 'p{margin:0 0 14px;font-size:13px;line-height:1.6}'
        . 'a{display:inline-block;padding:8px 14px;border-radius:8px;background:#2c5282;color:#fff;'
        . 'font-size:13px;text-decoration:none}</style></head><body><div class="kotak">'
        . '<h1>The delivery note could not be loaded</h1>'
        . '<p>' . html_escape($pesan) . '</p>'
        . '<a href="' . html_escape($alamat) . '" target="_blank" rel="noopener">'
        . 'Open it in the delivery system</a></div></body></html>';
    exit;
}

/**
 * User yang boleh membatalkan invoice.
 *
 * Dulu daftarnya ditulis langsung di layar List Invoice (tombolnya dimatikan
 * untuk user lain) dan tidak ada pemeriksaan apa pun di sisi server. Sekarang
 * dipusatkan di sini supaya layar & endpoint-nya tidak bisa beda - isinya
 * tetap sama dengan daftar yang dulu dipakai.
 */
public function boleh_cancel_invoice($username = null)
{
    $username = strtolower(trim((string) ($username !== null
        ? $username : $this->session->userdata('username'))));
    return in_array($username, array(
        'willy', 'frisca', 'hady', 'hadi', 'jefri', 'ramon', 'lukman', 'putrie',
    ), true);
}

/**
 * Cancel invoice lewat AJAX - balasannya JSON, bukan redirect.
 *
 * Prosesnya sama persis dengan cancel_invoice() (dua-duanya memakai
 * _jalankan_cancel_invoice), bedanya layar bisa menampilkan hasilnya di
 * SweetAlert: nomornya, statusnya yang kembali DRAFT, dan berapa SJ yang
 * bebas lagi. Statusnya dibaca ULANG dari database sesudah prosesnya jalan,
 * jadi yang dilaporkan memang keadaan sebenarnya - bukan sekadar "terkirim".
 */
public function cancel_invoice_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'pesan' => 'Session expired, please log in again.'));
        return;
    }
    if (!$this->boleh_cancel_invoice()) {
        echo json_encode(array('status' => FALSE,
            'pesan' => 'Your user is not allowed to cancel invoices. Please ask the finance admin.'));
        return;
    }

    $id = (int) $this->input->post('id_book_inv');
    $inv = $id ? $this->Model_nag->getType($id) : null;
    if (!$inv) {
        echo json_encode(array('status' => FALSE, 'pesan' => 'Invoice not found - please refresh the list.'));
        return;
    }

    // Yang boleh dibatalkan dari sini cuma yang masih POST - begitu sudah
    // disetujui, pembatalannya lewat jalur approval.
    $status_lama = $this->Model_nag->status_book_invoice($id);
    if (strtoupper(trim($status_lama)) !== 'POST') {
        echo json_encode(array('status' => FALSE,
            'pesan' => 'Only invoices with status POST can be cancelled. This one is <b>'
                . htmlspecialchars($status_lama, ENT_QUOTES, 'UTF-8') . '</b>.'));
        return;
    }

    // Apa pun yang sempat tercetak selama pembatalan - peringatan PHP,
    // potongan halaman error - ditangkap di sini. Kalau dibiarkan, tulisan itu
    // menempel di depan JSON-nya: browser tidak bisa lagi membaca balasannya,
    // dan pembatalan yang sebenarnya berhasil pun terlihat gagal.
    ob_start();
    $hasil = $this->_jalankan_cancel_invoice($id);
    $status_baru = $this->Model_nag->status_book_invoice($id);
    $bocor = (string) ob_get_clean();
    $jadi_draft = strtoupper(trim($status_baru)) === 'DRAFT';

    echo json_encode(array(
        'status'      => $jadi_draft,
        'no_invoice'  => $inv->no_invoice,
        'status_lama' => $status_lama,
        'status_baru' => $status_baru,
        'baris'       => $hasil['baris'],
        'sj'          => $hasil['sj'],
        'catatan'     => $this->_ringkas_bocor($bocor),
        'pesan'       => $jadi_draft ? ''
            : 'The invoice status is still ' . htmlspecialchars($status_baru, ENT_QUOTES, 'UTF-8')
              . ' - please check it again.',
    ));
}

/**
 * Tulisan liar yang sempat tercetak selama proses, dipendekkan supaya layak
 * ditempel di balasan JSON.
 *
 * Isinya biasanya peringatan PHP lengkap dengan tag HTML dan jalur berkas -
 * yang berguna cuma kalimat pertamanya, jadi tagnya dibuang dan sisanya
 * dipotong.
 */
private function _ringkas_bocor($teks)
{
    $bersih = trim(preg_replace('/\s+/', ' ', strip_tags((string) $teks)));
    if ($bersih === '') { return ''; }
    return (strlen($bersih) > 300) ? (substr($bersih, 0, 300) . ' ...') : $bersih;
}

public function cancel_invoice()
{
    $id = $this->input->post('id_book_inv');
    $this->_jalankan_cancel_invoice($id);
    redirect('arnag/listinvoice');
}

/**
 * Isi proses Cancel - dipakai bareng oleh cancel_invoice() (form lama) dan
 * cancel_invoice_json() (SweetAlert di List Invoice), supaya keduanya tidak
 * mungkin berbeda perilaku.
 */
private function _jalankan_cancel_invoice($id)
{
    $inv_info = $this->Model_nag->getType($id);
    // Ambil daftar FG/OUT (id_bppb + shipp_number + so_number + product_item) dulu
    // sebelum detail-nya dihapus, biar bisa dicatat per baris di log. Cek dua-duanya
    // (NAG di tbl_invoice_detail, NAK di tbl_invoice_detail_knitting) - yang ada
    // datanya cuma salah satu.
    $detail_rows = $this->db->query("
        SELECT DISTINCT id_bppb, shipp_number, so_number, product_item FROM tbl_invoice_detail WHERE id_book_invoice = '$id'
        UNION
        SELECT DISTINCT id_bppb, shipp_number, so_number, product_item FROM tbl_invoice_detail_knitting WHERE id_book_invoice = '$id'
    ")->result();

    // Ambil qty/price/total lama di bppb dulu (sebelum dikosongkan oleh update_bppb()),
    // supaya perubahannya ke-log lengkap. Nilai fallback (yang berlaku efektif begitu
    // kolom *_invoice dikosongkan) diambil dari bppb.qty & so_det.price (via id_so_det).
    $old_map = [];
    $fallback_map = [];
    if (!empty($detail_rows)) {
        $ids = array_map(function ($d) {
            return "'" . $d->id_bppb . "'";
        }, $detail_rows);
        $id_list = implode(',', $ids);
        $db_nag = $this->load->database('db_nag', TRUE);

        $bppb_rows = $db_nag->query("SELECT id, qty_invoice, price_invoice, total_invoice FROM bppb WHERE id IN ($id_list)")->result();
        foreach ($bppb_rows as $b) {
            $old_map[$b->id] = $b;
        }

        $fallback_rows = $db_nag->query("
            SELECT c.id AS id_bppb, c.qty, ROUND(b.price, 4) AS price
            FROM bppb c INNER JOIN so_det b ON b.id = c.id_so_det
            WHERE c.id IN ($id_list)
        ")->result();
        foreach ($fallback_rows as $f) {
            $fallback_map[$f->id_bppb] = $f;
        }
    }

    $this->Model_nag->update_bppb($id);
    $this->Model_nag->copy_invoice($id);
    $this->Model_nag->copy_pot($id);
    $this->Model_nag->copy_detail($id);
    // Pembebasan SJ yang tidak bergantung pada penanda: dibaca dari daftar
    // baris invoice-nya sendiri, jadi baris yang penandanya sempat gagal
    // tertulis ikut bebas lagi. Harus dijalankan sebelum detailnya dihapus.
    $sj = $this->Model_nag->lepas_sj_invoice($id);
    $this->Model_nag->cancel_invoice($id);
    $this->Model_nag->delete_pot($id);
    $this->Model_nag->delete_detail($id);
    // Uang mukanya ikut dilepas. Cancel di sini mengembalikan bookingnya ke
    // DRAFT dan menghapus seluruh isinya, jadi kalau catatan pemakaian uang
    // muka ditinggal, uangnya tertahan di invoice yang sudah tidak ada.
    $this->Model_nag->lepas_alokasi_pi($id);

        // Simpan Log Perubahan Data (dashboard) - 1 baris per FG/OUT kalau ada,
        // fallback 1 baris ringkasan invoice kalau tidak ada detail.
    if ($inv_info) {
        $created_by = $this->session->userdata('username');
        if (!empty($detail_rows)) {
            foreach ($detail_rows as $d) {
                $old   = isset($old_map[$d->id_bppb]) ? $old_map[$d->id_bppb] : null;
                $fb    = isset($fallback_map[$d->id_bppb]) ? $fallback_map[$d->id_bppb] : null;
                $qty_new   = $fb ? $fb->qty : null;
                $price_new = $fb ? $fb->price : null;
                $total_new = ($qty_new !== null && $price_new !== null) ? ($qty_new * $price_new) : null;

                $this->Model_nag->log_data_change($inv_info->no_invoice, 'bppb', 'Cancel Invoice', $inv_info->profit_center, $created_by, 'price_invoice', [
                    'qty_old'   => $old ? $old->qty_invoice : null,
                    'qty_new'   => $qty_new,
                    'price_old' => $old ? $old->price_invoice : null,
                    'price_new' => $price_new,
                    'total_old' => $old ? $old->total_invoice : null,
                    'total_new' => $total_new,
                ], $d->shipp_number, $d->so_number, $d->product_item);
            }
        } else {
            $this->Model_nag->log_data_change($inv_info->no_invoice, 'tbl_book_invoice', 'Cancel Invoice', $inv_info->profit_center, $created_by);
        }
    }

    return array('info' => $inv_info, 'sj' => $sj, 'baris' => count($detail_rows));
}


public function update_booking_invoice()
{
    $id          = $this->input->post('id_book_inv');
    $doc_number  = $this->input->post('doc_number_mdl');
    $id_type     = $this->input->post('type_mdl');
    $doc_type    = $this->input->post('docum_type');
    $amount     = $this->input->post('amount');
    $no_invoice     = $this->input->post('no_inv');
    $id_customer     = $this->input->post('cust_mdl');
    $id_customer_ship = $this->input->post('cust_ship_mdl') ?: $id_customer;
    $profit_center     = $this->input->post('pc_mdl');
    $shipp     = $this->input->post('shipp_mdl');
    $this->Model_nag->edit_booking_invoice($id, $doc_number, $id_type, $doc_type, $amount, $no_invoice, $id_customer, $profit_center, $shipp, $id_customer_ship);
    // redirect('arnag/bookinvoice');
    echo json_encode(['status' => 'ok']);
}

// Ubah Billed To pada booking invoice yang statusnya sudah diproses (bukan DRAFT) —
// khusus user 'lukman', untuk kasus koreksi setelah proses jalan
public function update_billed_to_processed()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']); return;
    }
    if ($this->session->userdata('username') !== 'lukman') {
        echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']); return;
    }

    $id          = $this->input->post('id_book_inv_bt');
    $id_customer = $this->input->post('cust_bt');
    $no_invoice  = $this->input->post('no_inv_bt');

    if (!$id || !$id_customer) {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']); return;
    }

    $this->Model_nag->update_billed_to($id, $id_customer);

    // Simpan Log
    $activity = 'Edit Billed To (invoice sudah diproses)';
    $this->log_booking_invoice($activity, $no_invoice, 'Billed To diubah ke id_customer=' . $id_customer);

    echo json_encode(['status' => 'ok']);
}

public function log_booking_invoice($activity, $doc_number, $status)
{
    $nama          = $this->session->userdata('username');
    $tanggal_input = date('Y-m-d');
    $tanggal_doc   = date('Y-m-d');
        //
    $data = [
        'nama'          => $nama,
        'activity'      => $activity,
        'tanggal_input' => $tanggal_input,
        'doc_number'    => $doc_number,
        'tanggal_doc'   => $tanggal_doc,
        'keterangan'    => $status

    ];
    $this->Model_nag->log_booking_invoice($data, 'tbl_log');
}

    //Create Invoice

/**
 * Create Invoice - satu layar untuk garment (NAG) dan knitting (NAK).
 *
 * Menggantikan dua layar terpisah createinvoice() & createinvoice_knitting().
 * Bisa disatukan karena: Other Charge sudah tidak dipakai lagi, dan nilai
 * shipment knitting sekarang sama dengan nilai billing-nya (lihat
 * Model_nag::cari_sj_knitting - qty/harga kedua sisi diambil dari kolom yang
 * sama). Jadi cukup satu set angka di layar.
 *
 * Penyimpanannya TIDAK berubah: tetap menembak endpoint yang sama dengan isi
 * payload yang sama, termasuk tabel khusus knitting
 * (tbl_invoice_detail_knitting & tbl_invoice_pot_knitting).
 *
 * Dua layar lama sengaja dibiarkan apa adanya sebagai pembanding.
 */
/**
 * Bahan layar Create/Edit Invoice - dua-duanya memakai view yang sama, jadi
 * datanya juga disiapkan di satu tempat.
 */
private function _data_layar_invoice($judul)
{
    $data['title'] = $judul;
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['isi_pph'] = $this->Model_nag->get_pph_list();
    $data['buyer'] = $this->Model_nag->cari_buyer();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';

    // Daftar profit center (nama lengkapnya) untuk filter di modal Add Book Inv.
    $data['profit_center'] = $this->Model_nag->cari_profit_center();

    // Ukuran potongan upload supporting document (dipakai JS di view).
    $data['inv_doc_chunk'] = $this->_dn_doc_chunk_size();

    return $data;
}

public function create_invoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Create Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['isi_pph'] = $this->Model_nag->get_pph_list();
    $data['buyer'] = $this->Model_nag->cari_buyer();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';

    // Daftar profit center (nama lengkapnya) untuk filter di modal Add Book Inv.
    $data['profit_center'] = $this->Model_nag->cari_profit_center();

    // Ukuran potongan upload supporting document (dipakai JS di view).
    $data['inv_doc_chunk'] = $this->_dn_doc_chunk_size();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/create_invoice', $data);
    $this->load->view('templates/footer', $data);
    // Sisa baris sementara dari layar sebelumnya dibuang - tabel temp dipakai
    // bersama oleh semua layar Create Invoice.
    $this->delete_invoice_detail_temporary();
}

/* ===================== Supporting document Create Invoice =================
 * Alurnya sama persis dengan supporting document Debit Note (upload_dn_doc):
 * file dikirim per potongan, disambung di uploads/invoice/tmp, lalu dipindah
 * ke uploads/invoice/<tahun>/<bulan>/ dengan nama acak. Pemeriksa isi file
 * (_dn_doc_isi_cocok) dan penghitung ukuran potongan (_dn_doc_chunk_size)
 * dipakai bersama - keduanya tidak khusus Debit Note.
 * ======================================================================== */

private function _inv_doc_json($status, $pesan = '', $tambahan = array())
{
    echo json_encode(array_merge(array('status' => $status, 'message' => $pesan), $tambahan));
}

public function upload_inv_doc()
{
    if (!$this->session->userdata('username')) {
        return $this->_inv_doc_json(false, 'Session expired, please log in again.');
    }
    // Request yang melebihi post_max_size dibuang PHP seluruhnya ($_POST & $_FILES kosong).
    if (empty($_POST) && empty($_FILES) && !empty($_SERVER['CONTENT_LENGTH'])) {
        return $this->_inv_doc_json(false, 'The upload is larger than the server allows.');
    }
    if (!$this->Model_nag->inv_doc_tabel_siap()) {
        return $this->_inv_doc_json(false, 'Supporting document table is not ready yet.', array('code' => 'table_missing'));
    }

    $id_inv = (int) $this->input->post('id_inv');
    $inv = $id_inv ? $this->Model_nag->inv_doc_header($id_inv) : null;
    if (!$inv) {
        return $this->_inv_doc_json(false, 'Invoice not found.');
    }
    if (!$this->Model_nag->inv_doc_bisa_diubah($inv['status'])) {
        return $this->_inv_doc_json(false, 'This invoice is already ' . strtolower((string) $inv['status'])
            . ' - its documents can no longer be changed.');
    }

    $upload_id = (string) $this->input->post('upload_id');
    $nama_asli = basename(str_replace('\\', '/', (string) $this->input->post('nama')));
    $ukuran    = (int) $this->input->post('ukuran');
    $offset    = (int) $this->input->post('offset');
    $ext       = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $potongan  = isset($_FILES['potongan']) ? $_FILES['potongan'] : null;

    if (!preg_match('/^[a-f0-9]{32}$/', $upload_id) || $ukuran <= 0 || $offset < 0 || $offset >= $ukuran) {
        return $this->_inv_doc_json(false, 'Invalid upload request.');
    }
    if (!in_array($ext, array('pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp'), true)) {
        return $this->_inv_doc_json(false, 'Only PDF and image files are allowed.');
    }
    if (!$potongan || is_array($potongan['name'])) {
        return $this->_inv_doc_json(false, 'No file received.');
    }
    if ($potongan['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($potongan['tmp_name'])) {
        $terlalu_besar = in_array($potongan['error'], array(UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE), true);
        return $this->_inv_doc_json(false, $terlalu_besar
            ? 'The upload is larger than the server allows.'
            : 'Upload failed (error ' . $potongan['error'] . ').');
    }

    $folder_tmp = FCPATH . 'uploads/invoice/tmp';
    if (!is_dir($folder_tmp) && !@mkdir($folder_tmp, 0755, true)) {
        return $this->_inv_doc_json(false, 'Upload folder is not writable.');
    }
    $part = $folder_tmp . '/' . $upload_id . '.part';

    if ($offset === 0) {
        // Potongan pertama: isinya harus benar-benar PDF/gambar, bukan cuma
        // ekstensinya. Sekalian sapu potongan lama yang tidak pernah selesai.
        if (!$this->_dn_doc_isi_cocok($potongan['tmp_name'], $ext)) {
            return $this->_inv_doc_json(false, 'The file does not look like a real ' . strtoupper($ext) . ' file.');
        }
        foreach ((array) glob($folder_tmp . '/*.part') as $lama) {
            if (@filemtime($lama) < time() - 86400) {
                @unlink($lama);
            }
        }
        @unlink($part);
    } elseif (!is_file($part)) {
        return $this->_inv_doc_json(false, 'Upload expired, please try again.');
    } elseif (filesize($part) < $offset) {
        return $this->_inv_doc_json(false, 'Upload is out of order, please try again.');
    }

    $tulis = @fopen($part, 'c+');
    $baca  = @fopen($potongan['tmp_name'], 'rb');
    if (!$tulis || !$baca) {
        if ($tulis) { fclose($tulis); }
        if ($baca)  { fclose($baca); }
        return $this->_inv_doc_json(false, 'Failed to store the file.');
    }
    ftruncate($tulis, $offset);
    fseek($tulis, $offset);
    stream_copy_to_stream($baca, $tulis);
    $diterima = ftell($tulis);
    fclose($baca);
    fclose($tulis);

    if ($diterima > $ukuran) {
        @unlink($part);
        return $this->_inv_doc_json(false, 'Upload size mismatch, please try again.');
    }
    if ($diterima < $ukuran) {
        return $this->_inv_doc_json(true, '', array('done' => false, 'received' => $diterima));
    }

    // Potongan terakhir - pindahkan ke folder final dengan nama acak.
    $folder = 'uploads/invoice/' . date('Y') . '/' . date('m');
    if (!is_dir(FCPATH . $folder) && !@mkdir(FCPATH . $folder, 0755, true)) {
        return $this->_inv_doc_json(false, 'Upload folder is not writable.');
    }
    $nama   = (function_exists('random_bytes') ? bin2hex(random_bytes(16)) : md5(uniqid(mt_rand(), true))) . '.' . $ext;
    $tujuan = FCPATH . $folder . '/' . $nama;
    if (!@rename($part, $tujuan)) {
        @unlink($part);
        return $this->_inv_doc_json(false, 'Failed to store the file.');
    }

    $ok = $this->Model_nag->simpan_inv_doc(array(
        'id_inv'        => (int) $inv['id'],
        'no_invoice'    => (string) $inv['no_invoice'],
        'original_name' => function_exists('mb_substr') ? mb_substr($nama_asli, 0, 255) : substr($nama_asli, 0, 255),
        'file_name'     => $nama,
        'file_path'     => $folder . '/' . $nama,
        'file_ext'      => $ext,
        'file_size'     => $ukuran,
        'mime_type'     => function_exists('mime_content_type') ? (@mime_content_type($tujuan) ?: null) : null,
        'uploaded_by'   => $this->session->userdata('username'),
        'uploaded_at'   => date('Y-m-d H:i:s'),
    ));
    if (!$ok) {
        @unlink($tujuan);
        return $this->_inv_doc_json(false, 'Failed to record the file.');
    }

    return $this->_inv_doc_json(true, '', array('done' => true, 'original_name' => $nama_asli));
}

/** Buka file lampiran invoice di browser (bukan unduh paksa). */
public function lihat_inv_doc($id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $doc   = $id ? $this->Model_nag->get_inv_doc((int) $id) : null;
    $dasar = realpath(FCPATH . 'uploads/invoice');
    $path  = $doc ? realpath(FCPATH . $doc['file_path']) : false;
    if (!$doc || !$dasar || !$path || strpos($path, $dasar . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
        show_404();
    }

    $tipe = array('pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp');
    $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (!isset($tipe[$ext])) {
        show_404();
    }

    $nama = str_replace(array('"', "\r", "\n", '\\'), '', $doc['original_name']);
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: ' . $tipe[$ext]);
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: inline; filename="' . $nama . '"; filename*=UTF-8\'\'' . rawurlencode($doc['original_name']));
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
}

/** Hapus lampiran invoice - barisnya dulu, baru file fisiknya. */
public function hapus_inv_doc()
{
    if (!$this->session->userdata('username')) {
        return $this->_inv_doc_json(false, 'Session expired, please log in again.');
    }
    $doc = $this->Model_nag->get_inv_doc((int) $this->input->post('id'));
    if (!$doc) {
        return $this->_inv_doc_json(false, 'Document not found.');
    }
    $inv = $this->Model_nag->inv_doc_header($doc['id_inv']);
    if ($inv && !$this->Model_nag->inv_doc_bisa_diubah($inv['status'])) {
        return $this->_inv_doc_json(false, 'This invoice is already ' . strtolower((string) $inv['status'])
            . ' - its documents can no longer be changed.');
    }

    $this->Model_nag->hapus_inv_doc($doc['id']);

    // File fisik dihapus setelah barisnya hilang, dan path-nya dipastikan
    // masih di dalam uploads/invoice (sama seperti lihat_inv_doc).
    $dasar = realpath(FCPATH . 'uploads/invoice');
    $file  = realpath(FCPATH . $doc['file_path']);
    if ($dasar && $file && strpos($file, $dasar . DIRECTORY_SEPARATOR) === 0 && is_file($file)) {
        @unlink($file);
    }

    $this->log_booking_invoice('Create Invoice', $doc['no_invoice'], 'HAPUS DOKUMEN ' . $doc['original_name']);
    return $this->_inv_doc_json(true, 'Document removed.');
}

/**
 * Baris SJ + rekap milik booking yang dibuat dari menu Invoice EXIM.
 *
 * Asal booking dibaca dari PENANDANYA (asal_booking_exim), bukan dari ada
 * tidaknya baris SJ - invoice EXIM boleh dibuat sebelum SJ-nya terbit, jadi
 * booking EXIM bisa saja belum punya baris SJ sama sekali:
 *   dari_exim = TRUE,  baris ada    -> SJ-nya sudah terkunci, tinggal ditagih
 *   dari_exim = TRUE,  baris kosong -> SJ-nya belum terbit, belum boleh ditagih
 *   dari_exim = FALSE               -> booking Book Invoice AR, user pilih SJ
 */
public function cari_sj_exim($id = null)
{
    $id = (int) ($id !== null ? $id : $this->input->get('id'));
    echo json_encode($this->Model_nag->asal_booking_exim($id) + array(
        'baris' => $this->Model_nag->cari_sj_exim($id),
        'pot'   => $this->Model_nag->cari_pot_exim($id),
        // Baris SO booking-nya per warna - dipakai layar membandingkan qty &
        // warna dengan SJ yang dipilih, lalu menyusun alert perubahannya.
        'so_baris' => $this->Model_nag->baris_so_exim($id),
    ));
}

public function createinvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Create Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['isi_pph'] = $this->Model_nag->get_pph_list();
    $data['buyer'] = $this->Model_nag->cari_buyer();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/createinvoice', $data);
    $this->load->view('templates/footer', $data);
        //
    $this->delete_invoice_detail_temporary();
}

public function cari_book_inv($dt_dari, $dt_sampai)
{
    $data =  $this->Model_nag->cari_book_inv($dt_dari, $dt_sampai);
    echo json_encode($data);
}

    //ubah september
public function cari_bi($dt_dari, $dt_sampai)
{
    $data =  $this->Model_nag->cari_bi($dt_dari, $dt_sampai);
    echo json_encode($data);
}

public function cari_top()
{
    $id = $this->input->post('id_cust');
    $data =  $this->Model_nag->cari_top($id);
    echo json_encode($data);
}

public function cari_so($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center)
{
    $data =  $this->Model_nag->cari_so($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center);
    echo json_encode($data);
}

public function cari_sj($id_sj, $profit_center)
{
    $data =  $this->Model_nag->cari_sj($id_sj, $profit_center);
    echo json_encode($data);
}

    //ubah september
public function cari_dataso($id_so, $tipe)
{
    $data =  $this->Model_nag->cari_dataso($id_so, $tipe);
    echo json_encode($data);
}

/**
 * Simpan header invoice untuk layar Create Invoice baru (arnag/create_invoice).
 *
 * Yang ditulis ke database SAMA PERSIS dengan update_invoice_header():
 * Model_nag::update_status_invoice() + log yang sama. Yang berbeda cuma
 * balasannya - JSON, bukan redirect ke halaman createinvoice lama. Dengan
 * redirect, permintaan AJAX-nya ikut menunggu halaman lama selesai dirender
 * (query buyer, hak akses, dsb), jadi tombol Save terasa menggantung lama.
 */
public function update_invoice_header_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id_inv        = $this->input->post('id_inv');
    $no_inv        = $this->input->post('inv_number1');
    $pph           = $this->input->post('pph');
    $id_pph        = $this->input->post('id_pph');
    $tanggal_input = date('Y-m-d');
    $id_top        = $this->input->post('id_top');
    $id_bank       = $this->input->post('id_bank');
    $type_so       = $this->input->post('type_so');
    $no_coa        = $this->input->post('no_coa_deb');
    $nama_coa      = $this->input->post('nama_coa_deb');
    $created_by    = $this->session->userdata('username');
    $created_date  = date('Y-m-d H:i:s');

    $this->Model_nag->update_status_invoice($id_inv, $pph, $tanggal_input, $id_top, $id_bank,
        $type_so, $no_coa, $nama_coa, $created_by, $created_date, $id_pph);

    // Log-nya sama dengan layar lama: aktivitas "Create invoice", status POST.
    $this->log_booking_invoice('Create invoice', $no_inv, 'POST');

    echo json_encode(array('status' => TRUE));
}

public function update_invoice_header()
{
        //
    $id_inv = $this->input->post('id_inv');
    $no_inv = $this->input->post('inv_number1');
    $pph    = $this->input->post('pph');
    $id_pph = $this->input->post('id_pph');
    $tanggal_input = date('Y-m-d');
    $id_top = $this->input->post('id_top');
    $id_bank = $this->input->post('id_bank');
    $type_so = $this->input->post('type_so');
    $no_coa = $this->input->post('no_coa_deb');
    $nama_coa = $this->input->post('nama_coa_deb');
    $created_by = $this->session->userdata('username');
    $created_date = date('Y-m-d H:i:s');
    $this->Model_nag->update_status_invoice($id_inv, $pph, $tanggal_input, $id_top, $id_bank, $type_so, $no_coa, $nama_coa, $created_by, $created_date, $id_pph);
        // Simpan Log
    $activity   = "Create invoice";
    $doc_number = $no_inv;
    $status     = "POST";
    $this->log_booking_invoice($activity, $doc_number, $status);
        // Log Perubahan Data (dashboard) per FG/OUT sudah dicatat di
        // Model_nag::simpan_invoice_detail() (dipanggil terpisah dari JS), jadi tidak
        // perlu log ringkasan lagi di sini.
        // End Simpan Log
    redirect('arnag/createinvoice');
}

//ubah september
function update_status_bppb()
{
    $id = $this->input->post('id_bppb');
    $curr = $this->input->post('curr');
    $shipp = $this->input->post('no_invoice');
    // Nomor SJ-nya menentukan tabel knitting mana yang ditandai - OFC/OUT di
    // official_out_h, GG/OUT di gp_out_greige_h. Layar lama yang belum
    // mengirimnya tetap jalan (lihat Model_nag::update_status_bppb).
    $no_sj = (string) $this->input->post('bppb_number');
    $this->Model_nag->update_status_bppb($id, $shipp, $no_sj);
    $this->Model_nag->update_currency($curr, $shipp);
}


//ubah september
function update_pi_sodet()
{
    $id_sodet = $this->input->post('id_sodet');
    $no_pi = $this->input->post('prof_inv_number');
    $this->Model_nag->update_pi_sodet($id_sodet, $no_pi);
    // Layarnya memanggil ini dengan dataType "JSON". Tanpa balasan, jQuery
    // menganggapnya gagal (parsererror) - dan penyimpanan proformanya ikut
    // dianggap gagal walaupun datanya sudah masuk.
    echo json_encode(array("status" => TRUE));
}
    //ubah september
function update_pi_sodet_cbd()
{
    $id_sodet = $this->input->post('id_sodet');
    $no_pi = $this->input->post('prof_inv_number');
    $this->Model_nag->update_pi_sodet_cbd($id_sodet, $no_pi);
    // Sama seperti update_pi_sodet() - balasannya wajib ada.
    echo json_encode(array("status" => TRUE));
}

/**
 * Nomor SO pada baris kiriman yang BUKAN milik booking Invoice EXIM-nya.
 *
 * Berlaku hanya untuk booking dari Invoice EXIM yang SJ-nya belum terbit:
 * SJ-nya boleh dipilih manual, tapi terbatas pada SO/WS yang dipesan booking
 * itu. Booking lain (dari Book Invoice AR, atau yang SJ-nya sudah terbit di
 * EXIM) tidak tersentuh - kembaliannya '' dan penyimpanan jalan seperti biasa.
 */
private function _so_luar_booking_exim($data)
{
    $baris = (array) $data;
    if (!$baris) {
        return '';
    }

    $id = 0;
    foreach ($baris as $r) {
        if (is_array($r) && isset($r['id_book_invoice']) && (int) $r['id_book_invoice'] > 0) {
            $id = (int) $r['id_book_invoice'];
            break;
        }
    }
    if ($id < 1) {
        return '';
    }

    $asal = $this->Model_nag->asal_booking_exim($id);
    if (!$asal['dari_exim'] || $asal['jml_sj'] > 0) {
        return '';
    }

    $boleh = array();
    foreach ($this->Model_nag->so_booking_exim($id) as $r) {
        $boleh[strtoupper(trim((string) $r['so_no']))] = TRUE;
    }

    $luar = array();
    foreach ($baris as $r) {
        $no = strtoupper(trim((string) (is_array($r) && isset($r['so_number']) ? $r['so_number'] : '')));
        // Nomor SO yang kosong ikut ditolak: dalam keadaan terbatas, tiap
        // baris harus jelas dari SO mana.
        if (!isset($boleh[$no])) {
            $luar[$no === '' ? '(blank)' : $no] = TRUE;
        }
    }
    return implode(', ', array_keys($luar));
}

public function simpan_invoice_detail()
{
    $data = $this->input->post('data_table');

    // Lapis kedua dari pembatasan SO di layar: kiriman yang tidak lewat layar
    // (mis. JS basi dari cache) tidak boleh memasukkan SO lain ke booking ini.
    // Ini langkah tulis baris PERTAMA, jadi menolak di sini berarti belum ada
    // satu pun barisnya tersimpan.
    $luar = $this->_so_luar_booking_exim($data);
    if ($luar !== '') {
        // 409, bukan 200: layar menghentikan rantai simpan berdasarkan status
        // HTTP - balasan 200 akan diteruskan ke langkah berikutnya.
        $this->output->set_status_header(409);
        echo json_encode(array('status' => FALSE,
            'message' => 'The SJ of this booking is not issued yet in Invoice EXIM, so only its '
                . 'booked SO can be invoiced. Not part of it: ' . $luar . '.'));
        return;
    }

    $created_by = $this->session->userdata('username');
    $this->Model_nag->simpan_invoice_detail($data, $created_by);
    echo json_encode(array("status" => TRUE));
}

/**
 * SJ yang dipilih di AR dituliskan ke Invoice EXIM-nya.
 *
 * Dipakai booking yang dibuat di Invoice EXIM sebelum SJ-nya terbit: isinya di
 * sana baru baris SO/WS. Begitu SJ-nya dipilih di AR, SJ itu yang jadi acuan -
 * qty & warna di Invoice EXIM ikut menyesuaikan, dan baris SJ-nya ditulis ke
 * sana supaya kedua aplikasi membaca angka yang sama.
 *
 * Dijalankan sebagai langkah TERAKHIR rantai simpan: kalau ini gagal, invoice
 * AR-nya sudah tersimpan dan user bisa mengulang langkahnya saja.
 */
public function perbarui_exim_dari_sj()
{
    if (!$this->session->userdata('username')) {
        $this->output->set_status_header(401);
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id = (int) $this->input->post('id_book_invoice');
    $baris = (array) $this->input->post('data_table');
    if ($id < 1 || !$baris) {
        $this->output->set_status_header(422);
        echo json_encode(array('status' => FALSE, 'message' => 'Nothing to write back to Invoice EXIM.'));
        return;
    }

    $hasil = $this->Model_nag->terapkan_sj_ke_exim($id, $baris, (array) $this->input->post('pot'));
    if (isset($hasil['gagal'])) {
        $this->output->set_status_header(409);
        echo json_encode(array('status' => FALSE, 'message' => $hasil['gagal']));
        return;
    }

    echo json_encode(array('status' => TRUE) + $hasil);
}

/** Rencana perubahan Invoice EXIM - dipakai layar menyusun alert sebelum simpan. */
public function rencana_exim_dari_sj()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('ubah' => array(), 'baru' => array(), 'buang' => array()));
        return;
    }
    $r = $this->Model_nag->rencana_sj_ke_exim(
        (int) $this->input->post('id_book_invoice'),
        (array) $this->input->post('data_table')
    );
    unset($r['sj']);   // isinya baris SJ mentah - layar sudah punya
    echo json_encode($r);
}

/**
 * Shipment Details Invoice Export - dibaca layar Create/Edit Invoice.
 *
 * Isinya milik Invoice EXIM Export, tapi tim AR boleh melengkapinya dari sini
 * supaya tidak perlu bolak-balik ke menu EXIM. Balasannya kosong (bukan gagal)
 * kalau invoicenya bukan Export - layar tinggal menyembunyikan bagiannya.
 */
public function shipment_export_json($id_inv = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $isi = $this->Model_nag->shipment_export($id_inv);
    if (!$isi) {
        echo json_encode(array('status' => TRUE, 'export' => FALSE, 'baris' => array()));
        return;
    }

    echo json_encode(array(
        'status'     => TRUE,
        'export'     => TRUE,
        'no_invoice' => $isi['no_invoice'],
        'baris'      => $isi['baris'],
        // Pilihan Brand-nya ikut dikirim sekalian - sumbernya sama dengan yang
        // dipakai menu Invoice EXIM (act_costing milik customer booking ini).
        'brand'      => $this->Model_nag->brand_customer($this->input->get('id_customer')),
    ));
}

/** Simpan Shipment Details yang diubah tim AR. */
public function simpan_shipment_export_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $hasil = $this->Model_nag->simpan_shipment_export(
        (int) $this->input->post('id_book_invoice'),
        (array) $this->input->post('data_table'),
        (string) $this->session->userdata('username'),
        date('Y-m-d H:i:s')
    );

    if (isset($hasil['gagal'])) {
        $this->output->set_status_header(422);
        echo json_encode(array('status' => FALSE, 'message' => $hasil['gagal']));
        return;
    }

    echo json_encode(array('status' => TRUE, 'baris' => $hasil['baris']));
}

/**
 * Batalkan Proforma Invoice dari layar List.
 *
 * $cbd = '1' untuk Proforma DP/CBD. Baris SO-nya ikut dibebaskan - lihat
 * Model_nag::batal_proforma_invoice().
 */
public function batal_proforma_invoice_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $hasil = $this->Model_nag->batal_proforma_invoice(
        (int) $this->input->post('id'),
        (string) $this->input->post('cbd') === '1'
    );

    if (isset($hasil['gagal'])) {
        $this->output->set_status_header(422);
        echo json_encode(array('status' => FALSE, 'message' => $hasil['gagal']));
        return;
    }

    echo json_encode(array('status' => TRUE, 'no_pi' => $hasil['no_pi'], 'so' => $hasil['so']));
}

/**
 * Baris SO untuk layar Proforma Invoice, sudah diringkas per SO + produk +
 * harga. Rincian per so_det ikut dibawa di dalam tiap grup - lihat
 * Model_nag::so_proforma_grup().
 *
 * Dua sumber, dipilih profit center-nya:
 *   NAG - SO garment, MySQL signalbit (so + so_det)
 *   NAK - SO knitting, PostgreSQL aplikasi knitting (sales_orders +
 *         detail_so). Nomornya seperti SO/NAK/1126/00019.
 *
 * $tipe & $pc selalu dikirim berisi ('PI'/'CBD' dan 'NAG'/'NAK'), tidak
 * pernah kosong: CodeIgniter MEMBUANG ruas URL yang kosong, jadi
 * ".../2232//NAK" akan mendaratkan NAK di $tipe.
 */
public function so_proforma_grup_json($dt_dari = '', $dt_sampai = '', $id_customer = '', $tipe = '', $pc = 'NAG')
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    if (strtoupper(trim((string) $pc)) === 'NAK') {
        // Tanpa kolom profit_center, proforma knitting akan tersimpan
        // sebagai garment - profit centernya terbuang diam-diam oleh
        // Model_nag::_saring_kolom(). Lebih baik ditolak terang-terangan.
        if (!$this->Model_nag->pi_profit_center_siap()) {
            echo json_encode(array('status' => FALSE,
                'message' => 'Knitting proforma is not enabled on this database yet. '
                           . 'Please run migrations/20261112_proforma_knitting.sql first.'));
            return;
        }
        // Tabel kosong punya dua sebab yang jauh berbeda: SO-nya memang
        // tidak ada, atau customernya belum dipasangkan ke konsumen
        // knitting. Yang kedua perlu diperbaiki dulu di master customer,
        // jadi disebut terang-terangan - bukan dibiarkan terbaca "tidak
        // ada SO".
        if ($this->Model_nag->pi_knitting_kode_konsumen($id_customer) === '') {
            echo json_encode(array('status' => FALSE,
                'message' => 'This customer has no knitting code yet, so no knitting SO '
                           . 'can be matched. Please fill Knitting Code on the customer master.'));
            return;
        }
        // Database knitting itu PostgreSQL di server lain - putus sambungan
        // dan nama kolom yang tidak cocok itu kegagalan yang WAJAR terjadi.
        // Sebabnya dikirim apa adanya: tanpa ini layar cuma bisa bilang
        // "tidak bisa memuat daftar SO" dan tidak ada yang tahu kenapa.
        try {
            $grup = $this->Model_nag->so_proforma_grup_knitting($dt_dari, $dt_sampai, $id_customer, $tipe);
        } catch (Exception $e) {
            $this->output->set_status_header(200);
            echo json_encode(array('status' => FALSE, 'message' => $e->getMessage()));
            return;
        }
    } else {
        $grup = $this->Model_nag->so_proforma_grup($dt_dari, $dt_sampai, $id_customer, $tipe);
    }

    $baris = 0;
    foreach ($grup as $g) { $baris += count($g['baris']); }

    echo json_encode(array(
        'status'    => TRUE,
        'grup'      => $grup,
        // Dipakai layar untuk memberi tahu berapa banyak centangan yang
        // dihemat dibanding layar lama.
        'jml_grup'  => count($grup),
        'jml_baris' => $baris,
    ));
}

/** Baris Invoice Summary satu booking Export, untuk layar AR. */
public function summary_export_json($id_inv = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $isi = $this->Model_nag->summary_export($id_inv);
    if (!$isi) {
        echo json_encode(array('status' => TRUE, 'export' => FALSE, 'baris' => array()));
        return;
    }

    echo json_encode(array(
        'status'     => TRUE,
        'export'     => TRUE,
        'no_invoice' => $isi['no_invoice'],
        'baris'      => $isi['baris'],
    ));
}

/** Simpan Invoice Summary yang dirapikan tim AR. */
/**
 * Daftar Proforma Invoice (DP / CBD / PI NON SO) yang bisa dipakai memotong
 * sebuah invoice - dipakai layar Create Invoice.
 *
 * SO-nya dikirim sebagai daftar karena DP & CBD cuma boleh dipakai kalau
 * SO-nya memang ditagih invoice itu.
 */
public function pi_untuk_invoice_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }
    $so = $this->input->post('no_so');
    if (!is_array($so)) {
        $so = $so === null || $so === '' ? array() : explode(',', (string) $so);
    }
    // 'PI' = kotak atas (SO-nya ikut ditagih), 'OTHER' = kotak bawah.
    $data = $this->Model_nag->pi_untuk_invoice(
        (string) $this->input->post('id_customer'),
        (string) $this->input->post('curr'),
        $so,
        (int) $this->input->post('id_book_invoice'),
        (string) $this->input->post('sumber'),
        // Cadangan untuk invoice yang bookingnya belum tersimpan; kalau sudah,
        // modelnya memakai isi bookingnya sendiri.
        (string) $this->input->post('pc')
    );
    echo json_encode(array('status' => TRUE, 'data' => $data));
}

/** Catat Proforma Invoice yang dipakai sebuah invoice. */
public function simpan_alokasi_pi_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }
    $hasil = $this->Model_nag->simpan_alokasi_pi(
        (int) $this->input->post('id_book_invoice'),
        (array) $this->input->post('data_table'),
        (string) $this->session->userdata('username'),
        date('Y-m-d H:i:s'),
        (string) $this->input->post('no_invoice'),
        // Cadangan kalau baris invoicenya belum tersimpan - PI mata uang lain
        // tetap harus ditolak.
        (string) $this->input->post('curr')
    );
    if (isset($hasil['gagal'])) {
        $this->output->set_status_header(422);
        echo json_encode(array('status' => FALSE, 'message' => $hasil['gagal']));
        return;
    }
    echo json_encode(array('status' => TRUE, 'baris' => $hasil['baris']));
}
public function simpan_summary_export_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $hasil = $this->Model_nag->simpan_summary_export(
        (int) $this->input->post('id_book_invoice'),
        (array) $this->input->post('data_table'),
        (string) $this->session->userdata('username'),
        date('Y-m-d H:i:s')
    );

    if (isset($hasil['gagal'])) {
        $this->output->set_status_header(422);
        echo json_encode(array('status' => FALSE, 'message' => $hasil['gagal']));
        return;
    }

    echo json_encode(array('status' => TRUE, 'baris' => $hasil['baris']));
}

public function simpan_invoice_pot()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_pot($data);
    echo json_encode(array("status" => TRUE));
}

public function simpan_invoice_detail_temporary()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_temporary($data);
    echo json_encode(array("status" => TRUE));
}

public function load_invoice_detail_temporary()
{
    $data =  $this->Model_nag->load_invoice_detail_temporary();
    echo json_encode($data);
}

public function delete_invoice_detail_temporary()
{
    $this->Model_nag->delete_invoice_detail_temporary();
}

public function listinvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'List Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['status'] = $this->Model_nag->cari_status();
    $data['user_cancel'] = $this->Model_nag->cari_usercancel($this->session->userdata('username'));
    // Dipakai layar untuk memutuskan tombol Cancel bisa dipakai atau tidak -
    // daftarnya satu pintu dengan pemeriksaan di cancel_invoice_json().
    $data['boleh_cancel'] = $this->boleh_cancel_invoice();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/listinvoice', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer, $status)
{
    $data =  $this->Model_nag->cari_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer, $status);
    echo json_encode($data);
}

public function cari_inv_detail($id)
{
    $data =  $this->Model_nag->cari_inv_detail($id);
    echo json_encode($data);
}

public function cari_inv_pot($id)
{
    $data =  $this->Model_nag->cari_inv_pot($id);
    echo json_encode($data);
}

public function report_invoice($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $this->load->library('pdfgenerator');
    $data['title'] = 'Report Invoice';
    $data['title_pdf'] = 'Report Invoice';
    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
        //
    $file_pdf = 'report_invoice';
    $paper = 'A4';
    $orientation = "portrait";
    $html = $this->load->view('arnag/reportinvoice', $data, true);
        // run dompdf
    $this->pdfgenerator->generate($html, $file_pdf, $paper, $orientation);
}

public function report_invoice2($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $this->load->library('pdfgenerator');
    $data['title'] = 'Report Invoice';
    $data['title_pdf'] = 'Report Invoice';
        //Report Invoice Header
    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot($id);
        //
    $file_pdf = 'report_invoice';
    $paper = 'A4';
    $orientation = "portrait";
    $html = $this->load->view('arnag/reportinvoice2', $data, true);
        // run dompdf
    $this->pdfgenerator->generate($html, $file_pdf, $paper, $orientation);
}

/**
 * Commercial Invoice - PDF desain baru (gaya Debit Note).
 *
 * Datanya diambil persis seperti report_invoice3(); yang berbeda cuma
 * template (arnag/reportinvoice_v2) dan setelan mPDF-nya - yang sama dengan
 * Debit Note desain baru, termasuk font Dancing Script untuk kaki halaman.
 * Cetakan lama tetap ada di report_invoice3() supaya invoice yang sudah
 * beredar bisa dicetak ulang dengan tampilan yang sama seperti waktu dikirim.
 */
/**
 * Pencarian SJ untuk layar Create Invoice (arnag/create_invoice).
 *
 * Isinya sama dengan cari_sj / cari_sj_knitting yang dipakai layar lama,
 * BEDANYA: baris yang sudah dipilih di menu Invoice EXIM ikut dibuang.
 * Booking dari EXIM belum menandai bppb / official_out_h sebagai "sudah
 * di-invoice" (penandaan itu baru terjadi waktu Create Invoice di AR), jadi
 * tanpa saringan ini satu SJ bisa dipesan dua kali: sekali lewat booking EXIM,
 * sekali lagi lewat Add SO manual.
 *
 * $id_inv = booking yang sedang dibuka; barisnya sendiri tidak ikut disaring.
 */
/**
 * Daftar SO untuk layar Create Invoice: sama dengan cari_so / cari_so_knitting,
 * tapi SO yang SJ-nya sudah habis dibuang. "Habis" = semua SJ-nya sudah
 * di-invoice (stat_inv terisi / status_inv terisi) atau sudah dipesan booking
 * Invoice EXIM. Tanpa ini, user harus mencentang SO satu per satu cuma untuk
 * menemukan daftar SJ-nya kosong.
 */
/**
 * Daftar booking invoice DRAFT untuk layar Create Invoice.
 * Bedanya dengan cari_book_inv: filternya membandingkan tanggal saja, jadi
 * booking yang jam simpannya siang hari tetap ikut waktu tanggal awal &
 * akhir filternya sama.
 */
public function cari_book_inv_ar($dt_dari, $dt_sampai)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array());
        return;
    }
    echo json_encode($this->Model_nag->cari_book_inv_ar($dt_dari, $dt_sampai));
}

public function cari_so_ar($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center, $id_inv = 0)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('baris' => array(), 'disaring' => 0));
        return;
    }

    // Booking dari Invoice EXIM yang SJ-nya belum terbit: SJ-nya dipilih
    // manual di sini, TAPI hanya dari SO/WS yang sudah dipesan booking itu.
    // Daftarnya DIGANTI, bukan disaring - pencarian tanggal & buyer tidak
    // berlaku lagi karena SO-nya sudah ditentukan.
    $asal = $this->Model_nag->asal_booking_exim($id_inv);
    if ($asal['dari_exim'] && $asal['jml_sj'] < 1) {
        echo json_encode(array(
            'baris'    => $this->Model_nag->so_booking_exim($id_inv),
            'disaring' => 0,
            'terbatas' => TRUE,
        ));
        return;
    }

    $so = $profit_center == 'NAK'
        ? $this->Model_nag->cari_so_knitting($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center)
        : $this->Model_nag->cari_so($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center);

    $id_so = array();
    foreach ((array) $so as $r) {
        if (isset($r['id_so'])) { $id_so[] = $r['id_so']; }
    }

    $terpakai = $this->Model_nag->sj_terpakai_exim($id_inv);
    $punya = array();
    foreach ($this->Model_nag->sj_tersedia_per_so($id_so, $profit_center) as $baris) {
        // Nomor SJ-nya ikut jadi kunci - lihat Model_nag::kunci_sj_terpakai.
        $kunci = $this->Model_nag->kunci_sj_terpakai(
            $profit_center, $baris['id_bppb'],
            isset($baris['no_sj']) ? $baris['no_sj'] : ''
        );
        if (isset($terpakai[$kunci])) {
            continue;
        }
        $punya[(string) $baris['id_so']] = true;
    }

    $sisa = array();
    foreach ((array) $so as $r) {
        if (isset($punya[(string) (isset($r['id_so']) ? $r['id_so'] : '')])) {
            $sisa[] = $r;
        }
    }

    // Yang disaring dihitung dari hasil pencarian tanggalnya saja - SO milik
    // invoice di bawah ini tambahan, bukan bagian dari pencarian itu.
    $disaring = count((array) $so) - count($sisa);

    // Layar Edit: SO yang barisnya sudah masuk invoice ini SELALU ikut, tidak
    // peduli rentang tanggalnya - SO invoice lama biasanya di luar rentang
    // bawaan (hari ini), jadi tanpa ini SO-nya tidak muncul sama sekali
    // padahal baris SJ-nya tercentang. SJ-nya sendiri tetap disaring seperti
    // biasa oleh cari_sj_ar().
    $ada = array();
    foreach ($sisa as $r) {
        $ada[(string) (isset($r['id_so']) ? $r['id_so'] : '')] = true;
    }
    foreach ($this->Model_nag->so_invoice($id_inv, $profit_center) as $r) {
        $kunci = (string) (isset($r['id_so']) ? $r['id_so'] : '');
        if ($kunci !== '' && !isset($ada[$kunci])) {
            $ada[$kunci] = true;
            $sisa[] = $r;
        }
    }

    echo json_encode(array('baris' => $sisa, 'disaring' => max(0, $disaring)));
}

public function cari_sj_ar($id_so, $profit_center, $id_inv = 0)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('baris' => array(), 'disaring' => 0));
        return;
    }

    // Permintaan ke SO di luar yang dipesan booking EXIM dijawab kosong -
    // daftar SO-nya sudah dibatasi di layar, ini penjaganya kalau rutenya
    // dipanggil langsung.
    $asal = $this->Model_nag->asal_booking_exim($id_inv);
    if ($asal['dari_exim'] && $asal['jml_sj'] < 1
        && !$this->Model_nag->so_milik_booking_exim($id_inv, $id_so)) {
        echo json_encode(array('baris' => array(), 'disaring' => 0, 'terbatas' => TRUE));
        return;
    }

    /* Layar Edit: baris milik invoice ini sudah bertanda "sudah di-invoice" di
       sumbernya, jadi tanpa ini SJ-nya hilang begitu SO-nya dicentang ulang.
       Yang dipakai daftar SJ yang belum di-invoice DITAMBAH baris invoice ini. */
    $ikut = $this->Model_nag->sj_invoice_ini_id($id_inv);

    $baris = $profit_center == 'NAK'
        ? $this->Model_nag->cari_sj_knitting($id_so, $profit_center, $ikut)
        : $this->Model_nag->cari_sj($id_so, $profit_center, $ikut);

    $terpakai = $this->Model_nag->sj_terpakai_exim($id_inv);
    $sisa = array();
    $disaring = 0;
    foreach ((array) $baris as $r) {
        $kunci = $this->Model_nag->kunci_sj_terpakai(
            $profit_center,
            isset($r['id_bppb']) ? $r['id_bppb'] : '',
            isset($r['sj']) ? $r['sj'] : (isset($r['shipping_number']) ? $r['shipping_number'] : '')
        );
        if (isset($terpakai[$kunci])) {
            $disaring++;
            continue;
        }
        $sisa[] = $r;
    }

    echo json_encode(array('baris' => $sisa, 'disaring' => $disaring));
}

/**
 * Pratinjau PDF invoice SEBELUM disimpan.
 *
 * Dipanggil dari dialog konfirmasi simpan lewat form POST (target tab baru),
 * jadi user bisa melihat dulu cetakan yang akan terbentuk. Datanya diambil
 * dari layar - bukan dari tbl_invoice_detail, yang memang belum terisi - dan
 * TIDAK ada satu pun baris yang ditulis ke database. Cetakannya diberi tanda
 * air PREVIEW supaya tidak tertukar dengan dokumen final.
 */
public function preview_invoice_v2()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $id_inv  = (int) $this->input->post('id_inv');
    $baris   = $this->input->post('data_table');
    $pot     = $this->input->post('pot');
    $baris   = is_array($baris) ? $baris : array();
    $pot     = is_array($pot) ? $pot : array();

    // Angka rekap dikirim polos dari layar (kolomnya DECIMAL - pemisah ribuan
    // malah membuat MySQL memotong nilainya). Cetakan final membacanya lewat
    // FORMAT(...,2), jadi di sini diformat sama supaya pratinjaunya persis.
    foreach ($pot as $kunci => $isi) {
        if ($kunci === 'id_book_invoice') {
            continue;
        }
        $pot[$kunci] = number_format((float) str_replace(',', '', (string) $isi), 2);
    }

    $inv = $id_inv ? $this->Model_nag->preview_header_invoice(
        $id_inv, $this->input->post('id_top'), $this->input->post('id_bank')) : null;
    if (!$inv || !$baris) {
        show_404();
    }

    // Tanggal invoice mengikuti tanggal SJ - sama seperti report_invoice().
    $tgl_sj = (string) (isset($baris[0]['sj_date']) ? $baris[0]['sj_date'] : '');
    $inv['sj_date'] = $tgl_sj;
    $inv['tgl_inv'] = $tgl_sj !== '' ? date('d-m-Y', strtotime($tgl_sj)) : '';

    // Knitting mulai 01-08-2026 ditagih ke konsumennya, bukan ke customer
    // booking - sama seperti cetakan setelah tersimpan, termasuk
    // pengecualian untuk yang export (lihat _inv_tagih_ke_konsumen()).
    // Konsumennya tetap diambil: cetakan knitting - berkas keduanya - memang
    // dialamatkan ke konsumen, export maupun lokal.
    $konsumen = null;
    if ($inv['profit_center'] == 'NAK') {
        $konsumen = $this->Model_nag->konsumen_knitting(
            isset($baris[0]['id_konsumen']) ? $baris[0]['id_konsumen'] : '');
    }
    if ($konsumen && $tgl_sj >= '2026-08-01'
        && strtolower(trim((string) (isset($inv['shipp']) ? $inv['shipp'] : ''))) !== 'export') {
        $inv['customer'] = $konsumen['supplier'];
        $inv['alamat'] = $konsumen['alamat'];
    }

    // Angkanya diformat seperti model laporan (3 desimal untuk harga satuan,
    // 2 desimal untuk total) supaya pratinjau & cetakan final sama persis.
    $detail = array();
    $bppb = array();
    $so = array();
    $curr = '';
    foreach ($baris as $r) {
        $detail[] = array(
            'styleno'      => isset($r['styleno']) ? $r['styleno'] : '',
            'product_group' => isset($r['product_group']) ? $r['product_group'] : '',
            'product_item' => isset($r['product_item']) ? $r['product_item'] : '',
            'color'        => isset($r['color']) ? $r['color'] : '',
            'size'         => isset($r['size']) ? $r['size'] : '',
            'qty'          => isset($r['qty']) ? $r['qty'] : '0',
            'unit_price'   => number_format((float) str_replace(',', '', (string) (isset($r['unit_price']) ? $r['unit_price'] : 0)), 3),
            'total_price'  => number_format((float) str_replace(',', '', (string) (isset($r['total_price']) ? $r['total_price'] : 0)), 2),
            'uom'          => isset($r['uom']) ? $r['uom'] : '',
            'curr'         => isset($r['curr']) ? $r['curr'] : '',
            // Dipakai cetakan knitting (PO konsumen); kosong untuk garment.
            'po_konsumen'  => isset($r['po_konsumen']) ? $r['po_konsumen'] : '',
        );
        if (!empty($r['shipp_number'])) { $bppb[(string) $r['shipp_number']] = true; }
        if (!empty($r['so_number']))    { $so[(string) $r['so_number']] = true; }
        if ($curr === '' && !empty($r['curr'])) { $curr = (string) $r['curr']; }
    }

    $data = array(
        'data_invoice'        => $inv,
        'data_invoice_detail' => $detail,
        'data_invoice_pot'    => $pot,
        'group_bppb_number'   => array_map(function ($v) { return array('bppb_number' => $v); }, array_keys($bppb)),
        'group_so_number'     => array_map(function ($v) { return array('so_number' => $v); }, array_keys($so)),
        'group_curr'          => array('curr' => $curr),
        // Belum tersimpan, apalagi disetujui - stempel APPROVED tidak dicetak.
        'status_invoice'      => '',
    );

    // Knitting punya DUA cetakan, dan waktu dikirim ke customer memang dua
    // berkas terpisah - jadi pratinjaunya juga dipisah. 'jenis' menentukan yang
    // mana yang dibuat; lampirannya ikut ke dua-duanya (lihat di bawah).
    $knitting = strtolower((string) $this->input->post('jenis')) === 'knitting'
        && $inv['profit_center'] == 'NAK';

    if ($knitting) {
        $data['data_konsumen'] = $konsumen;
        $data['data_invoice_pot'] = array_merge(array('total_other' => '0.00'), (array) $pot);
        $data['group_curr'] = array('curr' => $curr,
            'uom' => isset($baris[0]['uom']) ? $baris[0]['uom'] : '');
    }

    // Invoice EXPORT dicetak dengan bentuk dokumennya sendiri (mengikuti
    // Invoice Export di menu Invoice EXIM, versi CM). Isinya datang dari
    // booking-nya, bukan dari baris SJ di layar - yang dipakai dari layar cuma
    // angka rekapnya, karena DP / DP CBD / Return & VAT memang masih bisa
    // diubah sebelum disimpan. Knitting dikecualikan - lihat _cetak_export().
    $cetak_export = $this->_cetak_export($id_inv);

    // Shipment Details-nya diambil dari LAYAR, bukan database: bagian itu boleh
    // dilengkapi tim AR dan pratinjau harus memperlihatkan yang baru diketik -
    // termasuk sebelum Save ditekan. Kalau layar tidak mengirim apa-apa
    // (mis. cetak dari menu lain), yang tersimpan tetap dipakai.
    if ($cetak_export && $this->input->post('kirim_ada')) {
        $cetak_export['kirim'] = $this->Model_nag->shipment_dari_layar(
            (array) $this->input->post('kirim')
        );
    }

    // Invoice Summary-nya juga - alasannya sama. Subtotal & kolom Total Pieces
    // ikut dihitung ulang dari baris yang sedang di layar, kalau tidak
    // angkanya tidak cocok dengan barisnya sendiri.
    if ($cetak_export && $this->input->post('summary_ada')) {
        $dari_layar = $this->Model_nag->summary_dari_layar(
            (array) $this->input->post('summary')
        );
        $cetak_export['summary']   = $dari_layar['summary'];
        $cetak_export['ada_set']   = $dari_layar['ada_set'];
        $cetak_export['sub_total'] = $dari_layar['sub_total'];
        // Sub Total QTY tetap ikut baris SJ - baris summary boleh memuat baris
        // yang tidak menambah jumlah kiriman (mis. EMB), jadi kalau dijumlah
        // dari layar angkanya dobel. Lihat Model_nag::data_cetak_export().
        // Baru diambil dari layar kalau invoicenya memang belum punya baris SJ.
        if (empty($cetak_export['sub_qty_dari_sj'])) {
            $cetak_export['sub_qty'] = $dari_layar['sub_qty'];
        }
    }

    $mpdf = $this->_dn_mpdf_baru();
    $mpdf->SetWatermarkText('PREVIEW');
    $mpdf->showWatermarkText = true;
    $mpdf->watermarkTextAlpha = 0.08;
    $mpdf->WriteHTML($cetak_export
        ? $this->load->view('arnag/reportinvoice_export_v2', array(
            'data_cetak' => $cetak_export,
            'rekap' => $this->_rekap_export($cetak_export, $pot),
            // Belum tersimpan, apalagi disetujui - stempelnya tidak dicetak.
            'status_invoice' => '',
        ), true)
        : $this->load->view(
            $knitting ? 'arnag/reportinvoice_knitting_v2' : 'arnag/reportinvoice_v2', $data, true));

    $nama_file = 'PREVIEW_' . ($cetak_export ? 'EXPORT_' : ($knitting ? 'KNITTING_' : ''))
        . preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $inv['no_invoice']) . '.pdf';

    // Lampiran yang sedang dipilih di layar ikut disambung supaya user melihat
    // berkas utuh yang nanti dikirim ke customer. File-nya belum tersimpan -
    // dititipkan sebentar di folder tmp, lalu dihapus lagi di bawah.
    $lampiran = $this->_preview_lampiran();
    if (!$lampiran['file']) {
        $mpdf->Output($nama_file, 'I');
        return;
    }

    $folder_tmp = FCPATH . 'uploads/invoice/tmp';
    $tmp_utama  = $folder_tmp . '/preview_' . (int) $id_inv . '_' . uniqid() . '.pdf';
    $tmp_hasil  = $folder_tmp . '/preview_gabung_' . (int) $id_inv . '_' . uniqid() . '.pdf';
    $mpdf->Output($tmp_utama, \Mpdf\Output\Destination::FILE);

    $kirim = $tmp_utama;
    try {
        $this->load->library('Dn_pdf_gabung');
        $this->dn_pdf_gabung->gabung($tmp_utama, $lampiran['file'], $tmp_hasil,
            'PREVIEW ' . $inv['no_invoice']);
        if (is_file($tmp_hasil) && filesize($tmp_hasil) > 0) {
            $kirim = $tmp_hasil;
        }
    } catch (\Exception $e) {
        // Gagal menyambung - pratinjau invoice-nya sendiri tetap harus keluar.
        log_message('error', 'Gabung pratinjau invoice gagal: ' . $e->getMessage());
    }

    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: application/pdf');
    header('Content-Length: ' . filesize($kirim));
    header('Content-Disposition: inline; filename="' . $nama_file . '"');
    header('X-Content-Type-Options: nosniff');
    readfile($kirim);

    foreach (array($tmp_utama, $tmp_hasil) as $sampah) {
        if (is_file($sampah)) { @unlink($sampah); }
    }
    foreach ($lampiran['tmp'] as $sampah) {
        if (is_file($sampah)) { @unlink($sampah); }
    }
    exit;
}

/**
 * Lampiran yang ikut dikirim bersama form pratinjau.
 *
 * Berkasnya masih di browser waktu pratinjau dibuka, jadi dikirim apa adanya
 * lewat form (multipart) dan disimpan sebentar di uploads/invoice/tmp.
 * Pemanggil WAJIB menghapus berkas di kunci 'tmp' setelah selesai.
 * Isinya diperiksa seperti waktu upload sungguhan (PDF/gambar saja).
 */
private function _preview_lampiran()
{
    $hasil = array('file' => array(), 'tmp' => array());
    if (empty($_FILES['lampiran']) || !is_array($_FILES['lampiran']['name'])) {
        return $hasil;
    }

    $folder_tmp = FCPATH . 'uploads/invoice/tmp';
    if (!is_dir($folder_tmp) && !@mkdir($folder_tmp, 0755, true)) {
        return $hasil;
    }

    $boleh = array('pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp');
    foreach ($_FILES['lampiran']['name'] as $i => $nama_asli) {
        if ($_FILES['lampiran']['error'][$i] !== UPLOAD_ERR_OK
            || !is_uploaded_file($_FILES['lampiran']['tmp_name'][$i])) {
            continue;
        }
        $nama_asli = basename(str_replace('\\', '/', (string) $nama_asli));
        $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        if (!in_array($ext, $boleh, true)
            || !$this->_dn_doc_isi_cocok($_FILES['lampiran']['tmp_name'][$i], $ext)) {
            continue;
        }

        $tmp = $folder_tmp . '/pv_' . uniqid('', true) . '.' . $ext;
        if (!@move_uploaded_file($_FILES['lampiran']['tmp_name'][$i], $tmp)) {
            continue;
        }
        $hasil['tmp'][] = $tmp;
        $hasil['file'][] = array('path' => $tmp, 'nama' => $nama_asli);
    }

    return $hasil;
}

/**
 * Invoice Knitting - PDF desain baru (gaya Debit Note).
 *
 * Knitting punya dua cetakan: invoice biasa (report_invoice_v2) untuk customer
 * booking, dan cetakan ini untuk konsumen knitting-nya. Datanya diambil persis
 * seperti print_invoice_knitting(); yang berbeda cuma template & setelan mPDF.
 * Cetakan lamanya tidak disentuh supaya invoice yang sudah beredar bisa
 * dicetak ulang dengan tampilan yang sama seperti waktu dikirim.
 */
public function print_invoice_knitting_v2($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    if (!$data['data_invoice']) {
        show_404();
    }
    $data['data_konsumen'] = $this->Model_nag->get_konsumen_invoice($id);
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail_knitting($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot_knitting($id);
    $data['group_curr'] = $this->Model_nag->group_curr_knitting($id);
    $data['group_user'] = $this->Model_nag->group_user($id);
    $header = $this->Model_nag->inv_doc_header($id);
    $data['status_invoice'] = $header ? $header['status'] : '';

    $mpdf = $this->_dn_mpdf_baru();
    $mpdf->WriteHTML($this->load->view('arnag/reportinvoice_knitting_v2', $data, true));
    // Lampirannya ikut ke DUA cetakan knitting - sama seperti pratinjaunya,
    // karena keduanya memang dikirim terpisah ke customer.
    $this->_inv_cetak($mpdf, $id, 'INV_KNITTING_' . preg_replace('/[^A-Za-z0-9._-]/', '_',
        (string) $data['data_invoice']['no_invoice']) . '.pdf',
        (string) $data['data_invoice']['no_invoice']);
}

public function report_invoice_v2($id)
{
    $this->_cetak_invoice_v2($id, FALSE);
}

/**
 * Cetakan "Invoice (Summary PO)".
 *
 * Dokumennya sama persis dengan Invoice di atasnya, ditambah satu tabel di
 * bawah Invoice Summary: rekap nilai per PO buyer (lihat
 * Model_nag::rekap_po_export()).
 *
 * Dibuat sebagai cetakan TERSENDIRI, bukan menambah isi cetakan yang sudah
 * ada. Commercial Invoice export itu dokumen yang dikirim ke buyer, dan
 * invoice yang sudah beredar harus bisa dicetak ulang persis seperti waktu
 * dikirim - jadi alamat lamanya (report_invoice_v2) tidak berubah sama
 * sekali, dan rekap PO-nya cuma keluar kalau cetakan ini yang dipilih.
 *
 * Cuma berarti untuk booking EXPORT; untuk yang lain hasilnya sama dengan
 * cetakan biasa, karena rekap per PO memang tidak ada di situ. Menunya pun
 * cuma ditawarkan di invoice export (lihat inv_list_aksi() di crud-nag.js).
 */
public function report_invoice_summary_po($id)
{
    $this->_cetak_invoice_v2($id, TRUE);
}

/**
 * Isi kedua cetakan di atas - bedanya cuma $dengan_po.
 */
private function _cetak_invoice_v2($id, $dengan_po)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    // Invoice EXPORT punya bentuk dokumen sendiri (mengikuti cetakan Invoice
    // Export di menu Invoice EXIM, versi CM) - bukan daftar baris SJ.
    // Knitting dikecualikan - lihat _cetak_export().
    $cetak_export = $this->_cetak_export($id);
    if ($cetak_export) {
        $mpdf = $this->_dn_mpdf_baru();
        $mpdf->WriteHTML($this->load->view('arnag/reportinvoice_export_v2', array(
            'data_cetak' => $cetak_export,
            'rekap' => $this->_rekap_export($cetak_export, $this->Model_nag->report_invoice_pot($id)),
            // Stempel APPROVED - sama aturannya dengan cetakan invoice lokal.
            'status_invoice' => $cetak_export['header']['status'],
            'summary_po' => $dengan_po,
        ), true));
        // Nama berkasnya dibedakan supaya dua cetakan itu tidak saling
        // menimpa di folder unduhan.
        $this->_inv_cetak($mpdf, $id, 'INV_' . preg_replace('/[^A-Za-z0-9._-]/', '_',
            (string) $cetak_export['header']['no_invoice'])
            . ($dengan_po ? '_SUMMARY_PO' : '') . '.pdf',
            (string) $cetak_export['header']['no_invoice']);
        return;
    }

    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    if (!$data['data_invoice']) {
        show_404();
    }
    // Knitting: yang ditagih konsumennya - kecuali export. Lihat
    // _inv_tagih_ke_konsumen().
    $data['data_invoice'] = $this->_inv_tagih_ke_konsumen($id, $data['data_invoice']);
    $data['data_invoice_detail'] = $this->_inv_baris_lokal(
        $id, $this->Model_nag->report_invoice_detail($id));
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number($id);
    $data['group_curr'] = $this->Model_nag->group_curr($id);
    $data['group_user'] = $this->Model_nag->group_user($id);
    // Status dipakai untuk stempel APPROVED di cetakan (sama seperti Debit
    // Note - stempelnya cuma dicetak kalau invoice sudah disetujui penuh).
    $header = $this->Model_nag->inv_doc_header($id);
    $data['status_invoice'] = $header ? $header['status'] : '';

    $mpdf = $this->_dn_mpdf_baru();
    $mpdf->WriteHTML($this->load->view('arnag/reportinvoice_v2', $data, true));
    $this->_inv_cetak($mpdf, $id, 'INV_' . preg_replace('/[^A-Za-z0-9._-]/', '_',
        (string) $data['data_invoice']['no_invoice']) . '.pdf',
        (string) $data['data_invoice']['no_invoice']);
}

public function report_invoice3($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    // Knitting: yang ditagih konsumennya - kecuali export. Lihat
    // _inv_tagih_ke_konsumen().
    $data['data_invoice'] = $this->_inv_tagih_ke_konsumen($id, $data['data_invoice']);
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number($id);
    $data['group_curr'] = $this->Model_nag->group_curr($id);
    $data['group_user'] = $this->Model_nag->group_user($id);

        //
    $html = $this->load->view('arnag/reportinvoice3', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function export_excel_invoice($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    // Knitting: yang ditagih konsumennya - kecuali export. Lihat
    // _inv_tagih_ke_konsumen().
    $data['data_invoice'] = $this->_inv_tagih_ke_konsumen($id, $data['data_invoice']);
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number($id);
    $data['group_curr'] = $this->Model_nag->group_curr($id);
        //
    $this->load->view('arnag/excelinvoice', $data);
}

/**
 * Ekspor Excel invoice - bentuknya mengikuti cetakan PDF desain baru.
 *
 * Tiga bentuk, sama seperti PDF-nya:
 *   - invoice export  -> arnag/excelinvoice_export_v2 (format Invoice EXIM CM;
 *                        knitting tidak ikut - lihat _cetak_export())
 *   - invoice biasa   -> arnag/excelinvoice_v2
 *   - $jenis=knitting -> arnag/excelinvoice_knitting_v2 (berkas kedua khusus NAK)
 *
 * Ekspor lamanya (export_excel_invoice) tidak disentuh - tetap bisa dipakai
 * lewat pilihan "Classic" di layar, persis seperti cetakan PDF.
 */
public function export_excel_invoice_v2($id, $jenis = '')
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $jenis = strtolower(trim((string) $jenis));

    // Invoice EXPORT: isinya dari booking Invoice EXIM, bukan baris SJ.
    $cetak_export = $jenis === 'knitting' ? null : $this->_cetak_export($id);
    if ($cetak_export) {
        $this->load->view('arnag/excelinvoice_export_v2', array(
            'data_cetak' => $cetak_export,
            'rekap' => $this->_rekap_export($cetak_export, $this->Model_nag->report_invoice_pot($id)),
            'status_invoice' => $cetak_export['header']['status'],
        ));
        return;
    }

    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    if (!$data['data_invoice']) {
        show_404();
    }
    $header = $this->Model_nag->inv_doc_header($id);
    $data['status_invoice'] = $header ? $header['status'] : '';

    if ($jenis === 'knitting') {
        $data['data_konsumen'] = $this->Model_nag->get_konsumen_invoice($id);
        $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail_knitting($id);
        $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot_knitting($id);
        $data['group_curr'] = $this->Model_nag->group_curr_knitting($id);
        $this->load->view('arnag/excelinvoice_knitting_v2', $data);
        return;
    }

    // Knitting: yang ditagih konsumennya - kecuali export. Lihat
    // _inv_tagih_ke_konsumen().
    $data['data_invoice'] = $this->_inv_tagih_ke_konsumen($id, $data['data_invoice']);
    $data['data_invoice_detail'] = $this->_inv_baris_lokal(
        $id, $this->Model_nag->report_invoice_detail($id));
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number($id);
    $data['group_curr'] = $this->Model_nag->group_curr($id);
    $this->load->view('arnag/excelinvoice_v2', $data);
}

public function export_excel_list_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer, $status)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_invoice"] = $this->Model_nag->cari_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer, $status);
    $data["periode_dari"] = $dt_dari_inv;
    $data["periode_sampai"] = $dt_sampai_inv;
    $this->load->view('arnag/export_list_invoice', $data);
}

public function export_excel_list_alokasi($dt_dari_kwt, $dt_sampai_kwt, $id_customer)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_alokasi"] = $this->Model_nag->cari_alokasi_report($dt_dari_kwt, $dt_sampai_kwt, $id_customer);
    $data["periode_dari"] = $dt_dari_kwt;
    $data["periode_sampai"] = $dt_sampai_kwt;
    $this->load->view('arnag/export_list_alokasi', $data);
}

public function export_excel_book_invoice($dt_dari, $dt_sampai, $id_customer, $status)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_book_invoice"] = $this->Model_nag->loadbookinvoice($dt_dari, $dt_sampai, $id_customer, $status);
    $data["periode_dari_book"] = $dt_dari;
    $data["periode_sampai_book"] = $dt_sampai;
        // $data["status_book"] = $status;
    $this->load->view('arnag/export_book_invoice', $data);
}

public function approvalinvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Second Approval Invoice';
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    // Tombol Set Back ke DRAFT membongkar isi invoicenya, jadi haknya sama
    // dengan Cancel di List Invoice - layarnya perlu tahu supaya pilihan yang
    // tidak boleh dipakai tidak usah ditawarkan.
    $data['boleh_cancel'] = $this->boleh_cancel_invoice();
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/approvalinvoice', $data);
    $this->load->view('templates/footer', $data);
}

//ubah september
public function approval_proformainvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Second Approval Proforma Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/approval_proformainvoice', $data);
    $this->load->view('templates/footer', $data);
}

//ubah september
public function approval_debitnote()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Second Approval Debit Note';
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/approval_debitnote', $data);
    $this->load->view('templates/footer', $data);
}    


public function cari_invoice_post($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    $data =  $this->Model_nag->cari_invoice_post($dt_dari_inv, $dt_sampai_inv, $profit_center);
    echo json_encode($data);
}

    //ubah september
public function cari_proforma_invoice_post($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_proforma_invoice_post($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

    //ubah september
public function cari_debitnote_post($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    $data =  $this->Model_nag->cari_debitnote_post($dt_dari_inv, $dt_sampai_inv, $profit_center);
    echo json_encode($data);
}

public function cari_invoice_second_approv($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    $data = $this->Model_nag->cari_invoice_second_approv($dt_dari_inv, $dt_sampai_inv, $profit_center);
    echo json_encode($data);
}

public function cari_proforma_invoice_second_approv($dt_dari_inv, $dt_sampai_inv)
{
    $data = $this->Model_nag->cari_proforma_invoice_second_approv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function cari_debitnote_second_approv($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    $data = $this->Model_nag->cari_debitnote_second_approv($dt_dari_inv, $dt_sampai_inv, $profit_center);
    echo json_encode($data);
}

public function approve_invoice()
{
    $id = $this->input->post('id_inv');
    $created_by = $this->session->userdata('username');
    $created_date = date('Y-m-d H:i:s');
    $result = $this->Model_nag->approve_invoice($id, $created_by, $created_date);
    $q = $this->db->query("SELECT no_invoice FROM tbl_book_invoice WHERE id = '$id'");
    $no_doc = ($q->row() && $q->row()->no_invoice) ? $q->row()->no_invoice : null;
    echo json_encode(['status' => (bool)$result, 'no_doc' => $no_doc]);
}

    //ubah september
public function approve_profinvoice()
{
    $id = $this->input->post('id_inv');
    $berhasil = $this->Model_nag->approve_profinvoice($id);
    $q = $this->db->query("SELECT no_proforma_invoice FROM tbl_invoice_proforma WHERE id = ?", array($id));
    $no_doc = ($q->row() && $q->row()->no_proforma_invoice) ? $q->row()->no_proforma_invoice : null;
    echo json_encode(array('status' => (bool) $berhasil, 'no_doc' => $no_doc));
}

    //ubah september
public function approve_debitnote()
{
    $id = $this->input->post('id_inv');
    $result = $this->Model_nag->approve_debitnote($id);
    $q = $this->db->query("SELECT no_dn FROM tbl_debitnote_h WHERE id = '$id'");
    $no_doc = ($q->row() && $q->row()->no_dn) ? $q->row()->no_dn : null;
    echo json_encode(['status' => (bool)$result, 'no_doc' => $no_doc]);
}

public function approve_invoice_second()
{
    $id = $this->input->post('id_inv');
    $created_by = $this->session->userdata('username');
    $created_date = date('Y-m-d H:i:s');

    // Jumlah baris jurnal dikembalikan model, dicatat tepat sesudah INSERT
    // jurnalnya. Dulu dibaca dari $this->db->affected_rows() di sini, padahal
    // model bisa menjalankan query lain sesudah itu (mis. jurnal service
    // charge) - angkanya jadi ikut berubah dan approve-nya dianggap gagal.
    $jurnal_rows = (int) $this->Model_nag->approve_invoice_second($id, $created_by, $created_date);
    $q = $this->db->query("SELECT no_invoice FROM tbl_book_invoice WHERE id = '$id'");
    $no_doc = ($q->row() && $q->row()->no_invoice) ? $q->row()->no_invoice : null;

    if ($jurnal_rows == 0) {
        $this->db->query("UPDATE tbl_book_invoice SET status = 'FIRST APPROVED', second_approve_by = NULL, second_approve_date = NULL WHERE id = '$id'");
        echo json_encode(['status' => false, 'reason' => 'jurnal_kosong', 'no_doc' => $no_doc]);
    } else {
        echo json_encode(['status' => true, 'no_doc' => $no_doc]);
    }
}

/**
 * Kembalikan invoice yang menunggu Second Approval ke POST atau DRAFT.
 *
 * Dua tujuan dengan akibat yang jauh berbeda, jadi mana yang dipakai harus
 * disebut pemanggilnya - tidak ditebak di sini:
 *   POST  - approval pertamanya dicabut. Isi invoicenya tidak disentuh; dia
 *           cuma mundur satu langkah ke layar First Approval.
 *   DRAFT - sama persis dengan Cancel di List Invoice (lihat
 *           _jalankan_cancel_invoice): isinya diarsipkan lalu dihapus, SJ-nya
 *           bebas lagi, nomor invoicenya tetap dipegang bookingnya.
 *
 * Yang boleh disentuh hanya yang statusnya masih FIRST APPROVED. Yang sudah
 * SECOND APPROVED jurnalnya sudah terbentuk - itu urusan Reverse Document.
 */
public function set_back_invoice_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'pesan' => 'Session expired, please log in again.'));
        return;
    }

    $tujuan = strtoupper(trim((string) $this->input->post('tujuan')));
    if (!in_array($tujuan, array('POST', 'DRAFT'), TRUE)) {
        echo json_encode(array('status' => FALSE,
            'pesan' => 'Unknown target status - please reload the page and try again.'));
        return;
    }
    // Yang ke DRAFT benar-benar membongkar isinya, jadi haknya disamakan dengan
    // Cancel. Yang ke POST cuma mencabut persetujuan yang baru saja diberikan.
    if ($tujuan === 'DRAFT' && !$this->boleh_cancel_invoice()) {
        echo json_encode(array('status' => FALSE,
            'pesan' => 'Your user is not allowed to send invoices back to DRAFT. Please ask the finance admin.'));
        return;
    }

    $id = (int) $this->input->post('id_inv');
    $inv = $id ? $this->Model_nag->getType($id) : null;
    if (!$inv) {
        echo json_encode(array('status' => FALSE, 'pesan' => 'Invoice not found - please refresh the list.'));
        return;
    }

    $status_lama = $this->Model_nag->status_book_invoice($id);
    if (strtoupper(trim($status_lama)) !== 'FIRST APPROVED') {
        echo json_encode(array('status' => FALSE,
            'pesan' => 'Only invoices waiting for second approval can be set back. This one is <b>'
                . htmlspecialchars($status_lama, ENT_QUOTES, 'UTF-8') . '</b>.'));
        return;
    }

    // Lihat cancel_invoice_json(): tulisan liar ditadah supaya balasannya tetap
    // JSON utuh, dan statusnya dibaca ULANG dari database sesudah prosesnya
    // jalan - yang dilaporkan keadaan sebenarnya, bukan sekadar "terkirim".
    ob_start();
    if ($tujuan === 'DRAFT') {
        $this->_jalankan_cancel_invoice($id);
    } else {
        $this->Model_nag->batal_first_approve($id);
    }
    $status_baru = $this->Model_nag->status_book_invoice($id);
    $bocor = (string) ob_get_clean();

    $jadi = strtoupper(trim($status_baru)) === $tujuan;
    if ($jadi) {
        $this->log_booking_invoice('Set Back Invoice', $inv->no_invoice,
            'Status ' . $status_lama . ' -> ' . $status_baru);
    }

    echo json_encode(array(
        'status'      => $jadi,
        'no_invoice'  => $inv->no_invoice,
        'status_lama' => $status_lama,
        'status_baru' => $status_baru,
        'catatan'     => $this->_ringkas_bocor($bocor),
        'pesan'       => $jadi ? ''
            : 'The invoice status is still ' . htmlspecialchars($status_baru, ENT_QUOTES, 'UTF-8')
              . ' - please check it again.',
    ));
}

public function approve_profinvoice_second()
{
    $id = $this->input->post('id_inv');
    $berhasil = $this->Model_nag->approve_profinvoice_second($id);
    $q = $this->db->query("SELECT no_proforma_invoice FROM tbl_invoice_proforma WHERE id = ?", array($id));
    $no_doc = ($q->row() && $q->row()->no_proforma_invoice) ? $q->row()->no_proforma_invoice : null;
    echo json_encode(array('status' => (bool) $berhasil, 'no_doc' => $no_doc));
}

public function approve_debitnote_second()
{
    $id = $this->input->post('id_inv');
    $result = $this->Model_nag->approve_debitnote_second($id);
    $q = $this->db->query("SELECT no_dn FROM tbl_debitnote_h WHERE id = '$id'");
    $no_doc = ($q->row() && $q->row()->no_dn) ? $q->row()->no_dn : null;
    echo json_encode(['status' => (bool)$result, 'no_doc' => $no_doc]);
}

    //Due Date Update

public function duedateupdate()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'DueDate Update';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['kode_duedate'] = $this->Model_nag->get_kode_duedate();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['load_duedate_inv'] = $this->Model_nag->load_duedate_invoice();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/duedateupdate', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_invoice_duedate($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_invoice_duedate($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}

public function save_duedate()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->save_duedate($data);
    echo json_encode(array("status" => TRUE));
}

public function update_duedate_bookinvoice($id_inv)
{

    $no_duedate = $this->input->post('no_duedate');
    $this->Model_nag->update_duedate_bookinvoice($id_inv, $no_duedate);
}

function cancel_duedate()
{
    $id = $this->input->post('id_modal_dd');
    $this->Model_nag->cancel_duedate($id);
    redirect('arnag/duedateupdate');
}

    //Proforma Invoice 
    // ubah september

/**
 * Layar input Proforma Invoice - satu layar untuk empat jenis.
 *
 * $tipe cuma menentukan pilihan awal dropdown Proforma Type: pi, pi-non-so,
 * dp, cbd. Menu DP & CBD yang lama bisa diarahkan ke sini dengan /dp atau
 * /cbd, jadi user langsung dapat tipe yang benar.
 */
/**
 * Buka layar Proforma Invoice untuk MENGUBAH proforma yang sudah ada.
 *
 * Layarnya sama dengan waktu membuat baru - barisnya disalin dulu ke tabel
 * sementara yang memang dibaca layar itu, jadi tidak ada layar kembar yang
 * harus dirawat dua kali. Yang membedakan cuma $pi_edit: isian header diisi
 * dari sana, dan nomornya tidak dibuatkan baru.
 *
 * Hanya proforma yang masih POST; yang sudah lewat approval dikembalikan ke
 * daftarnya dengan keterangan.
 */
function edit_proforma_invoice($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
    $pi = $this->Model_nag->pi_siapkan_edit($id);
    if (!$pi) {
        $this->session->set_flashdata('pesan_pi',
            'Only a proforma invoice that is still POST can be edited.');
        redirect('arnag/listproformainvoice');
        return;
    }

    $data['pi_edit'] = $pi;
    $data['tipe_awal'] = isset($pi['type_pi']) && trim((string) $pi['type_pi']) !== ''
        ? $pi['type_pi'] : 'PI';
    $data['kode_proforma_invoice'] = $pi['no_proforma_invoice'];
    $data['title'] = 'Edit Proforma Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    // Bank dari b_masterbank. Yang sedang dipakai PI ini ikut dikirim supaya
    // tetap ada di pilihan walau banknya sudah dinonaktifkan.
    $data['isi_bank'] = $this->Model_nag->load_bank_pi((int) $pi['id_bank']);
    $data['isi_ppn'] = $this->Model_nag->load_ppn();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

    // Periode yang masih terbuka: footer memakainya sebagai batas bawah
    // kalender. Harus dikirim seperti di layar buat-baru - kalau tidak,
    // peringatan PHP-nya tercetak di tengah skrip pemasang kalender dan
    // tidak ada tanggal yang bisa dipilih sama sekali.
    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/proformainvoice', $data);
    $this->load->view('templates/footer', $data);
}

/**
 * Lepas proforma lama tepat sebelum isi layar ditulis ulang.
 *
 * Dipanggil layar PI sebagai langkah pertama waktu Save dalam mode edit.
 * Nomornya dikembalikan supaya yang baru memakai nomor yang sama.
 */
function pi_hapus_untuk_edit_json()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }
    $hasil = $this->Model_nag->pi_hapus_untuk_edit((int) $this->input->post('id'));
    if (isset($hasil['gagal'])) {
        $this->output->set_status_header(422);
        echo json_encode(array('status' => FALSE, 'message' => $hasil['gagal']));
        return;
    }
    echo json_encode(array('status' => TRUE, 'no_pi' => $hasil['no_pi']));
}
function proformainvoice($tipe = '')
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $kode_inv = "";
    $data['kode_proforma_invoice'] = $this->Model_nag->get_kode_proforma_invoice($kode_inv);

    $peta = array('pi' => 'PI', 'pi-non-so' => 'PI NON SO', 'pinonso' => 'PI NON SO',
                  'dp' => 'DP', 'cbd' => 'CBD');
    $kunci = strtolower(trim((string) $tipe));
    $data['tipe_awal'] = isset($peta[$kunci]) ? $peta[$kunci] : 'PI';

    $data['title'] = 'Proforma Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    // Bank dari b_masterbank - tabel bank yang sekarang dipakai.
    $data['isi_bank'] = $this->Model_nag->load_bank_pi();
    $data['isi_ppn'] = $this->Model_nag->load_ppn();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/proformainvoice', $data);
    $this->load->view('templates/footer', $data);
        //
    $this->delete_invoice_detail_proforma_temporary();
}

    //ubah september 
function proformainvoice_dp_cbd()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $kode_inv = "";
    $type = "";
    $data['kode_proforma_invoice'] = $this->Model_nag->get_kode_proforma_invoice_cbd($kode_inv,$type);

    $data['title'] = 'Invoice DP & CBD';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['isi_ppn'] = $this->Model_nag->load_ppn();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/proformainvoice_dp_cbd', $data);
    $this->load->view('templates/footer', $data);
        //
    $this->delete_invoice_detail_proforma_temporary();
}

public function cari_prof_top($id)
{
    $data =  $this->Model_nag->cari_top($id);
    echo json_encode($data);
}

public function get_kode_proforma_invoice($kode_inv, $pc = 'NAG')
{ {
    $data = $this->Model_nag->get_kode_proforma_invoice($kode_inv, $pc);
    echo json_encode($data);
}
}

    //ubah september
public function get_kode_proforma_invoice_cbd($kode_inv, $type, $pc = 'NAG')
{ {
    $data = $this->Model_nag->get_kode_proforma_invoice_cbd($kode_inv, $type, $pc);
    echo json_encode($data);
}
}

    //ubah september
public function get_kode_cbd($kode)
{ {
    $data = $this->Model_nag->get_kode_cbd($kode);
    echo json_encode($data);
}
}

    //ubah septemb
public function cari_so_proforma($dt_dari_so_prof, $dt_sampai_so_prof, $id_customer)
{
    $data =  $this->Model_nag->cari_so_proforma($dt_dari_so_prof, $dt_sampai_so_prof, $id_customer);
    echo json_encode($data);
}

public function cari_so_proforma_cbd($dt_dari_so_prof, $dt_sampai_so_prof, $id_customer)
{
    $data =  $this->Model_nag->cari_so_proforma_cbd($dt_dari_so_prof, $dt_sampai_so_prof, $id_customer);
    echo json_encode($data);
}

public function simpan_invoice_detail_proforma_temporary()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_proforma_temporary($data);
    echo json_encode(array("status" => TRUE));
}

    //ubah september
public function simpan_so_detail_proforma_temporary()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_so_detail_proforma_temporary($data);
    echo json_encode(array("status" => TRUE));
}

public function load_invoice_detail_proforma_temporary()
{
    $data =  $this->Model_nag->load_invoice_detail_proforma_temporary();
    echo json_encode($data);
}

    //ubah september
public function load_so_detail_proforma_temporary()
{
    $data =  $this->Model_nag->load_so_detail_proforma_temporary();
    echo json_encode($data);
}

public function sum_grandtotal_proforma()
{
    $data =  $this->Model_nag->sum_grandtotal_proforma();
    echo json_encode($data);
}

public function delete_invoice_detail_proforma_temporary()
{
    $this->Model_nag->delete_invoice_detail_proforma_temporary();
}

    //ubah september
public function delete_so_detail_proforma_temporary()
{
    $this->Model_nag->delete_so_detail_proforma_temporary();
}

public function simpan_proforma_invoice_header()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_proforma_invoice_header($data);
    echo json_encode(array("status" => TRUE));
}

    //ubah september
public function simpan_proforma_invoice_header_cbd()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_proforma_invoice_header_cbd($data);
    echo json_encode(array("status" => TRUE));
}

public function simpan_proforma_invoice_detail()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_proforma_invoice_detail($data);
    echo json_encode(array("status" => TRUE));
}

    //ubah september
public function simpan_proforma_invoice_detail_cbd()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_proforma_invoice_detail_cbd($data);
    echo json_encode(array("status" => TRUE));
}

    //ubah september
public function simpan_proforma_invoice_detail_so()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_proforma_invoice_detail_so($data);
    echo json_encode(array("status" => TRUE));
}

    //ubah september
public function simpan_proforma_invoice_detail_so_cbd()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_proforma_invoice_detail_so_cbd($data);
    echo json_encode(array("status" => TRUE));
}

function listproformainvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //            
    $data['title'] = 'List Proforma Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        //
    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/listproformainvoice', $data);
    $this->load->view('templates/footer', $data);
}

    //ubah september
function listproformainvoice_dp_cbd()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //            
    $data['title'] = 'List Invoice DP & CBD';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        //
    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/listproformainvoice_dp_cbd', $data);
    $this->load->view('templates/footer', $data);
}

     //ubah september
function list_debitnote()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //            
    $data['title'] = 'List Debit Note';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        //
    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    // Hasil cancel dari halaman sebelumnya (lihat cancel_debnote).
    $data['dn_cancel_flash'] = $this->session->flashdata('dn_cancel');
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/list_debitnote', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_proforma_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_proforma_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}
    //ubah september
public function cari_proforma_invoice_cbd($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_proforma_invoice_cbd($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}

    //ubah september
public function cari_debit_note($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_debit_note($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}

public function update_faktur_pajak()
{

    $id          = $this->input->post('id_inv_prof');
    $faktur_pjk  = $this->input->post('no_paktur_pjk');
    $this->Model_nag->update_faktur_pajak($id, $faktur_pjk);
    redirect('arnag/listproformainvoice');
}

public function update_faktur_pajak_cbd()
{

    $id          = $this->input->post('id_inv_prof');
    $faktur_pjk  = $this->input->post('no_paktur_pjk');
    $this->Model_nag->update_faktur_pajak_cbd($id, $faktur_pjk);
    // Barisnya diisi dari daftar Proforma Invoice yang sudah digabung -
    // balikkan ke sana, bukan ke menu DP & CBD yang lama.
    redirect('arnag/listproformainvoice');
}

/**
 * Cetak Proforma Invoice - satu cetakan saja.
 *
 * Bentuk barisnya ditentukan user waktu memilih SO (Group By) dan sudah
 * tersimpan apa adanya, jadi di sini tidak ada lagi pilihan ringkas/detail.
 * Ruas kedua dibiarkan ada supaya tautan lama yang membawa mode tidak error.
 */
/**
 * Isi modal detail Proforma Invoice - header & baris SO-nya.
 *
 * Melayani proforma biasa maupun DP/CBD; keduanya bentuk datanya sama, cuma
 * tabelnya yang berbeda sebelum migrasi penyatuan dijalankan.
 */
public function proforma_detail_json($id, $sumber = 'PI')
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }
    $cbd = strtoupper(trim((string) $sumber)) === 'CBD';
    $header = $cbd
        ? $this->Model_nag->report_proforma_invoice_cbd($id)
        : $this->Model_nag->report_proforma_invoice($id);
    if (!$header) {
        $this->output->set_status_header(404);
        echo json_encode(array('status' => FALSE, 'message' => 'Proforma invoice not found.'));
        return;
    }
    $baris = $cbd
        ? $this->Model_nag->report_proforma_invoice_detail_cbd($id)
        : $this->Model_nag->report_proforma_invoice_detail($id);
    $jumlah = $cbd
        ? $this->Model_nag->report_proforma_invoice_grandtotal_cbd($id)
        : $this->Model_nag->report_proforma_invoice_grandtotal($id);

    // Angka rekapnya digabung ke header supaya layar cukup membaca satu tempat.
    foreach (array('total', 'twot', 'ppn', 'dp') as $k) {
        $header[$k] = isset($jumlah[$k]) ? $jumlah[$k] : '0.00';
    }
    $header['grand_total'] = number_format(
        (float) str_replace(',', '', (string) $header['total']), 2, '.', ',');

    echo json_encode(array('status' => TRUE, 'header' => $header, 'baris' => $baris));
}
/**
 * Cetakan PDF Proforma Invoice.
 *
 * Ruas kedua memilih versinya:
 *   (kosong) - versi biasa, bertanda terbit elektronik APPROVED
 *   'ttd'    - versi tanda tangan manual: stempelnya dilepas, diganti
 *              kolom tanda tangan di bawah blok pembayaran. Dipakai
 *              knitting; tombolnya cuma muncul untuk PI NAK.
 *
 * Nilai lain diabaikan - tautan lama membawa mode ringkas/detail dan
 * tidak boleh error.
 */
public function report_proforma_invoice($id, $mode = '')
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['pi_ttd_manual'] = strtolower(trim((string) $mode)) === 'ttd';
    $data['data_proforma_invoice'] = $this->Model_nag->report_proforma_invoice($id);
    $data['data_proforma_invoice_detail'] = $this->Model_nag->report_proforma_invoice_detail($id);
    $data['data_proforma_invoice_total'] = $this->Model_nag->report_proforma_invoice_total($id);
    $data['data_proforma_invoice_grandtotal'] = $this->Model_nag->report_proforma_invoice_grandtotal($id);
    $data['data_proforma_diskon'] = $this->Model_nag->report_proforma_diskon($id);
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        //
    // Cetakan desain baru - bentuknya mengikuti Commercial Invoice.
    // Yang lama disimpan di arnag/reportproformainvoice.php.
    $html = $this->load->view('arnag/reportproformainvoice_v2', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

    //ubah september
/**
 * Cetakan PDF Proforma Invoice DP & CBD.
 *
 * Ruas keduanya sama dengan report_proforma_invoice(): 'ttd' untuk versi
 * tanda tangan manual.
 */
public function report_proforma_invoice_cbd($id, $mode = '')
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['pi_ttd_manual'] = strtolower(trim((string) $mode)) === 'ttd';
    $data['data_proforma_invoice_cbd'] = $this->Model_nag->report_proforma_invoice_cbd($id);
    $data['data_proforma_invoice_detail_cbd'] = $this->Model_nag->report_proforma_invoice_detail_cbd($id);
    $data['data_proforma_invoice_total_cbd'] = $this->Model_nag->report_proforma_invoice_total_cbd($id);
    $data['data_proforma_invoice_grandtotal_cbd'] = $this->Model_nag->report_proforma_invoice_grandtotal_cbd($id);
    $data['data_proforma_diskon_cbd'] = $this->Model_nag->report_proforma_diskon_cbd($id);
    $data['data_invoice_dpcbd'] = $this->Model_nag->report_proforma_invoice_tot_dp($id);
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        //
    // Cetakannya sama dengan Proforma Invoice biasa - bentuknya memang
    // satu keluarga; yang membedakan cuma jenis & nilai yang ditagih di
    // muka. Namanya dipetakan supaya cetakannya tidak perlu tahu bedanya.
    $data['data_proforma_invoice'] = $data['data_proforma_invoice_cbd'];
    $data['data_proforma_invoice_detail'] = $data['data_proforma_invoice_detail_cbd'];
    $data['data_proforma_invoice_total'] = $data['data_proforma_invoice_total_cbd'];
    $data['data_proforma_invoice_grandtotal'] = $data['data_proforma_invoice_grandtotal_cbd'];
    $data['data_proforma_diskon'] = $data['data_proforma_diskon_cbd'];
    $html = $this->load->view('arnag/reportproformainvoice_v2', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}


    //ubah september
// ── Cetak Debit Note: PDF-nya digabung dengan supporting document ────────────
// DN yang tanggalnya mulai dari sini dicetak dengan desain PDF baru; yang
// lebih lama tetap memakai template lama supaya dokumen yang sudah beredar
// tidak berubah tampilannya. Kalau batasnya bergeser, ubah tanggal ini saja.
const DN_PDF_DESAIN_BARU_SEJAK = '2026-09-16';

private function _dn_desain_baru($tgl_dn)
{
    $tgl = substr(trim((string) $tgl_dn), 0, 10);
    return $tgl !== '' && $tgl >= self::DN_PDF_DESAIN_BARU_SEJAK;
}

// mPDF untuk desain baru: marginnya lebih rapat, bagian bawah disisakan untuk
// kaki halaman (pita + nama perusahaan), dan font tulis tangan Dancing Script
// (OFL, ikut disimpan di assets/build/fonts) didaftarkan untuk kata "Caring".
private function _dn_mpdf_baru()
{
    $bawaan = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $font = (new \Mpdf\Config\FontVariables())->getDefaults();

    $mpdf = new \Mpdf\Mpdf(array(
        'margin_top' => 7,
        'margin_bottom' => 30,
        // Jarak dari tepi bawah kertas ke kaki halaman. Bawaan mPDF 9mm, dan
        // kaki halaman tumbuh KE ATAS dari titik itu - dengan pita setinggi 16mm
        // hasilnya menabrak isi tabel. Jaraknya dirapatkan, margin bawah
        // dilebihkan: 30mm > 4mm + tinggi kaki halaman.
        'margin_footer' => 4,
        'margin_left' => 8,
        'margin_right' => 8,
        'fontDir' => array_merge($bawaan['fontDir'], array(FCPATH . 'assets/build/fonts/dancing-script')),
        'fontdata' => $font['fontdata'] + array(
            'dancingscript' => array('R' => 'DancingScript.ttf'),
        ),
    ));

    // Catatan: setAutoBottomMargin TIDAK dipakai. mPDF menghitung tinggi kaki
    // halaman tanpa memperhitungkan tinggi gambar pita, jadi hasilnya malah
    // terlalu kecil (9mm) dan isi tabel tertimpa. Margin bawah dipatok manual
    // di atas, harus >= tinggi pita + baris tulisan kaki halaman.

    return $mpdf;
}

// Menyusun PDF Debit Note (isinya saja, lampiran belum disambung) beserta
// nomornya. Dipakai bareng oleh tombol Print dan tombol Email supaya isi PDF
// keduanya selalu sama.
private function _dn_laporan($id, $dari_memo = false)
{
    $data['data_debit_note'] = $this->Model_nag->report_debit_note($id);
    $data['data_debit_note_det'] = $this->Model_nag->report_debit_note_det($id);
    $data['data_debit_note_det2'] = $dari_memo
        ? $this->Model_nag->report_debit_note_det_memo($id)
        : $this->Model_nag->report_debit_note_det2($id);
    $data['data_proforma_invoice_total_cbd'] = $this->Model_nag->report_proforma_invoice_total_cbd($id);
    $data['data_proforma_invoice_grandtotal_cbd'] = $this->Model_nag->report_proforma_invoice_grandtotal_cbd($id);
    $data['data_proforma_diskon_cbd'] = $this->Model_nag->report_proforma_diskon_cbd($id);
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

    // DN mulai tanggal batas dicetak dengan desain baru; sebelum itu tetap
    // memakai template lama supaya dokumen lama tidak berubah tampilannya.
    if ($this->_dn_desain_baru($data['data_debit_note']['tgl_dn'])) {
        $data['alamat_bank'] = $dari_memo
            ? $data['data_debit_note']['bank_address']
            : $data['data_debit_note']['bank_address'];
        $mpdf = $this->_dn_mpdf_baru();
        $html = $this->load->view('arnag/reportdebitnote_v2', $data, true);
    } else {
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->setFooter('{PAGENO} / {nbpg}');
        $html = $this->load->view($dari_memo ? 'arnag/reportdebitnote_memo' : 'arnag/reportdebitnote', $data, true);
    }
    $mpdf->WriteHTML($html);

    return array('mpdf' => $mpdf, 'no_dn' => $data['data_debit_note']['no_dn']);
}

private function _dn_nama_file($no_dn)
{
    return 'DN_' . preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $no_dn) . '.pdf';
}

// Menulis PDF akhir (isi DN + lampirannya) ke folder sementara lalu
// mengembalikan letak berkasnya. Pemanggil wajib menghapus berkas di kunci
// 'tmp' setelah selesai.
private function _dn_file_gabungan($mpdf, $id_dn, $no_dn, $docs = null)
{
    $folder_tmp = FCPATH . 'uploads/debitnote/tmp';
    if (!is_dir($folder_tmp)) {
        @mkdir($folder_tmp, 0755, true);
    }
    $tmp_dn    = $folder_tmp . '/cetak_' . (int) $id_dn . '_' . uniqid() . '.pdf';
    $tmp_hasil = $folder_tmp . '/gabung_' . (int) $id_dn . '_' . uniqid() . '.pdf';
    $mpdf->Output($tmp_dn, \Mpdf\Output\Destination::FILE);

    $kirim = $tmp_dn;
    $docs = $docs === null ? $this->Model_nag->get_dn_docs($id_dn) : $docs;
    if ($docs) {
        try {
            $lampiran = array();
            foreach ($docs as $doc) {
                $lampiran[] = array(
                    'path' => FCPATH . $doc['file_path'],
                    'nama' => $doc['original_name'],
                );
            }

            $this->load->library('Dn_pdf_gabung');
            $this->dn_pdf_gabung->gabung($tmp_dn, $lampiran, $tmp_hasil, $no_dn);
            if (is_file($tmp_hasil) && filesize($tmp_hasil) > 0) {
                $kirim = $tmp_hasil;
            }
        } catch (\Exception $e) {
            // Penggabungan gagal - Debit Note-nya sendiri tetap harus keluar.
            log_message('error', 'Gabung PDF Debit Note gagal: ' . $e->getMessage());
        }
    }

    return array('path' => $kirim, 'tmp' => array($tmp_dn, $tmp_hasil));
}

// Alamat tujuan dikirim lewat URL dalam bentuk base64url supaya tidak
// bertabrakan dengan aturan karakter URI CodeIgniter.
private function _dn_email_tujuan($sandi)
{
    $sandi = str_replace(array('-', '_'), array('+', '/'), (string) $sandi);
    $sisa = strlen($sandi) % 4;
    if ($sisa) {
        $sandi .= str_repeat('=', 4 - $sisa);
    }
    $alamat = trim((string) base64_decode($sandi, true));

    return filter_var($alamat, FILTER_VALIDATE_EMAIL) ? $alamat : '';
}
// mPDF tidak bisa mengimpor halaman dari PDF lain, jadi hasil mPDF ditulis ke
// file sementara dulu, lalu disambung dengan lampirannya oleh library
// Dn_pdf_gabung (FPDI + TCPDF).
// Kalau DN belum punya lampiran, PDF-nya dikirim langsung dari mPDF seperti
// sebelumnya - tanpa proses tambahan.
private function _dn_cetak($mpdf, $id_dn, $no_dn)
{
    $nama_file = $this->_dn_nama_file($no_dn);
    $docs = $this->Model_nag->get_dn_docs($id_dn);

    // Tanpa lampiran, PDF-nya dikirim langsung dari mPDF - tidak perlu singgah
    // ke berkas sementara.
    if (!$docs) {
        $mpdf->Output($nama_file, \Mpdf\Output\Destination::INLINE);
        return;
    }

    $hasil = $this->_dn_file_gabungan($mpdf, $id_dn, $no_dn, $docs);
    if (is_file($hasil['path']) && filesize($hasil['path']) > 0) {
        while (ob_get_level()) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nama_file . '"');
        header('Content-Length: ' . filesize($hasil['path']));
        header('X-Content-Type-Options: nosniff');
        readfile($hasil['path']);
    }

    foreach ($hasil['tmp'] as $f) {
        if (is_file($f)) {
            @unlink($f);
        }
    }
    exit;
}

// Menyusun berkas .eml (PDF Debit Note + lampirannya menempel) - dipakai bareng
// oleh unduhan .eml (email_debitnote) dan jalur Outlook langsung (email_siapkan).
// Mengembalikan array('nama' => 'DN_xxx.eml', 'isi' => ...) atau null kalau
// PDF-nya gagal disusun.
private function _dn_susun_eml($id, $tipe, $to)
{
    $laporan = $this->_dn_laporan($id, $tipe === 'memo');
    $no_dn = $laporan['no_dn'];
    $hasil = $this->_dn_file_gabungan($laporan['mpdf'], $id, $no_dn);

    $isi_pdf = (is_file($hasil['path']) && filesize($hasil['path']) > 0)
        ? file_get_contents($hasil['path'])
        : '';
    foreach ($hasil['tmp'] as $f) {
        if (is_file($f)) {
            @unlink($f);
        }
    }
    if ($isi_pdf === '') {
        return null;
    }

    $nama_pdf = $this->_dn_nama_file($no_dn);
    // Badan pesan sengaja dikosongkan - isinya ditulis sendiri di Outlook.
    $isi_pesan = '';

    $this->load->library('Dn_email');
    $eml = $this->dn_email->buat_eml(array(
        'to' => $to,
        'subjek' => 'Debit Note ' . $no_dn,
        'isi' => $isi_pesan,
        'lampiran' => array(
            array('nama' => $nama_pdf, 'tipe' => 'application/pdf', 'isi' => $isi_pdf),
        ),
    ));

    return array('nama' => substr($nama_pdf, 0, -4) . '.eml', 'isi' => $eml);
}

// Tombol "Email" di daftar DN (jalur unduhan). Menghasilkan berkas .eml berisi
// pesan siap kirim; di Windows berkas itu dibuka Outlook sebagai jendela tulis.
public function email_debitnote($id, $tipe = 'biasa', $tujuan = '')
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    // Segmen tujuan boleh tidak ada - berarti To sengaja dikosongkan supaya
    // diisi langsung di Outlook. Yang ditolak cuma isian yang salah bentuk.
    $to = '';
    if (trim((string) $tujuan) !== '') {
        $to = $this->_dn_email_tujuan($tujuan);
        if ($to === '') {
            show_error('Alamat email tujuan tidak terbaca atau tidak valid.', 400, 'Email Debit Note');
        }
    }

    $eml = $this->_dn_susun_eml($id, $tipe, $to);
    if ($eml === null) {
        show_error('PDF Debit Note gagal disusun.', 500, 'Email Debit Note');
    }

    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: message/rfc822');
    header('Content-Disposition: attachment; filename="' . $eml['nama'] . '"');
    header('Content-Length: ' . strlen($eml['isi']));
    header('X-Content-Type-Options: nosniff');
    echo $eml['isi'];
    exit;
}

// ── Email DN: jalur "Outlook langsung" lewat protokol nagdn: ─────────────────
// Alur: halaman membuat KUNCI acak -> POST email_siapkan (butuh sesi) menyusun
// .eml ke application/cache/dn_email/ -> browser membuka
// nagdn:KUNCI/<skema>/<alamat aplikasi yang sedang dibuka>, mis. nagdn:KUNCI/http/10.10.5.60/ar/
// -> skrip kecil di PC pengguna mencocokkan alamat itu dengan daftar server
// yang dipasang di PC, lalu mengambil email_ambil/KUNCI dari server itu saja
// (tanpa sesi; sekali pakai, berumur 120 detik, harus dari IP dan alamat yang
// sama) dan membukanya di Outlook.
// Aplikasi bisa dibuka dari beberapa alamat/server (10.10.5.60, 10.10.5.12,
// DDNS); kunci yang dibuat lewat satu alamat hanya dilayani alamat itu.
// Tidak ada tabel/kolom baru: status disimpan sebagai berkas di
// application/cache, yang sudah ditolak dari web oleh application/.htaccess.
// Berkas per kunci: .json (meta) .tmp/.eml (isi) .nama .ping (skrip sudah
// menghubungi) .tolak (IP beda) .batal (pengguna memilih unduh) .diambil.

// Umur kunci (detik, sejak email_siapkan dimulai). Halaman berhenti menunggu
// dan membatalkan kunci sebelum batas ini; skrip PC berhenti mencoba lebih dulu.
const DN_EMAIL_UMUR_KUNCI = 120;
// Batas ukuran .eml yang diterima skrip PC (sama dengan BATAS_UKURAN di dn-email.vbs).
const DN_EMAIL_MAKS_BYTE = 41943040;

private function _dn_json($kode, array $data)
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    set_status_header($kode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    // Penanda bahwa jawaban ini dari aplikasi AR. Skrip PC mengabaikan jawaban
    // tanpa penanda (halaman router, alamat/port yang salah, dll).
    header('X-Nag-DnEmail: 2');
    echo json_encode($data);
    exit;
}

private function _dn_email_folder()
{
    $folder = APPPATH . 'cache/dn_email';
    if (!is_dir($folder)) {
        @mkdir($folder, 0700, true);
    }
    // Pelindung kalau application/.htaccess tidak dibaca server (AllowOverride None).
    if (!is_file($folder . '/index.html')) {
        @file_put_contents($folder . '/index.html', '');
        @file_put_contents($folder . '/.htaccess', "Require all denied\n");
    }
    return $folder;
}

private function _dn_email_kunci_sah($kunci)
{
    // \z, bukan $: $ masih meloloskan kunci yang diakhiri baris baru.
    return is_string($kunci) && preg_match('/^[A-Za-z0-9_-]{43}\z/', $kunci) === 1;
}

// IP pemanggil untuk ikatan kunci. Semua alamat loopback dianggap satu: di PC
// yang sama browser bisa datang lewat ::1 sementara skrip Windows lewat
// 127.0.0.1 - kalau dibandingkan mentah, kuncinya selalu ditolak. IPv4 yang
// masuk lewat soket dual-stack ('::ffff:a.b.c.d') disamakan dengan IPv4 biasa.
private function _dn_email_ip()
{
    $ip = (string) $this->input->ip_address();
    if ($ip === '::1' || strpos($ip, '127.') === 0 || strcasecmp($ip, '::ffff:127.0.0.1') === 0) {
        return 'loopback';
    }
    if (stripos($ip, '::ffff:') === 0 && filter_var(substr($ip, 7), FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return substr($ip, 7);
    }
    return $ip;
}

// Alamat (host[:port]) yang dipakai membuka aplikasi, dalam bentuk baku: huruf
// kecil, tanpa :80/:443.
private function _dn_email_host()
{
    $host = strtolower(trim((string) $this->input->server('HTTP_HOST')));
    return preg_replace('/:(80|443)$/', '', $host);
}

// Penanda "PC ini sudah memasang skrip" hanya dipakai di jaringan kantor:
// aplikasi dibuka lewat IP/localhost (bukan nama DDNS - lewat hairpin NAT semua
// PC terlihat sebagai IP router) dan IP pemanggil privat. IP publik dipakai
// bersama banyak PC, jadi tidak pernah ditandai.
private function _dn_email_lan()
{
    $host = trim(preg_replace('/:\d+$/', '', $this->_dn_email_host()), '[]');
    if ($host !== 'localhost' && filter_var($host, FILTER_VALIDATE_IP) === false) {
        return false;
    }
    $ip = $this->_dn_email_ip();
    if ($ip === 'loopback') {
        return true;
    }
    return filter_var($ip, FILTER_VALIDATE_IP) !== false
        && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
}

// log_threshold aplikasi 0, jadi jejak fitur ini ditulis ke berkasnya sendiri
// (application/logs sudah tertutup dari web).
private function _dn_email_log($pesan)
{
    @file_put_contents(
        APPPATH . 'logs/dn_email-' . date('Y-m-d') . '.log',
        date('H:i:s') . ' ' . $pesan . "\n",
        FILE_APPEND | LOCK_EX
    );
}

// Kunci dibuang setelah 15 menit, penanda PC setelah 90 hari.
private function _dn_email_bersihkan($folder)
{
    $daftar = glob($folder . '/*');
    foreach ($daftar ? $daftar : array() as $f) {
        if (in_array(basename($f), array('index.html', '.htaccess'), true)) {
            continue;
        }
        $umur = strpos(basename($f), 'pc_') === 0 ? 7776000 : 900;
        if (is_file($f) && filemtime($f) < time() - $umur) {
            @unlink($f);
        }
    }
}

private function _dn_email_waktu_kunci($dasar)
{
    $meta = is_file($dasar . '.json') ? json_decode((string) file_get_contents($dasar . '.json'), true) : null;
    return is_array($meta) ? (int) $meta['waktu'] : 0;
}

private function _dn_email_penanda_pc()
{
    return $this->_dn_email_folder() . '/pc_' . md5($this->_dn_email_ip());
}

// Skrip PC tidak membawa cookie; jangan tinggalkan berkas sesi kosong tiap kali
// skrip itu memanggil. Kalau ada cookie (dibuka dari browser), sesi dibiarkan.
private function _dn_tanpa_sesi()
{
    if ($this->input->cookie($this->config->item('sess_cookie_name')) === null) {
        $this->session->sess_destroy();
    }
}

// POST dari halaman (bersesi): susun .eml untuk KUNCI buatan browser.
public function email_siapkan()
{
    $user = (string) $this->session->userdata('username');
    if ($user === '') {
        $this->_dn_json(401, array('pesan' => 'Session expired. Please log in again.'));
    }
    // X-Requested-With hanya bisa dikirim lintas situs lewat preflight CORS yang
    // tidak pernah dijawab server ini -> menutup CSRF (csrf_protection mati).
    if ($this->input->method() !== 'post' || !$this->input->is_ajax_request()) {
        $this->_dn_json(400, array('pesan' => 'Invalid request.'));
    }
    $kunci  = (string) $this->input->post('kunci');
    $id     = (int) $this->input->post('id');
    $tipe   = $this->input->post('tipe') === 'memo' ? 'memo' : 'biasa';
    $tujuan = trim((string) $this->input->post('tujuan'));
    if (!$this->_dn_email_kunci_sah($kunci) || $id <= 0) {
        $this->_dn_json(400, array('pesan' => 'Invalid request.'));
    }
    $to = '';
    if ($tujuan !== '') {
        $to = $this->_dn_email_tujuan($tujuan);
        if ($to === '') {
            $this->_dn_json(400, array('pesan' => 'Recipient address is not valid.'));
        }
    }
    // Lepas kunci berkas sesi: menyusun PDF bisa beberapa detik dan jangan
    // menahan permintaan lain dari browser yang sama (email_status).
    session_write_close();

    $folder = $this->_dn_email_folder();
    if (!is_dir($folder) || !is_writable($folder)) {
        $this->_dn_email_log('siapkan GAGAL folder tidak bisa ditulis: ' . $folder);
        // Unduhan .eml tidak memakai folder ini, jadi masih bisa dipakai.
        $this->_dn_json(500, array('pesan' => 'The server cannot prepare emails for Outlook right now.', 'unduh' => true));
    }
    $this->_dn_email_bersihkan($folder);

    // Mode 'x' gagal kalau berkasnya sudah ada: satu kunci hanya bisa diklaim sekali.
    $h = @fopen($folder . '/' . $kunci . '.json', 'x');
    if (!$h) {
        $this->_dn_json(409, array('pesan' => 'Please try again.'));
    }
    fwrite($h, json_encode(array(
        'user'  => $user,
        'ip'    => $this->_dn_email_ip(),
        'host'  => $this->_dn_email_host(),
        'waktu' => time(),
        'id'    => $id,
    )));
    fclose($h);
    $this->_dn_email_log('siapkan user=' . $user . ' ip=' . $this->_dn_email_ip() . ' host=' . $this->_dn_email_host() . ' id=' . $id);

    $eml = $this->_dn_susun_eml($id, $tipe, $to);
    $dasar = $folder . '/' . $kunci;
    if ($eml === null) {
        @unlink($dasar . '.json');
        $this->_dn_json(500, array('pesan' => 'The Debit Note PDF could not be built.'));
    }
    // Skrip PC menolak .eml di atas batas ini; lebih baik langsung ke unduhan.
    if (strlen($eml['isi']) > self::DN_EMAIL_MAKS_BYTE) {
        @unlink($dasar . '.json');
        $this->_dn_json(500, array('pesan' => 'This email is too large to open in Outlook automatically.', 'unduh' => true));
    }
    // Pengguna sudah membatalkan / sudah lewat batas selagi PDF disusun.
    if (is_file($dasar . '.batal') || time() - $this->_dn_email_waktu_kunci($dasar) > self::DN_EMAIL_UMUR_KUNCI) {
        $this->_dn_json(410, array('pesan' => 'The email request has expired.'));
    }
    $sementara = $dasar . '.tmp';
    $tulis = file_put_contents($sementara, $eml['isi'], LOCK_EX);
    @file_put_contents($dasar . '.nama', $eml['nama'], LOCK_EX);
    // rename atomik: skrip PC hanya pernah melihat .eml yang sudah utuh.
    if ($tulis !== strlen($eml['isi']) || !@rename($sementara, $dasar . '.eml')) {
        @unlink($sementara);
        @unlink($dasar . '.json');
        $this->_dn_email_log('siapkan GAGAL menulis .eml ' . $kunci);
        $this->_dn_json(500, array('pesan' => 'The server cannot prepare emails for Outlook right now.', 'unduh' => true));
    }

    $this->_dn_json(200, array('ok' => true));
}

// GET dari skrip PC (tanpa sesi). 404 = belum siap / kunci asing di alamat ini;
// 410 = dibatalkan, kedaluwarsa, atau sudah diambil.
public function email_ambil($kunci = '')
{
    $this->_dn_tanpa_sesi();
    if (!$this->_dn_email_kunci_sah($kunci)) {
        $this->_dn_json(404, array());
    }
    $folder = $this->_dn_email_folder();
    $dasar = $folder . '/' . $kunci;
    if (!is_file($dasar . '.json')) {
        $this->_dn_json(404, array());
    }
    $meta = json_decode((string) file_get_contents($dasar . '.json'), true);
    // Kunci yang dibuat lewat alamat lain dianggap asing di alamat ini.
    if (!is_array($meta) || (isset($meta['host']) && (string) $meta['host'] !== $this->_dn_email_host())) {
        $this->_dn_json(404, array());
    }
    if (is_file($dasar . '.batal') || time() - (int) $meta['waktu'] > self::DN_EMAIL_UMUR_KUNCI) {
        @unlink($dasar . '.eml');
        $this->_dn_json(410, array('alasan' => is_file($dasar . '.batal') ? 'batal' : 'kedaluwarsa'));
    }
    // Skrip jalan di PC yang sama dengan browser dan lewat alamat yang sama,
    // jadi IP-nya harus sama. Beda berarti proxy/VPN - halaman memberi tahu.
    if ((string) $meta['ip'] !== $this->_dn_email_ip()) {
        @touch($dasar . '.tolak');
        $this->_dn_email_log('ambil DITOLAK ip siapkan=' . $meta['ip'] . ' ip ambil=' . $this->_dn_email_ip() . ' host=' . $this->_dn_email_host());
        $this->_dn_json(403, array('alasan' => 'ip'));
    }
    // Skrip sudah menghubungi server: halaman berhenti menunggu "skrip tidak ada".
    @touch($dasar . '.ping');
    $eml_f = $dasar . '.eml';
    $ambil_f = $dasar . '.diambil';
    // Sekali pakai: yang kalah balapan rename mendapat 404.
    if (!is_file($eml_f) || !@rename($eml_f, $ambil_f)) {
        // Sudah diambil sebelumnya (mis. transfernya tadi terputus): jangan ditunggu lagi.
        if (is_file($ambil_f)) {
            $this->_dn_json(410, array('alasan' => 'diambil'));
        }
        $this->_dn_json(404, array());
    }
    $isi = (string) file_get_contents($ambil_f);
    @file_put_contents($ambil_f, '');          // tinggal penanda untuk email_status
    $nama = is_file($dasar . '.nama') ? (string) file_get_contents($dasar . '.nama') : 'DebitNote.eml';
    $this->_dn_email_log('ambil OK ' . $nama . ' user=' . $meta['user'] . ' ip=' . $this->_dn_email_ip() . ' host=' . $this->_dn_email_host());

    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: message/rfc822');
    header('Content-Disposition: attachment; filename="DebitNote.eml"');
    header('Content-Length: ' . strlen($isi));
    header('X-Dn-Nama: ' . preg_replace('/[^A-Za-z0-9._-]/', '_', $nama));
    header('X-Nag-DnEmail: 2');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo $isi;
    exit;
}

// GET dari halaman (bersesi): sampai mana skrip PC memproses kunci ini.
public function email_status($kunci = '')
{
    $user = (string) $this->session->userdata('username');
    session_write_close();
    if ($user === '' || !$this->_dn_email_kunci_sah($kunci)) {
        $this->_dn_json(400, array('status' => 'tidak_ada'));
    }
    $dasar = $this->_dn_email_folder() . '/' . $kunci;
    $meta = is_file($dasar . '.json') ? json_decode((string) file_get_contents($dasar . '.json'), true) : null;
    if (!is_array($meta) || $meta['user'] !== $user) {
        $this->_dn_json(200, array('status' => 'tidak_ada'));
    }
    $status = 'disusun';
    if (is_file($dasar . '.diambil')) {
        $status = 'diambil';
    } elseif (is_file($dasar . '.tolak')) {
        $status = 'ditolak';
    } elseif (is_file($dasar . '.batal')) {
        $status = 'dibatalkan';
    } elseif (is_file($dasar . '.ping')) {
        $status = 'dihubungi';
    } elseif (is_file($dasar . '.eml')) {
        $status = 'siap';
    }
    $this->_dn_json(200, array('status' => $status));
}

// GET dari halaman (bersesi): PC ini sudah memasang skrip pembantu? Hanya
// dijawab di jaringan kantor (lihat _dn_email_lan); di luar itu halaman
// mengandalkan ingatan browser per alamat.
public function email_handler()
{
    $ada = (bool) $this->session->userdata('username');
    session_write_close();
    // Dipanggil tiap halaman daftar dibuka: tempat yang pas membuang kunci lama
    // (berisi PDF DN) yang tidak pernah diambil.
    $this->_dn_email_bersihkan($this->_dn_email_folder());
    $f = $this->_dn_email_penanda_pc();
    $ada = $ada && $this->_dn_email_lan() && is_file($f) && filemtime($f) > time() - 7776000;
    $this->_dn_json(200, array('terpasang' => $ada, 'waktu' => $ada ? filemtime($f) : 0, 'versi' => 2));
}

// GET dari pemasang di PC (tanpa sesi). Hanya bisa menandai IP pemanggil
// sendiri, dan hanya di jaringan kantor.
public function email_handler_daftar()
{
    $this->_dn_tanpa_sesi();
    $lan = $this->_dn_email_lan();
    if ($lan) {
        @touch($this->_dn_email_penanda_pc());
    }
    $this->_dn_json(200, array('ok' => true, 'ditandai' => $lan, 'versi' => 2));
}

// POST dari halaman (bersesi): batalkan kunci yang masih menunggu supaya Outlook
// tidak terbuka dua kali. Rename .eml bersaing dengan rename di email_ambil -
// tepat satu yang menang. Kalau skrip sudah lebih dulu mengambil, jawabannya
// diambil:true dan halaman tidak ikut mengunduh. Penanda PC tidak dihapus.
public function email_handler_lupa()
{
    $user = (string) $this->session->userdata('username');
    session_write_close();
    if ($user === '' || !$this->input->is_ajax_request()) {
        $this->_dn_json(400, array());
    }
    $kunci = (string) $this->input->post('kunci');
    if ($this->_dn_email_kunci_sah($kunci)) {
        $dasar = $this->_dn_email_folder() . '/' . $kunci;
        $meta = is_file($dasar . '.json') ? json_decode((string) file_get_contents($dasar . '.json'), true) : null;
        if (is_array($meta) && $meta['user'] === $user) {
            @touch($dasar . '.batal');
            if (@rename($dasar . '.eml', $dasar . '.dibuang')) {
                @unlink($dasar . '.dibuang');
            } elseif (is_file($dasar . '.diambil')) {
                $this->_dn_json(200, array('ok' => true, 'diambil' => true));
            }
        }
    }
    $this->_dn_json(200, array('ok' => true, 'diambil' => false));
}
public function report_debit_note($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $laporan = $this->_dn_laporan($id, false);
    // Lampiran DN ikut disambung ke PDF ini (lihat _dn_cetak).
    $this->_dn_cetak($laporan['mpdf'], $id, $laporan['no_dn']);
}

    //ubah september
public function report_debit_note_memo($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $laporan = $this->_dn_laporan($id, true);
    // Lampiran DN ikut disambung ke PDF ini (lihat _dn_cetak).
    $this->_dn_cetak($laporan['mpdf'], $id, $laporan['no_dn']);
}


public function excel_pi_invoice($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //           
    $data['data_proforma_invoice'] = $this->Model_nag->report_proforma_invoice($id);
    $data['data_proforma_invoice_detail'] = $this->Model_nag->report_proforma_invoice_detail($id);
    $data['data_proforma_invoice_total'] = $this->Model_nag->report_proforma_invoice_total($id);
        //
    $this->load->view('arnag/excelproformainvoice', $data);
}

public function export_excel_list_pi($dt_dari_pi, $dt_sampai_pi, $id_customer)
{

    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_pi"] = $this->Model_nag->cari_proforma_invoice($dt_dari_pi, $dt_sampai_pi, $id_customer);
    $data["periode_dari"] = $dt_dari_pi;
    $data["periode_sampai"] = $dt_sampai_pi;
    $this->load->view('arnag/export_list_pi', $data);
}

    //ubah september
public function export_excel_list_pi_cbd($dt_dari_pi, $dt_sampai_pi, $id_customer)
{

    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_pi"] = $this->Model_nag->cari_proforma_invoice_cbd($dt_dari_pi, $dt_sampai_pi, $id_customer);
    $data["periode_dari"] = $dt_dari_pi;
    $data["periode_sampai"] = $dt_sampai_pi;
    $this->load->view('arnag/export_list_pi_cbd', $data);
}

    //Return Invoice 
public function returninvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $kode_inv = "";
    $data['kode_return_invoice'] = $this->Model_nag->get_kode_return_invoice($kode_inv);
        //
    $data['title'] = 'Return Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/returninvoice', $data);
    $this->load->view('templates/footer', $data);
        //        
    $this->delete_invoice_detail_return_temporary();
}

public function get_kode_return_invoice($kode_inv)
{ {
    $data = $this->Model_nag->get_kode_return_invoice($kode_inv);
    echo json_encode($data);
}
}

public function cari_sjbpb_return($dt_dari, $dt_sampai, $id_customer)
{
    $data =  $this->Model_nag->cari_sjbpb_return($dt_dari, $dt_sampai, $id_customer);
    echo json_encode($data);
}

public function simpan_invoice_detail_return_temporary()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_return_temporary($data);
    echo json_encode(array("status" => TRUE));
}

public function load_invoice_detail_return_temporary()
{
    $data =  $this->Model_nag->load_invoice_detail_return_temporary();
    echo json_encode($data);
}

public function delete_invoice_detail_return_temporary()
{
    $this->Model_nag->delete_invoice_detail_return_temporary();
}

public function simpan_return_invoice_header()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_return_invoice_header($data);
    echo json_encode(array("status" => TRUE));
}

public function simpan_return_invoice_detail()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_return_invoice_detail($data);
    echo json_encode(array("status" => TRUE));
}

public function listreturninvoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //            
    $data['title'] = 'List Return Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        //
    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/listreturinvoice', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_return_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_return_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}

public function report_return_invoice($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['data_return_invoice'] = $this->Model_nag->report_return_invoice($id);
    $data['data_return_invoice_detail'] = $this->Model_nag->report_return_invoice_detail($id);
    $data['data_return_invoice_total'] = $this->Model_nag->report_return_invoice_total($id);
        //
    $html = $this->load->view('arnag/reportreturninvoice', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function excel_return_invoice($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //           
    $data['data_return_invoice'] = $this->Model_nag->report_return_invoice($id);
    $data['data_return_invoice_detail'] = $this->Model_nag->report_return_invoice_detail($id);
    $data['data_return_invoice_total'] = $this->Model_nag->report_return_invoice_total($id);
        //
    $this->load->view('arnag/excelreturninvoice', $data);
}

public function export_excel_list_return($dt_dari_rtn, $dt_sampai_rtn, $id_customer)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_return"] = $this->Model_nag->cari_return_invoice($dt_dari_rtn, $dt_sampai_rtn, $id_customer);
    $data["periode_dari"] = $dt_dari_rtn;
    $data["periode_sampai"] = $dt_sampai_rtn;
    $this->load->view('arnag/export_list_return', $data);
}

    //Debit Note

function debitnote()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Debit Note';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['kode_debitnote'] = $this->Model_nag->get_kode_debitnote();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['load_debitnote'] = $this->Model_nag->load_debitnote();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/debitnote', $data);
    $this->load->view('templates/footer', $data);
}

function save_debitnote()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->save_debitnote($data);
    echo json_encode(array("status" => TRUE));
}

function cancel_debitnote()
{
    $id = $this->input->post('id_modal_dn');
    $this->Model_nag->cancel_debitnote($id);
    redirect('arnag/debitnote');
}

    //User Role

public function userrole()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //Cek Block User From Input Address
        // $menu_name = 'User Role';
        // $block = $this->Model_nag->block_page($this->session->userdata('username'), $menu_name);
        // if ($block == "") {
        //     redirect('landingpage/block_page');
        // }
        //
    $data['title'] = 'User Role';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['data_user'] = $this->Model_nag->load_user();
    $data['data_menu'] = $this->Model_nag->load_menu();
    $data['data_user_access'] = $this->Model_nag->load_user_access();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/userrole', $data);
    $this->load->view('templates/footer', $data);
}

public function report_kwitansi($id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
    // Yang dikirim bisa id kwitansi (dari daftar) atau NOMORNYA (sesudah
    // disimpan). Nomor kwitansi mengandung garis miring, jadi di URL
    // terpecah jadi beberapa ruas - ruas sesudah nama fungsi disambung lagi
    // supaya nomornya utuh.
    $ruas = array_slice($this->uri->rsegment_array(), 2);
    $kunci = $ruas ? implode('/', $ruas) : (string) $id;
    $kwt = $this->Model_nag->kwitansi_untuk_cetak($kunci);
    if (!$kwt) {
        show_404();
        return;
    }
    $id = (int) $kwt['id'];

    $mpdf = new \Mpdf\Mpdf();
    $data['data_kwitansi'] = $this->Model_nag->cari_data_kwitansi($id);
    $data['data_kwitansi2'] = $this->Model_nag->cari_data_kwitansi2($id);
        // $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot($id);
        // $data['group_bppb_number'] = $this->Model_nag->group_bppb_number($id);
        // $data['group_so_number'] = $this->Model_nag->group_so_number($id);
        // $data['group_curr'] = $this->Model_nag->group_curr($id);
        //
    $html = $this->load->view('arnag/report_kwitansi', $data, true);
        // $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function update_tbl_kwitansi()
{
    $id          = $this->input->post('no_kwt');
    $bilang     = $this->input->post('terbilang');
    $this->Model_nag->update_tbl_kwitansi($id, $bilang);
    redirect('arnag/kwitansi_ar');
}

public function cancel_kwitansi()
{
    $id = $this->input->post('id_kwitansi');
    $this->Model_nag->cancel_kwitansi($id);
    $this->Model_nag->update_inv_kwt($id);

    redirect('arnag/kwitansi_ar');
}

//ubah september -
// User yang boleh membatalkan Debit Note. HARUS sama dengan daftar yang
// menyalakan tombol "Cancel Debit Note" di modal list_debitnote.php.
private function _dn_boleh_cancel()
{
    return array('willy', 'yulianto', 'hady', 'hadi', 'jefri', 'ramon', 'lukman', 'oktora', 'frisca');
}

// Cancel dari modal di List Debit Note (POST id_debnote = nomor DN).
// Memo & Req DN yang dipakai DN ikut dilepas di Model_nag::cancel_debnote(),
// dalam satu transaksi. Hasilnya ditampilkan di halaman list lewat flashdata.
public function cancel_debnote()
{
    $user = $this->session->userdata('username');
    if (!$user) {
        redirect('auth');
    }
    if ($this->input->method() !== 'post') {
        redirect('arnag/list_debitnote');
    }

    if (!in_array($user, $this->_dn_boleh_cancel(), true)) {
        $hasil = array('status' => false, 'message' => 'You are not allowed to cancel debit notes.');
    } else {
        $hasil = $this->Model_nag->cancel_debnote($this->input->post('id_debnote'));
        if ($hasil['status']) {
            log_message('info', 'Cancel Debit Note oleh ' . $user . ': ' . $hasil['message']);
        }
    }

    $this->session->set_flashdata('dn_cancel', array('status' => (bool) $hasil['status'], 'message' => $hasil['message']));
    redirect('arnag/list_debitnote');
}

public function delete_before_userrole($user)
{
    $this->Model_nag->delete_before_userrole($user);
}

public function hapus($id)
{
    $this->Model_nag->delete_userrole($id);
    redirect('arnag/userrole');
}

public function save_userrole()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->save_userrole($data);
    echo json_encode(array("status" => TRUE));
}

public function logout_user_acces()
{
    redirect('auth/logout');
}


public function cari_invoice_kwt($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer)
{
    $data =  $this->Model_nag->cari_invoice_kwt($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer);
    echo json_encode($data);
}

public function cari_kwitansi($dt_dari_kwt, $dt_sampai_kwt, $customer)
{
    $data =  $this->Model_nag->cari_kwitansi($dt_dari_kwt, $dt_sampai_kwt, $customer);
    echo json_encode($data);
}

public function cari_view_kwitansi($no_kwt)
{
    $data =  $this->Model_nag->cari_view_kwitansi($no_kwt);
    echo json_encode($data);
}

public function getType3($no_kwt)
{
    $data = $this->Model_nag->getType3($no_kwt);
    echo json_encode($data);
}

 //ubah september
public function get_alamat($kode)
{ 
    $data = $this->Model_nag->get_alamat($kode);
    echo json_encode($data);
}

//ubah september
public function ubahnomor_dn($kode, $pc = 'NAG')
{
    $data = $this->Model_nag->ubahnomor_dn($kode, $pc);
    echo json_encode($data);
}

//ubah september
public function ubahnomor_alo($kode)
{ 
    $data = $this->Model_nag->ubahnomor_alo($kode);
    echo json_encode($data);
}


 //ubah september
public function ubahnomor_kwt($kode)
{ 
    $data = $this->Model_nag->ubahnomor_kwt($kode);
    echo json_encode($data);
}   

public function delete_kwt_detail_temporary()
{
    $this->Model_nag->delete_kwt_detail_temporary();
}

public function simpan_kwt_detail_temporary()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_kwt_detail_temporary($data);
    echo json_encode(array("status" => TRUE));
}

public function load_kwt_detail_temporary()
{
    $data =  $this->Model_nag->load_kwt_detail_temporary();
    echo json_encode($data);
}

public function update_style()
{

    $id = $this->input->post('id');
    $style = $this->input->post('style');
    $this->Model_nag->update_style($id, $style);
}

public function simpan_kwt_detail()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_kwt_detail($data);
    echo json_encode(array("status" => TRUE));
}

function update_status_kwt_inv()
{
    $no_invoice = $this->input->post('no_invoice');
    $no_kwt = $this->input->post('no_kwt');
    $this->Model_nag->update_status_kwt_inv($no_invoice, $no_kwt);
}

function update_status_kwt_inv2()
{
    $no_invoice = $this->input->post('no_invoice');
    $no_kwt = $this->input->post('no_kwt');
    // Dulu memanggil update_status_kwt_inv (tbl_book_invoice) - akibatnya
    // invoice manual tidak pernah ditandai dan bisa ditarik ke kwitansi
    // berkali-kali.
    $this->Model_nag->update_status_kwt_inv2($no_invoice, $no_kwt);
}

/**
 * Tandai Debit Note sudah masuk kwitansi (tbl_debitnote_h.no_kwt), supaya
 * tidak bisa ditarik lagi - sepadan dengan update_status_kwt_inv untuk invoice.
 */
function update_status_kwt_dn()
{
    $no_dn  = $this->input->post('no_dn');
    $no_kwt = $this->input->post('no_kwt');
    $this->Model_nag->update_status_kwt_dn($no_dn, $no_kwt);
    echo json_encode(array('status' => TRUE));
}

public function simpankwitansi()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpankwitansi($data);
    echo json_encode(array("status" => TRUE));
}


public function simpan_invoice_nb_detail()
{
    $data = $this->input->post('data_table');
    $created_by = $this->session->userdata('username');
    $this->Model_nag->simpan_invoice_nb_detail($data, $created_by);
    echo json_encode(array("status" => TRUE));
}

public function report_invoice4($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
    $data['data_invoice'] = $this->Model_nag->report_invoice_nb($id);
    if (!$data['data_invoice']) {
        show_404();
    }
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail_nb($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot_nb($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number_nb($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number_nb($id);
    $data['group_curr'] = $this->Model_nag->group_curr_nb($id);
    $data['group_user'] = $this->Model_nag->group_user_nb($id);
    // Status dipakai untuk stempel APPROVED di cetakan - sama aturannya
    // dengan invoice biasa: stempelnya cuma dicetak kalau invoicenya sudah
    // disetujui penuh.
    $data['status_invoice'] = $data['data_invoice']['status'];

    // mPDF yang sama dengan invoice biasa: huruf Dancing Script untuk kaki
    // halaman, dan margin bawah yang muat pita bergelombangnya. Kaki
    // halamannya datang dari view (htmlpagefooter), bukan setFooter().
    $mpdf = $this->_dn_mpdf_baru();
    $mpdf->WriteHTML($this->load->view('arnag/reportinvoice4', $data, true));
    $mpdf->Output();
}

public function listinvoice_manual()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'List Invoice Manual';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));

        // $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/listinvoice_manual', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_invoice_nb($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_invoice_nb($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}

public function cari_inv_detail_nb($id)
{
    $data =  $this->Model_nag->cari_inv_detail_nb($id);
    echo json_encode($data);
}

public function export_excel_list_invoice_nb($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_invoice"] = $this->Model_nag->cari_invoice_nb($dt_dari_inv, $dt_sampai_inv, $id_customer);
    $data["periode_dari"] = $dt_dari_inv;
    $data["periode_sampai"] = $dt_sampai_inv;
    $this->load->view('arnag/export_list_invoice2', $data);
}

public function export_excel_invoice_nb($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //          
    $data['data_invoice'] = $this->Model_nag->report_invoice_nb($id);
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail_nb($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot_nb($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number_nb($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number_nb($id);
    $data['group_curr'] = $this->Model_nag->group_curr_nb($id);
        //
    $this->load->view('arnag/excelinvoice2', $data);
}

public function cancel_invoice_nb()
{
    $id = $this->input->post('id_book_inv');
    $created_by = $this->session->userdata('username');
    $this->Model_nag->cancel_invoice_nb($id, $created_by);


    redirect('arnag/listinvoice_manual');
}


public function simpan_invoice_nb_pot()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_nb_pot($data);
    echo json_encode(array("status" => TRUE));
}

public function simpan_invoice_nb()
{
    $data = $this->input->post('data_table');
    $no_inv = $this->input->post('no_inv');
    $this->Model_nag->simpan_invoice_nb($data);
    $activity   = "Create invoice Manual";
    $doc_number = $no_inv;
    $status     = "POST";
    $this->log_booking_invoice($activity, $doc_number, $status);
    echo json_encode(array("status" => TRUE));
}

public function createinvoice_manual()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Create Invoice Manual';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['isi_pph'] = $this->Model_nag->get_pph_list();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['kode_inv'] = $this->Model_nag->get_kode_inv_nb();
    $data['kode_id'] = $this->Model_nag->get_kode_id_nb();
    $data['kode_top'] = $this->Model_nag->get_kode_top_nb();
        // $data['cost_center'] = $this->Model_nag->cari_cost();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/createinvoice_manual', $data);
    $this->load->view('templates/footer', $data);
        //
        // $this->delete_invoice_detail_temporary();
}

public function get_kode_inv_nb($tanggal)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    echo json_encode(['kode_inv' => $this->Model_nag->get_kode_inv_nb($tanggal)]);
}

public function alokasi_ar()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Alokasi';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/alokasi_ar', $data);
    $this->load->view('templates/footer', $data);
}

public function create_alokasi()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Alokasi';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['cost_center'] = $this->Model_nag->cari_cost2();
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['coa'] = $this->Model_nag->cari_coa();
    $data['kode_alokasi'] = $this->Model_nag->get_kode_alokasi();
    $data['kode_kwt'] = $this->Model_nag->get_kode_kwt();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/create_alokasi', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_invoice_alo($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer, $rate, $pwith)
{
    $data =  $this->Model_nag->cari_invoice_alo($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer, $rate, $pwith);
    echo json_encode($data);
}

public function delete_invoice_detail_alo()
{
    $this->Model_nag->delete_invoice_detail_alo();
}

public function simpan_invoice_detail_alo()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_alo($data);
    echo json_encode(array("status" => TRUE));
}

public function load_invoice_detail_alo()
{
        // $data['cost_center'] = $this->Model_nag->cari_cost();
    // Customer yang sedang dialokasikan ikut dikirim layar: nomor PI bisa
    // sama dengan nomor invoice milik orang lain.
    $data =  $this->Model_nag->load_invoice_detail_alo($this->input->get('id_customer'));
    echo json_encode($data);
}

public function simpan_alokasi_detail()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_alokasi_detail($data);
    echo json_encode(array("status" => TRUE));
}

    //ubah september
public function simpandn_det()
{
    $data = $this->input->post('data_table');
    $ok   = $this->Model_nag->simpandn_det($data);
    echo json_encode(array("status" => $ok !== FALSE));
}


public function simpanalokasi()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpanalokasi($data);
    $activity   = "Create Alokasi";
    $doc_number = $this->input->post('no_alk');
    $status     = "POST";
    $this->log_booking_invoice($activity, $doc_number, $status);
    echo json_encode(array("status" => TRUE));
}

// Dipanggil layar Alokasi tepat sesudah menyimpan, sebelum pindah halaman -
// lihat alo_periksa_jurnal() di crud-nag.js. Cuma membaca, tidak mengubah apa
// pun: jurnalnya lengkap atau tidak.
public function cek_jurnal_alokasi()
{
    $no_alk = (string) $this->input->get('no_alk');
    echo json_encode($this->Model_nag->cek_jurnal_alokasi($no_alk));
}

    //ubah september
// Header + detail dikirim bareng dari client (lihat simpandn_h() di crud-nag.js)
// dan di-insert dalam SATU transaksi lewat Model_nag->simpandn_h() - kalau salah
// satu gagal, dua-duanya di-rollback, jadi tidak ada header "nyangkut" tanpa
// detail. data_det opsional (dikosongkan array kalau tidak ada baris detail).
public function simpandn_h()
{
    $data     = $this->input->post('data_table');
    $data_det = $this->input->post('data_det');
    $no_dn    = $this->Model_nag->simpandn_h($data, $data_det);

    if ($no_dn === false) {
        echo json_encode(array("status" => FALSE, "message" => "Save failed, please try again."));
        return;
    }

    $activity   = "Create Debit Note";
    $doc_number = $no_dn;
    $status     = "POST";
    $this->log_booking_invoice($activity, $doc_number, $status);
    echo json_encode(array("status" => TRUE, "no_dn" => $no_dn));
}

// Upload supporting document untuk Debit Note yang baru saja tersimpan -
// dipanggil dari create_debitnote SETELAH simpandn_h sukses (butuh nomor DN
// final). Tidak ada batas ukuran file: file dikirim per potongan (ukurannya ikut
// batas upload PHP, lihat _dn_doc_chunk_size) lalu disambung di
// uploads/debitnote/tmp, jadi file ratusan MB tidak mentok upload_max_filesize /
// post_max_size. Setelah potongan terakhir, file dipindah ke uploads/debitnote/
// <tahun>/<bulan>/ dengan nama acak (folder uploads di-deny dari web lewat
// .htaccess) lalu dicatat di tbl_debitnote_doc - tabel itu dibuat manual lewat
// migrations/20260911_debitnote_supporting_document.sql.
public function upload_dn_doc()
{
    if (!$this->session->userdata('username')) {
        return $this->_dn_doc_json(false, 'Session expired, please log in again.');
    }
    // Request yang melebihi post_max_size dibuang PHP seluruhnya ($_POST & $_FILES kosong).
    if (empty($_POST) && empty($_FILES) && !empty($_SERVER['CONTENT_LENGTH'])) {
        return $this->_dn_doc_json(false, 'The upload is larger than the server allows.');
    }
    if (!$this->Model_nag->dn_doc_tabel_siap()) {
        return $this->_dn_doc_json(false, 'Supporting document table is not ready yet.', array('code' => 'table_missing'));
    }

    $no_dn = trim((string) $this->input->post('no_dn'));
    $id_dn = ($no_dn !== '') ? $this->Model_nag->cari_id_debitnote($no_dn) : null;
    if (!$id_dn) {
        return $this->_dn_doc_json(false, 'Debit note not found.');
    }
    // Lampiran dikunci setelah second approve (lihat Model_nag::dn_doc_bisa_diubah).
    $status_dn = $this->Model_nag->dn_doc_status_dn($id_dn);
    if (!$this->Model_nag->dn_doc_bisa_diubah($status_dn)) {
        return $this->_dn_doc_json(false, 'This debit note is already ' . strtolower((string) $status_dn) . ' - its documents can no longer be changed.');
    }

    $upload_id = (string) $this->input->post('upload_id');
    $nama_asli = basename(str_replace('\\', '/', (string) $this->input->post('nama')));
    $ukuran    = (int) $this->input->post('ukuran');
    $offset    = (int) $this->input->post('offset');
    $ext       = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $potongan  = isset($_FILES['potongan']) ? $_FILES['potongan'] : null;

    if (!preg_match('/^[a-f0-9]{32}$/', $upload_id) || $ukuran <= 0 || $offset < 0 || $offset >= $ukuran) {
        return $this->_dn_doc_json(false, 'Invalid upload request.');
    }
    if (!in_array($ext, self::DN_DOC_EXT, true)) {
        return $this->_dn_doc_json(false, 'Only PDF and image files are allowed.');
    }
    if (!$potongan || is_array($potongan['name'])) {
        return $this->_dn_doc_json(false, 'No file received.');
    }
    if ($potongan['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($potongan['tmp_name'])) {
        $terlalu_besar = in_array($potongan['error'], array(UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE), true);
        return $this->_dn_doc_json(false, $terlalu_besar ? 'The upload is larger than the server allows.' : 'Upload failed (error ' . $potongan['error'] . ').');
    }

    $folder_tmp = FCPATH . 'uploads/debitnote/tmp';
    if (!is_dir($folder_tmp) && !@mkdir($folder_tmp, 0755, true)) {
        return $this->_dn_doc_json(false, 'Upload folder is not writable.');
    }
    $part = $folder_tmp . '/' . $upload_id . '.part';

    if ($offset === 0) {
        // Potongan pertama: cek isi file lewat byte awalnya, sekalian bersihkan
        // sisa upload lama yang tidak pernah selesai.
        if (!$this->_dn_doc_isi_cocok($potongan['tmp_name'], $ext)) {
            return $this->_dn_doc_json(false, 'File content does not match its type.');
        }
        foreach ((array) glob($folder_tmp . '/*.part') as $lama) {
            if (is_file($lama) && filemtime($lama) < time() - 86400) {
                @unlink($lama);
            }
        }
    } elseif (!is_file($part)) {
        return $this->_dn_doc_json(false, 'Upload expired, please try again.');
    }

    clearstatcache(true, $part);
    if ((is_file($part) ? filesize($part) : 0) < $offset) {
        return $this->_dn_doc_json(false, 'Upload is out of order, please try again.');
    }

    // Tulis mulai dari offset - potongan yang dikirim ulang (retry) menimpa bagiannya sendiri.
    $tulis = @fopen($part, 'c+');
    $baca  = @fopen($potongan['tmp_name'], 'rb');
    if (!$tulis || !$baca) {
        return $this->_dn_doc_json(false, 'Failed to store the file.');
    }
    ftruncate($tulis, $offset);
    fseek($tulis, $offset);
    stream_copy_to_stream($baca, $tulis);
    fclose($baca);
    fclose($tulis);

    clearstatcache(true, $part);
    $diterima = filesize($part);
    if ($diterima > $ukuran) {
        @unlink($part);
        return $this->_dn_doc_json(false, 'Upload size mismatch, please try again.');
    }
    if ($diterima < $ukuran) {
        return $this->_dn_doc_json(true, '', array('done' => false, 'received' => $diterima));
    }

    // Potongan terakhir - pindahkan ke folder final dengan nama acak.
    $folder = 'uploads/debitnote/' . date('Y') . '/' . date('m');
    if (!is_dir(FCPATH . $folder) && !@mkdir(FCPATH . $folder, 0755, true)) {
        return $this->_dn_doc_json(false, 'Upload folder is not writable.');
    }
    $nama   = (function_exists('random_bytes') ? bin2hex(random_bytes(16)) : md5(uniqid(mt_rand(), true))) . '.' . $ext;
    $tujuan = FCPATH . $folder . '/' . $nama;
    if (!@rename($part, $tujuan)) {
        @unlink($part);
        return $this->_dn_doc_json(false, 'Failed to store the file.');
    }

    $ok = $this->Model_nag->simpan_dn_doc(array(
        'id_dn'         => $id_dn,
        'no_dn'         => $no_dn,
        'original_name' => function_exists('mb_substr') ? mb_substr($nama_asli, 0, 255) : substr($nama_asli, 0, 255),
        'file_name'     => $nama,
        'file_path'     => $folder . '/' . $nama,
        'file_ext'      => $ext,
        'file_size'     => $ukuran,
        'mime_type'     => function_exists('mime_content_type') ? (@mime_content_type($tujuan) ?: null) : null,
        'uploaded_by'   => $this->session->userdata('username'),
        'uploaded_at'   => date('Y-m-d H:i:s'),
    ));
    if (!$ok) {
        @unlink($tujuan);
        return $this->_dn_doc_json(false, 'Failed to record the file.');
    }

    return $this->_dn_doc_json(true, '', array('done' => true, 'original_name' => $nama_asli));
}

private function _dn_doc_json($status, $pesan = '', $tambahan = array())
{
    echo json_encode(array_merge(array('status' => $status, 'message' => $pesan), $tambahan));
}

// Isi file dicek lewat byte awalnya (bukan cuma ekstensi), supaya file lain yang
// diganti ekstensinya tidak lolos. Yang boleh cuma PDF & gambar.
private function _dn_doc_isi_cocok($path, $ext)
{
    $awal = (string) @file_get_contents($path, false, null, 0, 1024);
    switch ($ext) {
        case 'pdf':
            return strpos($awal, '%PDF') !== false;
        case 'jpg':
        case 'jpeg':
            return strncmp($awal, "\xFF\xD8\xFF", 3) === 0;
        case 'png':
            return strncmp($awal, "\x89PNG", 4) === 0;
        case 'gif':
            return strncmp($awal, 'GIF87a', 6) === 0 || strncmp($awal, 'GIF89a', 6) === 0;
        case 'webp':
            return strncmp($awal, 'RIFF', 4) === 0 && substr($awal, 8, 4) === 'WEBP';
    }
    return false;
}

// Ukuran 1 potongan upload supporting document: 80% dari batas upload PHP
// (upload_max_filesize / post_max_size, mana yang lebih kecil), maksimal 8 MB,
// minimal 256 KB. Dikirim ke view create_debitnote.
private function _dn_doc_chunk_size()
{
    $batas = min($this->_ini_ke_byte(ini_get('upload_max_filesize')), $this->_ini_ke_byte(ini_get('post_max_size')));
    return (int) max(256 * 1024, min(8 * 1024 * 1024, $batas * 0.8));
}

// "40M" / "512K" / "1G" -> byte. 0 atau kosong = tidak dibatasi.
private function _ini_ke_byte($nilai)
{
    $nilai = trim((string) $nilai);
    $angka = (float) $nilai;
    switch (strtolower(substr($nilai, -1))) {
        case 'g':
            $angka *= 1024;
        case 'm':
            $angka *= 1024;
        case 'k':
            $angka *= 1024;
    }
    return $angka > 0 ? $angka : PHP_INT_MAX;
}

// ── Tarik lampiran dari Request DN & Memo ────────────────────────────────────
// Request DN dan Memo sudah punya lampiran sendiri di aplikasi asalnya (AP:
// req_dn_dok, SIGNAL BIT/erp: memo_file). Begitu Debit Note tersimpan,
// lampiran itu DISALIN ke uploads/debitnote/ milik AR - berkas fisiknya, bukan
// tautan, supaya DN tetap punya buktinya walau berkas di sana nanti dihapus
// atau foldernya dibersihkan.
//
// Yang menarik berkasnya SERVER AR, bukan browser pemakai. Jadi pemakai tidak
// perlu bisa membuka alamat aplikasi asalnya sama sekali - sesudah tersalin,
// lampirannya dibuka dari AR sendiri lewat lihat_dn_doc seperti lampiran yang
// diunggah tangan.
//
// Tempat berkasnya diatur di application/config/dok_sumber.php (folder dulu
// kalau satu server, kalau tidak lewat HTTP). Penandanya di kolom sumber /
// sumber_ref / sumber_id, dibuat lewat
// migrations/20261210c_debitnote_doc_sumber.sql.

/** Jenis berkas yang boleh jadi lampiran DN - sama dengan upload manual. */
const DN_DOC_EXT = array('pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp');

/** Content-Type tiap jenis itu, dipakai waktu berkasnya dialirkan ke layar. */
const DN_DOC_MIME = array('pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
    'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp');

/**
 * Daftar lampiran yang bisa ditarik, untuk dipajang di layar Create DN sebelum
 * disimpan. Tidak mengubah apa pun.
 */
public function dn_lampiran_sumber()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $no_dn = trim((string) $this->input->post('no_dn'));
    $calon = $this->Model_nag->dn_lampiran_sumber(
        $no_dn,
        (array) $this->input->post('id_req'),
        (array) $this->input->post('id_memo_det')
    );

    // Mode edit / mode dokumen: yang sudah pernah ditarik tidak ditawarkan lagi.
    $sudah = array();
    if ($no_dn !== '') {
        $id_dn = $this->Model_nag->cari_id_debitnote($no_dn);
        if ($id_dn) {
            $sudah = $this->Model_nag->dn_doc_sumber_terpakai($id_dn);
        }
    }

    $this->load->library('dok_luar');

    $data = array();
    foreach ($calon as $c) {
        $kunci = $c['sumber'] . ':' . $c['id'];
        $ext   = strtolower(pathinfo($c['nama'], PATHINFO_EXTENSION));
        $data[] = array(
            'kunci'   => $kunci,
            'sumber'  => $c['sumber'],
            'ref'     => $c['ref'],
            'nama'    => $c['nama'],
            'oleh'    => $c['oleh'],
            'tanggal' => $c['tanggal'],
            'ada'     => isset($sudah[$kunci]),
            // Lampiran memo lama ada yang .rar / .xlsx - tidak bisa dibuka di
            // penampil DN, jadi tidak ikut ditarik dan alasannya ditulis.
            'bisa'    => in_array($ext, self::DN_DOC_EXT, TRUE),
            'ext'     => $ext,
            // 0 kalau berkasnya cuma bisa dijangkau lewat HTTP - layarnya
            // menampilkan nomor sumbernya sebagai ganti ukuran.
            'ukuran'  => $this->dok_luar->ukuran($c['jenis'], $c['fisik']),
            // Pratinjau sebelum DN disimpan: berkasnya dialirkan server AR,
            // jadi pemakai tidak perlu bisa membuka alamat aplikasi asalnya.
            'url'     => base_url('arnag/lihat_dok_sumber/' . $c['jenis'] . '/' . (int) $c['id']),
        );
    }

    echo json_encode(array(
        'status' => TRUE,
        'siap'   => $this->Model_nag->dn_doc_kolom_sumber_siap(),
        'data'   => $data,
    ));
}

/**
 * Salin lampiran terpilih ke Debit Note yang baru tersimpan.
 *
 * Dipanggil layar Create DN sesudah nomor DN final ada, sebelum upload
 * berkas yang dipilih tangan. Gagal di satu berkas tidak menghentikan yang
 * lain - DN-nya sendiri sudah tersimpan, jadi yang penting pemakai tahu mana
 * yang tidak ikut.
 */
public function tarik_dn_doc()
{
    if (!$this->session->userdata('username')) {
        return $this->_dn_doc_json(FALSE, 'Session expired, please log in again.');
    }
    if (!$this->Model_nag->dn_doc_tabel_siap()) {
        return $this->_dn_doc_json(FALSE, 'Supporting document table is not ready yet.', array('code' => 'table_missing'));
    }
    if (!$this->Model_nag->dn_doc_kolom_sumber_siap()) {
        return $this->_dn_doc_json(FALSE, 'Attachments from Request DN / Memo cannot be pulled yet - '
            . 'migrations/20261210c_debitnote_doc_sumber.sql has not been run on this database.',
            array('code' => 'column_missing'));
    }

    $no_dn = trim((string) $this->input->post('no_dn'));
    $id_dn = ($no_dn !== '') ? $this->Model_nag->cari_id_debitnote($no_dn) : null;
    if (!$id_dn) {
        return $this->_dn_doc_json(FALSE, 'Debit note not found.');
    }
    $status_dn = $this->Model_nag->dn_doc_status_dn($id_dn);
    if (!$this->Model_nag->dn_doc_bisa_diubah($status_dn)) {
        return $this->_dn_doc_json(FALSE, 'This debit note is already ' . strtolower((string) $status_dn)
            . ' - its documents can no longer be changed.');
    }

    $calon = $this->Model_nag->dn_lampiran_sumber(
        $no_dn,
        (array) $this->input->post('id_req'),
        (array) $this->input->post('id_memo_det')
    );
    $sudah = $this->Model_nag->dn_doc_sumber_terpakai($id_dn);

    // 'pilih' tidak dikirim sama sekali = tarik semuanya. Dikirim (walau
    // kosong) = cuma yang disebut. Dibedakan supaya halaman lama yang masih
    // nyangkut di cache browser tetap berjalan, bukan diam-diam tidak menarik
    // apa pun.
    $pilih  = $this->input->post('pilih');
    $saring = is_array($pilih) ? array_flip(array_map('strval', $pilih)) : null;

    $this->load->library('dok_luar');

    $berhasil = 0;
    $lewat    = 0;
    $gagal    = array();
    $dibuat   = array();   // baris yang baru dibuat, untuk dipajang layar Edit

    foreach ($calon as $c) {
        $kunci = $c['sumber'] . ':' . $c['id'];
        if ($saring !== null && !isset($saring[$kunci])) {
            continue;
        }
        if (isset($sudah[$kunci])) {
            $lewat++;
            continue;
        }

        $nama_asli = $c['nama'];
        $ext       = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        if (!in_array($ext, self::DN_DOC_EXT, TRUE)) {
            $gagal[] = array('nama' => $nama_asli, 'pesan' => 'Only PDF and image files can be attached.');
            continue;
        }

        // Nama fisiknya ditebak dari pola (req_dn_dok punya dua era kolom yang
        // terbalik) - kalau tebakannya meleset, kolom satunya dicoba.
        $ambil = $this->dok_luar->ambil($c['jenis'], $c['fisik']);
        if (!$ambil['ok'] && $c['cadangan'] !== '') {
            $ambil = $this->dok_luar->ambil($c['jenis'], $c['cadangan']);
        }
        if (!$ambil['ok']) {
            $gagal[] = array('nama' => $nama_asli, 'pesan' => $ambil['pesan']);
            continue;
        }

        // Isi berkasnya dicek lagi di sini, bukan cuma ekstensinya: kalau
        // alamat sumbernya salah arah, yang terambil bisa halaman HTML yang
        // tetap berbalas HTTP 200.
        if (!$this->_dn_doc_isi_cocok($ambil['path'], $ext)) {
            @unlink($ambil['path']);
            $gagal[] = array('nama' => $nama_asli, 'pesan' => 'The file from the source is not a valid ' . strtoupper($ext) . '.');
            continue;
        }

        $folder = 'uploads/debitnote/' . date('Y') . '/' . date('m');
        if (!is_dir(FCPATH . $folder) && !@mkdir(FCPATH . $folder, 0755, TRUE)) {
            @unlink($ambil['path']);
            $gagal[] = array('nama' => $nama_asli, 'pesan' => 'Upload folder is not writable.');
            continue;
        }
        $nama   = (function_exists('random_bytes') ? bin2hex(random_bytes(16)) : md5(uniqid(mt_rand(), TRUE))) . '.' . $ext;
        $tujuan = FCPATH . $folder . '/' . $nama;
        if (!@rename($ambil['path'], $tujuan)) {
            @unlink($ambil['path']);
            $gagal[] = array('nama' => $nama_asli, 'pesan' => 'Failed to store the file.');
            continue;
        }

        $ok = $this->Model_nag->simpan_dn_doc(array(
            'id_dn'         => $id_dn,
            'no_dn'         => $no_dn,
            'original_name' => function_exists('mb_substr') ? mb_substr($nama_asli, 0, 255) : substr($nama_asli, 0, 255),
            'file_name'     => $nama,
            'file_path'     => $folder . '/' . $nama,
            'file_ext'      => $ext,
            'file_size'     => $ambil['ukuran'],
            'mime_type'     => function_exists('mime_content_type') ? (@mime_content_type($tujuan) ?: null) : null,
            'uploaded_by'   => $this->session->userdata('username'),
            'uploaded_at'   => date('Y-m-d H:i:s'),
            'sumber'        => $c['sumber'],
            'sumber_ref'    => substr((string) $c['ref'], 0, 120),
            'sumber_id'     => (string) $c['id'],
        ));
        if (!$ok) {
            @unlink($tujuan);
            $gagal[] = array('nama' => $nama_asli, 'pesan' => 'Failed to record the file.');
            continue;
        }

        // Ditandai di sini juga: satu berkas bisa muncul dua kali dalam satu
        // daftar kalau memo yang sama dipakai dua baris DN.
        $sudah[$kunci] = TRUE;
        $berhasil++;

        $id_doc   = $this->Model_nag->dn_doc_id_terakhir();
        $dibuat[] = array(
            'id'     => $id_doc,
            'nama'   => $nama_asli,
            'ukuran' => $ambil['ukuran'],
            'url'    => base_url('arnag/lihat_dn_doc/' . $id_doc),
        );
    }

    return $this->_dn_doc_json(TRUE, '', array(
        'ditarik' => $berhasil,
        'lewat'   => $lewat,
        'gagal'   => $gagal,
        'baru'    => $dibuat,
    ));
}

/**
 * Alirkan satu lampiran Request DN / Memo apa adanya, untuk pratinjau di layar
 * Create DN SEBELUM Debit Note-nya disimpan.
 *
 * Yang mengambil berkasnya server AR, jadi pemakai yang tidak bisa membuka
 * alamat AP / SIGNAL BIT tetap bisa melihat isinya. Tidak menyimpan apa pun -
 * penyalinan sungguhan baru terjadi di tarik_dn_doc.
 */
public function lihat_dok_sumber($jenis = null, $id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    // Semua kegagalan di bawah dijawab halaman keterangan, BUKAN show_404().
    // Dulu 404 - dan itu menipu: yang dibaca pemakai "Page Not Found",
    // seolah berkasnya tidak ada, padahal yang terjadi server sumbernya tidak
    // terjangkau. Pesan yang benar membuat bedanya kelihatan tanpa membuka log.
    $c = $this->Model_nag->dn_lampiran_satu((string) $jenis, (int) $id);
    if (!$c) {
        $this->_dok_gagal('This attachment is no longer listed in the source document.');
    }
    $ext = strtolower(pathinfo($c['nama'], PATHINFO_EXTENSION));
    if (!isset(self::DN_DOC_MIME[$ext])) {
        $this->_dok_gagal('This file type cannot be previewed here'
            . ($ext !== '' ? ' (.' . $ext . ')' : '') . '.');
    }

    $this->load->library('dok_luar');
    $ambil = $this->dok_luar->ambil($c['jenis'], $c['fisik']);
    if (!$ambil['ok'] && $c['cadangan'] !== '') {
        $ambil = $this->dok_luar->ambil($c['jenis'], $c['cadangan']);
    }
    if (!$ambil['ok']) {
        $this->_dok_gagal($ambil['pesan']);
    }
    if (!$this->_dn_doc_isi_cocok($ambil['path'], $ext)) {
        @unlink($ambil['path']);
        $this->_dok_gagal('The file at the source is not a readable '
            . strtoupper($ext) . ' file.');
    }

    $nama = str_replace(array('"', "\r", "\n", '\\'), '', $c['nama']);
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: ' . self::DN_DOC_MIME[$ext]);
    header('Content-Length: ' . $ambil['ukuran']);
    header('Content-Disposition: inline; filename="' . $nama . '"; filename*=UTF-8\'\'' . rawurlencode($c['nama']));
    header('X-Content-Type-Options: nosniff');
    readfile($ambil['path']);
    @unlink($ambil['path']);
    exit;
}

/**
 * Keterangan kenapa satu lampiran sumber tidak bisa ditampilkan.
 *
 * Ditampilkan di dalam penampil lampiran (iframe), jadi dibuat ringkas dan
 * seukuran kotaknya. Bentuknya mengikuti _sj_gagal() supaya layarnya satu
 * gaya, cuma tanpa tautan ke aplikasi asal - justru pemakai yang tidak bisa
 * membuka aplikasi itu yang paling sering melihat halaman ini.
 */
private function _dok_gagal($pesan)
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Attachment</title><style>'
        . 'body{margin:0;padding:28px;font-family:"Segoe UI",Arial,sans-serif;background:#f8fafc;color:#334155}'
        . '.kotak{max-width:520px;margin:0 auto;padding:22px 24px;background:#fff;border:1px solid #e2e8f0;'
        . 'border-radius:12px}h1{margin:0 0 8px;font-size:15px;color:#0f172a}'
        . 'p{margin:0;font-size:13px;line-height:1.6}</style></head><body><div class="kotak">'
        . '<h1>The attachment could not be loaded</h1>'
        . '<p>' . html_escape($pesan) . '</p></div></body></html>';
    exit;
}

public function cari_alokasi($dt_dari_kwt, $dt_sampai_kwt, $customer)
{
    $data =  $this->Model_nag->cari_alokasi($dt_dari_kwt, $dt_sampai_kwt, $customer);
    echo json_encode($data);
}

// Isi modal detail Alokasi di layar daftar: kepala, baris yang dilunasi,
// dan jurnalnya - sekali ambil, supaya modalnya tidak menembak tiga kali.
public function alokasi_detail_json($id = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $id = (int) $id;
    $kepala = $id ? $this->Model_nag->alokasi_kepala($id) : NULL;
    if (!$kepala) {
        echo json_encode(array('status' => FALSE, 'message' => 'Allocation not found - please refresh the list.'));
        return;
    }

    $jurnal = $this->Model_nag->alokasi_jurnal($id);
    $debit = 0;
    $kredit = 0;
    foreach ($jurnal as $j) {
        $debit  += (float) $j['debit'];
        $kredit += (float) $j['credit'];
    }

    echo json_encode(array(
        'status'  => TRUE,
        'kepala'  => $kepala,
        'baris'   => $this->Model_nag->alokasi_baris_detail($id),
        'jurnal'  => $jurnal,
        // Dihitung di sini supaya layarnya tinggal memajang - dan supaya
        // jurnal yang tidak seimbang langsung kelihatan.
        'jurnal_debit'  => round($debit, 2),
        'jurnal_kredit' => round($kredit, 2),
        'jurnal_imbang' => abs($debit - $kredit) < 0.005,
        'cetak_url'     => base_url('arnag/report_invoice5/' . $id),
    ));
}

public function cari_view_alokasi($no_kwt)
{
    $data =  $this->Model_nag->cari_view_alokasi($no_kwt);
    echo json_encode($data);
}

public function report_invoice5($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['data_alokasi'] = $this->Model_nag->report_alokasi($id);
    $data['data_alokasi_detail'] = $this->Model_nag->report_alokasi_detail($id);

    $html = $this->load->view('arnag/reportinvoice5', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function kartu_ar_global()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Summary Receivable';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/kartu_ar_global', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_kartu_ar($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $data =  $this->Model_nag->cari_kartu_ar($dt_dari_inv, $dt_sampai_inv, $id_customer);
    echo json_encode($data);
}

public function export_excel_kartu_ar2($dt_dari_alk, $dt_sampai_alk, $id_cus, $bln1, $bln2, $bln3, $bln4, $bln5, $bln6, $thn1, $thn2, $thn3, $thn4, $thn5, $thn6)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_kartu_ar2"] = $this->Model_nag->cari_kartu_ar2($dt_dari_alk, $dt_sampai_alk, $id_cus);
    $data["periode_dari"] = $dt_dari_alk;
    $data["periode_sampai"] = $dt_sampai_alk;
    $data["bln1"] = $bln1;
    $data["bln2"] = $bln2;
    $data["bln3"] = $bln3;
    $data["bln4"] = $bln4;
    $data["bln5"] = $bln5;
    $data["bln6"] = $bln6;
    $data["thn1"] = $thn1;
    $data["thn2"] = $thn2;
    $data["thn3"] = $thn3;
    $data["thn4"] = $thn4;
    $data["thn5"] = $thn5;
    $data["thn6"] = $thn6;
    $this->load->view('arnag/export_kartu_ar2', $data);
}

    //ubah september
public function export_excel_mutasi_invoicedp($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_kartu_ar2"] = $this->Model_nag->cari_mutasi_invoice_dp($dt_dari_alk, $dt_sampai_alk, $id_cus);
    $data["periode_dari"] = $dt_dari_alk;
    $data["periode_sampai"] = $dt_sampai_alk;
    $this->load->view('arnag/export_mutasi_invoicedp', $data);
}

     //ubah september
public function export_excel_mutasi_debit_note($dt_dari_alk, $dt_sampai_alk, $id_cus, $bln1, $bln2, $bln3, $bln4, $bln5, $bln6, $thn1, $thn2, $thn3, $thn4, $thn5, $thn6)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_kartu_ar2"] = $this->Model_nag->cari_mutasi_debit_note($dt_dari_alk, $dt_sampai_alk, $id_cus);
    $data["periode_dari"] = $dt_dari_alk;
    $data["periode_sampai"] = $dt_sampai_alk;
    $data["bln1"] = $bln1;
    $data["bln2"] = $bln2;
    $data["bln3"] = $bln3;
    $data["bln4"] = $bln4;
    $data["bln5"] = $bln5;
    $data["bln6"] = $bln6;
    $data["thn1"] = $thn1;
    $data["thn2"] = $thn2;
    $data["thn3"] = $thn3;
    $data["thn4"] = $thn4;
    $data["thn5"] = $thn5;
    $data["thn6"] = $thn6;
    $this->load->view('arnag/export_mutasi_debit_note', $data);
}


public function kartu_ar_detail()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Kartu AR Detail';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/kartu_ar_detail', $data);
    $this->load->view('templates/footer', $data);
}

    //ubah september
// Unearned Revenue. Saldo uang muka penjualan per dokumen, beserta
// mutasinya di periode yang dipilih dan umurnya (aging).
public function frm_report_uang_muka()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Unearned Revenue';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['coa_um']   = $this->Model_nag->coa_uang_muka();
    for ($i = 1; $i <= 7; $i++) {
        $m = 'load_user_access_' . $i;
        $data['user_access_' . $i] = $this->Model_nag->$m($this->session->userdata('username'));
    }
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/frm_report_uang_muka', $data);
    $this->load->view('templates/footer', $data);
}

// Isi laporannya. Tanggalnya boleh kosong - artinya seluruh riwayat.
public function subledger_uang_muka_json($dt_dari = null, $dt_sampai = null,
                                         $no_coa = null, $id_customer = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    // 'all' dari layar berarti tanpa saringan.
    $kosong = function ($v) {
        $v = trim((string) $v);
        return ($v === '' || strtolower($v) === 'all' || $v === '-'
                || strtolower($v) === 'all_customer' || strtolower($v) === 'all_coa') ? '' : $v;
    };

    $baris = $this->Model_nag->subledger_uang_muka(
        $kosong($dt_dari), $kosong($dt_sampai), $kosong($no_coa), $kosong($id_customer));

    // Jumlah per mata uang - dipakai baris total di kaki tabelnya.
    $total = array();
    // Kelompok aging ikut dijumlah - angkanya Eqv IDR semua, jadi bisa
    // ditotal walau barisnya beda mata uang.
    $angka = array('beginning', 'addition', 'deduction_invoice', 'deduction_gm', 'ending',
                   'beginning_idr', 'addition_idr', 'deduction_invoice_idr',
                   'deduction_gm_idr', 'ending_idr',
                   'aging_1_30', 'aging_31_60', 'aging_61_90', 'aging_91_120',
                   'aging_121_180', 'aging_181_360', 'aging_lebih_360');
    foreach ($baris as $b) {
        $curr = $b['curr'] === '' ? 'IDR' : $b['curr'];
        if (!isset($total[$curr])) {
            $total[$curr] = array('curr' => $curr);
            foreach ($angka as $k) { $total[$curr][$k] = 0; }
        }
        foreach ($angka as $k) { $total[$curr][$k] += (float) $b[$k]; }
    }
    foreach ($total as $curr => $t) {
        foreach ($angka as $k) { $total[$curr][$k] = round($t[$k], 2); }
    }

    echo json_encode(array(
        'status' => TRUE,
        'baris'  => $baris,
        'total'  => array_values($total),
    ));
}

// Unduhan laporan yang sama, dari sumber yang sama.
public function export_subledger_uang_muka($dt_dari = null, $dt_sampai = null,
                                           $no_coa = null, $id_customer = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $kosong = function ($v) {
        $v = trim((string) $v);
        return ($v === '' || strtolower($v) === 'all' || $v === '-'
                || strtolower($v) === 'all_customer' || strtolower($v) === 'all_coa') ? '' : $v;
    };

    $coa  = $kosong($no_coa);
    $cust = $kosong($id_customer);

    $data['baris']          = $this->Model_nag->subledger_uang_muka(
        $kosong($dt_dari), $kosong($dt_sampai), $coa, $cust);
    $data['periode_dari']   = $kosong($dt_dari);
    $data['periode_sampai'] = $kosong($dt_sampai);

    // Saringannya ikut ditulis di kepala berkas. Berkas yang sudah tersimpan
    // di komputer orang lain tidak bisa lagi ditanya saringannya apa - jadi
    // keterangannya harus ikut, bukan cuma periodenya.
    $data['filter_coa'] = array('no_coa' => '', 'nama_coa' => '');
    if ($coa !== '') {
        $data['filter_coa']['no_coa'] = $coa;
        foreach ((array) $this->Model_nag->coa_uang_muka() as $c) {
            if ((string) $c['no_coa'] === $coa) {
                $data['filter_coa']['nama_coa'] = $c['nama_coa'];
                break;
            }
        }
    }
    $data['filter_customer'] = '';
    if ($cust !== '') {
        $buyer = $this->Model_nag->getbuyer($cust);
        $data['filter_customer'] = $buyer ? (string) $buyer->Supplier : $cust;
    }

    $this->load->view('arnag/export_subledger_uang_muka', $data);
}

// Rincian satu dokumen: jurnal, alokasi & pemakaiannya. Dipakai modal di
// layar Unearned Revenue - supaya user tidak perlu membuka menu lain.
public function dokumen_uang_muka_json($no_dok = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    // Nomornya dikirim lewat POST, BUKAN dititipkan di alamat.
    //
    // Nomor dokumen AR memuat garis miring (0003/ALK/NAG/1026). Dijadikan
    // %2F di path, Apache menolaknya dengan 404 - AllowEncodedSlashes
    // bawaannya Off - jadi modal rinciannya selalu kosong. Dibiarkan mentah
    // pun tidak bisa: CodeIgniter memecah alamat pada tiap garis miring, dan
    // permitted_uri_chars di config memang tidak mengizinkannya.
    //
    // Bentuk lama (nomornya di alamat) tetap dilayani supaya tautan yang
    // terlanjur dipakai di tempat lain tidak mati.
    $no = (string) $this->input->post('no_dok');
    if (trim($no) === '') {
        $ruas = array_slice($this->uri->rsegment_array(), 2);
        $no = $ruas ? implode('/', $ruas) : (string) $no_dok;
    }
    $no = urldecode(trim($no));

    $rinci = $this->Model_nag->dokumen_uang_muka($no);

    echo json_encode(array(
        'status'    => TRUE,
        'no_dok'    => $no,
        'jurnal'    => $rinci['jurnal'],
        'alokasi'   => $rinci['alokasi'],
        'pemakaian' => $rinci['pemakaian'],
    ));
}

public function frm_report_invoice_dpcbd()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Report Proforma Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/frm_report_invoice_dpcbd', $data);
    $this->load->view('templates/footer', $data);
}

    //ubah september
public function frm_report_debit_note()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Report Mutasi Debit Note';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/frm_report_debit_note', $data);
    $this->load->view('templates/footer', $data);
}


public function cari_kartu_ar2($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_kartu_ar2($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}


    //ubah september
// Isi laporan Report Proforma Invoice. Sumbernya PI yang sekarang
// (tbl_invoice_proforma) dan potongannya dari alokasi - lihat
// Model_nag::mutasi_pi_dpcbd(). Hitungannya di SQL, jadi layarnya tinggal
// memajang: tidak ada lagi saldo awal yang dihitung ulang di browser.
public function mutasi_pi_json($dt_dari = null, $dt_sampai = null, $id_customer = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $baris = $this->Model_nag->mutasi_pi_dpcbd($dt_dari, $dt_sampai, $id_customer);

    // Jumlah per mata uang - dipakai sebagai baris total di kaki tabelnya.
    $total = array();
    foreach ($baris as $b) {
        $curr = $b['curr'] === '' ? 'IDR' : $b['curr'];
        if (!isset($total[$curr])) {
            $total[$curr] = array('curr' => $curr, 'beginning' => 0, 'addition' => 0,
                                   'deduction' => 0, 'ending' => 0, 'baris' => 0);
        }
        foreach (array('beginning', 'addition', 'deduction', 'ending') as $k) {
            $total[$curr][$k] += (float) $b[$k];
        }
        $total[$curr]['baris']++;
    }
    foreach ($total as $curr => $t) {
        foreach (array('beginning', 'addition', 'deduction', 'ending') as $k) {
            $total[$curr][$k] = round($t[$k], 2);
        }
    }

    echo json_encode(array(
        'status' => TRUE,
        'baris'  => $baris,
        'total'  => array_values($total),
    ));
}

// Rincian Deduction satu Proforma Invoice di Report Proforma Invoice -
// alokasi mana saja, dan uangnya dari nomor bank masuk / memorial jurnal
// yang mana. Dipanggil waktu angka Deduction-nya diklik.
public function mutasi_pi_deduction_json($no_pi = null, $dt_dari = null, $dt_sampai = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => FALSE, 'message' => 'Session expired, please log in again.'));
        return;
    }

    // Nomor PI memuat garis miring, jadi ruas URL-nya disambung lagi -
    // sama seperti cetakan kwitansi.
    $ruas = array_slice($this->uri->rsegment_array(), 2);
    $tgl  = array();
    foreach ($ruas as $r) {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $r)) { $tgl[] = $r; }
    }
    $no = implode('/', array_slice($ruas, 0, max(0, count($ruas) - count($tgl))));
    if ($no === '') { $no = (string) $no_pi; }
    $dari   = isset($tgl[0]) ? $tgl[0] : (string) $dt_dari;
    $sampai = isset($tgl[1]) ? $tgl[1] : (string) $dt_sampai;

    $baris = $this->Model_nag->mutasi_pi_deduction($no, $dari, $sampai);
    $total = 0;
    foreach ($baris as $b) { $total += (float) $b['amount']; }

    echo json_encode(array(
        'status'  => TRUE,
        'no_pi'   => $no,
        'periode' => $dari . ' s/d ' . $sampai,
        'baris'   => $baris,
        'total'   => round($total, 4),
    ));
}

// Unduhan laporan yang sama, isinya persis dari sumber yang sama.
public function export_mutasi_pi($dt_dari = null, $dt_sampai = null, $id_customer = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['baris']          = $this->Model_nag->mutasi_pi_dpcbd($dt_dari, $dt_sampai, $id_customer);
    $data['periode_dari']   = $dt_dari;
    $data['periode_sampai'] = $dt_sampai;
    $this->load->view('arnag/export_mutasi_pi', $data);
}

public function cari_mutasi_invoice_dp($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_mutasi_invoice_dp($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}

    //ubah september
public function cari_mutasi_debit_note($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_mutasi_debit_note($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}

public function approvalinvoice_manual()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Second Approval Invoice Manual';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/approvalinvoice_manual', $data);
    $this->load->view('templates/footer', $data);
}


public function cari_invoice_manual_post($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_invoice_manual_post($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function cari_invoice_manual_second_approv($dt_dari_inv, $dt_sampai_inv)
{
    $data = $this->Model_nag->cari_invoice_manual_second_approv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function approve_invoice_manual()
{
    $id = $this->input->post('id_inv');
    $result = $this->Model_nag->approve_invoice_manual($id);
    $q = $this->db->query("SELECT no_inv FROM tbl_invoice_nb WHERE id = '$id'");
    $no_doc = ($q->row() && $q->row()->no_inv) ? $q->row()->no_inv : null;
    echo json_encode(['status' => (bool)$result, 'no_doc' => $no_doc]);
}

public function approve_invoice_manual_second()
{
    $id = $this->input->post('id_inv');
    $result = $this->Model_nag->approve_invoice_manual_second($id);
    $q = $this->db->query("SELECT no_inv FROM tbl_invoice_nb WHERE id = '$id'");
    $no_doc = ($q->row() && $q->row()->no_inv) ? $q->row()->no_inv : null;
    echo json_encode(['status' => (bool)$result, 'no_doc' => $no_doc]);
}

public function reverse_invoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Reverse Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/reverse_invoice', $data);
    $this->load->view('templates/footer', $data);
}


public function reverse_invoice_manual()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Reverse Invoice Manual';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/reverse_invoice_manual', $data);
    $this->load->view('templates/footer', $data);
}

public function reverse_kwitansi()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Reverse Kwitansi';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/reverse_kwitansi', $data);
    $this->load->view('templates/footer', $data);
}

public function reverse_alokasi()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Reverse Alokasi';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/reverse_alokasi', $data);
    $this->load->view('templates/footer', $data);
}


public function cari_invoice_appv($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_invoice_appv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function reverseinvoice_manual()
{
    $id = $this->input->post('id_inv');
    $keter = $this->input->post('keter');
    $tgl_reverse = date('Y-m-d');
    $nama = $this->session->userdata('username');
    $activity = "Reverse Invoice Manual";

    $data = [

        'nama'          => $nama,
        'activity'      => $activity,
        'tanggal_input' => $tgl_reverse,
        'doc_number'    => $id,
        'tanggal_doc'   => $tgl_reverse,
        'keterangan'    => $keter

    ];
    $this->Model_nag->log_booking_invoice($data, 'tbl_log');
    $this->Model_nag->cancel_invoice_manual($id, $nama);


    redirect('arnag/listinvoice_manual');
}


public function rvs_invoice()
{
    $id = $this->input->post('id_inv');
    $keter = $this->input->post('keter');
    $tgl_reverse = date('Y-m-d');
    $nama = $this->session->userdata('username');
    $activity = "Reverse Invoice";

    $data = [

        'nama'          => $nama,
        'activity'      => $activity,
        'tanggal_input' => $tgl_reverse,
        'doc_number'    => $id,
        'tanggal_doc'   => $tgl_reverse,
        'keterangan'    => $keter

    ];
    $this->Model_nag->log_booking_invoice($data, 'tbl_log');
    $this->Model_nag->copy_invoice($id);
    $this->Model_nag->copy_pot($id);
    $this->Model_nag->copy_detail($id);
    $this->Model_nag->cancel_invoice($id);
    $this->Model_nag->delete_pot($id);
    $this->Model_nag->delete_detail($id);
    // Uang mukanya ikut dilepas. Cancel di sini mengembalikan bookingnya ke
    // DRAFT dan menghapus seluruh isinya, jadi kalau catatan pemakaian uang
    // muka ditinggal, uangnya tertahan di invoice yang sudah tidak ada.
    $this->Model_nag->lepas_alokasi_pi($id);
    $this->Model_nag->update_bppb($id);
}


public function reverse_kwt()
{
 $id = $this->input->post('id_inv');
 $keter = $this->input->post('keter');
 $tgl_reverse = date('Y-m-d');
 $nama = $this->session->userdata('username');
 $activity = "Reverse Kwitansi";

 $data = [

    'nama'          => $nama,
    'activity'      => $activity,
    'tanggal_input' => $tgl_reverse,
    'doc_number'    => $id,
    'tanggal_doc'   => $tgl_reverse,
    'keterangan'    => $keter

];
$this->Model_nag->log_booking_invoice($data, 'tbl_log');
$this->Model_nag->cancel_kwitansi($id);
$this->Model_nag->update_inv_kwt($id);

redirect('arnag/kwitansi_ar');
}

public function rvs_alokasi()
{
    $id = $this->input->post('id_inv');
    $keter = $this->input->post('keter');
    $tgl_reverse = date('Y-m-d');
    $nama = $this->session->userdata('username');
    $activity = "Reverse Alokasi";

    $data = [

        'nama'          => $nama,
        'activity'      => $activity,
        'tanggal_input' => $tgl_reverse,
        'doc_number'    => $id,
        'tanggal_doc'   => $tgl_reverse,
        'keterangan'    => $keter

    ];
    $this->Model_nag->log_booking_invoice($data, 'tbl_log');
    $this->Model_nag->copy_alokasi($id);
    $this->Model_nag->copy_alokasi_detail($id);
    $this->Model_nag->copy_jurnal_alokasi($id);
    $this->Model_nag->delete_alokasi($id);
    $this->Model_nag->delete_jurnal_alokasi($id);
    $this->Model_nag->delete_alokasi_detail($id);
}

public function cari_invoice_manual_appv($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_invoice_manual_appv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function cari_kwt_appv($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_kwt_appv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function cari_alokasi_appv($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_alokasi_appv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}


public function update_memo_h()
{
    $dn_number          = $this->input->post('dn_number');
    $nm_memo        = $this->input->post('nm_memo');
    $this->Model_nag->edit_memo_h($dn_number, $nm_memo);
}


public function cari_invoice_memo($dt_dari_memo, $dt_sampai_memo, $id_customer = '')
{
    $data =  $this->Model_nag->cari_invoice_memo($dt_dari_memo, $dt_sampai_memo, $id_customer);
    echo json_encode($data);
}

/**
 * Daftar Invoice Export EXIM untuk modal "Add Invoice Export" di Create
 * Debit Note. Satu invoice = satu baris DN nantinya.
 *
 * 'siap' memberi tahu layar apakah migrasi kolom kaitannya sudah dijalankan
 * (migrations/20260925_debitnote_invoice_exim.sql). Kalau belum, invoice tetap
 * bisa dilihat tapi kaitannya tidak akan tersimpan - jadi layarnya menahan
 * dulu dan menyebut migrasi mana yang kurang.
 */
public function cari_inv_exim_export_dn($dt_dari = '', $dt_sampai = '', $id_customer = '', $profit_center = '')
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('siap' => false, 'baris' => array(), 'pesan' => 'Your session has ended. Please sign in again.'));
        return;
    }

    $siap = $this->Model_nag->dn_invoice_exim_siap();
    $baris = $this->Model_nag->cari_invoice_exim_export_dn($dt_dari, $dt_sampai, $id_customer, $profit_center);

    echo json_encode(array(
        'siap'  => $siap,
        'baris' => $baris,
        'pesan' => $siap ? '' : 'Run migrations/20260925_debitnote_invoice_exim.sql first.'
    ));
}
public function simpan_invoice_detail_memo()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_memo($data);
    echo json_encode(array("status" => TRUE));
}

public function load_invoice_detail_memo()
{
        // $data['cost_center'] = $this->Model_nag->cari_cost();
    $data =  $this->Model_nag->load_invoice_detail_memo();
    echo json_encode($data);
}


public function delete_memo_temp()
{
    $this->Model_nag->delete_memo_temp();
}

public function update_memo_det()
{
    $dn_number          = $this->input->post('dn_number');
    $id_memodet         = $this->input->post('id_memo_det');
    $this->Model_nag->update_memo_det($dn_number, $id_memodet);
}


public function export_excel_list_dn($dt_dari_inv, $dt_sampai_inv, $id_customer)
{

    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_list_dn"] = $this->Model_nag->excel_debit_note($dt_dari_inv, $dt_sampai_inv, $id_customer);
    $data["periode_dari"] = $dt_dari_inv;
    $data["periode_sampai"] = $dt_sampai_inv;
    $this->load->view('arnag/export_list_dn', $data);
}


public function cari_dn_appv($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_dn_appv($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}


public function reverse_debitnote()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Reverse Debit Note';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/reverse_debitnote', $data);
    $this->load->view('templates/footer', $data);
}


public function reverse_dn()
{
 $id = $this->input->post('id_inv');
 $keter = $this->input->post('keter');
 $tgl_reverse = date('Y-m-d');
 $nama = $this->session->userdata('username');
 $activity = "Reverse Debitnote";

 $data = [

    'nama'          => $nama,
    'activity'      => $activity,
    'tanggal_input' => $tgl_reverse,
    'doc_number'    => $id,
    'tanggal_doc'   => $tgl_reverse,
    'keterangan'    => $keter

];
$this->Model_nag->log_booking_invoice($data, 'tbl_log');
$this->Model_nag->update_dn_h($id);
        // $this->Model_nag->update_status_memo($id);

redirect('arnag/reverse_debitnote');
}


public function cari_summary_ar($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_summary_ar($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}

public function cari_summary_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_summary_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}

public function cari_summary_dn($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_summary_dn($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}

public function cari_summary_all($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_summary_all($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}


public function export_excel_kartu_ar($dt_dari_inv, $dt_sampai_inv, $id_customer, $bln1, $bln2, $bln3, $bln4, $bln5, $bln6, $thn1, $thn2, $thn3, $thn4, $thn5, $thn6)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_sales"] = $this->Model_nag->cari_summary_ar_new($dt_dari_inv, $dt_sampai_inv, $id_customer);
    $data["data_debitnote"] = $this->Model_nag->cari_summary_dn($dt_dari_inv, $dt_sampai_inv, $id_customer);
    $data["periode_dari"] = $dt_dari_inv;
    $data["periode_sampai"] = $dt_sampai_inv;
    $data["bln1"] = $bln1;
    $data["bln2"] = $bln2;
    $data["bln3"] = $bln3;
    $data["bln4"] = $bln4;
    $data["bln5"] = $bln5;
    $data["bln6"] = $bln6;
    $data["thn1"] = $thn1;
    $data["thn2"] = $thn2;
    $data["thn3"] = $thn3;
    $data["thn4"] = $thn4;
    $data["thn5"] = $thn5;
    $data["thn6"] = $thn6;
    $this->load->view('arnag/export_kartu_ar', $data);
}


public function update_sj()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Update SJ Non - Commercial';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/update_sj', $data);
    $this->load->view('templates/footer', $data);
}


public function cari_sj_noncom($dt_dari_sj, $dt_sampai_sj)
{
    $data =  $this->Model_nag->cari_sj_noncom($dt_dari_sj, $dt_sampai_sj);
    echo json_encode($data);
}

public function update_nofg()
{
    $id = $this->input->post('id_bppb');
    $this->Model_nag->update_nofg($id);
}


public function frm_report_sj_not_invoice()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Report SJ Not Yet Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/frm_report_sj_not_invoice', $data);
    $this->load->view('templates/footer', $data);
}


public function export_sj_noncom2($dt_dari_sj, $dt_sampai_sj)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_sj_noncom"] = $this->Model_nag->cari_sj_noncom($dt_dari_sj, $dt_sampai_sj);
    $data["periode_dari_book"] = $dt_dari_sj;
    $data["periode_sampai_book"] = $dt_sampai_sj;
    $this->load->view('arnag/export_sj_noncom', $data);
}

public function update_req_dn()
{
    $dn_number          = $this->input->post('dn_number');
    $no_req        = $this->input->post('no_req');
    $this->Model_nag->update_req_dn($dn_number, $no_req);
}

public function cari_list_reqdn()
{
    $dn_number  = $this->input->post('dn_number');
    $no_req     = $this->input->post('no_req');
    $data =  $this->Model_nag->cari_list_reqdn($no_req);
    echo json_encode($data);
}

    // public function cari_list_reqdn($nomor_req)
    // {
    //     $data =  $this->Model_nag->cari_list_reqdn($nomor_req);
    //     echo json_encode($data);
    // }

public function getTopInvoice($id)
{
    $data = $this->Model_nag->getTopInvoice($id);
    $id_customer = $data->id_customer;
    $data2 =  $this->Model_nag->cari_top($id_customer);
    echo json_encode([
        'data' => $data,
        'top_options' => $data2
    ]);
}

// Rincian dokumen untuk modal detail di Projection Report. Nomor dikirim lewat
// query string karena mengandung "/".
public function invoice_detail_json()
{
    $no_invoice = $this->input->get('no_invoice');
    $data = $no_invoice ? $this->Model_nag->invoice_detail_lines($no_invoice) : null;

    if (!$data) {
        echo json_encode(array('status' => false, 'message' => 'Detail tidak ditemukan.'));
        return;
    }

    echo json_encode(array(
        'status' => true,
        'type'   => $data['type'],
        'lines'  => $data['lines'],
        'pot'    => $data['pot'],
        'dn'     => isset($data['dn']) ? $data['dn'] : null,
    ));
}


// Dipakai tombol "Buka PDF" di modal detail: terima NOMOR dokumen, lalu
// teruskan ke endpoint cetak PDF yang sesuai jenis dokumennya.
public function print_invoice_by_number()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $no_invoice = $this->input->get('no_invoice');
    $ref = $no_invoice ? $this->Model_nag->find_invoice_ref($no_invoice) : null;

    if (!$ref) {
        show_error('Detail untuk ' . html_escape($no_invoice) . ' tidak ditemukan.', 404, 'Tidak Ditemukan');
        return;
    }

    switch ($ref['type']) {
        case 'knitting':
            $this->print_invoice_knitting($ref['id']);
            return;

        case 'nb':
            $this->report_invoice4($ref['id']);
            return;

        case 'dn':
            if (!empty($ref['dn_memo'])) {
                $this->report_debit_note_memo($ref['id']);
            } else {
                $this->report_debit_note($ref['id']);
            }
            return;

        default:
            $this->report_invoice3($ref['id']);
            return;
    }
}


public function update_shipp_invoice()
{
    $id    = $this->input->post('id_inv');
    $shipp = $this->input->post('shipp');

    if (!$id || !in_array($shipp, ['Local', 'Export'], true)) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        return;
    }

    $this->Model_nag->update_shipp_invoice($id, $shipp);

    echo json_encode(['status' => true, 'message' => 'Shipp berhasil diupdate']);
}


public function update_top_invoice()
{
    $id     = $this->input->post('id_book_inv');
    $id_top = $this->input->post('top_inv');
    $top_manual  = $this->input->post('top_manual');
    $id_customer = $this->input->post('id_customer');

    if (!$id || !$id_top) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        return;
    }

    if ($top_manual && $id_customer) {
        $data_top = [
            'id_customer' => $id_customer,
            'type'        => 'TOP',
            'top'         => $top_manual,
            'status'      => 'Active'
        ];
        
        // Insert dan ambil id TOP baru
        $this->db->insert('tbl_master_top', $data_top);
        $id_top = $this->db->insert_id();
    }

    $this->Model_nag->update_top_invoice($id, $id_top);
    
    echo json_encode(['status' => true, 'message' => 'Berhasil update']);
}


public function update_invoice_h()
{

    $id             = $this->input->post('id_book_inv');
    $id_top         = $this->input->post('top_inv');
    $id_customer    = $this->input->post('id_customer');
    $type           = $this->input->post('type');
    $profit_center  = $this->input->post('profit_center');
    $id_bank        = $this->input->post('id_bank');
    $pph            = $this->input->post('pph');
    $type_so        = $this->input->post('type_so');
    $top_manual     = $this->input->post('top_manual');

    if (!$id || !$id_top) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        return;
    }

    if ($top_manual) {
        $data_top = [
            'id_customer' => $id_customer,
            'type'        => 'TOP',
            'top'         => $top_manual,
            'status'      => 'Active'
        ];
        
        // Insert dan ambil id TOP baru
        $this->db->insert('tbl_master_top', $data_top);
        $id_top = $this->db->insert_id();
    }

    $this->Model_nag->update_invoice_h($id, $id_top, $id_customer, $type, $profit_center, $id_bank, $pph, $type_so);
    
    echo json_encode(['status' => true, 'message' => 'Berhasil update']);
}


public function edit_invoice($id = null) {
    if ($id === null) {
        show_404();
    }

    $data['tgl_invoice'] = $this->Model_nag->get_tgl_invoice_by_id($id);
    $data['invoice'] = $this->Model_nag->get_invoice_by_id($id);
    $data['invoice_pot'] = $this->Model_nag->get_invoice_pot_by_id($id);
    $data['invoice_det'] = $this->Model_nag->get_invoice_det_by_id($id);
    $id_customer = $data['invoice']['id_customer'];
    $data['top_options'] =  $this->Model_nag->cari_top($id_customer);
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['title'] = 'Form Edit Invoice';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['buyer'] = $this->Model_nag->cari_buyer();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    if (!$data['invoice']) {
        show_404();
    }

    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/edit_invoice', $data);
    $this->load->view('templates/footer', $data);
}

public function hapus_detail_invoice_edit() {
    $id_book_invoice = $this->input->post('id_book_invoice');

    if (empty($id_book_invoice)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'inv_number tidak boleh kosong'
        ]);
        return;
    }

    $inv_info = $this->Model_nag->getType($id_book_invoice);

    // Ambil daftar FG/OUT (id_bppb + shipp_number + so_number + product_item) dulu
    // sebelum detail-nya dihapus, biar bisa dicatat per baris di log & dicari nilai
    // lama/fallback-nya di bppb.
    $detail_rows = $this->db->query("
        SELECT DISTINCT id_bppb, shipp_number, so_number, product_item
        FROM tbl_invoice_detail WHERE id_book_invoice = '$id_book_invoice'
    ")->result();

    $old_map = [];
    $fallback_map = [];
    if (!empty($detail_rows) && $inv_info && $inv_info->profit_center === 'NAG') {
        $ids = array_map(function ($d) {
            return "'" . $d->id_bppb . "'";
        }, $detail_rows);
        $id_list = implode(',', $ids);
        $db_nag = $this->load->database('db_nag', TRUE);

        $bppb_rows = $db_nag->query("SELECT id, qty_invoice, price_invoice, total_invoice FROM bppb WHERE id IN ($id_list)")->result();
        foreach ($bppb_rows as $b) {
            $old_map[$b->id] = $b;
        }

        $fallback_rows = $db_nag->query("
            SELECT c.id AS id_bppb, c.qty, ROUND(b.price, 4) AS price
            FROM bppb c INNER JOIN so_det b ON b.id = c.id_so_det
            WHERE c.id IN ($id_list)
        ")->result();
        foreach ($fallback_rows as $f) {
            $fallback_map[$f->id_bppb] = $f;
        }
    }

    $detail_data = $this->db->get_where('tbl_invoice_detail', ['id_book_invoice' => $id_book_invoice])->result_array();
    if (!empty($detail_data)) {
        $this->db->insert_batch('tbl_invoice_detail_edit', $detail_data);
    }

    $pot_data = $this->db->get_where('tbl_invoice_pot', ['id_book_invoice' => $id_book_invoice])->result_array();
    if (!empty($pot_data)) {
        $this->db->insert_batch('tbl_invoice_pot_edit', $pot_data);
    }

    // Kosongkan bppb (stat_inv, id_invoice_ar, dan semua kolom invoice-tracking) buat
    // baris-baris yang detail invoice-nya dihapus.
    if (!empty($detail_rows)) {
        $db_nag = $this->load->database('db_nag', TRUE);
        foreach ($detail_rows as $d) {
            $db_nag->query("UPDATE bppb SET
                stat_inv = 0,
                id_invoice_ar = NULL,
                shipp_invoice = NULL,
                customer_invoice = NULL,
                qty_invoice = NULL,
                satuan_invoice = NULL,
                curr_invoice = NULL,
                price_invoice = NULL,
                total_invoice = NULL,
                price_other_invoice = NULL,
                total_other_invoice = NULL
                WHERE id = '{$d->id_bppb}'");
        }
    }

    $this->db->where('id_book_invoice', $id_book_invoice);
    $this->db->delete('tbl_invoice_detail');

    $this->db->where('id_book_invoice', $id_book_invoice);
    $this->db->delete('tbl_invoice_pot');

    // Simpan Log Perubahan Data (dashboard) - 1 baris per FG/OUT
    if ($inv_info && !empty($detail_rows)) {
        $created_by = $this->session->userdata('username');
        foreach ($detail_rows as $d) {
            $old   = isset($old_map[$d->id_bppb]) ? $old_map[$d->id_bppb] : null;
            $fb    = isset($fallback_map[$d->id_bppb]) ? $fallback_map[$d->id_bppb] : null;
            $qty_new   = $fb ? $fb->qty : null;
            $price_new = $fb ? $fb->price : null;
            $total_new = ($qty_new !== null && $price_new !== null) ? ($qty_new * $price_new) : null;

            $this->Model_nag->log_data_change($inv_info->no_invoice, 'bppb', 'Edit Invoice', $inv_info->profit_center, $created_by, 'price_invoice', [
                'qty_old'   => $old ? $old->qty_invoice : null,
                'qty_new'   => $qty_new,
                'price_old' => $old ? $old->price_invoice : null,
                'price_new' => $price_new,
                'total_old' => $old ? $old->total_invoice : null,
                'total_new' => $total_new,
            ], $d->shipp_number, $d->so_number, $d->product_item);
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Data berhasil diarsipkan dan dihapus'
    ]);
}

public function simpan_invoice_detail_pot_edit()
{
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $data_detail = $data['data_detail'];
    $data_pot    = $data['data_pot'];

    $created_by = $this->session->userdata('username');
    // Update bppb (stat_inv, id_invoice_ar, dan kolom invoice-tracking lainnya) +
    // log perubahan data sekarang ditangani di dalam simpan_invoice_detail_edit(),
    // sama seperti Create Invoice.
    $this->Model_nag->simpan_invoice_detail_edit($data_detail, $created_by);
    $this->Model_nag->simpan_invoice_pot_edit($data_pot);

    echo json_encode(array("status" => TRUE));
}


public function reverse_document()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Reverse Document';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['status'] = $this->Model_nag->cari_status();
    $data['user_cancel'] = $this->Model_nag->cari_usercancel($this->session->userdata('username'));
    $data['bank'] = $this->Model_nag->load_bank();
    $data['pilihan'] = $this->Model_nag->get_pilihan_reverse();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/list_reverse', $data);
    $this->load->view('templates/footer', $data);
}

public function create_reverse_document()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Create Reverse Document';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['cost_center'] = $this->Model_nag->cari_cost();
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['coa'] = $this->Model_nag->cari_coa();
    $data['kode_reverse'] = $this->Model_nag->get_kode_reverse();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['pilihan'] = $this->Model_nag->get_pilihan_reverse();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/create_reverse', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_data_doc_reverse($dt_dari_doc, $dt_sampai_doc, $id_customer, $doc_type)
{
    $data =  $this->Model_nag->cari_data_doc_reverse($dt_dari_doc, $dt_sampai_doc, $id_customer, $doc_type);
    echo json_encode($data);
}

public function simpan_reverse_temp()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_reverse_temp($data);
    echo json_encode(array("status" => TRUE));
}

public function delete_data_doc_reverse()
{
    $this->Model_nag->delete_data_doc_reverse();
}

public function load_doc_reverse_temp()
{
        // $data['cost_center'] = $this->Model_nag->cari_cost();
    $data =  $this->Model_nag->load_doc_reverse_temp();
    echo json_encode($data);
}

public function simpan_data_reverse()
{
    $header = $this->input->post('header');
    $detail = $this->input->post('detail');

    $this->db->trans_begin();

    $data_h = [
        'rvs_number'    => $header['rvs_number'],
        'rvs_date'      => $header['rvs_date'],
        'type_doc'      => $header['type_doc'],
        'deskripsi'     => $header['rvs_deskripsi'],
        'status'        => 'DRAFT',
        'created_by'    => $this->session->userdata('username'),
        'created_date'  => date('Y-m-d H:i:s'),
        'approve_by'    => null,
        'approve_date'  => null,
        'cancel_by'     => null,
        'cancel_date'   => null
    ];

    $this->db->insert('tbl_reverse_h', $data_h);

    foreach ($detail as $dt) {
        $data_d = [
            'rvs_number'    => $header['rvs_number'],
            'doc_number'    => $dt['doc_number'],
            'doc_date'      => $dt['doc_date'],
            'id_customer'   => $dt['customer'],
            'curr'          => $dt['currency'],
            'total'         => $dt['total'],
            'deskripsi'     => $dt['descriptions'],
            'status'        => 'Y'
        ];
        $this->db->insert('tbl_reverse_det', $data_d);
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        echo json_encode(['status' => false, 'message' => 'Gagal simpan data!']);
    } else {
        $this->db->trans_commit();
        echo json_encode(['status' => true, 'message' => 'Berhasil simpan data!']);
    }
}

public function cari_list_reverse($dt_dari_inv, $dt_sampai_inv, $doc_type)
{
    $data =  $this->Model_nag->cari_list_reverse($dt_dari_inv, $dt_sampai_inv, $doc_type);
    echo json_encode($data);
}

public function cari_detail_reverse($id)
{
    $data =  $this->Model_nag->cari_detail_reverse($id);
    echo json_encode($data);
}


public function pdf_reverse($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['reverse_header'] = $this->Model_nag->get_reverse_header($id);
    $data['reverse_detail'] = $this->Model_nag->cari_detail_reverse($id);

        //
    $html = $this->load->view('arnag/pdf_reverse', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function cancel_reverse_document()
{
    $rvs_number = $this->input->post('txt_cancel_book');
    $this->Model_nag->update_reverse_header($rvs_number);
    $this->Model_nag->update_reverse_detail($rvs_number);

    redirect('arnag/reverse_document');
}


public function approve_reverse_document()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Approve Reverse';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/approve_reverse', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_reverse_draft($dt_dari_inv, $dt_sampai_inv)
{
    $data =  $this->Model_nag->cari_reverse_draft($dt_dari_inv, $dt_sampai_inv);
    echo json_encode($data);
}

public function approve_doc_reverse()
{
    $id = $this->input->post('id_inv');
    $this->Model_nag->approve_doc_reverse($id);
}

public function cancel_doc_reverse()
{
    $id = $this->input->post('id_inv');
    $this->Model_nag->cancel_doc_reverse($id);
}


public function edit_debitnote($id = null) {
    if ($id === null) {
        show_404();
    }

    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Edit Debit Note';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['data_dn'] = $this->Model_nag->get_debitnote_by_id($id);
    if (!$data['data_dn']) {
        show_404();
    }

    // Isi DN hanya bisa diubah selagi status POST. Setelah first approve
    // halaman ini masih boleh dibuka, tapi cuma untuk mengurus lampiran -
    // sampai sebelum second approve (lihat Model_nag::dn_doc_bisa_diubah).
    $status_dn = $data['data_dn']['status'];
    if (!$this->Model_nag->dn_doc_bisa_diubah($status_dn)) {
        show_404();
    }
    $data['dn_hanya_dokumen'] = ($status_dn !== 'POST');
    $data['title'] = $data['dn_hanya_dokumen'] ? 'Supporting Documents' : 'Edit Debit Note';
    $data['data_dn_det'] = $this->Model_nag->get_debitnoteDet_by_id($id);
    $data['reff_dn'] = $this->Model_nag->get_reffDN_by_id($id);
    // Supporting document yang sudah tersimpan + ukuran potongan upload dokumen baru.
    $data['dn_docs'] = $this->Model_nag->get_dn_docs($id);
    $data['dn_doc_chunk'] = $this->_dn_doc_chunk_size();

    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['data_req'] = $this->Model_nag->cari_no_req();
    $data['nm_memo'] = $this->Model_nag->cari_nm_memo();
    $data['supplier'] = $this->Model_nag->cari_supplier();
    $data['bank'] = $this->Model_nag->get_bank();
    $data['cost_center'] = $this->Model_nag->cari_cost();
    $data['coa'] = $this->Model_nag->cari_coa();
    $data['kode_alokasi'] = $this->Model_nag->get_kode_debitnote();
    $data['rate'] = $this->Model_nag->get_rate();
    $data['kode_kwt'] = $this->Model_nag->get_kode_kwt();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
        // $data['nm_memo'] = $this->Model_nag->cari_nm_memo_temp();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    // if (!$data['invoice']) {
    //     show_404();
    // }

    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/edit_debitnote', $data);
    $this->load->view('templates/footer', $data);
}

// Simpan hasil Edit Debit Note: header + detail sekaligus dalam 1 transaksi
// (lihat Model_nag::update_debitnote). Balikan no_dn final - berubah kalau
// profit center diganti.
public function update_debitnote()
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => false, 'message' => 'Session expired, please log in again.'));
        return;
    }

    // data_h / data_det dikirim sebagai JSON (DN dengan banyak baris bisa
    // melewati batas max_input_vars kalau dikirim sebagai array form).
    $header = json_decode((string) $this->input->post('data_h'), true);
    $baris  = json_decode((string) $this->input->post('data_det'), true);
    if (!is_array($header) || !is_array($baris)) {
        echo json_encode(array('status' => false, 'message' => 'Invalid data, please reload the page and try again.'));
        return;
    }

    $id_dn = (int) $this->input->post('id_dn');
    $lama  = $this->Model_nag->get_debitnote_by_id($id_dn);
    $hasil = $this->Model_nag->update_debitnote($id_dn, $header, $baris);

    if (!empty($hasil['status'])) {
        $keterangan = ($lama && $lama['no_dn'] !== $hasil['no_dn']) ? 'EDIT (old number ' . $lama['no_dn'] . ')' : 'EDIT';
        $this->log_booking_invoice('Edit Debit Note', $hasil['no_dn'], $keterangan);
    }
    echo json_encode($hasil);
}

// Buka supporting document yang sudah tersimpan. Folder uploads di-deny dari
// web, jadi file dikirim lewat sini setelah cek login - path-nya dipastikan
// tetap di dalam uploads/debitnote.
public function lihat_dn_doc($id = null)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $doc   = $id ? $this->Model_nag->get_dn_doc((int) $id) : null;
    $dasar = realpath(FCPATH . 'uploads/debitnote');
    $path  = $doc ? realpath(FCPATH . $doc['file_path']) : false;

    // Barisnya ada dan jalurnya memang menunjuk ke dalam folder lampiran,
    // cuma berkasnya tidak ada lagi di disk - itu bukan "halaman tidak ada",
    // jadi dijelaskan. realpath() memulangkan FALSE untuk berkas yang hilang,
    // makanya yang diperiksa jalur tersimpannya. Sisanya (id asing, jalur di
    // luar folder) tetap 404 dan sengaja tidak diterangkan.
    if ($doc && $dasar && !$path
        && strpos(str_replace('\\', '/', (string) $doc['file_path']), 'uploads/debitnote/') === 0) {
        $this->_dok_gagal('The stored file is missing from this server.');
    }
    if (!$doc || !$dasar || !$path || strpos($path, $dasar . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
        show_404();
    }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (!isset(self::DN_DOC_MIME[$ext])) {
        show_404();
    }

    $nama = str_replace(array('"', "\r", "\n", '\\'), '', $doc['original_name']);
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: ' . self::DN_DOC_MIME[$ext]);
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: inline; filename="' . $nama . '"; filename*=UTF-8\'\'' . rawurlencode($doc['original_name']));
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
}

// Isi modal detail waktu nomor DN di List Debit Note diklik. Sengaja ringan:
// cuma data yang dipakai modal, tanpa merender PDF.
public function dn_detail_json($id = null)
{
    if (!$this->session->userdata('username')) {
        echo json_encode(array('status' => false, 'message' => 'Session expired, please log in again.'));
        return;
    }

    $data = $id ? $this->Model_nag->dn_detail((int) $id) : null;
    if (!$data) {
        echo json_encode(array('status' => false, 'message' => 'Debit note not found.'));
        return;
    }

    $h = $data['header'];
    $baris = array();
    foreach ($data['baris'] as $r) {
        $baris[] = array(
            'deskripsi' => $r['deskripsi'],
            'header1'   => isset($r['header1']) ? $r['header1'] : '',
            'header2'   => isset($r['header2']) ? $r['header2'] : '',
            'header3'   => isset($r['header3']) ? $r['header3'] : '',
            'header4'   => isset($r['header4']) ? $r['header4'] : '',
            'header5'   => isset($r['header5']) ? $r['header5'] : '',
            'value'     => $r['value'],
            'rate'      => $r['rate'],
            'amount'    => $r['amount'],
            'no_coa'    => $r['no_coa'],
            'nama_coa'  => isset($r['nama_coa']) ? $r['nama_coa'] : '',
            // Baris dari Memo / Request ditandai supaya kelihatan asalnya.
            'dari_sumber' => $this->Model_nag->dn_baris_dari_sumber($r) ? 1 : 0,
        );
    }

    $lampiran = array();
    foreach ($data['lampiran'] as $d) {
        $lampiran[] = array(
            'id'     => (int) $d['id'],
            'nama'   => $d['original_name'],
            'ukuran' => (int) $d['file_size'],
            'url'    => base_url('arnag/lihat_dn_doc/' . (int) $d['id']),
        );
    }

    echo json_encode(array(
        'status' => true,
        'header' => array(
            'id'            => (int) $h['id'],
            'no_dn'         => $h['no_dn'],
            'tgl_dn'        => $h['tgl_dn'],
            'due_date'      => $h['due_date'],
            'status_dn'     => $h['status'],
            'consignee'     => $h['nama_customer'],
            'attn'          => $h['attn'],
            'alamat'        => $h['alamat'],
            'from_curr'     => $h['from_curr'],
            'to_curr'       => $h['to_curr'],
            'amount'        => $h['amount'],
            'eqv_curr'      => $h['eqv_curr'],
            'profit_center' => $h['profit_center'],
            'bank'          => trim((string) $h['bank_name'] . ' ' . (string) $h['no_rekening']),
            'sumber'        => !empty($data['sumber']['reff_doc'])
                ? $data['sumber']['text_reff_doc'] . ': ' . $data['sumber']['reff_doc']
                : 'Manual input',
            // Nama kolom tambahan - dipakai sebagai judul kolom di modal.
            'header1'       => isset($h['header1']) ? $h['header1'] : '',
            'header2'       => isset($h['header2']) ? $h['header2'] : '',
            'header3'       => isset($h['header3']) ? $h['header3'] : '',
            'header4'       => isset($h['header4']) ? $h['header4'] : '',
            'header5'       => isset($h['header5']) ? $h['header5'] : '',
        ),
        'baris'    => $baris,
        'lampiran' => $lampiran,
    ));
}
// Hapus 1 supporting document (dari halaman Edit Debit Note). Masih boleh
// selama DN belum second approve - aturannya di Model_nag::dn_doc_bisa_diubah.
public function hapus_dn_doc()
{
    if (!$this->session->userdata('username')) {
        return $this->_dn_doc_json(false, 'Session expired, please log in again.');
    }

    $doc = $this->Model_nag->get_dn_doc((int) $this->input->post('id'));
    if (!$doc) {
        return $this->_dn_doc_json(false, 'Document not found.');
    }

    $status_dn = $this->Model_nag->dn_doc_status_dn($doc['id_dn']);
    if (!$this->Model_nag->dn_doc_bisa_diubah($status_dn)) {
        return $this->_dn_doc_json(false, 'This debit note is already ' . strtolower((string) $status_dn) . ' - its documents can no longer be changed.');
    }

    $this->Model_nag->hapus_dn_doc($doc['id']);

    // File fisik dihapus setelah barisnya hilang, dan path-nya dipastikan
    // masih di dalam uploads/debitnote (sama seperti lihat_dn_doc).
    $dasar = realpath(FCPATH . 'uploads/debitnote');
    $file  = realpath(FCPATH . $doc['file_path']);
    if ($dasar && $file && strpos($file, $dasar . DIRECTORY_SEPARATOR) === 0 && is_file($file)) {
        @unlink($file);
    }

    $this->log_booking_invoice('Edit Debit Note', $doc['no_dn'], 'HAPUS DOKUMEN ' . $doc['original_name']);
    return $this->_dn_doc_json(true, 'Document removed.');
}

public function update_debitnote_h()
{

    $id_dn             = $this->input->post('id_dn');
    $dn_number         = $this->input->post('dn_number');
    $dn_number_old     = $this->input->post('dn_number_old');
    $dn_date           = $this->input->post('dn_date');
    $dn_duedate        = $this->input->post('dn_duedate');
    $customer          = $this->input->post('customer');
    $txt_attn          = $this->input->post('txt_attn');
    $alamat            = $this->input->post('alamat');
    $profit_center_dn  = $this->input->post('profit_center_dn');
    $akun              = $this->input->post('akun');
    $curr1             = $this->input->post('curr1');
    $curr2             = $this->input->post('curr2');
    $txt_header1       = $this->input->post('txt_header1');
    $txt_header2       = $this->input->post('txt_header2');
    $txt_header3       = $this->input->post('txt_header3');

    if (!$id_dn || !$dn_number) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        return;
    }


    $this->Model_nag->update_debitnote_h($id_dn, $dn_number, $dn_number_old, $dn_date, $dn_duedate, $customer, $txt_attn, $alamat, $profit_center_dn, $akun, $curr1, $curr2, $txt_header1, $txt_header2, $txt_header3);
    
    echo json_encode(['status' => true, 'message' => 'Berhasil update']);
}

public function hapus_dn_det()
{
    $no_dn = $this->input->post('no_dn');

    if (!$no_dn) {
        echo json_encode(['status' => false, 'message' => 'No DN tidak valid']);
        return;
    }

    $sql_copy = "INSERT INTO tbl_debitnote_det_edit SELECT * FROM tbl_debitnote_det WHERE no_dn = ?";
    $this->db->query($sql_copy, [$no_dn]);

    $this->db->where('no_dn', $no_dn);
    $delete = $this->db->delete('tbl_debitnote_det');

    if ($delete) {
        echo json_encode(['status' => true, 'message' => 'Data berhasil disalin dan dihapus']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Gagal menghapus data']);
    }
}


public function simpandn_det_total()
{

    $id_dn            = $this->input->post('id_dn');
    $dn_total         = $this->input->post('dn_total');
    $dn_total_eqv     = $this->input->post('dn_total_eqv');

    if (!$id_dn) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        return;
    }


    $this->Model_nag->simpandn_det_total($id_dn, $dn_total, $dn_total_eqv);
    
    echo json_encode(['status' => true, 'message' => 'Berhasil update']);
}

public function master_other_charges()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //
    $kode_inv = "";
    $data['kode_book_invoice'] = $this->Model_nag->get_kode_book_invoice($kode_inv);
    $data['title'] = 'Master Other Charges';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['book_customer'] = $this->Model_nag->cari_customer();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/master_other_charges', $data);
    $this->load->view('templates/footer', $data);
}


public function simpan_other_charges()
{
    $nama_biaya = trim($this->input->post('nama_biaya'));

    $cek = $this->db->get_where('tbl_pilihan_ar', [
        'nama_pilihan' => $nama_biaya,
        'ctg_pilihan' => 'other charge invoice'
    ])->num_rows();

    if ($cek > 0) {
        echo json_encode(['status' => 'exists']);
    } else {
        $this->db->insert('tbl_pilihan_ar', [
            'kode_pilihan' => $nama_biaya,
            'nama_pilihan' => $nama_biaya,
            'ctg_pilihan' => 'other charge invoice',
            'status' => 'Y'
        ]);
        echo json_encode(['status' => 'success']);
    }
}

public function cari_list_other_charges($status)
{
    $data =  $this->Model_nag->cari_list_other_charges($status);
    echo json_encode($data);
}

public function ubah_status_other_charges($id)
{
    $cek = $this->db->get_where('tbl_pilihan_ar', ['id' => $id])->row();
    if ($cek) {
        $status_baru = ($cek->status == 'Y') ? 'N' : 'Y';

        $this->db->where('id', $id);
        $update = $this->db->update('tbl_pilihan_ar', ['status' => $status_baru]);

        if ($update) {
            echo json_encode([
                'status' => true,
                'message' => 'Status berhasil diubah ke ' . (($status_baru == 'Y') ? 'Aktif' : 'Nonaktif')
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal mengubah status.'
            ]);
        }
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'Data tidak ditemukan.'
        ]);
    }
}

public function hapus_other_charge($id)
{
    $cek = $this->db->get_where('tbl_pilihan_ar', ['id' => $id])->row();
    if ($cek) {
        $this->db->where('id', $id);
        $delete = $this->db->delete('tbl_pilihan_ar');

        if ($delete) {
            echo json_encode([
                'status' => true,
                'message' => 'Data berhasil dihapus.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal menghapus data.'
            ]);
        }
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'Data tidak ditemukan.'
        ]);
    }
}

public function export_list_other_charge($status)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_other_charge"] = $this->Model_nag->cari_list_other_charges($status);
    $this->load->view('arnag/export_master_other_charge', $data);
}

public function createinvoice_knitting()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Create Invoice Knitting';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['isi_pph'] = $this->Model_nag->get_pph_list();
    $data['buyer'] = $this->Model_nag->cari_buyer();
    $data['other_charge'] = $this->Model_nag->cari_other_charges();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/createinvoice_knitting', $data);
    $this->load->view('templates/footer', $data);
        //
    $this->delete_invoice_detail_temporary();
}

public function cari_book_inv_knitting($dt_dari, $dt_sampai)
{
    $data =  $this->Model_nag->cari_book_inv_knitting($dt_dari, $dt_sampai);
    echo json_encode($data);
}

public function cari_so_knitting($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center)
{
    $data =  $this->Model_nag->cari_so_knitting($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center);
    echo json_encode($data);
}

public function cari_sj_knitting($id_sj, $profit_center)
{
    $data =  $this->Model_nag->cari_sj_knitting($id_sj, $profit_center);
    echo json_encode($data);
}

public function simpan_invoice_detail_knitting_temporary()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_knitting_temporary($data);
    echo json_encode(array("status" => TRUE));
}

public function load_invoice_detail_knitting_temporary()
{
    $data =  $this->Model_nag->load_invoice_detail_knitting_temporary();
    echo json_encode($data);
}

public function simpan_invoice_detail_knitting()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_detail_knitting($data);
    echo json_encode(array("status" => TRUE));
}

public function simpan_invoice_pot_knitting()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_invoice_pot_knitting($data);
    echo json_encode(array("status" => TRUE));
}

public function simpan_other_charge_invoice()
{
    $data = $this->input->post('data_table');
    $this->Model_nag->simpan_other_charge_invoice($data);
    echo json_encode(array("status" => TRUE));
}

public function print_invoice_knitting($id)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //   
    $mpdf = new \Mpdf\Mpdf();
    $data['data_konsumen'] = $this->Model_nag->get_konsumen_invoice($id);
    $data['data_invoice'] = $this->Model_nag->report_invoice($id);
    $data['data_invoice_detail'] = $this->Model_nag->report_invoice_detail_knitting($id);
    $data['data_invoice_pot'] = $this->Model_nag->report_invoice_pot_knitting($id);
    $data['group_bppb_number'] = $this->Model_nag->group_bppb_number($id);
    $data['group_so_number'] = $this->Model_nag->group_so_number($id);
    $data['group_curr'] = $this->Model_nag->group_curr_knitting($id);
    $data['group_user'] = $this->Model_nag->group_user($id);

        //
    $html = $this->load->view('arnag/pdf_invoice_knitting', $data, true);
    $mpdf->setFooter('{PAGENO} / {nbpg}');
    $mpdf->WriteHTML($html);
    $mpdf->Output();
}

public function cari_kartu_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus)
{
    $data =  $this->Model_nag->cari_kartu_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus);
    echo json_encode($data);
}

public function export_kartu_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus, $bln1, $bln2, $bln3, $bln4, $bln5, $bln6, $thn1, $thn2, $thn3, $thn4, $thn5, $thn6)
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }
        //       
    $data["data_kartu_ar2"] = $this->Model_nag->cari_kartu_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus);
    $data["periode_dari"] = $dt_dari_alk;
    $data["periode_sampai"] = $dt_sampai_alk;
    $data["bln1"] = $bln1;
    $data["bln2"] = $bln2;
    $data["bln3"] = $bln3;
    $data["bln4"] = $bln4;
    $data["bln5"] = $bln5;
    $data["bln6"] = $bln6;
    $data["thn1"] = $thn1;
    $data["thn2"] = $thn2;
    $data["thn3"] = $thn3;
    $data["thn4"] = $thn4;
    $data["thn5"] = $thn5;
    $data["thn6"] = $thn6;
    $this->load->view('arnag/export_kartu_ar_new', $data);
}

public function cancel_alokasi()
{
    $id = $this->input->post('id_book_inv');
    $keter = "Cancel Alokasi";
    $tgl_reverse = date('Y-m-d');
    $nama = $this->session->userdata('username');
    $activity = "Cancel Alokasi";

    $data = [

        'nama'          => $nama,
        'activity'      => $activity,
        'tanggal_input' => $tgl_reverse,
        'doc_number'    => $id,
        'tanggal_doc'   => $tgl_reverse,
        'keterangan'    => $keter

    ];
    $this->Model_nag->log_booking_invoice($data, 'tbl_log');
    $this->Model_nag->copy_alokasi($id);
    $this->Model_nag->copy_alokasi_detail($id);
    $this->Model_nag->copy_jurnal_alokasi($id);
    $this->Model_nag->delete_alokasi($id);
    $this->Model_nag->delete_jurnal_alokasi($id);
    $this->Model_nag->delete_alokasi_detail($id);

    redirect('arnag/alokasi_ar');
}


public function list_duedate_update()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'List DueDate Update';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['bank'] = $this->Model_nag->load_bank();
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));

        // $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/list_duedate_update', $data);
    $this->load->view('templates/footer', $data);
}

public function create_duedate_update()
{
    if (!$this->session->userdata('username')) {
        redirect('auth');
    }

    $data['title'] = 'Form DueDate Update';
    $data['user'] = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
    $data['customer'] = $this->Model_nag->cari_customer();
    $data['cost_center'] = $this->Model_nag->cari_cost();
    $data['profit_center'] = $this->Model_nag->cari_profit_center();
    $data['coa'] = $this->Model_nag->cari_coa();
    $data['kode_number'] = $this->Model_nag->get_kode_duedate_update();
    $data['type'] = $this->db->get('tbl_type')->result_array();
    $data['isi_bank'] = $this->Model_nag->load_bank();
    $data['pilihan'] = $this->Model_nag->get_pilihan_duedate_update();
    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
    $data['user_access_1'] = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
    $data['user_access_2'] = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
    $data['user_access_3'] = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
    $data['user_access_4'] = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
    $data['user_access_5'] = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
    $data['user_access_6'] = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
    $data['user_access_7'] = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
    $data['user_access_reverse'] = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
    $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));


    $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
    $result = $query->row();
    $data['min_date'] = ($result && $result->tgl_awal != null) ? $result->tgl_awal : '';
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('arnag/create_duedate_update', $data);
    $this->load->view('templates/footer', $data);
}

public function cari_data_reff_duedate($dt_dari_doc, $dt_sampai_doc, $id_customer, $doc_type)
{
    $data =  $this->Model_nag->cari_data_reff_duedate($dt_dari_doc, $dt_sampai_doc, $id_customer, $doc_type);
    echo json_encode($data);
}

public function simpan_duedate_temp()
{
    $data = $this->input->post('data_table');

    if (empty($data)) {
        echo json_encode([
            "status" => FALSE,
            "msg" => "Data kosong"
        ]);
        return;
    }

    $insert = $this->Model_nag->simpan_duedate_temp($data);

    if ($insert) {
        echo json_encode([
            "status" => TRUE
        ]);
    } else {
        echo json_encode([
            "status" => FALSE,
            "msg" => "Gagal insert ke database"
        ]);
    }
}

public function delete_data_reff_duedate($user)
{
    $this->Model_nag->delete_data_reff_duedate($user);
    echo json_encode(array("status" => TRUE));
}

public function load_doc_duedate_temp()
{
     $user = $this->session->userdata('username');
    $data =  $this->Model_nag->load_doc_duedate_temp($user);
    echo json_encode($data);
}


public function simpan_data_duedate()
{
    $header = $this->input->post('header');
    $detail = $this->input->post('detail');

    // Advisory lock — cegah 2 user generate nomor bersamaan (timeout 10 detik)
    $this->db->query("DO GET_LOCK('duedate_update_gen', 10)");

    // Generate nomor fresh saat save (bukan dari form) agar tidak bentrok
    $doc_number = $this->Model_nag->get_kode_duedate_update();

    $this->db->trans_begin();

    $data_h = [
        'doc_number'   => $doc_number,
        'duedate_update' => $header['duedate_update'],
        'keterangan'   => $header['keterangan'],
        'status'       => 'POST',
        'created_by'   => $this->session->userdata('username'),
        'created_date' => date('Y-m-d H:i:s'),
        'cancel_by'    => null,
        'cancel_date'  => null
    ];

    $this->db->insert('tbl_duedate_update_h', $data_h);

    foreach ($detail as $dt) {
        $data_d = [
            'doc_number'     => $doc_number,
            'no_invoice'     => $dt['no_invoice'],
            'duedate_update' => $header['duedate_update'],
            'curr'           => $dt['curr'],
            'amount'         => $dt['amount'],
            'keterangan'     => $dt['keterangan'],
            'status'         => 'Y'
        ];
        $this->db->insert('tbl_duedate_update_det', $data_d);
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->db->query("DO RELEASE_LOCK('duedate_update_gen')");
        echo json_encode(['status' => false, 'message' => 'Gagal simpan data!']);
    } else {
        $this->db->trans_commit();
        $this->db->query("DO RELEASE_LOCK('duedate_update_gen')");
        echo json_encode(['status' => true, 'message' => 'Berhasil simpan data!', 'doc_number' => $doc_number]);
    }
}

public function cari_list_duedate_update($dari = 'all', $sampai = 'all')
{
    $data = $this->Model_nag->cari_list_duedate_update($dari, $sampai);
    echo json_encode($data);
}

public function cari_detail_duedate_update($id)
{
    $data =  $this->Model_nag->cari_detail_duedate_update($id);
    echo json_encode($data);
}

public function cancel_duedate_update()
{
    $id = $this->input->post('id');
    $doc_number = $this->input->post('doc_number');

    // ambil user login (sesuaikan dengan session kamu)
    $user_cancel = $this->session->userdata('username');

    $result = $this->Model_nag->cancel_duedate_update($id, $doc_number, $user_cancel);

    if ($result) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Document berhasil di cancel'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal cancel document'
        ]);
    }
}


    // =========================================================
    // FIRST APPROVE
    // =========================================================

    public function first_approvalinvoice()
    {
        if (!$this->session->userdata('username')) { redirect('auth'); }

        $data['title']               = 'First Approve Invoice';
        $data['profit_center']       = $this->Model_nag->cari_profit_center();
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
        $data['user']                = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['user_access_1']       = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2']       = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3']       = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4']       = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5']       = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6']       = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7']       = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse']   = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        $this->load->view('templates/header',  $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/first_approvalinvoice', $data);
        $this->load->view('templates/footer',  $data);
    }

    public function first_approvalinvoice_manual()
    {
        if (!$this->session->userdata('username')) { redirect('auth'); }

        $data['title']               = 'First Approve Invoice Manual';
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
        $data['user']                = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['user_access_1']       = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2']       = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3']       = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4']       = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5']       = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6']       = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7']       = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse']   = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        $this->load->view('templates/header',  $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/first_approvalinvoice_manual', $data);
        $this->load->view('templates/footer',  $data);
    }

    public function first_approval_proformainvoice()
    {
        if (!$this->session->userdata('username')) { redirect('auth'); }

        $data['title']               = 'First Approve Proforma Invoice';
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
        $data['user']                = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['user_access_1']       = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2']       = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3']       = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4']       = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5']       = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6']       = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7']       = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse']   = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        $this->load->view('templates/header',  $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/first_approval_proformainvoice', $data);
        $this->load->view('templates/footer',  $data);
    }

    public function first_approval_debitnote()
    {
        if (!$this->session->userdata('username')) { redirect('auth'); }

        $data['title']               = 'First Approve Debit Note';
        $query = $this->db->query("SELECT '2022-01-01' tgl_awal FROM tbl_closing_periode WHERE status_closing = 'Open' ORDER BY tgl_awal ASC LIMIT 1");
        $result = $query->row();
        $data['min_date'] = ($result->tgl_awal != null) ? $result->tgl_awal : '';
        $data['profit_center']       = $this->Model_nag->cari_profit_center();
        $data['user']                = $this->db->get_where('userpassword', ['username' => $this->session->userdata('username')])->row_array();
        $data['user_access_1']       = $this->Model_nag->load_user_access_1($this->session->userdata('username'));
        $data['user_access_2']       = $this->Model_nag->load_user_access_2($this->session->userdata('username'));
        $data['user_access_3']       = $this->Model_nag->load_user_access_3($this->session->userdata('username'));
        $data['user_access_4']       = $this->Model_nag->load_user_access_4($this->session->userdata('username'));
        $data['user_access_5']       = $this->Model_nag->load_user_access_5($this->session->userdata('username'));
        $data['user_access_6']       = $this->Model_nag->load_user_access_6($this->session->userdata('username'));
        $data['user_access_7']       = $this->Model_nag->load_user_access_7($this->session->userdata('username'));
        $data['user_access_reverse']   = $this->Model_nag->load_user_access_reverse($this->session->userdata('username'));
        $data['user_access_corporate'] = $this->Model_nag->load_user_corporate_report($this->session->userdata('username'));

        $this->load->view('templates/header',  $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('arnag/first_approval_debitnote', $data);
        $this->load->view('templates/footer',  $data);
    }

}

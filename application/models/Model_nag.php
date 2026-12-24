<?php

use SebastianBergmann\Environment\Console;

class Model_nag extends CI_Model
{
    /**
     * Uang muka penjualan dihitung mulai tanggal ini.
     *
     * Sebelum tanggal ini pemakaian uang muka tidak tercatat per dokumen -
     * tbl_invoice_proforma_alokasi baru ada sejak Oktober 2026. Jadi sisa
     * uang muka lama TIDAK bisa dihitung dari catatan pemakaian; yang
     * berlaku saldo awal yang sudah diperiksa tim AR (tbl_uang_muka_awal).
     *
     * Dipakai laporan Unearned Revenue maupun daftar PI di Create Invoice, supaya
     * keduanya tidak pernah berbeda pendapat soal uang muka mana yang masih
     * ada sisanya.
     */
    const AWAL_UANG_MUKA = '2026-10-01';

    function cari_customer()
    {
        $hasil = $this->db->query("SELECT DISTINCT alamat,Id_Supplier, UPPER(Supplier) As Supplier FROM mastersupplier WHERE tipe_sup = 'C' and id_supplier NOT IN ('1006','2048') order by supplier asc");
        return $hasil->result_array();
    }

    function cari_status()
    {
        $hasil = $this->db->query("SELECT DISTINCT status from tbl_book_invoice");
        return $hasil->result_array();
    }


    function cari_profit_center()
    {
        $hasil = $this->db->query("SELECT kode_pc, nama_pc from master_pc GROUP BY id_pc");
        return $hasil->result_array();
    }

    //ubah desember
    function getcoa2($type_so,$shipp,$cust_ctg)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and inv_type like '%INM_debit%' ");
        return $hasil->row();
    }

    //ubah desember
    function getcoa3($cust_ctg)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where cus_ctg like '%$cust_ctg%' and inv_type like '%debitnote%' ");
        return $hasil->row();
    }

    //ubah desember
    function getcoa($type_so,$shipp,$cust_ctg,$grade,$kode_pc)
    {
        if ($kode_pc == 'NAG') {
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and grade like '%$grade%' and inv_type like '%INV_debit%' ");
        }else{
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and grade like '%$grade%' and inv_type like '%INV_debit%' ");
        }
        return $hasil->row();
    }


    //ubah desember
    function getcoa_credit($type_so,$shipp,$cust_ctg,$grade,$kode_pc)
    {

        if ($kode_pc == 'NAG') {
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and grade like '%$grade%' and inv_type like '%INV_credit%' ");
        }else{
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and grade like '%$grade%' and inv_type like '%NAK_credit%' ");
        }
        return $hasil->row();
    }

    //ubah desember
    function getcoa_credit2($type_so,$shipp,$cust_ctg)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and inv_type like '%INM_credit%' LIMIT 1 ");
        return $hasil->row();
    }

    //ubah desember
    function getcoa_dp($type_so,$shipp,$cust_ctg,$grade,$kode_pc)
    {
        if ($kode_pc == 'NAG') {
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and inv_type like '%DP%' ");
        }else{
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and inv_type like '%DP%' ");
        }
        return $hasil->row();
    }

    //ubah desember
    function getcoa_dp2($type_so,$shipp,$cust_ctg)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and inv_type like '%DP%' ");
        return $hasil->row();
    }

    //ubah desember
    function getcoa_ppn($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where inv_type like '%PPN INV%' ");
        return $hasil->row();
    }

    //ubah desember
    function getcoa_ppn2($type_so,$shipp,$cust_ctg)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where inv_type like '%PPN INV%' ");
        return $hasil->row();
    }

    //ubah desember
    function getcoa_pot($type_so,$shipp,$cust_ctg,$grade, $kode_pc)
    {
        if ($kode_pc == 'NAG') {
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and grade like '%$grade%' and inv_type like '%INV_pot%' ");
        }else{
            $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and grade like '%$grade%' and inv_type like '%NAK_pot%' ");
        }
        return $hasil->row();
    }

    //ubah akhir
    function getbuyer($id_cust)
    {
        $hasil = $this->db->query("SELECT DISTINCT alamat,Id_Supplier, UPPER(Supplier) As Supplier FROM mastersupplier WHERE tipe_sup = 'C' and Id_Supplier = '$id_cust'");
        return $hasil->row();
    }

    //ubah desember
    function getcoa_pot2($type_so,$shipp,$cust_ctg)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and so_tipe like '%$type_so%' and cus_ctg like '%$cust_ctg%' and inv_type like '%INM_pot%' Limit 1");
        return $hasil->row();
    }

     //ubah desember
    function getcoa4($shipp)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where shipp_tipe = '$shipp' and inv_type like '%DP/CBD%' ");
        return $hasil->row();
    }
//ubah desember
    function getcoa_ppn4($shipp)
    {
        $hasil = $this->db->query("SELECT no_coa, nama_coa from mastercoa_v2 where inv_type like '%PPN INV%' ");
        return $hasil->row();
    }

    //ubah desember
    function getrate($inv_date)
    {
        $hasil = $this->db->query("SELECT rate,tanggal from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' and tanggal = '$inv_date'");
        return $hasil->row();
    }

    //ubah desember
    /**
     * Lengkapi nama COA & nama cost center baris jurnal dari master.
     *
     * Layar cuma mengirim NOMORNYA dengan benar; namanya kadang dikirim '-'
     * atau kosong. Nama itu yang kelihatan di laporan jurnal, jadi diisi di
     * sini - sekali query untuk semua baris, bukan per baris.
     *
     * Yang sudah punya nama dibiarkan, dan nomor yang tidak ketemu di master
     * juga dibiarkan apa adanya: jurnalnya tetap tersimpan, tidak digagalkan
     * cuma karena namanya tidak ketemu.
     */
    private function _lengkapi_nama_jurnal($rows)
    {
        $rows = (array) $rows;
        if (!$rows) {
            return $rows;
        }
        $kosong = function ($v) {
            $v = trim((string) $v);
            return $v === '' || $v === '-';
        };

        $coa = array();
        $cc  = array();
        foreach ($rows as $r) {
            if (!is_array($r)) { continue; }
            if (isset($r['no_coa']) && !$kosong($r['no_coa']) && $kosong(isset($r['nama_coa']) ? $r['nama_coa'] : '')) {
                $coa[trim((string) $r['no_coa'])] = TRUE;
            }
            if (isset($r['no_costcenter']) && !$kosong($r['no_costcenter']) && $kosong(isset($r['nama_costcenter']) ? $r['nama_costcenter'] : '')) {
                $cc[trim((string) $r['no_costcenter'])] = TRUE;
            }
        }

        $nama_coa = array();
        if ($coa) {
            $tanya = implode(',', array_fill(0, count($coa), '?'));
            foreach ($this->db->query(
                "SELECT no_coa, nama_coa FROM mastercoa_v2 WHERE no_coa IN ($tanya)",
                array_keys($coa)
            )->result_array() as $b) {
                $nama_coa[(string) $b['no_coa']] = (string) $b['nama_coa'];
            }
        }
        $nama_cc = array();
        if ($cc) {
            $tanya = implode(',', array_fill(0, count($cc), '?'));
            foreach ($this->db->query(
                "SELECT no_cc, cc_name FROM b_master_cc WHERE no_cc IN ($tanya)",
                array_keys($cc)
            )->result_array() as $b) {
                $nama_cc[(string) $b['no_cc']] = (string) $b['cc_name'];
            }
        }

        foreach ($rows as $i => $r) {
            if (!is_array($r)) { continue; }
            $no = isset($r['no_coa']) ? trim((string) $r['no_coa']) : '';
            if ($no !== '' && isset($nama_coa[$no]) && $kosong(isset($r['nama_coa']) ? $r['nama_coa'] : '')) {
                $rows[$i]['nama_coa'] = $nama_coa[$no];
            }
            $nc = isset($r['no_costcenter']) ? trim((string) $r['no_costcenter']) : '';
            if ($nc !== '' && isset($nama_cc[$nc]) && $kosong(isset($r['nama_costcenter']) ? $r['nama_costcenter'] : '')) {
                $rows[$i]['nama_costcenter'] = $nama_cc[$nc];
            }
        }
        return $rows;
    }

    function at_debit_inv($data)
    {
        // Nama COA & cost center diisi dari master - layar cuma mengirim
        // nomornya dengan benar.
        $data = $this->_lengkapi_nama_jurnal($data);
        $this->db->insert_batch('tbl_list_journal', $data);
        return $this->db->insert_id();
    }

        //ubah desember
    function at_pot_inv($data)
    {
        $this->db->insert_batch('tbl_list_journal', $data);
        return $this->db->insert_id();
    }

    //ubah desember
    function at_dp_inv($data)
    {
        $this->db->insert_batch('tbl_list_journal', $data);
        return $this->db->insert_id();
    }

    //ubah desember
    function at_credit_inv($data)
    {
        $data = $this->_lengkapi_nama_jurnal($data);
        $this->db->insert_batch('tbl_list_journal', $data);
        return $this->db->insert_id();
    }
    //ubah desember
    function at_credit_dpcbd($data)
    {
        $this->db->insert_batch('jurnal_invoice_dpcbd', $data);
        return $this->db->insert_id();
    }

    //ubah desember
    function at_dp_dpcbd($data)
    {
        $this->db->insert_batch('jurnal_invoice_dpcbd', $data);
        return $this->db->insert_id();
    }

    //ubah desember
    function at_ppn_inv($data)
    {
        $this->db->insert_batch('tbl_list_journal', $data);
        return $this->db->insert_id();
    }

    //ubah desember
    function cari_dpcbd_invoice_post($dt_dari_inv, $dt_sampai_inv)
    {
        $hasil = $this->db->query("SELECT a.id, a.no_proforma_invoice AS no_pi, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi, b.supplier AS customer, a.shipp, a.peb,
          c.type, a.status, a.no_faktur_pajak,  FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',(a.total * (a.dp/100)),a.dp)), 2) AS amount
          FROM tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
          tbl_invoice_proforma_detail_dp_cbd AS d ON a.no_proforma_invoice = d.no_invoice_proforma
          WHERE a.status = 'POST' AND a.tgl_proforma_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
          GROUP BY a.no_proforma_invoice");
        return $hasil->result_array();
    }

    //ubah september
    function cari_supplier()
    {
        $hasil = $this->db->query("SELECT DISTINCT Id_Supplier, UPPER(Supplier) As Supplier FROM mastersupplier WHERE tipe_sup = 'S' order by Supplier ASC");
        return $hasil->result_array();
    }

    function cari_buyer()
    {
        $hasil = $this->db->query("SELECT DISTINCT Id_Supplier, UPPER(Supplier) As Supplier FROM mastersupplier WHERE tipe_sup = 'C' order by supplier ASC ");
        return $hasil->result_array();
    }        

    function master_top()
    {
        $hasil = $this->db->query("SELECT a.supplier AS customer, b.type, b.top, b.id, b.status FROM mastersupplier AS a INNER JOIN 
           tbl_master_top AS b ON a.Id_Supplier = b.id_customer ");
        return $hasil->result_array();
    }

    function simpan_master_top($data, $table)
    {
        $this->db->insert($table, $data);
    }

    function edit_master_top($id, $status)
    {
        $hasil = $this->db->query("UPDATE tbl_master_top SET status = '$status' WHERE id = '$id' ");
        return $hasil;
    }

    function get_kode_book_invoice($kode_inv)
    {
        // $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tanggal) = YEAR(CURRENT_DATE()) AND 
        //                        MONTH(tanggal) = MONTH(CURRENT_DATE())");
        //
        // $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tanggal) = YEAR(CURRENT_DATE()) AND 
        //                        MONTH(tanggal) = MONTH(CURRENT_DATE()) AND status <> 'POST' AND status <> 'CANCEL' ");
        //
        $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tgl_book_inv) = YEAR(CURRENT_DATE()) AND 
          MONTH(tgl_book_inv) = MONTH(CURRENT_DATE()) ");
        //
        $kd = "";
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $k) {
                $tmp = ((int)$k->kd_max) + 1;
                $kd = sprintf("%04s", $tmp);
            }
        } else {
            $kd = "0001";
        }
        date_default_timezone_set('Asia/Jakarta');
        return $kd . "/$kode_inv/NAG/" . date('my');
    }

    function simpan_booking_invoice($data, $table)
    {
        $this->db->insert($table, $data);
    }

    function loadbookinvoice($dt_dari, $dt_sampai, $id_customer, $status)
    {
        // if ($id_customer == "all_customer" and $status == "All") {
        //     $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, 
        //                                   DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, 
        //                                   FORMAT(a.value, 2) AS value, a.doc_type, a.doc_number
        //                            FROM tbl_book_invoice AS a INNER JOIN 
        //                                   mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                   tbl_type AS c ON a.id_type = c.id_type
        //                            WHERE  a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' ");
        //     return $hasil->result_array();
        // } else if ($id_customer != "all_customer" and $status != "All") {
        //     $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, 
        //                                   DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, 
        //                                   FORMAT(a.value, 2) AS value, a.doc_type, a.doc_number
        //                            FROM tbl_book_invoice AS a INNER JOIN 
        //                                   mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                   tbl_type AS c ON a.id_type = c.id_type
        //                            WHERE  a.status =  '$status' AND a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' AND a.id_customer = '$id_customer' ");
        //     return $hasil->result_array();
        // } else if ($id_customer != "all_customer" and $status == "All") {
        //     $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, 
        //                                   DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, 
        //                                   FORMAT(a.value, 2) AS value, a.doc_type, a.doc_number
        //                               FROM tbl_book_invoice AS a INNER JOIN 
        //                                     mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                     tbl_type AS c ON a.id_type = c.id_type
        //                               WHERE a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' AND a.id_customer = '$id_customer' ");
        //     return $hasil->result_array();
        // } else if ($id_customer == "all_customer" and $status != "All") {
        //     $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, 
        //                                   DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, 
        //                                   FORMAT(a.value, 2) AS value, a.doc_type, a.doc_number
        //                               FROM tbl_book_invoice AS a INNER JOIN 
        //                                     mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                     tbl_type AS c ON a.id_type = c.id_type
        //                               WHERE a.status =  '$status' AND a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' ");
        //     return $hasil->result_array();
        // }        
        //
        //Query With Condition
        if ($id_customer == "all_customer" and $status == "All") {
            $str = "WHERE a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' ";
        } else if ($id_customer != "all_customer" and $status != "All") {
            $str = "WHERE a.status =  '$status' AND a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' AND a.id_customer = '$id_customer' ";
        } else if ($id_customer != "all_customer" and $status == "All") {
            $str = "WHERE a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' AND a.id_customer = '$id_customer' ";
        } else if ($id_customer == "all_customer" and $status != "All") {
            $str = "WHERE a.status =  '$status' AND a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' ";
        }
        //
        $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(s.supplier) AS customer_ship, a.shipp,
           DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type,
           FORMAT(a.value, 2) AS value, a.doc_type, a.doc_number
           FROM tbl_book_invoice AS a INNER JOIN
           mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN
           tbl_type AS c ON a.id_type = c.id_type LEFT JOIN
           mastersupplier AS s ON a.id_customer_ship = s.id_supplier
           $str ");
        return $hasil->result_array();
    }

    function edit_booking_invoice($id, $doc_number, $id_type, $doc_type, $amount, $no_invoice, $id_customer, $profit_center, $shipp, $id_customer_ship = null)
    {
        $id_customer_ship = $id_customer_ship ?: $id_customer;
        $hasil = $this->db->query("UPDATE tbl_book_invoice SET no_invoice = '$no_invoice', id_customer = '$id_customer', id_customer_ship = '$id_customer_ship', profit_center = '$profit_center', shipp = '$shipp', doc_number = '$doc_number', id_type = '$id_type', value = '$amount', doc_type = '$doc_type' WHERE id = '$id' ");
        return $hasil;
    }

    // Ubah Billed To pada booking invoice yang sudah diproses (bukan DRAFT lagi) —
    // hanya dipanggil untuk user yang berwenang, dicek di controller
    function update_billed_to($id, $id_customer)
    {
        $hasil = $this->db->query("UPDATE tbl_book_invoice SET id_customer = '$id_customer' WHERE id = '$id' ");
        return $hasil;
    }

    function cancel_booking_invoice($id)
    {
        $hasil = $this->db->query("UPDATE tbl_book_invoice SET status = 'CANCEL' WHERE id = '$id' ");
        return $hasil;
    }

    /**
     * Batalkan Proforma Invoice (biasa maupun DP/CBD).
     *
     * Yang dibatalkan hanya yang masih POST - itu juga satu-satunya status yang
     * muncul di layar List Proforma Invoice. Sesudah first approval, PI-nya
     * sudah pindah ke layar approval dan angkanya sudah dipakai, jadi tidak
     * dibatalkan dari sini.
     *
     * Baris SO-nya DIBEBASKAN: waktu PI dibuat, so_det.no_pi (DP/CBD:
     * no_pi_cbd) diisi nomor PI-nya - lihat update_pi_sodet(). Tanpa dilepas,
     * baris SO itu ikut terkunci selamanya walau PI-nya sudah batal, dan tidak
     * akan pernah muncul lagi waktu membuat PI berikutnya.
     *
     * Barisnya sendiri TIDAK dihapus - riwayatnya tetap terbaca, sama seperti
     * cancel di Debit Note.
     *
     * @param  bool $cbd TRUE untuk Proforma DP/CBD
     * @return array no_pi + jumlah baris SO yang dilepas, atau 'gagal'
     */
    function batal_proforma_invoice($id, $cbd = FALSE)
    {
        $id = (int) $id;
        $tabel = $cbd ? 'tbl_invoice_proforma_dp_cbd' : 'tbl_invoice_proforma';
        $t_so  = $cbd ? 'tbl_invoice_proforma_detail_so_dp_cbd' : 'tbl_invoice_proforma_detail_so';
        $kolom = $cbd ? 'no_pi_cbd' : 'no_pi';

        $h = $this->db->query(
            "SELECT id, no_proforma_invoice, status FROM $tabel WHERE id = ? LIMIT 1",
            array($id)
        )->row_array();
        if (!$h) {
            return array('gagal' => 'Proforma invoice not found.');
        }

        $status = strtoupper(trim((string) $h['status']));
        if (strpos($status, 'CANCEL') === 0) {
            return array('gagal' => 'This proforma invoice has already been cancelled.');
        }
        if ($status !== 'POST') {
            return array('gagal' => 'Only a proforma invoice that is still POST can be cancelled.');
        }

        $no_pi = (string) $h['no_proforma_invoice'];

        // Proforma KNITTING tidak punya penanda di so_det yang perlu
        // dilepas: id barisnya milik detail_so PostgreSQL, dan penandanya
        // dibaca dari sisi AR (lihat _pi_knitting_terpakai()). Status
        // CANCEL di bawah sudah membebaskan SO-nya dengan sendirinya.
        $knitting = $this->pi_profit_center($no_pi) === 'NAK';

        // Baris SO-nya dilepas lebih dulu. Kalau langkah ini gagal, PI-nya
        // belum berubah status - lebih baik batalnya diulang daripada ada baris
        // SO yang terkunci tanpa PI yang memegangnya.
        $id_sodet = array();
        foreach ($this->db->query(
            "SELECT id_so_det FROM $t_so WHERE no_invoice_proforma = ?",
            array($no_pi)
        )->result_array() as $r) {
            $v = (int) $r['id_so_det'];
            if ($v > 0) { $id_sodet[$v] = $v; }
        }

        $lepas = 0;
        if ($id_sodet && !$knitting) {
            $db_nag = $this->load->database('db_nag', TRUE);
            // Nomor PI-nya ikut jadi syarat: kalau baris SO itu sementara ini
            // sudah dipegang PI LAIN, jangan ikut dilepas.
            $db_nag->query(
                "UPDATE so_det SET $kolom = NULL
                  WHERE id IN (" . implode(',', $id_sodet) . ") AND $kolom = ?",
                array($no_pi)
            );
            $lepas = $db_nag->affected_rows();
        }

        $this->db->query("UPDATE $tabel SET status = 'CANCEL' WHERE id = ?", array($id));

        return array('no_pi' => $no_pi, 'so' => $lepas);
    }
    

    /**
     * Salin baris satu invoice ke tabel arsipnya.
     *
     * Dulu caranya "INSERT INTO arsip SELECT * FROM sumber". Begitu sumber
     * dapat kolom baru dan arsipnya belum, jumlah kolomnya tidak lagi sama
     * dan MySQL menolak seluruh perintahnya - itu yang bikin Cancel Invoice
     * dan langkah "Clearing the previous rows" di Edit sama-sama HTTP 500.
     *
     * Sekarang yang disalin kolom yang ADA DI KEDUANYA. Kolom yang belum
     * ada di arsipnya dilewati: arsip tertinggal satu kolom tidak sepadan
     * dengan membuat pembatalan invoice tidak bisa dipakai sama sekali.
     *
     * @return bool false kalau tabelnya tidak ada / tidak ada kolom yang sama
     */
    private function _salin_arsip($sumber, $arsip, $id_book_invoice)
    {
        if (!$this->db->table_exists($sumber) || !$this->db->table_exists($arsip)) {
            return FALSE;
        }
        $sama = array_intersect($this->db->list_fields($sumber), $this->db->list_fields($arsip));
        if (!$sama) { return FALSE; }

        $kolom = implode(', ', array_map(function ($k) { return "`" . $k . "`"; }, $sama));
        // IGNORE: langkah ini bisa diulang - sesudah Save gagal di tengah,
        // tombol Try Again menjalankannya lagi dari awal. Baris yang sudah
        // terlanjur masuk arsip dilewati; mengarsipkan dua kali tidak ada
        // gunanya, dan menggagalkan seluruh pembatalan jauh lebih mahal.
        $this->db->query("INSERT IGNORE INTO `$arsip` ($kolom)
                          SELECT $kolom FROM `$sumber` WHERE id_book_invoice = ?",
                         array($id_book_invoice));
        return TRUE;
    }

    function copy_invoice($id)
    {
        // Kepala invoicenya dikunci lewat id, bukan id_book_invoice.
        if (!$this->db->table_exists('tplog_batalinvoice')) { return FALSE; }
        $sama = array_intersect($this->db->list_fields('tbl_book_invoice'),
                                $this->db->list_fields('tplog_batalinvoice'));
        if (!$sama) { return FALSE; }
        $kolom = implode(', ', array_map(function ($k) { return "`" . $k . "`"; }, $sama));
        // Lihat _salin_arsip() soal IGNORE-nya.
        return $this->db->query("INSERT IGNORE INTO `tplog_batalinvoice` ($kolom)
                                 SELECT $kolom FROM `tbl_book_invoice` WHERE id = ?",
                                array((int) $id));
    }

    function copy_pot($id)
    {
        $this->_salin_arsip('tbl_invoice_pot', 'tplog_batalinvoice_pot', $id);
        $this->_salin_arsip('tbl_invoice_pot_knitting', 'tplog_batalinvoice_pot_knitting', $id);
        $this->_salin_arsip('tbl_invoice_other_charge', 'tplog_batalinvoice_other_charge', $id);
        return TRUE;
    }
    function copy_detail($id)
    {
        // Lihat _salin_arsip(): kolom yang belum ada di arsipnya dilewati,
        // jadi arsip yang tertinggal satu kolom tidak lagi menggagalkan
        // seluruh pembatalan invoice.
        $this->_salin_arsip('tbl_invoice_detail', 'tplog_batalinvoice_detail', $id);
        $this->_salin_arsip('tbl_invoice_detail_knitting', 'tplog_batalinvoice_detail_knitting', $id);

        $db_pgsql = $this->load->database('db_pgsql', TRUE);

        $query = $this->db->query("SELECT DISTINCT bppb_number from tbl_invoice_detail where id_book_invoice = '$id'");
        $bppb_number = $query->result();

        foreach ($bppb_number as $row) {
            $no_bppb = $row->bppb_number;

            // Nomornya menentukan tabelnya: OFC/OUT di official_out_h, GG/OUT
            // di gp_out_greige_h. Lihat tabel_sj_knitting().
            $sumber = $this->tabel_sj_knitting($no_bppb);
            $db_pgsql->query(
                "UPDATE " . $sumber['tabel'] . " SET status_inv = null WHERE " . $sumber['kolom_no'] . " = ?",
                [$no_bppb]
            );
        }

        // Tidak ada yang memakai nilai baliknya - yang penting salinannya sudah
        // dibuat. Dulu barisnya "return $hasil" padahal $hasil tidak pernah
        // diisi: peringatan PHP-nya ikut tercetak ke layar, menempel di depan
        // balasan JSON Cancel Invoice, dan membuat pembatalan yang berhasil
        // terlihat gagal.
        return TRUE;
    }

    function cancel_invoice($id)
    {

        $hasil = $this->db->query("UPDATE tbl_book_invoice SET status = 'DRAFT', pph = null, tgl_inv = null, id_top = null, id_bank = null, type_so = null, no_duedate = null WHERE id = '$id' ");

        return $hasil;
    }

    /**
     * Nomor SJ milik satu invoice - dipakai modal detail untuk menautkan PDF
     * Surat Jalan yang dicetak program pengiriman (ERP garment & knitting).
     *
     * BUKAN lampiran invoice: berkasnya tidak disimpan di sini dan tidak ikut
     * digabung ke cetakan, jadi yang diambil cuma nomornya.
     *
     * Satu baris per SJ: tbl_invoice_detail isinya per warna/size, jadi satu
     * FG/OUT bisa muncul belasan kali. id_bppb dibawa karena SJ knitting
     * dibuka lewat id pengeluarannya (official_out_h), bukan nomornya.
     */
    function inv_sj_dokumen($id)
    {
        return $this->db->query("
            SELECT MIN(id_bppb)    AS id_bppb,
                   bppb_number,
                   shipp_number,
                   MIN(so_number)  AS so_number
              FROM tbl_invoice_detail
             WHERE id_book_invoice = ?
          GROUP BY bppb_number, shipp_number
          ORDER BY shipp_number, bppb_number
        ", array((int) $id))->result_array();
    }

    /**
     * Benarkah id pengeluaran ini SJ knitting milik salah satu invoice?
     *
     * Dipakai Arnag::lihat_sj_knitting() sebagai penjaga: yang boleh diambilkan
     * cetakannya cuma SJ yang memang dipakai invoice di sini, supaya endpoint-
     * nya tidak jadi pintu untuk membuka seluruh pengeluaran knitting.
     */
    function sj_knitting_dipakai($id)
    {
        $baris = $this->db->query("
            SELECT 1
              FROM tbl_invoice_detail
             WHERE id_bppb = ? AND shipp_number LIKE 'OFC/OUT%'
             LIMIT 1
        ", array((int) $id))->row_array();

        return !empty($baris);
    }

    /**
     * id cetakan SJ material (GK/OUT) di nds_wip, per nomor internal SJ-nya.
     *
     * Cetakannya dipanggil dengan id baris whs_bppb_h - tabel yang sama yang
     * dipakai nds_wip - sedangkan yang disimpan invoice nomor internalnya
     * (GK/OUT/0926/44108). whs_bppb_h.no_bppb isinya nomor internal itu.
     *
     * Dikembalikan sebagai peta nomor => id, sekali jalan untuk satu invoice.
     */
    function id_material_sj($no_intern)
    {
        $no_intern = array_values(array_filter(array_map(function ($x) {
            return trim((string) $x);
        }, (array) $no_intern), function ($x) { return $x !== ''; }));

        if (!$no_intern) {
            return array();
        }

        $db_nag = $this->load->database('db_nag', TRUE);
        $baris  = $db_nag->select('id, no_bppb')
            ->where_in('no_bppb', $no_intern)
            ->get('whs_bppb_h')->result_array();

        $peta = array();
        foreach ($baris as $r) {
            $peta[trim((string) $r['no_bppb'])] = (int) $r['id'];
        }

        return $peta;
    }

    /**
     * Benarkah id cetakan material ini SJ milik salah satu invoice?
     *
     * Penjaga untuk Arnag::lihat_sj_material(), sama seperti versi knitting:
     * yang boleh diambilkan cetakannya cuma SJ yang dipakai invoice di sini.
     */
    function sj_material_dipakai($id)
    {
        $db_nag = $this->load->database('db_nag', TRUE);
        $bppb   = $db_nag->select('no_bppb')->where('id', (int) $id)
            ->get('whs_bppb_h')->row_array();

        if (!$bppb || trim((string) $bppb['no_bppb']) === '') {
            return FALSE;
        }

        $ada = $this->db->query("
            SELECT 1 FROM tbl_invoice_detail WHERE shipp_number = ? LIMIT 1
        ", array(trim((string) $bppb['no_bppb'])))->row_array();

        return !empty($ada);
    }

    /**
     * Kepala invoice untuk modal detail di List Invoice.
     *
     * Semua tabel pendukung di-LEFT JOIN: invoice yang TOP/bank-nya belum
     * terisi (mis. masih DRAFT) tetap bisa dibuka detailnya. Tanggal invoice
     * mengikuti tanggal SJ - sama dengan yang tercetak di PDF-nya.
     */
    function inv_detail_header($id)
    {
        $baris = $this->db->query("
            SELECT a.id, a.no_invoice, a.status, a.profit_center, a.shipp,
                   a.doc_type, a.doc_number, a.type_so, a.no_coa, a.nama_coa,
                   DATE_FORMAT(a.tgl_inv, '%Y-%m-%d')    AS tgl_input,
                   DATE_FORMAT(a.no_duedate, '%Y-%m-%d') AS due_date,
                   UPPER(b.Supplier) AS customer, IFNULL(b.alamat, '-') AS alamat,
                   c.type,
                   d.type AS type_top, d.top,
                   e.nama_bank, e.no_rek, e.curr AS curr_bank,
                   a.first_approve_by, DATE_FORMAT(a.first_approve_date, '%Y-%m-%d')  AS first_approve_date,
                   a.second_approve_by, DATE_FORMAT(a.second_approve_date, '%Y-%m-%d') AS second_approve_date,
                   -- Alur pembuatan invoice: booking (dari Invoice EXIM) sampai approval
                   -- kedua. Yang berakhiran _at ikut jamnya; kolom lama di atas sengaja
                   -- dibiarkan apa adanya karena masih dipakai tampilan yang sekarang.
                   pc.nama_pc AS nama_profit_center,
                   a.booking_by, DATE_FORMAT(a.booking_date, '%Y-%m-%d %H:%i')          AS booking_at,
                   a.invoice_by, DATE_FORMAT(a.invoice_date, '%Y-%m-%d %H:%i')          AS invoice_at,
                   DATE_FORMAT(a.first_approve_date, '%Y-%m-%d %H:%i')                  AS first_approve_at,
                   DATE_FORMAT(a.second_approve_date, '%Y-%m-%d %H:%i')                 AS second_approve_at,
                   (SELECT DATE_FORMAT(MIN(f.sj_date), '%Y-%m-%d')
                      FROM tbl_invoice_detail f WHERE f.id_book_invoice = a.id) AS sj_date,
                   (SELECT MAX(g.curr)
                      FROM tbl_invoice_detail g WHERE g.id_book_invoice = a.id) AS curr
              FROM tbl_book_invoice AS a
        INNER JOIN mastersupplier  AS b ON b.Id_Supplier = a.id_customer
         LEFT JOIN tbl_type        AS c ON c.id_type = a.id_type
         LEFT JOIN tbl_master_top  AS d ON d.id = a.id_top
         LEFT JOIN masterbank      AS e ON e.id = a.id_bank
         LEFT JOIN master_pc       AS pc ON pc.kode_pc = a.profit_center
             WHERE a.id = ? LIMIT 1
        ", array((int) $id))->row_array();

        if (!$baris) {
            return null;
        }
        $baris['due_date'] = $this->due_date_invoice($baris['due_date'], $baris['sj_date'], $baris['top']);

        return $baris;
    }

    /**
     * Isi layar Edit Invoice - bentuknya disamakan dengan layar Create, supaya
     * alurnya bisa persis sama: kepala invoice, baris SJ, rekap angka, dan
     * lampirannya.
     *
     * Baris SJ-nya dikembalikan dalam bentuk yang SAMA dengan hasil cari_sj()
     * (no_so, sj, bppbdate, ...) - termasuk id_so & grade yang dibaca ulang
     * dari sumbernya - jadi baris lama berperilaku persis seperti baris yang
     * baru dipilih: bisa dilepas lewat centang SO, diubah diskonnya, dsb.
     *
     * @return array|null null kalau invoice-nya tidak ada.
     */
    function edit_invoice_data($id)
    {
        $id = (int) $id;
        $h = $this->db->query("
            SELECT a.id, a.no_invoice, a.status, a.profit_center, a.shipp,
                   a.doc_type, a.doc_number, a.id_customer, a.id_type,
                   a.id_top, a.id_bank, a.type_so, a.pph, a.id_pph,
                   a.no_coa, a.nama_coa,
                   DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS tgl_inv,
                   UPPER(b.Supplier) AS customer, IFNULL(b.alamat, '-') AS alamat,
                   c.type, d.type AS type_top, d.top,
                   e.nama_bank, e.no_rek, e.curr AS curr_bank
              FROM tbl_book_invoice AS a
        INNER JOIN mastersupplier  AS b ON b.Id_Supplier = a.id_customer
         LEFT JOIN tbl_type        AS c ON c.id_type = a.id_type
         LEFT JOIN tbl_master_top  AS d ON d.id = a.id_top
         LEFT JOIN masterbank      AS e ON e.id = a.id_bank
             WHERE a.id = ? LIMIT 1
        ", array($id))->row_array();
        if (!$h) {
            return null;
        }

        $baris = $this->db->query("
            SELECT id_bppb, so_number AS no_so, bppb_number AS sj,
                   DATE_FORMAT(sj_date, '%Y-%m-%d') AS bppbdate,
                   shipp_number AS shipping_number, ws, styleno, product_group,
                   product_item, color, size, curr, uom, qty, unit_price, disc, total_price
              FROM tbl_invoice_detail WHERE id_book_invoice = ? ORDER BY id
        ", array($id))->result_array();

        // PO & kode konsumen knitting disimpan di tabel detail knitting.
        $knit = array();
        if ($this->db->table_exists('tbl_invoice_detail_knitting')) {
            foreach ($this->db->query("
                SELECT id_bppb, po_konsumen, id_konsumen
                  FROM tbl_invoice_detail_knitting WHERE id_book_invoice = ?
            ", array($id))->result_array() as $k) {
                $knit[(string) $k['id_bppb']] = $k;
            }
        }

        $baris = $this->lengkapi_baris_edit($baris, $knit, strtoupper(trim((string) $h['profit_center'])));

        $pot = $this->db->query("
            SELECT total, discount, dp, retur, twot, vat, grand_total
              FROM tbl_invoice_pot WHERE id_book_invoice = ? LIMIT 1
        ", array($id))->row_array();
        $pot = $pot ? $pot : array();

        // Persen VAT tidak ikut tersimpan - dihitung balik dari nilainya, lalu
        // dibulatkan ke tarif yang memang dipakai layar (0 / 11 / 12).
        $twot = isset($pot['twot']) ? (float) $pot['twot'] : 0;
        $vat = isset($pot['vat']) ? (float) $pot['vat'] : 0;
        $persen = $twot > 0 ? ($vat / $twot * 100) : 0;
        $vat_persen = 0;
        foreach (array(11, 12) as $tarif) {
            if (abs($persen - $tarif) < 0.6) {
                $vat_persen = $tarif;
            }
        }

        // Booking yang datang dari menu Invoice EXIM membawa baris SJ-nya
        // sendiri. Di layar Edit pun barisnya tidak boleh dipilih ulang -
        // sama seperti waktu dibuat.
        $asal = $this->asal_booking_exim($id);
        $dari_exim = $asal['dari_exim'];

        return array(
            'header'     => $h,
            'baris'      => $baris,
            'pot'        => $pot,
            'vat_persen' => $vat_persen,
            'dari_exim'  => $dari_exim,
            'lampiran'   => $this->get_inv_docs($id),
        );
    }

    /**
     * Tempelkan id_so & grade ke baris invoice yang dibaca dari database.
     *
     * Dua kolom itu tidak ikut tersimpan di tbl_invoice_detail, padahal layar
     * memakainya: id_so untuk melepas baris lewat centang SO, grade untuk
     * mencari COA. Nilainya dibaca ulang dari sumber SJ-nya.
     */
    private function lengkapi_baris_edit($baris, $knit, $profit_center)
    {
        $id_bppb = array();
        foreach ((array) $baris as $r) {
            $b = trim((string) $r['id_bppb']);
            if ($b !== '') {
                $id_bppb[$b] = true;
            }
        }

        $peta = array();
        if ($id_bppb) {
            $in = implode(',', array_map('intval', array_keys($id_bppb)));
            if ($profit_center === 'NAK') {
                // Dua sumber SJ knitting dengan urutan id sendiri-sendiri,
                // jadi barisnya dicari ke tabel yang sesuai NOMOR SJ-nya dan
                // petanya berkunci tipe + id. Lihat tabel_sj_knitting().
                $db_pgsql = $this->load->database('db_pgsql', TRUE);
                $per_tabel = array();
                foreach ((array) $baris as $r) {
                    $b = trim((string) $r['id_bppb']);
                    if ($b === '') { continue; }
                    $no = isset($r['sj']) ? trim((string) $r['sj']) : '';
                    $sumber = $this->tabel_sj_knitting($no !== '' ? $no : 'OFC');
                    $tipe = $sumber['tabel'] === 'gp_out_greige_h' ? 'GG' : 'OFC';
                    $per_tabel[$sumber['tabel']]['tipe'] = $tipe;
                    $per_tabel[$sumber['tabel']]['id'][(int) $b] = (int) $b;
                }

                foreach ($per_tabel as $tabel => $p) {
                    $in_t = implode(',', $p['id']);
                    if ($in_t === '') { continue; }
                    // Nomor SO greige berupa KODE, jadi disambung dulu supaya
                    // yang keluar id SO - sama bentuknya dengan baris OFC.
                    $sql = $tabel === 'gp_out_greige_h'
                        ? "SELECT a.id, i.id AS no_so FROM gp_out_greige_h a
                            INNER JOIN sales_orders i ON i.kode_so = a.no_so
                            WHERE a.id IN ($in_t)"
                        : "SELECT a.id, a.no_so FROM official_out_h a WHERE a.id IN ($in_t)";
                    foreach ($db_pgsql->query($sql)->result_array() as $r) {
                        $peta[$p['tipe'] . '|' . (string) $r['id']] =
                            array('id_so' => $r['no_so'], 'grade' => 'GRADE A');
                    }
                }
            } else {
                $db_nag = $this->load->database('db_nag', TRUE);
                foreach ($db_nag->query("
                    SELECT c.id, b.id_so, c.grade
                      FROM bppb c LEFT JOIN so_det b ON b.id = c.id_so_det
                     WHERE c.id IN ($in)
                ")->result_array() as $r) {
                    $peta[(string) $r['id']] = array(
                        'id_so' => $r['id_so'],
                        'grade' => strtoupper(trim((string) $r['grade'])) === 'GRADE A' ? 'A' : 'B',
                    );
                }
            }
        }

        foreach ($baris as &$r) {
            $kunci = (string) $r['id_bppb'];
            // Peta knitting berkunci tipe + id, karena id-nya saja tidak
            // membedakan OFC/OUT dari GG/OUT.
            $cari = $kunci;
            if ($profit_center === 'NAK') {
                $no = isset($r['sj']) ? trim((string) $r['sj']) : '';
                $cari = ($this->tabel_sj_knitting($no !== '' ? $no : 'OFC')['tabel'] === 'gp_out_greige_h'
                    ? 'GG' : 'OFC') . '|' . $kunci;
            }
            $r['id_so'] = isset($peta[$cari]) ? $peta[$cari]['id_so'] : '';
            $r['grade'] = isset($peta[$cari]) ? $peta[$cari]['grade']
                : ($profit_center === 'NAK' ? 'GRADE A' : 'A');
            $r['po_konsumen'] = isset($knit[$kunci]) ? $knit[$kunci]['po_konsumen'] : '';
            $r['kode_konsumen'] = isset($knit[$kunci]) ? $knit[$kunci]['id_konsumen'] : '';
        }
        unset($r);

        return $baris;
    }

    /**
     * Kosongkan isi invoice yang sedang diubah, sebelum ditulis ulang.
     *
     * Urutannya: baris & rekapnya diarsipkan ke tabel _edit (sama seperti
     * layar edit lama), perubahannya dicatat per FG/OUT, SJ-nya dibebaskan
     * lewat lepas_sj_invoice() - yang tahu bedanya garment & knitting - lalu
     * barisnya dihapus, TERMASUK tabel knitting yang di layar edit lama
     * terlewat sehingga isinya bisa tertinggal basi.
     *
     * @return array jumlah baris & hasil pembebasan SJ-nya
     */
    function edit_bersihkan_invoice($id, $user = null)
    {
        $id = (int) $id;
        $inv = $this->db->query("SELECT no_invoice, profit_center FROM tbl_book_invoice
                                  WHERE id = ? LIMIT 1", array($id))->row_array();
        $detail = $this->db->get_where('tbl_invoice_detail', array('id_book_invoice' => $id))->result_array();
        $pot = $this->db->get_where('tbl_invoice_pot', array('id_book_invoice' => $id))->result_array();

        // ---- arsip ----
        // Barisnya disaring ke kolom yang memang ada di tabel arsipnya.
        // Tanpa itu, satu kolom baru di tabel aslinya bikin SELURUH Edit
        // Invoice gagal di langkah pembersihan - lihat _saring_kolom().
        $this->_arsipkan('tbl_invoice_detail_edit', $detail);
        $this->_arsipkan('tbl_invoice_pot_edit', $pot);

        // ---- catat perubahannya per FG/OUT (garment saja, seperti sebelumnya) ----
        if ($inv && $detail && strtoupper(trim((string) $inv['profit_center'])) === 'NAG') {
            $this->edit_log_lepas_bppb($inv, $detail, $user);
        }

        // ---- bebaskan SJ-nya, lalu hapus barisnya ----
        $sj = $this->lepas_sj_invoice($id);

        $this->db->where('id_book_invoice', $id)->delete('tbl_invoice_detail');
        $this->db->where('id_book_invoice', $id)->delete('tbl_invoice_pot');
        foreach (array('tbl_invoice_detail_knitting', 'tbl_invoice_pot_knitting') as $tabel) {
            if ($this->db->table_exists($tabel)) {
                $this->db->where('id_book_invoice', $id)->delete($tabel);
            }
        }

        return array('sj' => $sj, 'baris' => count($detail));
    }

    /**
     * Simpan baris ke tabel arsip, hanya kolom yang ada di sana.
     *
     * Pasangan dari _salin_arsip() untuk baris yang sudah terlanjur dibaca
     * ke PHP. Kolom yang belum ada di tabel arsipnya dilewati: arsip yang
     * tertinggal satu kolom tidak sepadan dengan membuat Edit Invoice
     * berhenti di tengah jalan.
     */
    private function _arsipkan($arsip, $baris)
    {
        if (!$baris || !$this->db->table_exists($arsip)) { return FALSE; }
        $punya = $this->db->list_fields($arsip);

        $bersih = array();
        foreach ((array) $baris as $r) {
            $satu = array();
            foreach ((array) $r as $k => $v) {
                if (in_array($k, $punya, TRUE)) { $satu[$k] = $v; }
            }
            if ($satu) { $bersih[] = $satu; }
        }
        if (!$bersih) { return FALSE; }

        // Baris yang sudah pernah diarsipkan dilewati. Langkah ini bisa
        // diulang - sesudah Save gagal di tengah, tombol Try Again
        // menjalankannya lagi - dan id yang sama tidak boleh menggagalkan
        // seluruh pembersihan invoicenya.
        if (in_array('id', $punya, TRUE)) {
            $id_baris = array();
            foreach ($bersih as $r) {
                if (isset($r['id']) && $r['id'] !== '') { $id_baris[] = $r['id']; }
            }
            if ($id_baris) {
                $tanya = implode(',', array_fill(0, count($id_baris), '?'));
                $ada = array();
                foreach ($this->db->query("SELECT id FROM `$arsip` WHERE id IN ($tanya)",
                                          $id_baris)->result_array() as $x) {
                    $ada[(string) $x['id']] = TRUE;
                }
                if ($ada) {
                    $sisa = array();
                    foreach ($bersih as $r) {
                        if (!isset($ada[(string) $r['id']])) { $sisa[] = $r; }
                    }
                    $bersih = $sisa;
                }
            }
        }
        if (!$bersih) { return TRUE; }

        $this->db->insert_batch($arsip, $bersih);
        return TRUE;
    }

    /** Log perubahan data (dashboard) waktu baris invoice dilepas dari bppb. */
    private function edit_log_lepas_bppb($inv, $detail, $user)
    {
        $id_bppb = array();
        $baris = array();
        foreach ($detail as $d) {
            $b = trim((string) $d['id_bppb']);
            if ($b === '' || isset($baris[$b])) {
                continue;
            }
            $id_bppb[] = (int) $b;
            $baris[$b] = $d;
        }
        if (!$id_bppb) {
            return;
        }

        $in = implode(',', $id_bppb);
        $db_nag = $this->load->database('db_nag', TRUE);
        $lama = array();
        foreach ($db_nag->query("SELECT id, qty_invoice, price_invoice, total_invoice
                                   FROM bppb WHERE id IN ($in)")->result_array() as $b) {
            $lama[(string) $b['id']] = $b;
        }
        $balik = array();
        foreach ($db_nag->query("
            SELECT c.id AS id_bppb, c.qty, ROUND(b.price, 4) AS price
              FROM bppb c INNER JOIN so_det b ON b.id = c.id_so_det
             WHERE c.id IN ($in)
        ")->result_array() as $f) {
            $balik[(string) $f['id_bppb']] = $f;
        }

        foreach ($baris as $kunci => $d) {
            $l = isset($lama[$kunci]) ? $lama[$kunci] : null;
            $f = isset($balik[$kunci]) ? $balik[$kunci] : null;
            $qty = $f ? $f['qty'] : null;
            $harga = $f ? $f['price'] : null;
            $this->log_data_change($inv['no_invoice'], 'bppb', 'Edit Invoice', $inv['profit_center'],
                $user, 'price_invoice', array(
                    'qty_old'   => $l ? $l['qty_invoice'] : null,
                    'qty_new'   => $qty,
                    'price_old' => $l ? $l['price_invoice'] : null,
                    'price_new' => $harga,
                    'total_old' => $l ? $l['total_invoice'] : null,
                    'total_new' => ($qty !== null && $harga !== null) ? ($qty * $harga) : null,
                ), $d['shipp_number'], $d['so_number'], $d['product_item']);
        }
    }

    /**
     * Kepala invoice waktu DIUBAH - bedanya dengan update_status_invoice():
     * status & tanggal invoice tidak disentuh. Invoice yang sedang diubah
     * memang sudah POST, dan tanggalnya mengikuti tanggal SJ-nya.
     */
    function update_invoice_header_edit($id, $pph, $id_pph, $id_top, $id_bank, $type_so,
        $no_coa, $nama_coa, $diubah_oleh, $waktu)
    {
        return $this->db->query("UPDATE tbl_book_invoice
               SET pph = ?, id_pph = ?, id_top = ?, id_bank = ?, type_so = ?,
                   no_coa = ?, nama_coa = ?, invoice_by = ?, invoice_date = ?
             WHERE id = ?",
            array($pph, ($id_pph === '' ? null : $id_pph), $id_top, $id_bank, $type_so,
                $no_coa, $nama_coa, $diubah_oleh, $waktu, (int) $id));
    }

    /**
     * Data cetak Invoice EXPORT (versi CM) - bentuk dokumennya mengikuti
     * cetakan Invoice Export di menu Invoice EXIM.
     *
     * Invoice export tidak dicetak dari baris SJ-nya seperti invoice local:
     * dokumennya berisi pihak-pihak (shipper/seller/purchaser/receiver), blok
     * Shipment Details, dan Invoice Summary per WARNA - semuanya sudah diisi
     * waktu booking di menu Invoice EXIM dan tersimpan di database AR ini.
     *
     * Versi yang dipakai AR adalah CM (harga yang ditagih); versi FOB cuma
     * untuk perizinan barang keluar, jadi tidak ikut disediakan di sini.
     *
     * @return array|null null kalau booking-nya memang bukan export (atau
     *                    tabelnya belum dibuat) - pemanggil kembali ke
     *                    cetakan invoice biasa.
     */
    function data_cetak_export($id_inv)
    {
        $id_inv = (int) $id_inv;
        foreach (array('tbl_book_invoice_exim_export_h', 'tbl_book_invoice_exim_export_ship',
            'tbl_book_invoice_exim_export_det') as $tabel) {
            if (!$this->db->table_exists($tabel)) {
                return null;
            }
        }

        // Penanda "Invoice Summary sudah dirapikan dari AR" baru ada setelah
        // migrations/20261013 - selama belum dijalankan dianggap 0.
        $kol_summary_ar = $this->kolom_ada('tbl_book_invoice_exim_export_h', 'summary_ar')
            ? 'h.summary_ar' : '0 AS summary_ar';

        $header = $this->db->query("
            SELECT b.id, b.no_invoice, b.status, b.doc_type, b.doc_number, b.profit_center,
                   b.curr, b.shipp, DATE_FORMAT(b.tgl_inv, '%Y-%m-%d') AS tgl_inv, t.type,
                   $kol_summary_ar,
                   h.no_invoice_2, DATE_FORMAT(h.tgl_invoice, '%Y-%m-%d') AS tgl_invoice,
                   h.shipper_nama, h.shipper_alamat, h.seller_nama, h.seller_alamat,
                   h.purchaser_nama, h.purchaser_alamat, h.receiver_nama, h.receiver_alamat,
                   h.invoice_notes, h.manufacturer_nama, h.manufacturer_alamat, h.reference
              FROM tbl_book_invoice AS b
        INNER JOIN tbl_book_invoice_exim_export_h AS h ON h.id_book_invoice = b.id
         LEFT JOIN tbl_type AS t ON t.id_type = b.id_type
             WHERE b.id = ? LIMIT 1
        ", array($id_inv))->row_array();
        if (!$header) {
            return null;
        }

        $kirim = $this->db->query("
            SELECT dest_purchase, style_no, brand, chanel_description, currency, payment_term,
                   final_destination, country_origin, ship_mode, term_of_sale, transfer_point,
                   port_of_loading, total_gross_weight, total_net_weight, total_net_net_weight,
                   total_carton, product_description
              FROM tbl_book_invoice_exim_export_ship
             WHERE id_book_invoice = ? ORDER BY urutan, id
        ", array($id_inv))->result_array();

        // Nilai kotor CM per baris summary diambil dari baris SJ-nya - sama
        // dengan cara menu EXIM mencetaknya, jadi tidak ada selisih pembulatan
        // dari unit cost rata-rata.
        //
        // KECUALI kalau baris summary-nya sudah dirapikan dari AR. Kaitannya ke
        // baris SJ memakai NOMOR URUT baris summary, dan begitu AR menggabung
        // atau memecah baris, nomor urutnya tidak lagi menunjuk warna yang
        // sama - nilainya jadi tertukar antar baris. Sesudah dirapikan, nilai
        // tiap baris dihitung dari qty x unit cost baris itu sendiri.
        $summary_ar = $this->kolom_ada('tbl_book_invoice_exim_export_h', 'summary_ar')
            && (int) (string) $header['summary_ar'] === 1;

        // Knitting ditagih dengan angka tagih (kolom *_tagih), bukan angka kirim.
        $ada_tagih_sj = $this->kolom_ada('tbl_book_invoice_exim_det', 'total_price_tagih');
        $kotor = array();
        $kotor_tagih = array();
        if (!$summary_ar && $this->db->table_exists('tbl_book_invoice_exim_det')) {
            foreach ($this->db->query("
                SELECT urutan_summary, SUM(total_price) AS kotor"
                . ($ada_tagih_sj ? ", SUM(total_price_tagih) AS kotor_tagih" : ", 0 AS kotor_tagih") . "
                  FROM tbl_book_invoice_exim_det
                 WHERE id_book_invoice = ? GROUP BY urutan_summary
            ", array($id_inv))->result_array() as $r) {
                $kotor[(string) (int) $r['urutan_summary']] = (float) $r['kotor'];
                $kotor_tagih[(string) (int) $r['urutan_summary']] = (float) $r['kotor_tagih'];
            }
        }

        // Kolom satuan Total Pieces baru ada setelah migrasi 20260921.
        $kolom = $this->db->list_fields('tbl_book_invoice_exim_export_det');
        $kol_satuan = in_array('total_pieces_unit', $kolom) ? 'total_pieces_unit' : "'' AS total_pieces_unit";
        $kol_tagih = in_array('qty_invoiced_tagih', $kolom)
            ? ', qty_invoiced_tagih, unit_tagih, total_cm_tagih'
            : ', 0 AS qty_invoiced_tagih, NULL AS unit_tagih, 0 AS total_cm_tagih';
        $pakai_tagih = FALSE;

        $summary = array();
        // Sub Total QTY diambil dari baris SJ-nya, BUKAN dari jumlah baris
        // Invoice Summary.
        //
        // Sejak baris summary boleh dirapikan tim AR, isinya bisa memuat baris
        // yang memang TIDAK ikut menambah jumlah kiriman - misalnya baris EMB,
        // yang qty-nya mengikuti baris warna di atasnya. Kalau semua baris
        // dijumlah, Sub Total-nya jadi dobel (3.200 padahal yang dikirim 1.600).
        // Yang dikirim tetap sebanyak yang tercatat di SJ.
        //
        // NILAINYA tidak ikut: Extended Line Total & Sub Total uang tetap
        // dijumlah dari baris summary, karena baris EMB memang menambah nilai.
        $qty_sj = NULL;
        $qty_sj_tagih = NULL;
        if ($this->db->table_exists('tbl_book_invoice_exim_det')) {
            $r = $this->db->query("
                SELECT COUNT(*) AS jml, SUM(qty) AS qty"
                . ($ada_tagih_sj ? ", SUM(qty_tagih) AS qty_tagih" : ", 0 AS qty_tagih") . "
                  FROM tbl_book_invoice_exim_det WHERE id_book_invoice = ?
            ", array($id_inv))->row_array();
            // Invoice yang dibuat dari WS saja belum punya baris SJ - untuk itu
            // jumlah baris summary-nya yang dipakai, seperti sebelumnya.
            if ($r && (int) $r['jml'] > 0) {
                $qty_sj = (float) $r['qty'];
                $qty_sj_tagih = (float) $r['qty_tagih'];
            }
        }

        $sub_qty = 0;
        $sub_total = 0;
        $ada_set = FALSE;
        foreach ($this->db->query("
            SELECT urutan, color_code, color_name, total_pieces, $kol_satuan,
                   qty_invoiced, unit_cost_cm, disc, total_cm $kol_tagih
              FROM tbl_book_invoice_exim_export_det
             WHERE id_book_invoice = ? ORDER BY urutan, id
        ", array($id_inv))->result_array() as $r) {
            $urutan = (string) (int) $r['urutan'];
            if ((float) $r['qty_invoiced_tagih'] > 0) {
                $pakai_tagih = TRUE;
                $r['qty_invoiced'] = $r['qty_invoiced_tagih'];
                $r['total_pieces'] = $r['qty_invoiced_tagih'];
                $r['total_pieces_unit'] = (string) $r['unit_tagih'];
                $r['total_cm'] = $r['total_cm_tagih'];
                $r['unit_cost_cm'] = round((float) $r['total_cm_tagih'] / (float) $r['qty_invoiced_tagih'], 4);
                if (isset($kotor_tagih[$urutan])) {
                    $kotor[$urutan] = $kotor_tagih[$urutan];
                }
            }
            $qty = (float) $r['qty_invoiced'];
            // Nilai baris: jumlah baris SJ-nya kalau kaitannya ketemu.
            //
            // Kalau tidak - invoice lama yang baris SJ-nya belum membawa
            // nomor urut summary, atau baris yang dirapikan tangan -
            // dipakai total_cm yang TERSIMPAN, bukan dihitung ulang dari
            // qty x unit cost. Unit cost yang tersimpan sudah dibulatkan 4
            // angka, jadi menghitung ulang meleset: 4.562 x 1,7201 =
            // 7.847,0962 padahal nilainya 7.847,165. Selisih itu yang bikin
            // Sub Total tidak sama dengan Net Invoice Total.
            //
            // total_cm tersimpan SESUDAH diskon, sedangkan Extended Line
            // Total dicetak sebelum diskon (diskonnya baris rekap sendiri),
            // jadi diskonnya dikembalikan dulu.
            $sisa = 1 - ((float) $r['disc'] / 100);
            $tersimpan = (float) $r['total_cm'];
            if (isset($kotor[$urutan])) {
                $ext = $kotor[$urutan];
            } elseif ($tersimpan != 0 && $sisa > 0) {
                $ext = $tersimpan / $sisa;
            } else {
                $ext = $qty * (float) $r['unit_cost_cm'];
            }

            // Total Pieces cuma dicetak untuk baris SET - untuk satuan asli
            // angkanya sama persis dengan Quantity Invoiced. Baris lama yang
            // belum punya satuan ditebak dari selisih angkanya.
            $satuan = strtoupper(trim((string) $r['total_pieces_unit']));
            if ($satuan === '') {
                $satuan = ((float) $r['total_pieces'] > 0
                    && abs((float) $r['total_pieces'] - $qty) > 0.0001) ? 'SET' : 'PCS';
            }
            if ($satuan === 'SET') {
                $ada_set = TRUE;
            }

            $sub_qty += $qty;
            $sub_total += $ext;
            $summary[] = array(
                'color_code'   => (string) $r['color_code'],
                'color_name'   => (string) $r['color_name'],
                'satuan'       => $satuan,
                'total_pieces' => $satuan === 'SET' ? (float) $r['total_pieces'] : null,
                'qty'          => $qty,
                'unit_cost'    => (float) $r['unit_cost_cm'],
                'extended'     => $ext,
            );
        }

        // Tarif VAT & DP/CBD tidak ikut tersimpan di tbl_invoice_pot (kolomnya
        // memang tidak ada), jadi diambil dari rekap booking-nya - dipakai
        // menulis "VAT (11%)" dan baris "DP/CBD from Invoice".
        $pot_booking = array();
        if ($this->db->table_exists('tbl_book_invoice_exim_pot')) {
            $p = $this->db->query("SELECT total, discount, dp, dp_cbd, retur, twot, vat_persen, vat, grand_total
                                     FROM tbl_book_invoice_exim_pot
                                    WHERE id_book_invoice = ? LIMIT 1", array($id_inv))->row_array();
            $pot_booking = $p ? $p : array();
        }
        if ($pakai_tagih) {
            $qty_sj = $qty_sj_tagih;
            if ($this->db->table_exists('tbl_book_invoice_exim_pot_tagih')) {
                $p = $this->db->query("SELECT total, discount, dp, dp_cbd, retur, twot, vat_persen, vat, grand_total
                                         FROM tbl_book_invoice_exim_pot_tagih
                                        WHERE id_book_invoice = ? LIMIT 1", array($id_inv))->row_array();
                if ($p) { $pot_booking = $p; }
            }
        }

        return array(
            'header'      => $header,
            'kirim'       => $kirim,
            'summary'     => $summary,
            'po'          => $this->rekap_po_export($id_inv, $header['profit_center']),
            'ada_set'     => $ada_set,
            'sub_qty'     => $qty_sj === NULL ? $sub_qty : $qty_sj,
            // Penanda untuk pratinjau: kalau qty-nya memang dari SJ, baris yang
            // sedang diketik di layar tidak boleh menimpanya.
            'sub_qty_dari_sj' => $qty_sj !== NULL,
            'sub_total'   => $sub_total,
            'vat_persen'  => isset($pot_booking['vat_persen']) ? (float) $pot_booking['vat_persen'] : 0,
            'pot_booking' => $pot_booking,
        );
    }

    /**
     * Rekap nilai invoice EXPORT per PO BUYER - tabel kedua di cetakannya.
     *
     * Nomor PO tidak punya kolomnya sendiri. Yang dipakai di pabrik adalah
     * kolom REMARK di SJ-nya (bppb.remark), ditulis bebas oleh yang membuat
     * SJ - sering berikut tujuannya ("4500337717 USA"). Jadi dicetak apa
     * adanya, cuma dirapikan spasi depan-belakangnya, dan baris SJ yang
     * remark-nya kosong dikumpulkan jadi satu baris "-" supaya nilainya
     * tetap ikut terjumlah.
     *
     * Sambungannya lewat ID baris SJ (id_bppb), BUKAN nomornya: satu nomor
     * SJ memuat banyak baris bppb, jadi menyambung lewat nomor akan
     * menggandakan qty-nya berlipat-lipat.
     *
     * KNITTING tidak ikut. id_bppb invoice knitting menunjuk tabel SJ
     * knitting di PostgreSQL yang nomor id-nya jalan sendiri - kalau
     * disambungkan ke bppb, yang ketemu justru SJ garment milik invoice
     * lain yang kebetulan ber-id sama. Cetakan export ini memang tidak
     * dipakai knitting (lihat Arnag::_cetak_export()).
     *
     * Qty & nilainya dari baris SJ - sumber yang sama dengan Sub Total
     * cetakannya, jadi jumlah seluruh baris PO pasti sama dengan Sub Total.
     *
     * @return array baris {po, qty, price, total}, PO tanpa nama di urutan
     *               terakhir. Kosong kalau invoicenya memang tidak punya
     *               baris SJ (mis. invoice yang dibuat dari WS saja).
     */
    private function rekap_po_export($id_inv, $pc)
    {
        if (strtoupper(trim((string) $pc)) === 'NAK'
            || !$this->db->table_exists('tbl_book_invoice_exim_det')
            || !$this->db->table_exists('bppb')) {
            return array();
        }

        // Dikelompokkan sampai ke HARGA-nya, bukan cuma PO: satu PO bisa
        // memuat beberapa harga, dan harga mana yang dicetak baru bisa
        // diputuskan sesudah tahu ada berapa.
        $baris = $this->db->query("
            SELECT TRIM(COALESCE(b.remark, '')) AS po, d.unit_price AS price,
                   SUM(d.qty) AS qty, SUM(d.total_price) AS total
              FROM tbl_book_invoice_exim_det AS d
         LEFT JOIN bppb AS b ON b.id = d.id_bppb
             WHERE d.id_book_invoice = ?
          GROUP BY TRIM(COALESCE(b.remark, '')), d.unit_price
        ", array((int) $id_inv))->result_array();

        $kelompok = array();
        foreach ($baris as $r) {
            $po = trim((string) $r['po']);
            if ($po === '') { $po = '-'; }
            if (!isset($kelompok[$po])) {
                $kelompok[$po] = array('qty' => 0.0, 'total' => 0.0, 'harga' => array());
            }
            $kelompok[$po]['qty'] += (float) $r['qty'];
            $kelompok[$po]['total'] += (float) $r['total'];
            $kelompok[$po]['harga'][(string) (float) $r['price']] = (float) $r['price'];
        }

        $hasil = array();
        foreach ($kelompok as $nama => $k) {
            // Satu harga - itu yang dicetak. Lebih dari satu (beberapa style
            // dalam satu PO) tidak bisa disebut sekaligus dalam satu baris,
            // jadi dipakai harga rata-ratanya: total / qty. Nilai totalnya
            // tetap angka aslinya, tidak ikut dihitung ulang dari situ.
            $harga = count($k['harga']) === 1 ? reset($k['harga'])
                : ($k['qty'] != 0 ? $k['total'] / $k['qty'] : 0.0);
            $hasil[] = array('po' => (string) $nama, 'qty' => $k['qty'],
                'price' => $harga, 'total' => $k['total']);
        }

        // PO yang tidak tertulis di SJ-nya ditaruh paling bawah - yang dicari
        // pembaca adalah nomor PO-nya, bukan sisanya.
        usort($hasil, function ($a, $b) {
            if (($a['po'] === '-') !== ($b['po'] === '-')) {
                return $a['po'] === '-' ? 1 : -1;
            }
            return strcmp($a['po'], $b['po']);
        });
        return $hasil;
    }

    /**
     * Tanggal jatuh tempo invoice.
     *
     * Kolomnya dipakai kalau memang sudah terisi; kalau belum, dihitung dari
     * TANGGAL INVOICE + TOP (hari) - itu memang rumusnya. Kalau dua-duanya
     * tidak ada, dikembalikan kosong supaya layar tidak menulis "Due -".
     */
    function due_date_invoice($no_duedate, $sj_date, $top)
    {
        $no_duedate = trim((string) $no_duedate);
        if ($no_duedate !== '' && strpos($no_duedate, '0000') !== 0) {
            return $no_duedate;
        }

        $sj_date = trim((string) $sj_date);
        $hari = trim((string) $top);
        if ($sj_date === '' || strpos($sj_date, '0000') === 0 || $hari === '' || !is_numeric($hari)) {
            return '';
        }

        $waktu = strtotime($sj_date . ' +' . (int) $hari . ' days');
        return $waktu ? date('Y-m-d', $waktu) : '';
    }

    /** Status booking/invoice apa adanya - dipakai memeriksa hasil Cancel. */
    function status_book_invoice($id)
    {
        $baris = $this->db->query("SELECT status FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array((int) $id))->row_array();
        return $baris ? (string) $baris['status'] : '';
    }

    /**
     * Bebaskan SEMUA SJ yang dipakai sebuah invoice supaya bisa ditagih lagi.
     *
     * update_bppb() membebaskan lewat penanda bppb.id_invoice_ar, dan
     * copy_detail() membebaskan SJ knitting lewat nomor kode_out. Dua-duanya
     * bergantung pada penanda yang ditulis waktu Save - kalau ada baris yang
     * penandanya gagal tertulis (mis. Save putus di tengah), barisnya ikut
     * tertinggal "terpakai" dan tidak pernah muncul lagi di Add SO.
     *
     * Di sini dibebaskan lewat DAFTAR BARIS invoice-nya sendiri (id_bppb di
     * tbl_invoice_detail / _knitting), jadi yang dilepas persis SJ yang memang
     * ada di invoice itu. WAJIB dipanggil sebelum detailnya dihapus.
     *
     * @return array jumlah yang dilepas + berapa yang masih tersangkut
     */
    function lepas_sj_invoice($id)
    {
        $hasil = array('jumlah' => 0, 'nag' => 0, 'nak' => 0, 'sisa' => 0);

        $baris = $this->db->query("
            SELECT id_bppb, bppb_number FROM tbl_invoice_detail          WHERE id_book_invoice = ?
            UNION
            SELECT id_bppb, bppb_number FROM tbl_invoice_detail_knitting WHERE id_book_invoice = ?
        ", array((int) $id, (int) $id))->result_array();

        $id_sj = array();
        $no_sj = array();
        foreach ($baris as $r) {
            $b = trim((string) $r['id_bppb']);
            if ($b !== '') { $id_sj[$b] = true; }
            $n = trim((string) $r['bppb_number']);
            if ($n !== '') { $no_sj[$n] = true; }
        }
        $hasil['jumlah'] = count($id_sj);
        if (!$id_sj) {
            return $hasil;
        }

        $inv = $this->db->query("SELECT profit_center FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array((int) $id))->row_array();
        $pc = strtoupper(trim((string) ($inv ? $inv['profit_center'] : '')));
        $in_id = implode(',', array_map('intval', array_keys($id_sj)));

        if ($pc === 'NAK') {
            $db_pgsql = $this->load->database('db_pgsql', TRUE);

            // Barisnya dipisah dulu menurut sumber SJ-nya: OFC/OUT di
            // official_out_h, GG/OUT di gp_out_greige_h. Id kedua tabel itu
            // jalan sendiri-sendiri, jadi melepas berbekal id saja bisa
            // membebaskan SJ milik invoice lain yang kebetulan ber-id sama.
            // Baris lama yang nomornya tidak ikut tersimpan pasti OFC/OUT -
            // greige baru ada belakangan - jadi jatuhnya ke tabel itu.
            $per_tabel = array();
            foreach ($baris as $r) {
                $n = trim((string) $r['bppb_number']);
                $b = trim((string) $r['id_bppb']);
                if ($b === '' && $n === '') { continue; }
                $sumber = $this->tabel_sj_knitting($n !== '' ? $n : 'OFC');
                $tabel = $sumber['tabel'];
                if (!isset($per_tabel[$tabel])) {
                    $per_tabel[$tabel] = array('kolom_no' => $sumber['kolom_no'],
                                               'id' => array(), 'no' => array());
                }
                if ($b !== '') { $per_tabel[$tabel]['id'][(int) $b] = (int) $b; }
                if ($n !== '') { $per_tabel[$tabel]['no'][$n] = $n; }
            }

            $hasil['nak'] = 0;
            $hasil['sisa'] = 0;
            foreach ($per_tabel as $tabel => $p) {
                $syarat = array();
                if ($p['id']) {
                    $syarat[] = 'id IN (' . implode(',', $p['id']) . ')';
                }
                if ($p['no']) {
                    $syarat[] = $p['kolom_no'] . ' IN ('
                              . implode(',', array_map(array($db_pgsql, 'escape'), $p['no'])) . ')';
                }
                if (!$syarat) { continue; }
                $mana = implode(' OR ', $syarat);

                $db_pgsql->query("UPDATE $tabel SET status_inv = NULL WHERE $mana");
                $hasil['nak'] += $db_pgsql->affected_rows();
                $sisa = $db_pgsql->query("SELECT COUNT(*) AS jml FROM $tabel
                                           WHERE ($mana) AND status_inv IS NOT NULL")->row_array();
                $hasil['sisa'] += $sisa ? (int) $sisa['jml'] : 0;
            }
            return $hasil;
        }

        $db_nag = $this->load->database('db_nag', TRUE);
        $db_nag->query("UPDATE bppb SET
            stat_inv = '0',
            id_invoice_ar = null,
            shipp_invoice = null,
            customer_invoice = null,
            qty_invoice = null,
            satuan_invoice = null,
            curr_invoice = null,
            price_invoice = null,
            total_invoice = null,
            price_other_invoice = null,
            total_other_invoice = null
            WHERE id IN ($in_id) OR id_invoice_ar = " . (int) $id);
        $hasil['nag'] = $db_nag->affected_rows();
        $sisa = $db_nag->query("SELECT COUNT(*) AS jml FROM bppb
                                 WHERE id IN ($in_id) AND stat_inv = '1'")->row_array();
        $hasil['sisa'] = $sisa ? (int) $sisa['jml'] : 0;

        return $hasil;
    }
    function delete_pot($id)
    {
        $hasil = $this->db->query("delete from tbl_invoice_pot WHERE id_book_invoice = '$id' ");
        $hasil2 = $this->db->query("delete from tbl_invoice_pot_knitting WHERE id_book_invoice = '$id' ");
        $hasil3 = $this->db->query("delete from tbl_invoice_other_charge WHERE id_book_invoice = '$id' ");
        return $hasil;
    }

    function delete_detail($id)
    {
        $hasil = $this->db->query("delete from tbl_invoice_detail WHERE id_book_invoice = '$id' ");
        $hasil2 = $this->db->query("delete from tbl_invoice_detail_knitting WHERE id_book_invoice = '$id' ");
        return $hasil;
    }

    /**
     * Lepaskan uang muka yang sedang dipegang sebuah invoice.
     *
     * Dipanggil waktu invoicenya dibatalkan atau dibalik, bersama delete_pot()
     * dan delete_detail(): catatan pemakaian uang muka itu bagian dari isi
     * invoicenya, jadi ikut dihapus waktu isinya dihapus. Tanpa ini uangnya
     * tertahan selamanya di invoice yang sudah kosong - Create Invoice masih
     * menghitungnya terpakai, padahal laporan Unearned Revenue sudah melepasnya.
     *
     * Tidak perlu diarsipkan: riwayat pembatalannya sudah tercatat di tbl_log,
     * dan baris ini memang ditulis ulang tiap kali invoicenya disimpan.
     */
    function lepas_alokasi_pi($id)
    {
        if (!$this->db->table_exists('tbl_invoice_proforma_alokasi')) {
            return 0;
        }
        $this->db->query(
            "DELETE FROM tbl_invoice_proforma_alokasi WHERE id_book_invoice = ?",
            array((int) $id)
        );
        return $this->db->affected_rows();
    }


    function update_bppb($id)
    {

        $db_nag = $this->load->database('db_nag', TRUE);
        // Invoice dibatalkan - kosongkan juga kolom-kolom tracking invoice di bppb
        // (biar row-nya "bebas" lagi buat di-invoice ulang; kalau price_invoice null,
        // harga fallback diambil dari so_det.price via bppb.id_so_det - satu FG/OUT bisa
        // punya beberapa harga karena beda id_item/id_so_det).
        $hasil1 = $db_nag->query("UPDATE bppb SET
            stat_inv = '0',
            id_invoice_ar = null,
            shipp_invoice = null,
            customer_invoice = null,
            qty_invoice = null,
            satuan_invoice = null,
            curr_invoice = null,
            price_invoice = null,
            total_invoice = null,
            price_other_invoice = null,
            total_other_invoice = null
            WHERE id_invoice_ar = '$id'");

        return $hasil1;
    }

    function log_booking_invoice($data, $table)
    {
        $this->db->insert($table, $data);
    }

    // Log detail perubahan data yang mempengaruhi dashboard (create/cancel/edit
    // invoice, bppb, dsb). field_name menandakan field mana yang sebenarnya berubah
    // (mis. 'price_invoice'), tapi qty/price/total old-new selalu diisi kalau ada
    // datanya, biar konteksnya lengkap.
    // ref_number = nomor referensi shipment/bppb (FG/OUT..) buat drill-down per baris.
    // $values = ['qty_old'=>, 'qty_new'=>, 'price_old'=>, 'price_new'=>, 'total_old'=>,
    //            'total_new'=>, 'old_value'=>, 'new_value'=>]
    // old_value/new_value dipakai buat perubahan yang bukan angka (mis. currency: 'USD'->'IDR').
    // $curr = mata uang asli transaksi ini (USD/IDR/dst) - null dianggap IDR.
    // Dipakai buat convert qty/price/total ke IDR pas ditampilkan di dashboard,
    // karena banyak transaksi (SO/bppb/invoice) aslinya bukan IDR.
    function log_data_change($doc_number, $source_table, $action, $profit_center, $created_by, $field_name = null, $values = [], $ref_number = null, $so_number = null, $product_item = null, $curr = null)
    {
        $data = [
            'doc_number'    => $doc_number,
            'ref_number'    => $ref_number,
            'so_number'     => $so_number,
            'product_item'  => $product_item,
            'source_table'  => $source_table,
            'action'        => $action,
            'field_name'    => $field_name,
            'qty_old'       => isset($values['qty_old'])   ? $values['qty_old']   : null,
            'qty_new'       => isset($values['qty_new'])   ? $values['qty_new']   : null,
            'price_old'     => isset($values['price_old']) ? $values['price_old'] : null,
            'price_new'     => isset($values['price_new']) ? $values['price_new'] : null,
            'total_old'     => isset($values['total_old']) ? $values['total_old'] : null,
            'total_new'     => isset($values['total_new']) ? $values['total_new'] : null,
            'old_value'     => isset($values['old_value']) ? $values['old_value'] : null,
            'new_value'     => isset($values['new_value']) ? $values['new_value'] : null,
            'curr'          => $curr ?: 'IDR',
            'profit_center' => $profit_center,
            'created_by'    => $created_by,
            'created_at'    => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('tbl_data_change_log', $data);
    }

    function getType($id)
    {
        $hasil = $this->db->query("SELECT b.id, b.id_type, b.doc_number, a.type, b.no_invoice, b.value, b.doc_type, id_customer, id_customer_ship, profit_center, shipp
            FROM tbl_type AS a INNER JOIN tbl_book_invoice AS b ON a.id_type = b.id_type
            WHERE b.id = '$id' ");
        return $hasil->row();
    }

    function cari_book_inv($dt_dari, $dt_sampai)
    {
        $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
          DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer, 
          FORMAT(VALUE, 2) AS amount, profit_center
          FROM  tbl_book_invoice AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type WHERE a.status = 'DRAFT' 
          AND a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' ");
        return $hasil->result_array();
    }

    //ubah september
    function cari_bi($dt_dari, $dt_sampai)
    {
        // $hasil = $this->db->query("SELECT a.doc_num,a.date,c.Id_Supplier,a.customer,b.id as id_bank,a.bank,a.akun,a.curr,a.amount,a.rate,a.eqv_idr from tbl_bankin_arcollection a inner join masterbank b on b.no_rek = a.akun left join mastersupplier c on c.Supplier = a.customer where a.ref_data = 'AR Collection' and a.status = 'Approved' and c.tipe_sup = 'C' 
        //                                   AND a.date BETWEEN '$dt_dari' AND '$dt_sampai' ");

        $hasil = $this->db->query("SELECT *from (SELECT a.doc_num,a.date,c.Id_Supplier,a.customer,b.id as id_bank,a.bank,a.akun,a.curr,
            if(a.curr = 'USD',if(((a.amount) - (select DISTINCT sum(k.amount) from tbl_alokasi k left join tbl_bankin_arcollection d on d.doc_num = k.doc_number where k.doc_number = a.doc_num)) is null,a.amount,Round((a.amount) - (select DISTINCT sum(k.amount) from tbl_alokasi k left join tbl_bankin_arcollection d on d.doc_num = k.doc_number where k.doc_number = a.doc_num),2)),if(((a.amount) - (select DISTINCT sum(k.eqp_idr - k.sisa) from tbl_alokasi k left join tbl_bankin_arcollection d on d.doc_num = k.doc_number where k.doc_number = a.doc_num)) is null,a.amount,((a.amount) - (select DISTINCT sum(k.eqp_idr - k.sisa) from tbl_alokasi k left join tbl_bankin_arcollection d on d.doc_num = k.doc_number where k.doc_number = a.doc_num)))) as amount,
                a.rate,
            if((a.eqv_idr - (select DISTINCT sum(k.eqp_idr - k.sisa) from tbl_alokasi k left join tbl_bankin_arcollection d on d.doc_num = k.doc_number where k.doc_number = a.doc_num)) is null,a.eqv_idr,(a.eqv_idr - (select DISTINCT sum(k.eqp_idr - k.sisa) from tbl_alokasi k left join tbl_bankin_arcollection d on d.doc_num = k.doc_number where k.doc_number = a.doc_num)))as eqv_idr 
                from tbl_bankin_arcollection a inner join masterbank b on b.no_rek = a.akun left join mastersupplier c on c.Supplier = a.customer where a.ref_data = 'AR Collection' and a.status IN ('Approved','Post') and c.tipe_sup = 'C') a where a.amount > 0  
        AND a.date BETWEEN '$dt_dari' AND '$dt_sampai'
        UNION select * from (select no_journal,tgl_journal,id_supplier,nama_supp, id_bank,bank,akun,curr, (credit - COALESCE(alk_credit,0)) amount,rate,(credit_idr - COALESCE(alk_credit_idr,0)) amount_idr from (select no_journal,tgl_journal,id_supplier,a.buyer nama_supp,'' id_bank,'' bank ,'' akun,curr,sum(credit) credit,rate,sum(credit_idr) credit_idr  from tbl_list_journal a left join mastersupplier b on b.supplier = a.buyer where no_journal like '%GM/%' and tgl_journal BETWEEN '$dt_dari' AND '$dt_sampai' and  no_coa = '1.90.02' and reff_doc != ''  and b.tipe_sup = 'C' GROUP BY no_journal) a left JOIN
            (select doc_number,sum(amount) alk_credit,SUM(eqp_idr) alk_credit_idr from tbl_alokasi where doc_number like '%GM/%' and status != 'Cancel' GROUP BY doc_number) b on b.doc_number = a.no_journal) a where a.amount > 0  ");
        return $hasil->result_array();
    }

    function cari_top($id)
    {
        $hasil = $this->db->query("SELECT a.supplier AS customer, b.type, b.top, b.id, b.status, a.Id_Supplier
           FROM mastersupplier AS a INNER JOIN 
           tbl_master_top AS b ON a.Id_Supplier = b.id_customer
           WHERE b.status = 'Active' AND a.Id_Supplier = '$id' ");
        return $hasil->result_array();
    }

    /**
     * id_bppb milik invoice yang sedang diubah.
     *
     * Baris invoice sudah ditandai "sudah di-invoice" di sumbernya, jadi
     * cari_sj()/cari_sj_knitting() memang tidak mengembalikannya lagi. Di layar
     * Edit itu keliru: begitu centang SO dilepas lalu dicentang lagi, SJ-nya
     * hilang sama sekali. Daftar ini yang dipakai untuk melonggarkan saringan
     * tersebut - lihat sj_ikut_sql().
     */
    function sj_invoice_ini_id($id_inv)
    {
        $id_inv = (int) $id_inv;
        if (!$id_inv) {
            return array();
        }

        $id = array();
        $baris = $this->db->query(
            "SELECT DISTINCT id_bppb FROM tbl_invoice_detail WHERE id_book_invoice = ?",
            array($id_inv)
        )->result_array();
        foreach ($baris as $r) {
            $v = (int) trim((string) $r['id_bppb']);
            if ($v > 0) {
                $id[$v] = $v;
            }
        }
        return array_values($id);
    }

    /**
     * Potongan "OR <kolom> IN (...)" untuk melonggarkan saringan "belum
     * di-invoice" di cari_sj()/cari_sj_knitting(). Hasilnya kosong kalau
     * daftarnya kosong, jadi pemanggil lama sama sekali tidak berubah.
     */
    private function sj_ikut_sql($ikut, $kolom)
    {
        $id = array();
        foreach ((array) $ikut as $v) {
            $v = (int) $v;
            if ($v > 0) {
                $id[$v] = $v;
            }
        }
        return $id ? ' OR ' . $kolom . ' IN (' . implode(',', $id) . ')' : '';
    }

    /**
     * SO yang dipakai invoice yang sedang diubah.
     *
     * Di layar Edit, filter tanggal SO-nya bawaannya hari ini - padahal SO
     * invoice lama tanggalnya bisa berbulan-bulan sebelumnya, jadi waktu
     * Search ditekan SO-nya tidak muncul sama sekali (baris SJ-nya tercentang
     * tapi SO-nya tidak kelihatan). SO milik invoice ini karena itu selalu
     * ikut ditampilkan, berapa pun rentang tanggal yang dipilih.
     *
     * Bentuk barisnya disamakan dengan cari_so()/cari_so_knitting().
     */
    function so_invoice($id_inv, $profit_center)
    {
        $id_inv = (int) $id_inv;
        if (!$id_inv) {
            return array();
        }

        $baris = $this->db->query("
            SELECT DISTINCT id_bppb FROM tbl_invoice_detail WHERE id_book_invoice = ?
        ", array($id_inv))->result_array();

        $id_bppb = array();
        foreach ($baris as $r) {
            $b = trim((string) $r['id_bppb']);
            if ($b !== '') { $id_bppb[] = (int) $b; }
        }
        if (!$id_bppb) {
            return array();
        }
        $in = implode(',', $id_bppb);

        if (strtoupper((string) $profit_center) === 'NAK') {
            $db_pgsql = $this->load->database('db_pgsql', TRUE);
            return $db_pgsql->query("
                SELECT DISTINCT i.kode_so AS so_no, i.so_date, mk.nama_konsumen AS supplier,
                       '-' AS buyerno, '-' AS so_type, a.no_so AS id_so
                  FROM official_out_h a
            INNER JOIN sales_orders i ON i.id = a.no_so
            INNER JOIN master_konsumen mk ON mk.id = i.konsumen_id
                 WHERE a.id IN ($in)
            ")->result_array();
        }

        $db_nag = $this->load->database('db_nag', TRUE);
        return $db_nag->query("
            SELECT DISTINCT a.so_no, a.so_date, c.supplier, a.buyerno, a.so_type, b.id_so
              FROM bppb e
        INNER JOIN so_det AS b ON b.id = e.id_so_det
        INNER JOIN so AS a ON a.id = b.id_so
        INNER JOIN act_costing AS d ON d.id = a.id_cost
        INNER JOIN mastersupplier AS c ON c.Id_Supplier = d.id_buyer
             WHERE e.id IN ($in)
        ")->result_array();
    }

    function cari_so($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center)
    {
        //Database SignalBit
        $db_nag = $this->load->database('db_nag', TRUE);
        $db_pgsql = $this->load->database('db_pgsql', TRUE);
        $hasil  = [];
        $supplier = $db_nag->query("
            SELECT knitting_code from mastersupplier where tipe_sup = 'C' and Id_Supplier = '$buyer'
            ")->row();

        $knitting_code = $supplier ? $supplier->knitting_code : '';

        if ($profit_center == 'NAG') {
            $hasil = $db_nag->query("SELECT DISTINCT a.so_no, a.so_date, c.supplier, a.buyerno, a.so_type, b.id_so
             FROM  so_det AS b INNER JOIN so AS a 
             ON (b.id_so = a.id) INNER JOIN 
             act_costing AS d ON (a.id_cost = d.id) INNER JOIN 
             mastersupplier AS c ON (c.Id_Supplier = d.id_buyer) INNER JOIN 
             bppb AS e ON (e.id_so_det = b.id) 
             WHERE c.Id_Supplier = '$buyer' AND a.so_date BETWEEN '$dt_dari_so' AND '$dt_sampai_so' AND c.tipe_sup = 'C' ");
            
        }else{

            if (!empty($knitting_code)) {
                $hasil = $db_pgsql->query("SELECT kode_so so_no, so_date, nama_konsumen supplier, '-' buyerno, '-' so_type, a.id id_so from sales_orders a inner join master_konsumen b on b.id = a.konsumen_id where status_so != 'cancel' and kode_konsumen = '$knitting_code' AND a.so_date BETWEEN '$dt_dari_so' AND '$dt_sampai_so' order by a.id asc");
            }
        }

        return $hasil->result_array();
    }

    

    //ubah september
    function cari_sj($id_sj, $profit_center, $ikut = array())
    {
        //Database SignalBit
        $ikut_nag  = $this->sj_ikut_sql($ikut, 'c.id');
        $ikut_knit = $this->sj_ikut_sql($ikut, 'a.id');
        $db_nag = $this->load->database('db_nag', TRUE);
        $db_pgsql = $this->load->database('db_pgsql', TRUE);
        $hasil  = [];
        if ($profit_center == 'NAG') {
            $hasil = $db_nag->query("SELECT a.so_no AS no_so, c.bppbno AS sj, c.bppbdate, c.bppbno_int AS shipping_number, d.kpno AS ws,  
                d.styleno, e.product_group, e.product_item, b.color, b.size,  
                c.curr, c.unit AS uom, c.qty, Round(c.price,4) AS unit_price,  
                ROUND(c.qty * Round(c.price,4), 4) AS total_price,  b.id_so, c.id AS id_bppb,c.grade,if(c.grade = 'GRADE A','A','B') as grade
                FROM so AS a INNER JOIN 
                so_det AS b ON a.id = b.id_so INNER JOIN 
                bppb AS c ON b.id = c.id_so_det INNER JOIN 
                act_costing AS d ON a.id_cost = d.id INNER JOIN 
                masterproduct AS e ON d.id_product = e.id               
                WHERE b.id_so = '$id_sj' AND (c.bppbdate < '2026-08-01' OR (c.bppbdate >= '2026-08-01' AND c.jenis_trans LIKE 'penjualan%')) and c.id_supplier != '1038' AND (ISNULL(c.stat_inv) OR c.stat_inv = '' or c.stat_inv='0' $ikut_nag) AND c.confirm = 'Y'
                ORDER BY c.bppbno ");
        }else{
            $hasil = $db_pgsql->query("SELECT kode_so no_so, kode_out sj, tgl_pengeluaran bppbdate, kode_out shipping_number, '-' ws, lab_dip styleno, '-' product_group, nama_kain product_item, warna color, '-' size,  currency curr, nama_unit uom, qty_meter qty, Round(coalesce(harga_shipment,0),4) AS unit_price, ROUND(qty_meter * Round(coalesce(harga_shipment,0),4), 4) AS total_price,  a.no_so id_so, a.id AS id_bppb, 'GRADE A' grade,'A' grade from official_out_h a inner join official_out_barcode b on b.id_official = a.id inner join master_kain c on c.id = b.kain_id LEFT JOIN master_kain_detail d on d.id = b.detail_kain_id INNER JOIN detail_so e on e.id = b.detail_so_id INNER JOIN sales_orders f on f.id = a.no_so left join master_unit g on g.id = e.id_unit_sales_order_shipment where (a.status_inv is null $ikut_knit) and a.tipe_pengeluaran = 'Penjualan' and a.no_so = '$id_sj' ORDER BY kode_out asc ");
        }

        return $hasil->result_array();
    }
    

    //ubah september
    function cari_dataso($id_so,$tipe)
    {
        if ($tipe == 'CBD') {
         $db_nag = $this->load->database('db_nag', TRUE);
         $hasil = $db_nag->query("SELECT so.so_no,so_det.id as id_sodet,supplier, so.so_date, 
            so_det.dest, so_det.color, so_det.size, so_det.qty, so_det.unit, 
            act_costing.deldate, act_costing.curr, masterproduct.product_item, masterproduct.product_group, 
            ROUND(so_det.price,2) AS price, act_costing.styleno ,mastersupplier.Phone,
            ROUND(so_det.price * so_det.qty,2) AS hasilkali,so.tax 
            from 
            so_det INNER JOIN so ON so_det.id_so = so.id
            INNER JOIN act_costing ON so.id_cost = act_costing.id
            INNER JOIN masterproduct ON act_costing.id_product = masterproduct.id
            INNER JOIN mastersupplier on act_costing.id_buyer = mastersupplier.Id_Supplier
            WHERE so_det.cancel='N' and so_det.id_so = '$id_so' and so_det.no_pi_cbd is null ");
         return $hasil->result_array();
     }else{
        $db_nag = $this->load->database('db_nag', TRUE);
        $hasil = $db_nag->query("SELECT so.so_no,so_det.id as id_sodet,supplier, so.so_date, 
            so_det.dest, so_det.color, so_det.size, so_det.qty, so_det.unit, 
            act_costing.deldate, act_costing.curr, masterproduct.product_item, masterproduct.product_group, 
            ROUND(so_det.price,2) AS price, act_costing.styleno ,mastersupplier.Phone,
            ROUND(so_det.price * so_det.qty,2) AS hasilkali,so.tax 
            from 
            so_det INNER JOIN so ON so_det.id_so = so.id
            INNER JOIN act_costing ON so.id_cost = act_costing.id
            INNER JOIN masterproduct ON act_costing.id_product = masterproduct.id
            INNER JOIN mastersupplier on act_costing.id_buyer = mastersupplier.Id_Supplier
            WHERE so_det.cancel='N' and so_det.id_so = '$id_so' ");
        return $hasil->result_array();
    }
}

function update_status_invoice($id_inv, $pph, $tanggal_input, $id_top, $id_bank, $type_so, $no_coa, $nama_coa, $created_by, $created_date, $id_pph = null)
{
    // id_pph boleh kosong (opsi "NA" - tidak ada PPh, tidak match baris mtax manapun).
    $id_pph_sql = ($id_pph === null || $id_pph === '') ? 'NULL' : "'" . $this->db->escape_str($id_pph) . "'";

    $hasil = $this->db->query("UPDATE tbl_book_invoice
       SET status  = 'POST',
       pph     = '$pph',
       id_pph  = $id_pph_sql,
       tgl_inv = '$tanggal_input',
       id_top  = '$id_top',
       id_bank =  '$id_bank',
       type_so = '$type_so',
       no_coa =  '$no_coa',
       nama_coa = '$nama_coa',
       invoice_by =  '$created_by',
       invoice_date = '$created_date'
       WHERE id = '$id_inv' ");
    return $hasil;
}

// Projection Report cuma menyimpan NOMOR dokumen, sedangkan semua endpoint
// cetak PDF butuh id. Cari nomornya di tabel sumber yang mungkin dan kembalikan
// jenis + id-nya, biar pemanggil tahu PDF mana yang harus dibuka.
function find_invoice_ref($no_invoice)
{
    $row = $this->db->query(
        "SELECT id, profit_center FROM tbl_book_invoice WHERE no_invoice = ? LIMIT 1",
        array($no_invoice)
    )->row_array();
    if ($row) {
        return array(
            'type' => ($row['profit_center'] === 'NAK') ? 'knitting' : 'nag',
            'id'   => $row['id'],
        );
    }

    $row = $this->db->query(
        "SELECT id FROM tbl_invoice_nb WHERE no_inv = ? LIMIT 1",
        array($no_invoice)
    )->row_array();
    if ($row) {
        return array('type' => 'nb', 'id' => $row['id']);
    }

    $row = $this->db->query(
        "SELECT id FROM tbl_debitnote_h WHERE no_dn = ? LIMIT 1",
        array($no_invoice)
    )->row_array();
    if ($row) {
        // Debit note dianggap MEMO kalau nomornya terdaftar di memo_det -
        // aturan yang sama dipakai tombol Print di halaman list debit note,
        // dan menentukan PDF mana yang dipakai.
        $memo = $this->db->query(
            "SELECT 1 ada FROM memo_det WHERE no_dn = ? LIMIT 1",
            array($no_invoice)
        )->row_array();

        return array(
            'type'    => 'dn',
            'id'      => $row['id'],
            'dn_memo' => !empty($memo),
        );
    }

    return null;
}

// Rincian baris dokumen untuk modal detail di Projection Report. Bentuk kolom
// tiap tabel sumber beda-beda, jadi di-alias supaya keluar seragam.
function invoice_detail_lines($no_invoice)
{
    $ref = $this->find_invoice_ref($no_invoice);
    if (!$ref) {
        return null;
    }

    $kolom = "so_number, bppb_number, sj_date, shipp_number, styleno,
              product_item, color, size, uom, qty, unit_price, total_price";

    // $sql_pot = ringkasan potongan (Total s/d Grand Total). Debit note tidak
    // punya tabel potongan, jadi dibiarkan null.
    $sql_pot = null;

    switch ($ref['type']) {
        case 'knitting':
            $sql = "SELECT $kolom FROM tbl_invoice_detail_knitting WHERE id_book_invoice = ?";
            $sql_pot = "SELECT total, discount, dp, retur, twot, vat, total_other, grand_total
                        FROM tbl_invoice_pot_knitting WHERE id_book_invoice = ?";
            $key = $ref['id'];
            break;

        case 'nb':
            $sql = "SELECT no_so so_number, no_bppb bppb_number, sj_date, no_shipp shipp_number,
                           no_style styleno, prod_item product_item, color, size, uom, qty,
                           unit_price, total total_price
                    FROM tbl_invoice_nb_detail WHERE no_inv = ?";
            $sql_pot = "SELECT total, diskon discount, dp, retur, twot, vat, grand_total
                        FROM tbl_invoice_nb_pot WHERE no_inv = ?";
            $key = $no_invoice;
            break;

        case 'dn':
            // Format tabel debit note beda dari invoice: 3 kolom tengahnya
            // dinamis, judulnya diambil dari header1/2/3 di tbl_debitnote_h.
            $dn = $this->db->query(
                "SELECT header1, header2, header3, from_curr, to_curr
                 FROM tbl_debitnote_h WHERE id = ? LIMIT 1",
                array($ref['id'])
            )->row_array();

            // Baris yang totalnya 0 (nilainya kecil/minus lalu jadi 0 setelah
            // konversi) tidak perlu ditampilkan.
            $det = $this->db->query(
                "SELECT deskripsi, supplier, supplier_invoice, header1, header2, header3,
                        value, rate, amount
                 FROM tbl_debitnote_det
                 WHERE no_dn = ? AND COALESCE(amount, 0) <> 0
                 ORDER BY id",
                array($no_invoice)
            )->result_array();

            // header1..3 disimpan sebagai daftar dipisah koma - dipecah supaya
            // bisa ditampilkan satu nilai per baris, seperti di PDF-nya.
            foreach ($det as &$d) {
                foreach (array('header1', 'header2', 'header3') as $k) {
                    $d[$k] = ($d[$k] === null || $d[$k] === '') ? array() : explode(',', $d[$k]);
                }
            }
            unset($d);

            return array('type' => 'dn', 'lines' => $det, 'pot' => null, 'dn' => $dn);

        default:
            $sql = "SELECT $kolom FROM tbl_invoice_detail WHERE id_book_invoice = ?";
            $sql_pot = "SELECT total, discount, dp, retur, twot, vat, grand_total
                        FROM tbl_invoice_pot WHERE id_book_invoice = ?";
            $key = $ref['id'];
    }

    return array(
        'type'  => $ref['type'],
        'lines' => $this->db->query($sql, array($key))->result_array(),
        'pot'   => $sql_pot ? $this->db->query($sql_pot, array($key))->row_array() : null,
    );
}

// Edit Shipp (Local/Export) dari halaman Create Invoice Knitting.
// SENGAJA cuma menyentuh kolom shipp - no_invoice tidak boleh ikut berubah
// walaupun huruf L/E di nomornya berasal dari shipp waktu booking dulu.
function update_shipp_invoice($id, $shipp)
{
    return $this->db->query(
        "UPDATE tbl_book_invoice SET shipp = ? WHERE id = ?",
        array($shipp, $id)
    );
}

// PPh dropdown di Create Invoice - digrup per idtax, label yang ditampilkan
// gabungan kriteria+percentage (tax_show), tapi yang disimpan ke kolom pph
// (existing) tetap "type" (biar konsisten sama data lama format "PPh 21" dst)
// - idtax-nya sendiri disimpan terpisah di kolom id_pph yang baru.
function get_pph_list()
{
    $hasil = $this->db->query("
        SELECT idtax, type, kriteria, percentage, GROUP_CONCAT(kriteria,' (',percentage,'%)') as tax_show
        FROM mtax
        WHERE category_tax = 'PPH' AND cancel = 'N'
        GROUP BY idtax
    ");
    return $hasil->result_array();
}

/**
 * Tandai SJ "sudah di-invoice" di sumbernya.
 *
 * $no_sj dipakai memilih TABEL knitting-nya: OFC/OUT di official_out_h,
 * GG/OUT di gp_out_greige_h. Wajib dikirim sejak sumbernya dua - id kedua
 * tabel itu jalan sendiri-sendiri, jadi menandai berbekal id saja bisa
 * mengunci SJ milik invoice lain yang kebetulan ber-id sama. Kalau nomornya
 * tidak dikirim (pemanggil lama), perilakunya kembali seperti semula:
 * official_out_h lewat id.
 */
function update_status_bppb($id, $shipp, $no_sj = '')
{
        //Database Localhost / SB2
        // $hasil = $this->db->query("UPDATE bppb SET stat_inv = '1' WHERE id = '$id' ");
        // return $hasil;
        //
        //Database SignalBit
    $db_nag = $this->load->database('db_nag', TRUE);
    $db_pgsql = $this->load->database('db_pgsql', TRUE);
    $hasil = $db_nag->query("UPDATE bppb SET stat_inv = '1', id_invoice_ar = '$shipp' WHERE id = '$id' ");

    $no_sj = trim((string) $no_sj);
    if ($no_sj === '') {
        $hasil2 = $db_pgsql->query("UPDATE official_out_h SET status_inv = '1' WHERE id = '$id' ");
    } else {
        $sumber = $this->tabel_sj_knitting($no_sj);
        $hasil2 = $db_pgsql->query(
            "UPDATE " . $sumber['tabel'] . " SET status_inv = '1' WHERE " . $sumber['kolom_no'] . " = ?",
            array($no_sj)
        );
    }

    return [
        'nag' => $hasil,
        'pgsql' => $hasil2
    ];
}

    //ubah september
function update_currency($curr, $shipp)
{
    $db_nag = $this->load->database('db_nag', TRUE);
    $hasil = $db_nag->query("UPDATE tbl_book_invoice SET curr = '$curr' WHERE id = '$shipp' ");
    return $hasil;
}

    //ubah september
/**
 * Tandai so_det terpakai sebuah Proforma Invoice.
 *
 * $id_sodet boleh berupa DAFTAR id dipisah koma: satu baris di layar bisa
 * mewakili banyak so_det (lihat pilihan Group By). Kalau cuma id pertamanya
 * yang ditandai, sisanya tetap bisa ditarik proforma lain - itu yang harus
 * dihindari.
 */
function update_pi_sodet($id_sodet, $no_pi)
{
    // Proforma KNITTING tidak menandai apa pun di so_det. Yang dikirim
    // layar knitting itu id detail_so PostgreSQL, dan tabel itu punya
    // urutan id SENDIRI: id 31 di sana dan id 31 di so_det garment dua
    // baris yang sama sekali tidak berhubungan, jadi menandainya di
    // so_det berarti mengunci SO garment milik orang lain. Persoalan
    // yang sama pernah ketemu di SJ knitting - lihat tabel_sj_knitting().
    //
    // Penanda knitting dibaca dari sisi AR - lihat
    // _pi_knitting_terpakai(). Layarnya memang tidak memanggil fungsi
    // ini untuk knitting; penjaga ini untuk rute yang dipanggil
    // langsung, atau JS lama yang masih tersimpan di cache browser.
    if ($this->pi_profit_center($no_pi) === 'NAK') { return TRUE; }

    $id = $this->_daftar_id($id_sodet);
    if (!$id) { return FALSE; }
    $db_nag = $this->load->database('db_nag', TRUE);
    return $db_nag->query("UPDATE so_det SET no_pi = ? WHERE id IN (" . implode(',', $id) . ")",
        array($no_pi));
}

/** Daftar id dari satu nilai - boleh satu id, boleh dipisah koma. */
private function _daftar_id($nilai)
{
    $keluar = array();
    foreach (explode(',', (string) $nilai) as $x) {
        $x = (int) trim($x);
        if ($x > 0 && !in_array($x, $keluar, TRUE)) { $keluar[] = $x; }
    }
    return $keluar;
}

     //ubah september
/** Sama dengan update_pi_sodet(), penandanya saja yang lain. */
function update_pi_sodet_cbd($id_sodet, $no_pi)
{
    // Alasannya sama dengan update_pi_sodet().
    if ($this->pi_profit_center($no_pi) === 'NAK') { return TRUE; }

    $id = $this->_daftar_id($id_sodet);
    if (!$id) { return FALSE; }
    $db_nag = $this->load->database('db_nag', TRUE);
    return $db_nag->query("UPDATE so_det SET no_pi_cbd = ? WHERE id IN (" . implode(',', $id) . ")",
        array($no_pi));
}


function simpan_invoice_detail($data, $created_by = null)
{
    $this->db->insert_batch('tbl_invoice_detail', $data);
    $insert_id = $this->db->insert_id();

    if (!empty($data)) {
        $id_book_invoice = $data[0]['id_book_invoice'];
        $this->sync_bppb_invoice_and_log($data, $id_book_invoice, $created_by, 'Create Invoice');
    }

    return $insert_id;
}

// Update kolom invoice-tracking di bppb (cuma NAG) + log perubahan per FG/OUT.
// Dipakai bareng oleh Create Invoice (simpan_invoice_detail) dan nambah baris SJ ke
// invoice yang sudah ada lewat Edit Invoice (simpan_invoice_detail_edit), biar
// perilakunya konsisten - keduanya sama-sama nambah baris tbl_invoice_detail baru.
private function sync_bppb_invoice_and_log($data, $id_book_invoice, $created_by, $action_label)
{
    $inv = $this->db->get_where('tbl_book_invoice', ['id' => $id_book_invoice])->row();

    // Invoice NAK juga lewat fungsi ini kalau dipanggil dari simpan_invoice_detail_new(),
    // tapi bppb-nya di-update dari simpan_invoice_detail_knitting() memakai data
    // tbl_invoice_detail_knitting (biar tidak dobel-update / tabrakan angka).
    if (!$inv || $inv->profit_center !== 'NAG') {
        return;
    }

    $shipp_invoice    = $inv->shipp;
    $customer_invoice = $inv->id_customer;
    $no_invoice       = $inv->no_invoice;

    $db_nag = $this->load->database('db_nag', TRUE);
    foreach ($data as $row) {
        // Ambil qty/harga/total lama di bppb dulu sebelum ditimpa, biar perubahan
        // per FG/OUT ke-log lengkap (old vs new). Kalau kolom *_invoice belum pernah
        // keisi (belum pernah di-invoice), fallback ke nilai dasarnya: qty ke bppb.qty,
        // price ke so_det.price, total ke qty fallback x price fallback.
        $old = $db_nag->query("
            SELECT b.qty AS base_qty, b.qty_invoice, b.total_invoice, b.price_invoice, ROUND(c.price, 4) AS so_det_price
            FROM bppb b LEFT JOIN so_det c ON c.id = b.id_so_det
            WHERE b.id = '{$row['id_bppb']}'
        ")->row();
        $old_price = $old ? ($old->price_invoice !== null ? $old->price_invoice : $old->so_det_price) : null;
        $old_qty   = $old ? ($old->qty_invoice   !== null ? $old->qty_invoice   : $old->base_qty)     : null;
        $old_total = $old ? ($old->total_invoice !== null ? $old->total_invoice : ($old_qty * $old_price)) : null;

        $db_nag->query("UPDATE bppb SET
            shipp_invoice = '$shipp_invoice',
            customer_invoice = '$customer_invoice',
            qty_invoice = '{$row['qty']}',
            satuan_invoice = '{$row['uom']}',
            curr_invoice = '{$row['curr']}',
            price_invoice = '{$row['unit_price']}',
            total_invoice = '{$row['total_price']}',
            price_other_invoice = 0,
            total_other_invoice = 0,
            stat_inv = '1',
            id_invoice_ar = '$id_book_invoice'
            WHERE id = '{$row['id_bppb']}'");

        // Log perubahan data (dashboard) - 1 baris per FG/OUT (shipp_number)
        $this->log_data_change($no_invoice, 'bppb', $action_label, 'NAG', $created_by, 'price_invoice', [
            'qty_old'   => $old_qty,
            'qty_new'   => $row['qty'],
            'price_old' => $old_price,
            'price_new' => $row['unit_price'],
            'total_old' => $old_total,
            'total_new' => $row['total_price'],
        ], $row['shipp_number'], $row['so_number'], $row['product_item'], $row['curr']);
    }
}

/**
 * Simpan baris potongan invoice.
 *
 * Kolom yang belum ada di database disaring dulu - kolom dp_cbd (Advance)
 * baru datang lewat migrations/20261017b, dan layar sudah mengirimkannya
 * sebelum migrasinya sempat dijalankan.
 */
function simpan_invoice_pot($data)
{
    $bersih = $this->_saring_kolom('tbl_invoice_pot', (array) $data);
    if (!$bersih) { return 0; }
    $this->db->insert_batch('tbl_invoice_pot', $bersih);
    return $this->db->insert_id();
}

function simpan_invoice_detail_temporary($data)
{
    $this->db->insert_batch('tbl_invoice_detail_temp', $data);
    return $this->db->insert_id();
}

function load_invoice_detail_temporary()
{
    $hasil = $this->db->query("SELECT id_bppb, so_number, bppb_number, sj_date, shipp_number, ws, styleno, product_group, product_item, color, size, curr, uom,
      qty, unit_price, disc, total_price
      FROM tbl_invoice_detail_temp");
    return $hasil->result_array();
}

function delete_invoice_detail_temporary()
{
    $hasil = $this->db->query("DELETE FROM tbl_invoice_detail_temp");
    $hasil2 = $this->db->query("DELETE FROM tbl_invoice_detail_knitting_temp");
    return $hasil;
}

function cari_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer, $status)
{

    if ($id_customer != "all_customer") {
        $where = " AND a.id_customer = '$id_customer'";
    }else{
        $where = "";
    }

    if ($status != "all_status") {
        $where2 = " AND a.status = '$status'";
    }else{
        $where2 = "";
    }

    // Nomor invoice kedua: penomoran sendiri yang diisi tim EXIM lewat modul
    // Invoice Export - itu yang tercetak di PDF invoice export (lihat
    // reportinvoice_export_v2.php, $no_cetak). Tabelnya baru ada setelah modul
    // itu dipasang, jadi keberadaan kolomnya dicek dulu - tanpa itu daftarnya
    // ikut mati. Kaitannya satu-satu (id_book_invoice UNIK), jadi LEFT JOIN-nya
    // tidak menggandakan baris.
    $ada_inv2 = $this->kolom_ada('tbl_book_invoice_exim_export_h', 'no_invoice_2');
    $kol_inv2 = $ada_inv2 ? 'h.no_invoice_2' : "'' AS no_invoice_2";
    $join_inv2 = $ada_inv2
        ? 'LEFT JOIN tbl_book_invoice_exim_export_h AS h ON h.id_book_invoice = a.id'
        : '';

    $hasil = $this->db->query("SELECT distinct a.no_invoice AS no_invoice, $kol_inv2, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS tgl_inv, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer,
      a.profit_center,
      FORMAT((d.grand_total), 2) AS amount, a.first_approve_by, a.first_approve_date, a.second_approve_by, a.second_approve_date,
      a.invoice_by, DATE_FORMAT(a.invoice_date, '%Y-%m-%d %H:%i') AS dibuat_tgl
      FROM  tbl_book_invoice AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN
      tbl_invoice_pot AS d ON a.id = d.id_book_invoice  INNER JOIN
      tbl_invoice_detail as e on a.id=e.id_book_invoice
      $join_inv2
      WHERE e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' $where $where2
      ORDER BY a.id ");
    // jml_dokumen dipakai penanda "No attachment" di List Invoice
    return $this->inv_lengkapi_jml_dokumen($hasil->result_array());

}

/** Jumlah lampiran per invoice - bentuknya sama dengan dn_lengkapi_jml_dokumen(). */
private function inv_lengkapi_jml_dokumen($rows)
{
    if (!$rows) {
        return $rows;
    }

    $peta = array();
    if ($this->inv_doc_tabel_siap()) {
        $ids = array();
        foreach ($rows as $r) {
            $ids[] = (int) $r['id'];
        }
        $hasil = $this->db->query(
            "SELECT id_inv, COUNT(*) AS jml FROM tbl_invoice_doc WHERE id_inv IN (" . implode(',', $ids) . ") GROUP BY id_inv"
        );
        foreach ($hasil->result_array() as $d) {
            $peta[(int) $d['id_inv']] = (int) $d['jml'];
        }
    }

    foreach ($rows as $i => $r) {
        $id = (int) $r['id'];
        $rows[$i]['jml_dokumen'] = isset($peta[$id]) ? $peta[$id] : 0;
    }
    return $rows;
}

function cari_inv_detail($id)
{
    $hasil = $this->db->query("SELECT a.no_invoice, b.so_number, b.bppb_Number, b.shipp_number, b.ws, b.styleno, b.product_group, 
      b.product_item, b.color, b.size, b.curr, b.uom, b.qty, b.unit_price, b.disc, FORMAT(b.total_price, 2) AS total_price
      FROM tbl_book_invoice AS a INNER JOIN 
      tbl_invoice_detail AS b ON a.id = b.id_book_invoice
      WHERE a.id = '$id' ");
    return $hasil->result_array();
}

function cari_inv_pot($id)
{
    // Advance (uang muka dari PI CBD / PI NON SO tanpa DP) ikut dibaca -
    // cetakan invoicenya sudah memajangnya sejak dulu, cuma pembaca ini
    // yang tertinggal. Invoice lama belum punya kolomnya, jadi dikembalikan
    // nol supaya susunan rekapnya tidak berubah-ubah.
    $dp_cbd = $this->kolom_ada('tbl_invoice_pot', 'dp_cbd')
        ? 'FORMAT(dp_cbd,2)' : "'0.00'";
    $hasil = $this->db->query("SELECT id_book_invoice, FORMAT(total,2) AS total, FORMAT(discount,2) AS discount, FORMAT(dp,2) AS dp, $dp_cbd AS dp_cbd, FORMAT(retur,2) AS retur, FORMAT(twot,2) AS twot, FORMAT(vat,2) AS vat, FORMAT(grand_total,2) AS grand_total
       FROM tbl_invoice_pot
       WHERE id_book_invoice = '$id' ");
    return $hasil->result_array();
}


function report_invoice($id)
{
    $hasil = $this->db->query("SELECT distinct a.no_invoice, b.Supplier AS customer,
      IFNULL(b.alamat, '-') alamat, IFNULL(b.Phone, '-') AS phone, IFNULL(b.Email, '-') AS email,
      DATE_FORMAT(f.sj_date,'%d-%m-%Y') AS tgl_inv, f.sj_date AS sj_date, a.profit_center, UPPER(c.type) AS type, a.shipp, d.type AS type_top, d.top,
      e.no_rek, e.nama_bank, e.v_bankaddress, e.curr, v_swiftcode
      FROM tbl_book_invoice AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN
      tbl_master_top AS d ON a.id_top = d.id  INNER JOIN
      masterbank AS e ON a.id_bank = e.id  INNER join
      tbl_invoice_detail as f on a.id=f.id_book_invoice
      WHERE a.id = '$id' ");
    return $hasil->row_array();
}

function report_invoice_detail($id)
{
    $hasil = $this->db->query("SELECT styleno, product_group, product_item, color, size, qty, format(round(unit_price,3),3) unit_price, disc, FORMAT(total_price, 2) AS total_price, uom, curr, id_bppb
       FROM tbl_invoice_detail
       WHERE id_book_invoice = '$id' ORDER BY id_bppb asc ");
    return $hasil->result_array();
}

function report_invoice_pot($id)
{
    // Kolom dp_cbd (Advance) baru ada setelah migrations/20261017b -
    // selama belum dijalankan nilainya dikirim nol supaya cetakannya jalan.
    $adv = $this->kolom_ada('tbl_invoice_pot', 'dp_cbd') ? 'FORMAT(dp_cbd, 2)' : "'0.00'";
    $hasil = $this->db->query("SELECT id, id_book_invoice, FORMAT(total, 2) AS total, FORMAT(discount, 2) AS discount, FORMAT(dp, 2) AS dp, $adv AS dp_cbd, 
      FORMAT(retur, 2) AS retur, FORMAT(twot, 2) AS twot, FORMAT(vat, 2) AS vat, FORMAT(grand_total, 2) AS grand_total 
      FROM tbl_invoice_pot 
      WHERE id_book_invoice = '$id' ");
    return $hasil->row_array();
}

function group_bppb_number($id)
{
    $hasil = $this->db->query("SELECT DISTINCT shipp_number as bppb_number
       FROM tbl_invoice_detail
       WHERE id_book_invoice = '$id' ");
    return $hasil->result_array();
}

function group_so_number($id)
{
    $hasil = $this->db->query("SELECT DISTINCT so_number
       FROM tbl_invoice_detail
       WHERE id_book_invoice = '$id' ");
    return $hasil->result_array();
}

function group_curr($id)
{
    $hasil = $this->db->query("SELECT DISTINCT curr
       FROM tbl_invoice_detail
       WHERE id_book_invoice = '$id' ");
    return $hasil->row_array();
}

function load_bank()
{
    $hasil = $this->db->query("SELECT id, kode_bank, nama_bank, curr, no_rek, nama_rek, id_coa, v_company, 
      v_companyaddress, v_branch, v_bankaddress, v_swiftcode
      FROM masterbank ");
    return $hasil->result_array();
}
    //ubah september
function load_ppn()
{
    $hasil = $this->db->query("SELECT idtax, kriteria, percentage, GROUP_CONCAT(kriteria,' (',percentage,'%)') as kriteria2 from mtax where category_tax = 'PPN'  GROUP BY idtax ");
    return $hasil->result_array();
}


function cari_bank($id)
{
    $hasil = $this->db->query("SELECT id, kode_bank, nama_bank, curr, no_rek, nama_rek, id_coa, v_company, 
      v_companyaddress, v_branch, v_bankaddress, v_swiftcode
      FROM masterbank WHERE id = '$id' ");
    return $hasil->row_array();
}

function cari_invoice_post($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    if ($profit_center == 'ALL') {
        $where = '';
    }else{
        $where = "and a.profit_center = '$profit_center'";
    }
    $hasil = $this->db->query("SELECT DISTINCT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer , CONCAT(e.curr, ' ', FORMAT(grand_total,2)) total
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type left JOIN
      tbl_invoice_detail as e on a.id=e.id_book_invoice left JOIN
      tbl_invoice_pot as f on a.id=f.id_book_invoice 
      WHERE a.status = 'POST' AND e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' $where ORDER BY a.id asc");
    return $hasil->result_array();
        //
        //With Duedate Query
        //
        // $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
        //                                   DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS tanggal, DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d') AS tanggal_kontrabon, 
        //                                   d.top, CASE WHEN e.status = 'DONE' THEN DATE_ADD(DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d'), INTERVAL d.top DAY) 
        //                                   ELSE DATE_ADD(DATE_FORMAT(a.tgl_inv, '%Y-%m-%d'), INTERVAL d.top DAY) END AS duedate,
        //                                   c.type, a.status, a.id AS id_inv, e.id_invoice AS id_inv_dd, e.status AS status_duedate
        //                            FROM  tbl_book_invoice AS a INNER JOIN 
        //                                   mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                   tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
        //                                   tbl_master_top AS d ON a.id_top = d.id LEFT JOIN
        //                                   tbl_duedate AS e ON a.id = e.id_invoice
        //                            WHERE a.status = 'POST' AND a.tgl_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' ");
        // return $hasil->result_array();
}


    //ubah september
/**
 * Proforma Invoice yang menunggu First Approval - semua jenis.
 *
 * DP & CBD sudah jadi bagian Proforma Invoice, jadi approval-nya pun satu
 * layar. Nilainya ikut jenisnya: DP/CBD memakai nilai DP-nya, bukan total
 * proformanya - itu yang benar-benar ditagih lebih dulu.
 */
function cari_proforma_invoice_post($dt_dari_inv, $dt_sampai_inv)
{
    $tipe  = $this->_sql_tipe_pi('a');
    $nilai = $this->_sql_nilai_dp('a');
    $hasil = $this->db->query("
        SELECT a.id, a.no_proforma_invoice AS no_pi,
               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi,
               b.supplier AS customer, a.shipp, a.peb, c.type, a.status,
               a.no_faktur_pajak,
               FORMAT(IF($tipe IN ('DP','CBD'), $nilai, a.total), 2) AS amount,
               $tipe AS type_pi
          FROM tbl_invoice_proforma AS a
    INNER JOIN mastersupplier AS b ON a.id_customer = b.Id_Supplier
    INNER JOIN tbl_type AS c ON a.id_type = c.id_type
    INNER JOIN tbl_invoice_proforma_detail_so AS d
            ON a.no_proforma_invoice = d.no_invoice_proforma
         WHERE a.status = 'POST' AND a.tgl_proforma_inv BETWEEN ? AND ?
      GROUP BY a.no_proforma_invoice
    ", array($dt_dari_inv, $dt_sampai_inv));
    return $hasil->result_array();
}

    //ubah september
function cari_debitnote_post($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    if ($profit_center == 'ALL') {
        $where = '';
    }else{
        $where = "and a.profit_center = '$profit_center'";
    }

    $hasil = $this->db->query("SELECT a.id,a.no_dn,a.tgl_dn,b.Supplier,a.attn,a.from_curr,a.to_curr,a.amount,a.eqv_curr,a.status from tbl_debitnote_h a INNER JOIN mastersupplier b on b.Id_Supplier = a.customer
       WHERE a.status = 'POST' AND a.tgl_dn BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' $where
       GROUP BY a.no_dn");
    return $hasil->result_array();
}


function cari_invoice_second_approv($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    if ($profit_center == 'ALL') {
        $where = '';
    } else {
        $where = "and a.profit_center = '$profit_center'";
    }
    // Satu baris = satu invoice. Dulu memakai DISTINCT tanpa GROUP BY, jadi
    // invoice yang baris SJ-nya beda tanggal muncul berkali-kali di daftar
    // approval. Tanggalnya diambil yang paling awal - sama dengan tanggal yang
    // tercetak di invoice-nya (lihat inv_detail_header).
    $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(MAX(b.supplier)) AS customer,
      a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(MIN(e.sj_date), '%Y-%m-%d') AS inv_date, MAX(c.type) AS type, a.status, a.id,
      MAX(c.id_type) AS id_type, MAX(b.Id_Supplier) AS id_customer,
      CONCAT(MAX(e.curr), ' ', FORMAT(MAX(f.grand_total), 2)) total
      FROM tbl_book_invoice AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN
      tbl_type AS c ON a.id_type = c.id_type LEFT JOIN
      tbl_invoice_detail AS e ON a.id = e.id_book_invoice LEFT JOIN
      tbl_invoice_pot AS f ON a.id = f.id_book_invoice
      WHERE a.status = 'FIRST APPROVED' AND e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' $where
      GROUP BY a.id ORDER BY a.id ASC");
    // jml_dokumen dipakai penanda "belum ada supporting document" di halaman
    // Second Approval - sesudah approval kedua lampirannya tidak bisa ditambah
    // lagi, jadi di situ peringatannya paling berguna.
    return $this->inv_lengkapi_jml_dokumen($hasil->result_array());
}

/** Proforma Invoice yang menunggu Second Approval - semua jenis. */
function cari_proforma_invoice_second_approv($dt_dari_inv, $dt_sampai_inv)
{
    $tipe  = $this->_sql_tipe_pi('a');
    $nilai = $this->_sql_nilai_dp('a');
    $hasil = $this->db->query("
        SELECT a.id, a.no_proforma_invoice AS no_pi,
               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi,
               b.supplier AS customer, a.shipp, a.peb, c.type, a.status,
               a.no_faktur_pajak,
               FORMAT(IF($tipe IN ('DP','CBD'), $nilai, a.total), 2) AS amount,
               $tipe AS type_pi
          FROM tbl_invoice_proforma AS a
    INNER JOIN mastersupplier AS b ON a.id_customer = b.Id_Supplier
    INNER JOIN tbl_type AS c ON a.id_type = c.id_type
    INNER JOIN tbl_invoice_proforma_detail_so AS d
            ON a.no_proforma_invoice = d.no_invoice_proforma
         WHERE a.status = 'FIRST APPROVED' AND a.tgl_proforma_inv BETWEEN ? AND ?
      GROUP BY a.no_proforma_invoice
    ", array($dt_dari_inv, $dt_sampai_inv));
    return $hasil->result_array();
}

function cari_debitnote_second_approv($dt_dari_inv, $dt_sampai_inv, $profit_center)
{
    if ($profit_center == 'ALL') {
        $where = '';
    } else {
        $where = "and a.profit_center = '$profit_center'";
    }
    $hasil = $this->db->query("SELECT a.id, a.no_dn, a.tgl_dn, b.Supplier, a.attn, a.from_curr, a.to_curr, a.amount, a.eqv_curr, a.status
      FROM tbl_debitnote_h a INNER JOIN mastersupplier b ON b.Id_Supplier = a.customer
      WHERE a.status = 'FIRST APPROVED' AND a.tgl_dn BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' $where
      GROUP BY a.no_dn");
    // jml_dokumen dipakai penanda "belum ada supporting document" di halaman approval
    return $this->dn_lengkapi_jml_dokumen($hasil->result_array());
}

function cari_invoice_appv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT DISTINCT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type left JOIN
      tbl_invoice_detail as e on a.id=e.id_book_invoice 
      WHERE a.status = 'APPROVED' AND e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' ORDER BY a.id asc");
    return $hasil->result_array();
        //
        //With Duedate Query
        //
        // $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
        //                                   DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS tanggal, DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d') AS tanggal_kontrabon, 
        //                                   d.top, CASE WHEN e.status = 'DONE' THEN DATE_ADD(DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d'), INTERVAL d.top DAY) 
        //                                   ELSE DATE_ADD(DATE_FORMAT(a.tgl_inv, '%Y-%m-%d'), INTERVAL d.top DAY) END AS duedate,
        //                                   c.type, a.status, a.id AS id_inv, e.id_invoice AS id_inv_dd, e.status AS status_duedate
        //                            FROM  tbl_book_invoice AS a INNER JOIN 
        //                                   mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                   tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
        //                                   tbl_master_top AS d ON a.id_top = d.id LEFT JOIN
        //                                   tbl_duedate AS e ON a.id = e.id_invoice
        //                            WHERE a.status = 'POST' AND a.tgl_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' ");
        // return $hasil->result_array();
}

function approve_invoice($id, $created_by, $created_date)
{
    $hasil = $this->db->query("UPDATE tbl_book_invoice SET status = 'FIRST APPROVED', first_approve_by = '$created_by', first_approve_date = '$created_date' WHERE id = '$id' ");

return $hasil;
}

/**
 * Cabut first approval - invoicenya kembali menunggu di layar First Approval.
 *
 * Isinya tidak disentuh sama sekali: baris, potongan, dan penanda SJ-nya tetap
 * seperti semula, cuma persetujuannya yang dilepas. Jejak approval kedua ikut
 * dikosongkan supaya tidak ada sisa nama penyetuju di invoice yang belum
 * disetujui siapa pun.
 *
 * Dibatasi ke FIRST APPROVED: yang sudah SECOND APPROVED jurnalnya sudah
 * terbentuk, dan menurunkannya begitu saja meninggalkan jurnal tanpa invoice -
 * itu urusan Reverse Document.
 */
function batal_first_approve($id)
{
    $this->db->query("UPDATE tbl_book_invoice
                         SET status = 'POST', first_approve_by = NULL, first_approve_date = NULL,
                             second_approve_by = NULL, second_approve_date = NULL
                       WHERE id = ? AND status = 'FIRST APPROVED'", array((int) $id));
    return $this->db->affected_rows() > 0;
}

    //ubah september
/**
 * First Approve sebuah Proforma Invoice - semua jenis, termasuk DP & CBD.
 *
 * Cuma yang masih POST. Mengembalikan TRUE kalau barisnya benar berubah,
 * jadi layarnya bisa bilang apa adanya - approve ulang bukan keberhasilan.
 */
function approve_profinvoice($id)
{
    $this->db->query("UPDATE tbl_invoice_proforma SET status = 'FIRST APPROVED'
                       WHERE id = ? AND status = 'POST'", array($id));
    return $this->db->affected_rows() > 0;
}

    //ubah september
// Hanya DN yang masih POST yang bisa di-first approve. DN yang sudah Cancel
// tidak boleh hidup lagi - Memo & Req DN-nya sudah dilepas waktu cancel dan
// mungkin sudah dipakai DN lain. Mengembalikan true kalau barisnya benar berubah.
function approve_debitnote($id)
{
    $this->db->query("UPDATE tbl_debitnote_h SET status = 'FIRST APPROVED' WHERE id = ? AND status = 'POST'", array($id));
    return $this->db->affected_rows() > 0;
}


    /**
     * Kolom tbl_list_journal, urut sama dengan SELECT di sql_jurnal_*().
     * Dipakai bareng oleh approve (INSERT) dan pratinjau jurnal (SELECT saja).
     */
    /**
     * Jurnal yang AKAN terbentuk kalau invoice ini di-approve kedua.
     *
     * Dipakai layar Second Approval (tab Journal di modal detail): yang
     * dijalankan SELECT yang sama persis dengan yang dipakai approve, cuma
     * tanpa INSERT - jadi yang dilihat pemeriksa benar-benar jurnal yang akan
     * ditulis, termasuk kalau hasilnya kosong (COA-nya belum cocok di
     * mastercoa_v2, dan approve-nya nanti pasti gagal).
     *
     * Baris komisi penjualan dari service charge ikut ditampilkan di belakang.
     */
    function jurnal_pratinjau($id)
    {
        $id  = (int) $id;
        $inv = $id ? $this->db->query("
            SELECT profit_center, tgl_inv FROM tbl_book_invoice WHERE id = ? LIMIT 1
        ", array($id))->row_array() : null;
        if (!$inv) {
            return array();
        }

        // Dua kolom ini cuma mengisi approve_by/approve_date di baris jurnal -
        // untuk pratinjau tidak dipakai, jadi dikosongkan.
        $created_by   = '';
        $created_date = '';

        $pc = (string) $inv['profit_center'];
        if ($pc === 'NAK' && $inv['tgl_inv'] >= '2026-08-01') {
            $sql = $this->sql_jurnal_nak_baru($id, $created_by, $created_date);
        } elseif ($pc === 'NAK') {
            $sql = $this->sql_jurnal_nak_lama($id, $created_by, $created_date);
        } else {
            $sql = $this->sql_jurnal_nag($id, $created_by, $created_date);
        }

        // Pratinjau tidak boleh menghentikan halaman kalau query-nya bermasalah.
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $hasil = $this->db->query($sql);
        $this->db->db_debug = $debug;

        $baris = ($hasil && is_object($hasil)) ? $hasil->result_array() : array();

        $rapi = array();
        foreach ($baris as $b) {
            $rapi[] = array(
                'no_coa'     => isset($b['no_coa']) ? $b['no_coa'] : '',
                'nama_coa'   => isset($b['nama_coa']) ? $b['nama_coa'] : '',
                'no_cc'      => isset($b['no_cc']) ? $b['no_cc'] : '',
                'nama_cc'    => isset($b['nama_cc']) ? $b['nama_cc'] : '',
                'keterangan' => isset($b['keterangan']) ? $b['keterangan'] : '',
                'curr'       => isset($b['curr']) ? $b['curr'] : '',
                'rate'       => isset($b['rate']) ? (float) $b['rate'] : 1,
                'debit'      => isset($b['debit']) ? (float) $b['debit'] : 0,
                'credit'     => isset($b['credit']) ? (float) $b['credit'] : 0,
                'debit_idr'  => isset($b['debit_idr']) ? (float) $b['debit_idr'] : 0,
                'credit_idr' => isset($b['credit_idr']) ? (float) $b['credit_idr'] : 0,
                'sumber'     => 'invoice',
            );
        }

        // Komisi penjualan dari service charge - cuma garment.
        if ($pc !== 'NAK') {
            $sc = $this->service_charge_invoice($id);
            if ($sc > 0) {
                $curr = $rapi ? $rapi[0]['curr'] : '';
                $rate = $rapi ? $rapi[0]['rate'] : 1;

                // Keterangan & cost center-nya dibuat dari sumber yang sama
                // dengan jurnal aslinya, jadi yang dilihat pemeriksa persis
                // yang akan ditulis nanti.
                $k = $this->db->query("
                    SELECT " . $this->ket_komisi_sql($id) . " AS ket
                      FROM tbl_book_invoice a
                INNER JOIN mastersupplier ms ON ms.id_supplier = a.id_customer
                     WHERE a.id = ? LIMIT 1
                ", array($id));
                $k = ($k && is_object($k)) ? $k->row_array() : array();
                $ket = $k ? $k['ket'] : 'KOMISI PENJUALAN';
                $cc  = $this->cost_center_beban($pc);
                $rapi[] = array('no_coa' => '6.14.03', 'nama_coa' => 'BEBAN KOMISI PENJUALAN',
                    'no_cc' => $cc[0], 'nama_cc' => $cc[1],
                    'keterangan' => $ket, 'curr' => $curr, 'rate' => $rate,
                    'debit' => $sc, 'credit' => 0,
                    'debit_idr' => $sc * $rate, 'credit_idr' => 0, 'sumber' => 'service_charge');
                $rapi[] = array('no_coa' => '2.51.71',
                    'nama_coa' => 'BIAYA YANG MASIH HARUS DIBAYAR - KOMISI PENJUALAN',
                    'no_cc' => '-', 'nama_cc' => '-',
                    'keterangan' => $ket, 'curr' => $curr, 'rate' => $rate,
                    'debit' => 0, 'credit' => $sc,
                    'debit_idr' => 0, 'credit_idr' => $sc * $rate, 'sumber' => 'service_charge');
            }
        }

        return $rapi;
    }

    /**
     * Satu blok SELECT di dalam query jurnal, dikenali dari potongan isinya.
     *
     * Tiap blok ditulis satu baris penuh, jadi batasnya baris itu sendiri.
     *
     * @return array|null array(posisi, panjang)
     */
    private function _jurnal_blok($sql, $tanda)
    {
        $pos = strpos($sql, $tanda);
        if ($pos === FALSE) { return NULL; }
        $awal = strrpos(substr($sql, 0, $pos), "\n");
        $awal = $awal === FALSE ? 0 : $awal + 1;
        $akhir = strpos($sql, "\n", $pos);
        if ($akhir === FALSE) { $akhir = strlen($sql); }
        return array($awal, $akhir - $awal);
    }

    /**
     * Baris jurnal uang muka: Advance ikut dicatat, dan piutangnya dipajang
     * penuh lalu dikredit balik.
     *
     * Hasilnya sama dengan contoh dari tim AR:
     *
     *   PIUTANG USAHA            debit   <seluruh tagihan sebelum uang muka>
     *   PENJUALAN                        credit  <nilai penjualan>
     *   UANG MUKA PENJUALAN      debit   <uang muka yang dipakai>
     *   PIUTANG USAHA                    credit  <uang muka yang dipakai>
     *
     * Saldo tiap COA sama saja dengan cara lama (piutang langsung dicatat
     * bersih), tapi jejak piutangnya kelihatan - dan kalau uang mukanya
     * menutup seluruh tagihan, baris piutangnya tidak hilang sama sekali.
     *
     * Blok yang sudah ada DIGANDAKAN lalu nilainya ditukar, jadi COA, join,
     * keterangan & kursnya dijamin sama dengan baris aslinya.
     *
     * Kolom dp_cbd baru ada setelah migrations/20261017b. Selama belum
     * dijalankan, jurnalnya tetap seperti semula - bukan error.
     */
    const COA_SELISIH_KURS = '8.52.01';
    const NAMA_SELISIH_KURS = 'LABA / (RUGI) SELISIH KURS SUDAH TEREALISASI';

    /**
     * Cost center baris selisih kurs. 8.52.01 akun laba / rugi, dan tiap akun
     * laba rugi WAJIB punya cost center - tanpa itu bebannya tidak terbagi ke
     * departemen mana pun. Selisih kurs ditanggung Finance:
     *
     *   NAG -> DEP06SUB001    FINANCE, ACCOUNTING & TAX
     *   NAK -> DEPNK09SUB001  FINANCE, ACCOUNTING & TAX
     *
     * Susunannya sama dengan cost_center_beban() untuk komisi penjualan,
     * departemennya saja yang berbeda (komisi ke Marketing).
     */
    const CC_SELISIH_KURS_NAG = 'DEP06SUB001';
    const CC_SELISIH_KURS_NAK = 'DEPNK09SUB001';
    const NAMA_CC_SELISIH_KURS = 'FINANCE, ACCOUNTING & TAX';

    /**
     * Potongan SQL cost center baris selisih kurs - no_cc & nama_cc sekaligus.
     *
     * Dipilih di dalam SQL, bukan dibaca dulu lewat PHP, supaya nilainya ikut
     * profit center baris yang sedang ditulis tanpa query tambahan sekadar
     * untuk tahu NAG atau NAK.
     */
    private function _sql_cc_selisih_kurs()
    {
        return "IF(UPPER(TRIM(a.profit_center)) = 'NAK', '" . self::CC_SELISIH_KURS_NAK
             . "', '" . self::CC_SELISIH_KURS_NAG . "') no_cc, '"
             . self::NAMA_CC_SELISIH_KURS . "' nama_cc";
    }

    /**
     * Nilai RUPIAH uang muka yang dipakai sebuah invoice, menurut kurs BM-nya.
     *
     * Uang muka valas masuk ke buku dengan kurs tanggal BM / GM-nya, dan nilai
     * rupiah ITU yang menempel di COA uang mukanya. Waktu dipakai memotong
     * invoice, piutangnya dikredit dengan kurs invoice. Bedanya laba / rugi
     * selisih kurs yang sudah terealisasi - lihat _jurnal_tambah_advance().
     *
     * Dikembalikan NULL kalau nilainya TIDAK bisa dipastikan; jurnalnya lalu
     * dibiarkan persis seperti sebelum aturan ini ada. Itu terjadi kalau:
     *
     *   - invoicenya rupiah (tidak mungkin ada selisih kurs),
     *   - invoicenya tidak memakai Advance sama sekali,
     *   - pemakaian uang mukanya tidak tercatat per dokumen (invoice lama,
     *     sebelum tbl_invoice_proforma_alokasi ada),
     *   - catatannya tidak menjelaskan seluruh Advance-nya, atau
     *   - ada satu saja uang muka yang kursnya tidak ketemu.
     *
     * Semuanya sengaja: lebih baik jurnalnya seperti semula daripada separuh
     * benar - yang separuh benar tidak kelihatan salahnya.
     *
     * @return float|null nilai rupiahnya
     */
    private function _kurs_uang_muka_invoice($id)
    {
        $id = (int) $id;
        if ($id < 1
            || !$this->db->table_exists('tbl_invoice_proforma_alokasi')
            || !$this->db->table_exists('tbl_invoice_detail')
            || !$this->db->table_exists('tbl_invoice_pot')
            || !$this->kolom_ada('tbl_invoice_pot', 'dp_cbd')) {
            return NULL;
        }

        $c = $this->db->query(
            "SELECT UPPER(TRIM(IFNULL(MAX(curr), ''))) AS curr
               FROM tbl_invoice_detail WHERE id_book_invoice = ?",
            array($id)
        )->row_array();
        $curr = isset($c['curr']) ? (string) $c['curr'] : '';
        if ($curr === '' || $curr === 'IDR') {
            return NULL;
        }

        $p = $this->db->query(
            "SELECT IFNULL(SUM(dp_cbd), 0) AS dp_cbd FROM tbl_invoice_pot
              WHERE id_book_invoice = ?",
            array($id)
        )->row_array();
        $dp_cbd = round((float) (isset($p['dp_cbd']) ? $p['dp_cbd'] : 0), 4);
        if ($dp_cbd <= 0) {
            return NULL;
        }

        $kurs = $this->_sql_kurs_uang_muka();
        $a = $this->db->query("
            SELECT IFNULL(SUM(pa.amount), 0) AS jumlah,
                   IFNULL(SUM(IF(IFNULL(kp.rate, 0) > 0, pa.amount, 0)), 0) AS ketahuan,
                   IFNULL(SUM(pa.amount * IFNULL(NULLIF(kp.rate, 0), 0)), 0) AS rupiah
              FROM tbl_invoice_proforma_alokasi AS pa
         LEFT JOIN $kurs AS kp ON kp.no_pi = pa.no_proforma_invoice
             WHERE pa.id_book_invoice = ?
        ", array($id))->row_array();
        if (!$a) {
            return NULL;
        }

        $jumlah = round((float) $a['jumlah'], 4);
        if ($jumlah <= 0 || abs($jumlah - $dp_cbd) > 0.01) {
            return NULL;
        }
        if (abs(round((float) $a['ketahuan'], 4) - $jumlah) > 0.01) {
            return NULL;
        }

        return round((float) $a['rupiah'], 2);
    }

    private function _jurnal_tambah_advance($id, $sql)
    {
        if (!$this->kolom_ada('tbl_invoice_pot', 'dp_cbd')) {
            return $sql;
        }

        /* ---- 1. uang muka: baris DP digandakan untuk Advance ---- */
        $tanda_dp = 'dp debit, 0 credit, (dp * COALESCE(rate,1)) debit_idr';
        $p = $this->_jurnal_blok($sql, $tanda_dp);
        if ($p === NULL) {
            return $sql;
        }
        $blok_dp = substr($sql, $p[0], $p[1]);
        $blok_adv = str_replace(
            array($tanda_dp, 'ip.dp, ip.retur'),
            array('dp_cbd debit, 0 credit, (dp_cbd * COALESCE(rate,1)) debit_idr',
                  'ip.dp, ip.dp_cbd, ip.retur'),
            $blok_dp
        );

        /* ---- 1b. selisih kurs uang muka: COA 8.52.01 ----
         *
         * Cuma untuk invoice valas yang Advance-nya memang tercatat per
         * dokumen. Dua hal terjadi sekaligus, dan keduanya perlu supaya
         * jurnalnya tetap seimbang dalam rupiah:
         *
         *   a. barisnya uang muka dinilai dengan kurs BM-nya, bukan kurs
         *      invoice - supaya saldo COA uang mukanya benar-benar nol lagi;
         *   b. bedanya ditaruh di 8.52.01, laba di kredit & rugi di debit.
         *
         * 8.52.01 akun laba rugi, jadi barisnya WAJIB bercost center -
         * lihat _sql_cc_selisih_kurs().
         *
         *   selisih = uang muka x kurs BM  -  uang muka x kurs invoice
         *
         * Barisnya ditulis dalam RUPIAH (kurs 1): selisih kurs memang tidak
         * punya nilai dolar. Nol tidak ikut tertulis - penyaring
         * "debit > 0 OR credit > 0" di ujung query-nya yang membuangnya.
         */
        $blok_kurs = '';
        $um_idr = $this->_kurs_uang_muka_invoice($id);
        if ($um_idr !== NULL) {
            $rp = number_format($um_idr, 2, '.', '');
            $kurs_um = 'IF(dp_cbd <> 0, ' . $rp . ' / dp_cbd, COALESCE(rate,1))';
            $nilai_lama = 'dp_cbd debit, 0 credit, (dp_cbd * COALESCE(rate,1)) debit_idr';
            $nilai_baru = 'dp_cbd debit, 0 credit, ' . $rp . ' debit_idr';

            $blok_adv = str_replace(
                array('a.curr, COALESCE(rate,1) rate,', $nilai_lama),
                array('a.curr, ' . $kurs_um . ' rate,', $nilai_baru),
                $blok_adv
            );

            $selisih = '(' . $rp . ' - (dp_cbd * COALESCE(rate,1)))';
            $laba = 'GREATEST(' . $selisih . ', 0)';
            $rugi = 'GREATEST(-1 * ' . $selisih . ', 0)';
            $blok_kurs = str_replace(
                array("'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc",
                      'a.curr, ' . $kurs_um . ' rate,',
                      $nilai_baru . ', 0 credit_idr',
                      "'APPROVED' status, a.keterangan,"),
                array("'Invoice' type_journal, '" . self::COA_SELISIH_KURS . "' no_coa, '"
                      . self::NAMA_SELISIH_KURS . "' nama_coa, " . $this->_sql_cc_selisih_kurs(),
                      "'IDR' curr, 1 rate,",
                      "$rugi debit, $laba credit, $rugi debit_idr, $laba credit_idr",
                      "'APPROVED' status, CONCAT('SELISIH KURS UANG MUKA ', a.no_invoice),"),
                $blok_adv
            );

            // Penjaga: kalau bentuk query-nya ternyata lain dan penggantinya
            // tidak kena, blok ini masih salinan persis baris uang mukanya -
            // kalau ikut ditulis, uang mukanya tercatat DUA KALI. Lebih baik
            // tidak ada baris selisih kurs daripada jurnal yang dobel.
            if (strpos($blok_kurs, self::COA_SELISIH_KURS) === FALSE) {
                $blok_kurs = '';
            }
        }

        $sql = substr($sql, 0, $p[0] + $p[1]) . "\n        UNION\n" . $blok_adv
             . ($blok_kurs === '' ? '' : "\n        UNION\n" . $blok_kurs)
             . substr($sql, $p[0] + $p[1]);

        /* ---- 2. piutangnya penuh, lalu dikredit balik ---- */
        $tanda_piutang = 'grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr';
        $q = $this->_jurnal_blok($sql, $tanda_piutang);
        if ($q === NULL) {
            return $sql;   // bentuknya lain - biarkan apa adanya
        }
        $blok_piutang = substr($sql, $q[0], $q[1]);

        // Nilai penuhnya: yang ditagih + uang muka yang memotongnya.
        $penuh = '(grand_total + dp + dp_cbd) debit, 0 credit,'
               . ' ((grand_total + dp + dp_cbd) * COALESCE(rate,1)) debit_idr, 0 credit_idr';
        $gross = str_replace(
            array($tanda_piutang, 'ip.dp, ip.retur'),
            array($penuh, 'ip.dp, ip.dp_cbd, ip.retur'),
            $blok_piutang
        );

        // Blok piutang itu blok PERTAMA, jadi barisnya masih membawa awalan
        // query-nya. Salinannya dimulai dari SELECT-nya saja.
        $salin = $blok_piutang;
        $potong = strpos($salin, 'select a.no_invoice');
        if ($potong !== FALSE) { $salin = substr($salin, $potong); }

        $balik = array();
        foreach (array('dp', 'dp_cbd') as $kolom) {
            $balik[] = str_replace(
                array($tanda_piutang, 'ip.dp, ip.retur'),
                array("0 debit, $kolom credit, 0 debit_idr, ($kolom * COALESCE(rate,1)) credit_idr",
                      'ip.dp, ip.dp_cbd, ip.retur'),
                $salin
            );
        }

        return substr($sql, 0, $q[0]) . $gross
             . "\n        UNION\n" . $balik[0]
             . "\n        UNION\n" . $balik[1]
             . substr($sql, $q[0] + $q[1]);
    }

    const KOLOM_JURNAL = 'no_journal, tgl_journal, type_journal, no_coa, nama_coa, no_costcenter, nama_costcenter, reff_doc, reff_date, faktur_pajak, tgl_faktur_pajak, buyer, no_ws, curr, rate, debit, credit, debit_idr, credit_idr, status, keterangan, create_by, create_date, approve_by, approve_date, cancel_by, cancel_date, created_at, updated_at, profit_center, supplier';

    /**
     * Potongan SQL yang mengunci baris mapping COA ke jenis kain invoice ini.
     *
     * Kunci mapping di mastercoa_v2 dulu cuma empat: shipp_tipe, so_tipe,
     * cus_ctg dan grade. Untuk knitting keempatnya tidak bisa membedakan
     * penjualan kain GREIGE dari kain MATANG - padahal COA-nya beda sendiri
     * (4.14.01 greige vs 4.16.01 matang untuk lokal pihak berelasi, dan
     * seterusnya). Akibatnya semua invoice knitting jatuh ke COA kain matang.
     *
     * Jenis kainnya dibaca dari nomor surat jalan di tbl_invoice_detail: SJ
     * GG/OUT keluar dari gudang greige (gp_out_greige_h), SJ OFC/OUT dari
     * official_out_h alias kain matang. Satu invoice cuma menarik SJ dari satu
     * sumber, tapi sengaja dipakai EXISTS: kalau suatu saat tercampur, baris
     * GG/OUT yang menang - lebih aman jatuh ke greige daripada jurnalnya diam.
     *
     * Baris mapping yang kain_tipe-nya kosong berlaku untuk SEMUA jenis kain.
     * Itu yang membuat NAG, PPN keluaran, DP dan uang muka tidak ikut
     * terpengaruh sama sekali - kolom kain_tipe-nya memang dibiarkan kosong.
     */
    private function _sql_kain_tipe($id)
    {
        $id = (int) $id;

        return " and (b.kain_tipe IS NULL or b.kain_tipe = '' or b.kain_tipe = "
             . "IF(EXISTS(select 1 from tbl_invoice_detail sjkain"
             . " where sjkain.id_book_invoice = $id"
             . " and sjkain.shipp_number like 'GG/OUT%'), 'Greige', 'Matang'))";
    }

    /**
     * Baris jurnal invoice KNITTING lama (tgl_inv sebelum 1 Agustus 2026).
     *
     * SELECT-nya saja (tanpa INSERT) supaya bisa dipakai dua-duanya: waktu
     * approve baris ini ditulis ke tbl_list_journal, dan di layar Second
     * Approval dipakai untuk memperlihatkan jurnal yang AKAN terbentuk.
     */
    private function sql_jurnal_nak_lama($id, $created_by, $created_date)
    {
        $kain_tipe = $this->_sql_kain_tipe($id);
        $inv_pot = 'NAK_pot';
        $inv_credit = 'NAK_credit';

        return $this->_jurnal_tambah_advance($id, "select a.*, a.buyer from (select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '$created_by' approve_by,'$created_date' approve_date,'' cancel_by,'' cancel_date,'' created_at,'' updated_at, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, discount debit, 0 credit, (discount * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_pot%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, dp debit, 0 credit, (dp * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%DP%') b on b.shipp_tipe = a.shipp  LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, total credit, 0 debit_idr, (total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.53.01' no_coa, 'PPN KELUARAN' nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, vat credit, 0 debit_idr, (vat * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, round(ip.total - ipk.total,4) total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, round(ip.grand_total - ipk.grand_total,4) grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN tbl_invoice_pot_knitting ipk on ipk.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, grand_total credit, 0 debit_idr, (grand_total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '$created_by' approve_by,'$created_date' approve_date,'' cancel_by,'' cancel_date,'' created_at,'' updated_at, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, round(ip.grand_total - ipk.grand_total,4) grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN tbl_invoice_pot_knitting ipk on ipk.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr) a where debit > 0 OR credit > 0");
    }

    /**
     * Baris jurnal invoice GARMENT (dan profit center lain selain NAK).
     *
     * SELECT-nya saja (tanpa INSERT) supaya bisa dipakai dua-duanya: waktu
     * approve baris ini ditulis ke tbl_list_journal, dan di layar Second
     * Approval dipakai untuk memperlihatkan jurnal yang AKAN terbentuk.
     */
    private function sql_jurnal_nag($id, $created_by, $created_date)
    {
        $kain_tipe = $this->_sql_kain_tipe($id);
        $inv_pot = 'INV_pot';
        $inv_credit = 'INV_credit';

        return $this->_jurnal_tambah_advance($id, "select a.*, a.buyer from (select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '$created_by' approve_by,'$created_date' approve_date,'' cancel_by,'' cancel_date,'' created_at,'' updated_at, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
        UNION
        select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, discount debit, 0 credit, (discount * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_pot%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
        UNION
        select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, dp debit, 0 credit, (dp * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%DP%') b on b.shipp_tipe = a.shipp  LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
        UNION
        select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, total credit, 0 debit_idr, (total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
        UNION
        select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.53.01' no_coa, 'PPN KELUARAN' nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, vat credit, 0 debit_idr, (vat * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr) a where debit > 0 OR credit > 0");
    }

    /**
     * Baris jurnal invoice KNITTING baru (tgl_inv mulai 1 Agustus 2026).
     *
     * SELECT-nya saja (tanpa INSERT) supaya bisa dipakai dua-duanya: waktu
     * approve baris ini ditulis ke tbl_list_journal, dan di layar Second
     * Approval dipakai untuk memperlihatkan jurnal yang AKAN terbentuk.
     */
    private function sql_jurnal_nak_baru($id, $created_by, $created_date)
    {
        $kain_tipe = $this->_sql_kain_tipe($id);

        return $this->_jurnal_tambah_advance($id, "select a.*, a.buyer from (select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '$created_by' approve_by,'$created_date' approve_date,'' cancel_by,'' cancel_date,'' created_at,'' updated_at, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION ALL
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, discount debit, 0 credit, (discount * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%NAK_pot%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION ALL
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, dp debit, 0 credit, (dp * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%DP%') b on b.shipp_tipe = a.shipp  LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION ALL
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, total credit, 0 debit_idr, (total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%NAK_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
            UNION ALL
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.53.01' no_coa, 'PPN KELUARAN' nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, vat credit, 0 debit_idr, (vat * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','','','', a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr) a where debit > 0 OR credit > 0");
    }

function approve_invoice_second($id, $created_by, $created_date)
{
    $kain_tipe = $this->_sql_kain_tipe($id);

    $hasil = $this->db->query("UPDATE tbl_book_invoice SET status = 'SECOND APPROVED', second_approve_by = '$created_by', second_approve_date = '$created_date' WHERE id = '$id' ");

    $query = $this->db->query("SELECT profit_center, tgl_inv FROM tbl_book_invoice WHERE id = '$id'");
    $row = $query->row();
    $profit_center = $row->profit_center;
    $tgl_inv = $row->tgl_inv;

    // Berapa baris jurnal yang benar-benar tertulis - dipakai controller untuk
    // memutuskan approve-nya jadi atau dibatalkan lagi. Dulu dibaca dari
    // $this->db->affected_rows() SESUDAH method ini selesai, jadi query apa pun
    // yang dijalankan belakangan (mis. jurnal service charge) ikut mengubah
    // angkanya. Sekarang dicatat di sini, tepat sesudah insert jurnalnya.
    $jurnal_rows = 0;

    if ($profit_center == 'NAK' && $tgl_inv >= '2026-08-01') {
        // TODO: isi query jurnal baru khusus profit center NAK untuk invoice dengan tgl_inv >= 2026-08-01
        $this->approve_invoice_second_nak_new($id, $created_by, $created_date);
        $jurnal_rows = $this->db->affected_rows();
    } elseif ($profit_center == 'NAK') {
        $inv_pot = 'NAK_pot';
        $inv_credit = 'NAK_credit';

        $this->db->query("insert into tbl_list_journal (" . self::KOLOM_JURNAL . ") "
            . $this->sql_jurnal_nak_lama($id, $created_by, $created_date));

$this->db->query($this->_jurnal_tambah_advance($id, "insert into sb_list_journal select '', a.* from (select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '$created_by' approve_by,'$created_date' approve_date,'' cancel_by,'' cancel_date, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, discount debit, 0 credit, (discount * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_pot%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, dp debit, 0 credit, (dp * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%DP%') b on b.shipp_tipe = a.shipp  LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, total credit, 0 debit_idr, (total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.53.01' no_coa, 'PPN KELUARAN' nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, vat credit, 0 debit_idr, (vat * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.11.98' no_coa, 'UTANG USAHA PIHAK KETIGA - BENANG KNITTING' nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, round(ip.total - ipk.total,4) total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, round(ip.grand_total - ipk.grand_total,4) grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN tbl_invoice_pot_knitting ipk on ipk.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%$inv_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, grand_total credit, 0 debit_idr, (grand_total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '' approve_by,'' approve_date,'' cancel_by,'' cancel_date, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, round(ip.grand_total - ipk.grand_total,4) grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN tbl_invoice_pot_knitting ipk on ipk.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr) a where debit > 0 OR credit > 0"));

    $jurnal_rows = $this->db->affected_rows();
} else {
    $inv_pot = 'INV_pot';
    $inv_credit = 'INV_credit';

    $this->db->query("insert into tbl_list_journal (" . self::KOLOM_JURNAL . ") "
        . $this->sql_jurnal_nag($id, $created_by, $created_date));
    $jurnal_rows = $this->db->affected_rows();

    // Khusus garment: kalau baris invoice-nya punya service charge, ada dua
    // baris jurnal tambahan (komisi penjualan). Dijalankan SESUDAH jumlah
    // baris jurnal dicatat, jadi tidak ikut mempengaruhi keputusan approve.
    $this->jurnal_service_charge_nag($id, $created_by, $created_date);
}

    // Yang dikembalikan jumlah baris jurnalnya - controller memakainya untuk
    // memutuskan approve-nya jadi atau dibatalkan lagi.
    return $jurnal_rows;
}

/**
 * Nilai service charge satu invoice = jumlah (qty baris x service charge baris).
 *
 * Service charge itu biaya jasa per satuan yang menempel di costing-nya
 * (act_others mattype 'SERVICE CHARGE'), jadi nilainya baru muncul setelah
 * dikalikan qty yang benar-benar ditagih di invoice ini.
 *
 * Angkanya diambil dua arah:
 *   1. tbl_book_invoice_exim_det.service_charge - nilai yang TERKUNCI waktu
 *      booking-nya dibuat di menu Invoice EXIM (lihat migrasi
 *      20260923_invoice_exim_service_charge.sql). Ini yang didahulukan supaya
 *      costing yang diperbaiki belakangan tidak mengubah invoice lama.
 *   2. kalau baris itu tidak punya catatan booking (invoice dibuat lewat Add
 *      SO di AR), nilainya dibaca langsung dari costing-nya - query-nya sama
 *      persis dengan yang dipakai Invoice EXIM waktu mengambil SJ garment.
 *
 * Baris tanpa costing (GK/OUT, GEN/OUT, ...) dan baris knitting tidak punya
 * service charge, jadi ikut terhitung nol.
 */
function service_charge_invoice($id)
{
    $id = (int) $id;
    if (!$id) {
        return 0.0;
    }

    // Nilai dari costing - dipakai kalau booking-nya tidak menyimpan apa-apa.
    $dari_costing = "(SELECT IF(ao.curr = 'IDR', ao.val_idr, ao.val_usd)
                        FROM act_others ao
                       WHERE ao.cost_no = ac.cost_no
                         AND ao.mattype = 'SERVICE CHARGE'
                       LIMIT 1)";

    // Booking dari menu Invoice EXIM belum tentu ada (tabelnya menyusul
    // belakangan), jadi bagian itu cuma dipasang kalau kolomnya memang ada.
    $pakai_booking = $this->db->table_exists('tbl_book_invoice_exim_det')
        && in_array('service_charge', $this->db->list_fields('tbl_book_invoice_exim_det'));

    $nilai  = $pakai_booking ? "COALESCE(bk.service_charge, $dari_costing, 0)" : "COALESCE($dari_costing, 0)";
    $gabung = $pakai_booking
        ? "LEFT JOIN tbl_book_invoice_exim_det bk
                  ON bk.id_book_invoice = det.id_book_invoice AND bk.id_bppb = det.id_bppb"
        : '';

    // Nilai per baris dihitung di subquery dulu, baru dijumlah: MySQL menolak
    // SUM() yang di dalamnya ada subquery ("Invalid use of group function").
    //
    // Kalau tabel costing-nya tidak ada di koneksi ini, query-nya gagal -
    // dan itu tidak boleh membatalkan approve. db_debug dimatikan sebentar
    // supaya CodeIgniter tidak menghentikan halaman, lalu hasilnya diperiksa.
    $debug = $this->db->db_debug;
    $this->db->db_debug = FALSE;
    $hasil = $this->db->query("
        SELECT ROUND(SUM(x.nilai), 2) AS nilai FROM (
            SELECT det.qty * $nilai AS nilai
              FROM tbl_invoice_detail det
              $gabung
              LEFT JOIN bppb b        ON b.id  = det.id_bppb
              LEFT JOIN so_det sd     ON sd.id = b.id_so_det
              LEFT JOIN so s          ON s.id  = sd.id_so
              LEFT JOIN act_costing ac ON ac.id = s.id_cost
             WHERE det.id_book_invoice = ?
        ) x
    ", array($id));
    $this->db->db_debug = $debug;

    if (!$hasil || !is_object($hasil)) {
        return 0.0;
    }
    $baris = $hasil->row_array();

    return $baris ? (float) $baris['nilai'] : 0.0;
}

/**
 * Jurnal tambahan garment: komisi penjualan dari service charge.
 *
 *   6.14.03  BEBAN KOMISI PENJUALAN                               (debit)
 *   2.51.71  BIAYA YANG MASIH HARUS DIBAYAR - KOMISI PENJUALAN    (credit)
 *
 * Nomor COA-nya memang tetap - sama seperti PPN KELUARAN di jurnal invoice,
 * tidak dicari lewat mastercoa_v2. Kepala jurnalnya (nomor, tanggal, buyer,
 * WS, mata uang, rate, pembuat) diambil dari sumber yang sama dengan baris
 * jurnal invoice lainnya, jadi satu invoice tetap satu kesatuan jurnal.
 *
 * Kalau invoice-nya tidak punya service charge, tidak ada jurnal yang ditulis.
 */
/**
 * Cost center untuk COA beban - ikut profit center invoice-nya.
 *
 *   NAG -> DEP11SUB001    MARKETING
 *   NAK -> DEPNK08SUB001  MARKETING
 */
private function cost_center_beban($profit_center)
{
    return strtoupper(trim((string) $profit_center)) === 'NAK'
        ? array('DEPNK08SUB001', 'MARKETING')
        : array('DEP11SUB001', 'MARKETING');
}

/**
 * Keterangan baris komisi penjualan, dalam bentuk potongan SQL:
 *
 *   KOMISI PENJUALAN {type SO} {no invoice} DENGAN QTY {qty} {unit} KE {customer}
 *
 * Dibuat di satu tempat supaya jurnal yang ditulis dan pratinjaunya di layar
 * Second Approval tidak mungkin berbeda. Qty & satuannya dari baris invoice.
 */
private function ket_komisi_sql($id)
{
    $q = $this->db->query("
        SELECT ROUND(SUM(qty), 2) AS qty, MAX(uom) AS uom
          FROM tbl_invoice_detail WHERE id_book_invoice = ?
    ", array((int) $id));
    $q = ($q && is_object($q)) ? $q->row_array() : array();

    $qty = $q ? (float) $q['qty'] : 0;
    // 200 ditulis 200, 200,5 tetap 200.50 - tidak dipaksa dua angka di belakang.
    $teks = (abs($qty - round($qty)) < 0.005)
        ? number_format($qty, 0, '.', ',')
        : number_format($qty, 2, '.', ',');
    $uom = $q ? strtoupper(trim((string) $q['uom'])) : '';

    return "CONCAT('KOMISI PENJUALAN ', a.type_so, ' ', a.no_invoice, ' DENGAN QTY "
        . $this->db->escape_str($teks) . ($uom !== '' && $uom !== '-' ? ' ' . $this->db->escape_str($uom) : '')
        . " KE ', UPPER(ms.supplier))";
}

private function jurnal_service_charge_nag($id, $created_by, $created_date)
{
    $nilai = $this->service_charge_invoice($id);
    if ($nilai <= 0) {
        return 0;
    }

    $id = (int) $id;

    // Jurnal tambahan ini tidak boleh menggagalkan approve-nya: kalau
    // query-nya bermasalah, yang batal cuma baris komisinya.
    $debug = $this->db->db_debug;
    $this->db->db_debug = FALSE;

    // Approve bisa diulang kalau tadi ada yang gagal (tombol "Try Again").
    // Kalau jurnal komisinya sudah ada, tidak ditulis dua kali.
    $sudah = $this->db->query("
        SELECT 1 FROM tbl_list_journal
         WHERE no_coa = '6.14.03'
           AND no_journal = (SELECT no_invoice FROM tbl_book_invoice WHERE id = ?)
         LIMIT 1
    ", array($id));
    $sudah = ($sudah && is_object($sudah)) ? $sudah->row_array() : array();
    if ($sudah) {
        $this->db->db_debug = $debug;
        return 0;
    }

    // COA beban wajib punya cost center - ikut profit center invoice-nya.
    $pc = $this->db->query("SELECT profit_center FROM tbl_book_invoice WHERE id = ? LIMIT 1",
        array($id))->row_array();
    $cc = $this->cost_center_beban($pc ? $pc['profit_center'] : '');

    $kepala = "(select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice,
                       ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center,
                       " . $this->ket_komisi_sql($id) . " keterangan
                  from tbl_book_invoice a
            INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id
            INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer
            INNER JOIN (select doc_number, nama, tanggal_input from tbl_log
                         where activity = 'Create invoice' GROUP BY doc_number) log
                    on log.doc_number = a.no_invoice
                 where a.id = '$id' GROUP BY a.id) a
          LEFT JOIN (select tanggal, curr, rate from masterrate
                      where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c
                 on c.tanggal = a.tgl_invoice and c.curr = a.curr";

    $this->db->query("insert into tbl_list_journal (no_journal, tgl_journal, type_journal, no_coa, nama_coa, no_costcenter, nama_costcenter, reff_doc, reff_date, faktur_pajak, tgl_faktur_pajak, buyer, no_ws, curr, rate, debit, credit, debit_idr, credit_idr, status, keterangan, create_by, create_date, approve_by, approve_date, cancel_by, cancel_date, created_at, updated_at, profit_center, supplier)
        select a.*, a.buyer from (
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '6.14.03' no_coa,
                   'BEBAN KOMISI PENJUALAN' nama_coa, '{$cc[0]}' no_cc, '{$cc[1]}' nama_cc, a.reff_number ref_doc,
                   '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak, a.buyer, a.ws, a.curr,
                   COALESCE(c.rate,1) rate, $nilai debit, 0 credit,
                   ($nilai * COALESCE(c.rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status,
                   a.keterangan, a.nama, a.tanggal_input, '' approve_by, '' approve_date,
                   '' cancel_by, '' cancel_date, '' created_at, '' updated_at, a.profit_center
              from $kepala
            UNION ALL
            select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.51.71' no_coa,
                   'BIAYA YANG MASIH HARUS DIBAYAR - KOMISI PENJUALAN' nama_coa, '-' no_cc, '-' nama_cc,
                   a.reff_number ref_doc, '-' ref_date, '-' faktur_pajak, NULL tgl_faktur_pajak,
                   a.buyer, a.ws, a.curr, COALESCE(c.rate,1) rate, 0 debit, $nilai credit,
                   0 debit_idr, ($nilai * COALESCE(c.rate,1)) credit_idr, 'APPROVED' status,
                   a.keterangan, a.nama, a.tanggal_input, '' approve_by, '' approve_date,
                   '' cancel_by, '' cancel_date, '' created_at, '' updated_at, a.profit_center
              from $kepala
        ) a where debit > 0 OR credit > 0");

    $baris = $this->db->affected_rows();
    $this->db->db_debug = $debug;

    return $baris;
}

function approve_invoice_second_nak_new($id, $created_by, $created_date)
{
    $kain_tipe = $this->_sql_kain_tipe($id);

   $this->db->query("insert into tbl_list_journal (" . self::KOLOM_JURNAL . ") "
       . $this->sql_jurnal_nak_baru($id, $created_by, $created_date));

    $this->db->query($this->_jurnal_tambah_advance($id, " insert into sb_list_journal select '', a.* from (select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, grand_total debit, 0 credit, (grand_total * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '$created_by' approve_by,'$created_date' approve_date,'' cancel_by,'' cancel_date, a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%INV_debit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, discount debit, 0 credit, (discount * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%NAK_pot%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, dp debit, 0 credit, (dp * COALESCE(rate,1)) debit_idr, 0 credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%DP%') b on b.shipp_tipe = a.shipp  LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, no_coa, nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, total credit, 0 debit_idr, (total * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a INNER JOIN (SELECT no_coa, nama_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe from mastercoa_v2 where inv_type like '%NAK_credit%') b on b.shipp_tipe = a.shipp and b.so_tipe LIKE CONCAT('%', a.type_so, '%') and b.cus_ctg LIKE CONCAT('%', a.supplier_ctg, '%') and b.grade LIKE CONCAT('%', a.grade, '%')$kain_tipe LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
    UNION
    select a.no_invoice, a.tgl_invoice, 'Invoice' type_journal, '2.53.01' no_coa, 'PPN KELUARAN' nama_coa, '-' no_cc, '-' nama_cc, reff_number ref_doc, '-' ref_date, a.buyer, a.ws, a.curr, COALESCE(rate,1) rate, 0 debit, vat credit, 0 debit_idr, (vat * COALESCE(rate,1)) credit_idr, 'APPROVED' status, a.keterangan, nama, tanggal_input, '','','','',a.profit_center from (select a.reff_number, a.no_invoice, DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice, ms.supplier buyer, b.ws, b.curr, log.nama, log.tanggal_input, a.profit_center, a.shipp, a.type_so, a.id_customer, IF(a.no_invoice like '%NAG%',RIGHT(c.grade,1),'A') grade, IF(supplier_ctg is null, 'Third', supplier_ctg) supplier_ctg, ip.total, ip.discount, ip.dp, ip.retur, ip.twot, ip.vat, ip.grand_total, CONCAT('PENJUALAN ',a.type_so,' ',a.no_invoice,' KE ',UPPER(ms.supplier)) keterangan from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice = a.id LEFT JOIN bppb c on c.id= b.id_bppb INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN tbl_invoice_pot ip on ip.id_book_invoice = a.id INNER JOIN (select doc_number, nama, tanggal_input from tbl_log where activity = 'Create invoice' GROUP BY doc_number) log on log.doc_number = a.no_invoice LEFT JOIN (select id_supplier, supplier_ctg from tbl_ctg_supplier where status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer where a.id ='$id' GROUP BY a.id) a LEFT JOIN (select tanggal,curr,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) c on c.tanggal = a.tgl_invoice and c.curr = a.curr
   ) a where debit > 0 OR credit > 0"));
}

/**
 * Second Approve - hanya untuk yang SUDAH lewat First Approval.
 *
 * Tanpa syarat itu baris yang masih POST bisa langsung jadi SECOND
 * APPROVED, melompati First Approval.
 */
function approve_profinvoice_second($id)
{
    $this->db->query("UPDATE tbl_invoice_proforma SET status = 'SECOND APPROVED'
                       WHERE id = ? AND status = 'FIRST APPROVED'", array($id));
    return $this->db->affected_rows() > 0;
}

// Second approval hanya untuk DN yang sudah FIRST APPROVED (bukan POST, bukan
// Cancel). Mengembalikan true kalau barisnya benar berubah.
function approve_debitnote_second($id)
{
    $this->db->query("UPDATE tbl_debitnote_h SET status = 'SECOND APPROVED' WHERE id = ? AND status = 'FIRST APPROVED'", array($id));
    return $this->db->affected_rows() > 0;
}

    //DueDate

function get_kode_duedate()
{
    $q = $this->db->query("SELECT MAX(RIGHT(no_duedate, 4)) AS kd_max 
       FROM tbl_duedate
       WHERE YEAR(input_date) = YEAR(CURRENT_DATE()) ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return "AD/NAG/" . date('my') . "/" . $kd;
}

function cari_invoice_duedate($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
        //Old
        // $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number, 
        //                                   DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer, d.top, 
        //                                   DATE_ADD(a.tgl_inv, INTERVAL d.top DAY) AS duedate, e.no_duedate, e.id_invoice
        //                            FROM  tbl_book_invoice AS a INNER JOIN 
        //                                    mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                    tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
        //                                    tbl_master_top AS d ON a.id_top = d.id LEFT JOIN 
        //                                    tbl_duedate AS e ON a.no_duedate = e.no_duedate
        //                             WHERE a.status = 'APPROVED' AND a.tgl_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
        //                                    AND a.id_customer = '$id_customer' AND (ISNULL(a.no_duedate) OR a.no_duedate = '' OR e.status = 'CANCEL')");
        // return $hasil->result_array();

    $hasil = $this->db->query("SELECT DISTINCT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number, 
      DATE_FORMAT(f.sj_date, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer, d.top, 
      DATE_ADD(a.tgl_inv, INTERVAL d.top DAY) AS duedate, e.no_duedate, e.id_invoice
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
      tbl_master_top AS d ON a.id_top = d.id LEFT JOIN 
      tbl_duedate AS e ON a.no_duedate = e.no_duedate left JOIN
      tbl_invoice_detail as f on a.id = f.id_book_invoice
      WHERE a.status = 'APPROVED' AND f.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
      AND a.id_customer = '$id_customer' AND (ISNULL(a.no_duedate) OR a.no_duedate = '' OR e.status = 'CANCEL') group by a.no_invoice ORDER BY a.id asc");
    return $hasil->result_array();
}

function save_duedate($data)
{
    $this->db->insert_batch('tbl_duedate', $data);
    return $this->db->insert_id();
}

function update_duedate_bookinvoice($id_inv, $no_duedate)
{
    $hasil = $this->db->query("UPDATE tbl_book_invoice SET no_duedate  = '$no_duedate' WHERE id = '$id_inv' ");
    return $hasil;
}

function load_duedate_invoice()
{
    $hasil = $this->db->query("SELECT distinct e.id, e.no_duedate, DATE_FORMAT(f.sj_date, '%Y-%m-%d') AS invoice_date, 
      DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d') AS kontrabon_date, d.top, DATE_ADD(DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d'), INTERVAL d.top DAY) AS duedate,
      a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number, c.type,  a.status, e.status
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
      tbl_master_top AS d ON a.id_top = d.id INNER JOIN 
      tbl_duedate AS e ON a.id = e.id_invoice INNER JOIN
      tbl_invoice_detail as f on a.id = f.id_book_invoice
      WHERE a.status = 'APPROVED' ");
    return $hasil->result_array();
}

function cancel_duedate($id)
{
    $hasil = $this->db->query("UPDATE tbl_duedate SET status = 'CANCEL' WHERE id = '$id' ");
    return $hasil;
}

    //Proforma Invoice

/**
 * Profit center yang diakui layar proforma - cuma dua, dan yang tidak
 * dikenali jatuh ke garment.
 *
 * Satu tempat saja: nomor proforma, penanda SO terpakai, dan penyaring
 * uang muka lintas profit center semuanya membacanya dari sini - jadi
 * tidak ada celah "nak" huruf kecil yang lolos di satu jalan saja.
 */
private function _pc_pi($pc)
{
    return strtoupper(trim((string) $pc)) === 'NAK' ? 'NAK' : 'NAG';
}

/**
 * Sudah siap membedakan proforma garment & knitting?
 *
 * FALSE berarti migrations/20261112_proforma_knitting.sql belum
 * dijalankan. Layar MENOLAK menarik SO knitting selama itu: kalau
 * dipaksa, profit center-nya terbuang diam-diam oleh _saring_kolom() dan
 * PI knitting tersimpan sebagai garment - salah buku tanpa kelihatan.
 */
public function pi_profit_center_siap()
{
    return $this->kolom_ada('tbl_invoice_proforma', 'profit_center');
}

/**
 * Profit center sebuah proforma yang sudah tersimpan, menurut NOMORnya.
 *
 * Yang kosong dibaca 'NAG', sama dengan bawaan di seluruh laporan - jadi
 * proforma lama (dan database yang belum dimigrasi) tetap terbaca
 * garment, bukan jadi "bebas milik siapa saja".
 */
public function pi_profit_center($no_pi)
{
    if (!$this->pi_profit_center_siap()) { return 'NAG'; }
    $r = $this->db->query(
        "SELECT profit_center FROM tbl_invoice_proforma
          WHERE no_proforma_invoice = ? LIMIT 1",
        array((string) $no_pi)
    )->row_array();
    return $this->_pc_pi(isset($r['profit_center']) ? $r['profit_center'] : '');
}

/**
 * Nomor proforma berikutnya - bentuknya 0007//E/NAG/1126.
 *
 * Nomor urutnya dihitung PER PROFIT CENTER, sama seperti Debit Note
 * (lihat get_kode_debitnote()): knitting mulai dari 0001 sendiri, tidak
 * menyambung deret garment. Selama kolom profit_center belum ada -
 * migrations/20261112 belum dijalankan - penyaringnya dilepas dan
 * perilakunya sama persis seperti sebelumnya.
 */
function get_kode_proforma_invoice($kode_inv, $pc = 'NAG')
{
    $pc = $this->_pc_pi($pc);
    // Sesudah DP & CBD ikut di tabel ini (migrations/20261016), barisnya
    // harus dikecualikan: nomor PI dan nomor DP/CBD dua deret terpisah,
    // dan nomor DP/CBD punya pengambilnya sendiri.
    $bukan_dp = $this->_pi_satu_tabel()
        ? " AND IFNULL(type_pi, '') NOT IN ('DP', 'CBD')" : '';
    $saring_pc = $this->pi_profit_center_siap()
        ? " AND UPPER(TRIM(IFNULL(NULLIF(TRIM(profit_center), ''), 'NAG'))) = '$pc'" : '';
    $q = $this->db->query("SELECT no_proforma_invoice, MAX(LEFT(no_proforma_invoice, 4)) AS kd_max 
       FROM tbl_invoice_proforma 
       WHERE YEAR(tgl_proforma_inv) = YEAR(CURRENT_DATE()) AND MONTH(tgl_proforma_inv) = MONTH(CURRENT_DATE()) AND STATUS <> 'CANCEL' $bukan_dp $saring_pc ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return $kd . "/$kode_inv/$pc/" . date('my');
}

    //ubah september
/**
 * Sama dengan get_kode_proforma_invoice(), deret DP/CBD-nya sendiri.
 *
 * Tabel DP/CBD itu VIEW ke tbl_invoice_proforma sesudah
 * migrations/20261016, jadi kolom profit_center ikut ada di sini - tapi
 * baru sesudah view-nya dibuat ulang (LANGKAH 4 di
 * migrations/20261112). Sebelum itu penyaringnya dilepas sendiri.
 */
function get_kode_proforma_invoice_cbd($kode_inv, $type, $pc = 'NAG')
{
    $pc = $this->_pc_pi($pc);
    $saring_pc = $this->kolom_ada('tbl_invoice_proforma_dp_cbd', 'profit_center')
        ? " AND UPPER(TRIM(IFNULL(NULLIF(TRIM(profit_center), ''), 'NAG'))) = '$pc'" : '';
    $q = $this->db->query("SELECT no_proforma_invoice, MAX(LEFT(no_proforma_invoice, 4)) AS kd_max 
       FROM tbl_invoice_proforma_dp_cbd 
       WHERE YEAR(tgl_proforma_inv) = YEAR(CURRENT_DATE()) AND MONTH(tgl_proforma_inv) = MONTH(CURRENT_DATE()) AND STATUS <> 'CANCEL' $saring_pc ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    if($type == 'CBD'){
       return $kd . "/C/$kode_inv/$pc/" . date('my'); 
   }elseif($type == 'DP'){
       return $kd . "/D/$kode_inv/$pc/" . date('my'); 
   }else{
    return $kd . "//$kode_inv/$pc/" . date('my');
}
}

    //ubah september
function get_kode_cbd($kode)
{
    $q = $this->db->query("SELECT no_proforma_invoice, MAX(LEFT(no_proforma_invoice, 4)) AS kd_max 
       FROM tbl_invoice_proforma_dp_cbd 
       WHERE YEAR(tgl_proforma_inv) = YEAR(CURRENT_DATE()) AND MONTH(tgl_proforma_inv) = MONTH(CURRENT_DATE()) AND STATUS <> 'CANCEL' ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return $kd . "/$kode//NAG/" . date('my');
}


    //ubah september
/**
 * Baris SO untuk layar Proforma Invoice, DIRINGKAS per SO + produk + harga.
 *
 * Layar lamanya dua tabel: pilih SO dulu, lalu centang satu per satu baris
 * rincinya - satu SO bisa puluhan baris karena dipecah per warna DAN per size
 * (SO/0926/01370: 3 warna x 9 size = 27 centangan untuk satu produk).
 *
 * Di sini barisnya digabung jadi satu per SO + produk + HARGA. Harga ikut jadi
 * kunci karena satu produk bisa berbeda harga antar warna - yang begitu tidak
 * boleh disatukan, kolom Unit Price-nya jadi tidak mewakili apa-apa.
 *
 * Rincian per so_det tetap DIBAWA UTUH di dalam tiap grup ('baris'), dua
 * alasannya:
 *   1. layar bisa membuka grupnya kalau ada warna/size yang perlu dilepas;
 *   2. yang DISIMPAN tetap per so_det - cetakan PDF-nya per warna & size,
 *      jadi bentuk tersimpannya tidak boleh berubah sama sekali.
 *
 * produk_detail dirangkai persis seperti layar lama supaya tulisan di PDF
 * tidak bergeser sehuruf pun.
 *
 * @param string $tipe 'CBD' memakai penanda no_pi_cbd, selain itu no_pi
 */
function so_proforma_grup($dt_dari, $dt_sampai, $id_customer, $tipe = '')
{
    $db_nag = $this->load->database('db_nag', TRUE);
    $kolom_pi = strtoupper(trim((string) $tipe)) === 'CBD' ? 'no_pi_cbd' : 'no_pi';

    $baris = $db_nag->query("
        SELECT a.id AS id_so, a.so_no, DATE_FORMAT(a.so_date, '%Y-%m-%d') AS so_date,
               c.Supplier AS customer,
               IFNULL(NULLIF(TRIM(a.buyerno), ''), '-') AS buyerno,
               a.curr, mp.product_item, d.styleno,
               b.id AS id_sodet, b.color, b.size, b.unit AS uom,
               b.qty,
               -- Harga apa adanya dari SO. Dulu ROUND(...,2) di sini, dan
               -- harga rupiah memang banyak yang berdesimal panjang
               -- (11711.7117117) - dibulatkan, totalnya ikut meleset.
               b.price,
               -- Totalnya pun apa adanya. Yang disimpan penuh; yang muncul
               -- di layar & cetakan saja yang dibulatkan 2 angka - jadi
               -- kalau nanti diminta total apa adanya, datanya sudah ada
               -- dan databasenya tidak perlu diubah lagi.
               b.qty * b.price AS total_price
          FROM so_det AS b
    INNER JOIN so AS a ON b.id_so = a.id
    INNER JOIN act_costing AS d ON a.id_cost = d.id
    INNER JOIN masterproduct AS mp ON d.id_product = mp.id
    INNER JOIN mastersupplier AS c ON c.Id_Supplier = d.id_buyer
         WHERE b.cancel = 'N'
           AND b.$kolom_pi IS NULL
           AND c.tipe_sup = 'C'
           AND c.Id_Supplier = ?
           AND a.so_date BETWEEN ? AND ?
      ORDER BY a.so_no, mp.product_item, d.styleno, b.price, b.color, b.size, b.id
    ", array($id_customer, $dt_dari, $dt_sampai))->result_array();

    $grup = array();
    foreach ($baris as $r) {
        $kunci = $r['id_so'] . '|' . $r['product_item'] . '|' . $r['styleno'] . '|' . $r['price'];

        if (!isset($grup[$kunci])) {
            $grup[$kunci] = array(
                'kunci'        => $kunci,
                'id_so'        => $r['id_so'],
                'so_no'        => $r['so_no'],
                'so_date'      => $r['so_date'],
                'customer'     => $r['customer'],
                'buyerno'      => $r['buyerno'],
                'curr'         => $r['curr'],
                'product_item' => $r['product_item'],
                'styleno'      => $r['styleno'],
                'uom'          => $r['uom'],
                'price'        => (float) $r['price'],
                'qty'          => 0,
                'total_price'  => 0,
                'baris'        => array(),
            );
        }

        $grup[$kunci]['qty'] += (float) $r['qty'];
        $grup[$kunci]['total_price'] += (float) $r['total_price'];
        $grup[$kunci]['baris'][] = array(
            'id_sodet'      => $r['id_sodet'],
            'no_so'         => $r['so_no'],
            'color'         => $r['color'],
            'size'          => $r['size'],
            'uom'           => $r['uom'],
            'curr'          => $r['curr'],
            'qty'           => (float) $r['qty'],
            'price'         => (float) $r['price'],
            'total_price'   => (float) $r['total_price'],
            // Dirangkai sama persis dengan layar lama - ini yang tercetak.
            'produk_detail' => $r['product_item'] . ' ' . $r['styleno']
                             . ' (' . $r['color'] . ',' . $r['size'] . ')',
        );
    }

    return array_values($grup);
}

/**
 * Baris SO KNITTING untuk layar Proforma Invoice.
 *
 * Kembar dari so_proforma_grup(), sumbernya saja yang lain: SO knitting
 * ada di database PostgreSQL aplikasi knitting (sales_orders +
 * detail_so), bukan di MySQL signalbit. Sambungannya sama dengan yang
 * sudah dipakai Create Invoice - lihat cari_so_knitting().
 *
 * BENTUK KEMBALIANNYA SAMA PERSIS dengan so_proforma_grup(), jadi layar
 * & alur simpannya tidak perlu tahu bedanya.
 *
 * Tiga hal yang memang beda, dan sengaja:
 *
 *   1. TIDAK ADA WARNA & SIZE. Detail SO knitting itu per KAIN; warna
 *      baru muncul di barcode waktu barangnya dikirim. Jadi color & size
 *      diisi '-' dan layar memaksa Group By ke PRODUCT - pilihan per
 *      warna/size tidak mewakili apa pun di sini.
 *
 *   2. STYLENO TIDAK ADA. Garment mengambilnya dari act_costing;
 *      knitting tidak punya padanannya di tingkat SO (lab_dip ada di
 *      barcode). Diisi '-'.
 *
 *   3. PENANDA "SUDAH DIPAKAI PI" DIBACA DARI SISI AR, bukan dari
 *      database knitting - lihat _pi_knitting_terpakai().
 *
 * Harga 0 dilewati, sama seperti daftar SJ knitting di Create Invoice
 * ("AND harga <> 0" di cari_sj_knitting): baris tanpa harga tidak bisa
 * ditagih, dan menawarkannya cuma menghasilkan proforma bernilai nol.
 *
 * @param string $tipe 'CBD' = proforma DP/CBD, selain itu PI biasa
 */
/**
 * Kode konsumen knitting milik satu customer - '' kalau belum diisi.
 *
 * Customer di layar AR itu customer GARMENT; SO knitting dicari lewat
 * kode konsumennya, dan pemetaannya satu kolom di master customer. Sama
 * seperti cari_so_knitting().
 *
 * Dipisah jadi penolong sendiri supaya layar bisa membedakan "customer
 * ini belum punya kode knitting" dari "SO-nya memang tidak ada" - dua
 * sebab yang sama-sama berakhir tabel kosong, padahal yang pertama
 * perlu diperbaiki dulu di master customer.
 */
public function pi_knitting_kode_konsumen($id_customer)
{
    $db_nag = $this->load->database('db_nag', TRUE);
    $sup = $db_nag->query(
        "SELECT knitting_code FROM mastersupplier
          WHERE tipe_sup = 'C' AND Id_Supplier = ? LIMIT 1",
        array($id_customer)
    )->row_array();
    return isset($sup['knitting_code']) ? trim((string) $sup['knitting_code']) : '';
}

function so_proforma_grup_knitting($dt_dari, $dt_sampai, $id_customer, $tipe = '')
{
    $db_pgsql = $this->load->database('db_pgsql', TRUE);

    $kode_konsumen = $this->pi_knitting_kode_konsumen($id_customer);
    if ($kode_konsumen === '') { return array(); }

    // QTY-nya satu kolom saja: detail_so.qty. Jangan ditiru dari
    // cari_sj_knitting() - di sana qty dipilih lewat CASE atas tiga kolom
    // satuan yang ditulis TANPA nama tabel, padahal tujuh tabel di-join;
    // ketiganya milik tabel barcode, bukan detail_so. Satuan SO di sini
    // cuma keterangan yang ikut ditampilkan, bukan penentu angkanya.
    //
    // Catatan portabilitas: query ini ditulis dengan yang dimengerti
    // PostgreSQL MAUPUN MySQL - COALESCE bukan IFNULL, tanggalnya tidak
    // diformat di SQL, dan tidak ada ROUND() atas bilangan pecahan
    // (PostgreSQL cuma punya round(numeric, int)). Jadi uji otomatisnya
    // bisa menjalankan fungsi ini apa adanya.
    //
    // status_so dibungkus COALESCE: "status_so <> 'cancel'" sendiri
    // membuang baris yang statusnya NULL, karena NULL <> 'cancel' itu
    // NULL - bukan TRUE.
    // Kegagalan query DILAPORKAN, bukan ditelan. Dengan db_debug menyala,
    // CodeIgniter mencetak halaman error HTML lalu berhenti - dan layar
    // yang menunggu JSON cuma bisa bilang "tidak bisa memuat daftar SO",
    // tanpa pernah menyebut sebabnya. Dimatikan sebentar, lalu pesan
    // aslinya dilempar ke pemanggil.
    $debug_lama = $db_pgsql->db_debug;
    $db_pgsql->db_debug = FALSE;

    $hasil = $db_pgsql->query("
        SELECT a.id AS id_so, a.kode_so AS so_no, a.so_date,
               k.nama_konsumen AS customer,
               COALESCE(NULLIF(TRIM(a.po_buyer), ''), '-') AS buyerno,
               a.currency AS curr,
               f.nama_kain AS product_item,
               e.id AS id_sodet,
               COALESCE(u.nama_unit, '-') AS uom,
               e.qty AS qty,
               e.harga AS price
          FROM detail_so AS e
    INNER JOIN sales_orders AS a    ON a.id = e.sales_order_id
    INNER JOIN master_kain AS f     ON f.id = e.master_kain_id
    INNER JOIN master_konsumen AS k ON k.id = a.konsumen_id
     LEFT JOIN master_unit AS u     ON u.id = e.id_unit_sales_order
         WHERE COALESCE(a.status_so, '') <> 'cancel'
           AND k.kode_konsumen = ?
           AND a.so_date BETWEEN ? AND ?
           AND COALESCE(e.harga, 0) <> 0
      ORDER BY a.kode_so, f.nama_kain, e.harga, e.id
    ", array($kode_konsumen, $dt_dari, $dt_sampai));

    $db_pgsql->db_debug = $debug_lama;
    if ($hasil === FALSE) {
        $e = $db_pgsql->error();
        throw new RuntimeException('Knitting SO query failed: '
            . (isset($e['message']) && $e['message'] !== ''
               ? $e['message'] : 'unknown database error'));
    }

    $baris = $hasil->result_array();
    if (!$baris) { return array(); }

    // Nomor SO-nya dikumpulkan dulu, lalu penandanya dicari SEKALI untuk
    // nomor-nomor itu saja. Mencari seluruh riwayat PI knitting akan
    // membengkak seiring waktu; dibatasi SO yang memang sedang ditawarkan.
    $no_so = array();
    foreach ($baris as $r) { $no_so[(string) $r['so_no']] = (string) $r['so_no']; }
    $terpakai = $this->_pi_knitting_terpakai(array_values($no_so), $tipe);

    $grup = array();
    foreach ($baris as $r) {
        if (isset($terpakai[(string) $r['id_sodet']])) { continue; }

        // Tanggalnya dipangkas di PHP, bukan di SQL: DATE_FORMAT() cuma
        // ada di MySQL dan TO_CHAR() cuma ada di PostgreSQL. Kalau
        // kolomnya ternyata timestamp, jam-nya tidak ikut tersimpan.
        $so_date = substr((string) $r['so_date'], 0, 10);

        $kunci = $r['id_so'] . '|' . $r['product_item'] . '|-|' . $r['price'];

        if (!isset($grup[$kunci])) {
            $grup[$kunci] = array(
                'kunci'        => $kunci,
                'id_so'        => $r['id_so'],
                'so_no'        => $r['so_no'],
                'so_date'      => $so_date,
                'customer'     => $r['customer'],
                'buyerno'      => $r['buyerno'],
                'curr'         => $r['curr'],
                'product_item' => $r['product_item'],
                'styleno'      => '-',
                'uom'          => $r['uom'],
                'price'        => (float) $r['price'],
                'qty'          => 0,
                'total_price'  => 0,
                'baris'        => array(),
            );
        }

        $nilai = (float) $r['qty'] * (float) $r['price'];
        $grup[$kunci]['qty'] += (float) $r['qty'];
        $grup[$kunci]['total_price'] += $nilai;
        $grup[$kunci]['baris'][] = array(
            'id_sodet'      => $r['id_sodet'],
            'no_so'         => $r['so_no'],
            'color'         => '-',
            'size'          => '-',
            'uom'           => $r['uom'],
            'curr'          => $r['curr'],
            'qty'           => (float) $r['qty'],
            'price'         => (float) $r['price'],
            'total_price'   => $nilai,
            // Yang tercetak di PDF. Knitting tidak punya style, warna,
            // atau size di tingkat SO - jadi nama kainnya saja, bukan
            // "KAIN - (-,-)" seperti kalau pola garment dipakai apa adanya.
            'produk_detail' => (string) $r['product_item'],
        );
    }

    return array_values($grup);
}

/**
 * Baris detail SO knitting yang SUDAH dipakai sebuah proforma.
 *
 * Garment menandainya langsung di sumbernya (so_det.no_pi, lihat
 * update_pi_sodet()). Untuk knitting itu tidak dilakukan: detail_so di
 * PostgreSQL tidak punya kolom penanda, dan database aplikasi knitting
 * sengaja tidak diubah dari AR. Jadi penandanya dibaca dari sisi sini -
 * baris tbl_invoice_proforma_detail_so milik proforma NAK.
 *
 * Satu akibat sampingnya justru lebih bersih daripada cara garment:
 * Cancel PI membebaskan SO-nya dengan sendirinya, karena yang disaring
 * statusnya - tidak ada UPDATE lintas database yang bisa gagal separuh.
 *
 * Pemilahan tipenya mengikuti garment: PI biasa dan DP/CBD dua penanda
 * terpisah (garment: no_pi vs no_pi_cbd), jadi satu baris SO boleh
 * dipakai sekali oleh DP/CBD dan sekali oleh PI penagihannya.
 *
 * @param  array  $no_so nomor SO yang sedang ditawarkan layar
 * @param  string $tipe  'CBD' = penanda DP/CBD, selain itu penanda PI
 * @return array  id detail_so => TRUE
 */
private function _pi_knitting_terpakai($no_so, $tipe = '')
{
    $keluar = array();
    if (!$no_so || !$this->pi_profit_center_siap()) { return $keluar; }
    if (!$this->db->table_exists('tbl_invoice_proforma_detail_so')) { return $keluar; }

    $cbd = strtoupper(trim((string) $tipe)) === 'CBD';
    $tipe_pi = $this->_sql_tipe_pi('h');
    $saring_tipe = $cbd
        ? "AND $tipe_pi IN ('DP', 'CBD')"
        : "AND $tipe_pi NOT IN ('DP', 'CBD')";

    // Kolom daftarnya baru ada sesudah migrations/20261015b. Sebelum itu
    // satu baris cuma mewakili satu detail SO, jadi id tunggalnya cukup.
    $daftar = $this->kolom_ada('tbl_invoice_proforma_detail_so', 'id_so_det_list')
        ? "IFNULL(NULLIF(d.id_so_det_list, ''), d.id_so_det)" : 'd.id_so_det';

    $isi = implode(', ', array_fill(0, count($no_so), '?'));
    $baris = $this->db->query("
        SELECT $daftar AS id_list
          FROM tbl_invoice_proforma_detail_so AS d
    INNER JOIN tbl_invoice_proforma AS h
            ON h.no_proforma_invoice = d.no_invoice_proforma
         WHERE UPPER(TRIM(IFNULL(h.profit_center, ''))) = 'NAK'
           AND IFNULL(h.status, '') NOT LIKE 'CANCEL%'
           AND d.no_so IN ($isi)
           $saring_tipe
    ", $no_so)->result_array();

    foreach ($baris as $r) {
        foreach ($this->_daftar_id(isset($r['id_list']) ? $r['id_list'] : '') as $v) {
            $keluar[(string) $v] = TRUE;
        }
    }
    return $keluar;
}

function cari_so_proforma($dt_dari_so_prof, $dt_sampai_so_prof, $id_customer)
{
        //Database Localhost / SB2  
        // $hasil = $this->db->query("SELECT a.so_no, a.so_date, c.Supplier, a.buyerno, e.curr,
        //                                   FORMAT(SUM(b.qty), 2) AS qty, FORMAT(SUM(e.price), 2) AS unit_price, FORMAT(SUM(b.qty) * SUM(e.price), 2) AS total_price, b.id_so
        //                            FROM so_det AS b INNER JOIN so AS a 
        //                                   ON (b.id_so = a.id) INNER JOIN 
        //                                   act_costing AS d ON (a.id_cost = d.id) INNER JOIN 
        //                                   mastersupplier AS c ON (c.Id_Supplier = d.id_buyer) INNER JOIN 
        //                                   bppb AS e ON (e.id_so_det = b.id) 
        //                            WHERE c.Id_Supplier = '$id_customer' AND a.so_date BETWEEN '$dt_dari_so_prof' AND '$dt_sampai_so_prof' AND c.tipe_sup = 'C'
        //                            GROUP BY b.id_so
        //                            ORDER BY b.id_so ");
        // return $hasil->result_array();
        //
        //Database SignalBit
    $db_nag = $this->load->database('db_nag', TRUE);
    $hasil = $db_nag->query("SELECT * from (SELECT a.so_no, a.so_date, c.Supplier, a.buyerno, a.curr,
       FORMAT(sum(b.qty), 2) AS qty, FORMAT(b.price, 2) AS unit_price, FORMAT(sum(b.qty * b.price), 2) AS total_price, b.id_so
       FROM so_det AS b INNER JOIN so AS a 
       ON (b.id_so = a.id) INNER JOIN 
       act_costing AS d ON (a.id_cost = d.id) INNER JOIN 
       mastersupplier AS c ON (c.Id_Supplier = d.id_buyer)
       WHERE c.Id_Supplier = '$id_customer' AND a.so_date BETWEEN '$dt_dari_so_prof' AND '$dt_sampai_so_prof' AND c.tipe_sup = 'C'
       GROUP BY b.id_so
       ORDER BY b.id_so) so_cbd inner join
    (Select so_no as sono,COUNT(so_no) as jml from (SELECT so.so_no,so_det.id as id_sodet,supplier, so.so_date, 
       so_det.dest, so_det.color, so_det.size, so_det.qty, so_det.unit, 
       act_costing.deldate, act_costing.curr, masterproduct.product_item, masterproduct.product_group, 
       ROUND(so_det.price,2) AS price, act_costing.styleno ,mastersupplier.Phone,
       ROUND(so_det.price * so_det.qty,2) AS hasilkali,so.tax
       from 
       so_det INNER JOIN so ON so_det.id_so = so.id
       INNER JOIN act_costing ON so.id_cost = act_costing.id
       INNER JOIN masterproduct ON act_costing.id_product = masterproduct.id
       INNER JOIN mastersupplier on act_costing.id_buyer = mastersupplier.Id_Supplier
       WHERE so_det.cancel='N' and so_det.no_pi is null) a group by a.so_no) sj_cbd on sj_cbd.sono = so_cbd.so_no ");
    return $hasil->result_array();
}

function cari_so_proforma_cbd($dt_dari_so_prof, $dt_sampai_so_prof, $id_customer)
{
    $db_nag = $this->load->database('db_nag', TRUE);
    $hasil = $db_nag->query("SELECT * from (SELECT a.so_no, a.so_date, c.Supplier, a.buyerno, a.curr,
       FORMAT(sum(b.qty), 2) AS qty, FORMAT(b.price, 2) AS unit_price, FORMAT(sum(b.qty * b.price), 2) AS total_price, b.id_so
       FROM so_det AS b INNER JOIN so AS a 
       ON (b.id_so = a.id) INNER JOIN 
       act_costing AS d ON (a.id_cost = d.id) INNER JOIN 
       mastersupplier AS c ON (c.Id_Supplier = d.id_buyer)
       WHERE c.Id_Supplier = '$id_customer' AND a.so_date BETWEEN '$dt_dari_so_prof' AND '$dt_sampai_so_prof' AND c.tipe_sup = 'C'
       GROUP BY b.id_so
       ORDER BY b.id_so) so_cbd inner join
    (Select so_no as sono,COUNT(so_no) as jml from (SELECT so.so_no,so_det.id as id_sodet,supplier, so.so_date, 
       so_det.dest, so_det.color, so_det.size, so_det.qty, so_det.unit, 
       act_costing.deldate, act_costing.curr, masterproduct.product_item, masterproduct.product_group, 
       ROUND(so_det.price,2) AS price, act_costing.styleno ,mastersupplier.Phone,
       ROUND(so_det.price * so_det.qty,2) AS hasilkali,so.tax
       from 
       so_det INNER JOIN so ON so_det.id_so = so.id
       INNER JOIN act_costing ON so.id_cost = act_costing.id
       INNER JOIN masterproduct ON act_costing.id_product = masterproduct.id
       INNER JOIN mastersupplier on act_costing.id_buyer = mastersupplier.Id_Supplier
       WHERE so_det.cancel='N') a group by a.so_no) sj_cbd on sj_cbd.sono = so_cbd.so_no ");
    return $hasil->result_array();
}

function simpan_invoice_detail_proforma_temporary($data)
{
    // Tanpa baris sama sekali tidak ada yang perlu disimpan - mis. PI NON SO
    // yang barisnya diketik sendiri, jadi tabel per SO-nya kosong.
    if (!is_array($data) || !$data) { return 0; }
    $this->db->insert_batch('tbl_invoice_proforma_detail_temp', $data);
    return $this->db->insert_id();
}

    //ubah september
/**
 * Buang isian yang kolomnya belum ada di tabel ini.
 *
 * Dipakai alur simpan Proforma Invoice: kolom grouping & id_so_det_list baru
 * ada sesudah migrations/20261015b dijalankan. Selama belum, barisnya tetap
 * tersimpan - cuma tanpa kolom barunya - daripada seluruh penyimpanan gagal.
 */
private function _saring_kolom($tabel, $data)
{
    // Kosong = memang tidak ada yang disimpan (mis. PI NON SO tidak punya
    // baris per SO). insert_batch() dengan isi kosong bikin error, jadi
    // pemanggilnya memeriksa hasil ini dulu.
    if (!is_array($data) || !$data) { return array(); }
    $punya = $this->db->list_fields($tabel);
    $keluar = array();
    foreach ($data as $baris) {
        if (!is_array($baris)) { $keluar[] = $baris; continue; }
        $keluar[] = array_intersect_key($baris, array_flip($punya));
    }
    return $keluar;
}

function simpan_so_detail_proforma_temporary($data)
{
    // Tanpa baris sama sekali tidak ada yang perlu disimpan - mis. PI NON SO
    // yang barisnya diketik sendiri, jadi tabel per SO-nya kosong.
    if (!is_array($data) || !$data) { return 0; }
    $this->db->insert_batch('tbl_so_det_proforma_temp',
        $this->_saring_kolom('tbl_so_det_proforma_temp', $data));
    return $this->db->insert_id();
}

function load_invoice_detail_proforma_temporary()
{
    // Harga & total dikirim dua kali: yang sudah dibulatkan 2 angka untuk
    // dipajang, dan yang apa adanya (_raw) yang ikut tersimpan - sama
    // seperti load_so_detail_proforma_temporary().
    $hasil = $this->db->query("SELECT id_so, so_no, DATE_FORMAT(so_date, '%Y-%m-%d') AS so_date, buyerno, curr, FORMAT(qty, 2) AS qty, 
      FORMAT(unit_price, 2) AS unit_price, FORMAT(total_price, 2) AS total_price, 
      unit_price AS unit_price_raw, total_price AS total_raw 
      FROM tbl_invoice_proforma_detail_temp");
    return $hasil->result_array();
}

    //ubah september
function load_so_detail_proforma_temporary()
{
    // Harga satuan ditulis apa adanya - nol di belakang koma dibuang, jadi
    // 1.16 tetap "1.16" dan 11711.7117117 tidak terpotong.
    //
    // Total dikirim DUA kali: total_price yang sudah dibulatkan 2 angka untuk
    // dipajang, dan total_raw apa adanya yang ikut tersimpan waktu Proforma
    // Invoice-nya disave (baris tabelnya dibaca ulang dari layar - lihat
    // simpan_proforma_invoice_detail_so() di crud-nag.js).
    $harga = "TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM FORMAT(price, 10)))";
    // Satu baris bisa mewakili banyak so_det - ikut pilihan Group By di layar.
    // Kolomnya baru ada sesudah migrations/20261015b; selama belum, dipakai
    // id barisnya sendiri supaya layarnya tetap jalan.
    $daftar = $this->kolom_ada('tbl_so_det_proforma_temp', 'id_so_det_list')
        ? "IFNULL(NULLIF(id_so_det_list, ''), id_so_det)" : 'id_so_det';
    $hasil = $this->db->query("SELECT id_so_det, $daftar AS id_so_det_list,
      no_so, produk_det, curr, FORMAT(qty, 2) AS qty, uom,
      $harga AS unit_price, FORMAT(total, 2) AS total_price, total AS total_raw
      FROM tbl_so_det_proforma_temp");
    return $hasil->result_array();
}

function sum_grandtotal_proforma()
{
    $hasil = $this->db->query("SELECT Round(SUM(total), 2) AS grand_total
       FROM tbl_so_det_proforma_temp");
    return $hasil->result_array();
}

function delete_invoice_detail_proforma_temporary()
{
    $hasil = $this->db->query("DELETE FROM tbl_invoice_proforma_detail_temp");
    return $hasil;
}

    //ubah september
function delete_so_detail_proforma_temporary()
{
    $hasil = $this->db->query("DELETE FROM tbl_so_det_proforma_temp");
    return $hasil;
}

function simpan_proforma_invoice_header($data)
{
    $this->db->insert_batch('tbl_invoice_proforma',
        $this->_saring_kolom('tbl_invoice_proforma', $data));
    return $this->db->insert_id();
}
    //ubah september
function simpan_proforma_invoice_header_cbd($data)
{
    $this->db->insert_batch('tbl_invoice_proforma_dp_cbd',
        $this->_saring_kolom('tbl_invoice_proforma_dp_cbd', $data));
    return $this->db->insert_id();
}

function simpan_proforma_invoice_detail($data)
{
    // Tanpa baris sama sekali tidak ada yang perlu disimpan - mis. PI NON SO
    // yang barisnya diketik sendiri, jadi tabel per SO-nya kosong.
    if (!is_array($data) || !$data) { return 0; }
    $this->db->insert_batch('tbl_invoice_proforma_detail', $data);
    return $this->db->insert_id();
}

    //ubah september
function simpan_proforma_invoice_detail_cbd($data)
{
    // Tanpa baris sama sekali tidak ada yang perlu disimpan - mis. PI NON SO
    // yang barisnya diketik sendiri, jadi tabel per SO-nya kosong.
    if (!is_array($data) || !$data) { return 0; }
    $this->db->insert_batch('tbl_invoice_proforma_detail_dp_cbd', $data);
    return $this->db->insert_id();
}

    //ubah september
function simpan_proforma_invoice_detail_so($data)
{
    // Tanpa baris sama sekali tidak ada yang perlu disimpan - mis. PI NON SO
    // yang barisnya diketik sendiri, jadi tabel per SO-nya kosong.
    if (!is_array($data) || !$data) { return 0; }
    $this->db->insert_batch('tbl_invoice_proforma_detail_so',
        $this->_saring_kolom('tbl_invoice_proforma_detail_so', $data));
    return $this->db->insert_id();
}

    //ubah september
function simpan_proforma_invoice_detail_so_cbd($data)
{
    // Tanpa baris sama sekali tidak ada yang perlu disimpan - mis. PI NON SO
    // yang barisnya diketik sendiri, jadi tabel per SO-nya kosong.
    if (!is_array($data) || !$data) { return 0; }
    $this->db->insert_batch('tbl_invoice_proforma_detail_so_dp_cbd',
        $this->_saring_kolom('tbl_invoice_proforma_detail_so_dp_cbd', $data));
    return $this->db->insert_id();
}

/**
 * Daftar Proforma Invoice - SATU daftar untuk empat jenis.
 *
 * Sesudah migrations/20261016 keempatnya tersimpan di tbl_invoice_proforma,
 * dan nama tabel DP/CBD yang lama tinggal VIEW ke tabel yang sama. Jadi
 * cukup satu cabang - membaca keduanya justru membuat barisnya dobel.
 *
 * Selama migrasi itu belum dijalankan, DP & CBD masih di tabelnya sendiri,
 * jadi daftarnya menggabungkan keduanya. Penandanya kolom tipe_dp: kolom itu
 * baru ada di tbl_invoice_proforma sesudah migrasinya jalan.
 *
 * Tiap baris membawa:
 *   type_pi - PI / PI NON SO / DP / CBD. Baris lama yang kolomnya masih
 *             kosong dibaca dari NOMORNYA: 0001/C/E/NAG/1026 -> CBD,
 *             0001/D/E/... -> DP.
 *   sumber  - 'PI' atau 'CBD'. Dipakai tombol di tiap baris (cetak, cancel,
 *             faktur pajak): DP & CBD punya cetakan & alur sendiri.
 */
function cari_proforma_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $satu = $this->_pi_satu_tabel();
    $saring = $id_customer === 'all_customer' ? '' : " AND a.id_customer = ?";

    // Jenisnya: dari kolomnya kalau ada, kalau kosong dari nomornya.
    $dari_nomor = "CASE SUBSTRING_INDEX(SUBSTRING_INDEX(a.no_proforma_invoice, '/', 2), '/', -1)"
        . " WHEN 'C' THEN 'CBD' WHEN 'D' THEN 'DP' ELSE %s END";
    $tipe_pi  = $this->kolom_ada('tbl_invoice_proforma', 'type_pi')
        ? "IFNULL(NULLIF(a.type_pi, ''), " . sprintf($dari_nomor, "'PI'") . ")"
        : sprintf($dari_nomor, "'PI'");

    // Nilai yang dipajang: PI pakai totalnya; DP/CBD pakai nilai DP-nya -
    // itu yang benar-benar ditagih lebih dulu.
    $nilai_dp = "IF(a.dp = '0', a.total, IF(a.tipe_dp = '%', (a.total * (a.dp/100)), a.dp))";

    // Profit center-nya ikut dikirim: daftarnya memakainya untuk memutuskan
    // cetakan mana yang ditawarkan - PI knitting punya versi kedua bertanda
    // tangan manual. Kolomnya baru ada sesudah migrations/20261112, dan
    // proforma lama kolomnya kosong, jadi nomornya dipakai sebagai cadangan:
    // nomor knitting selalu membawa /NAK/.
    $dari_no = "IF(a.no_proforma_invoice LIKE '%/NAK/%', 'NAK', 'NAG')";
    $pc = $this->pi_profit_center_siap()
        ? "IFNULL(NULLIF(a.profit_center, ''), $dari_no)" : $dari_no;

    // Header tanpa baris sama sekali tidak ditampilkan - itu sisa simpan yang
    // gagal, bukan proforma yang sah (lihat migrations/20261002).
    $ada_baris = "(EXISTS (SELECT 1 FROM tbl_invoice_proforma_detail_so x
                            WHERE x.no_invoice_proforma = a.no_proforma_invoice)
                OR EXISTS (SELECT 1 FROM tbl_invoice_proforma_detail y
                            WHERE y.no_invoice_proforma = a.no_proforma_invoice))";

    if ($satu) {
        $bind = array($dt_dari_inv, $dt_sampai_inv);
        if ($saring !== '') { $bind[] = $id_customer; }
        $hasil = $this->db->query("
            SELECT a.id, a.no_proforma_invoice AS no_pi,
                   DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi,
                   b.supplier AS customer, a.shipp, a.peb, c.type, a.status,
                   a.no_faktur_pajak,
                   FORMAT(IF($tipe_pi IN ('DP','CBD'), $nilai_dp, a.total), 2) AS amount,
                   $tipe_pi AS type_pi, $pc AS profit_center,
                   IF($tipe_pi IN ('DP','CBD'), 'CBD', 'PI') AS sumber
              FROM tbl_invoice_proforma AS a
        INNER JOIN mastersupplier AS b ON a.id_customer = b.Id_Supplier
        INNER JOIN tbl_type AS c ON a.id_type = c.id_type
             WHERE a.tgl_proforma_inv BETWEEN ? AND ?$saring
               AND $ada_baris
          ORDER BY a.tgl_proforma_inv DESC, a.no_proforma_invoice DESC
        ", $bind);
        return $hasil->result_array();
    }

    // ---- belum dimigrasi: dua tabel, digabung di sini ----
    $bind = array($dt_dari_inv, $dt_sampai_inv);
    if ($saring !== '') { $bind[] = $id_customer; }
    $bind = array_merge($bind, $bind);
    $tipe_cbd = $this->kolom_ada('tbl_invoice_proforma_dp_cbd', 'type_pi')
        ? "IFNULL(NULLIF(a.type_pi, ''), " . sprintf($dari_nomor, "'DP/CBD'") . ")"
        : sprintf($dari_nomor, "'DP/CBD'");

    $hasil = $this->db->query("
        SELECT a.id, a.no_proforma_invoice AS no_pi,
               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi,
               b.supplier AS customer, a.shipp, a.peb, c.type, a.status,
               a.no_faktur_pajak, FORMAT(a.total, 2) AS amount,
               $tipe_pi AS type_pi, $dari_no AS profit_center, 'PI' AS sumber
          FROM tbl_invoice_proforma AS a
    INNER JOIN mastersupplier AS b ON a.id_customer = b.Id_Supplier
    INNER JOIN tbl_type AS c ON a.id_type = c.id_type
    INNER JOIN tbl_invoice_proforma_detail_so AS d
            ON a.no_proforma_invoice = d.no_invoice_proforma
         WHERE a.tgl_proforma_inv BETWEEN ? AND ?$saring
      GROUP BY a.no_proforma_invoice

         UNION ALL

        SELECT a.id, a.no_proforma_invoice AS no_pi,
               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi,
               b.supplier AS customer, a.shipp, a.peb, c.type, a.status,
               a.no_faktur_pajak, FORMAT($nilai_dp, 2) AS amount,
               $tipe_cbd AS type_pi, $dari_no AS profit_center, 'CBD' AS sumber
          FROM tbl_invoice_proforma_dp_cbd AS a
    INNER JOIN mastersupplier AS b ON a.id_customer = b.Id_Supplier
    INNER JOIN tbl_type AS c ON a.id_type = c.id_type
    INNER JOIN tbl_invoice_proforma_detail_dp_cbd AS d
            ON a.no_proforma_invoice = d.no_invoice_proforma
         WHERE a.tgl_proforma_inv BETWEEN ? AND ?$saring
      GROUP BY a.no_proforma_invoice

      ORDER BY date_pi DESC, no_pi DESC
    ", $bind);
    return $hasil->result_array();
}

/**
 * TRUE kalau DP & CBD sudah disatukan ke tbl_invoice_proforma.
 *
 * Penandanya kolom tipe_dp: kolom khusus DP itu baru ditambahkan ke tabel
 * gabungan oleh migrations/20261016. Selama belum dijalankan, DP & CBD masih
 * tersimpan di tabelnya sendiri dan kodenya tetap jalan seperti semula.
 */
private function _pi_satu_tabel()
{
    return $this->kolom_ada('tbl_invoice_proforma', 'tipe_dp');
}    //ubah september
function cari_proforma_invoice_cbd($dt_dari_inv, $dt_sampai_inv, $id_customer)
{

    if ($id_customer == "all_customer") {
        $hasil = $this->db->query("SELECT a.id, a.no_proforma_invoice AS no_pi, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi, b.supplier AS customer, a.shipp, a.peb,
          c.type, a.status, a.no_faktur_pajak,  FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',(a.total * (a.dp/100)),a.dp)), 2) AS amount
          FROM tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
          tbl_invoice_proforma_detail_dp_cbd AS d ON a.no_proforma_invoice = d.no_invoice_proforma
          WHERE a.status = 'POST' AND a.tgl_proforma_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
          GROUP BY a.no_proforma_invoice ");
        return $hasil->result_array();
    } else {
        $hasil = $this->db->query("SELECT a.id, a.no_proforma_invoice AS no_pi, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi, b.supplier AS customer, a.shipp, a.peb,
          c.type, a.status, a.no_faktur_pajak, FORMAT(IF(a.dp = '0',a.total,a.dp), 2) AS amount
          FROM tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
          tbl_invoice_proforma_detail_dp_cbd AS d ON a.no_proforma_invoice = d.no_invoice_proforma
          WHERE a.status = 'POST' AND a.tgl_proforma_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' AND a.id_customer = '$id_customer' 
          GROUP BY a.no_proforma_invoice ");
        return $hasil->result_array();
    }
}


    //ubah september
// Jumlah lampiran per DN untuk penanda "belum ada dokumen" di List Debit Note.
// Dihitung terpisah, bukan di-JOIN ke query daftarnya: query itu sudah rumit,
// dan cara ini tetap aman kalau tabel dokumennya belum dibuat.
private function dn_lengkapi_jml_dokumen($rows)
{
    if (!$rows) {
        return $rows;
    }

    $peta = array();
    if ($this->dn_doc_tabel_siap()) {
        $ids = array();
        foreach ($rows as $r) {
            $ids[] = (int) $r['id'];
        }
        $hasil = $this->db->query(
            "SELECT id_dn, COUNT(*) AS jml FROM tbl_debitnote_doc WHERE id_dn IN (" . implode(',', $ids) . ") GROUP BY id_dn"
        );
        foreach ($hasil->result_array() as $d) {
            $peta[(int) $d['id_dn']] = (int) $d['jml'];
        }
    }

    foreach ($rows as $i => $r) {
        $id = (int) $r['id'];
        $rows[$i]['jml_dokumen'] = isset($peta[$id]) ? $peta[$id] : 0;
    }
    return $rows;
}
function cari_debit_note($dt_dari_inv, $dt_sampai_inv, $id_customer)
{

    if ($id_customer == "all_customer") {
        $hasil = $this->db->query("SELECT * FROM (SELECT a.id,a.no_dn,a.tgl_dn,b.Supplier,a.attn,a.from_curr,a.to_curr,a.amount,a.eqv_curr,a.status from tbl_debitnote_h a INNER JOIN mastersupplier b on b.Id_Supplier = a.customer
           WHERE a.tgl_dn BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
           GROUP BY a.no_dn) a left join
        (SELECT no_dn nodn,IF(nodn is null,'OTHER','MEMO') type_dn from (select DISTINCT a.no_dn,b.no_dn nodn from tbl_debitnote_det a left join memo_det b on a.no_dn = b.no_dn) a) b on b.nodn = a.no_dn ");
        return $this->dn_lengkapi_jml_dokumen($hasil->result_array());
    } else {
        $hasil = $this->db->query("SELECT * FROM (SELECT a.id,a.no_dn,a.tgl_dn,b.Supplier,a.attn,a.from_curr,a.to_curr,a.amount,a.eqv_curr,a.status from tbl_debitnote_h a INNER JOIN mastersupplier b on b.Id_Supplier = a.customer
           WHERE a.tgl_dn BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' AND a.customer = '$id_customer' 
           GROUP BY a.no_dn ) a left join
        (SELECT no_dn nodn,IF(nodn is null,'OTHER','MEMO') type_dn from (select DISTINCT a.no_dn,b.no_dn nodn from tbl_debitnote_det a left join memo_det b on a.no_dn = b.no_dn) a) b on b.nodn = a.no_dn");
        return $this->dn_lengkapi_jml_dokumen($hasil->result_array());
    }
}


function update_faktur_pajak($id, $faktur_pjk)
{
    $hasil = $this->db->query("UPDATE tbl_invoice_proforma SET no_faktur_pajak = '$faktur_pjk' WHERE id = '$id' ");
    return $hasil;
}

function update_faktur_pajak_cbd($id, $faktur_pjk)
{
    $hasil = $this->db->query("UPDATE tbl_invoice_proforma_dp_cbd SET no_faktur_pajak = '$faktur_pjk' WHERE id = '$id' ");
    return $hasil;
}

/**
 * Kepala cetakan Proforma Invoice.
 *
 * Pihak yang DITAGIH ikut terbaca lengkap (nama, alamat & telponnya):
 * proforma boleh ditagihkan ke pihak lain, dan cetakannya memajang yang
 * ditagih itu - bukan pemilik SO-nya. Kolom billed_to baru ada setelah
 * migrations/20261019b, jadi keberadaannya diperiksa dulu.
 */
/**
 * Daftar bank untuk layar Proforma Invoice.
 *
 * Diambil dari b_masterbank - tabel bank yang sekarang dipakai. Kolomnya
 * diberi nama seperti daftar bank yang lama (id / nama_bank / no_rek) supaya
 * layarnya tidak perlu tahu datanya dari tabel mana.
 *
 * Yang ditawarkan cuma bank yang masih aktif, dengan satu pengecualian: bank
 * yang sedang dipakai PI yang sedang diubah tetap ikut walau sudah
 * dinonaktifkan - kalau tidak, pilihannya berganti diam-diam begitu PI itu
 * disimpan lagi.
 *
 * @param int $id_terpakai id bank yang sedang dipakai (0 = tidak ada)
 */
function load_bank_pi($id_terpakai = 0)
{
    $hasil = $this->db->query("
        SELECT id, bank_name AS nama_bank, bank_account AS no_rek, curr, id_coa,
               beneficiary_name AS v_company, beneficiary_address AS v_companyaddress,
               bank_branch AS v_branch, bank_address AS v_bankaddress,
               swift_code AS v_swiftcode
          FROM b_masterbank
         WHERE COALESCE(status, 'Active') = 'Active' OR id = ?
      ORDER BY bank_name, bank_account
    ", array((int) $id_terpakai));
    return $hasil->result_array();
}
function report_proforma_invoice($id)
{
    $ada = $this->kolom_ada('tbl_invoice_proforma', 'billed_to');
    $billed = $ada ? 'a.billed_to' : "''";
    $gabung = $ada
        ? "LEFT JOIN mastersupplier AS e ON e.Id_Supplier = a.billed_to" : '';
    $nama   = $ada ? "IFNULL(e.supplier, '')" : "''";
    $alamat = $ada ? "IFNULL(e.alamat, '')" : "''";
    $telp   = $ada ? "IFNULL(e.Phone, '')" : "''";
    $hasil = $this->db->query("SELECT a.id, a.no_proforma_invoice AS no_pi, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi, b.supplier AS customer, a.shipp, a.peb,
      UPPER(c.type) AS type, a.status, a.no_faktur_pajak, IFNULL(b.alamat, '-') AS alamat,
      IFNULL(b.Phone, '-') AS phone, d.bank_account AS no_rek, d.bank_name AS nama_bank,
      d.bank_address AS v_bankaddress, d.curr, d.swift_code AS v_swiftcode,
      $billed AS billed_to, $nama AS billed_to_nama,
      $alamat AS billed_to_alamat, $telp AS billed_to_phone
      FROM tbl_invoice_proforma AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type
      LEFT JOIN b_masterbank AS d ON d.id = a.id_bank $gabung
      WHERE a.id = '$id' ");
    return $hasil->row_array();
}
    //ubah september
function report_proforma_invoice_cbd($id)
{
    // Sama persis dengan report_proforma_invoice(): yang dipajang di blok
    // penerima itu pihak yang DITAGIH, bukan pemilik SO-nya.
    //
    // tbl_invoice_proforma_dp_cbd sekarang sebuah VIEW ke tabel gabungan
    // (20261016_proforma_satu_tabel.sql). Daftar kolom view dikunci MySQL
    // saat view dibuat, jadi billed_to yang ditambahkan belakangan baru ikut
    // sesudah view-nya disegarkan - lihat
    // 20261102_proforma_dp_cbd_view_billed_to.sql. Selama belum, kolomnya
    // dianggap tidak ada dan yang dipakai customernya, seperti semula.
    $ada = $this->kolom_ada('tbl_invoice_proforma_dp_cbd', 'billed_to');
    $billed = $ada ? 'a.billed_to' : "''";
    $gabung = $ada
        ? "LEFT JOIN mastersupplier AS e ON e.Id_Supplier = a.billed_to" : '';
    $nama   = $ada ? "IFNULL(e.supplier, '')" : "''";
    $alamat = $ada ? "IFNULL(e.alamat, '')" : "''";
    $telp   = $ada ? "IFNULL(e.Phone, '')" : "''";
    $hasil = $this->db->query("SELECT a.id, a.no_proforma_invoice AS no_pi, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi, b.supplier AS customer, a.shipp, a.peb,
      UPPER(c.type) AS type, a.status, a.no_faktur_pajak, IFNULL(b.alamat, '-') AS alamat,
      IFNULL(b.Phone, '-') AS phone, d.bank_account AS no_rek, d.bank_name AS nama_bank,
      d.bank_address AS v_bankaddress, d.curr, d.swift_code AS v_swiftcode,
      $billed AS billed_to, $nama AS billed_to_nama,
      $alamat AS billed_to_alamat, $telp AS billed_to_phone
      FROM tbl_invoice_proforma_dp_cbd AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN
      tbl_type AS c ON a.id_type = c.id_type
      LEFT JOIN b_masterbank AS d ON d.id = a.id_bank $gabung
      WHERE a.id = '$id' ");
    return $hasil->row_array();
}
    //ubah september
function report_proforma_invoice_tot_dp($id)
{
    $hasil = $this->db->query("SELECT IF(a.dp = '0','CBD','DP') as type ,FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',(a.total * (a.dp/100)),a.dp)), 2) AS amount
       FROM tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
       mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
       tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
       tbl_invoice_proforma_detail_dp_cbd AS d ON a.no_proforma_invoice = d.no_invoice_proforma where a.id = '$id' GROUP BY a.no_proforma_invoice ");
    return $hasil->row_array();
}


    //ubah september
function report_debit_note($id)
{
    // Nama kolom tambahan (Header 1-5) - yang ke-4 & 5 hanya kalau migrasinya
    // sudah dijalankan.
    $kolom_header = $this->kolom_header_laporan('tbl_debitnote_h');
    $penanda_isi = array();
    foreach ($kolom_header as $urut => $nama) {
        $penanda_isi[] = "IF(" . $nama . " != '',1,0) as data" . ($urut + 1);
    }
    $pilih_header = implode(',', $kolom_header) . ',' . implode(', ', $penanda_isi);

    $hasil = $this->db->query("SELECT a.id, a.no_dn, DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_dn, a.status, b.supplier AS customer, a.attn,a.alamat," . $pilih_header . ",from_curr,to_curr,FORMAT(a.amount,2) as amount2,FORMAT(a.eqv_curr,2) as eqv_curr, c.beneficiary_name,c.bank_name,c.beneficiary_address,c.bank_account,c.swift_code, c.bank_address
       FROM tbl_debitnote_h AS a INNER JOIN 
       mastersupplier AS b ON a.customer = b.Id_Supplier inner join
       b_masterbank c on c.bank_account = a.akun  
       WHERE a.id = '$id'");
    return $hasil->row_array();
}
    //ubah september
    // function report_debit_note_det($id)
    // {
    //     $hasil = $this->db->query("SELECT b.id, a.deskripsi, a.supplier, a.supplier_invoice, a.header1, a.header2, a.header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2
    //                                FROM tbl_debitnote_det AS a INNER JOIN 
    //                                       tbl_debitnote_h AS b ON a.no_dn = b.no_dn 
    //                                WHERE b.id = '$id'");
    //     return $hasil->result_array();
    // }
    //ubah september
function report_debit_note_det($id)
{
    // Isi tiap kolom tambahan boleh berisi beberapa nilai yang dipisah koma;
    // SPLIT_STRING memecahnya jadi baris-baris supaya bisa ditumpuk di PDF.
    $kolom_header = $this->kolom_header_laporan('tbl_debitnote_det');
    $pecahan = array();
    $syarat_isi = array();
    foreach ($kolom_header as $nama) {
        $pecahan[] = "SPLIT_STRING(a." . $nama . ", ',', n.n) AS " . $nama;
        $syarat_isi[] = "hasil." . $nama . " != ''";
    }
    $pecah_header = implode(",\n            ", $pecahan) . ',';
    $ada_isi = implode(' OR ', $syarat_isi);

    // Penanda baris yang ditarik dari Invoice Export. Dipakai cetakan untuk
    // tahu kolom Qty boleh dijumlah atau tidak - lihat reportdebitnote_v2.php.
    // Kolomnya baru ada setelah migrations/20260925_debitnote_invoice_exim.sql
    // dijalankan; sebelum itu dipalsukan kosong supaya querynya tetap jalan.
    $kolom_inv_exim = $this->kolom_ada('tbl_debitnote_det', 'no_invoice_exim')
        ? "IFNULL(a.no_invoice_exim, '')"
        : "''";

    $hasil = $this->db->query("SELECT *
        FROM (
            SELECT 
            b.id,
            a.id AS id_det,
            a.deskripsi,
            a.supplier,
            a.supplier_invoice,
            " . $kolom_inv_exim . " AS no_invoice_exim,
            " . $pecah_header . "
            FORMAT(a.value, 2) AS amount,
            FORMAT(a.rate, 2) AS rate,
            FORMAT(a.amount, 2) AS amount2,
            n.n AS nomor
            FROM tbl_debitnote_det AS a
            INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn
            JOIN (
                WITH RECURSIVE numbers AS (
                    SELECT 1 AS n
                    UNION ALL
                    SELECT n + 1 FROM numbers WHERE n < 70
                    )
                SELECT * FROM numbers) AS n
            WHERE b.id = '$id'
            ) AS hasil
        WHERE " . $ada_isi . "
        ORDER BY hasil.id_det, hasil.supplier_invoice, hasil.nomor ASC;
        ");
    return $hasil->result_array();
}

    //,c.supplier_invoice,c.nomor

    //ubah kini2
function report_debit_note_det2($id)
{
    $hasil = $this->db->query("SELECT id_det,deskripsi,supplier,supplier_invoice,amount,rate,amount2,COUNT(header1) as jumlah,header1,header2,header3 FROM (SELECT * FROM (SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',1) header1, SPLIT_STRING(a.header2,',',1) header2, SPLIT_STRING(a.header3,',',1) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,1 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',2) header1, SPLIT_STRING(a.header2,',',2) header2, SPLIT_STRING(a.header3,',',2) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,2 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',3) header1, SPLIT_STRING(a.header2,',',3) header2, SPLIT_STRING(a.header3,',',3) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,3 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',4) header1, SPLIT_STRING(a.header2,',',4) header2, SPLIT_STRING(a.header3,',',4) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,4 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',5) header1, SPLIT_STRING(a.header2,',',5) header2, SPLIT_STRING(a.header3,',',5) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,5 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',6) header1, SPLIT_STRING(a.header2,',',6) header2, SPLIT_STRING(a.header3,',',6) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,6 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',7) header1, SPLIT_STRING(a.header2,',',7) header2, SPLIT_STRING(a.header3,',',7) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,7 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',8) header1, SPLIT_STRING(a.header2,',',8) header2, SPLIT_STRING(a.header3,',',8) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,8 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',9) header1, SPLIT_STRING(a.header2,',',9) header2, SPLIT_STRING(a.header3,',',9) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,9 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',10) header1, SPLIT_STRING(a.header2,',',10) header2, SPLIT_STRING(a.header3,',',10) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,10 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',11) header1, SPLIT_STRING(a.header2,',',11) header2, SPLIT_STRING(a.header3,',',11) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,11 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',12) header1, SPLIT_STRING(a.header2,',',12) header2, SPLIT_STRING(a.header3,',',12) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,12 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',13) header1, SPLIT_STRING(a.header2,',',13) header2, SPLIT_STRING(a.header3,',',13) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,13 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',14) header1, SPLIT_STRING(a.header2,',',14) header2, SPLIT_STRING(a.header3,',',14) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,14 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',15) header1, SPLIT_STRING(a.header2,',',15) header2, SPLIT_STRING(a.header3,',',15) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,15 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',16) header1, SPLIT_STRING(a.header2,',',16) header2, SPLIT_STRING(a.header3,',',16) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,16 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',17) header1, SPLIT_STRING(a.header2,',',17) header2, SPLIT_STRING(a.header3,',',17) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,17 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',18) header1, SPLIT_STRING(a.header2,',',18) header2, SPLIT_STRING(a.header3,',',18) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,18 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',19) header1, SPLIT_STRING(a.header2,',',19) header2, SPLIT_STRING(a.header3,',',19) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,19 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',20) header1, SPLIT_STRING(a.header2,',',20) header2, SPLIT_STRING(a.header3,',',20) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,20 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',21) header1, SPLIT_STRING(a.header2,',',21) header2, SPLIT_STRING(a.header3,',',21) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,21 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',22) header1, SPLIT_STRING(a.header2,',',22) header2, SPLIT_STRING(a.header3,',',22) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,22 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',23) header1, SPLIT_STRING(a.header2,',',23) header2, SPLIT_STRING(a.header3,',',23) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,23 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',24) header1, SPLIT_STRING(a.header2,',',24) header2, SPLIT_STRING(a.header3,',',24) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,24 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',25) header1, SPLIT_STRING(a.header2,',',25) header2, SPLIT_STRING(a.header3,',',25) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,25 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',26) header1, SPLIT_STRING(a.header2,',',26) header2, SPLIT_STRING(a.header3,',',26) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,26 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',27) header1, SPLIT_STRING(a.header2,',',27) header2, SPLIT_STRING(a.header3,',',27) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,27 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',28) header1, SPLIT_STRING(a.header2,',',28) header2, SPLIT_STRING(a.header3,',',28) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,28 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',29) header1, SPLIT_STRING(a.header2,',',29) header2, SPLIT_STRING(a.header3,',',29) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,29 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',30) header1, SPLIT_STRING(a.header2,',',30) header2, SPLIT_STRING(a.header3,',',30) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,30 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',31) header1, SPLIT_STRING(a.header2,',',31) header2, SPLIT_STRING(a.header3,',',31) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,31 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',32) header1, SPLIT_STRING(a.header2,',',32) header2, SPLIT_STRING(a.header3,',',32) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,32 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',33) header1, SPLIT_STRING(a.header2,',',33) header2, SPLIT_STRING(a.header3,',',33) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,33 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',34) header1, SPLIT_STRING(a.header2,',',34) header2, SPLIT_STRING(a.header3,',',34) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,34 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',35) header1, SPLIT_STRING(a.header2,',',35) header2, SPLIT_STRING(a.header3,',',35) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,35 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',36) header1, SPLIT_STRING(a.header2,',',36) header2, SPLIT_STRING(a.header3,',',36) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,36 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',37) header1, SPLIT_STRING(a.header2,',',37) header2, SPLIT_STRING(a.header3,',',37) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,37 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',38) header1, SPLIT_STRING(a.header2,',',38) header2, SPLIT_STRING(a.header3,',',38) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,38 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',39) header1, SPLIT_STRING(a.header2,',',39) header2, SPLIT_STRING(a.header3,',',39) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,39 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',40) header1, SPLIT_STRING(a.header2,',',40) header2, SPLIT_STRING(a.header3,',',40) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,40 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',41) header1, SPLIT_STRING(a.header2,',',41) header2, SPLIT_STRING(a.header3,',',41) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,41 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',42) header1, SPLIT_STRING(a.header2,',',42) header2, SPLIT_STRING(a.header3,',',42) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,42 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',43) header1, SPLIT_STRING(a.header2,',',43) header2, SPLIT_STRING(a.header3,',',43) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,43 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',44) header1, SPLIT_STRING(a.header2,',',44) header2, SPLIT_STRING(a.header3,',',44) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,44 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',45) header1, SPLIT_STRING(a.header2,',',45) header2, SPLIT_STRING(a.header3,',',45) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,45 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',46) header1, SPLIT_STRING(a.header2,',',46) header2, SPLIT_STRING(a.header3,',',46) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,46 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',47) header1, SPLIT_STRING(a.header2,',',47) header2, SPLIT_STRING(a.header3,',',47) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,47 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',48) header1, SPLIT_STRING(a.header2,',',48) header2, SPLIT_STRING(a.header3,',',48) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,48 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',49) header1, SPLIT_STRING(a.header2,',',49) header2, SPLIT_STRING(a.header3,',',49) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,49 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',50) header1, SPLIT_STRING(a.header2,',',50) header2, SPLIT_STRING(a.header3,',',50) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,50 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',51) header1, SPLIT_STRING(a.header2,',',51) header2, SPLIT_STRING(a.header3,',',51) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,51 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',52) header1, SPLIT_STRING(a.header2,',',52) header2, SPLIT_STRING(a.header3,',',52) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,52 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',53) header1, SPLIT_STRING(a.header2,',',53) header2, SPLIT_STRING(a.header3,',',53) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,53 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id' union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',54) header1, SPLIT_STRING(a.header2,',',54) header2, SPLIT_STRING(a.header3,',',54) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,54 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn where b.id = '$id') b ) c GROUP BY c.id_det ORDER BY c.id_det asc");
return $hasil->result_array();
}

//     function report_debit_note_det_memo($id)
//     {
//         $hasil = $this->db->query("SELECT id_det,deskripsi,supplier,supplier_invoice,amount,rate,amount2,COUNT(header1) as jumlah,header1,header2,header3 FROM (SELECT * FROM (SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',1) header1, SPLIT_STRING(a.header2,',',1) header2, SPLIT_STRING(a.header3,',',1) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,1 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',2) header1, SPLIT_STRING(a.header2,',',2) header2, SPLIT_STRING(a.header3,',',2) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,2 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',3) header1, SPLIT_STRING(a.header2,',',3) header2, SPLIT_STRING(a.header3,',',3) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,3 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',4) header1, SPLIT_STRING(a.header2,',',4) header2, SPLIT_STRING(a.header3,',',4) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,4 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',5) header1, SPLIT_STRING(a.header2,',',5) header2, SPLIT_STRING(a.header3,',',5) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,5 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',6) header1, SPLIT_STRING(a.header2,',',6) header2, SPLIT_STRING(a.header3,',',6) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,6 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',7) header1, SPLIT_STRING(a.header2,',',7) header2, SPLIT_STRING(a.header3,',',7) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,7 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',8) header1, SPLIT_STRING(a.header2,',',8) header2, SPLIT_STRING(a.header3,',',8) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,8 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',9) header1, SPLIT_STRING(a.header2,',',9) header2, SPLIT_STRING(a.header3,',',9) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,9 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',10) header1, SPLIT_STRING(a.header2,',',10) header2, SPLIT_STRING(a.header3,',',10) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,10 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',11) header1, SPLIT_STRING(a.header2,',',11) header2, SPLIT_STRING(a.header3,',',11) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,11 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',12) header1, SPLIT_STRING(a.header2,',',12) header2, SPLIT_STRING(a.header3,',',12) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,12 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',13) header1, SPLIT_STRING(a.header2,',',13) header2, SPLIT_STRING(a.header3,',',13) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,13 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',14) header1, SPLIT_STRING(a.header2,',',14) header2, SPLIT_STRING(a.header3,',',14) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,14 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',15) header1, SPLIT_STRING(a.header2,',',15) header2, SPLIT_STRING(a.header3,',',15) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,15 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',16) header1, SPLIT_STRING(a.header2,',',16) header2, SPLIT_STRING(a.header3,',',16) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,16 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',17) header1, SPLIT_STRING(a.header2,',',17) header2, SPLIT_STRING(a.header3,',',17) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,17 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',18) header1, SPLIT_STRING(a.header2,',',18) header2, SPLIT_STRING(a.header3,',',18) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,18 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',19) header1, SPLIT_STRING(a.header2,',',19) header2, SPLIT_STRING(a.header3,',',19) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,19 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',20) header1, SPLIT_STRING(a.header2,',',20) header2, SPLIT_STRING(a.header3,',',20) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,20 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',21) header1, SPLIT_STRING(a.header2,',',21) header2, SPLIT_STRING(a.header3,',',21) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,21 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',22) header1, SPLIT_STRING(a.header2,',',22) header2, SPLIT_STRING(a.header3,',',22) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,22 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',23) header1, SPLIT_STRING(a.header2,',',23) header2, SPLIT_STRING(a.header3,',',23) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,23 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',24) header1, SPLIT_STRING(a.header2,',',24) header2, SPLIT_STRING(a.header3,',',24) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,24 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',25) header1, SPLIT_STRING(a.header2,',',25) header2, SPLIT_STRING(a.header3,',',25) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,25 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',26) header1, SPLIT_STRING(a.header2,',',26) header2, SPLIT_STRING(a.header3,',',26) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,26 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',27) header1, SPLIT_STRING(a.header2,',',27) header2, SPLIT_STRING(a.header3,',',27) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,27 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',28) header1, SPLIT_STRING(a.header2,',',28) header2, SPLIT_STRING(a.header3,',',28) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,28 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',29) header1, SPLIT_STRING(a.header2,',',29) header2, SPLIT_STRING(a.header3,',',29) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,29 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',30) header1, SPLIT_STRING(a.header2,',',30) header2, SPLIT_STRING(a.header3,',',30) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,30 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',31) header1, SPLIT_STRING(a.header2,',',31) header2, SPLIT_STRING(a.header3,',',31) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,31 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',32) header1, SPLIT_STRING(a.header2,',',32) header2, SPLIT_STRING(a.header3,',',32) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,32 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',33) header1, SPLIT_STRING(a.header2,',',33) header2, SPLIT_STRING(a.header3,',',33) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,33 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',34) header1, SPLIT_STRING(a.header2,',',34) header2, SPLIT_STRING(a.header3,',',34) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,34 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',35) header1, SPLIT_STRING(a.header2,',',35) header2, SPLIT_STRING(a.header3,',',35) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,35 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',36) header1, SPLIT_STRING(a.header2,',',36) header2, SPLIT_STRING(a.header3,',',36) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,36 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',37) header1, SPLIT_STRING(a.header2,',',37) header2, SPLIT_STRING(a.header3,',',37) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,37 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',38) header1, SPLIT_STRING(a.header2,',',38) header2, SPLIT_STRING(a.header3,',',38) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,38 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',39) header1, SPLIT_STRING(a.header2,',',39) header2, SPLIT_STRING(a.header3,',',39) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,39 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',40) header1, SPLIT_STRING(a.header2,',',40) header2, SPLIT_STRING(a.header3,',',40) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,40 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',41) header1, SPLIT_STRING(a.header2,',',41) header2, SPLIT_STRING(a.header3,',',41) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,41 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',42) header1, SPLIT_STRING(a.header2,',',42) header2, SPLIT_STRING(a.header3,',',42) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,42 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',43) header1, SPLIT_STRING(a.header2,',',43) header2, SPLIT_STRING(a.header3,',',43) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,43 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',44) header1, SPLIT_STRING(a.header2,',',44) header2, SPLIT_STRING(a.header3,',',44) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,44 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',45) header1, SPLIT_STRING(a.header2,',',45) header2, SPLIT_STRING(a.header3,',',45) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,45 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',46) header1, SPLIT_STRING(a.header2,',',46) header2, SPLIT_STRING(a.header3,',',46) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,46 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',47) header1, SPLIT_STRING(a.header2,',',47) header2, SPLIT_STRING(a.header3,',',47) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,47 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',48) header1, SPLIT_STRING(a.header2,',',48) header2, SPLIT_STRING(a.header3,',',48) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,48 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',49) header1, SPLIT_STRING(a.header2,',',49) header2, SPLIT_STRING(a.header3,',',49) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,49 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
// SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',50) header1, SPLIT_STRING(a.header2,',',50) header2, SPLIT_STRING(a.header3,',',50) header3, FORMAT(a.value,2) as amount, FORMAT(a.rate,2) as rate, FORMAT(a.amount,2) as amount2 ,50 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn) b ) c where c.id = '$id' GROUP BY c.id_det ORDER BY c.id_det,c.supplier_invoice asc");
//         return $hasil->result_array();
//     }


function report_debit_note_det_memo($id)
{
    $hasil = $this->db->query("SELECT * from (SELECT id,id_det,supplier,supplier_invoice,FORMAT(sum(amount),2) amount,format(rate,2) rate,FORMAT(sum(amount2),2) amount2, jumlah,header1,header2,header3 FROM (SELECT id,id_det,deskripsi,supplier,supplier_invoice,amount,rate,amount2,COUNT(header1) as jumlah,header1,header2,header3 FROM (SELECT * FROM (SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',1) header1, SPLIT_STRING(a.header2,',',1) header2, SPLIT_STRING(a.header3,',',1) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,1 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',2) header1, SPLIT_STRING(a.header2,',',2) header2, SPLIT_STRING(a.header3,',',2) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,2 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',3) header1, SPLIT_STRING(a.header2,',',3) header2, SPLIT_STRING(a.header3,',',3) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,3 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',4) header1, SPLIT_STRING(a.header2,',',4) header2, SPLIT_STRING(a.header3,',',4) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,4 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',5) header1, SPLIT_STRING(a.header2,',',5) header2, SPLIT_STRING(a.header3,',',5) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,5 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',6) header1, SPLIT_STRING(a.header2,',',6) header2, SPLIT_STRING(a.header3,',',6) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,6 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',7) header1, SPLIT_STRING(a.header2,',',7) header2, SPLIT_STRING(a.header3,',',7) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,7 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',8) header1, SPLIT_STRING(a.header2,',',8) header2, SPLIT_STRING(a.header3,',',8) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,8 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',9) header1, SPLIT_STRING(a.header2,',',9) header2, SPLIT_STRING(a.header3,',',9) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,9 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',10) header1, SPLIT_STRING(a.header2,',',10) header2, SPLIT_STRING(a.header3,',',10) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,10 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',11) header1, SPLIT_STRING(a.header2,',',11) header2, SPLIT_STRING(a.header3,',',11) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,11 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',12) header1, SPLIT_STRING(a.header2,',',12) header2, SPLIT_STRING(a.header3,',',12) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,12 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',13) header1, SPLIT_STRING(a.header2,',',13) header2, SPLIT_STRING(a.header3,',',13) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,13 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',14) header1, SPLIT_STRING(a.header2,',',14) header2, SPLIT_STRING(a.header3,',',14) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,14 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',15) header1, SPLIT_STRING(a.header2,',',15) header2, SPLIT_STRING(a.header3,',',15) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,15 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',16) header1, SPLIT_STRING(a.header2,',',16) header2, SPLIT_STRING(a.header3,',',16) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,16 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',17) header1, SPLIT_STRING(a.header2,',',17) header2, SPLIT_STRING(a.header3,',',17) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,17 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',18) header1, SPLIT_STRING(a.header2,',',18) header2, SPLIT_STRING(a.header3,',',18) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,18 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',19) header1, SPLIT_STRING(a.header2,',',19) header2, SPLIT_STRING(a.header3,',',19) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,19 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',20) header1, SPLIT_STRING(a.header2,',',20) header2, SPLIT_STRING(a.header3,',',20) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,20 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',21) header1, SPLIT_STRING(a.header2,',',21) header2, SPLIT_STRING(a.header3,',',21) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,21 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',22) header1, SPLIT_STRING(a.header2,',',22) header2, SPLIT_STRING(a.header3,',',22) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,22 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',23) header1, SPLIT_STRING(a.header2,',',23) header2, SPLIT_STRING(a.header3,',',23) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,23 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',24) header1, SPLIT_STRING(a.header2,',',24) header2, SPLIT_STRING(a.header3,',',24) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,24 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',25) header1, SPLIT_STRING(a.header2,',',25) header2, SPLIT_STRING(a.header3,',',25) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,25 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',26) header1, SPLIT_STRING(a.header2,',',26) header2, SPLIT_STRING(a.header3,',',26) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,26 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',27) header1, SPLIT_STRING(a.header2,',',27) header2, SPLIT_STRING(a.header3,',',27) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,27 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',28) header1, SPLIT_STRING(a.header2,',',28) header2, SPLIT_STRING(a.header3,',',28) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,28 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',29) header1, SPLIT_STRING(a.header2,',',29) header2, SPLIT_STRING(a.header3,',',29) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,29 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',30) header1, SPLIT_STRING(a.header2,',',30) header2, SPLIT_STRING(a.header3,',',30) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,30 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',31) header1, SPLIT_STRING(a.header2,',',31) header2, SPLIT_STRING(a.header3,',',31) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,31 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',32) header1, SPLIT_STRING(a.header2,',',32) header2, SPLIT_STRING(a.header3,',',32) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,32 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',33) header1, SPLIT_STRING(a.header2,',',33) header2, SPLIT_STRING(a.header3,',',33) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,33 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',34) header1, SPLIT_STRING(a.header2,',',34) header2, SPLIT_STRING(a.header3,',',34) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,34 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',35) header1, SPLIT_STRING(a.header2,',',35) header2, SPLIT_STRING(a.header3,',',35) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,35 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',36) header1, SPLIT_STRING(a.header2,',',36) header2, SPLIT_STRING(a.header3,',',36) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,36 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',37) header1, SPLIT_STRING(a.header2,',',37) header2, SPLIT_STRING(a.header3,',',37) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,37 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',38) header1, SPLIT_STRING(a.header2,',',38) header2, SPLIT_STRING(a.header3,',',38) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,38 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',39) header1, SPLIT_STRING(a.header2,',',39) header2, SPLIT_STRING(a.header3,',',39) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,39 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',40) header1, SPLIT_STRING(a.header2,',',40) header2, SPLIT_STRING(a.header3,',',40) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,40 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',41) header1, SPLIT_STRING(a.header2,',',41) header2, SPLIT_STRING(a.header3,',',41) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,41 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',42) header1, SPLIT_STRING(a.header2,',',42) header2, SPLIT_STRING(a.header3,',',42) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,42 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',43) header1, SPLIT_STRING(a.header2,',',43) header2, SPLIT_STRING(a.header3,',',43) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,43 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',44) header1, SPLIT_STRING(a.header2,',',44) header2, SPLIT_STRING(a.header3,',',44) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,44 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',45) header1, SPLIT_STRING(a.header2,',',45) header2, SPLIT_STRING(a.header3,',',45) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,45 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',46) header1, SPLIT_STRING(a.header2,',',46) header2, SPLIT_STRING(a.header3,',',46) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,46 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',47) header1, SPLIT_STRING(a.header2,',',47) header2, SPLIT_STRING(a.header3,',',47) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,47 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',48) header1, SPLIT_STRING(a.header2,',',48) header2, SPLIT_STRING(a.header3,',',48) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,48 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',49) header1, SPLIT_STRING(a.header2,',',49) header2, SPLIT_STRING(a.header3,',',49) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,49 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn union
        SELECT b.id,a.id as id_det, a.deskripsi, a.supplier, a.supplier_invoice,SPLIT_STRING(a.header1,',',50) header1, SPLIT_STRING(a.header2,',',50) header2, SPLIT_STRING(a.header3,',',50) header3, Round(a.value,2) as amount, Round(a.rate,2) as rate, Round(a.amount,2) as amount2 ,50 as nomor FROM tbl_debitnote_det AS a INNER JOIN tbl_debitnote_h AS b ON a.no_dn = b.no_dn) b ) c where c.id = '$id' GROUP BY c.id_det ORDER BY c.id_det,c.supplier_invoice asc) a GROUP BY supplier_invoice) a left JOIN
(select b.id iddn,a.supplier_invoice,a.no_dn,a.deskripsi from tbl_debitnote_det a inner join tbl_debitnote_h b on b.no_dn = a.no_dn where deskripsi != '' GROUP BY a.supplier_invoice,b.id) b on b.supplier_invoice = a.supplier_invoice and b.iddn = a.id where amount2 != 0");
return $hasil->result_array();
}

function report_proforma_invoice_detail($id)
{
    // Harga satuan dicetak apa adanya - lihat load_so_detail_proforma_temporary().
    $harga = "TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM FORMAT(a.unit_price, 10)))";
    // UOM-nya ikut dibaca - satuannya memang tersimpan per baris SO, dan
    // tanpa ini kolom UOM di cetakannya selalu strip.
    $hasil = $this->db->query("SELECT b.id, a.no_invoice_proforma, a.no_so, a.produk_detail, a.curr, FORMAT(a.qty, 2) AS qty,
      IFNULL(NULLIF(a.uom, ''), '-') AS uom,
      $harga AS unit_price,
      FORMAT(a.total_price, 2) AS total_price
      FROM tbl_invoice_proforma_detail_so AS a INNER JOIN
      tbl_invoice_proforma AS b ON a.no_invoice_proforma = b.no_proforma_invoice
      WHERE b.id = '$id' ");
    return $hasil->result_array();
}

    //ubah september
function report_proforma_invoice_detail_cbd($id)
{
    // UOM-nya ikut dibaca - lihat report_proforma_invoice_detail().
    $hasil = $this->db->query("SELECT b.id, a.no_invoice_proforma, a.no_so, a.produk_detail, a.curr, FORMAT(a.qty, 2) AS qty,
      IFNULL(NULLIF(a.uom, ''), '-') AS uom,
      FORMAT(a.unit_price, 2) AS unit_price,
      FORMAT(a.total_price, 2) AS total_price
      FROM tbl_invoice_proforma_detail_so_dp_cbd AS a INNER JOIN
      tbl_invoice_proforma_dp_cbd AS b ON a.no_invoice_proforma = b.no_proforma_invoice
      WHERE b.id = '$id' ");
    return $hasil->result_array();
}
    //ubah september
function report_proforma_invoice_total($id)
{
    $hasil = $this->db->query("SELECT a.curr,
      SUM(a.qty) AS qty, 
      SUM(a.unit_price) AS unit_price, 
      SUM(a.total_price) AS total_price
      FROM tbl_invoice_proforma_detail_so AS a INNER JOIN 
      tbl_invoice_proforma AS b ON a.no_invoice_proforma = b.no_proforma_invoice
      WHERE b.id = '$id' ");
    return $hasil->row_array();
}


    //ubah september
function report_proforma_invoice_total_cbd($id)
{
    $hasil = $this->db->query("SELECT a.curr,
      SUM(a.qty) AS qty, 
      SUM(a.unit_price) AS unit_price, 
      SUM(a.total_price) AS total_price
      FROM tbl_invoice_proforma_detail_so_dp_cbd AS a INNER JOIN 
      tbl_invoice_proforma_dp_cbd AS b ON a.no_invoice_proforma = b.no_proforma_invoice
      WHERE b.id = '$id' ");
    return $hasil->row_array();
}
    //ubah september
function report_proforma_invoice_grandtotal($id)
{
    // dp ikut dibaca - nilainya dicetak di PDF, di bawah Grand Total.
    $hasil = $this->db->query("SELECT type_diskon,diskon,twot,ppn,total,dp from tbl_invoice_proforma where id = '$id'");
    return $hasil->row_array();
}

    //ubah september
function report_proforma_diskon($id)
{
    $hasil = $this->db->query("SELECT if(type_diskon = '%',sum(a.total_price) * diskon/100,diskon) as diskon from tbl_invoice_proforma_detail_so a inner join tbl_invoice_proforma b ON a.no_invoice_proforma = b.no_proforma_invoice where b.id = '$id'");
    return $hasil->row_array();
}


    //ubah september
function report_proforma_invoice_grandtotal_cbd($id)
{
    $hasil = $this->db->query("SELECT type_diskon,diskon,twot,ppn,total from tbl_invoice_proforma_dp_cbd where id = '$id'");
    return $hasil->row_array();
}

    //ubah september
function report_proforma_diskon_cbd($id)
{
    $hasil = $this->db->query("SELECT if(type_diskon = '%',sum(a.total_price) * diskon/100,diskon) as diskon from tbl_invoice_proforma_detail_so_dp_cbd a inner join tbl_invoice_proforma_dp_cbd b ON a.no_invoice_proforma = b.no_proforma_invoice where b.id = '$id'");
    return $hasil->row_array();
}

    //Return Invoice

function get_kode_return_invoice($kode_inv)
{

    $q = $this->db->query("SELECT MAX(RIGHT(no_return_invoice, 4)) AS kd_max 
      FROM tbl_invoice_return
      WHERE YEAR(tgl_return_inv) = YEAR(CURRENT_DATE()) AND MONTH(tgl_return_inv) = MONTH(CURRENT_DATE()) AND STATUS <> 'CANCEL' ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return "IR/" . "$kode_inv/NAG/" . date('my') . "/" . $kd;
}

function cari_sjbpb_return($dt_dari, $dt_sampai, $id_customer)
{
        //Database Localhost/SB2
        // $hasil = $this->db->query("SELECT id, id_supplier, bpbno_int AS bpb_number, bppbno AS sj_number, bpbdate, curr, 
        //                                   FORMAT(qty, 2) AS qty, FORMAT(price, 2) AS price, FORMAT(qty * price, 2) AS total_price
        //                            FROM bpb 
        //                            WHERE bpbno_int LIKE 'FG/RI%' AND id_supplier = '$id_customer' AND bpbdate BETWEEN '$dt_dari' AND '$dt_sampai' ");
        // return $hasil->result_array();
        //
        //Database SignalBit
    $db_nag = $this->load->database('db_nag', TRUE);
    $hasil = $db_nag->query("SELECT id, id_supplier, bpbno_int AS bpb_number, bppbno AS sj_number, bpbdate, curr, 
        FORMAT(qty, 2) AS qty, FORMAT(price, 2) AS price, FORMAT(qty * price, 2) AS total_price
        FROM bpb 
        WHERE bpbno_int LIKE 'FG/RI%' AND id_supplier = '$id_customer' AND bpbdate BETWEEN '$dt_dari' AND '$dt_sampai' ");
    return $hasil->result_array();
}

function simpan_invoice_detail_return_temporary($data)
{
    $this->db->insert_batch('tbl_invoice_return_detail_temp', $data);
    return $this->db->insert_id();
}

function load_invoice_detail_return_temporary()
{
    $hasil = $this->db->query("SELECT id_bpb, bpb_number, sj_number, DATE_FORMAT(bpbdate, '%Y-%m-%d') AS bpbdate, curr,
      FORMAT(qty, 2) AS qty, FORMAT(price, 2) AS price, FORMAT(total_price, 2) AS total_price
      FROM tbl_invoice_return_detail_temp");
    return $hasil->result_array();
}

function delete_invoice_detail_return_temporary()
{
    $hasil = $this->db->query("DELETE FROM tbl_invoice_return_detail_temp");
    return $hasil;
}

function simpan_return_invoice_header($data)
{
    $this->db->insert_batch('tbl_invoice_return', $data);
    return $this->db->insert_id();
}

function simpan_return_invoice_detail($data)
{
    $this->db->insert_batch('tbl_invoice_return_detail', $data);
    return $this->db->insert_id();
}

function cari_return_invoice($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    if ($id_customer == "all_customer") {
        $hasil = $this->db->query("SELECT a.id, a.no_return_invoice, DATE_FORMAT(a.tgl_return_inv, '%Y-%m-%d') AS tgl_return_inv, b.supplier AS customer, a.shipp, a.peb,
          c.type, a.status, a.nrp, a.no_invoice_asal, FORMAT(SUM(d.total_price), 2) AS amount
          FROM tbl_invoice_return AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
          tbl_invoice_return_detail AS d ON a.no_return_invoice = d.no_invoice_return     
          WHERE a.status = 'POST' AND a.tgl_return_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
          GROUP BY a.no_return_invoice ");
        return $hasil->result_array();
    } else {
        $hasil = $this->db->query("SELECT a.id, a.no_return_invoice, DATE_FORMAT(a.tgl_return_inv, '%Y-%m-%d') AS tgl_return_inv, b.supplier AS customer, a.shipp, a.peb,
          c.type, a.status, a.nrp, a.no_invoice_asal, FORMAT(SUM(d.total_price), 2) AS amount
          FROM tbl_invoice_return AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
          tbl_invoice_return_detail AS d ON a.no_return_invoice = d.no_invoice_return  
          WHERE a.status = 'POST' AND a.tgl_return_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' AND a.id_customer = '$id_customer' 
          GROUP BY a.no_return_invoice ");
        return $hasil->result_array();
    }
}

function report_return_invoice($id)
{
    $hasil = $this->db->query("SELECT a.id, a.no_return_invoice AS no_return, DATE_FORMAT(a.tgl_return_inv, '%Y-%m-%d') AS date_return, b.supplier AS customer, a.shipp, a.peb,
      UPPER(c.type) AS type_, a.status, a.nrp, a.no_invoice_asal, IFNULL(b.alamat, '-') AS alamat,
      IFNULL(b.Phone, '-') AS phone, d.no_rek, d.nama_bank, d.v_bankaddress, d.curr
      FROM tbl_invoice_return AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
      masterbank AS d ON a.id_bank = d.id
      WHERE a.id = '$id' ");
    return $hasil->row_array();
}

function report_return_invoice_detail($id)
{
    $hasil = $this->db->query("SELECT b.id, a.no_invoice_return, a.bpb_number, a.curr, FORMAT(a.qty, 2) AS qty, 
      FORMAT(a.price, 2) AS price, 
      FORMAT(a.total_price, 2) AS total_price
      FROM tbl_invoice_return_detail AS a INNER JOIN 
      tbl_invoice_return AS b ON a.no_invoice_return = b.no_return_invoice
      WHERE b.id = '$id' ");
    return $hasil->result_array();
}

function report_return_invoice_total($id)
{
    $hasil = $this->db->query("SELECT a.curr,
      SUM(a.qty) AS qty, 
      SUM(a.price) AS price, 
      SUM(a.total_price) AS total_price
      FROM tbl_invoice_return_detail AS a INNER JOIN 
      tbl_invoice_return AS b ON a.no_invoice_return = b.no_return_invoice
      WHERE b.id = '$id' ");
    return $hasil->row_array();
}

    //ubah september


    //Debit Note
    //ubah september
// $pc dipakai buat prefix nomor DAN buat filter nomor urut terakhir - dulu
// 'NAG' di-hardcode disini, jadi walau user pilih NAK di dropdown (tampilan
// nomor sudah kelihatan benar "DN/NAK/..." karena di-swap di client), begitu
// disimpan fungsi ini dipanggil ULANG oleh simpandn_h() buat generate nomor
// final (cegah bentrok 2 user create bersamaan) dan SELALU balik ke NAG,
// nimpa NAK yang sudah dipilih user.
function get_kode_debitnote($pc = 'NAG')
{
    $pc = ($pc === 'NAK') ? 'NAK' : 'NAG';
    $query = $this->db->query("SELECT CONCAT('DN/$pc/',DATE_FORMAT(CURRENT_DATE(), '%m%y'),'/',LPAD((COALESCE(max(SUBSTR(no_dn,13)),0) + 1),4,0)) nomor from tbl_debitnote_h WHERE YEAR(tgl_dn) = YEAR (CURRENT_DATE()) AND profit_center = '$pc'");
        //
    $kd = "";
    if ($query->result()) {            
        foreach ($query->result() as $data) {
            $hasil = ($data->nomor);
        }
    } else {
        $hasil = 0;
    }

    return $hasil;
}

    // //ubah september
    // function ubahnomor_dn($kode)
    // {
    //     $q = $this->db->query("SELECT MAX(RIGHT(a.no_dn, 4)) AS kd_max 
    //                            FROM tbl_debitnote_h a inner join tbl_log b
    //                            WHERE YEAR(b.tanggal_input) = YEAR('$kode') AND MONTH(b.tanggal_input) = MONTH('$kode') ");
    //     //
    //     $kd = "";
    //     $nomor = "";
    //     if ($q->num_rows() > 0) {
    //         foreach ($q->result() as $k) {
    //             $tmp = ((int)$k->kd_max) + 1;
    //             $kd = sprintf("%04s", $tmp);
    //         }
    //     } else {
    //         $kd = "0001";
    //     }
    //     date_default_timezone_set('Asia/Jakarta');
    //     $nomor = "DN/NAG/" . date('my') . "/" . $kd;
    //     return $nomor;
    // }

function get_kode_kwt()
{
        // $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tanggal) = YEAR(CURRENT_DATE()) AND 
        //                        MONTH(tanggal) = MONTH(CURRENT_DATE())");
        //
        // $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tanggal) = YEAR(CURRENT_DATE()) AND 
        //                        MONTH(tanggal) = MONTH(CURRENT_DATE()) AND status <> 'POST' AND status <> 'CANCEL' ");
        //
    $q = $this->db->query("SELECT no_kwt, MAX(LEFT(no_kwt, 4)) AS kd_max FROM tbl_kwitansi WHERE YEAR(tgl_kwt) = YEAR(CURRENT_DATE()) ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return $kd . "/INV/NAG/" . date('Y') . "/KWT";
}

function save_debitnote($data)
{
    $this->db->insert_batch('tbl_debitnote', $data);
    return $this->db->insert_id();
}

function load_debitnote()
{
    $hasil = $this->db->query("SELECT a.id, a.no_debitnote, b.supplier AS customer, DATE_FORMAT(a.doc_date, '%Y-%m-%d') AS doc_date, 
      a.coa, FORMAT(a.value, 2) AS value_, a.description, a.duedate, a.status
      FROM tbl_debitnote AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.Id_Supplier
      WHERE a.status = 'DONE' ");
    return $hasil->result_array();
}

function cancel_debitnote($id)
{
    $hasil = $this->db->query("UPDATE tbl_debitnote SET status = 'CANCEL' WHERE id = '$id' ");
    return $hasil;
}

    //User Role 

function load_user()
{
    $hasil = $this->db->query("SELECT username, fullname FROM userpassword ORDER BY username ASC ");
    return $hasil->result_array();
}

function load_menu()
{
    $hasil = $this->db->query("SELECT menu, base_url, id FROM tbl_user_role");
    return $hasil->result_array();
}

function delete_before_userrole($user)
{
    $hasil = $this->db->query("DELETE FROM tbl_user_access WHERE user = '$user' ");
    return $hasil;
}

function delete_userrole($id)
{
    $this->db->query("DELETE FROM tbl_user_access WHERE id = '$id' ");
        // $this->db->delete('tbl_user_access', ['id' => $id]);
    return $db;
}    

function save_userrole($data)
{
    $this->db->insert_batch('tbl_user_access', $data);
    return $this->db->result_array();
}

function load_user_access()
{
    $hasil = $this->db->query("SELECT b.id,b.user, a.menu, b.base_url
       FROM tbl_user_role AS a INNER JOIN tbl_user_access AS b ON a.id = b.menu_id where a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_1($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'main_menu_1' and a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_2($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status, a.ctg_menu
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'main_menu_2' and a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_3($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'report' and a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_4($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'main_menu_3' and a.status = 'Y'");
    return $hasil->result_array();
}
function load_user_access_5($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'kwitansi' and a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_6($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'alokasi' and a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_7($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'master' and a.status = 'Y'");
    return $hasil->result_array();
}

function load_user_access_reverse($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'doc_reverse' and a.status = 'Y'");
    return $hasil->result_array();
}

/**
 * Boleh memakai sebuah tombol berbahaya?
 *
 * Hak semacam ini didaftarkan sebagai satu baris di tbl_user_role dengan
 * menu_status-nya SENDIRI - bukan salah satu kelompok menu sidebar, jadi
 * barisnya tidak pernah muncul sebagai menu. Dia murni penanda hak akses,
 * dan langsung bisa dicentang per user di menu Master > User Role.
 *
 * Pola yang sama sudah dipakai tombol Refresh Dashboard ('dsb_refresh',
 * lihat Landingpage.php); ini membuatnya bisa dipakai ulang supaya
 * query-nya tidak ditulis lagi tiap kali ada tombol yang perlu dikunci.
 *
 * FALSE kalau haknya belum diberikan - termasuk kalau barisnya memang
 * belum ada karena migrasinya belum dijalankan. Menutup tombol itu arah
 * yang aman: lebih baik ditanyakan daripada terlanjur terpakai.
 */
function boleh_akses_menu($user, $menu_status)
{
    $r = $this->db->query("SELECT COUNT(*) AS cnt
           FROM tbl_user_role AS a
     INNER JOIN tbl_user_access AS b ON b.menu_id = a.id
          WHERE b.user = ? AND a.menu_status = ? AND a.status = 'Y'",
        array((string) $user, (string) $menu_status))->row_array();
    return !empty($r['cnt']);
}

function cari_usercancel($user)
{
    $hasil = $this->db->query("SELECT ar_calcelinv as cancel from userpassword where username = '$user' ");
    return $hasil->result_array();
}

function block_page($user, $menu_name)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.menu_id
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu = '$menu_name' ");
    return $hasil->row_array();
}


// ── Kwitansi: Debit Note ikut bisa ditarik ──────────────────────────────────
// Satu kwitansi boleh berisi campuran invoice & DN. Bagian DN baru hidup
// setelah migrations/20261020_kwitansi_debitnote.sql dijalankan; selama belum,
// layarnya tetap jalan seperti dulu (invoice saja).
//
// DN yang ditawarkan: sudah disetujui penuh, ditagihkan dalam rupiah, dan
// belum pernah masuk kwitansi lain.
const KWT_DN_STATUS = "('APPROVED','SECOND APPROVED')";

/** Kolom penanda dari migrasi 20261020 sudah ada semua? */
public function kwt_dn_siap()
{
    return in_array('no_kwt', $this->db->list_fields('tbl_debitnote_h'), true)
        && in_array('sumber', $this->db->list_fields('tbl_kwitansi_detail'), true)
        && in_array('sumber', $this->db->list_fields('tbl_kwt_temp'), true);
}

/** Buang kolom yang belum ada di tabelnya, supaya insert tidak gagal. */
private function kwt_buang_kolom($tabel, $rows)
{
    if (empty($rows)) {
        return $rows;
    }
    $kolom = $this->db->list_fields($tabel);
    foreach ($rows as &$row) {
        foreach (array_keys($row) as $k) {
            if (!in_array($k, $kolom, true)) {
                unset($row[$k]);
            }
        }
    }
    unset($row);
    return $rows;
}

/**
 * Nilai DN yang ditagihkan ke customer = eqv_curr (nilai dalam to_curr).
 * Yang dipakai kwitansi cuma DN yang to_curr-nya IDR - kwitansi nilainya
 * rupiah dan terbilangnya pakai Rupiah.
 */
private function kwt_sql_dn($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer)
{
    $status = self::KWT_DN_STATUS;
    return "(SELECT DISTINCT dn.no_dn AS no_invoice, UPPER(ms.supplier) AS customer, '-' AS shipp,
      '-' AS doc_type, '-' AS doc_number, dn.to_curr AS curr,
      DATE_FORMAT(dn.tgl_dn, '%Y-%m-%d') AS inv_date, 'Debit Note' AS type, dn.status, dn.id,
      '' AS id_type, ms.Id_Supplier AS id_customer,
      FORMAT(dn.eqv_curr, 2) AS amount, ROUND(dn.eqv_curr, 0) AS amount1, 'DN' AS sumber
      FROM tbl_debitnote_h AS dn INNER JOIN
      mastersupplier AS ms ON ms.id_supplier = dn.customer
      WHERE dn.tgl_dn BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND dn.customer = '$id_customer'
      AND dn.status IN $status AND dn.to_curr = 'IDR' AND (dn.no_kwt IS NULL OR dn.no_kwt = '')
      ORDER BY dn.id)";
}

function cari_invoice_kwt($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer)
{

 // Debit Note ikut ditawarkan kalau migrasi 20261020 sudah dijalankan.
 $bagian_dn = $this->kwt_dn_siap()
     ? " union " . $this->kwt_sql_dn($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer)
     : "";

 $hasil = $this->db->query("(SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number, e.curr,
  DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer,
  FORMAT((d.grand_total), 2) AS amount, round(d.grand_total,0) AS amount1, 'INV' AS sumber
  FROM  tbl_book_invoice AS a INNER JOIN
  mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
  tbl_type AS c ON a.id_type = c.id_type INNER JOIN
  tbl_invoice_pot AS d ON a.id = d.id_book_invoice  INNER JOIN
  tbl_invoice_detail as e on a.id=e.id_book_invoice      
  WHERE e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.id_customer = '$id_customer' and a.status like '%APPROVED%' and a.no_kwt is null  and e.curr = 'IDR'
  ORDER BY a.id) union                                                                      

  (SELECT distinct  f.no_inv AS no_invoice, UPPER(g.supplier) AS customer, f.shipp,                                     f.doc_type, f.doc_number,i.curr, 
  DATE_FORMAT(i.sj_date, '%Y-%m-%d') AS inv_date, f.type, f.status,f.id, f.type_so, g.Id_Supplier AS id_customer,
  FORMAT((h.grand_total), 2) AS amount,round(h.grand_total,0) AS amount1, 'INV' AS sumber
  FROM  tbl_invoice_nb AS f INNER JOIN
  mastersupplier AS g ON f.customer = g.id_supplier INNER JOIN 
  tbl_invoice_nb_pot AS h ON f.no_inv = h.no_inv INNER JOIN
  tbl_invoice_nb_detail as i on f.no_inv=i.no_inv      
  WHERE i.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND f.customer = '$id_customer' and f.status like '%APPROVED%' and f.no_kwt is null  and i.curr = 'IDR'
  ORDER BY f.id) $bagian_dn ");

 return $hasil->result_array();

}

function cari_kwitansi($dt_dari_kwt, $dt_sampai_kwt, $customer)
{
    // Kwitansi yang isinya Debit Note tidak ketemu lewat join ke tabel
    // invoice - barisnya dicari lewat tbl_debitnote_h. Tanpa ini, kwitansi
    // yang isinya DN saja tidak akan muncul di daftar.
    $saring_cust = ($customer == "all_customer") ? "" : " AND a.supp = '$customer'";
    $bagian_dn = $this->kwt_dn_siap()
        ? " union (SELECT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%Y-%m-%d') as tgl_kwt, UPPER(b.supplier) AS supp,
            FORMAT((a.total), 2) as total, a.terbilang as bilang, a.status, dn.to_curr as curr
            from tbl_kwitansi a inner join mastersupplier AS b ON a.supp = b.id_supplier
            inner join tbl_kwitansi_detail f on f.no_kwitansi = a.no_kwt
            inner join tbl_debitnote_h dn on dn.no_dn = f.no_invoice
            where a.tgl_kwt BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' $saring_cust GROUP BY a.id)"
        : "";

    if ($customer == "all_customer") {

     $hasil = $this->db->query("SELECT * from ((SELECT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%Y-%m-%d') as tgl_kwt, UPPER(b.supplier) AS supp, FORMAT((a.total), 2) as total, a.terbilang as bilang, a.status, c.curr from tbl_kwitansi a inner join mastersupplier AS b ON a.supp = b.id_supplier inner join tbl_kwitansi_detail f on f.no_kwitansi = a.no_kwt inner join tbl_book_invoice d on f.no_invoice = d.no_invoice inner JOIN tbl_invoice_detail c on d.id = c.id_book_invoice  where a.tgl_kwt BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt'  GROUP BY a.id) union
        (SELECT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%Y-%m-%d') as tgl_kwt, UPPER(b.supplier) AS supp, FORMAT((a.total), 2) as total, a.terbilang as bilang, a.status, c.curr from tbl_kwitansi a inner join mastersupplier AS b ON a.supp = b.id_supplier inner join tbl_kwitansi_detail f on f.no_kwitansi = a.no_kwt inner JOIN tbl_invoice_nb_detail c on f.no_invoice = c.no_inv  where a.tgl_kwt BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' GROUP BY a.id) $bagian_dn ) a ");

     return $hasil->result_array();
 } else {
    $hasil = $this->db->query("SELECT * from ((SELECT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%Y-%m-%d') as tgl_kwt, UPPER(b.supplier) AS supp, FORMAT((a.total), 2) as total, a.terbilang as bilang, a.status, c.curr from tbl_kwitansi a inner join mastersupplier AS b ON a.supp = b.id_supplier inner join tbl_kwitansi_detail f on f.no_kwitansi = a.no_kwt inner join tbl_book_invoice d on f.no_invoice = d.no_invoice inner JOIN tbl_invoice_detail c on d.id = c.id_book_invoice  where a.tgl_kwt BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' AND a.supp = '$customer' GROUP BY a.id) union
        (SELECT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%Y-%m-%d') as tgl_kwt, UPPER(b.supplier) AS supp, FORMAT((a.total), 2) as total, a.terbilang as bilang, a.status, c.curr from tbl_kwitansi a inner join mastersupplier AS b ON a.supp = b.id_supplier inner join tbl_kwitansi_detail f on f.no_kwitansi = a.no_kwt inner JOIN tbl_invoice_nb_detail c on f.no_invoice = c.no_inv  where a.tgl_kwt BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' AND a.supp = '$customer' GROUP BY a.id) $bagian_dn ) a");
    return $hasil->result_array();
}

}

function cari_view_kwitansi($no_kwt)
{
 // Baris Debit Note: nilainya dari tbl_debitnote_h (eqv_curr = yang
 // ditagihkan), bukan dari detail invoice.
 $bagian_dn = $this->kwt_dn_siap()
     ? " union (SELECT DISTINCT d.id, a.id as id_detail, a.no_invoice, a.invoice_date, a.customer, a.shipp,
        a.doc_type, a.doc_number, a.type, FORMAT(dn.eqv_curr, 2) as total, dn.to_curr as curr, a.style
        from tbl_kwitansi_detail a inner join tbl_debitnote_h dn on dn.no_dn = a.no_invoice
        inner join tbl_kwitansi d on d.no_kwt = a.no_kwitansi
        where d.id = '$no_kwt' GROUP BY a.no_invoice)"
     : "";

 $hasil = $this->db->query("(SELECT DISTINCT d.id, a.id as id_detail,a.no_invoice, a.invoice_date, a.customer, a.shipp, a.doc_type, a.doc_number, a.type, FORMAT(SUM(c.total_price), 2) as total, c.curr, a.style from tbl_kwitansi_detail a inner join tbl_book_invoice b on b.no_invoice = a.no_invoice inner JOIN tbl_invoice_detail c on b.id = c.id_book_invoice inner join tbl_kwitansi d on d.no_kwt = a.no_kwitansi where d.id = '$no_kwt' GROUP BY a.no_invoice) $bagian_dn");

 return $hasil->result_array();

}

function getType3($no_kwt)
{
    $hasil = $this->db->query("SELECT no_kwt, tgl_kwt, supp, total, terbilang, status from tbl_kwitansi where no_kwt = '$no_kwt' ");
    return $hasil->row();
}

    //ubah september
function get_alamat($kode)
{

    $hasil = $this->db->query("SELECT Id_Supplier,Supplier,alamat from mastersupplier where Id_Supplier = '$kode' ");
    return $hasil->row();
}

    //ubah september
function ubahnomor_dn($kode, $pc = 'NAG')
{

        // $hasil = $this->db->query("SELECT kata,concat(kata,nomor) as nomor from (select kata, if(LENGTH(nomor) >= 3, if(LENGTH(nomor) = 3,CONCAT('0',nomor),nomor),  if(LENGTH(nomor) = 1,CONCAT('000',nomor),CONCAT('00',nomor))) as nomor from (select kata,SUBSTR(nomor,13,4) +1 as nomor from (SELECT concat('DN/NAG/',if(MONTH('$kode') >=10,MONTH('$kode'),CONCAT('0',MONTH('$kode'))),substr(YEAR('$kode'),3,2),'/') as kata, ifnull(max(a.no_dn),0) AS nomor
        //                         FROM tbl_debitnote_h a inner join tbl_log b
        //                       WHERE YEAR(a.tgl_dn) = YEAR('$kode') AND MONTH(a.tgl_dn) = MONTH('$kode')) a) b) c ");

    $pc = ($pc === 'NAK') ? 'NAK' : 'NAG';
    // Nomor & pencarian nomor urut terakhir HARUS ikut profit_center yang lagi
    // dipilih - dulu 'NAG' di-hardcode disini, jadi tiap kali tanggal DN
    // diganti (onchange di field dn_date manggil fungsi ini), nomor yang tadinya
    // sudah diganti ke NAK ketimpa lagi jadi NAG.
    $hasil = $this->db->query("SELECT CONCAT('DN/$pc/',DATE_FORMAT('$kode', '%m%y'),'/',LPAD((COALESCE(max(SUBSTR(no_dn,13)),0) + 1),4,0)) nomor from tbl_debitnote_h WHERE YEAR(tgl_dn) = YEAR ('$kode') AND profit_center = '$pc' ");
    return $hasil->row();
}

    //ubah september
function ubahnomor_alo($kode)
{

    $hasil = $this->db->query("SELECT kata,concat(nomor,kata) as nomor from (select kata, if(LENGTH(nomor) >= 3, if(LENGTH(nomor) = 3,CONCAT('0',nomor),nomor),  if(LENGTH(nomor) = 1,CONCAT('000',nomor),CONCAT('00',nomor))) as nomor from (select kata,SUBSTR(nomor,1,4) +1 as nomor from (SELECT concat('/ALK/NAG/',if(MONTH('$kode') >=10,MONTH('$kode'),CONCAT('0',MONTH('$kode'))),substr(YEAR('$kode'),3,2)) as kata, ifnull(max(a.no_alk),0) AS nomor
        FROM tbl_alokasi a 
        WHERE YEAR(a.tgl_alk) = YEAR('$kode') AND MONTH(a.tgl_alk) = MONTH('$kode')) a) b) c");
    return $hasil->row();
}


    //ubah september tahun
function ubahnomor_kwt($kode)
{

    $hasil = $this->db->query("SELECT kata,concat(nomor,kata) as nomor from (select kata, if(LENGTH(nomor) >= 3, if(LENGTH(nomor) = 3,CONCAT('0',nomor),nomor),  if(LENGTH(nomor) = 1,CONCAT('000',nomor),CONCAT('00',nomor))) as nomor from (select kata,SUBSTR(nomor,1,4) +1 as nomor from (SELECT concat('/INV/NAG/',YEAR('$kode'),'/KWT') as kata, ifnull(max(a.no_kwt),0) AS nomor
        FROM tbl_kwitansi a 
        WHERE YEAR(a.tgl_kwt) = YEAR('$kode')) a) b) c");
    return $hasil->row();
}

    // //ubah september bln/thn
    // function ubahnomor_kwt($kode)
    // {

    //     $hasil = $this->db->query("SELECT kata,concat(nomor,kata) as nomor from (select kata, if(LENGTH(nomor) >= 3, if(LENGTH(nomor) = 3,CONCAT('0',nomor),nomor),  if(LENGTH(nomor) = 1,CONCAT('000',nomor),CONCAT('00',nomor))) as nomor from (select kata,SUBSTR(nomor,1,4) +1 as nomor from (SELECT concat('/INV/NAG/',if(MONTH('$kode') >=10,MONTH('$kode'),CONCAT('0',MONTH('$kode'))),substr(YEAR('$kode'),3,2),'/KWT') as kata, ifnull(max(a.no_kwt),0) AS nomor
    //                             FROM tbl_kwitansi a 
    //                           WHERE YEAR(a.tgl_kwt) = YEAR('$kode') AND MONTH(a.tgl_kwt) = MONTH('$kode')) a) b) c");
    //     return $hasil->row();
    // }

/**
 * Kwitansi yang mau dicetak, dicari dari id ATAU nomornya.
 *
 * Dibedakan dengan tegas: angka murni berarti id, selain itu nomor
 * kwitansi. Kalau tidak dipisah, MySQL diam-diam membaca
 * '0178/INV/NAG/2026/KWT' sebagai angka 178 waktu dibandingkan dengan
 * kolom id - dan yang ketemu kwitansi yang sama sekali lain.
 *
 * @return array|null baris tbl_kwitansi, atau NULL kalau tidak ada
 */
function kwitansi_untuk_cetak($kunci)
{
    $kunci = trim((string) $kunci);
    if ($kunci === '') {
        return NULL;
    }
    if (ctype_digit($kunci)) {
        return $this->db->query("SELECT * FROM tbl_kwitansi WHERE id = ? LIMIT 1",
            array((int) $kunci))->row_array();
    }
    return $this->db->query("SELECT * FROM tbl_kwitansi WHERE no_kwt = ? LIMIT 1",
        array($kunci))->row_array();
}

function cari_data_kwitansi($id)
{
    // Kepala kwitansi untuk cetakan PDF. Kwitansi yang isinya Debit Note
    // saja tidak ketemu lewat tabel invoice - dicari lewat tbl_debitnote_h.
    $bagian_dn = $this->kwt_dn_siap()
        ? " union
        SELECT DISTINCT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%d %M %Y') as tgl_kwt, format(round(a.total,0),0) as total, a.terbilang, dn.to_curr as curr, d.Supplier
        from tbl_kwitansi a inner join tbl_kwitansi_detail b on a.no_kwt = b.no_kwitansi
        INNER JOIN tbl_debitnote_h dn on dn.no_dn = b.no_invoice
        INNER JOIN mastersupplier d ON dn.customer = d.Id_Supplier where a.id = '$id'"
        : "";

    $hasil = $this->db->query("SELECT DISTINCT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%d %M %Y') as tgl_kwt, format(round(a.total,0),0) as total, a.terbilang, c.curr, d.Supplier from tbl_kwitansi a inner join tbl_book_invoice b on a.no_kwt = b.no_kwt INNER JOIN tbl_invoice_detail c on b.id = c.id_book_invoice INNER JOIN mastersupplier d ON b.id_customer = d.Id_Supplier where a.id = '$id'
        union
        SELECT DISTINCT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%d %M %Y') as tgl_kwt, format(round(a.total,0),0) as total, a.terbilang, c.curr, d.Supplier from tbl_kwitansi a inner join tbl_kwitansi_detail b on a.no_kwt = b.no_kwitansi INNER JOIN tbl_invoice_nb_detail c on b.no_invoice = c.no_inv INNER JOIN tbl_invoice_nb e on e.no_inv = c.no_inv INNER JOIN mastersupplier d ON e.customer = d.Id_Supplier where a.id = '$id'
        $bagian_dn");
    return $hasil->row_array();
}

function cari_data_kwitansi2($id)
{
    $hasil = $this->db->query("SELECT DISTINCT a.id, a.no_kwt, b.no_invoice, b.style from tbl_kwitansi a inner join tbl_kwitansi_detail b on a.no_kwt = b.no_kwitansi where a.id = '$id' and b.amount is null group by b.style ");
    return $hasil->result_array();
}

function update_tbl_kwitansi($id, $bilang)
{
    $hasil = $this->db->query("UPDATE tbl_kwitansi SET terbilang = '$bilang' WHERE no_kwt = '$id' ");
    return $hasil;
}

function cancel_kwitansi($id)
{
    $hasil = $this->db->query("UPDATE tbl_kwitansi SET status = 'Cancel' WHERE no_kwt = '$id' ");
    return $hasil;
}

    //ubah september
// Membatalkan Debit Note sekaligus melepas Memo & Req DN yang dipakainya,
// supaya keduanya bisa dipilih lagi di Create Debit Note.
// - Hanya DN berstatus POST (sama dengan aturan edit di update_debitnote);
//   cancel kedua kali otomatis ditolak tanpa mengubah apa pun.
// - Satu transaksi: header, memo, dan req berubah bersama atau tidak sama sekali.
// - Pelepasan hanya menyentuh baris yang no_dn-nya persis DN ini.
// - Req DN yang sudah di-Cancel di modulnya sendiri tidak dihidupkan lagi:
//   yang dikembalikan ke 'Post' hanya yang berstatus 'Processed'
//   (cari_no_req menampilkan status = 'Post' AND no_dn IS NULL).
// Mengembalikan array('status' => bool, 'message' => string, 'memo' => int, 'req' => int).
function cancel_debnote($no_dn)
{
    $no_dn = trim((string) $no_dn);
    if ($no_dn === '') {
        return array('status' => false, 'message' => 'Debit note number is empty.', 'memo' => 0, 'req' => 0);
    }

    $this->db->trans_start();

    // Kunci baris header supaya cancel/approve/edit bersamaan tidak balapan.
    $dn = $this->db->query("SELECT id, status FROM tbl_debitnote_h WHERE no_dn = ? FOR UPDATE", array($no_dn))->result_array();

    if (count($dn) !== 1 || $dn[0]['status'] !== 'POST') {
        $this->db->trans_complete();
        if (count($dn) === 0) {
            $pesan = 'Debit note ' . $no_dn . ' not found.';
        } elseif (count($dn) > 1) {
            // Memo & Req terkait lewat nomor DN; kalau nomornya kembar, melepas
            // berdasarkan nomor bisa mengenai DN lain - lebih aman ditolak.
            $pesan = 'Debit note number ' . $no_dn . ' is used more than once - cancel refused.';
        } else {
            $pesan = 'Debit note ' . $no_dn . ' cannot be cancelled (status: ' . $dn[0]['status'] . ').';
        }
        return array('status' => false, 'message' => $pesan, 'memo' => 0, 'req' => 0);
    }

    $jml_memo = $this->db->query("SELECT COUNT(*) AS n FROM memo_det WHERE no_dn = ?", array($no_dn))->row_array();
    $jml_req  = $this->db->query("SELECT COUNT(*) AS n FROM req_dn_h WHERE no_dn = ? AND status = 'Processed'", array($no_dn))->row_array();

    $this->db->query("UPDATE tbl_debitnote_h SET status = 'Cancel' WHERE id = ? AND status = 'POST'", array($dn[0]['id']));
    $this->db->query("UPDATE memo_det SET no_dn = NULL WHERE no_dn = ?", array($no_dn));
    $this->db->query("UPDATE req_dn_h SET no_dn = NULL, status = 'Post' WHERE no_dn = ? AND status = 'Processed'", array($no_dn));

    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
        return array('status' => false, 'message' => 'Cancel failed, nothing was changed. Please try again.', 'memo' => 0, 'req' => 0);
    }

    $memo = (int) (isset($jml_memo['n']) ? $jml_memo['n'] : 0);
    $req  = (int) (isset($jml_req['n']) ? $jml_req['n'] : 0);
    return array(
        'status'  => true,
        'message' => 'Debit note ' . $no_dn . ' cancelled. Released: ' . $memo . ' memo line(s), ' . $req . ' request DN.',
        'memo'    => $memo,
        'req'     => $req,
    );
}

function update_inv_kwt($id)
{
    $hasil = $this->db->query("UPDATE tbl_book_invoice SET no_kwt = null WHERE no_kwt = '$id' ");
    return $hasil;
}

function delete_kwt_detail_temporary()
{
    $hasil = $this->db->query("DELETE FROM tbl_kwt_temp");
    return $hasil;
}

    //ubah september
function get_rate()
{

    $query = $this->db->query("SELECT rate FROM masterrate WHERE id IN (SELECT MAX(id) FROM masterrate where v_codecurr = 'HARIAN' AND curr = 'USD')");
    foreach ($query->result() as $data) {
        $hasil = ($data->rate);
        $hasil2 = '1';
        if ($query->num_rows() > 0) {
            return $hasil;
        }else{
            return $hasil2;
        }
    }
}

function simpan_kwt_detail_temporary($data)
{
    // Kolom sumber dibuang kalau migrasinya belum dijalankan.
    $data = $this->kwt_buang_kolom('tbl_kwt_temp', $data);
    $this->db->insert_batch('tbl_kwt_temp', $data);
    return $this->db->insert_id();
}

function load_kwt_detail_temporary()
{
    // Baris DN: keterangannya diisi deskripsi baris pertama DN - tinggal
    // dirapikan user di kolom Style seperti baris invoice.
    $bagian_dn = $this->kwt_dn_siap()
        ? " union (SELECT DISTINCT a.no_invoice, a.invoice_date, a.customer, a.shipp, a.doc_type, a.doc_number, a.type, a.amount,
            (SELECT dd.deskripsi FROM tbl_debitnote_det dd WHERE dd.no_dn = dn.no_dn ORDER BY dd.id LIMIT 1) AS tipestyle,
            '' AS styleno, '' AS color, 'DN' AS sumber
            FROM tbl_kwt_temp a inner join tbl_debitnote_h dn on dn.no_dn = a.no_invoice
            WHERE a.sumber = 'DN' group by a.no_invoice)"
        : "";

    $hasil = $this->db->query(" (SELECT DISTINCT a.no_invoice, a.invoice_date, a.customer, a.shipp, a.doc_type, a.doc_number, a.type, a.amount, c.styleno AS tipestyle, c.styleno, c.color, 'INV' AS sumber FROM tbl_kwt_temp a inner join tbl_book_invoice b on b.no_invoice = a.no_invoice inner join tbl_invoice_detail c on c.id_book_invoice = b.id group by a.no_invoice) union
        (SELECT DISTINCT a.no_invoice, a.invoice_date, a.customer, a.shipp, a.doc_type, a.doc_number, a.type, a.amount, c.no_style AS tipestyle, c.no_style, c.color, 'INV' AS sumber FROM tbl_kwt_temp a inner join tbl_invoice_nb_detail c on c.no_inv = a.no_invoice group by a.no_invoice) $bagian_dn");
    return $hasil->result_array();
}

function update_style($id, $style)
{
    $hasil = $this->db->query("UPDATE tbl_kwitansi_detail SET style = '$style' WHERE id = '$id' ");
    return $hasil;
}


function simpan_kwt_detail($data)
{
    $data = $this->kwt_buang_kolom('tbl_kwitansi_detail', $data);
    $this->db->insert_batch('tbl_kwitansi_detail', $data);
    return $this->db->insert_id();
}

/**
 * Tandai DN sudah masuk kwitansi - supaya tidak bisa ditarik lagi di
 * kwitansi berikutnya. Sepadan dengan update_status_kwt_inv untuk invoice.
 */
function update_status_kwt_dn($no_dn, $no_kwt)
{
    if (!in_array('no_kwt', $this->db->list_fields('tbl_debitnote_h'), true)) {
        return false;
    }
    return $this->db->where('no_dn', $no_dn)->update('tbl_debitnote_h', array('no_kwt' => $no_kwt));
}

function update_status_kwt_inv($no_invoice, $no_kwt)
{
    // Dulu "return $hasil" padahal variabelnya tidak pernah diisi - cuma
    // bikin notice di log tiap kwitansi disimpan.
    return $this->db->query("UPDATE tbl_book_invoice SET no_kwt = '$no_kwt' WHERE no_invoice = '$no_invoice' ");
}

function update_status_kwt_inv2($no_invoice, $no_kwt)
{
    return $this->db->query("UPDATE tbl_invoice_nb SET no_kwt = '$no_kwt' WHERE no_inv = '$no_invoice' ");
}

function simpankwitansi($data)
{
    $this->db->insert_batch('tbl_kwitansi', $data);
    return $this->db->insert_id();
}

function get_kode_inv_nb($tanggal = null)
{
    date_default_timezone_set('Asia/Jakarta');
    if (!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $tanggal = date('Y-m-d');
    }

    $q = $this->db->query("SELECT no_inv, MAX(LEFT(no_inv, 4)) AS kd_max FROM tbl_invoice_nb WHERE YEAR(inv_date) = YEAR('$tanggal') AND
      MONTH(inv_date) = MONTH('$tanggal') ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    return $kd . "/INM/NAG/" . date('my', strtotime($tanggal));
}

function simpan_invoice_nb_detail($data, $created_by = null)
{
    $this->db->insert_batch('tbl_invoice_nb_detail', $data);
    $insert_id = $this->db->insert_id();

    // Log per baris - Create Invoice Manual tidak terhubung ke bppb sama sekali
    // (diinput manual), jadi old value selalu null (belum pernah ada sebelumnya).
    foreach ($data as $row) {
        $qty   = isset($row['qty'])        ? $row['qty']        : 0;
        $price = isset($row['unit_price']) ? $row['unit_price'] : 0;
        $total = isset($row['total'])      ? $row['total']      : ($qty * $price);
        if ($qty == 0 && $price == 0 && $total == 0) {
            continue;
        }
        $this->log_data_change(
            isset($row['no_inv']) ? $row['no_inv'] : null,
            'tbl_invoice_nb_detail',
            'Create Invoice Manual',
            'NAG',
            $created_by,
            'price_invoice',
            [
                'qty_old' => 0, 'qty_new' => $qty,
                'price_old' => 0, 'price_new' => $price,
                'total_old' => 0, 'total_new' => $total,
            ],
            isset($row['no_bppb']) ? $row['no_bppb'] : null,
            isset($row['no_so']) ? $row['no_so'] : null,
            isset($row['prod_item']) ? $row['prod_item'] : null,
            isset($row['curr']) ? $row['curr'] : null
        );
    }

    return $insert_id;
}

function report_invoice_nb($id)
{
    $hasil = $this->db->query("SELECT distinct a.no_inv as no_invoice, b.Supplier AS customer,
      IFNULL(b.alamat, '-') AS alamat, IFNULL(b.Phone, '-') AS phone, IFNULL(b.Email, '-') AS email,
      DATE_FORMAT(f.sj_date,'%d-%m-%Y') AS tgl_inv, UPPER(a.type) AS type, a.shipp, a.top_type AS type_top, a.top,
      a.status,
      e.no_rek, e.nama_bank,e.v_company, e.v_bankaddress, e.curr
      FROM tbl_invoice_nb AS a INNER JOIN 
      mastersupplier AS b ON a.customer = b.Id_Supplier INNER JOIN
      masterbank AS e ON a.bank = e.id  INNER join
      tbl_invoice_nb_detail as f on a.no_inv=f.no_inv
      WHERE a.id = '$id' ");
    return $hasil->row_array();
}

function group_user_nb($id)
{
    $hasil = $this->db->query("Select concat(UCASE(left(a.nama,1)),LCASE(SUBSTRING(a.nama,2))) as nama, DATE_FORMAT(tanggal_input,'%Y-%m-%d') tgl_input from tbl_log a inner join tbl_invoice_nb b on b.no_inv = a.doc_number where a.activity = 'Create invoice manual' and b.id = '$id' ");
    return $hasil->row_array();
}

function report_invoice_detail_nb($id)
{
    $hasil = $this->db->query("SELECT a.no_style as styleno, a.prod_grup as product_group,a.prod_item as  product_item, a.color, a.size, a.qty, format(round(a.unit_price,2),2) unit_price,a.diskon as disc, FORMAT(a.total, 2) AS total_price, a.uom, a.curr, a.id_bppb
       FROM tbl_invoice_nb_detail a inner join 
       tbl_invoice_nb b on b.no_inv = a.no_inv
       WHERE b.id = '$id' ORDER BY a.id_bppb asc ");
    return $hasil->result_array();
}

function report_invoice_pot_nb($id)
{
    $hasil = $this->db->query("SELECT b.id, b.no_inv as id_book_invoice, FORMAT(a.total, 2) AS total, FORMAT(a.diskon, 2) AS discount, FORMAT(a.dp, 2) AS dp, 
      FORMAT(a.retur, 2) AS retur, FORMAT(a.twot, 2) AS twot, FORMAT(a.vat, 2) AS vat, FORMAT(a.grand_total, 2) AS grand_total 
      FROM tbl_invoice_nb_pot a inner join 
      tbl_invoice_nb b on b.no_inv = a.no_inv
      WHERE b.id = '$id' ");
    return $hasil->row_array();
}

function group_bppb_number_nb($id)
{
    $hasil = $this->db->query("SELECT DISTINCT a.no_shipp as bppb_number
       FROM tbl_invoice_nb_detail a inner join 
       tbl_invoice_nb b on b.no_inv = a.no_inv
       WHERE b.id = '$id' ");
    return $hasil->result_array();
}

function group_so_number_nb($id)
{
    $hasil = $this->db->query("SELECT DISTINCT a.no_so as so_number
       FROM tbl_invoice_nb_detail a inner join 
       tbl_invoice_nb b on b.no_inv = a.no_inv
       WHERE b.id = '$id' ");
    return $hasil->result_array();
}
function group_curr_nb($id)
{
    $hasil = $this->db->query("SELECT DISTINCT a.curr as curr
       FROM tbl_invoice_nb_detail a inner join 
       tbl_invoice_nb b on b.no_inv = a.no_inv
       WHERE b.id = '$id' ");
    return $hasil->row_array();
}

function group_user($id)
{
    $hasil = $this->db->query("Select concat(UCASE(left(a.nama,1)),LCASE(SUBSTRING(a.nama,2))) as nama, DATE_FORMAT(tanggal_input,'%Y-%m-%d') tgl_input from tbl_log a inner join tbl_book_invoice b on b.no_invoice = a.doc_number where a.activity = 'Create invoice' and b.id = '$id' ");
    return $hasil->row_array();
}



function simpan_invoice_nb_pot($data)
{
    $this->db->insert_batch('tbl_invoice_nb_pot', $data);
    return $this->db->insert_id();
}

function simpan_invoice_nb($data)
{
    $this->db->insert_batch('tbl_invoice_nb', $data);
    return $this->db->insert_id();
}

function cari_invoice_nb($dt_dari_inv, $dt_sampai_inv, $id_customer)
{

    if ($id_customer == "all_customer") {
            // $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number, 
            //                               DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS inv_date, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer,
            //                               FORMAT((d.grand_total), 2) AS amount
            //                        FROM  tbl_book_invoice AS a INNER JOIN 
            //                               mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            //                               tbl_type AS c ON a.id_type = c.id_type INNER JOIN
            //                                tbl_invoice_pot AS d ON a.id = d.id_book_invoice       
            //                        WHERE a.tgl_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
            //                        ORDER BY a.id ");

     $hasil = $this->db->query("SELECT distinct  f.no_inv AS no_invoice, UPPER(g.supplier) AS customer, f.shipp,                                     f.doc_type, f.doc_number, 
      DATE_FORMAT(i.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(f.create_date, '%Y-%m-%d') AS tgl_inv, f.type, f.status,f.id, f.type_so, g.Id_Supplier AS id_customer,
      FORMAT((h.grand_total), 2) AS amount
      FROM  tbl_invoice_nb AS f INNER JOIN 
      mastersupplier AS g ON f.customer = g.id_supplier INNER JOIN 
      tbl_invoice_nb_pot AS h ON f.no_inv = h.no_inv INNER JOIN
      tbl_invoice_nb_detail as i on f.no_inv=i.no_inv      
      WHERE i.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
      ORDER BY f.id ");

     return $hasil->result_array();
 } else {
    $hasil = $this->db->query("SELECT distinct  f.no_inv AS no_invoice, UPPER(g.supplier) AS customer, f.shipp,                                     f.doc_type, f.doc_number, 
      DATE_FORMAT(i.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(f.create_date, '%Y-%m-%d') AS tgl_inv, f.type, f.status,f.id, f.type_so, g.Id_Supplier AS id_customer,
      FORMAT((h.grand_total), 2) AS amount
      FROM  tbl_invoice_nb AS f INNER JOIN 
      mastersupplier AS g ON f.customer = g.id_supplier INNER JOIN 
      tbl_invoice_nb_pot AS h ON f.no_inv = h.no_inv INNER JOIN
      tbl_invoice_nb_detail as i on f.no_inv=i.no_inv      
      WHERE i.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' AND f.customer = '$id_customer'
      ORDER BY f.id ");
    return $hasil->result_array();
}

}

function cari_inv_detail_nb($id)
{
    $hasil = $this->db->query("SELECT a.no_inv as no_invoice, b.no_so as so_number, b.no_bppb as bppb_Number, b.no_shipp as shipp_number, b.no_ws as ws, b.no_style as styleno, b.prod_grup as product_group, 
      b.prod_item as product_item, b.color, b.size, b.curr, b.uom, b.qty, b.unit_price, b.diskon as disc, FORMAT(b.total, 2) AS total_price
      FROM tbl_invoice_nb AS a INNER JOIN 
      tbl_invoice_nb_detail AS b ON a.no_inv = b.no_inv
      WHERE a.id = '$id' ");
    return $hasil->result_array();
}

function cancel_invoice_nb($id, $created_by = null)
{
    $old_rows = $this->db->query("SELECT no_inv, no_so, no_bppb, prod_item, qty, unit_price, total, curr FROM tbl_invoice_nb_detail WHERE no_inv = '$id' AND status <> 'CANCEL'")->result_array();

    $hasil = $this->db->query("UPDATE tbl_invoice_nb a inner join tbl_invoice_nb_detail b on a.no_inv = b.no_inv set a.status = 'CANCEL', b.status = 'CANCEL' where a.no_inv = '$id' ");

    foreach ($old_rows as $row) {
        $this->log_data_change(
            $row['no_inv'],
            'tbl_invoice_nb_detail',
            'Cancel Invoice Manual',
            'NAG',
            $created_by,
            'price_invoice',
            [
                'qty_old' => $row['qty'], 'qty_new' => 0,
                'price_old' => $row['unit_price'], 'price_new' => 0,
                'total_old' => $row['total'], 'total_new' => 0,
            ],
            $row['no_bppb'],
            $row['no_so'],
            $row['prod_item'],
            $row['curr']
        );
    }

    return $hasil;
}

function cancel_invoice_manual($id, $created_by = null)
{
    $old_rows = $this->db->query("SELECT no_inv, no_so, no_bppb, prod_item, qty, unit_price, total, curr FROM tbl_invoice_nb_detail WHERE no_inv = '$id' AND status <> 'CANCEL'")->result_array();

    $hasil = $this->db->query("UPDATE tbl_invoice_nb a inner join tbl_invoice_nb_detail b on a.no_inv = b.no_inv set a.status = 'CANCEL', b.status = 'CANCEL' where a.no_inv = '$id' ");

    foreach ($old_rows as $row) {
        $this->log_data_change(
            $row['no_inv'],
            'tbl_invoice_nb_detail',
            'Cancel Invoice Manual',
            'NAG',
            $created_by,
            'price_invoice',
            [
                'qty_old' => $row['qty'], 'qty_new' => 0,
                'price_old' => $row['unit_price'], 'price_new' => 0,
                'total_old' => $row['total'], 'total_new' => 0,
            ],
            $row['no_bppb'],
            $row['no_so'],
            $row['prod_item'],
            $row['curr']
        );
    }

    return $hasil;
}

function get_kode_id_nb()
{

    $q = $this->db->query("SELECT no_inv, MAX(id) AS kd_max FROM tbl_invoice_nb WHERE status <> 'CANCEL' ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
        }
    } else {
        $tmp = "1";
    }
    date_default_timezone_set('Asia/Jakarta');
    return $tmp;
}

function get_kode_top_nb()
{
    $hasil = $this->db->query("SELECT DISTINCT type from tbl_master_top where status = 'Active' ");
    return $hasil->result_array();
}

function cari_cost()
{
    $hasil = $this->db->query("SELECT id, no_cc as code_cost, cc_name as cost_name from b_master_cc where status = 'Active' ");
    return $hasil->result_array();
}

function cari_cost2()
{
    $hasil = $this->db->query("SELECT id, no_cc as code_cost, CONCAT(no_cc,' - ',cc_name) as cost_name from b_master_cc where status = 'Active' ");
    return $hasil->result_array();
}

function cari_coa()
{
    $hasil = $this->db->query("SELECT no_coa as id_coa, nama_coa as coa_name from mastercoa_v2 ");
    return $hasil->result_array();
}

function get_kode_alokasi()
{
        // $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tanggal) = YEAR(CURRENT_DATE()) AND 
        //                        MONTH(tanggal) = MONTH(CURRENT_DATE())");
        //
        // $q = $this->db->query("SELECT no_invoice, MAX(LEFT(no_invoice, 4)) AS kd_max FROM tbl_book_invoice WHERE YEAR(tanggal) = YEAR(CURRENT_DATE()) AND 
        //                        MONTH(tanggal) = MONTH(CURRENT_DATE()) AND status <> 'POST' AND status <> 'CANCEL' ");
        //
    $q = $this->db->query("SELECT a.no_alk, MAX(LEFT(a.no_alk, 4)) AS kd_max FROM tbl_alokasi a inner join tbl_log b on b.doc_number = a. no_alk WHERE YEAR(b.tanggal_doc) = YEAR(CURRENT_DATE()) AND 
      MONTH(b.tanggal_doc) = MONTH(CURRENT_DATE()) AND status <> 'CANCEL' ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%04s", $tmp);
        }
    } else {
        $kd = "0001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return $kd . "/ALK/NAG/" . date('my');
}
    //ubah september
function cari_invoice_alo($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer, $rate, $pwith)
{
    // Gabungkan invoice IDR & USD sekaligus, independen dari Payment With ($pwith) --
    // sebelumnya invoice yang currency-nya beda dari $pwith tersaring habis (tidak
    // pernah muncul di daftar), jadi bayar lintas-currency (IDR bayar USD / USD bayar
    // IDR) tidak mungkin. amount1 (yang akhirnya tersimpan ke tbl_alokasi_detail.amount)
    // tetap native currency invoice masing-masing supaya sisa outstanding invoice ke
    // depannya tetap konsisten dihitung; konversi ke currency pembayaran (bagi/kali rate)
    // dilakukan di JS (cari_data_invoic() & modal_get_amount()), bukan di sini.

    // Proforma Invoice ikut terbaca lewat BILLED TO-nya, bukan cuma lewat
    // pemilik SO-nya. Yang membayar uang mukanya pihak yang DITAGIH: kalau
    // Billed To-nya berbeda - mis. PI milik UNIFORM yang ditagihkan ke
    // INDONESIA MOROWALI INDUSTRIAL PARK - alokasi atas nama penagihnya dulu
    // tidak pernah bisa menemukan PI-nya, padahal uangnya dari situ.
    //
    // Nama yang dipajang di daftar tetap nama CUSTOMER-nya (b.supplier lewat
    // id_customer), supaya operator tahu PI itu sebenarnya milik siapa.
    //
    // tbl_invoice_proforma_dp_cbd itu VIEW ke tbl_invoice_proforma, dan kolom
    // billed_to-nya baru ikut sesudah
    // migrations/20261102_proforma_dp_cbd_view_billed_to.sql dijalankan.
    // Selama belum, saringannya persis seperti semula - bukan error.
    $pihakPI = $this->kolom_ada('tbl_invoice_proforma_dp_cbd', 'billed_to')
        ? "(a.id_customer = '$id_customer' OR a.billed_to = '$id_customer')"
        : "a.id_customer = '$id_customer'";

    $hasil = $this->db->query("
(SELECT DISTINCT a.no_proforma_invoice AS no_invoice, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date, f.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
          a.status, a.id, if(h.amount is null,format(IF(a.value_dp = '0',a.total,a.value_dp), 0), format(((IF(a.value_dp = '0',a.total,a.value_dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) AS amount, if(h.amount is null,round((IF(a.value_dp = '0',a.total,a.value_dp)), 0),round(((IF(a.value_dp = '0',a.total,a.value_dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) as amountrate, if(h.amount is null,format((IF(a.value_dp = '0',a.total,a.value_dp)), 0),format(((IF(a.value_dp = '0',a.total,a.value_dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) as amountrate1, if(h.amount is null,round(IF(a.value_dp = '0',a.total,a.value_dp), 0), round(((IF(a.value_dp = '0',a.total,a.value_dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) AS amount1
          FROM  tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN
          tbl_invoice_proforma_detail_dp_cbd as e on a.no_proforma_invoice=e.no_invoice_proforma left JOIN 
          tbl_master_top AS f ON a.id_top = f.id left JOIN 
          tbl_duedate AS g ON a.id = g.id_invoice left join
          tbl_alokasi_detail as h on a.no_proforma_invoice = h.no_ref left join
          tbl_alokasi as i on h.no_alk = i.no_alk 
          WHERE a.tgl_proforma_inv BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND $pihakPI and a.status like '%APPROVED%' and if(h.amount is null,round(IF(a.value_dp = '0',a.total,a.value_dp), 0), round(((IF(a.value_dp = '0',a.total,a.value_dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) != '0' and e.curr = 'IDR' ORDER BY a.id) union
          (SELECT DISTINCT a.no_dn AS no_invoice, DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date, DATEDIFF(a.due_date,a.tgl_dn) as top, a.due_date AS duedate, UPPER(b.supplier) AS customer, a.to_curr, a.status, a.id, if(h.amount is null,format(a.eqv_curr, 0), format(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 0)) AS amount, if(h.amount is null,round((a.eqv_curr), 0),round(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 0)) as amountrate, if(h.amount is null,format((a.eqv_curr), 0),format(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 0)) as amountrate1, if(h.amount is null,round(a.eqv_curr, 0), round(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 0)) AS amount1
          FROM  tbl_debitnote_h AS a INNER JOIN 
          mastersupplier AS b ON a.customer = b.id_supplier left JOIN 
          tbl_alokasi_detail as h on a.no_dn = h.no_ref left join
          tbl_alokasi as i on h.no_alk = i.no_alk 
          WHERE a.tgl_dn BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(a.eqv_curr, 0), round(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 0)) != '0' and a.to_curr = 'IDR' ORDER BY a.id) 
          union
          (SELECT DISTINCT a.no_invoice AS no_invoice, DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, f.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
          a.status, a.id, if(h.amount is null,format(d.grand_total, 0), format(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) AS amount, if(h.amount is null,round((d.grand_total), 0),round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) as amountrate, if(h.amount is null,format((d.grand_total), 0),format(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) as amountrate1, if(h.amount is null,round(d.grand_total, 0), round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) AS amount1
          FROM  tbl_book_invoice AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN
          tbl_invoice_pot AS d ON a.id = d.id_book_invoice  INNER JOIN
          tbl_invoice_detail as e on a.id=e.id_book_invoice left JOIN 
          tbl_master_top AS f ON a.id_top = f.id left JOIN 
          tbl_duedate AS g ON a.id = g.id_invoice left join
          tbl_alokasi_detail as h on a.no_invoice = h.no_ref left join
          tbl_alokasi as i on h.no_alk = i.no_alk left join 
          saldoawal_ar as o on o.no_invoice = a.no_invoice
          WHERE a.profit_center = 'NAG' and o.no_invoice is null and e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.id_customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(d.grand_total, 0), round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) != '0' and e.curr = 'IDR' ORDER BY a.id )
          union
          (SELECT DISTINCT a.no_invoice AS no_invoice, DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, f.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
          a.status, a.id, if(h.amount is null,format(d.grand_total, 0), format(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) AS amount, if(h.amount is null,round((d.grand_total), 0),round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) as amountrate, if(h.amount is null,format((d.grand_total), 0),format(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) as amountrate1, if(h.amount is null,round(d.grand_total, 0), round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) AS amount1
          FROM  tbl_book_invoice AS a INNER JOIN 
          mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
          tbl_type AS c ON a.id_type = c.id_type INNER JOIN
          tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice  INNER JOIN
          tbl_invoice_detail_knitting as e on a.id=e.id_book_invoice left JOIN 
          tbl_master_top AS f ON a.id_top = f.id left JOIN 
          tbl_duedate AS g ON a.id = g.id_invoice left join
          tbl_alokasi_detail as h on a.no_invoice = h.no_ref left join
          tbl_alokasi as i on h.no_alk = i.no_alk left join 
          saldoawal_ar as o on o.no_invoice = a.no_invoice
          WHERE a.profit_center = 'NAK' and o.no_invoice is null and e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.id_customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(d.grand_total, 0), round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) > '0' and e.curr = 'IDR' ORDER BY a.id )
          union 
          (SELECT DISTINCT a.no_inv AS no_invoice, DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, a.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
          a.status, a.id, if(h.amount is null,format(d.grand_total, 0), format(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_inv)), 0)) AS amount, if(h.amount is null,round((d.grand_total), 0),round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_inv)), 0)) as amountrate, if(h.amount is null,format((d.grand_total), 0),format(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_inv)), 0)) as amountrate1, if(h.amount is null,round(d.grand_total, 0), round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_inv)), 0)) AS amount1
          FROM  tbl_invoice_nb AS a INNER JOIN 
          mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
          tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv  INNER JOIN
          tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
          tbl_duedate AS g ON a.id = g.id_invoice left join
          tbl_alokasi_detail as h on a.no_inv = h.no_ref left join
          tbl_alokasi as i on h.no_alk = i.no_alk left join 
          saldoawal_ar as o on o.no_invoice = a.no_inv
          WHERE o.no_invoice is null and e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(d.grand_total, 0), round(((d.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_inv)), 0)) != '0' and e.curr = 'IDR' ORDER BY a.id )
          union (select a.no_invoice, a.sj_date, a.top, a.due_date, a.customer, a.curr, a.status, a.id,

          if(h.amount is null,format(a.grand_total, 0), format(((a.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) AS amount, 
          if(h.amount is null,round((a.grand_total), 0),round(((a.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) as amountrate,
          if(h.amount is null,format((a.grand_total), 0),format(((a.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) as amountrate1,
          if(h.amount is null,round(a.grand_total, 0), round(((a.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) AS amount1
          from saldoawal_ar a left join tbl_alokasi_detail as h on a.no_invoice = h.no_ref left join tbl_alokasi as i on h.no_alk = i.no_alk  
          WHERE a.id_customer = '$id_customer' and a.status = 'APPROVED' and if(h.amount is null,round(a.grand_total, 0), round(((a.grand_total) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_invoice)), 0)) != '0' and a.curr = 'IDR' ORDER BY a.id)
        UNION ALL
(SELECT DISTINCT a.no_proforma_invoice AS no_invoice, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date, f.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
      a.status, a.id, if(h.amount is null,format(IF(a.dp = '0',a.total,a.dp), 0), format(((IF(a.dp = '0',a.total,a.dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) AS amount, if(h.amount is null,round((IF(a.dp = '0',a.total,a.dp)), 0),round(((IF(a.dp = '0',a.total,a.dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) as amountrate, if(h.amount is null,format((IF(a.dp = '0',a.total,a.dp)), 0),format(((IF(a.dp = '0',a.total,a.dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) as amountrate1, if(h.amount is null,round(IF(a.dp = '0',a.total,a.dp), 0), round(((IF(a.dp = '0',a.total,a.dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) AS amount1
      FROM  tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN
      tbl_invoice_proforma_detail_dp_cbd as e on a.no_proforma_invoice=e.no_invoice_proforma left JOIN 
      tbl_master_top AS f ON a.id_top = f.id left JOIN 
      tbl_duedate AS g ON a.id = g.id_invoice left join
      tbl_alokasi_detail as h on a.no_proforma_invoice = h.no_ref left join
      tbl_alokasi as i on h.no_alk = i.no_alk 
      WHERE a.tgl_proforma_inv BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND $pihakPI and a.status like '%APPROVED%' and if(h.amount is null,round(IF(a.dp = '0',a.total,a.dp), 0), round(((IF(a.dp = '0',a.total,a.dp)) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_proforma_invoice)), 0)) != '0' and e.curr = 'USD' ORDER BY a.id) union
      (SELECT DISTINCT a.no_dn AS no_invoice, DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date, DATEDIFF(a.due_date,a.tgl_dn) as top, a.due_date AS duedate, UPPER(b.supplier) AS customer, a.to_curr, a.status, a.id, if(h.amount is null,format(a.eqv_curr, 2), format(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 2)) AS amount, if(h.amount is null,round((a.eqv_curr * '$rate'), 2),round(((a.eqv_curr * '$rate') - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j where no_ref = a.no_dn)), 2)) as amountrate, if(h.amount is null,format((a.eqv_curr * '$rate'), 2),format(((a.eqv_curr * '$rate') - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j where no_ref = a.no_dn)), 2)) as amountrate1, if(h.amount is null,round(a.eqv_curr, 2), round(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 2)) AS amount1
      FROM  tbl_debitnote_h AS a INNER JOIN 
      mastersupplier AS b ON a.customer = b.id_supplier left JOIN 
      tbl_alokasi_detail as h on a.no_dn = h.no_ref left join
      tbl_alokasi as i on h.no_alk = i.no_alk 
      WHERE a.tgl_dn BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(a.eqv_curr, 2), round(((a.eqv_curr) - (select sum(j.amount) from tbl_alokasi_detail j where no_ref = a.no_dn)), 2)) != '0' and a.to_curr = 'USD' ORDER BY a.id) 
      union
      (SELECT DISTINCT a.no_invoice AS no_invoice, DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, f.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
      a.status, a.id, if(h.amount is null,format(d.grand_total, 2),format((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) AS amount, if(h.amount is null,round((d.grand_total  * '$rate'), 2),round(((d.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice))), 0)) as amountrate, if(h.amount is null,format((d.grand_total  * '$rate'), 2),format(((d.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice))), 0)) as amountrate1, if(h.amount is null,round(d.grand_total, 2),round((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) AS amount1
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN
      tbl_invoice_pot AS d ON a.id = d.id_book_invoice  INNER JOIN
      tbl_invoice_detail as e on a.id=e.id_book_invoice left JOIN 
      tbl_master_top AS f ON a.id_top = f.id left JOIN 
      tbl_duedate AS g ON a.id = g.id_invoice left join
      tbl_alokasi_detail as h on a.no_invoice = h.no_ref left join
      tbl_alokasi as i on h.no_alk = i.no_alk left join 
      saldoawal_ar as o on o.no_invoice = a.no_invoice
      WHERE a.profit_center = 'NAG' AND o.no_invoice is null and e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.id_customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(d.grand_total, 2),round((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) != '0' and e.curr = 'USD' ORDER BY a.id)
      union
      (SELECT DISTINCT a.no_invoice AS no_invoice, DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, f.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
      a.status, a.id, if(h.amount is null,format(d.grand_total, 2),format((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) AS amount, if(h.amount is null,round((d.grand_total  * '$rate'), 2),round(((d.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice))), 0)) as amountrate, if(h.amount is null,format((d.grand_total  * '$rate'), 2),format(((d.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice))), 0)) as amountrate1, if(h.amount is null,round(d.grand_total, 2),round((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) AS amount1
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN
      tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice  INNER JOIN
      tbl_invoice_detail_knitting as e on a.id=e.id_book_invoice left JOIN 
      tbl_master_top AS f ON a.id_top = f.id left JOIN 
      tbl_duedate AS g ON a.id = g.id_invoice left join
      tbl_alokasi_detail as h on a.no_invoice = h.no_ref left join
      tbl_alokasi as i on h.no_alk = i.no_alk left join 
      saldoawal_ar as o on o.no_invoice = a.no_invoice
      WHERE a.profit_center = 'NAK' AND o.no_invoice is null and e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.id_customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(d.grand_total, 2),round((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) > '0' and e.curr = 'USD' ORDER BY a.id) 
      union
      (SELECT DISTINCT a.no_inv AS no_invoice, DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, a.top, if(g.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(g.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate, UPPER(b.supplier) AS customer, e.curr,
      a.status, a.id, if(h.amount is null,format(d.grand_total, 2),format((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_inv)), 2)) AS amount, if(h.amount is null,round((d.grand_total  * '$rate'), 2),round(((d.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_inv))), 0)) as amountrate, if(h.amount is null,format((d.grand_total  * '$rate'), 2),format(((d.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_inv))), 0)) as amountrate1, if(h.amount is null,round(d.grand_total, 2),round((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_inv)), 2)) AS amount1
      FROM  tbl_invoice_nb AS a INNER JOIN 
      mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
      tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv  INNER JOIN
      tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
      tbl_duedate AS g ON a.id = g.id_invoice left join
      tbl_alokasi_detail as h on a.no_inv = h.no_ref left join
      tbl_alokasi as i on h.no_alk = i.no_alk left join 
      saldoawal_ar as o on o.no_invoice = a.no_inv
      WHERE o.no_invoice is null and e.sj_date BETWEEN '$dt_dari_invkwt' AND '$dt_sampai_invkwt' AND a.customer = '$id_customer' and a.status like '%APPROVED%' and if(h.amount is null,round(d.grand_total, 2),round((d.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_inv)), 2)) != '0' and e.curr = 'USD' ORDER BY a.id) 
      union
      (select a.no_invoice, a.sj_date, a.top, a.due_date, a.customer, a.curr, a.status, a.id,

      if(h.amount is null,format(a.grand_total, 2),format((a.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) AS amount, 
      if(h.amount is null,round((a.grand_total  * '$rate'), 2),round(((a.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice))), 0)) as amountrate,
      if(h.amount is null,format((a.grand_total  * '$rate'), 2),format(((a.grand_total  * '$rate' - (select sum(j.amount) * '$rate' from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice))), 0)) as amountrate1,
      if(h.amount is null,round(a.grand_total, 2),round((a.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) AS amount1
      from saldoawal_ar a left join tbl_alokasi_detail as h on a.no_invoice = h.no_ref left join tbl_alokasi as i on h.no_alk = i.no_alk  
      WHERE a.id_customer = '$id_customer' and a.status = 'APPROVED' and if(h.amount is null,round(a.grand_total, 2),round((a.grand_total- (select sum(j.amount) from tbl_alokasi_detail j left join tbl_alokasi as k on j.no_alk = k.no_alk where no_ref = a.no_invoice)), 2)) != '0' and a.curr = 'USD' ORDER BY a.id)
    ");

    // Proforma Invoice (DP / CBD / PI NON SO) ikut sebagai tagihan yang
    // dilunasi. Baris DP/CBD dari union lama digantikan versi ini supaya
    // nilainya seragam & Equivalent IDR-nya ikut kurs, seperti invoice.
    // Yang boleh digantikan HANYA nomor DP/CBD lama - nomor PI NON SO
    // bentuknya sama dengan nomor invoice, dan invoice-nya tidak boleh ikut
    // terbuang gara-gara itu.
    return $this->_gabung_pi_alokasi($hasil->result_array(),
        $this->pi_untuk_alokasi($dt_dari_invkwt, $dt_sampai_invkwt, $id_customer, $rate),
        'no_invoice', $this->_nomor_dp_cbd_lama());
}


function delete_invoice_detail_alo()
{
    $hasil = $this->db->query("DELETE FROM tbl_alokasi_temp");
    return $hasil;
}


function simpan_invoice_detail_alo($data)
{
    $data = (array) $data;

    // jenis_ref = baris ini dipilih sebagai PI atau sebagai invoice.
    // Nomornya saja tidak bisa dipakai membedakan: deret nomor Proforma
    // Invoice dan deret nomor invoice jalan sendiri-sendiri dan sama-sama
    // mulai 0001 tiap bulan, jadi satu nomor lazim dipakai dua dokumen.
    // Kolomnya baru ada sesudah migrations/20261203 - selama belum,
    // penandanya dibuang dulu supaya insert-nya tidak gagal.
    $ada = $this->kolom_ada('tbl_alokasi_temp', 'jenis_ref');
    foreach ($data as $i => $r) {
        if (!is_array($r)) { continue; }
        if (!$ada) { unset($data[$i]['jenis_ref']); continue; }
        $j = isset($r['jenis_ref']) ? strtoupper(trim((string) $r['jenis_ref'])) : '';
        // Yang tidak dikenali dikosongkan, bukan ditebak - baris kosong
        // diperlakukan seperti sebelum ada kolom ini.
        $data[$i]['jenis_ref'] = in_array($j, array('PI', 'INVOICE'), TRUE) ? $j : '';
    }
    if (!$data) { return 0; }

    $this->db->insert_batch('tbl_alokasi_temp', $data);
    return $this->db->insert_id();
}

    /**
 * Lengkapi COA baris Alokasi yang kosong.
 *
 * Yang dilengkapi cuma baris yang referensinya invoice dan invoicenya belum
 * punya no_coa. Aturannya sama dengan jurnal invoice: baris piutang di
 * mastercoa_v2 yang cocok dengan Local/Export invoicenya dan kategori
 * customernya (yang tidak terdaftar dianggap 'Third').
 *
 * Referensi lain dibiarkan - cuma teks yang dipajang diberi tanda '-' supaya
 * kolomnya tidak kosong melompong.
 */
function _lengkapi_coa_baris_alokasi($baris)
{
    $baris = (array) $baris;
    if (!$baris) {
        return $baris;
    }
    $kosong = function ($v) {
        $v = trim((string) $v);
        return $v === '' || $v === '-';
    };

    $perlu = array();
    foreach ($baris as $r) {
        if (is_array($r) && isset($r['ref_number']) && $kosong(isset($r['no_coa']) ? $r['no_coa'] : '')) {
            $perlu[trim((string) $r['ref_number'])] = TRUE;
        }
    }

    $coa = array();
    if ($perlu && $this->db->table_exists('tbl_book_invoice')) {
        $tanya = implode(',', array_fill(0, count($perlu), '?'));
        $hasil = $this->db->query("
            SELECT inv.no_invoice, coa.no_coa, coa.nama_coa
              FROM tbl_book_invoice inv
         LEFT JOIN (SELECT id_supplier, supplier_ctg FROM tbl_ctg_supplier
                     WHERE status = 'Y' GROUP BY id_supplier) sc
                ON sc.id_supplier = inv.id_customer
        INNER JOIN mastercoa_v2 coa
                ON coa.inv_type LIKE '%INV_debit%'
               AND coa.shipp_tipe = inv.shipp
               AND coa.cus_ctg LIKE CONCAT('%', IFNULL(sc.supplier_ctg, 'Third'), '%')
             WHERE inv.no_invoice IN ($tanya)
          GROUP BY inv.no_invoice
        ", array_keys($perlu))->result_array();
        foreach ($hasil as $b) {
            $coa[(string) $b['no_invoice']] = $b;
        }
    }

    foreach ($baris as $i => $r) {
        if (!is_array($r)) {
            continue;
        }
        $ref = isset($r['ref_number']) ? trim((string) $r['ref_number']) : '';
        if ($kosong(isset($r['no_coa']) ? $r['no_coa'] : '') && isset($coa[$ref])) {
            $baris[$i]['no_coa'] = (string) $coa[$ref]['no_coa'];
            $baris[$i]['nama_coa'] = (string) $coa[$ref]['nama_coa'];
            $baris[$i]['coa'] = trim($coa[$ref]['no_coa'] . ' ' . $coa[$ref]['nama_coa']);
            continue;
        }
        // Yang tetap tidak ketemu: kolomnya diberi tanda, bukan dibiarkan
        // kosong - supaya kelihatan memang tidak ada, bukan gagal dimuat.
        if ($kosong(isset($r['coa']) ? $r['coa'] : '')) {
            $no = isset($r['no_coa']) ? trim((string) $r['no_coa']) : '';
            $baris[$i]['coa'] = $no !== '' ? $no : '-';
        }
    }
    return $baris;
}
//ubah desember
/**
 * Gabungkan baris Proforma Invoice ke daftar referensi Alokasi.
 *
 * Baris lama yang nomornya sama DIGANTI - bukan ditambah - supaya DP/CBD
 * yang dulu sudah punya jalurnya sendiri tidak muncul dua kali, dan
 * nilainya seragam dengan PI NON SO yang sekarang ikut.
 *
 * $boleh_ganti membatasi nomor mana yang boleh digantikan. Yang digandakan
 * cuma DP/CBD - barisnya datang dua kali, dari tabel PI lama dan dari tabel
 * PI yang sekarang. Di luar itu nomor yang sama BUKAN dokumen yang sama:
 * nomor PI NON SO bentuknya persis nomor invoice, jadi tanpa batas ini
 * invoice sungguhan bisa terbuang dari daftar oleh proforma yang kebetulan
 * bernomor sama. NULL = tanpa batas (pemanggil yang memang cuma punya satu
 * jenis dokumen).
 */
private function _gabung_pi_alokasi($lama, $pi, $kunci = 'no_invoice', $boleh_ganti = NULL)
{
    $pi = (array) $pi;
    if (!$pi) {
        return (array) $lama;
    }
    $nomor = array();
    foreach ($pi as $r) {
        if (isset($r[$kunci])) { $nomor[trim((string) $r[$kunci])] = TRUE; }
    }
    $batas = NULL;
    if (is_array($boleh_ganti)) {
        $batas = array();
        foreach ($boleh_ganti as $n) { $batas[trim((string) $n)] = TRUE; }
    }
    $sisa = array();
    foreach ((array) $lama as $r) {
        $no = isset($r[$kunci]) ? trim((string) $r[$kunci]) : '';
        if ($no !== '' && isset($nomor[$no])
            && ($batas === NULL || isset($batas[$no]))) { continue; }
        $sisa[] = $r;
    }
    return array_merge($sisa, $pi);
}

/**
 * Nomor DP/CBD di tabel PI yang lama.
 *
 * Cuma nomor-nomor inilah yang benar-benar muncul dua kali di daftar
 * referensi Alokasi - lihat _gabung_pi_alokasi().
 */
private function _nomor_dp_cbd_lama()
{
    if (!$this->db->table_exists('tbl_invoice_proforma_dp_cbd')) {
        return array();
    }
    $nomor = array();
    foreach ($this->db->query("SELECT DISTINCT no_proforma_invoice
                                 FROM tbl_invoice_proforma_dp_cbd")->result_array() as $r) {
        $nomor[] = $r['no_proforma_invoice'];
    }
    return $nomor;
}

/**
 * Proforma Invoice yang bisa dilunasi lewat Alokasi.
 *
 * Yang ikut: DP, CBD & PI NON SO yang sudah di-approve dan belum lunas.
 * Nilainya TAGIHAN PENUH - sudah termasuk PPN, karena itu yang ditransfer
 * customer - dikurangi yang sudah pernah dialokasikan.
 *
 * Bentuk kolomnya sengaja disamakan dengan referensi lain di layar itu
 * (no_invoice / inv_date / duedate / curr / amount / amount1 / amountrate /
 * amountrate1), supaya layarnya tidak perlu tahu barisnya datang dari mana.
 */
/**
 * Mutasi PI (DP, CBD, PI NON SO) dalam satu periode - dipakai layar Report
 * Mutasi Invoice DP & CBD.
 *
 * Dulu laporannya membaca tabel PI yang lama (tbl_invoice_proforma_dp_cbd).
 * PI sekarang satu tabel dengan penanda type_pi, jadi laporannya ikut ke sana.
 * Potongannya diambil dari alokasi yang benar-benar terjadi - alokasi yang
 * dibatalkan barisnya memang dihapus, jadi otomatis tidak ikut terhitung.
 *
 *   Beginning = nilai PI yang dibuat SEBELUM periode, dikurangi yang sudah
 *               dialokasikan sebelum periode
 *   Addition  = nilai PI yang dibuat DI DALAM periode
 *   Deduction = yang dialokasikan DI DALAM periode
 *   Ending    = Beginning + Addition - Deduction
 *
 * PI yang ketiga angkanya nol tidak ikut - tidak ada mutasinya di periode itu.
 */
/**
 * COA uang muka penjualan - dipakai saringan Unearned Revenue.
 *
 * Penandanya sama dengan yang dipakai jurnal DP/CBD (mastercoa_v2.inv_type),
 * jadi daftarnya tidak mungkin berbeda dengan COA yang benar-benar dipakai
 * jurnalnya.
 */
function coa_uang_muka()
{
    if (!$this->db->table_exists('mastercoa_v2')) { return array(); }
    return $this->db->query("
        SELECT no_coa, nama_coa
          FROM mastercoa_v2
         WHERE IFNULL(inv_type, '') LIKE '%DP/CBD%'
      GROUP BY no_coa, nama_coa
      ORDER BY no_coa
    ")->result_array();
}

/**
 * Unearned Revenue (uang muka penjualan).
 *
 * Satu baris = satu uang muka: per COA, per dokumen (nomor Proforma Invoice
 * yang menerbitkannya), per customer. Isinya mutasi di periode yang dipilih:
 *
 *   Beginning = saldo sebelum periode
 *   Addition  = uang muka yang masuk di periode itu
 *   Deduction = yang dipakai di periode itu, dipisah dua:
 *               lewat Invoice, dan lewat memorial jurnal (GM)
 *   Ending    = Beginning + Addition - Deduction
 *
 * DARI MANA ANGKANYA
 * Jurnalnya sendiri tidak bisa dipakai sendirian: baris jurnal yang memotong
 * uang muka ditulis dengan nomor invoice dan reff_doc '-', jadi dari jurnal
 * saja tidak ketahuan uang muka PI yang mana yang dipakai. Karena itu:
 *
 *   1. Addition  <- tbl_alokasi_detail (baris alokasi yang COA-nya COA uang
 *                   muka). Di situlah nomor PI, nomor alokasi, nomor bank
 *                   masuk/memorial dan tanggalnya tercatat.
 *   2. Deduction <- tbl_invoice_proforma_alokasi: catatan "invoice ini
 *                   memakai PI itu sekian". Satu invoice boleh memakai
 *                   beberapa PI, jadi pemakaiannya terbagi tepat per PI.
 *   3. Sisanya   <- tbl_list_journal: baris di COA uang muka yang TIDAK
 *                   terwakili kedua catatan di atas - misalnya memorial yang
 *                   ditulis langsung di buku besar, atau pemakaian lama
 *                   sebelum catatan pemakaian PI ada. Barisnya dikenali dari
 *                   nomor jurnalnya sendiri, jadi tidak ada mutasi COA uang
 *                   muka yang hilang dari laporan ini.
 *
 * Alokasi yang dibatalkan tidak ikut - nomor banknya memang dikembalikan ke
 * daftar dan uang mukanya dianggap tidak pernah terjadi.
 *
 * Tanggalnya boleh kosong dua-duanya - artinya seluruh riwayat, dan saldo
 * awalnya nol karena tidak ada "sebelum periode".
 *
 * Umur uang mukanya dihitung dari tanggal masuknya sampai akhir periode, lalu
 * sisanya ditaruh di SATU kelompok umur - jumlah kolom aging selalu sama
 * dengan saldo akhirnya.
 */
/**
 * Daftar COA uang muka penjualan, sebagai tabel turunan siap di-JOIN.
 *
 * Penandanya sama dengan yang dipakai jurnal DP/CBD, jadi COA-nya tidak
 * ditulis mati di mana pun - tim AR cukup menyetel inv_type di mastercoa_v2.
 */
private function _sql_coa_uang_muka()
{
    return "(SELECT no_coa FROM mastercoa_v2
              WHERE IFNULL(inv_type, '') LIKE '%DP/CBD%' GROUP BY no_coa)";
}

/**
 * COA & KURS tiap nomor uang muka, sebagai tabel turunan (no_pi, no_coa, rate).
 *
 * Kursnya kurs BM/GM yang menerbitkan uang mukanya - BUKAN kurs invoice yang
 * nanti memakainya. Itulah kurs yang dipakai waktu uangnya masuk, jadi itu
 * pula nilai rupiah yang menempel di COA uang mukanya.
 *
 * Tiga sumbernya sengaja digabung, karena satu nomor uang muka bisa lahir
 * dari mana saja:
 *
 *   1. baris Alokasi      - kurs alokasinya
 *   2. saldo awal         - dihitung dari nilai rupiah yang diperiksa tim AR
 *   3. BM / GM langsung   - dihitung dari credit_idr / credit jurnalnya
 *
 * Kalau satu nomor didanai beberapa sumber berkurs beda, dipakai rata-rata
 * tertimbangnya, supaya pemakaiannya tidak menyisakan selisih kurs.
 *
 * Dipakai bersama oleh laporan Unearned Revenue (menempatkan pemakaian
 * di COA yang benar) dan jurnal approval invoice (menghitung selisih kurs
 * yang sudah terealisasi).
 */
private function _sql_kurs_uang_muka()
{
    $coa_um = $this->_sql_coa_uang_muka();

    $asal = "SELECT d2.no_ref AS no_pi, d2.coa AS no_coa,
                    ABS(d2.amount) AS bobot,
                    IFNULL(NULLIF(a2.rate, 0), 1) AS rate
               FROM tbl_alokasi_detail AS d2
         INNER JOIN tbl_alokasi AS a2 ON a2.no_alk = d2.no_alk
         INNER JOIN $coa_um AS c2 ON c2.no_coa = d2.coa
              WHERE IFNULL(a2.status, '') NOT LIKE 'CANCEL%'
                AND TRIM(IFNULL(d2.no_ref, '')) <> ''";

    // Uang muka saldo awal ikut didaftar di sini.
    //
    // Nomornya dari sistem lama, jadi tidak pernah punya baris alokasi -
    // tanpa ini COA-nya tidak ketemu, dan potongan invoice yang memakainya
    // HILANG dari laporan.
    if ($this->db->table_exists('tbl_uang_muka_awal')) {
        $asal .= "
          UNION ALL
             SELECT w2.no_dokumen, w2.no_coa,
                    ABS(w2.amount),
                    IF(IFNULL(w2.amount, 0) <> 0,
                       IFNULL(w2.amount_idr, 0) / w2.amount, 1)
               FROM tbl_uang_muka_awal AS w2
         INNER JOIN $coa_um AS c3 ON c3.no_coa = w2.no_coa
              WHERE w2.amount <> 0";
    }

    // Begitu juga BM / GM yang belum dialokasikan: nomornya bisa dipakai
    // langsung memotong invoice, jadi COA-nya harus bisa dicari lewat nomor
    // dokumennya - "bisa melalui nomor pi atau nomor BM nya".
    if ($this->db->table_exists('tbl_list_journal')) {
        $asal .= "
          UNION ALL
             SELECT j3.no_journal, j3.no_coa,
                    ABS(j3.credit),
                    IF(IFNULL(NULLIF(TRIM(j3.curr), ''), 'IDR') = 'IDR'
                       AND IFNULL(j3.rate, 1) <= 1.5, 1,
                       IF(IFNULL(j3.credit, 0) <> 0,
                          IFNULL(j3.credit_idr, 0) / j3.credit, 1))
               FROM tbl_list_journal AS j3
         INNER JOIN $coa_um AS c4 ON c4.no_coa = j3.no_coa
              WHERE IFNULL(j3.status, '') NOT LIKE 'CANCEL%'
                AND IFNULL(j3.credit, 0) > 0
                AND (UPPER(IFNULL(j3.no_journal, '')) LIKE 'BM/%'
                     OR UPPER(IFNULL(j3.no_journal, '')) LIKE 'GM/%')";
    }

    // Satu nomor bisa punya dua sumber sekaligus - saldo awal DAN alokasi
    // baru. Dikelompokkan dulu supaya pemakainya tidak menyambung dua kali.
    return "(SELECT u.no_pi, MAX(u.no_coa) AS no_coa,
                    IF(SUM(u.bobot) > 0,
                       SUM(u.bobot * u.rate) / SUM(u.bobot), MAX(u.rate)) AS rate
               FROM ($asal) AS u
              WHERE TRIM(IFNULL(u.no_pi, '')) <> ''
           GROUP BY u.no_pi)";
}

/**
 * Tanggal sebuah invoice, menurut SURAT JALANnya.
 *
 * Seluruh modul AR memakai tanggal SJ sebagai tanggal invoice, bukan
 * tgl_inv: laporan aging membacanya "a.sj_date inv_date, a.sj_date tgl_inv",
 * dan jurnal invoicenya "DATE_FORMAT(b.sj_date,'%Y-%m-%d') tgl_invoice".
 * tgl_inv sendiri baru terisi waktu invoicenya disetujui - selama masih
 * draft kolomnya NULL (5.027 dari 5.028 invoice draft di salinan terakhir),
 * sehingga saringan periode yang bersandar padanya membuang barisnya diam-
 * diam, padahal uang mukanya sudah terpakai.
 *
 * Dicari berurutan, karena satu kolom saja tidak pernah cukup:
 *
 *   1. kepala invoicenya        - terisi untuk invoice lokal yang sudah
 *                                 disetujui, dan cocok dengan rincinya di
 *                                 20.181 dari 20.200 invoice;
 *   2. rincian EKSPOR           - invoice ekspor TIDAK pernah mengisi kolom
 *                                 di kepalanya, SJ-nya cuma ada di sini -
 *                                 dan ini pula satu-satunya yang terisi
 *                                 selagi invoicenya masih draft;
 *   3. rincian lokal & knitting - jalur biasa;
 *   4. tgl_inv                  - kalau SJ-nya memang tidak ada di mana pun;
 *   5. tanggal potongannya dicatat - penjaga terakhir, supaya barisnya tidak
 *                                 pernah hilang tanpa suara seperti dulu.
 *
 * @param string $inv   alias tabel tbl_book_invoice
 * @param string $pakai alias tbl_invoice_proforma_alokasi, '' kalau tidak ada
 */
private function _sql_tgl_sj_invoice($inv, $pakai = '')
{
    $urut = array();
    if ($this->kolom_ada('tbl_book_invoice', 'sj_date')) {
        $urut[] = "$inv.sj_date";
    }
    foreach (array('tbl_book_invoice_exim_det', 'tbl_invoice_detail',
                   'tbl_invoice_detail_knitting') as $tabel) {
        if ($this->kolom_ada($tabel, 'sj_date')
            && $this->kolom_ada($tabel, 'id_book_invoice')) {
            $urut[] = "(SELECT MIN(sj.sj_date) FROM $tabel AS sj
                         WHERE sj.id_book_invoice = $inv.id)";
        }
    }
    $urut[] = "$inv.tgl_inv";
    if ($pakai !== '' && $this->kolom_ada('tbl_invoice_proforma_alokasi', 'created_at')) {
        $urut[] = "$pakai.created_at";
    }

    return count($urut) === 1 ? $urut[0] : 'COALESCE(' . implode(', ', $urut) . ')';
}

function subledger_uang_muka($dt_dari = '', $dt_sampai = '', $no_coa = '', $id_customer = '')
{
    foreach (array('tbl_alokasi', 'tbl_alokasi_detail', 'mastercoa_v2') as $tabel) {
        if (!$this->db->table_exists($tabel)) { return array(); }
    }

    $bentuk = function ($v) {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? (string) $v : NULL;
    };
    $dari   = $bentuk($dt_dari);
    $sampai = $bentuk($dt_sampai);

    // Sampai kapan laporannya dihitung. Tanpa tanggal akhir, seluruh riwayat
    // ikut dan umurnya dihitung sampai hari ini.
    $batas = $sampai === NULL ? date('Y-m-d') : $sampai;

    // Laporan ini DIMULAI di tanggal ini. COA uang muka sudah dipakai sejak
    // 2023, jauh sebelum alur Proforma Invoice & Alokasi ada, jadi mutasi
    // lamanya banyak yang tidak punya dokumen pasangan. Mutasi sebelum
    // tanggal ini tidak dihitung ulang - saldonya dimasukkan sekali lewat
    // tbl_uang_muka_awal (lihat migrations/20261027_uang_muka_saldo_awal.sql).
    $mulai = self::AWAL_UANG_MUKA;

    // Sebelum periode vs di dalam periode. Tanpa tanggal awal, tidak ada
    // "sebelum periode" - semuanya jadi mutasi.
    $sebelum = $dari === NULL ? '0' : "(m.tgl < '$dari')";
    $dalam   = $dari === NULL
        ? "(m.tgl <= '$batas')"
        : "(m.tgl BETWEEN '$dari' AND '$batas')";

    // Porsi DPP tiap Proforma Invoice. Yang masuk COA uang muka cuma DPP-nya;
    // PPN-nya langsung ke VAT OUT, jadi laporan ini pun menghitung DPP saja.
    // Rumusnya sama dengan yang dipakai jurnal alokasinya (twot / total).
    $adaDpp = $this->kolom_ada('tbl_invoice_proforma', 'twot')
           && $this->kolom_ada('tbl_invoice_proforma', 'total');
    $rasioDpp = function ($alias) use ($adaDpp) {
        if (!$adaDpp) { return '1'; }
        // Rasionya TIDAK dibulatkan di sini - kalau dibulatkan dulu, nilai
        // rupiahnya meleset beberapa rupiah waktu dikalikan kurs.
        return "IFNULL(IF(IFNULL($alias.total, 0) > 0 AND IFNULL($alias.twot, 0) > 0,
                          $alias.twot / $alias.total, 1), 1)";
    };

    // Nama profit center. Yang tersimpan di baris-barisnya cuma KODEnya
    // (NAG / NAK); namanya dibaca dari masternya supaya tidak ditulis mati
    // di dua tempat. Kode yang tidak ada di master dipajang apa adanya -
    // lebih berguna daripada kolom kosong.
    //
    // YANG KOSONG DIANGGAP NAG. Sumber datanya memang banyak yang belum
    // mengisi kolom ini - di salinan terakhir 16.204 dari 18.141 baris
    // tbl_alokasi_detail kosong - jadi tanpa bawaan ini kolomnya bolong di
    // sebagian besar baris. Ini bawaan SEMENTARA atas permintaan tim AR;
    // begitu datanya dibenahi di sumbernya, hapus IFNULL yang menyebut
    // 'NAG' di bawah supaya yang kosong kelihatan apa adanya lagi.
    $adaPC = $this->db->table_exists('master_pc');
    $namaPC = function ($kolom) use ($adaPC) {
        $kode = "IFNULL(NULLIF(TRIM($kolom), ''), 'NAG')";
        if (!$adaPC) { return $kode; }
        return "IFNULL((SELECT pc.nama_pc FROM master_pc AS pc
                         WHERE pc.kode_pc = $kode
                      ORDER BY IF(pc.status = 'Active', 0, 1), pc.id LIMIT 1),
                       $kode)";
    };

    $coa_um = $this->_sql_coa_uang_muka();
    $coa_pi = $this->_sql_kurs_uang_muka();

    /* ---------- 1. uang muka masuk: baris alokasi di COA uang muka ----------
       Nilai rupiahnya dihitung dari kurs alokasinya, bukan dari kolom eqp_idr
       barisnya - kolom itu nilai tagihannya, bukan yang dibayar. */
    // Tanggal dokumen bank masuk/memorialnya. Itu yang dipakai menyaring
    // periode - uang mukanya masuk waktu uangnya diterima, bukan waktu
    // alokasinya dibuat.
    $tglDoc = "IFNULL((SELECT MIN(jb.tgl_journal) FROM tbl_list_journal AS jb
                        WHERE jb.no_journal = a.doc_number), a.tgl_alk)";
    // Memorial bisa dua arah. Baris alokasi yang nilainya minus berarti
    // mengurangi uang muka, bukan menambah.
    $arahGM = "UPPER(IFNULL(a.doc_number, '')) LIKE 'GM/%'";

    $sumber = array("
        SELECT d.coa AS no_coa,
               IFNULL(NULLIF(TRIM(d.no_ref), ''), a.no_alk) AS no_dokumen,
               UPPER(IFNULL(NULLIF(TRIM(s.supplier), ''), a.customer)) AS customer,
               IFNULL(NULLIF(TRIM(a.curr), ''), 'IDR') AS curr,
               $tglDoc AS tgl,
               CASE WHEN d.amount < 0 AND $arahGM THEN 'DED_GM'
                    WHEN d.amount < 0 THEN 'DED_INV'
                    ELSE 'ADD' END AS jenis,
               ROUND(ABS(d.amount) * " . $rasioDpp('pd') . ", 4) AS nilai,
               ROUND(ABS(d.amount) * " . $rasioDpp('pd') . "
                     * IF(IFNULL(NULLIF(TRIM(a.curr), ''), 'IDR') = 'IDR',
                          1, IFNULL(NULLIF(a.rate, 0), 1)), 2) AS nilai_idr,
               a.no_alk AS no_alokasi,
               IFNULL(NULLIF(TRIM(a.doc_number), ''), '') AS no_bm,
               -- Tanggal bank masuk/memorialnya dari dokumen itu sendiri;
               -- kalau nomornya tidak ketemu di jurnal, dipakai tanggal
               -- alokasinya supaya kolomnya tidak kosong.
               $tglDoc AS tgl_bm,
               a.tgl_alk AS tgl_alokasi,
               CASE WHEN d.amount < 0 THEN a.doc_number ELSE '' END AS no_dok_pakai,
               '' AS no_pi_baris,
               '' AS payer_awal,
               " . $namaPC('d.profit_center') . " AS profit_center
          FROM tbl_alokasi_detail AS d
    INNER JOIN tbl_alokasi AS a ON a.no_alk = d.no_alk
    INNER JOIN $coa_um AS c ON c.no_coa = d.coa
     LEFT JOIN mastersupplier AS s ON s.Id_Supplier = a.customer
     " . ($adaDpp ? 'LEFT JOIN tbl_invoice_proforma AS pd
            ON pd.no_proforma_invoice = d.no_ref' : '') . "
         WHERE IFNULL(a.status, '') NOT LIKE 'CANCEL%'
           AND $tglDoc BETWEEN '$mulai' AND '$batas'
           AND d.amount <> 0");

    // Dipakai bagian 2b (nomor PI di baris BM/GM) dan query luarnya.
    $adaPI = $this->db->table_exists('tbl_invoice_proforma');

    /* ---------- 2. uang muka dipakai memotong invoice ---------- */
    $adaPakai = $this->db->table_exists('tbl_invoice_proforma_alokasi')
             && $this->db->table_exists('tbl_book_invoice');
    // Tanggal mutasinya = tanggal surat jalan invoicenya.
    //
    // Ditarik ke tanggal mulai laporan kalau surat jalannya lebih tua.
    // Catatan pemakaian uang muka baru ada sejak Oktober 2026, jadi tidak
    // satu pun barisnya sudah terhitung di saldo awal yang disusun tim AR
    // per 30 September - sementara surat jalannya bisa jauh lebih tua
    // (0004/E/NAG/1026 dikirim 2 Februari, invoicenya baru 20 Oktober).
    // Dibiarkan apa adanya, mutasi itu jatuh sebelum titik berangkat
    // laporannya dan hilang dari semua periode: saldo uang mukanya jadi
    // kelihatan lebih besar daripada yang sebenarnya - persis keluhan yang
    // bikin perbaikan ini ada.
    $tglInv = "GREATEST(IFNULL(" . $this->_sql_tgl_sj_invoice('bi', 'pa') . ", '$mulai'), '$mulai')";
    if ($adaPakai) {
        $sumber[] = "
        SELECT p.no_coa,
               pa.no_proforma_invoice AS no_dokumen,
               UPPER(IFNULL(NULLIF(TRIM(s2.supplier), ''), bi.id_customer)) AS customer,
               IFNULL(NULLIF(TRIM(pa.curr), ''), 'IDR') AS curr,
               $tglInv AS tgl,
               'DED_INV' AS jenis,
               ROUND(pa.amount * " . $rasioDpp('pp') . ", 4) AS nilai,
               ROUND(pa.amount * " . $rasioDpp('pp') . "
                     * IF(IFNULL(NULLIF(TRIM(pa.curr), ''), 'IDR') = 'IDR',
                          1, IFNULL(NULLIF(p.rate, 0), 1)), 2) AS nilai_idr,
               '' AS no_alokasi,
               '' AS no_bm,
               NULL AS tgl_bm,
               NULL AS tgl_alokasi,
               IFNULL(NULLIF(TRIM(pa.no_invoice), ''), bi.no_invoice) AS no_dok_pakai,
               '' AS no_pi_baris,
               '' AS payer_awal,
               " . $namaPC('bi.profit_center') . " AS profit_center
          FROM tbl_invoice_proforma_alokasi AS pa
    INNER JOIN tbl_book_invoice AS bi ON bi.id = pa.id_book_invoice
    INNER JOIN $coa_pi AS p ON p.no_pi = pa.no_proforma_invoice
     LEFT JOIN mastersupplier AS s2 ON s2.Id_Supplier = bi.id_customer
     " . ($adaDpp ? 'LEFT JOIN tbl_invoice_proforma AS pp
            ON pp.no_proforma_invoice = pa.no_proforma_invoice' : '') . "
         WHERE pa.amount <> 0
           AND $tglInv BETWEEN '$mulai' AND '$batas'
           AND IFNULL(bi.status, '') NOT LIKE 'CANCEL%'";
    }

    /* ---------- 2b. BM / GM yang BELUM dialokasikan ----------
       Uang masuk yang langsung mengkredit COA uang muka tanpa lewat menu
       Alokasi. Sebelumnya tidak ditampilkan sama sekali, jadi uang muka
       yang sudah diterima tapi belum dialokasikan tidak kelihatan.

       TIDAK dobel dengan bagian 1. Begitu sebuah BM/GM dialokasikan, yang
       mengkredit COA uang muka adalah jurnal ALOKASInya (no_journal =
       nomor ALK) - jurnal BM/GM-nya sendiri tidak ikut mengkredit COA itu.
       Sudah diperiksa di datanya: dari semua alokasi ke COA uang muka,
       tidak satu pun dokumen BM/GM-nya ikut mengkredit COA yang sama.
       Saringan NOT EXISTS di bawah tetap dipasang sebagai pengaman kalau
       suatu saat keduanya sama-sama menulis.

       Pengelompokannya SENGAJA memakai nomor jurnalnya, bukan reff_doc.
       Kalau reff_doc-nya kebetulan nomor PI, barisnya akan melebur dengan
       baris alokasi ke PI yang sama - dan nilainya berlipat. Nomor PI-nya
       tetap dipajang, tapi lewat kolom tampilan, bukan kunci baris. */
    if ($this->db->table_exists('tbl_list_journal')) {
        $belumDialokasi = "NOT EXISTS (
                    SELECT 1 FROM tbl_alokasi_detail AS dz
                      INNER JOIN tbl_alokasi AS az ON az.no_alk = dz.no_alk
                     WHERE az.doc_number = j.no_journal
                       AND dz.coa = j.no_coa
                       AND IFNULL(az.status, '') NOT LIKE 'CANCEL%')";
        // Nomor PI-nya cuma dipajang kalau reff_doc-nya memang Proforma
        // Invoice yang ada - supaya nomor DN / invoice tidak nyasar ke
        // kolom PI No.
        $piBM = $adaPI
            ? "IFNULL((SELECT pz.no_proforma_invoice FROM tbl_invoice_proforma AS pz
                        WHERE pz.no_proforma_invoice =
                              NULLIF(TRIM(NULLIF(TRIM(j.reff_doc), '-')), '') LIMIT 1), '')"
            : "''";
        // Siapa yang membayar - kolom buyer dulu, lalu Source bank masuknya.
        //
        // Keterangan jurnalnya sengaja TIDAK dipakai meskipun sebagian BM
        // menuliskan nama pembayarnya di situ: isinya teks bebas, dan untuk
        // GM biasanya malah penjelasan ("REKLAS JURNAL KARENA SALAH COA",
        // "SELISIH KURS ..."). Teks begitu tidak boleh nyasar ke kolom
        // Customer sebuah buku besar.
        //
        // Yang boleh dipakai sesudah buyer adalah SOURCE dokumen Bank Masuk
        // di aplikasi AP (tbl_bankin_arcollection.customer) - itu kolom nama
        // yang memang dipilih operator waktu membuat bank masuknya, bukan
        // teks bebas. Jurnal BM sering tidak mengisi buyer, jadi tanpa ini
        // kolom Customer & Payer kosong padahal namanya ada.
        //
        // Satu dokumen bisa punya beberapa baris di AP - diambil satu saja,
        // dan bukan dijumlah, supaya namanya tidak berlipat.
        $srcBM = $this->db->table_exists('tbl_bankin_arcollection')
            ? "(SELECT UPPER(TRIM(bk.customer)) FROM tbl_bankin_arcollection AS bk
                 WHERE bk.doc_num = j.no_journal
                   AND TRIM(IFNULL(bk.customer, '')) <> ''
              ORDER BY bk.id LIMIT 1)"
            : "NULL";
        $siapaBM = "UPPER(TRIM(IFNULL(IFNULL(
                        NULLIF(TRIM(NULLIF(TRIM(j.buyer), '-')), ''), $srcBM), '')))";
        $sumber[] = "
        SELECT j.no_coa,
               j.no_journal AS no_dokumen,
               $siapaBM AS customer,
               CASE WHEN TRIM(IFNULL(j.curr, '')) <> '' THEN j.curr
                    WHEN IFNULL(j.rate, 1) > 1.5 THEN '-'
                    ELSE 'IDR' END AS curr,
               j.tgl_journal AS tgl,
               'ADD' AS jenis,
               j.credit AS nilai,
               CASE WHEN IFNULL(NULLIF(TRIM(j.curr), ''), 'IDR') = 'IDR'
                         AND IFNULL(j.rate, 1) <= 1.5
                    THEN j.credit ELSE j.credit_idr END AS nilai_idr,
               '' AS no_alokasi,
               j.no_journal AS no_bm,
               j.tgl_journal AS tgl_bm,
               NULL AS tgl_alokasi,
               '' AS no_dok_pakai,
               $piBM AS no_pi_baris,
               -- Belum ada alokasi/PI yang bisa menyebut pihak lain, jadi
               -- yang ditagih sama dengan yang membayar.
               $siapaBM AS payer_awal,
               " . $namaPC('j.profit_center') . " AS profit_center
          FROM tbl_list_journal AS j
    INNER JOIN $coa_um AS c ON c.no_coa = j.no_coa
         WHERE j.tgl_journal BETWEEN '$mulai' AND '$batas'
           AND IFNULL(j.status, '') NOT LIKE 'CANCEL%'
           AND IFNULL(j.credit, 0) > 0
           -- Yang diminta cuma BM & GM. Kredit dari dokumen lain (mis. ALK)
           -- sudah diurus bagian 1.
           AND (UPPER(IFNULL(j.no_journal, '')) LIKE 'BM/%'
                OR UPPER(IFNULL(j.no_journal, '')) LIKE 'GM/%')
           AND $belumDialokasi";
    }

    /* ---------- 3. mutasi buku besar yang tidak terwakili dokumennya ----------
       Memorial yang ditulis langsung di buku besar, dan pemakaian lama dari
       sebelum catatan pemakaian PI ada. Tanpa bagian ini, mutasi COA uang
       muka bisa ada yang tidak muncul sama sekali di laporannya. */
    if ($this->db->table_exists('tbl_list_journal')) {
        $sudahDicatat = "NOT EXISTS (SELECT 1 FROM tbl_alokasi AS al
                                      WHERE al.no_alk = j.no_journal)";
        if ($adaPakai) {
            $sudahDicatat .= "
           AND NOT EXISTS (SELECT 1 FROM tbl_invoice_proforma_alokasi AS pz
                         LEFT JOIN tbl_book_invoice AS bz ON bz.id = pz.id_book_invoice
                            WHERE pz.no_invoice = j.no_journal
                               OR bz.no_invoice = j.no_journal)";
        }
        $sumber[] = "
        SELECT j.no_coa,
               IFNULL(NULLIF(TRIM(NULLIF(TRIM(j.reff_doc), '-')), ''), j.no_journal) AS no_dokumen,
               UPPER(TRIM(IFNULL(j.buyer, ''))) AS customer,
               CASE WHEN TRIM(IFNULL(j.curr, '')) <> '' THEN j.curr
                    -- Mata uangnya tidak tercatat: kurs selain 1 berarti valas,
                    -- jangan dilaporkan sebagai rupiah.
                    WHEN IFNULL(j.rate, 1) > 1.5 THEN '-'
                    ELSE 'IDR' END AS curr,
               j.tgl_journal AS tgl,
               CASE WHEN UPPER(IFNULL(j.no_journal, '')) LIKE 'GM/%'
                         THEN 'DED_GM' ELSE 'DED_INV' END AS jenis,
               j.debit AS nilai,
               -- Baris rupiah: nilai rupiahnya ya nilainya sendiri.
               CASE WHEN IFNULL(NULLIF(TRIM(j.curr), ''), 'IDR') = 'IDR'
                         AND IFNULL(j.rate, 1) <= 1.5
                    THEN j.debit ELSE j.debit_idr END AS nilai_idr,
               '' AS no_alokasi,
               '' AS no_bm,
               NULL AS tgl_bm,
               NULL AS tgl_alokasi,
               j.no_journal AS no_dok_pakai,
               '' AS no_pi_baris,
               '' AS payer_awal,
               " . $namaPC('j.profit_center') . " AS profit_center
          FROM tbl_list_journal AS j
    INNER JOIN $coa_um AS c ON c.no_coa = j.no_coa
         WHERE j.tgl_journal BETWEEN '$mulai' AND '$batas'
           AND IFNULL(j.status, '') NOT LIKE 'CANCEL%'
           -- Cuma sisi potongannya di sini. Sisi kreditnya diurus
           -- bagian 1b (BM/GM yang belum dialokasikan).
           AND IFNULL(j.debit, 0) > 0
           AND $sudahDicatat";
    }

    /* ---------- 4. saldo awal yang dimasukkan tim AR ----------
       Selalu masuk kolom Beginning Balance, berapa pun periode yang dipilih -
       isinya memang sisa sebelum laporan ini dimulai. */
    if ($this->db->table_exists('tbl_uang_muka_awal')) {
        // Kolom profit_center di tabel saldo awal baru ada sesudah
        // migrations/20261027_uang_muka_saldo_awal.sql dijalankan ULANG
        // (blok ALTER-nya). Selama belum, kolomnya ikut bawaan yang sama
        // dengan baris lain - jadi tidak ada baris yang kolomnya bolong,
        // sebelum maupun sesudah migrasinya dijalankan.
        // Urutannya: kolomnya sendiri, lalu JURNAL dokumen BM/GM-nya, baru
        // bawaan NAG. Tanpa langkah tengah itu uang muka knitting dipajang
        // sebagai garment - kolom profit_center di tabel saldo awal memang
        // banyak yang belum terisi, sementara jurnal dokumennya selalu tahu.
        // Baris jurnal di COA uang muka yang sama didahulukan.
        $kodeAwal = $this->kolom_ada('tbl_uang_muka_awal', 'profit_center')
            ? "NULLIF(TRIM(IFNULL(w.profit_center, '')), '')" : 'NULL';
        $pcDariJurnal = $this->db->table_exists('tbl_list_journal')
            ? "(SELECT NULLIF(TRIM(IFNULL(jw.profit_center, '')), '')
                  FROM tbl_list_journal AS jw
                 WHERE jw.no_journal = w.no_bm
                   AND TRIM(IFNULL(jw.profit_center, '')) <> ''
              ORDER BY IF(jw.no_coa = w.no_coa, 0, 1), jw.id LIMIT 1)"
            : 'NULL';
        $pcAwal = $namaPC("COALESCE($kodeAwal, $pcDariJurnal, '')");
        $sumber[] = "
        SELECT w.no_coa,
               w.no_dokumen,
               UPPER(IFNULL(NULLIF(TRIM(sw.supplier), ''),
                            IFNULL(NULLIF(TRIM(w.customer), ''), w.id_customer))) AS customer,
               IFNULL(NULLIF(TRIM(w.curr), ''), 'IDR') AS curr,
               IFNULL(w.tgl_masuk, DATE_SUB('$mulai', INTERVAL 1 DAY)) AS tgl,
               'AWAL' AS jenis,
               w.amount AS nilai,
               IF(IFNULL(NULLIF(TRIM(w.curr), ''), 'IDR') = 'IDR',
                  w.amount, w.amount_idr) AS nilai_idr,
               IFNULL(w.no_alokasi, '') AS no_alokasi,
               IFNULL(w.no_bm, '') AS no_bm,
               w.tgl_bm AS tgl_bm,
               w.tgl_alokasi AS tgl_alokasi,
               '' AS no_dok_pakai,
               IFNULL(w.no_pi, '') AS no_pi_baris,
               UPPER(IFNULL(NULLIF(TRIM(sp.supplier), ''),
                            IFNULL(TRIM(w.payer), ''))) AS payer_awal,
               $pcAwal AS profit_center
          FROM tbl_uang_muka_awal AS w
     LEFT JOIN mastersupplier AS sw ON sw.Id_Supplier = w.id_customer
     LEFT JOIN mastersupplier AS sp ON sp.Id_Supplier = w.payer
         WHERE w.amount <> 0 OR w.amount_idr <> 0";
    }

    // Tanggal PI & yang ditagih (payer) dibaca dari Proforma Invoice-nya.
    // Kolom billed_to baru ada sesudah migrasi 20261019b - kalau belum ada,
    // yang ditagih sama dengan customernya. ($adaPI disetel di atas.)
    $billedPI = $adaPI && $this->kolom_ada('tbl_invoice_proforma', 'billed_to')
        ? 'MIN(pi0.billed_to)' : 'NULL';
    $gabungPI = $adaPI
        ? "LEFT JOIN (SELECT pi0.no_proforma_invoice,
                             MIN(pi0.tgl_proforma_inv) AS tgl_pi,
                             $billedPI AS billed_to
                        FROM tbl_invoice_proforma AS pi0
                    GROUP BY pi0.no_proforma_invoice) AS pi
                  ON pi.no_proforma_invoice = x.no_dokumen
           LEFT JOIN mastersupplier AS sb ON sb.Id_Supplier = pi.billed_to"
        : '';
    // Nomor PI diisi HANYA kalau dokumennya memang Proforma Invoice -
    // alokasi ke nomor lain (DN, invoice, atau tanpa nomor) kolomnya strip.
    $kolomPI = $adaPI
        ? "IFNULL(NULLIF(x.no_pi_baris, ''), IFNULL(pi.no_proforma_invoice, '')) AS no_pi,
               DATE_FORMAT(pi.tgl_pi, '%Y-%m-%d') AS tgl_pi,
               UPPER(IFNULL(NULLIF(TRIM(x.payer_awal), ''),
                            IFNULL(NULLIF(TRIM(sb.supplier), ''), x.customer))) AS payer"
        : "IFNULL(NULLIF(x.no_pi_baris, ''), x.no_dokumen) AS no_pi,
               '' AS tgl_pi,
               UPPER(IFNULL(NULLIF(TRIM(x.payer_awal), ''), x.customer)) AS payer";

    // Saringannya dikenakan sesudah mutasinya digabung, supaya ketiga
    // sumbernya disaring dengan cara yang sama persis.
    $saring = array();
    $per_coa = '';
    if (trim((string) $no_coa) !== '') {
        $per_coa = ' AND m.no_coa = ?';
        $saring[] = trim((string) $no_coa);
    }
    $per_cust = '';
    if (trim((string) $id_customer) !== '') {
        $per_cust = " AND m.customer = (SELECT UPPER(TRIM(s3.supplier))
                                          FROM mastersupplier AS s3
                                         WHERE s3.Id_Supplier = ? LIMIT 1)";
        $saring[] = trim((string) $id_customer);
    }

    $gabung = implode("\n         UNION ALL\n", $sumber);

    $sql = "
        SELECT x.*,
               $kolomPI,
               ROUND(x.beginning + x.addition - x.deduction_invoice - x.deduction_gm, 4) AS ending,
               ROUND(x.beginning_idr + x.addition_idr - x.deduction_invoice_idr
                     - x.deduction_gm_idr, 2) AS ending_idr,
               DATEDIFF('$batas', IFNULL(x.tgl_masuk, x.tgl_awal)) AS umur_hari
          FROM (
                SELECT m.no_coa,
                       IFNULL(MAX(co.nama_coa), '-') AS nama_coa,
                       m.no_dokumen,
                       -- Nama customer BUKAN kunci baris - satu dokumen uang
                       -- muka cuma punya satu pemilik. Kalau ikut jadi kunci,
                       -- baris potongannya memisah begitu nama di invoice beda
                       -- dari nama di dokumen uang mukanya - dan itu lumrah:
                       -- yang membayar bisa bukan yang ditagih. Yang dipajang
                       -- nama dari sisi uang MASUK; itu yang punya uangnya.
                       IFNULL(MAX(CASE WHEN m.jenis IN ('ADD', 'AWAL')
                                       THEN NULLIF(m.customer, '') END),
                              MAX(NULLIF(m.customer, ''))) AS customer,
                       m.curr,
                       MIN(CASE WHEN m.jenis IN ('ADD', 'AWAL') THEN m.tgl END) AS tgl_masuk,
                       MAX(m.no_pi_baris) AS no_pi_baris,
                       MAX(NULLIF(m.payer_awal, '')) AS payer_awal,
                       GROUP_CONCAT(DISTINCT NULLIF(m.profit_center, '')
                                    SEPARATOR ', ') AS profit_center,
                       MIN(m.tgl) AS tgl_awal,

                       ROUND(SUM(CASE WHEN m.jenis = 'AWAL' THEN m.nilai
                                      WHEN $sebelum
                                      THEN IF(m.jenis = 'ADD', m.nilai, -m.nilai)
                                      ELSE 0 END), 4) AS beginning,
                       ROUND(SUM(CASE WHEN m.jenis = 'AWAL' THEN m.nilai_idr
                                      WHEN $sebelum
                                      THEN IF(m.jenis = 'ADD', m.nilai_idr, -m.nilai_idr)
                                      ELSE 0 END), 2) AS beginning_idr,

                       ROUND(SUM(CASE WHEN $dalam AND m.jenis = 'ADD'
                                      THEN m.nilai ELSE 0 END), 4) AS addition,
                       ROUND(SUM(CASE WHEN $dalam AND m.jenis = 'ADD'
                                      THEN m.nilai_idr ELSE 0 END), 2) AS addition_idr,

                       ROUND(SUM(CASE WHEN $dalam AND m.jenis = 'DED_INV'
                                      THEN m.nilai ELSE 0 END), 4) AS deduction_invoice,
                       ROUND(SUM(CASE WHEN $dalam AND m.jenis = 'DED_INV'
                                      THEN m.nilai_idr ELSE 0 END), 2) AS deduction_invoice_idr,
                       ROUND(SUM(CASE WHEN $dalam AND m.jenis = 'DED_GM'
                                      THEN m.nilai ELSE 0 END), 4) AS deduction_gm,
                       ROUND(SUM(CASE WHEN $dalam AND m.jenis = 'DED_GM'
                                      THEN m.nilai_idr ELSE 0 END), 2) AS deduction_gm_idr,

                       GROUP_CONCAT(DISTINCT NULLIF(m.no_alokasi, '') SEPARATOR ', ') AS no_alokasi,
                       GROUP_CONCAT(DISTINCT NULLIF(m.no_bm, '') SEPARATOR ', ') AS no_bm,
                       DATE_FORMAT(MIN(m.tgl_bm), '%Y-%m-%d') AS tgl_bm,
                       DATE_FORMAT(MIN(m.tgl_alokasi), '%Y-%m-%d') AS tgl_alokasi,
                       GROUP_CONCAT(DISTINCT CASE WHEN $dalam AND m.jenis = 'DED_INV'
                                   THEN NULLIF(m.no_dok_pakai, '') END SEPARATOR ', ') AS doc_deduction,
                       GROUP_CONCAT(DISTINCT CASE WHEN $dalam AND m.jenis = 'DED_GM'
                                   THEN NULLIF(m.no_dok_pakai, '') END SEPARATOR ', ') AS doc_deduction_gm
                  FROM ($gabung
                       ) AS m
             LEFT JOIN mastercoa_v2 AS co ON co.no_coa = m.no_coa
                 WHERE 1 = 1
                   $per_coa
                   $per_cust
              GROUP BY m.no_coa, m.no_dokumen, m.curr
               ) x
         $gabungPI
         WHERE x.beginning <> 0 OR x.addition <> 0
            OR x.deduction_invoice <> 0 OR x.deduction_gm <> 0
      ORDER BY x.no_coa, x.customer, x.no_dokumen
    ";

    $baris = $this->db->query($sql, $saring)->result_array();

    foreach ($baris as &$r) {
        foreach (array('no_alokasi', 'no_bm', 'tgl_bm', 'tgl_alokasi', 'no_pi',
                       'tgl_pi', 'payer', 'profit_center',
                       'doc_deduction', 'doc_deduction_gm') as $k) {
            $r[$k] = (string) $r[$k];
        }

        // Sisanya ditaruh di SATU kelompok umur. Yang dipakai nilai
        // RUPIAHNYA, supaya kelompok aging-nya bisa dijumlah lintas mata uang
        // - jumlah kolom aging selalu sama dengan Ending Balance Eqv IDR.
        $sisa = (float) $r['ending_idr'];
        $umur = (int) $r['umur_hari'];
        foreach (array('aging_1_30', 'aging_31_60', 'aging_61_90', 'aging_91_120',
                       'aging_121_180', 'aging_181_360', 'aging_lebih_360') as $k) {
            $r[$k] = 0;
        }
        if ($umur <= 30)       { $r['aging_1_30']      = $sisa; }
        elseif ($umur <= 60)   { $r['aging_31_60']     = $sisa; }
        elseif ($umur <= 90)   { $r['aging_61_90']     = $sisa; }
        elseif ($umur <= 120)  { $r['aging_91_120']    = $sisa; }
        elseif ($umur <= 180)  { $r['aging_121_180']   = $sisa; }
        elseif ($umur <= 360)  { $r['aging_181_360']   = $sisa; }
        else                   { $r['aging_lebih_360'] = $sisa; }
    }
    unset($r);

    return $baris;
}

/**
 * Rincian satu dokumen di Unearned Revenue.
 *
 * Nomor apa pun yang dipajang laporannya bisa ditelusuri di sini - nomor PI,
 * nomor bank masuk/memorial, nomor alokasi, nomor invoice, atau nomor jurnal.
 * Yang dikembalikan tiga bagian:
 *
 *   jurnal    - baris buku besar bernomor itu, apa adanya
 *   alokasi   - baris alokasi yang berhubungan: lewat nomor alokasinya
 *               sendiri, lewat dokumen bank masuk/memorialnya, atau lewat
 *               nomor yang dialokasikan
 *   pemakaian - catatan pemakaian Proforma Invoice: lewat nomor invoicenya
 *               atau lewat nomor PI-nya
 *
 * Dipakai modal di layar laporannya, supaya user tidak perlu membuka menu
 * lain cuma untuk melihat jurnal & transaksinya.
 */
function dokumen_uang_muka($no_dok)
{
    $no = trim((string) $no_dok);
    $hasil = array('jurnal' => array(), 'alokasi' => array(), 'pemakaian' => array());
    if ($no === '' || $no === '-') { return $hasil; }

    if ($this->db->table_exists('tbl_list_journal')) {
        $hasil['jurnal'] = $this->db->query("
            SELECT DATE_FORMAT(j.tgl_journal, '%Y-%m-%d') AS tgl_journal,
                   j.no_journal,
                   j.no_coa,
                   IFNULL(NULLIF(j.nama_coa, ''), IFNULL(c.nama_coa, '-')) AS nama_coa,
                   IFNULL(NULLIF(TRIM(NULLIF(TRIM(j.reff_doc), '-')), ''), '') AS reff_doc,
                   IFNULL(NULLIF(TRIM(j.curr), ''), 'IDR') AS curr,
                   j.rate, j.debit, j.credit, j.debit_idr, j.credit_idr,
                   IFNULL(j.keterangan, '') AS keterangan,
                   IFNULL(j.status, '') AS status
              FROM tbl_list_journal AS j
         LEFT JOIN mastercoa_v2 AS c ON c.no_coa = j.no_coa
             WHERE j.no_journal = ?
          ORDER BY j.id
        ", array($no))->result_array();
    }

    if ($this->db->table_exists('tbl_alokasi') && $this->db->table_exists('tbl_alokasi_detail')) {
        $hasil['alokasi'] = $this->db->query("
            SELECT a.no_alk,
                   DATE_FORMAT(a.tgl_alk, '%Y-%m-%d') AS tgl_alk,
                   IFNULL(NULLIF(TRIM(a.doc_number), ''), '-') AS doc_number,
                   UPPER(IFNULL(NULLIF(TRIM(s.supplier), ''), a.customer)) AS customer,
                   IFNULL(NULLIF(TRIM(a.curr), ''), 'IDR') AS curr,
                   a.rate,
                   d.coa,
                   IFNULL(NULLIF(c.nama_coa, ''), '-') AS nama_coa,
                   IFNULL(NULLIF(TRIM(d.no_ref), ''), '-') AS no_ref,
                   d.total, d.amount,
                   IFNULL(a.status, '') AS status
              FROM tbl_alokasi_detail AS d
        INNER JOIN tbl_alokasi AS a ON a.no_alk = d.no_alk
         LEFT JOIN mastersupplier AS s ON s.Id_Supplier = a.customer
         LEFT JOIN mastercoa_v2 AS c ON c.no_coa = d.coa
             WHERE a.no_alk = ? OR a.doc_number = ? OR d.no_ref = ?
          ORDER BY a.tgl_alk, d.id
        ", array($no, $no, $no))->result_array();
    }

    if ($this->db->table_exists('tbl_invoice_proforma_alokasi')
        && $this->db->table_exists('tbl_book_invoice')) {
        // Tanggalnya pakai aturan yang sama dengan laporannya.
        $tglInv = $this->_sql_tgl_sj_invoice('bi', 'pa');
        $hasil['pemakaian'] = $this->db->query("
            SELECT IFNULL(NULLIF(TRIM(pa.no_invoice), ''), bi.no_invoice) AS no_invoice,
                   DATE_FORMAT($tglInv, '%Y-%m-%d') AS tgl_inv,
                   pa.no_proforma_invoice,
                   IFNULL(pa.type_pi, '-') AS type_pi,
                   IFNULL(NULLIF(TRIM(pa.curr), ''), 'IDR') AS curr,
                   pa.nilai_pi, pa.amount,
                   UPPER(IFNULL(NULLIF(TRIM(s2.supplier), ''), bi.id_customer)) AS customer,
                   IFNULL(bi.status, '') AS status
              FROM tbl_invoice_proforma_alokasi AS pa
        INNER JOIN tbl_book_invoice AS bi ON bi.id = pa.id_book_invoice
         LEFT JOIN mastersupplier AS s2 ON s2.Id_Supplier = bi.id_customer
             WHERE pa.no_proforma_invoice = ?
                OR pa.no_invoice = ?
                OR bi.no_invoice = ?
          ORDER BY $tglInv, pa.id
        ", array($no, $no, $no))->result_array();
    }

    return $hasil;
}

function mutasi_pi_dpcbd($dt_dari, $dt_sampai, $id_customer)
{
    if (!$this->db->table_exists('tbl_invoice_proforma')) { return array(); }

    // Tanggalnya dipakai di beberapa tempat sekaligus, jadi bentuknya
    // dipastikan dulu - bukan ditempel apa adanya.
    $bentuk = function ($v) {
        return preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', (string) $v) ? (string) $v : NULL;
    };
    $dari   = $bentuk($dt_dari);
    $sampai = $bentuk($dt_sampai);
    if ($dari === NULL || $sampai === NULL) { return array(); }

    $tipe  = $this->_sql_tipe_pi('a');
    $nilai = $this->_sql_nilai_dp('a');

    // Yang ditagih tidak selalu customer pemilik SO. Kolomnya baru ada
    // sesudah migrasi 20261019b - kalau belum ada, dipakai customernya.
    $adaBilled = $this->kolom_ada('tbl_invoice_proforma', 'billed_to');
    $billed = $adaBilled
        ? "UPPER(IFNULL(NULLIF(e.supplier, ''), IFNULL(b.supplier, a.id_customer)))"
        : "UPPER(IFNULL(b.supplier, a.id_customer))";
    $gabungBilled = $adaBilled
        ? 'LEFT JOIN mastersupplier AS e ON e.Id_Supplier = a.billed_to' : '';

    // Yang sudah dialokasikan, dipisah: sebelum periode dan di dalam periode.
    $dialokasikan = function ($syarat) {
        return "IFNULL((SELECT SUM(k.amount)
                          FROM tbl_alokasi_detail k
                    INNER JOIN tbl_alokasi al ON al.no_alk = k.no_alk
                         WHERE k.no_ref = a.no_proforma_invoice
                           AND IFNULL(al.status, '') NOT LIKE 'CANCEL%'
                           AND " . $syarat . "), 0)";
    };
    $sebelum = $dialokasikan("al.tgl_alk < '$dari'");
    $periode = $dialokasikan("al.tgl_alk BETWEEN '$dari' AND '$sampai'");

    // Customer tertentu atau semuanya.
    $saring = array();
    $per_customer = '';
    if ($id_customer !== NULL && $id_customer !== '' && $id_customer !== 'all_customer') {
        $per_customer = ' AND a.id_customer = ?';
        $saring[] = $id_customer;
    }

    $sql = "
        SELECT x.*, ROUND(x.beginning + x.addition - x.deduction, 2) AS ending
          FROM (
                SELECT inv.*,
                       ROUND(IF(inv.inv_date < '$dari', inv.nilai - inv.bayar_sebelum, 0), 2) AS beginning,
                       ROUND(IF(inv.inv_date >= '$dari', inv.nilai, 0), 2) AS addition,
                       ROUND(inv.bayar_periode, 2) AS deduction
                  FROM (
                        SELECT a.id,
                               a.no_proforma_invoice AS no_invoice,
                               UPPER(IFNULL(b.supplier, a.id_customer)) AS customer,
                               a.id_customer,
                               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date,
                               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS duedate,
                               '-' AS top,
                               IFNULL((SELECT MAX(d.curr) FROM tbl_invoice_proforma_detail_so d
                                        WHERE d.no_invoice_proforma = a.no_proforma_invoice), 'IDR') AS curr,
                               a.status,
                               " . $billed . " AS billed_to,
                               $tipe AS type_pi,
                               $nilai AS nilai,
                               $sebelum AS bayar_sebelum,
                               $periode AS bayar_periode
                          FROM tbl_invoice_proforma AS a
                     LEFT JOIN mastersupplier AS b ON b.Id_Supplier = a.id_customer
                     " . $gabungBilled . "
                         WHERE a.tgl_proforma_inv <= '$sampai'
                           AND IFNULL(a.status, '') LIKE '%APPROVED%'
                           AND IFNULL(a.status, '') NOT LIKE 'CANCEL%'
                           $per_customer
                       ) inv
                 -- Semua Proforma Invoice masuk KECUALI PI biasa: yang itu
                 -- ditagih lewat invoice, bukan dibayar di muka.
                 WHERE IFNULL(inv.type_pi, '') <> 'PI'
               ) x
         WHERE x.beginning <> 0 OR x.addition <> 0 OR x.deduction <> 0
      ORDER BY x.customer, x.inv_date, x.no_invoice";

    return $this->db->query($sql, $saring)->result_array();
}

/**
 * Rincian Deduction satu Proforma Invoice di layar Report Proforma Invoice.
 *
 * Angka Deduction-nya adalah yang dialokasikan ke PI itu DI DALAM periode
 * laporan; di sini angka yang sama dipecah per alokasi, lengkap dengan dari
 * mana uangnya: nomor bank masuk atau nomor memorial jurnal.
 *
 * Satu alokasi bisa memuat beberapa baris untuk PI yang sama (misalnya dua
 * baris dengan keterangan berbeda) - dijumlah jadi satu baris supaya
 * rinciannya sejalan dengan angka di laporannya.
 */
function mutasi_pi_deduction($no_pi, $dt_dari, $dt_sampai)
{
    $no = trim((string) $no_pi);
    if ($no === '' || !$this->db->table_exists('tbl_alokasi_detail')) { return array(); }

    // Tanggalnya dipastikan bentuknya - sama seperti mutasi_pi_dpcbd().
    $bentuk = function ($v) {
        return preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', (string) $v) ? (string) $v : NULL;
    };
    $dari   = $bentuk($dt_dari);
    $sampai = $bentuk($dt_sampai);
    if ($dari === NULL || $sampai === NULL) { return array(); }

    // Nomor dokumennya menyebut asal uangnya: BM = bank masuk, GM = memorial
    // jurnal. Selain itu tidak ditebak - ditulis apa adanya.
    $sumber = "CASE"
            . " WHEN UPPER(IFNULL(a.doc_number, '')) LIKE 'BM/%' THEN 'Bank'"
            . " WHEN UPPER(IFNULL(a.doc_number, '')) LIKE 'GM/%' THEN 'Memorial'"
            . " ELSE '-' END";

    return $this->db->query("
        SELECT a.no_alk                          AS no_alokasi,
               DATE_FORMAT(a.tgl_alk, '%Y-%m-%d') AS tgl_alokasi,
               IFNULL(NULLIF(a.doc_number, ''), '-') AS doc_number,
               $sumber AS sumber,
               IFNULL(NULLIF(c.nama_bank, ''), '-') AS bank,
               IFNULL(NULLIF(a.account, ''), '-')   AS account,
               IFNULL(NULLIF(a.curr, ''), 'IDR')    AS curr,
               a.rate,
               ROUND(SUM(d.amount), 4)           AS amount,
               ROUND(SUM(d.eqp_idr), 2)          AS amount_idr,
               COUNT(*)                          AS jml_baris
          FROM tbl_alokasi_detail AS d
    INNER JOIN tbl_alokasi        AS a ON a.no_alk = d.no_alk
     LEFT JOIN masterbank         AS c ON c.id = a.bank
         WHERE d.no_ref = ?
           AND a.tgl_alk BETWEEN '$dari' AND '$sampai'
           AND IFNULL(a.status, '') NOT LIKE 'CANCEL%'
      GROUP BY a.no_alk, a.tgl_alk, a.doc_number, c.nama_bank, a.account, a.curr, a.rate
      ORDER BY a.tgl_alk, a.no_alk
    ", array($no))->result_array();
}

function pi_untuk_alokasi($dt_dari, $dt_sampai, $id_customer, $rate = 1)
{
    if (!$this->db->table_exists('tbl_invoice_proforma')) {
        return array();
    }
    $tipe  = $this->_sql_tipe_pi('a');
    $nilai = $this->_sql_nilai_dp('a');
    $kurs  = (float) $rate > 0 ? (float) $rate : 1;
    // Yang sudah pernah dialokasikan - berapa pun alokasinya, dari dokumen mana pun.
    $terpakai = "IFNULL((SELECT SUM(k.amount) FROM tbl_alokasi_detail k
                          WHERE k.no_ref = a.no_proforma_invoice), 0)";
    $sisa = "ROUND(($nilai) - $terpakai, 2)";

    // Ikut terbaca lewat BILLED TO-nya, bukan cuma lewat pemilik SO-nya.
    // Yang membayar uang mukanya pihak yang DITAGIH, jadi alokasinya juga
    // dibuat atas nama itu - mis. PI milik UNIFORM yang ditagihkan ke
    // INDONESIA MOROWALI INDUSTRIAL PARK. Dulu PI begitu tidak pernah
    // ketemu, padahal uangnya persis dari situ.
    //
    // Nama yang dipajang tetap nama CUSTOMER-nya (b.supplier lewat
    // id_customer), supaya kelihatan PI itu sebenarnya milik siapa.
    //
    // Kolom billed_to baru ada sesudah migrations/20261019b - selama belum,
    // saringannya seperti semula.
    $adaBilled = $this->kolom_ada('tbl_invoice_proforma', 'billed_to');
    $pihak = $adaBilled ? '(a.id_customer = ? OR a.billed_to = ?)' : 'a.id_customer = ?';
    $bind  = $adaBilled
        ? array($id_customer, $id_customer, $dt_dari, $dt_sampai)
        : array($id_customer, $dt_dari, $dt_sampai);

    return $this->db->query("
        SELECT a.no_proforma_invoice AS no_invoice,
               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date,
               '-' AS top,
               DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS duedate,
               UPPER(IFNULL(b.supplier, a.id_customer)) AS customer,
               IFNULL((SELECT MAX(d.curr) FROM tbl_invoice_proforma_detail_so d
                        WHERE d.no_invoice_proforma = a.no_proforma_invoice), 'IDR') AS curr,
               a.status, a.id,
               FORMAT($sisa, 2) AS amount,
               $sisa AS amount1,
               ROUND($sisa * $kurs, 2) AS amountrate,
               FORMAT($sisa * $kurs, 2) AS amountrate1,
               $tipe AS type_pi
          FROM tbl_invoice_proforma AS a
     LEFT JOIN mastersupplier AS b ON b.Id_Supplier = a.id_customer
         WHERE $pihak
           AND a.tgl_proforma_inv BETWEEN ? AND ?
           AND IFNULL(a.status, '') LIKE '%APPROVED%'
           AND IFNULL(a.status, '') NOT LIKE 'CANCEL%'
        HAVING type_pi IN ('DP', 'CBD', 'PI NON SO') AND amount1 > 0
      ORDER BY a.tgl_proforma_inv DESC, a.no_proforma_invoice DESC
    ", $bind)->result_array();
}

/**
 * Baris Proforma Invoice yang sedang dialokasikan, untuk tabel detail.
 *
 * Selain COA uang muka DP/CBD, tiap baris membawa COA PPN & porsi DPP-nya:
 * yang dilunasi tagihan penuh, tapi di jurnal cuma DPP yang masuk uang muka,
 * PPN-nya ke VAT OUT.
 *
 * Saringannya DISAMAKAN dengan pi_untuk_alokasi() - yang menawarkan barisnya
 * di layar. Nomor PI biasa dan PI NON SO bentuknya persis nomor invoice
 * (0001/E/NAG/1026) dan deretnya jalan sendiri-sendiri, jadi satu nomor bisa
 * dipakai dua dokumen sekaligus. Tanpa saringan yang sama, invoice sungguhan
 * yang nomornya kebetulan dipakai sebuah proforma ikut dibaca sebagai PI:
 * di layar bertanda "PI", dan - yang lebih berbahaya - COA-nya ikut berubah
 * jadi COA uang muka, sehingga jurnal alokasinya salah akun.
 *
 * Nomornya saja memang tidak cukup, karena satu customer pun bisa punya
 * invoice 0001/L/NAG/1126 DAN proforma 0001/L/NAG/1126 sekaligus. Yang
 * menentukan: penanda jenis yang dipilih di layar (jenis_ref). Baris yang
 * belum punya penanda - isi lama, atau kolomnya belum ada - diperlakukan
 * seperti dulu, tapi customernya tetap disaring.
 */
function pi_baris_alokasi($id_customer = NULL)
{
    if (!$this->db->table_exists('tbl_invoice_proforma')
        || !$this->db->table_exists('tbl_alokasi_temp')) {
        return array();
    }
    $nilai = $this->_sql_nilai_dp('a');
    $dpp   = $this->_sql_nilai_pi_dpp('a');
    $tipe  = $this->_sql_tipe_pi('a');
    $bind  = array();

    // Baris yang jelas-jelas dipilih sebagai INVOICE tidak pernah jadi PI.
    $jenis = $this->kolom_ada('tbl_alokasi_temp', 'jenis_ref')
        ? " AND IFNULL(t.jenis_ref, '') <> 'INVOICE' " : '';

    // Customernya ikut disaring, persis pi_untuk_alokasi(). Tanpa ini PI
    // milik customer LAIN yang nomornya kebetulan sama ikut merebut baris
    // invoice di layar ini.
    $cust  = strtolower(trim((string) $id_customer));
    $pihak = '';
    if ($cust !== '' && $cust !== 'undefined' && $cust !== 'null' && $cust !== 'all') {
        if ($this->kolom_ada('tbl_invoice_proforma', 'billed_to')) {
            $pihak = ' AND (a.id_customer = ? OR a.billed_to = ?) ';
            $bind  = array($id_customer, $id_customer);
        } else {
            $pihak = ' AND a.id_customer = ? ';
            $bind  = array($id_customer);
        }
    }

    return $this->db->query("
        SELECT t.ref_number,
               DATE_FORMAT(t.ref_date, '%Y-%m-%d') AS ref_date,
               IF(t.due_date = '0000-00-00', '-', DATE_FORMAT(t.due_date, '%Y-%m-%d')) AS due_date,
               t.total, t.curr, t.eqp_idr, t.amount,
               IFNULL(coa.no_coa, '') AS no_coa,
               IFNULL(coa.nama_coa, '') AS nama_coa,
               TRIM(CONCAT(IFNULL(coa.no_coa, ''), ' ', IFNULL(coa.nama_coa, ''))) AS coa,
               'NAG' AS profit_center,
               IFNULL(ppn.no_coa, '') AS coa_ppn,
               IFNULL(ppn.nama_coa, '') AS nama_coa_ppn,
               IF(($nilai) > 0, ROUND(($dpp) / ($nilai), 6), 1) AS dpp_rasio,
               $tipe AS type_pi
          FROM tbl_alokasi_temp t
    INNER JOIN tbl_invoice_proforma a ON a.no_proforma_invoice = t.ref_number
     LEFT JOIN mastercoa_v2 coa
            ON coa.inv_type LIKE '%DP/CBD%' AND coa.shipp_tipe = a.shipp
     -- VAT OUT sama untuk Local maupun Export, jadi sengaja tidak disaring
     -- shipp_tipe seperti COA uang mukanya.
     LEFT JOIN mastercoa_v2 ppn ON ppn.inv_type LIKE '%PPN INV%'
         WHERE IFNULL(a.status, '') LIKE '%APPROVED%'
           AND IFNULL(a.status, '') NOT LIKE 'CANCEL%'
           $jenis
           $pihak
      GROUP BY t.ref_number
        HAVING type_pi IN ('DP', 'CBD', 'PI NON SO')
    ", $bind)->result_array();
}
function load_invoice_detail_alo($id_customer = NULL)
{
    $hasil = $this->db->query("SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, a.total, a.curr, a.eqp_idr, a.amount,b.no_coa,b.nama_coa,concat(b.no_coa,' ',b.nama_coa) as coa, b.profit_center
       FROM tbl_alokasi_temp a INNER JOIN
       tbl_book_invoice b on b.no_invoice = a.ref_number
       union                                                                    
       SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, a.total, a.curr, a.eqp_idr, a.amount,b.no_coa,b.nama_coa,concat(b.no_coa,' ',b.nama_coa) as coa, 'NAG' profit_center
       FROM tbl_alokasi_temp a INNER JOIN
       tbl_invoice_nb b on b.no_inv = a.ref_number
       union                                                                    
       select ref_number, ref_date, due_date, (total- COALESCE(total_alk,0)) total, curr, (eqp_idr - COALESCE(total_alk,0)) eqv_idr, round(amount / jumlah_baris,2) amount, no_coa, nama_coa, a.coa,profit_center from (SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, sum(b.amount) total, a.curr, sum(b.amount) eqp_idr, a.amount,b.no_coa,c.nama_coa,concat(c.no_coa,' ',c.nama_coa) as coa, COUNT(*) OVER(PARTITION BY a.ref_number) AS jumlah_baris, COALESCE(d.profit_center,'NAG') profit_center FROM tbl_alokasi_temp a INNER JOIN tbl_debitnote_det b on b.no_dn = a.ref_number  INNER JOIN tbl_debitnote_h d ON d.no_dn = a.ref_number inner join mastercoa_v2 c on c.no_coa = b.no_coa GROUP BY b.no_coa,a.ref_number) a left join (select no_ref, coa, sum(amount) total_alk from tbl_alokasi_detail GROUP BY no_ref, coa) b on b.no_ref = a.ref_number and b.coa = a.no_coa
       union
       SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, a.total, a.curr, a.eqp_idr, a.amount, b.no_coa,b.nama_coa,concat(b.no_coa,' ',b.nama_coa) as coa, 'NAG' profit_center FROM tbl_alokasi_temp a INNER JOIN saldoawal_ar b on b.no_invoice = a.ref_number
       union                                                                    
       SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, b.total, a.curr, b.total eqp_idr, b.total amount,b.no_coa,b.nama_coa,concat(b.no_coa,' ',b.nama_coa) as coa, 'NAG' profit_center
       FROM tbl_alokasi_temp a INNER JOIN
       jurnal_invoice_dpcbd b on b.no_inv = a.ref_number

       ");
    // Invoice lama kadang belum punya no_coa - dilengkapi di sini supaya
    // barisnya tidak tampil tanpa COA dan jurnalnya ikut kosong.
    // Baris Proforma Invoice dipakai versi yang membawa COA PPN & porsi
    // DPP-nya - jurnalnya dipecah di layar. Customernya ikut, karena nomor
    // PI bisa sama dengan nomor invoice milik orang lain.
    $baris = $this->_gabung_pi_alokasi($hasil->result_array(),
        $this->pi_baris_alokasi($id_customer), 'ref_number');
    return $this->_lengkapi_coa_baris_alokasi($baris);
}

/*function load_invoice_detail_alo()
{
    $hasil = $this->db->query("SELECT a.ref_number, 
     DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, 
     IF(a.due_date = '0000-00-00', '-', DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, 
     a.total, a.curr, a.eqp_idr, a.amount,
     b.no_coa, b.nama_coa, CONCAT(b.no_coa, ' ', b.nama_coa) AS coa, b.profit_center
     FROM tbl_alokasi_temp a 
     INNER JOIN tbl_book_invoice b ON b.no_invoice = a.ref_number

     UNION

     SELECT a.ref_number, 
     DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, 
     IF(a.due_date = '0000-00-00', '-', DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, 
     a.total, a.curr, a.eqp_idr, a.amount,
     b.no_coa, b.nama_coa, CONCAT(b.no_coa, ' ', b.nama_coa) AS coa, 'NAG' profit_center
     FROM tbl_alokasi_temp a 
     INNER JOIN tbl_invoice_nb b ON b.no_inv = a.ref_number

     UNION

     SELECT 
     x.ref_number, x.ref_date, x.due_date,
     (x.total - COALESCE(y.total_alk, 0)) AS total,
     x.curr,
     (x.eqp_idr - COALESCE(y.total_alk, 0)) AS eqv_idr,
     ROUND(x.amount / x.jumlah_baris, 2) AS amount,
     x.no_coa, x.nama_coa, x.coa, x.profit_center
     FROM (
        SELECT a.ref_number, 
        DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, 
        IF(a.due_date = '0000-00-00', '-', DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date,
        SUM(b.amount) AS total, 
        a.curr,
        SUM(b.amount) AS eqp_idr,
        a.amount,
        b.no_coa,
        c.nama_coa,
        CONCAT(c.no_coa, ' ', c.nama_coa) AS coa,
        (
         SELECT COUNT(*) 
         FROM tbl_debitnote_det z 
         WHERE z.no_dn = a.ref_number
         ) AS jumlah_baris, COALESCE(d.profit_center,'NAG') profit_center
        FROM tbl_alokasi_temp a
        INNER JOIN tbl_debitnote_det b ON b.no_dn = a.ref_number
                INNER JOIN tbl_debitnote_h d ON d.no_dn = a.ref_number
        INNER JOIN mastercoa_v2 c ON c.no_coa = b.no_coa
        GROUP BY a.ref_number, b.no_coa
    ) x
     LEFT JOIN (
        SELECT no_ref, coa, SUM(amount) AS total_alk 
        FROM tbl_alokasi_detail 
        GROUP BY no_ref, coa
    ) y ON y.no_ref = x.ref_number AND y.coa = x.no_coa

     UNION

     SELECT a.ref_number, 
     DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, 
     IF(a.due_date = '0000-00-00', '-', DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, 
     a.total, a.curr, a.eqp_idr, a.amount,
     b.no_coa, b.nama_coa, CONCAT(b.no_coa, ' ', b.nama_coa) AS coa, 'NAG' profit_center
     FROM tbl_alokasi_temp a 
     INNER JOIN saldoawal_ar b ON b.no_invoice = a.ref_number

     UNION

     SELECT a.ref_number, 
     DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, 
     IF(a.due_date = '0000-00-00', '-', DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, 
     b.total, a.curr, b.total AS eqp_idr, b.total AS amount,
     b.no_coa, b.nama_coa, CONCAT(b.no_coa, ' ', b.nama_coa) AS coa, 'NAG' profit_center
     FROM tbl_alokasi_temp a 
     INNER JOIN jurnal_invoice_dpcbd b ON b.no_inv = a.ref_number;


     ");
    return $hasil->result_array();
}*/

//SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, a.total, a.curr, a.eqp_idr, a.amount,b.no_coa,c.nama_coa,concat(c.no_coa,' ',c.nama_coa) as coa FROM tbl_alokasi_temp a INNER JOIN tbl_debitnote_det b on b.no_dn = a.ref_number inner join mastercoa_v2 c on c.no_coa = b.no_coa GROUP BY b.no_coa,a.ref_number

    //SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, round(sum(b.amount),2) total, a.curr, round(sum((b.amount) * a.rate),2) eqp_idr, round(sum(b.amount),2) amount,b.no_coa,c.nama_coa,concat(c.no_coa,' ',c.nama_coa) as coa FROM tbl_alokasi_temp a INNER JOIN tbl_debitnote_det b on b.no_dn = a.ref_number inner join mastercoa_v2 c on c.no_coa = b.no_coa GROUP BY b.no_coa,a.ref_number

    //SELECT a.ref_number, DATE_FORMAT(a.ref_date, '%Y-%m-%d') AS ref_date, if(a.due_date = '0000-00-00', '-',DATE_FORMAT(a.due_date, '%Y-%m-%d')) AS due_date, a.total, a.curr, a.eqp_idr, a.amount,b.no_coa,c.nama_coa,concat(c.no_coa,' ',c.nama_coa) as coa FROM tbl_alokasi_temp a INNER JOIN tbl_debitnote_det b on b.no_dn = a.ref_number inner join mastercoa_v2 c on c.no_coa = b.no_coa GROUP BY b.no_coa,a.ref_number


    //ubah desember
function update_coaname()
{
    $hasil = $this->db->query("UPDATE tbl_list_journal INNER JOIN mastercoa_v2 ON mastercoa_v2.no_coa = tbl_list_journal. no_coa SET tbl_list_journal.nama_coa = mastercoa_v2.nama_coa WHERE tbl_list_journal.nama_coa = '-' ");
    return $hasil;
}

    //ubah desember
function approve_invoicedp($id)
{
    $hasil = $this->db->query("UPDATE tbl_invoice_proforma_dp_cbd SET status = 'FIRST APPROVED' WHERE id = '$id' ");
    return $hasil;
}

function approve_invoicedp_second($id)
{
    $hasil = $this->db->query("UPDATE tbl_invoice_proforma_dp_cbd SET status = 'SECOND APPROVED' WHERE id = '$id' ");
    return $hasil;
}

function cari_dpcbd_invoice_second_approv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT a.id, a.no_proforma_invoice AS no_pi, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi, b.supplier AS customer, a.shipp, a.peb,
      c.type, a.status, a.no_faktur_pajak, FORMAT(IF(a.dp = '0', a.total, IF(a.tipe_dp = '%', (a.total * (a.dp/100)), a.dp)), 2) AS amount
      FROM tbl_invoice_proforma_dp_cbd AS a INNER JOIN
      mastersupplier AS b ON a.id_customer = b.Id_Supplier INNER JOIN
      tbl_type AS c ON a.id_type = c.id_type INNER JOIN
      tbl_invoice_proforma_detail_dp_cbd AS d ON a.no_proforma_invoice = d.no_invoice_proforma
      WHERE a.status = 'FIRST APPROVED' AND a.tgl_proforma_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv'
      GROUP BY a.no_proforma_invoice");
    return $hasil->result_array();
}

function simpanalokasi($data)
{
    $this->db->insert_batch('tbl_alokasi', $data);
    return $this->db->insert_id();
}

    //ubah september
// $data_det opsional - kalau dikirim, header + detail di-insert_batch bareng
// dalam SATU transaksi (trans_start/trans_complete), jadi kalau salah satu
// gagal (misal insert detail kena error), header yang baru saja masuk ikut
// di-rollback juga - tidak ada lagi header "nyangkut" tanpa detail gara-gara
// request detail terpisah gagal belakangan. Kalau $data_det tidak dikirim
// (null), perilakunya sama seperti sebelumnya (cuma insert header).
// Kolom header4/header5 baru ada setelah migrations/20260911_debitnote_header4_header5.sql
// dijalankan manual. Selama belum, kedua field itu dibuang dari data yang mau
// di-insert (cuma baca daftar kolom tabel, tidak mengubah apa-apa di database),
// jadi simpan DN tetap jalan sebelum maupun sesudah migrasi.
// Daftar kolom header yang boleh dipakai di query laporan. header4/header5 baru
// ada setelah migrations/20260911_debitnote_header4_header5.sql dijalankan
// manual; selama belum, laporan tetap jalan dengan header1-3 saja (cuma membaca
// daftar kolom tabel, tidak mengubah apa pun di database).
private function kolom_header_laporan($tabel)
{
    $kolom_tabel = $this->db->list_fields($tabel);
    $dipakai = array('header1', 'header2', 'header3');
    foreach (array('header4', 'header5') as $tambahan) {
        if (in_array($tambahan, $kolom_tabel, true)) {
            $dipakai[] = $tambahan;
        }
    }
    return $dipakai;
}
/**
 * Kolom yang baru ada setelah migrasinya dijalankan. Selama belum, kolomnya
 * dibuang dari data yang mau disimpan supaya aplikasi tetap berjalan:
 *   header4, header5      migrations/20260911_debitnote_header4_header5.sql
 *   id_invoice_exim       migrations/20260925_debitnote_invoice_exim.sql
 *   no_invoice_exim       (sda)
 */
const KOLOM_DN_OPSIONAL = array('header4', 'header5', 'id_invoice_exim', 'no_invoice_exim');

private function buang_kolom_belum_ada($table, $rows)
{
    if (empty($rows)) {
        return $rows;
    }

    $kolom_tabel = $this->db->list_fields($table);
    foreach (self::KOLOM_DN_OPSIONAL as $kolom) {
        if (in_array($kolom, $kolom_tabel, true)) {
            continue;
        }
        foreach ($rows as &$row) {
            unset($row[$kolom]);
        }
        unset($row);
    }
    return $rows;
}

function simpandn_h($data, $data_det = null)
{
    $data     = $this->buang_kolom_belum_ada('tbl_debitnote_h', $data);
    $data_det = $this->buang_kolom_belum_ada('tbl_debitnote_det', $data_det);

    // Sama dengan jalur Edit: nilai baris & totalnya dihitung ulang di server
    // dengan satu aturan, jadi jumlah baris di cetakan selalu sama dengan
    // Grand Total-nya. Lihat dn_bulatkan_nilai().
    if (!empty($data_det) && !empty($data[0])) {
        $hitung   = $this->dn_bulatkan_nilai($data_det,
            isset($data[0]['from_curr']) ? $data[0]['from_curr'] : '',
            isset($data[0]['to_curr'])   ? $data[0]['to_curr']   : '');
        $data_det = $hitung['baris'];
        if (array_key_exists('amount', $data[0]))   { $data[0]['amount']   = $hitung['total_value']; }
        if (array_key_exists('eqv_curr', $data[0])) { $data[0]['eqv_curr'] = $hitung['total_eqv']; }
    }

    // Cegah 2 user dapat nomor DN yang sama kalau create bersamaan: kunci sebentar,
    // generate ulang no_dn paling baru saat mau insert (bukan pakai nomor dari saat
    // halaman dibuka), baru lepas kunci setelah insert selesai.
    $lock = $this->db->query("SELECT GET_LOCK('gen_no_dn', 10) AS locked")->row();
    if (!$lock || (int) $lock->locked !== 1) {
        // Gagal dapat kunci (harusnya sangat jarang) - jangan lanjut insert tanpa
        // proteksi, biar user disuruh coba simpan ulang daripada berpotensi nomor bentrok.
        return false;
    }

    try {
        $this->db->trans_start();

        // Profit center diambil dari data header yang mau disimpan (sudah
        // dikirim client sesuai dropdown yang dipilih) - JANGAN default ke
        // NAG disini, itu penyebab nomor balik ke NAG pas save walau
        // tampilannya sudah benar NAK.
        $pc_dn = (!empty($data[0]['profit_center'])) ? $data[0]['profit_center'] : 'NAG';
        $no_dn_baru = $this->get_kode_debitnote($pc_dn);
        foreach ($data as &$row) {
            $row['no_dn'] = $no_dn_baru;
        }
        unset($row);
        $this->db->insert_batch('tbl_debitnote_h', $data);

        if (!empty($data_det)) {
            foreach ($data_det as &$row) {
                $row['no_dn'] = $no_dn_baru;
            }
            unset($row);
            $this->db->insert_batch('tbl_debitnote_det', $data_det);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            // Rollback sudah otomatis jalan lewat trans_complete() - user tinggal
            // klik "Save Again", tidak perlu input ulang karena form belum direset.
            return false;
        }

        return $no_dn_baru;
    } finally {
        // Lock harus dilepas apapun hasilnya (sukses/gagal/exception), biar user
        // lain/percobaan ulang berikutnya tidak macet nunggu lock ini.
        $this->db->query("SELECT RELEASE_LOCK('gen_no_dn')");
    }
}

    //ubah september
// Pakai buat tambah detail ke header debit note yang SUDAH ada (mis. dari
// halaman edit) - insert header baru (create flow) lewat simpandn_h() di atas,
// yang detail-nya sudah digabung 1 transaksi. Balikin hasil insert_batch()
// apa adanya (jumlah baris ke-insert, atau FALSE kalau gagal) supaya caller
// bisa tahu beneran sukses atau tidak - sebelumnya selalu dianggap sukses.
function simpandn_det($data)
{
    return $this->db->insert_batch('tbl_debitnote_det', $data);
}

// ── Supporting document Debit Note ────────────────────────────────────────────
// Tabelnya dibuat manual lewat migrations/20260911_debitnote_supporting_document.sql.
// Selama belum dibuat, upload dilewati (cek ini cuma baca daftar tabel).
function dn_doc_tabel_siap()
{
    return $this->db->table_exists('tbl_debitnote_doc');
}

function cari_id_debitnote($no_dn)
{
    $row = $this->db->query(
        "SELECT id FROM tbl_debitnote_h WHERE no_dn = ? LIMIT 1",
        array($no_dn)
    )->row_array();
    return $row ? $row['id'] : null;
}

function simpan_dn_doc($data)
{
    return $this->db->insert('tbl_debitnote_doc', $data);
}

// Id baris yang BARU saja di-insert simpan_dn_doc(). Dipakai layar Edit:
// lampiran yang baru ditarik langsung dipajang tanpa memuat ulang halaman
// (kalau dimuat ulang, isian yang belum disimpan ikut hilang).
function dn_doc_id_terakhir()
{
    return (int) $this->db->insert_id();
}

// Dokumen yang sudah tersimpan untuk 1 Debit Note (kosong kalau tabelnya belum dibuat).
function get_dn_docs($id_dn)
{
    if (!$this->dn_doc_tabel_siap()) {
        return array();
    }
    return $this->db->order_by('id', 'ASC')->get_where('tbl_debitnote_doc', array('id_dn' => $id_dn))->result_array();
}

function get_dn_doc($id)
{
    if (!$this->dn_doc_tabel_siap()) {
        return null;
    }
    return $this->db->get_where('tbl_debitnote_doc', array('id' => $id))->row_array();
}

// Isi 1 Debit Note untuk modal detail di List Debit Note: header + baris +
// lampiran. LEFT JOIN dipakai supaya DN tetap tampil walau consignee atau
// bank-nya sudah tidak ada di master.
function dn_detail($id)
{
    $header = $this->db->query(
        "SELECT a.*, b.Supplier AS nama_customer, c.bank_name, c.bank_account AS no_rekening
           FROM tbl_debitnote_h a
           LEFT JOIN mastersupplier b ON b.Id_Supplier = a.customer
           LEFT JOIN b_masterbank   c ON c.bank_account = a.akun
          WHERE a.id = ? LIMIT 1",
        array($id)
    )->row_array();

    if (!$header) {
        return null;
    }

    return array(
        'header'   => $header,
        'baris'    => $this->get_debitnoteDet_by_id($id),
        'lampiran' => $this->get_dn_docs($id),
        'sumber'   => $this->get_reffDN_by_id($id),
    );
}
// Lampiran masih boleh ditambah / dihapus selama Debit Note belum second
// approve. Edit isi DN sendiri lebih ketat: hanya status POST (lihat
// update_debitnote), karena setelah first approve angkanya sudah dipakai.
// Alur status: POST -> FIRST APPROVED -> SECOND APPROVED (batal -> Cancel).
function dn_doc_bisa_diubah($status)
{
    return in_array($status, array('POST', 'FIRST APPROVED'), true);
}

// Status DN pemilik sebuah dokumen - dipakai untuk cek izin sebelum
// upload / hapus. null kalau dokumen atau DN-nya tidak ada.
function dn_doc_status_dn($id_dn)
{
    $row = $this->db->query(
        "SELECT status FROM tbl_debitnote_h WHERE id = ? LIMIT 1",
        array($id_dn)
    )->row_array();
    return $row ? $row['status'] : null;
}

// Hapus 1 baris dokumen. File fisiknya dihapus controller (model tidak
// menyentuh filesystem), jadi barisnya dikembalikan untuk dipakai disana.
function hapus_dn_doc($id)
{
    if (!$this->dn_doc_tabel_siap()) {
        return null;
    }
    $doc = $this->get_dn_doc($id);
    if (!$doc) {
        return null;
    }
    $this->db->delete('tbl_debitnote_doc', array('id' => $doc['id']));
    return $doc;
}

// ── Lampiran bawaan dari Request DN & Memo ────────────────────────────────────
// Dua sumber baris Debit Note ini sudah punya lampiran sendiri di aplikasi lain:
//
//   Request DN  req_dn_dok  (aplikasi AP)         berkas di module/AP/file_pdf/
//   Memo        memo_file   (SIGNAL BIT / erp)    berkas di pages/shp/upload/
//
// Dua-duanya satu database dengan AR, jadi DAFTARNYA bisa dibaca langsung dari
// sini; yang di luar jangkauan cuma berkas fisiknya - itu urusan
// Arnag::tarik_dn_doc lewat library Dok_luar.
//
// Kolom sumber/sumber_ref/sumber_id di tbl_debitnote_doc baru ada setelah
// migrations/20261210c_debitnote_doc_sumber.sql dijalankan. Selama belum,
// penarikan dimatikan - bukan disimpan tanpa penanda, karena tanpa penanda itu
// berkas yang sama akan tersalin lagi tiap kali penarikannya diulang.
function dn_doc_kolom_sumber_siap()
{
    if (!$this->dn_doc_tabel_siap()) {
        return false;
    }
    return in_array('sumber', $this->db->list_fields('tbl_debitnote_doc'), true);
}

// Lampiran yang SUDAH pernah ditarik untuk 1 DN, bentuknya 'REQDN:12' => true.
// Dipakai supaya berkas yang sama tidak tersalin dua kali.
function dn_doc_sumber_terpakai($id_dn)
{
    if (!$this->dn_doc_kolom_sumber_siap()) {
        return array();
    }
    $hasil = array();
    $baris = $this->db->query(
        "SELECT sumber, sumber_id FROM tbl_debitnote_doc
          WHERE id_dn = ? AND sumber IS NOT NULL AND sumber <> ''",
        array((int) $id_dn)
    )->result_array();
    foreach ($baris as $r) {
        $hasil[$r['sumber'] . ':' . $r['sumber_id']] = true;
    }
    return $hasil;
}

/**
 * Daftar lampiran yang bisa ditarik untuk sebuah Debit Note.
 *
 * Dipakai dua kali dengan masukan yang beda:
 *   - SEBELUM simpan (pratinjau di layar): $id_req & $id_memo_det dari layar,
 *     $no_dn masih kosong.
 *   - SESUDAH simpan (penarikan sungguhan): $no_dn terisi, jadi asalnya
 *     ditelusuri ulang dari database dan tidak bergantung kiriman layar.
 * Dua-duanya digabung: yang satu menambal kalau yang lain tidak lengkap.
 */
function dn_lampiran_sumber($no_dn = '', $id_req = array(), $id_memo_det = array())
{
    $hasil = array_merge(
        $this->_dn_sumber_reqdn($no_dn, $id_req),
        $this->_dn_sumber_memo($no_dn, $id_memo_det)
    );

    // Satu berkas cukup sekali walau sumbernya ketemu dari dua jalan.
    $unik = array();
    foreach ($hasil as $r) {
        $unik[$r['sumber'] . ':' . $r['id']] = $r;
    }
    return array_values($unik);
}

/** Buang yang bukan angka, sisanya unik - aman dipakai di klausa IN. */
private function _angka_unik($nilai)
{
    $hasil = array();
    foreach ((array) $nilai as $v) {
        $v = (int) $v;
        if ($v > 0) {
            $hasil[$v] = $v;
        }
    }
    return array_values($hasil);
}

/**
 * Mana nama FISIK dan mana nama tampilan di satu baris req_dn_dok.
 *
 * Tabelnya punya DUA ERA pemakaian kolom yang terbalik (dicatat juga di
 * ap/module/AP/menu-docs.php): era lama file_name = nama asli & file_name_as =
 * nama bentukan, era baru sebaliknya. Yang tidak pernah berubah: nama fisiknya
 * SELALU diawali kode no_req tanpa tanda baca (RQDN/NAG/0926/00967 ->
 * RQDNNAG092600967), karena dua-duanya dibentuk dari situ. Jadi itu yang
 * dipakai menentukan, bukan tanggalnya - batas eranya tidak pernah tercatat.
 */
private function _reqdn_pisah_nama($no_req, $file_name, $file_name_as)
{
    $kode = preg_replace('/[^A-Za-z0-9]/', '', (string) $no_req);
    $fn   = trim((string) $file_name);
    $fas  = trim((string) $file_name_as);

    if ($kode !== '' && $fn !== '' && strpos($fn, $kode) === 0) {
        return array($fn, $fas !== '' ? $fas : $fn);
    }
    if ($kode !== '' && $fas !== '' && strpos($fas, $kode) === 0) {
        return array($fas, $fn !== '' ? $fn : $fas);
    }
    // Tidak ada yang diawali kodenya (mis. no_req-nya pernah diganti) - ambil
    // yang terisi. Yang gagal nanti dicoba lagi memakai kolom satunya.
    return array($fn !== '' ? $fn : $fas, $fas !== '' ? $fas : $fn);
}

/** Lampiran Request DN. Yang sudah di-CANCEL (status terisi) tidak ikut. */
private function _dn_sumber_reqdn($no_dn, $id_req)
{
    if (!$this->db->table_exists('req_dn_dok')) {
        return array();
    }

    $syarat = array();
    $ikat   = array();
    $ids    = $this->_angka_unik($id_req);
    if ($ids) {
        $syarat[] = 'h.id IN (' . implode(',', $ids) . ')';
    }
    if (trim((string) $no_dn) !== '') {
        $syarat[] = 'h.no_dn = ?';
        $ikat[]   = trim((string) $no_dn);
    }
    if (!$syarat) {
        return array();
    }

    // status IS NULL = masih aktif; yang dibatalkan diisi 'CANCEL'.
    $baris = $this->db->query(
        "SELECT d.id, d.no_req, d.file_name, d.file_name_as, d.created_by, d.created_date
           FROM req_dn_dok d
           INNER JOIN req_dn_h h ON h.no_req = d.no_req
          WHERE d.status IS NULL
            AND (h.status IS NULL OR h.status <> 'Cancel')
            AND (" . implode(' OR ', $syarat) . ")
          GROUP BY d.id
          ORDER BY d.no_req, d.id",
        $ikat
    )->result_array();

    $hasil = array();
    foreach ($baris as $r) {
        $hasil[] = $this->_baris_reqdn($r);
    }
    return $hasil;
}

/** Satu baris req_dn_dok -> bentuk seragam yang dipakai pemanggilnya. */
private function _baris_reqdn($r)
{
    list($fisik, $tampil) = $this->_reqdn_pisah_nama($r['no_req'], $r['file_name'], $r['file_name_as']);
    $lain = ($fisik === $r['file_name']) ? trim((string) $r['file_name_as']) : trim((string) $r['file_name']);
    return array(
        'jenis'    => 'reqdn',
        'sumber'   => 'REQDN',
        'id'       => (int) $r['id'],
        'ref'      => $r['no_req'],
        'fisik'    => $fisik,
        // Kalau tebakan nama fisiknya meleset, kolom satunya yang dicoba.
        'cadangan' => ($lain !== '' && $lain !== $fisik) ? $lain : '',
        'nama'     => $tampil,
        'oleh'     => isset($r['created_by']) ? (string) $r['created_by'] : '',
        'tanggal'  => isset($r['created_date']) ? (string) $r['created_date'] : '',
    );
}

/** Satu baris memo_file -> bentuk seragam. $ref = nomor memonya. */
private function _baris_memo($r, $ref)
{
    $fisik = trim((string) $r['file_name']);
    return array(
        'jenis'    => 'memo',
        'sumber'   => 'MEMO',
        'id'       => (int) $r['id'],
        'ref'      => $ref,
        'fisik'    => $fisik,
        'cadangan' => '',
        'nama'     => $this->_memo_nama_tampil($fisik),
        'oleh'     => isset($r['created_by']) ? (string) $r['created_by'] : '',
        'tanggal'  => isset($r['created_date']) ? (string) $r['created_date'] : '',
    );
}

/**
 * Satu lampiran sumber menurut jenis & id-nya - dipakai pratinjau
 * (Arnag::lihat_dok_sumber), yang cuma tahu apa yang ada di alamatnya.
 * Yang sudah dibatalkan di aplikasi asalnya tidak dilayani.
 */
function dn_lampiran_satu($jenis, $id)
{
    $id = (int) $id;
    if ($id <= 0) {
        return null;
    }

    if ($jenis === 'reqdn') {
        if (!$this->db->table_exists('req_dn_dok')) {
            return null;
        }
        $r = $this->db->query(
            "SELECT id, no_req, file_name, file_name_as, created_by, created_date
               FROM req_dn_dok WHERE id = ? AND status IS NULL LIMIT 1",
            array($id)
        )->row_array();
        return $r ? $this->_baris_reqdn($r) : null;
    }

    if ($jenis === 'memo') {
        if (!$this->db->table_exists('memo_file')) {
            return null;
        }
        $r = $this->db->query(
            "SELECT id, id_h, file_name, created_by, created_date
               FROM memo_file WHERE id = ? AND (status IS NULL OR status <> 'CANCEL') LIMIT 1",
            array($id)
        )->row_array();
        if (!$r) {
            return null;
        }
        $m = $this->db->query(
            "SELECT nm_memo FROM memo_h WHERE id_h = ? LIMIT 1",
            array((string) $r['id_h'])
        )->row_array();
        return $this->_baris_memo($r, $m ? (string) $m['nm_memo'] : ('id_h ' . $r['id_h']));
    }

    return null;
}

/**
 * Lampiran Memo.
 *
 * Sengaja dipecah jadi beberapa query kecil, bukan satu query bersambung:
 * memo_file.id_h bertipe VARCHAR sedangkan memo_det.id_h dan memo_h.id_h
 * BIGINT, jadi kalau dijoin langsung MariaDB mengubah tipe kolomnya dan
 * indeksnya tidak terpakai. Jumlah barisnya kecil, jadi dikumpulkan di PHP
 * saja lalu dicari dengan nilai yang sudah pasti.
 */
private function _dn_sumber_memo($no_dn, $id_memo_det)
{
    if (!$this->db->table_exists('memo_file')) {
        return array();
    }

    $id_det = $this->_angka_unik($id_memo_det);

    // Sesudah tersimpan: baris detail DN-nya yang menunjukkan memo mana saja.
    // Ditelusuri dari sini, bukan dari memo_det.no_dn, karena baris detail
    // sudah pasti ada (satu transaksi dengan header) sedangkan memo_det.no_dn
    // baru diisi permintaan terpisah sesudahnya.
    if (trim((string) $no_dn) !== '') {
        $det = $this->db->query(
            "SELECT DISTINCT id_memo_det FROM tbl_debitnote_det
              WHERE no_dn = ? AND id_memo_det IS NOT NULL AND id_memo_det <> ''",
            array(trim((string) $no_dn))
        )->result_array();
        foreach ($det as $r) {
            $v = (int) $r['id_memo_det'];
            if ($v > 0 && !in_array($v, $id_det, true)) {
                $id_det[] = $v;
            }
        }
    }
    if (!$id_det) {
        return array();
    }

    $id_h = array();
    $baris = $this->db->query(
        "SELECT DISTINCT id_h FROM memo_det WHERE id IN (" . implode(',', $id_det) . ")"
    )->result_array();
    foreach ($baris as $r) {
        $v = trim((string) $r['id_h']);
        if ($v !== '' && !in_array($v, $id_h, true)) {
            $id_h[] = $v;
        }
    }
    if (!$id_h) {
        return array();
    }

    $tanda = implode(',', array_fill(0, count($id_h), '?'));

    $nama_memo = array();
    $m = $this->db->query(
        "SELECT id_h, nm_memo FROM memo_h WHERE id_h IN ($tanda)",
        $id_h
    )->result_array();
    foreach ($m as $r) {
        $nama_memo[(string) $r['id_h']] = (string) $r['nm_memo'];
    }

    $file = $this->db->query(
        "SELECT id, id_h, file_name, created_by, created_date
           FROM memo_file
          WHERE id_h IN ($tanda)
            AND (status IS NULL OR status <> 'CANCEL')
          ORDER BY id_h, id",
        $id_h
    )->result_array();

    $hasil = array();
    foreach ($file as $r) {
        if (trim((string) $r['file_name']) === '') {
            continue;
        }
        $kunci = (string) $r['id_h'];
        $hasil[] = $this->_baris_memo($r, isset($nama_memo[$kunci]) ? $nama_memo[$kunci] : ('id_h ' . $kunci));
    }
    return $hasil;
}

/**
 * Nama berkas memo seperti yang dilihat orang.
 *
 * Nama fisiknya berbentuk "<detik>_<nama asli ter-rawurlencode>", jadi awalan
 * angkanya dibuang lalu sisanya di-decode. Lampiran lama tersimpan sebagai
 * teks biasa tanpa '%'; rawurldecode pada teks begitu tidak mengubah apa pun,
 * jadi satu aturan ini cukup untuk keduanya. Sama persis dengan
 * memo_file_nama_tampil() di aplikasi asalnya.
 */
private function _memo_nama_tampil($file_name)
{
    return rawurldecode(preg_replace('/^[0-9]+_/', '', (string) $file_name));
}

function simpan_alokasi_detail($data)
{
    $this->db->insert_batch('tbl_alokasi_detail', $data);
    return $this->db->insert_id();
}

function cari_alokasi($dt_dari_kwt, $dt_sampai_kwt, $customer)
{

    if ($customer == "all_customer") {

     $hasil = $this->db->query("SELECT a.id, a.no_alk,a.tgl_alk,a.customer,b.supplier,a.doc_number,if(c.nama_bank is null, '-', c.nama_bank) as bank, if(a.account is null, '-',a.account) account,a.curr,if(rate = '0', '-',format(a.rate,0)) as rate,if(a.curr = 'IDR',format(a.amount, 0), format(a.amount, 2)) as amount,format(a.eqp_idr, 0) as eqp_idr,a.status,DATE_FORMAT(d.tanggal_input, '%Y-%m-%d') as tanggal_input,d.nama from tbl_alokasi AS a INNER JOIN mastersupplier AS b ON a.customer = b.id_supplier left join masterbank c on c.id = a.bank left join tbl_log d on d.doc_number = a.no_alk where a.tgl_alk BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' GROUP BY a.id ");

     return $hasil->result_array();
 } else {
    $hasil = $this->db->query("SELECT a.id, a.no_alk,a.tgl_alk,a.customer,b.supplier,a.doc_number,if(c.nama_bank is null, '-', c.nama_bank) as bank, if(a.account is null, '-',a.account) account,a.curr,if(rate = '0', '-',format(a.rate,0)) as rate,if(a.curr = 'IDR',format(a.amount, 0), format(a.amount, 2)) as amount,format(a.eqp_idr, 0) as eqp_idr,a.status,DATE_FORMAT(d.tanggal_input, '%Y-%m-%d') as tanggal_input,d.nama from tbl_alokasi AS a INNER JOIN mastersupplier AS b ON a.customer = b.id_supplier inner join masterbank c on c.id = a.bank left join tbl_log d on d.doc_number = a.no_alk where a.tgl_alk BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' AND a.customer = '$customer' GROUP BY a.id ");
    return $hasil->result_array();
}

}

function get_bank()
{
    $hasil = $this->db->query("SELECT bank_account as akun,CONCAT(bank_name,' (',bank_account,') ') as nama from b_masterbank");
    return $hasil->result_array();
}

function cari_alokasi_report($dt_dari_kwt, $dt_sampai_kwt, $id_customer)
{

    if ($id_customer == "all_customer") {

     $hasil = $this->db->query("SELECT a.no_alk, a.tgl_alk, c.Supplier,a.doc_number,d.nama_bank,d.no_rek,a.curr,b.no_ref,b.ref_date,b.total,IF(a.rate = '0','1',a.rate) as rate,b.eqp_idr,b.amount,b.keterangan,b.status,DATE_FORMAT(e.tanggal_input, '%Y-%m-%d') as tanggal_input,e.nama from tbl_alokasi a inner join tbl_alokasi_detail b on b.no_alk = a.no_alk left join masterbank d on d.id = a.bank left join mastersupplier c on c.Id_Supplier = a.customer left join (select * from tbl_log GROUP BY doc_number) e on e.doc_number = a.no_alk where a.tgl_alk BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' ");

     return $hasil->result_array();
 } else {
    $hasil = $this->db->query("SELECT a.no_alk, a.tgl_alk, c.Supplier,a.doc_number,d.nama_bank,d.no_rek,a.curr,b.no_ref,b.ref_date,b.total,IF(a.rate = '0','1',a.rate) as rate,b.eqp_idr,b.amount,b.keterangan,b.status,DATE_FORMAT(e.tanggal_input, '%Y-%m-%d') as tanggal_input,e.nama from tbl_alokasi a inner join tbl_alokasi_detail b on b.no_alk = a.no_alk left join masterbank d on d.id = a.bank left join mastersupplier c on c.Id_Supplier = a.customer left join (select * from tbl_log GROUP BY doc_number) e on e.doc_number = a.no_alk where a.tgl_alk BETWEEN '$dt_dari_kwt' AND '$dt_sampai_kwt' AND a.customer = '$id_customer' ");
    return $hasil->result_array();
}

}

function cari_view_alokasi($no_kwt)
{

 $hasil = $this->db->query("SELECT a.no_alk, a.coa,IFNULL(c.nama_coa,'-') as coa_name, a.cost_center, IFNULL(d.cost_name,'-') as cost_name, a.no_ref, a.ref_date, a.due_date, b.curr, if(b.curr = 'IDR',format(a.total, 0), format(a.total, 2)) as total, format(a.eqp_idr,0) as eqp_idr,format(a.amount, 0) as amount,format(round(a.eqp_idr,0) - round(a.amount, 0),0) as ost, a.keterangan,e.supplier from tbl_alokasi_detail a left join 
     mastercoa_v2 c on a.coa=c.no_coa LEFT JOIN 
     tbl_alokasi b on a.no_alk = b.no_alk left join
     mastersupplier AS e ON b.customer = e.id_supplier left join
     tbl_cost_center d on a.cost_center = d.code_cost where b.id = '$no_kwt' GROUP BY a.id");

 return $hasil->result_array();

}

/* ---------------------------------------------------------------------
 * Detail satu Alokasi - dipakai modal di layar daftar (arnag/alokasi_ar).
 * Dipanggil lewat id barisnya, sama seperti tombol Print di daftar itu.
 * Ketiganya hanya membaca.
 * ------------------------------------------------------------------ */

// Kepala alokasi: uang yang masuk, banknya, siapa yang membuat, dan berapa
// yang sudah dipakai. `dialokasikan` dijumlah dari baris-barisnya sendiri,
// jadi angkanya tidak mungkin berbeda dengan daftar di bawahnya.
function alokasi_kepala($id)
{
    $sql = "SELECT a.id, a.no_alk, a.tgl_alk, a.customer AS id_customer,
                   UPPER(b.supplier) AS customer, a.doc_number,
                   IFNULL(NULLIF(c.nama_bank, ''), '-') AS bank,
                   IFNULL(NULLIF(a.account, ''), '-') AS account,
                   a.curr, a.rate, a.amount, a.eqp_idr, a.status,
                   IFNULL(d.terpakai, 0) AS dialokasikan,
                   (a.amount - IFNULL(d.terpakai, 0)) AS sisa,
                   e.nama AS dibuat_oleh,
                   DATE_FORMAT(e.tanggal_input, '%Y-%m-%d %H:%i') AS dibuat_tanggal
            FROM tbl_alokasi AS a
            INNER JOIN mastersupplier AS b ON b.Id_Supplier = a.customer
            LEFT JOIN masterbank AS c ON c.id = a.bank
            LEFT JOIN (SELECT no_alk, SUM(amount) AS terpakai
                         FROM tbl_alokasi_detail GROUP BY no_alk) AS d ON d.no_alk = a.no_alk
            LEFT JOIN (SELECT doc_number, MIN(nama) AS nama, MIN(tanggal_input) AS tanggal_input
                         FROM tbl_log GROUP BY doc_number) AS e ON e.doc_number = a.no_alk
            WHERE a.id = ?
            LIMIT 1";
    $row = $this->db->query($sql, array($id))->row_array();
    return $row ? $row : NULL;
}

// Tagihan yang dilunasi alokasi ini. Nama COA & cost center diambil dari
// masternya - yang tersimpan di barisnya cuma nomornya.
function alokasi_baris_detail($id)
{
    // Kolom profit center baru ada di pemasangan yang lebih baru.
    $pc = $this->kolom_ada('tbl_alokasi_detail', 'profit_center') ? 'a.profit_center' : "'-'";
    $sql = "SELECT a.coa, IFNULL(NULLIF(c.nama_coa, ''), '-') AS nama_coa,
                   a.cost_center,
                   IFNULL(CONCAT(d.no_cc, ' - ', d.cc_name), '-') AS nama_cc,
                   a.no_ref, a.ref_date, a.due_date, a.total, a.eqp_idr, a.amount,
                   (a.total - a.amount) AS sisa, a.keterangan, a.status,
                   " . $pc . " AS profit_center
            FROM tbl_alokasi_detail AS a
            INNER JOIN tbl_alokasi AS b ON b.no_alk = a.no_alk
            LEFT JOIN mastercoa_v2 AS c ON c.no_coa = a.coa
            LEFT JOIN b_master_cc AS d ON d.no_cc = a.cost_center
            WHERE b.id = ?
            GROUP BY a.id
            ORDER BY a.id";
    return $this->db->query($sql, array($id))->result_array();
}

// Jurnal yang terbentuk dari alokasi ini. Nama COA yang kosong di barisnya
// dilengkapi dari master, supaya tidak ada baris bernama strip di layar.
function alokasi_jurnal($id)
{
    if (!$this->db->table_exists('tbl_list_journal')) { return array(); }
    $sql = "SELECT j.no_coa,
                   IFNULL(NULLIF(j.nama_coa, ''), IFNULL(c.nama_coa, '-')) AS nama_coa,
                   j.no_costcenter, j.reff_doc, j.curr, j.rate,
                   j.debit, j.credit, j.debit_idr, j.credit_idr, j.keterangan
            FROM tbl_list_journal AS j
            INNER JOIN tbl_alokasi AS a ON a.no_alk = j.no_journal
            LEFT JOIN mastercoa_v2 AS c ON c.no_coa = j.no_coa
            WHERE a.id = ? AND j.type_journal = 'Alokasi'
            ORDER BY j.id";
    return $this->db->query($sql, array($id))->result_array();
}

/**
 * Jurnal satu dokumen alokasi: barisnya ada, DUA sisinya ada, dan debit = kredit?
 *
 * Jurnal alokasi dibentuk dua kiriman terpisah dari layar - debit lewat
 * at_debit_inv, kredit lewat at_credit_inv - jadi separuhnya bisa hilang kalau
 * satu kiriman tidak sampai. Layar Alokasi memanggil ini tepat sesudah
 * menyimpan supaya kehilangannya kelihatan saat itu juga, bukan ketemu nanti
 * waktu tutup buku.
 *
 * Yang dibandingkan nilai RUPIAHnya, dibulatkan ke rupiah terdekat: selisih
 * pembulatan sen antar baris bukan ketidakseimbangan.
 *
 * Kalau pemeriksaannya sendiri tidak bisa dijalankan (nomornya kosong, tabelnya
 * tidak ada, querynya gagal) hasilnya ok - tidak bisa diperiksa bukan berarti
 * hilang, dan layarnya tidak usah ditahan karena itu.
 */
function cek_jurnal_alokasi($no_alk)
{
    $no_alk = trim((string) $no_alk);
    $hasil  = array('ok' => TRUE, 'baris' => 0, 'debit' => 0, 'credit' => 0, 'pesan' => '');

    if ($no_alk === '' || !$this->db->table_exists('tbl_list_journal')) {
        return $hasil;
    }

    $q = $this->db->query(
        "SELECT COUNT(*)                   AS baris,
                SUM(IF(debit  <> 0, 1, 0)) AS baris_debit,
                SUM(IF(credit <> 0, 1, 0)) AS baris_credit,
                ROUND(SUM(debit_idr))      AS debit_idr,
                ROUND(SUM(credit_idr))     AS credit_idr
           FROM tbl_list_journal
          WHERE no_journal = ?",
        array($no_alk)
    );
    if (!$q || !is_object($q)) {
        return $hasil;
    }
    $b = $q->row_array();
    if (!$b) {
        return $hasil;
    }

    $baris  = (int) $b['baris'];
    $debit  = (float) $b['debit_idr'];
    $kredit = (float) $b['credit_idr'];

    $hasil['baris']  = $baris;
    $hasil['debit']  = $debit;
    $hasil['credit'] = $kredit;

    if ($baris === 0) {
        $hasil['ok']    = FALSE;
        $hasil['pesan'] = 'No journal was recorded for this allocation.';
        return $hasil;
    }
    if ((int) $b['baris_debit'] === 0) {
        $hasil['ok']    = FALSE;
        $hasil['pesan'] = 'Only the credit side of the journal was recorded.';
        return $hasil;
    }
    if ((int) $b['baris_credit'] === 0) {
        $hasil['ok']    = FALSE;
        $hasil['pesan'] = 'Only the debit side of the journal was recorded.';
        return $hasil;
    }
    if (round($debit) != round($kredit)) {
        $hasil['ok']    = FALSE;
        $hasil['pesan'] = 'The journal is out of balance: debit '
            . number_format($debit, 0) . ' vs credit ' . number_format($kredit, 0) . '.';
        return $hasil;
    }

    return $hasil;
}

function report_alokasi_detail($id)
{
    // $hasil = $this->db->query("SELECT a.no_alk, a.coa,IFNULL(c.nama_coa,'-') as coa_name, a.cost_center, IFNULL(d.cost_name,'-') as cost_name, a.no_ref, a.ref_date, a.due_date, b.curr, if(b.curr = 'IDR',format(a.total, 2), format(a.total, 2)) as total, format(a.eqp_idr,2) as eqp_idr,format(a.amount, 2) as amount,format(round(a.total,2) - round(a.amount, 2),2) as ost, a.keterangan,e.supplier,if(b.rate = '0','-',b.rate) as rate from tbl_alokasi_detail a left join 
    //    mastercoa_v2 c on a.coa=c.no_coa LEFT JOIN 
    //    tbl_alokasi b on a.no_alk = b.no_alk left join
    //    mastersupplier AS e ON b.customer = e.id_supplier left join
    //    tbl_cost_center d on a.cost_center = d.code_cost where b.id = '$id' GROUP BY a.id ");

    $hasil = $this->db->query("SELECT a.no_alk, a.coa,IFNULL(c.nama_coa,'-') as coa_name, a.cost_center, IFNULL(CONCAT(d.no_cc,' - ',d.cc_name),'-') as cost_name, a.no_ref, a.ref_date, a.due_date, b.curr, if(b.curr = 'IDR',format(a.total, 2), format(a.total, 2)) as total, format(a.eqp_idr,2) as eqp_idr,format(a.amount, 2) as amount,format(round(a.total,2) - round(a.amount, 2),2) as ost, a.keterangan,e.supplier,if(b.rate = '0','-',b.rate) as rate from tbl_alokasi_detail a left join 
     mastercoa_v2 c on a.coa=c.no_coa LEFT JOIN 
     tbl_alokasi b on a.no_alk = b.no_alk left join
     mastersupplier AS e ON b.customer = e.id_supplier left join
     b_master_cc d on a.cost_center = d.no_cc where b.id = '$id' GROUP BY a.id ");
    return $hasil->result_array();
}


function report_alokasi($id)
{
    $hasil = $this->db->query("SELECT a.id, a.no_alk, DATE_FORMAT(a.tgl_alk,'%d-%m-%Y') as tgl_alk,a.customer,b.supplier,a.doc_number,d.nama_bank as bank,a.account,a.curr,if(rate = '0', '-',format(a.rate,2)) as rate,if(a.curr = 'IDR',format(a.amount, 2), format(a.amount, 2)) as amount,format(a.eqp_idr, 2) as eqp_idr,a.status from tbl_alokasi AS a INNER JOIN mastersupplier AS b ON a.customer = b.id_supplier left  join masterbank d on d.id = a.bank where a.id = '$id' ");
    return $hasil->row_array();
}

function cari_invoice_manual_post($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT DISTINCT a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, a.type, a.status, a.id, b.Id_Supplier AS id_customer, CONCAT(e.curr, ' ', FORMAT(grand_total,2)) total
      FROM  tbl_invoice_nb AS a INNER JOIN 
      mastersupplier AS b ON a.customer = b.id_supplier left JOIN
      tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN
      tbl_invoice_nb_pot as f on a.no_inv=f.no_inv 
      WHERE a.status = 'POST' AND e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' ORDER BY a.id asc");
    return $hasil->result_array();

}

function cari_invoice_manual_second_approv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT DISTINCT a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, a.type, a.status, a.id, b.Id_Supplier AS id_customer, CONCAT(e.curr, ' ', FORMAT(grand_total,2)) total
      FROM tbl_invoice_nb AS a INNER JOIN
      mastersupplier AS b ON a.customer = b.id_supplier LEFT JOIN
      tbl_invoice_nb_detail AS e ON a.no_inv = e.no_inv LEFT JOIN
      tbl_invoice_nb_pot AS f ON a.no_inv = f.no_inv
      WHERE a.status = 'FIRST APPROVED' AND e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' ORDER BY a.id ASC");
    return $hasil->result_array();
}

function approve_invoice_manual($id)
{
    $hasil = $this->db->query("UPDATE tbl_invoice_nb SET status = 'FIRST APPROVED' WHERE id = '$id' ");
    return $hasil;
}

function approve_invoice_manual_second($id)
{
    $hasil = $this->db->query("UPDATE tbl_invoice_nb SET status = 'SECOND APPROVED' WHERE id = '$id' ");
    return $hasil;
}

function cari_invoice_manual_appv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT DISTINCT a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date, a.type, a.status, a.id, b.Id_Supplier AS id_customer
      FROM  tbl_invoice_nb AS a INNER JOIN 
      mastersupplier AS b ON a.customer = b.id_supplier left JOIN
      tbl_invoice_nb_detail as e on a.no_inv=e.no_inv
      WHERE a.status = 'Approved' AND e.sj_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' ORDER BY a.id asc");
    return $hasil->result_array();

}

function cari_kwt_appv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT a.id, a.no_kwt, DATE_FORMAT(a.tgl_kwt, '%Y-%m-%d') as tgl_kwt, UPPER(b.supplier) AS supp, FORMAT((a.total), 2) as total, a.terbilang as bilang, a.status, c.curr from tbl_kwitansi a inner join mastersupplier AS b ON a.supp = b.id_supplier inner join tbl_kwitansi_detail f on f.no_kwitansi = a.no_kwt inner join tbl_book_invoice d on f.no_invoice = d.no_invoice inner JOIN tbl_invoice_detail c on d.id = c.id_book_invoice where tgl_kwt BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' and a.status = 'Post' GROUP BY a.id");
    return $hasil->result_array();

}

function cari_alokasi_appv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT a.id, a.no_alk,a.tgl_alk,a.customer,b.supplier,a.doc_number,c.nama_bank as bank,a.account,a.curr,if(rate = '0', '-',format(a.rate,0)) as rate,if(a.curr = 'IDR',format(a.amount, 0), format(a.amount, 2)) as amount,format(a.eqp_idr, 0) as eqp_idr,a.status,d.tanggal_input,d.nama from tbl_alokasi AS a INNER JOIN mastersupplier AS b ON a.customer = b.id_supplier inner join masterbank c on c.id = a.bank left join tbl_log d on d.doc_number = a.no_alk where a.tgl_alk BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' GROUP BY a.id");
    return $hasil->result_array();
}

function copy_alokasi($id)
{
    $hasil = $this->db->query("insert into log_alokasi select * from tbl_alokasi where no_alk = '$id' ");
    return $hasil;
}

function copy_alokasi_detail($id)
{
    $hasil = $this->db->query("insert into log_alokasi_detail select * from tbl_alokasi_detail where no_alk = '$id' ");
    return $hasil;
}

function copy_jurnal_alokasi($id)
{
    $hasil = $this->db->query("insert into tbl_list_journal_cancel (id, no_journal, tgl_journal, type_journal, no_coa, nama_coa, no_costcenter, nama_costcenter, reff_doc, reff_date, faktur_pajak, tgl_faktur_pajak, buyer, no_ws, curr, rate, debit, credit, debit_idr, credit_idr, status, keterangan, create_by, create_date, approve_by, approve_date, cancel_by, cancel_date, created_at, updated_at, profit_center, supplier) select id, no_journal, tgl_journal, type_journal, no_coa, nama_coa, no_costcenter, nama_costcenter, reff_doc, reff_date, faktur_pajak, tgl_faktur_pajak, buyer, no_ws, curr, rate, debit, credit, debit_idr, credit_idr, status, keterangan, create_by, create_date, approve_by, approve_date, cancel_by, cancel_date, created_at, updated_at, profit_center, supplier from tbl_list_journal WHERE no_journal = '$id' ");
    return $hasil;
}

function delete_alokasi($id)
{
    $hasil = $this->db->query("delete from tbl_alokasi WHERE no_alk = '$id' ");
    return $hasil;
}

function delete_jurnal_alokasi($id)
{
    $hasil = $this->db->query("delete from tbl_list_journal WHERE no_journal = '$id' ");
    return $hasil;
}

function delete_alokasi_detail($id)
{
    $hasil = $this->db->query("delete from tbl_alokasi_detail WHERE no_alk = '$id' ");
    return $hasil;
}


function cari_kartu_ar($dt_dari_inv, $dt_sampai_inv, $id_customer)
{

    if ($id_customer == "all_customer") {
            // $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number, 
            //                               DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS inv_date, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer,
            //                               FORMAT((d.grand_total), 2) AS amount
            //                        FROM  tbl_book_invoice AS a INNER JOIN 
            //                               mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            //                               tbl_type AS c ON a.id_type = c.id_type INNER JOIN
            //                                tbl_invoice_pot AS d ON a.id = d.id_book_invoice       
            //                        WHERE a.tgl_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
            //                        ORDER BY a.id ");

     $hasil = $this->db->query("SELECT * from 
        (select Supplier as namasupplier from mastersupplier where tipe_sup = 'C') ms
        left JOIN

        (select a.Supplier,round(sum(if(b.shipp = 'Export',c.grand_total ,'0')),2) as totalusd,round(sum(if(b.shipp = 'Local',c.grand_total ,c.grand_total * (select ROUND(rate,2) as rate FROM masterrate where v_codecurr = 'HARIAN' AND curr = 'USD' and tanggal = b.tgl_inv))),2) as totalidr from tbl_book_invoice b inner join tbl_invoice_pot c on c.id_book_invoice = b.id inner join mastersupplier a on a.Id_Supplier = b.id_customer where b.status != 'CANCEL' and b.tgl_inv between '$dt_dari_inv' and '$dt_sampai_inv'  GROUP BY supplier) a on ms.namasupplier = a.Supplier
        left join

        (select customer,round(sum(if(curr = 'USD',grand_total ,'0')),2) as saldousd,round(sum(if(curr = 'IDR',grand_total ,grand_total * (select ROUND(rate,2) as rate FROM masterrate where v_codecurr = 'HARIAN' AND curr = 'USD' and tanggal = inv_date))),2) as saldoidr from saldoawal_ar where status != 'CANCEL' GROUP BY customer) b on ms.namasupplier = b.customer
        left join

        (select a.Supplier,b.customer,round(sum(if(b.curr = 'USD',b.amount ,'0')),2) as bayarusd,round(sum(if(b.curr = 'IDR',b.amount,b.eqp_idr)),2) as bayaridr from tbl_alokasi b inner join mastersupplier a on a.Id_Supplier = b.customer where b.status != 'CANCEL' and b.tgl_alk between '$dt_dari_inv' and '$dt_sampai_inv' GROUP BY supplier) c on ms.namasupplier = c.Supplier
        left join

        (select a.Supplier,b.customer,round(sum(if(b.curr = 'USD',b.amount ,'0')),2) as bayarusd2,round(sum(if(b.curr = 'IDR',b.amount,b.eqp_idr)),2) as bayaridr2 from tbl_alokasi b inner join mastersupplier a on a.Id_Supplier = b.customer where b.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_inv' GROUP BY supplier) d on ms.namasupplier = d.Supplier
        ");

     return $hasil->result_array();
 } else {
    $hasil = $this->db->query("SELECT * from 
        (select Supplier as namasupplier from mastersupplier where tipe_sup = 'C' and Id_Supplier = '$id_customer') ms
        left JOIN

        (select a.Supplier,round(sum(if(b.shipp = 'Export',c.grand_total ,'0')),2) as totalusd,round(sum(if(b.shipp = 'Local',c.grand_total ,c.grand_total * (select ROUND(rate,2) as rate FROM masterrate where v_codecurr = 'HARIAN' AND curr = 'USD' and tanggal = b.tgl_inv))),2) as totalidr from tbl_book_invoice b inner join tbl_invoice_pot c on c.id_book_invoice = b.id inner join mastersupplier a on a.Id_Supplier = b.id_customer where b.status != 'CANCEL' and b.tgl_inv between '$dt_dari_inv' and '$dt_sampai_inv' and b.id_customer= '$id_customer'  GROUP BY supplier) a on ms.namasupplier = a.Supplier
        left join

        (select customer,round(sum(if(curr = 'USD',grand_total ,'0')),2) as saldousd,round(sum(if(curr = 'IDR',grand_total ,grand_total * (select ROUND(rate,2) as rate FROM masterrate where v_codecurr = 'HARIAN' AND curr = 'USD' and tanggal = inv_date))),2) as saldoidr from saldoawal_ar where status != 'CANCEL' and id_customer= '$id_customer' GROUP BY customer) b on ms.namasupplier = b.customer
        left join

        (select a.Supplier,b.customer,round(sum(if(b.curr = 'USD',b.amount ,'0')),2) as bayarusd,round(sum(if(b.curr = 'IDR',b.amount,b.eqp_idr)),2) as bayaridr from tbl_alokasi b inner join mastersupplier a on a.Id_Supplier = b.customer where b.status != 'CANCEL' and b.tgl_alk between '$dt_dari_inv' and '$dt_sampai_inv' and b.customer = '$id_customer' GROUP BY supplier) c on ms.namasupplier = c.Supplier
        left join

        (select a.Supplier,b.customer,round(sum(if(b.curr = 'USD',b.amount ,'0')),2) as bayarusd,round(sum(if(b.curr = 'IDR',b.amount,b.eqp_idr)),2) as bayaridr from tbl_alokasi b inner join mastersupplier a on a.Id_Supplier = b.customer where b.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_inv' and b.customer = '$id_customer' GROUP BY supplier) d on ms.namasupplier = d.Supplier ");
    return $hasil->result_array();
}
        //
        //With Duedate Query
        //
        // $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.peb,
        //                                   DATE_FORMAT(a.tgl_inv, '%Y-%m-%d') AS tanggal, DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d') AS tanggal_kontrabon, 
        //                                   d.top, CASE WHEN e.status = 'DONE' THEN DATE_ADD(DATE_FORMAT(e.kontrabon_date, '%Y-%m-%d'), INTERVAL d.top DAY) 
        //                                   ELSE DATE_ADD(DATE_FORMAT(a.tgl_inv, '%Y-%m-%d'), INTERVAL d.top DAY) END AS duedate,
        //                                   c.type, a.status, a.id AS id_inv, e.id_invoice AS id_inv_dd, e.status AS status_duedate
        //                            FROM  tbl_book_invoice AS a INNER JOIN 
        //                                   mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        //                                   tbl_type AS c ON a.id_type = c.id_type INNER JOIN 
        //                                   tbl_master_top AS d ON a.id_top = d.id LEFT JOIN
        //                                   tbl_duedate AS e ON a.id = e.id_invoice
        //                            WHERE a.status = 'APPROVED' AND a.tgl_inv BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' AND a.id_customer = '$id_customer' ");
        // return $hasil->result_array();
}

function cari_kartu_ar2($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {

     $hasil = $this->db->query("SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
        (SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
            FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
            FROM  tbl_book_invoice AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_type AS c ON a.id_type = c.id_type INNER JOIN
            tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
            tbl_master_top AS f ON a.id_top = f.id left join 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_invoice
            where g.no_invoice is null and a.sj_date between '2022-05-01' and '$dt_sampai_alk'
            union
            SELECT distinct a.no_inv AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
            FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
            FROM  tbl_invoice_nb AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
            tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
            tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_inv
            where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk'
            union                                                                     
            select no_invoice, customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar where no_invoice not like '%DN/%') inv LEFT JOIN
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a
");

return $hasil->result_array();
} else {
    $hasil = $this->db->query("SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
        (SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
            FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
            FROM  tbl_book_invoice AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_type AS c ON a.id_type = c.id_type INNER JOIN
            tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
            tbl_master_top AS f ON a.id_top = f.id left join 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_invoice
            where g.no_invoice is null and a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.id_customer = '$id_cus'                                    

            union

            SELECT distinct a.no_inv AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
            FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
            FROM  tbl_invoice_nb AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
            tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
            tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_inv
            where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.customer = '$id_cus'
            union

            select no_invoice, customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1,due_date,shipp from saldoawal_ar where id_customer = '$id_cus' and no_invoice not like '%DN/%') inv LEFT JOIN
        

        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        

        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a");
return $hasil->result_array();
}
}

//ubah september

function cari_mutasi_invoice_dp($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {

     $hasil = $this->db->query("SELECT * from 
        (SELECT distinct a.no_proforma_invoice AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,f.top,
            FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 2) AS amount, if(e.curr = 'USD',IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)),round(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 0)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate
            FROM  tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_invoice_proforma_detail_so_dp_cbd as e on a.no_proforma_invoice=e.no_invoice_proforma inner JOIN 
            tbl_master_top AS f ON a.id_top = f.id left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_proforma_invoice
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_proforma_inv between '$dt_dari_alk' and '$dt_sampai_alk'
            union
            SELECT distinct a.no_proforma_invoice AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,f.top,
            FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 2) AS amount, if(e.curr = 'USD',IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)),round(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 0)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL f.top DAY)) AS duedate
            FROM  tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_invoice_proforma_detail_so_dp_cbd as e on a.no_proforma_invoice=e.no_invoice_proforma inner JOIN 
            tbl_master_top AS f ON a.id_top = f.id left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_proforma_invoice
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_proforma_inv between '2022-05-01' and '$dt_dari_alk'
-- union

-- select no_invoice, customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar
) inv LEFT JOIN


        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN


        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice
        ");

     return $hasil->result_array();
 } else {
    $hasil = $this->db->query("SELECT * from 
        (SELECT distinct a.no_proforma_invoice AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.id_top,
            if(e.curr = 'IDR',FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 0),round(FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 2), 2)) AS amount, if(e.curr = 'IDR',FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 0),round(FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 2), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL a.id_top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.id_top DAY)) AS duedate
                FROM  tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_invoice_proforma_detail_so_dp_cbd as e on a.no_proforma_invoice=e.no_invoice_proforma left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_proforma_invoice
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_proforma_inv between '$dt_dari_alk' and '$dt_sampai_alk' a.id_customer = '$id_cus'
            union
            SELECT distinct a.no_proforma_invoice AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.id_top,
            if(e.curr = 'IDR',FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 0),round(FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 2), 2)) AS amount, if(e.curr = 'IDR',FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 0),round(FORMAT(IF(a.dp = '0',a.total,if(a.tipe_dp = '%',a.value_dp,a.dp)), 2), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL a.id_top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.id_top DAY)) AS duedate
                FROM  tbl_invoice_proforma_dp_cbd AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_invoice_proforma_detail_so_dp_cbd as e on a.no_proforma_invoice=e.no_invoice_proforma left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_proforma_invoice
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_proforma_inv between '2022-05-01' and '$dt_dari_alk' a.id_customer = '$id_cus'                                   

            union

            select no_invoice, customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1,due_date from saldoawal_ar where id_customer = '$id_cus') inv LEFT JOIN
        

        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        

        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice ");
    return $hasil->result_array();
}
}

//ubah september

function cari_mutasi_debit_note($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {

     $hasil = $this->db->query("SELECT a.*, ifnull(b.duedate_update,duedate) duedate_update from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and '$dt_sampai_alk'
            union

            select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,GROUP_CONCAT(DISTINCT supplier SEPARATOR ' | ') supplier from tbl_debitnote_det where supplier != '-' AND supplier != '' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a order by no_invoice asc) a LEFT JOIN (select no_invoice, max(duedate_update) duedate_update from tbl_duedate_update_det where status = 'Y' GROUP BY no_invoice) b on b.no_invoice = a.no_invoice
     ");

return $hasil->result_array();
} else {
    $hasil = $this->db->query("SELECT a.*, ifnull(b.duedate_update,duedate) duedate_update from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 0)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and '$dt_sampai_alk' and a.customer = '$id_cus'
            union

            select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno, GROUP_CONCAT(DISTINCT supplier SEPARATOR ' | ') supplier from tbl_debitnote_det where supplier != '-' AND supplier != '' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a) a LEFT JOIN (select no_invoice, max(duedate_update) duedate_update from tbl_duedate_update_det where status = 'Y' GROUP BY no_invoice) b on b.no_invoice = a.no_invoice");
return $hasil->result_array();
}
}


function cari_nm_memo()
{
    $hasil = $this->db->query("SELECT nm_memo from memo_h where no_dn = '' ");
    return $hasil->result_array();
}

function edit_memo_h($dn_number, $nm_memo)
{
    $hasil = $this->db->query("UPDATE memo_h set no_dn = '$dn_number' WHERE nm_memo = '$nm_memo' ");
    return $hasil;
}


/**
 * Daftar biaya memo untuk modal Add Memo di Create Debit Note.
 *
 * Yang muncul cuma memo yang ditandai DITAGIHKAN di menu Memo EXIM
 * (memo_h.ditagihkan = 'Y'). Memo yang tidak ditagihkan adalah biaya yang
 * ditanggung sendiri - tidak boleh ikut tertagih ke customer lewat DN.
 */
function cari_invoice_memo($dt_dari_memo, $dt_sampai_memo, $id_customer = '')
{
    $filter_customer = ($id_customer !== '' && $id_customer !== '0') ? "and a.id_buyer = '$id_customer'" : "";
    $hasil = $this->db->query("SELECT b.id,a.id_supplier,d.supplier,e.supplier customer,a.nm_memo, a.tgl_memo,IF(b.inv_vendor is null,'-',b.inv_vendor) no_invoice,a.curr,sum(b.biaya) grand_total,'' id_book from memo_h a inner join mastersupplier d on d.id_supplier =a.id_supplier left join mastersupplier e on e.id_supplier = a.id_buyer inner join memo_det b on b.id_h = a.id_h where a.tgl_memo BETWEEN '$dt_dari_memo' and '$dt_sampai_memo' $filter_customer and a.status NOT IN ('DRAFT','CANCEL') and a.ditagihkan = 'Y' and b.cancel = 'N' and b.no_dn is null GROUP BY b.id order by a.nm_memo asc");
    return $hasil->result_array();
}


//     function cari_invoice_memo($dt_dari_memo, $dt_sampai_memo, $id_customer)
//     {
//         $hasil = $this->db->query("SELECT * FROM (SELECT b.id,a.id_supplier,d.supplier,a.nm_memo, a.tgl_memo,b.no_invoice,c.grand_total,b.id_book from memo_h a inner join memo_inv b on b.id_h = a.id_h INNER JOIN tbl_invoice_pot c on c.id_book_invoice = b.id_book inner join mastersupplier d on d.id_supplier =a.id_supplier where a.id_buyer = '$id_customer' and a.tgl_memo BETWEEN '$dt_dari_memo' and '$dt_sampai_memo' GROUP BY b.id) a INNER JOIN
// (SELECT id_book_invoice,curr from tbl_invoice_detail GROUP BY id_book_invoice) b on b.id_book_invoice = a. id_book");
//         return $hasil->result_array();
//     }

function simpan_invoice_detail_memo($data)
{
    $this->db->insert_batch('tbl_memo_temp', $data);
    return $this->db->insert_id();
}


function load_invoice_detail_memo()
{
    $hasil = $this->db->query("SELECT id,id_supplier,supplier,customer,no_invoice,curr,total,nm_memo from tbl_memo_temp");
    return $hasil->result_array();
}

function delete_memo_temp()
{
    $hasil = $this->db->query("delete from tbl_memo_temp");
    return $hasil;
}

function update_memo_det($dn_number, $id_memodet)
{
    $hasil = $this->db->query("UPDATE memo_det set no_dn = '$dn_number' WHERE id = '$id_memodet' ");
    return $hasil;
}


/**
 * Baris Export Excel di List Debit Note.
 *
 * Kolom Description-nya tidak lagi dicetak mentah: deskripsi barisnya
 * disambung dengan NOMOR SHIPMENT INVOICE-nya sendiri, jadi
 * "EMB (TFKC26110199)".
 *
 * Nomor itu tidak punya kolom sendiri. Debit Note memakai lima kolom bebas -
 * JUDULNYA disimpan di tbl_debitnote_h.header1..header5, ISINYA di
 * tbl_debitnote_det.header1..header5 - dan letak "Shipment Invoice" berpindah
 * mengikuti bentuk DN-nya: di DN export biasanya kolom 1, di DN memo kolom 3.
 * Jadi yang dicari JUDULNYA, bukan nomor kolomnya.
 *
 * Sebagian besar DN memang tidak punya kolom itu sama sekali (judulnya PO,
 * AWB, Invoice Number, ...) - deskripsinya dibiarkan apa adanya.
 */
function excel_debit_note($dt_dari_inv, $dt_sampai_inv, $id_customer)
{
    $dari   = $this->db->escape_str($dt_dari_inv);
    $sampai = $this->db->escape_str($dt_sampai_inv);
    // Satu-satunya beda dua cabang lama cuma saringan consignee-nya.
    $saring = $id_customer == "all_customer" ? ''
        : " AND a.customer = '" . $this->db->escape_str($id_customer) . "'";

    $hasil = $this->db->query("SELECT * FROM (SELECT c.id,a.no_dn,a.tgl_dn,a.attn,b.Supplier consignee,c.supplier,c.supplier_invoice,a.from_curr,a.to_curr,format(c.value,2) amount,format(c.rate,2) rate,format(c.amount,2) eqv_idr,c.deskripsi,a.status,a.header1 jdl1,a.header2 jdl2,a.header3 jdl3,a.header4 jdl4,a.header5 jdl5,c.header1 isi1,c.header2 isi2,c.header3 isi3,c.header4 isi4,c.header5 isi5 from tbl_debitnote_h a INNER JOIN mastersupplier b on b.Id_Supplier = a.customer INNER JOIN tbl_debitnote_det c on c.no_dn = a.no_dn where a.status != 'Cancel' and a.tgl_dn BETWEEN '$dari' AND '$sampai'$saring GROUP BY c.id order by c.id asc) a left join
            (SELECT no_dn nodn,IF(nodn is null,'OTHER','MEMO') type_dn from (select DISTINCT a.no_dn,b.no_dn nodn from tbl_debitnote_det a left join memo_det b on a.no_dn = b.no_dn) a) b on b.nodn = a.no_dn");

    $baris = $hasil->result_array();
    foreach ($baris as &$r) {
        $r['deskripsi'] = $this->_dn_deskripsi_shipment($r);
        // Kolom bantunya tidak ikut keluar - cetakannya tidak memakainya.
        for ($i = 1; $i <= 5; $i++) {
            unset($r['jdl' . $i], $r['isi' . $i]);
        }
    }
    unset($r);
    return $baris;
}

/**
 * Deskripsi satu baris Export Excel Debit Note + nomor shipment invoice-nya.
 *
 * Tiga hal yang sengaja TIDAK disambung:
 *
 * - Deskripsi kosong dibiarkan kosong. Baris lanjutan satu memo memang tidak
 *   menulis deskripsi lagi; menempelkan nomor invoice sendirian di situ cuma
 *   membuat kolomnya penuh ulangan.
 * - DN yang tidak punya kolom "Shipment Invoice", atau nomornya belum diisi.
 * - Deskripsi yang nomornya SUDAH diketik sendiri oleh pembuat DN - supaya
 *   tidak jadi "EMB (TFKC26110199) (TFKC26110199)".
 */
private function _dn_deskripsi_shipment($baris)
{
    $deskripsi = trim((string) $baris['deskripsi']);
    if ($deskripsi === '') {
        return (string) $baris['deskripsi'];
    }

    $shipment = '';
    for ($i = 1; $i <= 5; $i++) {
        $judul = isset($baris['jdl' . $i]) ? (string) $baris['jdl' . $i] : '';
        $judul = strtoupper(preg_replace('/\s+/', ' ', trim($judul)));
        if ($judul === 'SHIPMENT INVOICE') {
            $shipment = isset($baris['isi' . $i]) ? trim((string) $baris['isi' . $i]) : '';
            break;
        }
    }

    if ($shipment === '' || $shipment === '-'
        || stripos($deskripsi, $shipment) !== FALSE) {
        return $deskripsi;
    }

    return $deskripsi . ' (' . $shipment . ')';
}

function cari_dn_appv($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT a.id,a.no_dn,a.tgl_dn,b.Supplier,a.attn,a.from_curr,a.to_curr,a.amount,a.eqv_curr,a.status from tbl_debitnote_h a INNER JOIN mastersupplier b on b.Id_Supplier = a.customer
       WHERE a.status = 'APPROVED' AND a.tgl_dn BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' 
       GROUP BY a.no_dn");
    return $hasil->result_array();
}

function update_dn_h($id)
{
    $hasil = $this->db->query("UPDATE tbl_debitnote_h set status = 'POST' WHERE no_dn = '$id' ");
    return $hasil;
}

// Masih dipanggil controller cadangan (controllers/backup/Arnag.php). Pelepasan
// memo untuk cancel yang sebenarnya sudah ada di dalam cancel_debnote(); di sini
// dijaga supaya hanya memo milik DN yang memang sudah Cancel yang bisa dilepas.
function update_status_memo($id)
{
    return $this->db->query(
        "UPDATE memo_det m JOIN tbl_debitnote_h h ON h.no_dn = m.no_dn
            SET m.no_dn = NULL
          WHERE m.no_dn = ? AND h.status = 'Cancel'",
        array($id)
    );
}

function cari_summary_ar($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {

     $hasil = $this->db->query("SELECT shipp,id_customer,customer, curr, IF(curr = 'USD',sum(total),0) foreign_curr, sum(eqv_idr) eqv_idr, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging, SUM(ready_due) ready_due, SUM(jml_bln1) jml_bln1, SUM(jml_bln2) jml_bln2, SUM(jml_bln3) jml_bln3, SUM(jml_bln4) jml_bln4, SUM(jml_bln5) jml_bln5, SUM(jml_bln6) jml_bln6,SUM(tot_aging2) tot_aging2 from (SELECT customer, no_invoice, inv_date, shipp, duedate, top, curr, rate, sal_awal,tambah,bayar, total, eqv_idr, IF(diff_top <= 0,eqv_idr,0) not_due, IF(diff_top > 0 AND diff_top <= 30,eqv_idr,0) amt_aging_1, IF(diff_top > 30 AND diff_top <= 60,eqv_idr,0) amt_aging_2, IF(diff_top > 60 AND diff_top <= 90,eqv_idr,0) amt_aging_3, IF(diff_top > 90 AND diff_top <= 120,eqv_idr,0) amt_aging_4, IF(diff_top > 120 AND diff_top <= 180,eqv_idr,0) amt_aging_5, IF(diff_top > 180 AND diff_top <= 360,eqv_idr,0) amt_aging_6, IF(diff_top > 360,eqv_idr,0) amt_aging_7,eqv_idr tot_aging,IF(duedate <= '$dt_sampai_alk',eqv_idr,0) ready_due, IF(jml_bln1 > 0 AND duedate > '$dt_sampai_alk',eqv_idr,0) jml_bln1, IF(jml_bln2 > 0,eqv_idr,0) jml_bln2, IF(jml_bln3 > 0,eqv_idr,0) jml_bln3, IF(jml_bln4 > 0,eqv_idr,0) jml_bln4, IF(jml_bln5 > 0,eqv_idr,0) jml_bln5, IF(jml_bln6 > 0,eqv_idr,0) jml_bln6, eqv_idr tot_aging2, id_customer from (SELECT customer, no_invoice, inv_date, shipp, duedate, top, curr, rate, sal_awal,tambah,bayar, ((sal_awal + tambah) - bayar) total, (if(((sal_awal + tambah) - bayar) >= 0.1,((sal_awal + tambah) - bayar),0) * rate) eqv_idr,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6,diff_top,id_customer  from (SELECT customer, no_invoice, inv_date, shipp, duedate, top, curr, IF(curr = 'USD',rate,'1') rate, IF(inv_date >= '$dt_sampai_alk','0',(COALESCE(amount1,0)) - COALESCE(bayar2,0)) sal_awal, IF(inv_date >= '$dt_sampai_alk',(COALESCE(amount1,0)) - COALESCE(bayar2,0),'0') tambah, bayar,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, diff_top,id_customer from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
        (SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
            FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
            FROM  tbl_book_invoice AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_type AS c ON a.id_type = c.id_type INNER JOIN
            tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
            tbl_master_top AS f ON a.id_top = f.id left join 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_invoice
            where g.no_invoice is null and a.sj_date between '2022-05-01' and '$dt_sampai_alk'
            union
            SELECT distinct a.no_inv AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
            FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
            FROM  tbl_invoice_nb AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
            tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
            tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_inv
            where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk'
            union                                                                     
            select no_invoice, customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar where no_invoice not like '%DN/%') inv LEFT JOIN
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a ) a GROUP BY a.id_customer,shipp
");

return $hasil->result_array();
} else {
    $hasil = $this->db->query("SELECT shipp,id_customer,customer, curr, IF(curr = 'USD',sum(total),0) foreign_curr, sum(eqv_idr) eqv_idr, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging, SUM(ready_due) ready_due, SUM(jml_bln1) jml_bln1, SUM(jml_bln2) jml_bln2, SUM(jml_bln3) jml_bln3, SUM(jml_bln4) jml_bln4, SUM(jml_bln5) jml_bln5, SUM(jml_bln6) jml_bln6,SUM(tot_aging2) tot_aging2 from (SELECT customer, no_invoice, inv_date, shipp, duedate, top, curr, rate, sal_awal,tambah,bayar, total, eqv_idr, IF(diff_top <= 0,eqv_idr,0) not_due, IF(diff_top > 0 AND diff_top <= 30,eqv_idr,0) amt_aging_1, IF(diff_top > 30 AND diff_top <= 60,eqv_idr,0) amt_aging_2, IF(diff_top > 60 AND diff_top <= 90,eqv_idr,0) amt_aging_3, IF(diff_top > 90 AND diff_top <= 120,eqv_idr,0) amt_aging_4, IF(diff_top > 120 AND diff_top <= 180,eqv_idr,0) amt_aging_5, IF(diff_top > 180 AND diff_top <= 360,eqv_idr,0) amt_aging_6, IF(diff_top > 360,eqv_idr,0) amt_aging_7,eqv_idr tot_aging,IF(duedate <= '$dt_sampai_alk',eqv_idr,0) ready_due, IF(jml_bln1 > 0 AND duedate > '$dt_sampai_alk',eqv_idr,0) jml_bln1, IF(jml_bln2 > 0,eqv_idr,0) jml_bln2, IF(jml_bln3 > 0,eqv_idr,0) jml_bln3, IF(jml_bln4 > 0,eqv_idr,0) jml_bln4, IF(jml_bln5 > 0,eqv_idr,0) jml_bln5, IF(jml_bln6 > 0,eqv_idr,0) jml_bln6, eqv_idr tot_aging2, id_customer from (SELECT customer, no_invoice, inv_date, shipp, duedate, top, curr, rate, sal_awal,tambah,bayar, ((sal_awal + tambah) - bayar) total, (if(((sal_awal + tambah) - bayar) >= 0.1,((sal_awal + tambah) - bayar),0) * rate) eqv_idr,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6,diff_top,id_customer  from (SELECT customer, no_invoice, inv_date, shipp, duedate, top, curr, IF(curr = 'USD',rate,'1') rate, IF(inv_date >= '$dt_sampai_alk','0',(COALESCE(amount1,0)) - COALESCE(bayar2,0)) sal_awal, IF(inv_date >= '$dt_sampai_alk',(COALESCE(amount1,0)) - COALESCE(bayar2,0),'0') tambah, bayar,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, diff_top,id_customer from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT no_invoice,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
        (SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
            FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
            FROM  tbl_book_invoice AS a INNER JOIN 
            mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
            tbl_type AS c ON a.id_type = c.id_type INNER JOIN
            tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
            tbl_master_top AS f ON a.id_top = f.id left join 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_invoice
            where g.no_invoice is null and a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.id_customer = '$id_cus'                                    

            union

            SELECT distinct a.no_inv AS no_invoice, UPPER(b.supplier) AS customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
            FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
            FROM  tbl_invoice_nb AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
            tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
            tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
            tbl_duedate AS h ON a.id = h.id_invoice left join
            saldoawal_ar as g on g.no_invoice = a.no_inv
            where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.customer = '$id_cus'
            union

            select no_invoice, customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1,due_date,shipp from saldoawal_ar where id_customer = '$id_cus' and no_invoice not like '%DN/%') inv LEFT JOIN
        

        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        

        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a ) a GROUP BY a.id_customer,shipp");
return $hasil->result_array();
}
}



function cari_summary_dn($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {

     $hasil = $this->db->query("SELECT id_customer,customer, from_curr, IF(from_curr = 'USD',sum(total),0) foreign_curr, sum(COALESCE(eqv_idr,0)) eqv_idr, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging, SUM(ready_due) ready_due, SUM(jml_bln1) jml_bln1, SUM(jml_bln2) jml_bln2, SUM(jml_bln3) jml_bln3, SUM(jml_bln4) jml_bln4, SUM(jml_bln5) jml_bln5, SUM(jml_bln6) jml_bln6,SUM(tot_aging2) tot_aging2 from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, total, eqv_idr, IF(diff_top <= 0,eqv_idr,0) not_due, IF(diff_top > 0 AND diff_top <= 30,eqv_idr,0) amt_aging_1, IF(diff_top > 30 AND diff_top <= 60,eqv_idr,0) amt_aging_2, IF(diff_top > 60 AND diff_top <= 90,eqv_idr,0) amt_aging_3, IF(diff_top > 90 AND diff_top <= 120,eqv_idr,0) amt_aging_4, IF(diff_top > 120 AND diff_top <= 180,eqv_idr,0) amt_aging_5, IF(diff_top > 180 AND diff_top <= 360,eqv_idr,0) amt_aging_6, IF(diff_top > 360,eqv_idr,0) amt_aging_7,eqv_idr tot_aging,IF(duedate <= '$dt_sampai_alk',eqv_idr,0) ready_due, IF(jml_bln1 > 0 AND duedate > '$dt_sampai_alk',eqv_idr,0) jml_bln1, IF(jml_bln2 > 0,eqv_idr,0) jml_bln2, IF(jml_bln3 > 0,eqv_idr,0) jml_bln3, IF(jml_bln4 > 0,eqv_idr,0) jml_bln4, IF(jml_bln5 > 0,eqv_idr,0) jml_bln5, IF(jml_bln6 > 0,eqv_idr,0) jml_bln6, eqv_idr tot_aging2, id_customer from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, ((sal_awal + tambah) - bayar) total, (if(((sal_awal + tambah) - bayar) >= 0.2,((sal_awal + tambah) - bayar),0) * rate) eqv_idr,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6,diff_top,id_customer  from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, IF(from_curr = 'USD',rate,'1') rate, IF(inv_date >= '$dt_sampai_alk','0',(COALESCE(amount1,0)) - COALESCE(bayar2,0)) sal_awal, IF(inv_date >= '$dt_sampai_alk',(COALESCE(amount1,0)) - COALESCE(bayar2,0),'0') tambah, bayar,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, diff_top,id_customer from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and '$dt_sampai_alk'
            union

            select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,supplier from tbl_debitnote_det where supplier != '-' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a) a) a) a ) a GROUP BY a.id_customer,from_curr
");

return $hasil->result_array();
} else {
    $hasil = $this->db->query("SELECT id_customer,customer, from_curr, IF(from_curr = 'USD',sum(total),0) foreign_curr, sum(COALESCE(eqv_idr,0)) eqv_idr, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging, SUM(ready_due) ready_due, SUM(jml_bln1) jml_bln1, SUM(jml_bln2) jml_bln2, SUM(jml_bln3) jml_bln3, SUM(jml_bln4) jml_bln4, SUM(jml_bln5) jml_bln5, SUM(jml_bln6) jml_bln6,SUM(tot_aging2) tot_aging2 from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, total, eqv_idr, IF(diff_top <= 0,eqv_idr,0) not_due, IF(diff_top > 0 AND diff_top <= 30,eqv_idr,0) amt_aging_1, IF(diff_top > 30 AND diff_top <= 60,eqv_idr,0) amt_aging_2, IF(diff_top > 60 AND diff_top <= 90,eqv_idr,0) amt_aging_3, IF(diff_top > 90 AND diff_top <= 120,eqv_idr,0) amt_aging_4, IF(diff_top > 120 AND diff_top <= 180,eqv_idr,0) amt_aging_5, IF(diff_top > 180 AND diff_top <= 360,eqv_idr,0) amt_aging_6, IF(diff_top > 360,eqv_idr,0) amt_aging_7,eqv_idr tot_aging,IF(duedate <= '$dt_sampai_alk',eqv_idr,0) ready_due, IF(jml_bln1 > 0 AND duedate > '$dt_sampai_alk',eqv_idr,0) jml_bln1, IF(jml_bln2 > 0,eqv_idr,0) jml_bln2, IF(jml_bln3 > 0,eqv_idr,0) jml_bln3, IF(jml_bln4 > 0,eqv_idr,0) jml_bln4, IF(jml_bln5 > 0,eqv_idr,0) jml_bln5, IF(jml_bln6 > 0,eqv_idr,0) jml_bln6, eqv_idr tot_aging2, id_customer from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, ((sal_awal + tambah) - bayar) total, (if(((sal_awal + tambah) - bayar) >= 0.1,((sal_awal + tambah) - bayar),0) * rate) eqv_idr,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6,diff_top,id_customer  from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, IF(from_curr = 'USD',rate,'1') rate, IF(inv_date >= '$dt_sampai_alk','0',(COALESCE(amount1,0)) - COALESCE(bayar2,0)) sal_awal, IF(inv_date >= '$dt_sampai_alk',(COALESCE(amount1,0)) - COALESCE(bayar2,0),'0') tambah, bayar,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, diff_top,id_customer from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and '$dt_sampai_alk' and a.customer = '$id_cus'
            union

            select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,supplier from tbl_debitnote_det where supplier != '-' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a) a) a) a ) a GROUP BY a.id_customer,from_curr");
return $hasil->result_array();
}
}



function cari_summary_all($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {

     $hasil = $this->db->query("(SELECT shipp, id_customer, customer, curr, IF(curr = 'USD',sum(total),0) foreign_curr, sum(eqv_idr) eqv_idr , SUM(amt_aging_0) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging , SUM(readydue) ready_due, SUM(hasil_bln1) jml_bln1, SUM(hasil_bln2) jml_bln2, SUM(hasil_bln3) jml_bln3, SUM(hasil_bln4) jml_bln4, SUM(hasil_bln5) jml_bln5, SUM(hasil_bln6) jml_bln6,SUM(tot_jatem) tot_aging2 from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = 'IDR', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) > '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) <= '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging
        from (select a.*, ((sal_awl + tambah) - bayar) total, ROUND(IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))),2) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= '$dt_dari_alk',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$dt_dari_alk',COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
        (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAG'
        UNION
        SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAK'
        UNION
        SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
        FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
        FROM  tbl_invoice_nb AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
        tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
        tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
        tbl_duedate AS h ON a.id = h.id_invoice left join
        saldoawal_ar as g on g.no_invoice = a.no_inv
        where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk'
        union                                                                     
        select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a GROUP BY id_customer,shipp) 

        UNION (SELECT '',id_customer,customer, from_curr, IF(from_curr = 'USD',sum(total),0) foreign_curr, sum(COALESCE(eqv_idr,0)) eqv_idr, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging, SUM(ready_due) ready_due, SUM(jml_bln1) jml_bln1, SUM(jml_bln2) jml_bln2, SUM(jml_bln3) jml_bln3, SUM(jml_bln4) jml_bln4, SUM(jml_bln5) jml_bln5, SUM(jml_bln6) jml_bln6,SUM(tot_aging2) tot_aging2 from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, total, eqv_idr, IF(diff_top <= 0,eqv_idr,0) not_due, IF(diff_top > 0 AND diff_top <= 30,eqv_idr,0) amt_aging_1, IF(diff_top > 30 AND diff_top <= 60,eqv_idr,0) amt_aging_2, IF(diff_top > 60 AND diff_top <= 90,eqv_idr,0) amt_aging_3, IF(diff_top > 90 AND diff_top <= 120,eqv_idr,0) amt_aging_4, IF(diff_top > 120 AND diff_top <= 180,eqv_idr,0) amt_aging_5, IF(diff_top > 180 AND diff_top <= 360,eqv_idr,0) amt_aging_6, IF(diff_top > 360,eqv_idr,0) amt_aging_7,eqv_idr tot_aging,IF(duedate <= '$dt_sampai_alk',eqv_idr,0) ready_due, IF(jml_bln1 > 0 AND duedate > '$dt_sampai_alk',eqv_idr,0) jml_bln1, IF(jml_bln2 > 0,eqv_idr,0) jml_bln2, IF(jml_bln3 > 0,eqv_idr,0) jml_bln3, IF(jml_bln4 > 0,eqv_idr,0) jml_bln4, IF(jml_bln5 > 0,eqv_idr,0) jml_bln5, IF(jml_bln6 > 0,eqv_idr,0) jml_bln6, eqv_idr tot_aging2, id_customer from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, ((sal_awal + tambah) - bayar) total, (((sal_awal + tambah) - bayar) * rate) eqv_idr,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6,diff_top,id_customer  from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, IF(from_curr = 'USD',rate,'1') rate, IF(inv_date >= '$dt_sampai_alk','0',(COALESCE(amount1,0)) - COALESCE(bayar2,0)) sal_awal, IF(inv_date >= '$dt_sampai_alk',(COALESCE(amount1,0)) - COALESCE(bayar2,0),'0') tambah, bayar,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, diff_top,id_customer from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due  from 
        (
        SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
        FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 0)) AS amount1,a.due_date duedate
        FROM  tbl_debitnote_h AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier left join
        saldoawal_ar as g on g.no_invoice = a.no_dn
        where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and '$dt_sampai_alk'
        union
        
        select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
        ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,supplier from tbl_debitnote_det where supplier != '-' GROUP BY no_dn
        ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a) a) a) a ) a GROUP BY a.id_customer,from_curr)
        ");

return $hasil->result_array();
} else {
    $hasil = $this->db->query("(SELECT shipp, id_customer, customer, curr, IF(curr = 'USD',sum(total),0) foreign_curr, sum(eqv_idr) eqv_idr , SUM(amt_aging_0) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging , SUM(readydue) ready_due, SUM(hasil_bln1) jml_bln1, SUM(hasil_bln2) jml_bln2, SUM(hasil_bln3) jml_bln3, SUM(hasil_bln4) jml_bln4, SUM(hasil_bln5) jml_bln5, SUM(hasil_bln6) jml_bln6,SUM(tot_jatem) tot_aging2 from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = 'IDR', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) > '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) <= '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging
        from (select a.*, ((sal_awl + tambah) - bayar) total, ROUND(IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))),2) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= '$dt_dari_alk',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$dt_dari_alk',COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
        (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAG'
        UNION
        SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAK'
        UNION
        SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
        FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
        FROM  tbl_invoice_nb AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
        tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
        tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
        tbl_duedate AS h ON a.id = h.id_invoice left join
        saldoawal_ar as g on g.no_invoice = a.no_inv
        where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk'
        union                                                                     
        select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a WHERE id_customer = '$id_cus' GROUP BY id_customer,shipp) 

        UNION (SELECT '',id_customer,customer, from_curr, IF(from_curr = 'USD',sum(total),0) foreign_curr, sum(COALESCE(eqv_idr,0)) eqv_idr, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging, SUM(ready_due) ready_due, SUM(jml_bln1) jml_bln1, SUM(jml_bln2) jml_bln2, SUM(jml_bln3) jml_bln3, SUM(jml_bln4) jml_bln4, SUM(jml_bln5) jml_bln5, SUM(jml_bln6) jml_bln6,SUM(tot_aging2) tot_aging2 from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, total, eqv_idr, IF(diff_top <= 0,eqv_idr,0) not_due, IF(diff_top > 0 AND diff_top <= 30,eqv_idr,0) amt_aging_1, IF(diff_top > 30 AND diff_top <= 60,eqv_idr,0) amt_aging_2, IF(diff_top > 60 AND diff_top <= 90,eqv_idr,0) amt_aging_3, IF(diff_top > 90 AND diff_top <= 120,eqv_idr,0) amt_aging_4, IF(diff_top > 120 AND diff_top <= 180,eqv_idr,0) amt_aging_5, IF(diff_top > 180 AND diff_top <= 360,eqv_idr,0) amt_aging_6, IF(diff_top > 360,eqv_idr,0) amt_aging_7,eqv_idr tot_aging,IF(duedate <= '$dt_sampai_alk',eqv_idr,0) ready_due, IF(jml_bln1 > 0 AND duedate > '$dt_sampai_alk',eqv_idr,0) jml_bln1, IF(jml_bln2 > 0,eqv_idr,0) jml_bln2, IF(jml_bln3 > 0,eqv_idr,0) jml_bln3, IF(jml_bln4 > 0,eqv_idr,0) jml_bln4, IF(jml_bln5 > 0,eqv_idr,0) jml_bln5, IF(jml_bln6 > 0,eqv_idr,0) jml_bln6, eqv_idr tot_aging2, id_customer from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, rate, sal_awal,tambah,bayar, ((sal_awal + tambah) - bayar) total, (((sal_awal + tambah) - bayar) * rate) eqv_idr,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6,diff_top,id_customer  from (SELECT customer, no_invoice, inv_date,  duedate, top, from_curr, IF(from_curr = 'USD',rate,'1') rate, IF(inv_date >= '$dt_sampai_alk','0',(COALESCE(amount1,0)) - COALESCE(bayar2,0)) sal_awal, IF(inv_date >= '$dt_sampai_alk',(COALESCE(amount1,0)) - COALESCE(bayar2,0),'0') tambah, bayar,ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, diff_top,id_customer from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due  from 
        (
        SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
        FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 0)) AS amount1,a.due_date duedate
        FROM  tbl_debitnote_h AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier left join
        saldoawal_ar as g on g.no_invoice = a.no_dn
        where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and '$dt_sampai_alk' and a.customer = '$id_cus'
        union
        
        select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
        ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,supplier from tbl_debitnote_det where supplier != '-' GROUP BY no_dn
        ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a) a) a) a ) a GROUP BY a.id_customer,from_curr)");
return $hasil->result_array();
}
}

//telah dibagi
function cari_sls_ytd_inv($filter)
{
    if ($filter == 'NAG') {
       $where = "and a.profit_center = 'NAG'";
       $query = $this->db->query("SELECT sum(eqv_idr) sls_ytd_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date
           UNION ALL
           select a.customer id_customer,c.Supplier customer,a.no_inv no_invoice,a.inv_date sj_date,a.type id_type,'IDR' curr, 1 rate, total, total eqv_idr from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE()) a");
   }elseif ($filter == 'NAK') {
    $where = "and a.profit_center = 'NAK'";
    $query = $this->db->query("SELECT sum(eqv_idr) sls_ytd_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date) a");
}else{
    $query = $this->db->query(" SELECT sum(eqv_idr) sls_ytd_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAG' and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date
        UNION
        select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAK' and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date
        UNION ALL
        select a.customer id_customer,c.Supplier customer,a.no_inv no_invoice,a.inv_date sj_date,a.type id_type,'IDR' curr, 1 rate, total, total eqv_idr from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE()) a");
}

foreach ($query->result() as $data) {
    $hasil = ($data->sls_ytd_inv);
}

return $hasil;
}


function cari_sls_cm_inv($filter)
{

    if ($filter == 'NAG') {
     $where = "and a.profit_center = 'NAG'";
     $query = $this->db->query("SELECT sum(eqv_idr) sls_cm_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) 
        UNION 
        select a.customer id_customer,a.status,a.id,c.Supplier customer,a.no_inv no_invoice,a.inv_date sj_date,a.type id_type,'IDR' curr,total from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date) a");
 }elseif ($filter == 'NAK') {
    $where = "and a.profit_center = 'NAK'";
    $query = $this->db->query("SELECT sum(eqv_idr) sls_cm_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date) a");
}else{
    $where = "";
    $query = $this->db->query("
        SELECT sum(eqv_idr) sls_cm_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAK' and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date
            UNION
            select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAG' and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) 
                UNION 
                select a.customer id_customer,a.status,a.id,c.Supplier customer,a.no_inv no_invoice,a.inv_date sj_date,a.type id_type,'IDR' curr,total from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date) a");
}
        // $query = $this->db->query("SELECT sum(eqv_idr) sls_cm_inv from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date) a");


foreach ($query->result() as $data) {
    $hasil = ($data->sls_cm_inv);
}

return $hasil;
}

function cari_sls_no_inv($filter)
{
    if ($filter == 'NAG') {
        $where = "and profit_center = 'NAG'";
    }elseif ($filter == 'NAK') {
        $where = "and profit_center = 'NAK'";
    }else{
        $where = "";
    }

    $query = $this->db->query("SELECT sum(total) sales_no_inv from tbl_data_dsb_ar where jenis_data = 'sales_no_inv' $where");

    foreach ($query->result() as $data) {
        $hasil = ($data->sales_no_inv);
        $hasil2 = 0;
        if ($query->num_rows() > 0) {
            return $hasil;
        }else{
            return $hasil2;
        }
    }

    return $hasil;
}

function cari_sls_cm_no_inv($filter)
{
    if ($filter == 'NAG') {
        $where = "and profit_center = 'NAG'";
    }elseif ($filter == 'NAK') {
        $where = "and profit_center = 'NAK'";
    }else{
        $where = "";
    }

    $query = $this->db->query("SELECT sum(total) sales_cm_no_inv from tbl_data_dsb_ar where jenis_data = 'sales_cm_no_inv' $where");

    foreach ($query->result() as $data) {
        $hasil = ($data->sales_cm_no_inv);
    }

    return $hasil;
}

function cari_ar_eqvidr($filter)
{
    if ($filter == 'NAG') {
        $query = $this->db->query("SELECT eqv_idr ar_eqvidr from tbl_data_sum_ar2");
    }elseif ($filter == 'NAK') {
        $query = $this->db->query("SELECT eqv_idr ar_eqvidr from tbl_data_sum_ar_knitting");
    }else{
        $query = $this->db->query("SELECT sum(ar_eqvidr) ar_eqvidr from (SELECT eqv_idr ar_eqvidr from tbl_data_sum_ar_knitting UNION SELECT eqv_idr ar_eqvidr from tbl_data_sum_ar2) a");
    }

    foreach ($query->result() as $data) {
        $hasil = ($data->ar_eqvidr);
    }

    return $hasil;
}


function cari_ready_due($filter)
{
    if ($filter == 'NAG') {
        $query = $this->db->query("SELECT ready_due from tbl_data_sum_ar2");
    }elseif ($filter == 'NAK') {
        $query = $this->db->query("SELECT ready_due from tbl_data_sum_ar_knitting");
    }else{
        $query = $this->db->query("SELECT sum(ready_due) ready_due from (SELECT ready_due from tbl_data_sum_ar_knitting UNION SELECT ready_due from tbl_data_sum_ar2) a");
    }

    foreach ($query->result() as $data) {
        $hasil = ($data->ready_due);
    }

    return $hasil;
}


function cari_filter_ar()
{
    $hasil = $this->db->query("SELECT DISTINCT name_fil,val_fil FROM tbl_fil_dsb_ar WHERE status = 'dsb1' ");
    return $hasil->result_array();
}

function cari_bulan_ar()
{
    $hasil = $this->db->query("SELECT bulan_text,nama_bulan from dim_date where tahun = YEAR(CURDATE()) GROUP BY bulan_text ");
    return $hasil->result_array();
}

function cari_tahun_ar()
{
    $hasil = $this->db->query("SELECT tahun from dim_date where tahun >= '2023' GROUP BY tahun ");
    return $hasil->result_array();
}

function cari_top_5_sales_name($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $tahun_esc = $this->db->escape(date('Y') . '-%');
    $query = $this->db->query("
        SELECT GROUP_CONCAT(concat('''',customer,'''')) customer
        FROM (
            SELECT customer, ROUND(SUM(total),2) eqv_idr
            FROM ar_dashboard
            WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode LIKE $tahun_esc
            GROUP BY customer
            ORDER BY eqv_idr DESC
            LIMIT 5
        ) a
    ");

    foreach ($query->result() as $data) {
        $hasil = ($data->customer);
    }

    return $hasil;
}

function cari_top_5_sales_val($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $tahun_esc = $this->db->escape(date('Y') . '-%');
    $query = $this->db->query("
        SELECT GROUP_CONCAT(eqv_idr) eqv_idr
        FROM (
            SELECT customer, ROUND(SUM(total),2) eqv_idr
            FROM ar_dashboard
            WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode LIKE $tahun_esc
            GROUP BY customer
            ORDER BY eqv_idr DESC
            LIMIT 5
        ) a
    ");

    foreach ($query->result() as $data) {
        $hasil = ($data->eqv_idr);
    }

    return $hasil;
}


// ar_dashboard.periode format 'YYYY-MM' (mis. '2026-01')
function cari_top_5_sales_namefil($bulan,$tahun,$filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $periode_esc = $this->db->escape($tahun . '-' . $bulan);
    $query = $this->db->query("
        SELECT GROUP_CONCAT(concat('''',customer,'''')) customer
        FROM (
            SELECT customer, ROUND(SUM(total),2) eqv_idr
            FROM ar_dashboard
            WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode = $periode_esc
            GROUP BY customer
            ORDER BY eqv_idr DESC
            LIMIT 5
        ) a
    ");

    foreach ($query->result() as $data) {
        $hasil = ($data->customer);
    }

    return $hasil;
}

// ar_dashboard.periode format 'YYYY-MM' (mis. '2026-01')
function cari_top_5_sales_valfil($bulan,$tahun, $filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $periode_esc = $this->db->escape($tahun . '-' . $bulan);
    $query = $this->db->query("
        SELECT GROUP_CONCAT(eqv_idr) eqv_idr
        FROM (
            SELECT customer, ROUND(SUM(total),2) eqv_idr
            FROM ar_dashboard
            WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode = $periode_esc
            GROUP BY customer
            ORDER BY eqv_idr DESC
            LIMIT 5
        ) a
    ");

    foreach ($query->result() as $data) {
        $hasil = ($data->eqv_idr);
    }

    return $hasil;
}

function cari_pred_week1()
{
    $query = $this->db->query("SELECT week1 eqv_idr from tbl_data_ar_pred");
    foreach ($query->result() as $data) {
        $hasil = ($data->eqv_idr);
    }

    return $hasil;
}

function cari_pred_week2()
{
    $query = $this->db->query("SELECT week2 eqv_idr from tbl_data_ar_pred");
    foreach ($query->result() as $data) {
        $hasil = ($data->eqv_idr);
    }

    return $hasil;
}

function cari_pred_week3()
{
    $query = $this->db->query("SELECT week3 eqv_idr from tbl_data_ar_pred");
    foreach ($query->result() as $data) {
        $hasil = ($data->eqv_idr);
    }

    return $hasil;
}

function cari_pred_week4()
{
    $query = $this->db->query("SELECT week4 eqv_idr from tbl_data_ar_pred");
    foreach ($query->result() as $data) {
        $hasil = ($data->eqv_idr);
    }

    return $hasil;
}


// function cari_sj_noncom($dt_dari_sj, $dt_sampai_sj)
// {

//     $db_nag = $this->load->database('db_nag', TRUE);
//     $db_pgsql = $this->load->database('db_pgsql', TRUE);
//     $hasil  = [];

//     $hasil = $db_nag->query("SELECT *,IF(curr = 'USD',rate,1) rates, round((total_price * IF(curr = 'USD',rate,1)),2) ttl_price, FORMAT(round((total_price * IF(curr = 'USD',rate,1)),2),2) total_price2 from (SELECT a.so_date, c.id, jns_so,if(f.area = 'I','Export','Local') area,f.supplier,f.id_supplier,a.so_no AS no_so, c.bppbno AS sj, c.bppbdate, c.bppbno_int AS shipping_number, d.kpno AS ws,  
//         d.styleno, e.product_group, e.product_item, b.color, b.size,  
//         c.curr, c.unit AS uom, c.qty, format(Round(b.price,4),2) AS unit_price,  
//         ROUND(c.qty * Round(b.price,4), 4) AS total_price,  b.id_so, c.id AS id_bppb,if(c.grade = 'GRADE A','A','B') as grade,c.not_sales , CONCAT(c.qty,' ',c.unit) qty_pcs, format(ROUND(c.qty * Round(b.price,4), 4),2) total, c.invno
//         FROM so AS a INNER JOIN 
//         so_det AS b ON a.id = b.id_so INNER JOIN 
//         bppb AS c ON b.id = c.id_so_det INNER JOIN 
//         act_costing AS d ON a.id_cost = d.id INNER JOIN 
//         masterproduct AS e ON d.id_product = e.id INNER JOIN
//         mastersupplier f on f.Id_Supplier = c.id_supplier
//         WHERE c.not_sales is null and c.id_supplier not in ('1038','1384') AND (ISNULL(c.stat_inv) OR c.stat_inv = '' or c.stat_inv='0') and c.confirm = 'Y' and c.cancel = 'N' and LEFT(c.bppbno_int,2) = 'FG' and c.bppbdate BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj') a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.bppbdate");

//     $hasil = $db_pgsql->query("SELECT * from (SELECT f.so_date, a.id, f.jenis_order jns_so, f.tipe_order_import_export area, mk.nama_konsumen, mk.kode_konsumen, kode_so no_so, kode_out sj, tgl_pengeluaran bppbdate, kode_out shipping_number, '-' ws, lab_dip styleno, '-' product_group, nama_kain product_item, warna color, '-' size,  currency curr, g.nama_unit uom, qty_meter qty, Round(coalesce(harga_shipment,0),4) AS unit_price, ROUND(qty_meter * Round(coalesce(harga_shipment,0),4), 4) AS total_price, a.no_so id_so, a.id AS id_bppb, 'A' grade, '' not_sales, CONCAT(ROUND(qty_meter,2),' ',g.nama_unit) qty_pcs, TO_CHAR(ROUND(qty_meter * ROUND(COALESCE(harga_shipment,0),4), 2), 'FM999,999,999,990.00') AS total, '-' invno from official_out_h a 
//         inner join official_out_barcode b on b.id_official = a.id 
//         inner join master_kain c on c.id = b.kain_id 
//         LEFT JOIN master_kain_detail d on d.id = b.detail_kain_id 
//         INNER JOIN detail_so e on e.id = b.detail_so_id 
//         INNER JOIN sales_orders f on f.id = e.sales_order_id 
//         left join master_unit g on g.id = e.id_unit_sales_order_shipment 
//         left join master_unit h on h.id = e.id_unit_sales_order
//         INNER JOIN master_konsumen mk on mk.id = f.konsumen_id
//         where a.status_inv is null and a.tipe_pengeluaran IN ('Penjualan', 'Pengiriman Retur perbaikan ke Subkontraktor Jasa') and tgl_pengeluaran BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj' ORDER BY kode_out asc) a");

//     return $hasil->result_array();
// }


/**
 * Baris SJ GG/OUT (greige) yang belum di-invoice, untuk laporan "SJ not yet
 * invoice". Kolomnya dibuat sama persis dengan baris OFC/OUT di
 * cari_sj_noncom(), supaya perhitungan kurs dan tampilannya seragam.
 *
 * Diringkas per SJ + ITEM + harga, bukan per barcode: satu pengiriman greige
 * isinya puluhan ROLL dan tiap roll satu barcode, jadi kalau dibiarkan per
 * barcode satu SJ saja memenuhi berlembar-lembar laporan padahal itu-itu juga
 * (lihat GG/OUT/1026/00017). Qty rollnya dijumlahkan; kain yang berbeda tetap
 * jadi baris sendiri.
 */
private function sj_noncom_greige($dt_dari_sj, $dt_sampai_sj)
{
    $db_pgsql = $this->load->database('db_pgsql', TRUE);

    $qty   = 'SUM(x.qty)';
    $harga = 'ROUND(MAX(x.harga), 4)';
    $nilai = "ROUND(SUM(x.qty) * ROUND(MAX(x.harga), 4), 4)";

    return $db_pgsql->query("SELECT MAX(x.so_date) AS so_date, MAX(x.id) AS id,
               MAX(x.jns_so) AS jns_so, MAX(x.area) AS area,
               MAX(x.supplier) AS supplier, MAX(x.id_supplier) AS id_supplier,
               MAX(x.no_so) AS no_so, x.sj, MAX(x.bppbdate) AS bppbdate,
               MAX(x.shipping_number) AS shipping_number,
               '-' AS ws, '-' AS styleno, '-' AS product_group,
               MAX(x.product_item) AS product_item, '-' AS color, '-' AS size,
               MAX(x.curr) AS curr,
               MAX(x.uom) AS uom, $qty AS qty,
               $harga AS unit_price,
               $nilai AS total_price,
               MAX(x.id_so) AS id_so, MAX(x.id_bppb) AS id_bppb,
               'A' AS grade, '' AS not_sales,
               CONCAT(ROUND($qty, 2), ' ', MAX(x.uom)) AS qty_pcs,
               TO_CHAR(ROUND($nilai, 2), 'FM999,999,999,990.00') AS total,
               '-' AS invno,
               -- Greige harganya cuma satu, jadi nilai kirim = nilai tagih.
               MAX(x.uom) AS uom_ship, $qty AS qty_ship,
               $harga AS unit_price_ship,
               $nilai AS total_price_ship,
               TO_CHAR(ROUND($nilai, 2), 'FM999,999,999,990.00') AS total_ship
          FROM (
            SELECT i.so_date, a.id, i.jenis_order AS jns_so,
                   i.tipe_order_import_export AS area,
                   mk.nama_konsumen AS supplier, mk.kode_konsumen AS id_supplier,
                   i.kode_so AS no_so, a.no_bppb AS sj, a.tgl_bppb AS bppbdate,
                   a.no_bppb AS shipping_number,
                   c.nama_kain AS product_item, i.currency AS curr,
                   b.unit AS uom, b.qty AS qty, COALESCE(e.harga, 0) AS harga,
                   i.id AS id_so, a.id AS id_bppb, b.id_item AS kain_id
              FROM gp_out_greige_h a
        INNER JOIN gp_out_greige_barcode b ON b.out_greige_id = a.id
        INNER JOIN master_kain c ON c.id = b.id_item
        INNER JOIN sales_orders i ON i.kode_so = a.no_so
        " . $this->sambung_greige() . "
             WHERE a.status_inv IS NULL
               AND a.tipe_pengeluaran = 'Penjualan'
               AND a.tgl_bppb BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj'
          ) x
      GROUP BY x.sj, x.kain_id, x.harga
      ORDER BY MIN(x.sj) ASC")->result_array();
}

function cari_sj_noncom($dt_dari_sj, $dt_sampai_sj)
{
    $db_nag = $this->load->database('db_nag', TRUE); // MySQL
    $db_pgsql = $this->load->database('db_pgsql', TRUE); // PostgreSQL

    $rate_rows = $db_nag->query("SELECT tanggal, rate FROM masterrate WHERE tanggal BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj' AND v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal")->result_array();

    $bppb_update = $db_nag->query("SELECT bppbno_int FROM bppb WHERE bppbdate BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj' AND bppbno_int like '%OFC%' and not_sales is not null GROUP BY bppbno_int")->result_array();

    $bppb_list = array_column($bppb_update, 'bppbno_int');

    $rate_map = [];
    foreach ($rate_rows as $row) {
        $rate_map[$row['tanggal']] = $row['rate'];
    }

    $hasil_mysql = $db_nag->query("SELECT *,IF(curr = 'USD',rate,1) rates, round((total_price * IF(curr = 'USD',rate,1)),2) ttl_price, round((total_price_ship * IF(curr = 'USD',rate,1)),2) ttl_price_ship, FORMAT(round((total_price * IF(curr = 'USD',rate,1)),2),2) total_price2, FORMAT(round((total_price * IF(curr = 'USD',rate,1)),2),2) total_price2_ship from (SELECT a.so_date, c.id, jns_so,if(f.area = 'I','Export','Local') area,f.supplier,f.id_supplier,a.so_no AS no_so, c.bppbno AS sj, c.bppbdate, c.bppbno_int AS shipping_number, d.kpno AS ws,  
        d.styleno, e.product_group, e.product_item, b.color, b.size,  
        c.curr, c.unit AS uom, c.qty, format(Round(b.price,4),2) AS unit_price,  
        ROUND(c.qty * Round(b.price,4), 4) AS total_price,  b.id_so, c.id AS id_bppb,if(c.grade = 'GRADE A','A','B') as grade,c.not_sales , CONCAT(c.qty,' ',c.unit) qty_pcs, format(ROUND(c.qty * Round(b.price,4), 4),2) total, c.invno, c.unit AS uom_ship, c.qty qty_ship, format(Round(b.price,4),2) AS unit_price_ship,  
        ROUND(c.qty * Round(b.price,4), 4) AS total_price_ship, format(ROUND(c.qty * Round(b.price,4), 4),2) total_ship
        FROM so AS a INNER JOIN 
        so_det AS b ON a.id = b.id_so INNER JOIN 
        bppb AS c ON b.id = c.id_so_det INNER JOIN 
        act_costing AS d ON a.id_cost = d.id INNER JOIN 
        masterproduct AS e ON d.id_product = e.id INNER JOIN
        mastersupplier f on f.Id_Supplier = c.id_supplier
        WHERE c.not_sales is null AND (c.bppbdate < '2026-08-01' OR (c.bppbdate >= '2026-08-01' AND c.jenis_trans LIKE 'penjualan%')) and c.id_supplier not in ('1038','1384') AND (ISNULL(c.stat_inv) OR c.stat_inv = '' or c.stat_inv='0') and c.confirm = 'Y' and c.cancel = 'N' and LEFT(c.bppbno_int,2) = 'FG' and c.bppbdate BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj') a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.bppbdate")->result_array();

    $hasil_pgsql = $db_pgsql->query("SELECT * from (SELECT f.so_date, a.id, f.jenis_order jns_so, f.tipe_order_import_export area, mk.nama_konsumen supplier, mk.kode_konsumen id_supplier, kode_so no_so, kode_out sj, tgl_pengeluaran bppbdate, kode_out shipping_number, '-' ws, lab_dip styleno, '-' product_group, nama_kain product_item, warna color, '-' size,  currency curr, h.nama_unit uom, qty_netto qty, Round(coalesce(harga,0),4) AS unit_price, ROUND(qty_netto * Round(coalesce(harga,0),4), 4) AS total_price, a.no_so id_so, a.id AS id_bppb, 'A' grade, '' not_sales, CONCAT(ROUND(qty_netto,2),' ',h.nama_unit) qty_pcs, TO_CHAR(ROUND(qty_netto * ROUND(coalesce(harga,0),4), 2), 'FM999,999,999,990.00') AS total, '-' invno, h.nama_unit uom_ship, qty_netto qty_ship, Round(coalesce(harga,0),4) AS unit_price_ship, ROUND(qty_netto * Round(coalesce(harga,0),4), 4) AS total_price_ship, TO_CHAR(ROUND(qty_netto * ROUND(coalesce(harga,0),4), 2), 'FM999,999,999,990.00') AS total_ship from official_out_h a
        inner join official_out_barcode b on b.id_official = a.id 
        inner join master_kain c on c.id = b.kain_id 
        LEFT JOIN master_kain_detail d on d.id = b.detail_kain_id 
        INNER JOIN detail_so e on e.id = b.detail_so_id 
        INNER JOIN sales_orders f on f.id = e.sales_order_id 
        left join master_unit g on g.id = e.id_unit_sales_order_shipment 
        left join master_unit h on h.id = e.id_unit_sales_order
        INNER JOIN master_konsumen mk on mk.id = f.konsumen_id
        where a.status_inv is null and a.tipe_pengeluaran IN ('Penjualan') and tgl_pengeluaran BETWEEN '$dt_dari_sj' AND '$dt_sampai_sj' ORDER BY kode_out asc) a")->result_array();

    // SJ greige (GG/OUT) ikut dilaporkan - sumber SJ knitting sekarang dua
    // tabel. Kolomnya disamakan dengan baris OFC/OUT di atas supaya
    // perhitungan kurs & tampilan di bawah ini tidak perlu tahu bedanya.
    $hasil_pgsql = array_merge($hasil_pgsql,
        $this->sj_noncom_greige($dt_dari_sj, $dt_sampai_sj));

    $hasil_pgsql = array_filter($hasil_pgsql, function($row) use ($bppb_list) {
        return !in_array($row['shipping_number'], $bppb_list);
    });


    foreach ($hasil_pgsql as &$row) {
        $tanggal = $row['bppbdate'];
        $rate = isset($rate_map[$tanggal]) ? $rate_map[$tanggal] : 1;
        $row['rate'] = ($row['curr'] == 'USD') ? $rate : 1;

        $row['ttl_price'] = round($row['total_price'] * $row['rate'], 2);
        $row['total_price2'] = number_format($row['ttl_price'], 2, '.', ',');
        $row['ttl_price_ship'] = round($row['total_price_ship'] * $row['rate'], 2);
        $row['total_price2_ship'] = number_format($row['ttl_price_ship'], 2, '.', ',');
    }

    $hasil = array_merge($hasil_mysql, $hasil_pgsql);

    return $hasil;
}



function update_nofg($id)
{
    $hasil = $this->db->query("UPDATE bppb SET not_sales = 'Y' WHERE bppbno_int = '$id' ");
    return $hasil;
}

function cari_sales_ytd_mtm($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $tahun_esc = $this->db->escape(date('Y') . '-%');

    $query = $this->db->query("
        SELECT GROUP_CONCAT(eqv_idr) eqv_idr
        FROM (
            SELECT a.bulan_text, ROUND(COALESCE(b.total,0),2) eqv_idr
            FROM (SELECT DISTINCT bulan_text FROM dim_date WHERE tahun = YEAR(CURDATE())) a
            LEFT JOIN (
                SELECT RIGHT(periode,2)  bulan, SUM(total) total
                FROM ar_dashboard
                WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode LIKE $tahun_esc
                GROUP BY bulan
            ) b ON b.bulan = a.bulan_text
            ORDER BY a.bulan_text ASC
        ) a
    ");
    if ($query->result()) {
        foreach ($query->result() as $data) {
            $hasil = ($data->eqv_idr);
        }
    } else {
        $hasil = 0;
    }

    return $hasil;
}

function cari_sales_ytd_mtm_bfr()
{
    $query = $this->db->query("SELECT GROUP_CONCAT(eqv_idr) eqv_idr from (SELECT bulan_text,ROUND(COALESCE(eqv_idr,0),2) eqv_idr FROM (select DISTINCT bulan_text from dim_date WHERE tahun = '2023') a left join 
        (SELECT bulan,sum(eqv_idr) eqv_idr FROM(select * from tbl_data_sales_2023 where tahun = '2023') a GROUP BY bulan) b on b.bulan = a.bulan_text ORDER BY a.bulan_text asc) a");
    if ($query->result()) {  
        foreach ($query->result() as $data) {
            $hasil = ($data->eqv_idr);
        }
    } else {
        $hasil = 0;
    }

    return $hasil;
}

function cari_sales_ytd_mtm_pertahun($tahun, $filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $tahun_int  = (int) $tahun;
    $periode_esc = $this->db->escape($tahun . '-%');

    $query = $this->db->query("
        SELECT GROUP_CONCAT(eqv_idr) eqv_idr
        FROM (
            SELECT a.bulan_text, ROUND(COALESCE(b.total,0),2) eqv_idr
            FROM (SELECT DISTINCT bulan_text FROM dim_date WHERE tahun = $tahun_int) a
            LEFT JOIN (
                SELECT RIGHT(periode,2)  bulan, SUM(total) total
                FROM ar_dashboard
                WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode LIKE $periode_esc
                GROUP BY bulan
            ) b ON b.bulan = a.bulan_text
            ORDER BY a.bulan_text ASC
        ) a
    ");
    if ($query->result()) {
        foreach ($query->result() as $data) {
            $hasil = explode(',', $data->eqv_idr);
        }
    } else {
        $hasil = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
    }

    return $hasil;
}

        function cari_sales_ytd_mtm_tahunini($filter)
        {
            $eqv_idr = $this->cari_sales_ytd_mtm($filter);
            return $eqv_idr ? explode(',', $eqv_idr) : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        }

        function cari_overdue_aging($filter)
        {
            if ($filter == 'NAG') {
               $query = $this->db->query("SELECT CONCAT(ROUND(not_due,2),',',ROUND(amt_aging_1,2),',',ROUND(amt_aging_2,2),',',ROUND(amt_aging_3,2),',',ROUND(amt_aging_4,2),',',ROUND(amt_aging_5,2),',',ROUND(amt_aging_6,2),',',ROUND(amt_aging_7,2)) eqv_idr from tbl_data_sum_ar2");
           }elseif ($filter == 'NAK') {
            $query = $this->db->query("SELECT CONCAT(ROUND(not_due,2),',',ROUND(amt_aging_1,2),',',ROUND(amt_aging_2,2),',',ROUND(amt_aging_3,2),',',ROUND(amt_aging_4,2),',',ROUND(amt_aging_5,2),',',ROUND(amt_aging_6,2),',',ROUND(amt_aging_7,2)) eqv_idr from tbl_data_sum_ar_knitting");
        }else{
            $query = $this->db->query("SELECT CONCAT(ROUND(not_due,2),',',ROUND(amt_aging_1,2),',',ROUND(amt_aging_2,2),',',ROUND(amt_aging_3,2),',',ROUND(amt_aging_4,2),',',ROUND(amt_aging_5,2),',',ROUND(amt_aging_6,2),',',ROUND(amt_aging_7,2)) eqv_idr from (select SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7 from (
                select not_due, amt_aging_1, amt_aging_2, amt_aging_3, amt_aging_4, amt_aging_5, amt_aging_6, amt_aging_7 from tbl_data_sum_ar2
                UNION ALL
                select not_due, amt_aging_1, amt_aging_2, amt_aging_3, amt_aging_4, amt_aging_5, amt_aging_6, amt_aging_7 from tbl_data_sum_ar_knitting) a) a");
        }

        if ($query->result()) {  
            foreach ($query->result() as $data) {
                $hasil = ($data->eqv_idr);
            }
        } else {
            $hasil = 0;
        }

        return $hasil;
    }

    function load_prediksi($filter)
    {
        if ($filter == 'NAG') {
           $hasil = $this->db->query("SELECT periode,week1,week2,week3,week4 from tbl_data_ar_pred ");
       }elseif ($filter == 'NAK') {
        $hasil = $this->db->query("SELECT periode,week1,week2,week3,week4 from tbl_data_ar_pred_knitting ");
    }else{
        $hasil = $this->db->query("SELECT periode,SUM(week1) week1,SUM(week2) week2,SUM(week3) week3,SUM(week4) week4 FROM (SELECT id, periode,week1,week2,week3,week4 from tbl_data_ar_pred UNION SELECT id, periode,week1,week2,week3,week4 from tbl_data_ar_pred) a GROUP BY periode ORDER BY id asc");
    }

    return $hasil->result_array();
}

function load_det_overdue($field, $filter)
{

    if ($filter == 'NAG') {
       $hasil = $this->db->query("SELECT customer,$field as data from (select * from tbl_data_overdue_ar) a WHERE $field != 0");
   }elseif ($filter == 'NAK') {
    $hasil = $this->db->query("SELECT customer,$field as data from (select * from tbl_data_overdue_ar_knitting) a WHERE $field != 0");
}else{
    $hasil = $this->db->query("SELECT customer,$field as data from (select id_customer, customer, SUM(not_due) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7 from (
        select id_customer, customer, not_due, amt_aging_1, amt_aging_2, amt_aging_3, amt_aging_4, amt_aging_5, amt_aging_6, amt_aging_7 from tbl_data_overdue_ar
        UNION ALL
        select id_customer, customer, not_due, amt_aging_1, amt_aging_2, amt_aging_3, amt_aging_4, amt_aging_5, amt_aging_6, amt_aging_7 from tbl_data_overdue_ar_knitting) a GROUP BY id_customer) a WHERE $field != 0");
}

return $hasil->result_array();
}


function cari_nm_memo_temp()
{
    $query = $this->db->query("SELECT GROUP_CONCAT(nm_memo) nm_memo from (SELECT DISTINCT nm_memo from tbl_memo_temp) a");
    if ($query->result()) {            
        foreach ($query->result() as $data) {
            $hasil = ($data->nm_memo);
        }
    } else {
        $hasil = '';
    }

    return $hasil;
}

function modal_caridata_slsytd($filter)
{
    if ($filter == 'NAG') {
       $where = "and a.profit_center = 'NAG'";
       $hasil = $this->db->query("SELECT customer, qty,CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',uom) qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total, uom from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty, uom from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total,uom from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer
           INNER JOIN (select id_book_invoice, uom from tbl_invoice_detail where id_book_invoice is not null GROUP BY id_book_invoice) di on di.id_book_invoice = a.id where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN
       (select id_book_invoice,sum(qty) qty from tbl_invoice_detail where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a 
       UNION ALL
       select c.Supplier customer, qty, CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',uom) qty2, total, CONCAT('IDR ',format(total,2)) total2 from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer INNER JOIN (select no_inv, sum(qty) qty, uom from tbl_invoice_nb_detail GROUP BY no_inv) d on d.no_inv = a.no_inv where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE()
       order by qty desc");
   }elseif ($filter == 'NAK') {
    $where = "and a.profit_center = 'NAK'";
    $hasil = $this->db->query("SELECT customer, qty,CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',CONVERT(uom USING utf8mb4)) qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total, uom from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty, uom from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total,uom from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer
        INNER JOIN (select id_book_invoice, uom from tbl_invoice_detail_knitting where id_book_invoice is not null GROUP BY id_book_invoice) di on di.id_book_invoice = a.id where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN
    (select id_book_invoice,sum(qty) qty from tbl_invoice_detail_knitting where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a order by qty desc");
}else{
    $where = "";
    $hasil = $this->db->query("SELECT * from (SELECT customer, qty,CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',uom) qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total, uom from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty, uom from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total,uom from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer
       INNER JOIN (select id_book_invoice, uom from tbl_invoice_detail where id_book_invoice is not null GROUP BY id_book_invoice) di on di.id_book_invoice = a.id where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAG' and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN
    (select id_book_invoice,sum(qty) qty from tbl_invoice_detail where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a order by qty desc) a
    UNION ALL
    select c.Supplier customer, qty, CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',uom) qty2, total, CONCAT('IDR ',format(total,2)) total2 from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer INNER JOIN (select no_inv, sum(qty) qty, uom from tbl_invoice_nb_detail GROUP BY no_inv) d on d.no_inv = a.no_inv where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE()
    UNION
    SELECT customer, qty,CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',CONVERT(uom USING utf8mb4)) qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total, uom from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty, uom from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total,uom from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer
        INNER JOIN (select id_book_invoice, uom from tbl_invoice_detail_knitting where id_book_invoice is not null GROUP BY id_book_invoice) di on di.id_book_invoice = a.id where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAK' and a.sj_date BETWEEN CONCAT(DATE_FORMAT(CURRENT_DATE,'%Y'),'-01-','01') and CURRENT_DATE() ) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN
    (select id_book_invoice,sum(qty) qty from tbl_invoice_detail_knitting where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a order by qty desc");
}

return $hasil->result_array();
}

function modal_caridata_slscm($filter)
{
    if ($filter == 'NAG') {
       $where = "and a.profit_center = 'NAG'";
       $hasil = $this->db->query("SELECT customer, qty,CONCAT(format(qty,0),' PCS') qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN (select id_book_invoice,sum(qty) qty from tbl_invoice_detail where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a 
        UNION ALL
        select c.Supplier customer, qty, CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',uom) qty2, total, CONCAT('IDR ',format(total,2)) total2 from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer INNER JOIN (select no_inv, sum(qty) qty, uom from tbl_invoice_nb_detail GROUP BY no_inv) d on d.no_inv = a.no_inv where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))
        order by qty desc");
   }elseif ($filter == 'NAK') {
    $where = "and a.profit_center = 'NAK'";
    $hasil = $this->db->query("SELECT customer, qty,CONCAT(FORMAT(qty, 0), ' ', CONVERT(uom USING utf8mb4)) qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total,uom from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty, c.uom from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') $where and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN (select id_book_invoice,sum(qty) qty, uom from tbl_invoice_detail_knitting where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a order by qty desc");
}else{
    $hasil = $this->db->query(" SELECT * from (SELECT customer, qty,CONCAT(format(qty,0),' PCS') qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,total from tbl_book_invoice a inner join tbl_invoice_pot b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAG' and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN (select id_book_invoice,sum(qty) qty from tbl_invoice_detail where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a order by qty desc) a
        UNION ALL
        select c.Supplier customer, qty, CONCAT(if(uom='PCS',format(qty,0),format(qty,2)),' ',uom) qty2, total, CONCAT('IDR ',format(total,2)) total2 from tbl_invoice_nb a inner join tbl_invoice_nb_pot b on b.no_inv = a.no_inv inner join mastersupplier c on c.Id_Supplier = a.customer INNER JOIN (select no_inv, sum(qty) qty, uom from tbl_invoice_nb_detail GROUP BY no_inv) d on d.no_inv = a.no_inv where a.type = 'Commercial' and a.status  IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.inv_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))
        UNION
        SELECT customer, qty,CONCAT(FORMAT(qty, 0), ' ', CONVERT(uom USING utf8mb4)) qty2, total, CONCAT('IDR ',format(total,2)) total2 from (SELECT customer,sum(qty) qty, sum(eqv_idr) total,uom from (select id_customer,customer,no_invoice,sj_date,id_type,curr,IF(curr = 'USD',rate,1) rate,total, round((total * IF(curr = 'USD',rate,1)),2) eqv_idr,qty, c.uom from (select a.id_customer,a.status,a.id,c.Supplier customer,a.no_invoice,a.sj_date,a.id_type,a.curr,grand_total total from tbl_book_invoice a inner join tbl_invoice_pot_knitting b on b.id_book_invoice = a.id inner join mastersupplier c on c.Id_Supplier = a.id_customer where a.id_type = '1' and a.status IN ('APPROVED','POST','FIRST APPROVED','SECOND APPROVED') and a.profit_center = 'NAK' and a.sj_date BETWEEN (select min(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) and (select max(tanggal) from dim_date where bulan_text = DATE_FORMAT(CURRENT_DATE,'%m') and tahun = DATE_FORMAT(CURRENT_DATE,'%Y'))) a left JOIN (select tanggal,rate from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) b on b.tanggal = a.sj_date LEFT JOIN (select id_book_invoice,sum(qty) qty, uom from tbl_invoice_detail_knitting where id_book_invoice is not null GROUP BY id_book_invoice) c on c.id_book_invoice = a.id) a GROUP BY customer) a order by qty desc");
}

return $hasil->result_array();
}

function modal_caridata_slsytd2($filter)
{
    if ($filter == 'NAG') {
        $where = "and profit_center = 'NAG'";
    }elseif ($filter == 'NAK') {
        $where = "and profit_center = 'NAK'";
    }else{
        $where = "";
    }

    $hasil = $this->db->query("SELECT * from tbl_data_dsb_ar_modal where jenis_data = 'modal_caridata_slsytd2' $where order by qty desc");

    return $hasil->result_array();
}

function modal_caridata_slsni($filter)
{
    if ($filter == 'NAG') {
        $where = "and profit_center = 'NAG'";
    }elseif ($filter == 'NAK') {
        $where = "and profit_center = 'NAK'";
    }else{
        $where = "";
    }

    $hasil = $this->db->query("SELECT * from tbl_data_dsb_ar_modal where jenis_data = 'modal_caridata_slsni' $where order by qty desc");


    return $hasil->result_array();
}

function modal_caridata_slscm2($filter)
{
    if ($filter == 'NAG') {
        $where = "and profit_center = 'NAG'";
    }elseif ($filter == 'NAK') {
        $where = "and profit_center = 'NAK'";
    }else{
        $where = "";
    }

    $hasil = $this->db->query("SELECT * from tbl_data_dsb_ar_modal where jenis_data = 'modal_caridata_slscm2' $where order by qty desc");

    return $hasil->result_array();

}


function load_det_sales5($customer, $bulan, $filter)
{
    $pc = ($filter === 'NAG' || $filter === 'NAK') ? "= '$filter'" : "IN ('NAG','NAK')";
    $customer_esc  = $this->db->escape($customer);
    // Dropdown bulan cuma berisi bulan tahun berjalan, jadi periode = tahun sekarang + bulan.
    // 'ALL' = year-to-date tahun berjalan (bukan gabungan semua tahun histori).
    $where_periode = ($bulan && $bulan !== 'ALL')
        ? (' AND periode = ' . $this->db->escape(date('Y') . '-' . $bulan))
        : (' AND periode LIKE ' . $this->db->escape(date('Y') . '-%'));

    // profit_center ikut di-GROUP BY (bukan cuma customer) - biar view bisa
    // pecah qty per satuan aslinya (NAG=PCS, NAK=Kilogram) kalau 1 customer
    // sama-sama beli dari 2 profit center, bukan ditumpuk jadi 1 angka qty
    // dengan 1 label satuan yang belum tentu benar buat semuanya.
    $hasil = $this->db->query("
        SELECT customer, profit_center, ROUND(SUM(qty),2) qty, ROUND(SUM(total),2) eqv_idr
        FROM ar_dashboard
        WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND customer = $customer_esc $where_periode
        GROUP BY customer, profit_center
    ");
    return $hasil->result_array();
}

function load_det_motm($bulan, $filter)
{
    $pc = ($filter === 'NAG' || $filter === 'NAK') ? "= '$filter'" : "IN ('NAG','NAK')";
    $periode_esc = $this->db->escape(date('Y') . '-' . $bulan);

    // profit_center ikut di-GROUP BY - sama alasannya seperti load_det_sales5 di atas.
    $hasil = $this->db->query("
        SELECT customer, profit_center, ROUND(SUM(qty),2) qty, ROUND(SUM(total),2) eqv_idr
        FROM ar_dashboard
        WHERE type = 'top_buyer_by_sales_value' AND profit_center $pc AND periode = $periode_esc
        GROUP BY customer, profit_center
        HAVING eqv_idr > 0
        ORDER BY eqv_idr DESC
    ");
    return $hasil->result_array();
}

// Sumbernya ar_dashboard.periode 'YYYY-MM' sekarang mencakup semua tahun,
// jadi load_det_motm2 & load_det_motm2_ (dulu dipisah per tabel tahun) sekarang identik.
function load_det_motm2($bulan, $tahun)
{
    $periode_esc = $this->db->escape($tahun . '-' . $bulan);
    // profit_center ikut di-GROUP BY - sama alasannya seperti load_det_sales5 di atas.
    $hasil = $this->db->query("
        SELECT customer, profit_center, ROUND(SUM(qty),2) qty, ROUND(SUM(total),2) eqv_idr
        FROM ar_dashboard
        WHERE type = 'top_buyer_by_sales_value' AND profit_center IN ('NAG','NAK') AND periode = $periode_esc
        GROUP BY customer, profit_center
        HAVING eqv_idr > 0
        ORDER BY eqv_idr DESC
    ");
    return $hasil->result_array();
}

function load_det_motm2_($bulan, $tahun)
{
    return $this->load_det_motm2($bulan, $tahun);
}

// function load_det_motm2($bulan, $tahun, $filter)
// {
//     if ($filter == 'NAG') {
//         $where = "select * from tbl_data_sales";
//     }elseif ($filter == 'NAK') {
//         $where = "select * from tbl_data_sales_knitting";
//     }else{
//         $where = "select * from tbl_data_sales UNION select * from tbl_data_sales_knitting";
//     }

//         //
//     $hasil = $this->db->query("SELECT bulan,customer,sum(qty) qty,sum(eqv_idr) eqv_idr FROM(select * from ($where) a where tahun = DATE_FORMAT(CURRENT_DATE,'%Y')) a where bulan = '$bulan' and eqv_idr > 0 GROUP BY customer order by eqv_idr desc  ");
//     return $hasil->result_array();
// }

// function load_det_motm2_($bulan, $tahun)
// {
//     // if ($filter == 'NAG') {
//     //     $where = "select * from tbl_data_sales_$";
//     // }elseif ($filter == 'NAK') {
//     //     $where = "select * from tbl_data_sales_knitting_$";
//     // }else{
//     //     $where = "select * from tbl_data_sales_$ UNION select * from tbl_data_sales_knitting_$";
//     // }

//         //
//     $hasil = $this->db->query("SELECT bulan,customer,sum(qty) qty,sum(eqv_idr) eqv_idr FROM(select * from tbl_data_sales_$ a tahun where tahun = '$tahun') a where bulan = '$bulan' and eqv_idr > 0 GROUP BY customer order by eqv_idr desc  ");
//     return $hasil->result_array();
// }

function load_det_motm_bfr($bulan)
{

        //
    $hasil = $this->db->query("SELECT bulan,customer,sum(qty) qty,sum(eqv_idr) eqv_idr FROM(select * from tbl_data_sales_2023 where tahun = '2023') a where bulan = '$bulan' and eqv_idr > 0 GROUP BY customer order by eqv_idr desc  ");
    return $hasil->result_array();
}

function cari_no_req()
{
    $hasil = $this->db->query("SELECT id,no_req from req_dn_h where status = 'Post' and no_dn is null");
    return $hasil->result_array();
}

function update_req_dn($dn_number, $no_req)
{
    $hasil = $this->db->query("UPDATE req_dn_h set no_dn = '$dn_number',status = 'Processed' WHERE id = '$no_req' ");
    return $hasil;
}

function cari_list_reqdn($nomor_req)
{

             // $hasil = $this->db->query("SELECT attn,a.id,item itemdesc,nama_supp,no_po,CONCAT(sum(qty),' / ',price) header2, CONCAT(no_reff,' / ',seasons) header3, round(SUM(qty * price),2) total,no_bpb from req_dn a INNER JOIN req_dn_h b on b.no_req = a.no_req where b.id IN ('$nomor_req') and b.status != 'Cancel' GROUP BY item,seasons,no_reff,price");

 // SATU BARIS DN = SATU BPB.
 //
 // GROUP BY-nya dulu cuma item,seasons,no_reff,price - beberapa BPB dengan
 // barang & harga yang sama lebur jadi SATU baris. Nomor BPB yang ikut
 // tersimpan (kolom nm_memo di tbl_debitnote_det) cuma salah satunya, dan
 // SELURUH nilainya nempel ke BPB itu saja.
 //
 // Yang membagi per BPB di report ap_dev/module/AP/other_receivable_report.php
 // justru nm_memo itu (dicocokkan ke bpb.bpbno_int), jadi BPB yang lain tidak
 // pernah kebagian nilainya. Mis. RQDN/NAG/1026/01051: dua BPB (06058 & 06484)
 // jadi satu baris 46.980.000, semuanya tercatat atas BPB yang pertama.
 //
 // no_po ikut dipisah karena nomor PO-nya dipajang di barisnya (Header 3) -
 // satu grup yang isinya dua PO cuma bisa menampilkan salah satunya.
 //
 // no_req ikut dipisah karena No Request boleh dipilih lebih dari satu
 // sekaligus; tanpa ini barang & harga yang sama dari dua request ikut lebur,
 // dan nama_supp-nya (dari req_dn_h) jadi tidak tentu ikut request yang mana.
 //
 // MIN(a.id): dipakai JS create_debitnote.php sebagai penanda baris supaya
 // tidak dobel. Dengan MIN nilainya pasti, bukan baris sembarang dalam grup.
 $hasil = $this->db->query("SELECT attn,MIN(a.id) id,item itemdesc,nama_supp,no_po,CONCAT(sum(qty),' / ',price) header2, CONCAT(no_reff,' / ',seasons) header3, round(SUM(qty * price),2) total,no_bpb from req_dn a INNER JOIN req_dn_h b on b.no_req = a.no_req where b.id IN ('$nomor_req') and b.status != 'Cancel' GROUP BY a.no_req,item,seasons,no_reff,price,a.no_bpb,a.no_po ORDER BY a.no_req,item,seasons,no_reff,price,a.no_bpb");

 return $hasil->result_array();

}

function dsb_data_total_ar($filter)
{
    if ($filter == 'NAG') {
        $hasil = $this->db->query("SELECT shipp, customer, curr, ROUND(total,2 ) total, ROUND(total_idr,2 ) total_idr, ROUND(not_due,2 ) not_due, ROUND(ready_due,2 ) ready_due from tbl_data_ar order by shipp,customer asc");
    }elseif ($filter == 'NAK') {
        $hasil = $this->db->query("SELECT shipp, customer, curr, ROUND(total,2 ) total, ROUND(total_idr,2 ) total_idr, ROUND(not_due,2 ) not_due, ROUND(ready_due,2 ) ready_due from tbl_data_ar_knitting order by shipp,customer asc");
    }else{
     $hasil = $this->db->query("SELECT shipp, customer, curr, ROUND(sum(total),2 ) total, ROUND(sum(total_idr),2 ) total_idr, ROUND(sum(not_due),2 ) not_due, ROUND(sum(ready_due),2 ) ready_due from (SELECT shipp, customer, curr, ROUND(total,2 ) total, ROUND(total_idr,2 ) total_idr, ROUND(not_due,2 ) not_due, ROUND(ready_due,2 ) ready_due from tbl_data_ar
        UNION
        SELECT shipp, customer, curr, ROUND(total,2 ) total, ROUND(total_idr,2 ) total_idr, ROUND(not_due,2 ) not_due, ROUND(ready_due,2 ) ready_due from tbl_data_ar_knitting order by shipp,customer asc) a GROUP BY shipp,customer  order by shipp,customer asc"); 
 }

 return $hasil->result_array();
}

// ── ar_dashboard helpers ──────────────────────────────────────────────────────

function dsb_ar_total($type, $col, $filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $q  = $this->db->query("SELECT COALESCE(SUM($col), 0) val FROM ar_dashboard WHERE type = '$type' AND profit_center $pc");
    return $q->row() ? (float)$q->row()->val : 0;
}

// Posisi AR (total_idr, sama kolom yang dipakai kartu "Account Receivable" di
// dashboard depan) di AWAL hari ini - dipakai buat reconciliation "start of
// day -> plus/minus -> now" di Change Log, biar user bisa lihat AR mulai dari
// berapa terus jadi berapa sekarang. Diambil dari snapshot ar_dashboard_log
// paling awal HARI INI; kalau belum ada snapshot hari ini sama sekali (misal
// belum sempat refresh), fallback ke snapshot terakhir SEBELUM hari ini
// (posisi penutupan hari kemarin).
function dsb_ar_start_of_day($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";

    $has_today = $this->db->query("SELECT COUNT(*) cnt FROM ar_dashboard_log WHERE DATE(logged_at) = CURDATE()")->row()->cnt;

    if ($has_today > 0) {
        $q = $this->db->query("
            SELECT COALESCE(SUM(total_idr), 0) val
            FROM ar_dashboard_log
            WHERE type = 'receivable' AND profit_center $pc
              AND logged_at = (SELECT MIN(logged_at) FROM ar_dashboard_log WHERE DATE(logged_at) = CURDATE())
        ");
        return $q->row() ? (float)$q->row()->val : 0;
    }

    $q = $this->db->query("
        SELECT COALESCE(SUM(total_idr), 0) val
        FROM ar_dashboard_log
        WHERE type = 'receivable' AND profit_center $pc
          AND logged_at = (SELECT MAX(logged_at) FROM ar_dashboard_log WHERE DATE(logged_at) < CURDATE())
    ");
    return $q->row() ? (float)$q->row()->val : 0;
}

// Sama seperti dsb_ar_start_of_day, tapi buat kartu "Sales Current Month" di
// dashboard depan (sls_cm_all = sales_cm_invoiced + sales_cm_not_invoiced).
// PENTING: kartu ini pakai kolom `total` (bukan `total_idr`) - beda dengan
// Account Receivable - jadi ikutin persis logika dsb_ar_total yang sudah ada.
function dsb_sales_cm_start_of_day($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";

    $has_today = $this->db->query("SELECT COUNT(*) cnt FROM ar_dashboard_log WHERE DATE(logged_at) = CURDATE()")->row()->cnt;

    if ($has_today > 0) {
        $q = $this->db->query("
            SELECT COALESCE(SUM(total), 0) val
            FROM ar_dashboard_log
            WHERE type IN ('sales_cm_invoiced', 'sales_cm_not_invoiced') AND profit_center $pc
              AND logged_at = (SELECT MIN(logged_at) FROM ar_dashboard_log WHERE DATE(logged_at) = CURDATE())
        ");
        return $q->row() ? (float)$q->row()->val : 0;
    }

    $q = $this->db->query("
        SELECT COALESCE(SUM(total), 0) val
        FROM ar_dashboard_log
        WHERE type IN ('sales_cm_invoiced', 'sales_cm_not_invoiced') AND profit_center $pc
          AND logged_at = (SELECT MAX(logged_at) FROM ar_dashboard_log WHERE DATE(logged_at) < CURDATE())
    ");
    return $q->row() ? (float)$q->row()->val : 0;
}

// Sama seperti dsb_sales_cm_start_of_day, tapi buat kartu "Sales YTD (All)" di
// dashboard depan (sls_ytd_all = sales_ytd_invoiced + sales_ytd_not_invoiced).
function dsb_sales_ytd_start_of_day($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";

    $has_today = $this->db->query("SELECT COUNT(*) cnt FROM ar_dashboard_log WHERE DATE(logged_at) = CURDATE()")->row()->cnt;

    if ($has_today > 0) {
        $q = $this->db->query("
            SELECT COALESCE(SUM(total), 0) val
            FROM ar_dashboard_log
            WHERE type IN ('sales_ytd_invoiced', 'sales_ytd_not_invoiced') AND profit_center $pc
              AND logged_at = (SELECT MIN(logged_at) FROM ar_dashboard_log WHERE DATE(logged_at) = CURDATE())
        ");
        return $q->row() ? (float)$q->row()->val : 0;
    }

    $q = $this->db->query("
        SELECT COALESCE(SUM(total), 0) val
        FROM ar_dashboard_log
        WHERE type IN ('sales_ytd_invoiced', 'sales_ytd_not_invoiced') AND profit_center $pc
          AND logged_at = (SELECT MAX(logged_at) FROM ar_dashboard_log WHERE DATE(logged_at) < CURDATE())
    ");
    return $q->row() ? (float)$q->row()->val : 0;
}

function dsb_ar_detail_sales($type, $filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $q  = $this->db->query("
        SELECT CONVERT(customer USING utf8mb4) customer,
               CONVERT(uom USING utf8mb4) uom,
               SUM(qty) qty,
               CONCAT(FORMAT(SUM(qty), IF(uom='PCS',0,2)), ' ', CONVERT(uom USING utf8mb4)) qty2,
               SUM(total) total,
               CONCAT('IDR ', FORMAT(SUM(total),2)) total2,
               IF(SUM(qty)>0, ROUND(SUM(total)/SUM(qty),2), 0) avg_price
        FROM ar_dashboard
        WHERE type = '$type' AND profit_center $pc
        GROUP BY customer, uom
        ORDER BY total DESC
    ");
    return $q->result_array();
}

function dsb_ar_detail_combined($type1, $type2, $filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $q  = $this->db->query("
        SELECT CONVERT(customer USING utf8mb4) customer,
               CONVERT(uom USING utf8mb4) uom,
               SUM(qty) qty,
               CONCAT(FORMAT(SUM(qty), IF(uom='PCS',0,2)), ' ', CONVERT(uom USING utf8mb4)) qty2,
               SUM(total) total,
               CONCAT('IDR ', FORMAT(SUM(total),2)) total2,
               IF(SUM(qty)>0, ROUND(SUM(total)/SUM(qty),2), 0) avg_price
        FROM ar_dashboard
        WHERE type IN ('$type1','$type2') AND profit_center $pc
        GROUP BY customer, uom
        ORDER BY total DESC
    ");
    return $q->result_array();
}

function dsb_ar_detail_receivable($filter)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $q  = $this->db->query("
        SELECT CONVERT(customer USING utf8mb4) customer,
               CONVERT(shipp USING utf8mb4) shipp,
               CONVERT(curr USING utf8mb4) curr,
               ROUND(SUM(total), 2)           total,
               ROUND(SUM(total_idr), 2)        total_idr,
               ROUND(SUM(total_not_due), 2)    not_due,
               ROUND(SUM(total_ready_due), 2)  ready_due
        FROM ar_dashboard
        WHERE type = 'receivable' AND profit_center $pc
        GROUP BY customer, shipp, curr
        ORDER BY shipp, customer ASC
    ");
    return $q->result_array();
}

function dsb_ar_last_update()
{
    $q = $this->db->query("SELECT MAX(updated_at) updated_at FROM ar_dashboard");
    return $q->row() ? $q->row()->updated_at : null;
}

// ── Notifikasi perubahan yang berpengaruh ke dashboard ──────────────────────
// Sumbernya tbl_log (sudah otomatis dicatat lewat trigger DB tiap ada
// booking/approve/cancel/reverse invoice, alokasi, debit note, dsb).

private function _dashboard_log_activities()
{
    return [
        'Booking invoice', 'Cancel booking invoice',
        'Create invoice', 'Create invoice Manual',
        'Reverse Invoice', 'Reverse Invoice Manual',
        'Create Alokasi', 'Cancel Alokasi', 'Reverse Alokasi',
        'Create Debit Note', 'Reverse Debitnote',
        'Reverse Kwitansi',
    ];
}

private function _dashboard_log_activities_in()
{
    $activities = array_map([$this->db, 'escape'], $this->_dashboard_log_activities());
    return implode(',', $activities);
}

function get_dashboard_activity_log($since_id = 0, $limit = 50)
{
    $since_id = (int) $since_id;
    $limit    = (int) $limit;
    $in       = $this->_dashboard_log_activities_in();

    $q = $this->db->query("
        SELECT id, nama, activity, tanggal_input, doc_number, keterangan
        FROM tbl_log
        WHERE activity IN ($in) AND id > $since_id
        ORDER BY id DESC
        LIMIT $limit
    ");
    return $q->result_array();
}

function count_dashboard_activity_log($since_id = 0)
{
    $since_id = (int) $since_id;
    $in       = $this->_dashboard_log_activities_in();

    $q = $this->db->query("
        SELECT COUNT(*) cnt FROM tbl_log WHERE activity IN ($in) AND id > $since_id
    ");
    return (int) $q->row()->cnt;
}

// Cari di seluruh histori tbl_log (bukan cuma 50 yang lagi ditampilkan di lonceng)
function search_dashboard_activity_log($keyword, $limit = 50)
{
    $in    = $this->_dashboard_log_activities_in();
    $limit = (int) $limit;
    $kw    = $this->db->escape_like_str($keyword);

    $q = $this->db->query("
        SELECT id, nama, activity, tanggal_input, doc_number, keterangan
        FROM tbl_log
        WHERE activity IN ($in)
          AND (activity LIKE '%$kw%' ESCAPE '!' OR doc_number LIKE '%$kw%' ESCAPE '!' OR nama LIKE '%$kw%' ESCAPE '!')
        ORDER BY id DESC
        LIMIT $limit
    ");
    return $q->result_array();
}

function max_dashboard_activity_log_id()
{
    $in = $this->_dashboard_log_activities_in();
    $q  = $this->db->query("SELECT COALESCE(MAX(id),0) mx FROM tbl_log WHERE activity IN ($in)");
    return (int) $q->row()->mx;
}

function dsb_ar_log($filter, $date_from = null, $date_to = null, $limit = 200)
{
    $pc = ($filter === 'ALL') ? "IN ('NAG','NAK')" : "= '$filter'";
    $where_date = '';
    if ($date_from) $where_date .= " AND DATE(logged_at) >= '$date_from'";
    if ($date_to)   $where_date .= " AND DATE(logged_at) <= '$date_to'";
    // Hanya tampilkan log jam 06:00 - 18:00
    $q = $this->db->query("
        SELECT logged_at, profit_center, type,
               ROUND(SUM(qty), 2)              qty,
               ROUND(SUM(total), 2)            total,
               ROUND(SUM(total_idr), 2)        total_idr,
               ROUND(SUM(total_not_due), 2)    total_not_due,
               ROUND(SUM(total_ready_due), 2)  total_ready_due
        FROM ar_dashboard_log
        WHERE profit_center $pc
          AND HOUR(logged_at) >= 6 AND HOUR(logged_at) < 18
          $where_date
        GROUP BY logged_at, profit_center, type
        ORDER BY logged_at DESC, profit_center, type
        LIMIT $limit
    ");
    return $q->result_array();
}

// ── Riwayat perubahan data (tbl_data_change_log) - dikunci hari ini saja ────────

// Cuma baris yang qty/price/total-nya beneran berubah (before != after) yang
// dianggap "perubahan" - baris yang old=new persis (tidak ada delta) di-skip.
function _data_change_actual_filter()
{
    return "
        AND NOT (
            COALESCE(qty_old,0)   = COALESCE(qty_new,0)
            AND COALESCE(price_old,0) = COALESCE(price_new,0)
            AND COALESCE(total_old,0) = COALESCE(total_new,0)
            AND COALESCE(old_value,'') = COALESCE(new_value,'')
        )
    ";
}

// Yang beneran nentuin naik/turunnya AR cuma FG/OUT (bppb) dan Invoice Manual
// (tbl_invoice_nb_detail) - source_table lain (kalau ada sisa dari versi lama)
// tidak ikut kehitung di ringkasan/plus-minus/per-customer.
function _data_change_scope_filter()
{
    return "AND source_table IN ('bppb', 'tbl_invoice_nb_detail')";
}

// Customer dicari lewat 2 jalur beda tergantung source_table: FG/OUT
// (source_table='bppb') lewat so_number -> so -> act_costing -> mastersupplier,
// Invoice Manual (source_table='tbl_invoice_nb_detail') tidak punya so_number
// jadi lewat doc_number -> tbl_invoice_nb.no_inv -> mastersupplier. Dipakai
// bareng dengan _data_change_customer_expr() di bawah.
function _data_change_customer_join($alias = 't')
{
    return "
        LEFT JOIN so s ON s.so_no = $alias.so_number
        LEFT JOIN act_costing ac ON ac.id = s.id_cost
        LEFT JOIN mastersupplier m ON m.Id_Supplier = ac.id_buyer
        LEFT JOIN tbl_invoice_nb inb ON $alias.source_table = 'tbl_invoice_nb_detail' AND inb.no_inv = $alias.doc_number
        LEFT JOIN mastersupplier m2 ON m2.Id_Supplier = inb.customer
    ";
}

function _data_change_customer_expr()
{
    return "COALESCE(m.Supplier, m2.Supplier)";
}

// Tanggal transaksi yang beneran dipakai buat cari rate: bppbdate buat FG/OUT
// (source_table='bppb', dicari lewat ref_number = bppbno_int), inv_date buat
// Invoice Manual (source_table='tbl_invoice_nb_detail', lewat doc_number =
// no_inv). created_at (waktu log ditulis) cuma fallback kalau keduanya tidak
// ketemu - BUKAN tanggal yang seharusnya dipakai buat rate.
function _data_change_business_date_expr($alias = 't')
{
    return "
        COALESCE(
            (SELECT MIN(bp.bppbdate) FROM bppb bp WHERE $alias.source_table = 'bppb' AND bp.bppbno_int = $alias.ref_number),
            (SELECT inv.inv_date FROM tbl_invoice_nb inv WHERE $alias.source_table = 'tbl_invoice_nb_detail' AND inv.no_inv = $alias.doc_number LIMIT 1),
            DATE($alias.created_at)
        )
    ";
}

// Konversi ke IDR: join rate pajak (masterrate, v_codecurr='PAJAK') yang
// paling deket ke tanggal transaksi ASLI-nya (bukan created_at), per currency
// baris itu sendiri. Kalau curr null/'IDR' -> multiplier 1 (dianggap sudah
// IDR). Kalau curr non-IDR tapi rate-nya tidak ketemu -> fallback ke 1 (lebih
// baik tampil apa adanya daripada hilang total dari hitungan).
function _data_change_rate_join($alias = 't')
{
    $business_date = $this->_data_change_business_date_expr($alias);
    return "
        LEFT JOIN masterrate mr ON mr.v_codecurr = 'PAJAK' AND mr.curr = $alias.curr
          AND mr.tanggal = (
              SELECT MAX(m2.tanggal) FROM masterrate m2
              WHERE m2.v_codecurr = 'PAJAK' AND m2.curr = $alias.curr AND m2.tanggal <= ($business_date)
          )
    ";
}

function _data_change_idr_rate_expr($alias = 't')
{
    return "CASE WHEN COALESCE($alias.curr,'IDR') = 'IDR' THEN 1 ELSE COALESCE(mr.rate, 1) END";
}

function get_data_change_log_today($filter, $since = null)
{
    $pc = ($filter === 'ALL' || !$filter) ? "IN ('NAG','NAK')" : "= '" . $this->db->escape_str($filter) . "'";
    $where_since = $since ? " AND t.created_at >= '" . $this->db->escape_str($since) . "'" : "";
    $where_actual = $this->_data_change_actual_filter();
    $scope = $this->_data_change_scope_filter();
    $rate_join = $this->_data_change_rate_join('t');
    $rate_expr = $this->_data_change_idr_rate_expr('t');
    $cust_join = $this->_data_change_customer_join('t');
    $cust_expr = $this->_data_change_customer_expr();
    $q = $this->db->query("
        SELECT t.doc_number, t.ref_number, t.so_number, t.product_item, t.source_table, t.action, t.field_name,
               t.qty_old, t.qty_new, t.price_old, t.price_new, t.total_old, t.total_new, t.old_value, t.new_value,
               t.curr, $rate_expr AS idr_rate,
               (t.price_old * $rate_expr) AS price_old_idr, (t.price_new * $rate_expr) AS price_new_idr,
               (t.total_old * $rate_expr) AS total_old_idr, (t.total_new * $rate_expr) AS total_new_idr,
               t.profit_center, t.created_by, t.created_at,
               $cust_expr AS customer
        FROM tbl_data_change_log t
        $rate_join
        $cust_join
        WHERE DATE(t.created_at) = CURDATE()
          AND t.profit_center $pc
          $where_since
          $where_actual
          $scope
        ORDER BY t.created_at DESC
        LIMIT 500
    ");
    return $q->result_array();
}

function get_data_change_summary_today($filter, $since = null)
{
    $pc = ($filter === 'ALL' || !$filter) ? "IN ('NAG','NAK')" : "= '" . $this->db->escape_str($filter) . "'";
    $where_since = $since ? " AND t.created_at >= '" . $this->db->escape_str($since) . "'" : "";
    $where_actual = $this->_data_change_actual_filter();
    $scope = $this->_data_change_scope_filter();
    $rate_join = $this->_data_change_rate_join('t');
    $rate_expr = $this->_data_change_idr_rate_expr('t');
    // Plus/minus dipecah biar dashboard bisa nunjukin "hari ini nambah berapa,
    // berkurang berapa" terpisah, bukan cuma net-nya doang - semua sudah dalam IDR.
    $q = $this->db->query("
        SELECT COUNT(*) cnt,
               COALESCE(SUM((t.total_new - t.total_old) * $rate_expr), 0) delta_total,
               COALESCE(SUM(t.qty_new - t.qty_old), 0) delta_qty,
               COALESCE(SUM(CASE WHEN (t.total_new - t.total_old) > 0 THEN (t.total_new - t.total_old) * $rate_expr ELSE 0 END), 0) plus_total,
               COALESCE(SUM(CASE WHEN (t.total_new - t.total_old) < 0 THEN (t.total_old - t.total_new) * $rate_expr ELSE 0 END), 0) minus_total,
               COALESCE(SUM(CASE WHEN (t.qty_new - t.qty_old) > 0 THEN (t.qty_new - t.qty_old) ELSE 0 END), 0) plus_qty,
               COALESCE(SUM(CASE WHEN (t.qty_new - t.qty_old) < 0 THEN (t.qty_old - t.qty_new) ELSE 0 END), 0) minus_qty,
               COALESCE(SUM(CASE WHEN (t.total_new - t.total_old) > 0 THEN 1 ELSE 0 END), 0) plus_cnt,
               COALESCE(SUM(CASE WHEN (t.total_new - t.total_old) < 0 THEN 1 ELSE 0 END), 0) minus_cnt
        FROM tbl_data_change_log t
        $rate_join
        WHERE DATE(t.created_at) = CURDATE()
          AND t.profit_center $pc
          $where_since
          $where_actual
          $scope
    ");
    return $q->row_array();
}

// Ringkasan perubahan hari ini per buyer/customer - customer dicari lewat
// so_number (kalau ada) -> so -> act_costing -> mastersupplier, karena
// tbl_data_change_log sendiri tidak nyimpen kolom customer langsung. Semua
// nilai sudah dikonversi ke IDR.
function get_data_change_by_customer_today($filter)
{
    $pc = ($filter === 'ALL' || !$filter) ? "IN ('NAG','NAK')" : "= '" . $this->db->escape_str($filter) . "'";
    $where_actual = $this->_data_change_actual_filter();
    $scope = $this->_data_change_scope_filter();
    $rate_join = $this->_data_change_rate_join('t');
    $rate_expr = $this->_data_change_idr_rate_expr('t');
    $cust_join = $this->_data_change_customer_join('t');
    $cust_expr = $this->_data_change_customer_expr();
    $q = $this->db->query("
        SELECT
            COALESCE($cust_expr, 'Unknown / No SO Match') AS customer,
            COUNT(*) cnt,
            COALESCE(SUM(CASE WHEN (t.total_new - t.total_old) > 0 THEN (t.total_new - t.total_old) * $rate_expr ELSE 0 END), 0) plus_total,
            COALESCE(SUM(CASE WHEN (t.total_new - t.total_old) < 0 THEN (t.total_old - t.total_new) * $rate_expr ELSE 0 END), 0) minus_total,
            COALESCE(SUM((t.total_new - t.total_old) * $rate_expr), 0) net_total
        FROM tbl_data_change_log t
        $rate_join
        $cust_join
        WHERE DATE(t.created_at) = CURDATE()
          AND t.profit_center $pc
          $where_actual
          $scope
        GROUP BY $cust_expr
        ORDER BY SUM(ABS((t.total_new - t.total_old) * $rate_expr)) DESC
        LIMIT 15
    ");
    return $q->result_array();
}

// Ringkasan jumlah transaksi per jenis action (Create Invoice, Cancel Invoice,
// Edit SJ, dst) hari ini - biar dashboard bisa nampilin komposisi perubahan.
function get_data_change_breakdown_today($filter)
{
    $pc = ($filter === 'ALL' || !$filter) ? "IN ('NAG','NAK')" : "= '" . $this->db->escape_str($filter) . "'";
    $where_actual = $this->_data_change_actual_filter();
    $scope = $this->_data_change_scope_filter();
    $rate_join = $this->_data_change_rate_join('t');
    $rate_expr = $this->_data_change_idr_rate_expr('t');
    $q = $this->db->query("
        SELECT t.action, COUNT(*) cnt, COALESCE(SUM((t.total_new - t.total_old) * $rate_expr), 0) delta_total
        FROM tbl_data_change_log t
        $rate_join
        WHERE DATE(t.created_at) = CURDATE()
          AND t.profit_center $pc
          $where_actual
          $scope
        GROUP BY t.action
        ORDER BY cnt DESC
    ");
    return $q->result_array();
}

// ─────────────────────────────────────────────────────────────────────────────

function getTopInvoice($id)
{
    $hasil = $this->db->query("SELECT b.id, b.no_invoice, b.id_customer, b.id_top, a.type, a.top
        FROM tbl_master_top AS a INNER JOIN tbl_book_invoice AS b ON a.id = b.id_top
        WHERE b.id = '$id'");
    return $hasil->row();
}

function update_top_invoice($id, $id_top)
{
    $hasil = $this->db->query("UPDATE tbl_book_invoice SET id_top = '$id_top' WHERE id = '$id' ");
    return $hasil;
}

public function get_invoice_by_id($id) {
    return $this->db->get_where('tbl_book_invoice', ['id' => $id])->row_array();
}

public function get_invoice_pot_by_id($id) {
    return $this->db->get_where('tbl_invoice_pot', ['id_book_invoice' => $id])->row_array();
}

public function get_invoice_det_by_id($id) {
    return $this->db->get_where('tbl_invoice_detail', ['id_book_invoice' => $id])->result_array();
}

function get_tgl_invoice_by_id($id)
{
    $hasil = $this->db->query("select DISTINCT DATE_FORMAT(a.sj_date,'%Y-%m-%d') tgl_inv, DATE_FORMAT(DATE_ADD(a.sj_date, INTERVAL c.top DAY), '%Y-%m-%d') due_date from tbl_invoice_detail a INNER JOIN tbl_book_invoice b on b.id = a.id_book_invoice INNER JOIN tbl_master_top c on c.id = b.id_top where id_book_invoice = '$id' GROUP BY id_book_invoice");
    return $hasil->row_array();
}

function update_invoice_h($id, $id_top, $id_customer, $type, $profit_center, $id_bank, $pph, $type_so)
{
    $hasil = $this->db->query("UPDATE tbl_book_invoice SET id_top = '$id_top', id_customer = '$id_customer', id_type = '$type', profit_center = '$profit_center', id_bank = '$id_bank', pph = '$pph', type_so = '$type_so' WHERE id = '$id' ");
    return $hasil;
}

public function simpan_invoice_detail_edit($data_detail, $created_by = null)
{
    if (!empty($data_detail)) {
        $this->db->insert_batch('tbl_invoice_detail', $data_detail);
        $id_book_invoice = $data_detail[0]['id_book_invoice'];
        $this->sync_bppb_invoice_and_log($data_detail, $id_book_invoice, $created_by, 'Edit Invoice');
    }
}

public function simpan_invoice_pot_edit($data_pot)
{
    if (!empty($data_pot)) {
        $this->db->insert('tbl_invoice_pot', $data_pot); // karena data_pot itu 1 row
    }
}

function get_pilihan_reverse()
{
    $hasil = $this->db->query("SELECT id, kode_pilihan, nama_pilihan FROM tbl_pilihan_ar where ctg_pilihan = 'reverse' ");
    return $hasil->result_array();
}


function cari_data_doc_reverse($dt_dari_doc, $dt_sampai_doc, $id_customer, $doc_type)
{


    if ($doc_type == 'INV') {

        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND a.id_customer = '$id_customer' ";
        }

        $hasil = $this->db->query("select no_invoice no_document, DATE_FORMAT(b.sj_date, '%Y-%m-%d') tgl_document, ms.supplier customer, b.curr, grand_total total, a.id_customer from tbl_book_invoice a INNER JOIN tbl_invoice_detail b on b.id_book_invoice =  a.id INNER JOIN tbl_invoice_pot c on c.id_book_invoice = a.id INNER JOIN mastersupplier ms on ms.id_supplier = a.id_customer INNER JOIN master_pc mp on mp.kode_pc = a.profit_center where b.sj_date >= '$dt_dari_doc' AND b.sj_date <= '$dt_sampai_doc' ".$where." AND a.status like '%APPROVED%' group by no_invoice");

        return $hasil->result_array();
    } elseif ($doc_type == 'INM'){
        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND a.customer = '$id_customer' ";
        }

        $hasil = $this->db->query("select a.no_inv no_document, inv_date tgl_document, ms.supplier customer, b.curr, c.total, a.customer id_customer from tbl_invoice_nb a INNER JOIN tbl_invoice_nb_detail b on b.no_inv =  a.no_inv INNER JOIN tbl_invoice_nb_pot c on c.no_inv = a.no_inv INNER JOIN mastersupplier ms on ms.id_supplier = a.customer where inv_date >= '$dt_dari_doc' AND inv_date <= '$dt_sampai_doc' ".$where." AND a.status like '%APPROVED%' group by a.no_inv");

        return $hasil->result_array();
    } elseif ($doc_type == 'KWT'){
        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND a.supp = '$id_customer' ";
        }

        $hasil = $this->db->query("select a.no_kwt no_document, tgl_kwt tgl_document, ms.supplier customer, 'IDR' curr, a.total, a.supp id_customer from tbl_kwitansi a INNER JOIN mastersupplier ms on ms.id_supplier = a.supp where tgl_kwt >= '$dt_dari_doc' AND tgl_kwt <= '$dt_sampai_doc' ".$where." AND a.status like '%APPROVED%' group by a.no_kwt");

        return $hasil->result_array();
    } elseif ($doc_type == 'DBN'){
        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND a.customer = '$id_customer' ";
        }

        $hasil = $this->db->query("select a.no_dn no_document, tgl_dn tgl_document, ms.supplier customer, from_curr curr, a.amount total, a.customer id_customer from tbl_debitnote_h a INNER JOIN mastersupplier ms on ms.id_supplier = a.customer where tgl_dn >= '$dt_dari_doc' AND tgl_dn <= '$dt_sampai_doc' ".$where." AND a.status like '%APPROVED%' group by a.no_dn");

        return $hasil->result_array();
    } elseif ($doc_type == 'PRI'){
        // Proforma Invoice. SATU tabel untuk semua jenisnya (PI biasa, DP, CBD)
        // - sama dengan layar approval-nya, lihat cari_proforma_invoice_second_approv().
        //
        // Nilainya ikut jenisnya: DP/CBD memakai nilai DP-nya (itu yang benar-benar
        // ditagih di muka), PI biasa memakai totalnya.
        //
        // Mata uangnya tidak ada di kepala PI - diambil dari baris SO-nya,
        // sama dengan laporan Proforma Invoice.
        //
        // TIDAK di-FORMAT: angka yang tampil di layar itu juga yang dikirim
        // balik dan disimpan ke tbl_reverse_det.total. Pemisah ribuan membuat
        // MySQL memotongnya jadi angka yang salah.
        $tipe  = $this->_sql_tipe_pi('a');
        $nilai = $this->_sql_nilai_dp('a');

        $ikat = array($dt_dari_doc, $dt_sampai_doc);
        $where = '';
        if ($id_customer != 'ALL') {
            $where = ' AND a.id_customer = ? ';
            $ikat[] = $id_customer;
        }

        // PI yang UANGNYA SUDAH MASUK tidak ditawarkan. Reverse mengembalikan
        // PI-nya ke POST - kalau alokasinya masih menempel, uang yang sudah
        // dialokasikan jadi menggantung di dokumen yang tidak lagi disetujui.
        // Alokasi yang sudah dibatalkan tidak dihitung.
        $belum_dialokasikan = ($this->db->table_exists('tbl_alokasi_detail')
            && $this->db->table_exists('tbl_alokasi'))
            ? "AND NOT EXISTS (SELECT 1
                                 FROM tbl_alokasi_detail k
                           INNER JOIN tbl_alokasi al ON al.no_alk = k.no_alk
                                WHERE k.no_ref = a.no_proforma_invoice
                                  AND IFNULL(al.status, '') NOT LIKE 'CANCEL%')"
            : '';

        $hasil = $this->db->query("
            SELECT a.no_proforma_invoice AS no_document,
                   DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS tgl_document,
                   ms.supplier AS customer,
                   IFNULL((SELECT MAX(d.curr) FROM tbl_invoice_proforma_detail_so d
                            WHERE d.no_invoice_proforma = a.no_proforma_invoice), 'IDR') AS curr,
                   ROUND(IF($tipe IN ('DP','CBD'), $nilai, a.total), 2) AS total,
                   a.id_customer
              FROM tbl_invoice_proforma AS a
        INNER JOIN mastersupplier AS ms ON ms.Id_Supplier = a.id_customer
             WHERE a.tgl_proforma_inv >= ? AND a.tgl_proforma_inv <= ?
               AND IFNULL(a.status, '') LIKE '%APPROVED%'
               AND IFNULL(a.status, '') NOT LIKE 'CANCEL%'
               $where
               $belum_dialokasikan
          GROUP BY a.no_proforma_invoice
          ORDER BY a.no_proforma_invoice
        ", $ikat);

        return $hasil->result_array();
    }

}

function simpan_reverse_temp($data)
{
    $this->db->insert_batch('tbl_reverse_det_temp', $data);
    return $this->db->insert_id();
}

function delete_data_doc_reverse()
{
    $hasil = $this->db->query("DELETE FROM tbl_reverse_det_temp");
    return $hasil;
}

function load_doc_reverse_temp()
{
    $hasil = $this->db->query("select no_dokumen, tgl_dokumen, id_customer, supplier customer, curr, total, deskripsi from tbl_reverse_det_temp a INNER JOIN mastersupplier b on b.id_supplier = a.id_customer");
    return $hasil->result_array();
}

function get_kode_reverse()
{
    $q = $this->db->query("SELECT rvs_number, MAX(right(rvs_number, 5)) AS kd_max FROM tbl_reverse_h WHERE YEAR(rvs_date) = YEAR(CURRENT_DATE()) AND MONTH(rvs_date) = MONTH(CURRENT_DATE()) ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%05s", $tmp);
        }
    } else {
        $kd = "00001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return "RVS/INV/" . date('my'). "/" . $kd;
}


function cari_list_reverse($dt_dari_inv, $dt_sampai_inv, $doc_type)
{

    if ($doc_type != "ALL") {
        $where = " AND type_doc = '$doc_type'";
    }else{
        $where = "";
    }

    // if ($status != "all_status") {
    //     $where2 = " AND a.status = '$status'";
    // }else{
    //     $where2 = "";
    // }

    $hasil = $this->db->query("SELECT id, rvs_number, rvs_date, type_doc, status, COALESCE(deskripsi,'-') deskripsi, created_by, created_date from tbl_reverse_h WHERE rvs_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' $where");
    return $hasil->result_array();
    
}


function cari_detail_reverse($id)
{
    $hasil = $this->db->query("select a.rvs_number, a.doc_number, a.doc_date, a.id_customer, supplier customer, a.curr, FORMAT(a.total,2) total, a.deskripsi from tbl_reverse_det a INNER JOIN mastersupplier b on b.id_supplier = a.id_customer INNER JOIN tbl_reverse_h c on c.rvs_number = a.rvs_number where a.status = 'Y' and c.id = '$id' ");
    return $hasil->result_array();
}

function get_reverse_header($id)
{
    $hasil = $this->db->query("select rvs_number, rvs_date, UPPER(type_doc) type_doc, UPPER(deskripsi) deskripsi, created_by from tbl_reverse_h where id = '$id' ");
    return $hasil->row_array();
}

function update_reverse_header($rvs_number)
{

    $db_nag = $this->load->database('db_nag', TRUE);
    $hasil1 = $db_nag->query("UPDATE tbl_reverse_h SET status = 'CANCEL' WHERE rvs_number = '$rvs_number'");

    return $hasil1;
}

function update_reverse_detail($rvs_number)
{

    $db_nag = $this->load->database('db_nag', TRUE);
    $hasil1 = $db_nag->query("UPDATE tbl_reverse_det SET status = 'N' WHERE rvs_number = '$rvs_number'");

    return $hasil1;
}


function cari_reverse_draft($dt_dari_inv, $dt_sampai_inv)
{
    $hasil = $this->db->query("SELECT id, rvs_number, rvs_date, type_doc, status, COALESCE(deskripsi,'-') deskripsi, created_by, created_date from tbl_reverse_h WHERE rvs_date BETWEEN '$dt_dari_inv' AND '$dt_sampai_inv' and status = 'DRAFT' ORDER BY id asc");
    return $hasil->result_array();
}

function approve_doc_reverse($id)
{
    $hasil = $this->db->query("UPDATE tbl_reverse_h SET status = 'APPROVED' WHERE id = '$id' ");

    $query = $this->db->query("SELECT rvs_number FROM tbl_reverse_h WHERE id = '$id'");
    $row = $query->row();
    $rvs_number = $row->rvs_number;

    $update_dn = $this->db->query("UPDATE tbl_debitnote_h a
        INNER JOIN tbl_reverse_det b ON b.doc_number = a.no_dn
        SET a.status = 'POST'
        where b.rvs_number = '$rvs_number' ");

    $update_invoice = $this->db->query("UPDATE tbl_book_invoice a
        INNER JOIN tbl_reverse_det b ON b.doc_number = a.no_invoice
        SET a.status = 'POST'
        where b.rvs_number = '$rvs_number' ");

    // Proforma Invoice kembali ke POST - status itu yang bisa dibatalkan &
    // diperbaiki lagi di layar List Proforma Invoice.
    //
    // Tidak ada jurnal yang perlu dibalik: approval PI memang tidak menulis
    // tbl_list_journal sama sekali (yang menulis jurnal itu alokasinya), jadi
    // perulangan jurnal di bawah tidak akan menemukan apa-apa untuk nomor PI.
    //
    // Syarat statusnya ditulis supaya PI yang kebetulan sudah POST atau sudah
    // CANCEL tidak ikut tersentuh kalau reversenya diproses dua kali.
    $update_pi = $this->db->query("UPDATE tbl_invoice_proforma a
        INNER JOIN tbl_reverse_det b ON b.doc_number = a.no_proforma_invoice
        SET a.status = 'POST'
        where b.rvs_number = ? AND IFNULL(a.status, '') LIKE '%APPROVED%' ",
        array($rvs_number));

    $get_reff = $this->db->query("
        SELECT DISTINCT doc_number 
        FROM tbl_reverse_det 
        WHERE rvs_number = '$rvs_number'
        ")->result();

    foreach ($get_reff as $reff) {
        $no_reff = $reff->doc_number;

        $update_journal = $this->db->query("INSERT into tbl_list_journal (no_journal, tgl_journal, type_journal, no_coa, nama_coa, no_costcenter, nama_costcenter, reff_doc, reff_date, faktur_pajak, tgl_faktur_pajak, buyer, no_ws, curr, rate, debit, credit, debit_idr, credit_idr, status, keterangan, create_by, create_date, approve_by, approve_date, cancel_by, cancel_date, created_at, updated_at, profit_center, supplier) select no_journal, tgl_journal, CONCAT('Reverse ',type_journal), no_coa, nama_coa, no_costcenter, nama_costcenter, reff_doc, reff_date, faktur_pajak, tgl_faktur_pajak, buyer, no_ws, curr, rate, credit, debit, credit_idr, debit_idr, status, keterangan, create_by, create_date, '' approve_by, CURRENT_TIMESTAMP() approve_date, cancel_by, cancel_date, created_at, updated_at, profit_center, supplier from tbl_list_journal where no_journal = '$no_reff'");
    }
    
    return $hasil;
}


public function get_debitnote_by_id($id) {
    return $this->db->get_where('tbl_debitnote_h', ['id' => $id])->row_array();
}

/* ===================== Debit Note dari Invoice Export EXIM =================
 * Sumber baris Debit Note yang keempat (selain manual, Memo, dan Request):
 * beberapa Invoice Export EXIM dipilih sekaligus, tiap invoice jadi satu
 * baris DN. Kolom yang dibawa ke baris itu:
 *
 *   Invoice Number  tbl_book_invoice.no_invoice
 *   REFF            tbl_book_invoice_exim_export_h.reference  ("REFF" di cetakan)
 *   PO              tbl_book_invoice_exim_export_ship.dest_purchase
 *   Qty Inv         jumlah qty_invoiced semua baris Invoice Summary
 *   Price           harga satuan invoice-nya (unit_cost_cm)
 *   Amount          Qty Inv x Price
 * ========================================================================= */

/** Kolom kaitan ke invoice sudah ada (migrations/20260925_debitnote_invoice_exim.sql). */
public function dn_invoice_exim_siap()
{
    return in_array('id_invoice_exim', $this->db->list_fields('tbl_debitnote_det'), true);
}

/**
 * Invoice Export EXIM yang bisa ditagihkan lewat Debit Note.
 *
 * Satu baris = satu invoice. Qty & Amount dijumlahkan dari baris Invoice
 * Summary-nya; Price-nya harga satuan - kalau baris summary-nya berbeda-beda
 * harganya, yang dipakai rata-rata tertimbang (Amount / Qty) supaya Amount
 * tetap sama persis dengan nilai invoice, bukan hasil kali yang meleset.
 *
 * PO bisa lebih dari satu (blok pengiriman boleh banyak) - digabung koma.
 *
 * Statusnya minimal POST: invoice yang masih DRAFT belum tentu jadi, dan
 * yang CANCEL tidak boleh ditagih sama sekali - keduanya tidak ditawarkan.
 *
 * Invoice yang sudah pernah ditagih di Debit Note lain tetap ditampilkan,
 * tapi ditandai (dipakai_dn) - biar user tahu, tanpa menghalangi penagihan
 * kedua yang memang kadang perlu (mis. tarif berbeda).
 */
function cari_invoice_exim_export_dn($dt_dari, $dt_sampai, $id_customer = '', $profit_center = '')
{
    if (!$this->db->table_exists('tbl_book_invoice_exim_export_h')) {
        return array();
    }

    $ikat = array($dt_dari, $dt_sampai);
    $saring_cust = '';
    if ($id_customer !== '' && $id_customer !== null && strtolower((string) $id_customer) !== 'all_customer') {
        $saring_cust = ' AND a.id_customer = ?';
        $ikat[] = $id_customer;
    }

    // Debit Note NAG tidak boleh menarik invoice NAK (dan sebaliknya) -
    // nomor & jurnalnya milik badan usaha yang berbeda.
    $saring_pc = '';
    $pc = strtoupper(trim((string) $profit_center));
    // '-' dikirim layar waktu profit center-nya belum terisi - sama artinya
    // dengan tanpa saringan, bukan mencari profit center bernama "-".
    if ($pc !== '' && $pc !== 'ALL' && $pc !== '-') {
        $saring_pc = ' AND UPPER(IFNULL(a.profit_center, \'\')) = ?';
        $ikat[] = $pc;
    }

    // Kolom kaitan baru ada setelah migrasinya jalan - sebelum itu penanda
    // "sudah ditagih" dimatikan, bukan bikin query-nya gagal.
    //
    // DN yang dibatalkan TIDAK dihitung: barisnya sengaja tidak dihapus waktu
    // cancel (riwayatnya tetap terbaca), jadi tanpa syarat status ini invoice
    // yang DN-nya sudah batal tetap terbaca "sudah ditagih" padahal sudah
    // bebas. Sumber DN yang lain pun dilepas waktu cancel - memo_det.no_dn
    // dikosongkan dan req_dn_h kembali ke status Post.
    $dipakai = $this->dn_invoice_exim_siap()
        ? "(SELECT COUNT(*)
              FROM tbl_debitnote_det dd
        INNER JOIN tbl_debitnote_h dh ON dh.no_dn = dd.no_dn
             WHERE dd.id_invoice_exim = a.id
               AND UPPER(IFNULL(dh.status, '')) NOT IN ('CANCEL', 'CANCELED', 'CANCELLED'))"
        : "0";

    return $this->db->query("
        SELECT a.id, a.no_invoice, DATE(a.tgl_inv) AS tgl_inv, a.status, a.curr,
               a.profit_center,
               a.id_customer, ms.Supplier AS customer,
               IFNULL(h.reference, '') AS reff,
               IFNULL((SELECT GROUP_CONCAT(DISTINCT NULLIF(TRIM(s.dest_purchase), '')
                                           ORDER BY s.urutan SEPARATOR ', ')
                         FROM tbl_book_invoice_exim_export_ship s
                        WHERE s.id_book_invoice = a.id), '') AS po,
               ROUND(IFNULL(d.qty, 0), 2)    AS qty,
               ROUND(IFNULL(d.amount, 0), 2) AS amount,
               CASE WHEN IFNULL(d.qty, 0) > 0
                    THEN ROUND(d.amount / d.qty, 4)
                    ELSE 0 END               AS price,
               $dipakai AS dipakai_dn
          FROM tbl_book_invoice AS a
    INNER JOIN tbl_book_invoice_exim_export_h AS h ON h.id_book_invoice = a.id
     LEFT JOIN mastersupplier AS ms ON ms.Id_Supplier = a.id_customer
     LEFT JOIN (SELECT id_book_invoice,
                       SUM(qty_invoiced) AS qty,
                       SUM(total_cm)     AS amount
                  FROM tbl_book_invoice_exim_export_det
              GROUP BY id_book_invoice) AS d ON d.id_book_invoice = a.id
         WHERE DATE(a.tgl_inv) BETWEEN ? AND ?
           AND UPPER(IFNULL(a.status, '')) NOT IN ('DRAFT', '', 'CANCEL', 'CANCELED', 'CANCELLED')
           $saring_cust
           $saring_pc
      ORDER BY a.no_invoice
    ", $ikat)->result_array();
}

function get_reffDN_by_id($id)
{
    $hasil = $this->db->query("SELECT * from (select a.no_dn, GROUP_CONCAT( DISTINCT mh.nm_memo) reff_doc, 'No Memo' text_reff_doc from (select no_dn from tbl_debitnote_h where id = ?) a INNER JOIN memo_det md on md.no_dn = a.no_dn INNER JOIN memo_h mh on mh.id_h = md.id_h GROUP BY a.no_dn
        UNION
        select a.no_dn, GROUP_CONCAT( DISTINCT b.no_req) reff_doc, 'No Request' text_reff_doc from (select no_dn from tbl_debitnote_h where id = ?) a INNER JOIN req_dn_h b on b.no_dn = a.no_dn GROUP BY a.no_dn) a GROUP BY no_dn", array($id, $id));
    $baris = $hasil->row_array();
    if ($baris) {
        return $baris;
    }

    // Sumber keempat: Invoice Export EXIM. Ditaruh terpisah (bukan ikut UNION
    // di atas) karena kolomnya baru ada setelah migrasinya dijalankan.
    if (!in_array('no_invoice_exim', $this->db->list_fields('tbl_debitnote_det'), true)) {
        return array();
    }
    return $this->db->query(
        "SELECT a.no_dn,
                GROUP_CONCAT(DISTINCT d.no_invoice_exim ORDER BY d.no_invoice_exim SEPARATOR ', ') reff_doc,
                'No Invoice Export' text_reff_doc
           FROM (SELECT no_dn FROM tbl_debitnote_h WHERE id = ?) a
     INNER JOIN tbl_debitnote_det d ON d.no_dn = a.no_dn
          WHERE IFNULL(d.no_invoice_exim, '') <> ''
       GROUP BY a.no_dn",
        array($id)
    )->row_array();
}

function update_debitnote_h($id_dn, $dn_number, $dn_number_old, $dn_date, $dn_duedate, $customer, $txt_attn, $alamat, $profit_center_dn, $akun, $curr1, $curr2, $txt_header1, $txt_header2, $txt_header3)
{

   $hasil = $this->db->query("UPDATE tbl_debitnote_h SET no_dn = '$dn_number', tgl_dn = '$dn_date', due_date = '$dn_duedate', customer = '$customer', attn = '$txt_attn', alamat = '$alamat', profit_center = '$profit_center_dn', akun = '$akun', from_curr = '$curr1', to_curr = '$curr2', header1 = '$txt_header1', header2 = '$txt_header2', header3 = '$txt_header3' WHERE id = '$id_dn' ");

   $hasil2 = $this->db->query("UPDATE tbl_debitnote_det set no_dn = '$dn_number' where no_dn = '$dn_number_old' ");
   $hasil3 = $this->db->query("UPDATE memo_det set no_dn = '$dn_number' where no_dn = '$dn_number_old' ");

   return $hasil;
}

public function get_debitnoteDet_by_id($id) {
    $row = $this->db->query("SELECT no_dn FROM tbl_debitnote_h WHERE id = ?", array($id))->row();
    if (!$row) {
        return array();
    }
    // nama_coa (mastercoa_v2) ikut disertakan - dipakai modal detail DN supaya
    // COA tidak cuma tampil kodenya. tbl_debitnote_det.* ditulis eksplisit
    // (bukan cuma *) supaya no_coa yang disimpan tidak ketiban kolom mastercoa_v2.
    return $this->db->select('tbl_debitnote_det.*, mastercoa_v2.nama_coa')
        ->from('tbl_debitnote_det')
        ->join('mastercoa_v2', 'mastercoa_v2.no_coa = tbl_debitnote_det.no_coa', 'left')
        ->where('tbl_debitnote_det.no_dn', $row->no_dn)
        ->order_by('tbl_debitnote_det.id', 'ASC')
        ->get()
        ->result_array();
}

// Baris detail yang berasal dari Memo (id_memo_det terisi) atau No Request
// (nm_memo terisi nomor BPB request) - dua-duanya tidak boleh dihapus waktu
// diedit. Baris manual kedua kolom itu kosong.
public function dn_baris_dari_sumber($row)
{
    return trim((string) $row['id_memo_det']) !== '' || trim((string) $row['nm_memo']) !== '';
}

// Baris yang isinya tidak boleh diubah: yang datang dari No Request. Cuma
// Deskripsi, Value & Rate - dan kolom Supplier Invoice, yang isinya memang
// bukan dari Request - yang boleh dibetulkan; kolom lain diambil ulang dari
// database. Baris dari Memo TIDAK termasuk: itu bebas diubah.
public function dn_baris_terkunci($row)
{
    return trim((string) $row['id_memo_det']) === ''
        && trim((string) $row['nm_memo']) !== '';
}

// Simpan hasil edit Debit Note: header + detail dalam SATU transaksi (dulu
// detail dihapus dulu lewat request terpisah - kalau simpan barunya gagal,
// detailnya hilang).
// - Baris yang sudah tersimpan dikenali dari id-nya. Yang dari Request cuma
//   boleh berubah Deskripsi / Value / Rate / Amount - dan kolom Supplier
//   Invoice - kolom lain diambil ulang dari database. Yang dari Memo & baris manual seluruh isinya dari
//   kiriman client. Kaitan ke sumbernya (nm_memo, id_memo_det, customer,
//   Invoice Export) selalu dari database, jadi tidak bisa diutak-atik.
// - Baris dari Memo / Request WAJIB ada di kiriman (tidak boleh dihapus).
// - Baris baru disimpan dari kiriman client (kolom memo/request dikosongkan).
// - Total dihitung ulang dari baris final.
// - Nomor DN hanya dibuat ulang (dengan kunci, sama seperti create) kalau
//   profit center diganti; tabel yang menyimpan no_dn ikut diperbarui.
// Hasil: array(status, message, no_dn).
/**
 * Hitung nilai tiap baris Debit Note + totalnya dengan SATU aturan.
 *
 * Dulu dua angka ini dihitung di tempat berbeda dan tidak pernah dicocokkan:
 * tiap baris dibulatkan sendiri-sendiri di layar (crud-nag.js), sedangkan
 * totalnya dijumlah mentah dulu baru dibulatkan di ujung. Selisihnya sesen,
 * dan sesen itu yang bikin kolom Value di cetakan tidak bisa dijumlah -
 * DN/NAG/1226/1176: tujuh barisnya jadi 744,20 padahal Grand Total-nya 744,19.
 *
 * Yang dipakai sebagai patokan TOTALNYA - itu yang benar: pelanggan ditagih
 * satu nilai IDR, dikurskan sekali (13.698.370 / 18.407 = 744,19). Sisa
 * pembulatan baris ditempelkan ke baris BERNILAI TERBESAR, karena di situ
 * pengaruhnya paling kecil, supaya jumlah barisnya persis sama dengan
 * totalnya - di cetakan per-baris maupun di cetakan yang barisnya digabung
 * per Supplier Invoice (report_debit_note_det_memo).
 *
 * Pasangan mata uang yang tidak dikenal atau rate kosong tidak dikarang
 * sendiri: nilai barisnya dibiarkan seperti yang dikirim layar.
 *
 * @param  array  $baris     baris detail (punya value, rate, amount)
 * @param  string $from_curr mata uang nilai barisnya
 * @param  string $to_curr   mata uang yang ditagihkan
 * @return array  baris yang sudah dirapikan + total_value & total_eqv
 */
private function dn_bulatkan_nilai($baris, $from_curr, $to_curr)
{
    $dari = strtoupper(trim((string) $from_curr));
    $ke   = strtoupper(trim((string) $to_curr));

    $total_value = 0.0;   // jumlah Value (mata uang asal)
    $mentah      = 0.0;   // jumlah hasil konversi SEBELUM dibulatkan
    $bulat       = 0.0;   // jumlah angka yang nanti tercetak
    $terbesar    = null;  // kunci baris bernilai terbesar
    $nilai_besar = -1.0;

    foreach ($baris as $i => $b) {
        $value = (float) (isset($b['value']) ? $b['value'] : 0);
        $rate  = (float) (isset($b['rate'])  ? $b['rate']  : 0);
        $kirim = (float) (isset($b['amount']) ? $b['amount'] : 0);

        if ($dari !== '' && $dari === $ke) {
            $hasil = $value;
        } elseif ($dari === 'IDR' && $ke === 'USD' && $rate > 0) {
            $hasil = $value / $rate;
        } elseif ($dari === 'USD' && $ke === 'IDR' && $rate > 0) {
            $hasil = $value * $rate;
        } else {
            $hasil = $kirim;
        }

        if (array_key_exists('value', $b))  { $baris[$i]['value']  = round($value, 2); }
        if (array_key_exists('amount', $b)) { $baris[$i]['amount'] = round($hasil, 2); }

        $total_value += $value;
        $mentah      += $hasil;
        $bulat       += round($hasil, 2);

        if (array_key_exists('amount', $b) && abs($hasil) > $nilai_besar) {
            $nilai_besar = abs($hasil);
            $terbesar    = $i;
        }
    }

    $total_eqv = round($mentah, 2);
    $selisih   = round($total_eqv - $bulat, 2);
    if ($terbesar !== null && abs($selisih) >= 0.005) {
        $baris[$terbesar]['amount'] = round($baris[$terbesar]['amount'] + $selisih, 2);
    }

    return array(
        'baris'       => $baris,
        'total_value' => round($total_value, 2),
        'total_eqv'   => $total_eqv,
    );
}

public function update_debitnote($id_dn, $header, $baris)
{
    $lama = $this->get_debitnote_by_id($id_dn);
    if (!$lama) {
        return array('status' => false, 'message' => 'Debit note not found.');
    }
    // Tombol Edit di List Debit Note cuma ada untuk status POST (belum
    // di-approve / cancel) - dijaga juga disini.
    if ($lama['status'] !== 'POST') {
        return array('status' => false, 'message' => 'This debit note can no longer be edited (status: ' . $lama['status'] . ').');
    }

    $det_lama = array();
    foreach ($this->db->get_where('tbl_debitnote_det', array('no_dn' => $lama['no_dn']))->result_array() as $r) {
        $det_lama[$r['id']] = $r;
    }

    $kolom_manual = array('deskripsi', 'supplier', 'supplier_invoice', 'header1', 'header2', 'header3', 'header4', 'header5', 'value', 'rate', 'amount', 'no_coa');
    // Supplier Invoice tidak datang dari Request: kolomnya kosong waktu
    // barisnya ditarik ke DN, lalu diketik sendiri tim AR. Jadi kolom itu
    // tetap boleh dibetulkan walau barisnya terkunci. Nama kolomnya ikut
    // dicek supaya yang terbuka memang Supplier Invoice, bukan Header 2 yang
    // dipakai untuk hal lain - layarnya memakai aturan yang sama.
    $nama_h2 = (isset($header['header2']) && is_scalar($header['header2']))
        ? strtolower(trim((string) $header['header2'])) : '';
    $kolom_terkunci = array('deskripsi', 'value', 'rate', 'amount');
    if ($nama_h2 === 'supplier invoice') {
        $kolom_terkunci[] = 'header2';
        $kolom_terkunci[] = 'supplier_invoice';
    }
    $final = array();
    $dipakai = array();
    foreach ((array) $baris as $b) {
        if (!is_array($b)) {
            return array('status' => false, 'message' => 'Invalid detail row, please reload the page.');
        }
        if (!empty($b['id_det'])) {
            $id = $b['id_det'];
            // id yang sama dikirim 2x = barisnya jadi dobel.
            if (!is_scalar($id) || !isset($det_lama[$id]) || isset($dipakai[$id])) {
                return array('status' => false, 'message' => 'Invalid detail row, please reload the page.');
            }
            $r = $det_lama[$id];
            unset($r['id']);
            // Baris dari Request: cuma Deskripsi & Value / Rate / Amount yang
            // boleh dibetulkan (kurs sering baru ketahuan salah setelah DN
            // dibuat) - ditambah kolom Supplier Invoice, isinya memang bukan
            // dari Request; kolom lain tetap dari database. Baris dari Memo &
            // baris manual: seluruh kolom isian diambil dari layar. Kaitan ke
            // sumbernya tidak pernah ikut ditulis ulang, jadi asal barisnya
            // tidak bisa diutak-atik.
            $boleh = $this->dn_baris_terkunci($r) ? $kolom_terkunci : $kolom_manual;
            foreach ($boleh as $kolom_isi) {
                if (isset($b[$kolom_isi]) && is_scalar($b[$kolom_isi])) {
                    $r[$kolom_isi] = (string) $b[$kolom_isi];
                }
            }
            $final[] = $r;
            $dipakai[$id] = true;
        } else {
            $r = array('nm_memo' => '', 'id_memo_det' => '', 'customer' => '');
            foreach ($kolom_manual as $k) {
                $r[$k] = (isset($b[$k]) && is_scalar($b[$k])) ? (string) $b[$k] : '';
            }
            // Baris yang datang dari Invoice Export EXIM: kaitannya ikut ditulis
            // ulang, kalau tidak sumbernya hilang begitu DN-nya diedit sekali.
            $id_inv = (isset($b['id_invoice_exim']) && is_scalar($b['id_invoice_exim']))
                ? (int) $b['id_invoice_exim'] : 0;
            $r['id_invoice_exim'] = $id_inv > 0 ? $id_inv : null;
            $r['no_invoice_exim'] = ($id_inv > 0 && isset($b['no_invoice_exim']) && is_scalar($b['no_invoice_exim']))
                ? (string) $b['no_invoice_exim'] : null;
            $final[] = $r;
        }
    }
    // Baris yang datang dari Memo / Request wajib ikut dikirim - DN-nya harus
    // tetap mewakili dokumen asalnya.
    foreach ($det_lama as $id => $r) {
        if ($this->dn_baris_dari_sumber($r) && !isset($dipakai[$id])) {
            return array('status' => false, 'message' => 'Rows from Memo / Request cannot be deleted.');
        }
    }
    if (!$final) {
        return array('status' => false, 'message' => 'Detail is empty.');
    }

    // Nilai barisnya dihitung ulang di SINI, bukan dipercaya apa adanya dari
    // layar - supaya baris & totalnya selalu memakai aturan yang sama dan
    // kolom Value di cetakan benar-benar bisa dijumlah.
    $hitung    = $this->dn_bulatkan_nilai($final,
        isset($header['from_curr']) ? $header['from_curr'] : '',
        isset($header['to_curr'])   ? $header['to_curr']   : '');
    $final     = $hitung['baris'];
    $total     = $hitung['total_value'];
    $total_eqv = $hitung['total_eqv'];

    $kolom_header = array('tgl_dn', 'due_date', 'customer', 'attn', 'alamat', 'from_curr', 'to_curr', 'akun', 'profit_center', 'header1', 'header2', 'header3', 'header4', 'header5');
    $data_h = array();
    foreach ($kolom_header as $k) {
        $data_h[$k] = (isset($header[$k]) && is_scalar($header[$k])) ? (string) $header[$k] : '';
    }
    $data_h['amount'] = round($total, 2);
    $data_h['eqv_curr'] = round($total_eqv, 2);

    // header4/header5 dibuang kalau migrasinya belum dijalankan. Kolom detail
    // yang disimpan diseragamkan (insert_batch butuh kolom yang sama di tiap
    // baris) - hanya kolom yang memang ada di tabelnya.
    $data_h = current($this->buang_kolom_belum_ada('tbl_debitnote_h', array($data_h)));
    $kolom_det = array_values(array_intersect(
        array('no_dn', 'deskripsi', 'supplier', 'customer', 'supplier_invoice', 'header1', 'header2', 'header3', 'header4', 'header5', 'value', 'rate', 'amount', 'nm_memo', 'no_coa', 'id_memo_det', 'id_invoice_exim', 'no_invoice_exim'),
        $this->db->list_fields('tbl_debitnote_det')
    ));

    $pc_baru = ($data_h['profit_center'] === 'NAK') ? 'NAK' : 'NAG';
    $data_h['profit_center'] = $pc_baru;
    $ganti_nomor = ($pc_baru !== $lama['profit_center']);

    if ($ganti_nomor) {
        $lock = $this->db->query("SELECT GET_LOCK('gen_no_dn', 10) AS locked")->row();
        if (!$lock || (int) $lock->locked !== 1) {
            return array('status' => false, 'message' => 'Save failed, please try again.');
        }
    }

    try {
        $this->db->trans_start();

        $no_dn = $ganti_nomor ? $this->get_kode_debitnote($pc_baru) : $lama['no_dn'];
        $data_h['no_dn'] = $no_dn;
        $this->db->where('id', $lama['id'])->update('tbl_debitnote_h', $data_h);

        // Salinan detail lama tetap disimpan ke tbl_debitnote_det_edit seperti
        // proses edit sebelumnya, baru detailnya diganti.
        //
        // Kolomnya ditulis satu per satu, bukan "SELECT *": tabel salinan ini
        // tidak ikut ditambah waktu tbl_debitnote_det dapat kolom baru
        // (id_invoice_exim & no_invoice_exim dari migrasi 20260925), dan
        // jumlah kolom yang tidak sama bikin seluruh proses simpan gagal.
        // Yang disalin cuma kolom yang ada di kedua tabel.
        $kolom_salin = array_values(array_intersect(
            $this->db->list_fields('tbl_debitnote_det'),
            $this->db->list_fields('tbl_debitnote_det_edit')
        ));
        if ($kolom_salin) {
            $daftar = '`' . implode('`, `', $kolom_salin) . '`';
            $this->db->query(
                "INSERT INTO tbl_debitnote_det_edit ($daftar) SELECT $daftar FROM tbl_debitnote_det WHERE no_dn = ?",
                array($lama['no_dn'])
            );
        }
        $this->db->delete('tbl_debitnote_det', array('no_dn' => $lama['no_dn']));

        $simpan = array();
        foreach ($final as $r) {
            $r['no_dn'] = $no_dn;
            $baris_baru = array();
            foreach ($kolom_det as $k) {
                $baris_baru[$k] = isset($r[$k]) ? $r[$k] : '';
            }
            $simpan[] = $baris_baru;
        }
        $this->db->insert_batch('tbl_debitnote_det', $simpan);

        if ($no_dn !== $lama['no_dn']) {
            $this->db->update('memo_det', array('no_dn' => $no_dn), array('no_dn' => $lama['no_dn']));
            $this->db->update('req_dn_h', array('no_dn' => $no_dn), array('no_dn' => $lama['no_dn']));
            if ($this->dn_doc_tabel_siap()) {
                $this->db->update('tbl_debitnote_doc', array('no_dn' => $no_dn), array('id_dn' => $lama['id']));
            }
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            return array('status' => false, 'message' => 'Save failed, please try again.');
        }
        return array('status' => true, 'no_dn' => $no_dn);
    } finally {
        if ($ganti_nomor) {
            $this->db->query("SELECT RELEASE_LOCK('gen_no_dn')");
        }
    }
}

function simpandn_det_total($id_dn, $dn_total, $dn_total_eqv)
{

   $hasil = $this->db->query("UPDATE tbl_debitnote_h SET amount = '$dn_total', eqv_curr = '$dn_total_eqv' WHERE id = '$id_dn' ");

   return $hasil;
}

function cari_list_other_charges($status)
{

    if ($status != "ALL") {
        $where = " AND status = '$status'";
    }else{
        $where = "";
    }

    $hasil = $this->db->query("SELECT id, nama_pilihan, status, IF(status = 'Y','ACTIVE','NON-ACTIVE') status_show from tbl_pilihan_ar WHERE ctg_pilihan = 'other charge invoice' $where");
    return $hasil->result_array();
    
}

function cari_book_inv_knitting($dt_dari, $dt_sampai)
{
    $hasil = $this->db->query("SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp, a.doc_type, a.doc_number,
      DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type,  a.status, a.id, c.id_type, b.Id_Supplier AS id_customer, 
      FORMAT(VALUE, 2) AS amount, profit_center
      FROM  tbl_book_invoice AS a INNER JOIN 
      mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
      tbl_type AS c ON a.id_type = c.id_type WHERE a.status = 'DRAFT' 
      AND a.tgl_book_inv BETWEEN '$dt_dari' AND '$dt_sampai' and profit_center = 'NAK'");
    return $hasil->result_array();
}

function cari_so_knitting($dt_dari_so, $dt_sampai_so, $id_customer, $buyer, $profit_center)
{
        //Database SignalBit
    $db_nag = $this->load->database('db_nag', TRUE);
    $db_pgsql = $this->load->database('db_pgsql', TRUE);
    $hasil  = [];
    $supplier = $db_nag->query("
        SELECT knitting_code from mastersupplier where tipe_sup = 'C' and Id_Supplier = '$buyer'
        ")->row();

    $knitting_code = $supplier ? $supplier->knitting_code : '';


    if (!empty($knitting_code)) {
        $hasil = $db_pgsql->query("SELECT kode_so so_no, so_date, nama_konsumen supplier, '-' buyerno, '-' so_type, a.id id_so from sales_orders a inner join master_konsumen b on b.id = a.konsumen_id where status_so != 'cancel' and kode_konsumen = '$knitting_code' AND a.so_date BETWEEN '$dt_dari_so' AND '$dt_sampai_so' order by a.id asc");
    }

    return $hasil->result_array();
}

/**
 * Sumber SJ knitting menurut NOMORNYA.
 *
 * Sekarang sumbernya dua tabel: OFC/OUT dari official_out_h dan GG/OUT dari
 * gp_out_greige_h. Keduanya punya urutan id SENDIRI-SENDIRI, jadi id 31 di
 * satu tabel dan id 31 di tabel lain itu dua SJ yang sama sekali berbeda.
 * Nomornya yang jadi pembeda, bukan id-nya - menandai "sudah di-invoice"
 * berbekal id saja bisa mendarat di SJ milik orang lain.
 */
private function tabel_sj_knitting($no_sj)
{
    $awal = strtoupper(trim(strtok((string) $no_sj, '/')));
    return $awal === 'GG'
        ? array('tabel' => 'gp_out_greige_h', 'kolom_no' => 'no_bppb')
        : array('tabel' => 'official_out_h',  'kolom_no' => 'kode_out');
}

/**
 * Sambungan harga & konsumen untuk baris greige - dipakai bareng oleh daftar
 * SJ dan laporan "SJ not yet invoice" supaya aturannya cuma ditulis sekali.
 *
 * Kenapa LATERAL ... LIMIT 1, bukan JOIN biasa: barcode greige TIDAK menyimpan
 * id detail SO (barcode OFC menyimpannya), jadi harganya harus dicari lewat
 * SO + kain. Satu kain bisa punya beberapa baris detail SO - warna berbeda,
 * harga berbeda - dan nama tujuan pengiriman pun bisa terdaftar lebih dari
 * sekali. Dengan JOIN biasa satu barcode jadi berlipat sebanyak pasangan yang
 * ketemu: barisnya beranak di laporan, dan qty-nya ikut membengkak di Create
 * Invoice karena dijumlahkan berkali-kali. Diambil satu saja, yang harganya
 * tertinggi - sama dengan yang dulu dipilih MAX().
 *
 * Tetap INNER: barcode yang kainnya tidak ada di detail SO memang tidak
 * ditawarkan, sama seperti sebelumnya.
 */
private function sambung_greige()
{
    return "
    INNER JOIN LATERAL (
        SELECT ds.harga
          FROM detail_so ds
         WHERE ds.sales_order_id = i.id
           AND ds.master_kain_id = b.id_item
      ORDER BY ds.harga DESC NULLS LAST, ds.id
         LIMIT 1
    ) e ON TRUE
    INNER JOIN LATERAL (
        SELECT k.kode_konsumen, k.nama_konsumen
          FROM master_tujuan_pengiriman mtp
    INNER JOIN master_konsumen k ON k.id = mtp.id_konsumen
         WHERE mtp.tujuan_pengiriman = a.tujuan
      ORDER BY mtp.id
         LIMIT 1
    ) mk ON TRUE";
}

/**
 * Baris SJ GG/OUT (greige) untuk satu SO - bentuk kolomnya SAMA PERSIS dengan
 * baris OFC/OUT di cari_sj_knitting(), supaya layar & penyimpanannya tidak
 * perlu tahu barisnya datang dari tabel yang mana.
 *
 * Bedanya dengan OFC: greige harganya cuma satu (tidak ada harga shipment
 * terpisah), jadi nilai tagih sama dengan nilai kirim. Lab dip & warna tidak
 * ada di greige, diisi '-'.
 *
 * $id_sj = sales_orders.id, sama seperti yang dipakai baris OFC. Nomor SO di
 * gp_out_greige_h disimpan sebagai KODE-nya, jadi SO-nya disambung lewat
 * kode_so lalu id-nya yang dibandingkan.
 */
private function sj_knitting_greige($id_sj, $ikut = array())
{
    $db_pgsql = $this->load->database('db_pgsql', TRUE);
    $ikut_knit = $this->sj_ikut_sql($ikut, 'a.id');
    $id_sj = (int) $id_sj;

    $hasil = $db_pgsql->query("SELECT
    MAX(no_so) AS no_so,
    MAX(sj) AS sj,
    MAX(bppbdate) AS bppbdate,
    MAX(shipping_number) AS shipping_number,
    '-' AS ws,
    '-' AS styleno,
    '-' AS product_group,
    MAX(product_item) AS product_item,
    '-' AS color,
    '-' AS size,
    MAX(curr) AS curr,
    MAX(uom) AS uom,
    SUM(qty) AS qty,
    ROUND(MAX(harga),4) AS unit_price,
    ROUND(SUM(qty) * ROUND(MAX(harga),4),4) AS total_price,
    MAX(id_so) AS id_so,
    MAX(id_bppb) AS id_bppb,
    'GRADE A' AS grade,
    'A' AS grade_code,
    MAX(uom) AS uom_so,
    SUM(qty) AS qty_so,
    ROUND(MAX(harga),4) AS unit_price_so,
    ROUND(SUM(qty) * ROUND(MAX(harga),4),4) AS total_price_so,
    MAX(po_konsumen) AS po_konsumen,
    MAX(kode_konsumen) AS kode_konsumen

FROM (
    SELECT
        b.id AS barcode_id,
        i.kode_so AS no_so,
        a.no_bppb AS sj,
        a.tgl_bppb AS bppbdate,
        a.no_bppb AS shipping_number,
        c.nama_kain AS product_item,
        i.currency AS curr,
        b.unit AS uom,
        b.qty AS qty,
        COALESCE(e.harga,0) AS harga,
        i.id AS id_so,
        a.id AS id_bppb,
        b.id_item AS kain_id,
        -- PO yang dicetak = PO buyer; po_konsumen cuma cadangan untuk data
        -- lama. Aturannya sama dengan baris OFC/OUT.
        " . $this->_sql_po_buyer('i') . " AS po_konsumen,
        mk.kode_konsumen AS kode_konsumen

    FROM gp_out_greige_h a
    INNER JOIN gp_out_greige_barcode b
        ON b.out_greige_id = a.id
    INNER JOIN master_kain c
        ON c.id = b.id_item
    INNER JOIN sales_orders i
        ON i.kode_so = a.no_so
    " . $this->sambung_greige() . "

    WHERE
        (a.status_inv IS NULL $ikut_knit)
        AND a.tipe_pengeluaran = 'Penjualan'
        AND i.id = $id_sj
) barcode_item

GROUP BY
    kain_id,
    harga,
    sj

ORDER BY
    MIN(sj) ASC ");

    return $hasil->result_array();
}

function cari_sj_knitting($id_sj, $profit_center, $ikut = array())
{
        //Database SignalBit
    $ikut_knit = $this->sj_ikut_sql($ikut, 'a.id');
    $db_nag = $this->load->database('db_nag', TRUE);
    $db_pgsql = $this->load->database('db_pgsql', TRUE);
    $hasil  = [];

    // $hasil = $db_pgsql->query("SELECT MAX(i.kode_so) AS no_so, MAX(kode_out) AS sj, MAX(tgl_pengeluaran) AS bppbdate, MAX(kode_out) AS shipping_number, '-' AS ws, MAX(lab_dip) AS styleno, '-' AS product_group, MAX(nama_kain) AS product_item, MAX(warna) AS color, '-' AS size, MAX(i.currency) AS curr, MAX(g.nama_unit) AS uom, MAX(qty_meter) AS qty, ROUND(MAX(coalesce(harga_shipment,0)),4) AS unit_price, ROUND(MAX(qty_meter) * ROUND(MAX(coalesce(harga_shipment,0)),4), 4) AS total_price, MAX(a.no_so) AS id_so, MAX(a.id) AS id_bppb, 'GRADE A' AS grade, 'A' AS grade, MAX(h.nama_unit) AS uom_so, MAX(CASE WHEN h.nama_unit = 'Meter' THEN meter WHEN h.nama_unit = 'Yard' THEN yard ELSE qty_netto END) AS qty_so, ROUND(MAX(coalesce(harga,0)),4) AS unit_price_so, ROUND(MAX(CASE WHEN h.nama_unit = 'Meter' THEN meter WHEN h.nama_unit = 'Yard' THEN yard ELSE qty_netto END) * ROUND(MAX(coalesce(harga,0)),4), 4) AS total_price_so,  MAX(i.po_konsumen) AS po_konsumen, MAX(mk.kode_konsumen) AS kode_konsumen 
    //     FROM official_out_h a 
    //     INNER JOIN official_out_barcode b ON b.id_official = a.id 
    //     INNER JOIN master_kain c ON c.id = b.kain_id 
    //     LEFT JOIN master_kain_detail d ON d.id = b.detail_kain_id 
    //     INNER JOIN sales_orders i ON i.id = a.no_so
    //     INNER JOIN detail_so e ON e.sales_order_id = i.id  and e.master_kain_id = b.kain_id
    //     LEFT JOIN master_unit g ON g.id = e.id_unit_sales_order_shipment 
    //     LEFT JOIN master_unit h ON h.id = e.id_unit_sales_order
    //     INNER JOIN master_konsumen mk ON mk.id = i.konsumen_id
    //     WHERE a.status_inv is null and a.tipe_pengeluaran = 'Penjualan' AND a.no_so = '$id_sj' AND harga != 0 GROUP BY b.id, harga ORDER BY MIN(kode_out) ASC ");

    $hasil = $db_pgsql->query("SELECT
    MAX(no_so) AS no_so,
    MAX(sj) AS sj,
    MAX(bppbdate) AS bppbdate,
    MAX(shipping_number) AS shipping_number,
    '-' AS ws,
    MAX(styleno) AS styleno,
    '-' AS product_group,
    MAX(product_item) AS product_item,
    MAX(color) AS color,
    '-' AS size,
    MAX(curr) AS curr,
   MAX(uom_so) AS uom,

    SUM(qty_so) AS qty,

    ROUND(MAX(harga),4) AS unit_price,

    ROUND(SUM(qty_so) * ROUND(MAX(harga),4),4) AS total_price,

    MAX(id_so) AS id_so,
    MAX(id_bppb) AS id_bppb,

    'GRADE A' AS grade,
    'A' AS grade_code,

    MAX(uom_so) AS uom_so,

    SUM(qty_so) AS qty_so,

    ROUND(MAX(harga),4) AS unit_price_so,

    ROUND(SUM(qty_so) * ROUND(MAX(harga),4),4) AS total_price_so,

    MAX(po_konsumen) AS po_konsumen,
    MAX(kode_konsumen) AS kode_konsumen

FROM (
    SELECT
        b.id AS barcode_id,
        i.kode_so AS no_so,
        kode_out AS sj,
        tgl_pengeluaran AS bppbdate,
        kode_out AS shipping_number,
        lab_dip AS styleno,
        nama_kain AS product_item,
        warna AS color,
        i.currency AS curr,
        MAX(g.nama_unit) AS uom,
        MAX(qty_meter) AS qty_meter,
        MAX(COALESCE(harga_shipment,0)) AS harga_shipment,
        a.no_so AS id_so,
        a.id AS id_bppb,
        MAX(h.nama_unit) AS uom_so,
        MAX(
            CASE
                WHEN h.nama_unit = 'Meter' THEN meter
                WHEN h.nama_unit = 'Yard' THEN yard
                ELSE qty_netto
            END
        ) AS qty_so,
        MAX(COALESCE(harga,0)) AS harga,
        b.kain_id AS kain_id,
        -- PO yang dicetak = PO buyer; po_konsumen cuma cadangan untuk data lama.
        " . $this->_sql_po_buyer('i') . " AS po_konsumen,
        mk.kode_konsumen AS kode_konsumen

    FROM official_out_h a
    INNER JOIN official_out_barcode b
        ON b.id_official = a.id
    INNER JOIN master_kain c
        ON c.id = b.kain_id
    LEFT JOIN master_kain_detail d
        ON d.id = b.detail_kain_id
    INNER JOIN sales_orders i
        ON i.id = a.no_so
    INNER JOIN detail_so e
        ON e.sales_order_id = i.id
       AND e.master_kain_id = b.kain_id
    LEFT JOIN master_unit g
        ON g.id = e.id_unit_sales_order_shipment
    LEFT JOIN master_unit h
        ON h.id = e.id_unit_sales_order
    INNER JOIN master_konsumen mk
        ON mk.id = i.konsumen_id

    WHERE
        (a.status_inv IS NULL $ikut_knit)
        AND a.tipe_pengeluaran = 'Penjualan'
        AND a.no_so = '$id_sj'
        AND harga <> 0

    GROUP BY
        b.id, i.kode_so, kode_out, tgl_pengeluaran, lab_dip, nama_kain, warna,
        i.currency, a.no_so, a.id, b.kain_id, i.po_buyer, i.po_konsumen, mk.kode_konsumen
) barcode_item

GROUP BY
    kain_id,
    harga,
    harga_shipment,
    sj

ORDER BY
    MIN(sj) ASC ");

    // SJ greige (GG/OUT) ikut ditawarkan di sini - bentuk barisnya sudah
    // disamakan, jadi layar memperlakukannya persis seperti baris OFC/OUT.
    return array_merge($hasil->result_array(), $this->sj_knitting_greige($id_sj, $ikut));
}

function simpan_invoice_detail_knitting_temporary($data)
{
    $this->db->insert_batch('tbl_invoice_detail_knitting_temp', $data);
    return $this->db->insert_id();
}

function load_invoice_detail_knitting_temporary()
{
    $hasil = $this->db->query("SELECT id_bppb, so_number, bppb_number, sj_date, shipp_number, ws, styleno, product_group, product_item, color, size, curr, uom, qty, unit_price, disc, total_price, uom_ship, qty_ship, unit_price_ship, total_price_ship, po_konsumen, id_konsumen FROM tbl_invoice_detail_knitting_temp");
    return $hasil->result_array();
}

function cari_other_charges()
{

    $hasil = $this->db->query("select id, nama_pilihan from tbl_pilihan_ar where ctg_pilihan = 'other charge invoice' and status = 'Y'");
    return $hasil->result_array();
    
}

function simpan_invoice_detail_knitting($data)
{
    $this->db->insert_batch('tbl_invoice_detail_knitting', $data);
    return $this->db->insert_id();
}

/**
 * Simpan rekap invoice knitting.
 *
 * Kolom yang belum ada di database disaring dulu - sama alasannya dengan
 * simpan_invoice_pot(): layar mengirim dp_cbd (Advance) ke sini juga.
 */
function simpan_invoice_pot_knitting($data)
{
    $bersih = $this->_saring_kolom('tbl_invoice_pot_knitting', (array) $data);
    if (!$bersih) { return 0; }
    $this->db->insert_batch('tbl_invoice_pot_knitting', $bersih);
    return $this->db->insert_id();
}

function simpan_other_charge_invoice($data)
{
    $this->db->insert_batch('tbl_invoice_other_charge', $data);
    return $this->db->insert_id();
}

function report_invoice_detail_knitting($id)
{
    $hasil = $this->db->query("(SELECT styleno, product_group, product_item, color, size, qty, format(round(unit_price,3),3) unit_price, disc, FORMAT(total_price, 2) AS total_price, uom, curr, id_bppb,po_konsumen
       FROM tbl_invoice_detail_knitting
       WHERE id_book_invoice = '$id' ORDER BY id_bppb asc)
       UNION
       (select c.styleno, c.product_group, nama_pilihan product_item, c.color, '' size, a.qty, format(round(a.price,3),3) unit_price, 0 disc, FORMAT(a.total, 2) AS total_price, c.uom, c.curr, c.id_bppb,GROUP_CONCAT(DISTINCT po_konsumen SEPARATOR ', ') po_konsumen from tbl_invoice_other_charge a INNER JOIN tbl_pilihan_ar b on b.id = a.id_ctg INNER JOIN tbl_invoice_detail_knitting c on c.id_book_invoice = a.id_book_invoice WHERE a.id_book_invoice = '$id' group by a.id) ");
    return $hasil->result_array();
}

function report_invoice_pot_knitting($id)
{
    $hasil = $this->db->query("SELECT id, id_book_invoice, FORMAT(total, 2) AS total, FORMAT(discount, 2) AS discount, FORMAT(dp, 2) AS dp, 
      FORMAT(retur, 2) AS retur, FORMAT(twot, 2) AS twot, FORMAT(vat, 2) AS vat, FORMAT(total_other, 2) AS total_other, FORMAT(grand_total, 2) AS grand_total 
      FROM tbl_invoice_pot_knitting 
      WHERE id_book_invoice = '$id' ");
    return $hasil->row_array();
}


function get_konsumen_invoice($id)
{
    $hasil = $this->db->query("SELECT supplier, alamat from tbl_invoice_detail_knitting a INNER JOIN mastersupplier b on b.knitting_code = a.id_konsumen where id_book_invoice = '$id' limit 1 ");
    return $hasil->row_array();
}

function group_curr_knitting($id)
{
    $hasil = $this->db->query("SELECT DISTINCT curr, uom
       FROM tbl_invoice_detail_knitting
       WHERE id_book_invoice = '$id' ");
    return $hasil->row_array();
}



function cancel_doc_reverse($id)
{
    $hasil = $this->db->query("UPDATE tbl_reverse_h SET status = 'CANCEL' WHERE id = '$id' ");

    $query = $this->db->query("SELECT rvs_number FROM tbl_reverse_h WHERE id = '$id'");
    $row = $query->row();
    $rvs_number = $row->rvs_number;

    $update_det = $this->db->query("UPDATE tbl_reverse_det SET status = 'N' WHERE rvs_number = '$rvs_number' ");

    return $hasil;
}


function load_user_corporate_report($user)
{
    $hasil = $this->db->query("SELECT b.user, a.menu, b.base_url, a.menu_status
       FROM tbl_user_role AS a INNER JOIN 
       tbl_user_access AS b ON a.id = b.menu_id
       WHERE b.user = '$user' AND a.menu_status = 'corporate_report' and a.status = 'Y'");
    return $hasil->result_array();
}


function cari_kartu_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {
        $where = "";
    } else {
        $where = "WHERE id_customer = '$id_cus'";
    }

    $hasil = $this->db->query("SELECT a.*, ifnull(b.duedate_update,duedate) duedate_update from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = 'IDR', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) >= '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) < '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging
        from (select a.*, ((sal_awl + tambah) - bayar) total, ROUND(IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))),2) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= '$dt_dari_alk',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$dt_dari_alk',COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
            (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAG'
                UNION
                SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAK'
                UNION
                SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
                FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
                FROM  tbl_invoice_nb AS a INNER JOIN 
                mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
                tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
                tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
                tbl_duedate AS h ON a.id = h.id_invoice left join
                saldoawal_ar as g on g.no_invoice = a.no_inv
                where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk'
                union                                                                     
                select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
            (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
            (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
            (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a LEFT JOIN (select no_invoice, max(duedate_update) duedate_update from tbl_duedate_update_det where status = 'Y' GROUP BY no_invoice) b on b.no_invoice = a.no_invoice $where");

return $hasil->result_array();

}


function cari_summary_ar_new($dt_dari_alk, $dt_sampai_alk, $id_cus)
{

    if ($id_cus == "all_customer") {
        $where = "";
    } else {
        $where = "WHERE id_customer = '$id_cus'";
    }

    $hasil = $this->db->query("SELECT shipp, id_customer, customer, curr, IF(curr = 'USD',sum(total),0) foreign_curr, sum(eqv_idr) eqv_idr , SUM(amt_aging_0) not_due, SUM(amt_aging_1) amt_aging_1, SUM(amt_aging_2) amt_aging_2, SUM(amt_aging_3) amt_aging_3, SUM(amt_aging_4) amt_aging_4, SUM(amt_aging_5) amt_aging_5, SUM(amt_aging_6) amt_aging_6, SUM(amt_aging_7) amt_aging_7, SUM(tot_aging) tot_aging , SUM(readydue) ready_due, SUM(hasil_bln1) jml_bln1, SUM(hasil_bln2) jml_bln2, SUM(hasil_bln3) jml_bln3, SUM(hasil_bln4) jml_bln4, SUM(hasil_bln5) jml_bln5, SUM(hasil_bln6) jml_bln6,SUM(tot_jatem) tot_aging2 from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = 'IDR', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) > '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) <= '$dt_sampai_alk' THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging
        from (select a.*, ((sal_awl + tambah) - bayar) total, ROUND(IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))),2) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= '$dt_dari_alk',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$dt_dari_alk',COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF('$dt_sampai_alk',duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$dt_sampai_alk','%m') fil_bln1,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$dt_sampai_alk','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$dt_sampai_alk','%Y') fil_thn, IF(duedate <= '$dt_sampai_alk',amount1,0) ready_due from 
            (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAG'
                UNION
                SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and '$dt_sampai_alk' and a.profit_center = 'NAK'
                UNION
                SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
                FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
                FROM  tbl_invoice_nb AS a INNER JOIN 
                mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
                tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
                tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
                tbl_duedate AS h ON a.id = h.id_invoice left join
                saldoawal_ar as g on g.no_invoice = a.no_inv
                where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$dt_sampai_alk'
                union                                                                     
                select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
            (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$dt_dari_alk' and '$dt_sampai_alk' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
            (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$dt_dari_alk' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
            (select IF((select id from tbl_tgl_tb where tgl_akhir = '$dt_sampai_alk') != '',(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = '$dt_sampai_alk' and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a $where GROUP BY id_customer,shipp");

return $hasil->result_array();

}

function get_pilihan_duedate_update()
{
    $hasil = $this->db->query("SELECT id, kode_pilihan, nama_pilihan FROM tbl_pilihan_ar where ctg_pilihan = 'duedate update' ");
    return $hasil->result_array();
}

function cari_data_reff_duedate($dt_dari_doc, $dt_sampai_doc, $id_customer, $doc_type)
{
    if ($dt_dari_doc === 'all' || $dt_sampai_doc === 'all') {
        $dt_dari_doc   = '2000-01-01';
        $dt_sampai_doc = '2099-12-31';
    }

    if ($doc_type == 'INV') {

        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND id_customer = '$id_customer' ";
        }

        $hasil = $this->db->query("select no_invoice, id_customer, customer, inv_date, duedate, top, curr, rate, total, eqv_idr from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = 'IDR', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) >= CURRENT_DATE() THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) < CURRENT_DATE() THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging
        from (select a.*, ((sal_awl + tambah) - bayar) total, ROUND(IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))),2) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= CURRENT_DATE(),0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= CURRENT_DATE(),COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT(CURRENT_DATE(),'%m') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),'%Y') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due from 
            (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and CURRENT_DATE() and a.profit_center = 'NAG'
                UNION
                SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and CURRENT_DATE() and a.profit_center = 'NAK'
                UNION
                SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
                FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
                FROM  tbl_invoice_nb AS a INNER JOIN 
                mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
                tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
                tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
                tbl_duedate AS h ON a.id = h.id_invoice left join
                saldoawal_ar as g on g.no_invoice = a.no_inv
                where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and CURRENT_DATE()
                union                                                                     
                select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
            (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
            (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < CURRENT_DATE() and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
            (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a where inv_date >= '$dt_dari_doc' AND inv_date <= '$dt_sampai_doc' ".$where." ");

        return $hasil->result_array();
    } elseif ($doc_type == 'DBN'){
        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND id_customer = '$id_customer' ";
        }

        $hasil = $this->db->query("select no_invoice, id_customer, customer, inv_date, duedate, top, from_curr curr, rate, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) AS total, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) * IFNULL(rate,1) AS eqv_idr from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT(CURRENT_DATE(),'%m') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),'%Y') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and CURRENT_DATE()
            union

            select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < CURRENT_DATE() and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,GROUP_CONCAT(DISTINCT supplier SEPARATOR ' | ') supplier from tbl_debitnote_det where supplier != '-' AND supplier != '' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a order by no_invoice asc) a WHERE ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) > 0 and inv_date >= '$dt_dari_doc' AND inv_date <= '$dt_sampai_doc' ".$where." ");

        return $hasil->result_array();
    }else{
        if ($id_customer == 'ALL') {
            $where = "";
        }else{
            $where = "AND id_customer = '$id_customer' ";
        }

        $hasil = $this->db->query("select * from (select no_invoice, id_customer, customer, inv_date, duedate, top, curr, rate, total, eqv_idr from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = 'IDR', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) >= CURRENT_DATE() THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) < CURRENT_DATE() THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging
        from (select a.*, ((sal_awl + tambah) - bayar) total, ROUND(IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))),2) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= CURRENT_DATE(),0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= CURRENT_DATE(),COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT(CURRENT_DATE(),'%m') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),'%Y') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due from 
            (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and CURRENT_DATE() and a.profit_center = 'NAG'
                UNION
                SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between '2022-05-01' and CURRENT_DATE() and a.profit_center = 'NAK'
                UNION
                SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
                FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
                FROM  tbl_invoice_nb AS a INNER JOIN 
                mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
                tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
                tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
                tbl_duedate AS h ON a.id = h.id_invoice left join
                saldoawal_ar as g on g.no_invoice = a.no_inv
                where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and CURRENT_DATE()
                union                                                                     
                select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
            (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
            (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < CURRENT_DATE() and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
            (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a where inv_date >= '$dt_dari_doc' AND inv_date <= '$dt_sampai_doc'
                        UNION
select no_invoice, id_customer, customer, inv_date, duedate, top, from_curr curr, rate, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) AS total, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) * IFNULL(rate,1) AS eqv_idr from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,'-',supplier) supplier,IF(from_curr = 'IDR','1',rate) rate,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT(CURRENT_DATE(),'%m') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),'%m') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),'%Y') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS inv_date,DATE_FORMAT(a.tgl_dn, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = 'USD',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != 'CANCEL' and a.tgl_dn between '2022-05-01' and CURRENT_DATE()
            union

            select no_invoice, customer, '' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like '%DN/%'
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk >= '2022-05-01' and b.tgl_alk < CURRENT_DATE() and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,GROUP_CONCAT(DISTINCT supplier SEPARATOR ' | ') supplier from tbl_debitnote_det where supplier != '-' AND supplier != '' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'HARIAN' AND curr = 'USD'),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = 'PAJAK' AND curr = 'USD')) rate) rate) a) a order by no_invoice asc) a WHERE ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) > 0 and inv_date >= '$dt_dari_doc' AND inv_date <= '$dt_sampai_doc') a where 1=1 ".$where." ");

        return $hasil->result_array();
    }

}


function simpan_duedate_temp($data)
{
    $insert = $this->db->insert_batch('tbl_duedate_update_temp', $data);

    return $insert; // jumlah row yg berhasil
}


function delete_data_reff_duedate($user)
{
    $this->db->where('created_by', $user);
    return $this->db->delete('tbl_duedate_update_temp');
}

function load_doc_duedate_temp($user)
{
    $hasil = $this->db->query("select no_dokumen, tgl_dokumen, duedate, id_customer, supplier customer, curr, total_invoice, amount, deskripsi from tbl_duedate_update_temp a INNER JOIN mastersupplier b on b.id_supplier = a.id_customer where a.created_by = '$user'");
    return $hasil->result_array();
}

function get_kode_duedate_update()
{
    $q = $this->db->query("SELECT doc_number, MAX(right(doc_number, 5)) AS kd_max FROM tbl_duedate_update_h WHERE YEAR(created_date) = YEAR(CURRENT_DATE()) AND MONTH(created_date) = MONTH(CURRENT_DATE()) ");
        //
    $kd = "";
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $k) {
            $tmp = ((int)$k->kd_max) + 1;
            $kd = sprintf("%05s", $tmp);
        }
    } else {
        $kd = "00001";
    }
    date_default_timezone_set('Asia/Jakarta');
    return "DDU/" . date('my'). "/" . $kd;
}



function cari_list_duedate_update($dari, $sampai)
{
    if ($dari != 'all' && $sampai != 'all') {
        $this->db->where('DATE(created_date) >=', $dari);
        $this->db->where('DATE(created_date) <=', $sampai);
    }

    $this->db->select("
        id,
        doc_number,
        duedate_update,
        IF(keterangan = '', '-', keterangan) AS keterangan,
        status,
        CONCAT(created_by,' (',created_date,')') AS user_create
    ");

    $this->db->from('tbl_duedate_update_h');
    $this->db->order_by('id', 'DESC');

    return $this->db->get()->result_array();
}

function cari_detail_duedate_update($id)
{
    $hasil = $this->db->query("select a.doc_number, c.no_invoice, c.sj_date, b.duedate_update, d.supplier customer, b.curr, b.amount, b.keterangan, if(b.status = 'Y','POST','CANCEL') status from tbl_duedate_update_h a INNER JOIN tbl_duedate_update_det b on a.doc_number = b.doc_number INNER JOIN tbl_book_invoice c on c.no_invoice = b.no_invoice INNER JOIN mastersupplier d on d.id_supplier = c.id_customer where a.id = '$id'
UNION
select a.doc_number, c.no_invoice, c.sj_date, b.duedate_update, c.customer, b.curr, b.amount, b.keterangan, if(b.status = 'Y','POST','CANCEL') status from tbl_duedate_update_h a INNER JOIN tbl_duedate_update_det b on a.doc_number = b.doc_number INNER JOIN (select * from saldoawal_ar where no_invoice like '%EXIM%') c on c.no_invoice = b.no_invoice  where a.id = '$id' ");
    return $hasil->result_array();
}


function cancel_duedate_update($id, $doc_number, $user_cancel)
{
    $this->db->trans_start();

    // update header
    $this->db->where('doc_number', $doc_number);
    $this->db->update('tbl_duedate_update_h', [
        'status'      => 'CANCEL',
        'cancel_by'   => $user_cancel,
        'cancel_date' => date('Y-m-d H:i:s')
    ]);

    // update detail
    $this->db->where('doc_number', $doc_number); 
    $this->db->update('tbl_duedate_update_det', [
        'status' => 'N'
    ]);

    $this->db->trans_complete();

    return $this->db->trans_status(); 

}



    /**
     * Baris SJ milik booking invoice yang dibuat dari menu Invoice EXIM.
     *
     * Booking dari EXIM sudah membawa baris SJ-nya sendiri (dipilih di aplikasi
     * nds_wip dan disimpan ke tbl_book_invoice_exim_det), jadi di layar Create
     * Invoice barisnya tinggal ditampilkan - user tidak boleh memilih ulang.
     * Booking yang dibuat dari menu Book Invoice AR tidak punya baris di sini,
     * hasilnya kosong, dan user memilih SJ seperti biasa lewat Add SO.
     *
     * Nama kolomnya sengaja diubah agar sama dengan keluaran cari_sj() /
     * cari_sj_knitting(), supaya layarnya tidak perlu membedakan asal data.
     */
    function cari_sj_exim($id_book_invoice)
    {
        if (!$this->db->table_exists('tbl_book_invoice_exim_det')) {
            return array();
        }
        $kolom = $this->db->list_fields('tbl_book_invoice_exim_det');
        $po = in_array('po_konsumen', $kolom) ? 'po_konsumen' : "'' AS po_konsumen";
        // Angka tagih knitting - kolomnya ada sesudah migrasi 20261008.
        $tagih = in_array('qty_tagih', $kolom, TRUE)
            ? 'uom_tagih, qty_tagih, unit_price_tagih, total_price_tagih'
            : "NULL AS uom_tagih, 0 AS qty_tagih, 0 AS unit_price_tagih, 0 AS total_price_tagih";

        $sql = "SELECT asal, id_bppb, id_baris, id_so,
                       so_number AS no_so, bppb_number AS sj, sj_date AS bppbdate,
                       shipp_number AS shipping_number, ws, styleno, product_group,
                       product_item, color, size, curr, uom, qty, unit_price, disc,
                       total_price, $tagih, $po, 'GRADE A' AS grade
                  FROM tbl_book_invoice_exim_det
                 WHERE id_book_invoice = ?
                 ORDER BY id";
        $baris = $this->db->query($sql, array((int) $id_book_invoice))->result_array();
        $baris = $this->_pakai_billing_sj($baris);
        return $this->lengkapi_grade_nag($this->lengkapi_konsumen_knitting($baris));
    }

    /**
     * Baris SJ knitting dipakai dengan angka BILLING-nya.
     *
     * Knitting punya dua angka untuk SJ yang sama: KIRIM - satuan & qty yang
     * benar-benar dikirim, dipakai layar & cetakan Invoice EXIM - dan TAGIH,
     * yang ditagihkan ke customer. Invoice AR menagih, jadi yang dipakai di
     * sini angka tagihnya.
     *
     * Angka kirimnya tetap dibawa (qty_kirim, uom_kirim, unit_price_kirim,
     * total_price_kirim) supaya layar masih bisa menyebut keduanya tanpa
     * menanyakan ulang ke database.
     *
     * Baris tanpa angka tagih - garment, dan booking knitting yang dibuat
     * sebelum kolomnya ada - tidak disentuh sama sekali.
     */
    private function _pakai_billing_sj($baris)
    {
        // Cast-nya di luar foreach: "foreach ((array) $x as &$r)" mengikat
        // referensi ke salinan hasil cast, jadi perubahannya tidak tersimpan.
        $baris = (array) $baris;
        foreach ($baris as &$r) {
            $qty = isset($r['qty_tagih']) ? (float) $r['qty_tagih'] : 0;
            if ($qty <= 0) { continue; }

            $r['uom_kirim']         = isset($r['uom']) ? $r['uom'] : null;
            $r['qty_kirim']         = isset($r['qty']) ? $r['qty'] : 0;
            $r['unit_price_kirim']  = isset($r['unit_price']) ? $r['unit_price'] : 0;
            $r['total_price_kirim'] = isset($r['total_price']) ? $r['total_price'] : 0;

            $uom = trim((string) (isset($r['uom_tagih']) ? $r['uom_tagih'] : ''));
            if ($uom !== '') { $r['uom'] = $uom; }
            $r['qty']         = $r['qty_tagih'];
            $r['unit_price']  = isset($r['unit_price_tagih']) ? $r['unit_price_tagih'] : 0;
            $r['total_price'] = isset($r['total_price_tagih']) ? $r['total_price_tagih'] : 0;
        }
        unset($r);
        return $baris;
    }

    /**
     * Grade asli baris SJ garment.
     *
     * Booking dari menu Invoice EXIM tidak menyimpan grade, padahal grade
     * dipakai mencari COA: layar lama mengirim 'A' / 'B' (lihat cari_sj -
     * IF(grade='GRADE A','A','B')), dan mastercoa_v2 dicocokkan dengan LIKE.
     * Kalau dibiarkan 'GRADE A', SJ grade B ikut memakai COA grade A. Nilainya
     * dibaca ulang dari bppb lewat id_bppb, jadi booking lama pun ikut benar.
     *
     * Baris knitting tidak disentuh: di layar lama pun grade-nya selalu
     * 'GRADE A' (cari_sj_knitting), jadi bentuknya memang sudah sama.
     */
    private function lengkapi_grade_nag($baris)
    {
        $id_bppb = array();
        foreach ((array) $baris as $r) {
            if (strtoupper((string) (isset($r['asal']) ? $r['asal'] : '')) !== 'NAG') {
                continue;
            }
            $b = trim((string) (isset($r['id_bppb']) ? $r['id_bppb'] : ''));
            if ($b !== '') {
                $id_bppb[$b] = true;
            }
        }
        if (!$id_bppb) {
            return $baris;
        }

        $db_nag = $this->load->database('db_nag', TRUE);
        $in = implode(',', array_map(array($db_nag, 'escape'), array_keys($id_bppb)));
        $peta = array();
        foreach ($db_nag->query("SELECT id, grade FROM bppb WHERE id IN ($in)")->result_array() as $b) {
            $peta[(string) $b['id']] = strtoupper(trim((string) $b['grade'])) === 'GRADE A' ? 'A' : 'B';
        }

        foreach ($baris as &$r) {
            if (strtoupper((string) (isset($r['asal']) ? $r['asal'] : '')) !== 'NAG') {
                continue;
            }
            $kunci = (string) (isset($r['id_bppb']) ? $r['id_bppb'] : '');
            if (isset($peta[$kunci])) {
                $r['grade'] = $peta[$kunci];
            }
        }
        unset($r);

        return $baris;
    }

    /**
     * Tempelkan kode konsumen (dan PO-nya kalau kosong) ke baris SJ knitting.
     *
     * Booking dari menu Invoice EXIM tidak menyimpan kode konsumen - kolom yang
     * ada cuma po_konsumen - padahal tbl_invoice_detail_knitting.id_konsumen
     * mengisinya waktu Create Invoice, jadi kolomnya ikut kosong. Daripada
     * menambah kolom baru di tabel booking (booking lama tetap kosong), datanya
     * diambil dari database knitting lewat id_so. Baris garment tidak disentuh.
     */
    private function lengkapi_konsumen_knitting($baris)
    {
        $id_so = array();
        foreach ((array) $baris as $r) {
            if (strtoupper((string) (isset($r['asal']) ? $r['asal'] : '')) !== 'NAK') {
                continue;
            }
            $so = trim((string) (isset($r['id_so']) ? $r['id_so'] : ''));
            if ($so !== '') {
                $id_so[$so] = true;
            }
        }
        if (!$id_so) {
            return $baris;
        }

        $db_pgsql = $this->load->database('db_pgsql', TRUE);
        $in = implode(',', array_map(array($db_pgsql, 'escape'), array_keys($id_so)));
        $peta = array();
        foreach ($db_pgsql->query("
            SELECT i.id AS id_so, mk.kode_konsumen,
                   " . $this->_sql_po_buyer('i') . " AS po_konsumen
              FROM sales_orders i
        INNER JOIN master_konsumen mk ON mk.id = i.konsumen_id
             WHERE i.id IN ($in)
        ")->result_array() as $k) {
            $peta[(string) $k['id_so']] = $k;
        }

        foreach ($baris as &$r) {
            if (strtoupper((string) (isset($r['asal']) ? $r['asal'] : '')) !== 'NAK') {
                $r['kode_konsumen'] = isset($r['kode_konsumen']) ? $r['kode_konsumen'] : '';
                continue;
            }
            $k = isset($peta[(string) $r['id_so']]) ? $peta[(string) $r['id_so']] : null;
            $r['kode_konsumen'] = $k ? $k['kode_konsumen'] : '';
            // PO-nya sudah ikut waktu booking; ini cuma jaring pengaman untuk
            // booking lama yang dibuat sebelum kolom po_konsumen ada.
            if ($k && trim((string) (isset($r['po_konsumen']) ? $r['po_konsumen'] : '')) === '') {
                $r['po_konsumen'] = $k['po_konsumen'];
            }
        }
        unset($r);

        return $baris;
    }

    /** Rekap uang booking dari Invoice EXIM (DP, Return, persen VAT, dst). */
    function cari_pot_exim($id_book_invoice)
    {
        if (!$this->db->table_exists('tbl_book_invoice_exim_pot')) {
            return null;
        }
        $baris = $this->db->query(
            "SELECT total, discount, dp, dp_cbd, retur, twot, vat_persen, vat, grand_total
               FROM tbl_book_invoice_exim_pot
              WHERE id_book_invoice = ? LIMIT 1",
            array((int) $id_book_invoice)
        )->row_array();
        return $baris ? $baris : null;
    }

    // ── Supporting document Create Invoice ──────────────────────────────────
    // Bentuknya sengaja sama dengan blok Debit Note di atas. Tabelnya dibuat
    // manual lewat migrations/20260923b_invoice_supporting_document.sql -
    // selama belum dibuat, invoice tetap tersimpan, hanya dokumennya yang
    // dilewati (user diberi tahu setelah save).
    function inv_doc_tabel_siap()
    {
        return $this->db->table_exists('tbl_invoice_doc');
    }

    /** Header booking invoice seadanya - dipakai untuk memeriksa izin upload. */
    function inv_doc_header($id_inv)
    {
        $row = $this->db->query(
            "SELECT id, no_invoice, status FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array((int) $id_inv)
        )->row_array();
        return $row ? $row : null;
    }

    /**
     * Lampiran boleh ditambah/dihapus selama invoice-nya belum disetujui penuh.
     * DRAFT: booking baru dibuat, POST: invoice baru tersimpan, FIRST APPROVED:
     * masih menunggu persetujuan kedua.
     */
    function inv_doc_bisa_diubah($status)
    {
        return in_array(strtoupper((string) $status), array('DRAFT', 'POST', 'FIRST APPROVED'), true);
    }

    function simpan_inv_doc($data)
    {
        return $this->db->insert('tbl_invoice_doc', $data);
    }

    /** Dokumen 1 invoice (kosong kalau tabelnya belum dibuat). */
    function get_inv_docs($id_inv)
    {
        if (!$this->inv_doc_tabel_siap()) {
            return array();
        }
        return $this->db->order_by('id', 'ASC')
            ->get_where('tbl_invoice_doc', array('id_inv' => (int) $id_inv))
            ->result_array();
    }

    function get_inv_doc($id)
    {
        if (!$this->inv_doc_tabel_siap()) {
            return null;
        }
        return $this->db->get_where('tbl_invoice_doc', array('id' => (int) $id))->row_array();
    }

    /** Baris dokumen dihapus disini; file fisiknya dihapus di controller. */
    function hapus_inv_doc($id)
    {
        $doc = $this->get_inv_doc($id);
        if (!$doc) {
            return null;
        }
        $this->db->delete('tbl_invoice_doc', array('id' => $doc['id']));
        return $doc;
    }

    // ── Penyaring SJ & pratinjau PDF untuk layar Create Invoice ─────────────

    /**
     * SJ yang sudah dipilih di menu Invoice EXIM tapi invoice-nya belum dibuat
     * di AR. Barisnya masih menumpuk di tbl_book_invoice_exim_det dan status
     * di bppb / official_out_h SENGAJA belum ditandai (lihat migrasinya), jadi
     * pencarian SJ manual masih memunculkannya - padahal sudah "dipesan"
     * booking lain. Daftar ini yang dipakai menyaringnya.
     *
     * Hasilnya array kunci "ASAL|ID_BPPB", mis. array('NAG|10231' => true).
     * Booking yang sedang dibuka ($kecuali) tidak ikut disaring - barisnya
     * memang milik invoice yang sedang dibuat.
     */
    function sj_terpakai_exim($kecuali = null)
    {
        if (!$this->db->table_exists('tbl_book_invoice_exim_det')) {
            return array();
        }

        $sql = "SELECT d.asal, d.id_bppb, d.bppb_number
                  FROM tbl_book_invoice_exim_det d
            INNER JOIN tbl_book_invoice h ON h.id = d.id_book_invoice
                 WHERE UPPER(IFNULL(h.status, '')) NOT IN ('CANCEL', 'CANCELED', 'CANCELLED')";
        $ikat = array();
        if ($kecuali !== null && $kecuali !== '' && (int) $kecuali > 0) {
            $sql .= " AND d.id_book_invoice <> ?";
            $ikat[] = (int) $kecuali;
        }

        $daftar = array();
        foreach ($this->db->query($sql, $ikat)->result_array() as $baris) {
            $daftar[$this->kunci_sj_terpakai(
                $baris['asal'], $baris['id_bppb'],
                isset($baris['bppb_number']) ? $baris['bppb_number'] : ''
            )] = true;
        }
        return $daftar;
    }

    /**
     * Kunci sebuah baris SJ untuk dicocokkan dengan daftar SJ yang sudah
     * dipakai invoice EXIM.
     *
     * Khusus knitting nomor SJ-nya ikut jadi kunci: sumbernya dua tabel -
     * official_out_h (OFC/OUT) dan gp_out_greige_h (GG/OUT) - yang urutan
     * id-nya jalan sendiri-sendiri, jadi id saja tidak cukup membedakan. Tanpa
     * ini, SJ GG/OUT yang masih bebas ikut hilang dari layar cuma karena ada
     * SJ OFC/OUT ber-id sama yang sudah dipakai invoice lain.
     *
     * Baris knitting lama yang nomornya tidak ikut tersimpan pasti OFC/OUT -
     * greige baru ada belakangan - jadi jatuhnya ke situ.
     */
    function kunci_sj_terpakai($asal, $id_bppb, $no_sj = '')
    {
        $asal = strtoupper(trim((string) $asal));
        if ($asal !== 'NAK') {
            return $asal . '|' . (string) $id_bppb;
        }

        $tipe = strtoupper(trim(strtok((string) $no_sj, '/')));
        return $asal . '|' . ($tipe === '' ? 'OFC' : $tipe) . '|' . (string) $id_bppb;
    }

    /**
     * Header invoice untuk PRATINJAU PDF - dipanggil sebelum invoice-nya
     * tersimpan, jadi tidak boleh ikut membaca tbl_invoice_detail seperti
     * report_invoice(). Term of payment & bank diambil dari pilihan yang
     * sedang ada di layar, bukan dari booking (booking-nya belum di-update).
     */
    function preview_header_invoice($id_inv, $id_top, $id_bank)
    {
        $hasil = $this->db->query(
            "SELECT a.no_invoice, b.Supplier AS customer,
                    IFNULL(b.alamat, '-') alamat, IFNULL(b.Phone, '-') AS phone,
                    a.profit_center, UPPER(c.type) AS type, a.shipp,
                    d.type AS type_top, d.top,
                    e.no_rek, e.nama_bank, e.v_bankaddress, e.curr, e.v_swiftcode
               FROM tbl_book_invoice AS a
         INNER JOIN mastersupplier AS b ON a.id_customer = b.Id_Supplier
          LEFT JOIN tbl_type       AS c ON a.id_type = c.id_type
          LEFT JOIN tbl_master_top AS d ON d.id = ?
          LEFT JOIN masterbank     AS e ON e.id = ?
              WHERE a.id = ? LIMIT 1",
            array((int) $id_top, (int) $id_bank, (int) $id_inv)
        )->row_array();
        return $hasil ? $hasil : null;
    }

    /** Nama & alamat konsumen knitting - dipakai pratinjau, karena
     *  get_konsumen_invoice() membaca tabel detail yang belum terisi. */
    function konsumen_knitting($kode)
    {
        if (trim((string) $kode) === '') {
            return null;
        }
        $hasil = $this->db->query(
            "SELECT supplier, alamat FROM mastersupplier WHERE knitting_code = ? LIMIT 1",
            array((string) $kode)
        )->row_array();
        return $hasil ? $hasil : null;
    }

    /**
     * Pasangan (id_so, id_bppb) untuk SJ yang MASIH bisa ditagih dari sekumpulan
     * SO. Syaratnya sama dengan cari_sj() / cari_sj_knitting() - kalau sebuah SO
     * tidak muncul di hasil, berarti SJ-nya sudah habis terpakai.
     *
     * id_bppb ikut dikembalikan supaya pemanggil bisa membuang baris yang sudah
     * dipesan booking Invoice EXIM (lihat sj_terpakai_exim()).
     */
    function sj_tersedia_per_so($daftar_id_so, $profit_center)
    {
        $daftar_id_so = array_values(array_filter((array) $daftar_id_so, function ($v) {
            return trim((string) $v) !== '';
        }));
        if (!$daftar_id_so) {
            return array();
        }

        $db_nag   = $this->load->database('db_nag', TRUE);
        $db_pgsql = $this->load->database('db_pgsql', TRUE);

        if ($profit_center == 'NAG') {
            $in = implode(',', array_map(array($db_nag, 'escape'), $daftar_id_so));
            return $db_nag->query("
                SELECT DISTINCT b.id_so AS id_so, c.id AS id_bppb, c.bppbno_int AS no_sj
                  FROM so_det AS b
            INNER JOIN bppb AS c ON b.id = c.id_so_det
                 WHERE b.id_so IN ($in)
                   AND (c.bppbdate < '2026-08-01'
                        OR (c.bppbdate >= '2026-08-01' AND c.jenis_trans LIKE 'penjualan%'))
                   AND c.id_supplier != '1038'
                   AND (ISNULL(c.stat_inv) OR c.stat_inv = '' OR c.stat_inv = '0')
                   AND c.confirm = 'Y'
            ")->result_array();
        }

        // Dua sumber SJ knitting. Tanpa bagian greige-nya, SO yang SJ-nya
        // cuma GG/OUT tidak pernah muncul di Add SO - barisnya jadi tidak
        // pernah bisa dipilih walaupun cari_sj_knitting() sudah membacanya.
        // Nomor SO di gp_out_greige_h berupa KODE, jadi disambung lewat
        // kode_so dulu supaya yang keluar id SO - sama bentuknya dengan OFC.
        $in = implode(',', array_map(array($db_pgsql, 'escape'), $daftar_id_so));
        return $db_pgsql->query("
            SELECT DISTINCT a.no_so AS id_so, a.id AS id_bppb, a.kode_out AS no_sj
              FROM official_out_h a
             WHERE a.no_so IN ($in)
               AND a.status_inv IS NULL
               AND a.tipe_pengeluaran = 'Penjualan'
             UNION
            SELECT DISTINCT i.id AS id_so, a.id AS id_bppb, a.no_bppb AS no_sj
              FROM gp_out_greige_h a
        INNER JOIN sales_orders i ON i.kode_so = a.no_so
             WHERE i.id IN ($in)
               AND a.status_inv IS NULL
               AND a.tipe_pengeluaran = 'Penjualan'
        ")->result_array();
    }

    /**
     * Daftar booking invoice DRAFT untuk layar Create Invoice.
     *
     * Isinya sama dengan cari_book_inv(), bedanya yang dibandingkan TANGGALNYA
     * saja. tgl_book_inv menyimpan jam juga (booking dari menu Invoice EXIM
     * mengisinya dengan waktu simpan), jadi perbandingan langsung membuat
     * booking hari itu tidak muncul kalau batas atas filternya tanggal yang
     * sama - batas atas '2026-09-24' berarti jam 00:00.
     */
    /**
     * Asal booking invoice: dari menu Invoice EXIM (nds_wip) atau dari Book
     * Invoice AR - beserta jumlah baris SJ & SO-nya.
     *
     * Dulu asalnya ditebak dari ADA-TIDAKNYA baris di tbl_book_invoice_exim_det.
     * Sejak invoice EXIM boleh dibuat sebelum SJ-nya terbit (barisnya masih
     * berupa SO/WS di tbl_book_invoice_exim_so), tebakan itu jadi salah:
     * booking EXIM tanpa SJ terbaca seperti booking AR biasa - Add SO terbuka,
     * dan user bisa menagih SJ yang sama sekali lain dari yang dipesan.
     *
     * Penandanya sekarang baris rekap uangnya: tbl_book_invoice_exim_pot selalu
     * ditulis menu Invoice EXIM (Local maupun Export) dan tidak pernah ditulis
     * menu Book Invoice AR. Baris SJ/SO dihitung sekalian, supaya pemanggilnya
     * bisa membedakan "dari EXIM & SJ-nya sudah ada" dari "dari EXIM tapi
     * SJ-nya belum terbit".
     *
     * @return array dari_exim (bool), jml_sj (int), jml_so (int)
     */
    function asal_booking_exim($id_book_invoice)
    {
        $id = (int) $id_book_invoice;
        $hasil = array('dari_exim' => FALSE, 'jml_sj' => 0, 'jml_so' => 0);
        if ($id < 1) {
            return $hasil;
        }

        if ($this->db->table_exists('tbl_book_invoice_exim_det')) {
            $hasil['jml_sj'] = (int) $this->db->query(
                "SELECT COUNT(*) AS n FROM tbl_book_invoice_exim_det WHERE id_book_invoice = ?",
                array($id)
            )->row()->n;
        }
        if ($this->db->table_exists('tbl_book_invoice_exim_so')) {
            $hasil['jml_so'] = (int) $this->db->query(
                "SELECT COUNT(*) AS n FROM tbl_book_invoice_exim_so WHERE id_book_invoice = ?",
                array($id)
            )->row()->n;
        }

        // Ada barisnya -> sudah pasti dari EXIM. Kalau dua-duanya kosong,
        // penandanya baris rekap uangnya.
        $hasil['dari_exim'] = $hasil['jml_sj'] > 0 || $hasil['jml_so'] > 0;
        if (!$hasil['dari_exim'] && $this->db->table_exists('tbl_book_invoice_exim_pot')) {
            $cek = $this->db->query(
                "SELECT 1 AS ada FROM tbl_book_invoice_exim_pot WHERE id_book_invoice = ? LIMIT 1",
                array($id)
            )->row_array();
            $hasil['dari_exim'] = !empty($cek);
        }
        return $hasil;
    }
    /**
     * SO (WS) yang dipesan booking Invoice EXIM.
     *
     * Dipakai kalau SJ-nya belum terbit: di AR user memilih SJ sendiri, tapi
     * hanya dari SO ini - bukan SO mana pun. Jadi daftar SO di modal Add SO
     * DIGANTI dengan ini, bukan disaring: pencarian tanggal & buyer memang
     * tidak berlaku lagi, SO-nya sudah ditentukan booking-nya.
     *
     * Bentuk barisnya dibuat sama dengan keluaran cari_so() / cari_so_knitting()
     * supaya modalnya tidak perlu membedakan asal daftarnya. Buyer & SO Type
     * tidak ikut tersimpan di booking, jadi ditulis "-" apa adanya - lebih baik
     * daripada menebak dari sumber SO yang belum tentu cocok profit center-nya.
     */
    function so_booking_exim($id_book_invoice)
    {
        $id = (int) $id_book_invoice;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_so')) {
            return array();
        }

        // Nama customer diambil dari booking-nya sendiri - kolom Customer di
        // modal itu memang customer invoice-nya, bukan milik SO.
        $h = $this->db->query(
            "SELECT UPPER(b.Supplier) AS supplier
               FROM tbl_book_invoice AS a
          LEFT JOIN mastersupplier AS b ON b.Id_Supplier = a.id_customer
              WHERE a.id = ? LIMIT 1",
            array($id)
        )->row_array();
        $supplier = $h && $h['supplier'] !== null ? $h['supplier'] : '-';

        return $this->db->query(
            "SELECT so_number AS so_no, DATE(MIN(so_date)) AS so_date,
                    ? AS supplier, '-' AS buyerno, '-' AS so_type, id_so
               FROM tbl_book_invoice_exim_so
              WHERE id_book_invoice = ?
                AND IFNULL(id_so, '') <> ''
              GROUP BY id_so, so_number
              ORDER BY so_number",
            array($supplier, $id)
        )->result_array();
    }

    /** Benarkah $id_so termasuk SO yang dipesan booking Invoice EXIM ini? */
    function so_milik_booking_exim($id_book_invoice, $id_so)
    {
        $id = (int) $id_book_invoice;
        $so = trim((string) $id_so);
        if ($id < 1 || $so === '' || !$this->db->table_exists('tbl_book_invoice_exim_so')) {
            return FALSE;
        }
        $cek = $this->db->query(
            "SELECT 1 AS ada FROM tbl_book_invoice_exim_so
              WHERE id_book_invoice = ? AND id_so = ? LIMIT 1",
            array($id, $so)
        )->row_array();
        return !empty($cek);
    }
    /**
     * Baris SO (WS) booking Invoice EXIM, apa adanya - satu baris per warna.
     *
     * Beda dengan so_booking_exim() yang dikelompokkan per SO untuk modal Add SO:
     * yang ini dipakai membandingkan qty & warna dengan SJ yang dipilih di AR.
     */
    function baris_so_exim($id_book_invoice)
    {
        $id = (int) $id_book_invoice;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_so')) {
            return array();
        }
        return $this->db->query(
            "SELECT id, ws, color, so_number, id_so, id_so_det, curr, uom, styleno,
                    product_group, product_item, qty_so, qty, unit_price, disc, total_price
               FROM tbl_book_invoice_exim_so
              WHERE id_book_invoice = ? ORDER BY id",
            array($id)
        )->result_array();
    }

    /** Kunci pencocokan baris: WS + warna. Satu WS biasanya punya banyak warna. */
    private function kunci_ws_warna($r)
    {
        $ws = strtoupper(trim((string) (isset($r['ws']) ? $r['ws'] : '')));
        $warna = strtoupper(trim((string) (isset($r['color']) ? $r['color'] : '')));
        return $ws . '|' . $warna;
    }

    /**
     * Rencana perubahan Invoice EXIM kalau SJ yang dipilih di AR dipakai.
     *
     * Acuannya baris SJ - itu yang benar-benar dikirim. Jadi per WS+warna:
     *   qty  -> ikut jumlah qty SJ warna itu
     *   warna yang ada di SJ tapi belum ada di SO -> baris SO baru
     *   warna yang ada di SO tapi tidak ada SJ-nya -> barisnya dibuang
     *
     * Dipakai dua kali: menyusun alert di layar, dan menuliskannya di server -
     * jadi yang dilaporkan ke user pasti sama dengan yang dikerjakan.
     */
    function rencana_sj_ke_exim($id_book_invoice, $baris)
    {
        $sj = array();
        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $k = $this->kunci_ws_warna($r);
            if (!isset($sj[$k])) {
                $sj[$k] = array('ws' => trim((string) $r['ws']), 'color' => trim((string) $r['color']),
                    'qty' => 0, 'total' => 0, 'contoh' => $r);
            }
            $sj[$k]['qty'] += (float) $r['qty'];
            $sj[$k]['total'] += (float) $r['total_price'];
        }

        $ubah = array();
        $buang = array();
        $adaSo = array();
        foreach ($this->baris_so_exim($id_book_invoice) as $so) {
            $k = $this->kunci_ws_warna($so);
            if (!isset($sj[$k])) {
                $buang[] = $so;
                continue;
            }
            $adaSo[$k] = TRUE;
            // Qty di SO memang boleh beda - SJ-nya yang menentukan. Yang
            // dilaporkan cuma yang benar-benar berubah.
            if (abs((float) $so['qty'] - $sj[$k]['qty']) > 0.00001) {
                $ubah[] = array('baris' => $so, 'dari' => (float) $so['qty'], 'ke' => $sj[$k]['qty']);
            }
        }

        $baru = array();
        foreach ($sj as $k => $g) {
            if (!isset($adaSo[$k])) { $baru[] = $g; }
        }

        return array('ubah' => $ubah, 'baru' => $baru, 'buang' => $buang, 'sj' => $sj);
    }

    /**
     * Tuliskan SJ yang dipilih di AR ke Invoice EXIM-nya.
     *
     * Invoice EXIM boleh dibuat sebelum SJ-nya terbit - isinya baru baris SO/WS.
     * Begitu SJ-nya dipilih di AR, SJ itulah acuannya: qty & warna di Invoice
     * EXIM ikut menyesuaikan, dan baris SJ-nya ditulis ke sana supaya kedua
     * aplikasi membaca angka yang sama. Tanpa ini, cetakan & daftar di menu
     * Invoice EXIM tetap memakai qty SO yang belum tentu terkirim semua.
     *
     * Dijalankan dalam satu transaksi: kalau ada yang gagal, Invoice EXIM-nya
     * tidak berubah setengah jalan.
     *
     * @param array $baris baris SJ dari layar (sudah dipakai tbl_invoice_detail)
     * @param array $pot   rekap uang yang sama dengan yang disimpan AR
     * @return array jumlah yang diubah/ditambah/dibuang, atau 'gagal'
     */
    function terapkan_sj_ke_exim($id_book_invoice, $baris, $pot = array())
    {
        $id = (int) $id_book_invoice;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_so')) {
            return array('ubah' => 0, 'baru' => 0, 'buang' => 0, 'dilewati' => TRUE);
        }

        $h = $this->db->query(
            "SELECT no_invoice, shipp, profit_center FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array($id)
        )->row_array();
        if (!$h) {
            return array('gagal' => 'Booking not found.');
        }

        $rencana = $this->rencana_sj_ke_exim($id, $baris);
        $user = (string) $this->session->userdata('username');
        $now = date('Y-m-d H:i:s');

        $this->db->trans_start();

        /* 1. Baris SJ-nya ditulis ke Invoice EXIM - di sana memang belum ada. */
        $this->tulis_det_exim($id, $h, $baris, $user, $now);

        // Nomor invoice EXIM-nya ikut ditandai di SJ-nya, sama seperti waktu
        // invoicenya dibuat di menu Invoice EXIM - SJ-nya baru dilengkapi di
        // sini, jadi tandanya memang baru bisa dipasang sekarang.
        $this->tandai_invno_bppb($baris, $h['no_invoice']);

        /* 2. Baris SO: qty ikut SJ, warna baru ditambah, yang tanpa SJ dibuang. */
        foreach ($rencana['ubah'] as $u) {
            $kunci = $this->kunci_ws_warna($u['baris']);
            $sj = $rencana['sj'][$kunci];
            $harga = $sj['qty'] > 0 ? $sj['total'] / $sj['qty'] : (float) $u['baris']['unit_price'];
            $this->db->query(
                "UPDATE tbl_book_invoice_exim_so
                    SET qty = ?, unit_price = ?, total_price = ? WHERE id = ?",
                array($sj['qty'], round($harga, 4), round($sj['total'], 4), (int) $u['baris']['id'])
            );
        }
        foreach ($rencana['buang'] as $b) {
            $this->db->query("DELETE FROM tbl_book_invoice_exim_so WHERE id = ?", array((int) $b['id']));
        }
        foreach ($rencana['baru'] as $b) {
            $this->tambah_so_exim($id, $h, $b, $user, $now);
        }

        /* 3. Rekap uangnya ikut angka yang disimpan AR - rumusnya sama. */
        $this->tulis_pot_exim($id, $pot);

        /* 4. Invoice Export: Invoice Summary per warna ikut menyesuaikan. */
        if (strtoupper(trim((string) $h['shipp'])) === 'EXPORT') {
            $this->selaraskan_summary_exim($id, $rencana, $user, $now);
        }

        $this->db->trans_complete();
        if (!$this->db->trans_status()) {
            return array('gagal' => 'Invoice EXIM could not be updated.');
        }

        return array(
            'ubah'  => count($rencana['ubah']),
            'baru'  => count($rencana['baru']),
            'buang' => count($rencana['buang']),
        );
    }

    /**
     * Tandai SJ garment dengan nomor invoice EXIM-nya (bppb.invno).
     *
     * bppb ada di koneksi db_nag, bukan database AR - jadi ini di luar transaksi
     * AR-nya. Gagal menandai tidak boleh menggagalkan invoicenya: tandanya cuma
     * memudahkan membaca, bukan bagian dari dokumennya. Kolom invno juga belum
     * tentu ada di tiap lingkungan, jadi diperiksa dulu.
     *
     * Hanya baris NAG: baris knitting datang dari official_out_h (db_pgsql).
     */
    private function tandai_invno_bppb($baris, $no_invoice)
    {
        $id = array();
        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $b = trim((string) (isset($r['id_bppb']) ? $r['id_bppb'] : ''));
            if ($b !== '' && ctype_digit($b)) { $id[$b] = TRUE; }
        }
        if (!$id) {
            return 0;
        }

        try {
            $db_nag = $this->load->database('db_nag', TRUE);
            if (!in_array('invno', $db_nag->list_fields('bppb'), TRUE)) {
                return 0;
            }
            $in = implode(',', array_map('intval', array_keys($id)));
            $db_nag->query("UPDATE bppb SET invno = ? WHERE id IN ($in)",
                array((string) $no_invoice));
            return count($id);
        } catch (Exception $e) {
            log_message('error', 'Tanda invno di bppb gagal untuk ' . $no_invoice . ' - ' . $e->getMessage());
            return 0;
        }
    }
    /** Baris SJ ke tbl_book_invoice_exim_det - yang lama dibuang lebih dulu. */
    private function tulis_det_exim($id, $h, $baris, $user, $now)
    {
        $this->db->query("DELETE FROM tbl_book_invoice_exim_det WHERE id_book_invoice = ?", array($id));

        $kolom = $this->db->list_fields('tbl_book_invoice_exim_det');
        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $isi = array(
                'id_book_invoice' => $id,
                'no_invoice'      => $h['no_invoice'],
                'asal'            => $h['profit_center'],
                'id_bppb'         => isset($r['id_bppb']) ? $r['id_bppb'] : null,
                // Untuk garment maupun knitting, id_baris memang id baris SJ-nya
                // sendiri - sama dengan id_bppb (lihat sjGarment di nds_wip).
                'id_baris'        => isset($r['id_bppb']) ? $r['id_bppb'] : null,
                'id_so'           => isset($r['id_so']) ? $r['id_so'] : null,
                'so_number'       => isset($r['no_so']) ? $r['no_so'] : null,
                'bppb_number'     => isset($r['sj']) ? $r['sj'] : null,
                'sj_date'         => isset($r['bppbdate']) ? $r['bppbdate'] : null,
                'shipp_number'    => isset($r['shipping_number']) ? $r['shipping_number'] : null,
                'ws'              => isset($r['ws']) ? $r['ws'] : null,
                'styleno'         => isset($r['styleno']) ? $r['styleno'] : null,
                'product_group'   => isset($r['product_group']) ? $r['product_group'] : null,
                'product_item'    => isset($r['product_item']) ? $r['product_item'] : null,
                'color'           => isset($r['color']) ? $r['color'] : null,
                'size'            => isset($r['size']) ? $r['size'] : null,
                'curr'            => isset($r['curr']) ? $r['curr'] : null,
                'uom'             => isset($r['uom']) ? $r['uom'] : null,
                'qty'             => (float) (isset($r['qty']) ? $r['qty'] : 0),
                'unit_price'      => (float) (isset($r['unit_price']) ? $r['unit_price'] : 0),
                'disc'            => (float) (isset($r['disc']) ? $r['disc'] : 0),
                'total_price'     => (float) (isset($r['total_price']) ? $r['total_price'] : 0),
                'created_by'      => $user,
                'created_at'      => $now,
            );
            // Kolom yang belum ada di database (migrasi belum dijalankan) dilewati.
            foreach (array_keys($isi) as $k) {
                if (!in_array($k, $kolom, TRUE)) { unset($isi[$k]); }
            }
            $this->db->insert('tbl_book_invoice_exim_det', $isi);
        }
    }

    /** Warna yang ada di SJ tapi belum ada di SO - barisnya ditambahkan. */
    private function tambah_so_exim($id, $h, $g, $user, $now)
    {
        $c = $g['contoh'];
        $harga = $g['qty'] > 0 ? $g['total'] / $g['qty'] : (float) (isset($c['unit_price']) ? $c['unit_price'] : 0);
        $isi = array(
            'id_book_invoice' => $id,
            'no_invoice'      => $h['no_invoice'],
            'ws'              => $g['ws'],
            'so_number'       => isset($c['no_so']) ? $c['no_so'] : null,
            'styleno'         => isset($c['styleno']) ? $c['styleno'] : null,
            'product_group'   => isset($c['product_group']) ? $c['product_group'] : null,
            'product_item'    => isset($c['product_item']) ? $c['product_item'] : null,
            'color'           => $g['color'],
            'curr'            => isset($c['curr']) ? $c['curr'] : null,
            'uom'             => isset($c['uom']) ? $c['uom'] : null,
            // Warna ini tidak berasal dari baris SO mana pun yang dipesan, jadi
            // qty_so-nya disamakan dengan qty SJ-nya dan id_so_det dibiarkan
            // kosong - barisnya memang datang dari SJ, bukan dari SO.
            'qty_so'          => $g['qty'],
            'qty'             => $g['qty'],
            'unit_price'      => round($harga, 4),
            'disc'            => 0,
            'total_price'     => round($g['total'], 4),
            'id_so'           => isset($c['id_so']) ? $c['id_so'] : null,
            'id_so_det'       => '',
            'created_by'      => $user,
            'created_at'      => $now,
        );
        $kolom = $this->db->list_fields('tbl_book_invoice_exim_so');
        foreach (array_keys($isi) as $k) {
            if (!in_array($k, $kolom, TRUE)) { unset($isi[$k]); }
        }
        $this->db->insert('tbl_book_invoice_exim_so', $isi);
    }

    /**
     * Rekap uang Invoice EXIM disamakan dengan yang disimpan AR.
     *
     * Kolom yang tidak dihitung AR (tanggal invoice, persen VAT, angka FOB)
     * tidak disentuh - itu milik menu Invoice EXIM.
     */
    private function tulis_pot_exim($id, $pot)
    {
        if (!$this->db->table_exists('tbl_book_invoice_exim_pot') || !is_array($pot) || !$pot) {
            return;
        }
        $boleh = array('total', 'discount', 'dp', 'dp_cbd', 'retur', 'twot', 'vat', 'grand_total');
        $kolom = $this->db->list_fields('tbl_book_invoice_exim_pot');
        $isi = array();
        foreach ($boleh as $k) {
            if (isset($pot[$k]) && in_array($k, $kolom, TRUE)) {
                $isi[$k] = round((float) $pot[$k], 4);
            }
        }
        if (!$isi) {
            return;
        }
        $this->db->where('id_book_invoice', $id)->update('tbl_book_invoice_exim_pot', $isi);
    }

    /** Invoice Export: baris Invoice Summary per warna ikut SJ-nya. */
    private function selaraskan_summary_exim($id, $rencana, $user, $now)
    {
        $tabel = 'tbl_book_invoice_exim_export_det';
        if (!$this->db->table_exists($tabel)) {
            return;
        }
        $kolom = $this->db->list_fields($tabel);

        $baris = $this->db->query(
            "SELECT * FROM $tabel WHERE id_book_invoice = ? ORDER BY urutan, id", array($id)
        )->result_array();

        // Summary-nya per WARNA saja (satu invoice satu WS-nya bisa banyak),
        // jadi qty SJ dikumpulkan per warna dulu.
        $qty = array();
        $total = array();
        foreach ($rencana['sj'] as $g) {
            $w = strtoupper(trim((string) $g['color']));
            $qty[$w] = (isset($qty[$w]) ? $qty[$w] : 0) + $g['qty'];
            $total[$w] = (isset($total[$w]) ? $total[$w] : 0) + $g['total'];
        }

        $urutan = 0;
        $ada = array();
        foreach ($baris as $r) {
            $w = strtoupper(trim((string) $r['color_name']));
            $urutan = max($urutan, (int) $r['urutan']);
            if (!isset($qty[$w])) {
                // Warna ini tidak ada SJ-nya - tidak ditagih di invoice ini.
                $this->db->query("DELETE FROM $tabel WHERE id = ?", array((int) $r['id']));
                continue;
            }
            $ada[$w] = TRUE;
            $isi = array('qty_invoiced' => $qty[$w], 'total_cm' => round($total[$w], 4));
            // Total Pieces diketik user di menu EXIM (pcs vs set). Kalau angkanya
            // memang sama dengan qty, ikut disesuaikan; kalau beda (SET), dibiarkan.
            if (abs((float) $r['total_pieces'] - (float) $r['qty_invoiced']) < 0.00001) {
                $isi['total_pieces'] = $qty[$w];
            }
            if (isset($r['unit_cost_fob']) && in_array('total_fob', $kolom, TRUE)) {
                $isi['total_fob'] = round($qty[$w] * (float) $r['unit_cost_fob'], 4);
            }
            if ($qty[$w] > 0) {
                $isi['unit_cost_cm'] = round($total[$w] / $qty[$w], 4);
            }
            foreach (array_keys($isi) as $k) {
                if (!in_array($k, $kolom, TRUE)) { unset($isi[$k]); }
            }
            $this->db->where('id', (int) $r['id'])->update($tabel, $isi);
        }

        // Warna baru dari SJ: barisnya ditambahkan. Color Code dibiarkan kosong -
        // itu isian user di menu Invoice EXIM, bukan sesuatu yang bisa ditebak.
        foreach ($qty as $w => $q) {
            if (isset($ada[$w])) { continue; }
            $urutan++;
            $isi = array(
                'id_book_invoice' => $id,
                'no_invoice'      => $this->no_invoice_booking($id),
                'urutan'          => $urutan,
                'color_code'      => '',
                'color_name'      => $this->warna_asli($rencana['sj'], $w),
                'total_pieces'    => $q,
                'qty_invoiced'    => $q,
                'unit_cost_cm'    => $q > 0 ? round($total[$w] / $q, 4) : 0,
                'unit_cost_fob'   => 0,
                'disc'            => 0,
                'total_cm'        => round($total[$w], 4),
                'total_fob'       => 0,
                'created_by'      => $user,
                'created_at'      => $now,
            );
            foreach (array_keys($isi) as $k) {
                if (!in_array($k, $kolom, TRUE)) { unset($isi[$k]); }
            }
            $this->db->insert($tabel, $isi);
        }
    }

    /** Nama warna apa adanya (bukan versi huruf besarnya). */
    private function warna_asli($sj, $besar)
    {
        foreach ($sj as $g) {
            if (strtoupper(trim((string) $g['color'])) === $besar) {
                return trim((string) $g['color']);
            }
        }
        return $besar;
    }

    private function no_invoice_booking($id)
    {
        $r = $this->db->query("SELECT no_invoice FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array((int) $id))->row_array();
        return $r ? $r['no_invoice'] : '';
    }
    function cari_book_inv_ar($dt_dari, $dt_sampai)
    {
        // Booking dari Invoice EXIM yang SJ-nya belum terbit ikut ditandai di
        // sini, supaya kelihatan sejak di daftarnya - bukan baru ketahuan
        // sesudah dipilih. Tabelnya diperiksa dulu: di lingkungan yang belum
        // dimigrasi, subkueri ke tabel yang tidak ada bikin seluruh daftarnya
        // gagal.
        $sj = $this->db->table_exists('tbl_book_invoice_exim_det')
            ? "(SELECT COUNT(*) FROM tbl_book_invoice_exim_det d WHERE d.id_book_invoice = a.id)"
            : "0";
        $so = $this->db->table_exists('tbl_book_invoice_exim_so')
            ? "(SELECT COUNT(*) FROM tbl_book_invoice_exim_so w WHERE w.id_book_invoice = a.id)"
            : "0";
        $pot = $this->db->table_exists('tbl_book_invoice_exim_pot')
            ? "(SELECT COUNT(*) FROM tbl_book_invoice_exim_pot p WHERE p.id_book_invoice = a.id)"
            : "0";

        $baris = $this->db->query("
            SELECT a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, a.shipp,
                   a.doc_type, a.doc_number,
                   DATE_FORMAT(a.tgl_book_inv, '%Y-%m-%d') AS tanggal, c.type, a.status,
                   a.id, c.id_type, b.Id_Supplier AS id_customer,
                   FORMAT(VALUE, 2) AS amount, profit_center,
                   $sj AS jml_sj, $so AS jml_so, $pot AS jml_pot
              FROM tbl_book_invoice AS a
        INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier
        INNER JOIN tbl_type AS c ON a.id_type = c.id_type
             WHERE a.status = 'DRAFT'
               AND DATE(a.tgl_book_inv) BETWEEN ? AND ?
          ORDER BY a.tgl_book_inv DESC, a.id DESC
        ", array($dt_dari, $dt_sampai))->result_array();

        // Yang dipajang nilai yang benar-benar akan ditagih, bukan
        // tbl_book_invoice.value - lihat nilai_tagih_booking().
        $id_booking = array();
        foreach ($baris as $r) { $id_booking[] = $r['id']; }
        $tagih = $this->nilai_tagih_booking($id_booking);

        foreach ($baris as &$r) {
            $r['jml_sj'] = (int) $r['jml_sj'];
            $r['jml_so'] = (int) $r['jml_so'];
            $r['dari_exim'] = ($r['jml_sj'] + $r['jml_so'] + (int) $r['jml_pot']) > 0;
            unset($r['jml_pot']);
            if (isset($tagih[(int) $r['id']])) {
                $r['amount'] = $tagih[(int) $r['id']];
            }
        }
        unset($r);
        return $baris;
    }

    /**
     * Nilai yang benar-benar akan ditagih sebuah booking dari Invoice EXIM.
     *
     * Knitting menyimpan DUA angka untuk SJ yang sama: KIRIM - satuan & qty
     * yang dikirim, dipakai layar & cetakan Invoice EXIM - dan TAGIH, yang
     * ditagihkan ke customer. Invoice AR menagih, jadi yang dipakainya angka
     * tagih (lihat _pakai_billing_sj). tbl_book_invoice.value masih memuat
     * angka kirim, jadi kalau dipajang apa adanya nilainya seolah berubah
     * begitu booking-nya dipilih di layar Create Invoice.
     *
     * Rumusnya disamakan persis dengan hitungRingkasan() di layar:
     *   total    = SUM(nilai baris)        <- tagih kalau ada, kirim kalau tidak
     *   discount = SUM(nilai baris x disc%)
     *   twot     = total - discount - dp - dp/cbd - retur
     *   grand    = twot + (twot x vat%)
     *
     * @param  array $ids id booking
     * @return array      id => nilai tagih. Booking yang tidak punya baris SJ
     *                    - booking Book Invoice AR, dan booking EXIM yang
     *                    SJ-nya belum terbit - tidak ikut: nilainya memang
     *                    belum bisa dihitung, jadi yang dipakai tetap value.
     */
    private function nilai_tagih_booking($ids)
    {
        $ids = array_values(array_unique(array_map('intval', (array) $ids)));
        if (!$ids || !$this->db->table_exists('tbl_book_invoice_exim_det')) {
            return array();
        }

        // Kolom angka tagih baru ada sesudah migrasi 20261008; sebelum itu
        // yang tersimpan hanya angka kirim.
        $kolom = $this->db->list_fields('tbl_book_invoice_exim_det');
        $nilai = in_array('qty_tagih', $kolom, TRUE)
            ? 'CASE WHEN d.qty_tagih > 0 THEN d.total_price_tagih ELSE d.total_price END'
            : 'd.total_price';

        $tanda = implode(',', array_fill(0, count($ids), '?'));
        $baris = $this->db->query(
            "SELECT d.id_book_invoice AS id,
                    SUM(($nilai) * (1 - COALESCE(d.disc, 0) / 100)) AS bersih
               FROM tbl_book_invoice_exim_det d
              WHERE d.id_book_invoice IN ($tanda)
           GROUP BY d.id_book_invoice", $ids)->result_array();
        if (!$baris) {
            return array();
        }

        // DP, DP/CBD, Return & persen VAT-nya diisi di Invoice EXIM. Booking
        // tanpa baris rekap dianggap nol semua - sama seperti di layar.
        $pot = array();
        if ($this->db->table_exists('tbl_book_invoice_exim_pot')) {
            $p = $this->db->query(
                "SELECT id_book_invoice AS id, dp, dp_cbd, retur, vat_persen
                   FROM tbl_book_invoice_exim_pot
                  WHERE id_book_invoice IN ($tanda)", $ids)->result_array();
            foreach ($p as $x) {
                $pot[(int) $x['id']] = $x;
            }
        }

        $hasil = array();
        foreach ($baris as $r) {
            $id = (int) $r['id'];
            $k  = isset($pot[$id]) ? $pot[$id] : array();
            $dp    = isset($k['dp'])         ? (float) $k['dp']         : 0;
            $dpcbd = isset($k['dp_cbd'])     ? (float) $k['dp_cbd']     : 0;
            $retur = isset($k['retur'])      ? (float) $k['retur']      : 0;
            $vat   = isset($k['vat_persen']) ? (float) $k['vat_persen'] : 0;

            $twot = (float) $r['bersih'] - $dp - $dpcbd - $retur;
            $hasil[$id] = round($twot + ($twot * $vat / 100), 2);
        }
        return $hasil;
    }

    // ======================================================================
    //  Shipment Details Invoice Export - dibaca & diubah dari layar AR
    //
    //  Isinya milik Invoice EXIM Export (tbl_book_invoice_exim_export_ship).
    //  Tim AR boleh melengkapinya dari sini supaya tidak perlu bolak-balik ke
    //  menu EXIM - yang dibaca & ditulis tetap tabel yang sama, jadi kedua
    //  aplikasi selalu melihat angka yang sama.
    // ======================================================================

    /** Kolom isian Shipment Details - satu daftar, dipakai baca & tulis. */
    private $_kolom_shipment = array(
        'dest_purchase', 'style_no', 'brand', 'chanel_description', 'currency',
        'payment_term', 'final_destination', 'country_origin', 'ship_mode',
        'term_of_sale', 'transfer_point', 'port_of_loading',
        'total_gross_weight', 'total_net_weight', 'total_net_net_weight',
        'total_carton', 'product_description',
    );

    /** Kolom angka - dibersihkan supaya isian kosong tidak jadi NULL. */
    private $_angka_shipment = array(
        'total_gross_weight', 'total_net_weight', 'total_net_net_weight', 'total_carton',
    );

    /**
     * Baris Shipment Details satu invoice Export.
     *
     * @return array|null null = bukan Export / tabelnya belum ada / bukan
     *                    invoice yang punya header export
     */
    function shipment_export($id_inv)
    {
        $id = (int) $id_inv;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_export_ship')) {
            return null;
        }

        $h = $this->db->query(
            "SELECT id, no_invoice, shipp FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array($id)
        )->row_array();
        if (!$h || strtoupper(trim((string) $h['shipp'])) !== 'EXPORT') {
            return null;
        }

        $kolom = implode(', ', $this->_kolom_shipment);
        return array(
            'no_invoice' => (string) $h['no_invoice'],
            'baris' => $this->db->query("
                SELECT id, urutan, $kolom
                  FROM tbl_book_invoice_exim_export_ship
                 WHERE id_book_invoice = ? ORDER BY urutan, id
            ", array($id))->result_array(),
        );
    }

    /**
     * Tulis ulang Shipment Details satu invoice Export.
     *
     * Barisnya dibuang lalu ditulis ulang - sama seperti yang dilakukan menu
     * Invoice EXIM waktu invoicenya disimpan, jadi tidak ada baris sisa dan
     * urutannya selalu rapat. Dijalankan dalam satu transaksi.
     *
     * @return array jumlah baris tertulis, atau 'gagal'
     */
    function simpan_shipment_export($id_inv, $baris, $user, $now)
    {
        $id = (int) $id_inv;
        // Dua sebab yang jauh berbeda, jadi pesannya dipisah: booking yang
        // belum punya id invoice itu salah layar, tabel yang belum ada itu
        // migrasi yang belum dijalankan.
        if ($id < 1) {
            return array('gagal' => 'This invoice has no booking id, so Shipment Details cannot be saved.');
        }
        if (!$this->db->table_exists('tbl_book_invoice_exim_export_ship')) {
            return array('gagal' => 'Shipment Details table is not ready yet. '
                                  . 'Please run migrations/20260917_invoice_exim_export.sql first.');
        }

        $h = $this->db->query(
            "SELECT no_invoice, shipp, status FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array($id)
        )->row_array();
        if (!$h) {
            return array('gagal' => 'Invoice not found.');
        }
        if (strtoupper(trim((string) $h['shipp'])) !== 'EXPORT') {
            return array('gagal' => 'Shipment Details only apply to Export invoices.');
        }

        $this->db->trans_start();
        // Alasan dari database dicatat DI SINI, sesaat setelah perintahnya
        // gagal: sesudah trans_complete() keterangannya sudah tertimpa
        // perintah rollback, dan yang sampai ke layar tinggal "HTTP 422".
        $sebab = '';
        if (!$this->db->query(
            "DELETE FROM tbl_book_invoice_exim_export_ship WHERE id_book_invoice = ?",
            array($id)
        )) {
            $sebab = $this->_sebab_db();
        }

        $urut = 0;
        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $urut++;
            $ok = $this->db->insert('tbl_book_invoice_exim_export_ship',
                array(
                    'id_book_invoice' => $id,
                    'no_invoice'      => (string) $h['no_invoice'],
                    'urutan'          => $urut,
                    'created_by'      => $user,
                    'created_at'      => $now,
                ) + $this->_rapikan_shipment($r));
            if (!$ok && $sebab === '') {
                $sebab = 'shipment row ' . $urut . ' - ' . $this->_sebab_db();
            }
        }

        $this->db->trans_complete();
        if (!$this->db->trans_status()) {
            return array('gagal' => 'Shipment Details could not be saved.'
                                  . ($sebab === '' ? '' : ' [' . $sebab . ']'));
        }
        return array('baris' => $urut);
    }

    /**
     * Keterangan error database yang terakhir, siap ditempel di balasan JSON.
     *
     * Dipakai langkah simpan yang balasannya cuma 'gagal'. Tanpa ini user
     * cuma melihat "HTTP 422" di dialog Save failed - tidak ada petunjuk
     * kolom mana yang menolak, jadi tidak ada yang bisa diperbaiki sendiri.
     * Hanya berguna waktu db_debug mati (server live): dengan db_debug
     * menyala, CodeIgniter sudah menghentikan permintaannya lebih dulu.
     */
    private function _sebab_db()
    {
        $e = $this->db->error();
        $pesan = isset($e['message']) ? trim((string) $e['message']) : '';
        if ($pesan === '') { return 'the database did not say why'; }
        $kode = isset($e['code']) ? trim((string) $e['code']) : '';
        return ($kode === '' || $kode === '0') ? $pesan : $kode . ': ' . $pesan;
    }

    /**
     * Satu baris Shipment Details dari layar, dirapikan.
     *
     * Dipakai dua-duanya - waktu disimpan DAN waktu dibuat pratinjau - supaya
     * yang terlihat di PDF persis sama dengan yang nanti tersimpan.
     */
    private function _rapikan_shipment($r)
    {
        $isi = array();
        foreach ($this->_kolom_shipment as $k) {
            $v = isset($r[$k]) ? $r[$k] : null;
            if (in_array($k, $this->_angka_shipment, TRUE)) {
                // Kolomnya NOT NULL DEFAULT 0 - isian kosong jadi 0, bukan NULL.
                $isi[$k] = (float) str_replace(',', '', (string) $v);
            } else {
                $isi[$k] = $v === null ? null : trim((string) $v);
            }
        }
        // country_origin, transfer_point & port_of_loading NOT NULL - kalau
        // dikosongkan di layar, isian bawaannya yang dipakai.
        foreach (array('country_origin' => 'ID', 'transfer_point' => 'JAKARTA,ID',
                       'port_of_loading' => 'JAKARTA,ID') as $k => $bawaan) {
            if (trim((string) $isi[$k]) === '') { $isi[$k] = $bawaan; }
        }
        return $isi;
    }

    /**
     * Baris Shipment Details yang sedang ada di layar, siap dicetak.
     *
     * Pratinjau dibuat dari isi layar - termasuk yang BELUM disimpan - jadi
     * yang terlihat memang yang baru saja diketik, bukan isi database.
     */
    function shipment_dari_layar($baris)
    {
        $out = array();
        foreach ((array) $baris as $r) {
            if (is_array($r)) { $out[] = $this->_rapikan_shipment($r); }
        }
        return $out;
    }

    // ======================================================================
    //  Invoice Summary Invoice Export - dibaca & diubah dari layar AR
    //
    //  Isinya milik Invoice EXIM Export (tbl_book_invoice_exim_export_det).
    //  Baris summary disusun otomatis per warna oleh menu EXIM, tapi untuk
    //  sebagian PO/style satu warna terpecah jadi beberapa baris - tim AR yang
    //  merapikannya dari sini. Yang dibaca & ditulis tetap tabel yang sama,
    //  jadi kedua aplikasi selalu melihat angka yang sama.
    // ======================================================================

    /** Kolom isian Invoice Summary - satu daftar, dipakai baca & tulis. */
    private $_kolom_summary = array(
        'color_code', 'color_name', 'total_pieces', 'total_pieces_unit',
        'qty_invoiced', 'unit_cost_cm', 'unit_cost_fob', 'disc',
    );

    /** Kolom angka - isian kosong jadi 0, bukan NULL (kolomnya NOT NULL). */
    private $_angka_summary = array(
        'total_pieces', 'qty_invoiced', 'unit_cost_cm', 'unit_cost_fob', 'disc',
    );

    /** Kolom summary yang memang ada di database ini (total_pieces_unit baru
     *  ada setelah migrations/20260921). */
    private function _kolom_summary_ada()
    {
        $punya = $this->db->list_fields('tbl_book_invoice_exim_export_det');
        $out = array();
        foreach ($this->_kolom_summary as $k) {
            if (in_array($k, $punya, TRUE)) { $out[] = $k; }
        }
        return $out;
    }

    /**
     * Baris Invoice Summary satu invoice Export.
     *
     * @return array|null null = bukan Export / tabelnya belum ada
     */
    function summary_export($id_inv)
    {
        $id = (int) $id_inv;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_export_det')) {
            return null;
        }

        $h = $this->db->query(
            "SELECT id, no_invoice, shipp FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array($id)
        )->row_array();
        if (!$h || strtoupper(trim((string) $h['shipp'])) !== 'EXPORT') {
            return null;
        }

        // total_cm & total_fob ikut dibaca walau BUKAN isian: dua-duanya hasil
        // hitungan, tapi layar memakainya untuk memperlihatkan nilai yang
        // benar-benar tersimpan.
        $kolom = implode(', ', $this->_kolom_summary_ada()) . ', total_cm, total_fob';
        // Angka billing baris summary - kolomnya ada sesudah migrasi 20261023.
        $punya = $this->db->list_fields('tbl_book_invoice_exim_export_det');
        $billing = in_array('qty_invoiced_tagih', $punya, TRUE);
        if ($billing) {
            $kolom .= ', qty_invoiced_tagih, unit_tagih, total_cm_tagih, total_fob_tagih';
        }

        $baris = $this->db->query("
            SELECT id, urutan, $kolom
              FROM tbl_book_invoice_exim_export_det
             WHERE id_book_invoice = ? ORDER BY urutan, id
        ", array($id))->result_array();

        return array(
            'no_invoice' => (string) $h['no_invoice'],
            'baris' => $billing ? $this->_pakai_billing_summary($baris) : $baris,
        );
    }

    /**
     * Baris Invoice Summary dipakai dengan angka BILLING-nya.
     *
     * Sama alasannya dengan _pakai_billing_sj(): invoice AR menagih, jadi
     * yang dipajang & dipakai AR angka tagihnya. Angka kirimnya tetap
     * dibawa dengan akhiran _kirim.
     *
     * Unit cost dihitung ulang dari total billing dibagi qty billing -
     * bukan disalin dari unit cost kirim, karena satuannya memang beda.
     */
    private function _pakai_billing_summary($baris)
    {
        // Lihat catatan di _pakai_billing_sj() soal cast di dalam foreach.
        $baris = (array) $baris;
        foreach ($baris as &$r) {
            $qty = isset($r['qty_invoiced_tagih']) ? (float) $r['qty_invoiced_tagih'] : 0;
            if ($qty <= 0) { continue; }

            $cm  = isset($r['total_cm_tagih']) ? (float) $r['total_cm_tagih'] : 0;
            $fob = isset($r['total_fob_tagih']) ? (float) $r['total_fob_tagih'] : 0;

            $r['qty_invoiced_kirim'] = isset($r['qty_invoiced']) ? $r['qty_invoiced'] : 0;
            $r['total_cm_kirim']     = isset($r['total_cm']) ? $r['total_cm'] : 0;
            $r['total_fob_kirim']    = isset($r['total_fob']) ? $r['total_fob'] : 0;
            $r['unit_kirim']         = isset($r['total_pieces_unit']) ? $r['total_pieces_unit'] : null;

            $r['qty_invoiced'] = $qty;
            $r['total_cm']     = $cm;
            $r['total_fob']    = $fob;
            $r['unit_cost_cm']  = round($cm / $qty, 4);
            $r['unit_cost_fob'] = round($fob / $qty, 4);
            // Total Pieces knitting memang qty-nya sendiri, jadi ikut satuan
            // & jumlah billing supaya satu baris tidak memuat dua satuan.
            if (array_key_exists('total_pieces', $r)) { $r['total_pieces'] = $qty; }
            $uom = trim((string) (isset($r['unit_tagih']) ? $r['unit_tagih'] : ''));
            if ($uom !== '' && array_key_exists('total_pieces_unit', $r)) {
                $r['total_pieces_unit'] = $uom;
            }
        }
        unset($r);
        return $baris;
    }

    /**
     * Tulis ulang Invoice Summary satu invoice Export.
     *
     * Barisnya dibuang lalu ditulis ulang - sama seperti yang dilakukan menu
     * Invoice EXIM waktu invoicenya disimpan, jadi tidak ada baris sisa dan
     * urutannya selalu rapat.
     *
     * Invoicenya sekaligus ditandai "summary dirapikan dari AR". Penandanya
     * perlu karena cetakan biasanya mengambil Extended Line Total dari jumlah
     * nilai baris SJ-nya, yang dikaitkan lewat nomor urut baris summary. Begitu
     * AR menggabung atau memecah baris, kaitan itu tidak cocok lagi - jadi
     * sesudah dirapikan dari sini nilainya dihitung dari qty x unit cost baris
     * itu sendiri. Lihat Model_nag::invoice_export_cetak().
     *
     * @return array jumlah baris tertulis, atau 'gagal'
     */
    function simpan_summary_export($id_inv, $baris, $user, $now)
    {
        $id = (int) $id_inv;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_export_det')) {
            return array('gagal' => 'Invoice Summary table is not ready yet.');
        }

        $h = $this->db->query(
            "SELECT no_invoice, shipp FROM tbl_book_invoice WHERE id = ? LIMIT 1",
            array($id)
        )->row_array();
        if (!$h) {
            return array('gagal' => 'Invoice not found.');
        }
        if (strtoupper(trim((string) $h['shipp'])) !== 'EXPORT') {
            return array('gagal' => 'Invoice Summary only applies to Export invoices.');
        }

        $kolom = $this->_kolom_summary_ada();

        // Tidak diubah di layar: summary EXIM dibiarkan apa adanya.
        if ($this->_summary_tidak_berubah($id, $baris, $kolom)) {
            return array('baris' => count(array_filter((array) $baris, 'is_array')));
        }

        // Knitting: angka layar AR masuk ke kolom tagih, kolom kirim tetap milik EXIM.
        $lama = $this->_summary_tagih_lama($id);
        if ($lama !== null) {
            return $this->_simpan_summary_tagih($id, $h, $baris, $kolom, $lama, $user, $now);
        }

        $this->db->trans_start();
        $this->db->query(
            "DELETE FROM tbl_book_invoice_exim_export_det WHERE id_book_invoice = ?",
            array($id)
        );

        $urut = 0;
        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $urut++;
            $isi = $this->_rapikan_summary($r, $kolom);
            $this->db->insert('tbl_book_invoice_exim_export_det',
                array(
                    'id_book_invoice' => $id,
                    'no_invoice'      => (string) $h['no_invoice'],
                    'urutan'          => $urut,
                    'created_by'      => $user,
                    'created_at'      => $now,
                ) + $isi);
        }

        // Penandanya baru ada setelah migrations/20261013 - selama belum
        // dijalankan, penyimpanannya tetap jalan.
        if ($this->kolom_ada('tbl_book_invoice_exim_export_h', 'summary_ar')) {
            $this->db->query(
                "UPDATE tbl_book_invoice_exim_export_h SET summary_ar = 1 WHERE id_book_invoice = ?",
                array($id)
            );
        }

        // Rekap uangnya ikut dihitung ulang. Tanpa ini Sub Total di cetakan
        // (dijumlah dari baris summary) dan Net Invoice Total (dari rekap)
        // bicara soal isi yang berbeda - persis yang terjadi di
        // 0230/E/NAG/1026: barisnya bertambah satu, Net-nya masih yang lama.
        $this->_rekap_ulang_export($id);

        $this->db->trans_complete();
        if (!$this->db->trans_status()) {
            return array('gagal' => 'Invoice Summary could not be saved.');
        }
        return array('baris' => $urut);
    }

    private function _summary_tidak_berubah($id, $baris, $kolom)
    {
        $kini = $this->summary_export($id);
        $kini = $kini ? array_values($kini['baris']) : array();
        $baru = array_values(array_filter((array) $baris, 'is_array'));
        if (count($kini) !== count($baru)) {
            return FALSE;
        }
        foreach ($baru as $i => $r) {
            $a = $this->_rapikan_summary($kini[$i], $kolom);
            $b = $this->_rapikan_summary($r, $kolom);
            foreach ($kolom as $k) {
                if (in_array($k, $this->_angka_summary, TRUE)) {
                    if (abs((float) $a[$k] - (float) $b[$k]) > 0.0001) { return FALSE; }
                } elseif ((string) $a[$k] !== (string) $b[$k]) {
                    return FALSE;
                }
            }
        }
        return TRUE;
    }

    /** Baris summary lama per id, hanya kalau invoicenya punya angka tagih (knitting). */
    private function _summary_tagih_lama($id)
    {
        if (!$this->kolom_ada('tbl_book_invoice_exim_export_det', 'qty_invoiced_tagih')) {
            return null;
        }
        $lama = array();
        $ada = FALSE;
        foreach ($this->db->query(
            "SELECT * FROM tbl_book_invoice_exim_export_det WHERE id_book_invoice = ? ORDER BY urutan, id",
            array($id)
        )->result_array() as $r) {
            $lama[(string) $r['id']] = $r;
            if ((float) $r['qty_invoiced_tagih'] > 0) { $ada = TRUE; }
        }
        return $ada ? $lama : null;
    }

    private function _simpan_summary_tagih($id, $h, $baris, $kolom, $lama, $user, $now)
    {
        $tabel = 'tbl_book_invoice_exim_export_det';
        $punya = $this->db->list_fields($tabel);
        $kirim = array('total_pieces', 'total_pieces_unit', 'qty_invoiced', 'unit_cost_cm',
            'unit_cost_fob', 'total_cm', 'total_fob');
        $pertama = reset($lama);
        $sisa_lama = $lama;

        $tulis = array();
        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $isi = $this->_rapikan_summary($r, $kolom);

            // Pasangan baris EXIM-nya: lewat id, kalau baris baru lewat nama warna.
            $asal = null;
            $kunci = isset($r['id']) ? (string) (int) $r['id'] : '';
            if ($kunci !== '0' && $kunci !== '' && isset($sisa_lama[$kunci])) {
                $asal = $sisa_lama[$kunci];
                unset($sisa_lama[$kunci]);
            } else {
                foreach ($sisa_lama as $k => $l) {
                    if (strcasecmp(trim((string) $l['color_name']), trim((string) $isi['color_name'])) === 0) {
                        $asal = $l;
                        unset($sisa_lama[$k]);
                        break;
                    }
                }
            }

            $row = array(
                'color_code'         => $isi['color_code'],
                'color_name'         => $isi['color_name'],
                'disc'               => $isi['disc'],
                'qty_invoiced_tagih' => $isi['qty_invoiced'],
                'unit_tagih'         => isset($isi['total_pieces_unit']) ? $isi['total_pieces_unit'] : null,
                'total_cm_tagih'     => $isi['total_cm'],
                'total_fob_tagih'    => $isi['total_fob'],
            );
            foreach ($kirim as $k) {
                if ($asal) {
                    $row[$k] = $asal[$k];
                } else {
                    $row[$k] = $k === 'total_pieces_unit' ? $pertama['total_pieces_unit'] : 0;
                }
            }
            if ($asal && abs((float) $asal['disc'] - (float) $isi['disc']) > 0.00001) {
                $s_lama = 1 - (float) $asal['disc'] / 100;
                $s_baru = 1 - (float) $isi['disc'] / 100;
                $row['total_cm'] = $s_lama > 0
                    ? round((float) $asal['total_cm'] / $s_lama * $s_baru, 4)
                    : round((float) $asal['qty_invoiced'] * (float) $asal['unit_cost_cm'] * $s_baru, 4);
                $row['total_fob'] = $s_lama > 0
                    ? round((float) $asal['total_fob'] / $s_lama * $s_baru, 4)
                    : round((float) $asal['total_pieces'] * (float) $asal['unit_cost_fob'] * $s_baru, 4);
            }
            foreach (array_keys($row) as $k) {
                if (!in_array($k, $punya, TRUE)) { unset($row[$k]); }
            }
            $tulis[] = $row;
        }

        $this->db->trans_start();
        $this->db->query("DELETE FROM $tabel WHERE id_book_invoice = ?", array($id));
        $urut = 0;
        foreach ($tulis as $row) {
            $urut++;
            $this->db->insert($tabel, array(
                'id_book_invoice' => $id,
                'no_invoice'      => (string) $h['no_invoice'],
                'urutan'          => $urut,
                'created_by'      => $user,
                'created_at'      => $now,
            ) + $row);
        }
        if ($this->kolom_ada('tbl_book_invoice_exim_export_h', 'summary_ar')) {
            $this->db->query(
                "UPDATE tbl_book_invoice_exim_export_h SET summary_ar = 1 WHERE id_book_invoice = ?",
                array($id)
            );
        }
        $this->_rekap_ulang_export($id);
        $this->_rekap_ulang_tagih_export($id);
        $this->db->trans_complete();
        if (!$this->db->trans_status()) {
            return array('gagal' => 'Invoice Summary could not be saved.');
        }
        return array('baris' => $urut);
    }

    private function _rekap_ulang_tagih_export($id)
    {
        if (!$this->db->table_exists('tbl_book_invoice_exim_pot_tagih')) {
            return;
        }
        $lama = $this->db->query(
            "SELECT dp, dp_cbd, retur, vat_persen FROM tbl_book_invoice_exim_pot_tagih
              WHERE id_book_invoice = ? LIMIT 1", array($id))->row_array();
        if (!$lama) {
            return;
        }
        $total = 0; $bersih = 0;
        foreach ($this->db->query(
            "SELECT disc, total_cm_tagih FROM tbl_book_invoice_exim_export_det
              WHERE id_book_invoice = ? AND qty_invoiced_tagih > 0", array($id)
        )->result_array() as $r) {
            $sisa = 1 - ((float) $r['disc'] / 100);
            $total  += $sisa > 0 ? (float) $r['total_cm_tagih'] / $sisa : 0;
            $bersih += (float) $r['total_cm_tagih'];
        }
        $twot = $bersih - (float) $lama['dp'] - (float) $lama['dp_cbd'] - (float) $lama['retur'];
        $vat  = $twot * (float) $lama['vat_persen'] / 100;
        $this->db->where('id_book_invoice', $id)->update('tbl_book_invoice_exim_pot_tagih', array(
            'total'       => round($total, 4),
            'discount'    => round($total - $bersih, 4),
            'twot'        => round($twot, 4),
            'vat'         => round($vat, 4),
            'grand_total' => round($twot + $vat, 4),
        ));
    }

    /**
     * Hitung ulang rekap uang Invoice Export dari baris summary-nya.
     *
     * Dipanggil sesudah baris Invoice Summary ditulis ulang dari AR. Rumusnya
     * sama persis dengan menu Invoice EXIM waktu invoicenya disimpan, jadi
     * angkanya tidak mungkin berbeda cara hitung:
     *
     *   total    = jumlah nilai KOTOR tiap baris (sebelum diskon)
     *   discount = kotor - bersih
     *   twot     = total - discount - DP - DP/CBD - retur
     *   vat      = twot x tarif
     *   grand    = twot + vat
     *
     * Nilai bersih tiap baris diambil dari total_cm yang TERSIMPAN - bukan
     * dihitung ulang dari unit cost yang sudah dibulatkan 4 angka.
     *
     * DP, DP/CBD, retur & tarif VAT tidak disentuh: itu isian orang, bukan
     * hasil hitungan baris.
     */
    private function _rekap_ulang_export($id_inv)
    {
        $id = (int) $id_inv;
        if ($id < 1 || !$this->db->table_exists('tbl_book_invoice_exim_pot')) {
            return;
        }
        $lama = $this->db->query(
            "SELECT dp, dp_cbd, retur, vat_persen FROM tbl_book_invoice_exim_pot
              WHERE id_book_invoice = ? LIMIT 1", array($id))->row_array();
        if (!$lama) {
            return;   // invoice ini memang belum punya baris rekap
        }

        $kolom = $this->db->list_fields('tbl_book_invoice_exim_export_det');
        $ada_fob = in_array('total_fob', $kolom, TRUE);
        $baris = $this->db->query("
            SELECT qty_invoiced, total_pieces, unit_cost_cm, unit_cost_fob, disc, total_cm
                   " . ($ada_fob ? ', total_fob' : ', 0 AS total_fob') . "
              FROM tbl_book_invoice_exim_export_det WHERE id_book_invoice = ?
        ", array($id))->result_array();

        $total = 0; $bersih = 0; $total_fob = 0; $bersih_fob = 0;
        foreach ($baris as $r) {
            $sisa = 1 - ((float) $r['disc'] / 100);
            $cm_bersih = (float) $r['total_cm'];
            $cm_kotor = $sisa > 0 ? $cm_bersih / $sisa : (float) $r['qty_invoiced'] * (float) $r['unit_cost_cm'];
            $total  += $cm_kotor;
            $bersih += $cm_bersih;

            $fob_bersih = (float) $r['total_fob'];
            $fob_kotor = $sisa > 0 ? $fob_bersih / $sisa : (float) $r['total_pieces'] * (float) $r['unit_cost_fob'];
            $total_fob  += $fob_kotor;
            $bersih_fob += $fob_bersih;
        }

        $dp     = (float) $lama['dp'];
        $dp_cbd = (float) $lama['dp_cbd'];
        $retur  = (float) $lama['retur'];
        $tarif  = (float) $lama['vat_persen'];

        $discount = $total - $bersih;
        $twot = $bersih - $dp - $dp_cbd - $retur;
        $vat  = $twot * $tarif / 100;

        $isi = array(
            'total'       => round($total, 4),
            'discount'    => round($discount, 4),
            'twot'        => round($twot, 4),
            'vat'         => round($vat, 4),
            'grand_total' => round($twot + $vat, 4),
        );
        // Versi FOB-nya ikut kalau kolomnya memang ada.
        $kol_pot = $this->db->list_fields('tbl_book_invoice_exim_pot');
        if (in_array('total_fob', $kol_pot, TRUE)) {
            $isi['total_fob'] = round($total_fob, 4);
        }
        if (in_array('grand_total_fob', $kol_pot, TRUE)) {
            $twot_fob = $bersih_fob - $dp - $dp_cbd - $retur;
            $isi['grand_total_fob'] = round($twot_fob + $twot_fob * $tarif / 100, 4);
        }

        $this->db->where('id_book_invoice', $id)->update('tbl_book_invoice_exim_pot', $isi);
    }

    /**
     * Proforma Invoice yang boleh diubah.
     *
     * Hanya yang masih POST: begitu lewat approval, angkanya sudah disetujui
     * dan tidak boleh berubah diam-diam. Yang tidak ada atau sudah lewat
     * approval mengembalikan NULL - pemanggilnya yang memutuskan mau bilang
     * apa ke user.
     *
     * @return array|null baris header apa adanya, siap dituang ke layar
     */
    function pi_untuk_edit($id)
    {
        $baris = $this->db->query(
            "SELECT * FROM tbl_invoice_proforma WHERE id = ? LIMIT 1",
            array((int) $id)
        )->row_array();
        if (!$baris) {
            return NULL;
        }
        if (strtoupper(trim((string) $baris['status'])) !== 'POST') {
            return NULL;
        }
        return $baris;
    }

    /**
     * Siapkan layar PI untuk mengubah sebuah proforma.
     *
     * Barisnya disalin ke tabel sementara yang dibaca layar - pilihan SO yang
     * mungkin masih tertinggal dari sesi sebelumnya dibuang dulu, supaya yang
     * tampil benar-benar isi proforma ini saja.
     *
     * @return array|null header proformanya, atau NULL kalau tidak boleh diubah
     */
    function pi_siapkan_edit($id)
    {
        $pi = $this->pi_untuk_edit($id);
        if (!$pi) {
            return NULL;
        }
        $no = (string) $pi['no_proforma_invoice'];

        $this->db->query("DELETE FROM tbl_so_det_proforma_temp");
        $this->db->query("DELETE FROM tbl_invoice_proforma_detail_temp");

        // Nama kolomnya berbeda antara tabel tetap & tabel sementara, jadi
        // dipetakan satu per satu - bukan disalin mentah.
        $so = $this->db->query("
            SELECT id_so_det, id_so_det_list, no_so, produk_detail, curr, qty, uom,
                   unit_price, total_price
              FROM tbl_invoice_proforma_detail_so
             WHERE no_invoice_proforma = ? ORDER BY id
        ", array($no))->result_array();
        $isi = array();
        foreach ($so as $r) {
            $isi[] = array(
                'id_so_det' => $r['id_so_det'],
                'id_so_det_list' => isset($r['id_so_det_list']) ? $r['id_so_det_list'] : '',
                'no_so' => $r['no_so'],
                'produk_det' => $r['produk_detail'],
                'curr' => $r['curr'],
                'qty' => $r['qty'],
                'uom' => $r['uom'],
                'price' => $r['unit_price'],
                'total' => $r['total_price'],
            );
        }
        if ($isi) {
            $this->db->insert_batch('tbl_so_det_proforma_temp',
                $this->_saring_kolom('tbl_so_det_proforma_temp', $isi));
        }

        $det = $this->db->query("
            SELECT id_so, so_no, qty, unit_price, total_price
              FROM tbl_invoice_proforma_detail
             WHERE no_invoice_proforma = ? ORDER BY id
        ", array($no))->result_array();
        if ($det) {
            $this->db->insert_batch('tbl_invoice_proforma_detail_temp',
                $this->_saring_kolom('tbl_invoice_proforma_detail_temp', $det));
        }

        return $pi;
    }

    /**
     * Lepas proforma lama sebelum ditulis ulang.
     *
     * Dipanggil tepat sebelum isi layar disimpan: baris SO-nya dibebaskan
     * (penanda no_pi di so_det dilepas), lalu header & barisnya dihapus.
     * Nomornya dikembalikan supaya yang baru memakai nomor yang sama -
     * proforma yang diedit tidak berganti nomor.
     *
     * Hanya yang masih POST. Gagalnya dilaporkan, bukan didiamkan.
     *
     * @return array array('no_pi' => ..) atau array('gagal' => ..)
     */
    function pi_hapus_untuk_edit($id)
    {
        $pi = $this->pi_untuk_edit($id);
        if (!$pi) {
            return array('gagal' => 'Only a proforma invoice that is still POST can be edited.');
        }
        $no = (string) $pi['no_proforma_invoice'];

        // Proforma KNITTING tidak punya penanda di so_det - alasannya sama
        // dengan di batal_proforma_invoice(). Barisnya dihapus di bawah,
        // dan itu sudah membebaskan SO-nya.
        $knitting = $this->pi_profit_center($no) === 'NAK';

        // Penanda di so_det dilepas lebih dulu - kalau langkah ini gagal,
        // proformanya belum tersentuh dan tinggal diulang.
        $id_sodet = array();
        foreach ($this->db->query(
            "SELECT id_so_det FROM tbl_invoice_proforma_detail_so WHERE no_invoice_proforma = ?",
            array($no)
        )->result_array() as $r) {
            foreach ($this->_daftar_id(isset($r['id_so_det']) ? $r['id_so_det'] : '') as $v) {
                $id_sodet[$v] = $v;
            }
        }
        if ($id_sodet && !$knitting) {
            $db_nag = $this->load->database('db_nag', TRUE);
            $db_nag->query(
                "UPDATE so_det SET no_pi = NULL
                  WHERE id IN (" . implode(',', $id_sodet) . ") AND no_pi = ?",
                array($no)
            );
        }

        $this->db->query("DELETE FROM tbl_invoice_proforma_detail_so WHERE no_invoice_proforma = ?",
            array($no));
        $this->db->query("DELETE FROM tbl_invoice_proforma_detail WHERE no_invoice_proforma = ?",
            array($no));
        $this->db->query("DELETE FROM tbl_invoice_proforma WHERE id = ?", array((int) $id));

        return array('no_pi' => $no);
    }
    /**
     * Proforma Invoice yang bisa dipakai memotong sebuah invoice.
     *
     * Yang dipanggil cuma jenis DP, CBD & PI NON SO - PI biasa memang bukan
     * uang muka. Aturannya:
     *
     *   - milik customer yang sama,
     *   - mata uangnya sama; yang beda tidak ikut terdaftar sama sekali
     *     (tidak boleh lintas currency),
     *   - kotak ATAS (sumber 'PI') cuma memuat PI yang SO-nya ikut ditagih
     *     invoice ini, milik customer yang sama; tidak ada yang cocok =
     *     kotaknya kosong,
     *   - kotak BAWAH (sumber 'OTHER') memuat SISANYA yang masih outstanding,
     *     tanpa filter SO maupun customer - termasuk PI NON SO yang memang
     *     tidak terikat SO. Yang mata uangnya lain tetap kelihatan tapi
     *     tidak bisa dipakai,
     *   - yang sudah CANCEL tidak ikut.
     *
     * Nilai yang boleh dipakai: kalau PI itu ber-DP dipakai nilai DP-nya,
     * kalau tidak dipakai total penuhnya. Yang ber-DP nanti masuk ke Down
     * Payment, sisanya ke Advance.
     *
     * Satu nomor PI boleh dipakai berulang, jadi tiap baris membawa:
     *   terpakai - sudah dipakai invoice LAIN
     *   dipakai  - sedang dipakai invoice ini (kalau sedang dibuka lagi)
     *   sisa     - nilai - terpakai, inilah batas yang boleh diisi
     *
     * @param string $id_customer
     * @param string $curr            mata uang invoicenya
     * @param array  $no_so           nomor SO yang ditagih invoice ini
     * @param int    $id_book_invoice invoice yang sedang dibuat (0 = baru)
     * @param string $sumber          'PI' (kotak atas) atau 'OTHER' (kotak bawah)
     */
    function pi_untuk_invoice($id_customer, $curr, $no_so = array(), $id_book_invoice = 0,
                             $sumber = 'PI', $pc_invoice = '')
    {
        if (!$this->db->table_exists('tbl_invoice_proforma')) {
            return array();
        }
        $sumber = (strtoupper(trim((string) $sumber)) === 'OTHER') ? 'OTHER' : 'PI';
        $id_inv = (int) $id_book_invoice;
        $tipe  = $this->_sql_tipe_pi('a');
        $nilai = $this->_sql_nilai_pi_dpp('a');
        // Tabel catatannya baru ada setelah migrations/20261017 - selama belum
        // dijalankan, daftarnya tetap keluar dengan pemakaian nol.
        $ada_alokasi = $this->db->table_exists('tbl_invoice_proforma_alokasi');

        // Invoice yang DIBATALKAN tidak lagi memegang uang mukanya.
        //
        // Cancel invoice cuma mengubah tbl_book_invoice.status jadi CANCEL;
        // baris alokasinya sengaja tidak dihapus supaya riwayatnya tetap
        // terbaca. Jadi penjumlahannya yang harus menyaring - tanpa ini
        // uangnya tertahan selamanya di invoice yang sudah batal, padahal
        // laporan Unearned Revenue sudah melepasnya. Yang bookingnya tidak ketemu
        // sama sekali tetap dihitung: lebih baik tertahan daripada terpakai
        // dua kali.
        $batal_inv = ($ada_alokasi && $this->db->table_exists('tbl_book_invoice'))
            ? " AND NOT EXISTS (SELECT 1 FROM tbl_book_invoice AS bc
                                 WHERE bc.id = k.id_book_invoice
                                   AND IFNULL(bc.status, '') LIKE 'CANCEL%')"
            : '';

        // Berapa yang sudah dialokasikan ke PI ini - dari alokasi mana pun.
        // Nol berarti uangnya belum masuk, jadi PI-nya belum boleh dipanggil.
        //
        // Kalau tabel alokasinya memang belum ada di pemasangan ini, batasnya
        // tidak diterapkan: lebih baik PI-nya tetap bisa dipakai daripada
        // seluruh daftarnya kosong tanpa penjelasan.
        $dialokasikan = $this->db->table_exists('tbl_alokasi_detail')
            ? "IFNULL((SELECT SUM(k.amount) FROM tbl_alokasi_detail k
                        WHERE k.no_ref = a.no_proforma_invoice), 0)"
            : '1';
        $terpakai = $ada_alokasi
            ? "IFNULL((SELECT SUM(k.amount) FROM tbl_invoice_proforma_alokasi k
                        WHERE k.no_proforma_invoice = a.no_proforma_invoice
                          AND k.id_book_invoice <> $id_inv
                          $batal_inv), 0)"
            : '0';

        // Uang muka LAMA tidak boleh ditawarkan lagi.
        //
        // Pemakaian uang muka baru tercatat per dokumen sejak Oktober 2026
        // (tbl_invoice_proforma_alokasi). Yang dipakai sebelum itu dicatat
        // langsung di jurnal, jadi tidak terbaca di sini - akibatnya PI lama
        // yang sudah habis bertahun-tahun lalu masih tampak utuh dan
        // ditawarkan lagi. Contohnya 0001/D/L/NAG/0223: uangnya sudah dipotong
        // invoice 0002/L/NAG/0523 pada Mei 2023, tapi tetap muncul dengan
        // sisa penuh.
        //
        // Jadi aturannya disamakan dengan laporan Unearned Revenue: yang boleh
        // ditawarkan cuma uang muka yang alokasinya terjadi sejak batas itu,
        // ATAU yang sisanya memang sudah diperiksa tim AR dan dimasukkan ke
        // tbl_uang_muka_awal.
        $batas_um = self::AWAL_UANG_MUKA;
        $alokasi_baru = $this->db->table_exists('tbl_alokasi')
            ? "IFNULL((SELECT COUNT(*) FROM tbl_alokasi_detail AS kb
                   INNER JOIN tbl_alokasi AS ab ON ab.no_alk = kb.no_alk
                        WHERE kb.no_ref = a.no_proforma_invoice
                          AND IFNULL(ab.status, '') NOT LIKE 'CANCEL%'
                          AND ab.tgl_alk >= '$batas_um'), 0)"
            : '1';
        $ada_saldo_awal = $this->db->table_exists('tbl_uang_muka_awal')
            ? "IFNULL((SELECT COUNT(*) FROM tbl_uang_muka_awal AS wa
                        WHERE wa.no_pi = a.no_proforma_invoice
                           OR wa.no_dokumen = a.no_proforma_invoice), 0)"
            : '0';

        // BERAPA UANGNYA YANG BENAR-BENAR ADA.
        //
        // Nilai PI itu batas atasnya - yang bisa dipotong cuma sebanyak uang
        // yang sudah diterima. Uang itu datang dari dua arah, persis seperti
        // di laporan Unearned Revenue: saldo awal yang sudah diperiksa tim AR, dan
        // alokasi sejak 1 Oktober 2026. Dijumlah, lalu dibatasi nilai PI-nya
        // sendiri supaya tidak pernah melebihi tagihan yang boleh dipotong.
        $saldo_awal_nilai = $this->db->table_exists('tbl_uang_muka_awal')
            ? "IFNULL((SELECT SUM(wn.amount) FROM tbl_uang_muka_awal AS wn
                        WHERE wn.no_pi = a.no_proforma_invoice
                           OR wn.no_dokumen = a.no_proforma_invoice), 0)"
            : '0';
        $alokasi_nilai_baru = $this->db->table_exists('tbl_alokasi')
            ? "IFNULL((SELECT SUM(kn.amount) FROM tbl_alokasi_detail AS kn
                   INNER JOIN tbl_alokasi AS an ON an.no_alk = kn.no_alk
                        WHERE kn.no_ref = a.no_proforma_invoice
                          AND IFNULL(an.status, '') NOT LIKE 'CANCEL%'
                          AND an.tgl_alk >= '$batas_um'), 0)"
            : '0';
        // Kalau tabel alokasinya memang belum ada di pemasangan ini, batas
        // uang masuk tidak diterapkan - sama seperti saringan di atas.
        $nilai_pakai = $this->db->table_exists('tbl_alokasi')
            ? "LEAST($nilai, $saldo_awal_nilai + $alokasi_nilai_baru)"
            : $nilai;

        // Nomor bank masuk / memorial yang mendanai PI ini - dibaca dari
        // alokasinya. Satu PI bisa didanai lebih dari satu dokumen, jadi
        // semuanya ditulis dipisah koma, sama seperti di laporan Unearned Revenue.
        $no_bm = ($this->db->table_exists('tbl_alokasi_detail')
                  && $this->db->table_exists('tbl_alokasi'))
            ? "IFNULL((SELECT GROUP_CONCAT(DISTINCT az.doc_number
                                   ORDER BY az.doc_number SEPARATOR ', ')
                         FROM tbl_alokasi_detail AS dz
                   INNER JOIN tbl_alokasi AS az ON az.no_alk = dz.no_alk
                        WHERE dz.no_ref = a.no_proforma_invoice
                          AND IFNULL(az.status, '') NOT LIKE 'CANCEL%'
                          AND TRIM(IFNULL(az.doc_number, '')) NOT IN ('', '-')), '')"
            : "''";
        $dipakai = $ada_alokasi
            ? "IFNULL((SELECT SUM(k.amount) FROM tbl_invoice_proforma_alokasi k
                        WHERE k.no_proforma_invoice = a.no_proforma_invoice
                          AND k.id_book_invoice = $id_inv), 0)"
            : '0';

        // Profit center uang mukanya - dipakai menolak pemakaian lintas
        // profit center. Urutan sumbernya: KEPALA PROFORMA-nya dulu, lalu
        // baris alokasinya, lalu catatan saldo awalnya.
        //
        // Kepalanya didahulukan sejak migrations/20261112: sebelum itu
        // kolomnya belum ada, jadi profit center PI hanya bisa DITEBAK
        // dari alokasi bank masuknya - dan selama alokasinya belum ada,
        // tebakannya jatuh ke 'NAG'. Akibatnya proforma knitting yang
        // belum dialokasikan terbaca garment, dan penolakan lintas profit
        // center di bawah tidak menolak apa pun. Yang tercatat di
        // kepalanya itu yang dipilih user waktu PI-nya dibuat, jadi dia
        // yang paling berhak.
        $pcHdr = $this->pi_profit_center_siap()
            ? "NULLIF(TRIM(IFNULL(a.profit_center, '')), '')" : 'NULL';
        $pcAlok = $this->kolom_ada('tbl_alokasi_detail', 'profit_center')
            ? "(SELECT NULLIF(TRIM(IFNULL(dp.profit_center, '')), '')
                  FROM tbl_alokasi_detail AS dp
            INNER JOIN tbl_alokasi AS ap ON ap.no_alk = dp.no_alk
                 WHERE dp.no_ref = a.no_proforma_invoice
                   AND IFNULL(ap.status, '') NOT LIKE 'CANCEL%'
                   AND TRIM(IFNULL(dp.profit_center, '')) <> ''
              ORDER BY ap.tgl_alk, dp.id LIMIT 1)"
            : 'NULL';
        $pcAwalPI = $this->kolom_ada('tbl_uang_muka_awal', 'profit_center')
            ? "(SELECT NULLIF(TRIM(IFNULL(wp.profit_center, '')), '')
                  FROM tbl_uang_muka_awal AS wp
                 WHERE wp.no_dokumen = a.no_proforma_invoice
                   AND TRIM(IFNULL(wp.profit_center, '')) <> '' LIMIT 1)"
            : 'NULL';
        $pcPI = "UPPER(TRIM(IFNULL(COALESCE($pcHdr, $pcAlok, $pcAwalPI), 'NAG')))";

        // Kotak atas cuma mengurus PI milik customer invoicenya; kotak bawah
        // memang tidak disaring customer - PI punya siapa pun boleh dipanggil,
        // jadi nama customernya ikut dibawa supaya kelihatan milik siapa.
        $bind = array();
        $saring_cust = '';
        if ($sumber === 'PI') {
            $saring_cust = 'AND a.id_customer = ?';
            $bind[] = $id_customer;
        }

        $baris = $this->db->query("
            SELECT a.id, a.no_proforma_invoice AS no_pi,
                   -- Yang dipajang di kolom PI No. Untuk PI biasa sama dengan
                   -- kunci barisnya; untuk baris BM/GM nanti kosong, karena
                   -- dokumennya memang belum punya Proforma Invoice.
                   a.no_proforma_invoice AS pi_label,
                   a.status, a.id_customer,
                   IFNULL(s.supplier, a.id_customer) AS customer,
                   DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS date_pi,
                   $tipe AS type_pi,
                   $nilai_pakai AS nilai,
                   $terpakai AS terpakai,
                   $dialokasikan AS sudah_dialokasikan,
                   $alokasi_baru AS alokasi_sejak_batas,
                   $ada_saldo_awal AS ada_saldo_awal,
                   $no_bm AS no_bm,
                   $pcPI AS profit_center,
                   $dipakai AS dipakai,
                   IFNULL(a.dp, 0) AS dp,
                   (SELECT GROUP_CONCAT(DISTINCT d.curr ORDER BY d.curr SEPARATOR ',')
                      FROM tbl_invoice_proforma_detail_so d
                     WHERE d.no_invoice_proforma = a.no_proforma_invoice) AS curr,
                   (SELECT GROUP_CONCAT(DISTINCT d.no_so ORDER BY d.no_so SEPARATOR ',')
                      FROM tbl_invoice_proforma_detail_so d
                     WHERE d.no_invoice_proforma = a.no_proforma_invoice) AS so_list
              FROM tbl_invoice_proforma AS a
         LEFT JOIN mastersupplier AS s ON s.Id_Supplier = a.id_customer
             WHERE IFNULL(a.status, '') NOT LIKE 'CANCEL%'
               $saring_cust
            HAVING type_pi IN ('DP', 'CBD', 'PI NON SO')
               -- SYARAT UANGNYA SUDAH ADA, dua jalan yang sama sahnya:
               --
               -- a. saldo awal yang sudah diperiksa tim AR. Ini yang menentukan
               --    sendiri - PI-nya boleh saja belum pernah lewat menu Alokasi,
               --    dan memang begitulah sebagian uang muka lama: uangnya masuk
               --    lewat BM yang langsung mengkredit COA uang muka. Kalau di
               --    sini masih disyaratkan ada alokasi, uang muka itu hilang
               --    dari daftar padahal saldonya nyata.
               --
               -- b. alokasi yang terjadi SEJAK 1 Oktober 2026. Pemakaian sebelum
               --    batas itu tidak tercatat per dokumen, jadi sisanya tidak bisa
               --    dipastikan - uang muka lama yang sudah habis bertahun-tahun
               --    lalu tidak boleh ditawarkan lagi. Lihat catatan batas tanggal
               --    di atas.
               AND (ada_saldo_awal > 0
                    OR (sudah_dialokasikan > 0 AND alokasi_sejak_batas > 0))
          ORDER BY a.tgl_proforma_inv DESC, a.no_proforma_invoice DESC
        ", $bind)->result_array();

        // ---------- SALDO AWAL yang tidak punya catatan Proforma Invoice ----------
        //
        // Uang muka yang masih bersisa per 1 Oktober 2026 sebagian besar
        // nomornya dari sistem lama (PI-45930A, PI-44672, ...) dan tidak
        // pernah tercatat di tbl_invoice_proforma. Query di atas membacanya
        // dari tabel itu, jadi uang muka ini tidak akan pernah muncul -
        // saldonya mengendap dan tidak bisa dipakai memotong invoice.
        //
        // Yang diambil cuma yang nomornya memang BUKAN Proforma Invoice:
        // yang ada PI-nya sudah terbawa query di atas, kalau dibaca lagi
        // barisnya dobel dan saldonya kelihatan dua kali lipat.
        //
        // Kuncinya no_dokumen - sama dengan kunci baris di laporan Unearned Revenue.
        // Dengan begitu potongan invoicenya pasti jatuh ke baris yang sama di
        // laporan, tidak bikin baris sendiri.
        //
        // Tempatnya selalu kartu Others: uang muka ini tidak terikat SO
        // invoice mana pun, jadi tidak pernah masuk kartu atas.
        if ($sumber === 'OTHER' && $this->db->table_exists('tbl_uang_muka_awal')) {
            // Sama urutannya dengan laporan: kolomnya sendiri, lalu jurnal
            // dokumen BM/GM-nya.
            $kodeAwalCI = $this->kolom_ada('tbl_uang_muka_awal', 'profit_center')
                ? "NULLIF(TRIM(IFNULL(w.profit_center, '')), '')" : 'NULL';
            $pcJurnalCI = $this->db->table_exists('tbl_list_journal')
                ? "(SELECT NULLIF(TRIM(IFNULL(jw.profit_center, '')), '')
                      FROM tbl_list_journal AS jw
                     WHERE jw.no_journal = w.no_bm
                       AND TRIM(IFNULL(jw.profit_center, '')) <> ''
                  ORDER BY IF(jw.no_coa = w.no_coa, 0, 1), jw.id LIMIT 1)"
                : 'NULL';
            $terpakai_aw = $ada_alokasi
                ? "IFNULL((SELECT SUM(k.amount) FROM tbl_invoice_proforma_alokasi k
                            WHERE k.no_proforma_invoice = g.no_pi
                              AND k.id_book_invoice <> $id_inv
                              $batal_inv), 0)"
                : '0';
            $dipakai_aw = $ada_alokasi
                ? "IFNULL((SELECT SUM(k.amount) FROM tbl_invoice_proforma_alokasi k
                            WHERE k.no_proforma_invoice = g.no_pi
                              AND k.id_book_invoice = $id_inv), 0)"
                : '0';
            $baris = array_merge($baris, $this->db->query("
                SELECT 0 AS id, g.no_pi, g.pi_label, 'OPENING BALANCE' AS status,
                       IFNULL(g.id_customer, '') AS id_customer,
                       UPPER(IFNULL(NULLIF(TRIM(s.supplier), ''),
                                    IFNULL(NULLIF(TRIM(g.nama_customer), ''),
                                           IFNULL(g.id_customer, '')))) AS customer,
                       g.date_pi,
                       'ADVANCE' AS type_pi,
                       g.nilai,
                       $terpakai_aw AS terpakai,
                       1 AS sudah_dialokasikan,
                       0 AS alokasi_sejak_batas,
                       1 AS ada_saldo_awal,
                       g.no_bm,
                       g.profit_center,
                       $dipakai_aw AS dipakai,
                       0 AS dp,
                       g.curr,
                       '' AS so_list
                  FROM (SELECT w.no_dokumen AS no_pi,
                               MAX(IFNULL(w.no_pi, '')) AS pi_label,
                               UPPER(TRIM(IFNULL(MAX(COALESCE($kodeAwalCI,
                                     $pcJurnalCI)), 'NAG'))) AS profit_center,
                               MAX(w.id_customer) AS id_customer,
                               MAX(w.customer) AS nama_customer,
                               DATE_FORMAT(MIN(w.tgl_masuk), '%Y-%m-%d') AS date_pi,
                               MAX(IFNULL(NULLIF(TRIM(w.curr), ''), 'IDR')) AS curr,
                               SUM(w.amount) AS nilai,
                               IFNULL(GROUP_CONCAT(DISTINCT NULLIF(TRIM(w.no_bm), '')
                                      ORDER BY NULLIF(TRIM(w.no_bm), '')
                                      SEPARATOR ', '), '') AS no_bm
                          FROM tbl_uang_muka_awal AS w
                         WHERE TRIM(IFNULL(w.no_dokumen, '')) <> ''
                           AND NOT EXISTS (
                               SELECT 1 FROM tbl_invoice_proforma AS pz
                                WHERE pz.no_proforma_invoice = w.no_dokumen
                                   OR pz.no_proforma_invoice =
                                      NULLIF(TRIM(IFNULL(w.no_pi, '')), ''))
                      GROUP BY w.no_dokumen) AS g
             LEFT JOIN mastersupplier AS s ON s.Id_Supplier = g.id_customer
              ORDER BY g.date_pi DESC, g.no_pi DESC
            ")->result_array());
        }

        // ---------- BM / GM yang BELUM dialokasikan ----------
        //
        // Uangnya sudah diterima dan sudah mengkredit COA uang muka, tapi
        // belum pernah lewat menu Alokasi - jadi belum punya nomor PI. Di
        // laporan Unearned Revenue barisnya sudah muncul sebagai Addition sejak
        // 28-10-2026; kalau di sini tidak ditawarkan, uangnya kelihatan di
        // laporan tapi tidak bisa dipakai memotong apa pun.
        //
        // Dibaca dari sumber yang SAMA dengan laporan - buku besarnya, bukan
        // dokumen bank masuknya - supaya nomor yang muncul di sini pasti ada
        // di laporan mutasinya, dan nilainya tidak pernah berbeda.
        //
        // Kuncinya nomor jurnalnya, sama dengan kunci baris di laporan.
        if ($sumber === 'OTHER'
            && $this->db->table_exists('tbl_list_journal')
            && $this->db->table_exists('mastercoa_v2')) {
            $coa_um_ci = "(SELECT no_coa FROM mastercoa_v2
                            WHERE IFNULL(inv_type, '') LIKE '%DP/CBD%' GROUP BY no_coa)";
            // Yang sudah dialokasikan tidak diulang di sini: yang mengkredit
            // COA uang muka untuk dokumen itu adalah jurnal ALOKASInya, dan
            // PI-nya sudah terbawa query pertama.
            $belumAlk = ($this->db->table_exists('tbl_alokasi_detail')
                         && $this->db->table_exists('tbl_alokasi'))
                ? "AND NOT EXISTS (
                       SELECT 1 FROM tbl_alokasi_detail AS dz
                         INNER JOIN tbl_alokasi AS az ON az.no_alk = dz.no_alk
                        WHERE az.doc_number = j.no_journal
                          AND dz.coa = j.no_coa
                          AND IFNULL(az.status, '') NOT LIKE 'CANCEL%')"
                : '';
            // Yang nomornya sudah masuk daftar saldo awal juga tidak diulang -
            // sisanya sudah dihitung di sana.
            $bukanAwal = $this->db->table_exists('tbl_uang_muka_awal')
                ? "AND NOT EXISTS (SELECT 1 FROM tbl_uang_muka_awal AS wz
                                    WHERE wz.no_dokumen = j.no_journal)"
                : '';
            // Namanya: buyer dulu, lalu Source bank masuk AP. Keterangan
            // jurnalnya TIDAK dipakai - lihat catatan di subledger_uang_muka().
            $srcCI = $this->db->table_exists('tbl_bankin_arcollection')
                ? "(SELECT UPPER(TRIM(bk.customer)) FROM tbl_bankin_arcollection AS bk
                     WHERE bk.doc_num = j.no_journal
                       AND TRIM(IFNULL(bk.customer, '')) <> ''
                  ORDER BY bk.id LIMIT 1)"
                : 'NULL';
            // Nomor PI cuma dipajang kalau reff_doc-nya memang Proforma
            // Invoice yang ada - supaya nomor DN / invoice tidak nyasar.
            $piLabelBM = "IFNULL((SELECT pz.no_proforma_invoice
                                    FROM tbl_invoice_proforma AS pz
                                   WHERE pz.no_proforma_invoice =
                                         NULLIF(TRIM(NULLIF(TRIM(j.reff_doc), '-')), '')
                                   LIMIT 1), '')";
            $terpakai_bm = $ada_alokasi
                ? "IFNULL((SELECT SUM(k.amount) FROM tbl_invoice_proforma_alokasi k
                            WHERE k.no_proforma_invoice = b.no_pi
                              AND k.id_book_invoice <> $id_inv
                              $batal_inv), 0)"
                : '0';
            $dipakai_bm = $ada_alokasi
                ? "IFNULL((SELECT SUM(k.amount) FROM tbl_invoice_proforma_alokasi k
                            WHERE k.no_proforma_invoice = b.no_pi
                              AND k.id_book_invoice = $id_inv), 0)"
                : '0';
            $baris = array_merge($baris, $this->db->query("
                SELECT 0 AS id, b.no_pi, b.pi_label, 'NOT ALLOCATED' AS status,
                       '' AS id_customer, b.customer, b.date_pi,
                       'ADVANCE' AS type_pi, b.nilai,
                       $terpakai_bm AS terpakai,
                       1 AS sudah_dialokasikan,
                       1 AS alokasi_sejak_batas,
                       0 AS ada_saldo_awal,
                       b.no_pi AS no_bm,
                       b.profit_center,
                       $dipakai_bm AS dipakai,
                       0 AS dp, b.curr, '' AS so_list
                  FROM (SELECT j.no_journal AS no_pi,
                               MAX($piLabelBM) AS pi_label,
                               MAX(UPPER(TRIM(IFNULL(IFNULL(
                                   NULLIF(TRIM(NULLIF(TRIM(j.buyer), '-')), ''),
                                   $srcCI), '')))) AS customer,
                               DATE_FORMAT(MIN(j.tgl_journal), '%Y-%m-%d') AS date_pi,
                               MAX(IFNULL(NULLIF(TRIM(j.curr), ''), 'IDR')) AS curr,
                               UPPER(TRIM(IFNULL(MAX(NULLIF(TRIM(
                                     IFNULL(j.profit_center, '')), '')), 'NAG')))
                                     AS profit_center,
                               SUM(j.credit) AS nilai
                          FROM tbl_list_journal AS j
                    INNER JOIN $coa_um_ci AS cu ON cu.no_coa = j.no_coa
                         WHERE j.tgl_journal >= '$batas_um'
                           AND IFNULL(j.status, '') NOT LIKE 'CANCEL%'
                           AND IFNULL(j.credit, 0) > 0
                           AND (UPPER(IFNULL(j.no_journal, '')) LIKE 'BM/%'
                                OR UPPER(IFNULL(j.no_journal, '')) LIKE 'GM/%')
                           $belumAlk
                           $bukanAwal
                      GROUP BY j.no_journal) AS b
              ORDER BY b.date_pi DESC, b.no_pi DESC
            ")->result_array());
        }

        $mau = strtoupper(trim((string) $curr));
        // Profit center invoicenya. Yang dikirim layar cuma cadangan - kalau
        // bookingnya sudah tersimpan, yang dipakai isi bookingnya, supaya
        // daftar di layar persis sama dengan yang nanti boleh disimpan.
        $mau_pc = strtoupper(trim((string) $pc_invoice));
        if ($id_inv > 0 && $this->db->table_exists('tbl_book_invoice')
            && $this->kolom_ada('tbl_book_invoice', 'profit_center')) {
            $bk = $this->db->query(
                "SELECT profit_center FROM tbl_book_invoice WHERE id = ? LIMIT 1",
                array($id_inv)
            )->row_array();
            $dari_db = strtoupper(trim((string) (isset($bk['profit_center'])
                ? $bk['profit_center'] : '')));
            if ($dari_db !== '') { $mau_pc = $dari_db; }
        }
        // Kosong berarti tidak disebut di mana pun - daftarnya tidak disaring,
        // supaya pemanggil lama tidak ikut berubah perilaku.
        $so = array();
        foreach ((array) $no_so as $v) {
            $v = strtoupper(trim((string) $v));
            if ($v !== '' && $v !== '-') { $so[$v] = $v; }
        }

        $keluar = array();
        foreach ($baris as $r) {
            // Mata uangnya diambil dari baris PI-nya - header PI tidak
            // menyimpan currency sendiri.
            $curr_pi = strtoupper(trim((string) $r['curr']));
            $curr_sama = ($mau === '' || $curr_pi === '' || $curr_pi === $mau);

            // LINTAS PROFIT CENTER TIDAK BOLEH. Uang muka knitting tidak
            // boleh memotong invoice garment, dan sebaliknya - nilainya
            // langsung mengurangi tagihan, jadi salah profit center berarti
            // salah buku tanpa kelihatan.
            //
            // Yang kosong dianggap NAG, sama dengan bawaan di laporan - jadi
            // tidak ada baris yang jadi "bebas dipakai siapa saja".
            $pc_baris = strtoupper(trim((string) (isset($r['profit_center'])
                ? $r['profit_center'] : '')));
            if ($pc_baris === '') { $pc_baris = 'NAG'; }
            $pc_sama = ($mau_pc === '' || $pc_baris === $mau_pc);

            // SO-nya ikut ditagih invoice ini? PI NON SO memang tidak punya SO,
            // jadi tidak pernah "cocok" - tempatnya di kotak bawah.
            $cocok_so = FALSE;
            foreach (explode(',', (string) $r['so_list']) as $v) {
                $v = strtoupper(trim($v));
                if ($v !== '' && isset($so[$v])) { $cocok_so = TRUE; break; }
            }
            $cust_sama = ((string) $r['id_customer'] === (string) $id_customer);
            // Baris yang tempatnya di kotak atas: SO-nya ikut ditagih, milik
            // customer yang sama, dan mata uangnya sama.
            $di_kotak_atas = ($cocok_so && $cust_sama && $curr_sama);

            $r['nilai']    = round((float) $r['nilai'], 2);
            $r['terpakai'] = round((float) $r['terpakai'], 2);
            $r['dipakai']  = round((float) $r['dipakai'], 2);
            $r['sisa']     = round($r['nilai'] - $r['terpakai'], 2);
            // Yang ber-DP masuk Down Payment, sisanya (CBD & PI NON SO tanpa
            // DP) masuk Advance.
            $r['bagian'] = ((float) $r['dp']) > 0 ? 'DP' : 'ADVANCE';
            $r['sumber'] = $sumber;

            // Baris beda profit center tidak didaftar sama sekali - sama
            // seperti beda mata uang, memang tidak boleh dipakai.
            if (!$pc_sama) { continue; }

            if ($sumber === 'PI') {
                if (!$di_kotak_atas) { continue; }
                $r['boleh'] = 1;
                $r['alasan'] = '';
            } else {
                // Kotak bawah: yang sudah ada di kotak atas tidak diulang, dan
                // yang sisanya habis tidak perlu ditawarkan lagi.
                if ($di_kotak_atas) { continue; }
                if ($r['sisa'] <= 0 && $r['dipakai'] <= 0) { continue; }
                // Mata uang lain tidak ikut didaftar sama sekali - memang tidak
                // boleh dipakai, jadi tidak perlu memanjangkan daftarnya.
                if (!$curr_sama) { continue; }
                $r['boleh'] = 1;
                $r['alasan'] = '';
            }

            if ($r['boleh'] === 1 && $r['sisa'] <= 0 && $r['dipakai'] <= 0) {
                $r['boleh'] = 0;
                $r['alasan'] = 'Fully used';
            }
            $keluar[] = $r;
        }
        return $keluar;
    }
    /** Proforma Invoice yang sedang dipakai sebuah invoice. */
    function alokasi_pi_invoice($id_book_invoice)
    {
        if (!$this->db->table_exists('tbl_invoice_proforma_alokasi')) {
            return array();
        }
        // Kotak asalnya ikut dibaca: yang dari kotak bawah (OTHER) nomornya
        // BUKAN Proforma Invoice yang SO-nya ikut ditagih invoice ini, jadi
        // perlu kelihatan waktu invoicenya diperiksa. Kolomnya baru ada
        // sesudah migrations/20261020 - sebelum itu semuanya dari daftar PI.
        $sumber = $this->kolom_ada('tbl_invoice_proforma_alokasi', 'sumber')
            ? "IFNULL(NULLIF(TRIM(sumber), ''), 'PI')" : "'PI'";
        return $this->db->query("
            SELECT id, id_proforma, no_proforma_invoice, type_pi, curr,
                   nilai_pi, amount, bagian, $sumber AS sumber
              FROM tbl_invoice_proforma_alokasi
             WHERE id_book_invoice = ?
          ORDER BY id
        ", array((int) $id_book_invoice))->result_array();
    }

    /**
     * Catat Proforma Invoice yang dipakai sebuah invoice.
     *
     * Barisnya ditulis ulang - yang dilepas otomatis jadi sisa PI-nya lagi.
     * Nilai & bagiannya tidak diambil dari layar tapi dihitung lagi di sini:
     * yang dikirim layar cuma nomor PI & berapa yang mau dipakai.
     *
     * Pemakaian yang melebihi sisa PI ditolak, dan kalau ada satu saja yang
     * ditolak tidak ada yang tersimpan - lebih baik diulang daripada separuh.
     */
    function simpan_alokasi_pi($id_book_invoice, $rows, $user, $now, $no_invoice = '', $curr_invoice = '')
    {
        $id = (int) $id_book_invoice;
        if ($id < 1) {
            return array('gagal' => 'Invoice not found.');
        }
        if (!$this->db->table_exists('tbl_invoice_proforma_alokasi')) {
            return array('gagal' => 'Proforma allocation table is not ready yet.');
        }

        // Mata uang invoicenya: dari baris SJ-nya kalau sudah tersimpan,
        // selain itu yang dikirim layar. Dipakai menolak PI mata uang lain -
        // nilainya langsung memotong tagihan, jadi kalau beda angkanya salah
        // tanpa kelihatan.
        $curr_inv = strtoupper(trim((string) $curr_invoice));
        if ($this->db->table_exists('tbl_invoice_detail')) {
            $baris_inv = $this->db->query(
                "SELECT MAX(curr) AS curr FROM tbl_invoice_detail WHERE id_book_invoice = ?",
                array($id)
            )->row_array();
            $dari_db = strtoupper(trim((string) (isset($baris_inv['curr']) ? $baris_inv['curr'] : '')));
            if ($dari_db !== '') { $curr_inv = $dari_db; }
        }

        // Profit center invoicenya, dari bookingnya sendiri - bukan dari
        // layar. Ini saringan, jadi sumbernya harus yang tidak bisa diubah
        // pengirim.
        $pc_inv = '';
        if ($this->db->table_exists('tbl_book_invoice')
            && $this->kolom_ada('tbl_book_invoice', 'profit_center')) {
            $bk = $this->db->query(
                "SELECT profit_center FROM tbl_book_invoice WHERE id = ? LIMIT 1",
                array($id)
            )->row_array();
            $pc_inv = strtoupper(trim((string) (isset($bk['profit_center'])
                ? $bk['profit_center'] : '')));
        }

        $isi = array();
        foreach ((array) $rows as $r) {
            $no = trim((string) (isset($r['no_proforma_invoice']) ? $r['no_proforma_invoice'] : ''));
            $pakai = round((float) (isset($r['amount']) ? $r['amount'] : 0), 2);
            if ($no === '' || $pakai <= 0) { continue; }

            $pi = $this->db->query("
                SELECT a.id, a.no_proforma_invoice, " . $this->_sql_tipe_pi('a') . " AS type_pi,
                       " . $this->_sql_nilai_pi_dpp('a') . " AS nilai, IFNULL(a.dp, 0) AS dp,
                       (SELECT GROUP_CONCAT(DISTINCT d.curr ORDER BY d.curr SEPARATOR ',')
                          FROM tbl_invoice_proforma_detail_so d
                         WHERE d.no_invoice_proforma = a.no_proforma_invoice) AS curr
                  FROM tbl_invoice_proforma a
                 WHERE a.no_proforma_invoice = ? LIMIT 1
            ", array($no))->row_array();
            if (!$pi && $this->db->table_exists('tbl_uang_muka_awal')) {
                // Uang muka SALDO AWAL: nomornya dari sistem lama, tidak
                // pernah tercatat sebagai Proforma Invoice di sini. Nilainya
                // dibaca dari catatan saldo awal yang sudah diperiksa tim AR -
                // itu yang jadi batas berapa boleh dipotong.
                $aw = $this->db->query("
                    SELECT MAX(IFNULL(NULLIF(TRIM(curr), ''), 'IDR')) AS curr,
                           SUM(amount) AS nilai
                      FROM tbl_uang_muka_awal
                     WHERE no_dokumen = ?
                ", array($no))->row_array();
                if ($aw && isset($aw['nilai']) && $aw['nilai'] !== NULL) {
                    $pi = array('id' => 0, 'no_proforma_invoice' => $no,
                                'type_pi' => 'ADVANCE', 'nilai' => $aw['nilai'],
                                'dp' => 0, 'curr' => $aw['curr']);
                }
            }
            if (!$pi && $this->db->table_exists('tbl_list_journal')
                && $this->db->table_exists('mastercoa_v2')) {
                // Uang muka dari BM / GM yang belum dialokasikan: belum punya
                // nomor PI, jadi yang dikirim layar nomor dokumennya. Batas
                // nilainya sebanyak yang mengkredit COA uang muka.
                $batas_bm = self::AWAL_UANG_MUKA;
                $bm = $this->db->query("
                    SELECT MAX(IFNULL(NULLIF(TRIM(j.curr), ''), 'IDR')) AS curr,
                           SUM(j.credit) AS nilai
                      FROM tbl_list_journal AS j
                INNER JOIN (SELECT no_coa FROM mastercoa_v2
                             WHERE IFNULL(inv_type, '') LIKE '%DP/CBD%'
                          GROUP BY no_coa) AS cu ON cu.no_coa = j.no_coa
                     WHERE j.no_journal = ?
                       AND j.tgl_journal >= '$batas_bm'
                       AND IFNULL(j.status, '') NOT LIKE 'CANCEL%'
                       AND IFNULL(j.credit, 0) > 0
                ", array($no))->row_array();
                if ($bm && isset($bm['nilai']) && $bm['nilai'] !== NULL) {
                    $pi = array('id' => 0, 'no_proforma_invoice' => $no,
                                'type_pi' => 'ADVANCE', 'nilai' => $bm['nilai'],
                                'dp' => 0, 'curr' => $bm['curr']);
                }
            }
            if (!$pi) {
                return array('gagal' => 'Proforma invoice ' . $no . ' not found.');
            }

            // Mata uangnya diambil dari baris PI-nya - header PI tidak menyimpan
            // currency sendiri. Kosong berarti PI-nya tidak punya baris SO, dan
            // itu tidak bisa dibandingkan - dibiarkan lewat.
            $curr_pi = strtoupper(trim((string) $pi['curr']));
            if ($curr_inv !== '' && $curr_pi !== '' && $curr_pi !== $curr_inv) {
                return array('gagal' => 'Proforma invoice ' . $no . ' is in ' . $curr_pi
                    . ' - this invoice is in ' . $curr_inv . '. Different currency cannot be used.');
            }

            // Lintas profit center ditolak - lihat catatan di
            // pi_untuk_invoice(). Yang kosong dianggap NAG.
            if ($pc_inv !== '') {
                $pc_um = strtoupper(trim((string) $this->_pc_uang_muka($no)));
                if ($pc_um === '') { $pc_um = 'NAG'; }
                if ($pc_um !== $pc_inv) {
                    return array('gagal' => 'Advance ' . $no . ' belongs to profit center '
                        . $pc_um . ' - this invoice is ' . $pc_inv
                        . '. It cannot be used across profit centers.');
                }
            }

            $nilai = round((float) $pi['nilai'], 2);
            // Sisanya diukur dengan aturan yang sama seperti daftarnya:
            // pemakaian oleh invoice yang sudah dibatalkan tidak dihitung.
            $batal_sim = $this->db->table_exists('tbl_book_invoice')
                ? " AND NOT EXISTS (SELECT 1 FROM tbl_book_invoice AS bc
                                     WHERE bc.id = k.id_book_invoice
                                       AND IFNULL(bc.status, '') LIKE 'CANCEL%')"
                : '';
            $lain = (float) $this->db->query("
                SELECT IFNULL(SUM(k.amount), 0) AS n
                  FROM tbl_invoice_proforma_alokasi AS k
                 WHERE k.no_proforma_invoice = ? AND k.id_book_invoice <> ?
                   $batal_sim
            ", array($no, $id))->row_array()['n'];
            $sisa = round($nilai - $lain, 2);
            if ($pakai > $sisa + 0.001) {
                return array('gagal' => 'Proforma invoice ' . $no . ' only has '
                    . number_format($sisa, 2) . ' left.');
            }

            // Kotak mana yang dipakai ikut dicatat: yang dari kotak bawah
            // tidak terikat SO invoice ini, jadi perlu kelihatan di laporan.
            // Kolomnya baru ada setelah migrations/20261020 - selama belum
            // dijalankan, alokasinya tetap tersimpan tanpa penanda ini.
            $asal = (strtoupper(trim((string) (isset($r['sumber']) ? $r['sumber'] : '')))
                === 'OTHER') ? 'OTHER' : 'PI';
            $isi[] = array(
                'id_book_invoice' => $id,
                'no_invoice' => (string) $no_invoice,
                'id_proforma' => (int) $pi['id'],
                'no_proforma_invoice' => $no,
                'type_pi' => (string) $pi['type_pi'],
                'curr' => (string) $pi['curr'],
                'nilai_pi' => $nilai,
                'amount' => $pakai,
                'bagian' => ((float) $pi['dp']) > 0 ? 'DP' : 'ADVANCE',
                'sumber' => $asal,
                'created_by' => (string) $user,
                'created_at' => (string) $now,
            );
        }

        $ada_sumber = $this->kolom_ada('tbl_invoice_proforma_alokasi', 'sumber');
        $this->db->trans_start();
        $this->db->query("DELETE FROM tbl_invoice_proforma_alokasi WHERE id_book_invoice = ?",
            array($id));
        foreach ($isi as $baris) {
            if (!$ada_sumber) { unset($baris['sumber']); }
            $kolom = array(); $tanya = array(); $bind = array();
            foreach ($baris as $k => $v) { $kolom[] = $k; $tanya[] = '?'; $bind[] = $v; }
            $this->db->query("INSERT INTO tbl_invoice_proforma_alokasi ("
                . implode(', ', $kolom) . ") VALUES (" . implode(', ', $tanya) . ")", $bind);
        }
        $this->db->trans_complete();
        if (!$this->db->trans_status()) {
            return array('gagal' => 'Proforma allocation could not be saved.');
        }
        return array('baris' => count($isi));
    }
    /**
     * Profit center sebuah uang muka, dari nomor dokumennya.
     *
     * Satu nomor bisa datang dari tiga tempat, dan urutannya sama dengan yang
     * dipakai laporan Unearned Revenue supaya keduanya tidak pernah berbeda pendapat:
     * baris alokasinya, catatan saldo awalnya, lalu jurnal dokumen BM/GM-nya.
     * Kosong berarti belum diisi - pemanggilnya yang memutuskan bawaannya.
     */
    private function _pc_uang_muka($no)
    {
        $no = (string) $no;
        if (trim($no) === '') { return ''; }

        if ($this->kolom_ada('tbl_alokasi_detail', 'profit_center')
            && $this->db->table_exists('tbl_alokasi')) {
            $b = $this->db->query("
                SELECT d.profit_center AS pc FROM tbl_alokasi_detail AS d
          INNER JOIN tbl_alokasi AS a ON a.no_alk = d.no_alk
               WHERE d.no_ref = ?
                 AND IFNULL(a.status, '') NOT LIKE 'CANCEL%'
                 AND TRIM(IFNULL(d.profit_center, '')) <> ''
            ORDER BY a.tgl_alk, d.id LIMIT 1
            ", array($no))->row_array();
            if (!empty($b['pc'])) { return trim((string) $b['pc']); }
        }

        if ($this->kolom_ada('tbl_uang_muka_awal', 'profit_center')) {
            $b = $this->db->query("
                SELECT profit_center AS pc FROM tbl_uang_muka_awal
                 WHERE no_dokumen = ?
                   AND TRIM(IFNULL(profit_center, '')) <> '' LIMIT 1
            ", array($no))->row_array();
            if (!empty($b['pc'])) { return trim((string) $b['pc']); }
        }

        // Nomor dokumennya sendiri (baris BM/GM), atau dokumen BM/GM yang
        // menerbitkan saldo awalnya.
        if ($this->db->table_exists('tbl_list_journal')) {
            $b = $this->db->query("
                SELECT j.profit_center AS pc FROM tbl_list_journal AS j
                 WHERE j.no_journal = ?
                   AND TRIM(IFNULL(j.profit_center, '')) <> ''
              ORDER BY j.id LIMIT 1
            ", array($no))->row_array();
            if (!empty($b['pc'])) { return trim((string) $b['pc']); }

            if ($this->db->table_exists('tbl_uang_muka_awal')) {
                $b = $this->db->query("
                    SELECT j.profit_center AS pc
                      FROM tbl_uang_muka_awal AS w
                INNER JOIN tbl_list_journal AS j ON j.no_journal = w.no_bm
                     WHERE w.no_dokumen = ?
                       AND TRIM(IFNULL(j.profit_center, '')) <> ''
                  ORDER BY IF(j.no_coa = w.no_coa, 0, 1), j.id LIMIT 1
                ", array($no))->row_array();
                if (!empty($b['pc'])) { return trim((string) $b['pc']); }
            }
        }

        return '';
    }

    /**
     * Ekspresi SQL nilai Proforma Invoice yang boleh memotong invoice - DPP,
     * tanpa PPN.
     *
     * Yang dipajang di daftar & approval itu nilai TAGIHANNYA (sudah termasuk
     * pajak), tapi yang memotong tagihan invoice cuma DPP-nya. Porsinya
     * diambil dari perbandingan Total Without Tax : Grand Total pada PI itu,
     * jadi berlaku untuk DP nominal maupun persen. Kalau PI-nya memang tanpa
     * pajak, twot = total dan hasilnya sama saja.
     */
    private function _sql_nilai_pi_dpp($alias = 'a', $tabel = 'tbl_invoice_proforma')
    {
        $kotor = $this->_sql_nilai_dp($alias, $tabel);
        if (!$this->kolom_ada($tabel, 'twot')) {
            return $kotor;
        }
        return "IF(IFNULL($alias.total, 0) > 0 AND IFNULL($alias.twot, 0) > 0,"
            . " ($kotor) * ($alias.twot / $alias.total), ($kotor))";
    }

    /**
     * Ekspresi SQL jenis proforma: PI / PI NON SO / DP / CBD.
     *
     * Dibaca dari kolomnya kalau ada isinya. Baris lama yang kolomnya masih
     * kosong - atau database yang belum dimigrasi - dikenali dari nomornya:
     * ruas kedua 'D' berarti DP, 'C' berarti CBD.
     */
    /**
     * PO yang dicetak di invoice knitting: PO BUYER, apa adanya.
     *
     * Dulu yang diambil po_konsumen. Sekarang patokannya po_buyer saja -
     * tanpa jatuh ke po_konsumen kalau kosong: PO yang benar cuma satu, dan
     * menukarnya diam-diam malah bikin cetakan menyebut PO yang bukan itu.
     *
     * Nama kolom keluarannya tetap po_konsumen: nama itu dipakai sepanjang
     * alur simpan & cetak (tbl_invoice_detail_knitting dan cetakannya), jadi
     * yang berubah sumbernya saja, bukan seluruh rantainya.
     */
    public function _sql_po_buyer($alias = 'i')
    {
        return "$alias.po_buyer";
    }

    private function _sql_tipe_pi($alias = 'a', $tabel = 'tbl_invoice_proforma', $bawaan = 'PI')
    {
        $dari_nomor = "CASE SUBSTRING_INDEX(SUBSTRING_INDEX($alias.no_proforma_invoice, '/', 2), '/', -1)"
            . " WHEN 'C' THEN 'CBD' WHEN 'D' THEN 'DP' ELSE '$bawaan' END";
        return $this->kolom_ada($tabel, 'type_pi')
            ? "IFNULL(NULLIF($alias.type_pi, ''), $dari_nomor)"
            : $dari_nomor;
    }

    /**
     * Ekspresi SQL nilai DP - yang benar-benar ditagih lebih dulu.
     *
     * DP-nya boleh ditulis sebagai nominal atau persen dari total. DP nol
     * berarti seluruhnya ditagih di muka (CBD). Selama kolom patokannya belum
     * ada - database yang belum dimigrasi - tabel itu memang tidak memuat
     * DP/CBD, jadi totalnya yang dipakai.
     */
    private function _sql_nilai_dp($alias = 'a', $tabel = 'tbl_invoice_proforma')
    {
        if (!$this->kolom_ada($tabel, 'tipe_dp')) {
            return "$alias.total";
        }
        return "IF($alias.dp = '0', $alias.total,"
            . " IF($alias.tipe_dp = '%', ($alias.total * ($alias.dp/100)), $alias.dp))";
    }

    /** Ada tidaknya satu kolom - dipakai kolom yang baru ada setelah migrasi. */
    private function kolom_ada($tabel, $kolom)
    {
        return $this->db->table_exists($tabel)
            && in_array($kolom, $this->db->list_fields($tabel), TRUE);
    }

    /**
     * Satu baris Invoice Summary dari layar, dirapikan + hitungannya.
     *
     * Dipakai dua-duanya - waktu disimpan DAN waktu dibuat pratinjau - supaya
     * yang terlihat di PDF persis sama dengan yang nanti tersimpan.
     *
     * total_cm & total_fob ikut ditulis dengan rumus yang sama persis dengan
     * menu Invoice EXIM: CM dari Qty Invoiced, FOB dari Total Pieces, keduanya
     * sesudah diskon.
     */
    private function _rapikan_summary($r, $kolom = null)
    {
        $kolom = $kolom === null ? $this->_kolom_summary : $kolom;

        $isi = array();
        foreach ($kolom as $k) {
            $v = isset($r[$k]) ? $r[$k] : null;
            if (in_array($k, $this->_angka_summary, TRUE)) {
                $isi[$k] = (float) str_replace(',', '', (string) $v);
            } else {
                $isi[$k] = $v === null ? null : trim((string) $v);
            }
        }

        $qty    = isset($isi['qty_invoiced']) ? (float) $isi['qty_invoiced'] : 0;
        $pieces = isset($isi['total_pieces']) ? (float) $isi['total_pieces'] : 0;
        $cm     = isset($isi['unit_cost_cm']) ? (float) $isi['unit_cost_cm'] : 0;
        $fob    = isset($isi['unit_cost_fob']) ? (float) $isi['unit_cost_fob'] : 0;
        $sisa   = 1 - (isset($isi['disc']) ? (float) $isi['disc'] : 0) / 100;

        $isi['total_cm']  = round($qty * $cm * $sisa, 4);
        $isi['total_fob'] = round($pieces * $fob * $sisa, 4);
        return $isi;
    }

    /**
     * Baris Invoice Summary yang sedang ada di layar, siap dicetak.
     *
     * Pratinjau dibuat dari isi layar - termasuk yang BELUM disimpan - jadi
     * yang terlihat memang yang baru saja diketik, bukan isi database.
     * Bentuk barisnya disamakan dengan yang disusun data_cetak_export(), dan
     * Extended Line Total-nya qty x unit cost baris itu sendiri: baris yang
     * baru diketik belum punya kaitan ke baris SJ mana pun.
     *
     * @return array summary + ada_set + subtotalnya
     */
    function summary_dari_layar($baris)
    {
        $out = array();
        $sub_qty = 0;
        $sub_total = 0;
        $ada_set = FALSE;

        foreach ((array) $baris as $r) {
            if (!is_array($r)) { continue; }
            $isi = $this->_rapikan_summary($r);
            $qty = (float) $isi['qty_invoiced'];
            $ext = $qty * (float) $isi['unit_cost_cm'];

            // Aturan satuannya sama persis dengan data_cetak_export(): Total
            // Pieces cuma dicetak untuk baris SET.
            $satuan = isset($isi['total_pieces_unit'])
                ? strtoupper(trim((string) $isi['total_pieces_unit'])) : '';
            if ($satuan === '') {
                $satuan = ((float) $isi['total_pieces'] > 0
                    && abs((float) $isi['total_pieces'] - $qty) > 0.0001) ? 'SET' : 'PCS';
            }
            if ($satuan === 'SET') { $ada_set = TRUE; }

            $sub_qty += $qty;
            $sub_total += $ext;
            $out[] = array(
                'color_code'   => (string) $isi['color_code'],
                'color_name'   => (string) $isi['color_name'],
                'satuan'       => $satuan,
                'total_pieces' => $satuan === 'SET' ? (float) $isi['total_pieces'] : null,
                'qty'          => $qty,
                'unit_cost'    => (float) $isi['unit_cost_cm'],
                'extended'     => $ext,
            );
        }

        return array(
            'summary'   => $out,
            'ada_set'   => $ada_set,
            'sub_qty'   => $sub_qty,
            'sub_total' => $sub_total,
        );
    }

    /**
     * Daftar brand milik satu customer - isian pilihan Brand.
     *
     * Sama dengan yang dipakai menu Invoice EXIM: brand tersimpan per kontrak
     * di act_costing, dan yang ditawarkan hanya milik customer booking ini
     * supaya brand customer lain tidak mungkin terpilih.
     */
    function brand_customer($id_customer)
    {
        $id = trim((string) $id_customer);
        if ($id === '') {
            return array();
        }

        try {
            $db_nag = $this->load->database('db_nag', TRUE);
            if (!in_array('brand', $db_nag->list_fields('act_costing'), TRUE)) {
                return array();
            }
            $out = array();
            foreach ($db_nag->query("
                SELECT DISTINCT TRIM(brand) AS brand
                  FROM act_costing
                 WHERE id_buyer = ? AND TRIM(IFNULL(brand, '')) <> ''
                 ORDER BY brand
            ", array($id))->result_array() as $r) {
                $out[] = (string) $r['brand'];
            }
            return $out;
        } catch (Exception $e) {
            log_message('error', 'Daftar brand gagal untuk ' . $id . ' - ' . $e->getMessage());
            return array();
        }
    }

}

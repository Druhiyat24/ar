<?php

class Model_report extends CI_Model
{

    //Sales Report
    function sales_report($periode_dari, $periode_sampai, $id_customer, $shipp, $type, $curr, $type_so)
    {

        if($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All' ){
            $str = " AND b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice ";
            $str2 = " WHERE b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv ";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND d.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND d.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND d.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND d.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND d.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND d.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND d.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND d.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND d.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND d.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND d.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND d.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND d.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr != 'All' and $type_so != 'All'){
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND d.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }else{
            $str = " AND  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_invoice";
            $str2 = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.customer = '$id_customer' AND a.shipp = '$shipp' AND d.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') GROUP BY a.id, a.no_inv";
        }


        $hasil = $this->db->query("SELECT a.*, IFNULL(rate,1) rate, (total_bill * IFNULL(rate,1)) total_bill_idr, (other_bill * IFNULL(rate,1)) other_bill_idr, (diskon_bill * IFNULL(rate,1)) diskon_bill_idr, (dp_bill * IFNULL(rate,1)) dp_bill_idr, (dp_cbd_bill * IFNULL(rate,1)) dp_cbd_bill_idr, (twot_bill * IFNULL(rate,1)) twot_bill_idr, (vat_bill * IFNULL(rate,1)) vat_bill_idr, (grand_total_bill * IFNULL(rate,1)) grand_total_bill_idr, (total_ship * IFNULL(rate,1)) total_ship_idr, (other_ship * IFNULL(rate,1)) other_ship_idr, (diskon_ship * IFNULL(rate,1)) diskon_ship_idr, (dp_ship * IFNULL(rate,1)) dp_ship_idr, (dp_cbd_ship * IFNULL(rate,1)) dp_cbd_ship_idr, (twot_ship * IFNULL(rate,1)) twot_ship_idr, (vat_ship * IFNULL(rate,1)) vat_ship_idr, (grand_total_ship * IFNULL(rate,1)) grand_total_ship_idr, (twot_bill * IFNULL(rate,1)) net_sales, (vat_bill * IFNULL(rate,1)) vat_sales, (grand_total_bill * IFNULL(rate,1)) grand_total_sales
         from ((SELECT c.Supplier AS customer, a.no_invoice, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, UPPER(COALESCE(NULLIF(TRIM(coa.relasi), ''), rel.relasi)) relasi, UPPER(COALESCE(NULLIF(TRIM(coa.cus_ctg), ''), rel.cus_ctg)) cus_ctg, pc.nama_pc, f.top, a.type_so, a.shipp, d.type, if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, SUM(b.qty) qty_bill, e.total total_bill, 0 other_bill, e.discount diskon_bill, e.dp dp_bill, e.dp_cbd dp_cbd_bill, e.twot twot_bill, e.vat vat_bill, e.grand_total grand_total_bill, SUM(b.qty) qty_ship, e.total total_ship, 0 other_ship, e.discount diskon_ship, e.dp dp_ship, e.dp_cbd dp_cbd_ship, e.twot twot_ship, e.vat vat_ship, e.grand_total grand_total_ship
             FROM tbl_book_invoice AS a INNER JOIN 
             tbl_invoice_detail AS b ON a.id = b.id_book_invoice INNER JOIN      
             mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
             tbl_type AS d ON a.id_type = d.id_type INNER JOIN 
             tbl_invoice_pot AS e ON a.id = e.id_book_invoice INNER JOIN 
             tbl_master_top AS f ON a.id_top = f.id LEFT JOIN
             mastercoa_v2 coa on coa.no_coa = a.no_coa
             -- Group & Relationship sebenarnya milik CUSTOMER, bukan invoice.
             -- Kalau no_coa invoicenya belum terisi - banyak yang begitu -
             -- kategorinya diambil dari tbl_ctg_supplier, persis aturan yang
             -- dipakai jurnal invoice: yang tidak terdaftar dianggap 'Third'.
             -- Istilahnya tetap dibaca dari mastercoa_v2 supaya tulisannya
             -- sama dengan baris yang COA-nya memang terisi.
             LEFT JOIN
             (SELECT id_supplier, supplier_ctg FROM tbl_ctg_supplier WHERE status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer LEFT JOIN
             (SELECT cus_ctg, relasi FROM mastercoa_v2 WHERE inv_type LIKE '%INV_debit%' AND IFNULL(relasi,'') <> '' GROUP BY cus_ctg, relasi) rel on rel.cus_ctg LIKE CONCAT('%', IFNULL(sc.supplier_ctg, 'Third'), '%') LEFT JOIN
             master_pc pc on pc.kode_pc = a.profit_center
             WHERE a.profit_center = 'NAG' $str)       
         UNION
         (SELECT c.Supplier AS customer, a.no_invoice, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, UPPER(COALESCE(NULLIF(TRIM(coa.relasi), ''), rel.relasi)) relasi, UPPER(COALESCE(NULLIF(TRIM(coa.cus_ctg), ''), rel.cus_ctg)) cus_ctg, pc.nama_pc, f.top, a.type_so, a.shipp, d.type, if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, SUM(b.qty) qty_bill, g.total total_bill, g.total_other other_bill, g.discount diskon_bill, g.dp dp_bill, g.dp_cbd dp_cbd_bill, (g.twot + g.total_other) twot_bill, g.vat vat_bill, g.grand_total grand_total_bill, SUM(b.qty_ship) qty_ship, e.total total_ship, 0 other_ship, e.discount diskon_ship, e.dp dp_ship, e.dp_cbd dp_cbd_ship, e.twot twot_ship, e.vat vat_ship, e.grand_total grand_total_ship
             FROM tbl_book_invoice AS a INNER JOIN 
             tbl_invoice_detail_knitting AS b ON a.id = b.id_book_invoice INNER JOIN      
             mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
             tbl_type AS d ON a.id_type = d.id_type INNER JOIN 
             tbl_invoice_pot AS e ON a.id = e.id_book_invoice INNER JOIN 
             tbl_master_top AS f ON a.id_top = f.id INNER JOIN
             tbl_invoice_pot_knitting AS g ON a.id = g.id_book_invoice LEFT JOIN
             mastercoa_v2 coa on coa.no_coa = a.no_coa
             -- Group & Relationship sebenarnya milik CUSTOMER, bukan invoice.
             -- Kalau no_coa invoicenya belum terisi - banyak yang begitu -
             -- kategorinya diambil dari tbl_ctg_supplier, persis aturan yang
             -- dipakai jurnal invoice: yang tidak terdaftar dianggap 'Third'.
             -- Istilahnya tetap dibaca dari mastercoa_v2 supaya tulisannya
             -- sama dengan baris yang COA-nya memang terisi.
             LEFT JOIN
             (SELECT id_supplier, supplier_ctg FROM tbl_ctg_supplier WHERE status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.id_customer LEFT JOIN
             (SELECT cus_ctg, relasi FROM mastercoa_v2 WHERE inv_type LIKE '%INV_debit%' AND IFNULL(relasi,'') <> '' GROUP BY cus_ctg, relasi) rel on rel.cus_ctg LIKE CONCAT('%', IFNULL(sc.supplier_ctg, 'Third'), '%') LEFT JOIN
             master_pc pc on pc.kode_pc = a.profit_center
             WHERE a.profit_center = 'NAK' $str)
         UNION
         (SELECT c.Supplier AS customer, a.no_inv, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, UPPER(COALESCE(NULLIF(TRIM(coa.relasi), ''), rel.relasi)) relasi, UPPER(COALESCE(NULLIF(TRIM(coa.cus_ctg), ''), rel.cus_ctg)) cus_ctg, 'NIRWANA ALABARE GARMENT' nama_pc, a.top, a.type_so, a.shipp, a.type, if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, SUM(b.qty) qty_bill, e.total total_bill, 0 other_bill, e.diskon diskon_bill, e.dp dp_bill, 0 dp_cbd_bill, e.twot twot_bill, e.vat vat_bill, e.grand_total grand_total_bill, SUM(b.qty) qty_ship, e.total total_ship, 0 other_ship, e.diskon diskon_ship, e.dp dp_ship, 0 dp_cbd_ship, e.twot twot_ship, e.vat vat_ship, e.grand_total grand_total_ship
             FROM tbl_invoice_nb AS a INNER JOIN 
             tbl_invoice_nb_detail AS b ON a.no_inv = b.no_inv INNER JOIN      
             mastersupplier AS c ON a.customer = c.Id_Supplier INNER JOIN 
             tbl_invoice_nb_pot AS e ON a.no_inv = e.no_inv INNER JOIN
             tbl_type as d on d.type = a.type LEFT JOIN
             mastercoa_v2 coa on coa.no_coa = a.no_coa
             -- Group & Relationship sebenarnya milik CUSTOMER, bukan invoice.
             -- Kalau no_coa invoicenya belum terisi - banyak yang begitu -
             -- kategorinya diambil dari tbl_ctg_supplier, persis aturan yang
             -- dipakai jurnal invoice: yang tidak terdaftar dianggap 'Third'.
             -- Istilahnya tetap dibaca dari mastercoa_v2 supaya tulisannya
             -- sama dengan baris yang COA-nya memang terisi.
             LEFT JOIN
             (SELECT id_supplier, supplier_ctg FROM tbl_ctg_supplier WHERE status = 'Y' GROUP BY id_supplier) sc on sc.id_supplier = a.customer LEFT JOIN
             (SELECT cus_ctg, relasi FROM mastercoa_v2 WHERE inv_type LIKE '%INV_debit%' AND IFNULL(relasi,'') <> '' GROUP BY cus_ctg, relasi) rel on rel.cus_ctg LIKE CONCAT('%', IFNULL(sc.supplier_ctg, 'Third'), '%') $str2)) a left join (select tanggal, curr, rate FROM masterrate where v_codecurr = 'Pajak' GROUP BY tanggal, curr) b on b.curr= a.curr AND b.tanggal = a.tgl_inv");
return $hasil->result_array();
}

function tot_unit($periode_dari, $periode_sampai, $id_customer, $shipp, $type, $curr, $type_so)
{

    if($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All' ){
        $str = " WHERE b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND (a.status = 'POST' OR a.status like '%APPROVED%')  ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.type_so = '$type_so' AND a.id_type = '$type' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type != 'All' and $curr != 'All' and $type_so == 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND b.curr = '$curr' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type != 'All' and $curr == 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp != 'All' and $type == 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer != 'All' and $shipp == 'All' and $type != 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }elseif($id_customer == 'All' and $shipp != 'All' and $type != 'All' and $curr != 'All' and $type_so != 'All'){
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.shipp = '$shipp' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }else{
        $str = " WHERE  b.sj_date BETWEEN '$periode_dari' AND '$periode_sampai' AND a.id_customer = '$id_customer' AND a.shipp = '$shipp' AND a.id_type = '$type' AND b.curr = '$curr' AND a.type_so = '$type_so' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
    }
    $hasil = $this->db->query("SELECT FORMAT(SUM(b.qty), 2) AS qty
      FROM tbl_book_invoice AS a INNER JOIN 
      tbl_invoice_detail AS b ON a.id = b.id_book_invoice 
      $str ");
    return $hasil->row_array();
}

    //Sales Report / Material
function sales_report_material($periode_dari_mt, $periode_sampai_mt, $id_customer_mt, $shipp_mt, $type_mt, $curr_mt, $type_so_mt)
{

    if($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All' ){
        $str = " AND b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%')  ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.type_so = '$type_so_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }else{
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }

    $hasil = $this->db->query("SELECT a.*, IFNULL(rate,1) rate, (total_bill * IFNULL(rate,1)) total_bill_idr, (total_ship * IFNULL(rate,1)) total_ship_idr, (dp_bill * IFNULL(rate,1)) dp_bill_idr, (dp_cbd_bill * IFNULL(rate,1)) dp_cbd_bill_idr, (dp_ship * IFNULL(rate,1)) dp_ship_idr, (dp_cbd_ship * IFNULL(rate,1)) dp_cbd_ship_idr FROM ((SELECT b.id,c.Supplier AS customer, a.no_invoice, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, 
      b.shipp_number as bppb_number, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS sj_date, '' AS grp, b.ws ,b.styleno, concat(b.product_item, ' ', '(',b.size,')') as produk, a.type_so, a.shipp ,  d.type AS inv_type,if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, b.qty qty_bill, b.uom uom_bill, b.unit_price price_bill, b.total_price total_bill, b.qty qty_ship, b.uom uom_ship, b.unit_price price_ship, b.total_price total_ship, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price,4) dp_bill, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price,4) dp_cbd_bill, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price,4) dp_ship, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price,4) dp_cbd_ship
      FROM tbl_book_invoice AS a INNER JOIN 
      tbl_invoice_detail AS b ON a.id = b.id_book_invoice INNER JOIN      
      mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
      tbl_type AS d ON a.id_type = d.id_type INNER JOIN 
      tbl_invoice_pot AS e ON a.id = e.id_book_invoice INNER JOIN 
      tbl_master_top AS f ON a.id_top = f.id 
      WHERE a.profit_center = 'NAG' $str GROUP BY b.id ORDER BY a.no_invoice asc)
    UNION
    (SELECT b.id,c.Supplier AS customer, a.no_invoice, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, 
      b.shipp_number as bppb_number, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS sj_date, '' AS grp, b.ws ,b.styleno, concat(b.product_item, ' ', '(',b.size,')') as produk, a.type_so, a.shipp ,  d.type AS inv_type,if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, b.qty qty_bill, b.uom uom_bill, b.unit_price price_bill, b.total_price total_bill, b.qty_ship qty_ship, b.uom_ship uom_ship, b.unit_price_ship price_ship, b.total_price_ship total_ship, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price,4) dp_bill, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price,4) dp_cbd_bill, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price_ship,4) dp_ship, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price_ship,4) dp_cbd_ship
      FROM tbl_book_invoice AS a INNER JOIN 
      tbl_invoice_detail_knitting AS b ON a.id = b.id_book_invoice INNER JOIN      
      mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
      tbl_type AS d ON a.id_type = d.id_type INNER JOIN 
      tbl_invoice_pot AS e ON a.id = e.id_book_invoice INNER JOIN 
      tbl_master_top AS f ON a.id_top = f.id 
      WHERE a.profit_center = 'NAK' $str GROUP BY b.id ORDER BY a.no_invoice asc)   
    UNION
    (SELECT b.id,c.Supplier AS customer, a.no_inv, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, 
      b.no_shipp as bppb_number, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS sj_date, '' AS grp, b.no_ws ,b.no_style, concat(b.prod_item, ' ', '(',b.size,')') as produk, a.type_so, a.shipp, d.type AS inv_type,if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, b.qty qty_bill, b.uom uom_bill, b.unit_price price_bill, b.total total_bill, b.qty qty_ship, b.uom uom_ship, b.unit_price price_ship, b.total total_ship, ROUND(e.dp / NULLIF(e.total, 0) * b.total,4) dp_bill, 0 dp_cbd_bill, ROUND(e.dp / NULLIF(e.total, 0) * b.total,4) dp_ship, 0 dp_cbd_ship
      FROM tbl_invoice_nb AS a INNER JOIN 
      tbl_invoice_nb_detail AS b ON a.no_inv = b.no_inv INNER JOIN      
      mastersupplier AS c ON a.customer = c.Id_Supplier INNER JOIN 
      tbl_invoice_nb_pot AS e ON a.no_inv = e.no_inv INNER JOIN
      tbl_type as d on d.type = a.type $str2)) a left join (select tanggal, curr, rate FROM masterrate where v_codecurr = 'Pajak' GROUP BY tanggal, curr) b on b.curr= a.curr AND b.tanggal = a.tgl_inv ");
    return $hasil->result_array();
}

function tot_unit_material()
{
    $hasil = $this->db->query("SELECT FORMAT(SUM(b.qty), 2) AS qty
       FROM tbl_book_invoice AS a INNER JOIN 
       tbl_invoice_detail AS b ON a.id = b.id_book_invoice 
       WHERE a.status = 'POST' ");
    return $hasil->row_array();
}

    //Report Outstanding PI
function report_outstanding_pi($periode_dari_pi, $periode_sampai_pi)
{
    $hasil = $this->db->query("SELECT c.Supplier AS customer, a.no_proforma_invoice, DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d') AS tgl_proforma_inv, 
      a.shipp, a.type_barang, e.top, CASE WHEN a.status = 'POST' THEN DATE_ADD(DATE_FORMAT(a.tgl_proforma_inv, '%Y-%m-%d'), INTERVAL e.top DAY) 
      END AS duedate, b.curr, FORMAT(SUM(b.total_price), 2) AS total_price    
      FROM tbl_invoice_proforma AS a INNER JOIN 
      tbl_invoice_proforma_detail AS b ON a.no_proforma_invoice = b.no_invoice_proforma INNER JOIN      
      mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
      tbl_type AS d ON a.id_type = d.id_type INNER JOIN       
      tbl_master_top AS e ON a.id_top = e.id 
      WHERE a.status = 'POST' AND a.tgl_proforma_inv BETWEEN '$periode_dari_pi' AND '$periode_sampai_pi' 
      GROUP BY a.no_proforma_invoice");
    return $hasil->result_array();
}


function cari_aging_jatem($id_customer, $start_date, $end_date)
{

    if($id_customer == 'All' ){
        $where = "";
    }else{
        $where = " AND id_customer = '$id_customer' ";
    }

    $hasil = $this->db->query("select kode_customer, '-' id_customer_show, id_customer, customer, top, sum(eqv_idr) total, sum(if(ym_inv_date <= ym_filter6, eqv_idr, 0)) hasil_bln6, sum(if(ym_inv_date = ym_filter5, eqv_idr, 0)) hasil_bln5, sum(if(ym_inv_date = ym_filter4, eqv_idr, 0)) hasil_bln4, sum(if(ym_inv_date = ym_filter3, eqv_idr, 0)) hasil_bln3, sum(if(ym_inv_date = ym_filter2, eqv_idr, 0)) hasil_bln2, sum(if(ym_inv_date = ym_filter1, eqv_idr, 0)) hasil_bln1, sum(if(ym_inv_date = ym_filter0, eqv_idr, 0)) readydue, IF(sum(if(curr != 'IDR',tambah * rate,tambah)) = 0,'No Sales',round(IF(sal_awl = 0 and eqv_idr = 0,'0',(365 / ((sum(if(curr != 'IDR',tambah * rate,tambah)) * 12) / ((sum(if(curr != 'IDR', sal_awl * rate, sal_awl)) + sum(eqv_idr)) / 2)))),2)) ar_day, sum(jatuh_tempo_1) jatem1, sum(jatuh_tempo_2) jatem31, sum(jatuh_tempo_3) jatem61, sum(jatuh_tempo_4) jatem91 from (select DATE_FORMAT(inv_date,'%y%m') ym_inv_date,DATE_FORMAT(duedate,'%y%m') ym_duedate, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 0 MONTH), '%y%m') AS ym_filter0, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 1 MONTH), '%y%m') ym_filter1, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 2 MONTH), '%y%m') ym_filter2, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 3 MONTH), '%y%m') ym_filter3, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 4 MONTH), '%y%m') ym_filter4, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 5 MONTH), '%y%m') ym_filter5, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 6 MONTH), '%y%m') ym_filter6, id_customer, kode_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem, jatuh_tempo_1, jatuh_tempo_2, jatuh_tempo_3, jatuh_tempo_4 from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) > '$end_date' THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) <= '$end_date' THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int <= 30 THEN eqv_idr ELSE 0 END AS jatuh_tempo_1,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int > 30 AND duedate_int <= 60 THEN eqv_idr ELSE 0 END AS jatuh_tempo_2,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int > 60 AND duedate_int <= 90 THEN eqv_idr ELSE 0 END AS jatuh_tempo_3,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int > 90 THEN eqv_idr ELSE 0 END AS jatuh_tempo_4
        from (select a.*, ((sal_awl + tambah) - bayar) total, IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, duedate_int, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= '$start_date',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$start_date',COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top, duedate_int, ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, duedate_int, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF('$end_date',duedate) diff_top,DATEDIFF(duedate,'$end_date') duedate_int, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$end_date','%m') fil_bln1,LPAD(DATE_FORMAT('$end_date','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$end_date','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$end_date','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$end_date','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$end_date','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$end_date','%Y') fil_thn, IF(duedate <= '$end_date',amount1,0) ready_due from 
        (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$end_date' and a.profit_center = 'NAG'
        UNION
        SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$end_date' and a.profit_center = 'NAK'
        UNION
        SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
        FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
        FROM  tbl_invoice_nb AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
        tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
        tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
        tbl_duedate AS h ON a.id = h.id_invoice left join
        saldoawal_ar as g on g.no_invoice = a.no_inv
        where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$end_date'
        union                                                                     
        select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$start_date' and '$end_date' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$start_date' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$end_date') != '',(SELECT rate FROM masterrate WHERE v_codecurr = (SELECT IF((SELECT tanggal FROM masterrate WHERE tanggal = '$end_date' AND v_codecurr = 'HARIAN' AND curr = 'USD') is null,'PAJAK','HARIAN')) AND tanggal = (SELECT IFNULL((SELECT tanggal FROM masterrate WHERE tanggal = '$end_date' AND v_codecurr = 'HARIAN' AND curr = 'USD'),(SELECT MAX(tanggal) FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD')))),(SELECT rate FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD' AND tanggal = (SELECT IFNULL((SELECT tanggal FROM masterrate WHERE tanggal = '$end_date' AND v_codecurr = 'PAJAK' AND curr = 'USD'),(SELECT MAX(tanggal) FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD'))))) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a WHERE total > 0 $where GROUP BY customer, top order by customer asc");
return $hasil->result_array();
}


function cari_mut_ar($id_customer, $start_date, $end_date)
{

    if($id_customer == 'All' ){
        $where = "";
    }else{
        $where = " WHERE a.id_customer = '$id_customer' ";
    }

    $hasil = $this->db->query("select a.kode_customer, a.id_customer_show, a.id_customer, a.customer, a.top, round(a.sal_awl,2) sal_awl, a.tambah, a.tambah_ll, COALESCE(d.pelunasan,0) pelunasan, a.retur, COALESCE(c.pph_23,0) pph_23, - (b.total - (round(a.sal_awl,2) + a.tambah + a.tambah_ll) + (COALESCE(d.pelunasan,0) + a.retur + COALESCE(c.pph_23,0))) other, b.total sal_akhir, b.ar_day from (select kode_customer, id_customer_show, id_customer, customer, top, sum(sal_awl) sal_awl, sum(tambah) tambah, sum(tambah_ll) tambah_ll, sum(pelunasan) pelunasan, sum(retur) retur, sum(pph_23) pph_23, sum(other) other, sum(sal_akhir) sal_akhir, IF(sum(tambah) = 0,'No Sales',round(IF(sal_awl = 0 and sal_akhir = 0,'0',(365 / ((sum(tambah) * 12) / ((sum(sal_awl) + sum(sal_akhir)) / 2)))),4)) ar_day from (select kode_customer, id_customer_show, id_customer, customer, top, sal_awl, tambah, tambah_ll, pelunasan, retur, pph_23, round(others,4) other, round(sal_awl + (tambah + tambah_ll) - (pelunasan + retur + pph_23 + others),4) sal_akhir from (select kode_customer, '-' id_customer_show, id_customer, customer, top, eqv_idr, sal_awl, tambah, tambah_ll, pelunasan, retur,  - pph_23 pph_23, IF(pelunasan > 0,- ((eqv_idr) - (sal_awl + (tambah + tambah_ll) - (pelunasan + retur + (- pph_23)))),0) others from (select no_invoice, kode_customer, id_customer, customer, top,curr, if (curr = 'IDR', sal_awl, (sal_awl * rate)) sal_awl, if(curr = 'IDR', tambah, (tambah * rate_inv)) tambah, if(curr = 'IDR', tambah_ll, (tambah_ll * rate_inv)) tambah_ll, IF(bayar > 0,if (curr = 'IDR', (total + others), ((total + others) * rate_alk)),0) pelunasan, 0 retur, IF(bayar > 0,if(curr = 'IDR', pph, (pph * rate_alk)),0) pph_23 , eqv_idr from (select a.*, ((sal_awl + tambah) - bayar) total_ending, IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate_alk,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, IF(inv_date >= '$start_date',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$start_date',COALESCE(total_netsales,0) - COALESCE(bayar2,0),0) tambah, grand_total, dpp, ppn, pph, total, others, COALESCE(rate_alk,0) rate_alk, IF(curr = 'IDR',1,rate_inv) rate_inv, IF(inv_date >= '$start_date',COALESCE(tambah_ll,0),0) tambah_ll from (SELECT no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top, grand_total, dpp, ppn, pph, total, others, rate_alk, rate_inv, total_netsales, tambah_ll from (SELECT no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, grand_total, dpp, ppn, pph, total, others, rate_alk, rate_inv, total_netsales, tambah_ll from (SELECT no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp,DATEDIFF('$end_date',duedate) diff_top, grand_total, dpp, ppn, pph, total, others, rate_alk, rate_inv, total_netsales, tambah_ll from 
        (select a.*, round(dpp + ppn_dpp + pph,4) total, round(dpp + ppn_dpp - (discount + ppn_discount),4) total_netsales, round(grand_total - round(dpp + ppn_dpp + pph,4) + pph,4) others from (SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top, FORMAT((d.grand_total),4) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp, d.grand_total, d.total AS dpp, d.vat AS ppn, ROUND((d.vat/d.twot) * 100,0) ppn_int, CASE WHEN a.pph = 'PPh 23' THEN - round(d.total * 0.02,4) ELSE 0 END AS pph, d.dp, d.discount, ROUND(IF(d.vat != 0,(d.total * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_dpp, ROUND(IF(d.vat != 0,(d.dp * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_dp, ROUND(IF(d.vat != 0,(d.discount * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_discount, 0 tambah_ll
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$end_date' and a.profit_center = 'NAG'
        UNION
        SELECT distinct a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top, FORMAT((d.grand_total),4) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp, d.grand_total, d.total AS dpp, d.vat AS ppn, ROUND((d.vat/d.twot) * 100,0) ppn_int, CASE WHEN a.pph = 'PPh 23' THEN - round(d.total * 0.02,4) ELSE 0 END AS pph, d.dp, d.discount, ROUND(IF(d.vat != 0,(d.total * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_dpp, ROUND(IF(d.vat != 0,(d.dp * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_dp, ROUND(IF(d.vat != 0,(d.discount * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_discount, d.total_other tambah_ll
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$end_date' and a.profit_center = 'NAK'
        
        ) a
        union
        select a.*, round(dpp + ppn_dpp + pph,4) total, round(dpp + ppn_dpp - (discount + ppn_discount),4) total_netsales, round(grand_total - round(dpp + ppn_dpp + pph,4) + pph,4) others from (SELECT distinct a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
        FORMAT((d.grand_total),4) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp, d.grand_total, d.total AS dpp, d.vat AS ppn, ROUND((d.vat/d.twot) * 100,0) ppn_int, CASE WHEN a.pph = 'PPh 23' THEN - round(d.total * 0.02,4) ELSE 0 END AS pph, d.dp, d.diskon discount, ROUND(IF(d.vat != 0,(d.total * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_dpp, ROUND(IF(d.vat != 0,(d.dp * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_dp, ROUND(IF(d.vat != 0,(d.diskon * (ROUND((d.vat / d.twot) * 100, 0) / 100)),0),4) AS ppn_discount, 0 tambah_ll
        FROM  tbl_invoice_nb AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
        tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
        tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
        tbl_duedate AS h ON a.id = h.id_invoice left join
        saldoawal_ar as g on g.no_invoice = a.no_inv
        where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$end_date') a
        union                                                                     
        select a.*, round(dpp + ppn + pph,4) total, round(dpp + ppn,4) total_netsales, round(grand_total - round(dpp + ppn + pph,4) + pph,4) others from (select no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total),4) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp, a.grand_total, a.grand_total AS dpp, 0 ppn, 0 ppn_int, 0 pph, 0 dp, 0 discount, 0 ppn_dpp, 0 ppn_dp, 0 ppn_discount, 0 tambah_ll from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') a) inv LEFT JOIN
        (select b.rate rate_alk, a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$start_date' and '$end_date' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$start_date' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN
        (select tanggal, rate rate_inv from masterrate where v_codecurr = 'PAJAK' AND curr = 'USD' GROUP BY tanggal) rt_inv on rt_inv.tanggal = inv.inv_date
        JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = DATE_SUB('$start_date', INTERVAL 1 DAY)) != '',(SELECT rate FROM masterrate WHERE v_codecurr = (SELECT IF((SELECT tanggal FROM masterrate WHERE tanggal = DATE_SUB('$start_date', INTERVAL 1 DAY) AND v_codecurr = 'HARIAN' AND curr = 'USD') is null,'PAJAK','HARIAN')) AND tanggal = (SELECT IFNULL((SELECT tanggal FROM masterrate WHERE tanggal = DATE_SUB('$start_date', INTERVAL 1 DAY) AND v_codecurr = 'HARIAN' AND curr = 'USD'),(SELECT MAX(tanggal) FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD')))),(SELECT rate FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD' AND tanggal = (SELECT IFNULL((SELECT tanggal FROM masterrate WHERE tanggal = DATE_SUB('$start_date', INTERVAL 1 DAY) AND v_codecurr = 'PAJAK' AND curr = 'USD'),(SELECT MAX(tanggal) FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD'))))) rate) rt) a) a) a) a) a) a where round(sal_awl,0) > 0 OR tambah > 0 OR pelunasan > 0) a) a GROUP BY customer, top) a INNER JOIN
        (select kode_customer, '-' id_customer_show, id_customer, customer, top, sum(eqv_idr) total, sum(if(ym_inv_date <= ym_filter6, eqv_idr, 0)) hasil_bln6, sum(if(ym_inv_date = ym_filter5, eqv_idr, 0)) hasil_bln5, sum(if(ym_inv_date = ym_filter4, eqv_idr, 0)) hasil_bln4, sum(if(ym_inv_date = ym_filter3, eqv_idr, 0)) hasil_bln3, sum(if(ym_inv_date = ym_filter2, eqv_idr, 0)) hasil_bln2, sum(if(ym_inv_date = ym_filter1, eqv_idr, 0)) hasil_bln1, sum(if(ym_inv_date = ym_filter0, eqv_idr, 0)) readydue, IF(sum(if(curr != 'IDR',tambah * rate,tambah)) = 0,'No Sales',round(IF(sal_awl = 0 and eqv_idr = 0,'0',(365 / ((sum(if(curr != 'IDR',tambah * rate,tambah)) * 12) / ((sum(if(curr != 'IDR', sal_awl * rate, sal_awl)) + sum(eqv_idr)) / 2)))),2)) ar_day, sum(jatuh_tempo_1) jatem1, sum(jatuh_tempo_2) jatem31, sum(jatuh_tempo_3) jatem61, sum(jatuh_tempo_4) jatem91 from (select DATE_FORMAT(inv_date,'%y%m') ym_inv_date,DATE_FORMAT(duedate,'%y%m') ym_duedate, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 0 MONTH), '%y%m') AS ym_filter0, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 1 MONTH), '%y%m') ym_filter1, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 2 MONTH), '%y%m') ym_filter2, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 3 MONTH), '%y%m') ym_filter3, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 4 MONTH), '%y%m') ym_filter4, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 5 MONTH), '%y%m') ym_filter5, DATE_FORMAT(DATE_SUB('$end_date', INTERVAL 6 MONTH), '%y%m') ym_filter6, id_customer, kode_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, rate, sal_awl, tambah, bayar,  total, eqv_idr,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem, jatuh_tempo_1, jatuh_tempo_2, jatuh_tempo_3, jatuh_tempo_4 from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) > '$end_date' THEN eqv_idr ELSE 0 END AS hasil_bln1,
        CASE WHEN jml_bln2 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln2,
        CASE WHEN jml_bln3 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln3,
        CASE WHEN jml_bln4 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln4,
        CASE WHEN jml_bln5 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln5,
        CASE WHEN jml_bln6 > 0 THEN eqv_idr ELSE 0 END AS hasil_bln6,
        CASE WHEN total <= 0 THEN 0 WHEN Date(duedate) <= '$end_date' THEN eqv_idr ELSE 0 END AS readydue,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top <= 0 THEN eqv_idr ELSE 0 END AS amt_aging_0,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 0  AND diff_top <= 30  THEN eqv_idr ELSE 0 END AS amt_aging_1,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 30 AND diff_top <= 60  THEN eqv_idr ELSE 0 END AS amt_aging_2,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 60 AND diff_top <= 90  THEN eqv_idr ELSE 0 END AS amt_aging_3,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 90 AND diff_top <= 120 THEN eqv_idr ELSE 0 END AS amt_aging_4,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 120 AND diff_top <= 180 THEN eqv_idr ELSE 0 END AS amt_aging_5,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 180 AND diff_top <= 360 THEN eqv_idr ELSE 0 END AS amt_aging_6,
        CASE WHEN total <= 0 THEN 0 WHEN diff_top > 360 THEN eqv_idr ELSE 0 END AS amt_aging_7,
        CASE WHEN total <= 0 THEN 0 ELSE eqv_idr END AS tot_aging,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int <= 30 THEN eqv_idr ELSE 0 END AS jatuh_tempo_1,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int > 30 AND duedate_int <= 60 THEN eqv_idr ELSE 0 END AS jatuh_tempo_2,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int > 60 AND duedate_int <= 90 THEN eqv_idr ELSE 0 END AS jatuh_tempo_3,
        CASE WHEN total <= 0 THEN 0 WHEN duedate_int > 90 THEN eqv_idr ELSE 0 END AS jatuh_tempo_4
        from (select a.*, ((sal_awl + tambah) - bayar) total, IF(curr = 'USD',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, duedate_int, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= '$start_date',0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= '$start_date',COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top, duedate_int, ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,'0') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,'0') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,'0') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,'0') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,'0') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,'0') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, duedate_int, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = 'NAK' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF('$end_date',duedate) diff_top,DATEDIFF(duedate,'$end_date') duedate_int, DATE_FORMAT(duedate,'%m') bln_due, DATE_FORMAT(duedate,'%Y') thn_due,DATE_FORMAT('$end_date','%m') fil_bln1,LPAD(DATE_FORMAT('$end_date','%m') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT('$end_date','%m') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT('$end_date','%m') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT('$end_date','%m') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT('$end_date','%m') + 5,2,0) fil_bln6, DATE_FORMAT('$end_date','%Y') fil_thn, IF(duedate <= '$end_date',amount1,0) ready_due from 
        (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$end_date' and a.profit_center = 'NAG'
        UNION
        SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
        FORMAT((d.grand_total), 2) AS amount, if(a.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, '%Y-%m-%d'), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
        FROM  tbl_book_invoice AS a INNER JOIN 
        mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
        tbl_type AS c ON a.id_type = c.id_type INNER JOIN
        tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
        tbl_master_top AS f ON a.id_top = f.id left join 
        tbl_duedate AS h ON a.id = h.id_invoice
        where a.sj_date between '2022-05-01' and '$end_date' and a.profit_center = 'NAK'
        UNION
        SELECT distinct 'NAG' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS inv_date,DATE_FORMAT(e.sj_date, '%Y-%m-%d') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
        FORMAT((d.grand_total), 2) AS amount, if(e.curr = 'IDR',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, '%Y-%m-%d'), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, '%Y-%m-%d'), INTERVAL a.top DAY)) AS duedate,a.shipp
        FROM  tbl_invoice_nb AS a INNER JOIN 
        mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
        tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
        tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
        tbl_duedate AS h ON a.id = h.id_invoice left join
        saldoawal_ar as g on g.no_invoice = a.no_inv
        where g.no_invoice is null and a.status != 'CANCEL' and e.sj_date between '2022-05-01' and '$end_date'
        union                                                                     
        select 'NAG' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = 'IDR',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like '%DN/%') inv LEFT JOIN
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk between '$start_date' and '$end_date' and a.total != '0' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != 'CANCEL' and b.tgl_alk < '$start_date' and a.total != '0' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
        (select IF((select id from tbl_tgl_tb where tgl_akhir = '$end_date') != '',(SELECT rate FROM masterrate WHERE v_codecurr = (SELECT IF((SELECT tanggal FROM masterrate WHERE tanggal = '$end_date' AND v_codecurr = 'HARIAN' AND curr = 'USD') is null,'PAJAK','HARIAN')) AND tanggal = (SELECT IFNULL((SELECT tanggal FROM masterrate WHERE tanggal = '$end_date' AND v_codecurr = 'HARIAN' AND curr = 'USD'),(SELECT MAX(tanggal) FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD')))),(SELECT rate FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD' AND tanggal = (SELECT IFNULL((SELECT tanggal FROM masterrate WHERE tanggal = '$end_date' AND v_codecurr = 'PAJAK' AND curr = 'USD'),(SELECT MAX(tanggal) FROM masterrate WHERE v_codecurr = 'PAJAK' AND curr = 'USD'))))) rate) rt) a) a) a) a) a) a WHERE sal_awl > 0 OR tambah > 0 OR bayar > 0 OR total > 0) a  GROUP BY customer, top order by customer asc) b on b.id_customer = a.id_customer and b.top = a.top LEFT JOIN
        (select id_supplier, buyer, sum(debit_idr - credit_idr) pph_23 from tbl_list_journal a INNER JOIN (select * from mastersupplier where tipe_sup = 'C') b on b.supplier = a.buyer where tgl_journal BETWEEN '$start_date' and '$end_date' and type_journal = 'Alokasi' and no_coa = '1.52.02' GROUP BY buyer) c on c.id_supplier = a.id_customer LEFT JOIN
        (select id_supplier, supplier, SUM(amount_idr) pelunasan from (select d.id_supplier,d.supplier, c.no_coa, c.nama_coa, b.no_ref, a.curr, a.rate, b.amount, (b.amount * a.rate) amount_idr from tbl_alokasi a INNER JOIN tbl_alokasi_detail b on b.no_alk = a.no_alk INNER JOIN mastercoa_v2 c on c.no_coa  = b.coa INNER JOIN mastersupplier d on d.id_supplier = a.customer where a.tgl_alk BETWEEN '$start_date' and '$end_date' and (nama_coa like '%UTANG USAHA%' OR nama_coa like '%PPH PASAL 23%')
        UNION
        select d.id_supplier,d.supplier, c.no_coa, c.nama_coa, b.no_ref, a.curr, a.rate, b.amount, (b.amount * a.rate) amount_idr from tbl_alokasi a INNER JOIN tbl_alokasi_detail b on b.no_alk = a.no_alk INNER JOIN mastercoa_v2 c on c.no_coa  = b.coa INNER JOIN mastersupplier d on d.id_supplier = a.customer where a.tgl_alk BETWEEN '$start_date' and '$end_date' and no_ref like '%INM/%') a GROUP BY id_supplier ORDER BY supplier asc) d on d.id_supplier = a.id_customer $where
        ");

    // Pelunasan & PPh 23 datang dari jurnal alokasi yang tidak mengenal Top,
    // jadi customer yang punya dua Top menerima angka yang sama di kedua
    // barisnya dan kolomnya terhitung dobel di baris TOTAL.
    return $this->pilah_mut_ar_per_top($hasil->result_array(), $start_date, $end_date);
}

/**
 * Pelunasan & PPh 23 satu customer dibagi ke baris-baris Top-nya menurut
 * porsi pelunasan invoice di tiap Top. Baris alokasi tanpa nomor invoice
 * (baris PPh, misalnya) ikut porsi yang sama, dan sisa pembulatan ditaruh di
 * baris berporsi terbesar - jadi jumlah per customer tetap sama persis.
 * Customer dengan satu Top tidak tersentuh sama sekali.
 */
function pilah_mut_ar_per_top($baris, $start_date, $end_date)
{
    $per_customer = array();
    foreach ($baris as $i => $r) {
        $per_customer[$r['id_customer']][] = $i;
    }
    $jamak = array();
    foreach ($per_customer as $id => $idx) {
        if (count($idx) > 1) {
            $jamak[$id] = $idx;
        }
    }
    if (!$jamak) {
        return $baris;
    }

    $bobot = $this->bobot_pelunasan_top($start_date, $end_date);

    foreach ($jamak as $id => $idx) {
        $b = array();
        $jml_bobot = 0;
        foreach ($idx as $i) {
            $kunci = $id . '|' . $baris[$i]['top'];
            $b[$i] = isset($bobot[$kunci]) ? (float) $bobot[$kunci] : 0;
            $jml_bobot += $b[$i];
        }

        if ($jml_bobot <= 0) {
            // Tidak ada alokasi yang bisa dirujuk ke invoice: seluruhnya
            // ditaruh di baris bersaldo akhir terbesar supaya tidak hilang.
            $pilih = $idx[0];
            foreach ($idx as $i) {
                if (abs((float) $baris[$i]['sal_akhir']) > abs((float) $baris[$pilih]['sal_akhir'])) {
                    $pilih = $i;
                }
            }
            foreach ($idx as $i) {
                $b[$i] = ($i === $pilih) ? 1 : 0;
            }
            $jml_bobot = 1;
        }

        // Baris berporsi terbesar dikerjakan terakhir supaya menampung sisa.
        $urut = array();
        foreach ($idx as $i) {
            $urut[] = array($b[$i], $i);
        }
        sort($urut);
        foreach ($urut as $n => $t) {
            $urut[$n] = $t[1];
        }

        foreach (array('pelunasan', 'pph_23') as $kol) {
            $jml = (float) $baris[$idx[0]][$kol];   // nilainya sama di tiap baris
            $sisa = $jml;
            $akhir = count($urut) - 1;
            foreach ($urut as $n => $i) {
                $bagian = ($n === $akhir) ? $sisa : round($jml * $b[$i] / $jml_bobot, 2);
                $sisa = round($sisa - $bagian, 2);
                $baris[$i]['other'] = round((float) $baris[$i]['other'] + ($jml - $bagian), 4);
                $baris[$i][$kol] = $bagian;
            }
        }
    }

    return $baris;
}

/**
 * Porsi pelunasan per customer + Top: nilai alokasi yang nomor rujukannya
 * ketemu invoice, dikelompokkan menurut Top invoice itu. Daftar invoice-nya
 * memakai penyaring yang sama dengan laporan induknya supaya satu nomor
 * invoice hanya punya satu Top.
 */
function bobot_pelunasan_top($start_date, $end_date)
{
    $peta = "(select no_invoice, MIN(top) top from (
                select x.no_invoice no_invoice, f.top top from tbl_book_invoice x
                  inner join tbl_master_top f on f.id = x.id_top
                 where x.sj_date between '2022-05-01' and '{END}'
                union
                select x.no_invoice, x.top from saldoawal_ar x where x.no_invoice not like '{P}DN/{P}'
                union
                select x.no_inv, x.top from tbl_invoice_nb x where x.status != 'CANCEL'
             ) z group by no_invoice)";

    $per_baris = "select d.id_supplier, d.supplier, c.no_coa, c.nama_coa, b.no_ref, a.curr,
                     a.rate, b.amount, (b.amount * a.rate) amount_idr, t.top
                from tbl_alokasi a
               inner join tbl_alokasi_detail b on b.no_alk = a.no_alk
               inner join mastercoa_v2 c on c.no_coa = b.coa
               inner join mastersupplier d on d.id_supplier = a.customer
               inner join {PETA} t on t.no_invoice = b.no_ref
               where a.tgl_alk BETWEEN '{AWAL}' and '{END}' and ";

    $sql = "select id_supplier, top, SUM(amount_idr) bobot from (
                " . $per_baris . "(nama_coa like '{P}UTANG USAHA{P}' OR nama_coa like '{P}PPH PASAL 23{P}')
                UNION
                " . $per_baris . "no_ref like '{P}INM/{P}'
            ) a GROUP BY id_supplier, top";

    $sql = str_replace(array('{PETA}', '{AWAL}', '{END}', '{P}'),
                       array($peta, $start_date, $end_date, '%'), $sql);

    $keluar = array();
    foreach ($this->db->query($sql)->result_array() as $r) {
        $keluar[$r['id_supplier'] . '|' . $r['top']] = $r['bobot'];
    }
    return $keluar;
}


function sales_report_detail_material($periode_dari_mt, $periode_sampai_mt, $id_customer_mt, $shipp_mt, $type_mt, $curr_mt, $type_so_mt)
{

    if($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All' ){
        $str = " AND b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%')  ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.type_so = '$type_so_mt' AND a.id_type = '$type_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt == 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt == 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt != 'All' and $type_mt == 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt != 'All' and $shipp_mt == 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }elseif($id_customer_mt == 'All' and $shipp_mt != 'All' and $type_mt != 'All' and $curr_mt != 'All' and $type_so_mt != 'All'){
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }else{
        $str = " AND  b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' AND a.id_customer = '$id_customer_mt' AND a.shipp = '$shipp_mt' AND a.id_type = '$type_mt' AND b.curr = '$curr_mt' AND a.type_so = '$type_so_mt' AND (a.status = 'POST' OR a.status like '%APPROVED%') ";
        $str2 = " WHERE b.sj_date BETWEEN '$periode_dari_mt' AND '$periode_sampai_mt' and a.status != 'Cancel' ";
    }

    $hasil = $this->db->query("SELECT a.*, IFNULL(rate,1) rate, (price_bill * IFNULL(rate,1)) price_bill_idr, (gross_bill * IFNULL(rate,1)) gross_bill_idr, (other_bill * IFNULL(rate,1)) other_bill_idr, (diskon_bill * IFNULL(rate,1)) diskon_bill_idr, (net_bill * IFNULL(rate,1)) net_bill_idr, (dp_bill * IFNULL(rate,1)) dp_bill_idr, (dp_cbd_bill * IFNULL(rate,1)) dp_cbd_bill_idr, (vat_bill * IFNULL(rate,1)) vat_bill_idr, (total_bill * IFNULL(rate,1)) total_bill_idr, (price_ship * IFNULL(rate,1)) price_ship_idr, (gross_ship * IFNULL(rate,1)) gross_ship_idr, (other_ship * IFNULL(rate,1)) other_ship_idr, (diskon_ship * IFNULL(rate,1)) diskon_ship_idr, (net_ship * IFNULL(rate,1)) net_ship_idr, (dp_ship * IFNULL(rate,1)) dp_ship_idr, (dp_cbd_ship * IFNULL(rate,1)) dp_cbd_ship_idr, (vat_ship * IFNULL(rate,1)) vat_ship_idr, (total_ship * IFNULL(rate,1)) total_ship_idr FROM 
(
(select id, customer, no_invoice, tgl_inv, bppb_number, sj_date, grp, ws, styleno, produk, type_so, shipp, inv_type, no_faktur, tgl_faktur,curr, qty_bill, uom_bill, price_bill, total_bill gross_bill, other_bill, diskon_bill, (total_bill + other_bill - diskon_bill - dp_bill - dp_cbd_bill) net_bill, dp_bill, dp_cbd_bill, vat_bill, ((total_bill + other_bill - diskon_bill) - dp_bill - dp_cbd_bill + vat_bill) total_bill, qty_ship, uom_ship, price_ship, total_ship gross_ship, other_ship, diskon_ship, (total_ship + other_ship - diskon_ship - dp_ship - dp_cbd_ship) net_ship, dp_ship, dp_cbd_ship, vat_ship, ((total_ship + other_ship - diskon_ship) - dp_ship - dp_cbd_ship + vat_ship) total_ship from (SELECT b.id,c.Supplier AS customer, a.no_invoice, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, 
      b.shipp_number as bppb_number, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS sj_date, '' AS grp, b.ws ,b.styleno, concat(b.product_item, ' ', '(',b.size,')') as produk, a.type_so, a.shipp ,  d.type AS inv_type,if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, b.qty qty_bill, b.uom uom_bill, b.unit_price price_bill, b.total_price total_bill, 0 other_bill, ROUND((e.discount / qty_all) * b.qty,4) diskon_bill, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price,4) dp_bill, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price,4) dp_cbd_bill, ROUND((e.vat / qty_all) * b.qty,4) vat_bill, b.qty qty_ship, b.uom uom_ship, b.unit_price price_ship, b.total_price total_ship, 0 other_ship, ROUND((e.discount / qty_all) * b.qty,4) diskon_ship, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price,4) dp_ship, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price,4) dp_cbd_ship, ROUND((e.vat / qty_all) * b.qty,4) vat_ship
      FROM tbl_book_invoice AS a INNER JOIN 
      tbl_invoice_detail AS b ON a.id = b.id_book_invoice INNER JOIN      
      mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
      tbl_type AS d ON a.id_type = d.id_type INNER JOIN 
      tbl_invoice_pot AS e ON a.id = e.id_book_invoice INNER JOIN 
      tbl_master_top AS f ON a.id_top = f.id INNER JOIN
            (select id_book_invoice, sum(qty) qty_all from tbl_invoice_detail GROUP BY id_book_invoice) g on a.id = g.id_book_invoice
      WHERE a.profit_center = 'NAG' $str GROUP BY b.id ORDER BY a.no_invoice asc) a)
            
    UNION
        
    (select id, customer, no_invoice, tgl_inv, bppb_number, sj_date, grp, ws, styleno, produk, type_so, shipp, inv_type, no_faktur, tgl_faktur,curr, qty_bill, uom_bill, price_bill, total_bill gross_bill, other_bill, diskon_bill, (total_bill + other_bill - diskon_bill - dp_bill - dp_cbd_bill) net_bill, dp_bill, dp_cbd_bill, vat_bill, ((total_bill + other_bill - diskon_bill) - dp_bill - dp_cbd_bill + vat_bill) total_bill, qty_ship, uom_ship, price_ship, total_ship gross_ship, other_ship, diskon_ship, (total_ship + other_ship - diskon_ship - dp_ship - dp_cbd_ship) net_ship, dp_ship, dp_cbd_ship, vat_ship, ((total_ship + other_ship - diskon_ship) - dp_ship - dp_cbd_ship + vat_ship) total_ship from (SELECT b.id,c.Supplier AS customer, a.no_invoice, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, 
      b.shipp_number as bppb_number, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS sj_date, '' AS grp, b.ws ,b.styleno, concat(b.product_item, ' ', '(',b.size,')') as produk, a.type_so, a.shipp ,  d.type AS inv_type,if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, b.qty qty_bill, b.uom uom_bill, b.unit_price price_bill, b.total_price total_bill, ROUND((h.total_other / qty_all_bill) * b.qty,4) other_bill, ROUND((h.discount / qty_all_bill) * b.qty,4) diskon_bill, ROUND(h.dp / NULLIF(h.total, 0) * b.total_price,4) dp_bill, ROUND(h.dp_cbd / NULLIF(h.total, 0) * b.total_price,4) dp_cbd_bill, ROUND((h.vat / qty_all_bill) * b.qty,4) vat_bill, b.qty_ship, b.uom_ship, b.unit_price_ship price_ship, b.total_price_ship total_ship, 0 other_ship, ROUND((e.discount / qty_all_ship) * b.qty,4) diskon_ship, ROUND(e.dp / NULLIF(e.total, 0) * b.total_price_ship,4) dp_ship, ROUND(e.dp_cbd / NULLIF(e.total, 0) * b.total_price_ship,4) dp_cbd_ship, ROUND((e.vat / qty_all_ship) * b.qty,4) vat_ship
      FROM tbl_book_invoice AS a INNER JOIN 
      tbl_invoice_detail_knitting AS b ON a.id = b.id_book_invoice INNER JOIN      
      mastersupplier AS c ON a.id_customer = c.Id_Supplier INNER JOIN 
      tbl_type AS d ON a.id_type = d.id_type INNER JOIN 
      tbl_invoice_pot AS e ON a.id = e.id_book_invoice INNER JOIN 
      tbl_invoice_pot_knitting AS h ON a.id = h.id_book_invoice INNER JOIN 
      tbl_master_top AS f ON a.id_top = f.id INNER JOIN
            (select id_book_invoice, sum(qty) qty_all_bill, sum(qty_ship) qty_all_ship from tbl_invoice_detail_knitting GROUP BY id_book_invoice) g on a.id = g.id_book_invoice
      WHERE a.profit_center = 'NAK' $str GROUP BY b.id ORDER BY a.no_invoice asc) a)
                 
    UNION
        
    (select id, customer, no_inv, tgl_inv, bppb_number, sj_date, grp, no_ws, no_style, produk, type_so, shipp, inv_type, no_faktur, tgl_faktur,curr, qty_bill, uom_bill, price_bill, total_bill gross_bill, other_bill, diskon_bill, (total_bill + other_bill - diskon_bill - dp_bill - dp_cbd_bill) net_bill, dp_bill, dp_cbd_bill, vat_bill, ((total_bill + other_bill - diskon_bill) - dp_bill - dp_cbd_bill + vat_bill) total_bill, qty_ship, uom_ship, price_ship, total_ship gross_ship, other_ship, diskon_ship, (total_ship + other_ship - diskon_ship - dp_ship - dp_cbd_ship) net_ship, dp_ship, dp_cbd_ship, vat_ship, ((total_ship + other_ship - diskon_ship) - dp_ship - dp_cbd_ship + vat_ship) total_ship from (SELECT b.id,c.Supplier AS customer, a.no_inv, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS tgl_inv, 
      b.no_shipp as bppb_number, DATE_FORMAT(b.sj_date, '%Y-%m-%d') AS sj_date, '' AS grp, b.no_ws ,b.no_style, concat(b.prod_item, ' ', '(',b.size,')') as produk, a.type_so, a.shipp, d.type AS inv_type,if(a.no_faktur is null,'-',CONCAT(MID(a.no_faktur,1,3),'.',MID(a.no_faktur,4,3),'-',MID(a.no_faktur,7,2),'.',MID(a.no_faktur,9))) no_faktur,if(a.tgl_faktur is null, '-',a.tgl_faktur) tgl_faktur, b.curr, b.qty qty_bill, b.uom uom_bill, b.unit_price price_bill, b.total total_bill, 0 other_bill, ROUND((e.diskon / qty_all) * b.qty,4) diskon_bill, ROUND(e.dp / NULLIF(e.total, 0) * b.total,4) dp_bill, 0 dp_cbd_bill, ROUND((e.vat / qty_all) * b.qty,4) vat_bill, b.qty qty_ship, b.uom uom_ship, b.unit_price price_ship, b.total total_ship, 0 other_ship, ROUND((e.diskon / qty_all) * b.qty,4) diskon_ship, ROUND(e.dp / NULLIF(e.total, 0) * b.total,4) dp_ship, 0 dp_cbd_ship, ROUND((e.vat / qty_all) * b.qty,4) vat_ship
      FROM tbl_invoice_nb AS a INNER JOIN 
      tbl_invoice_nb_detail AS b ON a.no_inv = b.no_inv INNER JOIN      
      mastersupplier AS c ON a.customer = c.Id_Supplier INNER JOIN 
      tbl_invoice_nb_pot AS e ON a.no_inv = e.no_inv INNER JOIN
      tbl_type as d on d.type = a.type INNER JOIN
            (select no_inv, sum(qty) qty_all from tbl_invoice_nb_detail GROUP BY no_inv) g on a.no_inv = g.no_inv $str2) a
    )
            ) a left join (select tanggal, curr, rate FROM masterrate where v_codecurr = 'Pajak' GROUP BY tanggal, curr) b on b.curr= a.curr AND b.tanggal = a.tgl_inv ");
    return $hasil->result_array();
}


// ── Helper: tanggal acuan rate menurut type ──
// Daily   : hari ini
// Weekly  : hari Jumat periode itu (periode Minggu s/d Sabtu)
// Monthly : akhir bulan SEBELUM periode filter
//
// Akhir bulan sebelumnya TIDAK boleh dihitung dengan "-1 month": kalau
// $end_date tanggal 31 dan bulan sebelumnya cuma 30 hari, PHP melimpahkannya
// balik ke bulan yang sama (31 Okt -1 month = 1 Okt), jadi yang terbaca malah
// akhir bulan berjalan - tanggal yang ratenya belum ada, dan ratenya jatuh ke 1.
// Yang aman: mundur satu hari dari tanggal 1 bulan periode.
private function _tanggal_rate($type, $end_date = null)
{
    if ($type === 'daily') {
        return date('Y-m-d');
    }
    if ($type === 'monthly') {
        return date('Y-m-d', strtotime(date('Y-m-01', strtotime($end_date)) . ' -1 day'));
    }
    // weekly — periode Minggu s/d Sabtu, rate diambil dari Jumat
    return date('Y-m-d', strtotime($end_date . ' -8 day'));
}

// ── Helper: ambil rate HARIAN invoice dari masterrate berdasarkan type ──
// Fallback: rate HARIAN terdekat SEBELUM tanggal acuan kalau tanggal itu belum
// diinput (hari libur, atau tanggalnya belum lewat). Tanpa ini ratenya jatuh ke
// 1 dan seluruh baris USD terbaca seolah kursnya 1.
private function _rate_invoice($type, $end_date = null)
{
    $tgl = $this->db->escape_str($this->_tanggal_rate($type, $end_date));
    $r   = $this->db->query("SELECT rate FROM masterrate
                              WHERE v_codecurr = 'HARIAN' AND curr = 'USD'
                                AND tanggal <= '$tgl' AND rate > 0
                           ORDER BY tanggal DESC LIMIT 1")->row();
    return ($r && $r->rate) ? (float)$r->rate : 1;
}

// ── Helper: ganti acuan CURRENT_DATE() pada query invoice (sj_date/tgl_dn)
// dan alokasi/pembayaran (tgl_alk) supaya data yang ditarik mengikuti periode
// filter ($start/$end), bukan tanggal hari ini:
//   - sj_date / tgl_dn  → batas atas pakai $end
//   - tgl_alk           → pakai $start (tgl_alk < $start)
// Hanya berlaku untuk type weekly & monthly — daily tetap pakai CURRENT_DATE().
// Bagian rate, aging, readydue, dll TIDAK ikut diganti (tetap CURRENT_DATE()).
private function _apply_end_date_filter($sql, $start, $end, $type)
{
    if ($type === 'daily' || $type === 'weekly') {
        return $sql;
    }

    $start_lit = "''" . $this->db->escape_str($start) . "''";
    $end_lit   = "''" . $this->db->escape_str($end) . "''";

    $sql = str_replace(
        "sj_date between ''2022-05-01'' and CURRENT_DATE()",
        "sj_date between ''2022-05-01'' and " . $end_lit,
        $sql
    );
    $sql = str_replace(
        "tgl_dn between ''2022-05-01'' and CURRENT_DATE()",
        "tgl_dn between ''2022-05-01'' and " . $end_lit,
        $sql
    );
    $sql = str_replace(
        "tgl_alk between CURRENT_DATE() and CURRENT_DATE()",
        "tgl_alk < " . $start_lit,
        $sql
    );
    $sql = str_replace(
        "tgl_alk < CURRENT_DATE()",
        "tgl_alk < ''2000-01-01''",
        $sql
    );

    return $sql;
}

// ── Helper: ambil rate HARIAN debit note dari ap_masterrate berdasarkan type ──
// Tanggal acuan & fallback-nya sama persis dengan _rate_invoice().
private function _rate_dn($type, $end_date = null)
{
    $tgl = $this->db->escape_str($this->_tanggal_rate($type, $end_date));
    $r   = $this->db->query("SELECT rate FROM ap_masterrate
                              WHERE v_codecurr = 'HARIAN'
                                AND tanggal <= '$tgl' AND rate > 0
                           ORDER BY tanggal DESC LIMIT 1")->row();
    return ($r && $r->rate) ? (float)$r->rate : 1;
}

// Lampirkan breakdown "Receivable Amount" (Tax Base, VAT, Total Invoice, Income
// Tax Art 23, Collection Amount) ke tiap baris hasil projection - dihitung
// TERPISAH disini (bukan disisipkan lagi ke SQL raksasa cari_projection_report),
// biar query utamanya yang sudah sangat rapuh tidak makin berisiko.
//
// SELURUH kolomnya dikunci ke Invoice Amount, tidak ada satu pun yang diambil
// mentah dari tabel potongan:
//
//     Total Invoice = Invoice Amount x Rate
//     VAT           = Total Invoice x (vat / grand_total)     <- porsi PPN invoice itu
//     Tax Base      = Total Invoice - VAT                     <- sisanya, jadi pasti pas
//     PPh 23        = Tax Base x persentase mtax
//     Collection    = Total Invoice - PPh 23
//
// Dengan begitu Tax Base + VAT SELALU sama dengan Total Invoice, dan Total
// Invoice selalu sama dengan Invoice Amount x Rate. Rumus lama mengambil twot,
// vat, dan grand_total mentah-mentah dari tabel potongan - akibatnya angkanya
// tidak ikut berkurang waktu invoicenya dibayar sebagian, dan untuk invoice
// knitting kolom total_other (grand_total = twot + vat + total_other) hilang
// entah ke mana sehingga Tax Base + VAT tidak pernah pas.
//
// Tabel potongannya sekarang dipilih menurut profit_center-nya, BUKAN menurut
// urutan hasil UNION: 889 dari 890 invoice knitting punya baris nyangkut di
// tbl_invoice_pot dengan nilai yang berbeda, dan urutan hasil UNION ALL tidak
// dijamin MySQL. Invoice Manual dari tbl_invoice_nb_pot. Debit Note & saldo
// awal tidak punya baris potongan - tidak kena PPN/PPh (arahan eksplisit).
/**
 * Peta potongan per nomor invoice: berapa bagian PPNnya, dan berapa persen
 * PPh 23nya menurut master pajak.
 *
 * Satu pintu untuk sisi proyeksi MAUPUN sisi realisasi. Kolom Income Tax
 * Art 23 di kedua sisi harus lahir dari angka yang sama - kalau tidak,
 * kolom variancenya cuma memamerkan selisih buatan sendiri.
 */
private function peta_pph_invoice(array $no_invoices)
{
    if (empty($no_invoices)) { return array(); }

    $esc = array_map(function ($v) { return "'" . $this->db->escape_str($v) . "'"; }, $no_invoices);
    $in_list = implode(',', $esc);

    $pot = $this->db->query("
        SELECT bi.no_invoice, p.twot, p.vat, p.grand_total, bi.id_pph
        FROM tbl_book_invoice bi
        INNER JOIN tbl_invoice_pot p ON p.id_book_invoice = bi.id
        WHERE bi.no_invoice IN ($in_list) AND bi.profit_center <> 'NAK'
        UNION ALL
        SELECT bik.no_invoice, pk.twot, pk.vat, pk.grand_total, bik.id_pph
        FROM tbl_book_invoice bik
        INNER JOIN tbl_invoice_pot_knitting pk ON pk.id_book_invoice = bik.id
        WHERE bik.no_invoice IN ($in_list) AND bik.profit_center = 'NAK'
        UNION ALL
        SELECT nb.no_inv AS no_invoice, np.twot, np.vat, np.grand_total, nb.id_pph
        FROM tbl_invoice_nb nb
        INNER JOIN tbl_invoice_nb_pot np ON np.no_inv = nb.no_inv
        WHERE nb.no_inv IN ($in_list)
    ")->result_array();

    // Yang pertama ketemu dipakai - cabangnya sudah saling lepas lewat
    // profit_center, jadi satu nomor invoice tidak mungkin punya dua baris.
    $potMap = [];
    foreach ($pot as $p) {
        if (!isset($potMap[$p['no_invoice']])) { $potMap[$p['no_invoice']] = $p; }
    }

    $mtax = $this->db->query("SELECT idtax, percentage FROM mtax")->result_array();
    $pctMap = [];
    foreach ($mtax as $m) { $pctMap[$m['idtax']] = (float) $m['percentage']; }

    $peta = array();
    foreach ($potMap as $no => $p) {
        $peta[$no] = array(
            'twot'        => (float) $p['twot'],
            'vat'         => (float) $p['vat'],
            'grand_total' => (float) $p['grand_total'],
            'pct'         => ($p['id_pph'] !== null && isset($pctMap[$p['id_pph']]))
                                ? $pctMap[$p['id_pph']] : 0,
        );
    }
    return $peta;
}

/**
 * PPh 23 satu baris alokasi menurut INVOICEnya sendiri: bagian non-PPN dari
 * nilai yang dialokasikan, dikali persentase PPh invoice itu. Satuannya ikut
 * satuan $nilai, jadi tidak ada kurs yang dipakai di sini.
 */
private function pph_wajar_baris($peta, $no_invoice, $nilai)
{
    if (!isset($peta[$no_invoice])) { return null; }

    $p     = $peta[$no_invoice];
    $grand = $p['grand_total'];
    $vat   = ($grand != 0) ? round($nilai * ($p['vat'] / $grand), 2) : 0;

    return round(($nilai - $vat) * $p['pct'] / 100, 2);
}

/**
 * Peta Type + Bank & Acc No per nomor dokumen.
 *
 * DUA PERTANYAAN, SATU JAWABAN. Keduanya dijawab dari TABEL ASAL dokumen
 * itu, bukan dari pola nomornya: barisnya ada di tbl_debitnote_h berarti
 * Debit Note, ada di tbl_book_invoice / tbl_invoice_nb berarti Invoice.
 * Pola nomor ('%DN/%') cuma dipakai untuk saldo awal, yang memang tidak
 * punya tabel asal lain.
 *
 * Rekeningnya disimpan di tempat yang berbeda-beda - itu keadaan datanya,
 * bukan pilihan di sini:
 *   tbl_book_invoice.id_bank -> masterbank.id      (invoice booking)
 *   tbl_invoice_nb.bank      -> masterbank.id      (invoice manual, teks)
 *   tbl_debitnote_h.akun     -> masterbank.no_rek  (debit note)
 *   saldoawal_ar             -> tidak ada sama sekali
 *
 * Yang dikembalikan sudah berbentuk tampilan ("BANK CENTRAL ASIA -
 * 008-751-5757"), sebab tiga sumber di atas tidak punya satu kunci bersama
 * yang bisa dibawa ke mana-mana.
 *
 * Dipakai sisi PROYEKSI (dihitung saat laporan dibuka) dan sisi REALISASI
 * (untuk invoice yang alokasinya ada tapi tidak ikut terjaring dokumen
 * proyeksinya) - satu pintu, supaya dua layar tidak bisa menjawab beda.
 */
/**
 * Nama bank yang dipendekkan - "BANK CENTRAL ASIA" jadi "BCA".
 *
 * Diminta tim AR 5 Nov 2026: nama panjangnya memakan satu kolom penuh di
 * laporan yang kolomnya sudah banyak, dan yang dibaca orang memang
 * singkatannya.
 *
 * DUA LAPIS, sengaja:
 *   1. Daftar singkatan yang sudah baku. BCA/BNI/BRI kebetulan memang
 *      huruf depan tiap katanya, tapi CIMB Niaga tidak ("BCN" bukan nama
 *      yang dikenal siapa pun) - jadi tidak bisa diserahkan ke aturan.
 *   2. Baru kalau tidak ada di daftar: huruf depan tiap kata. Angka di
 *      belakang nama dibuang dulu - di master ada baris bernama
 *      "MANDIRI 130-0002077777", dan nomor rekening sudah punya kolomnya
 *      sendiri di sebelahnya.
 *
 * Nama yang tinggal SATU kata dikembalikan apa adanya: "MANDIRI" sudah
 * sependek yang bisa, dan "M" tidak memberi tahu apa pun.
 */
private function singkat_bank($nama)
{
    $nama = trim((string) $nama);
    if ($nama === '') { return ''; }

    $besar = strtoupper($nama);
    $baku = array(
        'CENTRAL ASIA' => 'BCA',   'NEGARA INDONESIA' => 'BNI',
        'RAKYAT INDONESIA' => 'BRI', 'TABUNGAN NEGARA' => 'BTN',
        'SYARIAH INDONESIA' => 'BSI', 'CIMB' => 'CIMB', 'MANDIRI' => 'MANDIRI',
        'PERMATA' => 'PERMATA', 'DANAMON' => 'DANAMON', 'MAYBANK' => 'MAYBANK',
        'BUKOPIN' => 'BUKOPIN', 'OCBC' => 'OCBC', 'PANIN' => 'PANIN',
        'HSBC' => 'HSBC', 'DBS' => 'DBS', 'UOB' => 'UOB',
    );
    foreach ($baku as $kunci => $singkat) {
        if (strpos($besar, $kunci) !== false) { return $singkat; }
    }

    // Kata yang bukan nama: bentuk badan usaha, dan potongan nomor rekening
    // yang terlanjur ikut tertulis di nama banknya.
    $buang = array('PT', 'TBK', '(PERSERO)', 'PERSERO');
    $kata = array();
    foreach (preg_split('/[\s,.]+/', $besar) as $k) {
        $k = trim($k);
        if ($k === '' || in_array($k, $buang, true)) { continue; }
        if (preg_match('/^[0-9\-]+$/', $k)) { continue; }
        $kata[] = $k;
    }
    if (!$kata) { return $besar; }
    if (count($kata) === 1) { return $kata[0]; }

    $singkat = '';
    foreach ($kata as $k) { $singkat .= substr($k, 0, 1); }
    return $singkat;
}

private function peta_bank_invoice(array $no_invoices)
{
    if (empty($no_invoices)) { return array(); }

    $esc = array_map(function ($v) { return "'" . $this->db->escape_str($v) . "'"; }, $no_invoices);
    $in_list = implode(',', $esc);

    // Saldo awal punya rekening sendiri sesudah
    // migrations/20261224_saldoawal_ar_bank.sql dijalankan. Selama kolomnya
    // belum ada, cabang ini DILEWATI - kode yang sudah ter-pull tetap jalan,
    // saldo awal cuma kembali bertanda '-' seperti sebelumnya.
    //
    // Jenisnya ditentukan dari pola nomornya, bukan dari tabel asal: saldo
    // awal memang tidak punya tabel asal lain, nomornya sendiri satu-satunya
    // penanda. urut_sumber 4 - kalau nomornya kebetulan juga ada di tabel
    // dokumen betulan, yang menang tetap dokumennya.
    $cabang_saldo = '';
    if ($this->db->field_exists('id_bank', 'saldoawal_ar')) {
        $cabang_saldo = "
        UNION ALL
        SELECT sa.no_invoice,
               IF(sa.no_invoice LIKE '%DN/%', 'Debit Note', 'Invoice'), 4,
               mb.nama_bank, mb.no_rek
        FROM saldoawal_ar sa
        LEFT JOIN masterbank mb ON mb.id = sa.id_bank
        WHERE sa.no_invoice IN ($in_list)";
    }

    // urut_sumber menentukan siapa yang menang kalau satu nomor kebetulan
    // ada di dua tabel - bukan urutan baris hasil, yang tidak dijamin MySQL.
    $baris = $this->db->query("
        SELECT bi.no_invoice, 'Invoice' AS doc_type, 1 AS urut_sumber,
               mb.nama_bank, mb.no_rek
        FROM tbl_book_invoice bi
        LEFT JOIN masterbank mb ON mb.id = bi.id_bank
        WHERE bi.no_invoice IN ($in_list)
        UNION ALL
        SELECT nb.no_inv, 'Invoice', 2, mb.nama_bank, mb.no_rek
        FROM tbl_invoice_nb nb
        LEFT JOIN masterbank mb ON mb.id = nb.bank
        WHERE nb.no_inv IN ($in_list)
        UNION ALL
        SELECT dn.no_dn, 'Debit Note', 3, mb.nama_bank, mb.no_rek
        FROM tbl_debitnote_h dn
        LEFT JOIN masterbank mb ON mb.no_rek = dn.akun
        WHERE dn.no_dn IN ($in_list)
        $cabang_saldo
    ")->result_array();

    $peta = array();
    foreach ($baris as $b) {
        $no = $b['no_invoice'];
        if (isset($peta[$no]) && $peta[$no]['_urut'] <= (int) $b['urut_sumber']) { continue; }

        $bank = '-';
        if ($b['nama_bank'] !== null && trim((string) $b['nama_bank']) !== '') {
            $bank = $this->singkat_bank($b['nama_bank']);
            if (trim((string) $b['no_rek']) !== '') { $bank .= ' - ' . trim($b['no_rek']); }
        }
        $peta[$no] = array('doc_type' => $b['doc_type'], 'bank_acc' => $bank,
                           '_urut' => (int) $b['urut_sumber']);
    }
    return $peta;
}

/**
 * Type & Bank satu baris, lengkap dengan cadangannya untuk dokumen yang
 * tidak ketemu di tabel mana pun - yaitu saldo awal. Di situ satu-satunya
 * penanda jenisnya ya nomor dokumennya sendiri, dan banknya memang tidak
 * pernah ada.
 */
private function jenis_bank_baris($peta, $no_invoice)
{
    if (isset($peta[$no_invoice])) {
        return array($peta[$no_invoice]['doc_type'], $peta[$no_invoice]['bank_acc']);
    }
    return array((strpos((string) $no_invoice, 'DN/') !== false) ? 'Debit Note' : 'Invoice', '-');
}

/**
 * Kolom Type / Bank dianggap BELUM TERISI kalau isinya kosong ATAU '-'.
 *
 * Tanda '-' itu bukan jawaban, cuma penanda "waktu itu tidak ketemu di
 * tabel mana pun". Saldo awal dulu selalu begitu - sekarang rekeningnya
 * ada (lihat migrations/20261224_saldoawal_ar_bank.sql), jadi dokumen yang
 * terlanjur menyimpan '-' harus ikut terbaca benar waktu dibuka lagi.
 */
private function bank_belum_terisi($v)
{
    $v = trim((string) $v);
    return ($v === '' || $v === '-');
}

private function _attach_receivable_breakdown($rows)
{
    if (empty($rows)) return $rows;

    $no_invoices = array_values(array_unique(array_column($rows, 'no_invoice')));
    $potMap = $this->peta_pph_invoice($no_invoices);
    $bankMap = $this->peta_bank_invoice($no_invoices);

    foreach ($rows as &$r) {
        // Receivable Amount ditampilkan dalam IDR, beda dengan kolom Invoice
        // Amount yang tetap pakai mata uang asli invoicenya.
        //
        // Titik tolaknya SELALU Invoice Amount x Rate. Yang dicari ke tabel
        // potongan cuma satu: berapa bagian PPN dari invoice itu.
        $totalInv = (float) $r['amount_idr'];
        $vat      = 0;
        $pct      = 0;

        if (isset($potMap[$r['no_invoice']])) {
            $p     = $potMap[$r['no_invoice']];
            $grand = $p['grand_total'];

            if ($grand != 0) {
                $vat = round($totalInv * ($p['vat'] / $grand), 2);
            }
            $pct = $p['pct'];
        }
        // Dihitung sebagai SISA, bukan dari twot - supaya penjumlahannya pasti
        // kembali ke Total Invoice berapa pun pembulatannya, dan ongkos lain
        // (total_other di invoice knitting) tidak hilang di tengah jalan.
        $taxBase = $totalInv - $vat;
        $pph23   = round($taxBase * $pct / 100, 2);

        $r['tax_base']          = $taxBase;
        $r['tax_vat']           = $vat;
        $r['total_invoice']     = $totalInv;
        $r['income_tax_23']     = $pph23;
        $r['collection_amount'] = $totalInv - $pph23;

        // Type (Invoice / Debit Note) & Bank & Acc No - diminta tim AR
        // 5 Nov 2026. Ditempel DI SINI, bukan di query utamanya: query itu
        // satu string CONCAT berlapis yang dirakit jadi prepared statement,
        // dan menyisipkan dua kolom di tengahnya berarti menyentuh tiap
        // cabang UNION-nya. Di sini satu tempat, dan dua-duanya ikut
        // terpakai oleh layar MAUPUN unduhannya sekaligus.
        list($r['doc_type'], $r['bank_acc']) = $this->jenis_bank_baris($bankMap, $r['no_invoice']);

        // Kolom "Projected Cash Inflow" per tanggal (data1..dataN) disesuaikan
        // proporsional ke Collection Amount (sudah dipotong PPh), bukan lagi
        // Amount IDR mentah - biar total per tanggal nyambung ke Collection Amount.
        $amountIdr = (float) $r['amount_idr'];
        $factor    = (abs($amountIdr) > 0.000001) ? ($r['collection_amount'] / $amountIdr) : 0;
        foreach ($r as $key => $val) {
            if (preg_match('/^data\d+$/', $key)) {
                $r[$key] = (float) $val * $factor;
            }
        }
    }
    unset($r);

    return $rows;
}

public function cari_projection_report($id_customer, $start, $end, $type = 'daily')
{
    // supaya GROUP_CONCAT panjang
    $this->db->query("SET SESSION group_concat_max_len = 1000000");

    // Ambil rate sesuai type — $end sebagai tanggal referensi untuk weekly/monthly
    $rate_inv = $this->_rate_invoice($type, $end);
    $rate_dn  = $this->_rate_dn($type, $end);

    // set parameter
    $this->db->query("SET @start = '$start'");
    $this->db->query("SET @end   = '$end'");

    // =========================
    // GENERATE KOLOM DINAMIS
    // =========================
    $sqlCols = "
    WITH RECURSIVE dates AS (
    SELECT @start AS tgl, 1 AS urut
    UNION ALL
    SELECT DATE_ADD(tgl, INTERVAL 1 DAY), urut + 1
    FROM dates
    WHERE tgl < @end
)

SELECT 
GROUP_CONCAT(
    CONCAT(
        'SUM(CASE WHEN COALESCE(b.duedate_update,a.duedate) = ''',
        tgl,
        ''' THEN ((CASE WHEN bay4.no_invoice4 IS NOT NULL THEN COALESCE(bay4.bayar_period,0) ELSE COALESCE(b.amount,total) END) * a.rate) WHEN COALESCE(b.duedate_update,a.duedate) NOT BETWEEN @start AND @end THEN (COALESCE((SELECT SUM(px.amount) FROM tbl_alokasi_detail px INNER JOIN tbl_alokasi py ON py.no_alk = px.no_alk WHERE px.no_ref = a.no_invoice AND px.status != ''CANCEL'' AND px.total != ''0'' AND py.tgl_alk = ''',
        tgl,
        '''),0) * a.rate) ELSE 0 END) AS data',
        urut
    )
) INTO @cols
FROM dates
    ";
    $this->db->query($sqlCols);

    // =========================
    // QUERY UTAMA (PAKAI CTE)
    // =========================
    $sqlMain = "
    SET @sql = CONCAT('WITH
invoice as (select * from (select id_customer, customer, no_invoice, inv_date, shipp, ''-'' vendor, ''-'' attn, duedate, top, curr, rate, total, eqv_idr, amount1 from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = ''IDR'', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr, amount1,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) >= CURRENT_DATE() THEN eqv_idr ELSE 0 END AS hasil_bln1,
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
        from (select a.*, ((sal_awl + tambah) - bayar) total, IF(curr = ''USD'',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= CURRENT_DATE(),0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= CURRENT_DATE(),COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,''0'') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,''0'') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,''0'') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,''0'') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,''0'') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,''0'') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = ''NAK'' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = ''NAK'' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,''%m'') bln_due, DATE_FORMAT(duedate,''%Y'') thn_due,DATE_FORMAT(CURRENT_DATE(),''%m'') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),''%Y'') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due from 
            (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = ''IDR'',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, ''%Y-%m-%d''), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between ''2022-05-01'' and CURRENT_DATE() and a.profit_center = ''NAG''
                UNION
                SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = ''IDR'',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, ''%Y-%m-%d''), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between ''2022-05-01'' and CURRENT_DATE() and a.profit_center = ''NAK''
                UNION
                SELECT distinct ''NAG'' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, ''%Y-%m-%d'') AS inv_date,DATE_FORMAT(e.sj_date, ''%Y-%m-%d'') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
                FORMAT((d.grand_total), 2) AS amount, if(e.curr = ''IDR'',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, ''%Y-%m-%d''), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, ''%Y-%m-%d''), INTERVAL a.top DAY)) AS duedate,a.shipp
                FROM  tbl_invoice_nb AS a INNER JOIN 
                mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
                tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
                tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
                tbl_duedate AS h ON a.id = h.id_invoice left join
                saldoawal_ar as g on g.no_invoice = a.no_inv
                where g.no_invoice is null and a.status != ''CANCEL'' and e.sj_date between ''2022-05-01'' and CURRENT_DATE()
                union                                                                     
                select ''NAG'' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = ''IDR'',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like ''%DN/%'') inv LEFT JOIN
            (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
            (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk < CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
            (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''PAJAK'')) rate) rt) a) a) a) a) a) a WHERE 1=1) a
                        UNION
select id_customer, customer, no_invoice, inv_date, ''-'' shipp, supplier vendor, attn, duedate, top, from_curr curr, rate, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) AS total, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) * IFNULL(rate,1) AS eqv_idr, amount1 from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,''0'') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,''0'') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,''0'') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,''0'') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,''0'') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,''0'') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,''-'',supplier) supplier,IF(from_curr = ''IDR'',''1'',rate) rate,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,''%m'') bln_due, DATE_FORMAT(duedate,''%Y'') thn_due,DATE_FORMAT(CURRENT_DATE(),''%m'') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),''%Y'') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, ''%Y-%m-%d'') AS inv_date,DATE_FORMAT(a.tgl_dn, ''%Y-%m-%d'') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = ''USD'',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != ''CANCEL'' and a.tgl_dn between ''2022-05-01'' and CURRENT_DATE()
            union

            select no_invoice, customer, '''' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = ''IDR'',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like ''%DN/%''
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk >= ''2022-05-01'' and b.tgl_alk < CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,GROUP_CONCAT(DISTINCT supplier SEPARATOR '' | '') supplier from tbl_debitnote_det where supplier != ''-'' AND supplier != '''' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN'')) rate) rate) a) a order by no_invoice asc) a ) a),
                
                duedate as (SELECT b.no_invoice, b.duedate_update, b.amount FROM tbl_duedate_update_det b INNER JOIN tbl_duedate_update_h a ON a.doc_number = b.doc_number
INNER JOIN (SELECT d.no_invoice, MAX(d.id) AS max_id FROM tbl_duedate_update_det d INNER JOIN tbl_duedate_update_h h ON h.doc_number = d.doc_number WHERE d.status = ''Y'' AND h.status <> ''CANCEL'' GROUP BY d.no_invoice ) x ON b.id = x.max_id)
                
                select a.id_customer, a.customer, a.no_invoice, a.inv_date, a.shipp, a.duedate, COALESCE(b.duedate_update,a.duedate) duedate_update, top, curr, rate, total, eqv_idr, COALESCE((SELECT type_so FROM tbl_book_invoice WHERE no_invoice = a.no_invoice LIMIT 1),(SELECT type_so FROM tbl_invoice_nb WHERE no_inv = a.no_invoice LIMIT 1),''-'') type_so, CASE WHEN bay4.no_invoice4 IS NOT NULL THEN COALESCE(bay4.bayar_period,0) ELSE COALESCE(b.amount,total) END amount, (CASE WHEN bay4.no_invoice4 IS NOT NULL THEN COALESCE(bay4.bayar_period,0) ELSE COALESCE(b.amount,total) END * rate) amount_idr, ', @cols, ' from invoice a LEFT JOIN duedate b on b.no_invoice  = a.no_invoice LEFT JOIN (select x.no_ref as no_invoice3, sum(x.amount) as bayar_before from tbl_alokasi_detail x inner join tbl_alokasi y on y.no_alk = x.no_alk where x.status != ''CANCEL'' and y.tgl_alk < ''',@start,''' and x.total != ''0'' group by x.no_ref) bay3 on bay3.no_invoice3 = a.no_invoice LEFT JOIN (select x.no_ref as no_invoice4, sum(x.amount) as bayar_period from tbl_alokasi_detail x inner join tbl_alokasi y on y.no_alk = x.no_alk where x.status != ''CANCEL'' and y.tgl_alk BETWEEN ''',@start,''' and ''',@end,''' and x.total != ''0'' group by x.no_ref) bay4 on bay4.no_invoice4 = a.no_invoice where (COALESCE(b.duedate_update,a.duedate) BETWEEN ''',@start,''' and ''',@end,''' OR bay4.no_invoice4 IS NOT NULL) and (a.amount1 - COALESCE(bay3.bayar_before,0)) > 0 GROUP BY a.no_invoice')";

                // a.duedate_update BETWEEN ''',@start,''' and ''',@end,''' and

    // Inject nilai rate yang sudah dihitung berdasarkan type (daily/weekly/monthly)
    // Ganti subquery rate invoice → literal nilai PHP
    $sqlMain = str_replace(
        "(select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''PAJAK'')) rate) rt",
        "(SELECT " . $rate_inv . " rate) rt",
        $sqlMain
    );
    // Ganti subquery rate debit note → literal nilai PHP (ap_masterrate)
    $sqlMain = str_replace(
        "(select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN'')) rate) rate)",
        "(SELECT " . $rate_dn . " rate) rate)",
        $sqlMain
    );

    // Ganti acuan CURRENT_DATE() pada query invoice (sj_date/tgl_dn) dan
    // alokasi/pembayaran (tgl_alk) supaya data yang ditarik mengikuti periode filter.
    $sqlMain = $this->_apply_end_date_filter($sqlMain, $start, $end, $type);

    $this->db->query($sqlMain);

    // =========================
    // EXECUTE
    // =========================
    $this->db->query("PREPARE stmt FROM @sql");
    $query = $this->db->query("EXECUTE stmt");
    $this->db->query("DEALLOCATE PREPARE stmt");

    return $this->_attach_receivable_breakdown($query->result_array());
}


public function cari_projection_report_export($id_customer, $start, $end, $type = 'daily')
{
    // supaya GROUP_CONCAT panjang
    $this->db->query("SET SESSION group_concat_max_len = 1000000");

    // Ambil rate sesuai type — $end sebagai tanggal referensi untuk weekly/monthly
    $rate_inv = $this->_rate_invoice($type, $end);
    $rate_dn  = $this->_rate_dn($type, $end);

    // set parameter
    $this->db->query("SET @start = '$start'");
    $this->db->query("SET @end   = '$end'");

    // =========================
    // GENERATE KOLOM DINAMIS
    // =========================
    $sqlCols = "
    WITH RECURSIVE dates AS (
    SELECT @start AS tgl, 1 AS urut
    UNION ALL
    SELECT DATE_ADD(tgl, INTERVAL 1 DAY), urut + 1
    FROM dates
    WHERE tgl < @end
)

SELECT 
GROUP_CONCAT(
    CONCAT(
        'SUM(CASE WHEN COALESCE(b.duedate_update,a.duedate) = ''',
        tgl,
        ''' THEN ((CASE WHEN bay4.no_invoice4 IS NOT NULL THEN COALESCE(bay4.bayar_period,0) ELSE COALESCE(b.amount,total) END) * a.rate) WHEN COALESCE(b.duedate_update,a.duedate) NOT BETWEEN @start AND @end THEN (COALESCE((SELECT SUM(px.amount) FROM tbl_alokasi_detail px INNER JOIN tbl_alokasi py ON py.no_alk = px.no_alk WHERE px.no_ref = a.no_invoice AND px.status != ''CANCEL'' AND px.total != ''0'' AND py.tgl_alk = ''',
        tgl,
        '''),0) * a.rate) ELSE 0 END) AS data',
        urut
    )
) INTO @cols
FROM dates
    ";
    $this->db->query($sqlCols);

    // =========================
    // QUERY UTAMA (PAKAI CTE)
    // =========================
    $sqlMain = "
    SET @sql = CONCAT('WITH
invoice as (select * from (select id_customer, customer, no_invoice, inv_date, shipp, ''-'' vendor, ''-'' attn, duedate, top, curr, rate, total, eqv_idr, amount1 from (select  id_customer, customer, no_invoice, inv_date, shipp, duedate, top, curr, if(curr = ''IDR'', 1, rate) rate, sal_awl, tambah, bayar,  total, eqv_idr, amount1,amt_aging_0,amt_aging_1,amt_aging_2,amt_aging_3,amt_aging_4,amt_aging_5,amt_aging_6,amt_aging_7, tot_aging, readydue, hasil_bln1, hasil_bln2, hasil_bln3, hasil_bln4, hasil_bln5, hasil_bln6, tot_aging tot_jatem from (select a.*, CASE WHEN jml_bln1 > 0 AND Date(duedate) >= CURRENT_DATE() THEN eqv_idr ELSE 0 END AS hasil_bln1,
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
        from (select a.*, ((sal_awl + tambah) - bayar) total, IF(curr = ''USD'',((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0)) * rate,((sal_awl + COALESCE(tambah,0)) - COALESCE(bayar,0))) eqv_idr from (select no_invoice, kode_customer, customer, inv_date, id_customer, curr, top, amount1, duedate, bayar, bayar2, rate, shipp, diff_top, ready_due, jml_bln1, jml_bln2, jml_bln3, jml_bln4, jml_bln5, jml_bln6, IF(inv_date >= CURRENT_DATE(),0,COALESCE(amount1,0) - COALESCE(bayar2,0)) sal_awl, IF(inv_date >= CURRENT_DATE(),COALESCE(amount1,0) - COALESCE(bayar2,0),0) tambah from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,coalesce(bayar,0) bayar,no_invoice2,bayar2,rate,shipp, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,''0'') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,''0'') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,''0'') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,''0'') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,''0'') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,''0'') jml_bln6 from (SELECT profit_center, no_invoice,kode_customer, customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,bayar,no_invoice2,bayar2,rate,shipp, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due from (SELECT profit_center, no_invoice,kode_customer,customer,inv_date,tgl_inv,id_customer,curr,top,amount,amount1,duedate,no_invoice1,CASE WHEN bayar > 0 AND profit_center = ''NAK'' THEN amount1 ELSE bayar END bayar,no_invoice2, CASE WHEN bayar2 > 0 AND profit_center = ''NAK'' THEN amount1 ELSE bayar2 END bayar2,rate,shipp,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,''%m'') bln_due, DATE_FORMAT(duedate,''%Y'') thn_due,DATE_FORMAT(CURRENT_DATE(),''%m'') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),''%Y'') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due from 
            (SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = ''IDR'',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, ''%Y-%m-%d''), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between ''2022-05-01'' and CURRENT_DATE() and a.profit_center = ''NAG''
                UNION
                SELECT distinct a.profit_center, a.no_invoice AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,a.sj_date inv_date,a.sj_date tgl_inv, b.Id_Supplier AS id_customer, a.curr,f.top,
                FORMAT((d.grand_total), 2) AS amount, if(a.curr = ''IDR'',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1,if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(a.sj_date, ''%Y-%m-%d''), INTERVAL f.top DAY) ,DATE_ADD(h.kontrabon_date, INTERVAL f.top DAY)) AS duedate,a.shipp
                FROM  tbl_book_invoice AS a INNER JOIN 
                mastersupplier AS b ON a.id_customer = b.id_supplier INNER JOIN 
                tbl_type AS c ON a.id_type = c.id_type INNER JOIN
                tbl_invoice_pot_knitting AS d ON a.id = d.id_book_invoice INNER JOIN
                tbl_master_top AS f ON a.id_top = f.id left join 
                tbl_duedate AS h ON a.id = h.id_invoice
                where a.sj_date between ''2022-05-01'' and CURRENT_DATE() and a.profit_center = ''NAK''
                UNION
                SELECT distinct ''NAG'' profit_center, a.no_inv AS no_invoice, UPPER(b.supplier) AS customer, UPPER(b.supplier_code) kode_customer,DATE_FORMAT(e.sj_date, ''%Y-%m-%d'') AS inv_date,DATE_FORMAT(e.sj_date, ''%Y-%m-%d'') AS tgl_inv, b.Id_Supplier AS id_customer, e.curr,a.top,
                FORMAT((d.grand_total), 2) AS amount, if(e.curr = ''IDR'',round((d.grand_total),0),round((d.grand_total), 2)) AS amount1, if(h.kontrabon_date is null, DATE_ADD(DATE_FORMAT(e.sj_date, ''%Y-%m-%d''), INTERVAL a.top DAY) ,DATE_ADD(DATE_FORMAT(h.kontrabon_date, ''%Y-%m-%d''), INTERVAL a.top DAY)) AS duedate,a.shipp
                FROM  tbl_invoice_nb AS a INNER JOIN 
                mastersupplier AS b ON a.customer = b.id_supplier INNER JOIN 
                tbl_invoice_nb_pot AS d ON a.no_inv = d.no_inv INNER JOIN
                tbl_invoice_nb_detail as e on a.no_inv=e.no_inv left JOIN 
                tbl_duedate AS h ON a.id = h.id_invoice left join
                saldoawal_ar as g on g.no_invoice = a.no_inv
                where g.no_invoice is null and a.status != ''CANCEL'' and e.sj_date between ''2022-05-01'' and CURRENT_DATE()
                union                                                                     
                select ''NAG'' profit_center, no_invoice, customer, UPPER(b.supplier_code) kode_customer, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = ''IDR'',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date,shipp from saldoawal_ar a INNER JOIN mastersupplier AS b ON a.id_customer = b.id_supplier where no_invoice not like ''%DN/%'') inv LEFT JOIN
            (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
            (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk < CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice JOIN
            (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''PAJAK'')) rate) rt) a) a) a) a) a) a WHERE 1=1) a
                        UNION
select id_customer, customer, no_invoice, inv_date, ''-'' shipp, supplier vendor, attn, duedate, top, from_curr curr, rate, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) AS total, ((amount1 - IFNULL(bayar2,0)) - IFNULL(bayar,0)) * IFNULL(rate,1) AS eqv_idr, amount1 from (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top,ready_due, IF(bln_due = fil_bln1 and thn_due = fil_thn1,amount1,''0'') jml_bln1,IF(bln_due = fil_bln2 and thn_due = fil_thn2,amount1,''0'') jml_bln2,IF(bln_due = fil_bln3 and thn_due = fil_thn3,amount1,''0'') jml_bln3,IF(bln_due = fil_bln4 and thn_due = fil_thn4,amount1,''0'') jml_bln4,IF(bln_due = fil_bln5 and thn_due = fil_thn5,amount1,''0'') jml_bln5,IF(bln_due = fil_bln6 and thn_due = fil_thn6,amount1,''0'') jml_bln6 FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,amount1, duedate, no_invoice1 , bayar, no_invoice2, bayar2, amount, supplier, rate, diff_top, bln_due, thn_due, LPAD(IF(fil_bln1 <= 12,fil_bln1,(fil_bln1 - 12)),2,0) fil_bln1,LPAD(IF(fil_bln2 <= 12,fil_bln2,(fil_bln2 - 12)),2,0) fil_bln2,LPAD(IF(fil_bln3 <= 12,fil_bln3,(fil_bln3 - 12)),2,0) fil_bln3,LPAD(IF(fil_bln4 <= 12,fil_bln4,(fil_bln4 - 12)),2,0) fil_bln4,LPAD(IF(fil_bln5 <= 12,fil_bln5,(fil_bln5 - 12)),2,0) fil_bln5, LPAD(IF(fil_bln6 <= 12,fil_bln6,(fil_bln6 - 12)),2,0) fil_bln6,LPAD(IF(fil_bln1 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn1,LPAD(IF(fil_bln2 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn2,LPAD(IF(fil_bln3 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn3, LPAD(IF(fil_bln4 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn4,LPAD(IF(fil_bln5 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn5, LPAD(IF(fil_bln6 <= 12,fil_thn,(fil_thn + 1)),4,0) fil_thn6, ready_due FROM (SELECT no_invoice,customer,attn,inv_date,tgl_inv,id_customer,from_curr,top,COALESCE(amount1,0) amount1, duedate, no_invoice1,COALESCE(bayar,0) bayar, no_invoice2,COALESCE(bayar2,0) bayar2, COALESCE(amount,0) amount,IF(supplier is null,''-'',supplier) supplier,IF(from_curr = ''IDR'',''1'',rate) rate,DATEDIFF(CURRENT_DATE(),duedate) diff_top, DATE_FORMAT(duedate,''%m'') bln_due, DATE_FORMAT(duedate,''%Y'') thn_due,DATE_FORMAT(CURRENT_DATE(),''%m'') fil_bln1,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 1,2,0) fil_bln2, LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 2,2,0) fil_bln3,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 3,2,0) fil_bln4,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 4,2,0) fil_bln5,LPAD(DATE_FORMAT(CURRENT_DATE(),''%m'') + 5,2,0) fil_bln6, DATE_FORMAT(CURRENT_DATE(),''%Y'') fil_thn, IF(duedate <= CURRENT_DATE(),amount1,0) ready_due  from 
        (
            SELECT distinct a.no_dn AS no_invoice, UPPER(b.supplier) AS customer, a.attn,DATE_FORMAT(a.tgl_dn, ''%Y-%m-%d'') AS inv_date,DATE_FORMAT(a.tgl_dn, ''%Y-%m-%d'') AS tgl_inv, b.Id_Supplier AS id_customer, a.to_curr as from_curr,DATEDIFF(a.due_date,a.tgl_dn) top,
            FORMAT(a.eqv_curr, 2) AS amount, if(a.to_curr = ''USD'',a.eqv_curr,round(a.eqv_curr, 2)) AS amount1,a.due_date duedate
            FROM  tbl_debitnote_h AS a INNER JOIN 
            mastersupplier AS b ON a.customer = b.id_supplier left join
            saldoawal_ar as g on g.no_invoice = a.no_dn
            where g.no_invoice is null and a.status != ''CANCEL'' and a.tgl_dn between ''2022-05-01'' and CURRENT_DATE()
            union

            select no_invoice, customer, '''' attn, inv_date, sj_date as tgl_inv,id_customer, curr, top, FORMAT((grand_total), 2) AS amount, if(curr = ''IDR'',round((grand_total),0),round((grand_total), 2)) AS amount1, due_date from saldoawal_ar where no_invoice like ''%DN/%''
            ) inv LEFT JOIN
        
        (select a.no_ref as no_invoice1, sum(a.amount) as bayar from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk between CURRENT_DATE() and CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr on byr.no_invoice1 = inv.no_invoice LEFT JOIN
        
        (select a.no_ref as no_invoice2, sum(a.amount) as bayar2 from tbl_alokasi_detail a inner join tbl_alokasi b on b.no_alk = a.no_alk where a.status != ''CANCEL'' and b.tgl_alk >= ''2022-05-01'' and b.tgl_alk < CURRENT_DATE() and a.total != ''0'' group by a.no_ref) byr2 on byr2.no_invoice2 = inv.no_invoice LEFT JOIN

        (select no_dn dnno,GROUP_CONCAT(DISTINCT supplier SEPARATOR '' | '') supplier from tbl_debitnote_det where supplier != ''-'' AND supplier != '''' GROUP BY no_dn
            ) l_supp on l_supp.dnno = inv.no_invoice JOIN

        (select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN'')) rate) rate) a) a order by no_invoice asc) a WHERE 1=1) a),
                
                duedate as (SELECT b.no_invoice, b.duedate_update, b.amount FROM tbl_duedate_update_det b INNER JOIN tbl_duedate_update_h a ON a.doc_number = b.doc_number
INNER JOIN (SELECT d.no_invoice, MAX(d.id) AS max_id FROM tbl_duedate_update_det d INNER JOIN tbl_duedate_update_h h ON h.doc_number = d.doc_number WHERE d.status = ''Y'' AND h.status <> ''CANCEL'' GROUP BY d.no_invoice ) x ON b.id = x.max_id)
                
                select a.id_customer, a.customer, a.no_invoice, a.inv_date, a.shipp, a.duedate, COALESCE(b.duedate_update,a.duedate) duedate_update, top, curr, rate, total, eqv_idr, COALESCE((SELECT type_so FROM tbl_book_invoice WHERE no_invoice = a.no_invoice LIMIT 1),(SELECT type_so FROM tbl_invoice_nb WHERE no_inv = a.no_invoice LIMIT 1),''-'') type_so, CASE WHEN bay4.no_invoice4 IS NOT NULL THEN COALESCE(bay4.bayar_period,0) ELSE COALESCE(b.amount,total) END amount, (CASE WHEN bay4.no_invoice4 IS NOT NULL THEN COALESCE(bay4.bayar_period,0) ELSE COALESCE(b.amount,total) END * rate) amount_idr, ', @cols, ' from invoice a LEFT JOIN duedate b on b.no_invoice  = a.no_invoice LEFT JOIN (select x.no_ref as no_invoice3, sum(x.amount) as bayar_before from tbl_alokasi_detail x inner join tbl_alokasi y on y.no_alk = x.no_alk where x.status != ''CANCEL'' and y.tgl_alk < ''',@start,''' and x.total != ''0'' group by x.no_ref) bay3 on bay3.no_invoice3 = a.no_invoice LEFT JOIN (select x.no_ref as no_invoice4, sum(x.amount) as bayar_period from tbl_alokasi_detail x inner join tbl_alokasi y on y.no_alk = x.no_alk where x.status != ''CANCEL'' and y.tgl_alk BETWEEN ''',@start,''' and ''',@end,''' and x.total != ''0'' group by x.no_ref) bay4 on bay4.no_invoice4 = a.no_invoice where (COALESCE(b.duedate_update,a.duedate) BETWEEN ''',@start,''' and ''',@end,''' OR bay4.no_invoice4 IS NOT NULL) and (a.amount1 - COALESCE(bay3.bayar_before,0)) > 0 GROUP BY a.no_invoice')";

    // Inject rate sesuai type ke sqlMain export
    $sqlMain = str_replace(
        "(select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''PAJAK'')) rate) rt",
        "(SELECT " . $rate_inv . " rate) rt",
        $sqlMain
    );
    $sqlMain = str_replace(
        "(select IF((select id from tbl_tgl_tb where tgl_akhir = CURRENT_DATE()) != '''',(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN''),(select rate from ap_masterrate where tanggal = CURRENT_DATE() and v_codecurr = ''HARIAN'')) rate) rate)",
        "(SELECT " . $rate_dn . " rate) rate)",
        $sqlMain
    );

    // Ganti acuan CURRENT_DATE() pada query invoice (sj_date/tgl_dn) dan
    // alokasi/pembayaran (tgl_alk) supaya data yang ditarik mengikuti periode filter.
    $sqlMain = $this->_apply_end_date_filter($sqlMain, $start, $end, $type);

    $this->db->query($sqlMain);

    $getSql = $this->db->query("SELECT @sql AS sqlku")->row_array();
    $sqlFix = $getSql['sqlku'];
    $query  = $this->db->query($sqlFix);

    return $this->_attach_receivable_breakdown($query->result_array());
}


/**
 * Tanggal kolom harian sebuah dokumen proyeksi - satu kolom per hari,
 * deret yang sama dengan yang dibuat query laporannya.
 */
private function tanggal_kolom_proyeksi($dari, $sampai)
{
    $a = strtotime((string) $dari);
    $b = strtotime((string) $sampai);
    if (!$a || !$b || $b < $a) { return array(); }

    $tgl = array();
    // Batasnya sekadar penjaga kalau tanggalnya ngawur - dokumen proyeksi
    // paling panjang sebulan.
    for ($i = 0; $i < 400; $i++) {
        $t = strtotime("+$i day", $a);
        if ($t > $b) { break; }
        $tgl[] = date('Y-m-d', $t);
    }
    return $tgl;
}

/**
 * Nilai kolom tanggal satu baris proyeksi, dipetakan ke tanggalnya.
 *
 * Kolom harian di laporan (data1, data2, ...) dihitung DUA aturan di SQL:
 *   1. jatuh temponya (duedate_update) persis di tanggal itu - nilai
 *      tagihan yang diproyeksikan masuk, dan
 *   2. jatuh temponya DI LUAR periode - yang dipakai alokasi yang
 *      BENAR-BENAR diterima di tanggal itu.
 *
 * Aturan kedua tidak bisa dihitung ulang dari isi tbl_history_projection_det:
 * sumbernya tbl_alokasi, bukan baris proyeksinya. Dulu tampilan history
 * menebak dari duedate_update saja, jadi seluruh bagian aturan 2 lenyap
 * begitu dokumennya dibuka lagi - kolom 1 Des yang di laporan berisi
 * 8.204.417.287,50 jadi kosong, dan 2 Des susut 8.276.928,00.
 *
 * Makanya nilainya DISALIN waktu disimpan, sama seperti doc_type & bank_acc:
 * isi tabel ini potret, bukan hitungan ulang. Yang nol tidak ikut disimpan.
 */
private function peta_harian_proyeksi(array $r, array $tanggal)
{
    $peta = array();
    foreach ($tanggal as $i => $tgl) {
        $kolom = 'data' . ($i + 1);
        if (!isset($r[$kolom])) { continue; }
        $v = round((float) $r[$kolom], 4);
        if ($v != 0) { $peta[$tgl] = $v; }
    }
    return $peta;
}

public function save_history_projection_report($id_customer, $from, $to, $created_by, $type = 'daily')
{
    // 1. Generate doc_number format PR/MMYY/NNNNN (reset tiap bulan)
    $mmyy = date('my', strtotime($from)); // e.g. "0625" untuk Juni 2025

    /* Arsip cancel-nya ikut dihitung, jadi nomor yang pernah dibuang TIDAK
       dipakai lagi. Kalau nomornya berulang: baris arsip dokumen lama
       bentrok dengan dokumen baru (doc_number di _cancel itu kunci unik),
       dan penjelasan selisih di tbl_realization_variance - kuncinya
       doc_number + no_invoice - ikut nempel ke dokumen yang salah. */
    $sumber = "SELECT doc_number FROM tbl_history_projection_h";
    if ($this->db->table_exists('tbl_history_projection_h_cancel')) {
        $sumber .= " UNION ALL SELECT doc_number FROM tbl_history_projection_h_cancel";
    }

    $q = $this->db->query("
        SELECT IFNULL(MAX(CAST(SUBSTRING(doc_number, 9, 5) AS UNSIGNED)), 0) + 1 AS next_no
        FROM ($sumber) x
        WHERE doc_number LIKE 'PR/$mmyy/%'
    ");
    $next_no    = (int)($q->row()->next_no ?? 1);
    $doc_number = 'PR/' . $mmyy . '/' . str_pad($next_no, 5, '0', STR_PAD_LEFT);

    // 2. Insert log/header
    $this->db->insert('tbl_history_projection_h', [
        'doc_number'     => $doc_number,
        'periode_dari'   => $from,
        'periode_sampai' => $to,
        'id_customer'    => $id_customer,
        'type'           => $type,
        'created_by'     => $created_by,
        'created_at'     => date('Y-m-d H:i:s'),
    ]);

    // 3. INSERT...SELECT detail dari hasil projection (pakai rate sesuai type)
    $rows = $this->cari_projection_report_export($id_customer, $from, $to, $type);

    if (!empty($rows)) {
        // Kolom doc_type & bank_acc baru ada sesudah
        // migrations/20261105_projection_type_bank.sql dijalankan. Selama
        // belum, keduanya DILEWATI - menyimpan dokumen proyeksi tetap
        // jalan, dua kolomnya saja yang kosong. Tanpa penjaga ini, kode
        // yang sudah ter-pull tapi migrasinya belum jalan akan membuat
        // tombol Save mati total.
        $punya_kolom_baru = $this->db->field_exists('doc_type', 'tbl_history_projection_det');
        // Nilai kolom harian ikut disalin - lihat peta_harian_proyeksi().
        // Kolomnya baru ada sesudah migrations/20261203b.
        $punya_harian = $this->db->field_exists('data_harian', 'tbl_history_projection_det');
        $tanggal      = $this->tanggal_kolom_proyeksi($from, $to);

        $batch = [];
        foreach ($rows as $r) {
            $batch[] = [
                'doc_number'     => $doc_number,
                'id_customer'    => $r['id_customer'],
                'customer'       => $r['customer'],
                'no_invoice'     => $r['no_invoice'],
                'inv_date'       => $r['inv_date'],
                'shipp'          => $r['shipp'],
                'type_so'        => $r['type_so'],
                // Type & Bank ikut DISALIN, bukan dibaca ulang waktu
                // dokumennya dibuka: isi tabel ini potret, dan rekening
                // tujuan sebuah invoice bisa diganti belakangan. Lihat
                // migrations/20261105_projection_type_bank.sql.
                'doc_type'       => isset($r['doc_type']) ? $r['doc_type'] : null,
                'bank_acc'       => isset($r['bank_acc']) ? $r['bank_acc'] : null,
                'duedate'        => $r['duedate'],
                'duedate_update' => $r['duedate_update'],
                'top'            => $r['top'],
                'curr'           => $r['curr'],
                'amount'            => $r['amount'],
                'rate'              => $r['rate'],
                'amount_idr'        => $r['amount_idr'],
                'tax_base'          => $r['tax_base'],
                'tax_vat'           => $r['tax_vat'],
                'total_invoice'     => $r['total_invoice'],
                'income_tax_23'     => $r['income_tax_23'],
                'collection_amount' => $r['collection_amount'],
                'data_harian'       => json_encode($this->peta_harian_proyeksi($r, $tanggal)),
            ];
        }
        if (!$punya_kolom_baru) {
            foreach ($batch as &$b) { unset($b['doc_type'], $b['bank_acc']); }
            unset($b);
        }
        if (!$punya_harian) {
            foreach ($batch as &$b) { unset($b['data_harian']); }
            unset($b);
        }
        $this->db->insert_batch('tbl_history_projection_det', $batch);
    }

    return $doc_number;
}


public function get_history_projection_list($from, $to)
{
    $hasil = $this->db->query("
        SELECT h.doc_number, h.periode_dari, h.periode_sampai, h.id_customer,
               h.created_by, h.created_at, h.type,
               COUNT(d.id)        AS total_invoice,
               -- Total Collection Amount, rumusnya sama dengan kolom tanggal di
               -- modal history (histNetAmount): amount_idr x collection / total
               -- invoice, supaya dokumen lama tetap keluar angka yang benar.
               SUM(CASE WHEN d.total_invoice <> 0
                        THEN d.amount_idr * d.collection_amount / d.total_invoice
                        ELSE d.amount_idr END) AS total_collection
        FROM tbl_history_projection_h h
        LEFT JOIN tbl_history_projection_det d ON d.doc_number = h.doc_number
        WHERE DATE(h.created_at) BETWEEN '$from' AND '$to'
        GROUP BY h.doc_number
        ORDER BY h.created_at DESC
    ");
    return $hasil->result_array();
}


/**
 * Buang satu dokumen proyeksi dari daftar; salinannya disimpan dulu ke
 * tabel _cancel.
 *
 * Salinannya TIDAK boleh "INSERT ... SELECT *". Tabel _cancel dibuat sekali
 * saja (CREATE TABLE IF NOT EXISTS ... LIKE ...), jadi kolom yang menyusul
 * ditambahkan ke tabel aslinya - doc_type, bank_acc, lalu data_harian -
 * tidak ikut ke sana. Begitu jumlah kolomnya beda, MySQL menolak SELURUH
 * perintahnya dengan error 1136 "Column count doesn't match value count";
 * INSERT IGNORE tidak menolong, karena yang salah perintahnya, bukan
 * barisnya. Dari situlah tombol Cancel berhenti di "Terjadi kesalahan saat
 * menghapus" - dan karena INSERT-nya mentok duluan, dokumennya sendiri
 * memang tidak ikut terhapus.
 *
 * Sekarang kolomnya disebut satu per satu, sebatas yang ada DI KEDUA tabel,
 * dan hapusnya baru dikerjakan kalau salinannya betul-betul lengkap -
 * semuanya dalam satu transaksi. Struktur _cancel yang ketinggalan
 * dirapikan lewat migrate 20261203c_history_projection_cancel_kolom.sql;
 * sebelum migrate itu jalan pun tombolnya sudah hidup, cuma kolom barunya
 * belum ikut tersalin ke arsip.
 */
public function cancel_history_projection_report($doc_number)
{
    $doc_esc = $this->db->escape_str($doc_number);

    /* Dibuat sekali kalau memang belum ada. DDL di MySQL meng-commit
       diam-diam, jadi ini harus beres SEBELUM transaksinya dibuka. */
    $this->db->query("CREATE TABLE IF NOT EXISTS tbl_history_projection_h_cancel   LIKE tbl_history_projection_h");
    $this->db->query("CREATE TABLE IF NOT EXISTS tbl_history_projection_det_cancel LIKE tbl_history_projection_det");

    /* db_debug mati = query() balasnya FALSE, bukan objek hasil. */
    $q   = $this->db->query("SELECT COUNT(*) AS n FROM tbl_history_projection_h
                              WHERE doc_number = '$doc_esc'");
    $ada = $q ? $q->row_array() : array();
    if (empty($ada['n'])) { return FALSE; }

    $this->db->trans_begin();

    $tersalin = $this->salin_history_projection(
                    'tbl_history_projection_h', 'tbl_history_projection_h_cancel', $doc_esc)
             && $this->salin_history_projection(
                    'tbl_history_projection_det', 'tbl_history_projection_det_cancel', $doc_esc);

    if (!$tersalin) { $this->db->trans_rollback(); return FALSE; }

    $this->db->query("DELETE FROM tbl_history_projection_det WHERE doc_number = '$doc_esc'");
    $this->db->query("DELETE FROM tbl_history_projection_h   WHERE doc_number = '$doc_esc'");

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return FALSE;
    }

    $this->db->trans_commit();
    return TRUE;
}

/**
 * Salin baris satu dokumen ke tabel arsipnya, kolom per kolom.
 *
 * Kolom `id` sengaja tidak ikut - arsipnya punya nomor urut sendiri.
 * Hasilnya dihitung ulang: kalau yang masuk kurang dari yang diminta
 * (INSERT IGNORE menelan baris yang bentrok kunci unik, mis. nomor dokumen
 * lama yang dulu sempat terpakai ulang), arsipnya tidak lengkap - jadi
 * dilaporkan gagal, biar dokumennya dibiarkan apa adanya daripada hilang
 * tanpa salinan.
 */
private function salin_history_projection($asal, $arsip, $doc_esc)
{
    $kolom = array_values(array_diff(
        array_intersect($this->db->list_fields($asal), $this->db->list_fields($arsip)),
        array('id')
    ));
    if (empty($kolom)) { return FALSE; }

    $q = $this->db->query("SELECT COUNT(*) AS n FROM $asal WHERE doc_number = '$doc_esc'");
    if (!$q) { return FALSE; }
    $baris = $q->row_array();
    $n = (int) (isset($baris['n']) ? $baris['n'] : 0);
    if ($n === 0) { return TRUE; }

    $daftar = '`' . implode('`, `', $kolom) . '`';
    $ok = $this->db->query("
        INSERT IGNORE INTO $arsip ($daftar)
        SELECT $daftar FROM $asal WHERE doc_number = '$doc_esc'
    ");

    return $ok && (int) $this->db->affected_rows() === $n;
}

public function get_history_projection_detail($doc_number)
{
    $doc_number = $this->db->escape_str($doc_number);

    $header = $this->db->get_where('tbl_history_projection_h', ['doc_number' => $doc_number])->row_array();
    $detail = $this->db->get_where('tbl_history_projection_det', ['doc_number' => $doc_number])->result_array();

    // Type & Bank yang di potretnya masih kosong atau '-' ditambal dari
    // tabel dokumennya SEKARANG - persis seperti yang sudah lama dilakukan
    // layar Realization, lewat satu pintu yang sama.
    //
    // Yang PERNAH terisi tidak disentuh: itu rekening yang benar-benar
    // tercantum waktu dokumennya disimpan, dan potret memang tidak boleh
    // berubah sendiri. Hasil tambalan ini juga sengaja tidak ditulis balik
    // ke tabelnya - cuma dipakai untuk menampilkan.
    //
    // Lewat sini modal Detail, unduhan Excel, dan cetakan PDF ikut terbaca
    // sama - ketiganya memanggil fungsi ini.
    $belum = array();
    foreach ($detail as $d) {
        $jenis_kosong = $this->bank_belum_terisi(isset($d['doc_type']) ? $d['doc_type'] : '');
        $bank_kosong  = $this->bank_belum_terisi(isset($d['bank_acc']) ? $d['bank_acc'] : '');
        if ($jenis_kosong || $bank_kosong) { $belum[] = $d['no_invoice']; }
    }
    if ($belum) {
        $petaBank = $this->peta_bank_invoice(array_values(array_unique($belum)));
        foreach ($detail as &$d) {
            list($jenis, $bank) = $this->jenis_bank_baris($petaBank, $d['no_invoice']);
            if ($this->bank_belum_terisi(isset($d['doc_type']) ? $d['doc_type'] : '')) { $d['doc_type'] = $jenis; }
            if ($this->bank_belum_terisi(isset($d['bank_acc']) ? $d['bank_acc'] : '')) { $d['bank_acc'] = $bank; }
        }
        unset($d);
    }

    return ['header' => $header, 'detail' => $detail];
}



/* =====================================================================
 * AR COLLECTION REALIZATION & VARIANCE REPORT
 *
 * Membandingkan satu DOKUMEN PROYEKSI yang sudah tersimpan
 * (tbl_history_projection_h/_det, nomornya PR/MMYY/NNNNN) dengan alokasi
 * yang benar-benar terjadi di periode dokumen itu.
 *
 * Acuannya sengaja dokumen, bukan rentang tanggal bebas: angka proyeksinya
 * tidak ikut berubah kalau invoicenya diedit belakangan, jadi laporan yang
 * sama dibuka bulan depan tetap mengeluarkan angka yang sama.
 *
 * Yang dikembalikan mengikuti lembar kerja tim AR:
 *   header     - kepala dokumen proyeksinya
 *   proyeksi   - isi tbl_history_projection_det apa adanya
 *   realisasi  - satu baris per baris alokasi yang punya no_ref
 *   invoice    - gabungan keduanya, satu baris per nomor invoice
 *   ringkas    - indikator kinerja + rekap per buyer
 * ================================================================== */

/**
 * Jenis baris potongan di alokasi, dikenali dari COA-nya.
 *
 * PPh 23, komisi, biaya bank, dan pembulatan TIDAK punya kolom sendiri di
 * tbl_alokasi_detail. Masing-masing baris tersendiri TANPA no_ref, dan
 * satu-satunya penanda jenisnya nomor COA-nya:
 *
 *   1.52.02  PAJAK DIBAYAR DIMUKA PPH PASAL 23
 *   6.14.03  BEBAN KOMISI PENJUALAN
 *   8.51.xx  BEBAN ADMINISTRASI BANK / PROVISI BANK / ADMINISTRASI REKENING
 *   lainnya  pembulatan, selisih kurs, beban lain-lain, dst -> Others
 */
private function jenis_potongan_alokasi($coa)
{
    $coa = trim((string) $coa);
    if ($coa === '1.52.02')          { return 'pph23'; }
    if ($coa === '6.14.03')          { return 'komisi'; }
    if (strpos($coa, '8.51.') === 0) { return 'bank'; }
    return 'lain';
}

/**
 * Baris realisasi: satu baris per baris alokasi yang menunjuk ke dokumen
 * (no_ref terisi), lengkap dengan kolom potongannya.
 *
 * Potongan tadi ditempelkan kembali ke baris dokumen begini:
 *
 *   - PPh 23 dihitung dari MASING-MASING INVOICEnya: bagian non-PPN dari
 *     nilai yang dialokasikan, dikali persentase PPh invoice itu - rumus
 *     yang sama persis dengan sisi proyeksi, jadi kolom variancenya benar-
 *     benar membandingkan rencana dengan kenyataan.
 *
 *     Jurnalnya tetap jadi ATAP: kalau baris 1.52.02 di alokasinya lebih
 *     kecil dari jumlah PPh invoicenya, semua baris diturunkan sebanding -
 *     laporan tidak boleh mengaku memotong PPh yang tidak pernah dipotong.
 *     Sebaliknya kalau baris 1.52.02nya LEBIH besar, kelebihannya pindah ke
 *     kolom Others, bukan ditambahkan ke PPh: potongan yang kebetulan
 *     dibukukan ke COA PPh belum tentu PPh. Kelebihan itu TETAP mengurangi
 *     angka realisasinya - uangnya memang tidak diterima - jadi kolom
 *     variancenya tidak berubah sama sekali, cuma kolomnya yang betul.
 *     Pembagiannya setimbang dengan PPh, karena tidak ada keterangan
 *     kelebihan itu jatuh ke invoice yang mana.
 *
 *     Invoice yang tidak punya baris potongan sama sekali - debit note,
 *     saldo awal - tidak bisa dihitung begini. Kalau SELURUH dokumen di satu
 *     alokasi begitu, pembagiannya balik ke cara lama: menurut besar nilai
 *     barisnya.
 *   - Komisi, biaya bank, dan Others ditempel ke baris dokumen TERAKHIR.
 *     Ketiganya biaya per transaksi bank, bukan per invoice, dan lembar
 *     contoh dari tim AR menaruhnya persis begitu.
 *
 * Tandanya dibalik: di tabelnya potongan tersimpan minus, di laporan
 * ditulis positif karena kolomnya memang kolom "dikurangi".
 *
 * Alokasi maupun baris yang berstatus CANCEL tidak ikut sama sekali.
 */
/**
 * Nomor dokumen mana saja yang ternyata PELUNASAN UANG MUKA - Proforma
 * Invoice bertipe DP/CBD, MILIK CUSTOMER ITU SENDIRI, dan tidak CANCEL.
 *
 * Nomor saja TIDAK CUKUP untuk mengenali dokumen. Seri nomor proforma dan
 * seri nomor invoice jalan sendiri-sendiri, jadi satu nomor bisa dipakai
 * dua dokumen yang sama sekali tidak berhubungan: 0001/E/NAG/1026 adalah
 * proforma GREAT GIANT senilai 43.635,04 yang sudah CANCEL, SEKALIGUS
 * invoice KANMAX senilai 3.771,36 yang sah. Mencocokkan nomornya saja
 * membuang penagihan betulan dari realisasi - itu yang bikin tarikan
 * bulanan kehilangan baris yang masih ada di tarikan mingguan.
 *
 * Makanya yang dicocokkan bukan cuma nomor:
 *   - customernya harus sama dengan customer alokasinya,
 *   - proforma yang CANCEL tidak melunasi apa pun, dan
 *   - tipenya harus DP/CBD; 'PI' / 'PI NON SO' itu draf invoice biasa.
 *
 * Tipenya dibaca dengan aturan yang sama dengan Model_nag::_sql_tipe_pi():
 * kolom type_pi kalau memang ada isinya, kalau tidak dari ruas kedua
 * nomornya (C = CBD, D = DP). Kolomnya yang menang, karena ada CBD yang
 * nomornya tidak berruas C - mis. 0014/E/NAG/1026.
 *
 * Kuncinya 'customer|nomor', bukan nomornya saja.
 */
private function nomor_pi_uang_muka(array $no_ref)
{
    if (empty($no_ref) || !$this->db->table_exists('tbl_invoice_proforma')) {
        return array();
    }

    $dari_nomor = "CASE SUBSTRING_INDEX(SUBSTRING_INDEX(no_proforma_invoice, '/', 2), '/', -1)"
        . " WHEN 'C' THEN 'CBD' WHEN 'D' THEN 'DP' ELSE 'PI' END";
    // Kolom type_pi baru ada sesudah migrasinya - sebelum itu bentuk
    // nomornya yang dipakai.
    $tipe = in_array('type_pi', $this->db->list_fields('tbl_invoice_proforma'))
        ? "IFNULL(NULLIF(type_pi, ''), $dari_nomor)" : $dari_nomor;

    $esc = array_map(function ($v) { return "'" . $this->db->escape_str($v) . "'"; }, $no_ref);
    $hasil = $this->db->query("
        SELECT id_customer, no_proforma_invoice FROM tbl_invoice_proforma
         WHERE no_proforma_invoice IN (" . implode(',', $esc) . ")
           AND IFNULL(status, '') <> 'CANCEL'
           AND $tipe IN ('DP', 'CBD')
    ")->result_array();

    $peta = array();
    foreach ($hasil as $r) {
        $peta[trim((string) $r['id_customer']) . '|'
            . trim((string) $r['no_proforma_invoice'])] = true;
    }
    return $peta;
}

/**
 * Nomor dokumen mana saja yang ternyata INVOICE TERBIT milik customer itu -
 * dokumen yang memang pernah ditagihkan.
 *
 * Ini pengaman di depan kedua penanda uang muka. Uang muka tidak pernah
 * punya nomor invoice terbit, jadi kalau dokumennya invoice betulan milik
 * customer itu, pelunasannya pasti AR collection - jangan dibuang hanya
 * karena nomornya bertabrakan dengan nomor proforma orang lain, atau
 * karena jurnalnya kebetulan menyentuh COA uang muka.
 *
 * Kuncinya 'customer|nomor', sama dengan nomor_pi_uang_muka().
 */
private function nomor_invoice_terbit(array $no_ref)
{
    if (empty($no_ref) || !$this->db->table_exists('tbl_book_invoice')) {
        return array();
    }

    $esc = array_map(function ($v) { return "'" . $this->db->escape_str($v) . "'"; }, $no_ref);
    $hasil = $this->db->query("
        SELECT id_customer, no_invoice FROM tbl_book_invoice
         WHERE no_invoice IN (" . implode(',', $esc) . ")
           AND IFNULL(status, '') <> 'CANCEL'
      GROUP BY id_customer, no_invoice
    ")->result_array();

    $peta = array();
    foreach ($hasil as $r) {
        $peta[trim((string) $r['id_customer']) . '|' . trim((string) $r['no_invoice'])] = true;
    }
    return $peta;
}

/**
 * COA uang muka penjualan (DP/CBD) menurut master COA - penandanya sama
 * dengan yang dipakai laporan Sub Ledger Uang Muka.
 */
private function coa_uang_muka_set()
{
    if (!$this->db->table_exists('mastercoa_v2')) { return array(); }

    $hasil = $this->db->query("
        SELECT no_coa FROM mastercoa_v2
         WHERE IFNULL(inv_type, '') LIKE '%DP/CBD%'
      GROUP BY no_coa
    ")->result_array();

    $peta = array();
    foreach ($hasil as $r) { $peta[trim((string) $r['no_coa'])] = true; }
    return $peta;
}

/**
 * Baris alokasi yang isinya pelunasan UANG MUKA, bukan penagihan piutang.
 *
 * Uang muka belum jadi pendapatan dan belum pernah ada tagihannya, jadi
 * tidak boleh ikut dihitung sebagai AR collection. Dua penandanya dipakai
 * dua-duanya supaya tidak ada yang lolos:
 *   - dokumen yang dilunasi Proforma Invoice DP/CBD milik customer itu, atau
 *   - barisnya dibukukan ke COA uang muka (DP/CBD).
 *
 * Satu pengaman di depan keduanya: kalau nomornya ternyata invoice terbit
 * milik customer itu, barisnya penagihan piutang - titik. Penanda mana pun
 * tidak boleh membuang invoice yang sah.
 */
private function baris_uang_muka(array $r, array $pi, array $coa_um, array $inv = array())
{
    $ref   = trim((string) $r['no_ref']);
    $kunci = trim((string) $r['id_customer']) . '|' . $ref;

    if ($ref !== '' && isset($inv[$kunci])) { return false; }
    if ($ref !== '' && isset($pi[$kunci]))  { return true; }
    return isset($coa_um[trim((string) $r['coa'])]);
}

public function realisasi_alokasi($dari, $sampai, $id_customer = 'All')
{
    $dari   = $this->db->escape_str($dari);
    $sampai = $this->db->escape_str($sampai);

    $saring = '';
    if ($id_customer !== '' && strtolower((string) $id_customer) !== 'all') {
        $saring = " AND a.customer = '" . $this->db->escape_str($id_customer) . "' ";
    }

    // Alokasi yang sumbernya jurnal memorial (GM/...) bukan uang masuk:
    // tidak ada bank yang menerima apa pun di situ, jadi tidak boleh ikut
    // dihitung sebagai AR collection. Yang dihitung cuma yang betul-betul
    // ada penerimaannya - BM/..., BBM/..., dan sejenisnya.
    $hasil = $this->db->query("
        SELECT a.no_alk, a.tgl_alk, a.customer AS id_customer,
               IFNULL(c.supplier, a.customer) AS customer,
               a.doc_number, IFNULL(d.nama_bank, '-') AS bank,
               IFNULL(a.account, '-') AS account, a.curr,
               IF(IFNULL(a.rate, 0) = 0, 1, a.rate) AS rate,
               a.amount AS alk_amount, IFNULL(a.sisa, 0) AS alk_sisa,
               b.id AS id_detail, b.coa, b.no_ref, b.ref_date, b.due_date,
               b.total, b.amount, b.keterangan, a.status,
               DATE_FORMAT(e.tanggal_input, '%Y-%m-%d') AS create_date, e.nama AS create_by
          FROM tbl_alokasi AS a
          INNER JOIN tbl_alokasi_detail AS b ON b.no_alk = a.no_alk
          LEFT JOIN mastersupplier AS c ON c.Id_Supplier = a.customer
          LEFT JOIN masterbank AS d ON d.id = a.bank
          LEFT JOIN (SELECT * FROM tbl_log GROUP BY doc_number) AS e ON e.doc_number = a.no_alk
         WHERE a.tgl_alk BETWEEN '$dari' AND '$sampai'
           AND IFNULL(a.status, '') <> 'CANCEL'
           AND IFNULL(b.status, '') <> 'CANCEL'
           AND TRIM(IFNULL(a.doc_number, '')) NOT LIKE 'GM/%'
           $saring
         ORDER BY a.no_alk, b.id
    ");

    // Dikelompokkan per nomor alokasi dulu - potongannya baru bisa dibagi
    // kalau seluruh baris satu alokasi sudah di tangan.
    $semua = $hasil->result_array();

    // Penanda pelunasan uang muka disiapkan sekali untuk seluruh periodenya,
    // bukan per baris - dua query, bukan dua query per alokasi.
    $refs = array();
    foreach ($semua as $r) {
        $ref = trim((string) $r['no_ref']);
        if ($ref !== '' && $ref !== '-') { $refs[$ref] = true; }
    }
    $pi     = $this->nomor_pi_uang_muka(array_keys($refs));
    $coa_um = $this->coa_uang_muka_set();
    $inv    = $this->nomor_invoice_terbit(array_keys($refs));

    $per_alokasi = array();
    $no_invoices = array();
    foreach ($semua as $r) {
        $per_alokasi[$r['no_alk']][] = $r;
        $ref = trim((string) $r['no_ref']);
        if ($ref !== '' && $ref !== '-' && !$this->baris_uang_muka($r, $pi, $coa_um, $inv)) {
            $no_invoices[$ref] = true;
        }
    }

    // Satu query untuk seluruh periodenya, bukan per alokasi.
    $peta_pph = $this->peta_pph_invoice(array_keys($no_invoices));

    $baris = array();
    foreach ($per_alokasi as $no_alk => $isi) {
        $dokumen = array();
        $potong  = array('pph23' => 0, 'komisi' => 0, 'bank' => 0, 'lain' => 0);

        foreach ($isi as $r) {
            $ref = trim((string) $r['no_ref']);
            if ($ref !== '' && $ref !== '-') {
                // Pelunasan uang muka tidak ikut jadi baris realisasi.
                //
                // Barisnya SENGAJA tetap ada di $isi: pemeriksaan $utuh di
                // bawah membandingkan jumlah SELURUH baris alokasi dengan
                // nilai alokasi yang terpakai. Kalau barisnya dibuang dari
                // situ juga, alokasi campuran (sebagian uang muka, sebagian
                // invoice) akan dianggap tidak utuh dan pembagian PPh-nya
                // balik ke cara lama padahal tidak ada yang salah.
                if ($this->baris_uang_muka($r, $pi, $coa_um, $inv)) { continue; }
                $dokumen[] = $r;
            } else {
                // Minus di tabelnya berarti dipotong; dibalik supaya kolom
                // potongannya terbaca positif.
                $potong[$this->jenis_potongan_alokasi($r['coa'])] += -(float) $r['amount'];
            }
        }

        if (!$dokumen) { continue; }

        $jml_dokumen = 0;
        foreach ($dokumen as $r) { $jml_dokumen += (float) $r['amount']; }

        // PPh 23 tiap baris menurut invoicenya sendiri.
        $wajar     = array();
        $jml_wajar = 0;
        foreach ($dokumen as $i => $r) {
            $w = $this->pph_wajar_baris($peta_pph, trim((string) $r['no_ref']), (float) $r['amount']);
            $wajar[$i] = ($w === null) ? 0 : $w;
            $jml_wajar += $wajar[$i];
        }

        // Baris dokumen dan baris potongannya harus satu satuan dengan
        // alokasinya. Ada segelintir alokasi yang nilai dokumennya tersimpan
        // dalam mata uang INVOICE sementara potongannya dalam mata uang
        // alokasi - di situ PPh invoice dan potongan jurnalnya tidak bisa
        // dibandingkan sama sekali, jadi pembagiannya balik ke cara lama.
        $jml_semua = 0;
        foreach ($isi as $r) { $jml_semua += (float) $r['amount']; }
        $utuh = abs($jml_semua - ((float) $isi[0]['alk_amount'] - (float) $isi[0]['alk_sisa'])) <= 1;

        // Tidak satu pun invoicenya bisa dihitung - pakai cara lama.
        $pakai_wajar = ($jml_wajar != 0 && $utuh);
        if (!$pakai_wajar) {
            foreach ($dokumen as $i => $r) { $wajar[$i] = (float) $r['amount']; }
            $jml_wajar = $jml_dokumen;
        }

        // Jurnalnya jadi atap, bukan sumber pembagiannya.
        $atap     = $potong['pph23'];
        $turunkan = (!$pakai_wajar || $atap < $jml_wajar);
        $sisa_pph = $turunkan ? $atap : $jml_wajar;
        $lebih    = $turunkan ? 0 : ($atap - $jml_wajar);
        $akhir    = count($dokumen) - 1;

        // Selisih seiprit antara jurnal dan hitungan invoicenya cuma beda
        // pembulatan - itu tetap PPh, bukan potongan lain. Batasnya dibuat
        // sebanding dengan potongannya supaya ikut masuk akal di mata uang
        // mana pun; yang betul-betul salah COA jauh di atas batas ini.
        if ($lebih > 0 && $lebih <= abs($atap) * 0.001) {
            $sisa_pph += $lebih;
            $lebih = 0;
        }
        $sisa_lebih = $lebih;

        foreach ($dokumen as $i => $r) {
            $kurs  = (float) $r['rate'];
            $nilai = (float) $r['amount'];

            // Baris terakhir mengambil sisanya supaya jumlahnya tidak meleset
            // karena pembulatan.
            if ($i === $akhir || $jml_wajar == 0) {
                $pph = $sisa_pph;
            } elseif ($turunkan) {
                $pph = round($atap * $wajar[$i] / $jml_wajar, 2);
            } else {
                $pph = $wajar[$i];
            }
            $sisa_pph -= $pph;

            // Bagian kelebihan potongan COA PPh untuk baris ini.
            if ($i === $akhir || $jml_wajar == 0) {
                $bagi_lebih = $sisa_lebih;
            } else {
                $bagi_lebih = round($lebih * $wajar[$i] / $jml_wajar, 2);
            }
            $sisa_lebih -= $bagi_lebih;

            $ekor   = ($i === $akhir);
            $komisi = $ekor ? $potong['komisi'] : 0;
            $adm    = $ekor ? $potong['bank']   : 0;
            // Kelebihan tadi nebeng di kolom Others - uang yang diterima
            // tetap pas dengan bank masuk, kolomnya saja yang dibetulkan.
            $lain   = ($ekor ? $potong['lain'] : 0) + $bagi_lebih;

            // Potongannya tersimpan dalam mata uang alokasinya, jadi ikut
            // dikalikan kurs yang sama dengan nilai barisnya.
            $eqv        = $nilai * $kurs;
            $pph_idr    = $pph * $kurs;
            $komisi_idr = $komisi * $kurs;
            $adm_idr    = $adm * $kurs;
            $lain_idr   = $lain * $kurs;

            $baris[] = array(
                'no_alk'      => $no_alk,
                'tgl_alk'     => $r['tgl_alk'],
                'id_customer' => $r['id_customer'],
                'customer'    => $r['customer'],
                'doc_number'  => $r['doc_number'],
                'bank'        => $r['bank'],
                'account'     => $r['account'],
                'curr'        => $r['curr'],
                'no_ref'      => trim((string) $r['no_ref']),
                'ref_date'    => $r['ref_date'],
                'due_date'    => $r['due_date'],
                'total'       => (float) $r['total'],
                'rate'        => $kurs,
                // Dihitung dari kursnya, bukan kolom eqp_idr barisnya: baris DN
                // menyimpan kolom itu dalam mata uang alokasi, tanpa dikali kurs.
                'eqp_idr'     => (float) $r['total'] * $kurs,
                'amount'      => $nilai,
                'amount_idr'  => $eqv,
                'income_tax_23' => $pph_idr,
                'comission'     => $komisi_idr,
                'bank_adm'      => $adm_idr,
                'others'        => $lain_idr,
                // Yang benar-benar diterima tunai dari baris ini.
                'collection_amount' => $eqv - $pph_idr - $komisi_idr - $adm_idr - $lain_idr,
                // Dua ini yang dipakai sisi realisasi di lembar utama: PPh
                // ikut dipotong (proyeksinya juga sudah dipotong PPh),
                // sedangkan biaya bank & komisi tidak - persis rumus tim AR.
                // Kelebihan potongan di COA PPh ikut dipotong juga: itu uang
                // yang memang tidak diterima, bukan ongkos bank.
                'ocy'         => $nilai - $pph - $bagi_lebih,
                'idr'         => $eqv - $pph_idr - ($bagi_lebih * $kurs),
                'keterangan'  => $r['keterangan'],
                'create_date' => $r['create_date'],
                'create_by'   => $r['create_by'],
                'status'      => $r['status'],
            );
        }
    }

    return $baris;
}

/**
 * Penjelasan selisih yang diketik tim AR, per dokumen proyeksi.
 *
 * Kolomnya memang tidak berumus di lembar contoh - isinya diketik tangan -
 * jadi di sini disimpan sendiri, dikunci ke nomor dokumen + nomor invoice.
 */
public function variance_explanation($doc_number)
{
    if (!$this->db->table_exists('tbl_realization_variance')) { return array(); }

    $doc_number = $this->db->escape_str($doc_number);
    $hasil = $this->db->query("
        SELECT no_invoice, explanation FROM tbl_realization_variance
         WHERE doc_number = '$doc_number'
    ");

    $peta = array();
    foreach ($hasil->result_array() as $r) {
        $peta[$r['no_invoice']] = $r['explanation'];
    }
    return $peta;
}

public function simpan_variance_explanation($doc_number, $no_invoice, $penjelasan, $oleh)
{
    if (!$this->db->table_exists('tbl_realization_variance')) { return false; }

    $ada = $this->db->get_where('tbl_realization_variance', array(
        'doc_number' => $doc_number, 'no_invoice' => $no_invoice,
    ))->row_array();

    $data = array(
        'doc_number'  => $doc_number,
        'no_invoice'  => $no_invoice,
        'explanation' => $penjelasan,
        'updated_by'  => $oleh,
        'updated_at'  => date('Y-m-d H:i:s'),
    );

    if ($ada) {
        $this->db->where('id', $ada['id'])->update('tbl_realization_variance', $data);
    } else {
        $this->db->insert('tbl_realization_variance', $data);
    }
    return true;
}

/**
 * Laporan utuhnya. Semua kolom hasil dihitung di sini, bukan di layar,
 * supaya layar dan unduhannya tidak mungkin berbeda angka.
 */
public function realization_report($doc_number)
{
    $kosong = array('header' => null, 'proyeksi' => array(), 'realisasi' => array(),
                    'invoice' => array(), 'ringkas' => array());

    $header = $this->db->get_where('tbl_history_projection_h',
        array('doc_number' => $doc_number))->row_array();
    if (!$header) { return $kosong; }

    $doc_esc  = $this->db->escape_str($doc_number);
    $proyeksi = $this->db->query("
        SELECT * FROM tbl_history_projection_det
         WHERE doc_number = '$doc_esc' ORDER BY id
    ")->result_array();

    $realisasi = $this->realisasi_alokasi(
        $header['periode_dari'], $header['periode_sampai'], $header['id_customer']);

    $penjelasan = $this->variance_explanation($doc_number);

    // ---- sisi proyeksi, dikumpulkan per nomor invoice -------------------
    $inv = array();
    foreach ($proyeksi as $p) {
        $no = trim((string) $p['no_invoice']);
        if ($no === '') { continue; }
        if (!isset($inv[$no])) { $inv[$no] = $this->baris_invoice_kosong($no); }

        $inv[$no]['customer']  = $p['customer'];
        $inv[$no]['inv_date']  = $p['inv_date'];
        $inv[$no]['due_date']  = $p['duedate'];
        $inv[$no]['curr']      = $p['curr'];
        // Dari POTRETnya, bukan dibaca ulang - sama seperti nilai & kursnya.
        // Kosong di sini berarti dokumennya dibuat sebelum kolomnya ada;
        // yang begitu ditambal di bawah, sesudah kedua sisi terkumpul.
        $inv[$no]['doc_type']  = isset($p['doc_type']) ? (string) $p['doc_type'] : '';
        $inv[$no]['bank_acc']  = isset($p['bank_acc']) ? (string) $p['bank_acc'] : '';
        $inv[$no]['proj_date'] = (!empty($p['duedate_update']) && $p['duedate_update'] !== '0000-00-00')
            ? $p['duedate_update'] : '';
        $inv[$no]['proj_rate'] = (float) $p['rate'];
        $inv[$no]['proj_idr'] += (float) $p['collection_amount'];
    }

    // ---- sisi realisasi -------------------------------------------------
    // Kursnya ikut MASING-MASING alokasi, bukan kurs alokasi pertama: satu
    // invoice bisa dilunasi beberapa kali dengan kurs berbeda. Yang dipajang
    // di kolom Rate jadi kurs rata-rata tertimbangnya - hasil baginya pas
    // dengan Amount Eqv Idr-nya.
    foreach ($realisasi as $r) {
        $no = $r['no_ref'];
        if ($no === '' || $no === '-') { continue; }
        if (!isset($inv[$no])) {
            $inv[$no] = $this->baris_invoice_kosong($no);
            $inv[$no]['customer'] = $r['customer'];
            $inv[$no]['inv_date'] = $r['ref_date'];
            $inv[$no]['due_date'] = $r['due_date'];
            $inv[$no]['curr']     = $r['curr'];
        }

        $inv[$no]['real_ocy'] += $r['ocy'];
        $inv[$no]['real_idr'] += $r['idr'];
        // Tanggal realisasinya tanggal alokasi TERAKHIR - saat tagihan itu
        // selesai tertagih, bukan saat cicilan pertamanya masuk.
        if ($inv[$no]['real_date'] === '' || $r['tgl_alk'] > $inv[$no]['real_date']) {
            $inv[$no]['real_date'] = $r['tgl_alk'];
        }
    }

    // ---- Type & Bank yang belum terisi ----------------------------------
    // Dua golongan jatuh ke sini: invoice yang alokasinya ada tapi tidak
    // ikut terjaring dokumen proyeksinya (Unplanned Collection), dan
    // dokumen lama yang dibuat sebelum kedua kolom ini ada. Dua-duanya
    // dibacakan dari tabel dokumennya SEKARANG - itu satu-satunya sumber
    // yang tersedia, dan sengaja tidak ditulis balik ke potretnya.
    $belum = array();
    foreach ($inv as $no => $b) {
        if ($this->bank_belum_terisi($b['doc_type'])
         || $this->bank_belum_terisi($b['bank_acc'])) { $belum[] = $no; }
    }
    if ($belum) {
        $petaBank = $this->peta_bank_invoice($belum);
        foreach ($belum as $no) {
            list($jenis, $bank) = $this->jenis_bank_baris($petaBank, $no);
            if ($this->bank_belum_terisi($inv[$no]['doc_type'])) { $inv[$no]['doc_type'] = $jenis; }
            if ($this->bank_belum_terisi($inv[$no]['bank_acc'])) { $inv[$no]['bank_acc'] = $bank; }
        }
    }

    // ---- kolom hasil & kolom selisih ------------------------------------
    $tgl_laporan = $header['periode_sampai'];
    foreach ($inv as $no => $b) {
        $b['proj_ocy']  = $b['proj_rate'] != 0 ? $b['proj_idr'] / $b['proj_rate'] : 0;
        $b['real_rate'] = $b['real_ocy'] != 0 ? $b['real_idr'] / $b['real_ocy'] : 0;

        $ada_realisasi = ($b['real_date'] !== '' && $b['real_ocy'] != 0);

        if ($b['proj_date'] === '' && $ada_realisasi) {
            $b['status'] = 'Unplanned Collection';
        } elseif (!$ada_realisasi) {
            $b['status'] = 'Not Collected';
        } elseif ($b['proj_ocy'] > 0 && $b['real_ocy'] < $b['proj_ocy'] - 0.01) {
            $b['status'] = 'Partially Collected';
        } else {
            $b['status'] = 'Collected';
        }

        $b['achievement'] = $b['proj_ocy'] > 0 ? $b['real_ocy'] / $b['proj_ocy'] : null;

        $b['date_variance'] = ($b['proj_date'] !== '' && $b['real_date'] !== '')
            ? $this->selisih_hari($b['proj_date'], $b['real_date']) : null;

        if ($b['real_date'] !== '' && $b['due_date']) {
            $b['days_past_due'] = $this->selisih_hari($b['due_date'], $b['real_date']);
        } elseif ($b['due_date'] && $b['due_date'] < $tgl_laporan) {
            $b['days_past_due'] = $this->selisih_hari($b['due_date'], $tgl_laporan);
        } else {
            $b['days_past_due'] = null;
        }

        // Selisih kurs dihitung atas nilai yang DIPROYEKSIKAN, jadi cuma ada
        // kalau dua-duanya ada. Sisanya selisih nilai murni.
        $b['fx_variance'] = ($b['proj_ocy'] != 0 && $b['real_ocy'] != 0)
            ? ($b['real_rate'] - $b['proj_rate']) * $b['proj_ocy'] : 0;
        $b['total_variance']   = $b['real_idr'] - $b['proj_idr'];
        $b['variance_excl_fx'] = $b['total_variance'] - $b['fx_variance'];

        $b['explanation'] = isset($penjelasan[$no]) ? $penjelasan[$no] : '';

        $inv[$no] = $b;
    }

    // Urutannya: nama buyer, lalu nomor invoice - sama dengan lembar tim AR.
    $daftar = array_values($inv);
    usort($daftar, function ($x, $y) {
        $c = strcasecmp((string) $x['customer'], (string) $y['customer']);
        return $c !== 0 ? $c : strcmp((string) $x['no_invoice'], (string) $y['no_invoice']);
    });

    return array(
        'header'    => $header,
        'proyeksi'  => $proyeksi,
        'realisasi' => $realisasi,
        'invoice'   => $daftar,
        'ringkas'   => $this->ringkas_realization($daftar, $tgl_laporan),
    );
}

private function baris_invoice_kosong($no_invoice)
{
    return array(
        'no_invoice' => $no_invoice, 'customer' => '', 'inv_date' => '',
        'due_date' => '', 'curr' => '', 'doc_type' => '', 'bank_acc' => '',
        'proj_date' => '', 'proj_ocy' => 0, 'proj_rate' => 0, 'proj_idr' => 0,
        'real_date' => '', 'real_ocy' => 0, 'real_rate' => 0, 'real_idr' => 0,
        'status' => '', 'achievement' => null, 'date_variance' => null,
        'days_past_due' => null, 'explanation' => '',
        'variance_excl_fx' => 0, 'fx_variance' => 0, 'total_variance' => 0,
    );
}

/** Selisih hari antara dua tanggal, dihitung lurus tanpa jam. */
private function selisih_hari($dari, $sampai)
{
    if (!$dari || !$sampai || $dari === '0000-00-00' || $sampai === '0000-00-00') {
        return null;
    }
    return (int) round((strtotime($sampai) - strtotime($dari)) / 86400);
}

/**
 * Executive Summary: indikator kinerja di atas, rekap per buyer di bawah.
 *
 * "Reconciliation Check" harus nol. Angka itu penjaga: kalau jumlah selisih
 * per invoice tidak sama dengan selisih totalnya, berarti ada baris yang
 * hilang atau terhitung dua kali.
 */
private function ringkas_realization($daftar, $tgl_laporan)
{
    $r = array(
        'periode'           => $tgl_laporan,
        'projected'         => 0, 'actual' => 0,
        'variance_excl_fx'  => 0, 'fx_variance' => 0, 'total_variance' => 0,
        'not_collected'     => 0, 'unplanned' => 0,
        'jml_not_collected' => 0, 'jml_partial' => 0,
    );

    $buyer = array();
    foreach ($daftar as $b) {
        $r['projected']        += $b['proj_idr'];
        $r['actual']           += $b['real_idr'];
        $r['variance_excl_fx'] += $b['variance_excl_fx'];
        $r['fx_variance']      += $b['fx_variance'];
        $r['total_variance']   += $b['total_variance'];

        if ($b['status'] === 'Not Collected') {
            $r['not_collected'] += $b['proj_idr'];
            $r['jml_not_collected']++;
        }
        if ($b['status'] === 'Unplanned Collection') { $r['unplanned'] += $b['real_idr']; }
        if ($b['status'] === 'Partially Collected')  { $r['jml_partial']++; }

        $nama = (string) $b['customer'];
        if (!isset($buyer[$nama])) {
            $buyer[$nama] = array('customer' => $nama, 'projected' => 0, 'actual' => 0);
        }
        $buyer[$nama]['projected'] += $b['proj_idr'];
        $buyer[$nama]['actual']    += $b['real_idr'];
    }

    $r['achievement']  = $r['projected'] != 0 ? $r['actual'] / $r['projected'] : null;
    $r['rekonsiliasi'] = $r['actual'] - $r['projected'] - $r['total_variance'];

    foreach ($buyer as $nama => $b) {
        $buyer[$nama]['variance']    = $b['actual'] - $b['projected'];
        $buyer[$nama]['achievement'] = $b['projected'] != 0 ? $b['actual'] / $b['projected'] : null;
    }
    $buyer = array_values($buyer);
    usort($buyer, function ($x, $y) {
        if ($x['projected'] == $y['projected']) {
            return ($y['actual'] < $x['actual']) ? -1 : (($y['actual'] > $x['actual']) ? 1 : 0);
        }
        return ($y['projected'] < $x['projected']) ? -1 : 1;
    });
    $r['buyer'] = $buyer;

    return $r;
}

}

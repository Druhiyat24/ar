var save_method; //for save method string
var table;
let dt_dari_book_inv
let dt_sampai_book_inv
let dt_dari
let dt_sampai
let dt_dari_so
let dt_sampai_so
let dt_dari_inv
let dt_sampai_inv
let dt_dari_inv_dd
let dt_sampai_inv_dd
let dt_dari_so_prof
let dt_sampai_so_prof
let dt_dari_prof_inv
let dt_sampai_prof_inv
let dt_dari_rtn_inv
let dt_sampai_rtn_inv
let dt_dari_rtn_sjbpb
let dt_sampai_rtn_sjbpb
let dt_dari_approv
let dt_sampai_approv
let dt_dari_invkwt
let dt_sampai_invkwt
let dt_dari_kwt
let dt_sampai_kwt
let dt_dari_alk
let dt_sampai_alk
let dt_dari_debnote
let dt_sampai_debnote
let dt_dari_memo
let dt_sampai_memo
let dt_dari_sj
let dt_sampai_sj
let dt_dari_doc
let dt_sampai_doc
var Toast
var base_url = '<?php echo base_url();?>';

//Load Date


$(document).ready(function () {
	$('input[name="cobacoba"]').on('apply.daterangepicker', function (ev, picker) {

		dt_dari_alk = picker.startDate.format('YYYY-MM-DD');
		dt_sampai_alk = picker.endDate.format('YYYY-MM-DD');

		dt_dari_invkwt = picker.startDate.format('YYYY-MM-DD');
		dt_sampai_invkwt = picker.endDate.format('YYYY-MM-DD');

		dt_dari_doc = picker.startDate.format('YYYY-MM-DD');
		dt_sampai_doc = picker.endDate.format('YYYY-MM-DD');
		//
		$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));

	});	
});

$(document).ready(function () {
	$('input[name="cobacoba3"]').on('apply.daterangepicker', function (ev, picker) {

		dt_dari_debnote = picker.startDate.format('YYYY-MM-DD');
		dt_sampai_debnote = picker.endDate.format('YYYY-MM-DD');
		//
		$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));

	});	
});


$(document).ready(function () {
	$('input[name="tgl_fil_memo"]').on('apply.daterangepicker', function (ev, picker) {

		dt_dari_memo = picker.startDate.format('YYYY-MM-DD');
		dt_sampai_memo = picker.endDate.format('YYYY-MM-DD');
		//
		$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));

	});	
});


//
//Cari TOP
$(document).ready(function () {

	// $("select").change(function () {
	// 	$(this).parent().parent().removeClass('has-error');
	// 	$(this).next().empty();
	// });
	//
	// TOP Create Invoice
	// Layar yang tidak punya tombolnya - mis. Proforma Invoice - memang
	// tidak perlu listenernya. Tanpa pemeriksaan ini querySelector()
	// mengembalikan null, .addEventListener melempar, dan seluruh
	// handler $(ready) sesudahnya ikut mati.
	var tombolTop = document.querySelector("#find_top");
	if (tombolTop) {
		tombolTop.addEventListener("click", function () { cari_top(); });
	}
});

//Cari Proforma TOP
$(document).ready(function () {		
	// TOP Proforma Invoice
	// Tombol ini sudah tidak ada sejak TOP dihilangkan dari layar
	// Proforma Invoice; dibiarkan supaya layar lain yang masih
	// memakainya tetap jalan.
	var tombolTopPi = document.querySelector("#prof_find_top");
	if (tombolTopPi) {
		tombolTopPi.addEventListener("click", function () { cari_prof_top(); });
	}
});

//Alert
$(document).ready(function () {		
	// Alert 
	Toast = Swal.mixin({
		toast: true,
		position: 'top-end',
		showConfirmButton: false,
		timer: 3000
	});
	//
	$('.swalDefaultError').click(function() {
		
	});	
});

function muncul_pesan() {
	Toast.fire({
		icon: 'error',
		title: 'Sory!!!, File Tidak Bisa di Update'
	})
}

function _buildFailedList(results) {
	var items = results.filter(function(r){ return !r.success; });
	if (!items.length) return '';
	var li = items.map(function(r){
		var label = r.no_doc || '(ID. #' + r.id + ')';
		var note  = r.reason === 'jurnal_kosong' ? ' <small style="color:#999">(jurnal kosong)</small>' : '';
		return '<li>' + label + note + '</li>';
	}).join('');
	return '<ul style="text-align:left;max-height:160px;overflow-y:auto;margin:6px 0 0;padding-left:20px;">' + li + '</ul>';
}

function message_validation(title){ 
	Toast.fire({
		icon: 'info',
		title: title
	})
}

// function get_kode_booking_invoice(kode) 
// {	
// 	$.ajax({
// 		url: "get_kode_book_invoice/" + kode,		
// 		type: "GET",
// 		dataType: "JSON",
// 		success: function (id) {

// 			$('[name="inv_book_number"]').val(id);

// 		},
// 		error: function (jqXHR, textStatus, errorThrown) {
// 			alert('Error get data from ajax');
// 		}
// 	});
// }

function modal_book_invoice() {	
	
	let shipp_book  = $('[name="shipp"]').val();	
	let doc_type    = $('[name="doc_type"]').val();	
	let doc_number  = $('[name="doc_number"]').val();	
	let val         = $('[name="val"]').val();
	let profit_center = $('[name="profit_center"]').val();

       	//Message Validation
       	if (profit_center == "") {
       		let title = "profit center is required!"
       		message_validation(title);		 
       		$("#profit_center").focus();			  
       		return false;
       	}

       	if (shipp_book == "") {
       		let title = "Shipp is required!"
       		message_validation(title);		 
       		$("#shipp").focus();			  
       		return false;
       	}

       	if (doc_type == "") {
       		let title = "Document type is required!"
       		message_validation(title);			
       		$("#doc_type").focus();			  
       		return false;
       	}

       	if (doc_number == "") {		
       		let title = "Document number is required!"
       		message_validation(title);		
       		$("#doc_number").focus();			  
       		return false;
       	}

       	if (val == "") {			
       		let title = "Value is required!"
       		message_validation(title);		
       		$("#val").focus();			  
       		return false;
       	}

       	$('#modal-add-booking-invoice').modal('show')	 	  

       	$idbook = $('[name="inv_book_number"]').val()
       	$idcust = $('[name="customer"]').val()
       	$idcustship = $('[name="customer_ship"]').val()
       	$typeshipp = $('[name="shipp"]').val()
       	$doc_type = $('[name="doc_type"]').val()
       	$doc_number = $('[name="doc_number"]').val()
       	$typevalue    = $('[name="val"]').val()
       	$typecomm = $('[name="type"]').val()
       	$mdl_pc = $('[name="profit_center"]').val()
       	$reff_number = $('[name="reff_number"]').val()
	//
	$('[name="id_inv"]').val($idbook);
	$('[name="id_cust"]').val($idcust);
	$('[name="id_cust_ship"]').val($idcustship);
	$('[name="type_shipp"]').val($typeshipp);
	$('[name="type_doc"]').val($doc_type);
	$('[name="type_doc_number"]').val($doc_number);
	$('[name="type_val"]').val($typevalue);
	$('[name="type_comm"]').val($typecomm)
	$('[name="mdl_pc"]').val($mdl_pc);	
	$('[name="reff_num"]').val($reff_number);		
}



function getType(id, shipp, status) {
	
    //Cek status shipp local	
    if (status != "DRAFT") { 
    	muncul_pesan();
    } else {
	//	
	$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	$.ajax({
		url: "getType/" + id,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			
			$('[name="id_book_inv"]').val(data.id);	
			$('[name="doc_number_mdl"]').val(data.doc_number);	
			$('[name="no_inv"]').val(data.no_invoice);
			$('[name="no_inv_hide"]').val(data.no_invoice);
			$('[name="amount"]').val(data.value);
			$('[name="type_mdl"]').val(data.id_type).trigger('change');
			$('[name="cust_mdl"]').val(data.id_customer).trigger('change');
			$('[name="cust_ship_mdl"]').val(data.id_customer_ship).trigger('change');
			$('[name="docum_type"]').val(data.doc_type).trigger('change');
			$('[name="pc_mdl"]').val(data.profit_center).trigger('change');
			$('[name="shipp_mdl"]').val(data.shipp);
			//
			$('#modal-update').modal('show'); // show bootstrap modal when complete loaded
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

}

// Buka modal Edit Billed To untuk invoice yang sudah diproses — khusus user berwenang
function editBilledToProcessed(id) {
	$.ajax({
		url: "getType/" + id,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			$('[name="id_book_inv_bt"]').val(data.id);
			$('[name="no_inv_bt"]').val(data.no_invoice);
			$('[name="cust_bt"]').val(data.id_customer).trigger('change');
			$('#modal-edit-billed-to').modal('show');
		},
		error: function () {
			alert('Error get data from ajax');
		}
	});
}

function handleUpdateBilledTo() {
	let formData = {
		id_book_inv_bt: $('[name="id_book_inv_bt"]').val(),
		no_inv_bt: $('[name="no_inv_bt"]').val(),
		cust_bt: $('[name="cust_bt"]').val()
	};

	Swal.fire({
		title: 'Ubah Billed To?',
		text: "Invoice ini sudah diproses. Yakin ingin mengubah Billed To-nya?",
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Ya, simpan!',
		cancelButtonText: 'Batal'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: "update_billed_to_processed/",
				type: 'POST',
				data: formData,
				dataType: 'json',
				success: function (response) {
					if (response.status === 'ok') {
						$('#modal-edit-billed-to').modal('hide');
						loadbookinvoice();
						Swal.fire('Tersimpan!', 'Billed To berhasil diperbarui.', 'success');
					} else {
						Swal.fire('Gagal!', response.message || 'Gagal menyimpan data.', 'error');
					}
				},
				error: function () {
					Swal.fire('Gagal!', 'Terjadi kesalahan saat mengirim data.', 'error');
				}
			});
		}
	});
}

function loadbookinvoice(){

	$('#table-booking-invoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var id_customer = $('#book_customer').val();
		var status = $('#book_status').val();

		$.ajax({
			url: "loadbookinvoice/" + from + "/" + to + "/" + id_customer + "/" + status + "/",		
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + (item.customer_ship || item.customer) + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.tanggal + "</td>";
					trHTML += '<td>' + item.type + "</td>";
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.value + "</td>";	

					if (item.status === 'DRAFT') {
						trHTML += '<td>' +
						'<button type="button" class="btn btn-sm btn-primary" onclick="getType(\'' + item.id + '\', \'' + item.shipp + '\', \'' + item.status + '\')">Update</button> ' +
						'<button type="button" class="btn btn-sm btn-danger" onclick="cancel_booking_invoice(\'' + item.id + '\', \'' + item.no_invoice + '\', \'' + item.status + '\')">Cancel</button>' +
						'</td>';
					} else if (typeof CAN_EDIT_PROCESSED_BILLED_TO !== 'undefined' && CAN_EDIT_PROCESSED_BILLED_TO) {
						trHTML += '<td><b><i>Already Processed</i></b><br>' +
						'<button type="button" class="btn btn-sm btn-warning mt-1" onclick="editBilledToProcessed(\'' + item.id + '\')">Edit Billed To</button>' +
						'</td>';
					} else {
						trHTML += '<td><b><i>Already Processed</i></b></td>';
					}

					trHTML += '</tr>';
				});

				// $.each(response, function (i, item) {
				// 	trHTML += '<tr>';					
				// 	trHTML += '<td>' + item.no_invoice + "</td>";
				// 	trHTML += '<td>' + item.customer + "</td>";			
				// 	trHTML += '<td>' + item.shipp + "</td>";				
				// 	trHTML += '<td>' + item.tanggal + "</td>";
				// 	trHTML += '<td>' + item.type + "</td>";
				// 	trHTML += '<td>' + item.status + "</td>";
				// 	trHTML += '<td>' + item.doc_type + "</td>";
				// 	trHTML += '<td>' + item.doc_number + "</td>";
				// 	trHTML += '<td>' + item.value + "</td>";	
				// 	trHTML += '<td><button type="button" class="btn btn-sm btn-primary swalDefaultError" href="javascript:void(0)" onclick="getType(\'' + item.id + '\',\'' + item.shipp + '\', \'' + item.status + '\')">Update</button> ' + '' + ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="cancel_booking_invoice(\'' + item.id + '\',\'' + item.no_invoice + '\',\'' + item.status + '\')">Cancel</button></td>';			

				// 	trHTML += '</tr>';
				// });

				$('#table-booking-invoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}

	function cancel_booking_invoice(id, no_invoice, status){ 

		let status_inv  = status;		
    //Status Post And Approved Tidak Bisa Di Cancel
    if (status_inv == "POST" || status_inv == "APPROVED") {
    	let title = "Invoice status POST dan APPROVED tidak bisa di cancel!"
    	message_validation(title);	    		  
    	return false;
    }

    $('#txt_cancel_book').val(no_invoice);
    $('#id_book_inv').val(id);
    $('#modal-cancel-book').modal('show');  

}

// ── Modal detail invoice (List Invoice) ─────────────────────────────────────
// Dibuka dengan mengklik nomor invoice di daftar. Bentuknya mengikuti modal
// detail Debit Note: ringkasan kepala, tabel baris SJ, rekap angka, lalu
// lampirannya - semuanya dari satu permintaan (arnag/inv_detail_json).
// Modal lama (#modal-inv-detail + cari_inv_detail) sengaja dibiarkan, masih
// dipakai layar lain seperti Kartu AR & Reverse.
var INV_DETAIL_ID = 0;
var INV_DETAIL_NAK = false;
var INV_DETAIL_LAMPIRAN = [];
var INV_DETAIL_SJ = [];        // PDF Surat Jalan (tautan program lain, bukan lampiran)
var INV_DETAIL_LOADER_HTML = '';

/**
 * Daftar uang muka yang memotong invoicenya, di modal detail.
 *
 * Invoice yang tidak memakai uang muka - dan invoice lama yang
 * pemakaiannya belum tercatat per dokumen - bagian ini disembunyikan
 * seluruhnya, bukan dipajang kosong.
 */
function inv_detail_uang_muka(daftar, curr) {
	daftar = daftar || [];
	var ada = daftar.length > 0;
	$('#inv-detail-judul-um').prop('hidden', !ada);
	$('#inv-detail-um-wrap').prop('hidden', !ada);
	if (!ada) {
		$('#inv-detail-um-tabel tbody, #inv-detail-um-tabel tfoot').empty();
		$('#inv-detail-jml-um').text('');
		return;
	}

	var jml = 0;
	var baris = daftar.map(function (r) {
		jml += inv_detail_nilai(r.amount);
		// Bagiannya cuma dua: DP kalau PI-nya memang ber-Down Payment,
		// selain itu Advance - sama dengan pembagian di Create Invoice.
		var bagian = String(r.bagian || '').toUpperCase() === 'DP'
			? 'Down Payment' : 'Advance';
		// Yang dipilih dari kotak bawah ditandai: nomornya bukan PI yang
		// SO-nya ikut ditagih invoice ini.
		var asal = String(r.sumber || 'PI').toUpperCase() === 'OTHER'
			? '<span class="inv-um-asal">OTHER</span>' : '';
		return '<tr>'
			+ '<td><span class="inv-utama">' + inv_detail_isi(r.no_proforma_invoice)
			+ '</span>' + asal + '</td>'
			+ '<td class="dn-tengah">' + bagian + '</td>'
			+ '<td class="dn-tengah">' + inv_detail_isi(r.curr) + '</td>'
			+ '<td class="dn-angka">' + inv_detail_angka(r.amount) + '</td>'
			+ '</tr>';
	}).join('');

	$('#inv-detail-um-tabel tbody').html(baris);
	$('#inv-detail-um-tabel tfoot').html('<tr><td colspan="3">Total'
		+ (curr ? ' (' + inv_list_teks(curr) + ')' : '') + '</td>'
		+ '<td class="dn-angka">' + inv_detail_angka(jml) + '</td></tr>');
	$('#inv-detail-jml-um').text('(' + daftar.length + ' advance'
		+ (daftar.length > 1 ? 's' : '') + ')');
}

function inv_detail_angka(nilai, desimal) {
	var n = parseFloat(String(nilai === undefined || nilai === null ? '' : nilai).replace(/,/g, ''));
	if (isNaN(n)) { return desimal === 0 ? '0' : (0).toFixed(desimal === undefined ? 2 : desimal); }
	return n.toLocaleString('en-US', {
		minimumFractionDigits: desimal === undefined ? 2 : desimal,
		maximumFractionDigits: desimal === undefined ? 2 : desimal
	});
}

function inv_detail_nilai(v) {
	var n = parseFloat(String(v === undefined || v === null ? '' : v).replace(/,/g, ''));
	return isNaN(n) ? 0 : n;
}

// Tanggal ditulis "18 Sep 2026" - lebih cepat terbaca daripada 2026-09-18,
// dan sama dengan yang tercetak di PDF invoice-nya.
function inv_detail_tgl(v) {
	var t = $.trim(String(v === null || v === undefined ? '' : v));
	if (t === '' || t.indexOf('0000') === 0) { return ''; }
	var p = t.split('-');
	if (p.length !== 3) { return t; }
	var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
	var b = parseInt(p[1], 10);
	if (!b || b < 1 || b > 12) { return t; }
	return p[2].slice(0, 2) + ' ' + bulan[b - 1] + ' ' + p[0];
}

function inv_detail_isi(v, bawaan) {
	var t = $.trim(String(v === null || v === undefined ? '' : v));
	return t === '' ? (bawaan || '-') : inv_list_teks(t);
}

function inv_detail_buka(id) {
	if (INV_DETAIL_LOADER_HTML === '') { INV_DETAIL_LOADER_HTML = $('#inv-detail-loader').html(); }
	INV_DETAIL_ID = id;
	INV_DETAIL_LAMPIRAN = [];

	$('#inv-detail-judul').text('Invoice');
	$('#inv-detail-status').html('');
	$('#inv-detail-isi').prop('hidden', true);
	$('#inv-detail-loader').html(INV_DETAIL_LOADER_HTML).show();
	inv_detail_tutup_pratinjau();
	$('#modal-inv-detail-v2').modal('show');

	$.ajax({ url: 'inv_detail_json/' + id + '/', type: 'GET', dataType: 'JSON' })
		.done(function (res) {
			if (!res || !res.status) {
				inv_detail_gagal((res && res.message) || 'Failed to load the invoice detail.');
				return;
			}
			inv_detail_render(res);
		})
		.fail(function () { inv_detail_gagal('Failed to load the invoice detail.'); });
}

// Pesannya ditaruh di dalam modal - menutup modal yang animasi bukanya belum
// selesai membuat modalnya tersangkut.
function inv_detail_gagal(pesan) {
	$('#inv-detail-loader').html(
		'<i class="fas fa-exclamation-triangle" style="font-size:22px;color:#b45309"></i>'
		+ '<div class="nag-loader-caption">' + inv_list_teks(pesan) + '</div>'
	).show();
	$('#inv-detail-isi').prop('hidden', true);
}

function inv_detail_render(res) {
	var h = res.header || {};
	var baris = res.baris || [];
	var pot = res.pot || {};
	var curr = $.trim(h.curr || '') || $.trim(h.curr_bank || '');

	INV_DETAIL_NAK = String(h.profit_center || '').trim().toUpperCase() === 'NAK';

	$('#inv-detail-judul').text(h.no_invoice || 'Invoice');
	$('#inv-detail-status').html(inv_list_status(h.status));
	$('#inv-detail-loader').hide();
	$('#inv-detail-isi').prop('hidden', false);

	/* ---- ringkasan kepala ----
	   Penerima tagihan & nilai invoice dipisah di atas (isinya boleh panjang),
	   sisanya keterangan pendek yang tingginya seragam - supaya barisnya rata
	   walau alamatnya memakan dua baris. */
	$('#inv-detail-customer').text($.trim(h.customer || '') || '-');
	$('#inv-detail-alamat').text($.trim(h.alamat || '') === '-' ? '' : $.trim(h.alamat || ''));
	$('#inv-detail-grand').text((curr ? curr + ' ' : '') + inv_detail_angka(pot.grand_total));

	// Jatuh tempo cuma ditulis kalau memang ada - kolomnya terisi, atau bisa
	// dihitung dari tanggal invoice + TOP (dihitung di Model_nag). Kalau tidak
	// ada, bagian "Due" tidak ditampilkan sama sekali.
	var tglInv = inv_detail_tgl(h.sj_date);
	var tglDue = inv_detail_tgl(h.due_date);
	$('#inv-detail-tanggal').html('Invoice <b>' + (tglInv || '-') + '</b>'
		+ (tglDue ? ' <span class="inv-detail-titik">&middot;</span> Due <b>' + tglDue + '</b>' : ''));

	var disetujui = h.second_approve_by
		? inv_detail_isi(h.second_approve_by)
			+ '<small>Second approved ' + (inv_detail_tgl(h.second_approve_date) || '-') + '</small>'
		: (h.first_approve_by
			? inv_detail_isi(h.first_approve_by)
				+ '<small>First approved ' + (inv_detail_tgl(h.first_approve_date) || '-') + '</small>'
			: '<span style="color:#94a3b8">Not approved yet</span>');

	var info = [
		['Profit Center', inv_detail_isi(h.profit_center)],
		['Shipment', inv_detail_isi(h.shipp)],
		['Document', inv_detail_isi(h.doc_type)
			+ ($.trim(h.doc_number || '') !== '' ? '<small>' + inv_list_teks(h.doc_number) + '</small>' : '')],
		['Type', inv_detail_isi(h.type)
			+ ($.trim(h.type_so || '') !== '' ? '<small>SO type ' + inv_list_teks(h.type_so) + '</small>' : '')],
		['Terms Of Payment', h.top ? inv_detail_isi(h.top) + ' days' : '-'],
		['Bank', inv_detail_isi(h.nama_bank)
			+ ($.trim(h.no_rek || '') !== '' ? '<small>' + inv_list_teks(h.no_rek) + '</small>' : '')],
		['Created', inv_detail_tgl(h.tgl_input) || '-'],
		['Approval', disetujui]
	];
	$('#inv-detail-info').html(info.map(function (x) {
		return '<div><dt>' + x[0] + '</dt><dd>' + x[1] + '</dd></div>';
	}).join(''));

	/* ---- tabel baris SJ ----
	   Kolom digabung bertingkat (nomor utama di atas, keterangannya di bawah)
	   supaya lima belas kolom lama muat tanpa perlu digeser ke samping. */
	var adaDisc = baris.some(function (r) { return inv_detail_nilai(r.disc) !== 0; });
	var uom = $.trim((baris[0] && baris[0].uom) || '');

	var thead = '<tr>'
		+ '<th>SO / SJ</th><th>WS#</th><th>Product</th><th>Style / Color</th>'
		+ '<th class="dn-angka">Qty' + (uom ? ' (' + inv_list_teks(uom) + ')' : '') + '</th>'
		+ '<th class="dn-angka">Unit Price' + (curr ? ' (' + inv_list_teks(curr) + ')' : '') + '</th>'
		+ (adaDisc ? '<th class="dn-angka">Disc %</th>' : '')
		+ '<th class="dn-angka">Total' + (curr ? ' (' + inv_list_teks(curr) + ')' : '') + '</th>'
		+ '</tr>';

	var jml = baris.length;
	var totalQty = 0;
	var totalNilai = 0;
	var tbody = '';

	if (!jml) {
		tbody = '<tr><td class="dn-tengah" colspan="' + (adaDisc ? 8 : 7) + '">'
			+ 'No SJ row on this invoice.</td></tr>';
	} else {
		tbody = baris.map(function (r) {
			totalQty += inv_detail_nilai(r.qty);
			totalNilai += inv_detail_nilai(r.total_price);

			// Nilai kosong / "-" tidak ikut ditulis, dan nomor yang kembar
			// (SJ knitting: bppb_number = shipp_number) cukup sekali.
			var pakai = function (daftar) {
				var hasil = [];
				daftar.forEach(function (v) {
					var t = $.trim(String(v === null || v === undefined ? '' : v));
					if (t !== '' && t !== '-' && hasil.indexOf(t) === -1) { hasil.push(t); }
				});
				return hasil;
			};
			var sub = pakai([r.bppb_Number, r.shipp_number]);
			var warna = pakai([r.color, r.size]);
			var grup = pakai([r.product_group]);

			return '<tr>'
				+ '<td><span class="inv-utama">' + inv_detail_isi(r.so_number) + '</span>'
				+ (sub.length ? '<span class="inv-sub">' + inv_list_teks(sub.join(' · ')) + '</span>' : '') + '</td>'
				+ '<td>' + inv_detail_isi(r.ws) + '</td>'
				+ '<td><span class="inv-utama">' + inv_detail_isi(r.product_item) + '</span>'
				+ (grup.length ? '<span class="inv-sub">' + inv_list_teks(grup[0]) + '</span>' : '') + '</td>'
				+ '<td><span class="inv-utama">' + inv_detail_isi(r.styleno) + '</span>'
				+ (warna.length ? '<span class="inv-sub">' + inv_list_teks(warna.join(' · ')) + '</span>' : '') + '</td>'
				+ '<td class="dn-angka">' + inv_detail_angka(r.qty) + '</td>'
				+ '<td class="dn-angka">' + inv_detail_angka(r.unit_price, 3) + '</td>'
				+ (adaDisc ? '<td class="dn-angka">' + inv_detail_angka(r.disc) + '</td>' : '')
				+ '<td class="dn-angka">' + inv_detail_angka(r.total_price) + '</td>'
				+ '</tr>';
		}).join('');
	}

	var tfoot = jml
		? '<tr><td colspan="4">Total</td>'
			+ '<td class="dn-angka">' + inv_detail_angka(totalQty) + '</td>'
			+ '<td></td>' + (adaDisc ? '<td></td>' : '')
			+ '<td class="dn-angka">' + inv_detail_angka(totalNilai) + '</td></tr>'
		: '';

	$('#inv-detail-tabel thead').html(thead);
	$('#inv-detail-tabel tbody').html(tbody);
	$('#inv-detail-tabel tfoot').html(tfoot);
	$('#inv-detail-jml-baris').text(jml ? '(' + jml + ' row' + (jml > 1 ? 's' : '') + ')' : '');

	/* ---- uang muka yang memotong invoice ini ----
	   Kolom Advance di cetakan cuma angka. Penyetuju kedua perlu tahu
	   dari Proforma Invoice yang mana - salah pilih uang muka baru
	   ketahuan sesudah jurnalnya terbentuk. */
	inv_detail_uang_muka(res.uang_muka, curr);

	/* ---- rekap angka ----
	   Bawaannya cuma Grand Total; rinciannya dibuka kalau perlu - sama
	   seperti kartu Summary di layar Create Invoice. Susunannya sama
	   persis dengan cetakan invoicenya, Advance termasuk. */
	var rekap = [
		['Total', pot.total],
		['Discount', pot.discount],
		['Down Payment', pot.dp],
		['Advance', pot.dp_cbd],
		['Return', pot.retur],
		['Total Before Value Added Tax', pot.twot],
		['Value Added Tax', pot.vat]
	];
	$('#inv-detail-rekap-rinci').html(rekap.map(function (x) {
		return '<div><span>' + x[0] + '</span><b>' + inv_detail_angka(x[1]) + '</b></div>';
	}).join('')).prop('hidden', true);
	$('#inv-detail-rekap-grand').html('<span>Grand Total' + (curr ? ' (' + inv_list_teks(curr) + ')' : '')
		+ '</span><b>' + inv_detail_angka(pot.grand_total) + '</b>');

	$('#inv-detail-rekap-toggle').removeClass('is-buka')
		.find('span').text('Show details').end()
		.off('click.invdetail').on('click.invdetail', function () {
			var $rinci = $('#inv-detail-rekap-rinci');
			var buka = $rinci.prop('hidden');
			$rinci.prop('hidden', !buka);
			$(this).toggleClass('is-buka', buka).find('span').text(buka ? 'Hide details' : 'Show details');
		});

	/* ---- lampiran ---- */
	INV_DETAIL_LAMPIRAN = res.lampiran || [];
	$('#inv-detail-jml-lampiran').text(INV_DETAIL_LAMPIRAN.length ? '(' + INV_DETAIL_LAMPIRAN.length + ')' : '');
	var daftar = document.getElementById('inv-detail-lampiran');
	daftar.innerHTML = '';
	if (!INV_DETAIL_LAMPIRAN.length) {
		daftar.innerHTML = '<li class="inv-att-kosong">No supporting document attached to this invoice.</li>';
	}
	INV_DETAIL_LAMPIRAN.forEach(function (d, i) {
		var pdf = /\.pdf$/i.test(d.nama);
		var li = document.createElement('li');
		li.className = 'inv-att-item';
		li.title = d.nama + ' - click to view';
		li.innerHTML = '<i class="fas ' + (pdf ? 'fa-file-pdf' : 'fa-file-image') + '"></i>'
			+ '<span class="inv-att-nama"></span><span class="inv-att-ukuran"></span>'
			+ '<i class="fas fa-eye" style="color:#64748b"></i>';
		// Nama file dari user - lewat textContent, bukan innerHTML.
		li.querySelector('.inv-att-nama').textContent = d.nama;
		li.querySelector('.inv-att-ukuran').textContent = inv_detail_ukuran(d.ukuran);
		li.addEventListener('click', function () { inv_detail_lihat(i); });
		daftar.appendChild(li);
	});

	/* ---- PDF Surat Jalan ----
	   Berkasnya milik program pengiriman: cuma ditautkan (buka tab baru),
	   tidak dihitung sebagai supporting document dan tidak ikut digabung
	   ke PDF invoice. */
	inv_detail_sj_dok(res.sj_dok || []);

	/* ---- tombol cetak ---- */
	$('#inv-detail-cetak').off('click.invdetail').on('click.invdetail', function () {
		print_invoice_v2(INV_DETAIL_ID);
	});
	$('#inv-detail-cetak-knitting').prop('hidden', !INV_DETAIL_NAK)
		.off('click.invdetail').on('click.invdetail', function () {
			print_invoice_knitting_v2(INV_DETAIL_ID);
		});
}

/**
 * Daftar PDF Surat Jalan milik invoice ini.
 *
 * Bukan lampiran: tidak diunggah ke AR, tidak masuk hitungan Supporting
 * Documents, dan tidak ikut digabung waktu invoice dicetak - cuma tautan ke
 * program pengiriman supaya SJ-nya bisa dilihat tanpa pindah aplikasi.
 * SJ yang jenisnya belum punya halaman cetak tetap ditampilkan, tapi mati.
 */
function inv_detail_sj_dok(daftar) {
	INV_DETAIL_SJ = daftar || [];
	// Bagian SJ cuma tampil kalau invoice ini memang punya SJ.
	$('#inv-detail-sj-dok').prop('hidden', !INV_DETAIL_SJ.length);
	$('#inv-detail-jml-sj').text(INV_DETAIL_SJ.length ? '(' + INV_DETAIL_SJ.length + ')' : '');

	var list = document.getElementById('inv-detail-sj-list');
	if (!list) { return; }
	list.innerHTML = '';

	INV_DETAIL_SJ.forEach(function (d, i) {
		var li = document.createElement('li');
		li.className = 'inv-att-item is-luar' + (d.url ? '' : ' is-mati');
		li.title = d.url ? d.sj + ' - click to view' : 'No print page for this delivery type yet';
		li.innerHTML = '<i class="fas fa-file-pdf"></i>'
			+ '<span class="inv-att-nama"></span>'
			+ '<span class="inv-att-ukuran"></span>'
			+ (d.url ? '<i class="fas fa-eye" style="color:#64748b"></i>' : '');
		// Nomor SJ & nomor internalnya dari data - lewat textContent.
		li.querySelector('.inv-att-nama').textContent = d.sj;
		li.querySelector('.inv-att-ukuran').textContent = d.intern && d.intern !== d.sj ? d.intern : '';
		if (d.url) { li.addEventListener('click', function () { inv_detail_lihat_sj(i); }); }
		list.appendChild(li);
	});

	// Jumlah di tab Documents: lampiran + cetakan SJ, jadi kelihatan ada isinya
	// tanpa harus pindah halaman dulu.
	var jml = INV_DETAIL_LAMPIRAN.length + INV_DETAIL_SJ.length;
	$('#inv-detail-jml-dok').text(jml ? '(' + jml + ')' : '');

	// Tab Journal cuma ada di layar Second Approval, dan isinya dikosongkan
	// dulu - jurnal invoice sebelumnya tidak boleh tertinggal di layar.
	inv_detail_jurnal_siap();

	// Tiap invoice dibuka, yang tampil duluan invoice-nya.
	inv_detail_tab('detail');
}

/**
 * Pindah halaman modal: 'detail' (Bill To, baris SJ, Grand Total) atau
 * 'dokumen' (lampiran, cetakan SJ, dan penampilnya).
 *
 * Penampil dokumennya TIDAK ikut ditutup waktu pindah halaman: letaknya di
 * dalam halaman dokumen, jadi ia cuma ikut tersembunyi lalu tampil lagi
 * persis seperti ditinggalkan. Dulu ditutup, dan berkas yang sedang dibaca
 * hilang cuma gara-gara menengok halaman invoice sebentar. Yang menutupnya
 * sekarang: tombol Close di bar penampil, invoice lain dibuka, atau
 * modalnya ditutup.
 */
function inv_detail_tab(nama) {
	if (nama === 'jurnal' && $('#inv-detail-tab-jurnal').prop('hidden')) { nama = 'detail'; }
	$('.inv-dok-tombol').each(function () {
		$(this).toggleClass('is-aktif', $(this).data('tab') === nama);
	});
	$('#inv-detail-panel-detail').prop('hidden', nama !== 'detail');
	$('#inv-detail-panel-dok').prop('hidden', nama !== 'dokumen');
	$('#inv-detail-panel-jurnal').prop('hidden', nama !== 'jurnal');
	// Jurnalnya baru diminta waktu tab-nya dibuka - kalau tidak dilihat, tidak
	// perlu membebani server.
	if (nama === 'jurnal') { inv_detail_jurnal_muat(); }
}

// ── Tab Journal (cuma di layar Second Approval) ──────────────────────────────
// Layar approval menyalakannya lewat window.INV_DETAIL_JURNAL. Isinya jurnal
// yang AKAN terbentuk kalau invoice ini di-approve - kalau kosong, approve-nya
// nanti pasti gagal, jadi lebih baik ketahuan dari sini.
var INV_DETAIL_JURNAL_ID = 0;   // invoice yang jurnalnya sudah dimuat

function inv_detail_jurnal_siap() {
	var pakai = (typeof window.INV_DETAIL_JURNAL !== 'undefined' && window.INV_DETAIL_JURNAL);
	$('#inv-detail-tab-jurnal').prop('hidden', !pakai);
	$('#inv-detail-jml-jurnal').text('');
	$('#inv-detail-jurnal-tabel tbody').html('');
	$('#inv-detail-jurnal-tabel tfoot').html('');
	$('#inv-detail-jurnal-catatan').prop('hidden', true).html('');
	INV_DETAIL_JURNAL_ID = 0;
}

function inv_detail_jurnal_muat() {
	if (!INV_DETAIL_ID || INV_DETAIL_JURNAL_ID === INV_DETAIL_ID) { return; }

	$('#inv-detail-jurnal-tabel tbody').html('<tr><td colspan="9" class="dn-tengah">'
		+ '<i class="fas fa-circle-notch fa-spin"></i> Loading journal...</td></tr>');
	var id = INV_DETAIL_ID;

	$.ajax({ url: 'jurnal_pratinjau_json/' + id + '/', type: 'GET', dataType: 'JSON' })
		.done(function (res) {
			if (id !== INV_DETAIL_ID) { return; }   // invoice lain sudah dibuka
			if (!res || res.status === false) {
				inv_detail_jurnal_gagal((res && res.message) || 'The journal preview could not be loaded.');
				return;
			}
			INV_DETAIL_JURNAL_ID = id;
			inv_detail_jurnal_render(res);
		})
		.fail(function () {
			if (id !== INV_DETAIL_ID) { return; }
			inv_detail_jurnal_gagal('The journal preview could not be loaded.');
		});
}

function inv_detail_jurnal_gagal(pesan) {
	$('#inv-detail-jurnal-tabel tbody').html('<tr><td colspan="9" class="dn-tengah">'
		+ inv_list_teks(pesan) + '</td></tr>');
	$('#inv-detail-jurnal-tabel tfoot').html('');
	$('#inv-detail-jml-jurnal').text('');
}

// Cost center satu baris jurnal - COA beban punya, yang lain diisi '-'.
function inv_detail_jurnal_cc(b) {
	var no = $.trim(String(b.no_cc || ''));
	var nama = $.trim(String(b.nama_cc || ''));
	if (no === '' || no === '-') { return '<span class="inv-kosong">-</span>'; }
	return inv_list_teks(no)
		+ (nama && nama !== '-' ? '<span class="inv-jurnal-nama">' + inv_list_teks(nama) + '</span>' : '');
}

function inv_detail_jurnal_render(res) {
	var baris = res.baris || [];
	$('#inv-detail-jml-jurnal').text(baris.length ? '(' + baris.length + ')' : '');

	if (!baris.length) {
		$('#inv-detail-jurnal-tabel tbody').html('<tr><td colspan="9" class="dn-tengah">'
			+ 'No journal row would be formed.</td></tr>');
		$('#inv-detail-jurnal-tabel tfoot').html('');
		$('#inv-detail-jurnal-catatan').prop('hidden', false).html('<i class="fas fa-exclamation-circle"></i> '
			+ 'This invoice would not produce any journal, so the approval will fail. '
			+ 'Please check the COA mapping (mastercoa_v2) for its shipment, SO type, customer category and grade.');
		return;
	}

	var curr = inv_list_teks(baris[0].curr || '');
	$('#inv-detail-jurnal-tabel tbody').html(baris.map(function (b) {
		var tambahan = b.sumber === 'service_charge';
		return '<tr' + (tambahan ? ' class="is-tambahan"' : '') + '>'
			+ '<td class="is-coa">' + inv_list_teks(b.no_coa)
			+ (tambahan ? '<span class="inv-jurnal-tanda">service charge</span>' : '')
			+ '<span class="inv-jurnal-nama">' + inv_list_teks(b.nama_coa) + '</span></td>'
			+ '<td class="is-cc">' + inv_detail_jurnal_cc(b) + '</td>'
			+ '<td class="dn-tengah">' + inv_list_teks(b.curr) + '</td>'
			+ '<td class="dn-angka">' + inv_detail_angka(b.rate) + '</td>'
			+ '<td class="dn-angka">' + (+b.debit ? inv_detail_angka(b.debit) : '') + '</td>'
			+ '<td class="dn-angka">' + (+b.credit ? inv_detail_angka(b.credit) : '') + '</td>'
			+ '<td class="dn-angka is-idr">' + (+b.debit_idr ? inv_detail_angka(b.debit_idr) : '') + '</td>'
			+ '<td class="dn-angka is-idr">' + (+b.credit_idr ? inv_detail_angka(b.credit_idr) : '') + '</td>'
			+ '<td class="is-ket">' + inv_list_teks(b.keterangan) + '</td>'
			+ '</tr>';
	}).join(''));

	// Seimbang atau tidak diukur dari RUPIAHnya, bukan dari mata uang asingnya.
	// Satu invoice bisa punya baris rupiah di tengah baris dolar - baris
	// selisih kurs uang muka salah satunya - jadi cuma kolom rupiah yang
	// pasti bisa dijumlah utuh.
	var selisih = Math.abs((+res.debit_idr || 0) - (+res.credit_idr || 0));
	$('#inv-detail-jurnal-tabel tfoot').html('<tr><td colspan="4">Total'
		+ (curr ? ' (' + curr + ')' : '') + '</td>'
		+ '<td class="dn-angka">' + inv_detail_angka(res.debit) + '</td>'
		+ '<td class="dn-angka">' + inv_detail_angka(res.credit) + '</td>'
		+ '<td class="dn-angka is-idr">' + inv_detail_angka(res.debit_idr) + '</td>'
		+ '<td class="dn-angka is-idr">' + inv_detail_angka(res.credit_idr) + '</td>'
		+ '<td></td></tr>');

	// Debit & credit mestinya sama - kalau tidak, lebih baik diberitahukan.
	if (selisih > 0.01) {
		$('#inv-detail-jurnal-catatan').prop('hidden', false)
			.html('<i class="fas fa-exclamation-circle"></i> Debit and credit do not match '
				+ '(difference ' + inv_detail_angka(selisih) + ').');
	} else {
		$('#inv-detail-jurnal-catatan').prop('hidden', true).html('');
	}
}

/** Lampiran & SJ dilihat di penampil yang sama - yang bertanda aktif satu. */
function inv_detail_tandai_aktif($item) {
	$('#inv-detail-lampiran .inv-att-item, #inv-detail-sj-list .inv-att-item').removeClass('is-aktif');
	if ($item) { $item.addClass('is-aktif'); }
}

/**
 * SJ dibuka di penampil yang sama dengan lampiran (iframe di dalam modal).
 * Berkasnya milik program lain, jadi kalau server-nya menolak dibingkai,
 * tombol Open in New Tab di bar pratinjau tetap bisa dipakai.
 */
function inv_detail_lihat_sj(i) {
	var d = INV_DETAIL_SJ[i];
	if (!d || !d.url) { return; }

	inv_detail_tandai_aktif($('#inv-detail-sj-list .inv-att-item').eq(i));
	$('#inv-detail-pratinjau-nama').text(d.sj + (d.intern && d.intern !== d.sj ? ' · ' + d.intern : ''));
	$('#inv-detail-pratinjau-buka').attr('href', d.url);
	$('#inv-detail-pratinjau-ket').prop('hidden', false);

	var isi = document.getElementById('inv-detail-pratinjau-isi');
	var el = document.createElement('iframe');
	el.src = d.url;
	el.title = d.sj;
	isi.innerHTML = '';
	isi.appendChild(el);
	document.getElementById('inv-detail-pratinjau').hidden = false;
}

function inv_detail_ukuran(byte) {
	byte = +byte || 0;
	if (byte < 1024) { return byte + ' B'; }
	if (byte < 1048576) { return Math.round(byte / 1024) + ' KB'; }
	return (byte / 1048576).toFixed(1) + ' MB';
}

// Lampiran dilihat di dalam modal - PDF lewat iframe, gambar lewat <img>.
function inv_detail_lihat(i) {
	var d = INV_DETAIL_LAMPIRAN[i];
	if (!d) { return; }

	inv_detail_tandai_aktif($('#inv-detail-lampiran .inv-att-item').eq(i));
	$('#inv-detail-pratinjau-nama').text(d.nama);
	$('#inv-detail-pratinjau-buka').attr('href', d.url);
	$('#inv-detail-pratinjau-ket').prop('hidden', true);

	var isi = document.getElementById('inv-detail-pratinjau-isi');
	var el = document.createElement(/\.pdf$/i.test(d.nama) ? 'iframe' : 'img');
	el.src = d.url;
	el.title = el.alt = d.nama;
	isi.innerHTML = '';
	isi.appendChild(el);
	document.getElementById('inv-detail-pratinjau').hidden = false;
}

// Penampilnya cuma dibersihkan waktu modalnya ditutup - selama modalnya
// terbuka, berkas yang sedang dibaca tetap ada walau halamannya berganti.
// Dipasang lewat document: view modalnya di tengah body, sedangkan jQuery
// baru dimuat di footer.
$(document).ready(function () {
	$(document).on('hidden.bs.modal', '#modal-inv-detail-v2', function () {
		inv_detail_tutup_pratinjau();
	});
});

function inv_detail_tutup_pratinjau() {
	var kotak = document.getElementById('inv-detail-pratinjau');
	if (!kotak) { return; }
	kotak.hidden = true;
	// iframe dikosongkan supaya berkasnya berhenti dimuat waktu ditutup.
	document.getElementById('inv-detail-pratinjau-isi').innerHTML = '';
	$('#inv-detail-pratinjau-ket').prop('hidden', true);
	inv_detail_tandai_aktif(null);
}

// ── Cancel Invoice (List Invoice) ───────────────────────────────────────────
// Dulu memakai modal Bootstrap berisi form yang langsung POST lalu halamannya
// pindah - tidak ada keterangan apa yang terjadi, dan hasilnya tidak pernah
// diberitahukan. Sekarang lewat SweetAlert: dijelaskan dulu akibatnya,
// dikerjakan lewat AJAX, lalu hasil sebenarnya dari server ditampilkan
// (statusnya kembali DRAFT, dan berapa SJ yang bebas lagi).
function inv_cancel_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

function cancel_invoice(id, no_invoice, status) {
	var no = inv_cancel_teks(no_invoice);
	var st = String(status || '').trim().toUpperCase();

	// Tanpa SweetAlert (mis. halaman uji) - jangan sampai Cancel jadi tidak bisa dipakai.
	if (typeof Swal === 'undefined') {
		if (confirm('Cancel invoice ' + no_invoice + '?')) { inv_cancel_kirim(id, no_invoice); }
		return;
	}

	if (window.INV_BOLEH_CANCEL === false) {
		Swal.fire({
			icon: 'info',
			title: 'Not allowed',
			html: 'Your user cannot cancel invoices.<p class="inv-swal-catatan">Please ask the finance'
				+ ' admin to cancel <b>' + no + '</b> for you.</p>',
			confirmButtonText: 'OK',
			customClass: { popup: 'inv-swal' }
		});
		return;
	}

	if (st !== 'POST') {
		Swal.fire({
			icon: 'warning',
			title: 'This invoice cannot be cancelled',
			html: 'Only invoices with status <b>POST</b> can be cancelled from here.'
				+ '<div class="inv-swal-ringkas"><div><span>Invoice</span><b>' + no + '</b></div>'
				+ '<div><span>Status now</span><b>' + inv_cancel_teks(status) + '</b></div></div>'
				+ '<p class="inv-swal-catatan">An invoice that is already approved has to go back'
				+ ' through the approval process.</p>',
			width: 500,
			confirmButtonText: 'OK',
			customClass: { popup: 'inv-swal' }
		});
		return;
	}

	Swal.fire({
		icon: 'warning',
		title: 'Cancel this invoice?',
		html: '<div class="inv-swal-ringkas">'
			+ '<div><span>Invoice</span><b>' + no + '</b></div>'
			+ '<div><span>Status</span><b>POST &rarr; DRAFT</b></div>'
			+ '</div>'
			+ '<p class="inv-swal-catatan">The invoice number is kept and goes back to <b>DRAFT</b>,'
			+ ' so it can be created again. Its rows and totals are archived first, then removed,'
			+ ' and every SJ on it becomes available again for a new invoice.</p>',
		width: 520,
		showCancelButton: true,
		confirmButtonText: '<i class="fa fa-ban"></i> Yes, cancel it',
		cancelButtonText: 'Keep it',
		confirmButtonColor: '#dc2626',
		reverseButtons: true,
		focusCancel: true,
		allowOutsideClick: false,
		customClass: { popup: 'inv-swal' }
	}).then(function (pilih) {
		if (pilih && pilih.isConfirmed) { inv_cancel_kirim(id, no_invoice); }
	});
}

function inv_cancel_kirim(id, no_invoice) {
	var no = inv_cancel_teks(no_invoice);

	if (typeof Swal !== 'undefined') {
		Swal.fire({
			title: 'Cancelling...',
			html: 'Invoice <b>' + no + '</b> is being cancelled.',
			allowOutsideClick: false,
			allowEscapeKey: false,
			showConfirmButton: false,
			customClass: { popup: 'inv-swal' },
			didOpen: function () { Swal.showLoading(); }
		});
	}

	$.ajax({
		url: 'cancel_invoice_json/',
		type: 'POST',
		data: { id_book_inv: id },
		dataType: 'JSON',
		timeout: 120000
	}).done(function (d) {
		if (!d || !d.status) {
			inv_cancel_gagal(no, (d && d.pesan) ? d.pesan : 'The server did not confirm the cancellation.');
			return;
		}

		var sj = d.sj || {};
		var lepas = (sj.jumlah !== undefined && sj.jumlah !== null) ? sj.jumlah : 0;
		var isi = '<div class="inv-swal-ringkas">'
			+ '<div><span>Invoice</span><b>' + inv_cancel_teks(d.no_invoice || no_invoice) + '</b></div>'
			+ '<div><span>Status</span><b>' + inv_cancel_teks(d.status_lama) + ' &rarr; '
			+ inv_cancel_teks(d.status_baru) + '</b></div>'
			+ '<div><span>SJ released</span><b>' + lepas + ' row' + (lepas === 1 ? '' : 's') + '</b></div>'
			+ '</div>'
			+ '<p class="inv-swal-catatan">The booking is back in the <b>DRAFT</b> list, so it can be'
			+ ' picked again in Create Invoice, and its SJ rows can be selected again.</p>';

		if (sj.sisa) {
			isi += '<div class="inv-swal-sisa"><b>' + sj.sisa + ' SJ row' + (sj.sisa === 1 ? '' : 's')
				+ '</b> could not be released and may still look "already invoiced".'
				+ ' Please note this invoice number and tell IT.</div>';
		}

		// Kalau server sempat mencetak sesuatu di luar JSON, isinya ikut
		// ditampilkan: pembatalannya tetap jalan, tapi IT perlu tahu.
		if (d.catatan) {
			isi += '<div class="inv-swal-sisa">The server also printed this while cancelling:<br>'
				+ inv_cancel_teks(d.catatan) + '</div>';
		}

		if (typeof Swal === 'undefined') {
			cari_invoice();
			return;
		}
		Swal.fire({
			icon: 'success',
			title: 'Invoice cancelled',
			html: isi,
			width: 520,
			confirmButtonText: 'OK',
			customClass: { popup: 'inv-swal' }
		}).then(function () { cari_invoice(); });
	}).fail(function (xhr, jenis) {
		inv_cancel_gagal(no, inv_cancel_sebab(xhr, jenis), jenis === 'parsererror');
	});
}

/**
 * Alasan gagalnya, dibaca dari jawaban server dan bukan cuma kode HTTP-nya.
 *
 * Jawaban yang tidak terbaca (HTTP 200 tapi isinya bukan JSON) hampir selalu
 * berarti ada tulisan lain - peringatan PHP, halaman error - yang menempel di
 * depan balasannya. Potongan awalnya ikut ditampilkan; tanpa itu yang sampai ke
 * layar cuma "HTTP 200" dan tidak ada yang bisa ditelusuri.
 */
function inv_cancel_sebab(xhr, jenis) {
	if (xhr && xhr.statusText === 'timeout') { return 'The server took too long to answer.'; }
	if (!xhr || !xhr.status) { return 'Connection failed.'; }
	if (jenis !== 'parsererror') { return 'The server answered with HTTP ' + xhr.status + '.'; }

	var isi = String(xhr.responseText || '').replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
	return 'The server answered with HTTP ' + xhr.status + ', but its answer could not be read'
		+ (isi ? ': ' + inv_cancel_teks(isi.substring(0, 200)) : '.');
}

function inv_cancel_gagal(no, sebab, ragu) {
	// ragu = jawabannya tidak terbaca, jadi tidak ada yang tahu prosesnya sampai
	// mana. Menjanjikan "nothing was changed" di keadaan itu menyesatkan:
	// pembatalannya bisa saja sudah jalan sampai habis.
	var lanjut = ragu
		? ' The cancellation may still have gone through - please check this invoice in the list before trying again.'
		: ' Nothing was changed - you can try again.';

	if (typeof Swal === 'undefined') {
		alert('Cancel failed: ' + String(sebab).replace(/<[^>]+>/g, '') + lanjut);
		return;
	}
	Swal.fire({
		icon: 'error',
		title: 'Cancel failed',
		html: 'Invoice <b>' + no + '</b> ' + (ragu ? 'may not have been cancelled.' : 'was not cancelled.')
			+ '<p class="inv-swal-catatan">' + sebab + lanjut + '</p>',
		width: 500,
		confirmButtonText: 'Close',
		customClass: { popup: 'inv-swal' }
	}).then(function () { cari_invoice(); });
}

//ubah september
function cari_bi() {

	$('#table-add-bi tbody tr').remove();	

		//Date range picker
		var dt_dari = $('#filter_from').val();
		var dt_sampai = $('#filter_to').val();

		console.log(dt_dari + '|' + dt_sampai)

		$.ajax({		
			url: "cari_bi/" + dt_dari + "/" + dt_sampai + "/",		
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				
				var trHTML = '';
				$.each(response, function (i, item) {
					if (item.eqv_idr != '0') {
						trHTML += '<tr>';	
						trHTML += '<td><button id="add_bi" name="add_bi" type="button" class="btn btn-success btn-sm" onclick="add_no_bi()">Add</td>';
						trHTML += '<td>' + item.doc_num + "</td>";
						trHTML += '<td>' + item.customer + "</td>";			
						trHTML += '<td>' + item.date + "</td>";
						trHTML += '<td>' + item.id_bank + "</td>";
						trHTML += '<td>' + item.bank + "</td>";
						trHTML += '<td>' + item.akun + "</td>";
						trHTML += '<td>' + item.curr + "</td>";
						trHTML += '<td align="right">' + item.amount + "</td>";
						trHTML += '<td align="right">' + item.rate + "</td>";
						trHTML += '<td align="right">' + item.eqv_idr + "</td>";
						trHTML += '<td>' + item.Id_Supplier + "</td>";
						trHTML += '</tr>';
					}else{
					}
				});


				$('#table-add-bi').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				nag_pesan('Error get data from ajax');
			}
		});	
	}

	function cari_book_inv() {

		$('#table-add-bookinvoice tbody tr').remove();	

		//Date range picker
		var dt_dari = $('#filter_from').val();
		var dt_sampai = $('#filter_to').val();

		$.ajax({		
			url: "cari_book_inv/" + dt_dari + "/" + dt_sampai + "/",		
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';	
					trHTML += '<td><button id="add_book_inv" name="add_book_inv" type="button" class="btn btn-success btn-sm" onclick="add_no_book_inv()">Add</td>';
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.customer + "</td>";			
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.tanggal + "</td>";
					trHTML += '<td>' + item.type + "</td>";
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.id_customer + "</td>";
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td align="right">' + item.amount + "</td>";
					trHTML += '<td align="right">' + item.profit_center + "</td>";
					trHTML += '</tr>';
				});

				$('#table-add-bookinvoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				nag_pesan('Error get data from ajax');
			}
		});	
	}

	function add_no_book_inv() {

		var table = document.getElementById("table-add-bookinvoice");
		var rows = table.getElementsByTagName("tr");	
		for (i = 0; i < rows.length; i++) {
			var currentRow = table.rows[i];
			var createClickHandler = function(row) {
				return function() {
		  // Var Cell	
		  var no_inv_cell     = row.getElementsByTagName("td")[1];
		  var cust_cell       = row.getElementsByTagName("td")[2];
		  var shipp_cell      = row.getElementsByTagName("td")[3];
		  var doc_type_cell   = row.getElementsByTagName("td")[4];
		  var doc_number_cell = row.getElementsByTagName("td")[5];
		  var type_cell       = row.getElementsByTagName("td")[7];	
		  var id_cust_cell    = row.getElementsByTagName("td")[9];
		  var id_inv_cell     = row.getElementsByTagName("td")[10];	
		  var amount_cell     = row.getElementsByTagName("td")[11];
		  var profit_center     = row.getElementsByTagName("td")[12].innerHTML;			
		  //
		  var no_inv     = no_inv_cell.innerHTML;	
		  var cust       = cust_cell.innerHTML;
		  var shipp      = shipp_cell.innerHTML;
		  var doc_type   = doc_type_cell.innerHTML;
		  var doc_number = doc_number_cell.innerHTML;
		  var type       = type_cell.innerHTML; 
		  var id_cust    = id_cust_cell.innerHTML; 
		  var id_inv     = id_inv_cell.innerHTML; 
		  var amount     = amount_cell.innerHTML; 
		  //
		  document.getElementById("inv_number1").value = no_inv;
		  document.getElementById("profit_ctr_h").value = profit_center;
		  document.getElementById("cust").value = cust.replace(/&amp;/g, "&");;
		  document.getElementById("shipp").value = shipp;
		  // Di Create Invoice Knitting #shipp berupa select2 - pakai event
		  // ber-namespace biar tampilannya ikut ke-update tanpa memicu
		  // onchange (yang akan nyimpan balik nilai yang sama ke database).
		  $('#shipp').trigger('change.select2');
		  document.getElementById("doc_type").value = doc_type;
		  document.getElementById("doc_number").value = doc_number;
		  document.getElementById("type").value = type;	
		  document.getElementById("id_cust").value = id_cust;	
		  document.getElementById("id_inv").value = id_inv;	 
		  document.getElementById("amount").value = amount;	 	  
		  
		};
	};
	currentRow.onclick = createClickHandler(currentRow);
}	

$('#modal-add-no-booking-invoice').modal('hide');	

}


//ubah september
function add_no_bi() {
	
	var pay_type  = $('#pay_type').val();
	var table = document.getElementById("table-add-bi");
	var rows = table.getElementsByTagName("tr");
	for (i = 0; i < rows.length; i++) {
		var currentRow = table.rows[i];
		var createClickHandler = function(row) {
			return function() {
		  // Var Cell	
		  var no_bi_cell     	= row.getElementsByTagName("td")[1];
		  var cust_cell       	= row.getElementsByTagName("td")[2];
		  var date_cell      	= row.getElementsByTagName("td")[3];
		  var id_bank_cell   	= row.getElementsByTagName("td")[4];
		  var bank_cell 		= row.getElementsByTagName("td")[5];
		  var akun_cell       	= row.getElementsByTagName("td")[6];	
		  var curr_cell    		= row.getElementsByTagName("td")[7];
		  var amount_cell     	= row.getElementsByTagName("td")[8];	
		  var rate_cell     	= row.getElementsByTagName("td")[9];		
		  var eqv_idr_cell     	= row.getElementsByTagName("td")[10];	
		  var id_cust_cell      = row.getElementsByTagName("td")[11];	
		  //
		  var no_bi     	= no_bi_cell.innerHTML;	
		  var cust       	= cust_cell.innerHTML;
		  var date      	= date_cell.innerHTML;
		  var id_bank   	= id_bank_cell.innerHTML;
		  var bank 			= bank_cell.innerHTML;
		  var akun       	= akun_cell.innerHTML; 
		  var curr    		= curr_cell.innerHTML; 
		  var amount     	= amount_cell.innerHTML; 
		  var rate     		= rate_cell.innerHTML; 
		  var eqv_idr     	= eqv_idr_cell.innerHTML; 
		  var id_cust      	= id_cust_cell.innerHTML;

		  if(curr == 'IDR' && pay_type == 'USD'){
		  	$('input[name=rate]').prop('readonly', false);
		  }else{
		  	$('input[name=rate]').prop('readonly', true);
		  }
		  //
		  ubahnomor_alo(date);
		  document.getElementById("alo_date").value = date;
		  document.getElementById("cust").value = cust.replace(/&amp;/g, "&");
		  document.getElementById("customer").value = id_cust;
		  document.getElementById("doc_number").value = no_bi;
		  document.getElementById("id_bank").value = id_bank;
		  document.getElementById("bank").value = bank;
		  document.getElementById("acc").value = akun;
		  document.getElementById("rate").value = rate;
		  document.getElementById("currn").value = curr;		
		  document.getElementById("pl_rate").value =formatMoney(rate);	
		  document.getElementById("rate_h").value = rate;	 
		  document.getElementById("am_awal").value = amount;
		  document.getElementById("pl_awal").value =formatMoney(amount);
		  document.getElementById("pl_akhir").value = eqv_idr;
		  document.getElementById("am_akhir").value =formatMoney(eqv_idr); 	  
		  
		};
	};
	currentRow.onclick = createClickHandler(currentRow);
}	

$('#modal-add-no-bi').modal('hide');	

}

//ubah september
function gantitype(curr){
	var currn  = $('#currn').val();
	if(currn == 'IDR' && curr == 'USD'){
		$('input[name=rate]').prop('readonly', false);
	}else{
		$('input[name=rate]').prop('readonly', true);
		document.getElementById("rate").value = 1;
		document.getElementById("pl_rate").value =formatMoney(1);
		document.getElementById("rate_h").value = 1;
	}

}

function clear_component() {
	//cari_book_inv();
	$('#inv_number1').val("");
	$('#cust').val("");
	$('#shipp').val("").trigger('change.select2');
	$('#doc_type').val("");
	$('#doc_number').val("");
	$('#amount').val("");
	$('#type').val("");
	$('#id_cust').val("");
	$('#table-add-bookinvoice tbody tr').remove();
	$('#table-sj tbody tr').remove();
	$('#top').val("");
	$('#top_time').val("");
	$('#so_number1').val("");
	$('#id_sj').val("");
	$('#id_inv').val("");
	$('#id_top').val("");
	//Clear Value : Total, Discount, Down Payment, Return, Total With Out Tax, VAT, Grand Total
	$('#total').val("");
	$('#discount').val("");
	$('#dp').val("");
	$('#return').val("");
	$('#twot').val("");
	$('#vat').val("");
	$('#grandtotal').val("");	
	
}

function modal_clear_component() {

	//Hapus Table invoice detail temporary
	delete_invoice_detail_temporary()	
	//Clear Value : Total, Discount, Down Payment, Return, Total With Out Tax, VAT, Grand Total
	$('#mdl_total').val("");
	$('#mdl_discount').val("");
	$('#mdl_dp').val("");
	$('#mdl_return').val("");
	$('#mdl_twot').val("");
	$('#mdl_vat').val("");
	$('#mdl_grandtotal').val("");		
	
}

function cari_top() {
	
	//Clear Component
	$('#tbl_top tbody tr').remove();
	$('#top').val("");
	$('#top_time').val("");
	$('#id_top').val("");
	//
	var id_cust = $('[name="id_cust"]').val()		
	var formData = {
		"id_cust": id_cust,
	};
    //
    $.ajax({		
    	url: "cari_top/",		
    	type: "POST",
    	data: formData,
    	dataType: "JSON",
    	success: function (response) {

    		var trHTML = '';
    		$.each(response, function (i, item) {
    			trHTML += '<tr>';	
    			trHTML += '<td><button id="add_top" name="add_top" type="button" class="btn btn-info btn-sm" onclick="add_top()" >Add</td>';
    			trHTML += '<td>' + item.customer + "</td>";
    			trHTML += '<td>' + item.type + "</td>";			
    			trHTML += '<td>' + item.top + "</td>";
    			trHTML += '<td>' + item.status + "</td>";	
    			trHTML += '<td>' + item.id + "</td>";			
    			trHTML += '</tr>';

    		});

    		$('#tbl_top').append(trHTML);				

    	},
    	error: function (jqXHR, textStatus, errorThrown) {
    		alert('Error get data from ajax');
    	}
    });	
}

function add_top() { 
	var table = document.getElementById("tbl_top");
	var rows = table.getElementsByTagName("tr");	
	for (i = 0; i < rows.length; i++) {
		var currentRow = table.rows[i];
		var createClickHandler = function(row) {
			return function() {
		  // Var Cell	
		  var type_cell     = row.getElementsByTagName("td")[2];
		  var top_cell      = row.getElementsByTagName("td")[3];
		  var id_cell       = row.getElementsByTagName("td")[5];				
		  //
		  var type   = type_cell.innerHTML;	
		  var top    = top_cell.innerHTML;
		  var id     = id_cell.innerHTML;		 
		  //
		  document.getElementById("top").value = type;
		  document.getElementById("top_time").value = top;	 
		  document.getElementById("id_top").value = id;	 	 	  
		  
		};

	};
	currentRow.onclick = createClickHandler(currentRow);
}	

$('#modal-add-top').modal('hide');

}

function add_id_for_so() {

	$cust = $('[name="cust"]').val()	
	$idcust = $('[name="id_cust"]').val()	
	let inv_number = $('[name="inv_number1"]').val();
	let parts = inv_number.split('/');
	let kode_pc = $('[name="profit_ctr_h"]').val();
	//
	$('[name="custm"]').val($cust);
	$('[name="id_custm"]').val($idcust);
	$('[name="profit_ctr"]').val(kode_pc);
	//
	$('#example4 tbody tr').remove();	
	$('#table-sj tbody tr').remove();
	//
	$('#so_number1').val("");
	//$('#id_sj').val("");
	//Clear Value : Total, Discount, Down Payment, Return, Total With Out Tax, VAT, Grand Total
	$('#total').val("");
	$('#discount').val("");
	$('#dp').val("");
	$('#return').val("");
	$('#twot').val("");
	$('#vat').val("");
	$('#grandtotal').val("");	
	//
	$('#table-sj-2 tbody tr').remove();	
	//
	modal_clear_component();

}


function get_data_so_edit() {

	$cust = $('[name="cust"] option:selected').text().trim()
	$idcust = $('[name="cust"]').val()
	let inv_number = $('[name="inv_number1"]').val();
	let id_book_invoice = $('[name="inv_id"]').val();
	let parts = inv_number.split('/');
	let kode_pc = parts[2];
	console.log(kode_pc);

	$.ajax({
		url: BASE_URL + 'Arnag/hapus_detail_invoice_edit', 
		type: 'POST',
		data: { id_book_invoice: id_book_invoice },
		success: function (response) {
			console.log("Backup & hapus berhasil:", response);
		},
		error: function (xhr, status, error) {
			console.error("Gagal hapus data:", error);
		}
	});
	//
	$('[name="custm"]').val($cust);
	$('[name="id_custm"]').val($idcust);
	$('[name="profit_ctr"]').val(kode_pc);
	//
	$('#example4 tbody tr').remove();	
	$('#table-sj-det tbody tr').remove();
	//
	$('#so_number1').val("");
	$('#total').val("");
	$('#discount').val("");
	$('#dp').val("");
	$('#return').val("");
	$('#twot').val("");
	$('#vat').val("");
	$('#grandtotal').val("");
	$('#total_show').val("");
	$('#discount_show').val("");
	$('#dp_show').val("");
	$('#return_show').val("");
	$('#twot_show').val("");
	$('#vat_show').val("");
	$('#grandtotal_show').val("");	
	//
	$('#table-sj-2 tbody tr').remove();	
	//
	modal_clear_component();

}

function cari_so() {

	$('#example4 tbody tr').remove();
	$('#table-sj-2 tbody tr').remove();
	// modal_clear_component();

		var from = $('#filter_from_so').val();
		var to = $('#filter_to_so').val();
		var buyer       = $('#buyer').val();
		var id_customer = $('#id_custm').val();
		var profit_center = $('#profit_ctr').val();

		console.log("from:", from);
		console.log("to:", to);
		console.log("id_customer:", id_customer);
		console.log("buyer:", buyer);
		console.log("profit_center:", profit_center);

		$.ajax({
			url: "cari_so/" + from + "/" + to + "/" + id_customer + "/" + buyer + "/" + profit_center + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';
				//trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sj" id="pilih_sj" class="flat" value = ' + item.id_so + ' onclick="tambah_sj()"></td>';									
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sj" id="pilih_sj" class="flat" value = ' + item.id_so + ' onclick="tambah_sj(' + item.id_so + ')"></td>';									
				trHTML += '<td>' + item.so_no + "</td>";
				trHTML += '<td>' + item.so_date + "</td>";	
				trHTML += '<td>' + item.supplier + "</td>";
				trHTML += '<td>' + item.buyerno + "</td>";
				trHTML += '<td>' + item.so_type + "</td>";	
				trHTML += '<td>' + item.id_so + "</td>";			
				trHTML += '</tr>';
			});

				$('#example4').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
				console.log(jqXHR.text);
			}
		});	

	}

	function cari_so_edit() {

		$('#example4 tbody tr').remove();
		$('#table-sj-2 tbody tr').remove();
	// modal_clear_component();

		var from = $('#filter_from_so').val();
		var to = $('#filter_to_so').val();
		var buyer       = $('#buyer').val();
		var id_customer = $('#id_custm').val();
		var profit_center = $('#profit_ctr').val();

		console.log("from:", from);
		console.log("to:", to);
		console.log("id_customer:", id_customer);
		console.log("buyer:", buyer);
		console.log("profit_center:", profit_center);

		$.ajax({
			url: BASE_URL + "Arnag/cari_so/" + from + "/" + to + "/" + id_customer + "/" + buyer + "/" + profit_center + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';
				//trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sj" id="pilih_sj" class="flat" value = ' + item.id_so + ' onclick="tambah_sj()"></td>';									
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sj" id="pilih_sj" class="flat" value = ' + item.id_so + ' onclick="tambah_sj_edit(' + item.id_so + ')"></td>';									
				trHTML += '<td>' + item.so_no + "</td>";
				trHTML += '<td>' + item.so_date + "</td>";	
				trHTML += '<td>' + item.supplier + "</td>";
				trHTML += '<td>' + item.buyerno + "</td>";
				trHTML += '<td>' + item.so_type + "</td>";	
				trHTML += '<td>' + item.id_so + "</td>";			
				trHTML += '</tr>';
			});

				$('#example4').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}


//ubah desember
function tambah_sj() { 

	var cek_so = document.getElementsByName("pilih_sj");	
	for (var i = 0; i < cek_so.length; i++) {
		    //Ceklist		
		    if (cek_so[i].checked) {		

		    	$('#table-sj-2 tbody tr').remove();
				// modal_clear_component();

				var profit_center = $('#profit_ctr').val();
				
				$.ajax({		
					url: "cari_sj/" + cek_so[i].value + "/" + profit_center + "/",							
					type: "GET",
					dataType: "JSON",
					success: function (response) {

						var trHTML = '';
						$.each(response, function (i, item) {
							trHTML += '<tr>';	
							trHTML += '<td>' + item.id_bppb + "</td>";			
							trHTML += '<td>' + item.no_so + "</td>";
							trHTML += '<td>' + item.sj + "</td>";							
							//trHTML += '<td>' + item.bppbdate + "</td>";
							trHTML += '<td><input type="text" id="cek_tgl" name="cek_tgl" style="border:none; width:120px;" value = ' + item.bppbdate + ' readonly></td>';									
							trHTML += '<td>' + item.shipping_number + "</td>";		
							trHTML += '<td>' + item.ws + "</td>";	
							trHTML += '<td>' + item.styleno + "</td>";	
							trHTML += '<td>' + item.product_group + "</td>";
							trHTML += '<td>' + item.product_item + "</td>";	
							trHTML += '<td>' + item.color + "</td>";
							trHTML += '<td>' + item.size + "</td>";
							trHTML += '<td>' + item.curr + "</td>";	
							trHTML += '<td>' + item.uom + "</td>";
							trHTML += '<td>' + item.qty + "</td>";
							trHTML += '<td>' + item.unit_price + "</td>";				
							trHTML += '<td><input type="text" class="form-control" id="mdl_disc" name="mdl_disc" style="width: 80%; text-align: center" onkeypress="javascript:return isNumber(event)" oninput="modal_input_discount(value)" readonly autocomplete="off"></td>';		
							trHTML += '<td class="totalsj" align="right">' + item.total_price + "</td>";	
							trHTML += '<td><input type="checkbox" name="mdl_cek_sj" id="mdl_cek_sj" class="flat" value = ' + item.total_price + ' onclick="modal_sum_total_sj(value = ' +  item.total_price + ')"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_grade" name="mdl_grade" value = ' + item.grade + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_tgl_inv" name="mdl_tgl_inv" value = ' + item.bppbdate + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_curr" name="mdl_curr" value = ' + item.curr + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';									
							trHTML += '</tr>';
						});

						$('#table-sj-2').append(trHTML);				
						
					},
					error: function (jqXHR, textStatus, errorThrown) {
						alert('Error get data from ajax');
					}
				});

			} else { 
				$('#table-sj-2 tbody tr').remove();
				// modal_clear_component();
			}					
		}
	}


	function tambah_sj_edit() { 

		var cek_so = document.getElementsByName("pilih_sj");	
		for (var i = 0; i < cek_so.length; i++) {
		    //Ceklist		
		    if (cek_so[i].checked) {		

		    	$('#table-sj-2 tbody tr').remove();
				// modal_clear_component();

				var profit_center = $('#profit_ctr').val();
				
				$.ajax({		
					url: BASE_URL + "Arnag/cari_sj/" + cek_so[i].value + "/" + profit_center + "/",							
					type: "GET",
					dataType: "JSON",
					success: function (response) {

						var trHTML = '';
						$.each(response, function (i, item) {
							trHTML += '<tr>';	
							trHTML += '<td>' + item.id_bppb + "</td>";			
							trHTML += '<td>' + item.no_so + "</td>";
							trHTML += '<td>' + item.sj + "</td>";							
							//trHTML += '<td>' + item.bppbdate + "</td>";
							trHTML += '<td><input type="text" id="cek_tgl" name="cek_tgl" style="border:none; width:120px;" value = ' + item.bppbdate + ' readonly></td>';									
							trHTML += '<td>' + item.shipping_number + "</td>";		
							trHTML += '<td>' + item.ws + "</td>";	
							trHTML += '<td>' + item.styleno + "</td>";	
							trHTML += '<td>' + item.product_group + "</td>";
							trHTML += '<td>' + item.product_item + "</td>";	
							trHTML += '<td>' + item.color + "</td>";
							trHTML += '<td>' + item.size + "</td>";
							trHTML += '<td>' + item.curr + "</td>";	
							trHTML += '<td>' + item.uom + "</td>";
							trHTML += '<td>' + item.qty + "</td>";
							trHTML += '<td>' + item.unit_price + "</td>";				
							trHTML += '<td><input type="text" class="form-control" id="mdl_disc" name="mdl_disc" style="width: 80%; text-align: center" onkeypress="javascript:return isNumber(event)" oninput="modal_input_discount(value)" readonly autocomplete="off"></td>';		
							trHTML += '<td class="totalsj" align="right">' + item.total_price + "</td>";	
							trHTML += '<td><input type="checkbox" name="mdl_cek_sj" id="mdl_cek_sj" class="flat" value = ' + item.total_price + ' onclick="modal_sum_total_sj(value = ' +  item.total_price + ')"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_grade" name="mdl_grade" value = ' + item.grade + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_tgl_inv" name="mdl_tgl_inv" value = ' + item.bppbdate + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_curr" name="mdl_curr" value = ' + item.curr + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';									
							trHTML += '</tr>';
						});

						$('#table-sj-2').append(trHTML);				
						
					},
					error: function (jqXHR, textStatus, errorThrown) {
						alert('Error get data from ajax');
					}
				});

			} else { 
				$('#table-sj-2 tbody tr').remove();
				// modal_clear_component();
			}					
		}
	}


//ubah september
// '.$row["product_item"].' '.$row["styleno"].' ('.$row["color"].','.$row["size"].')</p></td>
function tambah_dataso() { 

	var cek_so = document.getElementsByName("pilih_so_proforma");	
	var tipe = $('#prof_tipe').val();
	for (var i = 0; i < cek_so.length; i++) {
		    //Ceklist		
		    if (cek_so[i].checked) {		

		    	$('#table-so-detail tbody tr').remove();
				// modal_clear_component();
				
				$.ajax({		
					url: "cari_dataso/" + cek_so[i].value + "/" + tipe + "/",							
					type: "GET",
					dataType: "JSON",
					success: function (response) {

						var trHTML = '';
						$.each(response, function (i, item) {
							trHTML += '<tr>';	
							trHTML += '<td>' + item.id_sodet + "</td>";			
							trHTML += '<td>' + item.so_no + "</td>";
							trHTML += '<td>' + item.product_item +' '+ item.styleno +' ('+ item.color +','+ item.size +')'+ "</td>";							
							trHTML += '<td>' + item.curr + "</td>";		
							trHTML += '<td>' + item.qty + "</td>";	
							trHTML += '<td>' + item.unit + "</td>";	
							trHTML += '<td>' + item.price + "</td>";
							trHTML += '<td class="totalsodet" align="right">' + item.hasilkali + "</td>";	
							trHTML += '<td><input type="checkbox" name="mdl_cek_sodet" id="mdl_cek_sodet" class="flat" value = ' + item.hasilkali + ' onclick="modal_sum_total_sodet(value = ' +  item.hasilkali + ')"></td>';									
							trHTML += '</tr>';
						});

						$('#table-so-detail').append(trHTML);				
						
					},
					error: function (jqXHR, textStatus, errorThrown) {
						alert('Error get data from ajax');
					}
				});

			} else { 
				$('#table-so-detail tbody tr').remove();
				// modal_clear_component();
			}					
		}
	}

//ubah desember
function add_data_invoice() { 

	let no_invoice   = $('[name="inv_number1"]').val();
	let profit_ctr   = $('[name="profit_ctr_h"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let cust 	 	 = $('[name="cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	var kata1		 = "PENJUALAN";
	var kata2		 = "KE";
	let parts 		 = no_invoice.split('/');
	let kode_pc 	 = parts[2];

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (no_invoice == "") {
		alert("Invoice Number is required");
		$("#inv_number1").focus();	
		return false;
	}

	if (top == "") {
		alert("Top is required");
		$("#top").focus();	
		return false;
	}  
	
	$no_invoice = $('[name="inv_number1"]').val()	
	$id_inv     = $('[name="id_inv"]').val()	
	$pph     = $('[name="pph"]').val()
	var keter = kata1 +' '+type_so +' '+kata2 +' '+cust;

	getcoa();
	// getcoa_credit();
	// getcoa_dp();
	// getcoa_pot();
	// getcoa_ppn();
	getrate();

	//
	$('[name="no_inv_post"]').val($no_invoice);
	$('[name="id_inv_post"]').val($id_inv);
	$('[name="pph_post"]').val($pph);
	$('[name="keterangan"]').val(keter);

	$('[name="txt_shipp"]').val(shipp);
	$('[name="txt_type_so"]').val(type_so);
	$('[name="txt_type"]').val(type);
	$('[name="txt_cust_ctg"]').val(cust_ctg);
	$('[name="txt_grade"]').val(grade);
	$('[name="txt_inv_date"]').val(inv_date);
	$('[name="txt_vat"]').val(vat);
	$('[name="txt_pot"]').val(diskon);
	$('[name="txt_curr"]').val(curr);
	$('[name="txt_mdl_pc"]').val(profit_ctr);
	console.log(keter);

	// $('#modal-simpan-invoice').modal('show')	

}

function resolveAfter5Seconds() {
	return new Promise(resolve => {
		setTimeout(() => {
			let no_invoice   = $('[name="inv_number1"]').val();
			let profit_ctr   = $('[name="profit_ctr_h"]').val();
			let type_so   	 = $('[name="type_so"]').val();
			let top          = $('[name="top"]').val();
			let shipp 		 = $('[name="shipp"]').val();
			let type 		 = $('[name="type"]').val();
			let id_cust 	 = $('[name="id_cust"]').val();
			let grade 	 	 = $('[name="grade"]').val();
			let inv_date 	 = $('[name="inv_date"]').val();
			let vat 		 = $('[name="vat"]').val();
			let diskon 		 = $('[name="discount"]').val();
			let curr		 = $('[name="inv_curr"]').val();

			if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
				cust_ctg = 'Related Party';
			}else{
				cust_ctg = 'Third Party';
			}

			if (no_invoice == "") {
				return false;
			}

			if (top == "") {
				return false;
			}

			$('#modal-simpan-invoice').modal('show');
		}, 1000);
	});
}

async function asyncCall() {
	add_data_invoice();
	const result = await resolveAfter5Seconds();
	console.log(result);

}

// //ubah september
// async function tunggu_coa(){

//    var result = await add_data_invoice()
//    console.log(result);

//    $('#modal-simpan-invoice').modal('show');
// }


// function add_data_invoice() { 

// 	let no_invoice   = $('[name="inv_number1"]').val();
// 	let top          = $('[name="top"]').val();
//        if (no_invoice == "") {
//           alert("Invoice Number is required");
// 		  $("#inv_number1").focus();	
//           return false;
//   		}

// 		if (top == "") {
// 		  alert("Top is required");
// 		  $("#top").focus();	
// 		  return false;
// 		}  

// 	$no_invoice = $('[name="inv_number1"]').val()	
// 	$id_inv     = $('[name="id_inv"]').val()	
// 	$pph     = $('[name="pph"]').val()
// 	//
// 	$('[name="no_inv_post"]').val($no_invoice);
// 	$('[name="id_inv_post"]').val($id_inv);
// 	$('[name="pph_post"]').val($pph);

// 	$('#modal-simpan-invoice').modal('show')	

// }

//ubah desember
function getcoa() 
{	

	let no_invoice   = $('[name="inv_number1"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	let parts 		 = no_invoice.split('/');
	let kode_pc 	 = $('[name="profit_ctr_h"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg + ' ' + grade + ' ' + kode_pc);

	$.ajax({
		url: "getcoa/" + type_so + "/" + shipp + "/" + cust_ctg + "/" + grade + "/" + kode_pc + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_deb"]').val(data.no_coa);
			$('[name="nama_coa_deb"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_credit() 
{	

	let no_invoice   = $('[name="inv_number1"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	let kode_pc 	 = $('[name="profit_ctr_h"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg + ' ' + grade + ' ' + kode_pc);

	$.ajax({
		url: "getcoa_credit/" + type_so + "/" + shipp + "/" + cust_ctg + "/" + grade + "/" + kode_pc + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_cre"]').val(data.no_coa);
			$('[name="nama_coa_cre"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_dp() 
{	

	let no_invoice   = $('[name="inv_number1"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	let kode_pc 	 = $('[name="profit_ctr_h"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg + ' ' + grade + ' ' + kode_pc);

	$.ajax({
		url: "getcoa_dp/" + type_so + "/" + shipp + "/" + cust_ctg + "/" + grade + "/" + kode_pc + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_dp"]').val(data.no_coa);
			$('[name="nama_coa_dp"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_pot() 
{	

	let no_invoice   = $('[name="inv_number1"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	let kode_pc 	 = $('[name="profit_ctr_h"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg + ' ' + grade + ' ' + kode_pc);

	$.ajax({
		url: "getcoa_pot/" + type_so + "/" + shipp + "/" + cust_ctg + "/" + grade + "/" + kode_pc + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_pot"]').val(data.no_coa);
			$('[name="nama_coa_pot"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_ppn() 
{	

	let no_invoice   = $('[name="inv_number1"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	let kode_pc 	 = $('[name="profit_ctr_h"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg + ' ' + grade + ' ' + kode_pc);

	$.ajax({
		url: "getcoa_ppn/" + type_so + "/" + shipp + "/" + cust_ctg + "/" + grade + "/" + kode_pc + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_ppn"]').val(data.no_coa);
			$('[name="nama_coa_ppn"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getrate() 
{	

	let no_invoice   = $('[name="inv_number1"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();

	console.log(inv_date);

	$.ajax({
		url: "getrate/" + inv_date + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="inv_rate"]').val(data.rate);
			console.log( data.rate );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}


//ubah desember
function save_invoice() {
	
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let dp		 	 = $('[name="dp"]').val();
	let profit_ctr	 = $('[name="txt_mdl_pc"]').val();
	update_invoice_header();
	simpan_invoice_detail();
	simpan_invoice_pot();
	update_status_bppb();


	// console.log(vat + ' ' + diskon + ' ' + dp);	
	//	
	$('#modal-simpan-invoice').modal('hide');
	
}

//ubah desember
function at_debit_inv() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="id_cust"]').val();
	var buyer 	 		= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="grandtotal"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_number1').val(),
		"tgl_journal": $('#inv_date').val(),
		"type_journal": 'Invoice',
		"no_coa": $('#no_coa_deb').val(),
		"nama_coa": $('#nama_coa_deb').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": $('#grandtotal').val(),
		"credit": '0',
		"debit_idr":total_idr,			
		"credit_idr":'0',
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '',
		"created_at":'',
		"updated_at": '', 
		"profit_center": $('#profit_ctr_h').val(),									

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_debit_inv/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}

//ubah desember
function at_pot_inv() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="id_cust"]').val();
	var buyer 	 		= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="discount"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_number1').val(),
		"tgl_journal": $('#inv_date').val(),
		"type_journal": 'Invoice',
		"no_coa": $('#no_coa_pot').val(),
		"nama_coa": $('#nama_coa_pot').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": $('#discount').val(),
		"credit": '0',
		"debit_idr":total_idr,			
		"credit_idr":'0',
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 	
		"created_at":'',
		"updated_at": '', 
		"profit_center": $('#profit_ctr_h').val(),								

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_pot_inv/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


//ubah desember
function at_dp_inv() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="id_cust"]').val();
	var buyer 	 		= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="dp"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_number1').val(),
		"tgl_journal": $('#inv_date').val(),
		"type_journal": 'Invoice',
		"no_coa": $('#no_coa_dp').val(),
		"nama_coa": $('#nama_coa_dp').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": $('#dp').val(),
		"credit": '0',
		"debit_idr":total_idr,			
		"credit_idr":'0',
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 	
		"created_at":'',
		"updated_at": '', 
		"profit_center": $('#profit_ctr_h').val(),								

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_dp_inv/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}

//ubah desember
function at_credit_inv() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="id_cust"]').val();
	var buyer 	 		= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="total"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_number1').val(),
		"tgl_journal": $('#inv_date').val(),
		"type_journal": 'Invoice',
		"no_coa": $('#no_coa_cre').val(),
		"nama_coa": $('#nama_coa_cre').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": '0',
		"credit": $('#total').val(),
		"debit_idr":'0',			
		"credit_idr":total_idr,
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 	
		"created_at":'',
		"updated_at": '', 
		"profit_center": $('#profit_ctr_h').val(),								

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_credit_inv/" ,		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


//ubah desember
function at_ppn_inv() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="id_cust"]').val();
	var buyer 	 		= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="vat"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_number1').val(),
		"tgl_journal": $('#inv_date').val(),
		"type_journal": 'Invoice',
		"no_coa": $('#no_coa_ppn').val(),
		"nama_coa": $('#nama_coa_ppn').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": '0',
		"credit": $('#vat').val(),
		"debit_idr":'0',			
		"credit_idr":total_idr,
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 	
		"created_at":'',
		"updated_at": '', 
		"profit_center": $('#profit_ctr_h').val(),								

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_ppn_inv/" ,		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


function update_invoice_header() { 
	
	var id_inv  = $('[name="id_inv"]').val()
	var no_inv  = $('[name="inv_number1"]').val()
	var pph     = $('[name="pph"]').val()
	var id_pph  = $('[name="id_pph"]').val()
	var id_top  = $('[name="id_top"]').val()
	var id_bank = $('[name="id_bank"]').val()
	var type_so = $('[name="type_so"]').val()
	var no_coa = $('[name="no_coa_deb"]').val()
	var nama_coa = $('[name="nama_coa_deb"]').val()

	var formData = {
		"id_inv": id_inv,
		"inv_number1": no_inv,
		"pph": pph,
		"id_pph": id_pph,
		"id_top": id_top,
		"id_bank": id_bank,
		"type_so": type_so,
		"no_coa_deb": no_coa,
		"nama_coa_deb": nama_coa,

	};
	
	$.ajax({						
		url: "update_invoice_header/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}
//ubah september
function update_status_bppb() { 

	var table = document.getElementById("table-sj");
	for (var i = 1; i < (table.rows.length); i++) {	
				//   
				var id_bppb = table.rows[i].cells[0].innerHTML
				var curr = table.rows[i].cells[11].innerHTML
				var no_invoice = $('[name="id_inv"]').val()
                //
                var formData = {
                	"id_bppb": id_bppb,
                	"curr": curr,
                	"no_invoice": no_invoice,

                };
				//
				$.ajax({						
					url: "update_status_bppb/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Bppb'
						} else {
							msg = 'Error Update Bppb'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Bppb' + jqXHR.text
					}
				});   	
				//					
			}				
		}

		function simpan_invoice_detail() 
		{ 	

			return new Promise(resolve => {		
				setTimeout(() => {
					var msg
					var data = [];		

					var table = document.getElementById("table-sj");
					for (var i = 1; i < (table.rows.length); i++) {

						data.push({		
							"id_book_invoice": $('#id_inv').val(),
							"id_bppb": table.rows[i].cells[0].innerHTML,
							"so_number": table.rows[i].cells[1].innerHTML,
							"bppb_number": table.rows[i].cells[2].innerHTML,	
							"sj_date": table.rows[i].cells[3].innerHTML,					
							"shipp_number":table.rows[i].cells[4].innerHTML,
							"ws": table.rows[i].cells[5].innerHTML,
							"styleno": table.rows[i].cells[6].innerHTML,
							"product_group": table.rows[i].cells[7].innerHTML,
							"product_item": table.rows[i].cells[8].innerHTML,
							"color": table.rows[i].cells[9].innerHTML,
							"size": table.rows[i].cells[10].innerHTML,
							"curr": table.rows[i].cells[11].innerHTML,
							"uom": table.rows[i].cells[12].innerHTML,
							"qty": table.rows[i].cells[13].innerHTML,
							"unit_price": table.rows[i].cells[14].innerHTML,			
							"disc": table.rows[i].cells[15].innerHTML,	
							"total_price": table.rows[i].cells[16].innerHTML, 									

						})		
					}

					var fdata = {
						'data_table': data
					}
					$.ajax({				
						url: "simpan_invoice_detail/",
						type: "POST",
						data: fdata,
						dataType: "JSON",
						success: function (data) {

					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
					resolve({
						msg: msg,
					});

				}, 100);
			});  

		}

		function simpan_invoice_pot() { 

			return new Promise(resolve => {		
				setTimeout(() => {
					var msg
					var data = [];		
            //
            var id_book_invoice = $('#id_inv').val();
            var total           = $('#total').val();
            var discount        = $('#discount').val();
            var dp              = $('#dp').val();
            var retur           = $('#return').val();
            var twot            = $('#twot').val();
            var vat             = $('#vat').val();
            var grand_total     = $('#grandtotal').val();
			//			
			data.push({		
				"id_book_invoice": id_book_invoice,
				"total": total,
				"discount": discount,	
				"dp": dp,					
				"retur": retur,
				"twot": twot,
				"vat": vat,	
				"grand_total": grand_total,																
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_pot/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					// Delete Table Invoice Detail Temporary
					delete_invoice_detail_temporary();
					// Print Preview Invoice
					let id_invoice = $('[name="id_inv"]').val();
					print_invoice(id_invoice);

					let profit_center = $('[name="profit_ctr_h"]').val();
					if (profit_center == 'NAK') {
						print_invoice_knitting(id_invoice);
					}
                    // Reload Page
                    window.location.href = window.location.href;

                },
                error: function (jqXHR, textStatus, errorThrown) {
                	msg = 'Error Input Detail' + jqXHR.text
                }
            });
			resolve({
				msg: msg,
			});

		}, 100);
			});

		}

// ── List Invoice: DataTables + loader ────────────────────────────────────────
// Bentuknya sama dengan List Debit Note (dn_list_*): datanya diambil sekali
// lewat Search, lalu pencarian, urutan & halaman ditangani DataTables.
var INV_LIST_DT = null;
var INV_LIST_DATA = [];
var INV_LIST_MODE_HP = null;
// Halaman tabel yang harus dipakai lagi sesudah data selesai dimuat. Diisi
// cuma waktu memulihkan tampilan (lihat inv_list_pulihkan), bukan waktu user
// menekan Search sendiri - kalau Search ditekan, wajar mulai dari halaman 1.
var INV_LIST_HALAMAN = -1;
var INV_LIST_KUNCI = 'inv_list_filter';

function inv_list_mode_hp(lebar) {
	return (lebar || $(window).width()) < 768;
}

// ── Mengingat tampilan terakhir ──────────────────────────────────────────────
// Menekan Create membuka halaman lain, dan tombol Back memuat ulang List
// Invoice dari nol - filternya harus diisi & dicari ulang. Isian filternya
// dititipkan di sessionStorage (umur satu tab, tidak ikut tersimpan permanen),
// lalu dipulihkan waktu halaman ini dibuka lagi. Kotak pencarian, urutan,
// jumlah baris, dan halamannya diurus DataTables lewat stateSave.
function inv_list_simpan_filter() {
	try {
		sessionStorage.setItem(INV_LIST_KUNCI, JSON.stringify({
			customer: $('#customer').val(),
			status: $('#status').val(),
			from: $('#filter_from').val(),
			to: $('#filter_to').val()
		}));
	} catch (e) { /* penyimpanan browser dimatikan - biarkan saja */ }
}

function inv_list_baca_filter() {
	try {
		var isi = sessionStorage.getItem(INV_LIST_KUNCI);
		return isi ? JSON.parse(isi) : null;
	} catch (e) { return null; }
}

// Buka layar Edit Invoice di tab yang sama. Filter daftarnya dititipkan dulu,
// jadi tombol Back (atau Back to List sesudah menyimpan) kembali ke daftar
// yang tadi - bukan daftar kosong.
function inv_list_ke_edit(id) {
	inv_list_simpan_filter();
	location.href = 'edit_invoice_v2/' + id;
}

// Dipanggil sekali waktu halaman dibuka.
function inv_list_pulihkan() {
	var f = inv_list_baca_filter();
	if (!f) { return; }

	if (f.from) { $('#filter_from').val(f.from); }
	if (f.to) { $('#filter_to').val(f.to); }
	// select2 baru menampilkan pilihannya sesudah 'change' - kalau select2-nya
	// belum dipasang, trigger ini tidak berpengaruh apa-apa.
	if (f.customer) { $('#customer').val(f.customer).trigger('change'); }
	if (f.status) { $('#status').val(f.status).trigger('change'); }

	var st = INV_LIST_DT ? INV_LIST_DT.state.loaded() : null;
	var panjang = INV_LIST_DT ? INV_LIST_DT.page.len() : 0;
	INV_LIST_HALAMAN = (st && st.start && panjang > 0) ? Math.floor(st.start / panjang) : -1;

	cari_invoice();
}

function inv_list_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

// Sel yang boleh kosong (mis. Doc Number) diisi garis, supaya kolomnya tidak
// terlihat melompong - sama seperti Created By yang belum tercatat.
function inv_list_isi(v) {
	var s = String(v === null || v === undefined ? '' : v).trim();
	return s ? inv_list_teks(s) : '<span class="inv-kosong">-</span>';
}

// Nomor invoice = pintu ke detailnya. Tombol mata di kolom Action dihapus -
// satu pintu saja supaya tidak ada dua tombol dengan tujuan sama. Di bawahnya
// diberi penanda kalau invoice itu belum punya lampiran.
function inv_list_nomor(item) {
	return '<span class="dn-no-link" role="button" tabindex="0" title="Show detail" onclick="inv_detail_buka('
		+ inv_list_teks(item.id) + ')">' + inv_list_teks(item.no_invoice) + '</span>'
		+ inv_list_tanda_dokumen(item.jml_dokumen, item.status);
}

// Belum ada lampiran: selagi masih DRAFT/POST cuma pengingat (abu), di FIRST
// APPROVED jadi peringatan (merah) - tinggal itu kesempatan terakhir
// melengkapinya sebelum approval kedua.
//
// Yang sudah SECOND APPROVED / CANCEL tidak ditandai: lampirannya memang
// sudah tidak bisa ditambah lagi (lihat inv_doc_bisa_diubah di Model_nag),
// jadi penandanya cuma jadi ramai - apalagi invoice lama semuanya dibuat
// sebelum fitur lampiran ada.
function inv_list_tanda_dokumen(jumlah, status) {
	var s = String(status || '').trim().toUpperCase();
	var bisa = (s === 'DRAFT' || s === 'POST' || s === 'FIRST APPROVED');
	if (+jumlah > 0 || !bisa) { return ''; }
	var mendesak = (s === 'FIRST APPROVED');
	return '<span class="dn-tanpa-doc' + (mendesak ? ' is-perhatian' : '') + '" title="'
		+ (mendesak ? 'Already in approval but has no attachment' : 'No attachment yet')
		+ '"><i class="fas fa-' + (mendesak ? 'exclamation-circle' : 'paperclip') + '"></i> No attachment</span>';
}

// Kolom Created By: nama pembuat invoice di atas, tanggal & jam di bawahnya.
// Invoice lama (sebelum pembuatnya mulai dicatat, pertengahan Juni 2026)
// kolomnya kosong - ditampilkan sebagai garis, bukan dibiarkan melompong.
function inv_list_dibuat(item) {
	var nama = String(item.invoice_by || '').trim();
	if (!nama) { return '<span class="inv-kosong">-</span>'; }
	var waktu = String(item.dibuat_tgl || '').trim();
	return '<div class="inv-dibuat"><b>' + inv_list_teks(nama) + '</b>'
		+ (waktu ? '<small>' + inv_list_teks(waktu) + '</small>' : '') + '</div>';
}

// Pil status - kelasnya sama dengan yang dipakai Debit Note.
function inv_list_status(status) {
	var s = String(status || '').trim().toUpperCase();
	var kelas = 'is-lain';
	if (s === 'POST') { kelas = 'is-post'; }
	else if (s === 'FIRST APPROVED') { kelas = 'is-first'; }
	else if (s.indexOf('SECOND') === 0) { kelas = 'is-second'; }
	else if (s === 'CANCEL' || s === 'CANCELED' || s === 'CANCELLED') { kelas = 'is-batal'; }
	return '<span class="dn-badge ' + kelas + '">' + inv_list_teks(status) + '</span>';
}

// Tombol per baris: Edit, Print, Export, Cancel - semuanya kelihatan, hanya
// labelnya dilepas (ikon + tooltip) supaya kolom Action tidak jadi kolom
// paling lebar. Tombol Detail dihilangkan: detailnya dibuka dengan mengklik
// nomor invoice-nya.
function inv_list_aksi(item) {
	var id = inv_list_teks(item.id);
	var no = inv_list_teks(item.no_invoice);
	var status = inv_list_teks(item.status);
	var post = String(item.status || '').trim().toUpperCase() === 'POST';
	// Cetakan "Invoice Knitting" hanya ada di NAK.
	var nak = String(item.profit_center || '').trim().toUpperCase() === 'NAK';
	// Rekap per PO cuma ada di dokumen Commercial Invoice export - knitting
	// memakai bentuk invoice lokal walaupun shipment-nya export, jadi ikut
	// dikecualikan. Lihat Arnag::_cetak_export().
	var ekspor = String(item.shipp || '').trim().toUpperCase() === 'EXPORT';

	var pilihan = function (aksi, ikon, judul, ket) {
		return '<a class="dropdown-item" href="#" onclick="' + aksi + ' return false;">'
			+ '<i class="fa ' + ikon + '"></i><span><b>' + judul + '</b><small>' + ket + '</small></span></a>';
	};

	// Pilihan pertama = desain baru (gaya Debit Note), pilihan kedua = cetakan
	// lama untuk invoice yang sudah terlanjur beredar dengan tampilan itu.
	var cetak = '<div class="btn-group dropdown">'
		+ '<button type="button" class="btn btn-primary btn-sm dn-aksi-ikon dropdown-toggle" data-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false" title="Print">'
		+ '<i class="fa fa-print"></i></button>'
		+ '<div class="dropdown-menu inv-menu">'
		+ pilihan('print_invoice_v2(' + id + ');', 'fa-file-invoice', 'Invoice', 'New layout, same as Debit Note')
		+ (ekspor && !nak
			? pilihan('print_invoice_summary_po(' + id + ');', 'fa-file-pdf', 'Invoice (Summary PO)', 'New layout plus summary per PO')
			: '')
		+ pilihan('print_invoice(' + id + ');', 'fa-file-alt', 'Invoice (Classic)', 'Previous layout')
		+ (nak
			? pilihan('print_invoice_knitting_v2(' + id + ');', 'fa-scroll', 'Invoice Knitting', 'New layout, knitting format (NAK)')
				+ pilihan('print_invoice_knitting(' + id + ');', 'fa-file-alt', 'Invoice Knitting (Classic)', 'Previous layout')
			: '')
		+ '</div></div>';

	// Excel-nya sama polanya dengan Print: bentuk baru (mengikuti PDF desain
	// baru) dan bentuk Classic yang lama, plus berkas knitting khusus NAK.
	var xls = '<div class="btn-group dropdown">'
		+ '<button type="button" class="btn btn-success btn-sm dn-aksi-ikon dropdown-toggle" data-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false" title="Export to Excel">'
		+ '<i class="fas fa-file-excel"></i></button>'
		+ '<div class="dropdown-menu inv-menu">'
		+ pilihan('export_excel_invoice_v2(' + id + ');', 'fa-file-invoice', 'Invoice', 'New layout, same as the PDF')
		+ pilihan('export_to_excel_invoice(' + id + ');', 'fa-file-alt', 'Invoice (Classic)', 'Previous layout')
		+ (nak
			? pilihan('export_excel_invoice_v2(' + id + ', \'knitting\');', 'fa-scroll', 'Invoice Knitting', 'New layout, knitting format (NAK)')
			: '')
		+ '</div></div>';

	// Sudah FIRST APPROVED: isinya tidak boleh diubah lagi, tapi supporting
	// document masih boleh dilengkapi - sesudah approval kedua tidak bisa.
	// Layarnya sama dengan Edit, bedanya semua isian dikunci.
	if (String(item.status || '').trim().toUpperCase() === 'FIRST APPROVED') {
		return '<div class="dn-aksi">'
			+ '<button type="button" class="btn btn-secondary btn-sm dn-aksi-ikon" title="Supporting documents"'
			+ ' onclick="inv_list_ke_edit(' + id + ')"><i class="fas fa-paperclip"></i></button>'
			+ cetak + xls
			+ '</div>';
	}

	// Edit & Cancel cuma untuk invoice yang masih POST - sama seperti dulu.
	if (post) {
		return '<div class="dn-aksi">'
			// Layar Edit yang alurnya sama dengan Create Invoice. Dibuka di tab
			// yang sama supaya tombol Back kembali ke daftar ini lengkap dengan
			// filternya. Layar edit lama tetap ada di 'edit_invoice/<id>'.
			+ '<button type="button" class="btn btn-warning btn-sm dn-aksi-ikon" title="Edit" onclick="inv_list_ke_edit(' + id + ')">'
			+ '<i class="fas fa-edit"></i></button>'
			+ cetak + xls
			+ '<button type="button" class="btn btn-danger btn-sm dn-aksi-ikon" title="Cancel" onclick="cancel_invoice(\''
			+ id + '\',\'' + no + '\',\'' + status + '\')">'
			+ '<i class="fas fa-ban"></i></button>'
			+ '</div>';
	}
	return '<div class="dn-aksi">' + cetak + xls + '</div>';
}

// Menu Print di dalam tabel ber-scroll ikut terpotong kotak gulirnya. Waktu
// dibuka, menunya dititipkan ke <body> dan ditaruh tepat di bawah tombol;
// begitu ditutup dikembalikan lagi ke tempat asalnya.
function inv_list_dropdown_lepas() {
	$(document)
		.off('show.bs.dropdown.invdrop hidden.bs.dropdown.invdrop')
		.on('show.bs.dropdown.invdrop', '#inv-list-area .dn-aksi .dropdown', function () {
			var tombol = $(this).children('.dropdown-toggle')[0];
			var $menu = $(this).find('.dropdown-menu');
			if (!tombol || !$menu.length) { return; }
			var r = tombol.getBoundingClientRect();
			var lebar = $menu.outerWidth() || 200;
			$menu.data('invAsal', this).appendTo('body').css({
				position: 'fixed',
				top: Math.round(r.bottom + 2) + 'px',
				left: Math.round(Math.min(r.left, $(window).width() - lebar - 8)) + 'px',
				margin: 0,
				zIndex: 1080
			});
		})
		.on('hidden.bs.dropdown.invdrop', '#inv-list-area .dn-aksi .dropdown', function () {
			var $menu = $('body > .dropdown-menu').filter(function () {
				return $(this).data('invAsal') !== undefined;
			});
			$menu.each(function () {
				var asal = $(this).data('invAsal');
				$(this).removeAttr('style').removeData('invAsal').appendTo(asal);
			});
		});
}

function inv_list_loading(tampil) {
	$('#inv-list-area').toggleClass('is-muat-ulang', !!tampil && !!INV_LIST_DT && INV_LIST_DT.rows().count() > 0);
	$('#inv-list-loader').toggleClass('show', !!tampil);
}

// Bayangan kolom Action dinyalakan hanya kalau tabelnya memang masih bisa
// digeser ke kanan - sama seperti di List Debit Note.
function inv_list_tandai_geser() {
	var el = $('#inv-list-area .dataTables_scrollBody')[0];
	$('#inv-list-area').toggleClass('is-ada-kanan',
		!!el && !INV_LIST_MODE_HP && el.scrollLeft + el.clientWidth < el.scrollWidth - 1);
}

function inv_list_dt(lebar) {
	var hp = inv_list_mode_hp(lebar);
	if (INV_LIST_DT && INV_LIST_MODE_HP === hp) { return INV_LIST_DT; }

	if (INV_LIST_DT) {
		INV_LIST_DT.destroy();
		$('#table-invoice tbody').empty();
	}
	INV_LIST_MODE_HP = hp;
	inv_list_dropdown_lepas();
	// Nomor invoice juga bisa dibuka lewat papan ketik.
	$('#inv-list-area').off('keydown.invlist').on('keydown.invlist', '.dn-no-link', function (e) {
		if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
	});

	INV_LIST_DT = $('#table-invoice').DataTable({
		responsive: hp,
		scrollX: !hp,
		autoWidth: false,
		// Kotak pencarian, urutan, jumlah baris & halaman diingat selama tab
		// browsernya masih terbuka (stateDuration -1 = sessionStorage), supaya
		// kembali dari Create Invoice tampilannya sama seperti tadi.
		stateSave: true,
		stateDuration: -1,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		order: [[2, 'desc']],
		// Susunan kolom pernah berubah (Inv Date pindah ke depan, Create Date
		// jadi Created By, Status & Amount ditukar, lalu Inv Number 2 disisipkan
		// jadi kolom ke-2). Tanpa penanda ini, urutan tersimpan dari susunan
		// lama akan dipakai di kolom yang salah.
		stateSaveParams: function (s, data) { data.invKolom = 3; },
		stateLoadParams: function (s, data) { if (data.invKolom !== 3) { return false; } },
		columnDefs: [
			// Sel nomor invoice berisi tautan + penanda lampiran; yang dipakai
			// mengurutkan & mencari cuma nomornya.
			{
				targets: 0,
				render: function (data, type) {
					if (type === 'display' || type === 'export') { return data; }
					return $('<div>').html(data).find('.dn-no-link').text() || data;
				}
			},
			// Inv Number 2 sering kosong - selnya berisi garis, jadi yang dicari
			// & diurutkan harus teksnya, bukan tagnya. Sama seperti Doc Number.
			{ targets: 1, type: 'html' },
			// Doc Number bisa berisi garis (kosong) - 'html' bikin DataTables
			// mengurutkan & mencari berdasarkan teksnya, bukan tagnya.
			{ targets: 7, type: 'html' },
			// Created By berisi nama + waktu; dicari & diurutkan pakai teksnya saja.
			{
				targets: 8,
				render: function (data, type) {
					if (type === 'display' || type === 'export') { return data; }
					return $('<div>').html(data).text() || data;
				}
			},
			{ targets: 9, className: 'dn-angka' },
			{ targets: 10, type: 'html', className: 'dn-tengah' },
			{ targets: 11, orderable: false, searchable: false, className: 'dn-tengah' + (hp ? ' all' : '') },
			// Mode HP: kolom yang dilipat ditentukan di sini (sel tabelnya nowrap,
			// jadi Responsive tidak bisa menghitungnya sendiri).
			{ targets: hp ? [1, 3, 4, 5, 6, 7, 8, 9, 10] : [], className: 'none' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No invoice matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-file-invoice"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet - set the filter above, then click Search.</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	$('#table-invoice').off('.invlist')
		.on('draw.dt.invlist column-sizing.dt.invlist', inv_list_tandai_geser)
		.on('page.dt.invlist', function () {
			var area = document.getElementById('inv-list-area');
			if (area && area.getBoundingClientRect().top < 0) {
				area.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	if (!hp) {
		$('#inv-list-area .dataTables_scrollBody').off('scroll.invlist').on('scroll.invlist', inv_list_tandai_geser);
	}

	if (INV_LIST_DATA.length) {
		INV_LIST_DT.rows.add(INV_LIST_DATA).draw();
	}
	if (!hp) { INV_LIST_DT.columns.adjust(); }
	inv_list_tandai_geser();

	$(window).off('resize.invlist').on('resize.invlist', function () {
		if (inv_list_mode_hp() !== INV_LIST_MODE_HP) {
			inv_list_dt();
		} else if (!INV_LIST_MODE_HP) {
			INV_LIST_DT.columns.adjust();
		}
		inv_list_tandai_geser();
	});
	return INV_LIST_DT;
}

function cari_invoice() {
	var $tombol = $('#find_invoice');
	// Permintaan sebelumnya belum selesai - jangan menembak dua kali.
	if ($tombol.prop('disabled')) { return; }

	var dt = inv_list_dt();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	var id_customer = $('#customer').val();
	var status = $('#status').val();

	// Filter terakhir diingat - dipakai lagi kalau halaman ini dibuka ulang
	// (mis. sesudah menekan Create lalu Back).
	inv_list_simpan_filter();

	inv_list_loading(true);
	$tombol.prop('disabled', true).attr('aria-busy', 'true')
		.find('i').removeClass('fa-search').addClass('fa-circle-notch fa-spin');

	$.ajax({
		url: "cari_invoice/" + from + "/" + to + "/" + id_customer + "/" + status + "/",
		type: "GET",
		dataType: "JSON",
		complete: function () {
			inv_list_loading(false);
			$tombol.prop('disabled', false).removeAttr('aria-busy')
				.find('i').removeClass('fa-circle-notch fa-spin').addClass('fa-search');
		},
		success: function (response) {
			var baris = [];
			$.each(response || [], function (i, item) {
				// Urutan kolom = urutan <th> di listinvoice.php
				baris.push([
					inv_list_nomor(item),
					inv_list_isi(item.no_invoice_2),
					inv_list_teks(item.inv_date),
					inv_list_teks(item.type),
					inv_list_teks(item.customer),
					inv_list_teks(item.shipp),
					inv_list_teks(item.doc_type),
					inv_list_isi(item.doc_number),
					inv_list_dibuat(item),
					inv_list_teks(item.amount),
					inv_list_status(item.status),
					inv_list_aksi(item)
				]);
			});

			// Disimpan supaya waktu layar berganti mode (HP <-> desktop) tabelnya
			// bisa dibangun ulang tanpa minta data lagi ke server.
			INV_LIST_DATA = baris;
			dt.clear();
			if (baris.length) { dt.rows.add(baris); }
			dt.draw();

			// Halaman terakhir baru bisa dipakai lagi sesudah barisnya masuk -
			// waktu DataTables dipasang, tabelnya masih kosong.
			if (INV_LIST_HALAMAN > 0 && INV_LIST_HALAMAN < dt.page.info().pages) {
				dt.page(INV_LIST_HALAMAN).draw(false);
			}
			INV_LIST_HALAMAN = -1;

			if (!INV_LIST_MODE_HP) { dt.columns.adjust(); }
		},
		error: function () {
			alert('Error get data from ajax');
		}
	});
}
function UpdateInvoice(id, status, inv_date) {

	console.log(id);
	if (status != "POST") { 
		muncul_pesan();
	} else {
	//	
	$('.form-group').removeClass('has-error');
	$('.help-block').empty();

	$.ajax({
		url: "getTopInvoice/" + id,
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			console.log(response);

			var invoice = response.data;
			var topList = response.top_options;
			let dateObj = new Date(inv_date);

			dateObj.setDate(dateObj.getDate() + parseInt(invoice.top));

			let yyyy = dateObj.getFullYear();
			let mm = String(dateObj.getMonth() + 1).padStart(2, '0');
			let dd = String(dateObj.getDate()).padStart(2, '0');
			let due_date = `${yyyy}-${mm}-${dd}`;

			$('#due_date').val(due_date);

			$('#id_book_inv').val(invoice.id);	
			$('#no_inv').val(invoice.no_invoice);
			$('#id_customer').val(invoice.id_customer);
			$('#inv_date').val(inv_date);

			var $topSelect = $('#top_inv');
			$topSelect.empty();
			$topSelect.append('<option value="" disabled selected>Pilih TOP</option>');

			topList.forEach(function (top) {
				var selected = (top.id == invoice.id_top) ? 'selected' : '';
				$topSelect.append('<option value="' + top.id + '" data-top="' + top.top + '" ' + selected + '>' + top.type + ' - ' + top.top + ' Days</option>');
			});
			$topSelect.append('<option value="lainnya">Lainnya (Input Manual)</option>');

			$('#modal-update').modal('show');
		}
		,
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

}

$('#top_inv').on('change', function () {
	var selectedVal = $(this).val();

	if (selectedVal === 'lainnya') {
		$('#top_manual').show();
	} else {
		$('#top_manual').hide();

        // Hitung due date kalau pilih dari dropdown
        var selectedTop = $(this).find(':selected').data('top');
        var invDateStr = $('#inv_date').val();

        if (!invDateStr) return;

        let topDays = parseInt(selectedTop);
        if (isNaN(topDays) || topDays === 0) {
        	$('#due_date').val(invDateStr);
        } else {
        	let dateObj = new Date(invDateStr);
        	dateObj.setDate(dateObj.getDate() + topDays);

        	let yyyy = dateObj.getFullYear();
        	let mm = String(dateObj.getMonth() + 1).padStart(2, '0');
        	let dd = String(dateObj.getDate()).padStart(2, '0');
        	let due_date = `${yyyy}-${mm}-${dd}`;
        	$('#due_date').val(due_date);
        }
    }
});

$('#top_manual').on('input', function () {
	const topManual = parseInt($(this).val());
	const invDateStr = $('#inv_date').val();

	if (!invDateStr || isNaN(topManual)) {
		$('#due_date').val(invDateStr);
		return;
	}

	const dateObj = new Date(invDateStr);
	dateObj.setDate(dateObj.getDate() + topManual);

	const yyyy = dateObj.getFullYear();
	const mm = String(dateObj.getMonth() + 1).padStart(2, '0');
	const dd = String(dateObj.getDate()).padStart(2, '0');

	const dueDate = `${yyyy}-${mm}-${dd}`;
	$('#due_date').val(dueDate);
});



function submitUpdateTOP() {
	var id = $('#id_book_inv').val();
	var top_id = $('#top_inv').val();
	var top_manual = $('#top_manual').val();
	var id_customer = $('#id_customer').val();

	var isManual = $('#top_manual').is(':visible') && top_manual !== '';

	$.ajax({
		url: 'update_top_invoice/',
		method: 'POST',
		data: {
			id_book_inv: id,
			top_inv: top_id,
			top_manual: isManual ? top_manual : '',
			id_customer: isManual ? id_customer : ''
		},
		dataType: 'json',
		success: function (response) {
			if (response.status) {
				$('#modal-update').modal('hide');
				$('#top_manual').hide().val('');
				$('#top_inv').val('').trigger('change');
				cari_invoice();
				cari_noinvoice();
			} else {
				alert('Gagal update: ' + response.message);
			}
		},
		error: function () {
			alert('Gagal menghubungi server');
		}
	});
}

function UpdateHeaderInv() {
	var inv_number1 = $('#inv_number1').val();
	var id = $('#inv_id').val();
	var top_id = $('#top_inv').val();
	var top_manual = $('#top_manual').val();
	var cust = $('#cust').val();
	var type = $('#type').val();
	var profit_center = $('#pc_invoice').val();
	var id_bank = $('#id_bank').val();
	var pph = $('#pph').val();
	var type_so = $('#type_so').val();

	console.log("inv_number1:", inv_number1);
	console.log("id:", id);
	console.log("top_id:", top_id);
	console.log("top_manual:", top_manual);
	console.log("cust:", cust);
	console.log("type:", type);
	console.log("profit_center:", profit_center);
	console.log("id_bank:", id_bank);
	console.log("pph:", pph);
	console.log("type_so:", type_so);

	var isManual = $('#top_manual').is(':visible') && top_manual !== '';

	$.ajax({
		url: BASE_URL + 'Arnag/update_invoice_h',
		method: 'POST',
		data: {
			id_book_inv: id,
			top_inv: top_id,
			type: type,
			profit_center: profit_center,
			id_bank: id_bank,
			pph: pph,
			type_so: type_so,
			top_manual: isManual ? top_manual : '',
			id_customer: cust
		},
		dataType: 'json',
		success: function (response) {
			if (response.status) {
				Swal.fire({
					title: 'Berhasil!',
					text: 'Data berhasil diupdate.',
					icon: 'success',
					confirmButtonText: 'OK'
				}).then((result) => {
					if (result.isConfirmed) {
                location.reload(); // reload halaman setelah klik OK
            }
        });
			} else {
				Swal.fire({
					title: 'Gagal!',
					text: response.message,
					icon: 'error',
					confirmButtonText: 'Tutup'
				});
			}
		},
		error: function (xhr, status, error) {
			Swal.fire({
				title: 'Error Server!',
				text: 'Terjadi kesalahan: ' + xhr.responseText,
				icon: 'error'
			});
		}

	});
}



function cari_inv_detail(id_inv) { 

	$('#table-inv-detail tbody tr').remove();		
	$('#modal-inv-detail').modal('show');
	$.ajax({		
		url: "cari_inv_detail/" + id_inv + "/",					
		type: "GET",
		dataType: "JSON",
		success: function (response) {

			var trHTML = '';
			$.each(response, function (i, item) { 			
				trHTML += '<tr>';										
				trHTML += '<td>' + item.so_number + "</td>";
				trHTML += '<td>' + item.bppb_Number + "</td>";	
				trHTML += '<td>' + item.shipp_number + "</td>";
				trHTML += '<td>' + item.ws + "</td>";
				trHTML += '<td>' + item.styleno + "</td>";
				trHTML += '<td>' + item.product_group + "</td>";
				trHTML += '<td>' + item.product_item + "</td>";
				trHTML += '<td>' + item.color + "</td>";
				trHTML += '<td>' + item.size + "</td>";
				trHTML += '<td>' + item.curr + "</td>";
				trHTML += '<td>' + item.uom + "</td>";
				trHTML += '<td>' + item.qty + "</td>";
				trHTML += '<td>' + item.unit_price + "</td>";	
				trHTML += '<td>' + item.disc + "</td>";				
				trHTML += '<td align="right">' + item.total_price + "</td>";				
				trHTML += '</tr>';
                //
                $('#inv_number_list').val(item.no_invoice)
				//				
			});

			$('#table-inv-detail').append(trHTML);

			cari_inv_pot(id_inv);						

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

}

function cari_inv_pot(id_inv_pot){ 

	$('#mdl_total_det').val("");
	$('#mdl_discount_det').val("");
	$('#mdl_dp_det').val("");
	$('#mdl_return_det').val("");
	$('#mdl_twot_det').val("");
	$('#mdl_vat_det').val("");
	$('#mdl_grandtotal_det').val("");	

	$.ajax({		
		url: "cari_inv_pot/" + id_inv_pot + "/",					
		type: "GET",
		dataType: "JSON",
		success: function (response) {							

			$.each(response, function (i, item) { 

				$('#mdl_total_det').val(item.total);
				$('#mdl_discount_det').val(item.discount);
				$('#mdl_dp_det').val(item.dp);
				$('#mdl_return_det').val(item.retur);
				$('#mdl_twot_det').val(item.twot);
				$('#mdl_vat_det').val(item.vat);
				$('#mdl_grandtotal_det').val(item.grand_total);	

			});

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

}

function isNumber(evt) {

	var iKeyCode = (evt.which) ? evt.which : evt.keyCode
	if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57))
		return false;
	return true;	

}

function tampil_tanggal_1(){		
	$('[name="date1"]').val("");		
	$('#modal-show-date1').modal('show');	
}

function tampil_tanggal_2(){		
	$('[name="date2"]').val("");		
	$('#modal-show-date2').modal('show');	
}

function tambah_tanggal_1(){	
	$date1 = $('[name="reservationdate"]').val()
	$('[name="date1"]').val($date1);	    	
	$('#modal-show-date1').modal('hide');
}

function tambah_tanggal_2(){	
	$date2 = $('[name="reservationdate2"]').val()
	$('[name="date2"]').val($date2);	    	
	$('#modal-show-date2').modal('hide');
}

//ubah desember
// function modal_sum_total_sj(){

// 	add_value_tgl();
	
// 	var hanya_baca = document.getElementsByName("mdl_disc");
// 	var mdl_grade = document.getElementsByName("mdl_grade");
// 	var mdl_tgl_inv = document.getElementsByName("mdl_tgl_inv");
// 	var mdl_curr = document.getElementsByName("mdl_curr");		
// 	var input = document.getElementsByName("mdl_cek_sj");
// 	var total = 0;	
// 	var grade = '';
// 	var tgl_inv = '';
// 	var curr = '';	
// 	//    	
// 	for (var i = 0; i < input.length; i++) {
// 		for (var i = 0; i < mdl_grade.length; i++) {	
// 			for (var i = 0; i < hanya_baca.length;  i++){
// 				if (input[i].checked) {		
// 					hanya_baca[i].readOnly = false;			
// 					total += parseFloat(input[i].value);
// 					grade = mdl_grade[i].value;
// 					tgl_inv = mdl_tgl_inv[i].value;
// 					curr = mdl_curr[i].value;
// 				} else {				
// 					hanya_baca[i].readOnly = true;
// 					hanya_baca[i].value = '';
// 					modal_input_discount();
					
// 				}			

// 			}
// 		}

// 	}
//   	// alert(grade);
//   	var discount = $('[name="mdl_discount"]').val();
//   	var dp = $('[name="mdl_dp"]').val(); 
//   	var retur = $('[name="mdl_return"]').val(); 
//   	document.getElementsByName("grade_nya")[0].value = grade;	
//   	document.getElementsByName("tanggal_nya")[0].value = tgl_inv;
//   	document.getElementsByName("curr_nya")[0].value = curr;	 		
//   	document.getElementsByName("mdl_total")[0].value = total.toFixed(2);	
//   	document.getElementsByName("mdl_grandtotal")[0].value = (total-discount-dp-retur).toFixed(2);
//   	document.getElementsByName("mdl_twot")[0].value = (total-discount-dp-retur).toFixed(2);

//   }

function modal_sum_total_sj(){

    add_value_tgl();

    var hanya_baca = document.getElementsByName("mdl_disc");
    var mdl_grade  = document.getElementsByName("mdl_grade");
    var mdl_tgl_inv = document.getElementsByName("mdl_tgl_inv");
    var mdl_curr   = document.getElementsByName("mdl_curr");
    var input      = document.getElementsByName("mdl_cek_sj");

    var total = 0;    
    var grade = '';
    var tgl_inv = '';
    var curr = '';

    for (var i = 0; i < input.length; i++) {

        if (input[i].checked) {

            hanya_baca[i].readOnly = false;
            total += parseFloat(input[i].value) || 0;

            grade   = mdl_grade[i].value;
            tgl_inv = mdl_tgl_inv[i].value;
            curr    = mdl_curr[i].value;

        } else {

            hanya_baca[i].readOnly = true;
            hanya_baca[i].value = '';
        }
    }

    modal_input_discount();

    var discount = parseFloat($('[name="mdl_discount"]').val()) || 0;
    var dp       = parseFloat($('[name="mdl_dp"]').val()) || 0;
    var retur    = parseFloat($('[name="mdl_return"]').val()) || 0;

    document.getElementsByName("grade_nya")[0].value   = grade;
    document.getElementsByName("tanggal_nya")[0].value = tgl_inv;
    document.getElementsByName("curr_nya")[0].value    = curr;

    document.getElementsByName("mdl_total")[0].value      = total.toFixed(2);
    document.getElementsByName("mdl_grandtotal")[0].value = (total-discount-dp-retur).toFixed(2);
    document.getElementsByName("mdl_twot")[0].value       = (total-discount-dp-retur).toFixed(2);
}


//ubah september

function modal_sum_total_sodet(){
	
	var input = document.getElementsByName("mdl_cek_sodet");
	var total = 0;	
	//    	
	for (var i = 0; i < input.length; i++) {
		if (input[i].checked) {				
			total += parseFloat(input[i].value);

		} else {				

		}			

	}


	document.getElementsByName("mdl_total_sodet")[0].value = total.toFixed(2);	
	document.getElementsByName("mdl_total_sodet_h")[0].value = formatMoney(total.toFixed(2));	

}

function modal_input_discount(value){ 

	var input = document.getElementsByName("mdl_cek_sj");
	var total = 0;	
	//
	var arr = document.getElementsByName('mdl_disc');
	var tot = 0;
	for(var i = 0; i < arr.length; i++){
		for (var i = 0; i < input.length; i++) {
			if (input[i].checked) {
				total = parseFloat(input[i].value);
				if(parseFloat(arr[i].value))
					tot += parseFloat(arr[i].value) / 100 * total;	   

			} 
		}	        
	}		
	document.getElementById('mdl_discount').value = tot.toFixed(2);
	//Grand Total
	var total_sj = $('[name="mdl_total"]').val();
	var discount = $('[name="mdl_discount"]').val();
	var dp = $('[name="mdl_dp"]').val(); 
	var retur = $('[name="mdl_return"]').val(); 			
	document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur).toFixed(2);
	document.getElementsByName("mdl_twot")[0].value = (total_sj- discount-dp-retur).toFixed(2);

}

function modal_input_dp(){ 
	var total_sj = $('[name="mdl_total"]').val();
	var discount = $('[name="mdl_discount"]').val();
	var dp = $('[name="mdl_dp"]').val(); 
	document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp).toFixed(2);
	document.getElementsByName("mdl_twot")[0].value = (total_sj- discount-dp).toFixed(2);
}

function modal_input_retur() { 
	var total_sj = $('[name="mdl_total"]').val();
	var discount = $('[name="mdl_discount"]').val();
	var dp = $('[name="mdl_dp"]').val(); 
	var retur = $('[name="mdl_return"]').val(); 
	document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur).toFixed(2);
	document.getElementsByName("mdl_twot")[0].value = (total_sj- discount-dp-retur).toFixed(2);
}

//ubah september
function modal_input_dpcbd() { 
	var total_sj = $('[name="mdl_total"]').val();
	var discount = $('[name="mdl_discount"]').val();
	var dp = $('[name="mdl_dp"]').val() || 0; 
	var retur = $('[name="mdl_return"]').val() || 0; 
	var dp_cbd = $('[name="mdl_dpcbd"]').val(); 
	document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-dp_cbd).toFixed(2);
	document.getElementsByName("mdl_twot")[0].value = (total_sj- discount-dp-retur-dp_cbd).toFixed(2);
	// alert(dp_cbd);
}

function modal_input_vat(){ 

	var vat = 0.12; 
    //
    if ($('[name="check_vat"]').is(':checked')) {			
    	var total_sj = $('[name="mdl_total"]').val();
    	var discount = $('[name="mdl_discount"]').val();
    	var dp = $('[name="mdl_dp"]').val(); 
    	var retur = $('[name="mdl_return"]').val(); 	
    	var twot = (total_sj- discount-dp-retur).toFixed(2) * vat;
    	document.getElementsByName("mdl_vat")[0].value = (twot).toFixed(2);
			//document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-twot).toFixed(2);	
			document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur+twot).toFixed(2);	
		} else { 		
			var total_sj = $('[name="mdl_total"]').val();
			var discount = $('[name="mdl_discount"]').val();
			var dp = $('[name="mdl_dp"]').val(); 
			var retur = $('[name="mdl_return"]').val(); 
			document.getElementsByName("mdl_vat")[0].value = "0.00";
			document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur).toFixed(2);
		}
	}

	function modal_input_vat_baru(){ 

		var vat = 0.11; 
    //
    if ($('[name="check_vat_baru"]').is(':checked')) {			
    	var total_sj = $('[name="mdl_total"]').val();
    	var discount = $('[name="mdl_discount"]').val();
    	var dp = $('[name="mdl_dp"]').val(); 
    	var retur = $('[name="mdl_return"]').val(); 	
    	var twot = (total_sj- discount-dp-retur).toFixed(2) * vat;
    	document.getElementsByName("mdl_vat")[0].value = (twot).toFixed(2);
			//document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-twot).toFixed(2);	
			document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur+twot).toFixed(2);	
		} else { 		
			var total_sj = $('[name="mdl_total"]').val();
			var discount = $('[name="mdl_discount"]').val();
			var dp = $('[name="mdl_dp"]').val(); 
			var retur = $('[name="mdl_return"]').val(); 
			document.getElementsByName("mdl_vat")[0].value = "0.00";
			document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur).toFixed(2);
		}
	}

//ubah desember
function duplicate_data_so(){ 
	
	//Tambah Data Potongan Invoice
	var total       = $('[name="mdl_total"]').val();
	var discount    = $('[name="mdl_discount"]').val();
	var dp          = $('[name="mdl_dp"]').val(); 
	var retur       = $('[name="mdl_return"]').val(); 
	var twot        = $('[name="mdl_twot"]').val(); 
	var vat         = $('[name="mdl_vat"]').val(); 
	var grand_total = $('[name="mdl_grandtotal"]').val(); 
	var grade_nya 	= $('[name="grade_nya"]').val();
	var tanggal_nya = $('[name="tanggal_nya"]').val();
	var curr_nya 	= $('[name="curr_nya"]').val(); 	
	$('[name="total"]').val(total);
	$('[name="discount"]').val(discount);
	$('[name="dp"]').val(dp); 
	$('[name="return"]').val(retur); 
	$('[name="twot"]').val(twot); 
	$('[name="vat"]').val(vat); 
	$('[name="grandtotal"]').val(grand_total);
	$('[name="grade"]').val(grade_nya); 
	$('[name="inv_date"]').val(tanggal_nya); 
	$('[name="inv_curr"]').val(curr_nya); 	
	//Hapus Temporary Table Detail SJ
	//Simpan Table SJ Temp
	// delete_invoice_detail_temporary()	
	simpan_invoice_detail_temporary();	

}

function simpan_data_detail_inv(){ 
	
	//Tambah Data Potongan Invoice
	var total       = $('[name="mdl_total"]').val();
	var discount    = $('[name="mdl_discount"]').val();
	var dp          = $('[name="mdl_dp"]').val(); 
	var retur       = $('[name="mdl_return"]').val(); 
	var twot        = $('[name="mdl_twot"]').val(); 
	var vat         = $('[name="mdl_vat"]').val(); 
	var grand_total = $('[name="mdl_grandtotal"]').val(); 
	var grade_nya 	= $('[name="grade_nya"]').val();
	var tanggal_nya = $('[name="tanggal_nya"]').val();
	var curr_nya 	= $('[name="curr_nya"]').val(); 	
	$('[name="total"]').val(total);
	$('[name="discount"]').val(discount);
	$('[name="dp"]').val(dp); 
	$('[name="return"]').val(retur); 
	$('[name="twot"]').val(twot); 
	$('[name="vat"]').val(vat); 
	$('[name="grandtotal"]').val(grand_total);
	$('[name="grade"]').val(grade_nya); 
	$('[name="inv_date"]').val(tanggal_nya); 
	$('[name="inv_curr"]').val(curr_nya); 	
	//Hapus Temporary Table Detail SJ
	//Simpan Table SJ Temp
	// delete_invoice_detail_temporary()	
	simpan_invoice_detail_pot_edit();	

}

function simpan_invoice_detail_pot_edit() {
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];	
			var id_book_invoice = $('[name="inv_id"]').val();	

			$("#table-sj-2 input[name='mdl_cek_sj']:checked").each(function () {
				var rows = $(this).closest("tr")[0];

				$(this).closest('tr').find("input[name='mdl_disc']").each(function() {				
					var mdl_disc = this.value	

					$(this).closest('tr').find("input[name='cek_tgl']").each(function() {				
						var tgl_sj = this.value	

						data.push({		
							"id_book_invoice": id_book_invoice,	
							"so_number": rows.cells[1].innerHTML,
							"bppb_number": rows.cells[2].innerHTML,	
							"sj_date": tgl_sj,						
							"shipp_number": rows.cells[4].innerHTML,
							"ws": rows.cells[5].innerHTML,
							"styleno": rows.cells[6].innerHTML,
							"product_group": rows.cells[7].innerHTML,
							"product_item": rows.cells[8].innerHTML,
							"color": rows.cells[9].innerHTML,
							"size": rows.cells[10].innerHTML,
							"curr": rows.cells[11].innerHTML,
							"uom": rows.cells[12].innerHTML,
							"qty": rows.cells[13].innerHTML,
							"unit_price": rows.cells[14].innerHTML,			
							"disc": mdl_disc,
							"total_price": rows.cells[16].innerHTML, 				
							"id_bppb": rows.cells[0].innerHTML,	
							"stat_cancel": null,				
						})	

					});

				});

			});

			var total       = $('[name="mdl_total"]').val();
			var discount    = $('[name="mdl_discount"]').val();
			var dp          = $('[name="mdl_dp"]').val(); 
			var retur       = $('[name="mdl_return"]').val(); 
			var twot        = $('[name="mdl_twot"]').val(); 
			var vat         = $('[name="mdl_vat"]').val(); 
			var grand_total = $('[name="mdl_grandtotal"]').val(); 	

			var data2 = {
				'id_book_invoice': id_book_invoice,	
				'total': total,
				'discount': discount,
				'dp': dp,
				'retur': retur,
				'twot': twot,
				'vat': vat,
				'grand_total': grand_total
			};

			// console.log(data);
			// console.log(data2);
			var fdata = {
				'data_detail': data,
				'data_pot': data2
			}
			console.log(fdata);
			$.ajax({				
				url: BASE_URL + "Arnag/simpan_invoice_detail_pot_edit/",
				type: "POST",
				data: JSON.stringify(fdata),
				contentType: "application/json", 
				dataType: "json",
				success: function (data) {
					if (data.status) {
						Swal.fire({
							title: 'Berhasil!',
							text: 'Data Detail berhasil diupdate.',
							icon: 'success',
							confirmButtonText: 'OK'
						}).then((result) => {
							if (result.isConfirmed) {
								location.reload(); 
							}
						});
					} else {
						Swal.fire({
							title: 'Gagal!',
							text: response.message,
							icon: 'error',
							confirmButtonText: 'Tutup'
						});
					}
				},
				error: function (jqXHR, textStatus, errorThrown) {
					console.log(jqXHR.responseText); 
					alert('Error Input Detail: ' + errorThrown);
				}
			});

			resolve({
				msg: msg,
			});

		}, 100);
	});
}


//ubah desember
function cari_dpcbd_invoice_post(){

	$('#table-approval-invoicedp tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_dpcbd_invoice_post/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_pi + "</td>";					
					trHTML += '<td>' + item.date_pi + "</td>";	
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.peb + "</td>";
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.no_faktur_pajak + "</td>";	
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.amount + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_invdp_approv" id="pilih_invdp_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-invoicedp').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}

//ubah desember
function check_approv_dpinvoice(ele) { 

	var checkboxes = document.getElementsByTagName('input');
	if (ele.checked) {
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].type == 'checkbox'  && !(checkboxes[i].disabled) ) {
				checkboxes[i].checked = true;
			}
		}
	} else {
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].type == 'checkbox') {
				checkboxes[i].checked = false;
			}
		}
	}
}

//ubah desember
function modal_show_approve_invoicedp() { 

	var cek_inv = document.getElementsByName("pilih_invdp_approv");	
	for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-approve-invoicedp').modal('show');  
		    } 
		}	
	}

//ubah desember
function approve_invoicedp(){
	//
	var cek_inv = document.getElementsByName("pilih_invdp_approv");	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,			
                };
				//
				$.ajax({						
					url: "approve_invoicedp/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-approve-invoicedp').modal('hide');
				console.log(id_inv);  
				// window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}

//ubah desember
async function refresh_invdp(){
	await approve_invoicedp();
	alert("Invoice DP & CBD First Approved successfully");
	cari_dpcbd_invoice_post();
}

function approve_invoicedp_second(){
	var cek_inv = document.getElementsByName("pilih_invdp_approv");
	for (var i = 0; i < cek_inv.length; i++) {
		if (cek_inv[i].checked) {
			var formData = { "id_inv": cek_inv[i].value };
			$.ajax({
				url: "approve_invoicedp_second/",
				type: "POST",
				data: formData,
				dataType: "JSON",
				error: function (jqXHR) { msg = 'Error Update ' + jqXHR.text; }
			});
			$('#modal-approve-invoicedp').modal('hide');
		}
	}
}

async function refresh_invdp_second(){
	await approve_invoicedp_second();
	alert("Invoice DP & CBD Secondary Approved successfully");
	cari_dpcbd_invoice_second_approv();
}

function cari_dpcbd_invoice_second_approv(){
	$('#table-approval-invoicedp tbody tr').remove();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	$.ajax({
		url: "cari_dpcbd_invoice_second_approv/" + from + "/" + to + "/",
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';
				trHTML += '<td>' + item.no_pi + "</td>";
				trHTML += '<td>' + item.date_pi + "</td>";
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.shipp + "</td>";
				trHTML += '<td>' + item.peb + "</td>";
				trHTML += '<td>' + item.type + "</td>";
				trHTML += '<td>' + item.no_faktur_pajak + "</td>";
				trHTML += '<td>' + item.status + "</td>";
				trHTML += '<td>' + item.amount + "</td>";
				trHTML += '<td>' + item.id + "</td>";
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_invdp_approv" class="flat" value="' + item.id + '"></td>';
				trHTML += '</tr>';
			});
			$('#table-approval-invoicedp').append(trHTML);
		},
		error: function () { alert('Error get data from ajax'); }
	});
}

//  async function refresh(){
//    var result = await approve_invoice()
//    console.log(result);
//    alert("Approve Successfully");
//    cari_invoice_post();
// }

function simpan_invoice_detail_temporary() {
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			$("#table-sj-2 input[name='mdl_cek_sj']:checked").each(function () {
				var rows = $(this).closest("tr")[0];

				$(this).closest('tr').find("input[name='mdl_disc']").each(function() {				
					var mdl_disc = this.value	

					$(this).closest('tr').find("input[name='cek_tgl']").each(function() {				
						var tgl_sj = this.value	

						data.push({			
							"id_bppb": rows.cells[0].innerHTML,				
							"so_number": rows.cells[1].innerHTML,
							"bppb_number": rows.cells[2].innerHTML,	
							"sj_date": tgl_sj,						
							"shipp_number": rows.cells[4].innerHTML,
							"ws": rows.cells[5].innerHTML,
							"styleno": rows.cells[6].innerHTML,
							"product_group": rows.cells[7].innerHTML,
							"product_item": rows.cells[8].innerHTML,
							"color": rows.cells[9].innerHTML,
							"size": rows.cells[10].innerHTML,
							"curr": rows.cells[11].innerHTML,
							"uom": rows.cells[12].innerHTML,
							"qty": rows.cells[13].innerHTML,
							"unit_price": rows.cells[14].innerHTML,			
							"disc": mdl_disc,
							"total_price": rows.cells[16].innerHTML, 				
						})	

					});

				});

			});

			console.log(data);
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_detail_temporary/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SJ Temporary
					load_invoice_detail_temporary();                   		
					$('#modal-add-so').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}

function load_invoice_detail_temporary() { 	

	$('#table-sj tbody tr').remove();
	$.ajax({		
		url: "load_invoice_detail_temporary/",							
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';
				trHTML += '<td>' + item.id_bppb + "</td>";				
				trHTML += '<td>' + item.so_number + "</td>";
				trHTML += '<td>' + item.bppb_number + "</td>";							
				trHTML += '<td>' + item.sj_date + "</td>";						
				trHTML += '<td>' + item.shipp_number + "</td>";		
				trHTML += '<td>' + item.ws + "</td>";	
				trHTML += '<td>' + item.styleno + "</td>";	
				trHTML += '<td>' + item.product_group + "</td>";	
				trHTML += '<td>' + item.product_item + "</td>";
				trHTML += '<td>' + item.color + "</td>";
				trHTML += '<td>' + item.size + "</td>";
				trHTML += '<td>' + item.curr + "</td>";	
				trHTML += '<td>' + item.uom + "</td>";
				trHTML += '<td>' + item.qty + "</td>";
				trHTML += '<td>' + item.unit_price + "</td>";
				trHTML += '<td>' + item.disc + "</td>";	
				trHTML += '<td align="right">' + item.total_price + "</td>";	
						// trHTML += '<td><input type="checkbox" name="cek_pilih_sj" id="cek_pilih_sj" class="flat" checked></td>';												
						trHTML += '</tr>';
					});
			$('#table-sj').append(trHTML);						
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});  	  

}

function delete_invoice_detail_temporary() { 

	$.ajax({						
		url: "delete_invoice_detail_temporary/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});
	
}

function cari_invoice_post(){

	$('#table-approval-invoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var profit_center = $('#pc_invoice').val();

		$.ajax({
			url: "cari_invoice_post/" + from + "/" + to + "/" + profit_center + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_invoice + "</td>";					
					trHTML += '<td>' + item.customer + "</td>";	
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.inv_date + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.total + "</td>";	
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_inv_approv" id="pilih_inv_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-invoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}

//ubah september
function cari_proforma_invoice_post(){

	$('#table-approval-profinvoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_proforma_invoice_post/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + pi_detail_tautan(item.id, item.no_pi, 'PI') + "</td>";					
					// Jenis proformanya - PI, PI NON SO, DP atau CBD.
					trHTML += '<td>' + (item.type_pi || '') + "</td>";
					trHTML += '<td>' + nag_tgl_inggris(item.date_pi) + "</td>";	
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.peb + "</td>";
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.no_faktur_pajak + "</td>";	
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.amount + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td class="dn-cek"><input type="checkbox" name="pilih_profinv_approv" id="pilih_profinv_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-profinvoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


//ubah september
function cari_debitnote_post(){

	$('#table-approval-debitnote tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var profit_center = $('#pc_dn').val();

		$.ajax({
			url: "cari_debitnote_post/" + from + "/" + to + "/" + profit_center + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_dn + "</td>";	
					trHTML += '<td>' + item.tgl_dn + "</td>";
					trHTML += '<td>' + item.Supplier + "</td>";
					trHTML += '<td>' + item.attn + "</td>";
					trHTML += '<td>' + item.from_curr + "</td>";	
					trHTML += '<td>' + item.to_curr + "</td>";	
					trHTML += '<td>' + item.amount + "</td>";
					trHTML += '<td>' + item.eqv_curr + "</td>";	
					trHTML += '<td>' + item.status + "</td>";					
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_debitnote_approv" id="pilih_debitnote_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-debitnote').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}

function approve_invoice_second(){
	var promises = [];
	// Dibaca dari INV_APPV_PILIH, bukan dari checkbox: baris di halaman
	// tabel lain tidak ada di DOM tapi tetap ikut terpilih.
	inv_appv_terpilih().forEach(function(id) {
		promises.push(new Promise(function(resolve) {
			$.ajax({
				url: "approve_invoice_second/",
				type: "POST",
				data: { "id_inv": id },
				dataType: "JSON",
				success: function(data) {
					resolve({ id: id, success: !!(data && data.status), reason: (data && data.reason) || '', no_doc: (data && data.no_doc) || null });
				},
				error: function() {
					resolve({ id: id, success: false, reason: 'error', no_doc: null });
				}
			});
		}));
	});
	return Promise.all(promises);
}

/** Kirim Second Approve untuk tiap baris yang dicentang - lihat approve_profinvoice(). */
function approve_profinvoice_second(){
	return pi_kirim_approve('approve_profinvoice_second/');
}

// ── Second Approval Debit Note ──────────────────────────────────────────────
// Tabelnya DataTables. Pilihan disimpan per id (DN_APPV_PILIH), bukan dibaca
// dari checkbox di DOM: dengan DataTables, baris halaman lain tidak ada di DOM,
// jadi kalau dibaca dari DOM pilihan di halaman lain ikut hilang.
/**
 * Nilai sel "No Debit Note" untuk DataTables.
 *
 * Selnya berisi nomor DN + penanda "No attachment", jadi yang dipakai
 * mengurutkan & mencari cuma nomornya - bukan teks penandanya.
 *
 * Untuk MENGURUTKAN yang dibandingkan ruas terakhirnya saja (nomor urutnya).
 * Nomor DN berbentuk DN/NAG/0926/0830: awalannya memuat profit center, jadi
 * membandingkan seluruh teksnya bikin semua NAK jatuh di bawah semua NAG -
 * terlihat tidak urut. Angkanya diberi nol di depan supaya tetap benar walau
 * DataTables memperlakukannya sebagai teks (tanpa itu "1000" < "830").
 *
 * Untuk MENCARI tetap nomor utuhnya - user mengetik "NAK" atau "0926" juga.
 */
function dn_nilai_nomor(data, type) {
	if (type === 'display' || type === 'export') { return data; }

	var no = $('<div>').html(data).find('.dn-no-link').text() || data;
	if (type !== 'sort' && type !== 'type') { return no; }

	var ruas = String(no).split('/');
	var akhir = ruas[ruas.length - 1].replace(/\D/g, '');
	return akhir === '' ? no : ('0000000000' + akhir).slice(-10);
}
var DN_APPV_DT = null;
var DN_APPV_PILIH = {};   // id -> true
var DN_APPV_DATA = {};    // id -> { no_dn, jml_dokumen }

function dn_appv_dt() {
	if (DN_APPV_DT) { return DN_APPV_DT; }
	DN_APPV_DT = $('#table-approval-debitnote').DataTable({
		scrollX: true,
		autoWidth: false,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		// Diurutkan nomor DN dari kecil ke besar, bukan tanggal: dalam satu
		// hari bisa terbit banyak DN, jadi urutan tanggal bikin nomornya
		// terlihat melompat. Yang dibandingkan nomornya saja - penanda
		// "No attachment" di sel yang sama dibuang oleh render kolom 0.
		order: [[0, 'asc']],
		columnDefs: [
			{
				targets: 0,
				render: dn_nilai_nomor
			},
			{ targets: [6, 7], className: 'dn-angka' },
			{ targets: 8, type: 'html', className: 'dn-tengah' },
			{ targets: 9, orderable: false, searchable: false, className: 'dn-cek' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: 'No debit note matches the search.',
			emptyTable: 'No data yet - set the filter above, then click Search.',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	// Centang dipasang ulang tiap tabel digambar (pindah halaman / cari / urut).
	DN_APPV_DT.on('draw', function () { dn_appv_pasang_centang(); dn_appv_ringkas(); });
	$(window).on('resize.dnappv', function () { DN_APPV_DT.columns.adjust(); });
	return DN_APPV_DT;
}

function dn_appv_loading(tampil) {
	$('#dn-appv-loader').toggleClass('show', !!tampil);
}

// Baris tabel untuk 1 DN.
function dn_appv_baris(item) {
	var id = dn_list_teks(item.id);
	return [
		dn_list_nomor(item),
		dn_list_teks(item.tgl_dn),
		dn_list_teks(item.Supplier),
		dn_list_teks(item.attn),
		dn_list_teks(item.from_curr),
		dn_list_teks(item.to_curr),
		dn_list_uang(item.amount),
		dn_list_uang(item.eqv_curr),
		dn_list_status(item.status),
		'<input type="checkbox" name="pilih_debitnote_approv" class="dn-appv-cek" value="' + id + '"'
			+ ' onchange="dn_appv_pilih(this.value, this.checked)">'
	];
}

function cari_debitnote_second_approv() {
	var dt = dn_appv_dt();
	var from = dn_list_tanggal_iso('#filter_from');
	var to = dn_list_tanggal_iso('#filter_to');
	var profit_center = $('#pc_dn').val();

	dn_appv_loading(true);
	$.ajax({
		url: "cari_debitnote_second_approv/" + from + "/" + to + "/" + profit_center + "/",
		type: "GET",
		dataType: "JSON",
		complete: function () {
			dn_appv_loading(false);
		},
		success: function (response) {
			// Daftarnya diambil ulang. Centang yang DN-nya masih ada di hasil
			// baru dipertahankan; yang sudah tidak ada (mis. baru saja
			// di-approve, atau di luar rentang tanggal) dibuang.
			var pilihLama = DN_APPV_PILIH;
			DN_APPV_PILIH = {};
			DN_APPV_DATA = {};

			var baris = [];
			$.each(response || [], function (i, item) {
				DN_APPV_DATA[item.id] = { no_dn: item.no_dn, jml_dokumen: +item.jml_dokumen || 0 };
				if (pilihLama[item.id]) { DN_APPV_PILIH[item.id] = true; }
				baris.push(dn_appv_baris(item));
			});

			dt.clear();
			if (baris.length) { dt.rows.add(baris); }
			dt.draw();
			dt.columns.adjust();
			dn_appv_ringkas();
		},
		error: function () {
			Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load debit note data.' });
		}
	});
}

// Centang 1 baris.
function dn_appv_pilih(id, dipilih) {
	if (dipilih) { DN_APPV_PILIH[id] = true; } else { delete DN_APPV_PILIH[id]; }
	dn_appv_pasang_centang();
	dn_appv_ringkas();
}

// Id semua baris yang lolos kotak Search - termasuk yang sedang ada di halaman
// tabel lain. Baris halaman lain tidak ada di DOM, jadi id-nya dibaca dari data
// barisnya, bukan dari checkbox.
function dn_appv_id_tersaring() {
	var id = [];
	if (!DN_APPV_DT) { return id; }
	DN_APPV_DT.rows({ search: 'applied' }).every(function () {
		var v = $(this.node()).find('.dn-appv-cek').val();
		if (!v) { v = $('<div>').html(this.data()[9]).find('input').val(); }
		if (v) { id.push(v); }
	});
	return id;
}

// Centang semua - yang ikut hanya baris yang lolos kotak Search, bukan seluruh
// isi tabel, supaya tidak ada yang ter-approve diam-diam. Baris yang sedang
// disembunyikan Search tidak ikut dilepas centangnya.
function dn_appv_centang_semua(ele) {
	dn_appv_dt();
	dn_appv_id_tersaring().forEach(function (id) {
		if (ele.checked) { DN_APPV_PILIH[id] = true; } else { delete DN_APPV_PILIH[id]; }
	});
	dn_appv_pasang_centang();
	dn_appv_ringkas();
}

// Samakan tampilan centang & sorotan baris dengan pilihan yang tersimpan.
function dn_appv_pasang_centang() {
	$('#table-approval-debitnote tbody .dn-appv-cek').each(function () {
		var dipilih = !!DN_APPV_PILIH[this.value];
		this.checked = dipilih;
		$(this).closest('tr').toggleClass('dn-dipilih', dipilih);
	});
}

function dn_appv_terpilih() {
	return Object.keys(DN_APPV_PILIH);
}

// DN terpilih yang belum punya supporting document.
function dn_appv_tanpa_dokumen() {
	return dn_appv_terpilih().filter(function (id) {
		var d = DN_APPV_DATA[id];
		return d && !d.jml_dokumen;
	}).map(function (id) {
		return DN_APPV_DATA[id].no_dn;
	});
}

// Keterangan di samping judul tabel: berapa yang dipilih & berapa yang belum
// punya lampiran.
function dn_appv_ringkas() {
	var jml = dn_appv_terpilih().length;
	var tanpaDoc = dn_appv_tanpa_dokumen().length;
	var teks = jml ? '<b>' + jml + '</b> selected' : 'Nothing selected yet';
	if (tanpaDoc) {
		teks += ' · <span class="is-perhatian"><i class="fas fa-exclamation-circle"></i> '
			+ tanpaDoc + ' without supporting document</span>';
	}

	// Pilihan yang sedang disembunyikan kotak Search tetap ikut di-approve,
	// jadi jumlahnya diberitahukan supaya tidak ada yang kaget.
	var tersaring = dn_appv_id_tersaring();
	var terpilihTersaring = tersaring.filter(function (id) { return DN_APPV_PILIH[id]; }).length;
	var tersembunyi = jml - terpilihTersaring;
	if (tersembunyi > 0) {
		teks += ' · <span class="dn-appv-samar"><i class="fas fa-eye-slash"></i> '
			+ tersembunyi + ' hidden by search, still included</span>';
	}
	$('#dn-appv-jumlah').html(teks);

	// Centang di kepala kolom mengikuti baris yang lolos Search saja.
	var kepala = $('#cek_debitnote_approve');
	kepala.prop('checked', tersaring.length > 0 && terpilihTersaring === tersaring.length);
	kepala.prop('indeterminate', terpilihTersaring > 0 && terpilihTersaring < tersaring.length);
}

// Tombol Approve. Urutannya: belum ada yang dipilih -> info; ada yang belum
// punya lampiran -> peringatan (tetap boleh lanjut, sesuai permintaan); lalu
// konfirmasi biasa.
function modal_show_approve_debitnote_second() {
	var terpilih = dn_appv_terpilih();
	if (!terpilih.length) {
		Swal.fire({
			icon: 'info',
			title: 'Nothing Selected',
			text: 'Please tick the debit note you want to approve first.'
		});
		return;
	}

	var tanpaDoc = dn_appv_tanpa_dokumen();
	if (tanpaDoc.length) {
		Swal.fire({
			icon: 'warning',
			title: 'No Supporting Document',
			html: '<div class="dn-swal-catatan">' + tanpaDoc.length + ' of ' + terpilih.length
				+ ' selected debit note' + (terpilih.length > 1 ? 's have' : ' has') + ' no supporting document:</div>'
				+ '<ul class="dn-swal-list">'
				+ tanpaDoc.slice(0, 8).map(function (no) { return '<li>' + dn_list_teks(no) + '</li>'; }).join('')
				+ (tanpaDoc.length > 8 ? '<li>and ' + (tanpaDoc.length - 8) + ' more...</li>' : '')
				+ '</ul>'
				+ '<div class="dn-swal-catatan">After second approval the document can no longer be attached.</div>',
			showCancelButton: true,
			confirmButtonText: 'Approve Anyway',
			cancelButtonText: 'Cancel',
			reverseButtons: true
		}).then(function (r) {
			if (r.isConfirmed) { dn_appv_konfirmasi(terpilih); }
		});
		return;
	}

	dn_appv_konfirmasi(terpilih);
}

function dn_appv_konfirmasi(terpilih) {
	Swal.fire({
		icon: 'question',
		title: 'Approve Debit Note?',
		html: '<b>' + terpilih.length + '</b> debit note' + (terpilih.length > 1 ? 's' : '') + ' will be second approved.',
		showCancelButton: true,
		confirmButtonText: 'Approve',
		cancelButtonText: 'Cancel',
		reverseButtons: true
	}).then(function (r) {
		if (r.isConfirmed) { refresh_dn_second(); }
	});
}

function approve_debitnote_second(){
	var promises = [];
	// Dibaca dari DN_APPV_PILIH, bukan dari checkbox: baris di halaman
	// tabel lain tidak ada di DOM tapi tetap ikut terpilih.
	dn_appv_terpilih().forEach(function(id) {
		{
			promises.push(new Promise(function(resolve) {
				$.ajax({
					url: "approve_debitnote_second/",
					type: "POST",
					data: { "id_inv": id },
					dataType: "JSON",
					success: function(data) {
						resolve({ id: id, success: !!(data && data.status), no_doc: (data && data.no_doc) || null });
					},
					error: function() {
						resolve({ id: id, success: false, no_doc: null });
					}
				});
			}));
		}
	});
	return Promise.all(promises);
}

function approve_invoice_manual_second(){
	var promises = [];
	document.getElementsByName("pilih_inv_mnl_approv").forEach(function(cek) {
		if (cek.checked) {
			var id = cek.value;
			promises.push(new Promise(function(resolve) {
				$.ajax({
					url: "approve_invoice_manual_second/",
					type: "POST",
					data: { "id_inv": id },
					dataType: "JSON",
					success: function(data) {
						resolve({ id: id, success: !!(data && data.status), no_doc: (data && data.no_doc) || null });
					},
					error: function() {
						resolve({ id: id, success: false, no_doc: null });
					}
				});
			}));
		}
	});
	return Promise.all(promises);
}

function modal_show_approve_invoice_manual_second() {
	var checked = document.querySelectorAll('input[name="pilih_inv_mnl_approv"]:checked');
	if (checked.length === 0) {
		Swal.fire({ icon: 'info', title: 'Belum Ada yang Dipilih', text: 'Silakan pilih invoice terlebih dahulu.', confirmButtonText: 'OK' });
		return;
	}
	Swal.fire({
		icon: 'question', title: 'Konfirmasi Approve',
		html: 'Anda akan approve <b>' + checked.length + ' dokumen invoice</b>.<br>Lanjutkan?',
		confirmButtonText: 'Ya, Approve', confirmButtonColor: '#3085d6',
		showCancelButton: true, cancelButtonText: 'Batal'
	}).then(function(result) {
		if (result.isConfirmed) { refresh_manual_second(); }
	});
}

// Tombol Approve. Urutannya: belum ada yang dipilih -> info; ada yang belum
// punya lampiran -> peringatan (tetap boleh lanjut); lalu konfirmasi biasa.
function modal_show_approve_invoice_second() {
	var terpilih = inv_appv_terpilih();
	if (!terpilih.length) {
		Swal.fire({
			icon: 'info',
			title: 'Nothing Selected',
			text: 'Please tick the invoice you want to approve first.'
		});
		return;
	}

	var tanpaDoc = inv_appv_tanpa_dokumen();
	if (tanpaDoc.length) {
		Swal.fire({
			icon: 'warning',
			title: 'No Supporting Document',
			html: '<div class="dn-swal-catatan">' + tanpaDoc.length + ' of ' + terpilih.length
				+ ' selected invoice' + (terpilih.length > 1 ? 's have' : ' has') + ' no supporting document:</div>'
				+ '<ul class="dn-swal-list">'
				+ tanpaDoc.slice(0, 8).map(function (no) { return '<li>' + inv_list_teks(no) + '</li>'; }).join('')
				+ (tanpaDoc.length > 8 ? '<li>and ' + (tanpaDoc.length - 8) + ' more...</li>' : '')
				+ '</ul>'
				+ '<div class="dn-swal-catatan">After second approval the document can no longer be attached.</div>',
			showCancelButton: true,
			confirmButtonText: 'Approve Anyway',
			cancelButtonText: 'Cancel',
			reverseButtons: true
		}).then(function (r) {
			if (r.isConfirmed) { inv_appv_konfirmasi(terpilih); }
		});
		return;
	}

	inv_appv_konfirmasi(terpilih);
}

function inv_appv_konfirmasi(terpilih) {
	Swal.fire({
		icon: 'question',
		title: 'Approve Invoice?',
		html: '<b>' + terpilih.length + '</b> invoice' + (terpilih.length > 1 ? 's' : '') + ' will be second approved.',
		showCancelButton: true,
		confirmButtonText: 'Approve',
		cancelButtonText: 'Cancel',
		reverseButtons: true
	}).then(function (r) {
		if (r.isConfirmed) { refresh_second(); }
	});
}

async function refresh_second(){
	Swal.fire({
		title: 'Approving...',
		html: 'Please wait, approving the invoice.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var results = await approve_invoice_second();
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;
	var jurnal_kosong = results.filter(function(r){ return !r.success && r.reason === 'jurnal_kosong'; }).length;

	if (gagal > 0) {
		window._failedInvoiceSecondIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Partly Failed',
			html: 'Approved: <b>' + berhasil + ' invoice</b><br>Failed: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			// Tombolnya sebentuk dengan dialog lain di layar ini: pilihan
			// utama di kanan, penutup di kiri - bukan biru/merah berbeda ukuran.
			showCancelButton: true,
			confirmButtonText: 'Try Again',
			cancelButtonText: 'Close',
			reverseButtons: true
		}).then(function(result) {
			if (result.isConfirmed) { retry_approve_invoice_second(); }
		});
	} else {
		window._failedInvoiceSecondIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Approved',
			text: berhasil + ' invoice approved.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_invoice_second_approv();
	}
}

async function retry_approve_invoice_second(){
	var items = window._failedInvoiceSecondIds || [];
	if (!items.length) return;

	Swal.fire({
		title: 'Retrying...',
		html: 'Please wait, approving <b>' + items.length + ' invoice</b> again.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var promises = items.map(function(item) {
		return new Promise(function(resolve) {
			$.ajax({
				url: "approve_invoice_second/",
				type: "POST",
				data: { "id_inv": item.id },
				dataType: "JSON",
				success: function(data) {
					resolve({ id: item.id, success: !!(data && data.status), reason: (data && data.reason) || '', no_doc: (data && data.no_doc) || item.no_doc });
				},
				error: function() {
					resolve({ id: item.id, success: false, reason: 'error', no_doc: item.no_doc });
				}
			});
		});
	});

	var results = await Promise.all(promises);
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedInvoiceSecondIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Still Failing',
			html: 'Approved: <b>' + berhasil + ' invoice</b><br>Failed: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			// Tombolnya sebentuk dengan dialog lain di layar ini: pilihan
			// utama di kanan, penutup di kiri - bukan biru/merah berbeda ukuran.
			showCancelButton: true,
			confirmButtonText: 'Try Again',
			cancelButtonText: 'Close',
			reverseButtons: true
		}).then(function(result) {
			if (result.isConfirmed) { retry_approve_invoice_second(); }
		});
	} else {
		window._failedInvoiceSecondIds = [];
		Swal.fire({
			icon: 'success',
			title: 'All Approved',
			text: berhasil + ' invoice approved.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_invoice_second_approv();
	}
}

// Tombol Set Back. Invoice yang sudah menunggu approval kedua kadang harus
// mundur lagi - angkanya keliru, SJ-nya salah, atau approval pertamanya memang
// tidak sengaja. Dua tujuannya sengaja dipisah karena akibatnya jauh berbeda,
// dan keduanya dijelaskan di dialog sebelum dipilih - bukan cuma namanya.
function inv_appv_set_back() {
	var terpilih = inv_appv_terpilih();
	if (!terpilih.length) {
		Swal.fire({
			icon: 'info',
			title: 'Nothing Selected',
			text: 'Please tick the invoice you want to set back first.'
		});
		return;
	}

	// Ke DRAFT isinya dibongkar, jadi haknya sama dengan Cancel di List Invoice.
	// Yang tidak punya hak itu tidak usah ditawari pilihannya.
	var bolehDraft = window.INV_BOLEH_CANCEL !== false;
	var nomor = terpilih.map(function (id) {
		return (INV_APPV_DATA[id] && INV_APPV_DATA[id].no_invoice) || id;
	});

	Swal.fire({
		icon: 'question',
		title: 'Set invoice back?',
		html: '<div class="inv-setback-lead"><b>' + terpilih.length + '</b> invoice'
			+ (terpilih.length > 1 ? 's' : '') + ' will leave the second approval list</div>'
			+ '<div class="inv-setback-daftar">'
			+ nomor.slice(0, 8).map(function (no) { return '<span>' + inv_list_teks(no) + '</span>'; }).join('')
			+ (nomor.length > 8 ? '<span class="is-sisa">and ' + (nomor.length - 8) + ' more</span>' : '')
			+ '</div>'
			+ '<div class="inv-setback-pilih">'
			+ '<div class="is-post"><i class="fas fa-undo"></i><div>'
			+ '<b>Back to POST</b><span>The first approval is undone. The invoice keeps its rows'
			+ ' and its SJ, and waits in the First Approval list again.</span></div></div>'
			+ (bolehDraft
				? '<div class="is-draft"><i class="fas fa-eraser"></i><div>'
				+ '<b>Back to DRAFT</b><span>Same as Cancel in List Invoice: the rows are archived'
				+ ' then removed and every SJ becomes available again. The invoice number is kept.</span></div></div>'
				: '')
			+ '</div>',
		width: 560,
		customClass: { popup: 'inv-setback-swal' },
		showDenyButton: bolehDraft,
		showCancelButton: true,
		confirmButtonText: '<i class="fas fa-undo"></i> Back to POST',
		denyButtonText: '<i class="fas fa-eraser"></i> Back to DRAFT',
		cancelButtonText: 'Close',
		reverseButtons: true
	}).then(function (r) {
		if (r && r.isConfirmed) { inv_appv_kirim_set_back(terpilih, 'POST'); }
		else if (r && r.isDenied) { inv_appv_kirim_set_back(terpilih, 'DRAFT'); }
	});
}

// Satu permintaan per invoice - sama dengan Approve, supaya satu invoice yang
// gagal tidak ikut menjatuhkan yang lain. Hasilnya dihitung dari jawaban
// server, bukan dari "terkirim".
async function inv_appv_kirim_set_back(terpilih, tujuan) {
	Swal.fire({
		title: 'Setting back...',
		html: 'Please wait, moving <b>' + terpilih.length + ' invoice</b> back to ' + tujuan + '.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		showConfirmButton: false,
		didOpen: function () { Swal.showLoading(); }
	});

	var hasil = await Promise.all(terpilih.map(function (id) {
		return new Promise(function (resolve) {
			$.ajax({
				url: 'set_back_invoice_json/',
				type: 'POST',
				data: { id_inv: id, tujuan: tujuan },
				dataType: 'JSON',
				timeout: 120000
			}).done(function (d) {
				resolve({ id: id, ok: !!(d && d.status),
				          pesan: (d && d.pesan) ? d.pesan : 'The server did not confirm the change.' });
			}).fail(function (xhr, jenis) {
				// inv_cancel_sebab() juga membaca jawaban yang tidak terbaca
				// (HTTP 200 tapi bukan JSON) - lihat Cancel di List Invoice.
				resolve({ id: id, ok: false, pesan: inv_cancel_sebab(xhr, jenis) });
			});
		});
	}));

	var berhasil = hasil.filter(function (h) { return h.ok; }).length;
	var gagal = hasil.filter(function (h) { return !h.ok; });

	if (!gagal.length) {
		Swal.fire({
			icon: 'success',
			title: 'Set back',
			text: berhasil + ' invoice is now ' + tujuan + '.',
			timer: 2200,
			showConfirmButton: false
		});
	} else {
		Swal.fire({
			icon: berhasil ? 'warning' : 'error',
			title: berhasil ? 'Partly done' : 'Set back failed',
			html: 'Set back: <b>' + berhasil + ' invoice</b>'
				+ '<br>Failed: <b style="color:#c0392b">' + gagal.length + ' invoice</b>'
				+ '<div class="dn-swal-catatan">' + gagal[0].pesan + '</div>',
			width: 520,
			confirmButtonText: 'Close'
		});
	}

	// Daftarnya diambil ulang: yang sudah mundur hilang dari layar ini, yang
	// gagal tetap tercentang supaya bisa dicoba lagi.
	cari_invoice_second_approv();
}

/** Tombol Approved di dialog Second Approval - lihat refresh_pi(). */
async function refresh_pi_second(){
	await pi_selesaikan_approve(approve_profinvoice_second, cari_proforma_invoice_second_approv,
		'Proforma invoice secondary approved.');
}

async function refresh_dn_second(){
	Swal.fire({
		title: 'Approving...',
		html: 'Please wait, approving the debit note.',
		allowOutsideClick: false, allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});
	var results = await approve_debitnote_second();
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;
	if (gagal > 0) {
		window._failedDebitNoteSecondIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning', title: 'Partly Failed',
			html: 'Approved: <b>' + berhasil + ' debit note</b><br>Failed: <b style="color:#c0392b">' + gagal + ' debit note</b>',
			confirmButtonText: 'Close', showDenyButton: true, denyButtonText: 'Try Again', denyButtonColor: '#e74c3c'
		}).then(function(result) { if (result.isDenied) { retry_approve_debitnote_second(); } });
	} else {
		window._failedDebitNoteSecondIds = [];
		Swal.fire({ icon: 'success', title: 'Approved', text: berhasil + ' debit note approved.', timer: 2000, showConfirmButton: false });
		cari_debitnote_second_approv();
	}
}

async function retry_approve_debitnote_second(){
	var items = window._failedDebitNoteSecondIds || [];
	if (!items.length) return;
	Swal.fire({
		title: 'Retrying...',
		html: 'Please wait, approving <b>' + items.length + ' debit note</b> again.',
		allowOutsideClick: false, allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});
	var promises = items.map(function(item) {
		return new Promise(function(resolve) {
			$.ajax({
				url: "approve_debitnote_second/", type: "POST", data: { "id_inv": item.id }, dataType: "JSON",
				success: function(data) { resolve({ id: item.id, success: !!(data && data.status), no_doc: (data && data.no_doc) || item.no_doc }); },
				error: function() { resolve({ id: item.id, success: false, no_doc: item.no_doc }); }
			});
		});
	});
	var results = await Promise.all(promises);
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;
	if (gagal > 0) {
		window._failedDebitNoteSecondIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning', title: 'Still Failing',
			html: 'Approved: <b>' + berhasil + ' debit note</b><br>Failed: <b style="color:#c0392b">' + gagal + ' debit note</b>',
			confirmButtonText: 'Close', showDenyButton: true, denyButtonText: 'Try Again', denyButtonColor: '#e74c3c'
		}).then(function(result) { if (result.isDenied) { retry_approve_debitnote_second(); } });
	} else {
		window._failedDebitNoteSecondIds = [];
		Swal.fire({ icon: 'success', title: 'All Approved', text: berhasil + ' debit note approved.', timer: 2000, showConfirmButton: false });
		cari_debitnote_second_approv();
	}
}

async function refresh_manual_second(){
	Swal.fire({
		title: 'Sedang memproses...',
		html: 'Mohon tunggu, sedang approve invoice manual.',
		allowOutsideClick: false, allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});
	var results = await approve_invoice_manual_second();
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;
	if (gagal > 0) {
		window._failedInvoiceManualSecondIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning', title: 'Sebagian Gagal',
			html: 'Berhasil: <b>' + berhasil + ' invoice</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			confirmButtonText: 'Tutup', showDenyButton: true, denyButtonText: 'Coba Lagi', denyButtonColor: '#e74c3c'
		}).then(function(result) { if (result.isDenied) { retry_approve_invoice_manual_second(); } });
	} else {
		window._failedInvoiceManualSecondIds = [];
		Swal.fire({ icon: 'success', title: 'Berhasil', text: berhasil + ' invoice berhasil di-approve.', timer: 2000, showConfirmButton: false });
		cari_invoice_manual_second_approv();
	}
}

async function retry_approve_invoice_manual_second(){
	var items = window._failedInvoiceManualSecondIds || [];
	if (!items.length) return;
	Swal.fire({
		title: 'Sedang memproses ulang...',
		html: 'Mohon tunggu, sedang approve ulang <b>' + items.length + ' invoice</b>.',
		allowOutsideClick: false, allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});
	var promises = items.map(function(item) {
		return new Promise(function(resolve) {
			$.ajax({
				url: "approve_invoice_manual_second/", type: "POST", data: { "id_inv": item.id }, dataType: "JSON",
				success: function(data) { resolve({ id: item.id, success: !!(data && data.status), no_doc: (data && data.no_doc) || item.no_doc }); },
				error: function() { resolve({ id: item.id, success: false, no_doc: item.no_doc }); }
			});
		});
	});
	var results = await Promise.all(promises);
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;
	if (gagal > 0) {
		window._failedInvoiceManualSecondIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning', title: 'Masih Ada yang Gagal',
			html: 'Berhasil: <b>' + berhasil + ' invoice</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			confirmButtonText: 'Tutup', showDenyButton: true, denyButtonText: 'Coba Lagi', denyButtonColor: '#e74c3c'
		}).then(function(result) { if (result.isDenied) { retry_approve_invoice_manual_second(); } });
	} else {
		window._failedInvoiceManualSecondIds = [];
		Swal.fire({ icon: 'success', title: 'Semua Berhasil', text: berhasil + ' invoice berhasil di-approve.', timer: 2000, showConfirmButton: false });
		cari_invoice_manual_second_approv();
	}
}

// ── Second Approval Invoice ──────────────────────────────────────────────────
// Bentuknya sama dengan Second Approval Debit Note (dn_appv_*): DataTables,
// nomor invoice bisa diklik untuk melihat detail + dokumennya, dan yang belum
// punya supporting document ditandai lalu diperingatkan sebelum approve -
// sesudah approval kedua lampirannya memang tidak bisa ditambah lagi.
//
// Pilihan disimpan per id (INV_APPV_PILIH), bukan dibaca dari checkbox di DOM:
// baris halaman tabel lain tidak ada di DOM, jadi kalau dibaca dari DOM
// pilihan di halaman lain ikut hilang.
var INV_APPV_DT = null;
var INV_APPV_PILIH = {};   // id -> true
var INV_APPV_DATA = {};    // id -> { no_invoice, jml_dokumen }

function inv_appv_dt() {
	if (INV_APPV_DT) { return INV_APPV_DT; }
	INV_APPV_DT = $('#table-approval-invoice').DataTable({
		scrollX: true,
		autoWidth: false,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		// Tanggal invoice terbaru duluan - sama dengan List Invoice.
		order: [[1, 'desc']],
		columnDefs: [
			{
				// Sel nomor invoice berisi nomor + penanda "No attachment"; yang
				// dipakai waktu diurutkan atau dicari cuma nomornya.
				targets: 0,
				render: function (data, type) {
					if (type === 'display' || type === 'export') { return data; }
					return $('<div>').html(data).find('.dn-no-link').text() || data;
				}
			},
			// Doc Number bisa berisi garis (kosong) - 'html' bikin DataTables
			// mengurutkan & mencari berdasarkan teksnya, bukan tagnya.
			{ targets: 6, type: 'html' },
			{ targets: 7, className: 'dn-angka' },
			{ targets: 8, orderable: false, searchable: false, className: 'dn-cek' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: 'No invoice matches the search.',
			emptyTable: 'No data yet - set the filter above, then click Search.',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	// Centang dipasang ulang tiap tabel digambar (pindah halaman / cari / urut).
	INV_APPV_DT.on('draw', function () { inv_appv_pasang_centang(); inv_appv_ringkas(); });
	$(window).on('resize.invappv', function () { INV_APPV_DT.columns.adjust(); });
	return INV_APPV_DT;
}

function inv_appv_loading(tampil) {
	$('#inv-appv-loader').toggleClass('show', !!tampil);
}

// Baris tabel untuk 1 invoice - susunannya mengikuti List Invoice.
function inv_appv_baris(item) {
	var id = inv_list_teks(item.id);
	return [
		inv_list_nomor(item),
		inv_list_teks(item.inv_date),
		inv_list_teks(item.type),
		inv_list_teks(item.customer),
		inv_list_teks(item.shipp),
		inv_list_teks(item.doc_type),
		inv_list_isi(item.doc_number),
		inv_list_teks(item.total),
		'<input type="checkbox" name="pilih_inv_approv" class="inv-appv-cek" value="' + id + '"'
			+ ' onchange="inv_appv_pilih(this.value, this.checked)">'
	];
}

function cari_invoice_second_approv() {
	var dt = inv_appv_dt();
	var from = dn_list_tanggal_iso('#filter_from');
	var to = dn_list_tanggal_iso('#filter_to');
	var profit_center = $('#pc_invoice').val();

	inv_appv_loading(true);
	$.ajax({
		url: "cari_invoice_second_approv/" + from + "/" + to + "/" + profit_center + "/",
		type: "GET",
		dataType: "JSON",
		complete: function () {
			inv_appv_loading(false);
		},
		success: function (response) {
			// Daftarnya diambil ulang. Centang yang invoice-nya masih ada di
			// hasil baru dipertahankan; yang sudah tidak ada (mis. baru saja
			// di-approve, atau di luar rentang tanggal) dibuang.
			var pilihLama = INV_APPV_PILIH;
			INV_APPV_PILIH = {};
			INV_APPV_DATA = {};

			var baris = [];
			$.each(response || [], function (i, item) {
				INV_APPV_DATA[item.id] = { no_invoice: item.no_invoice, jml_dokumen: +item.jml_dokumen || 0 };
				if (pilihLama[item.id]) { INV_APPV_PILIH[item.id] = true; }
				baris.push(inv_appv_baris(item));
			});

			dt.clear();
			if (baris.length) { dt.rows.add(baris); }
			dt.draw();
			dt.columns.adjust();
			inv_appv_ringkas();
		},
		error: function () {
			Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load invoice data.' });
		}
	});
}

// Centang 1 baris.
function inv_appv_pilih(id, dipilih) {
	if (dipilih) { INV_APPV_PILIH[id] = true; } else { delete INV_APPV_PILIH[id]; }
	inv_appv_pasang_centang();
	inv_appv_ringkas();
}

// Id semua baris yang lolos kotak Search - termasuk yang sedang ada di halaman
// tabel lain. Baris halaman lain tidak ada di DOM, jadi id-nya dibaca dari data
// barisnya, bukan dari checkbox.
function inv_appv_id_tersaring() {
	var id = [];
	if (!INV_APPV_DT) { return id; }
	INV_APPV_DT.rows({ search: 'applied' }).every(function () {
		var v = $(this.node()).find('.inv-appv-cek').val();
		if (!v) { v = $('<div>').html(this.data()[8]).find('input').val(); }
		if (v) { id.push(v); }
	});
	return id;
}

// Centang semua - yang ikut hanya baris yang lolos kotak Search, bukan seluruh
// isi tabel, supaya tidak ada yang ter-approve diam-diam.
function inv_appv_centang_semua(ele) {
	inv_appv_dt();
	inv_appv_id_tersaring().forEach(function (id) {
		if (ele.checked) { INV_APPV_PILIH[id] = true; } else { delete INV_APPV_PILIH[id]; }
	});
	inv_appv_pasang_centang();
	inv_appv_ringkas();
}

// Samakan tampilan centang & sorotan baris dengan pilihan yang tersimpan.
function inv_appv_pasang_centang() {
	$('#table-approval-invoice tbody .inv-appv-cek').each(function () {
		var dipilih = !!INV_APPV_PILIH[this.value];
		this.checked = dipilih;
		$(this).closest('tr').toggleClass('dn-dipilih', dipilih);
	});
}

function inv_appv_terpilih() {
	return Object.keys(INV_APPV_PILIH);
}

// Invoice terpilih yang belum punya supporting document.
function inv_appv_tanpa_dokumen() {
	return inv_appv_terpilih().filter(function (id) {
		var d = INV_APPV_DATA[id];
		return d && !d.jml_dokumen;
	}).map(function (id) {
		return INV_APPV_DATA[id].no_invoice;
	});
}

// Keterangan di samping judul tabel: berapa yang dipilih & berapa yang belum
// punya lampiran.
function inv_appv_ringkas() {
	var jml = inv_appv_terpilih().length;
	var tanpaDoc = inv_appv_tanpa_dokumen().length;
	var teks = jml ? '<b>' + jml + '</b> selected' : 'Nothing selected yet';
	if (tanpaDoc) {
		teks += ' &middot; <span class="is-perhatian"><i class="fas fa-exclamation-circle"></i> '
			+ tanpaDoc + ' without supporting document</span>';
	}

	// Pilihan yang sedang disembunyikan kotak Search tetap ikut di-approve,
	// jadi jumlahnya diberitahukan supaya tidak ada yang kaget.
	var tersaring = inv_appv_id_tersaring();
	var terpilihTersaring = tersaring.filter(function (id) { return INV_APPV_PILIH[id]; }).length;
	var tersembunyi = jml - terpilihTersaring;
	if (tersembunyi > 0) {
		teks += ' &middot; <span class="dn-appv-samar"><i class="fas fa-eye-slash"></i> '
			+ tersembunyi + ' hidden by search, still included</span>';
	}
	$('#inv-appv-jumlah').html(teks);

	// Centang di kepala kolom mengikuti baris yang lolos Search saja.
	var kepala = $('#cek_inv_approve');
	kepala.prop('checked', tersaring.length > 0 && terpilihTersaring === tersaring.length);
	kepala.prop('indeterminate', terpilihTersaring > 0 && terpilihTersaring < tersaring.length);
}

function cari_proforma_invoice_second_approv(){
	$('#table-approval-profinvoice tbody tr').remove();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	$.ajax({
		url: "cari_proforma_invoice_second_approv/" + from + "/" + to + "/",
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';
				trHTML += '<td>' + pi_detail_tautan(item.id, item.no_pi, 'PI') + "</td>";
				// Jenis proformanya - PI, PI NON SO, DP atau CBD.
				trHTML += '<td>' + (item.type_pi || '') + "</td>";
				trHTML += '<td>' + nag_tgl_inggris(item.date_pi) + "</td>";
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.shipp + "</td>";
				trHTML += '<td>' + item.peb + "</td>";
				trHTML += '<td>' + item.type + "</td>";
				trHTML += '<td>' + item.no_faktur_pajak + "</td>";
				trHTML += '<td>' + item.status + "</td>";
				trHTML += '<td>' + item.amount + "</td>";
				trHTML += '<td>' + item.id + "</td>";
				trHTML += '<td class="dn-cek"><input type="checkbox" name="pilih_profinv_approv" id="pilih_profinv_approv" class="flat" value="' + item.id + '"></td>';
				trHTML += '</tr>';
			});
			$('#table-approval-profinvoice').append(trHTML);
		},
		error: function () { alert('Error get data from ajax'); }
	});
}


	function check_approv_invoice(ele) {

		var checkboxes = document.getElementsByTagName('input');
		if (ele.checked) {
			for (var i = 0; i < checkboxes.length; i++) {
				if (checkboxes[i].type == 'checkbox'  && !(checkboxes[i].disabled) ) {
					checkboxes[i].checked = true;
				}
			}
		} else {
			for (var i = 0; i < checkboxes.length; i++) {
				if (checkboxes[i].type == 'checkbox') {
					checkboxes[i].checked = false;
				}
			}
		}
	}

//ubah september
/**
 * Centang-semua di kepala tabel.
 *
 * Yang disentuh cuma centang baris daftarnya. Dulu semua <input> di halaman
 * ikut tercentang - termasuk centang di luar tabel.
 */
function check_approv_profinvoice(ele) {
	var baris = document.getElementsByName('pilih_profinv_approv');
	for (var i = 0; i < baris.length; i++) {
		if (!baris[i].disabled) { baris[i].checked = ele.checked; }
	}
}

//ubah september
// Dipakai halaman First Approval Debit Note (tabelnya belum DataTables).
function check_approv_debitnote(ele) {

	var checkboxes = document.getElementsByTagName('input');
	if (ele.checked) {
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].type == 'checkbox'  && !(checkboxes[i].disabled) ) {
				checkboxes[i].checked = true;
			}
		}
	} else {
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].type == 'checkbox') {
				checkboxes[i].checked = false;
			}
		}
	}
}

//ubah september
function pilihsemua(){
	$('#cek_sodet').bind('click', function() {
		var checkedState = this.checked;
		$('#table-so-detail :checkbox').each(function() {
			this.checked = checkedState;
			modal_sum_total_sodet();

		});
	});
}

//ubah september
/** Dialog konfirmasi Approve - cuma dibuka kalau ada yang dicentang. */
function modal_show_approve_profinvoice() {
	var dipilih = document.querySelectorAll('input[name="pilih_profinv_approv"]:checked');
	if (dipilih.length === 0) {
		Swal.fire({
			icon: 'info',
			title: 'Nothing Selected',
			text: 'Please select at least one proforma invoice first.',
			confirmButtonText: 'OK'
		});
		return;
	}
	$('#modal-approve-profinvoice').modal('show');
}

//ubah september
function modal_show_approve_debitnote() {
	var checked = document.querySelectorAll('input[name="pilih_debitnote_approv"]:checked');
	if (checked.length === 0) {
		Swal.fire({
			icon: 'info',
			title: 'Belum Ada yang Dipilih',
			text: 'Silakan pilih debit note terlebih dahulu.',
			confirmButtonText: 'OK'
		});
		return;
	}
	Swal.fire({
		icon: 'question',
		title: 'Konfirmasi Approve',
		html: 'Anda akan approve <b>' + checked.length + ' dokumen debit note</b>.<br>Lanjutkan?',
		confirmButtonText: 'Ya, Approve',
		confirmButtonColor: '#3085d6',
		showCancelButton: true,
		cancelButtonText: 'Batal'
	}).then(function(result) {
		if (result.isConfirmed) { refresh_dn(); }
	});
}

	function modal_show_approve_invoice() {
		var checked = document.querySelectorAll('input[name="pilih_inv_approv"]:checked');
		if (checked.length === 0) {
			Swal.fire({
				icon: 'info',
				title: 'Belum Ada yang Dipilih',
				text: 'Silakan pilih invoice terlebih dahulu.',
				confirmButtonText: 'OK'
			});
			return;
		}
		Swal.fire({
			icon: 'question',
			title: 'Konfirmasi Approve',
			html: 'Anda akan approve <b>' + checked.length + ' dokumen invoice</b>.<br>Lanjutkan?',
			confirmButtonText: 'Ya, Approve',
			confirmButtonColor: '#3085d6',
			showCancelButton: true,
			cancelButtonText: 'Batal'
		}).then(function(result) {
			if (result.isConfirmed) {
				refresh();
			}
		});
	}

	function approve_invoice(){
		var promises = [];
		document.getElementsByName("pilih_inv_approv").forEach(function(cek) {
			if (cek.checked) {
				var id = cek.value;
				promises.push(new Promise(function(resolve) {
					$.ajax({
						url: "approve_invoice/",
						type: "POST",
						data: { "id_inv": id },
						dataType: "JSON",
						success: function(data) {
							resolve({ id: id, success: !!(data && data.status), no_doc: (data && data.no_doc) || null });
						},
						error: function() {
							resolve({ id: id, success: false, no_doc: null });
						}
					});
				}));
			}
		});
		return Promise.all(promises);
	}

//ubah september
/**
 * Kirim First Approve untuk tiap baris yang dicentang.
 *
 * Mengembalikan janji yang baru selesai kalau SEMUA permintaannya sudah
 * dijawab server - tanpa ini daftarnya digambar ulang duluan dan baris yang
 * baru di-approve masih kelihatan, seolah-olah gagal.
 *
 * Hasilnya: { berhasil: <jumlah>, gagal: [<nomor proforma>, ...] }
 */
function approve_profinvoice(){
	return pi_kirim_approve('approve_profinvoice/');
}

/**
 * Isi bersama approve First & Second - yang beda cuma alamatnya.
 */
function pi_kirim_approve(alamat){
	var cek_inv = document.getElementsByName("pilih_profinv_approv");
	var janji = [];
	var hasil = { berhasil: 0, gagal: [] };

	for (var i = 0; i < cek_inv.length; i++) {
		if (!cek_inv[i].checked) { continue; }
		var id_inv = cek_inv[i].value;
		// Nomor proformanya dibaca dari barisnya - dipakai kalau gagal, supaya
		// user tahu yang mana.
		var baris = cek_inv[i].closest ? cek_inv[i].closest('tr') : null;
		var no_pi = baris && baris.cells.length ? baris.cells[0].textContent : id_inv;

		janji.push(new Promise(function (selesai) {
			$.ajax({
				url: alamat,
				type: "POST",
				data: { "id_inv": id_inv },
				dataType: "JSON",
				success: function (d) {
					if (d && d.status) { hasil.berhasil++; }
					else { hasil.gagal.push(no_pi); }
					selesai();
				},
				error: function () { hasil.gagal.push(no_pi); selesai(); }
			});
		}));
	}
	return Promise.all(janji).then(function () { return hasil; });
}

//ubah september
function approve_debitnote(){
	var promises = [];
	document.getElementsByName("pilih_debitnote_approv").forEach(function(cek) {
		if (cek.checked) {
			var id = cek.value;
			promises.push(new Promise(function(resolve) {
				$.ajax({
					url: "approve_debitnote/",
					type: "POST",
					data: { "id_inv": id },
					dataType: "JSON",
					success: function(data) {
						resolve({ id: id, success: !!(data && data.status), no_doc: (data && data.no_doc) || null });
					},
					error: function() {
						resolve({ id: id, success: false, no_doc: null });
					}
				});
			}));
		}
	});
	return Promise.all(promises);
}

async function refresh(){
	Swal.fire({
		title: 'Sedang memproses...',
		html: 'Mohon tunggu, sedang approve invoice.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var results = await approve_invoice();
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedInvoiceIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Sebagian Gagal',
			html: 'Berhasil: <b>' + berhasil + ' invoice</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			confirmButtonText: 'Tutup',
			showDenyButton: true,
			denyButtonText: 'Coba Lagi',
			denyButtonColor: '#e74c3c'
		}).then(function(result) {
			if (result.isDenied) { retry_approve_invoice(); }
		});
	} else {
		window._failedInvoiceIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Berhasil',
			text: berhasil + ' invoice berhasil di-approve.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_invoice_post();
	}
}

async function retry_approve_invoice(){
	var items = window._failedInvoiceIds || [];
	if (!items.length) return;

	Swal.fire({
		title: 'Sedang memproses ulang...',
		html: 'Mohon tunggu, sedang approve ulang <b>' + items.length + ' invoice</b>.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var promises = items.map(function(item) {
		return new Promise(function(resolve) {
			$.ajax({
				url: "approve_invoice/",
				type: "POST",
				data: { "id_inv": item.id },
				dataType: "JSON",
				success: function(data) {
					resolve({ id: item.id, success: !!(data && data.status), no_doc: (data && data.no_doc) || item.no_doc });
				},
				error: function() {
					resolve({ id: item.id, success: false, no_doc: item.no_doc });
				}
			});
		});
	});

	var results = await Promise.all(promises);
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedInvoiceIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Masih Ada yang Gagal',
			html: 'Berhasil: <b>' + berhasil + ' invoice</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			confirmButtonText: 'Tutup',
			showDenyButton: true,
			denyButtonText: 'Coba Lagi',
			denyButtonColor: '#e74c3c'
		}).then(function(result) {
			if (result.isDenied) { retry_approve_invoice(); }
		});
	} else {
		window._failedInvoiceIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Semua Berhasil',
			text: berhasil + ' invoice berhasil di-approve.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_invoice_post();
	}
}

//ubah september
/**
 * Tombol Approved di dialog First Approval.
 *
 * Dialognya ditahan selama permintaannya jalan, jadi user tidak bisa menekan
 * dua kali, dan daftarnya baru digambar ulang sesudah semuanya dijawab.
 */
async function refresh_pi(){
	await pi_selesaikan_approve(approve_profinvoice, cari_proforma_invoice_post,
		'Proforma invoice approved.');
}

/**
 * Isi bersama tombol Approved First & Second.
 *
 * kirim   - fungsi yang mengirim approve-nya, mengembalikan janji berisi hasil
 * gambar  - penggambar daftarnya, dipanggil sesudah semuanya selesai
 * kabar   - kalimat yang dipajang kalau semuanya berhasil
 */
async function pi_selesaikan_approve(kirim, gambar, kabar){
	$('#modal-approve-profinvoice').modal('hide');
	Swal.fire({
		title: 'Approving...',
		html: 'Please wait, approving the proforma invoice.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function () { Swal.showLoading(); }
	});

	var hasil = await kirim();
	gambar();

	if (!hasil || (hasil.berhasil === 0 && hasil.gagal.length === 0)) {
		Swal.fire({
			icon: 'info',
			title: 'Nothing Selected',
			text: 'Please select at least one proforma invoice first.',
			confirmButtonText: 'OK'
		});
		return;
	}
	if (hasil.gagal.length) {
		Swal.fire({
			icon: hasil.berhasil ? 'warning' : 'error',
			title: hasil.berhasil ? 'Partly Approved' : 'Approval Failed',
			html: (hasil.berhasil ? hasil.berhasil + ' approved. ' : '')
				+ 'Failed: <b>' + hasil.gagal.join(', ') + '</b>.',
			confirmButtonText: 'OK'
		});
		return;
	}
	Swal.fire({
		icon: 'success',
		title: 'Approved',
		html: kabar + ' (' + hasil.berhasil + ')',
		confirmButtonText: 'OK'
	});
}

//ubah september
async function refresh_dn(){
	Swal.fire({
		title: 'Approving...',
		html: 'Please wait, approving the debit note.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var results = await approve_debitnote();
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedDebitNoteIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Sebagian Gagal',
			html: 'Berhasil: <b>' + berhasil + ' debit note</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' debit note</b>',
			confirmButtonText: 'Tutup',
			showDenyButton: true,
			denyButtonText: 'Coba Lagi',
			denyButtonColor: '#e74c3c'
		}).then(function(result) {
			if (result.isDenied) { retry_approve_debitnote(); }
		});
	} else {
		window._failedDebitNoteIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Berhasil',
			text: berhasil + ' debit note berhasil di-approve.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_debitnote_post();
	}
}

async function retry_approve_debitnote(){
	var items = window._failedDebitNoteIds || [];
	if (!items.length) return;

	Swal.fire({
		title: 'Retrying...',
		html: 'Please wait, approving <b>' + items.length + ' debit note</b> again.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var promises = items.map(function(item) {
		return new Promise(function(resolve) {
			$.ajax({
				url: "approve_debitnote/",
				type: "POST",
				data: { "id_inv": item.id },
				dataType: "JSON",
				success: function(data) {
					resolve({ id: item.id, success: !!(data && data.status), no_doc: (data && data.no_doc) || item.no_doc });
				},
				error: function() {
					resolve({ id: item.id, success: false, no_doc: item.no_doc });
				}
			});
		});
	});

	var results = await Promise.all(promises);
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedDebitNoteIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Masih Ada yang Gagal',
			html: 'Berhasil: <b>' + berhasil + ' debit note</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' debit note</b>',
			confirmButtonText: 'Tutup',
			showDenyButton: true,
			denyButtonText: 'Coba Lagi',
			denyButtonColor: '#e74c3c'
		}).then(function(result) {
			if (result.isDenied) { retry_approve_debitnote(); }
		});
	} else {
		window._failedDebitNoteIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Semua Berhasil',
			text: berhasil + ' debit note berhasil di-approve.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_debitnote_post();
	}
}


// function sum_total_sj(){

// 	var hanya_baca = document.getElementsByName("disc");	
// 	var input = document.getElementsByName("cek_sj");
//   	var total = 0;	
// 	//    	
//     for (var i = 0; i < input.length; i++) {
// 		for (var i = 0; i < hanya_baca.length;  i++){
//        		if (input[i].checked) {		
//   				hanya_baca[i].readOnly = false;			
// 				total += parseFloat(input[i].value);

//     		} else {				
// 				hanya_baca[i].readOnly = true;
// 				hanya_baca[i].value = '';
// 				input_discount();

// 			}			

// 		}

//   	}
// 	var discount = $('[name="discount"]').val();
//   	document.getElementsByName("total")[0].value = total.toFixed(2);	
// 	document.getElementsByName("grandtotal")[0].value = (total - discount).toFixed(2);

// }

// function input_discount(value){ 

// 	var input = document.getElementsByName("cek_sj");
//   	var total = 0;	
// 	//
// 	var arr = document.getElementsByName('disc');
//     var tot=0;
//     for(var i = 0; i < arr.length; i++){
// 		for (var i = 0; i < input.length; i++) {
// 			if (input[i].checked) {
// 				   total = parseFloat(input[i].value);
// 			   if(parseInt(arr[i].value))
//             	   tot += parseInt(arr[i].value) / 100 * total;	   

// 			 } 
// 		   }	        
//     }		
//     document.getElementById('discount').value = tot.toFixed(2);
// 	//Grand Total
// 	var total_sj = $('[name="total"]').val();
// 	var discount = $('[name="discount"]').val();		
// 	document.getElementsByName("grandtotal")[0].value = (total_sj- discount).toFixed(2);

// }

function add_value_tgl() { 
	
	var cek_sj_1 = document.getElementsByName("mdl_cek_sj");
	var cek_tgl_1 = document.getElementsByName("cek_tgl");		
	//	
	for (var i = 0; i < cek_sj_1.length; i++) {	
		for (var i = 0; i < cek_tgl_1.length; i++) { 
			// 	
			if (cek_sj_1[i].checked) {								
				cek_tgl_sj(cek_tgl_1[i].value);
			} 
		}	
	}
}

function cek_tgl_sj($tgl){ 

	var cek_sj_2 = document.getElementsByName("mdl_cek_sj");
	var cek_tgl_2 = document.getElementsByName("cek_tgl");	
	//
	for (var i = 0; i < cek_sj_2.length; i++) {
		for (var i = 0; i < cek_tgl_2.length; i++) {	
          //
          if (cek_tgl_2[i].value != $tgl ) {			
          	cek_sj_2[i].style.display = "none";		
          }
      }	
  }
}

// Cetakan invoice desain baru (gaya Debit Note) - arnag/report_invoice_v2.
// Cetakan lamanya tetap ada di print_invoice() di bawah, jadi invoice yang
// sudah terlanjur dikirim ke customer bisa dicetak ulang persis seperti
// tampilan waktu dikirim.
function print_invoice_v2(id) {

	window.open(".../../report_invoice_v2/" + id + "/" );

}

// Cetakan "Invoice (Summary PO)" - dokumennya sama dengan Invoice di atas,
// ditambah rekap nilai per PO buyer di bawah Invoice Summary. Alamatnya
// sendiri, bukan menumpang cetakan invoice yang sudah ada: invoice yang
// sudah dikirim ke buyer harus bisa dicetak ulang persis seperti semula.
function print_invoice_summary_po(id) {

	window.open(".../../report_invoice_summary_po/" + id + "/" );

}

function print_invoice(id) {

	//var id_bank = $('#bank').val(); 	
	//window.open("http://localhost/ar-nag/arnag/report_invoice/" + id + "/" );  
	//window.open("http://localhost/ar-nag/arnag/report_invoice2/" + id + "/" ); 
	//window.open("http://10.10.2.179/ar-nag/arnag/report_invoice3/" + id + "/" + id_bank + "/" );  	
	window.open(".../../report_invoice3/" + id + "/" );  	

}

function export_to_excel_invoice($id) {
	window.open(".../../export_excel_invoice/" + $id + "/");
}

// Excel bentuk baru - susunannya mengikuti cetakan PDF desain baru. Untuk
// knitting ada berkas kedua (jenis = 'knitting'), sama seperti cetakannya.
function export_excel_invoice_v2(id, jenis) {
	window.open('export_excel_invoice_v2/' + id + '/' + (jenis ? jenis + '/' : ''));
}

function export_list_invoice() {
	var id_customer = $('#customer').val();
	var status = $('#status').val();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	window.open(".../../export_excel_list_invoice/" + from + "/" + to + "/" + "/" + id_customer + "/" + status + "/" );
}

//ubah september
function export_alokasi() {
	var id_customer = $('#customer').val();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	window.open(".../../export_excel_list_invoice/" + from + "/" + to + "/" + "/" + id_customer + "/" );
}


function export_book_invoice() {
	var id_customer = $('#book_customer').val();
	var status = $('#book_status').val();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	window.open(".../../export_excel_book_invoice/" + from + "/" + to + "/" + "/" + id_customer + "/"+ "/" + status + "/" );
}

//Update Duedate
function cari_invoice_dd() {
	$('#example2 tbody tr').remove();

	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	var id_customer = $('#customer_dd').val();

	$.ajax({
		url: "cari_invoice_duedate/" + from + "/" + to + "/" + id_customer + "/",					
		type: "GET",
		dataType: "JSON",
		success: function (response) {

			var trHTML = '';
			$.each(response, function (i, item) { 					
				trHTML += '<tr>';					
				trHTML += '<td>' + item.no_invoice + "</td>";
				trHTML += '<td>' + item.customer + "</td>";	
				trHTML += '<td>' + item.shipp + "</td>";
				trHTML += '<td>' + item.doc_type + "</td>";
				trHTML += '<td>' + item.doc_number + "</td>";
				trHTML += '<td>' + item.tanggal + "</td>";	
				trHTML += '<td>' + item.type + "</td>";	
				trHTML += '<td>' + item.status + "</td>";	
				trHTML += '<td>' + item.id + "</td>";					
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_inv_dd" id="pilih_inv_dd" class="flat"></td>';												
				trHTML += '</tr>';
			});

			$('#example2').append(trHTML);				

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	
}

function save_duedate() { 

	let kb_date = $('[name="tgl_kontrabon"]').val();	
	if (kb_date == "") {
		alert("Kontrabon date is required");
		$("#tgl_kontrabon").focus();		  
		return false;
	}

	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
			var id_inv = "";

			$("#example2 input[name='pilih_inv_dd']:checked").each(function () {
				var rows = $(this).closest("tr")[0];
				//Set Now Date
				var today = new Date();
				var dd = today.getDate();
				var mm = today.getMonth() + 1; 
				var yyyy = today.getFullYear();	
				today = yyyy+'-'+mm+'-'+dd;
				//
				var no_duedate = $('#doc_dd').val();				
				var kontrabon_date = $('#tgl_kontrabon').val();
				var catatan = $('#cat_dd').val();
				var status = "DONE"				
				//ID Book Invoice
				id_inv = rows.cells[8].innerHTML
				//
				data.push({							
					"no_duedate": no_duedate,
					"id_invoice": rows.cells[8].innerHTML,	
					"no_invoice": rows.cells[0].innerHTML,	
					"input_date": today,				
					"kontrabon_date": kontrabon_date,
					"catatan": catatan,		
					"status": status,												
				})								
			});

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "save_duedate/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Update duedate bookinvoice
					update_duedate_bookinvoice(id_inv);										                 		
					$('#modal-update-duedate').modal('hide');
					//Reload Page
					location.reload();

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});

}

function update_duedate_bookinvoice(id_inv) { 

	var no_duedate  = $('[name="doc_dd"]').val()
	//
	var formData = {
		"no_duedate": no_duedate,							
	};
	
	$.ajax({						
		url: "update_duedate_bookinvoice/" + id_inv + "/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = ''
			} else {
				msg = ''
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			//alert('Error Update Book Invoice ' + jqXHR.text)
		}
	});

}

function reload_page_duedate() { 
	location.reload();	
}

//Proforma Invoice
// Profit center layar Proforma Invoice - 'NAG' atau 'NAK'.
//
// Dibaca langsung dari kotaknya, BUKAN lewat window.pi_profit_center:
// crud-proforma-invoice.js dimuat dengan defer, jadi dia belum tentu
// sudah ada waktu berkas ini dijalankan. Layar lain tidak punya kotak
// ini sama sekali - jatuh ke NAG, sama seperti sebelumnya.
function pi_pc_layar() {
	return $.trim(String($('#prof_profit_center').val() || 'NAG')).toUpperCase() === 'NAK'
		? 'NAK' : 'NAG';
}

function get_kode_proforma_invoice(kode) 
{	
	$.ajax({
		url: "get_kode_proforma_invoice/" + kode + "/" + pi_pc_layar() + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (id) {

			$('[name="prof_inv_number"]').val(id);

		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire('Could not get the proforma number', 'Please try again.', 'error');
		}
	});
}

//ubah september
function get_kode_proforma_invoice_cbd(kode) 
{
	var type_pi  = $('[name="prof_type_pi"]').val();
	if (type_pi != '') {
		$.ajax({
			url: "get_kode_proforma_invoice_cbd/" + kode + "/" + type_pi + "/" + pi_pc_layar() + "/",		
			type: "GET",
			dataType: "JSON",
			success: function (id) {

				$('[name="prof_inv_number"]').val(id);

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}else{
		alert("Please Choose Type PI");
		$('[name="prof_shipp_cbd"]').val("");
		$('[name="prof_peb"]').val("");
	}
}

//ubah september
function get_kode_cbd(kode){
	$('[name="prof_shipp_cbd"]').val("");
	$('[name="prof_peb"]').val("");
	if (kode == 'D') {
		$('[name="prof_check_dp"]').prop('disabled', false);
	}else{
		$('[name="prof_check_dp"]').prop('disabled', true);
		$('[name="prof_check_dp"]').prop('checked', false);
		$('[name="pilih_dp_prof"]').prop('disabled', true);
		$('[name="prof_dp"]').prop('readonly', true);
		$('[name="prof_dp"]').val("");
		$('[name="prof_dp_h"]').val("");
		$('[name="prof_dp_h2"]').val("");
	}

	$.ajax({
		url: "get_kode_cbd/" + kode,		
		type: "GET",
		dataType: "JSON",
		success: function (id) {

			$('[name="prof_inv_number"]').val(id);

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}


function cari_prof_top() {

	//Clear Component
	$('#tbl_prof_top tbody tr').remove();
	$('#prof_top').val("");
	$('#prof_top_time').val("");
	$('#prof_id_top').val("");
	//		
	var id_cust = $('[name="prof_customer"]').val()		
	var formData = {
		"id_cust": id_cust,		
	};
    //
    $.ajax({		
    	url: "cari_prof_top/" + id_cust + "/",		
    	type: "POST",		
    	data: formData,
    	dataType: "JSON",
    	success: function (response) {

    		var trHTML = '';
    		$.each(response, function (i, item) {
    			trHTML += '<tr>';	
    			trHTML += '<td><button id="prof_add_top" name="prof_add_top" type="button" class="btn btn-info btn-sm" onclick="add_prof_top()" >Add</td>';
    			trHTML += '<td>' + item.customer + "</td>";
    			trHTML += '<td>' + item.type + "</td>";			
    			trHTML += '<td>' + item.top + "</td>";
    			trHTML += '<td>' + item.status + "</td>";	
    			trHTML += '<td>' + item.id + "</td>";			
    			trHTML += '</tr>';

    		});

    		$('#tbl_prof_top').append(trHTML);				

    	},
    	error: function (jqXHR, textStatus, errorThrown) {
    		Swal.fire('Could not load the term of payment', 'Please try again.', 'error');
    	}
    });	
}

function add_prof_top() { 
	var table = document.getElementById("tbl_prof_top");
	var rows = table.getElementsByTagName("tr");	
	for (i = 0; i < rows.length; i++) {
		var currentRow = table.rows[i];
		var createClickHandler = function(row) {
			return function() {
		  // Var Cell	
		  var type_cell     = row.getElementsByTagName("td")[2];
		  var top_cell      = row.getElementsByTagName("td")[3];
		  var id_cell       = row.getElementsByTagName("td")[5];				
		  //
		  var type   = type_cell.innerHTML;	
		  var top    = top_cell.innerHTML;
		  var id     = id_cell.innerHTML;		 
		  //
		  document.getElementById("prof_top").value = type;
		  document.getElementById("prof_top_time").value = top;	 
		  document.getElementById("prof_id_top").value = id;	 	 	  
		  
		};

	};
	currentRow.onclick = createClickHandler(currentRow);
}	

$('#modal-add-prof-top').modal('hide');

}

//ubah september

function add_id_for_proforma_inv(){ 	
	
	delete_invoice_detail_proforma_temporary();
    //
    $('#table-proforma-sodet tbody tr').remove();	
    $('#table-proforma-invoice tbody tr').remove();	
    $('[name="prof_grandtotal"]').val("");
    $('[name="prof_dp"]').val("");
    $('[name="prof_diskon"]').val("");
    $('[name="id_ppn_prof"]').val("");
    $('[name="prof_twot"]').val("");
    $('[name="prof_twot2"]').val("");
    $('[name="prof_twot_h"]').val("");
    $('[name="prof_taxes"]').val("");
    $('[name="prof_taxes_h"]').val("");
    $('[name="prof_grandtotal_h"]').val("");
    $('[name="prof_dp_h"]').val("");
    $('[name="prof_dp"]').prop('readonly', true);
    $('[name="prof_check_dp"]').prop('checked', false);
    // Layar Proforma Invoice punya aturan DP per tipe: tipe DP centangnya
    // dipasang & dikunci, CBD justru dilepas & dikunci. Pengosongan di atas
    // menghapusnya, jadi aturannya dipasang lagi - tanpa ini centang DP yang
    // terkunci tidak bisa dipasang lagi oleh user.
    if (typeof pi_atur_tipe === 'function') { pi_atur_tipe(); }
	//
	$cust_prof = $("#prof_customer :selected").text(); 	
	$idcust_prof = $('[name="prof_customer"]').val()	
	//
	$('[name="prof_custm"]').val($cust_prof);
	$('[name="prof_id_custm"]').val($idcust_prof);

}
//ubah september
function cari_so_proforma(){

	$('#example4 tbody tr').remove();
	$('#table-proforma-invoice tbody tr').remove();
	pilihsemua();

	$("#cek_sodet").prop("checked", false);

	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	var id_customer = $('#prof_id_custm').val();

		$.ajax({
			url: "cari_so_proforma/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';				
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_so_proforma" id="pilih_so_proforma" value = ' + item.id_so + ' onclick="tambah_dataso(' + item.id_so + ')" class="flat"></td>';									
					trHTML += '<td>' + item.so_no + "</td>";
					trHTML += '<td>' + item.so_date + "</td>";			
					trHTML += '<td>' + item.Supplier + "</td>";
					trHTML += '<td>' + item.buyerno + "</td>";
					trHTML += '<td align="center">' + item.curr + "</td>";
					trHTML += '<td align="right">' + item.qty + "</td>";	
					trHTML += '<td align="right">' + item.unit_price + "</td>";	
					trHTML += '<td align="right">' + item.total_price + "</td>";
					trHTML += '<td align="center">' + item.id_so + "</td>";					
					trHTML += '</tr>';
				});

				$('#example4').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	


	}


	function cari_so_proforma_cbd(){

		$('#example4 tbody tr').remove();
		$('#table-proforma-invoice tbody tr').remove();
		pilihsemua();

		$("#cek_sodet").prop("checked", false);

	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	var id_customer = $('#prof_id_custm').val();

		$.ajax({
			url: "cari_so_proforma_cbd/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';				
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_so_proforma" id="pilih_so_proforma" value = ' + item.id_so + ' onclick="tambah_dataso(' + item.id_so + ')" class="flat"></td>';									
					trHTML += '<td>' + item.so_no + "</td>";
					trHTML += '<td>' + item.so_date + "</td>";			
					trHTML += '<td>' + item.Supplier + "</td>";
					trHTML += '<td>' + item.buyerno + "</td>";
					trHTML += '<td align="center">' + item.curr + "</td>";
					trHTML += '<td align="right">' + item.qty + "</td>";	
					trHTML += '<td align="right">' + item.unit_price + "</td>";	
					trHTML += '<td align="right">' + item.total_price + "</td>";
					trHTML += '<td align="center">' + item.id_so + "</td>";					
					trHTML += '</tr>';
				});

				$('#example4').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	


	}
//ubah september
function duplicate_data_so_proforma(){ 

	delete_invoice_detail_proforma_temporary()
	delete_so_detail_proforma_temporary()
	simpan_invoice_detail_proforma_temporary()
	simpan_so_detail_proforma_temporary()


}

function simpan_invoice_detail_proforma_temporary(){
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];	
			
			$("#example4 input[name='pilih_so_proforma']:checked").each(function () {
				var rows = $(this).closest("tr")[0];
				//
				var qty = rows.cells[6].innerHTML; 
				var unit_price = rows.cells[7].innerHTML;
				var total_price = rows.cells[8].innerHTML;
				//
				qty = qty.replace(/,/g, '');
				unit_price = unit_price.replace(/,/g, '');
				total_price = total_price.replace(/,/g, '');
                //
                data.push({							
					//"id_invoice_proforma": rows.cells[0].innerHTML,
					"so_no": rows.cells[1].innerHTML,	
					"so_date": rows.cells[2].innerHTML,						
					"buyerno": rows.cells[4].innerHTML,
					"curr": rows.cells[5].innerHTML,
					"qty": qty,
					"unit_price": unit_price,					
					"total_price": total_price,
					"id_so": rows.cells[9].innerHTML,									
				})			 

            });

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_detail_proforma_temporary/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SO Proforma Temporary
					load_invoice_detail_proforma_temporary();                   		
					$('#modal-add-so-proforma').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}

//ubah september
function simpan_so_detail_proforma_temporary(){
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];	
			
			$("#table-so-detail input[name='mdl_cek_sodet']:checked").each(function () {
				var rows = $(this).closest("tr")[0];
				//
				var id_so_det = rows.cells[0].innerHTML;
				var no_so = rows.cells[1].innerHTML;
				var produk_det = rows.cells[2].innerHTML;
				var curr = rows.cells[3].innerHTML;
				var qty = rows.cells[4].innerHTML;
				var uom = rows.cells[5].innerHTML;
				var price = rows.cells[6].innerHTML;
				var total = rows.cells[7].innerHTML; 
				// var unit_price = rows.cells[7].innerHTML;
				// var total_price = rows.cells[8].innerHTML;
				// //
				// qty = qty.replace(/,/g, '');
				// unit_price = unit_price.replace(/,/g, '');
				// total_price = total_price.replace(/,/g, '');
                //
                data.push({							
                	"id_so_det": id_so_det,	
                	"no_so": no_so,						
                	"produk_det": produk_det,
                	"curr": curr,
                	"qty": qty,
                	"uom": uom,				
                	"price": price,
                	"total": total,									
                })	
				// alert(id_so_det + no_so + produk_det + curr + qty + uom + price + total);		 

			});

			var fdata = {
				'data_table': data
			}

			$.ajax({				
				url: "simpan_so_detail_proforma_temporary/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SO Proforma Temporary
					load_so_detail_proforma_temporary();                   		
					$('#modal-add-so-proforma').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}

function load_invoice_detail_proforma_temporary(){ 

	$('#table-proforma-invoice tbody tr').remove();
	//
	$.ajax({		
		url: "load_invoice_detail_proforma_temporary/",							
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';		
				trHTML += '<td>' + item.id_so + "</td>";		
				trHTML += '<td>' + item.so_no + "</td>";
				trHTML += '<td>' + item.so_date + "</td>";										    					
				trHTML += '<td>' + item.buyerno + "</td>";		
				trHTML += '<td align="center">' + item.curr + "</td>";	
				trHTML += '<td align="right">' + item.qty + "</td>";	
				// Sama seperti tabel so_det: yang dipajang 2 desimal, yang
				// disimpan nilai apa adanya dari data-price / data-total.
				trHTML += '<td align="right" data-price="' + pi_data_nilai(item.unit_price_raw) + '">' + item.unit_price + "</td>";
				trHTML += '<td align="right" data-total="' + pi_data_nilai(item.total_raw) + '">' + item.total_price + "</td>";											
				trHTML += '</tr>';

			});
			$('#table-proforma-invoice').append(trHTML);
                        //Grand Total SO Proforma
                        sum_grandtotal_proforma(); 

                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                    	Swal.fire('Could not load the SO list', 'Please try again.', 'error');
                    }
                });  	  	

}

//ubah september
function load_so_detail_proforma_temporary(){ 

	$('#table-proforma-sodet tbody tr').remove();
	//
	$.ajax({		
		url: "load_so_detail_proforma_temporary/",							
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				// Satu baris bisa mewakili banyak so_det - lihat pilihan Group By di
				// modal Add SO. Daftar id-nya dibawa di data-ids: itu yang ditandai
				// terpakai waktu simpan, bukan cuma id yang tampil di kolom pertama.
				var ids = item.id_so_det_list ? item.id_so_det_list : item.id_so_det;
				trHTML += '<tr data-ids="' + pi_data_nilai(ids) + '">';		
				trHTML += '<td>' + item.id_so_det + "</td>";		
				trHTML += '<td>' + item.no_so + "</td>";
				trHTML += '<td>' + item.produk_det + "</td>";										    					
				trHTML += '<td>' + item.curr + "</td>";	
				// Qty boleh diketik ulang di sini juga - yang ditagih tidak selalu
				// sama dengan qty SO-nya.
				trHTML += '<td align="right"><input type="text" class="form-control form-control-sm text-right pi-qty-sodet"'
					+ ' value="' + item.qty + '" autocomplete="off" inputmode="decimal"></td>';		
				trHTML += '<td align="center">' + item.uom + "</td>";	
				trHTML += '<td align="right">' + item.unit_price + "</td>";	
				// Yang dipajang total yang sudah dibulatkan 2 angka; nilai apa
				// adanya dititipkan di data-total - itu yang ikut tersimpan.
				trHTML += '<td align="right" data-total="' + pi_data_nilai(item.total_raw) + '">' + item.total_price + "</td>";											
				trHTML += '</tr>';

			});
			$('#table-proforma-sodet').append(trHTML);
                        //Grand Total SO Proforma
                        sum_grandtotal_proforma(); 

                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                    	Swal.fire('Could not load the SO detail', 'Please try again.', 'error');
                    }
                });  	  	

}

function delete_invoice_detail_proforma_temporary(){ 

	$.ajax({						
		url: "delete_invoice_detail_proforma_temporary/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});
	
}

//ubah september 
function delete_so_detail_proforma_temporary(){ 

	$.ajax({						
		url: "delete_so_detail_proforma_temporary/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});
	
}
//ubah september
function sum_grandtotal_proforma(){
    //
    $.ajax({		
    	url: "sum_grandtotal_proforma/",							
    	type: "GET",
    	dataType: "JSON",
    	success: function (response) {				
    		$.each(response, function (i, item) {

    			$('[name="prof_grandtotal"]').val(item.grand_total);
    			$('[name="prof_grandtotal_h"]').val(formatMoney(item.grand_total));
    			$('[name="prof_twot"]').val(item.grand_total);
    			$('[name="prof_twot2"]').val(item.grand_total);
    			// Nilai SO sebelum diskon - dipakai layar Proforma Invoice
    			// sebagai pegangan, karena Total Without Tax ikut turun
    			// begitu Discount diisi. Layar lain tidak punya kotak ini,
    			// jadi barisnya cuma lewat tanpa efek.
    			$('[name="prof_total_so_h"]').val(formatMoney(item.grand_total));
    			$('[name="prof_twot_h"]').val(formatMoney(item.grand_total));

    		});	
					//							
				},
				error: function (jqXHR, textStatus, errorThrown) {
					Swal.fire('Could not load the summary', 'Please try again.', 'error');
				}
			});  	  
}

//ubah september
// Validasi & konfirmasi simpan Proforma Invoice. Dulu pakai alert() lalu
// membuka modal konfirmasi; sekarang Swal - seragam dengan layar lain, dan
// nomor PI-nya ikut ditunjukkan sebelum user menekan Save.
function add_data_proforma_invoice(){
	var x     = $('[name="prof_shipp"]').val();
	var peb   = $('[name="prof_peb"]').val();
	var total = $('[name="prof_grandtotal"]').val();
	var no_pi = $('[name="prof_inv_number"]').val();
	// Satu layar untuk PI, PI NON SO, DP & CBD. DP & CBD punya tabel,
	// penanda SO, dan jurnalnya sendiri - lihat pi_tipe_cbd() di
	// crud-proforma-invoice.js.
	var tipe  = (typeof pi_tipe === 'function') ? pi_tipe() : 'PI';
	var cbd   = (typeof pi_tipe_cbd === 'function') ? pi_tipe_cbd() : false;

	if (x == "") {
		Swal.fire('Shipp is required', 'Pick Local or Export first.', 'warning');
		return false;
	}
	if (x == "Export" && peb == "") {
		Swal.fire('PEB is required', 'An export proforma invoice needs a PEB number.', 'warning');
		$('[name="prof_peb"]').focus();
		return false;
	}
	if (total == "" || total == "0") {
		// PI NON SO barisnya diketik sendiri - tidak ada SO yang bisa ditambah.
		if (tipe == 'PI NON SO') {
			Swal.fire('No row yet', 'Grand total is still zero. Please add a row first.', 'warning');
			$('#pi-baris-tambah').focus();
		} else {
			Swal.fire('No SO selected', 'Grand total is still zero. Please add the SO first.', 'warning');
			$('[name="prof_so_number2"]').focus();
		}
		return false;
	}
	// DP tanpa nilai DP tidak ada artinya - itu yang ditagih.
	if (tipe == 'DP' && !(parseFloat($('[name="prof_dp"]').val()) > 0)) {
		Swal.fire('DP is required', 'Tick DP Max 75% and fill the down payment first.', 'warning');
		$('[name="prof_dp"]').focus();
		return false;
	}

	$('[name="prof_no_inv_mdl"]').val(no_pi);
	Swal.fire({
		icon: 'question',
		title: 'Save this proforma invoice?',
		html: 'Number <b>' + no_pi + '</b> (' + tipe + ') will be saved.',
		showCancelButton: true,
		confirmButtonText: 'Yes, save it',
		cancelButtonText: 'Back'
	}).then(function (h) {
		if (!h.isConfirmed) { return; }
		if (!cbd) { save_proforma_invoice(); return; }
		// DP & CBD menulis jurnal juga, dan jurnalnya membaca COA yang
		// diambil dari server - jadi ditunggu dulu sampai dapat.
		if (typeof pi_ambil_coa === 'function') {
			pi_ambil_coa().always(function () { save_proforma_invoice_cbd(); });
		} else {
			save_proforma_invoice_cbd();
		}
	});
}

//ubah desember
function add_data_proforma_invoice_cbd(){ 
	let y   = $('[name="prof_type_pi"]').val();
	let x   = $('[name="prof_shipp_cbd"]').val();
	let peb = $('[name="prof_peb"]').val();
	let total = $('[name="prof_grandtotal"]').val();
	let dp = $('[name="prof_dp"]').val();
	if (y == "") {
		alert("Type Shipp is required");
		$('[name="prof_type_pi"]').focus();
		return false;
	}

	if (x == "") {
		alert("Shipp is required");
		$('[name="prof_shipp_cbd"]').focus();
		return false;
	}

	if (x == "Export" && peb == "" ){
		alert("PEB Export is required");
		$('[name="prof_peb"]').focus();
		return false;
	}

	if (total == "" || total == "0") {
		alert("Grand Total Can't be Zero, Please Add Data SO");
		$('[name="prof_so_number2"]').focus();
		return false;
	}

	if (y == "DP" && dp <= 1) {
		alert("Please Input DP");
		$('[name="prof_dp"]').focus();
		return false;
	}

	getcoa4();
	getcoa_ppn4();

	var no_proforma_invoice = $('[name="prof_inv_number"]').val()	
		 // alert(no_proforma_invoice);
		 //
		 $('[name="prof_no_inv_mdl"]').val(no_proforma_invoice);
		 $('#modal-simpan-proforma-invoice').modal('show');  		
		}

//ubah desember
function getcoa4() 
{	

	let shipp 		 = $('[name="prof_shipp_cbd"]').val();
	console.log(shipp);

	$.ajax({
		url: "getcoa4/" + shipp + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_deb4"]').val(data.no_coa);
			$('[name="nama_coa_deb4"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}
//ubah desember
function getcoa_ppn4() 
{	

	let shipp 		 = $('[name="prof_shipp_cbd"]').val();
	console.log(shipp);

	$.ajax({
		url: "getcoa_ppn4/" + shipp + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_ppn4"]').val(data.no_coa);
			$('[name="nama_coa_ppn4"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}


//ubah september
function input_dp_proforma_invoice() { 	
	
	var persen = 0.75;
	var nilai = $('[name="prof_grandtotal"]').val();
	var nilai_input_dp = $('[name="prof_dp"]').val();		
	var grandtotal = nilai.replace(/,/g, '')
	var hasil_persen = grandtotal * persen;
	//
	if (nilai_input_dp > hasil_persen){ 
		Swal.fire('DP is too high', 'The down payment cannot be more than 75% of the SO grand total (' + formatMoney(hasil_persen) + ').', 'warning');
		$('[name="prof_dp"]').val(hasil_persen);
		$('[name="prof_dp_h"]').val(formatMoney(hasil_persen));
	} else{	
		$('[name="prof_dp_h"]').val(formatMoney(nilai_input_dp));
	}
}

//ubah september
function input_dp_proforma_invoice2() { 	
	
	var persen = 0.75;
	var persen_h = 75;
	var nilai = $('[name="prof_grandtotal"]').val();
	var nilai_input_dp = $('[name="prof_dp"]').val();
	var patokan = $('[name="pilih_dp_prof"]').val();		
	var grandtotal = nilai.replace(/,/g, '')
	var hasil_persen = grandtotal * persen;
	var hasil_persen_h = grandtotal * (nilai_input_dp / 100);
	//
	if (patokan == '%') {
		if (nilai_input_dp > persen_h){ 
			Swal.fire('DP is too high', 'The down payment cannot be more than 75% of the SO grand total.', 'warning');
			$('[name="prof_dp"]').val(persen_h);
			$('[name="prof_dp_h"]').val(formatMoney(hasil_persen));
			$('[name="prof_dp_h2"]').val(hasil_persen.toFixed(2));
		} else{	
			$('[name="prof_dp_h"]').val(formatMoney(hasil_persen_h));
			$('[name="prof_dp_h2"]').val(hasil_persen_h.toFixed(2));
		}
	}else{
		if (nilai_input_dp > hasil_persen){ 
			Swal.fire('DP is too high', 'The down payment cannot be more than 75% of the SO grand total (' + formatMoney(hasil_persen) + ').', 'warning');
			$('[name="prof_dp"]').val(hasil_persen.toFixed(2));
			$('[name="prof_dp_h"]').val(formatMoney(hasil_persen));
			$('[name="prof_dp_h2"]').val(hasil_persen.toFixed(2));
		} else{	
			$('[name="prof_dp_h"]').val(formatMoney(nilai_input_dp));
			$('[name="prof_dp_h2"]').val(nilai_input_dp.toFixed(2));
		}
	}
}

//ubah september
function ganti_dp(ganti) { 	
	
	$('[name="prof_dp"]').val("");
	$('[name="prof_dp_h"]').val("");
	$('[name="prof_dp_h2"]').val("");

}


//ubah september
function input_diskon_proforma() { 	
	var hasil_diskon = 0;
	var total = 0;
	var hasil_ppn = 0;
	var twot = 0;
	var nol = 0;
	var input_diskon = 0;
	var prof_ppn =parseFloat($('[name="id_ppn_prof"]').val()) || 0;
	var nilai =parseFloat($('[name="prof_twot2"]').val()) || 0;
	var patokan = $('[name="pilih_diskn_prof"]').val();
	var input_diskon_ =parseFloat($('[name="prof_diskon"]').val()) || 0;

	if (input_diskon_ >=1) {
		input_diskon = input_diskon_;
	}else{
		input_diskon = 0;
		$('[name="prof_diskon"]').val('');
	}
	
	if (patokan == '%') {
		if (input_diskon > 100){
			$('[name="prof_diskon"]').val("100")
			hasil_diskon = nilai * 1;
			twot = parseFloat(nilai - hasil_diskon);
		}else{
			hasil_diskon = nilai * (input_diskon/100);
			twot = parseFloat(nilai - hasil_diskon);
		}
	}else{
		if (input_diskon > nilai){
			$('[name="prof_diskon"]').val(nilai.toFixed(2))
			hasil_diskon = nilai;
			twot = parseFloat(nilai - hasil_diskon);
		}else{
			hasil_diskon = input_diskon;
			twot = parseFloat(nilai - hasil_diskon);
		}
	}

	hasil_ppn = parseFloat(twot * (prof_ppn/100));
	total = (twot + (twot * (prof_ppn/100)));
	
	//
	
	$('[name="prof_twot"]').val(twot.toFixed(2));
	$('[name="prof_twot_h"]').val(formatMoney(twot.toFixed(2)));	
	$('[name="prof_taxes"]').val(hasil_ppn.toFixed(2));
	$('[name="prof_taxes_h"]').val(formatMoney(hasil_ppn.toFixed(2)));
	$('[name="prof_grandtotal"]').val(total.toFixed(2));
	$('[name="prof_grandtotal_h"]').val(formatMoney(total.toFixed(2)));
	$('[name="prof_dp"]').val("");
	$('[name="prof_dp_h"]').val("");
	

}

//ubah september
function hitung_ppn(ppn) { 	
	var total = 0;
	var hasil_ppn = 0;
	var ppn_h = ppn;
	var nilai = parseFloat($('[name="prof_twot"]').val());
	hasil_ppn = parseFloat(nilai * (ppn_h/100));
	total = (nilai + (nilai * (ppn_h/100)));
	//
	$('[name="prof_taxes"]').val(hasil_ppn.toFixed(2));
	$('[name="prof_taxes_h"]').val(formatMoney(hasil_ppn.toFixed(2)));
	$('[name="prof_grandtotal"]').val(total.toFixed(2));
	$('[name="prof_grandtotal_h"]').val(formatMoney(total.toFixed(2)));
	$('[name="prof_dp"]').val("");
	$('[name="prof_dp_h"]').val("");
	// alert(total);
}


//ubah september
function ganti_diskon(ganti) { 	
	var total = 0;
	var hasil_ppn = 0;
	var g_diskon = ganti;
	var prof_ppn =parseFloat($('[name="id_ppn_prof"]').val()) || 0;
	var nilai =parseFloat($('[name="prof_twot2"]').val()) || 0;
	var patokan = $('[name="pilih_diskn_prof"]').val();
	var input_diskon =parseFloat($('[name="prof_diskon"]').val()) || 0;	

	if (g_diskon == '%') {
		if (input_diskon > 100){
			$('[name="prof_diskon"]').val("100")
			hasil_diskon = nilai * 1;
			twot = parseFloat(nilai - hasil_diskon);
		}else{
			hasil_diskon = nilai * (input_diskon/100);
			twot = parseFloat(nilai - hasil_diskon);
		}
	}else{
		if (input_diskon > nilai){
			$('[name="prof_diskon"]').val(nilai.toFixed(2))
			hasil_diskon = nilai;
			twot = parseFloat(nilai - hasil_diskon);
		}else{
			hasil_diskon = input_diskon;
			twot = parseFloat(nilai - hasil_diskon);
		}
	}	
	hasil_ppn = parseFloat(twot * (prof_ppn/100));
	total = (twot + (twot * (prof_ppn/100)));
	//
	
	$('[name="prof_twot"]').val(twot.toFixed(2));
	$('[name="prof_twot_h"]').val(formatMoney(twot.toFixed(2)));	
	$('[name="prof_taxes"]').val(hasil_ppn.toFixed(2));
	$('[name="prof_taxes_h"]').val(formatMoney(hasil_ppn.toFixed(2)));
	$('[name="prof_grandtotal"]').val(total.toFixed(2));
	$('[name="prof_grandtotal_h"]').val(formatMoney(total.toFixed(2)));
	$('[name="prof_dp"]').val("");
	$('[name="prof_dp_h"]').val("");
	
	// alert(total);
}


function save_proforma_invoice(){ 

	simpan_proforma_invoice_header()	

}
//ubah september
function simpan_proforma_invoice_header() { 
	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var no_proforma_inv    = $('#prof_inv_number').val();
            var id_customer        = $('#prof_customer').val();
            var shipp              = $('#prof_shipp').val();
            var peb                = $('#prof_peb').val();
            var id_type            = $('#prof_type').val();
            var status             = "POST";                        
            var type_barang        = $('#prof_material_type').val();
            // TOP tidak dipakai di proforma lagi. Yang ditagih & nomor faktur
            // pajaknya diisi langsung di layar ini.
            var billed_to          = $('#prof_billed_to').val() || '';
            var no_faktur_pajak    = $('#prof_faktur_pajak').val() || '';
            var id_bank            = $('#id_bank_prof').val();
            var type_so            = $('#type_so_prof').val();
            var twot               = $('#prof_twot').val();
            var ppn                = $('#prof_taxes').val();
            var total              = $('#prof_grandtotal').val();
            var dp                 = $('#prof_dp').val();
            var diskon             = $('#prof_diskon').val();
            var type_diskon        = $('#pilih_diskn_prof').val();
            var percentage_ppn     = $('#id_ppn_prof').val();
            // Jenis proformanya (PI, PI NON SO, DP, CBD) ikut tersimpan -
            // menu Create Invoice yang akan membacanya nanti.
            var type_pi            = $('#prof_type_pi').val() || 'PI';
            // Profit centernya juga. Tiga hal bergantung padanya: bentuk
            // nomor PI, penanda "SO ini sudah dipakai PI" untuk knitting
            // (Model_nag::_pi_knitting_terpakai), dan penolakan uang muka
            // lintas profit center di Create Invoice. Selama kolomnya belum
            // ada - migrations/20261112 belum dijalankan - nilainya terbuang
            // sendiri oleh Model_nag::_saring_kolom(), dan layarnya sudah
            // menolak menarik SO knitting jauh sebelum sampai sini.
            var profit_center      = pi_pc_layar();
            // Mode edit: proforma lamanya dilepas dulu - baris SO-nya
            // dibebaskan dan barisnya dihapus - lalu isi layar ditulis
            // ulang dengan NOMOR YANG SAMA. Dikerjakan serentak supaya
            // urutannya pasti: lepas dulu, baru simpan.
            var id_edit = $.trim(String($('#prof_id_edit').val() || ''));
            if (id_edit !== '') {
                $.ajax({
                    url: 'pi_hapus_untuk_edit_json/',
                    type: 'POST',
                    data: { id: id_edit },
                    dataType: 'JSON',
                    async: false
                });
            }
            // Bentuk baris SO-nya juga: cetakan & layar Edit memakainya.
            var grouping           = $('#pi-grouping').val() || 'PRODUCT_COLOR_SIZE';
			//					
			//Set Now Date Proforma Invoice
			var tgl_proforma_inv   = new Date();		
			var dd = tgl_proforma_inv.getDate();
			var mm = tgl_proforma_inv.getMonth() + 1; 
			var yyyy = tgl_proforma_inv.getFullYear();	
			tgl_proforma_inv = yyyy+'-'+mm+'-'+dd;
			//			
			data.push({		
				"type_pi": type_pi,
				"profit_center": profit_center,
				"grouping": grouping,
				"no_proforma_invoice": no_proforma_inv,
				"id_customer": id_customer,
				"shipp": shipp,	
				"peb": peb,					
				"id_type": id_type,
				"status": status,
				"tgl_proforma_inv": tgl_proforma_inv,	
				"type_barang": type_barang,		
				"billed_to": billed_to,
				"no_faktur_pajak": no_faktur_pajak,	
				"id_bank": id_bank,		
				"type_so": type_so,
				"twot": twot,	
				"ppn": ppn,		
				"total": total,	
				"dp": dp,
				"diskon": diskon,	
				"type_diskon": type_diskon,		
				"percentage_ppn": percentage_ppn,												
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_proforma_invoice_header/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}		
					
					//Simpan Proforma Invoice Detail - halamannya baru boleh
					//dimuat ulang SESUDAH ketiganya benar-benar tersimpan.
					//Dulu ketiganya cuma dipanggil lalu langsung reload, jadi
					//permintaan yang masih mengantre ikut dibatalkan browser -
					//akibatnya detail SO-nya tidak tersimpan dan proformanya
					//tidak pernah muncul di List Proforma Invoice.
					$.when(
						simpan_proforma_invoice_detail(),
						update_proforma_invoice_sodet(),
						simpan_proforma_invoice_detail_so()
					).done(function () {
					    //Hide Modal
					    $('#modal-simpan-proforma-invoice').modal('hide'); 
						// Layar Proforma Invoice menampilkan pesan tersimpan beserta
						// nomor PI-nya sendiri, lalu yang memutuskan pindah halaman.
						// Layar lain yang tidak punya kaitan ini tetap muat ulang
						// seperti sebelumnya.
						if (typeof pi_setelah_simpan === 'function') {
							pi_setelah_simpan(no_proforma_inv);
							return;
						}
						//Reload Page
						window.location.reload();
					}).fail(function () {
						//Jangan dimuat ulang kalau ada yang gagal - isian di layar
						//masih utuh, jadi user bisa langsung mencoba menyimpan lagi.
						Swal.fire('Save failed',
							'The proforma invoice detail could not be saved. Please try again.',
							'error');
					});

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});

}


//ubah desember
function save_proforma_invoice_cbd(){ 

	simpan_proforma_invoice_header_cbd();
	var dp = $('#id_ppn_prof').val();
	at_credit_dpcbd();
	if (dp > 0) {		
		at_dp_dpcbd();
	}	

}

//ubah desember
function at_credit_dpcbd() { 
	

	var data = [];
	var cust_ctg = '';
	var total = 0;
	var total_ppn = 0;
	var total_pi = 0;

	var type_inv 	 	= $('[name="prof_type_pi"]').val();
	var ppn 	 		= $('[name="id_ppn_prof"]').val();

	if (type_inv == 'CBD') {
		total_pi = $('[name="prof_twot"]').val();
	}else{
		total_pi = $('[name="prof_dp_h2"]').val();
	}

	if (ppn == '0') {
		total_ppn = $('[name="prof_taxes"]').val();
	}else{
		total_ppn = total_pi * (ppn/100);
	}

	if (type_inv == 'CBD') {
		total = total_pi;
	}else{
		total = total_pi - total_ppn;
	}

	console.log(total_pi)
	data.push({		
		"no_inv": $('#prof_inv_number').val(),
		"no_coa": $('#no_coa_deb4').val(),
		"nama_coa": $('#nama_coa_deb4').val(),
		"total": total,																							
	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_credit_dpcbd/" ,		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}

//ubah desember
function at_dp_dpcbd() { 
	

	var data = [];
	var cust_ctg = '';
	var total = 0;
	var total_ppn = 0;

	var type_inv 	 	= $('[name="prof_type_pi"]').val();
	var ppn 	 		= $('[name="id_ppn_prof"]').val();
	var nilai_dp    	= $('[name="prof_dp_h2"]').val();

	if (type_inv == 'CBD') {
		total_ppn = $('[name="prof_taxes"]').val();
	}else{
		total_ppn = nilai_dp * (ppn/100);
	}


	data.push({		
		"no_inv": $('#prof_inv_number').val(),
		"no_coa": $('#no_coa_ppn4').val(),
		"nama_coa": $('#nama_coa_ppn4').val(),
		"total": total_ppn,																							
	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_credit_dpcbd/" ,		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


//ubah september
function simpan_proforma_invoice_header_cbd() { 
	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var no_proforma_inv    = $('#prof_inv_number').val();
            var id_customer        = $('#prof_customer').val();
            var shipp              = $('#prof_shipp').val();
            var peb                = $('#prof_peb').val();
            var id_type            = $('#prof_type').val();
            var status             = "POST";                        
            var type_barang        = $('#prof_material_type').val();
            // TOP tidak dipakai di proforma lagi. Yang ditagih & nomor faktur
            // pajaknya diisi langsung di layar ini.
            var billed_to          = $('#prof_billed_to').val() || '';
            var no_faktur_pajak    = $('#prof_faktur_pajak').val() || '';
            var id_bank            = $('#id_bank_prof').val();
            var type_so            = $('#type_so_prof').val();
            var twot               = $('#prof_twot').val();
            var ppn                = $('#prof_taxes').val();
            var total              = $('#prof_grandtotal').val();
            var dp                 = $('#prof_dp').val();
            var diskon             = $('#prof_diskon').val();
            var type_diskon        = $('#pilih_diskn_prof').val();
            var percentage_ppn     = $('#id_ppn_prof').val();
            var tipe_dp     	   = $('#pilih_dp_prof').val();
            var value_dp     	   = $('#prof_dp_h2').val();
            // Jenis proformanya (DP / CBD) ikut tersimpan - dibaca menu
            // Create Invoice nanti. Bentuk baris SO-nya juga.
            var type_pi            = $('#prof_type_pi').val() || 'CBD';
            // Profit centernya juga. Tiga hal bergantung padanya: bentuk
            // nomor PI, penanda "SO ini sudah dipakai PI" untuk knitting
            // (Model_nag::_pi_knitting_terpakai), dan penolakan uang muka
            // lintas profit center di Create Invoice. Selama kolomnya belum
            // ada - migrations/20261112 belum dijalankan - nilainya terbuang
            // sendiri oleh Model_nag::_saring_kolom(), dan layarnya sudah
            // menolak menarik SO knitting jauh sebelum sampai sini.
            var profit_center      = pi_pc_layar();
            var grouping           = $('#pi-grouping').val() || 'PRODUCT_COLOR_SIZE';
			//					
			//Set Now Date Proforma Invoice
			var tgl_proforma_inv   = new Date();		
			var dd = tgl_proforma_inv.getDate();
			var mm = tgl_proforma_inv.getMonth() + 1; 
			var yyyy = tgl_proforma_inv.getFullYear();	
			tgl_proforma_inv = yyyy+'-'+mm+'-'+dd;
			//			
			data.push({		
				"no_proforma_invoice": no_proforma_inv,
				"id_customer": id_customer,
				"shipp": shipp,	
				"peb": peb,					
				"id_type": id_type,
				"status": status,
				"tgl_proforma_inv": tgl_proforma_inv,	
				"type_barang": type_barang,		
				"billed_to": billed_to,
				"no_faktur_pajak": no_faktur_pajak,	
				"id_bank": id_bank,		
				"type_so": type_so,
				"twot": twot,	
				"ppn": ppn,		
				"total": total,	
				"dp": dp,
				"diskon": diskon,	
				"type_diskon": type_diskon,		
				"percentage_ppn": percentage_ppn,
				"tipe_dp": tipe_dp,		
				"value_dp": value_dp,
				"type_pi": type_pi,
				"profit_center": profit_center,
				"grouping": grouping,												
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_proforma_invoice_header_cbd/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}		
					
					//Simpan Proforma Invoice Detail - halamannya baru boleh
					//dimuat ulang SESUDAH ketiganya benar-benar tersimpan.
					//Dulu ketiganya cuma dipanggil lalu langsung reload, jadi
					//permintaan yang masih mengantre ikut dibatalkan browser -
					//akibatnya detail SO-nya tidak tersimpan dan proformanya
					//tidak pernah muncul di List Proforma Invoice.
					$.when(
						simpan_proforma_invoice_detail_cbd(),
						update_proforma_invoice_sodet_cbd(),
						simpan_proforma_invoice_detail_so_cbd()
					).done(function () {
					    //Hide Modal
					    $('#modal-simpan-proforma-invoice').modal('hide'); 
						// Layar Proforma Invoice yang baru menampilkan pesan
						// tersimpan beserta nomornya sendiri - sama seperti
						// alur PI biasa. Layar lama tetap muat ulang.
						if (typeof pi_setelah_simpan === 'function') {
							pi_setelah_simpan(no_proforma_inv);
							return;
						}
						//Reload Page
						window.location.reload();
					}).fail(function () {
						//Jangan dimuat ulang kalau ada yang gagal - isian di layar
						//masih utuh, jadi user bisa langsung mencoba menyimpan lagi.
						Swal.fire('Save failed',
							'The proforma invoice detail could not be saved. Please try again.',
							'error');
					});

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});

}

// Qty satu baris Data SO: diambil dari kotak isiannya kalau memang bisa
// diketik, kalau tidak dari isi selnya (layar lama).
// Isi satu sel: nilai kotak isiannya kalau memang bisa diketik (baris PI NON
// SO diketik seluruhnya), kalau tidak isi selnya.
function pi_sel_teks(sel) {
	if (!sel) { return ''; }
	var kotak = sel.getElementsByTagName ? sel.getElementsByTagName('input') : [];
	return String(kotak.length ? kotak[0].value : sel.innerHTML);
}

function pi_qty_baris(baris) {
	return pi_sel_teks(baris.cells[4]).replace(/,/g, '');
}

// Daftar id so_det yang diwakili satu baris - satu baris bisa mewakili
// banyak so_det sesuai pilihan Group By.
function pi_ids_baris(baris) {
	var ids = baris.getAttribute ? baris.getAttribute('data-ids') : null;
	if (ids === null || ids === '') { ids = baris.cells[0].innerHTML; }
	return String(ids).replace(/\s/g, '');
}

// Isi atribut data-price / data-total pada sel tabel Proforma Invoice.
// Angka ini yang ikut tersimpan ke database, jadi ditulis apa adanya -
// tanpa pemisah ribuan dan tanpa dibulatkan.
function pi_data_nilai(v) {
	if (v === null || v === undefined || v === '') { return ''; }
	return String(v).replace(/,/g, '');
}

// Nilai apa adanya dari sebuah sel: data-*-nya kalau ada, kalau tidak isi
// selnya. Dipakai keempat fungsi simpan di bawah supaya yang masuk ke
// database bukan angka yang sudah dibulatkan untuk dipajang.
function pi_nilai_utuh(sel, nama) {
	var utuh = sel && sel.getAttribute ? sel.getAttribute(nama) : null;
	var nilai = (utuh === null || utuh === '') ? pi_sel_teks(sel) : utuh;
	return String(nilai).replace(/,/g, '');
}

function simpan_proforma_invoice_detail(){ 

	var msg
	var data = [];		
	var table = document.getElementById("table-proforma-invoice");
	for (var i = 1; i < (table.rows.length); i++) {
				//
				var qty_det = table.rows[i].cells[5].innerHTML; 
				// Harga & total yang DISIMPAN diambil apa adanya dari data-*,
				// bukan dari angka 2 desimal yang dipajang di selnya.
				var unit_price_det = pi_nilai_utuh(table.rows[i].cells[6], 'data-price');
				var total_price_det = pi_nilai_utuh(table.rows[i].cells[7], 'data-total');
				//				
				qty_det = qty_det.replace(/,/g, '');
				//				
				data.push({		
					"no_invoice_proforma": $('#prof_inv_number').val(),
					"so_no": table.rows[i].cells[1].innerHTML,
					"so_date": table.rows[i].cells[2].innerHTML,
					"buyerno": table.rows[i].cells[3].innerHTML,					
					"curr":table.rows[i].cells[4].innerHTML,
					"qty": qty_det,
					"unit_price": unit_price_det,
					"total_price": total_price_det,
					"id_so": table.rows[i].cells[0].innerHTML,			

				})		
			}

			var fdata = {
				'data_table': data
			}
			return $.ajax({				
				url: "simpan_proforma_invoice_detail/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}						

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			
		}

//ubah september
function simpan_proforma_invoice_detail_so(){ 

	var msg
	var data = [];		
	var table = document.getElementById("table-proforma-sodet");
	for (var i = 1; i < (table.rows.length); i++) {
				//
				var qty_det = pi_qty_baris(table.rows[i]); 
				// Harga & total yang DISIMPAN diambil apa adanya dari data-*,
				// bukan dari angka 2 desimal yang dipajang di selnya.
				var unit_price_det = pi_nilai_utuh(table.rows[i].cells[6], 'data-price');
				var total_price_det = pi_nilai_utuh(table.rows[i].cells[7], 'data-total');
				//				
				qty_det = qty_det.replace(/,/g, '');
				//				
				data.push({		
					"no_invoice_proforma": $('#prof_inv_number').val(),
					// Baris PI NON SO diketik seluruhnya, jadi selnya dibaca lewat
					// pi_sel_teks() - bukan langsung innerHTML.
					"id_so_det": pi_sel_teks(table.rows[i].cells[0]),
					"no_so": pi_sel_teks(table.rows[i].cells[1]),
					"produk_detail": pi_sel_teks(table.rows[i].cells[2]),					
					"curr": pi_sel_teks(table.rows[i].cells[3]),
					"qty": qty_det,
					"uom": pi_sel_teks(table.rows[i].cells[5]),		
					"unit_price": unit_price_det,
					"total_price": total_price_det,
					// Daftar so_det yang diwakili baris ini - ikut tersimpan supaya
					// ketahuan baris ini mewakili SO yang mana saja.
					"id_so_det_list": pi_ids_baris(table.rows[i]),			

				})		
			}

			var fdata = {
				'data_table': data
			}
			return $.ajax({				
				url: "simpan_proforma_invoice_detail_so/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}						

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			
		}
//ubah september
function update_proforma_invoice_sodet() { 

	// Proforma KNITTING tidak menandai apa pun di so_det: id barisnya itu
	// id detail_so PostgreSQL, dan tabel itu punya urutan id SENDIRI -
	// id 31 di sana dan id 31 di so_det garment dua baris yang sama sekali
	// tidak berhubungan. Penandanya dibaca dari sisi AR; lihat
	// Model_nag::_pi_knitting_terpakai(). Modelnya menolak sekali lagi di
	// sana, jadi JS lama yang masih tersimpan di cache browser pun tidak
	// bisa merusak data garment.
	if (pi_pc_layar() === 'NAK') { return $.when(); }

	var table = document.getElementById("table-proforma-sodet");
	// Satu permintaan per baris - dikumpulkan dulu, supaya pemanggilnya
	// bisa menunggu semuanya selesai sebelum halaman dimuat ulang.
	var antrean = [];
	for (var i = 1; i < (table.rows.length); i++) {
				//   
				// Semua so_det yang diwakili baris ini ikut ditandai - kalau cuma
				// id pertamanya, sisanya tetap bisa ditarik proforma lain.
				var id_sodet = pi_ids_baris(table.rows[i])
				// Baris PI NON SO diketik sendiri - tidak ada so_det yang perlu
				// ditandai, jadi barisnya dilewati.
				if (!/[0-9]/.test(id_sodet)) { continue; }
				var prof_inv_number =  $('#prof_inv_number').val()
                //
                var formData = {
                	"id_sodet": id_sodet,
                	"prof_inv_number": prof_inv_number,

                };
				//
				antrean.push($.ajax({						
					url: "update_pi_sodet/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Bppb'
						} else {
							msg = 'Error Update Bppb'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Bppb' + jqXHR.text
					}
				}));   	
				//					
			}				

		return $.when.apply($, antrean);
		}

//ubah september
function update_proforma_invoice_sodet_cbd() { 

	// Proforma KNITTING tidak menandai apa pun di so_det: id barisnya itu
	// id detail_so PostgreSQL, dan tabel itu punya urutan id SENDIRI -
	// id 31 di sana dan id 31 di so_det garment dua baris yang sama sekali
	// tidak berhubungan. Penandanya dibaca dari sisi AR; lihat
	// Model_nag::_pi_knitting_terpakai(). Modelnya menolak sekali lagi di
	// sana, jadi JS lama yang masih tersimpan di cache browser pun tidak
	// bisa merusak data garment.
	if (pi_pc_layar() === 'NAK') { return $.when(); }

	var table = document.getElementById("table-proforma-sodet");
	// Satu permintaan per baris - dikumpulkan dulu, supaya pemanggilnya
	// bisa menunggu semuanya selesai sebelum halaman dimuat ulang.
	var antrean = [];
	for (var i = 1; i < (table.rows.length); i++) {
				//   
				// Semua so_det yang diwakili baris ini ikut ditandai - kalau cuma
				// id pertamanya, sisanya tetap bisa ditarik proforma lain.
				var id_sodet = pi_ids_baris(table.rows[i])
				// Baris PI NON SO diketik sendiri - tidak ada so_det yang perlu
				// ditandai, jadi barisnya dilewati.
				if (!/[0-9]/.test(id_sodet)) { continue; }
				var prof_inv_number =  $('#prof_inv_number').val()
                //
                var formData = {
                	"id_sodet": id_sodet,
                	"prof_inv_number": prof_inv_number,

                };
				//
				antrean.push($.ajax({						
					url: "update_pi_sodet_cbd/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Bppb'
						} else {
							msg = 'Error Update Bppb'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Bppb' + jqXHR.text
					}
				}));   	
				//					
			}				

		return $.when.apply($, antrean);
		}

//ubah september
function simpan_proforma_invoice_detail_cbd(){ 

	var msg
	var data = [];		
	var table = document.getElementById("table-proforma-invoice");
	for (var i = 1; i < (table.rows.length); i++) {
				//
				var qty_det = table.rows[i].cells[5].innerHTML; 
				// Harga & total yang DISIMPAN diambil apa adanya dari data-*,
				// bukan dari angka 2 desimal yang dipajang di selnya.
				var unit_price_det = pi_nilai_utuh(table.rows[i].cells[6], 'data-price');
				var total_price_det = pi_nilai_utuh(table.rows[i].cells[7], 'data-total');
				//				
				qty_det = qty_det.replace(/,/g, '');
				//				
				data.push({		
					"no_invoice_proforma": $('#prof_inv_number').val(),
					"so_no": table.rows[i].cells[1].innerHTML,
					"so_date": table.rows[i].cells[2].innerHTML,
					"buyerno": table.rows[i].cells[3].innerHTML,					
					"curr":table.rows[i].cells[4].innerHTML,
					"qty": qty_det,
					"unit_price": unit_price_det,
					"total_price": total_price_det,
					"id_so": table.rows[i].cells[0].innerHTML,			

				})		
			}

			var fdata = {
				'data_table': data
			}
			return $.ajax({				
				url: "simpan_proforma_invoice_detail_cbd/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}						

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			
		}

//ubah september
function ubah_header1(kata){
	$('[name="h_header1"]').val(kata);
	if (kata == '') {
		$('input[name=inputan3]').prop('readonly', true);
		$('input[name=inputan3]').val("");	
	}else{
		$('input[name=inputan3]').prop('readonly', false);
	}
}

//ubah september
function ubah_header2(kata){
	$('[name="h_header2"]').val(kata);
	if (kata == '') {
		$('input[name=inputan4]').prop('readonly', true);
		$('input[name=inputan4]').val("");	
	}else{
		$('input[name=inputan4]').prop('readonly', false);
	}
}

//ubah september
function ubah_header3(kata){
	$('[name="h_header3"]').val(kata);
	if (kata == '') {
		$('input[name=inputan5]').prop('readonly', true);
		$('input[name=inputan5]').val("");	
	}else{
		$('input[name=inputan5]').prop('readonly', false);
	}
}

//ubah september
function simpan_proforma_invoice_detail_so_cbd(){ 

	var msg
	var data = [];		
	var table = document.getElementById("table-proforma-sodet");
	for (var i = 1; i < (table.rows.length); i++) {
				//
				var qty_det = pi_qty_baris(table.rows[i]); 
				// Harga & total yang DISIMPAN diambil apa adanya dari data-*,
				// bukan dari angka 2 desimal yang dipajang di selnya.
				var unit_price_det = pi_nilai_utuh(table.rows[i].cells[6], 'data-price');
				var total_price_det = pi_nilai_utuh(table.rows[i].cells[7], 'data-total');
				//				
				qty_det = qty_det.replace(/,/g, '');
				//				
				data.push({		
					"no_invoice_proforma": $('#prof_inv_number').val(),
					// Baris PI NON SO diketik seluruhnya, jadi selnya dibaca lewat
					// pi_sel_teks() - bukan langsung innerHTML.
					"id_so_det": pi_sel_teks(table.rows[i].cells[0]),
					"no_so": pi_sel_teks(table.rows[i].cells[1]),
					"produk_detail": pi_sel_teks(table.rows[i].cells[2]),					
					"curr": pi_sel_teks(table.rows[i].cells[3]),
					"qty": qty_det,
					"uom": pi_sel_teks(table.rows[i].cells[5]),		
					"unit_price": unit_price_det,
					"total_price": total_price_det,
					// Daftar so_det yang diwakili baris ini - ikut tersimpan supaya
					// ketahuan baris ini mewakili SO yang mana saja.
					"id_so_det_list": pi_ids_baris(table.rows[i]),			

				})		
			}

			var fdata = {
				'data_table': data
			}
			return $.ajax({				
				url: "simpan_proforma_invoice_detail_so_cbd/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}						

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			
		}


/**
 * Tanggal gaya Inggris untuk layar - "15 Oct 2026".
 *
 * Sama dengan cetakannya, supaya yang dilihat di layar dan yang tercetak
 * tidak berbeda bentuk. Sumbernya Y-m-d atau d-m-Y; yang bukan tanggal
 * dibiarkan apa adanya.
 */
/**
 * Nomor proforma sebagai tautan yang membuka modal detailnya.
 *
 * Dipakai tiga layar: daftar Proforma Invoice, First & Second Approval.
 * Gayanya sama dengan nomor invoice di List Invoice.
 */
function pi_detail_tautan(id, nomor, sumber) {
	var teks = $('<div>').text(nomor === undefined || nomor === null ? '' : nomor).html();
	var asal = String(sumber || 'PI') === 'CBD' ? 'CBD' : 'PI';
	return '<a href="javascript:void(0)" class="dn-no-link" title="View proforma invoice"'
		+ ' onclick="pi_detail_buka(' + id + ', \'' + asal + '\')">' + teks + '</a>';
}

/**
 * Buka modal detail proforma invoice.
 *
 * Isinya diambil dari server - layar daftar cuma punya ringkasannya, sedangkan
 * yang ingin dilihat orang biasanya barisnya. Tanpa dokumen & jurnal:
 * proforma belum punya lampiran dan belum menjurnal apa pun.
 */
function pi_detail_buka(id, sumber) {
	var asal = String(sumber || 'PI') === 'CBD' ? 'CBD' : 'PI';
	var $modal = $('#modal-pi-detail');
	if (!$modal.length) { return; }

	$('#pi-detail-judul').text('Proforma Invoice');
	$('#pi-detail-status').html('');
	$('#pi-detail-isi').prop('hidden', true);
	$('#pi-detail-loader').prop('hidden', false);
	$('#pi-detail-cetak').off('click').on('click', function () {
		// Alamatnya relatif - sama dengan pemanggilan lain di berkas ini.
		window.open((asal === 'CBD' ? 'report_proforma_invoice_cbd/' : 'report_proforma_invoice/')
			+ id + '/', '_blank');
	});
	$modal.modal('show');

	$.getJSON('proforma_detail_json/' + id + '/' + asal + '/')
		.done(function (d) { pi_detail_isi(d); })
		.fail(function () {
			$('#pi-detail-loader').prop('hidden', true);
			$('#pi-detail-isi').prop('hidden', false);
			$('#pi-detail-tabel tbody').html('');
			$('#pi-detail-kosong').prop('hidden', false)
				.text('The proforma invoice could not be loaded.');
		});
}

/** Tuangkan isi modal detail proforma. */
function pi_detail_isi(d) {
	var h = (d && d.header) ? d.header : {};
	var baris = (d && d.baris) ? d.baris : [];
	var esc = function (v) { return $('<div>').text(v === undefined || v === null ? '' : v).html(); };
	var isi = function (v, bawaan) {
		var s = String(v === undefined || v === null ? '' : v).trim();
		return s === '' ? (bawaan || '-') : s;
	};

	$('#pi-detail-judul').text(isi(h.no_pi, 'Proforma Invoice'));
	$('#pi-detail-status').html(h.status
		? '<span class="dn-badge">' + esc(h.status) + '</span>' : '');

	// Di atas customer pemilik SO-nya; siapa yang ditagih ada di
	// keterangan di bawahnya. Keduanya bisa berbeda, dan dua-duanya perlu
	// kelihatan tanpa harus membuka cetakannya.
	$('#pi-detail-label-nama').text('Customer');
	$('#pi-detail-nama').text(isi(h.customer));
	$('#pi-detail-alamat').text(isi(h.alamat));
	$('#pi-detail-grand').text(isi(h.curr, '') + ' ' + isi(h.grand_total, '0.00'));
	$('#pi-detail-tanggal').text(nag_tgl_inggris(h.date_pi));

	var info = [
		['Proforma Type', isi(h.type_pi, 'PI')],
		// Kosong berarti ditagih ke customernya sendiri - ditulis apa
		// adanya, bukan dibiarkan jadi strip yang bikin bertanya-tanya.
		['Billed To', String(h.billed_to_nama || '').trim() !== ''
			? h.billed_to_nama : 'Same as customer'],
		['Invoice Type', isi(h.type)],
		['Shipment', isi(h.shipp)],
		['PEB', isi(h.peb)],
		['Tax Invoice No', isi(h.no_faktur_pajak)],
		['Down Payment', isi(h.curr, '') + ' ' + isi(h.dp, '0.00')]
	];
	$('#pi-detail-info').html(info.map(function (x) {
		return '<div><dt>' + esc(x[0]) + '</dt><dd>' + esc(x[1]) + '</dd></div>';
	}).join(''));

	$('#pi-detail-jml-baris').text(baris.length + (baris.length === 1 ? ' row' : ' rows'));
	$('#pi-detail-tabel tbody').html(baris.map(function (r) {
		return '<tr>'
			+ '<td>' + esc(isi(r.no_so)) + '</td>'
			+ '<td>' + esc(isi(r.produk_detail)) + '</td>'
			+ '<td class="text-right">' + esc(isi(r.qty, '0')) + '</td>'
			+ '<td>' + esc(isi(r.uom)) + '</td>'
			+ '<td class="text-right">' + esc(isi(r.unit_price, '0')) + '</td>'
			+ '<td class="text-right">' + esc(isi(r.total_price, '0.00')) + '</td>'
			+ '</tr>';
	}).join(''));
	$('#pi-detail-kosong').prop('hidden', baris.length > 0)
		.text('No rows on this proforma invoice.');

	$('#pi-detail-loader').prop('hidden', true);
	$('#pi-detail-isi').prop('hidden', false);
}
/**
 * Isi layar Proforma Invoice dari proforma yang sedang diubah.
 *
 * Baris SO-nya tidak diurus di sini: waktu layar edit dibuka, barisnya sudah
 * disalin ke tabel sementara yang memang dibaca layar ini, jadi tabelnya
 * terisi sendiri seperti biasa.
 */
function pi_isi_edit(d) {
	if (!d) { return; }
	var isi = function (sel, nilai) {
		if (nilai === undefined || nilai === null) { return; }
		$(sel).val(nilai);
	};

	$('#prof_id_edit').val(d.id);
	isi('#prof_type_pi', d.type_pi || 'PI');
	// Kosong dibaca NAG - proforma yang dibuat sebelum kolomnya ada
	// memang semuanya garment.
	isi('#prof_profit_center', d.profit_center || 'NAG');
	isi('#prof_inv_number', d.no_proforma_invoice);
	isi('#prof_customer', d.id_customer);
	isi('#prof_billed_to', d.billed_to || '');
	isi('#prof_faktur_pajak', d.no_faktur_pajak || '');
	isi('#prof_shipp', d.shipp);
	isi('#prof_shipp_cbd', d.shipp);
	isi('#prof_peb', d.peb || '');
	isi('#prof_type', d.id_type);
	isi('#prof_material_type', d.type_barang);
	isi('#id_bank_prof', d.id_bank);
	isi('#type_so_prof', d.type_so);
	isi('#pi-grouping', d.grouping || 'PRODUCT_COLOR_SIZE');
	isi('#pilih_diskn_prof', d.type_diskon);
	isi('#prof_diskon', d.diskon);
	isi('#id_ppn_prof', d.percentage_ppn);
	isi('#prof_dp', d.dp);
	isi('#pi-dp-patokan', d.tipe_dp);

	// Pilihan select2 & tombol Local/Export baru kelihatan sesudah diberi tahu.
	if (typeof $.fn !== 'undefined' && $.fn.select2) {
		$('#prof_customer, #prof_billed_to, #prof_type, #prof_material_type,'
			+ ' #id_bank_prof, #type_so_prof, #id_ppn_prof, #pi-grouping').trigger('change');
		// Profit center cuma disegarkan TAMPILANnya - 'change' biasa akan
		// menjalankan piGantiPc(), dan fungsi itu menawarkan "start over"
		// lalu melepas baris SO yang baru saja dimuat. #prof_type_pi pun
		// sengaja tidak ada di daftar di atas, alasannya sama.
		$('#prof_profit_center').trigger('change.select2');
	}
	if (typeof window.pi_atur_tipe === 'function') { window.pi_atur_tipe(); }
	if (typeof hitung_total_proforma === 'function') { hitung_total_proforma(); }
}

// Layar PI dibuka untuk MENGUBAH proforma yang sudah ada: isiannya diisi dari
// data yang dititipkan view, lalu baris SO-nya dimuat dari tabel sementara -
// isinya sudah disalin ke sana waktu layar edit dibuka.
$(function () {
	if (typeof window.PI_EDIT === 'undefined' || !window.PI_EDIT) { return; }
	// Kegagalan di sini TIDAK boleh menjalar: handler $(ready) dijalankan
	// berurutan, dan begitu satu melempar, sisanya tidak pernah jalan -
	// termasuk pemasang datepicker & select2 di footer. Gejalanya halus:
	// layarnya kelihatan normal, tapi kalender di modal Add SO tidak muncul.
	try {
		pi_isi_edit(window.PI_EDIT);
	} catch (e) {
		if (window.console && window.console.error) {
			window.console.error('Edit PI: isian gagal diisi', e);
		}
	}
	try {
		if (typeof load_so_detail_proforma_temporary === 'function') {
			load_so_detail_proforma_temporary();
		}
		if (typeof load_invoice_detail_proforma_temporary === 'function') {
			load_invoice_detail_proforma_temporary();
		}
	} catch (e2) {
		if (window.console && window.console.error) {
			window.console.error('Edit PI: baris SO gagal dimuat', e2);
		}
	}
});
// ---- Alamat AJAX diseragamkan ----
// Pemanggilan di berkas ini ditulis relatif ("cari_proforma_invoice/" dsb.),
// dan itu benar selama halamannya persis satu ruas di bawah /arnag/. Layar
// yang alamatnya lebih dalam - mis. edit_proforma_invoice/39 - bikin
// permintaannya nyasar ke ruas yang salah. CI_URL disediakan tiap layar,
// jadi dipakai sebagai awalan. Yang sudah lengkap atau menuju ke luar
// dibiarkan.
$.ajaxPrefilter(function (opt) {
	if (typeof CI_URL === 'undefined' || !CI_URL) { return; }
	var u = String(opt.url || '');
	if (u === '') { return; }
	if (/^(https?:)?\/\//i.test(u)) { return; }   // ke luar
	if (u.charAt(0) === '/') { return; }          // sudah dari akar
	if (u.indexOf(CI_URL) === 0) { return; }      // sudah diberi awalan
	opt.url = CI_URL + u;
});
function nag_tgl_inggris(nilai) {
	var BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
	             'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
	var teks = String(nilai === undefined || nilai === null ? '' : nilai).trim();
	var pecah = teks.replace(/\//g, '-').split('-');
	if (pecah.length !== 3) { return teks; }
	var awalTahun = pecah[0].length === 4;
	var th = parseInt(awalTahun ? pecah[0] : pecah[2], 10);
	var bl = parseInt(pecah[1], 10);
	var hr = parseInt(awalTahun ? pecah[2] : pecah[0], 10);
	if (!th || !bl || !hr || bl < 1 || bl > 12) { return teks; }
	return (hr < 10 ? '0' + hr : hr) + ' ' + BULAN[bl - 1] + ' ' + th;
}

		function cari_proforma_invoice(){

			$('#table-list-proforma-invoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var id_customer = $('#list_prof_customer').val();

		$.ajax({
			url: "cari_proforma_invoice/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					// Satu daftar, dua sumber: PI & PI NON SO dari tbl_invoice_proforma,
					// DP & CBD dari tbl_invoice_proforma_dp_cbd. Tombol di tiap baris
					// ikut sumbernya - endpoint cetak, cancel & faktur pajaknya beda.
					var cbd = String(item.sumber || '') === 'CBD';
					var tipePi = String(item.type_pi || 'PI');
					// Tombolnya ikut status: yang sudah CANCEL cuma riwayat, dan
					// Cancel hanya untuk yang masih POST - batal_proforma_invoice()
					// di server memang menolak status lain.
					var status = String(item.status || '').toUpperCase();
					var batal = status.indexOf('CANCEL') === 0;
					var post = status === 'POST';
					trHTML += '<tr data-tipe="' + tipePi + '">';					
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td>' + pi_detail_tautan(item.id, item.no_pi, item.sumber) + "</td>";	
					trHTML += '<td>' + tipePi + "</td>";	
					// Yang dipajang gaya Inggris; yang dipakai DataTables mengurutkan
					// tanggal aslinya - "19 Oct 2026" tidak bisa diurutkan apa adanya.
					trHTML += '<td data-order="' + item.date_pi + '">' + nag_tgl_inggris(item.date_pi) + "</td>";
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";	
					trHTML += '<td>' + item.peb + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.no_faktur_pajak + "</td>";	
					trHTML += '<td align="right" data-order="' + String(item.amount || '0').replace(/,/g, '')
						+ '">' + item.amount + "</td>";	
					var aksi = '';
					if (!batal) {
						// Edit cuma untuk yang masih POST: begitu lewat approval,
						// angkanya sudah disetujui. Nomor faktur pajaknya pun
						// sekarang diisi di layar PI, bukan lewat tombol sendiri.
						if (post) {
							aksi += '<button type="button" class="btn btn-info btn-sm" onclick="location.href=\'edit_proforma_invoice/' + item.id + '/\'"><i class="fas fa-pen"></i> Edit</button> ';
						}
						// Knitting punya DUA cetakan: yang biasa - terbit
						// elektronik, berstempel APPROVED - dan versi tanda tangan
						// manual untuk buyer yang mensyaratkan lembar bertanda
						// tangan basah. Garment tetap satu tombol seperti semula.
						var nak = String(item.profit_center || '').trim().toUpperCase() === 'NAK';
						var cetak = cbd ? 'print_proforma_invoice_cbd' : 'print_proforma_invoice';
						if (nak) {
							aksi += '<div class="btn-group dropdown">'
								+ '<button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false" title="Print"><i class="fa fa-print"></i> Print</button>'
								+ '<div class="dropdown-menu dropdown-menu-right pi-cetak-menu">'
								+ '<a class="dropdown-item" href="#" onclick="' + cetak + '(' + item.id + '); return false;"><i class="fa fa-file-invoice"></i> Proforma Invoice</a>'
								+ '<a class="dropdown-item" href="#" onclick="' + cetak + '_ttd(' + item.id + '); return false;"><i class="fa fa-pen-nib"></i> Proforma Invoice (Manual Sign)</a>'
								+ '</div></div>';
						} else {
							aksi += '<button id="print_inv_pi" name="print_inv_pi" type="button" class="btn btn-primary btn-sm" onclick="' + cetak + '(' + item.id + ')"><i class="fa fa-print"></i> Print</button>';
						}
						if (post) {
							aksi += ' <button type="button" class="btn btn-danger btn-sm" onclick="batal_proforma_invoice(' + item.id + ', ' + (cbd ? 1 : 0) + ')"><i class="fa fa-times"></i> Cancel</button>';
						}
					}
					trHTML += '<td>' + aksi + '</td>';					
				// trHTML += '<td><button id="export_to_excel" name="export_to_excel" type="button" class="btn btn-primary btn-sm" onclick="export_to_excel_pi(' + item.id + ')"><i class="fa fa-download"></i> Export To Xls</button></td>';					

				trHTML += '</tr>';
			});

				$('#table-list-proforma-invoice').append(trHTML);
				// Tabelnya dipasangi DataTables sesudah barisnya lengkap -
				// 10 baris per halaman, bisa diurutkan & dicari.
				pi_list_dt_pasang();
				// Saringan jenisnya dipasang lagi - baris yang baru digambar harus
				// ikut pilihan yang sedang aktif.
				saring_tipe_proforma();

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}

/**
 * Saring daftar Proforma Invoice menurut jenisnya (PI, PI NON SO, DP, CBD).
 *
 * Disaring DI LAYAR: daftarnya memang sudah diambil utuh, jadi mengganti
 * pilihan tidak perlu menunggu server. Jenis tiap baris dibawa di data-tipe.
 */
// Tabel daftar Proforma Invoice. Disimpan supaya bisa dilepas lagi sebelum
// barisnya digambar ulang - DataTables tidak mau dipasang dua kali.
var PI_LIST_DT = null;

/**
 * Pasang DataTables pada daftar Proforma Invoice.
 *
 * Dipanggil tiap daftarnya selesai digambar. Yang lama dilepas dulu supaya
 * barisnya tidak ditumpuk.
 */
function pi_list_dt_pasang() {
	var $tabel = $('#table-list-proforma-invoice');
	if (!$tabel.length || !$.fn || !$.fn.DataTable) { return; }
	if (PI_LIST_DT) {
		PI_LIST_DT.destroy();
		PI_LIST_DT = null;
	}
	PI_LIST_DT = $tabel.DataTable({
		autoWidth: false,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		// Terbaru dulu - nomornya naik mengikuti waktu dibuat.
		order: [[0, 'desc']],
		columnDefs: [
			// Nomornya berisi tautan ke modal; yang dipakai mengurutkan &
			// mencari cuma teksnya.
			{
				targets: 1,
				render: function (data, type) {
					if (type === 'display' || type === 'export') { return data; }
					return $('<div>').html(data).text() || data;
				}
			},
			{ targets: 10, className: 'dn-angka' },
			{ targets: 11, orderable: false, searchable: false, className: 'dn-tengah' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No proforma invoice matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-file-invoice-dollar"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet - set the filter above, then click Search.</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});
	// Saringan jenis yang sedang dipilih ikut dipasang lagi.
	saring_tipe_proforma();
	pi_list_dropdown_lepas();
}

/**
 * Menu Print di kolom Action dititipkan ke <body> waktu dibuka.
 *
 * Sama alasannya dengan List Invoice (inv_list_dropdown_lepas): menu yang
 * digambar di dalam tabel ikut terpotong kotak kartunya, apalagi di baris
 * paling bawah. Begitu ditutup, menunya dikembalikan ke tempat asalnya.
 */
function pi_list_dropdown_lepas() {
	$(document)
		.off('show.bs.dropdown.pidrop hidden.bs.dropdown.pidrop')
		.on('show.bs.dropdown.pidrop', '#table-list-proforma-invoice .dropdown', function () {
			var tombol = $(this).children('.dropdown-toggle')[0];
			var $menu = $(this).find('.dropdown-menu');
			if (!tombol || !$menu.length) { return; }
			var r = tombol.getBoundingClientRect();
			var lebar = $menu.outerWidth() || 220;
			$menu.data('piAsal', this).appendTo('body').css({
				position: 'fixed',
				top: Math.round(r.bottom + 2) + 'px',
				left: Math.round(Math.min(r.left, $(window).width() - lebar - 8)) + 'px',
				margin: 0,
				zIndex: 1080
			});
		})
		.on('hidden.bs.dropdown.pidrop', '#table-list-proforma-invoice .dropdown', function () {
			$('body > .dropdown-menu').filter(function () {
				return $(this).data('piAsal') !== undefined;
			}).each(function () {
				var asal = $(this).data('piAsal');
				$(this).removeAttr('style').removeData('piAsal').appendTo(asal);
			});
		});
}
/**
 * Saring daftar menurut jenis proformanya (PI, PI NON SO, DP, CBD).
 *
 * Lewat DataTables, bukan menyembunyikan <tr>: baris di halaman lain memang
 * tidak ada di DOM, jadi menyembunyikannya cuma menyaring halaman yang
 * sedang terbuka.
 */
function saring_tipe_proforma() {
	var $pilih = $('#list_prof_tipe');
	if (!$pilih.length || !PI_LIST_DT) { return 0; }
	var pilih = String($pilih.val() || '');
	// Dicocokkan persis supaya "PI" tidak ikut menarik "PI NON SO".
	PI_LIST_DT.column(2).search(pilih === '' ? '' : '^' + pilih + '$', true, false).draw();
	return PI_LIST_DT.rows({ search: 'applied' }).count();
}

function cari_proforma_invoice_cbd(){

	$('#table-list-proforma-invoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var id_customer = $('#list_prof_customer').val();

		$.ajax({
			url: "cari_proforma_invoice_cbd/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td>' + item.no_pi + "</td>";	
					trHTML += '<td>' + item.date_pi + "</td>";
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";	
					trHTML += '<td>' + item.peb + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.no_faktur_pajak + "</td>";	
					trHTML += '<td align="right">' + item.amount + "</td>";	
					trHTML += '<td><button id="faktur_pjk" name="faktur_pjk" type="button" class="btn btn-info btn-sm" onclick="update_faktur_pjk_cbd(' + item.id + ')" >Update</button> ' + '' + ' <button id="print_inv_pi" name="print_inv_pi" type="button" class="btn btn-primary btn-sm" onclick="print_proforma_invoice_cbd(' + item.id + ')"><i class="fa fa-print"></i> Print</button> <button type="button" class="btn btn-danger btn-sm" onclick="batal_proforma_invoice(' + item.id + ', 1)"><i class="fa fa-times"></i> Cancel</button></td>';					
				// trHTML += '<td><button id="export_to_excel" name="export_to_excel" type="button" class="btn btn-primary btn-sm" onclick="export_to_excel_pi(' + item.id + ')"><i class="fa fa-download"></i> Export To Xls</button></td>';					

				trHTML += '</tr>';
			});

				$('#table-list-proforma-invoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}

/**
 * Batalkan satu Proforma Invoice dari layar List.
 *
 * Yang bisa dibatalkan hanya yang masih POST - itu juga satu-satunya status
 * yang muncul di layar ini. Baris SO-nya ikut dibebaskan di server, kalau
 * tidak baris itu terkunci selamanya walau PI-nya sudah batal.
 *
 * @param {number} id
 * @param {number} cbd 1 untuk Proforma DP/CBD
 */
function batal_proforma_invoice(id, cbd) {
	Swal.fire({
		icon: 'warning',
		title: 'Cancel this proforma invoice?',
		html: 'Its SO rows will be released and can be used again.<br>'
			+ 'This cannot be undone.',
		showCancelButton: true,
		confirmButtonText: 'Yes, cancel it',
		cancelButtonText: 'Back',
		confirmButtonColor: '#d33',
		showLoaderOnConfirm: true,
		allowOutsideClick: function () { return !Swal.isLoading(); },
		preConfirm: function () {
			return $.ajax({
				url: 'batal_proforma_invoice_json/',
				type: 'POST',
				dataType: 'JSON',
				data: { id: id, cbd: cbd ? '1' : '0' }
			}).fail(function (x) {
				var p = x.responseJSON && x.responseJSON.message
					? x.responseJSON.message : 'Could not cancel the proforma invoice.';
				Swal.showValidationMessage(p);
			});
		}
	}).then(function (h) {
		if (!h.isConfirmed || !h.value || !h.value.status) { return; }
		Swal.fire({
			icon: 'success',
			title: 'Proforma invoice cancelled',
			html: '<b>' + h.value.no_pi + '</b> has been cancelled.<br>'
				+ h.value.so + ' SO row' + (h.value.so === 1 ? '' : 's') + ' released.'
		}).then(function () {
			if (cbd) { cari_proforma_invoice_cbd(); } else { cari_proforma_invoice(); }
		});
	});
}
// ===== List Debit Note =====
// Tabelnya DataTables: pencarian, urutan, dan halaman ditangani DataTables.
// Data diisi lewat API-nya (clear + rows.add), BUKAN menyisipkan <tr> langsung -
// baris yang disisipkan manual tidak ikut terbaca DataTables (tidak bisa
// dicari / diurutkan / ikut halaman).
var DN_LIST_DT = null;
var DN_LIST_DATA = [];        // baris terakhir - dipakai kalau tabel dibangun ulang
var DN_LIST_ITEM = {};        // id -> data mentah dari server (dipakai tombol Email)
var DN_LIST_MODE_HP = null;   // mode tabel yang sedang terpasang

// Di bawah 768px tabel 11 kolom tidak akan muat berapa pun dipangkasnya, jadi
// tampilannya diganti mode HP - bukan sekadar dikecilkan.
function dn_list_mode_hp(lebar) {
	return (lebar === undefined ? $(window).width() : lebar) < 768;
}

// Desktop : semua kolom, geser ke kanan kalau kurang lebar (scrollX).
// HP      : kolom yang tidak muat dilipat jadi baris detail (tombol +), jadi
//           tidak perlu geser-geser; No DN & Action dijaga tetap tampil.
// Ganti mode = DataTables harus dibangun ulang (scrollX/responsive tidak bisa
// diubah setelah init), datanya diisi lagi dari DN_LIST_DATA.
function dn_list_dt(lebar) {
	var hp = dn_list_mode_hp(lebar);
	if (DN_LIST_DT && DN_LIST_MODE_HP === hp) { return DN_LIST_DT; }

	if (DN_LIST_DT) {
		DN_LIST_DT.destroy();
		$('#table-list-debit-note tbody').empty();
	}
	DN_LIST_MODE_HP = hp;

	DN_LIST_DT = $('#table-list-debit-note').DataTable({
		responsive: hp,
		scrollX: !hp,
		autoWidth: false,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		// Diurutkan nomor DN dari kecil ke besar, bukan tanggal: dalam satu
		// hari bisa terbit banyak DN, jadi urutan tanggal bikin nomornya
		// terlihat melompat. Yang dibandingkan nomornya saja - penanda
		// "No attachment" di sel yang sama dibuang oleh render kolom 0.
		order: [[0, 'asc']],
		columnDefs: [
			{
				targets: 0,
				render: dn_nilai_nomor
			},
			// Date: tampil "11 Sep 2026"; waktu diurutkan tetap pakai ISO, dan bisa
			// dicari lewat dua-duanya ("2026-09" maupun "Sep").
			{
				targets: 1,
				className: 'dn-tanggal',
				render: function (data, type) {
					if (type === 'display') { return dn_list_tgl(data); }
					if (type === 'filter') { return data + ' ' + dn_list_tgl(data); }
					return data;
				}
			},
			{ targets: [7, 8], className: 'dn-angka' },
			// Status & Action berisi HTML - 'html' bikin DataTables mengurutkan
			// berdasarkan teksnya saja, bukan tag-nya.
			{ targets: 9, type: 'html', className: 'dn-tengah' },
			{ targets: 10, orderable: false, searchable: false, className: 'dn-tengah' + (hp ? ' all' : '') },
			// Mode HP: kolom inline ditentukan disini, bukan diserahkan ke
			// perhitungan Responsive - sel tabel ini nowrap, jadi Responsive
			// mengira kolomnya masih bisa menyusut padahal tidak, dan tabelnya
			// jadi meluber ke kanan. Yang dilipat masuk ke baris detail ('none').
			{ targets: hp ? [2, 3, 4, 5, 6, 7, 8, 9] : [], className: 'none' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No debit note matches the search.</div>'
				+ '<button type="button" class="dn-kosong-aksi" data-aksi="hapus-cari">Clear search</button></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-file-invoice-dollar"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet - set the filter above, then click Search.</div>'
				+ '<button type="button" class="dn-kosong-aksi" data-aksi="bulan-ini">Try this month</button></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	// Event DataTables ber-namespace .dt; handler lama dilepas dulu supaya tidak
	// menumpuk tiap tabel dibangun ulang (destroy cuma melepas milik .DT).
	$('#table-list-debit-note').off('.dnlist')
		.on('draw.dt.dnlist column-sizing.dt.dnlist', dn_list_tandai_geser)
		.on('page.dt.dnlist', function () {
			// Pindah halaman dari bawah: gulir balik ke atas tabel.
			var area = document.getElementById('dn-list-area');
			if (area && area.getBoundingClientRect().top < 0) {
				area.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	if (!hp) {
		$('#dn-list-area .dataTables_scrollBody').off('scroll.dnlist').on('scroll.dnlist', dn_list_tandai_geser);
	}

	if (DN_LIST_DATA.length) {
		DN_LIST_DT.rows.add(DN_LIST_DATA);
		dn_list_terapkan_saring_status(DN_LIST_DT);
		DN_LIST_DT.draw();
	}
	if (!hp) { DN_LIST_DT.columns.adjust(); }
	dn_list_tandai_geser();

	$(window).off('resize.dnlist').on('resize.dnlist', function () {
		if (dn_list_mode_hp() !== DN_LIST_MODE_HP) {
			dn_list_dt();
		} else if (!DN_LIST_MODE_HP) {
			DN_LIST_DT.columns.adjust();
		}
		dn_list_tandai_geser();
	});
	return DN_LIST_DT;
}

// Bayangan di kolom Action cuma berarti kalau di baliknya memang ada kolom
// yang tergeser - jadi dinyalakan hanya saat tabel masih bisa digeser ke kanan.
function dn_list_tandai_geser() {
	var el = $('#dn-list-area .dataTables_scrollBody')[0];
	$('#dn-list-area').toggleClass('is-ada-kanan',
		!!el && !DN_LIST_MODE_HP && el.scrollLeft + el.clientWidth < el.scrollWidth - 1);
}

function dn_list_loading(tampil) {
	$('#dn-list-area').toggleClass('is-muat-ulang', !!tampil && !!DN_LIST_DT && DN_LIST_DT.rows().count() > 0);
	$('#dn-list-loader').toggleClass('show', !!tampil);
}

// ── Preset tanggal cepat ──────────────────────────────────────────────────
// "Hari ini" diambil dari tanggal server (data-iso awal #filter_from), bukan
// jam komputer pengguna. Minggu dihitung Senin s/d Minggu.
var DN_LIST_HARI_INI = null;

function dn_list_iso(d) {
	return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
}

function dn_list_hari_ini() {
	if (!DN_LIST_HARI_INI) {
		var p = String($('#filter_from').data('iso') || '').split('-');
		DN_LIST_HARI_INI = p.length === 3 ? new Date(+p[0], +p[1] - 1, +p[2]) : new Date();
	}
	return new Date(DN_LIST_HARI_INI.getTime());
}

function dn_list_rentang_preset(jenis) {
	var h = dn_list_hari_ini();
	var a = new Date(h.getTime()), b = new Date(h.getTime());
	if (jenis === 'minggu') {
		var geser = (h.getDay() + 6) % 7;          // Senin = 0
		a.setDate(h.getDate() - geser);
		b = new Date(a.getTime());
		b.setDate(a.getDate() + 6);
	} else if (jenis === 'bulan') {
		a = new Date(h.getFullYear(), h.getMonth(), 1);
		b = new Date(h.getFullYear(), h.getMonth() + 1, 0);
	} else if (jenis === 'bulan_lalu') {
		a = new Date(h.getFullYear(), h.getMonth() - 1, 1);
		b = new Date(h.getFullYear(), h.getMonth(), 0);
	}
	return [a, b];
}

function dn_list_preset(jenis) {
	var r = dn_list_rentang_preset(jenis);
	$('#filter_from').datepicker('update', r[0]);
	$('#filter_to').datepicker('update', r[1]);
	dn_list_tandai_preset();
	cari_debit_note();
}

function dn_list_tandai_preset() {
	var dari = dn_list_tanggal_iso('#filter_from');
	var sampai = dn_list_tanggal_iso('#filter_to');
	$('.dn-preset .btn-preset').each(function () {
		var r = dn_list_rentang_preset($(this).data('preset'));
		var cocok = dn_list_iso(r[0]) === dari && dn_list_iso(r[1]) === sampai;
		$(this).toggleClass('is-aktif', cocok).attr('aria-pressed', cocok ? 'true' : 'false');
	});
}

// From/To ditampilkan "14 Sep 2026" (lihat init datepicker di list_debitnote.php)
// - dibalikkan ke yyyy-mm-dd disini karena itu yang dipakai query BETWEEN di
// server. Fallback ke .val() kalau elemennya tidak punya datepicker (tes).
function dn_list_tanggal_iso(sel) {
	var $el = $(sel);
	return $el.data('datepicker') ? $el.datepicker('getFormattedDate', 'yyyy-mm-dd') : $el.val();
}

// Tanggal ditampilkan "11 Sep 2026" - sama dengan format filter From/To.
// Nilai aslinya (ISO) tetap dipakai untuk mengurutkan & dikirim ke server.
var DN_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function dn_list_tgl(iso) {
	var m = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(iso == null ? '' : iso));
	return m ? (+m[3]) + ' ' + DN_BULAN[+m[2] - 1] + ' ' + m[1] : dn_list_teks(iso);
}

// Nilai dari database dipasang sebagai HTML - dilewatkan escape dulu.
function dn_list_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

function dn_list_uang(v) {
	return formatMoney(v);
}

// Nomor DN dibikin bisa diklik - pintu ke modal detailnya. Di bawahnya
// diberi penanda kalau DN itu belum punya supporting document.
function dn_list_nomor(item) {
	return '<span class="dn-no-link" role="button" tabindex="0" title="Show detail" onclick="dn_list_detail(' + dn_list_teks(item.id) + ', \'' + dn_list_teks(item.type_dn) + '\')">'
		+ dn_list_teks(item.no_dn) + '</span>'
		+ dn_list_tanda_dokumen(item.jml_dokumen, item.status);
}

// Belum ada lampiran: selagi masih POST cuma pengingat (abu), setelah masuk
// approval jadi peringatan (merah) - saat itu lampirannya sudah seharusnya
// ada dan waktu untuk melengkapinya tinggal sampai second approve.
// DN yang sudah dibatalkan tidak diberi penanda apa pun.
function dn_list_tanda_dokumen(jumlah, status) {
	if (+jumlah > 0 || String(status).toUpperCase() === 'CANCEL') { return ''; }
	var mendesak = (status !== 'POST');
	return '<span class="dn-tanpa-doc' + (mendesak ? ' is-perhatian' : '') + '" title="'
		+ (mendesak ? 'Already in approval but has no supporting document' : 'No supporting document yet')
		+ '"><i class="fas fa-' + (mendesak ? 'exclamation-circle' : 'paperclip') + '"></i> No attachment</span>';
}

// Warnanya dibedakan per status - first & second approval dulu sama-sama
// hijau jadi susah dibedakan sekilas.
// ── Tombol Email ────────────────────────────────────────────────────────────
// Dari browser tidak ada cara melampirkan berkas langsung ke Outlook ("mailto:"
// hanya bisa mengisi tujuan/subjek/isi). Jadi server dimintai berkas .eml yang
// PDF-nya sudah menempel; Windows membukanya dengan Outlook sebagai jendela
// tulis pesan yang tinggal ditekan Send.
var DN_EMAIL_KUNCI = 'dn_email_tujuan';

// Alamat tujuan diingat per consignee - cuma di browser ini, tidak dikirim ke
// server dan tidak disimpan di database.
function dn_email_tersimpan(consignee) {
	try {
		var semua = JSON.parse(localStorage.getItem(DN_EMAIL_KUNCI) || '{}');
		return semua[String(consignee).toUpperCase()] || '';
	} catch (e) {
		return '';
	}
}

function dn_email_simpan(consignee, alamat) {
	try {
		var semua = JSON.parse(localStorage.getItem(DN_EMAIL_KUNCI) || '{}');
		semua[String(consignee).toUpperCase()] = alamat;
		localStorage.setItem(DN_EMAIL_KUNCI, JSON.stringify(semua));
	} catch (e) {
		// localStorage diblokir - alamatnya cuma tidak diingat, bukan error.
	}
}

// base64url: tanda '+' dan '/' tidak lolos aturan karakter URI CodeIgniter.
function dn_email_sandi(alamat) {
	return btoa(alamat).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}

// Dipisah supaya jalur pembuatan URL-nya bisa diuji tanpa ikut berpindah halaman.
function dn_email_buka(url) {
	window.location = url;
}

// Berkas .eml selalu lewat unduhan dulu - browser tidak boleh menjalankan
// program dari halaman web. Supaya klik berikutnya langsung membuka Outlook,
// petunjuk ini ditampilkan sekali saja per browser.
function dn_email_petunjuk() {
	var kunci = 'dn_email_petunjuk';
	try {
		if (localStorage.getItem(kunci) === '1') { return; }
		localStorage.setItem(kunci, '1');
	} catch (e) {
		return;
	}
	Swal.fire({
		icon: 'info',
		title: 'One-time Setup',
		html: '<div class="dn-swal-catatan">The file arrives as a download. Open it once, then tick '
			+ '<b>Always open files of this type</b> in the browser download list - after that, Email opens Outlook straight away.</div>',
		confirmButtonText: 'Got it'
	});
}

// ── Email DN: jalur "Outlook langsung" (protokol nagdn:) ────────────────────
// Dipakai di PC yang sudah memasang skrip pembantu (lihat Arnag::email_*).
// Aplikasi bisa dibuka dari beberapa alamat, masing-masing servernya sendiri,
// jadi skema + alamat halaman ikut dikirim ke skrip: skrip hanya mengambil
// email dari server yang sama dengan halaman, dan hanya kalau alamat itu
// terdaftar di PC. PC tanpa skrip jatuh ke unduhan .eml, dan itu diingat per
// alamat aplikasi.
var DN_EMAIL_PENANDA = { terpasang: false, waktu: 0 };   // dari server (penanda pemasangan), hanya di LAN
var DN_EMAIL_SESI = null;                                 // sesi yang sedang menunggu skrip
var DN_EMAIL_SIBUK = false;                               // true selama DN_EMAIL_SESI berjalan
var DN_EMAIL_JALUR = 'dn_email_jalur';                    // localStorage: {'<alamat>': {j:'outlook'|'eml', w:waktu penanda}}
var DN_EMAIL_JALUR_MEM = {};                              // cadangan kalau localStorage diblokir
var DN_EMAIL_BATAS_KONTAK = 6000;    // ms tanpa kabar dari skrip -> tawarkan .eml
var DN_EMAIL_BATAS_AMBIL = 60000;    // ms setelah skrip menghubungi (PDF besar)
var DN_EMAIL_BATAS_TOTAL = 100000;   // ms; kunci di server berumur 120 dtk dan dibatalkan saat halaman menyerah

// Dipanggil sekali saat halaman daftar DN siap.
function dn_email_cek_handler() {
	$.getJSON('.../../email_handler').done(function (r) {
		DN_EMAIL_PENANDA = { terpasang: !!(r && r.terpasang), waktu: (r && +r.waktu) || 0 };
	});
}

// Alamat aplikasi yang sedang dibuka: host[:port]/path/ huruf kecil, mis.
// "10.10.5.60/ar/". Skrip mencocokkannya dengan daftar server di PC.
function dn_email_alamat(loc) {
	loc = loc || window.location;
	var path = String(loc.pathname || '/').replace(/\/(index\.php\/)?arnag(\/.*)?$/i, '/');
	return (String(loc.host || '') + path).toLowerCase();
}

function dn_email_skema(loc) {
	loc = loc || window.location;
	return String(loc.protocol || '').toLowerCase() === 'https:' ? 'https' : 'http';
}

function dn_email_jalur_semua() {
	var s = JSON.parse(localStorage.getItem(DN_EMAIL_JALUR) || 'null');
	// Versi sebelumnya menyimpan satu nilai untuk seluruh origin.
	if (s && (s.j === 'outlook' || s.j === 'eml')) { s = { '*': s }; }
	return (s && typeof s === 'object') ? s : {};
}

// Ingatan jalur di browser ini untuk alamat aplikasi ini. null = belum pernah dicoba.
function dn_email_jalur_baca() {
	var alamat = dn_email_alamat();
	try {
		var semua = dn_email_jalur_semua();
		var x = semua[alamat] || semua['*'];
		if (x && (x.j === 'outlook' || x.j === 'eml')) { return x; }
		if (localStorage.getItem('dn_email_handler') === '1') { return { j: 'outlook', w: 0 }; }
		return DN_EMAIL_JALUR_MEM[alamat] || null;
	} catch (e) {
		// localStorage diblokir: pakai ingatan halaman ini, lalu penanda server.
		return DN_EMAIL_JALUR_MEM[alamat]
			|| { j: DN_EMAIL_PENANDA.terpasang ? 'outlook' : 'eml', w: DN_EMAIL_PENANDA.waktu };
	}
}

function dn_email_jalur_simpan(j) {
	var alamat = dn_email_alamat();
	var nilai = { j: j, w: DN_EMAIL_PENANDA.waktu || 0 };
	DN_EMAIL_JALUR_MEM[alamat] = nilai;
	try {
		var semua = dn_email_jalur_semua();
		delete semua['*'];
		semua[alamat] = nilai;
		localStorage.setItem(DN_EMAIL_JALUR, JSON.stringify(semua));
		localStorage.removeItem('dn_email_handler');
	} catch (e) {
		// localStorage diblokir - cukup diingat selama halaman ini terbuka.
	}
}

// true = coba skrip pembantu, false = langsung unduh .eml.
function dn_email_pakai_handler() {
	if (!window.crypto || !window.crypto.getRandomValues) { return false; }
	var s = dn_email_jalur_baca();
	if (!s || s.j === 'outlook') { return true; }
	// Dulu skripnya tidak ada; kalau IT memasangnya sesudah itu (penanda
	// pemasangan di server lebih baru dari keputusan tadi), coba lagi.
	return DN_EMAIL_PENANDA.terpasang && DN_EMAIL_PENANDA.waktu > (s.w || 0);
}

// 32 byte acak -> base64url 43 karakter (tanpa '=').
function dn_email_kunci() {
	var b = new Uint8Array(32);
	window.crypto.getRandomValues(b);
	var s = '';
	for (var i = 0; i < b.length; i++) { s += String.fromCharCode(b[i]); }
	return btoa(s).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}

function dn_email_lewat_handler(id, tipe, sandi, url_eml) {
	// Klik baru selagi yang lama masih menunggu: yang lama dibatalkan, bukan
	// klik baru yang diabaikan.
	if (DN_EMAIL_SESI && !DN_EMAIL_SESI.selesai) { dn_email_akhiri(DN_EMAIL_SESI, true); }
	var sesi = { kunci: dn_email_kunci(), url_eml: url_eml, mulai: Date.now(), kontak: 0, ditawarkan: false, dialog: false, selesai: false, unduh: false };
	DN_EMAIL_SESI = sesi;
	DN_EMAIL_SIBUK = true;

	// 1) Server mulai menyusun .eml untuk kunci ini (butuh sesi login).
	var siapkan = $.ajax({
		url: '.../../email_siapkan',
		type: 'POST',
		dataType: 'json',
		data: { id: id, tipe: tipe, tujuan: sandi, kunci: sesi.kunci }
	});
	// 2) Skrip pembantu dipanggil SEKARANG, masih di dalam klik pengguna: Chrome
	//    hanya mengizinkan satu peluncuran per interaksi pengguna.
	dn_email_buka('nagdn:' + sesi.kunci + '/' + dn_email_skema() + '/' + dn_email_alamat());

	Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: 'Preparing email...', showConfirmButton: false });

	siapkan.fail(function (x) {
		if (sesi.selesai) { return; }
		dn_email_akhiri(sesi, true);
		var j = (x && x.responseJSON) || {};
		var pesan = j.pesan || 'The email could not be prepared.';
		if (!j.unduh) {
			Swal.fire({ icon: 'error', title: 'Email Debit Note', text: pesan });
			return;
		}
		Swal.fire({
			icon: 'error',
			title: 'Email Debit Note',
			text: pesan + ' Download the email file instead?',
			showCancelButton: true,
			confirmButtonText: 'Download .eml',
			cancelButtonText: 'Close',
			reverseButtons: true
		}).then(function (r) {
			if (r.isConfirmed) { dn_email_buka(url_eml); }
		});
	});
	dn_email_tunggu(sesi);
}

function dn_email_selesai(sesi) {
	sesi.selesai = true;
	if (DN_EMAIL_SESI === sesi) { DN_EMAIL_SIBUK = false; }
}

// Minta server membatalkan kunci supaya skrip yang datang terlambat tidak
// membuka Outlook. Jawaban diambil:true = skrip ternyata sudah mengambilnya.
function dn_email_batalkan(kunci) {
	return $.post('.../../email_handler_lupa', { kunci: kunci });
}

function dn_email_akhiri(sesi, batalkan) {
	if (sesi.selesai) { return; }
	dn_email_selesai(sesi);
	if (batalkan) { dn_email_batalkan(sesi.kunci); }
}

// Pantau kunci: dihubungi (skrip ada) -> diambil (Outlook dibuka). Dialog
// "Outlook did not open" (tanpa kabar) tidak memutus pantauan; kalau skrip
// menyusul (mis. dialog "Open" browser baru diklik), dialognya ditutup sendiri.
function dn_email_tunggu(sesi) {
	if (sesi.selesai) { return; }
	$.getJSON('.../../email_status/' + sesi.kunci).always(function (r) {
		if (sesi.selesai) { return; }
		var st = (r && typeof r.status === 'string') ? r.status : '';
		var kini = Date.now();
		if (st === 'diambil') { dn_email_berhasil(sesi); return; }
		if (st === 'ditolak') { dn_email_gagal(sesi, 'ditolak'); return; }
		if (st === 'dibatalkan') { dn_email_selesai(sesi); return; }
		if (st === 'dihubungi' && !sesi.kontak) {
			sesi.kontak = kini;
			if (sesi.dialog) {
				sesi.dialog = false;
				Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: 'Preparing email...', showConfirmButton: false });
			}
		}
		if (sesi.kontak && kini - sesi.kontak > DN_EMAIL_BATAS_AMBIL) { dn_email_gagal(sesi, 'lambat'); return; }
		if (kini - sesi.mulai > DN_EMAIL_BATAS_TOTAL) { dn_email_gagal(sesi, 'habis'); return; }
		if (!sesi.kontak && !sesi.ditawarkan && kini - sesi.mulai > DN_EMAIL_BATAS_KONTAK) {
			dn_email_gagal(sesi, 'tanpa_kontak');
		}
		setTimeout(function () { dn_email_tunggu(sesi); }, 700);
	});
}

function dn_email_berhasil(sesi) {
	dn_email_selesai(sesi);
	sesi.dialog = false;
	dn_email_jalur_simpan('outlook');
	Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Opening in Outlook...', timer: 3000, showConfirmButton: false });
}

// tanpa_kontak: skrip belum menghubungi server (belum terpasang, dialog browser
//               belum diklik, atau alamat ini belum terdaftar di PC)
// ditolak    : server melihat browser dan skrip dari jaringan berbeda (proxy/VPN)
// lambat     : skrip menghubungi tapi email tidak juga terambil
// habis      : batas tunggu halaman lewat
function dn_email_gagal(sesi, alasan) {
	var teks = {
		tanpa_kontak: 'If the browser is asking to open <b>Windows Based Script Host</b>, click <b>Open</b>.'
			+ '<br>Otherwise the Outlook helper is not installed (or is out of date) on this PC for this address - download the email file instead.',
		ditolak: 'The server saw this browser and the Outlook helper on different networks (proxy or VPN).'
			+ '<br>Download the email file instead.',
		lambat: 'The Outlook helper did not finish in time. Download the email file instead.',
		habis: 'The Outlook helper did not respond in time. Download the email file instead.'
	}[alasan];
	if (alasan === 'tanpa_kontak') {
		// Pantauan tetap jalan di belakang dialog ini.
		sesi.ditawarkan = true;
		sesi.dialog = true;
	} else {
		sesi.dialog = false;
		dn_email_selesai(sesi);
		// Batalkan kunci; kalau ternyata skrip baru saja mengambilnya, anggap berhasil.
		dn_email_batalkan(sesi.kunci).done(function (j) {
			if (j && j.diambil && !sesi.unduh) { dn_email_berhasil(sesi); }
		});
	}
	Swal.fire({
		icon: 'warning',
		title: 'Outlook did not open',
		customClass: { popup: 'dn-swal-kirim' },
		html: '<div class="dn-swal-catatan">' + teks + '</div>',
		showCancelButton: true,
		confirmButtonText: 'Download .eml',
		cancelButtonText: 'Close',
		reverseButtons: true
	}).then(function (r) {
		if (alasan === 'tanpa_kontak') {
			// Ditutup sendiri (skrip menyusul / diganti dialog lain) -> jangan apa-apa.
			if (!sesi.dialog) { return; }
			sesi.dialog = false;
			// Ditutup pengguna: menyerah - akhiri pantauan & batalkan kunci.
			if (!r.isConfirmed) { dn_email_akhiri(sesi, true); return; }
		} else if (!r.isConfirmed) {
			return;
		}
		if (sesi.unduh) { return; }
		sesi.unduh = true;
		dn_email_selesai(sesi);
		// Batalkan dulu, baru unduh: kalau skrip ternyata sudah mengambil email,
		// jangan ikut mengunduh (Outlook sudah terbuka).
		dn_email_batalkan(sesi.kunci).always(function (j) {
			if (j && j.diambil) {
				dn_email_berhasil(sesi);
				return;
			}
			// Skrip tidak ada / jaringannya selalu beda: alamat ini berikutnya
			// langsung memakai unduhan. Kalau sekadar lambat, ingatan tidak diubah.
			if (alasan !== 'lambat') { dn_email_jalur_simpan('eml'); }
			dn_email_buka(sesi.url_eml);
			dn_email_petunjuk();
		});
	});
}

// Setelah dialog Email dikonfirmasi: pilih jalur Outlook langsung atau unduhan .eml.
function dn_list_email_lanjut(id, item, alamat) {
	var tipe = String(item.type_dn).toUpperCase() === 'MEMO' ? 'memo' : 'biasa';
	var sandi = alamat === '' ? '' : dn_email_sandi(alamat);
	// Tanpa alamat, segmen terakhirnya tidak ikut dikirim.
	var url_eml = '.../../email_debitnote/' + id + '/' + tipe + (sandi === '' ? '' : '/' + sandi);
	if (dn_email_pakai_handler()) {
		dn_email_lewat_handler(id, tipe, sandi, url_eml);
	} else {
		dn_email_buka(url_eml);      // jalur .eml, tidak berubah
		dn_email_petunjuk();
	}
}

function dn_list_email(id) {
	var item = DN_LIST_ITEM[id] || {};
	var no_dn = item.no_dn || '';
	var consignee = item.Supplier || '';
	// Alamat ini pernah jatuh ke unduhan: beri jalan untuk mencoba skrip lagi
	// (mis. baru dipasang IT di PC ini).
	var tawarkan_skrip = !dn_email_pakai_handler() && !!(window.crypto && window.crypto.getRandomValues);

	Swal.fire({
		icon: 'question',
		title: 'Send Debit Note',
		customClass: { popup: 'dn-swal-kirim' },
		html: '<div class="dn-swal-catatan">' + dn_list_teks(no_dn)
			+ ' and its supporting documents will be combined into one PDF and opened in Outlook as a new email.'
			+ '<br>Leave this blank if you prefer to type the recipient in Outlook.</div>',
		input: 'text',
		inputValue: dn_email_tersimpan(consignee),
		inputPlaceholder: 'name@company.com (optional)',
		inputValidator: function (nilai) {
			var isi = String(nilai || '').trim();
			// Kosong sengaja diperbolehkan - To-nya diisi di Outlook.
			if (isi !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(isi)) {
				return 'Please enter a valid email address.';
			}
		},
		footer: tawarkan_skrip
			? '<span class="dn-email-kaki">Outlook helper installed on this PC? <a href="#" class="dn-email-pakai-skrip">Use it</a></span>'
			: '',
		didOpen: function (popup) {
			$(popup).find('.dn-email-pakai-skrip').on('click', function (e) {
				e.preventDefault();
				dn_email_jalur_simpan('outlook');
				$(popup).find('.dn-email-kaki').text('The Outlook helper will be used for this email.');
			});
		},
		showCancelButton: true,
		confirmButtonText: 'Open in Outlook',
		cancelButtonText: 'Cancel',
		reverseButtons: true
	}).then(function (r) {
		if (!r.isConfirmed) { return; }
		var alamat = String(r.value || '').trim();
		if (alamat !== '') { dn_email_simpan(consignee, alamat); }
		dn_list_email_lanjut(id, item, alamat);
	});
}

// Warna per status - dipakai di kolom Status tabel & chip ringkasan sekaligus.
function dn_list_kelas_status(status) {
	var s = String(status == null ? '' : status).trim().toUpperCase();
	if (s === 'POST') { return 'is-post'; }
	if (s === 'FIRST APPROVED') { return 'is-first'; }
	if (s === 'SECOND APPROVED') { return 'is-second'; }
	if (s === 'CANCEL' || s === 'CANCELED' || s === 'CANCELLED') { return 'is-batal'; }
	return 'is-lain';
}

function dn_list_status(status) {
	return '<span class="dn-badge ' + dn_list_kelas_status(status) + '">' + dn_list_teks(status) + '</span>';
}

// Tombol per baris mengikuti status DN - sama seperti sebelumnya:
// POST bisa Print / Edit / Cancel, yang sudah approve hanya Print, sisanya
// (sudah dibatalkan) tanpa tombol.
function dn_list_aksi(item) {
	var id = dn_list_teks(item.id);
	var cetak = '<button type="button" class="btn btn-primary btn-sm" title="Print" onclick="print_debit_note(\'' + id + '\',\'' + dn_list_teks(item.type_dn) + '\')"><i class="fa fa-print"></i> <span class="dn-aksi-teks">Print</span></button>';
	var kirim = '<button type="button" class="btn btn-dn-email btn-sm" title="Send as email attachment" onclick="dn_list_email(' + id + ')"><i class="fas fa-envelope"></i> <span class="dn-aksi-teks">Email</span></button>';

	if (item.status === 'POST') {
		return '<div class="dn-aksi">' + cetak + kirim
			+ '<button type="button" class="btn btn-warning btn-sm" title="Edit" onclick="dn_list_ke_edit(' + id + ')"><i class="fas fa-edit"></i> <span class="dn-aksi-teks">Edit</span></button>'
			+ '<button type="button" class="btn btn-danger btn-sm" title="Cancel" onclick="cancel_dn(\'' + dn_list_teks(item.no_dn) + '\',\'' + id + '\',\'' + dn_list_teks(item.status) + '\')"><i class="fas fa-ban"></i> <span class="dn-aksi-teks">Cancel</span></button>'
			+ '</div>';
	}
	if (item.status === 'FIRST APPROVED') {
		return '<div class="dn-aksi">' + cetak + kirim
			+ '<button type="button" class="btn btn-dn-docs btn-sm" title="Supporting documents" onclick="dn_list_ke_edit(' + id + ')"><i class="fas fa-paperclip"></i> <span class="dn-aksi-teks">Docs</span></button>'
			+ '</div>';
	}
	if (String(item.status).indexOf('APPROVED') > -1) {
		return '<div class="dn-aksi">' + cetak + kirim + '</div>';
	}
	return '<span class="dn-aksi-kosong">Canceled</span>';
}



// ── Modal detail (nomor DN di daftar diklik) ────────────────────────────────
// Isinya diambil sekali lewat arnag/dn_detail_json - ringan, tanpa merender PDF.
var DN_DETAIL_LAMPIRAN = [];   // lampiran DN yang sedang dibuka
var DN_DETAIL_LOADER_HTML = '';
var DN_DETAIL_ID = 0;
var DN_DETAIL_TYPE = '';

function dn_list_detail(id, type) {
	if (DN_DETAIL_LOADER_HTML === '') { DN_DETAIL_LOADER_HTML = $('#dn-detail-loader').html(); }
	DN_DETAIL_ID = id;
	DN_DETAIL_TYPE = type || '';
	DN_DETAIL_LAMPIRAN = [];

	$('#dn-detail-judul').text('Debit Note');
	$('#dn-detail-isi').prop('hidden', true);
	// Loader dikembalikan (bisa saja isinya pesan gagal dari pembukaan sebelumnya)
	$('#dn-detail-loader').html(DN_DETAIL_LOADER_HTML).show();
	dn_detail_tutup_pratinjau();
	$('#modal-dn-detail').modal('show');

	$.ajax({
		url: 'dn_detail_json/' + id,
		type: 'GET',
		dataType: 'JSON'
	}).done(function (res) {
		if (!res || !res.status) {
			dn_detail_gagal((res && res.message) || 'Failed to load the debit note detail.');
			return;
		}
		dn_detail_render(res);
	}).fail(function () {
		dn_detail_gagal('Failed to load the debit note detail.');
	});
}

// Pesannya ditaruh di dalam modal, bukan swal + tutup modal: menutup modal
// yang animasi bukanya belum selesai bikin modalnya tersangkut.
function dn_detail_gagal(pesan) {
	$('#dn-detail-loader').html(
		'<i class="fas fa-exclamation-triangle" style="font-size:22px;color:#b45309"></i>'
		+ '<div class="nag-loader-caption">' + dn_list_teks(pesan) + '</div>'
	).show();
	$('#dn-detail-isi').prop('hidden', true);
}

function dn_detail_render(res) {
	var h = res.header;

	$('#dn-detail-judul').text(h.no_dn);
	$('#dn-detail-loader').hide();
	$('#dn-detail-isi').prop('hidden', false);

	// ── Ringkasan header ──
	var info = [
		['Date', dn_list_tgl(h.tgl_dn)],
		['Due Date', dn_list_tgl(h.due_date)],
		['Status', dn_list_status(h.status_dn)],
		['Consignee', dn_list_teks(h.consignee)],
		['Attn', dn_list_teks(h.attn)],
		['Profit Center', dn_list_teks(h.profit_center)],
		['Source', dn_list_teks(h.sumber)],
		['Bank Account', dn_list_teks(h.bank)],
		['Address', dn_list_teks(h.alamat)],
		['Currency', dn_list_teks(h.from_curr) + ' &rarr; ' + dn_list_teks(h.to_curr)],
		['Amount', '<span class="is-angka">' + dn_list_uang(h.amount) + '</span>'],
		['Equivalent', '<span class="is-angka">' + dn_list_uang(h.eqv_curr) + '</span>']
	];
	$('#dn-detail-info').html(info.map(function (x) {
		return '<div><dt>' + x[0] + '</dt><dd>' + x[1] + '</dd></div>';
	}).join(''));

	// ── Tabel baris: kolom Header hanya yang dipakai DN ini ──
	var kolomHeader = [];
	for (var i = 1; i <= 5; i++) {
		var nama = $.trim(h['header' + i] || '');
		if (nama !== '') { kolomHeader.push({ key: 'header' + i, nama: nama }); }
	}

	var thead = '<tr><th>Description</th>'
		+ kolomHeader.map(function (k) { return '<th>' + dn_list_teks(k.nama) + '</th>'; }).join('')
		+ '<th>Value</th><th>Rate</th><th>Amount</th><th>COA</th></tr>';

	var tbody = '';
	if (!res.baris.length) {
		tbody = '<tr><td class="dn-tengah" colspan="' + (kolomHeader.length + 5) + '">No detail row.</td></tr>';
	} else {
		// Baris yang keterangannya kosong ikut keterangan baris terdekat di atasnya
		// yang terisi - sama seperti PDF (lihat reportdebitnote_v2.php). Warna
		// latar-seling (zebra) sel yang digabung disamakan dengan baris induknya
		// (ganjilInduk), supaya tidak ada garis warna di tengah kelompok.
		var lanjutan = [], ganjilInduk = [];
		var adaInduk = false, parityGanjil = true;
		res.baris.forEach(function (r, i) {
			var kosong = $.trim(r.deskripsi || '') === '';
			lanjutan[i] = kosong && adaInduk;
			if (!kosong) { adaInduk = true; parityGanjil = (i % 2 === 0); }
			ganjilInduk[i] = parityGanjil;
		});
		tbody = res.baris.map(function (r, i) {
			var digabung = lanjutan[i] || lanjutan[i + 1];
			var kelasKet = $.trim((lanjutan[i] ? 'sambung-atas' : '') + (lanjutan[i + 1] ? ' sambung-bawah' : '')
				+ (digabung ? (ganjilInduk[i] ? ' sambung-ganjil' : ' sambung-genap') : ''));
			return '<tr' + (r.dari_sumber ? ' class="is-dari-sumber" title="From Memo / Request"' : '') + '>'
				+ '<td' + (kelasKet ? ' class="' + kelasKet + '"' : '') + '>' + (lanjutan[i] ? '' : dn_list_teks(r.deskripsi)) + '</td>'
				+ kolomHeader.map(function (k) { return '<td>' + dn_list_teks(r[k.key]) + '</td>'; }).join('')
				+ '<td class="dn-angka">' + dn_list_uang(r.value) + '</td>'
				+ '<td class="dn-angka">' + dn_list_uang(r.rate) + '</td>'
				+ '<td class="dn-angka">' + dn_list_uang(r.amount) + '</td>'
				+ '<td>' + dn_list_teks(r.no_coa) + (r.nama_coa ? '<small class="dn-coa-nama">' + dn_list_teks(r.nama_coa) + '</small>' : '') + '</td>'
				+ '</tr>';
		}).join('');
	}

	var tfoot = '<tr><td colspan="' + (kolomHeader.length + 1) + '">Total</td>'
		+ '<td class="dn-angka">' + dn_list_uang(h.amount) + '</td>'
		+ '<td></td>'
		+ '<td class="dn-angka">' + dn_list_uang(h.eqv_curr) + '</td>'
		+ '<td></td></tr>';

	$('#dn-detail-tabel thead').html(thead);
	$('#dn-detail-tabel tbody').html(tbody);
	$('#dn-detail-tabel tfoot').html(tfoot);

	// ── Lampiran ──
	DN_DETAIL_LAMPIRAN = res.lampiran || [];
	$('#dn-detail-jml-lampiran').text(DN_DETAIL_LAMPIRAN.length ? '(' + DN_DETAIL_LAMPIRAN.length + ')' : '');
	var list = document.getElementById('dn-detail-lampiran');
	list.innerHTML = '';
	if (!DN_DETAIL_LAMPIRAN.length) {
		// Aturan warnanya sama dengan penanda di daftar: abu selagi POST,
		// merah setelah masuk approval.
		var mendesak = (h.status_dn !== 'POST' && String(h.status_dn).toUpperCase() !== 'CANCEL');
		list.innerHTML = '<li class="dn-att-kosong' + (mendesak ? ' is-perhatian' : '') + '">'
			+ (mendesak
				? 'No supporting document - this debit note is already ' + dn_list_teks(String(h.status_dn).toLowerCase()) + '.'
				: 'No supporting document yet.')
			+ '</li>';
	}
	DN_DETAIL_LAMPIRAN.forEach(function (d, i) {
		var pdf = /\.pdf$/i.test(d.nama);
		var li = document.createElement('li');
		li.className = 'dn-att-item';
		li.title = d.nama + ' - click to view';
		li.innerHTML = '<i class="fas ' + (pdf ? 'fa-file-pdf' : 'fa-file-image') + '"></i>'
			+ '<span class="dn-att-nama"></span><span class="dn-att-ukuran"></span>'
			+ '<i class="fas fa-eye" style="color:#64748b"></i>';
		// Nama file dari user - lewat textContent, bukan innerHTML.
		li.querySelector('.dn-att-nama').textContent = d.nama;
		li.querySelector('.dn-att-ukuran').textContent = dn_detail_ukuran(d.ukuran);
		li.addEventListener('click', function () { dn_detail_lihat(i); });
		list.appendChild(li);
	});
}

function dn_detail_ukuran(byte) {
	byte = +byte || 0;
	if (byte < 1024) { return byte + ' B'; }
	if (byte < 1048576) { return Math.round(byte / 1024) + ' KB'; }
	return (byte / 1048576).toFixed(1) + ' MB';
}

// Lampiran ditampilkan di dalam modal - PDF lewat iframe, gambar lewat <img>.
function dn_detail_lihat(i) {
	var d = DN_DETAIL_LAMPIRAN[i];
	if (!d) { return; }

	$('#dn-detail-lampiran .dn-att-item').removeClass('is-aktif').eq(i).addClass('is-aktif');
	$('#dn-detail-pratinjau-nama').text(d.nama);
	$('#dn-detail-pratinjau-buka').attr('href', d.url);

	var isi = document.getElementById('dn-detail-pratinjau-isi');
	var el = document.createElement(/\.pdf$/i.test(d.nama) ? 'iframe' : 'img');
	el.src = d.url;
	el.title = el.alt = d.nama;
	isi.innerHTML = '';
	isi.appendChild(el);
	document.getElementById('dn-detail-pratinjau').hidden = false;
}

function dn_detail_tutup_pratinjau() {
	var kotak = document.getElementById('dn-detail-pratinjau');
	if (!kotak) { return; }
	kotak.hidden = true;
	// iframe dikosongkan supaya file-nya berhenti dimuat waktu ditutup
	document.getElementById('dn-detail-pratinjau-isi').innerHTML = '';
	$('#dn-detail-lampiran .dn-att-item').removeClass('is-aktif');
}

// ── Filter diingat selama masih di tab yang sama ─────────────────────────────
// Buka Edit / Docs lalu Back seharusnya kembali ke daftar yang tadi, bukan
// mulai lagi dari tanggal hari ini. Filternya disimpan waktu meninggalkan
// halaman, lalu dipakai sekali saat kembali (termasuk lewat tombol Back
// browser). Masuk menu dari awal tetap mulai dari tanggal hari ini.
var DN_LIST_KUNCI_FILTER = 'dn_list_filter';
var DN_LIST_KUNCI_KEMBALI = 'dn_list_kembali';

function dn_list_simpan_filter() {
	try {
		sessionStorage.setItem(DN_LIST_KUNCI_FILTER, JSON.stringify({
			from: dn_list_tanggal_iso('#filter_from'),
			to: dn_list_tanggal_iso('#filter_to'),
			customer: $('#list_prof_customer').val()
		}));
	} catch (e) {
		// sessionStorage bisa ditolak browser (mode privat) - filter tidak
		// diingat, halaman tetap jalan normal.
	}
}

// Dipanggil tombol Edit / Docs di daftar.
function dn_list_ke_edit(id) {
	dn_list_simpan_filter();
	try { sessionStorage.setItem(DN_LIST_KUNCI_KEMBALI, '1'); } catch (e) {}
	location.href = 'edit_debitnote/' + id;
}

// Balikan true kalau filter tadi dipasang lagi - pemanggilnya yang menentukan
// datanya ikut dicari ulang atau tidak.
function dn_list_pulihkan_filter() {
	var simpan;
	try {
		if (sessionStorage.getItem(DN_LIST_KUNCI_KEMBALI) !== '1') { return false; }
		// Dipakai sekali saja: masuk menu lagi nanti mulai dari tanggal hari ini.
		sessionStorage.removeItem(DN_LIST_KUNCI_KEMBALI);
		simpan = JSON.parse(sessionStorage.getItem(DN_LIST_KUNCI_FILTER) || 'null');
	} catch (e) {
		return false;
	}
	if (!simpan || !simpan.from || !simpan.to) { return false; }

	$.each({ '#filter_from': simpan.from, '#filter_to': simpan.to }, function (sel, iso) {
		var p = String(iso).split('-');
		$(sel).datepicker('update', new Date(+p[0], +p[1] - 1, +p[2]));
	});
	if (simpan.customer) {
		// .trigger('change') supaya select2 ikut memperbarui tampilannya.
		$('#list_prof_customer').val(simpan.customer).trigger('change');
	}
	return true;
}

// ── Ringkasan di samping judul tabel ───────────────────────────────────────
// Jumlah DN per status (bisa diklik untuk menyaring) dan jumlah DN yang belum
// punya dokumen.
// Semua dihitung dari hasil Search terakhir dari server - bukan dari kotak
// "Search in list".
var DN_LIST_SARING_STATUS = '';
var DN_LIST_URUT_STATUS = ['POST', 'FIRST APPROVED', 'SECOND APPROVED', 'CANCEL'];

// Pengelompokannya sama dengan warna badge di dn_list_status.
function dn_list_kelompok_status(status) {
	var s = String(status == null ? '' : status).trim().toUpperCase();
	return (s === 'CANCELED' || s === 'CANCELLED') ? 'CANCEL' : s;
}

// Kolom Status berisi HTML badge; yang dicocokkan teksnya saja (tanpa beda
// huruf besar/kecil, jadi "Cancel" dari database tetap kena).
function dn_list_pola_status(kelompok) {
	if (kelompok === 'CANCEL') { return '^CANCEL(L?ED)?$'; }
	return '^' + $.fn.dataTable.util.escapeRegex(kelompok) + '$';
}

function dn_list_terapkan_saring_status(dt) {
	dt.column(9).search(DN_LIST_SARING_STATUS ? dn_list_pola_status(DN_LIST_SARING_STATUS) : '', true, false, true);
}

function dn_list_ringkasan(data) {
	var $wadah = $('#dn-list-ringkasan');
	data = data || [];
	if (!data.length) {
		$wadah.empty();
		return;
	}

	var jumlah = {}, urutan = [], tanpaDoc = 0;
	$.each(data, function (i, item) {
		var k = dn_list_kelompok_status(item.status);
		if (!jumlah.hasOwnProperty(k)) { jumlah[k] = 0; urutan.push(k); }
		jumlah[k]++;

		// Syaratnya sama persis dengan penanda "No attachment" di bawah nomor DN.
		if (!(+item.jml_dokumen > 0) && String(item.status).toUpperCase() !== 'CANCEL') {
			tanpaDoc++;
		}
	});

	// Status yang dikenal selalu tampil dengan urutan alur kerjanya.
	urutan.sort(function (a, b) {
		var ia = DN_LIST_URUT_STATUS.indexOf(a), ib = DN_LIST_URUT_STATUS.indexOf(b);
		return (ia < 0 ? 99 : ia) - (ib < 0 ? 99 : ib);
	});

	var chip = urutan.map(function (k) {
		var aktif = DN_LIST_SARING_STATUS === k;
		// Jumlahnya ditaruh DI DALAM pil berwarna, bukan angka polos di sebelahnya.
		return '<button type="button" class="dn-ringkasan-chip' + (aktif ? ' is-aktif' : '') + '"'
			+ ' data-status="' + dn_list_teks(k) + '" aria-pressed="' + (aktif ? 'true' : 'false') + '" title="Filter by status">'
			+ '<span class="dn-badge ' + dn_list_kelas_status(k) + '">' + dn_list_teks(k)
			+ '<span class="dn-ringkasan-n">' + jumlah[k] + '</span></span></button>';
	}).join('');

	var html = '<div class="dn-ringkasan-status">' + chip + '</div>';
	if (tanpaDoc) {
		html += '<span class="dn-ringkasan-perhatian" title="' + tanpaDoc + ' debit note(s) without supporting document">'
			+ '<i class="fas fa-exclamation-circle"></i> ' + tanpaDoc + ' no attachment</span>';
	}
	$wadah.html(html);
}

// Klik chip status: saring tabel ke status itu; klik lagi untuk melepas.
function dn_list_klik_status(kelompok) {
	DN_LIST_SARING_STATUS = (DN_LIST_SARING_STATUS === kelompok) ? '' : kelompok;
	$('#dn-list-ringkasan .dn-ringkasan-chip').each(function () {
		var aktif = $(this).attr('data-status') === DN_LIST_SARING_STATUS;
		$(this).toggleClass('is-aktif', aktif).attr('aria-pressed', aktif ? 'true' : 'false');
	});
	var dt = dn_list_dt();
	dn_list_terapkan_saring_status(dt);
	dt.draw();
}

function cari_debit_note() {
	var $tombol = $('#find_invoice_pi');
	// Permintaan sebelumnya belum selesai (mis. Enter di tanggal lalu klik Search).
	if ($tombol.prop('disabled')) { return; }
	var dt = dn_list_dt();
	var from = dn_list_tanggal_iso('#filter_from');
	var to = dn_list_tanggal_iso('#filter_to');
	var id_customer = $('#list_prof_customer').val();

	dn_list_simpan_filter();
	dn_list_loading(true);
	// Cuma kelas ikonnya yang ditukar - label "Search" tidak disentuh.
	$tombol.prop('disabled', true).attr('aria-busy', 'true')
		.find('i').removeClass('fa-search').addClass('fa-circle-notch fa-spin');
	$.ajax({
		url: "cari_debit_note/" + from + "/" + to + "/" + id_customer + "/",
		type: "GET",
		dataType: "JSON",
		complete: function () {
			dn_list_loading(false);
			$tombol.prop('disabled', false).removeAttr('aria-busy')
				.find('i').removeClass('fa-circle-notch fa-spin').addClass('fa-search');
		},
		success: function (response) {
			var baris = [];
			DN_LIST_ITEM = {};
			$.each(response || [], function (i, item) {
				DN_LIST_ITEM[item.id] = item;
				baris.push([
					dn_list_nomor(item),
					dn_list_teks(item.tgl_dn),
					dn_list_teks(item.type_dn),
					dn_list_teks(item.Supplier),
					dn_list_teks(item.attn),
					dn_list_teks(item.from_curr),
					dn_list_teks(item.to_curr),
					dn_list_uang(item.amount),
					dn_list_uang(item.eqv_curr),
					dn_list_status(item.status),
					dn_list_aksi(item)
				]);
			});

			// Disimpan juga: kalau layar berganti mode (HP <-> desktop) tabelnya
			// dibangun ulang dan datanya diisi lagi dari sini, bukan minta server.
			DN_LIST_DATA = baris;
			// Data baru = saringan status dari Search sebelumnya dilepas.
			DN_LIST_SARING_STATUS = '';
			dt.clear();
			dt.column(9).search('');
			if (baris.length) { dt.rows.add(baris); }
			dt.draw();
			dn_list_ringkasan(response);
			if (!DN_LIST_MODE_HP) { dt.columns.adjust(); }
			dn_list_tandai_geser();
		},
		error: function (jqXHR, textStatus, errorThrown) {
			$('#dn-list-ringkasan').empty();
			Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load debit note data.' });
		}
	});

}
//ubah september
function cancel_dn(no_dn,id, status){ 

	let status_inv  = status;		

	$('#txt_cancel_book').val(no_dn);
	$('#id_debnote').val(no_dn);
	// $('#id_bppb').val(shipp_number);
	$('#modal-cancel-dn').modal('show');  

}

function update_faktur_pjk(id) { 
	
	$('[name="id_inv_prof"]').val(id);	
	$('#modal-update-faktur-pjk').modal('show');  

}

function update_faktur_pjk_cbd(id) { 
	
	$('[name="id_inv_prof"]').val(id);	
	$('#modal-update-faktur-pjk_cbd').modal('show');  

}

/**
 * Cetak Proforma Invoice - satu cetakan saja.
 *
 * Bentuk barisnya sudah ditentukan user waktu memilih SO (Group By), dan
 * baris yang tersimpan memang sudah berbentuk itu - jadi cetakannya tinggal
 * mencetak apa adanya.
 */
function print_proforma_invoice($id) {

	window.open(".../../report_proforma_invoice/" + $id + "/");  	

}
//ubah september
function print_proforma_invoice_cbd($id) {

	window.open(".../../report_proforma_invoice_cbd/" + $id + "/");  	

}

/**
 * Proforma Invoice versi TANDA TANGAN MANUAL.
 *
 * Isinya sama persis dengan cetakan biasa; yang berbeda stempel APPROVED-nya
 * dilepas dan di bawah blok pembayaran disediakan kolom tanda tangan yang
 * diisi tangan. Dipakai knitting - tombolnya cuma digambar untuk PI NAK
 * (lihat cari_proforma_invoice()).
 */
function print_proforma_invoice_ttd($id) {

	window.open(".../../report_proforma_invoice/" + $id + "/ttd/");

}

function print_proforma_invoice_cbd_ttd($id) {

	window.open(".../../report_proforma_invoice_cbd/" + $id + "/ttd/");

}

//ubah september
function print_debit_note($id,$type) {
	if ($type == 'MEMO') {
		window.open(".../../report_debit_note_memo/" + $id + "/");  	
	}else{
		window.open(".../../report_debit_note/" + $id + "/");  		
	}		

}

function export_to_excel_pi($id){ 

	window.open(".../../excel_pi_invoice/" + $id + "/");  

}

function export_list_pi() {
	var id_customer = $('#list_prof_customer').val();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	window.open(".../../export_excel_list_pi/" + from + "/" + to + "/" + "/" + id_customer + "/" );
}

//ubah september
function export_list_pi_cbd() {
	var id_customer = $('#list_prof_customer').val();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	window.open(".../../export_excel_list_pi_cbd/" + from + "/" + to + "/" + "/" + id_customer + "/" );
}

//Return Invoice
function get_kode_return_invoice(kode) { 
	$.ajax({
		url: "get_kode_return_invoice/" + kode,		
		type: "GET",
		dataType: "JSON",
		success: function (id) {

			$('[name="rtn_inv_number"]').val(id);

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

function add_id_for_return_inv(){ 	


	$('#example4 tbody tr').remove();	
	$('#table-return-invoice tbody tr').remove();	
	$('#table-return-invoice-mdl tbody tr').remove();	
	//
	$cust_rtn = $("#rtn_customer :selected").text(); 	
	$idcust_rtn = $('[name="rtn_customer"]').val()	
	//
	$('[name="rtn_custm"]').val($cust_rtn);
	$('[name="rtn_id_custm"]').val($idcust_rtn);

}

function add_data_return_invoice(){ 
	let shipp = $('[name="rtn_shipp"]').val();
	let nrp   = $('[name="rtn_nrp"]').val();
	if (shipp == "") {
		alert("Shipp is required");
		$("#rtn_shipp").focus();
		return false;
	}
		//
		if (nrp == "") {
			alert("Nrp is required");
			$("#rtn_nrp").focus();
			return false;
		}

		$no_return_invoice = $('[name="rtn_inv_number"]').val()		
		//
		$('[name="rtn_no_inv_mdl"]').val($no_return_invoice);
		$('#modal-simpan-return-invoice').modal('show');  		
	}

	function cari_sjbpb_return(){

		$('#table-return-invoice-mdl tbody tr').remove();

	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	var id_customer = $('#rtn_id_custm').val();

	$.ajax({
		url: "cari_sjbpb_return/" + from + "/" + to + "/" + id_customer + "/",					
		type: "GET",
		dataType: "JSON",
		success: function (response) {

			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';				
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sjbpb_rtn" id="pilih_sjbpb_rtn" class="flat"></td>';									
				trHTML += '<td hidden="hidden">' + item.id + "</td>";
				trHTML += '<td>' + item.bpb_number + "</td>";	
				trHTML += '<td>' + item.sj_number + "</td>";
				trHTML += '<td>' + item.bpbdate+ "</td>";
				trHTML += '<td align="center">' + item.curr + "</td>";
				trHTML += '<td align="right">' + item.qty + "</td>";	
				trHTML += '<td align="right">' + item.price + "</td>";	
				trHTML += '<td align="right">' + item.total_price + "</td>";						
				trHTML += '</tr>';
			});

			$('#table-return-invoice-mdl').append(trHTML);				
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

}

function duplicate_data_sjbpb_return(){ 

	delete_invoice_detail_return_temporary()
	simpan_invoice_detail_return_temporary()
}

function simpan_invoice_detail_return_temporary(){ 
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			$("#table-return-invoice-mdl input[name='pilih_sjbpb_rtn']:checked").each(function () {
				var rows = $(this).closest("tr")[0];
				//
				var qty = rows.cells[6].innerHTML; 
				var price = rows.cells[7].innerHTML;
				var total_price = rows.cells[8].innerHTML;
				//
				qty = qty.replace(/,/g, '');
				price = price.replace(/,/g, '');
				total_price = total_price.replace(/,/g, '');
                //
                data.push({												
                	"id_bpb": rows.cells[1].innerHTML,	
                	"bpb_number": rows.cells[2].innerHTML,						
                	"sj_number": rows.cells[3].innerHTML,
                	"bpbdate": rows.cells[4].innerHTML,
                	"curr": rows.cells[5].innerHTML,
                	"qty": qty,
                	"price": price,					
                	"total_price": total_price,													
                })		 

            });

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_detail_return_temporary/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data Invoice Return Temporary
					load_invoice_detail_return_temporary();                   		
					$('#modal-add-sjbpb-return').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}

function load_invoice_detail_return_temporary(){ 

	$('#table-return-invoice tbody tr').remove();
	$.ajax({		
		url: "load_invoice_detail_return_temporary/",							
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';		
				trHTML += '<td hidden="hidden">' + item.id_bpb + "</td>";		
				trHTML += '<td>' + item.bpb_number + "</td>";
				trHTML += '<td>' + item.sj_number + "</td>";										    					
				trHTML += '<td>' + item.bpbdate + "</td>";		
				trHTML += '<td align="center">' + item.curr + "</td>";	
				trHTML += '<td align="right">' + item.qty + "</td>";	
				trHTML += '<td align="right">' + item.price + "</td>";	
				trHTML += '<td align="right">' + item.total_price + "</td>";											
				trHTML += '</tr>';
			});
			$('#table-return-invoice').append(trHTML);						
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});  	  	

}

function delete_invoice_detail_return_temporary(){ 

	$.ajax({						
		url: "delete_invoice_detail_return_temporary/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});
	
}

function save_return_invoice(){ 
	
	simpan_return_invoice_header()	

}

function simpan_return_invoice_header() { 
	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var no_return_inv      = $('#rtn_inv_number').val();
            var id_customer        = $('#rtn_customer').val();
            var shipp              = $('#rtn_shipp').val();
            var peb                = $('#rtn_peb').val();
            var id_type            = $('#rtn_type').val();
            var status             = "POST";       
            var nrp                = $('#rtn_nrp').val();
            var asal_inv           = $('#rtn_inv_asal').val();    
            var id_bank            = $('#id_bank_return').val();      
           	//
			//Set Now Date Return Invoice
			var tgl_rtn_inv  = new Date();		
			var dd = tgl_rtn_inv.getDate();
			var mm = tgl_rtn_inv.getMonth() + 1; 
			var yyyy = tgl_rtn_inv.getFullYear();	
			tgl_rtn_inv = yyyy+'-'+mm+'-'+dd;
			//			
			data.push({		
				"no_return_invoice": no_return_inv,
				"id_customer": id_customer,
				"shipp": shipp,	
				"peb": peb,					
				"id_type": id_type,
				"status": status,
				"nrp": nrp,
				"no_invoice_asal": asal_inv,	
				"tgl_return_inv": tgl_rtn_inv,		
				"id_bank": id_bank,															
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_return_invoice_header/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}		
					
					//Simpan Return Invoice Detail
					simpan_return_invoice_detail()	
				    //Hide Modal
				    $('#modal-simpan-return-invoice').modal('hide'); 
					//Reload Page
					window.location.reload();

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}

function simpan_return_invoice_detail(){ 

	var msg
	var data = [];		
	var table = document.getElementById("table-return-invoice");
	for (var i = 1; i < (table.rows.length); i++) {
		//
		var qty_det         = table.rows[i].cells[5].innerHTML; 
		var price_det       = table.rows[i].cells[6].innerHTML;
		var total_price_det = table.rows[i].cells[7].innerHTML;
		//				
		qty_det             = qty_det.replace(/,/g, '');
		price_det           = price_det.replace(/,/g, '');
		total_price_det     = total_price_det.replace(/,/g, '');
		//				
		data.push({		
			"id_bpb"                : table.rows[i].cells[0].innerHTML,
			"no_invoice_return"     : $('#rtn_inv_number').val(),
			"bpb_number"            : table.rows[i].cells[1].innerHTML,
			"sj_number"			    : table.rows[i].cells[2].innerHTML,
			"bpbdate"				: table.rows[i].cells[3].innerHTML,					
			"curr"					: table.rows[i].cells[4].innerHTML,
			"qty"					: qty_det,
			"price"			        : price_det,
			"total_price"			: total_price_det,				

		})		
	}

	var fdata = {
		'data_table': data
	}
	$.ajax({				
		url: "simpan_return_invoice_detail/",
		type: "POST",
		data: fdata,
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Input Detail'
			} else {
				msg = 'Error Input Detail'
			}						

		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Input Detail' + jqXHR.text
		}
	});

}

function cari_return_invoice() {

	$('#table-list-return-invoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var id_customer = $('#list_rtn_customer').val();

		$.ajax({
			url: "cari_return_invoice/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 			

					trHTML += '<tr>';					
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td>' + item.no_return_invoice + "</td>";	
					trHTML += '<td>' + item.tgl_return_inv + "</td>";
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";	
					trHTML += '<td>' + item.peb + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.nrp + "</td>";	
					trHTML += '<td>' + item.no_invoice_asal + "</td>";	
					trHTML += '<td align="right">' + item.amount + "</td>";		
					trHTML += '<td><button id="print_return_inv" name="print_return_inv" type="button" class="btn btn-primary btn-sm" onclick="print_return_invoice(' + item.id + ')"><i class="fa fa-print"></i> Print</button> ' + '' + '<button id="export_to_excel_return_invoice" name="export_to_excel_return_invoice" type="button" class="btn btn-primary btn-sm" onclick="export_to_excel_return_invoice(' + item.id + ')"><i class="fa fa-download"></i> Export To Xls</button></td>';									

					trHTML += '</tr>';
				});

				$('#table-list-return-invoice').append(trHTML);		

			// var rowCount = document.getElementById('table-list-return-invoice').rows.length;
			// if (rowCount == 1) { 
			// 	alert("Data Tidak Ditemukan");
			// }			
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

	}

	function print_return_invoice($id) {

		window.open(".../../report_return_invoice/" + $id + "/" );  	
		
	}

	function export_to_excel_return_invoice($id){ 

		window.open(".../../excel_return_invoice/" + $id + "/" );  

	}

	function export_list_return(){
		var id_customer = $('#list_rtn_customer').val();
		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		window.open(".../../export_excel_list_return/" + from + "/" + to + "/" + "/" + id_customer + "/" );

	}

//Debit Note

function save_debitnote() { 
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
			
				//Set Now Date
				var today = new Date();
				var dd = today.getDate();
				var mm = today.getMonth() + 1; 
				var yyyy = today.getFullYear();	
				today = yyyy+'-'+mm+'-'+dd;
				//
				var no_debitnote    = $('#dn_number').val();				
				var id_customer     = $('#dn_customer').val();
				var input_date      = today;
				var doc_date        = $('#doc_date').val();
				var coa             = $('#dn_coa').val();
				var value           = $('#dn_value').val();
				var desc            = $('#dn_desc').val();
				var duedate         = $('#dn_duedate').val(); 
				var status          = "DONE"
				//
				data.push({							
					"no_debitnote" : no_debitnote,
					"id_customer"  : id_customer,	
					"input_date"   : input_date,	
					"doc_date"     : doc_date,
					"coa"          : coa,	
					"value"        : value,		
					"description"  : desc,	
					"duedate"      : duedate,					
					"status"       : status,												
				})							

				var fdata = {
					'data_table': data
				}
				$.ajax({				
					url: "save_debitnote/",
					type: "POST",
					data: fdata,
					dataType: "JSON",
					success: function (data) {

					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					$('#modal-debit-note').modal('hide');
					//Reload Page
					location.reload();

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
				resolve({
					msg: msg,
				});

			}, 100);
	});

}

function reload_page_debitnote() { 
	location.reload();	
}

//User Role

function user_change(name) { 
	
	$("input:radio[name=pilih_user]:checked").each(function() {
		$('[name="txt_username"]').val(name);
	});

}

function simpan_userrole() { 

	delete_before_userrole();
	save_userrole();

}

function delete_before_userrole() { 

	var namauser = 	$('[name="txt_username"]').val();	
	
	$.ajax({						
		url: "delete_before_userrole/" + namauser + "/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}

		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});

}

function save_userrole() { 
	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			$("#table-menu input[name='pilih_menu']:checked").each(function () {
				var rows = $(this).closest("tr")[0];
				//			
				var namauser = 	$('[name="txt_username"]').val();				
				data.push({			
					"user": namauser,										
					"menu_id": rows.cells[3].innerHTML,	
					"base_url": rows.cells[2].innerHTML,		
				})		 

			});

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "save_userrole/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
					// window.location.replace("logout_user_acces");

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			window.location.reload();
			resolve({
				msg: msg,
			});

		}, 100);
	});
}

function checkallmenu(ele) { 

	var checkboxes = document.getElementsByTagName('input');
	if (ele.checked) {
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].type == 'checkbox'  && !(checkboxes[i].disabled) ) {
				checkboxes[i].checked = true;
			}
		}
	} else {
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].type == 'checkbox') {
				checkboxes[i].checked = false;
			}
		}
	}

}

function add_id_for_kwt() {

	$cust = $('[name="customer"]').val()	
	//
	$('[name="custmr"]').val($cust);
	//
	$('#tabelkwt tbody tr').remove();	
	$('#table-inv-kwt tbody tr').remove();
	//
	$('#so_number1').val("");
	//$('#id_sj').val("");
	//Clear Value : Total, Discount, Down Payment, Return, Total With Out Tax, VAT, Grand Total
	$('#total').val("");
	$('#total1').val("");
	$('#terbilang').val("");
	$('#val_kwt').val("");
	$('#val_kwt1').val("");
	// $('#vat').val("");
	// $('#grandtotal').val("");	
	//
	$('#table-inv-kwt tbody tr').remove();	
	//
	cari_data_inv();
	modal_clear_component();

}

function cari_data_inv() {

	$('#table-inv-kwt tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var id_customer = $('#customer').val();

		console.log(from + ' ' + to);

		$.ajax({
			url: "cari_invoice_kwt/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) {
					// data-sumber: INV (invoice) atau DN (debit note). Dibawa
					// terus sampai disimpan - satu kwitansi boleh campur.
					trHTML += '<tr data-sumber="' + (item.sumber === 'DN' ? 'DN' : 'INV') + '">';
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.inv_date + "</td>";
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.type + "</td>";
					trHTML += '<td>' + item.amount1 + "</td>";
					trHTML += '<td><input type="checkbox" name="mdl_cek_kwt" id="mdl_cek_kwt" class="flat"  onclick="modal_sum_total_kwt(value = ' +  item.amount1 + ');"></td>';

					trHTML += '</tr>';
				});

				$('#table-inv-kwt').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}


	function terbilang(angka){

		var bilne=["","Satu","Dua","Tiga","Empat","Lima","Enam","Tujuh","Delapan","Sembilan","Sepuluh","Sebelas"];

		if(angka < 12){

			return bilne[angka];

		}else if(angka < 20){

			return terbilang(angka-10)+" Belas";

		}else if(angka < 100){

			return terbilang(Math.floor(parseInt(angka)/10))+" Puluh "+terbilang(parseInt(angka)%10);

		}else if(angka < 200){

			return "Seratus "+terbilang(parseInt(angka)-100);

		}else if(angka < 1000){

			return terbilang(Math.floor(parseInt(angka)/100))+" Ratus "+terbilang(parseInt(angka)%100);

		}else if(angka < 2000){

			return "Seribu "+terbilang(parseInt(angka)-1000);

		}else if(angka < 1000000){

			return terbilang(Math.floor(parseInt(angka)/1000))+" Ribu "+terbilang(parseInt(angka)%1000);

		}else if(angka < 1000000000){

			return terbilang(Math.floor(parseInt(angka)/1000000))+" Juta "+terbilang(parseInt(angka)%1000000);

		}else if(angka < 1000000000000){

			return terbilang(Math.floor(parseInt(angka)/1000000000))+" Milyar "+terbilang(parseInt(angka)%1000000000);

		}else if(angka < 1000000000000000){

			return terbilang(Math.floor(parseInt(angka)/1000000000000))+" Trilyun "+terbilang(parseInt(angka)%1000000000000);

		}

	}


	function formatMoney(amount, decimalCount = 2, decimal = ".", thousands = ",") {
		try {
			decimalCount = Math.abs(decimalCount);
			decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

			const negativeSign = amount < 0 ? "-" : "";

			let i = parseInt(amount = Math.abs(Number(amount) || 0).toFixed(decimalCount)).toString();
			let j = (i.length > 3) ? i.length % 3 : 0;

			return negativeSign + (j ? i.substr(0, j) + thousands : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thousands) + (decimalCount ? decimal + Math.abs(amount - i).toFixed(decimalCount).slice(2) : "");
		} catch (e) {
			console.log(e)
		}
	}


	function modal_sum_total_kwt(){
		
		var input_kwt = document.getElementsByName("mdl_cek_kwt");
		var total = 0;

	//    	
	for (var i = 0; i < input_kwt.length; i++) {
		if (input_kwt[i].checked) {				
			total += parseFloat(input_kwt[i].value);

		}
		type: "POST";					
	}

	document.getElementsByName("val_kwt")[0].value = total;
	document.getElementsByName("val_kwt1")[0].value = formatMoney(total);

}

function add_data_kwitansi() { 

	let no_kwt   = $('[name="kwt_number"]').val();
	let ttl          = $('[name="total"]').val();
	if (ttl == "") {
		alert("Please Add Data Invoice!");
		$("#total").focus();	
		return false;
	} 
	
	$no_kwt = $('[name="kwt_number"]').val()	

	//
	$('[name="kwt_no"]').val($no_kwt);


	$('#modal-simpan-kwt').modal('show');	

}

function duplicate_data_kwt(){ 
	
	//Tambah Data Potongan Invoice
	var total       = $('[name="val_kwt"]').val();

	var pch=total.split(".");

	var hsldec="";

	if(pch.length>1){

		for(i=0;i<pch.length;i++){

			if(i==pch.length-1){

				hsldec += terbilang(pch[i]);

			}else{

				hsldec += terbilang(pch[i]) + " koma ";

			}

		}

	}else{

		hsldec=terbilang(total);

	}

	$("#out").html(hsldec);

	$('[name="total"]').val(total)
	$('[name="total1"]').val(formatMoney(total));
	$('[name="terbilang"]').val(hsldec + 'Rupiah');


	//Hapus Temporary Table Detail SJ
	//Simpan Table SJ Temp
	delete_kwt_detail_temporary();	
	simpan_kwt_detail_temporary();	

}

function delete_kwt_detail_temporary() { 

	$.ajax({						
		url: "delete_kwt_detail_temporary/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});
	
}

function simpan_kwt_detail_temporary() {
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			$("#table-inv-kwt input[name='mdl_cek_kwt']:checked").each(function () {
				var rows = $(this).closest("tr")[0];

				// $(this).closest('tr').find("input[name='mdl_disc']").each(function() {				
				// var mdl_disc = this.value	
				
				// $(this).closest('tr').find("input[name='cek_tgl']").each(function() {				
				// 	var tgl_sj = this.value	

				data.push({
					"no_invoice": rows.cells[0].innerHTML,
					"invoice_date": rows.cells[1].innerHTML,
					"customer": rows.cells[2].innerHTML,
					"shipp": rows.cells[3].innerHTML,
					"doc_type": rows.cells[4].innerHTML,
					"doc_number": rows.cells[5].innerHTML,
					"type": rows.cells[6].innerHTML,
					"amount": rows.cells[7].innerHTML,
					"sumber": rows.getAttribute('data-sumber') || 'INV',
				})

			  // });

		   //  });

		});

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_kwt_detail_temporary/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SJ Temporary
					load_kwt_detail_temporary();                   		
					$('#modal-add-so').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}


function load_kwt_detail_temporary() { 	

	$('#table-inv-kwt tbody tr').remove();
	$.ajax({		
		url: "load_kwt_detail_temporary/",							
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr data-sumber="' + (item.sumber === 'DN' ? 'DN' : 'INV') + '">';
				trHTML += '<td>' + item.no_invoice + "</td>";
				trHTML += '<td>' + item.invoice_date + "</td>";
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.shipp + "</td>";
				trHTML += '<td>' + item.doc_type + "</td>";
				trHTML += '<td>' + item.doc_number + "</td>";
				trHTML += '<td>' + item.type + "</td>";
				trHTML += '<td><input type="text" value="'+ item.tipestyle +'" class="form-control" id="stylein" name="stylein" style="width: 100%; text-align: center;"  autocomplete="off"></td>';
						// trHTML += '<td>' + item.styleno +' '+ item.color + "</td>";		
						// trHTML += '<td><input type="checkbox" name="cek_pilih_sj" id="cek_pilih_sj" class="flat" checked></td>';												
						trHTML += '</tr>';
					});
			$('#tabelkwt').append(trHTML);						
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});  	  

}

function save_kwitansi() {

	simpan_kwt_detail();
	update_status_kwt_inv();
	update_status_kwt_inv2();
	update_status_kwt_dn();
	simpankwitansi();
	//	
	$('#modal-simpan-kwt').modal('hide');
	
}

function simpan_kwt_detail() 
{ 	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			var table = document.getElementById("tabelkwt");
			for (var i = 1; i < (table.rows.length); i++) {

				var style = document.getElementById("tabelkwt").rows[i].cells[7].children[0].value;
				
				data.push({
					"no_kwitansi": $('#kwt_number').val(),
					"no_invoice": table.rows[i].cells[0].innerHTML,
					"invoice_date": table.rows[i].cells[1].innerHTML,
					"customer": table.rows[i].cells[2].innerHTML,
					"shipp": table.rows[i].cells[3].innerHTML,
					"doc_type":table.rows[i].cells[4].innerHTML,
					"doc_number": table.rows[i].cells[5].innerHTML,
					"type": table.rows[i].cells[6].innerHTML,
					"style": style,
					// INV / DN - dipakai layar & cetakan untuk tahu baris ini
					// invoice atau debit note.
					"sumber": table.rows[i].getAttribute('data-sumber') || 'INV',

				})
			}

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_kwt_detail/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});  

}

function update_status_kwt_inv() { 

	var table = document.getElementById("tabelkwt");
	for (var i = 1; i < (table.rows.length); i++) {	
				//   
				var no_invoice = table.rows[i].cells[0].innerHTML
				var no_kwt = $('[name="kwt_number"]').val()
                //
                var formData = {
                	"no_invoice": no_invoice,
                	"no_kwt": no_kwt,			
                };
				//
				$.ajax({						
					url: "update_status_kwt_inv/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Bppb'
						} else {
							msg = 'Error Update Bppb'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Bppb' + jqXHR.text
					}
				});   	
				//					
			}				
		}

		function update_status_kwt_inv2() { 

			var table = document.getElementById("tabelkwt");
			for (var i = 1; i < (table.rows.length); i++) {	
				//   
				var no_invoice = table.rows[i].cells[0].innerHTML
				var no_kwt = $('[name="kwt_number"]').val()
                //
                var formData = {
                	"no_invoice": no_invoice,
                	"no_kwt": no_kwt,			
                };
				//
				$.ajax({						
					url: "update_status_kwt_inv2/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Bppb'
						} else {
							msg = 'Error Update Bppb'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Bppb' + jqXHR.text
					}
				});   	
				//					
			}				
		}

		// Baris Debit Note ditandai sudah masuk kwitansi (tbl_debitnote_h.no_kwt),
		// supaya tidak bisa ditarik lagi di kwitansi berikutnya - sama seperti
		// invoice. Baris invoice dilewati, itu urusan update_status_kwt_inv.
		function update_status_kwt_dn() {

			var table = document.getElementById("tabelkwt");
			for (var i = 1; i < (table.rows.length); i++) {
				if ((table.rows[i].getAttribute('data-sumber') || 'INV') !== 'DN') { continue; }

				$.ajax({
					url: "update_status_kwt_dn/",
					type: "POST",
					data: {
						"no_dn": table.rows[i].cells[0].innerHTML,
						"no_kwt": $('[name="kwt_number"]').val()
					},
					dataType: "JSON"
				});
			}
		}

		function cari_kwitansi() {

			$('#table-kwitansi tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var customer = $('#customer').val();
		console.log(to, from);

		$.ajax({
			url: "cari_kwitansi/" + from + "/" + to + "/" + customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					if(item.status == 'POST' ){				
						trHTML += '<tr>';					
						trHTML += '<td onclick="view_kwt(\'' + item.id + '\',\'' + item.no_kwt + '\')">' + item.no_kwt + "</td>";
						trHTML += '<td>' + item.tgl_kwt + "</td>";	
						trHTML += '<td>' + item.supp + "</td>";
						trHTML += '<td>' + item.curr +' '+ item.total + "</td>";
						trHTML += '<td>' + item.bilang + "</td>";
						trHTML += '<td>' + item.status + "</td>";	
						trHTML += '<td><button type="button" class="btn btn-sm btn-primary swalDefaultError" href="javascript:void(0)" onclick="getType3(\'' + item.supp + '\',\'' + item.no_kwt + '\',\'' + item.total + '\',\'' + item.bilang + '\')">Update</button> ' + '' 
						+ ' <button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="print_kwitansi(' + item.id + ')"><i class="fa fa-print"></i> Print</button> ' + ''
						+ ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="cancel_kwt(\'' + item.no_kwt + '\', \'' + item.status + '\')">Cancel</button></td> </td>';

						trHTML += '</tr>';
					}else{
						trHTML += '<tr>';					
						trHTML += '<td onclick="view_kwt(\'' + item.id + '\',\'' + item.no_kwt + '\')">' + item.no_kwt + "</td>";
						trHTML += '<td>' + item.tgl_kwt + "</td>";	
						trHTML += '<td>' + item.supp + "</td>";
						trHTML += '<td>' + item.curr +' '+ item.total + "</td>";
						trHTML += '<td>' + item.bilang + "</td>";
						trHTML += '<td>' + item.status + "</td>";
						trHTML += '<td style="text-align: center;"><i><b>Canceled</b></i></td>';

						trHTML += '</tr>';
					}
				});

				$('#table-kwitansi').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}

	function cancel_kwt(no_kwt, status){ 

		let status_inv  = status;		

		$('#txt_cancel_book').val(no_kwt);
		$('#id_kwitansi').val(no_kwt);
	// $('#id_bppb').val(shipp_number);
	$('#modal-cancel-kwt').modal('show');  

}

/**
 * Pemberitahuan singkat dengan gaya aplikasi.
 *
 * Menggantikan alert() bawaan browser: tampilannya ikut skin dan tidak
 * membekukan halaman. Dipakai layar Alokasi; layar lain boleh ikut.
 *
 * @param {string} teks  isi pesannya
 * @param {string} [judul]  judulnya - bawaannya 'Information'
 * @param {string} [ikon]   'info' | 'warning' | 'error' | 'success'
 */
/**
 * Buka / tutup rincian ringkasan Alokasi.
 *
 * Yang selalu kelihatan cuma sisanya; nilai bank & yang sudah
 * dialokasikan dibuka sendiri - sama seperti rincian di layar Invoice.
 */
/**
 * Perbarui angka di kartu Summary Alokasi.
 *
 * Nilai mentahnya tetap di isian tersembunyi - itu yang dibaca waktu Save.
 * Yang dipajang diberi pemisah ribuan supaya angka ratusan juta masih
 * terbaca sekilas.
 */
function alo_perbarui_ringkasan() {
	var angka = function (v) {
		var n = parseFloat(String(v === undefined || v === null ? '' : v).replace(/,/g, ''));
		return isNaN(n) ? 0 : n;
	};
	var rapi = function (n) {
		return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	};
	var isi = function (id, nilai) {
		var el = document.getElementById(id);
		if (el) { el.value = rapi(nilai); }
	};
	// Bank Amount = uang yang masuk; sumbernya nilai pembayaran di kartu atas.
	isi('alo_bank_amount', angka($('[name="am_awal"]').val()));
	isi('total_alokasi_show', angka($('[name="total_alokasi"]').val()));
	isi('out_alok_show', angka($('[name="out_alok"]').val()));
}

function alo_toggle_rincian() {
	var kotak = document.getElementById('alo-rincian');
	var tombol = document.getElementById('alo-rincian-toggle');
	if (!kotak) { return; }
	var sembunyi = kotak.classList.toggle('is-sembunyi');
	if (tombol) {
		tombol.classList.toggle('is-buka', !sembunyi);
		var teks = tombol.querySelector('span');
		if (teks) { teks.textContent = sembunyi ? 'Show details' : 'Hide details'; }
	}
}

function nag_pesan(teks, judul, ikon) {
	// Tanpa SweetAlert (halaman yang tidak memuatnya) tetap ada kabar.
	if (typeof Swal === 'undefined') { alert(teks); return; }
	Swal.fire({
		icon: ikon || 'info',
		title: judul || 'Information',
		html: teks,
		confirmButtonText: 'OK',
		customClass: { popup: 'dn-swal' }
	});
}

function print_kwitansi(id) {

	//var id_bank = $('#bank').val(); 	
	//window.open("http://localhost/ar-nag/arnag/report_invoice/" + id + "/" );  
	//window.open("http://localhost/ar-nag/arnag/report_invoice2/" + id + "/" ); 
	//window.open("http://10.10.2.179/ar-nag/arnag/report_invoice3/" + id + "/" + id_bank + "/" );  	
	window.open(".../../report_kwitansi/" + id + "/" );  	

}

function getType3(supp, no_kwt, total, bilang) {
	

	$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	$.ajax({
		url: "getType3/" + no_kwt,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			
			$('[name="no_kwt"]').val(no_kwt);
			$('[name="amount"]').val(total);
			$('[name="terbilang"]').val(bilang);
			$('#update-kwt').modal('show'); // show bootstrap modal when complete loaded
			//
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

function view_kwt(id, kwt){ 
	
	var no_kwt  = id;

	$('#txt_view').val(kwt);
	// $('#id_kwitansi').val(no_kwt);
	// $('#id_bppb').val(shipp_number);
	cari_view_kwitansi(no_kwt);
	// $('#modal-view-kwt').modal('show');  

}

function cari_view_kwitansi(no_kwt) { 

	$('#table-view-kwt tbody tr').remove();	
		//Date range picker		

		$.ajax({		
			url: "cari_view_kwitansi/" + no_kwt + "/" ,					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 								
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.invoice_date + "</td>";	
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.style + "</td>";
					trHTML += '<td><button type="button" class="btn btn-sm btn-primary swalDefaultError" href="javascript:void(0)" onclick="getType4(\'' + item.id_detail + '\',\'' + item.no_invoice + '\',\'' + item.style + '\')">Update</button> ';
					trHTML += '</tr>';
				// trHTML += '<td>' + item.curr +' '+ item.total + "</td>";

			});


				$('#table-view-kwt').append(trHTML);	
				$('#modal-view-kwt').modal('show');			

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}

//ubah september
function get_alamat(kode){
// alert(kode);
$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	$.ajax({
		url: "get_alamat/" + kode,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			$('[name="alamat"]').val(data.alamat);
			$('[name="nama_supp"]').val(data.Supplier);
			// $('[name="terbilang"]').val(bilang);
			// $('#update-kwt').modal('show'); // show bootstrap modal when complete loaded
			//
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			console.log(jqXHR);
			Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load the consignee address.' });
		}
	});
}




//ubah september
function ubahnomor_alo(kode){
// alert(kode);
$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	// alert(kode);
	$.ajax({
		url: "ubahnomor_alo/" + kode,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			
			$('[name="alk_number"]').val(data.nomor);
			// $('[name="amount"]').val(total);
			// $('[name="terbilang"]').val(bilang);
			// $('#update-kwt').modal('show'); // show bootstrap modal when complete loaded
			//
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			nag_pesan('The allocation number could not be loaded. Please try again.', 'Load failed', 'error');
		}
	});
}

//ubah september
function ubahnomor_kwt(kode){
// alert(kode);
$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	// alert(kode);
	$.ajax({
		url: "ubahnomor_kwt/" + kode,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			
			$('[name="kwt_number"]').val(data.nomor);
			// $('[name="amount"]').val(total);
			// $('[name="terbilang"]').val(bilang);
			// $('#update-kwt').modal('show'); // show bootstrap modal when complete loaded
			//
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}


function getType4(id, no_inv, style) {
	

	$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	$.ajax({
		url: "getType3/" + id,
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			
			$('[name="id"]').val(id);
			$('[name="no_inv"]').val(no_inv);
			$('[name="style"]').val(style);
			$('#update-inv-style').modal('show'); // show bootstrap modal when complete loaded
			//
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}


async function update_style2(){
	await update_style();
	console.log("hasil");
	update_style3();
}

function update_style3() {
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg = ''
			var no_kwt  	= $('[name="txt_view"]').val();

			$('#update-inv-style').modal('hide');
			cari_view_kwitansi(no_kwt);

			resolve({
				msg: msg,
			});

		}, 2000);
	});
	
}


function update_style() { 

	// return new Promise(resolve => {		
	// 	setTimeout(() => {
	// 		var msg

	var id  	= $('[name="id"]').val()
	var no_inv  = $('[name="no_inv"]').val()
	var style  	= $('[name="style"]').val()
	//
	var formData = {
		"id"	: id,
		"no_inv": no_inv,
		"style"	: style,							
	};
	
	$.ajax({						
		url: "update_style/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = ''
			} else {
				msg = ''
			}

			$('#update-inv-style').modal('hide');
			// cari_view_kwitansi();                   		
		},
		error: function (jqXHR, textStatus, errorThrown) {
			//alert('Error Update Book Invoice ' + jqXHR.text)
		}
	});

	// resolve({
	// 			msg: msg,
	// 		});

	// 	}, 2000);
	// });

}

function modal_input_price(){ 
	var table = document.getElementById("table-sj");
	var tota = 0;
	var totall = 0;
	for (var i = 1; i < (table.rows.length); i++) {

		var qty = document.getElementById("table-sj").rows[i].cells[13].children[0].value;
		var price = document.getElementById("table-sj").rows[i].cells[14].children[0].value;
		var dis = $('[name="diskon"]').val();
		tota += parseFloat(qty * price);
		totall = parseFloat(tota - dis);

		document.getElementById("table-sj").rows[i].cells[16].children[0].value = (qty * price).toFixed(2);
		document.getElementsByName("total_h")[0].value = tota.toFixed(2);
		document.getElementsByName("amount")[0].value = tota.toFixed(2);
		document.getElementsByName("amount_h")[0].value =formatMoney(tota.toFixed(2));
		document.getElementsByName("twot")[0].value = totall.toFixed(2);
		document.getElementsByName("grandtotal")[0].value = totall.toFixed(2);

	}
}

function modal_input_disk(){ 
	var table = document.getElementById("table-sj");
	var tota = $('[name="total_h"]').val(); 
	var diskon = 0;
	var tota_l = 0;
	for (var i = 1; i < (table.rows.length); i++) {

		var disk = document.getElementById("table-sj").rows[i].cells[15].children[0].value;
		var total = document.getElementById("table-sj").rows[i].cells[16].children[0].value;
		diskon += parseFloat(disk * total / 100);
		tota_l = tota - diskon;


		document.getElementsByName("diskon")[0].value = diskon.toFixed(2);
		document.getElementsByName("twot")[0].value = tota_l.toFixed(2);
		document.getElementsByName("grandtotal")[0].value = tota_l.toFixed(2);
		document.getElementsByName("amount")[0].value = tota_l.toFixed(2);
		document.getElementsByName("amount_h")[0].value =formatMoney(tota_l.toFixed(2));

	}
}

function modal_input_disk(){ 
	var table = document.getElementById("table-sj");
	var tota = $('[name="total_h"]').val(); 
	var diskon = 0;
	var tota_l = 0;
	for (var i = 1; i < (table.rows.length); i++) {

		var disk = document.getElementById("table-sj").rows[i].cells[15].children[0].value;
		var total = document.getElementById("table-sj").rows[i].cells[16].children[0].value;
		diskon += parseFloat(disk * total / 100);
		tota_l = tota - diskon;


		document.getElementsByName("diskon")[0].value = diskon.toFixed(2);
		document.getElementsByName("twot")[0].value = tota_l.toFixed(2);
		document.getElementsByName("grandtotal")[0].value = tota_l.toFixed(2);
		document.getElementsByName("amount")[0].value = tota_l.toFixed(2);
		document.getElementsByName("amount_h")[0].value =formatMoney(tota_l.toFixed(2));

	}
}

function modal_inputdp(){ 
	var total = $('[name="total_h"]').val();
	var discount = $('[name="diskon"]').val();
	var dp = $('[name="dp"]').val(); 
	document.getElementsByName("twot")[0].value = (total - discount - dp).toFixed(2);
	document.getElementsByName("grandtotal")[0].value = (total - discount - dp).toFixed(2);
	document.getElementsByName("amount")[0].value = (total - discount - dp).toFixed(2);
	document.getElementsByName("amount_h")[0].value =formatMoney((total - discount - dp).toFixed(2));
}

function modal_inputretur() { 
	var total = $('[name="total_h"]').val();
	var discount = $('[name="diskon"]').val();
	var dp = $('[name="dp"]').val();  
	var retur = $('[name="return"]').val(); 
	document.getElementsByName("grandtotal")[0].value = (total- discount-dp-retur).toFixed(2);
	document.getElementsByName("twot")[0].value = (total- discount-dp-retur).toFixed(2);
	document.getElementsByName("amount")[0].value = (total- discount-dp-retur).toFixed(2);
	document.getElementsByName("amount_h")[0].value =formatMoney((total- discount-dp-retur).toFixed(2));
}

function modal_inputvat(){ 

	var vat = 0.12; 
    //
    if ($('[name="checkvat"]').is(':checked')) {			
    	var total = $('[name="total_h"]').val();
    	var discount = $('[name="diskon"]').val();
    	var dp = $('[name="dp"]').val();  
    	var retur = $('[name="return"]').val(); 	
    	var twot = (total- discount-dp-retur).toFixed(2) * vat;
    	document.getElementsByName("vat")[0].value = (twot).toFixed(2);
			//document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-twot).toFixed(2);	
			document.getElementsByName("grandtotal")[0].value = (total- discount-dp-retur+twot).toFixed(2);	
			document.getElementsByName("amount")[0].value = (total- discount-dp-retur +twot).toFixed(2);
			document.getElementsByName("amount_h")[0].value =formatMoney((total- discount-dp-retur +twot).toFixed(2));
		} else { 		
			var total = $('[name="total_h"]').val();
			var discount = $('[name="diskon"]').val();
			var dp = $('[name="dp"]').val();  
			var retur = $('[name="return"]').val();
			document.getElementsByName("vat")[0].value = "0.00";
			document.getElementsByName("grandtotal")[0].value = (total- discount-dp-retur).toFixed(2);
			document.getElementsByName("amount")[0].value = (total- discount-dp-retur).toFixed(2);
			document.getElementsByName("amount_h")[0].value =formatMoney((total- discount-dp-retur).toFixed(2));
		}
	}

	function modal_inputvat_baru(){ 

		var vat = 0.11; 
    //
    if ($('[name="checkvat_baru"]').is(':checked')) {			
    	var total = $('[name="total_h"]').val();
    	var discount = $('[name="diskon"]').val();
    	var dp = $('[name="dp"]').val();  
    	var retur = $('[name="return"]').val(); 	
    	var twot = (total- discount-dp-retur).toFixed(2) * vat;
    	document.getElementsByName("vat")[0].value = (twot).toFixed(2);
			//document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-twot).toFixed(2);	
			document.getElementsByName("grandtotal")[0].value = (total- discount-dp-retur+twot).toFixed(2);	
			document.getElementsByName("amount")[0].value = (total- discount-dp-retur +twot).toFixed(2);
			document.getElementsByName("amount_h")[0].value =formatMoney((total- discount-dp-retur +twot).toFixed(2));
		} else { 		
			var total = $('[name="total_h"]').val();
			var discount = $('[name="diskon"]').val();
			var dp = $('[name="dp"]').val();  
			var retur = $('[name="return"]').val();
			document.getElementsByName("vat")[0].value = "0.00";
			document.getElementsByName("grandtotal")[0].value = (total- discount-dp-retur).toFixed(2);
			document.getElementsByName("amount")[0].value = (total- discount-dp-retur).toFixed(2);
			document.getElementsByName("amount_h")[0].value =formatMoney((total- discount-dp-retur).toFixed(2));
		}
	}


	function add_data_invoice_nb() { 

		getcoa2();
		getcoa_credit2();
		getcoa_dp2();
		getcoa_pot2();
		getcoa_ppn2();
		getrate2();
		getbuyer();  

		$no_invoice = $('[name="inv_num"]').val()	
		$id_inv     = $('[name="id_num"]').val()	
	// $pph     = $('[name="pph"]').val()
	//
	$('[name="no_inv_post"]').val($no_invoice);
	$('[name="id_num_post"]').val($id_inv);
	// $('[name="pph_post"]').val($pph);

	// $('#modal-simpan-invoice_nb').modal('show')	

}

function resolveAfter3Seconds() {
	return new Promise(resolve => {
		setTimeout(() => {

			$('#modal-simpan-invoice_nb').modal('show');
		}, 3000);
	});
}

async function asyncCall2() {
	add_data_invoice_nb();
	const result = await resolveAfter3Seconds();
	console.log(result);

}

function getbuyer() 
{	


	let id_cust 	 = $('[name="cust"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	var type 		 = type_so.toUpperCase();
	var kata1		 = "PENJUALAN";
	var kata2		 = "KE";
	var keter 		 = kata1 +' '+type +' '+kata2;


	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(id_cust);

	$.ajax({
		url: "getbuyer/" + id_cust + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="keterangan"]').val(data.Supplier);
			$('[name="buyer"]').val(keter +' '+ data.Supplier);
			// console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa2() 
{	

	let no_invoice   = $('[name="inv_num"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="cust"]').val();
	// let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="invoice_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="diskon"]').val();
	let curr		 = $('[name="inv_curr"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg);

	$.ajax({
		url: "getcoa2/" + type_so + "/" + shipp + "/" + cust_ctg + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_deb2"]').val(data.no_coa);
			$('[name="nama_coa_deb2"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_credit2() 
{	

	let no_invoice   = $('[name="inv_num"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="cust"]').val();
	// let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="invoice_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="diskon"]').val();
	let curr		 = $('[name="inv_curr"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg );

	$.ajax({
		url: "getcoa_credit2/" + type_so + "/" + shipp + "/" + cust_ctg + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_cre2"]').val(data.no_coa);
			$('[name="nama_coa_cre2"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_dp2() 
{	

	let no_invoice   = $('[name="inv_num"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="cust"]').val();
	// let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="invoice_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="diskon"]').val();
	let curr		 = $('[name="inv_curr"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg);

	$.ajax({
		url: "getcoa_dp2/" + type_so + "/" + shipp + "/" + cust_ctg + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_dp2"]').val(data.no_coa);
			$('[name="nama_coa_dp2"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_pot2() 
{	

	let no_invoice   = $('[name="inv_num"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="cust"]').val();
	// let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="invoice_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="diskon"]').val();
	let curr		 = $('[name="inv_curr"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg);

	$.ajax({
		url: "getcoa_pot2/" + type_so + "/" + shipp + "/" + cust_ctg + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_pot2"]').val(data.no_coa);
			$('[name="nama_coa_pot2"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getcoa_ppn2() 
{	

	let no_invoice   = $('[name="inv_num"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="cust"]').val();
	// let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="invoice_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="diskon"]').val();
	let curr		 = $('[name="inv_curr"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(type_so + ' ' + shipp + ' ' + cust_ctg);

	$.ajax({
		url: "getcoa_ppn2/" + type_so + "/" + shipp + "/" + cust_ctg + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_ppn2"]').val(data.no_coa);
			$('[name="nama_coa_ppn2"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}

//ubah desember
function getrate2() 
{	

	let inv_date 	 = $('[name="invoice_date"]').val();

	console.log(inv_date);

	$.ajax({
		url: "getrate/" + inv_date + "/",		
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="inv_rate"]').val(data.rate);
			console.log( data.rate );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});
}


//ubah desember
function save_invoice_nb() {

	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="diskon"]').val();
	let dp		 	 = $('[name="dp"]').val();
	
	simpan_invoice_nb();
	at_debit_inv2();
	if (diskon >= 1) {		
		at_pot_inv2();
	}
	if (dp >= 1) {		
		at_dp_inv2();
	}
	at_credit_inv2();
	if (vat >= 1) {		
		at_ppn_inv2();
	}
	simpan_invoice_nb_detail();
	simpan_invoice_nb_pot();	
	//	
	$('#modal-simpan-invoice_nb').modal('hide');
	
}

//ubah desember
function ganticurr_nb(curr){
	var curren = curr;
	document.getElementById("inv_curr").value = curren;

}

//ubah desember
function at_debit_inv2() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 		= $('[name="grandtotal"]').val();
	var buyer 	 		= $('[name="buyer"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	var profit_center 	= $('[name="profit_center_inm"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_num').val(),
		"tgl_journal": $('#invoice_date').val(),
		"type_journal": 'Invoice Manual',
		"supplier": $('#cust option:selected').text().trim(),
		"no_coa": $('#no_coa_deb2').val(),
		"nama_coa": $('#nama_coa_deb2').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": $('#grandtotal').val(),
		"credit": '0',
		"debit_idr":total_idr,			
		"credit_idr":'0',
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 	
		"profit_center": profit_center,								

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_debit_inv/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}

//ubah desember
function at_pot_inv2() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="diskon"]').val();
	var buyer 	 		= $('[name="buyer"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	var profit_center 	= $('[name="profit_center_inm"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_num').val(),
		"tgl_journal": $('#invoice_date').val(),
		"type_journal": 'Invoice Manual',
		"supplier": $('#cust option:selected').text().trim(),
		"no_coa": $('#no_coa_pot2').val(),
		"nama_coa": $('#nama_coa_pot2').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": $('#diskon').val(),
		"credit": '0',
		"debit_idr":total_idr,			
		"credit_idr":'0',
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 
		"profit_center": profit_center,									

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_pot_inv/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


//ubah desember
function at_dp_inv2() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="dp"]').val();
	var buyer 	 		= $('[name="buyer"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	var profit_center 	= $('[name="profit_center_inm"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_num').val(),
		"tgl_journal": $('#invoice_date').val(),
		"type_journal": 'Invoice Manual',
		"supplier": $('#cust option:selected').text().trim(),
		"no_coa": $('#no_coa_dp2').val(),
		"nama_coa": $('#nama_coa_dp2').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": $('#dp').val(),
		"credit": '0',
		"debit_idr":total_idr,			
		"credit_idr":'0',
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 
		"profit_center": profit_center,									

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_dp_inv/",		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}

//ubah desember
function at_credit_inv2() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 		= $('[name="total_h"]').val();
	var buyer 	 		= $('[name="buyer"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	var profit_center 	= $('[name="profit_center_inm"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_num').val(),
		"tgl_journal": $('#invoice_date').val(),
		"type_journal": 'Invoice Manual',
		"supplier": $('#cust option:selected').text().trim(),
		"no_coa": $('#no_coa_cre2').val(),
		"nama_coa": $('#nama_coa_cre2').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": '0',
		"credit": $('#total_h').val(),
		"debit_idr":'0',			
		"credit_idr":total_idr,
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '', 	
		"profit_center": profit_center,								

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_credit_inv/" ,		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


//ubah desember
function at_ppn_inv2() { 
	

	var data = [];
	var cust_ctg = '';
	var rate = 0;
	var total_idr = 0;

	var id_cust 	 	= $('[name="cust"]').val();
	var inv_rate 	 	= $('[name="inv_rate"]').val();
	var inv_curr 	 	= $('[name="inv_curr"]').val();
	var total 	 	= $('[name="vat"]').val();
	var buyer 	 		= $('[name="buyer"]').val();
	var keterangan 	 	= $('[name="keterangan"]').val();
	var profit_center 	= $('[name="profit_center_inm"]').val();
	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (inv_curr == 'IDR') {
		rate = 1;
		total_idr = total * rate;
	}else{
		rate = inv_rate;
		total_idr = total * rate;
	}

	data.push({		
		"no_journal": $('#inv_num').val(),
		"tgl_journal": $('#invoice_date').val(),
		"type_journal": 'Invoice Manual',
		"supplier": $('#cust option:selected').text().trim(),
		"no_coa": $('#no_coa_ppn2').val(),
		"nama_coa": $('#nama_coa_ppn2').val(),		
		"no_costcenter":'-',
		"nama_costcenter": '-',
		"reff_doc": '-',
		"reff_date": '',
		"buyer": buyer,
		"no_ws": '',
		"curr": $('#inv_curr').val(),
		"rate": rate,
		"debit": '0',
		"credit": $('#vat').val(),
		"debit_idr":'0',			
		"credit_idr":total_idr,
		"status": 'POST',
		"keterangan": keterangan,
		"create_by": '',
		"create_date": '',
		"approve_by":'',	
		"approve_date": '',					
		"cancel_by":'',
		"cancel_date": '',
		"profit_center": profit_center, 									

	})		

	var formData = {
		'data_table': data
	}

	console.log(formData);
	
	$.ajax({						
		url: "at_ppn_inv/" ,		
		type: "POST",	
		data: formData,			
		dataType: "JSON",
		success: function (data) {		

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Update Invoice Header'
			} else {
				msg = 'Error Update Invoice Header'
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Update Invoice Header' + jqXHR.text
		}
	});

}


//ubah desember
function simpan_invoice_nb() { 

	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var no_inv 			= $('#inv_num').val();
            var inv_date        = $('#invoice_date').val();
            var customer        = $('#cust').val();
            var top_type        = $('#top').val();
            var top           	= $('#top_time').val();
            var shipp           = $('#shipp').val();
            var doc_type        = $('#doc_type').val();
            var doc_number     	= $('#doc_number').val();
            var type           	= $('#type').val();
            var amount          = $('#amount').val();
            var bank            = $('#id_bank').val();
            var pph     		= $('#pph').val();
            var id_pph     		= $('#id_pph').val();
            var type_so     	= $('#type_so').val();
            var status      	= "POST";
            var create_date		= $('#date_inv').val();
            var no_coa     		= $('#no_coa_deb2').val();
            var nama_coa     	= $('#nama_coa_deb2').val();
            var profit_center 			= $('#profit_center_inm').val();
			//			
			data.push({		
				"no_inv": no_inv,
				"inv_date": inv_date,
				"customer": customer,	
				"top_type": top_type,					
				"top": top,
				"shipp": shipp,
				"doc_type": doc_type,	
				"doc_number": doc_number,	
				"type": type,
				"amount": amount,
				"bank": bank,
				"pph": pph,
				"id_pph": id_pph,
				"type_so" : type_so,
				"status": status,
				"create_date": create_date,
				"no_coa": no_coa,
				"nama_coa": nama_coa,
				"profit_center": profit_center,															
			})	
			
			var fdata = {
				'data_table': data,
				"no_inv": no_inv
			}
			$.ajax({				
				url: "simpan_invoice_nb/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					// Delete Table Invoice Detail Temporary
					// delete_invoice_detail_temporary();
					// // Print Preview Invoice
					// let id_invoice = $('[name="id_num"]').val();
					// print_invoice_nb(id_invoice);
                    // Reload Page
                    window.location.href = window.location.href;

                },
                error: function (jqXHR, textStatus, errorThrown) {
                	msg = 'Error Input Detail' + jqXHR.text
                }
            });
			resolve({
				msg: msg,
			});

		}, 100);
	});

}


function cari_invoice_nb() {

	$('#table-invoice-nb tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var id_customer = $('#customer').val();

		$.ajax({
			url: "cari_invoice_nb/" + from + "/" + to + "/" + id_customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					if(item.status == 'POST' ){				
						trHTML += '<tr>';					
						trHTML += '<td>' + item.no_invoice + "</td>";
						trHTML += '<td>' + item.customer + "</td>";	
						trHTML += '<td>' + item.shipp + "</td>";
						trHTML += '<td>' + item.doc_type + "</td>";
						trHTML += '<td>' + item.doc_number + "</td>";
						trHTML += '<td>' + item.inv_date + "</td>";
						trHTML += '<td>' + item.tgl_inv + "</td>";	
						trHTML += '<td>' + item.type + "</td>";	
						trHTML += '<td>' + item.status + "</td>";
						trHTML += '<td align="right">' + item.amount + "</td>";
						trHTML += '<td><button id="inv_detail" name="inv_detail" type="button" class="btn btn-info btn-sm" onclick="cari_inv_detail_nb(' + item.id + ')" >Cek Detail</button> ' + '' 
						+ ' <button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="print_invoice_nb(' + item.id + ')"><i class="fa fa-print"></i> Print</button> ' + ''
						+ '<button id="export_to_excel_invoice_nb" name="export_to_excel_invoice_nb" type="button" class="btn btn-primary btn-sm" onclick="export_to_excel_invoice_nb(' + item.id + ')"><i class="fa fa-download"></i> Export To Xls</button> ' + ''				
						+ ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="cancel_invoice_nb(\'' + item.id + '\',\'' + item.no_invoice + '\',\'' + item.status + '\')">Cancel</button></td> </td>';

						trHTML += '</tr>';
					}else{
						trHTML += '<tr>';					
						trHTML += '<td>' + item.no_invoice + "</td>";
						trHTML += '<td>' + item.customer + "</td>";	
						trHTML += '<td>' + item.shipp + "</td>";
						trHTML += '<td>' + item.doc_type + "</td>";
						trHTML += '<td>' + item.doc_number + "</td>";
						trHTML += '<td>' + item.inv_date + "</td>";
						trHTML += '<td>' + item.tgl_inv + "</td>";	
						trHTML += '<td>' + item.type + "</td>";	
						trHTML += '<td>' + item.status + "</td>";
						trHTML += '<td align="right">' + item.amount + "</td>";
						trHTML += '<td><button id="inv_detail" name="inv_detail" type="button" class="btn btn-info btn-sm" onclick="cari_inv_detail_nb(' + item.id + ')" >Cek Detail</button> ' + '' 
						+ ' <button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="print_invoice_nb(' + item.id + ')"><i class="fa fa-print"></i> Print</button> ' + ''
						+ '<button id="export_to_excel_invoice_nb" name="export_to_excel_invoice_nb" type="button" class="btn btn-primary btn-sm" onclick="export_to_excel_invoice_nb(' + item.id + ')"><i class="fa fa-download"></i> Export To Xls</button> </td>';

						trHTML += '</tr>';
					}
				});

				$('#table-invoice-nb').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}

	function cari_inv_detail_nb(id_inv) { 

		$('#table-inv-detail-nb tbody tr').remove();		
		$('#modal-inv-detail-nb').modal('show');
		$.ajax({		
			url: "cari_inv_detail_nb/" + id_inv + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 			
					trHTML += '<tr>';										
					trHTML += '<td>' + item.so_number + "</td>";
					trHTML += '<td>' + item.bppb_Number + "</td>";	
					trHTML += '<td>' + item.shipp_number + "</td>";
					trHTML += '<td>' + item.ws + "</td>";
					trHTML += '<td>' + item.styleno + "</td>";
					trHTML += '<td>' + item.product_group + "</td>";
					trHTML += '<td>' + item.product_item + "</td>";
					trHTML += '<td>' + item.color + "</td>";
					trHTML += '<td>' + item.size + "</td>";
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td>' + item.uom + "</td>";
					trHTML += '<td>' + item.qty + "</td>";
					trHTML += '<td>' + item.unit_price + "</td>";	
					trHTML += '<td>' + item.disc + "</td>";				
					trHTML += '<td align="right">' + item.total_price + "</td>";				
					trHTML += '</tr>';
                //
                $('#inv_number_list-nb').val(item.no_invoice)
				//				
			});

				$('#table-inv-detail-nb').append(trHTML);

				cari_inv_nb_pot(id_inv);						

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}


	function export_to_excel_invoice_nb($id) { 			
		window.open(".../../export_excel_invoice_nb/" + $id + "/");  
	}

	function cancel_invoice_nb(id, no_invoice, status){ 

		let status_inv  = status;		

		$('#txt_cancel_book').val(no_invoice);
		$('#id_book_inv').val(no_invoice);
		$('#modal-cancel-inv-nb').modal('show');  

	}

	function export_list_invoice_nb() {
		var id_customer = $('#customer').val();
		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		window.open(".../../export_excel_list_invoice_nb/" + from + "/" + to + "/" + "/" + id_customer + "/" );
	}


	function simpan_invoice_nb_pot() { 

		return new Promise(resolve => {		
			setTimeout(() => {
				var msg
				var data = [];		
            //
            var no_inv 					= $('#inv_num').val();
            var total           = $('#total_h').val();
            var diskon        	= $('#diskon').val();
            var dp              = $('#dp').val();
            var retur           = $('#return').val();
            var twot            = $('#twot').val();
            var vat             = $('#vat').val();
            var grand_total     = $('#grandtotal').val();
			//			
			data.push({		
				"no_inv": no_inv,
				"total": total,
				"diskon": diskon,	
				"dp": dp,					
				"retur": retur,
				"twot": twot,
				"vat": vat,	
				"grand_total": grand_total,																
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_nb_pot/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					// Delete Table Invoice Detail Temporary
					// delete_invoice_detail_temporary();
					// // Print Preview Invoice
					let id_invoice = $('[name="id_num_post"]').val();
					print_invoice_nb(id_invoice);
                    // Reload Page
                    window.location.href = window.location.href;

                },
                error: function (jqXHR, textStatus, errorThrown) {
                	msg = 'Error Input Detail' + jqXHR.text
                }
            });
			resolve({
				msg: msg,
			});

		}, 100);
		});

	}

	function print_invoice_nb(id) {

	//var id_bank = $('#bank').val(); 	
	//window.open("http://localhost/ar-nag/arnag/report_invoice/" + id + "/" );  
	//window.open("http://localhost/ar-nag/arnag/report_invoice2/" + id + "/" ); 
	//window.open("http://10.10.2.179/ar-nag/arnag/report_invoice3/" + id + "/" + id_bank + "/" );  	
	window.open(".../../report_invoice4/" + id + "/" );  	

}

function simpan_invoice_nb_detail() 
{ 	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			var table = document.getElementById("table-sj");
			for (var i = 1; i < (table.rows.length); i++) {

				var id_bppb = document.getElementById("table-sj").rows[i].cells[0].children[0].value;
				var no_so = document.getElementById("table-sj").rows[i].cells[1].children[0].value;
				var no_bppb = document.getElementById("table-sj").rows[i].cells[2].children[0].value;
				var sj_date = document.getElementById("table-sj").rows[i].cells[3].children[0].value;
				var no_shipp = document.getElementById("table-sj").rows[i].cells[4].children[0].value;
				var no_ws = document.getElementById("table-sj").rows[i].cells[5].children[0].value;
				var no_style = document.getElementById("table-sj").rows[i].cells[6].children[0].value;
				var prod_grup = document.getElementById("table-sj").rows[i].cells[7].children[0].value;
				var prod_item  = document.getElementById("table-sj").rows[i].cells[8].children[0].value;
				var color = document.getElementById("table-sj").rows[i].cells[9].children[0].value;
				var size = document.getElementById("table-sj").rows[i].cells[10].children[0].value;
				var curr = document.getElementById("table-sj").rows[i].cells[11].children[0].value;
				var uom = document.getElementById("table-sj").rows[i].cells[12].children[0].value;
				var qty = document.getElementById("table-sj").rows[i].cells[13].children[0].value;
				var unit_price = document.getElementById("table-sj").rows[i].cells[14].children[0].value;
				var diskon = document.getElementById("table-sj").rows[i].cells[15].children[0].value;
				var total = document.getElementById("table-sj").rows[i].cells[16].children[0].value;
				var status      = "POST";
				
				data.push({		
					"no_inv": $('#inv_num').val(),
					"id_bppb": id_bppb,
					"no_so": no_so,	
					"no_bppb": no_bppb,					
					"sj_date":sj_date,
					"no_shipp": no_shipp,
					"no_ws": no_ws,
					"no_style": no_style,
					"prod_grup": prod_grup,
					"prod_item": prod_item,
					"color": color,
					"size": size,	
					"curr": curr,					
					"uom":uom,
					"qty": qty,
					"unit_price": unit_price,
					"diskon": diskon,
					"total": total,
					"status": status,								

				})		
			}

			var fdata = {
				'data_table': data
			}

			$.ajax({				
				url: "simpan_invoice_nb_detail/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});  

}

function input_rate(){ 
	var rat = $('[name="rate"]').val();
	document.getElementsByName("pl_rate")[0].value = formatMoney(rat);
}

function modal_input_amt(){ 
	var table = document.getElementById("table-sj");
	var tota = 0;
	var totall = 0;
	var price_h = 0;
	for (var i = 1; i < (table.rows.length); i++) {

		var price = document.getElementById("table-sj").rows[i].cells[7].children[0].value;
		if (price == '') {
			price_h = 0;
		}else{
			price_h = price;
		}
		tota += parseFloat(price_h);
	}

	// Dijumlah dulu SEMUA barisnya, termasuk baris yang baru ditambah lewat
	// Add Row, baru ringkasannya ditulis. Kalau ringkasannya dihitung di
	// tengah loop, Allocated-nya selalu tertinggal satu baris dari
	// Outstanding - angkanya jadi tidak nyambung satu sama lain.
	var outstan = parseFloat(String($('[name="am_awal"]').val()).replace(/,/g, ''));
	if (isNaN(outstan)) { outstan = 0; }
	totall = outstan - tota;

	document.getElementsByName("out_alok")[0].value = totall.toFixed(2);
	document.getElementsByName("total_alokasi")[0].value = tota.toFixed(2);
	// Versi tersembunyinya ikut, supaya tidak ada dua angka sisa yang beda.
	var sisaH = document.getElementsByName("out_alok_h")[0];
	if (sisaH) { sisaH.value = totall; }
	alo_perbarui_ringkasan();
}


// Field di satu baris tabel detail DN dicari lewat name, BUKAN posisi kolom:
// form create/edit_debitnote punya kolom Header 4-5 tambahan, jadi posisi
// Value/Rate/Amount beda dari susunan lama. Bisa input atau select (kolom
// Header bernama Supplier pakai select2).
// Kalau di satu baris ada beberapa field dengan name sama, diambil yang paling kiri.
function dn_row_input(row, name) {
	return row.querySelector('[name="' + name + '"]');
}

// Nilai kolom Header ke-`no` di baris create_debitnote, HANYA kalau judul
// Header itu = nama (tidak peduli huruf besar/kecil); selain itu kosong.
// Header yang switch-nya off namanya kosong, jadi otomatis tidak ikut.
function dn_nilai_header_jika(row, no, nama) {
	var judul = $.trim($('#txt_header' + no).val() || '').toLowerCase();
	var el = dn_row_input(row, 'inputan' + (no + 2));
	return (judul === nama && el) ? el.value : '';
}

//ubah september
function modal_input_amt_dn(){ 
	var table = document.getElementById("table-dn");
	var tota = 0;
	var totall = 0;
	var hasilkali = 0;
	var rate_idr = 1;
	for (var i = 1; i < (table.rows.length); i++) {

		var price = dn_row_input(table.rows[i], 'amt').value || 0;
		var rate = dn_row_input(table.rows[i], 'amt_rate').value;
		var curr1 = $('[name="curr1"]').val();
		var curr2 = $('[name="curr2"]').val();
		tota += parseFloat(price);
		if (curr1 == "IDR" && curr2 == 'USD') {
			totall += parseFloat(price / rate); 
			hasilkali = parseFloat(price / rate); 
		}else if (curr1 == "USD" && curr2 == 'IDR') {
			totall += parseFloat(price * rate); 
			hasilkali = parseFloat(price * rate); 
		}else if(curr1 == curr2){
			totall += parseFloat(price * 1); 
			hasilkali = parseFloat(price * 1); 
			dn_row_input(table.rows[i], 'amt_rate').value = rate_idr.toFixed(0);
		}

		document.getElementsByName("total_value")[0].value = formatMoney(tota.toFixed(2));
		document.getElementsByName("total_value_h")[0].value = tota.toFixed(2);
		document.getElementsByName("total_value_idr")[0].value = formatMoney(totall.toFixed(2));
		document.getElementsByName("total_value_idr_h")[0].value = totall.toFixed(2);
		dn_row_input(table.rows[i], 'inputan8').value = hasilkali.toFixed(2);
	// document.getElementById("table-dn").rows[i].cells[4].children[0].readonly = false;

}
}

//ubah september
function hitungRow(){ 
	var table = document.getElementById("table-dn");
	var tota = 0;
	var totall = 0;
	var hasilkali = 0;
	var rate_idr = 1;
	for (var i = 1; i < (table.rows.length); i++) {

		var price = dn_row_input(table.rows[i], 'amt').value || 0;
		var rate = dn_row_input(table.rows[i], 'amt_rate').value;
		var curr1 = $('[name="curr1"]').val();
		var curr2 = $('[name="curr2"]').val();
		tota += parseFloat(price);
		if (curr1 == "IDR" && curr2 == 'USD') {
			totall += parseFloat(price / rate); 
			hasilkali = parseFloat(price / rate); 
		}else if (curr1 == "USD" && curr2 == 'IDR') {
			totall += parseFloat(price * rate); 
			hasilkali = parseFloat(price * rate); 
		}else if(curr1 == curr2){
			totall += parseFloat(price * 1); 
			hasilkali = parseFloat(price * 1); 
			dn_row_input(table.rows[i], 'amt_rate').value = rate_idr.toFixed(0);
		}

		document.getElementsByName("total_value")[0].value = formatMoney(tota.toFixed(2));
		document.getElementsByName("total_value_h")[0].value = tota.toFixed(2);
		document.getElementsByName("total_value_idr")[0].value = formatMoney(totall.toFixed(2));
		document.getElementsByName("total_value_idr_h")[0].value = totall.toFixed(2);
		dn_row_input(table.rows[i], 'inputan8').value = hasilkali.toFixed(2);

	}
}
//ubah september
function modal_input_rate_dn(){ 
	var table = document.getElementById("table-dn");
	var tota = 0;
	var totall = 0;
	var hasilkali = 0;
	var rate_idr = 1;
	for (var i = 1; i < (table.rows.length); i++) {

		var price = dn_row_input(table.rows[i], 'amt').value || 0;
		var rate = dn_row_input(table.rows[i], 'amt_rate').value;
		var curr1 = $('[name="curr1"]').val();
		var curr2 = $('[name="curr2"]').val();
		tota += parseFloat(price);
		if (curr1 == "IDR" && curr2 == 'USD') {
			totall += parseFloat(price / rate); 
			hasilkali = parseFloat(price / rate); 
		}else if (curr1 == "USD" && curr2 == 'IDR') {
			totall += parseFloat(price * rate); 
			hasilkali = parseFloat(price * rate); 
		}else if(curr1 == curr2){
			totall += parseFloat(price * 1); 
			hasilkali = parseFloat(price * 1); 
			dn_row_input(table.rows[i], 'amt_rate').value = rate_idr.toFixed(0);
		}

		document.getElementsByName("total_value")[0].value = formatMoney(tota.toFixed(2));
		document.getElementsByName("total_value_h")[0].value = tota.toFixed(2);
		document.getElementsByName("total_value_idr")[0].value = formatMoney(totall.toFixed(2));
		document.getElementsByName("total_value_idr_h")[0].value = totall.toFixed(2);
		dn_row_input(table.rows[i], 'inputan8').value = hasilkali.toFixed(2);

	}
}

function input_awal(){ 
	var table = document.getElementById("table-sj");
	var tota = 0;
	var totall = 0;
	var cr = $('[name="currn"]').val();
	if (cr == 'USD') {
		var rate = $('[name="rate"]').val();
	}else{
		var rate = $('[name="rate_h"]').val();
	}
	var amt = $('[name="am_awal"]').val();
	for (var i = 1; i < (table.rows.length); i++) {

		var price = document.getElementById("table-sj").rows[i].cells[7].children[0].value;
		var outstan = $('[name="am_awal"]').val();
		tota += parseFloat(price);
		totall = parseFloat(outstan - tota);

		document.getElementsByName("out_alok")[0].value = totall.toFixed(2);
		alo_perbarui_ringkasan();

	}
	document.getElementsByName("am_akhir")[0].value = formatMoney(rate * amt);
	document.getElementsByName("pl_awal")[0].value = formatMoney(amt);
	document.getElementsByName("pl_akhir")[0].value = (rate * amt);
}


function add_id_() {

	$cust = $('[name="customer"]').val();
	$name_cust = $('[name="cust"]').val();

	var cr = $('[name="currn"]').val();
	var paywith = $('[name="pay_type"]').val();
	$pwith = paywith;

	if (cr == 'USD') {
		$rate = $('[name="rate"]').val();
	}else{
		$rate = $('[name="rate_h"]').val();
	}

	if (paywith == 'USD') {
		$alo = $('[name="am_awal"]').val();
	}else{
		$alo = $('[name="pl_akhir"]').val()
	}

	console.log(paywith);

	//
	$('[name="custmr"]').val($cust);
	$('[name="nama_custmr"]').val($name_cust);
	$('[name="rates"]').val($rate);
	$('[name="pwith"]').val($pwith);
	$('[name="val_alo"]').val($alo);
	$('[name="val_alo1"]').val(formatMoney($alo));
	$('[name="ost_alo"]').val(formatMoney($alo));
	//
	$('#tabelkwt tbody tr').remove();	
	//
	$('#so_number1').val("");
	//$('#id_sj').val("");
	//Clear Value : Total, Discount, Down Payment, Return, Total With Out Tax, VAT, Grand Total
	$('#total').val("");
	$('#total1').val("");
	$('#terbilang').val("");
	$('#val_kwt').val("");
	$('#val_kwt1').val("");
	// $('#vat').val("");
	// $('#grandtotal').val("");	
	//
	//
	delete_invoice_detail_alo();
	cari_data_inv();
	modal_clear_component();

}

function simpan_data_alokasi() { 

	let doc_num   = $('[name="doc_number"]').val();
	let bank      = $('[name="bank"]').val();
	let account   = $('[name="acc"]').val();
	let outstand   = $('[name="out_alok"]').val();
	if (doc_num == "") {
		nag_pesan("Document Number is required");
		$("#doc_number").focus();	
		return false;
	}
	
	$no_invoice = $('[name="alk_number"]').val()	

	$('[name="no_alokasi"]').val($no_invoice);
	if (outstand >= 0) {
		alo_konfirmasi_simpan();
	}else{
		nag_pesan("Outstanding Can't be minus");
	}

}

//ubah desember
function simpan_data_dn() { 

	// update_memo_det();

	var date   = $('[name="dn_date"]').val();
	var duedate   = $('[name="dn_duedate"]').val();
	let attn   = $('[name="txt_attn"]').val();
	let total   = $('[name="total_value_h"]').val();
	// alert(duedate);
	if (duedate < date) {
		Swal.fire({ icon: 'warning', title: 'Invalid Date', text: "Due Date can't be smaller than Debit Note Date" });
		$("#dn_duedate").focus();
		return false;
	}

	if (attn == "") {
		Swal.fire({ icon: 'warning', title: 'Attn Required', text: 'Attn is required' });
		$("#txt_attn").focus();
		return false;
	}

	if (total == 0 || total == '') {
		Swal.fire({ icon: 'warning', title: 'Invalid Amount', text: "Amount Can't be Zero" });
		return false;
	}

	getcoa3();
	// Konfirmasi lewat swal. Nomor DN sengaja tidak ditampilkan di sini: nomor
	// final dihitung ulang di server saat simpan (cegah bentrok 2 user create
	// bersamaan) dan baru muncul di info setelah tersimpan. create_debitnote
	// punya konfirmasi sendiri (ada info supporting document-nya).
	if (typeof dn_konfirmasi_simpan === 'function') {
		dn_konfirmasi_simpan(save_dn);
	} else {
		Swal.fire({
			icon: 'question',
			title: 'Save Debit Note?',
			text: 'The debit note number will be generated when it is saved.',
			showCancelButton: true,
			confirmButtonText: 'Save',
			cancelButtonText: 'Cancel',
			reverseButtons: true
		}).then(function (r) {
			if (r.isConfirmed) { save_dn(); }
		});
	}
}

//ubah desember
function getcoa3() 
{	

	// let no_invoice   = $('[name="inv_num"]').val();
	// let type_so   	 = $('[name="type_so"]').val();
	// let shipp 		 = $('[name="shipp"]').val();
	// let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="customer"]').val();
	// let grade 	 	 = $('[name="grade"]').val();
	// let inv_date 	 = $('[name="invoice_date"]').val();
	// let vat 		 = $('[name="vat"]').val();
	// let diskon 		 = $('[name="diskon"]').val();
	// let curr		 = $('[name="inv_curr"]').val();

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related';
	}else{
		cust_ctg = 'Third';
	}

	console.log(cust_ctg);

	$.ajax({
		url: "getcoa3/" + cust_ctg + "/",
		type: "GET",
		dataType: "JSON",
		success: function (data) {

			$('[name="no_coa_deb3"]').val(data.no_coa);
			$('[name="nama_coa_deb3"]').val(data.nama_coa);
			console.log( data.no_coa );

		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({ icon: 'error', title: 'Error', text: 'Error get data from ajax' });
		}
	});
}

function cari_data_invoic() { 

	$('#table-inv-alok tbody tr').remove();	
		//Date range picker
		$('input[name="cobacoba"]').daterangepicker({
			autoUpdateInput: false,
			locale: {
				cancelLabel: 'Clear'
			}
		});

		$('input[name="cobacoba"]').on('apply.daterangepicker', function (ev, picker) {
			dt_dari_invkwt = picker.startDate.format('YYYY-MM-DD');
			dt_sampai_invkwt = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
		});

		$('input[name="cobacoba"]').on('cancel.daterangepicker', function (ev, picker) {
			$(this).val('');
			dt_dari_invkwt   = "undefined";
			dt_sampai_invkwt = "undefined";
		});

		var id_customer = $('#custmr').val();
		var rate = $('#rates').val();
		var pwith = $('#pwith').val();

		console.log(dt_dari_invkwt + ' ' + dt_sampai_invkwt + ' ' + rate + ' ' + pwith);

		$.ajax({
			url: "cari_invoice_alo/" + dt_dari_invkwt + "/" + dt_sampai_invkwt + "/" + id_customer + "/" + rate + "/" + pwith + "/",
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var rateNum = parseFloat(rate) || 1;
				var trHTML = '';
				$.each(response, function (i, item) {
					// amount1 = native currency invoice (INI yang tersimpan ke tbl_alokasi_detail
					// lewat mdl_amo, jangan diubah). amountAlo = konversi amount1 ke currency
					// Payment With (pwith), cuma dipakai buat lacak sisa dana pembayaran
					// (Outstanding Amount Alokasi) di modal_get_amount() — beda invoice-curr vs
					// pwith artinya bayar lintas-currency, jadi perlu bagi/kali rate.
					var amt1 = parseFloat(item.amount1) || 0;
					var amountAlo = amt1;
					if (item.curr !== pwith) {
						if (item.curr === 'IDR' && pwith === 'USD') {
							amountAlo = amt1 / rateNum;
						} else if (item.curr === 'USD' && pwith === 'IDR') {
							amountAlo = amt1 * rateNum;
						}
					}

					trHTML += '<tr>';
					// Nomor PI NON SO bentuknya sama dengan nomor invoice biasa, jadi
					// jenisnya dipajang di sebelahnya. Baris lain tidak diberi apa-apa.
					// Nomornya disimpan apa adanya di input tersembunyi: yang dipajang
					// sudah bercampur penanda jenis PI, jadi tidak bisa dibaca dari
					// isi selnya lagi.
					trHTML += '<td><input type="hidden" name="mdl_no_ref" value="' + item.no_invoice + '">'
						// Jenis dokumennya ikut disimpan: nomornya saja tidak bisa
						// dipakai membedakan PI dari invoice - dua deret nomor yang
						// jalan sendiri-sendiri, sama-sama mulai 0001 tiap bulan.
						+ '<input type="hidden" name="mdl_jenis_ref" value="'
						+ (item.type_pi ? 'PI' : 'INVOICE') + '">'
						+ item.no_invoice
						+ (item.type_pi ? ' <span class="alo-tag-pi">' + item.type_pi + '</span>' : '')
						+ "</td>";
					trHTML += '<td>' + item.inv_date + "</td>";
					trHTML += '<td>' + item.duedate + "</td>";
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td style="display:none;">' + item.amount1 + "</td>";
					trHTML += '<td style="display:none;">' + item.amountrate + "</td>";
					trHTML += '<td>' + item.amount + "</td>";
					trHTML += '<td>' + item.amountrate1 + "</td>";
					trHTML += '<td><input type="text" min="0" class="form-control" id="mdl_amo" name="mdl_amo" style="width: 80%; text-align: right" oninput="modal_input_amo(value)" readonly autocomplete="off"></td>';
					trHTML += '<td><input type="checkbox" name="mdl_cek_kwt" id="mdl_cek_kwt" class="flat" data-amountalo="' + amountAlo + '" onclick="modal_sum_total_alo(value = ' +  item.amount1 + '); modal_get_amount(value = ' +  item.amount1 + ')"></td>';

					trHTML += '</tr>';
				});

				$('#table-inv-alok').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				nag_pesan('Error get data from ajax');
			}
		});	

	}

	function modal_sum_total_alo(){
		
		var input_kwt = document.getElementsByName("mdl_cek_kwt");
		var hanya_baca = document.getElementsByName("mdl_amo");	
		var total = 0;

	//    	
	for (var i = 0; i < input_kwt.length; i++) {
		for (var i = 0; i < hanya_baca.length;  i++){
			if (input_kwt[i].checked) {
				hanya_baca[i].readOnly = false;				
				total += parseFloat(input_kwt[i].value);

			}else {				
				hanya_baca[i].readOnly = true;
				hanya_baca[i].value = '';
				// modal_input_amo();

			}
			type: "POST";					
		}
	}

  	// document.getElementsByName("val_kwt")[0].value = total;
  	// document.getElementsByName("val_kwt1")[0].value = formatMoney(total);

  }

//ubah september -
function modal_get_amount(){


	var input_kwt = document.getElementsByName("mdl_cek_kwt");
	var totmdl_amo = document.getElementsByName("mdl_amo");
	var val_alo = $('#val_alo').val();	
	var total = 0;
	var totalas = 0;
	var ost = 0;

	//    	
    		// nag_pesan(totmdl_amo);
    		for (var i = 0; i < input_kwt.length; i++) {
    			if (input_kwt[i].checked) {
    				if(totmdl_amo[i].value == ''){
    					total = parseFloat(input_kwt[i].value);
    				}else{
    					total = parseFloat(totmdl_amo[i].value);
    				}
    				// Outstanding Amount Alokasi dilacak dalam currency Payment With, bukan
    				// currency invoice — pakai data-amountalo (hasil bagi/kali rate kalau
    				// currency invoice beda dari Payment With), bukan amount1 (native) mentah.
    				var amountAlo = parseFloat($(input_kwt[i]).data('amountalo'));
    				totalas += isNaN(amountAlo) ? parseFloat(input_kwt[i].value) : amountAlo;

    				document.getElementsByName("mdl_amo")[i].value = total;
    			}
    			type: "POST";
    		}
    		ost = val_alo - totalas;


    		document.getElementsByName("val_kwt")[0].value = totalas;
    		document.getElementsByName("val_kwt1")[0].value = formatMoney(totalas);
    		document.getElementsByName("ost_alo")[0].value = formatMoney(ost);

    	}


    	function modal_input_amo(value){ 


    		var input = document.getElementsByName("mdl_cek_kwt");
    		var pwith = $('#pwith').val();
    		var val_alo = $('#val_alo').val();
    		var total = 0;
    		var ost = 0;	
	//
	var table = document.getElementById("table-inv-alok");
	var arr = document.getElementsByName('mdl_amo');
	var tot = 0;
	var amou = 0;
	for(var i = 0; i < arr.length; i++){
		for (var i = 0; i < input.length; i++) {
			for (var i = 0; i + 1 < table.rows.length; i++) {
				if (pwith == "USD") {
					if (input[i].checked) {
						total = parseFloat(input[i].value);
						amou = table.rows[i + 1].cells[4].innerHTML;
						if(parseFloat(arr[i].value) > table.rows[i + 1].cells[4].innerHTML || parseFloat(arr[i].value) < 1){
							arr[i].value = table.rows[i + 1].cells[4].innerHTML;
							tot += parseFloat(table.rows[i + 1].cells[4].innerHTML);
							ost = val_alo - tot;
						}else if(arr[i].value == ''){
							arr[i].value = '';
							tot += parseFloat(arr[i].value);
							ost = val_alo - tot;
						}else{
							arr[i].value = arr[i].value;	 
							tot += parseFloat(arr[i].value);
							ost = val_alo - tot;
						} 
					} 
				}
				else{
					if (input[i].checked) {
						total = parseFloat(input[i].value);
						amou = table.rows[i + 1].cells[5].innerHTML;
						if(parseFloat(arr[i].value) > table.rows[i + 1].cells[5].innerHTML || parseFloat(arr[i].value) < 1){
							arr[i].value = table.rows[i + 1].cells[5].innerHTML;
							tot += parseFloat(table.rows[i + 1].cells[5].innerHTML);
							ost = val_alo - tot;
						}else if(arr[i].value == ''){
							arr[i].value = '';
							tot += parseFloat(arr[i].value);
							ost = val_alo - tot;
						}else{
							arr[i].value = arr[i].value;	 
							tot += parseFloat(arr[i].value);
							ost = val_alo - tot;
						} 
					} 
				}
			}	        
		}	
	}	

	document.getElementsByName("val_kwt")[0].value = tot;
	document.getElementsByName("val_kwt1")[0].value = formatMoney(tot); 
	document.getElementsByName("ost_alo")[0].value = formatMoney(ost); 			
}

//ubah desember
function duplicate_data_alo(){ 

	// Ringkasannya sengaja TIDAK diisi dari val_alo / val_kwt: dua angka
	// itu berisi rupiah kalau "Payment With" dibiarkan IDR padahal banknya
	// USD, jadi Allocated-nya tidak sebanding dengan Bank Amount. Ketiga
	// angka di ringkasan dihitung dari tabel detail - dalam mata uang
	// aslinya - begitu tabelnya selesai dimuat (load_invoice_detail_alo).
 	// delete_invoice_detail_alo();
 	simpan_invoice_detail_alo();


 }


 function delete_invoice_detail_alo(){ 

 	$.ajax({						
 		url: "delete_invoice_detail_alo/",
 		type: "GET",				
 		dataType: "JSON",
 		success: function (data) {

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});

 }


 function simpan_invoice_detail_alo(){
 	return new Promise(resolve => {		
 		setTimeout(() => {
 			var msg
 			var data 	= [];

 			$("#table-inv-alok input[name='mdl_cek_kwt']:checked").each(function () {
 				var rows = $(this).closest("tr")[0];
				//
				$(this).closest('tr').find("input[name='mdl_amo']").each(function() {				
					var amnt = this.value	
                //
                data.push({							
					//"id_invoice_proforma": rows.cells[0].innerHTML,
					// Dari input tersembunyi, bukan isi selnya - selnya memuat penanda
					// jenis PI. Cadangannya isi sel, untuk baris yang belum punya input itu.
					"ref_number": rows.querySelector('[name="mdl_no_ref"]').value,	
					"ref_date": rows.cells[1].innerHTML,						
					"due_date": rows.cells[2].innerHTML,
					"curr": rows.cells[3].innerHTML,
					"total": rows.cells[4].innerHTML,
					"eqp_idr": rows.cells[5].innerHTML,					
					"amount": amnt,	
					"rate": $('[name="rate"]').val(),
					"jenis_ref": (rows.querySelector('[name="mdl_jenis_ref"]') || {}).value || '',
				})	
            });		 

			});

 			var fdata = {
 				'data_table': data
 			}
 			console.log(fdata);
 			$.ajax({				
 				url: "simpan_invoice_detail_alo/",
 				type: "POST",
 				data: fdata,
 				dataType: "JSON",
 				success: function (data) {
 					console.log(data);
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SO Proforma Temporary
					load_invoice_detail_alo();                   		
					$('#modal-add-so').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
 			resolve({
 				msg: msg,
 			});

 		}, 100);
 	});
 }


//ubah desember
function load_invoice_detail_alo(){ 

	$('#table-sj tbody tr').remove();


	var coa = "<select class='form-control select2bs4' name='coa' id='coa' style='width: 300px'> <option value='-' > - </option> <option value = '1.01.01'> 1.01.01 KAS KECIL PABRIK </option><option value = '1.01.02'> 1.01.02 KAS KECIL KANTOR </option><option value = '1.01.03'> 1.01.03 KAS BESAR </option><option value = '1.10.01'> 1.10.01 BCA 008-997-1979 </option><option value = '1.10.02'> 1.10.02 BCA 008-998-1982 </option><option value = '1.10.11'> 1.10.11 BNI 442-244-2000 </option><option value = '1.20.01'> 1.20.01 OBLIGASI </option><option value = '1.30.01'> 1.30.01 PIUTANG USAHA PIHAK KETIGA - LOKAL </option><option value = '1.30.02'> 1.30.02 PIUTANG USAHA PIHAK KETIGA - EKSPOR </option><option value = '1.31.01'> 1.31.01 PIUTANG USAHA GIRO MUNDUR PIHAK KETIGA  - LOKAL </option><option value = '1.31.02'> 1.31.02 PIUTANG USAHA GIRO MUNDUR PIHAK KETIGA  - EKSPOR </option><option value = '1.32.01'> 1.32.01 PIUTANG USAHA PIHAK BERELASI - LOKAL </option><option value = '1.32.02'> 1.32.02 PIUTANG USAHA PIHAK BERELASI - EKSPOR </option><option value = '1.33.01'> 1.33.01 PIUTANG USAHA GIRO MUNDUR PIHAK BERELASI - LOKAL </option><option value = '1.33.02'> 1.33.02 PIUTANG USAHA GIRO MUNDUR PIHAK BERELASI - EKSPOR </option><option value = '1.34.01'> 1.34.01 PIUTANG LAIN-LAIN - BAHAN BAKU/BAHAN PEMBANTU </option><option value = '1.34.02'> 1.34.02 PIUTANG LAIN-LAIN - MESIN </option><option value = '1.34.03'> 1.34.03 PIUTANG LAIN-LAIN - SPAREPARTS </option><option value = '1.34.51'> 1.34.51 PIUTANG LAIN-LAIN - KARYAWAN </option><option value = '1.34.61'> 1.34.61 PIUTANG LAIN-LAIN - PPH 23 </option><option value = '1.34.99'> 1.34.99 PIUTANG LAIN-LAIN </option><option value = '1.35.01'> 1.35.01 PIUTANG LAIN-LAIN - BAHAN BAKU/BAHAN PEMBANTU </option><option value = '1.35.02'> 1.35.02 PIUTANG LAIN-LAIN - MESIN </option><option value = '1.35.03'> 1.35.03 PIUTANG LAIN-LAIN - SPAREPARTS </option><option value = '1.35.51'> 1.35.51 PIUTANG LAIN-LAIN - DIREKSI </option><option value = '1.35.99'> 1.35.99 PIUTANG LAIN-LAIN </option><option value = '1.36.01'> 1.36.01 PERSEDIAAN CHEMICAL </option><option value = '1.36.11'> 1.36.11 PERSEDIAAN BENANG GREY </option><option value = '1.36.12'> 1.36.12 PERSEDIAAN BENANG WARNA </option><option value = '1.36.21'> 1.36.21 PERSEDIAAN KAIN GREY </option><option value = '1.36.22'> 1.36.22 PERSEDIAAN KAIN MATANG </option><option value = '1.37.01'> 1.37.01 PERSEDIAAN CHEMICAL </option><option value = '1.37.11'> 1.37.11 PERSEDIAAN BENANG GREY </option><option value = '1.37.12'> 1.37.12 PERSEDIAAN BENANG WARNA </option><option value = '1.37.21'> 1.37.21 PERSEDIAAN KAIN GREY </option><option value = '1.37.22'> 1.37.22 PERSEDIAAN KAIN MATANG </option><option value = '1.38.01'> 1.38.01 PERSEDIAAN DUS </option><option value = '1.38.11'> 1.38.11 PERSEDIAAN PLASTIK </option><option value = '1.38.21'> 1.38.21 PERSEDIAAN CONES & KLONGSONG </option><option value = '1.38.31'> 1.38.31 PERSEDIAAN LABEL </option><option value = '1.38.41'> 1.38.41 PERSEDIAAN AKSESORIS GARMENT </option><option value = '1.38.99'> 1.38.99 PERSEDIAAN LAIN-LAIN </option><option value = '1.39.01'> 1.39.01 PERSEDIAAN DUS </option><option value = '1.39.11'> 1.39.11 PERSEDIAAN PLASTIK </option><option value = '1.39.21'> 1.39.21 PERSEDIAAN CONES & KLONGSONG </option><option value = '1.39.31'> 1.39.31 PERSEDIAAN LABEL </option><option value = '1.39.41'> 1.39.41 PERSEDIAAN AKSESORIS GARMENT </option><option value = '1.39.99'> 1.39.99 PERSEDIAAN LAIN-LAIN </option><option value = '1.40.01'> 1.40.01 PERSEDIAAN BARANG DALAM PROSES - PERSIAPAN - FOB </option><option value = '1.40.02'> 1.40.02 PERSEDIAAN BARANG DALAM PROSES - PRODUKSI - FOB </option><option value = '1.40.03'> 1.40.03 PERSEDIAAN BARANG DALAM PROSES - FINISHING - FOB </option><option value = '1.40.11'> 1.40.11 PERSEDIAAN BARANG DALAM PROSES - PERSIAPAN - CMT </option><option value = '1.40.12'> 1.40.12 PERSEDIAAN BARANG DALAM PROSES - PRODUKSI - CMT </option><option value = '1.40.13'> 1.40.13 PERSEDIAAN BARANG DALAM PROSES - FINISHING - CMT </option><option value = '1.40.21'> 1.40.21 PERSEDIAAN BARANG DALAM PROSES DI PEMAKLOON - FOB </option><option value = '1.40.31'> 1.40.31 PERSEDIAAN BARANG DALAM PROSES DI PEMAKLOON - CMT </option><option value = '1.40.41'> 1.40.41 PERSEDIAAN KAIN DI PEMAKLOON </option><option value = '1.40.51'> 1.40.51 PERSEDIAAN AKSESORIS DI PEMAKLOON </option><option value = '1.40.61'> 1.40.61 PERSEDIAAN BARANG JADI DI PEMAKLOON </option><option value = '1.41.01'> 1.41.01 PERSEDIAAN BARANG DALAM PROSES - PERSIAPAN - FOB </option><option value = '1.41.02'> 1.41.02 PERSEDIAAN BARANG DALAM PROSES - PRODUKSI - FOB </option><option value = '1.41.03'> 1.41.03 PERSEDIAAN BARANG DALAM PROSES - FINISHING - FOB </option><option value = '1.41.11'> 1.41.11 PERSEDIAAN BARANG DALAM PROSES - PERSIAPAN - CMT </option><option value = '1.41.12'> 1.41.12 PERSEDIAAN BARANG DALAM PROSES - PRODUKSI - CMT </option><option value = '1.41.13'> 1.41.13 PERSEDIAAN BARANG DALAM PROSES - FINISHING - CMT </option><option value = '1.41.21'> 1.41.21 PERSEDIAAN BARANG DALAM PROSES DI PEMAKLOON - FOB </option><option value = '1.41.31'> 1.41.31 PERSEDIAAN BARANG DALAM PROSES DI PEMAKLOON - CMT </option><option value = '1.41.41'> 1.41.41 PERSEDIAAN KAIN DI PEMAKLOON </option><option value = '1.41.51'> 1.41.51 PERSEDIAAN AKSESORIS DI PEMAKLOON </option><option value = '1.41.61'> 1.41.61 PERSEDIAAN BARANG JADI DI PEMAKLOON </option><option value = '1.42.01'> 1.42.01 PERSEDIAAN BENANG WARNA </option><option value = '1.42.02'> 1.42.02 PERSEDIAAN BENANG WARNA CMT </option><option value = '1.42.11'> 1.42.11 PERSEDIAAN GREY </option><option value = '1.42.12'> 1.42.12 PERSEDIAAN GREY CMT </option><option value = '1.42.21'> 1.42.21 PERSEDIAAN KAIN </option><option value = '1.42.22'> 1.42.22 PERSEDIAAN KAIN CMT </option><option value = '1.42.31'> 1.42.31 PERSEDIAAN PAKAIAN JADI FOB </option><option value = '1.42.32'> 1.42.32 PERSEDIAAN PAKAIAN JADI CMT </option><option value = '1.43.01'> 1.43.01 PERSEDIAAN BENANG WARNA </option><option value = '1.43.02'> 1.43.02 PERSEDIAAN BENANG WARNA CMT </option><option value = '1.43.11'> 1.43.11 PERSEDIAAN GREY </option><option value = '1.43.12'> 1.43.12 PERSEDIAAN GREY CMT </option><option value = '1.43.21'> 1.43.21 PERSEDIAAN KAIN </option><option value = '1.43.22'> 1.43.22 PERSEDIAAN KAIN CMT </option><option value = '1.43.31'> 1.43.31 PERSEDIAAN PAKAIAN JADI FOB </option><option value = '1.43.32'> 1.43.32 PERSEDIAAN PAKAIAN JADI CMT </option><option value = '1.44.01'> 1.44.01 PERSEDIAAN SPAREPARTS - MECHANICAL </option><option value = '1.44.02'> 1.44.02 PERSEDIAAN SPAREPARTS - ELECTRICAL </option><option value = '1.44.03'> 1.44.03 PERSEDIAAN SPAREPARTS - TOOLS </option><option value = '1.44.04'> 1.44.04 PERSEDIAAN SPAREPARTS - LIQUID </option><option value = '1.44.05'> 1.44.05 PERSEDIAAN SPAREPARTS - FACTORY SUPPLIES </option><option value = '1.45.01'> 1.45.01 PERSEDIAAN SPAREPARTS - MECHANICAL </option><option value = '1.45.02'> 1.45.02 PERSEDIAAN SPAREPARTS - ELECTRICAL </option><option value = '1.45.03'> 1.45.03 PERSEDIAAN SPAREPARTS - TOOLS </option><option value = '1.45.04'> 1.45.04 PERSEDIAAN SPAREPARTS - LIQUID </option><option value = '1.45.05'> 1.45.05 PERSEDIAAN SPAREPARTS - FACTORY SUPPLIES </option><option value = '1.46.01'> 1.46.01 PERSEDIAAN BATUBARA </option><option value = '1.46.02'> 1.46.02 PERSEDIAAN SOLAR PABRIK </option><option value = '1.46.03'> 1.46.03 PERSEDIAAN ELPIJI </option><option value = '1.47.01'> 1.47.01 PERSEDIAAN BATUBARA </option><option value = '1.47.02'> 1.47.02 PERSEDIAAN SOLAR PABRIK </option><option value = '1.47.03'> 1.47.03 PERSEDIAAN ELPIJI </option><option value = '1.48.01'> 1.48.01 PERSEDIAAN ATK </option><option value = '1.48.02'> 1.48.02 PERSEDIAAN UMUM </option><option value = '1.49.01'> 1.49.01 PERSEDIAAN ATK </option><option value = '1.49.02'> 1.49.02 PERSEDIAAN UMUM </option><option value = '1.50.01'> 1.50.01 UANG MUKA PEMBELIAN ASET TETAP </option><option value = '1.50.11'> 1.50.11 UANG MUKA PEMBELIAN BAHAN BAKU / BAHAN PEMBANTU </option><option value = '1.50.21'> 1.50.21 UANG MUKA PEMBELIAN SPAREPARTS </option><option value = '1.50.81'> 1.50.81 UANG MUKA PEMBELIAN JASA </option><option value = '1.50.99'> 1.50.99 UANG MUKA PEMBELIAN LAIN-LAIN </option><option value = '1.51.01'> 1.51.01 BIAYA DIBAYAR DIMUKA - SEWA </option><option value = '1.51.02'> 1.51.02 BIAYA DIBAYAR DIMUKA - ASURANSI </option><option value = '1.51.99'> 1.51.99 BIAYA DIBAYAR DIMUKA - LAIN-LAIN </option><option value = '1.52.01'> 1.52.01 PAJAK DIBAYAR DIMUKA PPH PASAL 22 </option><option value = '1.52.02'> 1.52.02 PAJAK DIBAYAR DIMUKA PPH PASAL 23 </option><option value = '1.52.03'> 1.52.03 PAJAK DIBAYAR DIMUKA PPH PASAL 25 </option><option value = '1.52.04'> 1.52.04 PAJAK DIBAYAR DIMUKA PPN MASUKAN </option><option value = '1.52.05'> 1.52.05 PAJAK DIBAYAR DIMUKA PPH PASAL 4 AYAT 2 </option><option value = '1.52.06'> 1.52.06 PAJAK DIBAYAR DIMUKA PPH PASAL 21 </option><option value = '1.52.07'> 1.52.07 PAJAK DIBAYAR DIMUKA PPN MASUKAN (UNBILLED) </option><option value = '1.53.01'> 1.53.01 PPH BADAN LB PASAL 28A </option><option value = '1.54.01'> 1.54.01 PEMBELIAN DIBAYAR DIMUKA ASET TETAP </option><option value = '1.54.11'> 1.54.11 PEMBELIAN DIBAYAR DIMUKA BAHAN BAKU / BAHAN PEMBANTU </option><option value = '1.54.21'> 1.54.21 PEMBELIAN DIBAYAR DIMUKA SPAREPARTS </option><option value = '1.54.81'> 1.54.81 PEMBELIAN DIBAYAR DIMUKA JASA </option><option value = '1.54.99'> 1.54.99 PEMBELIAN DIBAYAR DIMUKA LAIN-LAIN </option><option value = '1.60.01'> 1.60.01 TANAH </option><option value = '1.61.01'> 1.61.01 BANGUNAN </option><option value = '1.62.01'> 1.62.01 INSTALASI LISTRIK </option><option value = '1.62.02'> 1.62.02 INSTALASI AIR </option><option value = '1.63.01'> 1.63.01 MESIN </option><option value = '1.64.01'> 1.64.01 PERALATAN PABRIK </option><option value = '1.65.01'> 1.65.01 KENDARAAN </option><option value = '1.66.01'> 1.66.01 PERALATAN KANTOR </option><option value = '1.66.02'> 1.66.02 PERALATAN IT </option><option value = '1.69.01'> 1.69.01 PERANGKAT LUNAK </option><option value = '1.71.01'> 1.71.01 AKUMULASI PENYUSUTAN BANGUNAN </option><option value = '1.72.01'> 1.72.01 AKUMULASI PENYUSUTAN INSTALASI LISTRIK </option><option value = '1.72.02'> 1.72.02 AKUMULASI PENYUSUTAN INSTALASI AIR </option><option value = '1.73.01'> 1.73.01 AKUMULASI PENYUSUTAN MESIN </option><option value = '1.74.01'> 1.74.01 AKUMULASI PENYUSUTAN PERALATAN PABRIK </option><option value = '1.75.01'> 1.75.01 AKUMULASI PENYUSUTAN KENDARAAN </option><option value = '1.76.01'> 1.76.01 AKUMULASI PENYUSUTAN PERALATAN KANTOR </option><option value = '1.76.02'> 1.76.02 AKUMULASI PENYUSUTAN PERALATAN IT </option><option value = '1.79.01'> 1.79.01 AKUMULASI AMORTISASI PERANGKAT LUNAK </option><option value = '1.80.01'> 1.80.01 ASET DALAM PENYELESAIAN - BANGUNAN </option><option value = '1.80.11'> 1.80.11 ASET DALAM PENYELESAIAN - INSTALASI LISTRIK </option><option value = '1.80.12'> 1.80.12 ASET DALAM PENYELESAIAN - INSTALASI AIR </option><option value = '1.80.91'> 1.80.91 ASET DALAM PENYELESAIAN - PERANGKAT LUNAK </option><option value = '1.90.01'> 1.90.01 POS SILANG </option><option value = '2.10.01'> 2.10.01 GR/IR - CHEMICAL </option><option value = '2.10.02'> 2.10.02 GR/IR - BENANG </option><option value = '2.10.03'> 2.10.03 GR/IR - KAIN GREY </option><option value = '2.10.04'> 2.10.04 GR/IR - KAIN MATANG </option><option value = '2.10.05'> 2.10.05 GR/IR - PAKAIAN JADI </option><option value = '2.10.06'> 2.10.06 GR/IR - BAHAN PEMBANTU </option><option value = '2.10.07'> 2.10.07 GR/IR - SPAREPARTS </option><option value = '2.10.08'> 2.10.08 GR/IR - BAHAN BAKAR </option><option value = '2.10.09'> 2.10.09 GR/IR - ATK </option><option value = '2.10.10'> 2.10.10 GR/IR - MESIN </option><option value = '2.10.11'> 2.10.11 GR/IR - MAKLOON </option><option value = '2.10.49'> 2.10.49 GR/IR - LAIN-LAIN </option><option value = '2.10.51'> 2.10.51 UTANG USAHA - CHEMICAL </option><option value = '2.10.52'> 2.10.52 UTANG USAHA - BENANG </option><option value = '2.10.53'> 2.10.53 UTANG USAHA - KAIN GREY </option><option value = '2.10.54'> 2.10.54 UTANG USAHA - KAIN MATANG </option><option value = '2.10.55'> 2.10.55 UTANG USAHA - PAKAIAN JADI </option><option value = '2.10.56'> 2.10.56 UTANG USAHA - BAHAN PEMBANTU </option><option value = '2.10.57'> 2.10.57 UTANG USAHA - SPAREPARTS </option><option value = '2.10.58'> 2.10.58 UTANG USAHA - BAHAN BAKAR </option><option value = '2.10.59'> 2.10.59 UTANG USAHA - ATK </option><option value = '2.10.60'> 2.10.60 UTANG USAHA - MESIN </option><option value = '2.10.61'> 2.10.61 UTANG USAHA - MAKLOON </option><option value = '2.10.99'> 2.10.99 UTANG USAHA - LAIN-LAIN </option><option value = '2.11.01'> 2.11.01 GR/IR - CHEMICAL </option><option value = '2.11.02'> 2.11.02 GR/IR - BENANG </option><option value = '2.11.03'> 2.11.03 GR/IR - KAIN GREY </option><option value = '2.11.04'> 2.11.04 GR/IR - KAIN MATANG </option><option value = '2.11.05'> 2.11.05 GR/IR - PAKAIAN JADI </option><option value = '2.11.06'> 2.11.06 GR/IR - BAHAN PEMBANTU </option><option value = '2.11.07'> 2.11.07 GR/IR - SPAREPARTS </option><option value = '2.11.08'> 2.11.08 GR/IR - BAHAN BAKAR </option><option value = '2.11.09'> 2.11.09 GR/IR - ATK </option><option value = '2.11.10'> 2.11.10 GR/IR - MESIN </option><option value = '2.11.11'> 2.11.11 GR/IR - MAKLOON </option><option value = '2.11.49'> 2.11.49 GR/IR - LAIN-LAIN </option><option value = '2.11.51'> 2.11.51 UTANG USAHA - CHEMICAL </option><option value = '2.11.52'> 2.11.52 UTANG USAHA - BENANG </option><option value = '2.11.53'> 2.11.53 UTANG USAHA - KAIN GREY </option><option value = '2.11.54'> 2.11.54 UTANG USAHA - KAIN MATANG </option><option value = '2.11.55'> 2.11.55 UTANG USAHA - PAKAIAN JADI </option><option value = '2.11.56'> 2.11.56 UTANG USAHA - BAHAN PEMBANTU </option><option value = '2.11.57'> 2.11.57 UTANG USAHA - SPAREPARTS </option><option value = '2.11.58'> 2.11.58 UTANG USAHA - BAHAN BAKAR </option><option value = '2.11.59'> 2.11.59 UTANG USAHA - ATK </option><option value = '2.11.60'> 2.11.60 UTANG USAHA - MESIN </option><option value = '2.11.61'> 2.11.61 UTANG USAHA - MAKLOON </option><option value = '2.11.99'> 2.11.99 UTANG USAHA - LAIN-LAIN </option><option value = '2.12.01'> 2.12.01 GR/IR - CHEMICAL </option><option value = '2.12.02'> 2.12.02 GR/IR - BENANG </option><option value = '2.12.03'> 2.12.03 GR/IR - KAIN GREY </option><option value = '2.12.04'> 2.12.04 GR/IR - KAIN MATANG </option><option value = '2.12.05'> 2.12.05 GR/IR - PAKAIAN JADI </option><option value = '2.12.06'> 2.12.06 GR/IR - BAHAN PEMBANTU </option><option value = '2.12.07'> 2.12.07 GR/IR - SPAREPARTS </option><option value = '2.12.08'> 2.12.08 GR/IR - BAHAN BAKAR </option><option value = '2.12.09'> 2.12.09 GR/IR - ATK </option><option value = '2.12.10'> 2.12.10 GR/IR - MESIN </option><option value = '2.12.11'> 2.12.11 GR/IR - MAKLOON </option><option value = '2.12.49'> 2.12.49 GR/IR - LAIN-LAIN </option><option value = '2.12.51'> 2.12.51 UTANG USAHA - CHEMICAL </option><option value = '2.12.52'> 2.12.52 UTANG USAHA - BENANG </option><option value = '2.12.53'> 2.12.53 UTANG USAHA - KAIN GREY </option><option value = '2.12.54'> 2.12.54 UTANG USAHA - KAIN MATANG </option><option value = '2.12.55'> 2.12.55 UTANG USAHA - PAKAIAN JADI </option><option value = '2.12.56'> 2.12.56 UTANG USAHA - BAHAN PEMBANTU </option><option value = '2.12.57'> 2.12.57 UTANG USAHA - SPAREPARTS </option><option value = '2.12.58'> 2.12.58 UTANG USAHA - BAHAN BAKAR </option><option value = '2.12.59'> 2.12.59 UTANG USAHA - ATK </option><option value = '2.12.60'> 2.12.60 UTANG USAHA - MESIN </option><option value = '2.12.61'> 2.12.61 UTANG USAHA - MAKLOON </option><option value = '2.12.99'> 2.12.99 UTANG USAHA - LAIN-LAIN </option><option value = '2.13.01'> 2.13.01 GR/IR - CHEMICAL </option><option value = '2.13.02'> 2.13.02 GR/IR - BENANG </option><option value = '2.13.03'> 2.13.03 GR/IR - KAIN GREY </option><option value = '2.13.04'> 2.13.04 GR/IR - KAIN MATANG </option><option value = '2.13.05'> 2.13.05 GR/IR - PAKAIAN JADI </option><option value = '2.13.06'> 2.13.06 GR/IR - BAHAN PEMBANTU </option><option value = '2.13.07'> 2.13.07 GR/IR - SPAREPARTS </option><option value = '2.13.08'> 2.13.08 GR/IR - BAHAN BAKAR </option><option value = '2.13.09'> 2.13.09 GR/IR - ATK </option><option value = '2.13.10'> 2.13.10 GR/IR - MESIN </option><option value = '2.13.11'> 2.13.11 GR/IR - MAKLOON </option><option value = '2.13.49'> 2.13.49 GR/IR - LAIN-LAIN </option><option value = '2.13.51'> 2.13.51 UTANG USAHA - CHEMICAL </option><option value = '2.13.52'> 2.13.52 UTANG USAHA - BENANG </option><option value = '2.13.53'> 2.13.53 UTANG USAHA - KAIN GREY </option><option value = '2.13.54'> 2.13.54 UTANG USAHA - KAIN MATANG </option><option value = '2.13.55'> 2.13.55 UTANG USAHA - PAKAIAN JADI </option><option value = '2.13.56'> 2.13.56 UTANG USAHA - BAHAN PEMBANTU </option><option value = '2.13.57'> 2.13.57 UTANG USAHA - SPAREPARTS </option><option value = '2.13.58'> 2.13.58 UTANG USAHA - BAHAN BAKAR </option><option value = '2.13.59'> 2.13.59 UTANG USAHA - ATK </option><option value = '2.13.60'> 2.13.60 UTANG USAHA - MESIN </option><option value = '2.13.61'> 2.13.61 UTANG USAHA - MAKLOON </option><option value = '2.13.99'> 2.13.99 UTANG USAHA - LAIN-LAIN </option><option value = '2.14.99'> 2.14.99 UTANG LAIN-LAIN </option><option value = '2.15.01'> 2.15.01 UTANG LAIN-LAIN - DIREKSI </option><option value = '2.15.99'> 2.15.99 UTANG LAIN-LAIN </option><option value = '2.20.01'> 2.20.01 OVERDRAFT BCA 008-997-1979 </option><option value = '2.20.02'> 2.20.02 OVERDRAFT BCA 008-998-1982 </option><option value = '2.50.01'> 2.50.01 UANG MUKA PENJUALAN EKSPOR </option><option value = '2.50.02'> 2.50.02 UANG MUKA PENJUALAN LOKAL </option><option value = '2.51.01'> 2.51.01 BIAYA YANG MASIH HARUS DIBAYAR - LISTRIK </option><option value = '2.51.02'> 2.51.02 BIAYA YANG MASIH HARUS DIBAYAR - AIR </option><option value = '2.51.11'> 2.51.11 BIAYA YANG MASIH HARUS DIBAYAR - TELP </option><option value = '2.51.12'> 2.51.12 BIAYA YANG MASIH HARUS DIBAYAR - INTERNET </option><option value = '2.51.21'> 2.51.21 BIAYA YANG MASIH HARUS DIBAYAR - GAJI </option><option value = '2.51.22'> 2.51.22 BIAYA YANG MASIH HARUS DIBAYAR - THR </option><option value = '2.51.31'> 2.51.31 BIAYA YANG MASIH HARUS DIBAYAR - BPJS </option><option value = '2.51.41'> 2.51.41 BIAYA YANG MASIH HARUS DIBAYAR - SEWA </option><option value = '2.51.51'> 2.51.51 BIAYA YANG MASIH HARUS DIBAYAR - EMKL </option><option value = '2.51.61'> 2.51.61 BIAYA YANG MASIH HARUS DIBAYAR - FOTOKOPI </option><option value = '2.52.01'> 2.52.01 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 21 </option><option value = '2.52.02'> 2.52.02 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 4 (2) </option><option value = '2.52.03'> 2.52.03 PAJAK YANG MASIH HARUS DIBAYAR - PPN </option><option value = '2.52.04'> 2.52.04 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 25/29 </option><option value = '2.52.05'> 2.52.05 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 23 </option><option value = '2.52.06'> 2.52.06 PAJAK YANG MASIH HARUS DIBAYAR - PBB </option><option value = '2.53.01'> 2.53.01 PPN KELUARAN </option><option value = '2.60.01'> 2.60.01 UTANG BANK JANGKA PANJANG </option><option value = '3.10.01'> 3.10.01 MODAL SAHAM </option><option value = '3.20.01'> 3.20.01 TAMBAHAN MODAL DISETOR (AMNESTI PAJAK) </option><option value = '3.30.01'> 3.30.01 LABA DITAHAN </option><option value = '3.40.01'> 3.40.01 LABA TAHUN BERJALAN </option><option value = '4.01.01'> 4.01.01 PENJUALAN BENANG GREY </option><option value = '4.01.02'> 4.01.02 PENJUALAN BENANG WARNA </option><option value = '4.01.51'> 4.01.51 PENJUALAN BENANG GREY - B GRADE </option><option value = '4.01.52'> 4.01.52 PENJUALAN BENANG WARNA - B GRADE </option><option value = '4.02.01'> 4.02.01 PENJUALAN KAIN GREY </option><option value = '4.02.51'> 4.02.51 PENJUALAN KAIN GREY - B GRADE </option><option value = '4.03.01'> 4.03.01 PENJUALAN KAIN STRIPPER </option><option value = '4.03.51'> 4.03.51 PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '4.04.01'> 4.04.01 PENJUALAN KAIN MATANG </option><option value = '4.04.51'> 4.04.51 PENJUALAN KAIN MATANG - B GRADE </option><option value = '4.05.01'> 4.05.01 PENJUALAN PAKAIAN JADI EKSPOR - FOB </option><option value = '4.05.02'> 4.05.02 PENJUALAN PAKAIAN JADI EKSPOR - CMT </option><option value = '4.05.51'> 4.05.51 PENJUALAN PAKAIAN JADI EKSPOR FOB - B GRADE </option><option value = '4.05.52'> 4.05.52 PENJUALAN PAKAIAN JADI EKSPOR CMT - B GRADE </option><option value = '4.06.01'> 4.06.01 PENJUALAN PAKAIAN JADI LOKAL FOB </option><option value = '4.06.02'> 4.06.02 PENJUALAN PAKAIAN JADI LOKAL CMT </option><option value = '4.06.51'> 4.06.51 PENJUALAN PAKAIAN JADI LOKAL FOB - B GRADE </option><option value = '4.06.52'> 4.06.52 PENJUALAN PAKAIAN JADI LOKAL CMT - B GRADE </option><option value = '4.07.01'> 4.07.01 PENJUALAN LAINNYA - DYESTUFF </option><option value = '4.07.02'> 4.07.02 PENJUALAN LAINNYA - CHEMICAL </option><option value = '4.07.03'> 4.07.03 PENJUALAN LAINNYA - ACCESSORIES </option><option value = '4.07.04'> 4.07.04 PENJUALAN LAINNYA - SAMPAH </option><option value = '4.10.01'> 4.10.01 PENJUALAN BENANG GREY </option><option value = '4.10.02'> 4.10.02 PENJUALAN BENANG WARNA </option><option value = '4.10.51'> 4.10.51 PENJUALAN BENANG GREY - B GRADE </option><option value = '4.10.52'> 4.10.52 PENJUALAN BENANG WARNA - B GRADE </option><option value = '4.11.01'> 4.11.01 PENJUALAN KAIN GREY </option><option value = '4.11.51'> 4.11.51 PENJUALAN KAIN GREY - B GRADE </option><option value = '4.12.01'> 4.12.01 PENJUALAN KAIN STRIPPER </option><option value = '4.12.51'> 4.12.51 PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '4.13.01'> 4.13.01 PENJUALAN KAIN MATANG </option><option value = '4.13.51'> 4.13.51 PENJUALAN KAIN MATANG - B GRADE </option><option value = '4.14.01'> 4.14.01 PENJUALAN PAKAIAN JADI EKSPOR - FOB </option><option value = '4.14.02'> 4.14.02 PENJUALAN PAKAIAN JADI EKSPOR - CMT </option><option value = '4.14.51'> 4.14.51 PENJUALAN PAKAIAN JADI EKSPOR FOB - B GRADE </option><option value = '4.14.52'> 4.14.52 PENJUALAN PAKAIAN JADI EKSPOR CMT - B GRADE </option><option value = '4.15.01'> 4.15.01 PENJUALAN PAKAIAN JADI LOKAL FOB </option><option value = '4.15.02'> 4.15.02 PENJUALAN PAKAIAN JADI LOKAL CMT </option><option value = '4.15.51'> 4.15.51 PENJUALAN PAKAIAN JADI LOKAL FOB - B GRADE </option><option value = '4.15.52'> 4.15.52 PENJUALAN PAKAIAN JADI LOKAL CMT - B GRADE </option><option value = '4.16.01'> 4.16.01 PENJUALAN LAINNYA - DYESTUFF </option><option value = '4.16.02'> 4.16.02 PENJUALAN LAINNYA - CHEMICAL </option><option value = '4.16.03'> 4.16.03 PENJUALAN LAINNYA - ACCESSORIES </option><option value = '4.16.04'> 4.16.04 PENJUALAN LAINNYA - SAMPAH </option><option value = '4.20.01'> 4.20.01 JASA DYEING BENANG </option><option value = '4.21.01'> 4.21.01 JASA DYEING KAIN </option><option value = '4.22.01'> 4.22.01 JASA KNITTING </option><option value = '4.23.01'> 4.23.01 JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '4.24.01'> 4.24.01 JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '4.25.01'> 4.25.01 JASA LAINNYA </option><option value = '4.30.01'> 4.30.01 JASA DYEING BENANG </option><option value = '4.31.01'> 4.31.01 JASA DYEING KAIN </option><option value = '4.32.01'> 4.32.01 JASA KNITTING </option><option value = '4.33.01'> 4.33.01 JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '4.34.01'> 4.34.01 JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '4.35.01'> 4.35.01 JASA LAINNYA </option><option value = '4.40.01'> 4.40.01 RETUR PENJUALAN BENANG GREY </option><option value = '4.40.02'> 4.40.02 RETUR PENJUALAN BENANG WARNA </option><option value = '4.40.51'> 4.40.51 RETUR PENJUALAN BENANG GREY - B GRADE </option><option value = '4.40.52'> 4.40.52 RETUR PENJUALAN BENANG WARNA - B GRADE </option><option value = '4.41.01'> 4.41.01 RETUR PENJUALAN KAIN GREY </option><option value = '4.41.51'> 4.41.51 RETUR PENJUALAN KAIN GREY - B GRADE </option><option value = '4.42.01'> 4.42.01 RETUR PENJUALAN KAIN STRIPPER </option><option value = '4.42.51'> 4.42.51 RETUR PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '4.43.01'> 4.43.01 RETUR PENJUALAN KAIN MATANG </option><option value = '4.43.51'> 4.43.51 RETUR PENJUALAN KAIN MATANG - B GRADE </option><option value = '4.44.01'> 4.44.01 RETUR PENJUALAN PAKAIAN JADI EKSPOR </option><option value = '4.44.51'> 4.44.51 RETUR PENJUALAN PAKAIAN JADI EKSPOR - B GRADE </option><option value = '4.45.01'> 4.45.01 RETUR PENJUALAN PAKAIAN JADI LOKAL </option><option value = '4.45.51'> 4.45.51 RETUR PENJUALAN PAKAIAN JADI LOKAL - B GRADE </option><option value = '4.46.01'> 4.46.01 RETUR PENJUALAN LAINNYA - DYESTUFF </option><option value = '4.46.02'> 4.46.02 RETUR PENJUALAN LAINNYA - CHEMICAL </option><option value = '4.46.03'> 4.46.03 RETUR PENJUALAN LAINNYA - ACCESSORIES </option><option value = '4.46.04'> 4.46.04 RETUR PENJUALAN LAINNYA - SAMPAH </option><option value = '4.47.01'> 4.47.01 JASA DYEING BENANG </option><option value = '4.48.01'> 4.48.01 JASA DYEING KAIN </option><option value = '4.49.01'> 4.49.01 JASA KNITTING </option><option value = '4.50.01'> 4.50.01 JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '4.51.01'> 4.51.01 JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '4.52.01'> 4.52.01 JASA LAINNYA </option><option value = '4.55.01'> 4.55.01 RETUR PENJUALAN BENANG </option><option value = '4.55.02'> 4.55.02 RETUR PENJUALAN BENANG WARNA </option><option value = '4.55.51'> 4.55.51 RETUR PENJUALAN BENANG - B GRADE </option><option value = '4.55.52'> 4.55.52 RETUR PENJUALAN BENANG WARNA - B GRADE </option><option value = '4.56.01'> 4.56.01 RETUR PENJUALAN KAIN GREY </option><option value = '4.56.51'> 4.56.51 RETUR PENJUALAN KAIN GREY - B GRADE </option><option value = '4.57.01'> 4.57.01 RETUR PENJUALAN KAIN STRIPPER </option><option value = '4.57.51'> 4.57.51 RETUR PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '4.58.01'> 4.58.01 RETUR PENJUALAN KAIN MATANG </option><option value = '4.58.51'> 4.58.51 RETUR PENJUALAN KAIN MATANG - B GRADE </option><option value = '4.59.01'> 4.59.01 RETUR PENJUALAN PAKAIAN JADI EKSPOR </option><option value = '4.59.51'> 4.59.51 RETUR PENJUALAN PAKAIAN JADI EKSPOR - B GRADE </option><option value = '4.60.01'> 4.60.01 RETUR PENJUALAN PAKAIAN JADI LOKAL </option><option value = '4.60.51'> 4.60.51 RETUR PENJUALAN PAKAIAN JADI LOKAL - B GRADE </option><option value = '4.61.01'> 4.61.01 RETUR PENJUALAN LAINNYA - DYESTUFF </option><option value = '4.61.02'> 4.61.02 RETUR PENJUALAN LAINNYA - CHEMICAL </option><option value = '4.61.03'> 4.61.03 RETUR PENJUALAN LAINNYA - ACCESSORIES </option><option value = '4.61.04'> 4.61.04 RETUR PENJUALAN LAINNYA - SAMPAH </option><option value = '4.62.01'> 4.62.01 RETUR PENDAPATAN JASA DYEING BENANG </option><option value = '4.63.01'> 4.63.01 RETUR PENDAPATAN JASA DYEING KAIN </option><option value = '4.64.01'> 4.64.01 RETUR PENDAPATAN JASA KNITTING </option><option value = '4.65.01'> 4.65.01 RETUR PENDAPATAN JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '4.66.01'> 4.66.01 RETUR PENDAPATAN JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '4.67.01'> 4.67.01 RETUR PENDAPATAN JASA LAINNYA </option><option value = '4.70.01'> 4.70.01 POTONGAN PENJUALAN BENANG </option><option value = '4.70.11'> 4.70.11 POTONGAN PENJUALAN BENANG WARNA </option><option value = '4.70.21'> 4.70.21 POTONGAN PENJUALAN BENANG - B GRADE </option><option value = '4.70.31'> 4.70.31 POTONGAN PENJUALAN BENANG WARNA - B GRADE </option><option value = '4.71.01'> 4.71.01 POTONGAN PENJUALAN KAIN GREY </option><option value = '4.71.11'> 4.71.11 POTONGAN PENJUALAN KAIN GREY - B GRADE </option><option value = '4.72.01'> 4.72.01 POTONGAN PENJUALAN KAIN STRIPPER </option><option value = '4.72.51'> 4.72.51 POTONGAN PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '4.73.01'> 4.73.01 POTONGAN PENJUALAN KAIN MATANG </option><option value = '4.73.51'> 4.73.51 POTONGAN PENJUALAN KAIN MATANG - B GRADE </option><option value = '4.74.01'> 4.74.01 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR </option><option value = '4.74.51'> 4.74.51 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR - B GRADE </option><option value = '4.75.01'> 4.75.01 POTONGAN PENJUALAN PAKAIAN JADI LOKAL </option><option value = '4.75.51'> 4.75.51 POTONGAN PENJUALAN PAKAIAN JADI LOKAL - B GRADE </option><option value = '4.76.01'> 4.76.01 POTONGAN PENJUALAN LAINNYA - DYESTUFF </option><option value = '4.76.02'> 4.76.02 POTONGAN PENJUALAN LAINNYA - CHEMICAL </option><option value = '4.76.03'> 4.76.03 POTONGAN PENJUALAN LAINNYA - ACCESSORIES </option><option value = '4.76.04'> 4.76.04 POTONGAN PENJUALAN LAINNYA - SAMPAH </option><option value = '4.77.01'> 4.77.01 POTONGAN JASA DYEING BENANG </option><option value = '4.78.01'> 4.78.01 POTONGAN JASA DYEING KAIN </option><option value = '4.79.01'> 4.79.01 POTONGAN JASA KNITTING </option><option value = '4.80.01'> 4.80.01 POTONGAN JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '4.81.01'> 4.81.01 POTONGAN JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '4.82.01'> 4.82.01 POTONGAN JASA LAINNYA </option><option value = '4.85.01'> 4.85.01 POTONGAN PENJUALAN BENANG </option><option value = '4.85.02'> 4.85.02 POTONGAN PENJUALAN BENANG WARNA </option><option value = '4.85.51'> 4.85.51 POTONGAN PENJUALAN BENANG - B GRADE </option><option value = '4.85.52'> 4.85.52 POTONGAN PENJUALAN BENANG WARNA - B GRADE </option><option value = '4.86.01'> 4.86.01 POTONGAN PENJUALAN KAIN GREY </option><option value = '4.86.51'> 4.86.51 POTONGAN PENJUALAN KAIN GREY - B GRADE </option><option value = '4.87.01'> 4.87.01 POTONGAN PENJUALAN KAIN STRIPPER </option><option value = '4.87.51'> 4.87.51 POTONGAN PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '4.88.01'> 4.88.01 POTONGAN PENJUALAN KAIN MATANG </option><option value = '4.88.51'> 4.88.51 POTONGAN PENJUALAN KAIN MATANG - B GRADE </option><option value = '4.89.01'> 4.89.01 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR </option><option value = '4.89.51'> 4.89.51 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR - B GRADE </option><option value = '4.90.01'> 4.90.01 POTONGAN PENJUALAN PAKAIAN JADI LOKAL </option><option value = '4.90.51'> 4.90.51 POTONGAN PENJUALAN PAKAIAN JADI LOKAL - B GRADE </option><option value = '4.91.01'> 4.91.01 POTONGAN PENJUALAN LAINNYA - DYESTUFF </option><option value = '4.91.02'> 4.91.02 POTONGAN PENJUALAN LAINNYA - CHEMICAL </option><option value = '4.91.03'> 4.91.03 POTONGAN PENJUALAN LAINNYA - ACCESSORIES </option><option value = '4.91.04'> 4.91.04 POTONGAN PENJUALAN LAINNYA - SAMPAH </option><option value = '4.92.01'> 4.92.01 POTONGAN JASA DYEING BENANG </option><option value = '4.93.01'> 4.93.01 POTONGAN JASA DYEING KAIN </option><option value = '4.94.01'> 4.94.01 POTONGAN JASA KNITTING </option><option value = '4.95.01'> 4.95.01 POTONGAN JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '4.96.01'> 4.96.01 POTONGAN JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '4.97.01'> 4.97.01 POTONGAN JASA LAINNYA </option><option value = '5.01.01'> 5.01.01 HARGA POKOK PENJUALAN BENANG GREY </option><option value = '5.01.02'> 5.01.02 HARGA POKOK PENJUALAN BENANG WARNA </option><option value = '5.01.51'> 5.01.51 HARGA POKOK PENJUALAN BENANG GREY - B GRADE </option><option value = '5.01.52'> 5.01.52 HARGA POKOK PENJUALAN BENANG WARNA - B GRADE </option><option value = '5.02.01'> 5.02.01 HARGA POKOK PENJUALAN KAIN GREY </option><option value = '5.02.51'> 5.02.51 HARGA POKOK PENJUALAN KAIN GREY - B GRADE </option><option value = '5.03.01'> 5.03.01 HARGA POKOK PENJUALAN KAIN STRIPPER </option><option value = '5.03.51'> 5.03.51 HARGA POKOK PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '5.04.01'> 5.04.01 HARGA POKOK PENJUALAN KAIN MATANG </option><option value = '5.04.51'> 5.04.51 HARGA POKOK PENJUALAN KAIN MATANG - B GRADE </option><option value = '5.05.01'> 5.05.01 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR - FOB </option><option value = '5.05.02'> 5.05.02 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR - CMT </option><option value = '5.05.51'> 5.05.51 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR FOB - B GRADE </option><option value = '5.05.52'> 5.05.52 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR CMT - B GRADE </option><option value = '5.06.01'> 5.06.01 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL FOB </option><option value = '5.06.02'> 5.06.02 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL CMT </option><option value = '5.06.51'> 5.06.51 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL FOB - B GRADE </option><option value = '5.06.52'> 5.06.52 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL CMT - B GRADE </option><option value = '5.07.01'> 5.07.01 HARGA POKOK PENJUALAN LAINNYA - DYESTUFF </option><option value = '5.07.02'> 5.07.02 HARGA POKOK PENJUALAN LAINNYA - CHEMICAL </option><option value = '5.07.03'> 5.07.03 HARGA POKOK PENJUALAN LAINNYA - ACCESSORIES </option><option value = '5.07.04'> 5.07.04 HARGA POKOK PENJUALAN LAINNYA - SAMPAH </option><option value = '5.08.01'> 5.08.01 HARGA POKOK PENDAPATAN JASA DYEING BENANG </option><option value = '5.09.01'> 5.09.01 HARGA POKOK PENDAPATAN JASA DYEING KAIN </option><option value = '5.10.01'> 5.10.01 HARGA POKOK PENDAPATAN JASA KNITTING </option><option value = '5.11.01'> 5.11.01 HARGA POKOK PENDAPATAN JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '5.12.01'> 5.12.01 HARGA POKOK PENDAPATAN JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '5.13.01'> 5.13.01 HARGA POKOK PENDAPATAN JASA LAINNYA </option><option value = '5.14.01'> 5.14.01 HARGA POKOK PENJUALAN BENANG GREY </option><option value = '5.14.02'> 5.14.02 HARGA POKOK PENJUALAN BENANG WARNA </option><option value = '5.14.51'> 5.14.51 HARGA POKOK PENJUALAN BENANG GREY - B GRADE </option><option value = '5.14.52'> 5.14.52 HARGA POKOK PENJUALAN BENANG WARNA - B GRADE </option><option value = '5.15.01'> 5.15.01 HARGA POKOK PENJUALAN KAIN GREY </option><option value = '5.15.51'> 5.15.51 HARGA POKOK PENJUALAN KAIN GREY - B GRADE </option><option value = '5.16.01'> 5.16.01 HARGA POKOK PENJUALAN KAIN STRIPPER </option><option value = '5.16.51'> 5.16.51 HARGA POKOK PENJUALAN KAIN STRIPPER - B GRADE </option><option value = '5.17.01'> 5.17.01 HARGA POKOK PENJUALAN KAIN MATANG </option><option value = '5.17.51'> 5.17.51 HARGA POKOK PENJUALAN KAIN MATANG - B GRADE </option><option value = '5.18.01'> 5.18.01 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR - FOB </option><option value = '5.18.02'> 5.18.02 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR - CMT </option><option value = '5.18.51'> 5.18.51 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR FOB - B GRADE </option><option value = '5.18.52'> 5.18.52 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR CMT - B GRADE </option><option value = '5.19.01'> 5.19.01 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL FOB </option><option value = '5.19.02'> 5.19.02 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL CMT </option><option value = '5.19.51'> 5.19.51 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL FOB - B GRADE </option><option value = '5.19.52'> 5.19.52 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL CMT - B GRADE </option><option value = '5.20.01'> 5.20.01 HARGA POKOK PENJUALAN LAINNYA - DYESTUFF </option><option value = '5.20.02'> 5.20.02 HARGA POKOK PENJUALAN LAINNYA - CHEMICAL </option><option value = '5.20.03'> 5.20.03 HARGA POKOK PENJUALAN LAINNYA - ACCESSORIES </option><option value = '5.20.04'> 5.20.04 HARGA POKOK PENJUALAN LAINNYA - SAMPAH </option><option value = '5.21.01'> 5.21.01 HARGA POKOK PENDAPATAN JASA DYEING BENANG </option><option value = '5.22.01'> 5.22.01 HARGA POKOK PENDAPATAN JASA DYEING KAIN </option><option value = '5.23.01'> 5.23.01 HARGA POKOK PENDAPATAN JASA KNITTING </option><option value = '5.24.01'> 5.24.01 HARGA POKOK PENDAPATAN JASA JAHIT PAKAIAN JADI EKSPOR CMT </option><option value = '5.25.01'> 5.25.01 HARGA POKOK PENDAPATAN JASA JAHIT PAKAIAN JADI LOKAL CMT </option><option value = '5.26.01'> 5.26.01 HARGA POKOK PENDAPATAN JASA LAINNYA </option><option value = '5.27.01'> 5.27.01 BB - CHEMICAL </option><option value = '5.27.02'> 5.27.02 BB - CHEMICAL DYESTUFF </option><option value = '5.27.03'> 5.27.03 BB - CHEMICAL CALLATOR </option><option value = '5.27.04'> 5.27.04 BB - CHEMICAL DYEING </option><option value = '5.27.05'> 5.27.05 BB - CHEMICAL FINISHING </option><option value = '5.28.01'> 5.28.01 BB - BENANG </option><option value = '5.28.02'> 5.28.02 BB - BENANG GREY </option><option value = '5.28.03'> 5.28.03 BB - BENANG WARNA </option><option value = '5.29.01'> 5.29.01 BB - GREY </option><option value = '5.30.01'> 5.30.01 BB - KAIN MATANG </option><option value = '5.31.01'> 5.31.01 BB - CHEMICAL </option><option value = '5.31.02'> 5.31.02 BB - CHEMICAL DYESTUFF </option><option value = '5.31.03'> 5.31.03 BB - CHEMICAL CALLATOR </option><option value = '5.31.04'> 5.31.04 BB - CHEMICAL DYEING </option><option value = '5.31.05'> 5.31.05 BB - CHEMICAL FINISHING </option><option value = '5.32.01'> 5.32.01 BB - BENANG </option><option value = '5.32.02'> 5.32.02 BB - BENANG GREY </option><option value = '5.32.03'> 5.32.03 BB - BENANG WARNA </option><option value = '5.33.01'> 5.33.01 BB - GREY </option><option value = '5.34.01'> 5.34.01 BB - KAIN MATANG </option><option value = '5.35.01'> 5.35.01 BP - DUS </option><option value = '5.35.02'> 5.35.02 BP - PLASTIK </option><option value = '5.35.03'> 5.35.03 BP - CONES </option><option value = '5.35.04'> 5.35.04 BP - AKSESORIS - SEWING </option><option value = '5.35.05'> 5.35.05 BP - AKSESORIS - PACKING </option><option value = '5.36.01'> 5.36.01 BP - DUS </option><option value = '5.36.02'> 5.36.02 BP - PLASTIK </option><option value = '5.36.03'> 5.36.03 BP - CONES </option><option value = '5.36.04'> 5.36.04 BP - AKSESORIS - SEWING </option><option value = '5.36.05'> 5.36.05 BP - AKSESORIS - PACKING </option><option value = '5.40.01'> 5.40.01 BEBAN GAJI & UPAH TENAGA KERJA LANGSUNG </option><option value = '5.41.01'> 5.41.01 BEBAN TUNJANGAN TENAGA KERJA LANGSUNG </option><option value = '5.42.01'> 5.42.01 BEBAN LEMBUR TENAGA KERJA LANGSUNG </option><option value = '5.43.01'> 5.43.01 BPJS KETENAGAKERJAAN TENAGA KERJA LANGSUNG </option><option value = '5.43.02'> 5.43.02 BPJS KESEHATAN TENAGA KERJA LANGSUNG </option><option value = '5.44.01'> 5.44.01 THR TENAGA KERJA LANGSUNG </option><option value = '5.44.02'> 5.44.02 BONUS TENAGA KERJA LANGSUNG </option><option value = '5.45.01'> 5.45.01 BEBAN MANFAAT KARYAWAN TENAGA KERJA LANGSUNG </option><option value = '5.50.01'> 5.50.01 BEBAN GAJI & UPAH TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.51.01'> 5.51.01 BEBAN TUNJANGAN TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.52.01'> 5.52.01 BEBAN LEMBUR TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.53.01'> 5.53.01 BPJS KETENAGAKERJAAN TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.53.02'> 5.53.02 BPJS KESEHATAN TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.54.01'> 5.54.01 THR TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.54.02'> 5.54.02 BONUS TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.55.01'> 5.55.01 BEBAN MANFAAT KARYAWAN TENAGA KERJA TIDAK LANGSUNG </option><option value = '5.69.01'> 5.69.01 BEBAN MAKLOON DYEING BENANG </option><option value = '5.69.02'> 5.69.02 BEBAN MAKLOON DYEING KAIN </option><option value = '5.69.03'> 5.69.03 BEBAN MAKLOON KNITTING </option><option value = '5.69.04'> 5.69.04 BEBAN MAKLOON PAKAIAN JADI </option><option value = '5.69.05'> 5.69.05 BEBAN MAKLOON PRINTING </option><option value = '5.69.06'> 5.69.06 BEBAN MAKLOON EMBRODEIRY </option><option value = '5.69.07'> 5.69.07 BEBAN MAKLOON WASHING </option><option value = '5.69.08'> 5.69.08 BEBAN MAKLOON KNITTING VIETER BAND </option><option value = '5.69.09'> 5.69.09 BEBAN MAKLOON BUBUT </option><option value = '5.69.10'> 5.69.10 BEBAN MAKLOON PAINTING </option><option value = '5.69.11'> 5.69.11 BEBAN MAKLOON LASER CUTTING </option><option value = '5.69.12'> 5.69.12 BEBAN MAKLOON BONDING </option><option value = '5.69.13'> 5.69.13 BEBAN MAKLOON HEATSEAL </option><option value = '5.69.14'> 5.69.14 BEBAN MAKLOON QUILTING </option><option value = '5.69.97'> 5.69.97 BEBAN MAKLOON KAIN </option><option value = '5.69.98'> 5.69.98 BEBAN MAKLOON AKSESORIS </option><option value = '5.69.99'> 5.69.99 BEBAN MAKLOON LAINNYA </option><option value = '5.70.01'> 5.70.01 BEBAN ENERGI - BATUBARA </option><option value = '5.70.02'> 5.70.02 BEBAN ENERGI - SOLAR </option><option value = '5.70.03'> 5.70.03 BEBAN ENERGI - ELPIJI </option><option value = '5.71.01'> 5.71.01 CHEMICAL IPAL </option><option value = '5.71.02'> 5.71.02 BEBAN BUANG LUMPUR </option><option value = '5.71.03'> 5.71.03 BEBAN BUANG ABU - LUMPUR </option><option value = '5.71.04'> 5.71.04 BEBAN BUANG ABU - BATU BARA </option><option value = '5.71.05'> 5.71.05 BEBAN UJI LAB LIMBAH AIR </option><option value = '5.71.99'> 5.71.99 BEBAN PENGOLAHAN LIMBAH LAINNYA </option><option value = '5.72.01'> 5.72.01 BEBAN SPAREPARTS </option><option value = '5.73.01'> 5.73.01 BEBAN IMPOR MESIN </option><option value = '5.73.02'> 5.73.02 BEBAN IMPOR SPAREPARTS </option><option value = '5.73.03'> 5.73.03 BEBAN IMPOR BAHAN BAKU </option><option value = '5.73.04'> 5.73.04 BEBAN IMPOR BAHAN PEMBANTU </option><option value = '5.74.01'> 5.74.01 BEBAN PENGUJIAN KAIN </option><option value = '5.74.99'> 5.74.99 BEBAN PENGUJIAN DAN PENELITIAN LAINNYA </option><option value = '5.75.01'> 5.75.01 BEBAN SEWA TANAH & BANGUNAN </option><option value = '5.75.02'> 5.75.02 BEBAN SEWA MESIN </option><option value = '5.76.01'> 5.76.01 BEBAN LISTRIK PABRIK </option><option value = '5.77.01'> 5.77.01 BEBAN TELEPON PABRIK </option><option value = '5.77.02'> 5.77.02 BEBAN INTERNET PABRIK </option><option value = '5.78.01'> 5.78.01 BEBAN IURAN AIR PJT </option><option value = '5.78.02'> 5.78.02 BEBAN PAJAK AIR PERMUKAAN </option><option value = '5.78.99'> 5.78.99 BEBAN AIR PABRIK LAINNYA </option><option value = '5.80.01'> 5.80.01 BEBAN PEMELIHARAAN BANGUNAN </option><option value = '5.80.11'> 5.80.11 BEBAN PEMELIHARAAN INSTALASI LISTRIK </option><option value = '5.80.12'> 5.80.12 BEBAN PEMELIHARAAN INSTALASI AIR </option><option value = '5.80.21'> 5.80.21 BEBAN PEMELIHARAAN MESIN </option><option value = '5.80.31'> 5.80.31 BEBAN PEMELIHARAAN PERALATAN PABRIK </option><option value = '5.80.41'> 5.80.41 BEBAN PEMELIHARAAN KENDARAAN </option><option value = '5.81.01'> 5.81.01 BEBAN ASURANSI BANGUNAN </option><option value = '5.81.11'> 5.81.11 BEBAN ASURANSI INSTALASI LISTRIK </option><option value = '5.81.12'> 5.81.12 BEBAN ASURANSI INSTALASI AIR </option><option value = '5.81.21'> 5.81.21 BEBAN ASURANSI MESIN </option><option value = '5.81.31'> 5.81.31 BEBAN ASURANSI PERALATAN PABRIK </option><option value = '5.81.41'> 5.81.41 BEBAN ASURANSI KENDARAAN </option><option value = '5.82.01'> 5.82.01 BEBAN KEPERLUAN KANTOR </option><option value = '5.82.02'> 5.82.02 BEBAN PEMAKAIAN ATK </option><option value = '5.82.03'> 5.82.03 BEBAN FOTOKOPI </option><option value = '5.83.01'> 5.83.01 TRAINING KARYAWAN PABRIK </option><option value = '5.83.02'> 5.83.02 SERAGAM DAN PERLENGKAPAN KERJA KARYAWAN </option><option value = '5.83.03'> 5.83.03 BEBAN KESEHATAN KARYAWAN </option><option value = '5.83.04'> 5.83.04 BEBAN KECELAKAAN KERJA </option><option value = '5.84.01'> 5.84.01 BEBAN TRANSPORTASI </option><option value = '5.84.02'> 5.84.02 BEBAN PERJALANAN DINAS </option><option value = '5.84.03'> 5.84.03 BEBAN EKSPEDISI ANGKUTAN </option><option value = '5.85.01'> 5.85.01 BEBAN KEPERLUAN PABRIK </option><option value = '5.86.01'> 5.86.01 BEBAN PERIZINAN </option><option value = '5.86.02'> 5.86.02 BEBAN RETRIBUSI </option><option value = '5.86.03'> 5.86.03 BEBAN IURAN </option><option value = '5.86.04'> 5.86.04 BEBAN SUMBANGAN </option><option value = '5.87.01'> 5.87.01 BEBAN PENYUSUTAN BANGUNAN </option><option value = '5.87.11'> 5.87.11 BEBAN PENYUSUTAN INSTALASI LISTRIK </option><option value = '5.87.12'> 5.87.12 BEBAN PENYUSUTAN INSTALASI AIR </option><option value = '5.87.21'> 5.87.21 BEBAN PENYUSUTAN MESIN </option><option value = '5.87.31'> 5.87.31 BEBAN PENYUSUTAN PERALATAN PABRIK </option><option value = '5.87.41'> 5.87.41 BEBAN PENYUSUTAN KENDARAAN </option><option value = '5.87.51'> 5.87.51 BEBAN PENYUSUTAN PERALATAN KANTOR </option><option value = '5.87.52'> 5.87.52 BEBAN PENYUSUTAN PERALATAN IT </option><option value = '5.87.91'> 5.87.91 BEBAN AMORTISASI PERANGKAT LUNAK </option><option value = '5.99.01'> 5.99.01 BEBAN PABRIK LAINNYA </option><option value = '5.99.10'> 5.99.10 BEBAN PENYESUAIAN PERSEDIAAN KAIN </option><option value = '5.99.11'> 5.99.11 BEBAN PENYESUAIAN PERSEDIAAN AKSESORIS </option><option value = '5.99.12'> 5.99.12 BEBAN PENYESUAIAN PERSEDIAAN DALAM PROSES </option><option value = '5.99.13'> 5.99.13 BEBAN PENYESUAIAN PERSEDIAAN BARANG JADI </option><option value = '5.99.99'> 5.99.99 BIAYA PRODUKSI BULAN BERJALAN </option><option value = '6.01.01'> 6.01.01 BEBAN GAJI & UPAH </option><option value = '6.02.02'> 6.02.02 BEBAN TUNJANGAN </option><option value = '6.03.03'> 6.03.03 BEBAN LEMBUR </option><option value = '6.04.01'> 6.04.01 BEBAN BPJS KETENAGAKERJAAN </option><option value = '6.04.02'> 6.04.02 BEBAN BPJS KESEHATAN </option><option value = '6.05.01'> 6.05.01 BEBAN THR </option><option value = '6.05.02'> 6.05.02 BEBAN BONUS </option><option value = '6.06.01'> 6.06.01 BEBAN MANFAAT KARYAWAN </option><option value = '6.10.01'> 6.10.01 BEBAN PROMOSI DAN IKLAN </option><option value = '6.11.01'> 6.11.01 BEBAN EKSPEDISI ANGKUTAN </option><option value = '6.12.01'> 6.12.01 BEBAN EKSPOR </option><option value = '6.12.02'> 6.12.02 BEBAN LC </option><option value = '6.13.01'> 6.13.01 BEBAN PIUTANG TIDAK TERTAGIH </option><option value = '6.14.01'> 6.14.01 BEBAN KLAIM PENJUALAN </option><option value = '6.14.02'> 6.14.02 BEBAN PINALTI PENJUALAN </option><option value = '6.14.03'> 6.14.03 BEBAN KOMISI PENJUALAN </option><option value = '6.15.01'> 6.15.01 BEBAN SAMPEL </option><option value = '6.15.02'> 6.15.02 BEBAN ENTERTAINMENT </option><option value = '6.16.01'> 6.16.01 BEBAN PEMELIHARAAN BANGUNAN </option><option value = '6.16.11'> 6.16.11 BEBAN PEMELIHARAAN INSTALASI LISTRIK </option><option value = '6.16.12'> 6.16.12 BEBAN PEMELIHARAAN INSTALASI AIR </option><option value = '6.16.21'> 6.16.21 BEBAN PEMELIHARAAN MESIN </option><option value = '6.16.41'> 6.16.41 BEBAN PEMELIHARAAN KENDARAAN </option><option value = '6.16.51'> 6.16.51 BEBAN PEMELIHARAAN PERALATAN KANTOR </option><option value = '6.17.01'> 6.17.01 BEBAN PENYUSUTAN BANGUNAN </option><option value = '6.17.11'> 6.17.11 BEBAN PENYUSUTAN INSTALASI LISTRIK </option><option value = '6.17.12'> 6.17.12 BEBAN PENYUSUTAN INSTALASI AIR </option><option value = '6.17.21'> 6.17.21 BEBAN PENYUSUTAN MESIN </option><option value = '6.17.41'> 6.17.41 BEBAN PENYUSUTAN KENDARAAN </option><option value = '6.17.51'> 6.17.51 BEBAN PENYUSUTAN PERALATAN KANTOR </option><option value = '6.17.52'> 6.17.52 BEBAN PENYUSUTAN PERALATAN IT </option><option value = '6.17.91'> 6.17.91 BEBAN AMORTISASI PERANGKAT LUNAK </option><option value = '6.18.01'> 6.18.01 BEBAN ASURANSI BANGUNAN </option><option value = '6.18.11'> 6.18.11 BEBAN ASURANSI INSTALASI LISTRIK </option><option value = '6.18.12'> 6.18.12 BEBAN ASURANSI INSTALASI AIR </option><option value = '6.18.21'> 6.18.21 BEBAN ASURANSI MESIN </option><option value = '6.18.41'> 6.18.41 BEBAN ASURANSI KENDARAAN </option><option value = '6.18.51'> 6.18.51 BEBAN ASURANSI PERALATAN KANTOR </option><option value = '6.19.01'> 6.19.01 BEBAN KEPERLUAN KANTOR </option><option value = '6.19.02'> 6.19.02 BEBAN PEMAKAIAN ATK </option><option value = '6.19.03'> 6.19.03 BEBAN FOTOKOPI </option><option value = '6.20.01'> 6.20.01 BEBAN TRAINING KARYAWAN </option><option value = '6.21.01'> 6.21.01 BEBAN TRANSPORTASI </option><option value = '6.21.02'> 6.21.02 BEBAN PERJALANAN DINAS </option><option value = '6.22.01'> 6.22.01 BEBAN RUMAH TANGGA KANTOR </option><option value = '6.23.01'> 6.23.01 BEBAN PERIZINAN </option><option value = '6.23.02'> 6.23.02 BEBAN RETRIBUSI </option><option value = '6.23.03'> 6.23.03 BEBAN IURAN </option><option value = '6.23.04'> 6.23.04 BEBAN SUMBANGAN </option><option value = '6.24.01'> 6.24.01 BEBAN SEWA KANTOR </option><option value = '6.25.01'> 6.25.01 BEBAN LISTRIK KANTOR </option><option value = '6.26.01'> 6.26.01 BEBAN TELEPON KANTOR </option><option value = '6.26.02'> 6.26.02 BEBAN INTERNET KANTOR </option><option value = '6.28.01'> 6.28.01 BEBAN JASA PROFESIONAL </option><option value = '6.27.01'> 6.27.01 BEBAN AIR KANTOR </option><option value = '6.29.01'> 6.29.01 BEBAN PENJUALAN LAINNYA </option><option value = '7.30.01'> 7.30.01 BEBAN GAJI & UPAH </option><option value = '7.31.01'> 7.31.01 BEBAN TUNJANGAN </option><option value = '7.32.01'> 7.32.01 BEBAN LEMBUR </option><option value = '7.33.01'> 7.33.01 BEBAN BPJS KETENAGAKERJAAN </option><option value = '7.33.02'> 7.33.02 BEBAN BPJS KESEHATAN </option><option value = '7.34.01'> 7.34.01 BEBAN THR </option><option value = '7.34.02'> 7.34.02 BEBAN BONUS </option><option value = '7.35.01'> 7.35.01 BEBAN MANFAAT KARYAWAN </option><option value = '7.40.01'> 7.40.01 BEBAN PAJAK </option><option value = '7.41.01'> 7.41.01 BEBAN JASA PROFESIONAL </option><option value = '7.42.01'> 7.42.01 BEBAN ENTERTAINMENT </option><option value = '7.43.01'> 7.43.01 BEBAN SEWA KANTOR </option><option value = '7.43.02'> 7.43.02 BEBAN SEWA PERALATAN KANTOR </option><option value = '7.44.01'> 7.44.01 BEBAN LISTRIK KANTOR </option><option value = '7.45.01'> 7.45.01 BEBAN TELEPON KANTOR </option><option value = '7.45.02'> 7.45.02 BEBAN INTERNET KANTOR </option><option value = '7.46.01'> 7.46.01 BEBAN AIR KANTOR </option><option value = '7.47.01'> 7.47.01 BEBAN PEMELIHARAAN BANGUNAN </option><option value = '7.47.11'> 7.47.11 BEBAN PEMELIHARAAN INSTALASI LISTRIK </option><option value = '7.47.12'> 7.47.12 BEBAN PEMELIHARAAN INSTALASI AIR </option><option value = '7.47.21'> 7.47.21 BEBAN PEMELIHARAAN MESIN </option><option value = '7.47.41'> 7.47.41 BEBAN PEMELIHARAAN KENDARAAN </option><option value = '7.47.51'> 7.47.51 BEBAN PEMELIHARAAN PERALATAN KANTOR </option><option value = '7.48.01'> 7.48.01 BEBAN PENYUSUTAN BANGUNAN </option><option value = '7.48.11'> 7.48.11 BEBAN PENYUSUTAN INSTALASI LISTRIK </option><option value = '7.48.12'> 7.48.12 BEBAN PENYUSUTAN INSTALASI AIR </option><option value = '7.48.21'> 7.48.21 BEBAN PENYUSUTAN MESIN </option><option value = '7.48.41'> 7.48.41 BEBAN PENYUSUTAN KENDARAAN </option><option value = '7.48.51'> 7.48.51 BEBAN PENYUSUTAN PERALATAN KANTOR </option><option value = '7.48.52'> 7.48.52 BEBAN PENYUSUTAN PERALATAN IT </option><option value = '7.48.91'> 7.48.91 BEBAN AMORTISASI PERANGKAT LUNAK </option><option value = '7.49.01'> 7.49.01 BEBAN ASURANSI BANGUNAN </option><option value = '7.49.11'> 7.49.11 BEBAN ASURANSI INSTALASI LISTRIK </option><option value = '7.49.12'> 7.49.12 BEBAN ASURANSI INSTALASI AIR </option><option value = '7.49.21'> 7.49.21 BEBAN ASURANSI MESIN </option><option value = '7.49.41'> 7.49.41 BEBAN ASURANSI KENDARAAN </option><option value = '7.49.51'> 7.49.51 BEBAN ASURANSI PERALATAN KANTOR </option><option value = '7.50.01'> 7.50.01 BEBAN KEPERLUAN KANTOR </option><option value = '7.50.02'> 7.50.02 BEBAN PEMAKAIAN ATK </option><option value = '7.50.03'> 7.50.03 BEBAN FOTOKOPI </option><option value = '7.51.01'> 7.51.01 BEBAN TRAINING KARYAWAN </option><option value = '7.52.01'> 7.52.01 BEBAN TRANSPORTASI </option><option value = '7.52.02'> 7.52.02 BEBAN PERJALANAN DINAS </option><option value = '7.53.01'> 7.53.01 BEBAN RUMAH TANGGA KANTOR </option><option value = '7.54.01'> 7.54.01 BEBAN PERIZINAN </option><option value = '7.54.02'> 7.54.02 BEBAN RETRIBUSI </option><option value = '7.54.03'> 7.54.03 BEBAN IURAN </option><option value = '7.54.04'> 7.54.04 BEBAN SUMBANGAN </option><option value = '7.99.01'> 7.99.01 BEBAN ADMINISTRASI & UMUM LAINNYA </option><option value = '8.01.01'> 8.01.01 LABA / (RUGI) PENJUALAN ASET TETAP </option><option value = '8.02.01'> 8.02.01 PENJUALAN SPAREPARTS </option><option value = '8.03.01'> 8.03.01 PENJUALAN LAIN-LAIN </option><option value = '8.04.01'> 8.04.01 PENDAPATAN JASA GIRO </option><option value = '8.05.01'> 8.05.01 PENDAPATAN SEWA </option><option value = '8.06.01'> 8.06.01 PENDAPATAN LAIN-LAIN </option><option value = '8.50.01'> 8.50.01 BEBAN BUNGA BANK </option><option value = '8.50.02'> 8.50.02 BEBAN BUNGA PEMEGANG SAHAM/DIREKSI </option><option value = '8.50.99'> 8.50.99 BEBAN BUNGA LAIN-LAIN </option><option value = '8.51.01'> 8.51.01 BEBAN ADMINISTRASI BANK </option><option value = '8.51.02'> 8.51.02 BEBAN PROVISI BANK </option><option value = '8.51.03'> 8.51.03 BEBAN ADMINISTRASI REKENING </option><option value = '8.52.01'> 8.52.01 LABA / (RUGI) SELISIH KURS </option><option value = '8.53.01'> 8.53.01 PEMBULATAN </option><option value = '8.54.01'> 8.54.01 BEBAN LAIN-LAIN </option><option value = '9.10.01'> 9.10.01 PAJAK KINI </option><option value = '9.10.02'> 9.10.02 PAJAK TANGGUHAN </option> </select>";
	var cost = "<select class='form-control select2bs4' name='cost' id='cost' style='width: 250px'> <option value='-' > - </option> <option value='01'> CUTTING </option><option value='02'> DISTRIBUTION </option><option value='03'> HEAT SEAL </option><option value='11'> SEWING </option><option value='12'> BARTEX </option><option value='21'> STEAM </option><option value='22'> FINISHING </option><option value='23'> PACKING </option><option value='31'> QUALITY CONTROL </option><option value='32'> MECHANIC </option><option value='33'> PPIC </option><option value='34'> LABORATORY </option><option value='35'> INDUSTRIAL ENGINERING </option><option value='36'> EXPEDITION </option><option value='37'> FABRICS WAREHOUSE </option><option value='38'> ACCESSORIES WAREHOUSE </option><option value='39'> FINISHED GOOD WAREHOUSE </option><option value='40'> SPAREPART WAREHOUSE </option><option value='41'> SPOT CLEANING </option><option value='60'> MANAGEMENT - FACTORY </option><option value='61'> MARKETING - TEAM A </option><option value='62'> MARKETING - TEAM B </option><option value='63'> MARKETING - TEAM C </option><option value='71'> EXPORT & IMPORT </option><option value='72'> PURCHASING </option><option value='73'> RESEARCH & DEVELOPMENT </option><option value='74'> SAMPLE ROOM </option><option value='81'> FINANCE, ACCOUNTING & TAX </option><option value='82'> INTERNAL AUDIT </option><option value='83'> HUMAN RESOURCE & DEVELOPMENT </option><option value='84'> GENERAL AFFAIR </option><option value='85'> INFORMATION TECHNOLOGY </option><option value='86'> COMPLIANCE </option><option value='87'> SYSTEM DEVELOPMENT </option><option value='99'> DIRECTOR </option> </select>";
	$.ajax({		
		url: "load_invoice_detail_alo/",
		data: { id_customer: $('#custmr').val() },
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				let displayLabel = '';
				if (item.profit_center === 'NAG') {
					displayLabel = 'NIRWANA ALABARE GARMENT';
				} else if (item.profit_center === 'NAK') {
					displayLabel = 'NIRWANA ALABARE KNITTING';
				}
				trHTML += '<tr>';		
				trHTML += '<td width = "300px"><input type="hidden" value="'+ item.no_coa +'" class="form-control" id="stylein" name="stylein" style="width: 300px;" autocomplete="off" readonly>'+ '<input type="hidden" value="'+ (item.nama_coa || '') +'" name="nama_coa">'
					// Baris Proforma Invoice membawa COA PPN & porsi DPP-nya: yang
					// dilunasi tagihan penuh, tapi di jurnal cuma DPP yang masuk uang
					// muka - PPN-nya ke VAT OUT.
					+ '<input type="hidden" value="'+ (item.coa_ppn || '') +'" name="coa_ppn">'
					+ '<input type="hidden" value="'+ (item.nama_coa_ppn || '') +'" name="nama_coa_ppn">'
					+ '<input type="hidden" value="'+ (item.dpp_rasio || '') +'" name="dpp_rasio">' + (item.coa || item.no_coa || '-') + '</td>';		
				trHTML += '<td style="width: 300px;"><input type="text" value="-" class="form-control" style="width: 250px;"  autocomplete="off" readonly></td>';
				// Jenis PI-nya ikut dipajang di bawah nomornya - nomor PI NON SO
				// bentuknya sama dengan nomor invoice biasa.
				trHTML += '<td><input type="text" value="'+ item.ref_number +'" class="form-control" id="stylein" name="stylein" style="width: 180px; text-align: center;"  autocomplete="off" readonly>'
					+ (item.type_pi ? '<span class="alo-tag-pi">' + item.type_pi + '</span>' : '')
					+ '</td>';
				trHTML += '<td><input type="text" value="'+ item.ref_date +'" class="form-control" id="stylein" name="stylein" style="width: 150px; text-align: center;"  autocomplete="off" readonly></td>';
				trHTML += '<td><input type="text" value="'+ item.due_date +'" class="form-control" id="stylein" name="stylein" style="width: 150px; text-align: center;"  autocomplete="off" readonly></td>';
				trHTML += '<td><input type="text" value="'+ item.total +'" class="form-control" id="stylein" name="stylein" style="width: 180px; text-align: center;"  autocomplete="off" readonly></td>';
				trHTML += '<td><input type="text" value="'+ item.eqp_idr +'" class="form-control" id="stylein" name="stylein" style="width: 180px; text-align: center;"  autocomplete="off" readonly></td>';
				trHTML += '<td><input type="text" value="'+ item.amount +'" class="form-control" id="stylein" name="stylein" style="width: 180px; text-align: center;" oninput="modal_input_amt(value)" autocomplete="off"></td>';										    					
				trHTML += '<td ><input type="text" class="form-control" style="width: 300px;text-align: center;" id="desc" name="desc"  autocomplete="off"></td>';
				trHTML += '<td>' +
				'<input type="hidden" value="' + item.profit_center + '" name="profit_center">' +
				'<input type="text" value="' + displayLabel + '" class="form-control" style="width: 300px; text-align: center;" readonly>' +
'</td>';						// trHTML += '<td><input type="text" value="'+ item.nama_coa +'" class="form-control" id="stylein" name="stylein" style="width: 180px; text-align: center;"  autocomplete="off" readonly></td>';											
trHTML += '</tr>';

});
			$('#table-sj').append(trHTML);
						// Ringkasannya dihitung dari tabel ini, jadi tiap kali tabelnya
						// selesai dimuat angkanya diperbarui - termasuk sesudah Add Data.
						modal_input_amt();
                        //Grand Total SO Proforma
						// sum_grandtotal_proforma(); 

					},
					error: function (jqXHR, textStatus, errorThrown) {
						nag_pesan('Error get data from ajax');
					}
				});  	  	

}

//ubah desember
// Alamat daftar Alokasi dikirim dari view (ALO_URL_LIST); kalau layarnya
// dibuka tanpa itu, dipakai alamat bawaannya.
function alo_tujuan_daftar() {
	return (typeof ALO_URL_LIST !== 'undefined' && ALO_URL_LIST) ? ALO_URL_LIST : '';
}

// Konfirmasi sebelum menyimpan. Dulu modal bootstrap sendiri - tampilannya
// beda dari layar ini, jadi disamakan dengan dialog lain.
function alo_konfirmasi_simpan() {
	var nomor = $('[name="alk_number"]').val();
	if (typeof Swal === 'undefined') { save_alokasi(); return; }
	Swal.fire({
		icon: 'question',
		title: 'Save Alokasi',
		html: 'Alokasi <b>' + nomor + '</b> will be saved and posted.',
		customClass: { popup: 'dn-swal' },
		showCancelButton: true,
		confirmButtonText: '<i class="fa fa-save"></i> Save',
		cancelButtonText: 'Cancel',
		reverseButtons: true,
		allowOutsideClick: false
	}).then(function (pilih) {
		if (pilih && pilih.isConfirmed) { save_alokasi(); }
	});
}

// Jurnal alokasi dibentuk dua kiriman terpisah (debit & kredit), jadi
// separuhnya bisa hilang tanpa ada yang melapor gagal. Servernya ditanya
// sekali: barisnya ada, dua sisinya ada, dan debit = kredit?
// Jawaban yang tidak terbaca dianggap "tidak bisa dipastikan", BUKAN "hilang" -
// kalau yang bermasalah cuma pemeriksanya, halamannya tidak usah ditahan.
function alo_periksa_jurnal(no_alk) {
	return new Promise(function (selesai) {
		$.ajax({
			url: 'cek_jurnal_alokasi/',
			type: 'GET',
			data: { no_alk: no_alk },
			dataType: 'JSON'
		}).done(function (j) {
			selesai(j && typeof j.ok !== 'undefined' ? j : null);
		}).fail(function () {
			selesai(null);
		});
	});
}

// Sama dengan delete_kwt_detail_temporary(), tapi bisa ditunggu - dipakai di
// akhir save_alokasi(), sesudah barisnya tidak dibaca lagi. Gagalnya tidak
// dipersoalkan: tabel sementara yang tidak terhapus paling-paling ikut terbawa
// ke alokasi berikutnya, bukan salah angka di buku besar.
function alo_bersihkan_temp() {
	return new Promise(function (selesai) {
		$.ajax({
			url: 'delete_kwt_detail_temporary/',
			type: 'GET',
			dataType: 'JSON'
		}).always(function () { selesai(); });
	});
}

async function save_alokasi() {
	var nomor = $('[name="alk_number"]').val();

	// Satu per satu sampai selesai - header dulu, baru detail & jurnalnya.
	// Halamannya baru boleh pindah sesudah semuanya terkirim.

	// Satu langkah yang gagal TIDAK menghentikan langkah berikutnya: jurnal
	// debit & kreditnya dikirim terpisah, jadi berhenti di tengah malah
	// meninggalkan separuh jurnal - lebih berbahaya daripada mencoba semuanya
	// lalu melapor. Kiriman juga bisa ditolak walaupun datanya sudah tersimpan
	// (jawaban yang tidak terbaca sebagai JSON dianggap gagal oleh jQuery).
	var langkahSimpan = [
		['allocation', simpanalokasi],
		['allocation lines', simpan_alokasi_detail],
		['journal (debit)', at_debit_alokasi],
		['journal (credit)', at_credit_alokasi]
	];
	var belumPasti = [];
	for (var i = 0; i < langkahSimpan.length; i++) {
		try {
			await langkahSimpan[i][1]();
		} catch (e) {
			belumPasti.push(langkahSimpan[i][0]);
		}
	}

	if (belumPasti.length) {
		// Sengaja tidak bilang "gagal": datanya bisa saja sudah tersimpan,
		// yang tidak pasti cuma jawabannya. Halamannya ditahan di sini supaya
		// jurnalnya bisa diperiksa dulu.
		nag_pesan('Alokasi ' + nomor + ' was sent, but these steps did not confirm: '
			+ belumPasti.join(', ') + '.<br>Please check the journal of this allocation before leaving this page.',
			'Not confirmed', 'warning');
		return;
	}

	// Jurnalnya diperiksa sekali lagi dari sisi server sebelum halaman ini
	// dilepas. Debit & kreditnya dikirim dua kiriman terpisah, jadi separuhnya
	// masih bisa hilang walaupun tidak ada langkah yang melapor gagal (mis.
	// jaringan terputus sesudah permintaannya sampai). Lebih baik ketahuan
	// sekarang daripada ketemu nanti waktu tutup buku.
	var jurnal = await alo_periksa_jurnal(nomor);
	if (jurnal && jurnal.ok === false) {
		nag_pesan(jurnal.pesan
			+ '<br>Please check the journal of this allocation before leaving this page.',
			'Journal incomplete', 'warning');
		return;
	}

	// Tabel sementaranya dibersihkan DI SINI, bukan di dalam simpanalokasi():
	// barisnya masih dibaca langkah-langkah sesudahnya.
	await alo_bersihkan_temp();

	var tujuan = alo_tujuan_daftar();
	if (!tujuan) {
		// Layar lama yang ikut memakai fungsi ini (update due date, reverse)
		// tidak mengirim alamat daftar. Di sana perilakunya dikembalikan
		// seperti dulu: modalnya ditutup lalu halamannya dimuat ulang -
		// pemuatan ulang itu tadinya dilakukan simpanalokasi(), dipindah ke
		// sini supaya tidak lagi membatalkan langkah yang belum selesai.
		$('#modal-simpan-alokasi').modal('hide');
		window.location.href = window.location.href;
		return;
	}

	if (typeof Swal === 'undefined') { window.location.href = tujuan; return; }
	await Swal.fire({
		icon: 'success',
		title: 'Alokasi saved',
		html: 'Alokasi <b>' + nomor + '</b> has been saved.',
		customClass: { popup: 'dn-swal' },
		confirmButtonText: '<i class="fa fa-list"></i> Back to List',
		allowOutsideClick: false,
		allowEscapeKey: false
	});
	window.location.href = tujuan;
}

//ubah desember
function at_debit_alokasi() {

    var data = [];
    var cust_ctg = '';
    var rate = 0;
    var total_idr = 0;

    var id_cust    = $('[name="customer"]').val();
    var inv_rate   = $('[name="rate"]').val();
    // Mata uangnya ikut BANK-nya (#currn) - sama dengan yang disimpan di kepala
    // alokasi. Dropdown "Payment With" bawaannya IDR dan sering tidak diubah,
    // jadi alokasi dari bank USD dulu tercatat IDR dengan kurs 1 dan nilai
    // rupiahnya tidak ikut dikonversi. Layar lama yang ikut memakai fungsi ini
    // tidak punya #currn - di sana dropdown itu tetap dipakai seperti dulu.
    var inv_curr   = $('[name="currn"]').val() || $('[name="pay_type"]').val();
    var buyer      = $('[name="cust"]').val();
    var kata1      = "PELUNASAN PIUTANG USAHA DARI";
    var keter      = kata1 + ' ' + buyer;

    // Tentukan kategori customer
    if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
        cust_ctg = 'Related Party';
    } else {
        cust_ctg = 'Third Party';
    }

    // Rate
    if (inv_curr == 'IDR') {
        rate = 1;
    } else {
        rate = inv_rate;
    }

    // ðŸ”¥ STEP 1: Grouping per profit center
    var table = document.getElementById("table-sj");
    var grouping = {};  // object untuk group

    for (var i = 1; i < table.rows.length; i++) {
        var amount = parseFloat(table.rows[i].cells[7].children[0].value || 0);
        var profit_center = table.rows[i].cells[9].children[0].value || "-";

        if (!grouping[profit_center]) {
            grouping[profit_center] = 0;
        }
        grouping[profit_center] += amount;
    }

    // ðŸ”¥ STEP 2: Convert hasil grouping jadi array data
    Object.keys(grouping).forEach(function(pc) {
        var total = grouping[pc];
        // Jumlahnya bisa minus kalau barisnya koreksi. Nilai minus tidak
        // ditulis apa adanya - sisinya yang dibalik, nilainya tetap positif.
        if (!total) { return; }
        var ke_debit = total > 0;
        total = Math.abs(total);
        var total_idr = total * rate;

        data.push({
            "no_journal": $('#alk_number').val(),
            "tgl_journal": $('#alo_date').val(),
            "type_journal": 'Alokasi',
            "no_coa": '1.90.02',
            "nama_coa": 'POS SILANG PIUTANG USAHA',
            "no_costcenter": '-',
            "nama_costcenter": '-',
            "reff_doc": '-',
            "reff_date": '',
            "buyer": buyer,
            "no_ws": '',
            "curr": inv_curr,
            "rate": rate,
            "debit": ke_debit ? total : 0,
            "credit": ke_debit ? 0 : total,
            "debit_idr": ke_debit ? total_idr : 0,
            "credit_idr": ke_debit ? 0 : total_idr,
            "status": 'POST',
            "keterangan": keter,
            "create_by": '',
            "create_date": '',
            "approve_by": '',
            "approve_date": '',
            "cancel_by": '',
            "cancel_date": '',
            "profit_center": pc
        });
    });

    var formData = {
        'data_table': data
    };

    console.log("ðŸš€ Data yang akan dikirim:", formData);

    // ðŸ”¥ STEP 3: Simpan via AJAX
    // Kirimannya dikembalikan supaya pemanggilnya bisa menunggu sampai
    // selesai sebelum pindah halaman.
    return $.ajax({
        url: "at_debit_inv/",
        type: "POST",
        data: formData,
        dataType: "JSON",
        success: function (data) {
            if (data.status) {
                // nag_pesan('Success Update Invoice Header');
            } else {
                // nag_pesan('Error Update Invoice Header');
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            // nag_pesan('Error Update Invoice Header ' + jqXHR.responseText);
        }
    });

}


//ubah desember
function update_coaname() { 

	$.ajax({						
		url: "update_coaname/",
		type: "GET",				
		dataType: "JSON",
		success: function (data) {
			
			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success update Table Temporary'			     
			} else {
				msg = 'Error update Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});
	
}


//ubah desember
function at_credit_alokasi() 
{ 	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];
			rate = 0;
			total_idr = 0;
			var keterangan = '';		

			var inv_rate 	 	= $('[name="rate"]').val();
			// Mata uangnya ikut BANK-nya (#currn) - sama dengan yang disimpan di kepala
			// alokasi. Dropdown "Payment With" bawaannya IDR dan sering tidak diubah,
			// jadi alokasi dari bank USD dulu tercatat IDR dengan kurs 1 dan nilai
			// rupiahnya tidak ikut dikonversi. Layar lama yang ikut memakai fungsi ini
			// tidak punya #currn - di sana dropdown itu tetap dipakai seperti dulu.
			var inv_curr 	 	= $('[name="currn"]').val() || $('[name="pay_type"]').val();
			var buyer 	 		= $('[name="cust"]').val();
			var kata1 		= "PELUNASAN PIUTANG USAHA DARI";
			var keter 		 = kata1 +' '+buyer;
			var table = document.getElementById("table-sj");
			for (var i = 1; i < (table.rows.length); i++) {

				var coa = document.getElementById("table-sj").rows[i].cells[0].children[0].value;
				// Nama COA-nya ikut dari baris; kalau barisnya memang tidak membawa
				// nama, server yang melengkapi dari master.
				var sel_nama = document.getElementById("table-sj").rows[i].cells[0].querySelector('[name="nama_coa"]');
				var nama_coa_baris = sel_nama ? sel_nama.value : '';
				// Baris Proforma Invoice: COA PPN & porsi DPP-nya ikut, jadi jurnalnya
				// bisa dipecah - uang muka sebesar DPP, sisanya PPN ke VAT OUT.
				var sel_kolom = document.getElementById("table-sj").rows[i].cells[0];
				var baca_kolom = function (nama) {
					var el = sel_kolom.querySelector('[name="' + nama + '"]');
					return el ? el.value : '';
				};
				var coa_ppn = baca_kolom('coa_ppn');
				var nama_coa_ppn = baca_kolom('nama_coa_ppn');
				var dpp_rasio = parseFloat(baca_kolom('dpp_rasio'));
				var pecah_ppn = !!coa_ppn && dpp_rasio > 0 && dpp_rasio < 1;
				var cost_center = document.getElementById("table-sj").rows[i].cells[1].children[0].value;
				var no_ref = document.getElementById("table-sj").rows[i].cells[2].children[0].value;
				var ref_date = document.getElementById("table-sj").rows[i].cells[3].children[0].value;
				var due_date = document.getElementById("table-sj").rows[i].cells[4].children[0].value;
				var total = document.getElementById("table-sj").rows[i].cells[5].children[0].value;
				var eqp_idr = document.getElementById("table-sj").rows[i].cells[6].children[0].value;
				var amount = document.getElementById("table-sj").rows[i].cells[7].children[0].value;
				// Dibaca sebagai angka, bukan teks. Pemisah positif/negatifnya dulu
				// memakai ambang 1, jadi nilai pecahan seperti 0.36 ikut dianggap
				// minus lalu dibalik ke debit - di jurnalnya terbaca debit -0.36,
				// padahal mestinya kredit 0.36.
				var angka_baris = parseFloat(amount);
				if (isNaN(angka_baris)) { angka_baris = 0; }
				// Baris yang nilainya belum diisi tidak usah jadi baris jurnal.
				if (angka_baris === 0) { continue; }
				var amount2 = Math.abs(angka_baris);
				var keterangan2 = document.getElementById("table-sj").rows[i].cells[8].children[0].value;
				var profit_center = document.getElementById("table-sj").rows[i].cells[9].children[0].value;
				var status      = "POST";

				if (angka_baris > 0) {
					if (inv_curr == 'IDR') {
						rate = 1;
						total_idr = amount * rate;
					}else{
						rate = inv_rate;
						total_idr = amount * rate;
					}
				}else{

					if (inv_curr == 'IDR') {
						rate = 1;
						total_idr = amount2 * rate;
					}else{
						rate = inv_rate;
						total_idr = amount2 * rate;
					}
				}


				if (keterangan2 == '' || keterangan2 == '-') {
					keterangan = keter;
				}else{
					keterangan = keterangan2;
				}
				
				if (angka_baris > 0) {
					data.push({		
						"no_journal": $('#alk_number').val(),
						"tgl_journal": $('#alo_date').val(),
						"type_journal": 'Alokasi',
						"no_coa": coa,
						"nama_coa": nama_coa_baris,		
						"no_costcenter":cost_center,
						"nama_costcenter": '-',
						"reff_doc": no_ref,
						"reff_date": ref_date,
						"buyer": buyer,
						"no_ws": '',
						"curr": inv_curr,
						"rate": rate,
						"debit": '0',
						"credit": amount,
						"debit_idr":'0',			
						"credit_idr":total_idr,
						"status": 'POST',
						"keterangan": keterangan,
						"create_by": '',
						"create_date": '',
						"approve_by":'',	
						"approve_date": '',					
						"cancel_by":'',
						"cancel_date": '', 	
						"created_at":'',
						"updated_at": '', 
						"profit_center": profit_center,									

					})	
					if (pecah_ppn) {
						// Baris terakhir dipecah: yang tadi dicatat penuh dikecilkan jadi
						// DPP-nya, selisihnya jadi baris PPN sendiri - supaya jumlahnya
						// tetap sama persis dengan yang dilunasi.
						var induk = data[data.length - 1];
						var penuh_kredit = parseFloat(induk.credit) || 0;
						var penuh_debit = parseFloat(induk.debit) || 0;
						var penuh_kredit_idr = parseFloat(induk.credit_idr) || 0;
						var penuh_debit_idr = parseFloat(induk.debit_idr) || 0;
						var bulat = function (v) { return Math.round(v * 100) / 100; };
						var dpp_kredit = bulat(penuh_kredit * dpp_rasio);
						var dpp_debit = bulat(penuh_debit * dpp_rasio);
						var dpp_kredit_idr = bulat(penuh_kredit_idr * dpp_rasio);
						var dpp_debit_idr = bulat(penuh_debit_idr * dpp_rasio);
						induk.credit = dpp_kredit;
						induk.debit = dpp_debit;
						induk.credit_idr = dpp_kredit_idr;
						induk.debit_idr = dpp_debit_idr;
						var baris_ppn = JSON.parse(JSON.stringify(induk));
						baris_ppn.no_coa = coa_ppn;
						baris_ppn.nama_coa = nama_coa_ppn;
						baris_ppn.credit = bulat(penuh_kredit - dpp_kredit);
						baris_ppn.debit = bulat(penuh_debit - dpp_debit);
						baris_ppn.credit_idr = bulat(penuh_kredit_idr - dpp_kredit_idr);
						baris_ppn.debit_idr = bulat(penuh_debit_idr - dpp_debit_idr);
						data.push(baris_ppn);
					}
				}else{
					data.push({		
						"no_journal": $('#alk_number').val(),
						"tgl_journal": $('#alo_date').val(),
						"type_journal": 'Alokasi',
						"no_coa": coa,
						"nama_coa": nama_coa_baris,		
						"no_costcenter":cost_center,
						"nama_costcenter": '-',
						"reff_doc": '-',
						"reff_date": '',
						"buyer": buyer,
						"no_ws": '',
						"curr": inv_curr,
						"rate": rate,
						"debit": amount2,
						"credit": '0',
						"debit_idr":total_idr,			
						"credit_idr":'0',
						"status": 'POST',
						"keterangan": keterangan,
						"create_by": '',
						"create_date": '',
						"approve_by":'',	
						"approve_date": '',					
						"cancel_by":'',
						"cancel_date": '',
						"created_at":'',
						"updated_at": '', 
						"profit_center": profit_center,									

					})	
					if (pecah_ppn) {
						// Baris terakhir dipecah: yang tadi dicatat penuh dikecilkan jadi
						// DPP-nya, selisihnya jadi baris PPN sendiri - supaya jumlahnya
						// tetap sama persis dengan yang dilunasi.
						var induk = data[data.length - 1];
						var penuh_kredit = parseFloat(induk.credit) || 0;
						var penuh_debit = parseFloat(induk.debit) || 0;
						var penuh_kredit_idr = parseFloat(induk.credit_idr) || 0;
						var penuh_debit_idr = parseFloat(induk.debit_idr) || 0;
						var bulat = function (v) { return Math.round(v * 100) / 100; };
						var dpp_kredit = bulat(penuh_kredit * dpp_rasio);
						var dpp_debit = bulat(penuh_debit * dpp_rasio);
						var dpp_kredit_idr = bulat(penuh_kredit_idr * dpp_rasio);
						var dpp_debit_idr = bulat(penuh_debit_idr * dpp_rasio);
						induk.credit = dpp_kredit;
						induk.debit = dpp_debit;
						induk.credit_idr = dpp_kredit_idr;
						induk.debit_idr = dpp_debit_idr;
						var baris_ppn = JSON.parse(JSON.stringify(induk));
						baris_ppn.no_coa = coa_ppn;
						baris_ppn.nama_coa = nama_coa_ppn;
						baris_ppn.credit = bulat(penuh_kredit - dpp_kredit);
						baris_ppn.debit = bulat(penuh_debit - dpp_debit);
						baris_ppn.credit_idr = bulat(penuh_kredit_idr - dpp_kredit_idr);
						baris_ppn.debit_idr = bulat(penuh_debit_idr - dpp_debit_idr);
						data.push(baris_ppn);
					}
				}	
			}

			var formData = {
				'data_table': data
			}

			console.log(formData);

			// Kirimannya DIBALIKAN, bukan cuma dilepas: save_alokasi() menunggu
			// janji ini, jadi halamannya tidak boleh pindah sebelum jawabannya
			// sampai. Dulu resolve() dipanggil tepat sesudah $.ajax() dikirim -
			// kalau halamannya keburu pindah, barisnya tidak pernah masuk.
			resolve($.ajax({				
				url: "at_credit_inv/",
				type: "POST",
				data: formData,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					update_coaname();	
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			}));

		}, 100);
});  

}

//ubah september
function save_dn() {

	// no_dn digenerate ulang di server (simpandn_h) supaya tidak bentrok kalau ada
	// 2 user create bersamaan. simpandn_det/update_memo_det/update_req_dn baru
	// dipanggil SETELAH #dn_number diperbarui dengan nomor hasil generate ulang itu.
	// Swal "Saving..." ini nanti ditimpa swal hasil (sukses / gagal).
	Swal.fire({
		title: 'Saving...',
		allowOutsideClick: false,
		allowEscapeKey: false,
		showConfirmButton: false,
		didOpen: function () { Swal.showLoading(); }
	});
	simpandn_h();
	//
	$('#modal-simpan-dn').modal('hide');

}

	// let array = $('#no_req').val();

	// for (let i = 0; i < array.length; i++) {
 //  		console.log(array[i]);
	// }

	// Balikin gabungan promise dari semua request update_req_dn (bisa lebih dari
	// 1 kalau user pilih beberapa No Request), biar caller bisa nunggu semuanya
	// selesai dulu sebelum reload halaman - sebelumnya reload jalan duluan dan
	// kadang motong request ini di tengah jalan sebelum sempat sampai ke server.
	function update_req_dn(){
		let array = $('#no_req').val() || [];
		let requests = [];
		for (let i = 0; i < array.length; i++) {
			var dn_number 	 		= $('[name="dn_number"]').val();
			var no_req 	 			= array[i];

			var formData = {
				"dn_number": dn_number,
				"no_req": no_req,
			};
			requests.push($.ajax({
				url: "update_req_dn/",
				type: "POST",
				data: formData,
				dataType: "JSON",
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Update Invoice Header' + jqXHR.text
				}
			}));
		}
		return $.when.apply($, requests);
	}

		function update_memo_h(){
	//
	var dn_number 	 		= $('[name="dn_number"]').val();
	var nm_memo 	 		= $('[name="nm_memo"]').val();

	var formData = {
		"dn_number": dn_number,
		"nm_memo": nm_memo,			
	};
				//
				$.ajax({						
					url: "update_memo_h/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				// $('#modal-approve-invoice-manual').modal('hide');
				// console.log(id_inv);  
				// window.location.reload();
				// cari_invoice_post();

			}

//ubah september
function simpanalokasi() { 

	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var no_alk 			= $('#alk_number').val();
            var tgl_alk     = $('#alo_date').val();
            var customer    = $('#customer').val();
            var doc_number  = $('#doc_number').val();
            var bank   			= $('#id_bank').val();
            var account 		= $('#acc').val();
            var curr     		= $('#currn').val();
            var rate        = $('#rate').val();
            var amount      = $('#am_awal').val();
            var eqp_idr     = $('#pl_akhir').val();
            var sisa     = $('#out_alok').val();
            var status      = "POST"
			//			
			data.push({		
				"no_alk": no_alk,
				"tgl_alk": tgl_alk,
				"customer": customer,	
				"doc_number": doc_number,					
				"bank": bank,
				"account": account,
				"curr": curr,
				"rate": rate,	
				"amount": amount,					
				"eqp_idr": eqp_idr,
				"sisa": sisa,
				"status": status,															
			})	
			
			var fdata = {
				'data_table': data,
				'no_alk': no_alk
			}
			// Kirimannya DIBALIKAN, bukan cuma dilepas - sama dengan tiga langkah
			// lainnya di save_alokasi(). Dulu di sini ada DUA hal yang membuat
			// jurnalnya hilang:
			//   1. resolve() dipanggil tepat sesudah $.ajax() dikirim, jadi
			//      save_alokasi() lanjut sebelum kepalanya betul-betul tersimpan;
			//   2. success-nya memuat ulang halaman ini sendiri
			//      (window.location.href = window.location.href). Begitu simpan
			//      kepala dijawab server, browser pindah halaman dan MEMBATALKAN
			//      semua kiriman yang masih di jalan - yang berangkat paling akhir,
			//      yaitu jurnal debit & kredit, yang paling sering kena.
			// Sesudah keempat langkahnya dibuat menunggu jawaban server (29 Okt
			// 2026), urutannya jadi lebih panjang dan pemuatan ulang itu hampir
			// selalu mendahului jurnalnya - dokumen alokasinya tersimpan tanpa
			// jurnal sama sekali.
			// Pembersihan tabel sementara & perpindahan halaman dipindah ke
			// save_alokasi(), dijalankan sesudah SEMUA langkahnya selesai.
			resolve($.ajax({
				url: "simpanalokasi/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					msg = data.status ? 'Success Input Detail' : 'Error Input Detail';
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			}));

		}, 100);
	});

}


//ubah desember

function simpandn_h() { 

	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var no_dn 			= $('#dn_number').val();
            var tgl_dn     		= $('#dn_date').val();
            var due_date     	= $('#dn_duedate').val();
            var customer    	= $('#customer').val();
            var attn  			= $('#txt_attn').val();
            var from_curr   	= $('#curr1').val();
            var to_curr 		= $('#curr2').val();
            var alamat     		= $('#alamat').val();
            var header1        	= $('#txt_header1').val();
            var header2      	= $('#txt_header2').val();
            var header3     	= $('#txt_header3').val();
            // Header 4-5 baru tersimpan kalau kolomnya sudah ada di database
            // (migrations/20260911_debitnote_header4_header5.sql) - sebelum itu
            // dibuang di Model_nag::simpandn_h().
            var header4     	= $('#txt_header4').val() || '';
            var header5     	= $('#txt_header5').val() || '';
            var amount      	= $('#total_value_h').val();
            var eqv_curr     	= $('#total_value_idr_h').val();
            var status      	= "POST";
            var akun     		= $('#akun').val();
            var no_coa      	= "1.34.99";
            var nama_coa     	= "PIUTANG LAIN-LAIN PIHAK KETIGA - LAIN-LAIN";
            var profit_center   = $('#profit_center_dn').val();
			//			
			data.push({		
				"no_dn": no_dn,
				"tgl_dn": tgl_dn,
				"due_date": due_date,
				"customer": customer,	
				"attn": attn,					
				"from_curr": from_curr,
				"to_curr": to_curr,
				"alamat": alamat,
				"header1": header1,	
				"header2": header2,					
				"header3": header3,
				"header4": header4,
				"header5": header5,
				"amount": amount,
				"eqv_curr": eqv_curr,
				"status": status,
				"akun": akun,
				"no_coa": no_coa,
				"nama_coa": nama_coa,
				"profit_center": profit_center,															
			})	
			
			// Detail ikut dikumpulkan & dikirim BARENG header (bukan request terpisah
			// lagi) - di server header+detail di-insert dalam 1 transaksi, jadi kalau
			// detail gagal, header yang baru ke-insert ikut di-rollback otomatis. Tidak
			// perlu isi no_dn per baris disini, server yang nentuin & nyetel no_dn final.
			var data_det = collectDnDetailRows();

			var fdata = {
				'data_table': data,
				'data_det': data_det,
				'no_dn': no_dn
			}
			$.ajax({
				url: "simpandn_h/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {

					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'

						// Server generate ulang no_dn (cegah bentrok 2 user create bersamaan) -
						// pakai nomor hasil generate ulang itu untuk memo/request, baru reload
						// setelah semuanya terkirim.
						if (data.no_dn) {
							$('#dn_number').val(data.no_dn);
						}
						update_memo_det();
						// Reload cuma setelah request update_req_dn beneran selesai - sebelumnya
						// reload langsung jalan begitu request ini didispatch, jadi kadang
						// browser motong request-nya sebelum sempat sampai ke server (req_dn_h
						// nggak ke-update). Swal sukses ditampilkan bareng, reload baru jalan
						// setelah user klik OK-nya, biar nomor DN sempat kebaca.
						$.when(update_req_dn()).always(function () {
							var no_dn_final = data.no_dn || $('#dn_number').val();
							var tampilkan = function (info) {
								info = info || {};
								// Nomor DN final (hasil hitung ulang server) baru ditampilkan disini.
								Swal.fire({
									icon: info.icon || 'success',
									title: 'Debit Note Saved',
									html: '<div class="dn-swal-label">DN Number</div>' +
										'<div class="dn-swal-nomor">' + $('<div>').text(no_dn_final).html() + '</div>' +
										(info.html ? '<div class="dn-swal-catatan">' + info.html + '</div>' : '')
								}).then(function () {
									window.location.href = window.location.href;
								});
							};
							// create_debitnote: lampirannya diurus dulu, butuh nomor DN final.
							// dn_simpan_lampiran() (hanya ada di layar create) menyalin dulu
							// lampiran bawaan Request DN / Memo, baru menjalankan
							// dn_upload_dokumen untuk berkas yang dipilih tangan. Layar lain
							// langsung ke dn_upload_dokumen seperti sebelumnya.
							if (typeof dn_simpan_lampiran === 'function') {
								dn_simpan_lampiran(no_dn_final, tampilkan);
							} else if (typeof dn_upload_dokumen === 'function') {
								dn_upload_dokumen(no_dn_final, tampilkan);
							} else {
								tampilkan();
							}
						});
					} else {
						msg = 'Error Input Detail'
						// Gagal simpan (kunci nomor DN gagal, atau insert header/detail gagal
						// lalu di-rollback) - jangan reload supaya data yang sudah diisi user
						// tidak hilang. Tombol "Save Again" manggil ulang simpandn_h() persis,
						// user tidak perlu input ulang sama sekali.
						Swal.fire({
							icon: 'warning',
							title: 'Failed to Save',
							text: data.message || 'Please try again.',
							showCancelButton: true,
							confirmButtonText: 'Save Again',
							cancelButtonText: 'Close'
						}).then(function (result) {
							if (result.isConfirmed) {
								simpandn_h();
							}
						});
					}
					// Delete Table Invoice Detail Temporary
					// delete_kwt_detail_temporary();
					// Print Preview Invoice
					// let no_kwt= $('[name="kwt_no"]').val();
					// print_kwitansi(no_kwt);

 },
 error: function (jqXHR, textStatus, errorThrown) {
 	msg = 'Error Input Detail' + jqXHR.text
 	Swal.fire({
 		icon: 'warning',
 		title: 'Failed to Save',
 		text: 'Connection error, please try again.',
 		showCancelButton: true,
 		confirmButtonText: 'Save Again',
 		cancelButtonText: 'Close'
 	}).then(function (result) {
 		if (result.isConfirmed) {
 			simpandn_h();
 		}
 	});
 }
});
			resolve({
				msg: msg,
			});

		}, 100);
	});

}
//ubah september
// Kumpulkan baris detail dari #table-dn jadi array plain (dulu fungsi ini yang
// langsung kirim sendiri lewat AJAX terpisah ke simpandn_det/ - sekarang
// dikumpulkan disini lalu dikirim BARENG header oleh simpandn_h(), supaya
// header+detail masuk dalam 1 transaksi di server). Tidak perlu isi no_dn per
// baris, server yang nyetel no_dn final ke semua baris.
/* ===================== Debit Note dari Invoice Export EXIM =================
 * Sumber baris Debit Note yang keempat, di samping Add Row (manual),
 * Add Memo, dan No Request. Beberapa Invoice Export EXIM dicentang sekaligus;
 * tiap invoice jadi SATU baris detail:
 *
 *   Header 1  Invoice Number      Header 4  Qty Inv
 *   Header 2  REFF                Header 5  Price
 *   Header 3  PO                  Value     Qty Inv x Price
 *
 * Nama kolom Header-nya ikut diisikan kalau masih kosong, jadi judul di
 * cetakan langsung benar tanpa diketik ulang.
 * ========================================================================= */

var DN_INV_EXIM = [];          // hasil pencarian terakhir
var DN_INV_EXIM_DIPAKAI = {};  // id invoice yang barisnya sudah ada di tabel detail
var DN_INV_EXIM_DESK_AUTO = ''; // deskripsi otomatis terakhir - dipakai untuk
                                // tahu apakah kotaknya masih otomatis atau
                                // sudah diketik sendiri oleh user

/** Angka untuk ditampilkan - ribuan dipisah, 2 desimal. */
function dn_inv_exim_angka(v, desimal) {
	var n = parseFloat(v);
	if (isNaN(n)) { n = 0; }
	return n.toLocaleString('en-US', {
		minimumFractionDigits: desimal === undefined ? 2 : desimal,
		maximumFractionDigits: desimal === undefined ? 2 : desimal
	});
}

/**
 * Angka untuk DISIMPAN - tanpa pemisah ribuan.
 *
 * Isi kolom Header di tbl_debitnote_det dibaca sebagai daftar yang dipisah
 * KOMA: report_debit_note_det() memecahnya dengan SPLIT_STRING, lalu cetakan
 * menumpuk tiap pecahannya ke bawah. Qty "4,656" karena itu terbaca dua nilai
 * - "4" dan "656" - dan di PDF jadi dua baris. Yang masuk tidak boleh
 * berpemisah ribuan; yang dipisah ribuan hanya tampilan di modal.
 */
function dn_inv_exim_angka_simpan(v, desimal) {
	var n = parseFloat(v);
	if (isNaN(n)) { n = 0; }
	return n.toFixed(desimal === undefined ? 2 : desimal);
}

/**
 * Koma ribuan pada SATU angka dibuang - sebab yang sama seperti di atas.
 * Hanya angka berpemisah ribuan yang benar yang diubah: teks seperti
 * "SHIPMENT 01, 02" dan daftar bernilai banyak dibiarkan apa adanya.
 */
function dn_tanpa_koma_ribuan(nilai) {
	var t = String(nilai === null || nilai === undefined ? '' : nilai);
	return /^\s*-?\d{1,3}(,\d{3})+(\.\d+)?\s*$/.test(t) ? t.replace(/,/g, '') : t;
}

function dn_inv_exim_teks(v) {
	var t = $.trim(String(v === null || v === undefined ? '' : v));
	return t === '' ? '-' : t;
}

/** Rate yang dipakai baris baru - sama dengan bawaan baris template. */
function dn_inv_exim_rate() {
	var el = document.querySelector('#table-dn [name="amt_rate"]');
	var r = el ? parseFloat(String(el.value).replace(/,/g, '')) : 1;
	return (!r || isNaN(r)) ? 1 : r;
}

function dn_inv_exim_buka() {
	// Satu Debit Note ditujukan ke satu consignee, jadi yang boleh ditarik
	// cuma invoice milik consignee itu - filternya ikut, tidak bisa diganti.
	var cust = $.trim($('#customer').val() || '');
	if (!cust) {
		Swal.fire({
			icon: 'warning',
			title: 'Pick a consignee first',
			text: 'The invoice export list is filtered by the consignee of this debit note.'
		});
		return;
	}
	$('#dn_inv_cust').val(cust);
	$('#dn_inv_cust_nama').val($.trim($('#customer option:selected').text() || $('#nama_supp').val() || ''));

	var pc = $.trim($('#profit_center_dn').val() || '');
	$('#dn_inv_pc').val(pc);
	$('#dn_inv_pc_nama').val(pc || '-');

	// Daftar lama tidak ditinggal: consignee-nya bisa saja sudah berganti
	// sejak modal ini terakhir dibuka.
	DN_INV_EXIM = [];
	dn_inv_exim_gambar();

	// Baris yang sudah terlanjur ditambahkan tidak ditawarkan dua kali.
	DN_INV_EXIM_DIPAKAI = {};
	$('#table-dn [name="dn_inv_exim_id"]').each(function () {
		var v = $.trim(this.value);
		if (v) { DN_INV_EXIM_DIPAKAI[v] = true; }
	});

	// Deskripsinya disusun ulang dari centang yang baru - sisa dari pemakaian
	// sebelumnya tidak dibawa-bawa.
	DN_INV_EXIM_DESK_AUTO = '';
	$('#dn_inv_desk').val('');

	$('#modal-add-inv-exim').modal('show');
}

function dn_inv_exim_cari() {
	var dari = $('#dn_inv_from').val();
	var sampai = $('#dn_inv_to').val();
	var cust = $.trim($('#dn_inv_cust').val() || '');
	if (!cust) {
		Swal.fire({
			icon: 'warning',
			title: 'Pick a consignee first',
			text: 'The invoice export list is filtered by the consignee of this debit note.'
		});
		return;
	}

	$('#dn-inv-loader').addClass('show');
	$('#dn_inv_cari').prop('disabled', true);

	var pc = $.trim($('#dn_inv_pc').val() || '');

	$.ajax({
		url: 'cari_inv_exim_export_dn/' + encodeURIComponent(dari) + '/'
			+ encodeURIComponent(sampai) + '/' + encodeURIComponent(cust) + '/'
			+ encodeURIComponent(pc || '-') + '/',
		type: 'GET',
		dataType: 'JSON',
		complete: function () {
			$('#dn-inv-loader').removeClass('show');
			$('#dn_inv_cari').prop('disabled', false);
		}
	}).done(function (res) {
		DN_INV_EXIM = (res && res.baris) || [];
		dn_inv_exim_gambar();
		// Kolom kaitannya belum ada di database: invoice tetap boleh dilihat,
		// tapi jangan sampai user menambah baris yang sumbernya tidak tersimpan.
		if (res && res.siap === false) {
			$('#dn_inv_tambah').prop('disabled', true);
			Swal.fire({
				icon: 'warning',
				title: 'Migration not run yet',
				text: res.pesan || 'Run migrations/20260925_debitnote_invoice_exim.sql first.'
			});
		} else {
			$('#dn_inv_tambah').prop('disabled', false);
		}
	}).fail(function () {
		DN_INV_EXIM = [];
		dn_inv_exim_gambar();
		Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load the invoice export list.' });
	});
}

function dn_inv_exim_gambar() {
	var $b = $('#table-inv-exim tbody');
	$b.empty();
	$('#dn_inv_cek_semua').prop('checked', false);

	if (!DN_INV_EXIM.length) {
		$('#dn-inv-kosong').show().html('<i class="fas fa-inbox"></i> No invoice export found for this filter.');
		dn_inv_exim_ringkas();
		return;
	}
	$('#dn-inv-kosong').hide();

	$b.html(DN_INV_EXIM.map(function (r, i) {
		var sudah = parseFloat(r.dipakai_dn) > 0;
		var ada = !!DN_INV_EXIM_DIPAKAI[String(r.id)];
		return '<tr data-i="' + i + '"' + (ada ? ' class="dn-inv-sudah"' : '') + '>'
			+ '<td class="dn-tengah">'
			+ (ada
				? '<i class="fas fa-check dn-inv-ikon" title="Already added to this debit note"></i>'
				: '<input type="checkbox" class="dn-inv-cek" data-i="' + i + '" onclick="dn_inv_exim_ringkas()">')
			+ '</td>'
			+ '<td><b>' + dn_inv_exim_teks(r.no_invoice) + '</b>'
			+ (sudah ? '<small class="dn-inv-catatan"><i class="fas fa-info-circle"></i> already billed on another DN</small>' : '')
			+ '</td>'
			+ '<td>' + dn_inv_exim_teks(r.tgl_inv) + '</td>'
			+ '<td>' + dn_inv_exim_teks(r.customer) + '</td>'
			+ '<td>' + dn_inv_exim_teks(r.reff) + '</td>'
			+ '<td>' + dn_inv_exim_teks(r.po) + '</td>'
			+ '<td class="dn-angka">' + dn_inv_exim_angka(r.qty) + '</td>'
			+ '<td class="dn-angka">' + dn_inv_exim_angka(r.price, 4) + '</td>'
			+ '<td class="dn-angka">' + dn_inv_exim_angka(r.amount) + '</td>'
			+ '<td>' + dn_inv_exim_teks(r.curr) + '</td>'
			+ '<td>' + dn_inv_exim_teks(r.status) + '</td>'
			+ '</tr>';
	}).join(''));

	dn_inv_exim_ringkas();
}

/** Saring daftar yang sudah tampil - nomor invoice, REFF, atau PO. */
function dn_inv_exim_saring() {
	var kata = String($('#dn_inv_saring').val() || '').toUpperCase();
	$('#table-inv-exim tbody tr').each(function () {
		var td = $(this).find('td');
		var isi = (td.eq(1).text() + ' ' + td.eq(4).text() + ' ' + td.eq(5).text()).toUpperCase();
		$(this).toggle(isi.indexOf(kata) > -1);
	});
}

function dn_inv_exim_cek_semua(el) {
	// Cuma baris yang sedang tampil (ikut hasil saringan) yang ikut dicentang.
	$('#table-inv-exim tbody tr:visible').find('.dn-inv-cek').prop('checked', !!el.checked);
	dn_inv_exim_ringkas();
}

function dn_inv_exim_ringkas() {
	var jml = 0, qty = 0, amount = 0;
	var dipilih = [];
	$('#table-inv-exim .dn-inv-cek:checked').each(function () {
		var r = DN_INV_EXIM[parseInt($(this).data('i'), 10)];
		if (!r) { return; }
		jml++;
		qty += parseFloat(r.qty) || 0;
		amount += parseFloat(r.amount) || 0;
		dipilih.push(r);
	});

	dn_inv_exim_desk_perbarui(dipilih);

	$('#dn-inv-ringkas').html(jml
		? '<b>' + jml + '</b> invoice ticked &middot; Qty <b>' + dn_inv_exim_angka(qty)
			+ '</b> &middot; Amount <b>' + dn_inv_exim_angka(amount) + '</b>'
		: 'No invoice ticked yet');
}

/* Nama bulan lengkap - dipakai deskripsi otomatis, bukan tanggal biasa. */
var DN_INV_EXIM_BULAN = ['JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE',
	'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER'];

/** "2026-08-31" -> "31 AUGUST" (atau "31 AUGUST 2026" kalau tahunnya ikut). */
function dn_inv_exim_tanggal_teks(iso, pakai_tahun) {
	var p = String(iso === null || iso === undefined ? '' : iso).slice(0, 10).split('-');
	if (p.length !== 3) { return ''; }
	var bulan = DN_INV_EXIM_BULAN[parseInt(p[1], 10) - 1];
	if (!bulan) { return ''; }
	return p[2] + ' ' + bulan + (pakai_tahun ? ' ' + p[0] : '');
}

/**
 * Deskripsi otomatis dari tanggal invoice yang dicentang:
 *
 *   satu tanggal   WASHING CHARGES (SHIPMENT 31 AUGUST 2026)
 *   dua tanggal    WASHING CHARGES (SHIPMENT 31 AUGUST & 03 SEPTEMBER 2026)
 *   lebih dari dua WASHING CHARGES (SHIPMENT 31 AUGUST, 03 SEPTEMBER, 10 SEPTEMBER 2026)
 *
 * Tanggal yang sama tidak diulang, urutannya dari yang paling awal, dan
 * tahunnya ditulis sekali di ujung - kecuali tanggalnya melintasi tahun,
 * disitu tiap tanggal membawa tahunnya sendiri supaya tidak rancu.
 */
function dn_inv_exim_deskripsi(dipilih) {
	var tgl = [];
	(dipilih || []).forEach(function (r) {
		var t = String((r && r.tgl_inv) || '').slice(0, 10);
		if (/^\d{4}-\d{2}-\d{2}$/.test(t) && tgl.indexOf(t) === -1) { tgl.push(t); }
	});
	if (!tgl.length) { return ''; }
	tgl.sort();

	var tahun = {};
	tgl.forEach(function (t) { tahun[t.slice(0, 4)] = true; });
	var satu_tahun = Object.keys(tahun).length === 1;

	var teks = tgl.map(function (t) { return dn_inv_exim_tanggal_teks(t, !satu_tahun); });
	var gabung = teks.length === 2 ? teks.join(' & ') : teks.join(', ');
	if (satu_tahun) { gabung += ' ' + tgl[0].slice(0, 4); }

	return 'WASHING CHARGES (SHIPMENT ' + gabung + ')';
}

/**
 * Kotak Description ikut berubah tiap centangnya berubah - selama isinya
 * masih hasil susunan otomatis. Begitu user mengetik sendiri, ketikannya
 * tidak ditimpa lagi.
 */
function dn_inv_exim_desk_perbarui(dipilih) {
	var $isi = $('#dn_inv_desk');
	if (!$isi.length) { return; }

	var sekarang = $.trim($isi.val() || '');
	if (sekarang !== '' && sekarang !== DN_INV_EXIM_DESK_AUTO) { return; }

	DN_INV_EXIM_DESK_AUTO = dn_inv_exim_deskripsi(dipilih);
	$isi.val(DN_INV_EXIM_DESK_AUTO);
}

/** Nama kolom Header diisikan kalau masih kosong - judul cetakan ikut benar. */
function dn_inv_exim_nama_header() {
	var nama = ['Invoice Number', 'REFF', 'PO', 'Qty Inv', 'Price'];
	for (var i = 1; i <= 5; i++) {
		var $isi = $('#txt_header' + i);
		if (!$isi.length) { continue; }
		if ($.trim($isi.val() || '') !== '') { continue; }

		// Header 4 & 5 punya saklar on/off - dinyalakan dulu, kalau tidak
		// kotaknya tetap readonly dan namanya tidak ikut tersimpan.
		var $saklar = $('#cek_header' + i);
		if ($saklar.length && !$saklar.prop('checked')) {
			$saklar.prop('checked', true).trigger('change');
		}
		$isi.val(nama[i - 1]).trigger('input');
	}
}

/**
 * Baris detail untuk satu invoice. Susunan selnya SAMA PERSIS dengan baris
 * template di create_debitnote.php - addRow() & collectDnDetailRows() membaca
 * posisi sel, jadi urutannya tidak boleh berbeda.
 */
function dn_inv_exim_baris(r, deskripsi, rate) {
	var coa = document.querySelector('#table-dn [name="nm_coa"]');
	var isi_coa = coa ? coa.value : '1.34.04';
	var value = parseFloat(r.amount) || 0;
	var amount = value * rate;
	var teks = function (v) { return $('<div>').text(v === null || v === undefined ? '' : v).html(); };

	return '<tr data-dn-inv="' + teks(r.id) + '">'
		+ '<td><input style="width: 300px;word-wrap: break-word;" type="text" class="form-control" name="inputan0" value="' + teks(deskripsi) + '" autocomplete="off"></td>'
		+ '<td><input style="width: 200px" type="text" class="form-control" name="inputan3" value="' + teks(r.no_invoice) + '" autocomplete="off"></td>'
		+ '<td><input style="width: 200px" type="text" class="form-control" name="inputan4" value="' + teks(r.reff) + '" autocomplete="off"></td>'
		+ '<td><input style="width: 200px" type="text" class="form-control" name="inputan5" value="' + teks(r.po) + '" autocomplete="off"></td>'
		+ '<td><input style="width: 200px" type="text" class="form-control" name="inputan6" value="' + dn_inv_exim_angka_simpan(r.qty) + '" autocomplete="off"></td>'
		+ '<td><input style="width: 200px" type="text" class="form-control" name="inputan7" value="' + dn_inv_exim_angka_simpan(r.price, 4) + '" autocomplete="off"></td>'
		+ '<td><input type="text" class="form-control" name="amt" value="' + value.toFixed(2) + '" style="text-align:right; width: 150px;" oninput="modal_input_amt_dn(value)" autocomplete="off"></td>'
		+ '<td><input type="text" class="form-control" name="amt_rate" value="' + rate + '" style="text-align:right; width: 150px;" onkeypress="javascript:return isNumber(event)" oninput="modal_input_rate_dn(value)" autocomplete="off"></td>'
		+ '<td><input style="width: 150px;text-align: right;" type="text" class="form-control" name="inputan8" value="' + amount.toFixed(2) + '" autocomplete="off" readonly></td>'
		+ '<td><input style="width: 250px;" class="form-control" value="' + teks(isi_coa) + '" list="nm_coa" name="nm_coa" oninput="dn_coa_perbarui_nama(this)"> <small class="dn-coa-nama"></small></td>'
		+ '<td><input name="chk_a[]" type="checkbox" class="checkall_a" value=""/></td>'
		+ '<td hidden><input type="hidden" value=""></td>'
		+ '<td hidden><input type="hidden" name="dn_inv_exim_id" value="' + teks(r.id) + '"></td>'
		+ '<td hidden><input type="hidden" name="dn_inv_exim_no" value="' + teks(r.no_invoice) + '"></td>'
		+ '<td hidden><input type="hidden" value=""></td>'
		+ '<td hidden><input type="hidden" value=""></td>'
		+ '<td hidden><input type="hidden" value="' + teks(r.customer) + '"></td>'
		+ '</tr>';
}

function dn_inv_exim_tambah() {
	var dipilih = [];
	$('#table-inv-exim .dn-inv-cek:checked').each(function () {
		var r = DN_INV_EXIM[parseInt($(this).data('i'), 10)];
		if (r && !DN_INV_EXIM_DIPAKAI[String(r.id)]) { dipilih.push(r); }
	});

	if (!dipilih.length) {
		Swal.fire({
			icon: 'warning',
			title: 'Nothing ticked',
			text: 'Tick at least one invoice export first.'
		});
		return;
	}

	var deskripsi = $.trim($('#dn_inv_desk').val() || '');
	var rate = dn_inv_exim_rate();

	dn_inv_exim_nama_header();

	// Description cuma ditulis di baris paling atas - di cetakan selnya
	// digabung ke bawah, jadi mengulanginya tiap baris malah jadi dobel.
	// Kalau teks yang sama sudah ada di tabel (mis. dari Add Data sebelumnya),
	// baris baru ini ikut kelompok itu dan dibiarkan kosong.
	var sudah_ada = false;
	if (deskripsi !== '') {
		$('#table-dn tbody tr').each(function () {
			if (this.style.display === 'none') { return; }
			var el = dn_row_input(this, 'inputan0');
			if (el && $.trim(el.value) === deskripsi) { sudah_ada = true; }
		});
	}

	var html = dipilih.map(function (r, i) {
		DN_INV_EXIM_DIPAKAI[String(r.id)] = true;
		return dn_inv_exim_baris(r, (i === 0 && !sudah_ada) ? deskripsi : '', rate);
	}).join('');
	$('#table-dn tbody').append(html);

	// Kotak "No Invoice Export" di form diisi nomor-nomornya, supaya sumber DN
	// ini kelihatan tanpa harus menelusuri tabel detail.
	var nomor = [];
	$('#table-dn [name="dn_inv_exim_no"]').each(function () {
		var v = $.trim(this.value);
		if (v && nomor.indexOf(v) === -1) { nomor.push(v); }
	});
	$('#no_inv_exim').val(nomor.join(', '));

	// Total header dihitung ulang dengan fungsi yang sama seperti waktu Value
	// atau Rate diketik manual, jadi kurs & mata uangnya ikut aturan yang ada.
	if (typeof hitungRow === 'function') { hitungRow(); }

	$('#modal-add-inv-exim').modal('hide');
}

function collectDnDetailRows()
{
	var data = [];
	var table = document.getElementById("table-dn");
	for (var i = 1; i < (table.rows.length); i++) {

		// Baris template awal (row[1], dipakai addRow() sebagai sumber clone)
		// selalu ada di DOM tapi disembunyikan (style="display:none") dan
		// tidak pernah diisi user - lewati, jangan ikut dikirim ke server.
		if (table.rows[i].style.display === 'none') { continue; }

		var row = table.rows[i];
		var deskripsi = dn_row_input(row, 'inputan0').value;
		// Kolom Supplier & Supplier Invoice sudah dihapus dari tabel. Aturan
		// sementara: kalau Header 1 = "Supplier" / Header 2 = "Supplier Invoice",
		// isinya juga disalin ke field lama supplier / supplier_invoice (masih
		// dipakai PDF & laporan) - selain itu field lamanya kosong.
		var supplier = dn_nilai_header_jika(row, 1, 'supplier');
		var supplier_invoice = dn_nilai_header_jika(row, 2, 'supplier invoice');
		// Baris dari Add Invoice Export selalu satu nilai per kolom Header,
		// jadi koma ribuan yang sempat terketik di situ dibuang. Baris dari
		// sumber lain tidak disentuh - di situ koma memang pemisah daftar.
		var dari_inv_exim = !!dn_row_input(row, 'dn_inv_exim_id');
		// Header 4-5 baru benar-benar tersimpan setelah kolomnya ditambah lewat
		// migrations/20260911_debitnote_header4_header5.sql - sebelum itu
		// dibuang di Model_nag::simpandn_h(), jadi kotaknya boleh tidak ada.
		var isi_header = function (nama) {
			var el = dn_row_input(row, nama);
			if (!el) { return ''; }
			return dari_inv_exim ? dn_tanpa_koma_ribuan(el.value) : el.value;
		};
		var header1 = isi_header('inputan3');
		var header2 = isi_header('inputan4');
		var header3 = isi_header('inputan5');
		var header4 = isi_header('inputan6');
		var header5 = isi_header('inputan7');
		var value = dn_row_input(row, 'amt').value;
		var rate = dn_row_input(row, 'amt_rate').value;
		var amount = dn_row_input(row, 'inputan8').value;
		var no_coa = dn_row_input(row, 'nm_coa').value;
		// 3 sel hidden paling kanan (nm memo, id memo det, customer) name-nya
		// tidak seragam antar sumber baris (template / No Request / Add Memo) -
		// diambil dari posisi relatif ke ujung baris, jadi tetap benar walau ada
		// kolom baru disisipkan di tengah.
		var n = row.cells.length;
		var nm_memo = row.cells[n - 3].children[0].value || '';
		var id_memo_det = row.cells[n - 2].children[0].value || '';
		var customer = row.cells[n - 1].children[0].value || '';
		// Baris dari Add Invoice Export. Dicari lewat name, bukan posisi sel:
		// baris dari sumber lain memang tidak punya sel ini.
		var el_inv = dn_row_input(row, 'dn_inv_exim_id');
		var el_inv_no = dn_row_input(row, 'dn_inv_exim_no');
		var id_invoice_exim = el_inv ? (el_inv.value || '') : '';
		var no_invoice_exim = el_inv_no ? (el_inv_no.value || '') : '';

		// Jaga-jaga tambahan - baris yang beneran kosong semua (tidak ada
		// deskripsi/supplier/amount) dilewati juga, jangan ikut ke-insert.
		if (!deskripsi && !supplier && !parseFloat(amount)) { continue; }

		data.push({
			"deskripsi": deskripsi,
			"supplier": supplier,
			"customer": customer,
			"supplier_invoice": supplier_invoice,
			"header1": header1,
			"header2":header2,
			"header3": header3,
			"header4": header4,
			"header5": header5,
			"value": value,
			"rate": rate,
			"amount": amount,
			"nm_memo": nm_memo,
			"no_coa": no_coa,
			"id_memo_det": id_memo_det,
			"id_invoice_exim": id_invoice_exim,
			"no_invoice_exim": no_invoice_exim,
		})
	}

	console.log(data);

	return data;
}


function simpan_alokasi_detail() 
{ 	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			var table = document.getElementById("table-sj");
			for (var i = 1; i < (table.rows.length); i++) {

				var coa = document.getElementById("table-sj").rows[i].cells[0].children[0].value;
				var cost_center = document.getElementById("table-sj").rows[i].cells[1].children[0].value;
				var no_ref = document.getElementById("table-sj").rows[i].cells[2].children[0].value;
				var ref_date = document.getElementById("table-sj").rows[i].cells[3].children[0].value;
				var due_date = document.getElementById("table-sj").rows[i].cells[4].children[0].value;
				var total = document.getElementById("table-sj").rows[i].cells[5].children[0].value;
				var eqp_idr = document.getElementById("table-sj").rows[i].cells[6].children[0].value;
				var amount = document.getElementById("table-sj").rows[i].cells[7].children[0].value;
				var keterangan = document.getElementById("table-sj").rows[i].cells[8].children[0].value;
				var status      = "POST";
				var profit_center = document.getElementById("table-sj").rows[i].cells[9].children[0].value;
				
				data.push({		
					"no_alk": $('#alk_number').val(),
					"coa": coa,
					"cost_center": cost_center,
					"no_ref": no_ref,	
					"ref_date": ref_date,					
					"due_date":due_date,
					"total": total,
					"eqp_idr": eqp_idr,
					"amount": amount,
					"keterangan": keterangan,
					"status": status,
					"profit_center": profit_center,								

				})		
			}

			var fdata = {
				'data_table': data
			}

			// Kirimannya DIBALIKAN, bukan cuma dilepas: save_alokasi() menunggu
			// janji ini, jadi halamannya tidak boleh pindah sebelum jawabannya
			// sampai. Dulu resolve() dipanggil tepat sesudah $.ajax() dikirim -
			// kalau halamannya keburu pindah, barisnya tidak pernah masuk.
			resolve($.ajax({				
				url: "simpan_alokasi_detail/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			}));

		}, 100);
	});  

}

function cari_alokasi() {

	$('#table-kwitansi tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var customer = $('#customer').val();
		console.log(to, from);

		$.ajax({
			url: "cari_alokasi/" + from + "/" + to + "/" + customer + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 								
					trHTML += '<tr>';					
					trHTML += '<td onclick="view_alok(\'' + item.id + '\',\'' + item.no_alk + '\')">' + item.no_alk + "</td>";
					trHTML += '<td>' + item.tgl_alk + "</td>";	
					trHTML += '<td>' + item.supplier + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.bank + "</td>";
					trHTML += '<td>' + item.account + "</td>";	
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td>' + item.rate + "</td>";
					trHTML += '<td>' + item.amount + "</td>";
					trHTML += '<td>' + item.eqp_idr + "</td>";
					trHTML += '<td>' + item.tanggal_input + "</td>";
					trHTML += '<td>' + item.nama + "</td>";	
					trHTML += '<td><button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="print_alokasi(' + item.id + ')"><i class="fa fa-print"></i> Print</button>' + ''				
						+ ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="cancel_alokasi(\'' + item.id + '\',\'' + item.no_alk + '\')"><i class="fas fa-trash-alt"></i> Cancel</button></td>';
				// trHTML += '<td><button type="button" class="btn btn-sm btn-primary swalDefaultError" href="javascript:void(0)" onclick="getType3(\'' + item.supp + '\',\'' + item.no_kwt + '\',\'' + item.total + '\',\'' + item.bilang + '\')">Update</button> ' + '' 
				// + ' <button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="print_kwitansi(' + item.id + ')"><i class="fa fa-print"></i> Print</button> ' + ''
				// + ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="cancel_kwt(\'' + item.no_kwt + '\', \'' + item.status + '\')">Cancel</button></td> </td>';
				
				trHTML += '</tr>';

			});

				$('#table-kwitansi').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				nag_pesan('The allocation list could not be loaded. Please try again.', 'Load failed', 'error');
			}
		});	

	}


	function cancel_alokasi(id, no_invoice){ 

	$('#txt_cancel_book').val(no_invoice);
	$('#id_book_inv').val(no_invoice);

	// Layar daftar yang baru mengirimnya lewat form tersembunyi, konfirmasinya
	// Swal - sama seperti dialog lain di menu ini. Layar lain yang masih
	// memakai modal lama tidak berubah.
	var form = document.getElementById('alo-form-cancel');
	if (!form || typeof Swal === 'undefined') {
		$('#modal-cancel-inv').modal('show');
		return;
	}

	Swal.fire({
		icon: 'warning',
		title: 'Cancel Allocation',
		html: 'Allocation <b>' + no_invoice + '</b> will be cancelled.<br>'
			+ 'Its incoming bank number and the invoices or proforma invoices it paid'
			+ ' become available again in Create Alokasi.',
		customClass: { popup: 'dn-swal' },
		showCancelButton: true,
		confirmButtonText: '<i class="fas fa-trash-alt"></i> Cancel Allocation',
		cancelButtonText: 'Close',
		// Warnanya sama dengan tombol Cancel di daftarnya.
		confirmButtonColor: '#dc3545',
		reverseButtons: true,
		allowOutsideClick: false
	}).then(function (pilih) {
		if (pilih && pilih.isConfirmed) { form.submit(); }
	});  

}

	function export_list_alokasi() {
		var id_customer = $('#customer').val();
		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		window.open(".../../export_excel_list_alokasi/" + from + "/" + to + "/" + "/" + id_customer + "/" );
	}


	function view_alok(id, kwt){ 

		var no_kwt  = id;

		$('#txt_view').val(kwt);
	// $('#id_kwitansi').val(no_kwt);
	// $('#id_bppb').val(shipp_number);
	cari_view_alokasi(no_kwt);
	// $('#modal-view-kwt').modal('show');  

}

function cari_view_alokasi(no_kwt) { 

	$('#table-view-kwt tbody tr').remove();	
		//Date range picker		

		$.ajax({		
			url: "cari_view_alokasi/" + no_kwt + "/" ,					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 								
					trHTML += '<tr>';					
					trHTML += '<td>' + item.coa_name + "</td>";
					trHTML += '<td>' + item.cost_name + "</td>";	
					trHTML += '<td>' + item.supplier + "</td>";
					trHTML += '<td>' + item.no_ref + "</td>";
					trHTML += '<td>' + item.ref_date + "</td>";
					trHTML += '<td>' + item.due_date + "</td>";
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td>' + item.eqp_idr + "</td>";
					trHTML += '<td>' + item.amount + "</td>";
					trHTML += '<td>' + item.ost + "</td>";	
					trHTML += '<td>' + item.keterangan + "</td>";
					trHTML += '</tr>';
				// trHTML += '<td>' + item.curr +' '+ item.total + "</td>";

			});


				$('#table-view-kwt').append(trHTML);	
				$('#modal-view-kwt').modal('show');			

			},
			error: function (jqXHR, textStatus, errorThrown) {
				nag_pesan('The allocation could not be loaded. Please try again.', 'Load failed', 'error');
			}
		});	

	}

	function print_alokasi(id) {

	//var id_bank = $('#bank').val(); 	
	//window.open("http://localhost/ar-nag/arnag/report_invoice/" + id + "/" );  
	//window.open("http://localhost/ar-nag/arnag/report_invoice2/" + id + "/" ); 
	//window.open("http://10.10.2.179/ar-nag/arnag/report_invoice3/" + id + "/" + id_bank + "/" );  	
	window.open(".../../report_invoice5/" + id + "/" );  	

}

function cari_kartu_ar() { 

	$('#table-sales-local tbody tr').remove();
	$('#table-sales-export tbody tr').remove();
	$('#table-summary-sales tbody tr').remove();
	$('#table-dn-local tbody tr').remove();
	$('#table-dn-export tbody tr').remove();
	$('#table-summary-dn tbody tr').remove();
	$('#table-summary-sales-dn tbody tr').remove();	
		var from = $('#filter_from').val();
		var to   = $('#filter_to').val();
		var id_cus = $('#customer').val();
		const currentMonth = new Date(to);
		var tahun  = currentMonth.getFullYear()
		var bulan1 = currentMonth.getMonth();
		var bulan2 = currentMonth.getMonth() + 1;
		var bulan3 = currentMonth.getMonth() + 2;
		var bulan4 = currentMonth.getMonth() + 3;
		var bulan5 = currentMonth.getMonth() + 4;
		var bulan6 = currentMonth.getMonth() + 5;
		if (bulan1 > 11) {
			var tahun_1 = tahun +1;
		}else{
			var tahun_1 = tahun;
		}
		if (bulan2 > 11) {
			var tahun_2 = tahun +1;
		}else{
			var tahun_2 = tahun;
		}
		if (bulan3 > 11) {
			var tahun_3 = tahun +1;
		}else{
			var tahun_3 = tahun;
		}
		if (bulan4 > 11) {
			var tahun_4 = tahun +1;
		}else{
			var tahun_4 = tahun;
		}
		if (bulan5 > 11) {
			var tahun_5 = tahun +1;
		}else{
			var tahun_5 = tahun;
		}
		if (bulan6 > 11) {
			var tahun_6 = tahun +1;
		}else{
			var tahun_6 = tahun;
		}
		const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		var bulan_1 =  months[bulan1]; 
		var bulan_2 =  months[bulan2]; 
		var bulan_3 =  months[bulan3]; 
		var bulan_4 =  months[bulan4]; 
		var bulan_5 =  months[bulan5]; 
		var bulan_6 =  months[bulan6]; 		

		$.ajax({		
			url: "cari_summary_ar_new/" + from + "/" + to + "/" + id_cus + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				bayar = 0;
				bayar_ = 0;
				sal_awl = 0;
				sal_awl_ = 0;
				tambah = 0;
				tambah_ = 0;
				total = 0;
				total_ = 0;
				byr_idr = 0;
				byr_usd = 0;
				ahr_usd = 0;
				ahr_idr = 0;
				eqv_idr = 0;
				sum_foreign_curr = 0;
				sum_eqv_idr = 0;
				sum_not_due = 0;
				sum_amt_aging_1 = 0;
				sum_amt_aging_2 = 0;
				sum_amt_aging_3 = 0;
				sum_amt_aging_4 = 0;
				sum_amt_aging_5 = 0;
				sum_amt_aging_6 = 0;
				sum_amt_aging_7 = 0;
				sum_tot_aging = 0;
				sum_ready_due = 0;
				sum_jml_bln1 = 0;
				sum_jml_bln2 = 0;
				sum_jml_bln3 = 0;
				sum_jml_bln4 = 0;
				sum_jml_bln5 = 0;
				sum_jml_bln6 = 0;
				sum_tot_aging2 = 0;

				trHTML += '<tr>';
				trHTML += '<th colspan="23">Account Receivable</th>';
				trHTML += '</tr>';
				trHTML += '<tr>';
				trHTML += '<th colspan="23">Local Sales</th>';
				trHTML += '</tr>';
				$.each(response, function (i, item) {
					if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

					}	else{	

						if (item.shipp == 'Local') {
							sum_foreign_curr += parseFloat(item.foreign_curr); 
							sum_eqv_idr += parseFloat(item.eqv_idr);
							sum_not_due += parseFloat(item.not_due);
							sum_amt_aging_1 += parseFloat(item.amt_aging_1);
							sum_amt_aging_2 += parseFloat(item.amt_aging_2);
							sum_amt_aging_3 += parseFloat(item.amt_aging_3);
							sum_amt_aging_4 += parseFloat(item.amt_aging_4);
							sum_amt_aging_5 += parseFloat(item.amt_aging_5);
							sum_amt_aging_6 += parseFloat(item.amt_aging_6);
							sum_amt_aging_7 += parseFloat(item.amt_aging_7);
							sum_tot_aging += parseFloat(item.tot_aging);
							sum_ready_due += parseFloat(item.ready_due);
							sum_jml_bln1 += parseFloat(item.jml_bln1);
							sum_jml_bln2 += parseFloat(item.jml_bln2);
							sum_jml_bln3 += parseFloat(item.jml_bln3);
							sum_jml_bln4 += parseFloat(item.jml_bln4);
							sum_jml_bln5 += parseFloat(item.jml_bln5);
							sum_jml_bln6 += parseFloat(item.jml_bln6);
							sum_tot_aging2 += parseFloat(item.tot_aging2);

							trHTML += '<tr>';					
							trHTML += '<td>' + item.customer + "</td>";
							trHTML += '<td>' + item.curr + "</td>";
							trHTML += '<td>' + formatMoney(item.foreign_curr) + "</td>";
							trHTML += '<td>' + formatMoney(item.eqv_idr) + "</td>";	
							trHTML += '<td></td>';
							trHTML += '<td>' + formatMoney(item.not_due) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_1) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_2) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_3) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_4) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_5) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_6) + "</td>";
							trHTML += '<td>' + formatMoney(item.amt_aging_7) + "</td>";
							trHTML += '<td>' + formatMoney(item.tot_aging) + "</td>";
							trHTML += '<td></td>';
							trHTML += '<td>' + formatMoney(item.ready_due) + "</td>";
							trHTML += '<td>' + formatMoney(item.jml_bln1) + "</td>";
							trHTML += '<td>' + formatMoney(item.jml_bln2) + "</td>";
							trHTML += '<td>' + formatMoney(item.jml_bln3) + "</td>";
							trHTML += '<td>' + formatMoney(item.jml_bln4) + "</td>";
							trHTML += '<td>' + formatMoney(item.jml_bln5) + "</td>";
							trHTML += '<td>' + formatMoney(item.jml_bln6) + "</td>";
							trHTML += '<td>' + formatMoney(item.tot_aging2) + "</td>";
							trHTML += '</tr>';
						}			
					}
				});
				trHTML += '<tr>';					
				trHTML += '<th colspan="2">Total Account Receivable Local</th>';
				trHTML += '<th>' + formatMoney(sum_foreign_curr) + "</th>";
				trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
				trHTML += '<td></td>';
				trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
				trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
				trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
				trHTML += '<td></td>';
				trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
				trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
				trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
				trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
				trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
				trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
				trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
				trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
				trHTML += '</tr>';

				$('#table-sales-local').append(trHTML);	
				$('#bulan_1').val(bulan_1 + ' ' + tahun_1);
				$('#bulan_2').val(bulan_2 + ' ' + tahun_2);
				$('#bulan_3').val(bulan_3 + ' ' + tahun_3);
				$('#bulan_4').val(bulan_4 + ' ' + tahun_4);
				$('#bulan_5').val(bulan_5 + ' ' + tahun_5);
				$('#bulan_6').val(bulan_6 + ' ' + tahun_6);			
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert(errorThrown);
			}
		});	


$.ajax({		
	url: "cari_summary_ar_new/" + from + "/" + to + "/" + id_cus + "/",					
	type: "GET",
	dataType: "JSON",
	success: function (response) {

		var trHTML = '';
		bayar = 0;
		bayar_ = 0;
		sal_awl = 0;
		sal_awl_ = 0;
		tambah = 0;
		tambah_ = 0;
		total = 0;
		total_ = 0;
		byr_idr = 0;
		byr_usd = 0;
		ahr_usd = 0;
		ahr_idr = 0;
		eqv_idr = 0;
		sum_foreign_curr = 0;
		sum_eqv_idr = 0;
		sum_not_due = 0;
		sum_amt_aging_1 = 0;
		sum_amt_aging_2 = 0;
		sum_amt_aging_3 = 0;
		sum_amt_aging_4 = 0;
		sum_amt_aging_5 = 0;
		sum_amt_aging_6 = 0;
		sum_amt_aging_7 = 0;
		sum_tot_aging = 0;
		sum_ready_due = 0;
		sum_jml_bln1 = 0;
		sum_jml_bln2 = 0;
		sum_jml_bln3 = 0;
		sum_jml_bln4 = 0;
		sum_jml_bln5 = 0;
		sum_jml_bln6 = 0;
		sum_tot_aging2 = 0;

		trHTML += '<tr>';
		trHTML += '<th colspan="23"></th>';
		trHTML += '</tr>';
		trHTML += '<tr>';
		trHTML += '<th colspan="23">Export Sales</th>';
		trHTML += '</tr>';
		$.each(response, function (i, item) {
			if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

			}	else{	

				if (item.shipp == 'Export') {
					sum_foreign_curr += parseFloat(item.foreign_curr); 
					sum_eqv_idr += parseFloat(item.eqv_idr);
					sum_not_due += parseFloat(item.not_due);
					sum_amt_aging_1 += parseFloat(item.amt_aging_1);
					sum_amt_aging_2 += parseFloat(item.amt_aging_2);
					sum_amt_aging_3 += parseFloat(item.amt_aging_3);
					sum_amt_aging_4 += parseFloat(item.amt_aging_4);
					sum_amt_aging_5 += parseFloat(item.amt_aging_5);
					sum_amt_aging_6 += parseFloat(item.amt_aging_6);
					sum_amt_aging_7 += parseFloat(item.amt_aging_7);
					sum_tot_aging += parseFloat(item.tot_aging);
					sum_ready_due += parseFloat(item.ready_due);
					sum_jml_bln1 += parseFloat(item.jml_bln1);
					sum_jml_bln2 += parseFloat(item.jml_bln2);
					sum_jml_bln3 += parseFloat(item.jml_bln3);
					sum_jml_bln4 += parseFloat(item.jml_bln4);
					sum_jml_bln5 += parseFloat(item.jml_bln5);
					sum_jml_bln6 += parseFloat(item.jml_bln6);
					sum_tot_aging2 += parseFloat(item.tot_aging2);

					trHTML += '<tr>';					
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td>' + formatMoney(item.foreign_curr) + "</td>";
					trHTML += '<td>' + formatMoney(item.eqv_idr) + "</td>";	
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.not_due) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_1) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_2) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_3) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_4) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_5) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_6) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_7) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging) + "</td>";
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.ready_due) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln1) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln2) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln3) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln4) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln5) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln6) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging2) + "</td>";
					trHTML += '</tr>';
				}			
			}
		});
		trHTML += '<tr>';					
		trHTML += '<th colspan="2">Total Account Receivable Export</th>';
		trHTML += '<th>' + formatMoney(sum_foreign_curr) + "</th>";
		trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
		trHTML += '</tr>';

		$('#table-sales-export').append(trHTML);			
	},
	error: function (jqXHR, textStatus, errorThrown) {
		alert(errorThrown);
	}
});	


$.ajax({		
	url: "cari_summary_ar_new/" + from + "/" + to + "/" + id_cus + "/",					
	type: "GET",
	dataType: "JSON",
	success: function (response) {

		var trHTML = '';
		bayar = 0;
		bayar_ = 0;
		sal_awl = 0;
		sal_awl_ = 0;
		tambah = 0;
		tambah_ = 0;
		total = 0;
		total_ = 0;
		byr_idr = 0;
		byr_usd = 0;
		ahr_usd = 0;
		ahr_idr = 0;
		eqv_idr = 0;
		sum_foreign_curr = 0;
		sum_eqv_idr = 0;
		sum_not_due = 0;
		sum_amt_aging_1 = 0;
		sum_amt_aging_2 = 0;
		sum_amt_aging_3 = 0;
		sum_amt_aging_4 = 0;
		sum_amt_aging_5 = 0;
		sum_amt_aging_6 = 0;
		sum_amt_aging_7 = 0;
		sum_tot_aging = 0;
		sum_ready_due = 0;
		sum_jml_bln1 = 0;
		sum_jml_bln2 = 0;
		sum_jml_bln3 = 0;
		sum_jml_bln4 = 0;
		sum_jml_bln5 = 0;
		sum_jml_bln6 = 0;
		sum_tot_aging2 = 0;

		trHTML += '<tr>';
		trHTML += '<th colspan="23"></th>';
		trHTML += '</tr>';
		$.each(response, function (i, item) {
			if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

			}	else{	

				sum_foreign_curr += parseFloat(item.foreign_curr); 
				sum_eqv_idr += parseFloat(item.eqv_idr);
				sum_not_due += parseFloat(item.not_due);
				sum_amt_aging_1 += parseFloat(item.amt_aging_1);
				sum_amt_aging_2 += parseFloat(item.amt_aging_2);
				sum_amt_aging_3 += parseFloat(item.amt_aging_3);
				sum_amt_aging_4 += parseFloat(item.amt_aging_4);
				sum_amt_aging_5 += parseFloat(item.amt_aging_5);
				sum_amt_aging_6 += parseFloat(item.amt_aging_6);
				sum_amt_aging_7 += parseFloat(item.amt_aging_7);
				sum_tot_aging += parseFloat(item.tot_aging);
				sum_ready_due += parseFloat(item.ready_due);
				sum_jml_bln1 += parseFloat(item.jml_bln1);
				sum_jml_bln2 += parseFloat(item.jml_bln2);
				sum_jml_bln3 += parseFloat(item.jml_bln3);
				sum_jml_bln4 += parseFloat(item.jml_bln4);
				sum_jml_bln5 += parseFloat(item.jml_bln5);
				sum_jml_bln6 += parseFloat(item.jml_bln6);
				sum_tot_aging2 += parseFloat(item.tot_aging2);
			}
		});
		trHTML += '<tr>';					
		trHTML += '<th colspan="3">Total Account Receivable</th>';
		trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
		trHTML += '</tr>';

		$('#table-summary-sales').append(trHTML);			
	},
	error: function (jqXHR, textStatus, errorThrown) {
		alert(errorThrown);
	}
});	

$.ajax({		
	url: "cari_summary_dn/" + from + "/" + to + "/" + id_cus + "/",					
	type: "GET",
	dataType: "JSON",
	success: function (response) {

		var trHTML = '';
		bayar = 0;
		bayar_ = 0;
		sal_awl = 0;
		sal_awl_ = 0;
		tambah = 0;
		tambah_ = 0;
		total = 0;
		total_ = 0;
		byr_idr = 0;
		byr_usd = 0;
		ahr_usd = 0;
		ahr_idr = 0;
		eqv_idr = 0;
		sum_foreign_curr = 0;
		sum_eqv_idr = 0;
		sum_not_due = 0;
		sum_amt_aging_1 = 0;
		sum_amt_aging_2 = 0;
		sum_amt_aging_3 = 0;
		sum_amt_aging_4 = 0;
		sum_amt_aging_5 = 0;
		sum_amt_aging_6 = 0;
		sum_amt_aging_7 = 0;
		sum_tot_aging = 0;
		sum_ready_due = 0;
		sum_jml_bln1 = 0;
		sum_jml_bln2 = 0;
		sum_jml_bln3 = 0;
		sum_jml_bln4 = 0;
		sum_jml_bln5 = 0;
		sum_jml_bln6 = 0;
		sum_tot_aging2 = 0;

		trHTML += '<tr>';
		trHTML += '<th colspan="23"></th>';
		trHTML += '</tr>';
		trHTML += '<tr>';
		trHTML += '<th colspan="23">Other Receivable (Debit Note)</th>';
		trHTML += '</tr>';
		trHTML += '<tr>';
		trHTML += '<th colspan="23">Local Debit Note</th>';
		trHTML += '</tr>';
		$.each(response, function (i, item) {
			console.log(item);
			if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

			}	else{	

				if (item.from_curr == 'IDR') {
					sum_foreign_curr += parseFloat(item.foreign_curr); 
					sum_eqv_idr += parseFloat(item.eqv_idr);
					sum_not_due += parseFloat(item.not_due);
					sum_amt_aging_1 += parseFloat(item.amt_aging_1);
					sum_amt_aging_2 += parseFloat(item.amt_aging_2);
					sum_amt_aging_3 += parseFloat(item.amt_aging_3);
					sum_amt_aging_4 += parseFloat(item.amt_aging_4);
					sum_amt_aging_5 += parseFloat(item.amt_aging_5);
					sum_amt_aging_6 += parseFloat(item.amt_aging_6);
					sum_amt_aging_7 += parseFloat(item.amt_aging_7);
					sum_tot_aging += parseFloat(item.tot_aging);
					sum_ready_due += parseFloat(item.ready_due);
					sum_jml_bln1 += parseFloat(item.jml_bln1);
					sum_jml_bln2 += parseFloat(item.jml_bln2);
					sum_jml_bln3 += parseFloat(item.jml_bln3);
					sum_jml_bln4 += parseFloat(item.jml_bln4);
					sum_jml_bln5 += parseFloat(item.jml_bln5);
					sum_jml_bln6 += parseFloat(item.jml_bln6);
					sum_tot_aging2 += parseFloat(item.tot_aging2);

					trHTML += '<tr>';					
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.from_curr + "</td>";
					trHTML += '<td>' + formatMoney(item.foreign_curr) + "</td>";
					trHTML += '<td>' + formatMoney(item.eqv_idr) + "</td>";	
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.not_due) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_1) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_2) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_3) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_4) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_5) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_6) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_7) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging) + "</td>";
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.ready_due) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln1) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln2) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln3) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln4) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln5) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln6) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging2) + "</td>";
					trHTML += '</tr>';
				}			
			}
		});
		trHTML += '<tr>';					
		trHTML += '<th colspan="2">Total Other Receivable Local</th>';
		trHTML += '<th>' + formatMoney(sum_foreign_curr) + "</th>";
		trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
		trHTML += '</tr>';

		$('#table-dn-local').append(trHTML);			
	},
	error: function (jqXHR, textStatus, errorThrown) {
		alert(errorThrown);
	}
});

$.ajax({		
	url: "cari_summary_dn/" + from + "/" + to + "/" + id_cus + "/",					
	type: "GET",
	dataType: "JSON",
	success: function (response) {

		var trHTML = '';
		bayar = 0;
		bayar_ = 0;
		sal_awl = 0;
		sal_awl_ = 0;
		tambah = 0;
		tambah_ = 0;
		total = 0;
		total_ = 0;
		byr_idr = 0;
		byr_usd = 0;
		ahr_usd = 0;
		ahr_idr = 0;
		eqv_idr = 0;
		sum_foreign_curr = 0;
		sum_eqv_idr = 0;
		sum_not_due = 0;
		sum_amt_aging_1 = 0;
		sum_amt_aging_2 = 0;
		sum_amt_aging_3 = 0;
		sum_amt_aging_4 = 0;
		sum_amt_aging_5 = 0;
		sum_amt_aging_6 = 0;
		sum_amt_aging_7 = 0;
		sum_tot_aging = 0;
		sum_ready_due = 0;
		sum_jml_bln1 = 0;
		sum_jml_bln2 = 0;
		sum_jml_bln3 = 0;
		sum_jml_bln4 = 0;
		sum_jml_bln5 = 0;
		sum_jml_bln6 = 0;
		sum_tot_aging2 = 0;

		trHTML += '<tr>';
		trHTML += '<th colspan="23"></th>';
		trHTML += '</tr>';
		trHTML += '<tr>';
		trHTML += '<th colspan="23">Export Debit Note</th>';
		trHTML += '</tr>';
		$.each(response, function (i, item) {
			console.log(item);
			if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

			}	else{	

				if (item.from_curr == 'USD') {
					sum_foreign_curr += parseFloat(item.foreign_curr); 
					sum_eqv_idr += parseFloat(item.eqv_idr);
					sum_not_due += parseFloat(item.not_due);
					sum_amt_aging_1 += parseFloat(item.amt_aging_1);
					sum_amt_aging_2 += parseFloat(item.amt_aging_2);
					sum_amt_aging_3 += parseFloat(item.amt_aging_3);
					sum_amt_aging_4 += parseFloat(item.amt_aging_4);
					sum_amt_aging_5 += parseFloat(item.amt_aging_5);
					sum_amt_aging_6 += parseFloat(item.amt_aging_6);
					sum_amt_aging_7 += parseFloat(item.amt_aging_7);
					sum_tot_aging += parseFloat(item.tot_aging);
					sum_ready_due += parseFloat(item.ready_due);
					sum_jml_bln1 += parseFloat(item.jml_bln1);
					sum_jml_bln2 += parseFloat(item.jml_bln2);
					sum_jml_bln3 += parseFloat(item.jml_bln3);
					sum_jml_bln4 += parseFloat(item.jml_bln4);
					sum_jml_bln5 += parseFloat(item.jml_bln5);
					sum_jml_bln6 += parseFloat(item.jml_bln6);
					sum_tot_aging2 += parseFloat(item.tot_aging2);

					trHTML += '<tr>';					
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.from_curr + "</td>";
					trHTML += '<td>' + formatMoney(item.foreign_curr) + "</td>";
					trHTML += '<td>' + formatMoney(item.eqv_idr) + "</td>";	
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.not_due) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_1) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_2) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_3) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_4) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_5) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_6) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_7) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging) + "</td>";
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.ready_due) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln1) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln2) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln3) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln4) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln5) + "</td>";
					trHTML += '<td>' + formatMoney(item.jml_bln6) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging2) + "</td>";
					trHTML += '</tr>';
				}			
			}
		});
		trHTML += '<tr>';					
		trHTML += '<th colspan="2">Total Other Receivable Export</th>';
		trHTML += '<th>' + formatMoney(sum_foreign_curr) + "</th>";
		trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
		trHTML += '</tr>';

		$('#table-dn-export').append(trHTML);			
	},
	error: function (jqXHR, textStatus, errorThrown) {
		alert(errorThrown);
	}
});

$.ajax({		
	url: "cari_summary_dn/" + from + "/" + to + "/" + id_cus + "/",					
	type: "GET",
	dataType: "JSON",
	success: function (response) {

		var trHTML = '';
		bayar = 0;
		bayar_ = 0;
		sal_awl = 0;
		sal_awl_ = 0;
		tambah = 0;
		tambah_ = 0;
		total = 0;
		total_ = 0;
		byr_idr = 0;
		byr_usd = 0;
		ahr_usd = 0;
		ahr_idr = 0;
		eqv_idr = 0;
		sum_foreign_curr = 0;
		sum_eqv_idr = 0;
		sum_not_due = 0;
		sum_amt_aging_1 = 0;
		sum_amt_aging_2 = 0;
		sum_amt_aging_3 = 0;
		sum_amt_aging_4 = 0;
		sum_amt_aging_5 = 0;
		sum_amt_aging_6 = 0;
		sum_amt_aging_7 = 0;
		sum_tot_aging = 0;
		sum_ready_due = 0;
		sum_jml_bln1 = 0;
		sum_jml_bln2 = 0;
		sum_jml_bln3 = 0;
		sum_jml_bln4 = 0;
		sum_jml_bln5 = 0;
		sum_jml_bln6 = 0;
		sum_tot_aging2 = 0;

		trHTML += '<tr>';
		trHTML += '<th colspan="23"></th>';
		trHTML += '</tr>';
		$.each(response, function (i, item) {
			if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

			}	else{	

				sum_foreign_curr += parseFloat(item.foreign_curr); 
				sum_eqv_idr += parseFloat(item.eqv_idr);
				sum_not_due += parseFloat(item.not_due);
				sum_amt_aging_1 += parseFloat(item.amt_aging_1);
				sum_amt_aging_2 += parseFloat(item.amt_aging_2);
				sum_amt_aging_3 += parseFloat(item.amt_aging_3);
				sum_amt_aging_4 += parseFloat(item.amt_aging_4);
				sum_amt_aging_5 += parseFloat(item.amt_aging_5);
				sum_amt_aging_6 += parseFloat(item.amt_aging_6);
				sum_amt_aging_7 += parseFloat(item.amt_aging_7);
				sum_tot_aging += parseFloat(item.tot_aging);
				sum_ready_due += parseFloat(item.ready_due);
				sum_jml_bln1 += parseFloat(item.jml_bln1);
				sum_jml_bln2 += parseFloat(item.jml_bln2);
				sum_jml_bln3 += parseFloat(item.jml_bln3);
				sum_jml_bln4 += parseFloat(item.jml_bln4);
				sum_jml_bln5 += parseFloat(item.jml_bln5);
				sum_jml_bln6 += parseFloat(item.jml_bln6);
				sum_tot_aging2 += parseFloat(item.tot_aging2);
			}
		});
		trHTML += '<tr>';					
		trHTML += '<th colspan="3">Total Other Receivable</th>';
		trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
		trHTML += '</tr>';

		$('#table-summary-dn').append(trHTML);			
	},
	error: function (jqXHR, textStatus, errorThrown) {
		alert(errorThrown);
	}
});	


$.ajax({		
	url: "cari_summary_all/" + from + "/" + to + "/" + id_cus + "/",					
	type: "GET",
	dataType: "JSON",
	success: function (response) {

		var trHTML = '';
		bayar = 0;
		bayar_ = 0;
		sal_awl = 0;
		sal_awl_ = 0;
		tambah = 0;
		tambah_ = 0;
		total = 0;
		total_ = 0;
		byr_idr = 0;
		byr_usd = 0;
		ahr_usd = 0;
		ahr_idr = 0;
		eqv_idr = 0;
		sum_foreign_curr = 0;
		sum_eqv_idr = 0;
		sum_not_due = 0;
		sum_amt_aging_1 = 0;
		sum_amt_aging_2 = 0;
		sum_amt_aging_3 = 0;
		sum_amt_aging_4 = 0;
		sum_amt_aging_5 = 0;
		sum_amt_aging_6 = 0;
		sum_amt_aging_7 = 0;
		sum_tot_aging = 0;
		sum_ready_due = 0;
		sum_jml_bln1 = 0;
		sum_jml_bln2 = 0;
		sum_jml_bln3 = 0;
		sum_jml_bln4 = 0;
		sum_jml_bln5 = 0;
		sum_jml_bln6 = 0;
		sum_tot_aging2 = 0;

		trHTML += '<tr>';
		trHTML += '<th colspan="23"></th>';
		trHTML += '</tr>';
		$.each(response, function (i, item) {
			if (item.foreign_curr <= 0 && item.eqv_idr <= 0 ) {

			}	else{	

				sum_foreign_curr += parseFloat(item.foreign_curr); 
				sum_eqv_idr += parseFloat(item.eqv_idr);
				sum_not_due += parseFloat(item.not_due);
				sum_amt_aging_1 += parseFloat(item.amt_aging_1);
				sum_amt_aging_2 += parseFloat(item.amt_aging_2);
				sum_amt_aging_3 += parseFloat(item.amt_aging_3);
				sum_amt_aging_4 += parseFloat(item.amt_aging_4);
				sum_amt_aging_5 += parseFloat(item.amt_aging_5);
				sum_amt_aging_6 += parseFloat(item.amt_aging_6);
				sum_amt_aging_7 += parseFloat(item.amt_aging_7);
				sum_tot_aging += parseFloat(item.tot_aging);
				sum_ready_due += parseFloat(item.ready_due);
				sum_jml_bln1 += parseFloat(item.jml_bln1);
				sum_jml_bln2 += parseFloat(item.jml_bln2);
				sum_jml_bln3 += parseFloat(item.jml_bln3);
				sum_jml_bln4 += parseFloat(item.jml_bln4);
				sum_jml_bln5 += parseFloat(item.jml_bln5);
				sum_jml_bln6 += parseFloat(item.jml_bln6);
				sum_tot_aging2 += parseFloat(item.tot_aging2);
			}
		});
		trHTML += '<tr>';					
		trHTML += '<th colspan="3">Grand Total Receivable</th>';
		trHTML += '<th>' + formatMoney(sum_eqv_idr) + "</th>";	
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_not_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_amt_aging_7) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging) + "</th>";
		trHTML += '<td></td>';
		trHTML += '<th>' + formatMoney(sum_ready_due) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln1) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln2) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln3) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln4) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln5) + "</th>";
		trHTML += '<th>' + formatMoney(sum_jml_bln6) + "</th>";
		trHTML += '<th>' + formatMoney(sum_tot_aging2) + "</th>";
		trHTML += '</tr>';

		$('#table-summary-sales-dn').append(trHTML);			
	},
	error: function (jqXHR, textStatus, errorThrown) {
		alert(errorThrown);
	}
});	

}

function cari_kartu_ar2() { 

	$('#table-kartu_ar2 tbody tr').remove();
		// $('#bulan_1').val("");
		// $('#bulan_2').val('');
		// $('#bulan_3').val('');
		// $('#bulan_4').val('');
		// $('#bulan_5').val('');
		// $('#bulan_6').val('');	
		//Date range picker
		$('input[name="cobacoba"]').daterangepicker({
			autoUpdateInput: false,
			locale: {
				cancelLabel: 'Clear'
			}
		});

		$('input[name="cobacoba"]').on('apply.daterangepicker', function (ev, picker) {
			dt_dari_alk = picker.startDate.format('YYYY-MM-DD');
			dt_sampai_alk = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
		});

		$('input[name="cobacoba"]').on('cancel.daterangepicker', function (ev, picker) {
			$(this).val('');
			dt_dari_alk   = "undefined";
			dt_sampai_alk = "undefined";
		});

		var id_cus = $('#customer').val();
		const currentMonth = new Date(dt_sampai_alk);
		var tahun  = currentMonth.getFullYear()
		var bulan1 = currentMonth.getMonth();
		var bulan2 = currentMonth.getMonth() + 1;
		var bulan3 = currentMonth.getMonth() + 2;
		var bulan4 = currentMonth.getMonth() + 3;
		var bulan5 = currentMonth.getMonth() + 4;
		var bulan6 = currentMonth.getMonth() + 5;
		if (bulan1 > 11) {
			var tahun_1 = tahun +1;
		}else{
			var tahun_1 = tahun;
		}
		if (bulan2 > 11) {
			var tahun_2 = tahun +1;
		}else{
			var tahun_2 = tahun;
		}
		if (bulan3 > 11) {
			var tahun_3 = tahun +1;
		}else{
			var tahun_3 = tahun;
		}
		if (bulan4 > 11) {
			var tahun_4 = tahun +1;
		}else{
			var tahun_4 = tahun;
		}
		if (bulan5 > 11) {
			var tahun_5 = tahun +1;
		}else{
			var tahun_5 = tahun;
		}
		if (bulan6 > 11) {
			var tahun_6 = tahun +1;
		}else{
			var tahun_6 = tahun;
		}
		const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		var bulan_1 =  months[bulan1]; 
		var bulan_2 =  months[bulan2]; 
		var bulan_3 =  months[bulan3]; 
		var bulan_4 =  months[bulan4]; 
		var bulan_5 =  months[bulan5]; 
		var bulan_6 =  months[bulan6]; 		

		$.ajax({		
			url: "cari_kartu_ar2/" + dt_dari_alk + "/" + dt_sampai_alk + "/" + id_cus + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				bayar = 0;
				bayar_ = 0;
				sal_awl = 0;
				sal_awl_ = 0;
				tambah = 0;
				tambah_ = 0;
				total = 0;
				total_ = 0;
				byr_idr = 0;
				byr_usd = 0;
				ahr_usd = 0;
				ahr_idr = 0;
				eqv_idr = 0;
				amt_aging_0 = 0;
				amt_aging_1 = 0;
				amt_aging_2 = 0;
				amt_aging_3 = 0;
				amt_aging_4 = 0;
				amt_aging_5 = 0;
				amt_aging_6 = 0;
				amt_aging_7 = 0;
				tot_aging = 0;
				rate = 0;
				tot_aging2 = 0;
				readydue = 0;
				jml_bln1 = 0;
				jml_bln2 = 0;
				jml_bln3 = 0;
				jml_bln4 = 0;
				jml_bln5 = 0;
				jml_bln6 = 0;
				kata = '';
				eqv_idr_ = 0;
				amt_aging_0_ = 0;
				amt_aging_1_ = 0;
				amt_aging_2_ = 0;
				amt_aging_3_ = 0;
				amt_aging_4_ = 0;
				amt_aging_5_ = 0;
				amt_aging_6_ = 0;
				amt_aging_7_ = 0;
				tot_aging_ = 0;
				readydue_ = 0;
				jml_bln1_ = 0;
				jml_bln2_ = 0;
				jml_bln3_ = 0;
				jml_bln4_ = 0;
				jml_bln5_ = 0;
				jml_bln6_ = 0;
				tot_aging__ = 0;

				$.each(response, function (i, item) { 
					if(item.inv_date >= dt_dari_alk){
						sal_awl = 0;
					}	
					else{
						sal_awl = parseFloat(item.amount1 - item.bayar2);
					}

					if(item.inv_date >= dt_dari_alk){
						tambah = parseFloat(item.amount1 - item.bayar2);
					}	
					else{
						tambah = 0;
					}

					total = (sal_awl + tambah) - item.bayar;
					total_ += total;
					bayar = parseFloat(item.bayar);
					bayar_ += bayar;
					console.log(item.bayar);
					tambah_ += tambah;
					kata = 'Total';

					if(item.curr == 'USD'){
						eqv_idr =((sal_awl + tambah) - item.bayar) * item.rate;
						rate = item.rate;
					}	
					else{
						eqv_idr = (sal_awl + tambah) - item.bayar;
						rate = 1;
					}

					if (item.jml_bln1 > 0 && item.duedate > dt_dari_alk) {
						jml_bln1 = eqv_idr;
					}else{
						jml_bln1 = 0;
					}
					if (item.jml_bln2 <= 0) {
						jml_bln2 = 0;
					}else{
						jml_bln2 = eqv_idr;
					}
					if (item.jml_bln3 <= 0) {
						jml_bln3 = 0;
					}else{
						jml_bln3 = eqv_idr;
					}
					if (item.jml_bln4 <= 0) {
						jml_bln4 = 0;
					}else{
						jml_bln4 = eqv_idr;
					}
					if (item.jml_bln5 <= 0) {
						jml_bln5 = 0;
					}else{
						jml_bln5 = eqv_idr;
					}
					if (item.jml_bln6 <= 0) {
						jml_bln6 = 0;
					}else{
						jml_bln6 = eqv_idr;
					}

					if (total <= '0') {
						amt_aging_0 = 0;
						amt_aging_1 = 0;
						amt_aging_2 = 0;
						amt_aging_3 = 0;
						amt_aging_4 = 0;
						amt_aging_5 = 0;
						amt_aging_6 = 0;
						amt_aging_7 = 0;
						tot_aging = 0;
						tot_aging2 = 0;
						readydue = 0;

					}else{
						if(item.duedate <= dt_dari_alk){
							readydue = eqv_idr;
						}else{
							readydue = 0;
						}
						tot_aging2 = eqv_idr;
						if (item.diff_top <= 0) {
							amt_aging_0 = eqv_idr;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 0 && item.diff_top <= 30) {
							amt_aging_0 = 0;
							amt_aging_1 = eqv_idr;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 30 && item.diff_top <= 60) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = eqv_idr;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 60 && item.diff_top <= 90) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = eqv_idr;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 90 && item.diff_top <= 120) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = eqv_idr;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 120 && item.diff_top <= 180) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = eqv_idr;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 180 && item.diff_top <= 360) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = eqv_idr;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 360) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = eqv_idr;
							tot_aging = eqv_idr;
						}

					}

					amt_aging_0_ += amt_aging_0;
					amt_aging_1_ += amt_aging_1;
					amt_aging_2_ += amt_aging_2;
					amt_aging_3_ += amt_aging_3;
					amt_aging_4_ += amt_aging_4;
					amt_aging_5_ += amt_aging_5;
					amt_aging_6_ += amt_aging_6;
					amt_aging_7_ += amt_aging_7;
					tot_aging_ = amt_aging_0_ + amt_aging_1_ + amt_aging_2_ + amt_aging_3_ + amt_aging_4_ + amt_aging_5_ + amt_aging_6_ + amt_aging_7_;
					readydue_ += readydue;
					jml_bln1_ += jml_bln1;
					jml_bln2_ += jml_bln2;
					jml_bln3_ += jml_bln3;
					jml_bln4_ += jml_bln4;
					jml_bln5_ += jml_bln5;
					jml_bln6_ += jml_bln6;
					tot_aging__ = readydue_ + jml_bln1_ + jml_bln2_ + jml_bln3_ + jml_bln4_ + jml_bln5_ + jml_bln6_;


			// ahr_usd = (sal_usd + tot_usd) - byr_usd;
			// ahr_idr = (sal_idr + tot_idr) - byr_idr;

			if (sal_awl <= 0 && tambah <= 0 && item.bayar <= 0 && total <= 0) {

			}	else{

				eqv_idr_ += eqv_idr;
				sal_awl_ += sal_awl;				

				trHTML += '<tr>';					
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.no_invoice + "</td>";	
				trHTML += '<td>' + item.inv_date + "</td>";
				trHTML += '<td>' + item.shipp + "</td>";
				trHTML += '<td>' + item.duedate + "</td>";
				trHTML += '<td>' + item.top + "</td>";
				trHTML += '<td>' + item.curr + "</td>";
				trHTML += '<td>' + formatMoney(rate) + "</td>";
				trHTML += '<td>' + formatMoney(sal_awl) + "</td>";
				trHTML += '<td>' + formatMoney(tambah) + "</td>";	
				trHTML += '<td>' + formatMoney(item.bayar) + "</td>";	
				trHTML += '<td>' + formatMoney(total) + "</td>";
				trHTML += '<td>' + formatMoney(eqv_idr) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_0) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_1) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_2) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_3) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_4) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_5) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_6) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_7) + "</td>";
				trHTML += '<td>' + formatMoney(tot_aging) + "</td>";
				trHTML += '<td></td>';
				trHTML += '<td>' + formatMoney(readydue) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln1) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln2) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln3) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln4) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln5) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln6) + "</td>";
				trHTML += '<td>' + formatMoney(tot_aging) + "</td>";
				trHTML += '</tr>';
			}
		});
trHTML += '<tr>';					
trHTML += '<th colspan="8" style="text-align: center">' +kata+ "</th>";
trHTML += '<th>' + formatMoney(sal_awl_) + "</th>";
trHTML += '<th>' + formatMoney(tambah_) + "</th>";	
trHTML += '<th>' + formatMoney(bayar_) + "</th>";	
trHTML += '<th>' + formatMoney(total_) + "</th>";
trHTML += '<th>' + formatMoney(eqv_idr_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_0_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_1_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_2_) + "</th>";	
trHTML += '<th>' + formatMoney(amt_aging_3_) + "</th>";	
trHTML += '<th>' + formatMoney(amt_aging_4_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_5_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_6_) + "</th>";	
trHTML += '<th>' + formatMoney(amt_aging_7_) + "</th>";	
trHTML += '<th>' + formatMoney(tot_aging_) + "</th>";
trHTML += '<th></th>';
trHTML += '<th>' + formatMoney(readydue_) + "</th>";
trHTML += '<th>' + formatMoney(jml_bln1_) + "</th>";	
trHTML += '<th>' + formatMoney(jml_bln2_) + "</th>";	
trHTML += '<th>' + formatMoney(jml_bln3_) + "</th>";
trHTML += '<th>' + formatMoney(jml_bln4_) + "</th>";
trHTML += '<th>' + formatMoney(jml_bln5_) + "</th>";	
trHTML += '<th>' + formatMoney(jml_bln6_) + "</th>";	
trHTML += '<th>' + formatMoney(tot_aging__) + "</th>";
trHTML += '</tr>';

$('#table-kartu_ar2').append(trHTML);	
$('#bulan_1').val(bulan_1 + ' ' + tahun_1);
$('#bulan_2').val(bulan_2 + ' ' + tahun_2);
$('#bulan_3').val(bulan_3 + ' ' + tahun_3);
$('#bulan_4').val(bulan_4 + ' ' + tahun_4);
$('#bulan_5').val(bulan_5 + ' ' + tahun_5);
$('#bulan_6').val(bulan_6 + ' ' + tahun_6);			
},
error: function (jqXHR, textStatus, errorThrown) {
	alert(errorThrown);
}
});	

}

//ubah september
function cari_mutasi_invoice_dp() { 

	$('#table-mutasi_invoicedp tbody tr').remove();	
		//Date range picker
		$('input[name="cobacoba"]').daterangepicker({
			autoUpdateInput: false,
			locale: {
				cancelLabel: 'Clear'
			}
		});

		$('input[name="cobacoba"]').on('apply.daterangepicker', function (ev, picker) {
			dt_dari_alk = picker.startDate.format('YYYY-MM-DD');
			dt_sampai_alk = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
		});

		$('input[name="cobacoba"]').on('cancel.daterangepicker', function (ev, picker) {
			$(this).val('');
			dt_dari_alk   = "undefined";
			dt_sampai_alk = "undefined";
		});

		var id_cus = $('#customer').val();	
		console.log(dt_dari_alk + dt_sampai_alk)

		

		$.ajax({		
			url: "cari_mutasi_invoice_dp/" + dt_dari_alk + "/" + dt_sampai_alk + "/" + id_cus + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				bayar = 0;
				bayar2 = 0;
				bayar_ = 0;
				sal_awl = 0;
				sal_awl_ = 0;
				tambah = 0;
				tambah_ = 0;
				total = 0;
				total_ = 0;
				byr_idr = 0;
				byr_usd = 0;
				ahr_usd = 0;
				ahr_idr = 0;
				kata = '';
				$.each(response, function (i, item) {
					if (item.bayar2 == '') {
						bayar2 = 0;
					}else{
						bayar2 = item.bayar2;
					}

					if(item.inv_date >= dt_dari_alk){
						sal_awl = 0;
					}	
					else{
						sal_awl = parseFloat(item.amount1 - bayar2);
					}

					if(item.inv_date >= dt_dari_alk){
						tambah = parseFloat(item.amount1 - bayar2);
					}	
					else{
						tambah = 0;
					}

					sal_awl_ += sal_awl;
					total = (sal_awl + tambah) - item.bayar;
					total_ += total;
					bayar = parseFloat(item.bayar);
					bayar_ += bayar;
					tambah_ += tambah;
					kata = 'Total';


			// ahr_usd = (sal_usd + tot_usd) - byr_usd;
			// ahr_idr = (sal_idr + tot_idr) - byr_idr;

			if (sal_awl == '0' && tambah == '0' && item.bayar == '0' && total == '0') {

			}	else{				

				trHTML += '<tr>';					
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.no_invoice + "</td>";	
				trHTML += '<td>' + item.inv_date + "</td>";
				trHTML += '<td>' + item.duedate + "</td>";
				trHTML += '<td>' + item.top + "</td>";
				trHTML += '<td>' + item.curr + "</td>";
				trHTML += '<td>' + formatMoney(item.amount1) + "</td>";
				trHTML += '<td>' + formatMoney(tambah) + "</td>";	
				trHTML += '<td>' + formatMoney(item.bayar) + "</td>";	
				trHTML += '<td>' + formatMoney(total) + "</td>";
				trHTML += '</tr>';
			}
		});
			// trHTML += '<tr>';					
			// 	trHTML += '<td colspan="5" style="text-align: center">' +kata+ "</td>";
			// 	trHTML += '<td>' + formatMoney(sal_awl_) + "</td>";
			// 	trHTML += '<td>' + formatMoney(tambah_) + "</td>";	
			// 	trHTML += '<td>' + formatMoney(bayar_) + "</td>";	
			// 	trHTML += '<td>' + formatMoney(total_) + "</td>";
			// 	trHTML += '</tr>';

			$('#table-mutasi_invoicedp').append(trHTML);				
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

	}


//ubah september
function cari_mutasi_debit_note() { 

	$('#table-mutasi_debitnote tbody tr').remove();	
		//Date range picker
		$('input[name="cobacoba3"]').daterangepicker({
			autoUpdateInput: false,
			locale: {
				cancelLabel: 'Clear'
			}
		});

		$('input[name="cobacoba3"]').on('apply.daterangepicker', function (ev, picker) {
			dt_dari_debnote = picker.startDate.format('YYYY-MM-DD');
			dt_sampai_debnote = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
		});

		$('input[name="cobacoba3"]').on('cancel.daterangepicker', function (ev, picker) {
			$(this).val('');
			dt_dari_debnote   = "undefined";
			dt_sampai_debnote = "undefined";
		});

		var id_cus = $('#customer').val();	
		console.log(dt_dari_debnote + dt_sampai_debnote + id_cus);
		const currentMonth = new Date(dt_sampai_debnote);
		var tahun  = currentMonth.getFullYear()
		var bulan1 = currentMonth.getMonth();
		var bulan2 = currentMonth.getMonth() + 1;
		var bulan3 = currentMonth.getMonth() + 2;
		var bulan4 = currentMonth.getMonth() + 3;
		var bulan5 = currentMonth.getMonth() + 4;
		var bulan6 = currentMonth.getMonth() + 5;
		if (bulan1 > 11) {
			var tahun_1 = tahun +1;
		}else{
			var tahun_1 = tahun;
		}
		if (bulan2 > 11) {
			var tahun_2 = tahun +1;
		}else{
			var tahun_2 = tahun;
		}
		if (bulan3 > 11) {
			var tahun_3 = tahun +1;
		}else{
			var tahun_3 = tahun;
		}
		if (bulan4 > 11) {
			var tahun_4 = tahun +1;
		}else{
			var tahun_4 = tahun;
		}
		if (bulan5 > 11) {
			var tahun_5 = tahun +1;
		}else{
			var tahun_5 = tahun;
		}
		if (bulan6 > 11) {
			var tahun_6 = tahun +1;
		}else{
			var tahun_6 = tahun;
		}
		const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		var bulan_1 =  months[bulan1]; 
		var bulan_2 =  months[bulan2]; 
		var bulan_3 =  months[bulan3]; 
		var bulan_4 =  months[bulan4]; 
		var bulan_5 =  months[bulan5]; 
		var bulan_6 =  months[bulan6]; 	

		

		$.ajax({		
			url: "cari_mutasi_debit_note/" + dt_dari_debnote + "/" + dt_sampai_debnote + "/" + id_cus + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				bayar = 0;
				bayar2 = 0;
				bayar_ = 0;
				sal_awl = 0;
				sal_awl_ = 0;
				tambah = 0;
				tambah_ = 0;
				total = 0;
				total_ = 0;
				byr_idr = 0;
				byr_usd = 0;
				ahr_usd = 0;
				ahr_idr = 0;
				kata = '';
				eqv_idr = 0;
				amt_aging_0 = 0;
				amt_aging_1 = 0;
				amt_aging_2 = 0;
				amt_aging_3 = 0;
				amt_aging_4 = 0;
				amt_aging_5 = 0;
				amt_aging_6 = 0;
				amt_aging_7 = 0;
				tot_aging = 0;
				tot_aging2 = 0;
				readydue = 0;
				jml_bln1 = 0;
				jml_bln2 = 0;
				jml_bln3 = 0;
				jml_bln4 = 0;
				jml_bln5 = 0;
				jml_bln6 = 0;

				eqv_idr_ = 0;
				amt_aging_0_ = 0;
				amt_aging_1_ = 0;
				amt_aging_2_ = 0;
				amt_aging_3_ = 0;
				amt_aging_4_ = 0;
				amt_aging_5_ = 0;
				amt_aging_6_ = 0;
				amt_aging_7_ = 0;
				tot_aging_ = 0;
				readydue_ = 0;
				jml_bln1_ = 0;
				jml_bln2_ = 0;
				jml_bln3_ = 0;
				jml_bln4_ = 0;
				jml_bln5_ = 0;
				jml_bln6_ = 0;
				tot_aging__ = 0;
				$.each(response, function (i, item) {
					console.log(item);
					if (item.bayar2 == '') {
						bayar2 = 0;
					}else{
						bayar2 = item.bayar2;
					}

					if(item.inv_date >= dt_dari_debnote){
						sal_awl = 0;
					}	
					else{
						sal_awl = parseFloat(item.amount1 - bayar2);
					}

					if(item.inv_date >= dt_dari_debnote){
						tambah = parseFloat(item.amount1 - bayar2);
					}	
					else{
						tambah = 0;
					}

					sal_awl_ += sal_awl;
					total = (sal_awl + tambah) - item.bayar;
					total_ += total;
					bayar = parseFloat(item.bayar);
					bayar_ += bayar;
					tambah_ += tambah;
					kata = 'Total';

					eqv_idr =((sal_awl + tambah) - item.bayar) * item.rate;

					if (total <= '0') {
						amt_aging_0 = 0;
						amt_aging_1 = 0;
						amt_aging_2 = 0;
						amt_aging_3 = 0;
						amt_aging_4 = 0;
						amt_aging_5 = 0;
						amt_aging_6 = 0;
						amt_aging_7 = 0;
						tot_aging = 0;
						tot_aging2 = 0;
						readydue = 0;

					}else{
						if(item.duedate < dt_sampai_debnote){
							readydue = eqv_idr;
						}else{
							readydue = 0;
						}
						tot_aging2 = eqv_idr;
						if (item.diff_top <= 0) {
							amt_aging_0 = eqv_idr;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 0 && item.diff_top <= 30) {
							amt_aging_0 = 0;
							amt_aging_1 = eqv_idr;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 30 && item.diff_top <= 60) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = eqv_idr;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 60 && item.diff_top <= 90) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = eqv_idr;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 90 && item.diff_top <= 120) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = eqv_idr;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 120 && item.diff_top <= 180) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = eqv_idr;
							amt_aging_6 = 0;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 180 && item.diff_top <= 360) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = eqv_idr;
							amt_aging_7 = 0;
							tot_aging = eqv_idr;
						}

						if (item.diff_top > 360) {
							amt_aging_0 = 0;
							amt_aging_1 = 0;
							amt_aging_2 = 0;
							amt_aging_3 = 0;
							amt_aging_4 = 0;
							amt_aging_5 = 0;
							amt_aging_6 = 0;
							amt_aging_7 = eqv_idr;
							tot_aging = eqv_idr;
						}

					}

					if (item.jml_bln1 > 0 && item.duedate >= dt_sampai_debnote) {
						jml_bln1 = eqv_idr;
					}else{
						jml_bln1 = 0;
					}
					if (item.jml_bln2 <= 0) {
						jml_bln2 = 0;
					}else{
						jml_bln2 = eqv_idr;
					}
					if (item.jml_bln3 <= 0) {
						jml_bln3 = 0;
					}else{
						jml_bln3 = eqv_idr;
					}
					if (item.jml_bln4 <= 0) {
						jml_bln4 = 0;
					}else{
						jml_bln4 = eqv_idr;
					}
					if (item.jml_bln5 <= 0) {
						jml_bln5 = 0;
					}else{
						jml_bln5 = eqv_idr;
					}
					if (item.jml_bln6 <= 0) {
						jml_bln6 = 0;
					}else{
						jml_bln6 = eqv_idr;
					}


					eqv_idr_ += eqv_idr;
					amt_aging_0_ += amt_aging_0;
					amt_aging_1_ += amt_aging_1;
					amt_aging_2_ += amt_aging_2;
					amt_aging_3_ += amt_aging_3;
					amt_aging_4_ += amt_aging_4;
					amt_aging_5_ += amt_aging_5;
					amt_aging_6_ += amt_aging_6;
					amt_aging_7_ += amt_aging_7;
					tot_aging_ = amt_aging_0_ + amt_aging_1_ + amt_aging_2_ + amt_aging_3_ + amt_aging_4_ + amt_aging_5_ + amt_aging_6_ + amt_aging_7_;
					readydue_ += readydue;
					jml_bln1_ += jml_bln1;
					jml_bln2_ += jml_bln2;
					jml_bln3_ += jml_bln3;
					jml_bln4_ += jml_bln4;
					jml_bln5_ += jml_bln5;
					jml_bln6_ += jml_bln6;
					tot_aging__ = readydue_ + jml_bln1_ + jml_bln2_ + jml_bln3_ + jml_bln4_ + jml_bln5_ + jml_bln6_;


			// ahr_usd = (sal_usd + tot_usd) - byr_usd;
			// ahr_idr = (sal_idr + tot_idr) - byr_idr;

			if (sal_awl <= 0 && tambah <= 0 && item.bayar <= 0 && total <= 0) {

			}	else{				

				trHTML += '<tr>';					
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.no_invoice + "</td>";	
				trHTML += '<td>' + item.inv_date + "</td>";
				trHTML += '<td>' + item.supplier + "</td>";
				trHTML += '<td>' + item.attn + "</td>";	
				trHTML += '<td>' + item.duedate + "</td>";
				trHTML += '<td>' + item.duedate_update + "</td>";
				trHTML += '<td>' + item.top + "</td>";
				trHTML += '<td>' + item.from_curr + "</td>";
				trHTML += '<td>' + formatMoney(item.rate) + "</td>";
				trHTML += '<td>' + formatMoney(sal_awl) + "</td>";
				trHTML += '<td>' + formatMoney(tambah) + "</td>";	
				trHTML += '<td>' + formatMoney(item.bayar) + "</td>";	
				trHTML += '<td>' + formatMoney(total) + "</td>";
				trHTML += '<td>' + formatMoney(eqv_idr) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_0) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_1) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_2) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_3) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_4) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_5) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_6) + "</td>";
				trHTML += '<td>' + formatMoney(amt_aging_7) + "</td>";
				trHTML += '<td>' + formatMoney(tot_aging) + "</td>";
				trHTML += '<td></td>';
				trHTML += '<td>' + formatMoney(readydue) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln1) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln2) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln3) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln4) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln5) + "</td>";
				trHTML += '<td>' + formatMoney(jml_bln6) + "</td>";
				trHTML += '<td>' + formatMoney(tot_aging) + "</td>";
				trHTML += '</tr>';
			}
		});
trHTML += '<tr>';					
trHTML += '<th colspan="10" style="text-align: center">' +kata+ "</th>";
trHTML += '<th>' + formatMoney(sal_awl_) + "</th>";
trHTML += '<th>' + formatMoney(tambah_) + "</th>";	
trHTML += '<th>' + formatMoney(bayar_) + "</th>";	
trHTML += '<th>' + formatMoney(total_) + "</th>";
trHTML += '<th>' + formatMoney(eqv_idr_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_0_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_1_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_2_) + "</th>";	
trHTML += '<th>' + formatMoney(amt_aging_3_) + "</th>";	
trHTML += '<th>' + formatMoney(amt_aging_4_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_5_) + "</th>";
trHTML += '<th>' + formatMoney(amt_aging_6_) + "</th>";	
trHTML += '<th>' + formatMoney(amt_aging_7_) + "</th>";	
trHTML += '<th>' + formatMoney(tot_aging_) + "</th>";
trHTML += '<th></th>';
trHTML += '<th>' + formatMoney(readydue_) + "</th>";
trHTML += '<th>' + formatMoney(jml_bln1_) + "</th>";	
trHTML += '<th>' + formatMoney(jml_bln2_) + "</th>";	
trHTML += '<th>' + formatMoney(jml_bln3_) + "</th>";
trHTML += '<th>' + formatMoney(jml_bln4_) + "</th>";
trHTML += '<th>' + formatMoney(jml_bln5_) + "</th>";	
trHTML += '<th>' + formatMoney(jml_bln6_) + "</th>";	
trHTML += '<th>' + formatMoney(tot_aging__) + "</th>";
trHTML += '</tr>';

$('#table-mutasi_debitnote').append(trHTML);	
$('#bulan_1').val(bulan_1 + ' ' + tahun_1);
$('#bulan_2').val(bulan_2 + ' ' + tahun_2);
$('#bulan_3').val(bulan_3 + ' ' + tahun_3);
$('#bulan_4').val(bulan_4 + ' ' + tahun_4);
$('#bulan_5').val(bulan_5 + ' ' + tahun_5);
$('#bulan_6').val(bulan_6 + ' ' + tahun_6);			

},
error: function (jqXHR, textStatus, errorThrown) {
	alert('Error get data from ajax');
}
});	

}


function cari_invoice_manual_post(){

	$('#table-approval-invoice-manual tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_invoice_manual_post/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_invoice + "</td>";					
					trHTML += '<td>' + item.customer + "</td>";	
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.inv_date + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.total + "</td>";	
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_inv_mnl_approv" id="pilih_inv_mnl_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-invoice-manual').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


function cari_invoice_manual_second_approv(){
	$('#table-approval-invoice-manual tbody tr').remove();
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	$.ajax({
		url: "cari_invoice_manual_second_approv/" + from + "/" + to + "/",
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';
				trHTML += '<td>' + item.no_invoice + "</td>";
				trHTML += '<td>' + item.customer + "</td>";
				trHTML += '<td>' + item.shipp + "</td>";
				trHTML += '<td>' + item.doc_type + "</td>";
				trHTML += '<td>' + item.doc_number + "</td>";
				trHTML += '<td>' + item.inv_date + "</td>";
				trHTML += '<td>' + item.type + "</td>";
				trHTML += '<td>' + item.total + "</td>";
				trHTML += '<td>' + item.status + "</td>";
				trHTML += '<td>' + item.id + "</td>";
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_inv_mnl_approv" id="pilih_inv_mnl_approv" class="flat" value="' + item.id + '"></td>';
				trHTML += '</tr>';
			});
			$('#table-approval-invoice-manual').append(trHTML);
		},
		error: function () { alert('Error get data from ajax'); }
	});
}

	function approve_invoice_manual(){
		var promises = [];
		document.getElementsByName("pilih_inv_mnl_approv").forEach(function(cek) {
			if (cek.checked) {
				var id = cek.value;
				promises.push(new Promise(function(resolve) {
					$.ajax({
						url: "approve_invoice_manual/",
						type: "POST",
						data: { "id_inv": id },
						dataType: "JSON",
						success: function(data) {
							resolve({ id: id, success: !!(data && data.status), no_doc: (data && data.no_doc) || null });
						},
						error: function() {
							resolve({ id: id, success: false, no_doc: null });
						}
					});
				}));
			}
		});
		return Promise.all(promises);
	}

async function refresh_manual(){
	Swal.fire({
		title: 'Sedang memproses...',
		html: 'Mohon tunggu, sedang approve invoice manual.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var results = await approve_invoice_manual();
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedInvoiceManualIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Sebagian Gagal',
			html: 'Berhasil: <b>' + berhasil + ' invoice</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			confirmButtonText: 'Tutup',
			showDenyButton: true,
			denyButtonText: 'Coba Lagi',
			denyButtonColor: '#e74c3c'
		}).then(function(result) {
			if (result.isDenied) { retry_approve_invoice_manual(); }
		});
	} else {
		window._failedInvoiceManualIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Berhasil',
			text: berhasil + ' invoice berhasil di-approve.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_invoice_manual_post();
	}
}

async function retry_approve_invoice_manual(){
	var items = window._failedInvoiceManualIds || [];
	if (!items.length) return;

	Swal.fire({
		title: 'Sedang memproses ulang...',
		html: 'Mohon tunggu, sedang approve ulang <b>' + items.length + ' invoice</b>.',
		allowOutsideClick: false,
		allowEscapeKey: false,
		didOpen: function() { Swal.showLoading(); }
	});

	var promises = items.map(function(item) {
		return new Promise(function(resolve) {
			$.ajax({
				url: "approve_invoice_manual/",
				type: "POST",
				data: { "id_inv": item.id },
				dataType: "JSON",
				success: function(data) {
					resolve({ id: item.id, success: !!(data && data.status), no_doc: (data && data.no_doc) || item.no_doc });
				},
				error: function() {
					resolve({ id: item.id, success: false, no_doc: item.no_doc });
				}
			});
		});
	});

	var results = await Promise.all(promises);
	var berhasil = results.filter(function(r){ return r.success; }).length;
	var gagal    = results.filter(function(r){ return !r.success; }).length;

	if (gagal > 0) {
		window._failedInvoiceManualIds = results.filter(function(r){ return !r.success; });
		Swal.fire({
			icon: 'warning',
			title: 'Masih Ada yang Gagal',
			html: 'Berhasil: <b>' + berhasil + ' invoice</b><br>Gagal: <b style="color:#c0392b">' + gagal + ' invoice</b>',
			confirmButtonText: 'Tutup',
			showDenyButton: true,
			denyButtonText: 'Coba Lagi',
			denyButtonColor: '#e74c3c'
		}).then(function(result) {
			if (result.isDenied) { retry_approve_invoice_manual(); }
		});
	} else {
		window._failedInvoiceManualIds = [];
		Swal.fire({
			icon: 'success',
			title: 'Semua Berhasil',
			text: berhasil + ' invoice berhasil di-approve.',
			timer: 2000,
			showConfirmButton: false
		});
		cari_invoice_manual_post();
	}
}

	function modal_show_approve_invoice_manual() {
		var checked = document.querySelectorAll('input[name="pilih_inv_mnl_approv"]:checked');
		if (checked.length === 0) {
			Swal.fire({
				icon: 'info',
				title: 'Belum Ada yang Dipilih',
				text: 'Silakan pilih invoice terlebih dahulu.',
				confirmButtonText: 'OK'
			});
			return;
		}
		Swal.fire({
			icon: 'question',
			title: 'Konfirmasi Approve',
			html: 'Anda akan approve <b>' + checked.length + ' dokumen invoice</b>.<br>Lanjutkan?',
			confirmButtonText: 'Ya, Approve',
			confirmButtonColor: '#3085d6',
			showCancelButton: true,
			cancelButtonText: 'Batal'
		}).then(function(result) {
			if (result.isConfirmed) { refresh_manual(); }
		});
	}


	function check_approv_invoice_manual(ele) { 

		var checkboxes = document.getElementsByTagName('input');
		if (ele.checked) {
			for (var i = 0; i < checkboxes.length; i++) {
				if (checkboxes[i].type == 'checkbox'  && !(checkboxes[i].disabled) ) {
					checkboxes[i].checked = true;
				}
			}
		} else {
			for (var i = 0; i < checkboxes.length; i++) {
				if (checkboxes[i].type == 'checkbox') {
					checkboxes[i].checked = false;
				}
			}
		}
	}


	function export_kartu_ar2() { 		
		var id_cus = $('#customer').val();
		const currentMonth = new Date(dt_sampai_alk);
		var tahun  = currentMonth.getFullYear()
		var bulan1 = currentMonth.getMonth();
		var bulan2 = currentMonth.getMonth() + 1;
		var bulan3 = currentMonth.getMonth() + 2;
		var bulan4 = currentMonth.getMonth() + 3;
		var bulan5 = currentMonth.getMonth() + 4;
		var bulan6 = currentMonth.getMonth() + 5;
		if (bulan1 > 11) {
			var tahun_1 = tahun +1;
		}else{
			var tahun_1 = tahun;
		}
		if (bulan2 > 11) {
			var tahun_2 = tahun +1;
		}else{
			var tahun_2 = tahun;
		}
		if (bulan3 > 11) {
			var tahun_3 = tahun +1;
		}else{
			var tahun_3 = tahun;
		}
		if (bulan4 > 11) {
			var tahun_4 = tahun +1;
		}else{
			var tahun_4 = tahun;
		}
		if (bulan5 > 11) {
			var tahun_5 = tahun +1;
		}else{
			var tahun_5 = tahun;
		}
		if (bulan6 > 11) {
			var tahun_6 = tahun +1;
		}else{
			var tahun_6 = tahun;
		}
		const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		var bulan_1 =  months[bulan1]; 
		var bulan_2 =  months[bulan2]; 
		var bulan_3 =  months[bulan3]; 
		var bulan_4 =  months[bulan4]; 
		var bulan_5 =  months[bulan5]; 
		var bulan_6 =  months[bulan6]; 

		$('#bulan_1').append(bulan_1 + ' ' + tahun_1);
		$('#bulan_2').append(bulan_2 + ' ' + tahun_2);
		$('#bulan_3').append(bulan_3 + ' ' + tahun_3);
		$('#bulan_4').append(bulan_4 + ' ' + tahun_4);
		$('#bulan_5').append(bulan_5 + ' ' + tahun_5);
		$('#bulan_6').append(bulan_6 + ' ' + tahun_6);		
		window.open(".../../export_excel_kartu_ar2/" + dt_dari_alk  + "/" + dt_sampai_alk  + "/" + "/" + id_cus + "/" + bulan_1  + "/" + bulan_2  + "/" + bulan_3  + "/" + bulan_4  + "/" + bulan_5  + "/" + bulan_6  + "/" + tahun_1  + "/" + tahun_2  + "/" + tahun_3  + "/" + tahun_4  + "/" + tahun_5  + "/" + tahun_6  + "/"); 
	}

//ubah september
function export_mutasi_debit_note() { 		
	var id_cus = $('#customer').val();	
	const currentMonth = new Date(dt_sampai_debnote);
	var tahun  = currentMonth.getFullYear()
	var bulan1 = currentMonth.getMonth();
	var bulan2 = currentMonth.getMonth() + 1;
	var bulan3 = currentMonth.getMonth() + 2;
	var bulan4 = currentMonth.getMonth() + 3;
	var bulan5 = currentMonth.getMonth() + 4;
	var bulan6 = currentMonth.getMonth() + 5;
	if (bulan1 > 11) {
		var tahun_1 = tahun +1;
	}else{
		var tahun_1 = tahun;
	}
	if (bulan2 > 11) {
		var tahun_2 = tahun +1;
	}else{
		var tahun_2 = tahun;
	}
	if (bulan3 > 11) {
		var tahun_3 = tahun +1;
	}else{
		var tahun_3 = tahun;
	}
	if (bulan4 > 11) {
		var tahun_4 = tahun +1;
	}else{
		var tahun_4 = tahun;
	}
	if (bulan5 > 11) {
		var tahun_5 = tahun +1;
	}else{
		var tahun_5 = tahun;
	}
	if (bulan6 > 11) {
		var tahun_6 = tahun +1;
	}else{
		var tahun_6 = tahun;
	}
	const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
	var bulan_1 =  months[bulan1]; 
	var bulan_2 =  months[bulan2]; 
	var bulan_3 =  months[bulan3]; 
	var bulan_4 =  months[bulan4]; 
	var bulan_5 =  months[bulan5]; 
	var bulan_6 =  months[bulan6]; 

	$('#bulan_1').append(bulan_1 + ' ' + tahun_1);
	$('#bulan_2').append(bulan_2 + ' ' + tahun_2);
	$('#bulan_3').append(bulan_3 + ' ' + tahun_3);
	$('#bulan_4').append(bulan_4 + ' ' + tahun_4);
	$('#bulan_5').append(bulan_5 + ' ' + tahun_5);
	$('#bulan_6').append(bulan_6 + ' ' + tahun_6);		
	window.open(".../../export_excel_mutasi_debit_note/" + dt_dari_debnote  + "/" + dt_sampai_debnote  + "/" + "/" + id_cus + "/" + bulan_1  + "/" + bulan_2  + "/" + bulan_3  + "/" + bulan_4  + "/" + bulan_5  + "/" + bulan_6  + "/" + tahun_1  + "/" + tahun_2  + "/" + tahun_3  + "/" + tahun_4  + "/" + tahun_5  + "/" + tahun_6  + "/"); 
}

//ubah september
function export_mutasi_invoice_dp() { 		
	var id_cus = $('#customer').val();	
	window.open(".../../export_excel_mutasi_invoicedp/" + dt_dari_alk  + "/" + dt_sampai_alk  + "/" + "/" + id_cus + "/" ); 
}

function export_kartu_ar() {
	var from = $('#filter_from').val();
	var to   = $('#filter_to').val();
	var id_customer = $('#customer').val();
	const currentMonth = new Date(to);
	var tahun  = currentMonth.getFullYear()
	var bulan1 = currentMonth.getMonth();
	var bulan2 = currentMonth.getMonth() + 1;
	var bulan3 = currentMonth.getMonth() + 2;
	var bulan4 = currentMonth.getMonth() + 3;
	var bulan5 = currentMonth.getMonth() + 4;
	var bulan6 = currentMonth.getMonth() + 5;
	if (bulan1 > 11) {
		var tahun_1 = tahun +1;
	}else{
		var tahun_1 = tahun;
	}
	if (bulan2 > 11) {
		var tahun_2 = tahun +1;
	}else{
		var tahun_2 = tahun;
	}
	if (bulan3 > 11) {
		var tahun_3 = tahun +1;
	}else{
		var tahun_3 = tahun;
	}
	if (bulan4 > 11) {
		var tahun_4 = tahun +1;
	}else{
		var tahun_4 = tahun;
	}
	if (bulan5 > 11) {
		var tahun_5 = tahun +1;
	}else{
		var tahun_5 = tahun;
	}
	if (bulan6 > 11) {
		var tahun_6 = tahun +1;
	}else{
		var tahun_6 = tahun;
	}
	const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
	var bulan_1 =  months[bulan1]; 
	var bulan_2 =  months[bulan2]; 
	var bulan_3 =  months[bulan3]; 
	var bulan_4 =  months[bulan4]; 
	var bulan_5 =  months[bulan5]; 
	var bulan_6 =  months[bulan6]; 

	$('#bulan_1').append(bulan_1 + ' ' + tahun_1);
	$('#bulan_2').append(bulan_2 + ' ' + tahun_2);
	$('#bulan_3').append(bulan_3 + ' ' + tahun_3);
	$('#bulan_4').append(bulan_4 + ' ' + tahun_4);
	$('#bulan_5').append(bulan_5 + ' ' + tahun_5);
	$('#bulan_6').append(bulan_6 + ' ' + tahun_6);		
	window.open(".../../export_excel_kartu_ar/" + from + "/" + to + "/" + "/" + id_customer + "/" + bulan_1  + "/" + bulan_2  + "/" + bulan_3  + "/" + bulan_4  + "/" + bulan_5  + "/" + bulan_6  + "/" + tahun_1  + "/" + tahun_2  + "/" + tahun_3  + "/" + tahun_4  + "/" + tahun_5  + "/" + tahun_6  + "/"); 
}


function cari_invoice_appv(){

	$('#table-approval-invoice tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_invoice_appv/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_invoice + "</td>";					
					trHTML += '<td>' + item.customer + "</td>";	
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.inv_date + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_inv_reverse" id="pilih_inv_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-invoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


	function modal_show_reverse_invoice() { 

		var cek_inv = document.getElementsByName("pilih_inv_reverse");	
		for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-reverse-invoice').modal('show');  
		    } 
		}	
	}

	function modal_show_reverse_alokasi() { 

		var cek_inv = document.getElementsByName("pilih_alokasi_approv");	
		for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-reverse-alokasi').modal('show');  
		    } 
		}	
	}


	async function refresh_rvs(){
		var result = await rvs_invoice()
		console.log(result);
		var cek_inv = document.getElementsByName("pilih_inv_reverse");	
		for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
		    	var coba = parseInt(i + 1);		
		    }
		}
		alert("Invoice Successfully Reverse");
   // cari_invoice_appv();
}

async function refresh_rvs_alk(){
	var result = await rvs_alokasi()
	console.log(result);
	var cek_inv = document.getElementsByName("pilih_alokasi_approv");	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
		    	var coba = parseInt(i + 1);		
		    }
		}
		alert("Alokasi Successfully Reverse");
   // cari_invoice_appv();
}


function rvs_alokasi(){
	//
	var cek_inv = document.getElementsByName("pilih_alokasi_approv");	
	var keter = $('[name="keter"]').val()	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,
                	"keter": keter,			
                };
				//
				$.ajax({						
					url: "rvs_alokasi/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-reverse-alokasi').modal('hide');
				console.log(id_inv);  
				window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function rvs_invoice(){
	//
	var cek_inv = document.getElementsByName("pilih_inv_reverse");	
	var keter = $('[name="keter"]').val()	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,
                	"keter": keter,			
                };
				//
				$.ajax({						
					url: "rvs_invoice/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-reverse-invoice').modal('hide');
				console.log(id_inv);  
				window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function cari_invoice_manual_appv(){

		$('#table-approval-invoice-manual tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_invoice_manual_appv/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_invoice + "</td>";					
					trHTML += '<td>' + item.customer + "</td>";	
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.inv_date + "</td>";	
					trHTML += '<td>' + item.type + "</td>";	
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_inv_mnl_rvs" id="pilih_inv_mnl_approv" class="flat" value = ' + item.no_invoice + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-invoice-manual').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				nag_pesan('The invoice list could not be loaded. Please try again.', 'Load failed', 'error');
			}
		});	
	}


	function modal_show_reverse_invoice_manual() { 

		var cek_inv = document.getElementsByName("pilih_inv_mnl_rvs");	
		for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-reverse-invoice-manual').modal('show');  
		    } 
		}	
	}


	async function refresh_manual_rvs(){
		var result = await reverse_invoice_manual()
		console.log(result);
		var cek_inv = document.getElementsByName("pilih_inv_mnl_rvs");	
		for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
		    	var coba = parseInt(i + 1);		
		    }
		}
		nag_pesan('Invoice successfully reversed.', 'Reverse', 'success');
   // cari_invoice_manual_appv();
}


function reverse_invoice_manual(){
	//
	var cek_inv = document.getElementsByName("pilih_inv_mnl_rvs");
	var keter = $('[name="keter"]').val()	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,
                	"keter": keter,			
                };
				//
				$.ajax({						
					url: "reverseinvoice_manual/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-reverse-invoice-manual').modal('hide');
				console.log(id_inv);  
				window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function cari_kwt_appv(){

		$('#table-kwt-rvs tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_kwt_appv/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_kwt + "</td>";					
					trHTML += '<td>' + item.tgl_kwt + "</td>";	
					trHTML += '<td>' + item.supp + "</td>";
					trHTML += '<td>' + item.curr + ' '+ item.total + "</td>";
					trHTML += '<td>' + item.bilang + "</td>";
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_kwt_rvs" id="pilih_kwt_rvs" class="flat" value = ' + item.no_kwt + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-kwt-rvs').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}

	function modal_show_reverse_kwt() { 

		var cek_inv = document.getElementsByName("pilih_kwt_rvs");	
		for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-reverse-kwt').modal('show');  
		    } 
		}	
	}

	async function refresh_rvs_kwt(){
		var result = await reverse_kwt()
		console.log(result);
		var cek_inv = document.getElementsByName("pilih_kwt_rvs");	
		for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
		    	var coba = parseInt(i + 1);		
		    }
		}
		alert(" Invoice Successfully Reverse");
   // cari_invoice_manual_appv();
}


function reverse_kwt(){
	//
	var cek_inv = document.getElementsByName("pilih_kwt_rvs");
	var keter = $('[name="keter"]').val()	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,
                	"keter": keter,			
                };
				//
				$.ajax({						
					url: "reverse_kwt/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-reverse-kwt').modal('hide');
				console.log(id_inv);  
				window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function cari_alokasi_appv(){

		$('#table-alokasi-rvs tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_alokasi_appv/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_alk + "</td>";					
					trHTML += '<td>' + item.tgl_alk + "</td>";	
					trHTML += '<td>' + item.supplier + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.bank + "</td>";	
					trHTML += '<td>' + item.account + "</td>";	
					trHTML += '<td>' + item.curr + "</td>";	
					trHTML += '<td>' + item.amount + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_alokasi_approv" id="pilih_alokasi_approv" class="flat" value = ' + item.no_alk + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-alokasi-rvs').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}



	function simpankwitansi() { 

		return new Promise(resolve => {		
			setTimeout(() => {
				var msg
				var data = [];		
            //
            var no_kwt 		= $('#kwt_number').val();
            var tgl_kwt     = $('#kwt_date').val();
            var supp        = $('#customer').val();
            var total       = $('#total').val();
            var terbilang   = $('#terbilang').val();
            var status      = "POST"
			//			
			data.push({		
				"no_kwt": no_kwt,
				"tgl_kwt": tgl_kwt,
				"supp": supp,	
				"total": total,					
				"terbilang": terbilang,
				"status": status,															
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpankwitansi/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					// Delete Table Invoice Detail Temporary
					delete_kwt_detail_temporary();
					// Print Preview Invoice
					let no_kwt= $('[name="kwt_no"]').val();
					print_kwitansi(no_kwt);
                    // Reload Page
                    window.location.href = window.location.href;

                },
                error: function (jqXHR, textStatus, errorThrown) {
                	msg = 'Error Input Detail' + jqXHR.text
                }
            });
			resolve({
				msg: msg,
			});

		}, 100);
		});

	}


	function add_memo() {

		$cust = $('#nama_supp').val();
		$idcust = $('[name="customer"]').val()
	//\
	// alert($cust);
	$('[name="no_memo"]').val('');
	$('[name="custm"]').val($cust);
	$('[name="id_custm"]').val($idcust);
	$('#filter_customer_memo').val($idcust).trigger('change');
	//
	// $('#table-dn tbody tr').remove();	
	// $('#table-sj tbody tr').remove();
	// //
	// $('#so_number1').val("");
	// //$('#id_sj').val("");
	// //Clear Value : Total, Discount, Down Payment, Return, Total With Out Tax, VAT, Grand Total
	// $('#total').val("");
	// $('#discount').val("");
	// $('#dp').val("");
	// $('#return').val("");
	// $('#twot').val("");
	// $('#vat').val("");
	// $('#grandtotal').val("");	
	// //
	// $('#table-sj-2 tbody tr').remove();	
	// //
	delete_memo_temp();

}


function delete_memo_temp(){

				//
				$.ajax({						
					url: "delete_memo_temp/",		
				});   	

			}

			function cari_inv_memo() {

				var keyword = $('#carinoinv').val().toUpperCase();

				$('#table-inv-memo tbody tr').each(function () {
					var no_memo = $(this).find('td').eq(3).text().toUpperCase();
					var no_invoice = $(this).find('td').eq(5).text().toUpperCase();

					if (no_memo.indexOf(keyword) > -1 || no_invoice.indexOf(keyword) > -1) {
						$(this).show();
					} else {
						$(this).hide();
					}
				});
			}

			function cari_data_memo() {

				$('#table-inv-memo tbody tr').remove();
		//Date range picker
		var dt_dari_memo = $('#filter_from').val();
		var dt_sampai_memo = $('#filter_to').val();

		var id_customer = $('#filter_customer_memo').val();

		console.log(dt_dari_memo + ' ' + dt_sampai_memo + ' ' + id_customer);

		// Loader NAG di modal Add Memo (create_debitnote) - di halaman lain
		// elemennya tidak ada, jadi baris ini tidak berefek apa-apa.
		$('#dn-memo-loader').addClass('show');
		$.ajax({
			url: "cari_invoice_memo/" + dt_dari_memo + "/" + dt_sampai_memo + "/" + id_customer + "/" ,
			type: "GET",
			dataType: "JSON",
			complete: function () {
				$('#dn-memo-loader').removeClass('show');
			},
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 								
					trHTML += '<tr>';					
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td>' + item.supplier + "</td>";
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.nm_memo + "</td>";
					trHTML += '<td>' + item.tgl_memo + "</td>";
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td>' + item.grand_total + "</td>";		
					trHTML += '<td><input type="checkbox" name="mdl_cek_memo" id="mdl_cek_memo" class="flat"  onclick="modal_sum_total_memo(value = ' +  item.grand_total + ')"></td>';
					trHTML += '<td hidden>' + item.id_supplier + "</td>";

					trHTML += '</tr>';
				});

				$('#table-inv-memo').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load memo data.' });
			}
		});	

	}


	function modal_sum_total_memo(){
		
		var input_memo = document.getElementsByName("mdl_cek_memo");
	// var hanya_baca = document.getElementsByName("mdl_amo");	
	var total = 0;

	for (var i = 0; i < input_memo.length; i++) {
		if (input_memo[i].checked) {	
			total += parseFloat(input_memo[i].value);

		}else {				

		}
		type: "POST";
	}
    // alert(total);					

    document.getElementsByName("val_memo")[0].value = total;
    document.getElementsByName("val_memo_h")[0].value = formatMoney(total);

}


function duplicate_data_memo(){ 

	var ttl_memo    = $('[name="val_memo"]').val();
	var ttl_memo_h 	= formatMoney(ttl_memo);
	console.log(ttl_memo);

	$('[name="total_value"]').val(ttl_memo_h);
	$('[name="total_value_h"]').val(ttl_memo);
	$('[name="total_value_idr"]').val(ttl_memo_h);
	$('[name="total_value_idr_h"]').val(ttl_memo);
 	// delete_invoice_detail_alo();
 	simpan_invoice_detail_memo();


 }


 function simpan_invoice_detail_memo(){
 	return new Promise(resolve => {		
 		setTimeout(() => {
 			var msg
 			var data = [];	

 			$("#table-inv-memo input[name='mdl_cek_memo']:checked").each(function () {
 				var rows = $(this).closest("tr")[0];
				//
                //
                data.push({
					//"id_invoice_proforma": rows.cells[0].innerHTML,
					"id": rows.cells[0].innerHTML,
					"id_supplier": rows.cells[9].innerHTML,
					"supplier": rows.cells[1].innerHTML,
					"customer": rows.cells[2].innerHTML,
					"nm_memo": rows.cells[3].innerHTML,
					"memo_date": rows.cells[4].innerHTML,
					"no_invoice": rows.cells[5].innerHTML,
					"curr": rows.cells[6].innerHTML,
					"total": rows.cells[7].innerHTML,
				});

            });

 			var fdata = {
 				'data_table': data
 			}
 			console.log(fdata);
 			$.ajax({				
 				url: "simpan_invoice_detail_memo/",
 				type: "POST",
 				data: fdata,
 				dataType: "JSON",
 				success: function (data) {

					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SO Proforma Temporary
					load_invoice_detail_memo();                   		
					$('#modal-add-memo').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text;
					Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to add memo data.' });
				}
			});
 			resolve({
 				msg: msg,
 			});

 		}, 100);
 	});
 }




 function load_invoice_detail_memo(){ 

	// $('#table-dn tbody tr').remove();

	var coa = "<input style='width: 250px;' class='form-control' value='1.34.04' list='nm_coa' name='nm_coa' oninput='dn_coa_perbarui_nama(this)'> <small class='dn-coa-nama'></small> <datalist id='nm_coa'> <option value = '-'>-</option><option value = '1.01.01'>1.01.01 KAS KECIL PABRIK</option> <option value = '1.01.02'>1.01.02 KAS KECIL KANTOR</option> <option value = '1.01.03'>1.01.03 KAS BESAR</option> <option value = '1.10.01'>1.10.01 BCA 008-997-1979</option> <option value = '1.10.02'>1.10.02 BCA 008-998-1982</option> <option value = '1.10.11'>1.10.11 BNI 442-244-2000</option> <option value = '1.10.21'>1.10.21 CIMB NIAGA 800-17781-4600</option> <option value = '1.10.81'>1.10.81 BCA 008-403-6249</option> <option value = '1.20.01'>1.20.01 OBLIGASI</option> <option value = '1.30.01'>1.30.01 PIUTANG USAHA PIHAK KETIGA - LOKAL</option> <option value = '1.30.02'>1.30.02 PIUTANG USAHA PIHAK KETIGA - EKSPOR</option> <option value = '1.32.01'>1.32.01 PIUTANG USAHA PIHAK BERELASI - LOKAL</option> <option value = '1.32.02'>1.32.02 PIUTANG USAHA PIHAK BERELASI - EKSPOR</option> <option value = '1.34.01'>1.34.01 PIUTANG LAIN-LAIN PIHAK KETIGA - LOKAL</option> <option value = '1.34.02'>1.34.02 PIUTANG LAIN-LAIN PIHAK KETIGA - EKSPOR</option> <option value = '1.34.03'>1.34.03 PIUTANG LAIN-LAIN PIHAK KETIGA - SPAREPARTS</option> <option value = '1.34.51'>1.34.51 PIUTANG LAIN-LAIN PIHAK KETIGA - KARYAWAN</option> <option value = '1.34.61'>1.34.61 PIUTANG LAIN-LAIN PIHAK KETIGA - PPH 23</option> <option value = '1.34.99'>1.34.99 PIUTANG LAIN-LAIN PIHAK KETIGA - LAIN-LAIN</option> <option value = '1.35.01'>1.35.01 PIUTANG LAIN-LAIN PIHAK BERELASI - LOKAL</option> <option value = '1.35.02'>1.35.02 PIUTANG LAIN-LAIN PIHAK BERELASI - EKSPOR</option> <option value = '1.35.03'>1.35.03 PIUTANG LAIN-LAIN PIHAK BERELASI - SPAREPARTS</option> <option value = '1.35.51'>1.35.51 PIUTANG LAIN-LAIN PIHAK BERELASI - DIREKSI</option> <option value = '1.35.99'>1.35.99 PIUTANG LAIN-LAIN PIHAK BERELASI - LAIN-LAIN</option> <option value = '1.36.01'>1.36.01 PERSEDIAAN KAIN</option> <option value = '1.38.01'>1.38.01 PERSEDIAAN AKSESORIS</option> <option value = '1.40.01'>1.40.01 PERSEDIAAN BARANG DALAM PROSES</option> <option value = '1.41.01'>1.41.01 PERSEDIAAN BARANG DALAM PROSES DI PEMAKLOON</option> <option value = '1.41.02'>1.41.02 PERSEDIAAN KAIN DI PEMAKLOON</option> <option value = '1.41.03'>1.41.03 PERSEDIAAN AKSESORIS DI PEMAKLOON</option> <option value = '1.41.04'>1.41.04 PERSEDIAAN BARANG JADI DI PEMAKLOON</option> <option value = '1.42.01'>1.42.01 PERSEDIAAN PAKAIAN JADI</option> <option value = '1.44.01'>1.44.01 PERSEDIAAN SPAREPARTS</option> <option value = '1.45.01'>1.45.01 PERSEDIAAN ATK</option> <option value = '1.45.02'>1.45.02 PERSEDIAAN UMUM</option> <option value = '1.49.01'>1.49.01 UANG MUKA PEMBELIAN LOKAL - ASET TETAP</option> <option value = '1.49.11'>1.49.11 UANG MUKA PEMBELIAN LOKAL - BAHAN BAKU / BAHAN PEMBANTU</option> <option value = '1.49.21'>1.49.21 UANG MUKA PEMBELIAN LOKAL - SPAREPARTS</option> <option value = '1.49.81'>1.49.81 UANG MUKA PEMBELIAN LOKAL - JASA</option> <option value = '1.49.99'>1.49.99 UANG MUKA PEMBELIAN LOKAL - LAIN-LAIN</option> <option value = '1.50.01'>1.50.01 UANG MUKA PEMBELIAN IMPORT - ASET TETAP</option> <option value = '1.50.11'>1.50.11 UANG MUKA PEMBELIAN IMPORT - BAHAN BAKU / BAHAN PEMBANTU</option> <option value = '1.50.21'>1.50.21 UANG MUKA PEMBELIAN IMPORT - SPAREPARTS</option> <option value = '1.50.81'>1.50.81 UANG MUKA PEMBELIAN IMPORT - JASA</option> <option value = '1.50.99'>1.50.99 UANG MUKA PEMBELIAN IMPORT - LAIN-LAIN</option> <option value = '1.51.01'>1.51.01 BIAYA DIBAYAR DIMUKA - SEWA</option> <option value = '1.51.02'>1.51.02 BIAYA DIBAYAR DIMUKA - ASURANSI</option> <option value = '1.51.99'>1.51.99 BIAYA DIBAYAR DIMUKA - LAIN-LAIN</option> <option value = '1.52.01'>1.52.01 PAJAK DIBAYAR DIMUKA PPH PASAL 22</option> <option value = '1.52.02'>1.52.02 PAJAK DIBAYAR DIMUKA PPH PASAL 23</option> <option value = '1.52.03'>1.52.03 PAJAK DIBAYAR DIMUKA PPH PASAL 25</option> <option value = '1.52.04'>1.52.04 PAJAK DIBAYAR DIMUKA PPN MASUKAN</option> <option value = '1.52.05'>1.52.05 PAJAK DIBAYAR DIMUKA PPH PASAL 4 AYAT 2</option> <option value = '1.52.06'>1.52.06 PAJAK DIBAYAR DIMUKA PPH PASAL 21</option> <option value = '1.52.07'>1.52.07 PAJAK DIBAYAR DIMUKA PPN MASUKAN (UNBILLED)</option> <option value = '1.53.01'>1.53.01 PPH BADAN LB PASAL 28A</option> <option value = '1.60.01'>1.60.01 TANAH</option> <option value = '1.60.11'>1.60.11 BANGUNAN</option> <option value = '1.60.21'>1.60.21 INSTALASI LISTRIK</option> <option value = '1.60.22'>1.60.22 INSTALASI AIR</option> <option value = '1.60.31'>1.60.31 MESIN</option> <option value = '1.60.41'>1.60.41 PERALATAN PABRIK</option> <option value = '1.60.51'>1.60.51 KENDARAAN</option> <option value = '1.60.61'>1.60.61 PERALATAN KANTOR</option> <option value = '1.60.62'>1.60.62 PERALATAN IT</option> <option value = '1.61.01'>1.61.01 PERANGKAT LUNAK</option> <option value = '1.70.01'>1.70.01 AKUMULASI PENYUSUTAN BANGUNAN</option> <option value = '1.70.11'>1.70.11 AKUMULASI PENYUSUTAN INSTALASI LISTRIK</option> <option value = '1.70.12'>1.70.12 AKUMULASI PENYUSUTAN INSTALASI AIR</option> <option value = '1.70.21'>1.70.21 AKUMULASI PENYUSUTAN MESIN</option> <option value = '1.70.31'>1.70.31 AKUMULASI PENYUSUTAN PERALATAN PABRIK</option> <option value = '1.70.41'>1.70.41 AKUMULASI PENYUSUTAN KENDARAAN</option> <option value = '1.70.51'>1.70.51 AKUMULASI PENYUSUTAN PERALATAN KANTOR</option> <option value = '1.70.52'>1.70.52 AKUMULASI PENYUSUTAN PERALATAN IT</option> <option value = '1.71.01'>1.71.01 AKUMULASI AMORTISASI PERANGKAT LUNAK</option> <option value = '1.80.01'>1.80.01 ASET DALAM PENYELESAIAN - BANGUNAN</option> <option value = '1.80.11'>1.80.11 ASET DALAM PENYELESAIAN - INSTALASI LISTRIK</option> <option value = '1.80.12'>1.80.12 ASET DALAM PENYELESAIAN - INSTALASI AIR</option> <option value = '1.80.91'>1.80.91 ASET DALAM PENYELESAIAN - PERANGKAT LUNAK</option> <option value = '1.90.01'>1.90.01 POS SILANG</option> <option value = '2.10.01'>2.10.01 GR/IR PIHAK KETIGA - KAIN</option> <option value = '2.10.02'>2.10.02 GR/IR PIHAK KETIGA - AKSESORIS</option> <option value = '2.10.03'>2.10.03 GR/IR PIHAK KETIGA - PAKAIAN JADI</option> <option value = '2.10.04'>2.10.04 GR/IR PIHAK KETIGA - ATK</option> <option value = '2.10.05'>2.10.05 GR/IR PIHAK KETIGA - SPAREPARTS</option> <option value = '2.10.06'>2.10.06 GR/IR PIHAK KETIGA - MAKLOON</option> <option value = '2.10.07'>2.10.07 GR/IR PIHAK KETIGA - MESIN</option> <option value = '2.10.99'>2.10.99 GR/IR PIHAK KETIGA - LAIN-LAIN</option> <option value = '2.11.01'>2.11.01 UTANG USAHA PIHAK KETIGA - KAIN</option> <option value = '2.11.02'>2.11.02 UTANG USAHA PIHAK KETIGA - AKSESORIS</option> <option value = '2.11.03'>2.11.03 UTANG USAHA PIHAK KETIGA - PAKAIAN JADI</option> <option value = '2.11.04'>2.11.04 UTANG USAHA PIHAK KETIGA - ATK</option> <option value = '2.11.05'>2.11.05 UTANG USAHA PIHAK KETIGA - SPAREPARTS</option> <option value = '2.11.06'>2.11.06 UTANG USAHA PIHAK KETIGA - MAKLOON</option> <option value = '2.11.07'>2.11.07 UTANG USAHA PIHAK KETIGA - MESIN</option> <option value = '2.11.99'>2.11.99 UTANG USAHA PIHAK KETIGA - LAIN-LAIN</option> <option value = '2.12.01'>2.12.01 GR/IR PIHAK BERELASI - KAIN</option> <option value = '2.12.02'>2.12.02 GR/IR PIHAK BERELASI - AKSESORIS</option> <option value = '2.12.03'>2.12.03 GR/IR PIHAK BERELASI - PAKAIAN JADI</option> <option value = '2.12.04'>2.12.04 GR/IR PIHAK BERELASI - ATK</option> <option value = '2.12.05'>2.12.05 GR/IR PIHAK BERELASI - SPAREPARTS</option> <option value = '2.12.06'>2.12.06 GR/IR PIHAK BERELASI - MAKLOON</option> <option value = '2.12.07'>2.12.07 GR/IR PIHAK BERELASI - MESIN</option> <option value = '2.12.99'>2.12.99 GR/IR PIHAK BERELASI - LAIN-LAIN</option> <option value = '2.13.01'>2.13.01 UTANG USAHA PIHAK BERELASI - KAIN</option> <option value = '2.13.02'>2.13.02 UTANG USAHA PIHAK BERELASI - AKSESORIS</option> <option value = '2.13.03'>2.13.03 UTANG USAHA PIHAK BERELASI - PAKAIAN JADI</option> <option value = '2.13.04'>2.13.04 UTANG USAHA PIHAK BERELASI - ATK</option> <option value = '2.13.05'>2.13.05 UTANG USAHA PIHAK BERELASI - SPAREPARTS</option> <option value = '2.13.06'>2.13.06 UTANG USAHA PIHAK BERELASI - MAKLOON</option> <option value = '2.13.07'>2.13.07 UTANG USAHA PIHAK BERELASI - MESIN</option> <option value = '2.13.99'>2.13.99 UTANG USAHA PIHAK BERELASI - LAIN-LAIN</option> <option value = '2.18.99'>2.18.99 UTANG LAIN-LAIN</option> <option value = '2.18.01'>2.18.01 UTANG LAIN-LAIN - DIREKSI</option> <option value = '2.19.99'>2.19.99 UTANG LAIN-LAIN</option> <option value = '2.20.01'>2.20.01 OVERDRAFT BCA 008-997-1979</option> <option value = '2.20.02'>2.20.02 OVERDRAFT BCA 008-998-1982</option> <option value = '2.40.01'>2.40.01 UANG MUKA PENJUALAN LOKAL</option> <option value = '2.40.02'>2.40.02 UANG MUKA PENJUALAN EKSPOR</option> <option value = '2.51.01'>2.51.01 BIAYA YANG MASIH HARUS DIBAYAR - LISTRIK</option> <option value = '2.51.02'>2.51.02 BIAYA YANG MASIH HARUS DIBAYAR - AIR</option> <option value = '2.51.11'>2.51.11 BIAYA YANG MASIH HARUS DIBAYAR - TELP</option> <option value = '2.51.12'>2.51.12 BIAYA YANG MASIH HARUS DIBAYAR - INTERNET</option> <option value = '2.51.21'>2.51.21 BIAYA YANG MASIH HARUS DIBAYAR - GAJI</option> <option value = '2.51.22'>2.51.22 BIAYA YANG MASIH HARUS DIBAYAR - THR</option> <option value = '2.51.31'>2.51.31 BIAYA YANG MASIH HARUS DIBAYAR - BPJS</option> <option value = '2.51.41'>2.51.41 BIAYA YANG MASIH HARUS DIBAYAR - SEWA</option> <option value = '2.51.51'>2.51.51 BIAYA YANG MASIH HARUS DIBAYAR - EMKL</option> <option value = '2.51.61'>2.51.61 BIAYA YANG MASIH HARUS DIBAYAR - FOTOKOPI</option> <option value = '2.52.01'>2.52.01 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 21</option> <option value = '2.52.02'>2.52.02 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 4 (2)</option> <option value = '2.52.03'>2.52.03 PAJAK YANG MASIH HARUS DIBAYAR - PPN</option> <option value = '2.52.04'>2.52.04 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 25/29</option> <option value = '2.52.05'>2.52.05 PAJAK YANG MASIH HARUS DIBAYAR - PPH PASAL 23</option> <option value = '2.52.06'>2.52.06 PAJAK YANG MASIH HARUS DIBAYAR - PBB</option> <option value = '2.53.01'>2.53.01 PPN KELUARAN</option> <option value = '2.60.01'>2.60.01 UTANG BANK JANGKA PANJANG</option> <option value = '3.10.01'>3.10.01 MODAL SAHAM</option> <option value = '3.20.01'>3.20.01 TAMBAHAN MODAL DISETOR (AMNESTI PAJAK)</option> <option value = '3.30.01'>3.30.01 LABA DITAHAN</option> <option value = '3.40.01'>3.40.01 LABA TAHUN BERJALAN</option> <option value = '4.01.01'>4.01.01 PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - A GRADE</option> <option value = '4.01.02'>4.01.02 PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - B GRADE</option> <option value = '4.02.01'>4.02.01 PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - A GRADE</option> <option value = '4.02.02'>4.02.02 PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - B GRADE</option> <option value = '4.09.01'>4.09.01 PENJUALAN LAINNYA PIHAK KETIGA - KAIN</option> <option value = '4.09.02'>4.09.02 PENJUALAN LAINNYA PIHAK KETIGA - AKSESORIS</option> <option value = '4.09.03'>4.09.03 PENJUALAN LAINNYA PIHAK KETIGA - SCRAP / MAJUN</option> <option value = '4.11.01'>4.11.01 PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - A GRADE</option> <option value = '4.11.02'>4.11.02 PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - B GRADE</option> <option value = '4.12.01'>4.12.01 PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - A GRADE</option> <option value = '4.12.02'>4.12.02 PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - B GRADE</option> <option value = '4.19.01'>4.19.01 PENJUALAN LAINNYA PIHAK BERELASI - KAIN</option> <option value = '4.19.02'>4.19.02 PENJUALAN LAINNYA PIHAK BERELASI - AKSESORIS</option> <option value = '4.19.03'>4.19.03 PENJUALAN LAINNYA PIHAK BERELASI - SCRAP / MAJUN</option> <option value = '4.21.01'>4.21.01 PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK KETIGA - A GRADE</option> <option value = '4.21.02'>4.21.02 PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK KETIGA - B GRADE</option> <option value = '4.22.01'>4.22.01 PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK KETIGA - A GRADE</option> <option value = '4.22.03'>4.22.03 PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK KETIGA - B GRADE</option> <option value = '4.29.01'>4.29.01 PENJUALAN JASA LAINNYA</option> <option value = '4.31.01'>4.31.01 PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK BERELASI - A GRADE</option> <option value = '4.31.02'>4.31.02 PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK BERELASI - B GRADE</option> <option value = '4.32.01'>4.32.01 PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK BERELASI - A GRADE</option> <option value = '4.32.02'>4.32.02 PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK BERELASI - B GRADE</option> <option value = '4.39.01'>4.39.01 PENJUALAN JASA LAINNYA</option> <option value = '4.41.01'>4.41.01 RETUR PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - A GRADE</option> <option value = '4.41.02'>4.41.02 RETUR PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - B GRADE</option> <option value = '4.42.01'>4.42.01 RETUR PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - A GRADE</option> <option value = '4.42.02'>4.42.02 RETUR PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - B GRADE</option> <option value = '4.49.01'>4.49.01 RETUR PENJUALAN LAINNYA PIHAK KETIGA - KAIN</option> <option value = '4.49.02'>4.49.02 RETUR PENJUALAN LAINNYA PIHAK KETIGA - AKSESORIS</option> <option value = '4.49.03'>4.49.03 RETUR PENJUALAN LAINNYA PIHAK KETIGA - SCRAP / MAJUN</option> <option value = '4.51.01'>4.51.01 RETUR PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - A GRADE</option> <option value = '4.51.02'>4.51.02 RETUR PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - B GRADE</option> <option value = '4.52.01'>4.52.01 RETUR PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - A GRADE</option> <option value = '4.52.02'>4.52.02 RETUR PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - B GRADE</option> <option value = '4.59.01'>4.59.01 RETUR PENJUALAN LAINNYA PIHAK BERELASI - KAIN</option> <option value = '4.59.02'>4.59.02 RETUR PENJUALAN LAINNYA PIHAK BERELASI - AKSESORIS</option> <option value = '4.59.03'>4.59.03 RETUR PENJUALAN LAINNYA PIHAK BERELASI - SCRAP / MAJUN</option> <option value = '4.61.01'>4.61.01 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - A GRADE</option> <option value = '4.61.02'>4.61.02 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - B GRADE</option> <option value = '4.62.01'>4.62.01 POTONGAN PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - A GRADE</option> <option value = '4.62.02'>4.62.02 POTONGAN PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - B GRADE</option> <option value = '4.69.01'>4.69.01 POTONGAN PENJUALAN LAINNYA PIHAK KETIGA - KAIN</option> <option value = '4.69.02'>4.69.02 POTONGAN PENJUALAN LAINNYA PIHAK KETIGA - AKSESORIS</option> <option value = '4.69.03'>4.69.03 POTONGAN PENJUALAN LAINNYA PIHAK KETIGA - SCRAP / MAJUN</option> <option value = '4.71.01'>4.71.01 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - A GRADE</option> <option value = '4.71.02'>4.71.02 POTONGAN PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - B GRADE</option> <option value = '4.72.01'>4.72.01 POTONGAN PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - A GRADE</option> <option value = '4.72.02'>4.72.02 POTONGAN PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - B GRADE</option> <option value = '4.79.01'>4.79.01 POTONGAN PENJUALAN LAINNYA PIHAK BERELASI - KAIN</option> <option value = '4.79.02'>4.79.02 POTONGAN PENJUALAN LAINNYA PIHAK BERELASI - AKSESORIS</option> <option value = '4.79.03'>4.79.03 POTONGAN PENJUALAN LAINNYA PIHAK BERELASI - SCRAP / MAJUN</option> <option value = '4.81.01'>4.81.01 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK KETIGA - A GRADE</option> <option value = '4.81.02'>4.81.02 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK KETIGA - B GRADE</option> <option value = '4.82.01'>4.82.01 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK KETIGA - A GRADE</option> <option value = '4.82.02'>4.82.02 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK KETIGA - B GRADE</option> <option value = '4.89.01'>4.89.01 POTONGAN PENJUALAN JASA LAINNYA</option> <option value = '4.91.01'>4.91.01 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK BERELASI - A GRADE</option> <option value = '4.91.02'>4.91.02 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK BERELASI - B GRADE</option> <option value = '4.92.01'>4.92.01 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK BERELASI - A GRADE</option> <option value = '4.92.02'>4.92.02 POTONGAN PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK BERELASI - B GRADE</option> <option value = '4.99.01'>4.99.01 POTONGAN PENJUALAN JASA LAINNYA</option> <option value = '5.01.01'>5.01.01 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - A GRADE</option> <option value = '5.01.02'>5.01.02 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR PIHAK KETIGA - B GRADE</option> <option value = '5.02.01'>5.02.01 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - A GRADE</option> <option value = '5.02.02'>5.02.02 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL PIHAK KETIGA - B GRADE</option> <option value = '5.09.01'>5.09.01 HARGA POKOK PENJUALAN LAINNYA PIHAK KETIGA - KAIN</option> <option value = '5.09.02'>5.09.02 HARGA POKOK PENJUALAN LAINNYA PIHAK KETIGA - AKSESORIS</option> <option value = '5.09.03'>5.09.03 HARGA POKOK PENJUALAN LAINNYA PIHAK KETIGA - SCRAP / MAJUN</option> <option value = '5.11.01'>5.11.01 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - A GRADE</option> <option value = '5.11.02'>5.11.02 HARGA POKOK PENJUALAN PAKAIAN JADI EKSPOR PIHAK BERELASI - B GRADE</option> <option value = '5.12.01'>5.12.01 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - A GRADE</option> <option value = '5.12.02'>5.12.02 HARGA POKOK PENJUALAN PAKAIAN JADI LOKAL PIHAK BERELASI - B GRADE</option> <option value = '5.19.01'>5.19.01 HARGA POKOK PENJUALAN LAINNYA PIHAK BERELASI - KAIN</option> <option value = '5.19.02'>5.19.02 HARGA POKOK PENJUALAN LAINNYA PIHAK BERELASI - AKSESORIS</option> <option value = '5.19.03'>5.19.03 HARGA POKOK PENJUALAN LAINNYA PIHAK BERELASI - SCRAP / MAJUN</option> <option value = '5.21.01'>5.21.01 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK KETIGA - A GRADE</option> <option value = '5.21.02'>5.21.02 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK KETIGA - B GRADE</option> <option value = '5.22.01'>5.22.01 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK KETIGA - A GRADE</option> <option value = '5.22.02'>5.22.02 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK KETIGA - B GRADE</option> <option value = '5.29.01'>5.29.01 HARGA POKOK PENJUALAN JASA LAINNYA</option> <option value = '5.31.01'>5.31.01 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK BERELASI - A GRADE</option> <option value = '5.31.02'>5.31.02 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI EKSPOR CMT PIHAK BERELASI - B GRADE</option> <option value = '5.32.01'>5.32.01 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK BERELASI - A GRADE</option> <option value = '5.32.02'>5.32.02 HARGA POKOK PENJUALAN JASA JAHIT PAKAIAN JADI LOKAL CMT PIHAK BERELASI - B GRADE</option> <option value = '5.39.01'>5.39.01 HARGA POKOK PENJUALAN JASA LAINNYA</option> <option value = '5.40.01'>5.40.01 BIAYA PEMAKAIAN KAIN</option> <option value = '5.40.02'>5.40.02 BIAYA PEMAKAIAN AKSESORIS</option> <option value = '5.50.01'>5.50.01 BEBAN GAJI & UPAH TENAGA KERJA LANGSUNG</option> <option value = '5.51.01'>5.51.01 BEBAN TUNJANGAN TENAGA KERJA LANGSUNG</option> <option value = '5.52.01'>5.52.01 BEBAN LEMBUR TENAGA KERJA LANGSUNG</option> <option value = '5.53.01'>5.53.01 BPJS KETENAGAKERJAAN TENAGA KERJA LANGSUNG</option> <option value = '5.53.02'>5.53.02 BPJS KESEHATAN TENAGA KERJA LANGSUNG</option> <option value = '5.54.01'>5.54.01 THR TENAGA KERJA LANGSUNG</option> <option value = '5.54.02'>5.54.02 BONUS TENAGA KERJA LANGSUNG</option> <option value = '5.55.01'>5.55.01 BEBAN MANFAAT KARYAWAN TENAGA KERJA LANGSUNG</option> <option value = '5.60.01'>5.60.01 BEBAN GAJI & UPAH TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.61.01'>5.61.01 BEBAN TUNJANGAN TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.62.01'>5.62.01 BEBAN LEMBUR TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.63.01'>5.63.01 BPJS KETENAGAKERJAAN TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.63.02'>5.63.02 BPJS KESEHATAN TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.64.01'>5.64.01 THR TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.64.02'>5.64.02 BONUS TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.65.01'>5.65.01 BEBAN MANFAAT KARYAWAN TENAGA KERJA TIDAK LANGSUNG</option> <option value = '5.69.01'>5.69.01 BEBAN MAKLOON DYEING BENANG</option> <option value = '5.69.02'>5.69.02 BEBAN MAKLOON DYEING KAIN</option> <option value = '5.69.03'>5.69.03 BEBAN MAKLOON KNITTING</option> <option value = '5.69.04'>5.69.04 BEBAN MAKLOON PAKAIAN JADI</option> <option value = '5.69.05'>5.69.05 BEBAN MAKLOON PRINTING</option> <option value = '5.69.06'>5.69.06 BEBAN MAKLOON EMBRODEIRY</option> <option value = '5.69.07'>5.69.07 BEBAN MAKLOON WASHING</option> <option value = '5.69.08'>5.69.08 BEBAN MAKLOON KNITTING VIETER BAND</option> <option value = '5.69.09'>5.69.09 BEBAN MAKLOON BUBUT</option> <option value = '5.69.10'>5.69.10 BEBAN MAKLOON PAINTING</option> <option value = '5.69.11'>5.69.11 BEBAN MAKLOON LASER CUTTING</option> <option value = '5.69.12'>5.69.12 BEBAN MAKLOON BONDING</option> <option value = '5.69.13'>5.69.13 BEBAN MAKLOON HEATSEAL</option> <option value = '5.69.14'>5.69.14 BEBAN MAKLOON QUILTING</option> <option value = '5.69.97'>5.69.97 BEBAN MAKLOON KAIN</option> <option value = '5.69.98'>5.69.98 BEBAN MAKLOON AKSESORIS</option> <option value = '5.69.99'>5.69.99 BEBAN MAKLOON LAINNYA</option> <option value = '5.70.01'>5.70.01 BEBAN ENERGI - BATUBARA</option> <option value = '5.70.02'>5.70.02 BEBAN ENERGI - SOLAR</option> <option value = '5.70.03'>5.70.03 BEBAN ENERGI - ELPIJI</option> <option value = '5.71.01'>5.71.01 CHEMICAL IPAL</option> <option value = '5.71.02'>5.71.02 BEBAN BUANG LUMPUR</option> <option value = '5.71.03'>5.71.03 BEBAN BUANG ABU - LUMPUR</option> <option value = '5.71.04'>5.71.04 BEBAN BUANG ABU - BATU BARA</option> <option value = '5.71.05'>5.71.05 BEBAN UJI LAB LIMBAH AIR</option> <option value = '5.71.99'>5.71.99 BEBAN PENGOLAHAN LIMBAH LAINNYA</option> <option value = '5.72.01'>5.72.01 BEBAN SPAREPARTS</option> <option value = '5.73.01'>5.73.01 BEBAN IMPOR MESIN</option> <option value = '5.73.02'>5.73.02 BEBAN IMPOR SPAREPARTS</option> <option value = '5.73.03'>5.73.03 BEBAN IMPOR BAHAN BAKU</option> <option value = '5.73.04'>5.73.04 BEBAN IMPOR BAHAN PEMBANTU</option> <option value = '5.74.01'>5.74.01 BEBAN PENGUJIAN KAIN</option> <option value = '5.74.99'>5.74.99 BEBAN PENGUJIAN DAN PENELITIAN LAINNYA</option> <option value = '5.75.01'>5.75.01 BEBAN SEWA TANAH & BANGUNAN</option> <option value = '5.75.02'>5.75.02 BEBAN SEWA MESIN</option> <option value = '5.75.03'>5.75.03 BEBAN SEWA PERANGKAT LUNAK</option> <option value = '5.76.01'>5.76.01 BEBAN LISTRIK PABRIK</option> <option value = '5.77.01'>5.77.01 BEBAN TELEPON PABRIK</option> <option value = '5.77.02'>5.77.02 BEBAN INTERNET PABRIK</option> <option value = '5.78.01'>5.78.01 BEBAN IURAN AIR PJT</option> <option value = '5.78.02'>5.78.02 BEBAN PAJAK AIR PERMUKAAN</option> <option value = '5.78.99'>5.78.99 BEBAN AIR PABRIK LAINNYA</option> <option value = '5.80.01'>5.80.01 BEBAN PEMELIHARAAN BANGUNAN</option> <option value = '5.80.11'>5.80.11 BEBAN PEMELIHARAAN INSTALASI LISTRIK</option> <option value = '5.80.12'>5.80.12 BEBAN PEMELIHARAAN INSTALASI AIR</option> <option value = '5.80.21'>5.80.21 BEBAN PEMELIHARAAN MESIN</option> <option value = '5.80.31'>5.80.31 BEBAN PEMELIHARAAN PERALATAN PABRIK</option> <option value = '5.80.41'>5.80.41 BEBAN PEMELIHARAAN KENDARAAN</option> <option value = '5.80.51'>5.80.51 BEBAN PEMELIHARAAN PERALATAN KANTOR</option> <option value = '5.80.61'>5.80.61 BEBAN PEMELIHARAAN PERALATAN IT</option> <option value = '5.81.01'>5.81.01 BEBAN ASURANSI BANGUNAN</option> <option value = '5.81.11'>5.81.11 BEBAN ASURANSI INSTALASI LISTRIK</option> <option value = '5.81.12'>5.81.12 BEBAN ASURANSI INSTALASI AIR</option> <option value = '5.81.21'>5.81.21 BEBAN ASURANSI MESIN</option> <option value = '5.81.31'>5.81.31 BEBAN ASURANSI PERALATAN PABRIK</option> <option value = '5.81.41'>5.81.41 BEBAN ASURANSI KENDARAAN</option> <option value = '5.81.51'>5.81.51 BEBAN ASURANSI PERALATAN KANTOR</option> <option value = '5.81.61'>5.81.61 BEBAN ASURANSI PERALATAN IT</option> <option value = '5.81.71'>5.81.71 BEBAN ASURANSI KENDARAAN</option> <option value = '5.82.01'>5.82.01 BEBAN KEPERLUAN KANTOR</option> <option value = '5.82.02'>5.82.02 BEBAN PEMAKAIAN ATK</option> <option value = '5.82.03'>5.82.03 BEBAN FOTOKOPI</option> <option value = '5.83.01'>5.83.01 TRAINING KARYAWAN PABRIK</option> <option value = '5.83.02'>5.83.02 SERAGAM DAN PERLENGKAPAN KERJA KARYAWAN</option> <option value = '5.83.03'>5.83.03 BEBAN KESEHATAN KARYAWAN</option> <option value = '5.83.04'>5.83.04 BEBAN KECELAKAAN KERJA</option> <option value = '5.84.01'>5.84.01 BEBAN TRANSPORTASI</option> <option value = '5.84.02'>5.84.02 BEBAN PERJALANAN DINAS</option> <option value = '5.84.03'>5.84.03 BEBAN EKSPEDISI ANGKUTAN</option> <option value = '5.85.01'>5.85.01 BEBAN KEPERLUAN PABRIK</option> <option value = '5.86.01'>5.86.01 BEBAN PERIZINAN</option> <option value = '5.86.02'>5.86.02 BEBAN RETRIBUSI</option> <option value = '5.86.03'>5.86.03 BEBAN IURAN</option> <option value = '5.86.04'>5.86.04 BEBAN SUMBANGAN</option> <option value = '5.87.01'>5.87.01 BEBAN PENYUSUTAN BANGUNAN</option> <option value = '5.87.11'>5.87.11 BEBAN PENYUSUTAN INSTALASI LISTRIK</option> <option value = '5.87.12'>5.87.12 BEBAN PENYUSUTAN INSTALASI AIR</option> <option value = '5.87.21'>5.87.21 BEBAN PENYUSUTAN MESIN</option> <option value = '5.87.31'>5.87.31 BEBAN PENYUSUTAN PERALATAN PABRIK</option> <option value = '5.87.41'>5.87.41 BEBAN PENYUSUTAN KENDARAAN</option> <option value = '5.87.51'>5.87.51 BEBAN PENYUSUTAN PERALATAN KANTOR</option> <option value = '5.87.52'>5.87.52 BEBAN PENYUSUTAN PERALATAN IT</option> <option value = '5.87.91'>5.87.91 BEBAN AMORTISASI PERANGKAT LUNAK</option> <option value = '5.97.01'>5.97.01 BEBAN PEMBULATAN</option> <option value = '5.97.02'>5.97.02 BEBAN SELISIH HARGA</option> <option value = '5.97.99'>5.97.99 BEBAN PABRIK LAINNYA</option> <option value = '5.98.99'>5.98.99 BIAYA PRODUKSI BULAN BERJALAN</option> <option value = '5.99.01'>5.99.01 BEBAN PENYESUAIAN PERSEDIAAN KAIN</option> <option value = '5.99.11'>5.99.11 BEBAN PENYESUAIAN PERSEDIAAN AKSESORIS</option> <option value = '5.99.21'>5.99.21 BEBAN PENYESUAIAN PERSEDIAAN DALAM PROSES</option> <option value = '5.99.31'>5.99.31 BEBAN PENYESUAIAN PERSEDIAAN BARANG JADI</option> <option value = '6.01.01'>6.01.01 BEBAN GAJI & UPAH</option> <option value = '6.02.02'>6.02.02 BEBAN TUNJANGAN</option> <option value = '6.03.03'>6.03.03 BEBAN LEMBUR</option> <option value = '6.04.01'>6.04.01 BEBAN BPJS KETENAGAKERJAAN</option> <option value = '6.04.02'>6.04.02 BEBAN BPJS KESEHATAN</option> <option value = '6.05.01'>6.05.01 BEBAN THR</option> <option value = '6.05.02'>6.05.02 BEBAN BONUS</option> <option value = '6.06.01'>6.06.01 BEBAN MANFAAT KARYAWAN</option> <option value = '6.10.01'>6.10.01 BEBAN PROMOSI DAN IKLAN</option> <option value = '6.11.01'>6.11.01 BEBAN EKSPEDISI ANGKUTAN</option> <option value = '6.12.01'>6.12.01 BEBAN EKSPOR</option> <option value = '6.12.02'>6.12.02 BEBAN LC</option> <option value = '6.13.01'>6.13.01 BEBAN PIUTANG TIDAK TERTAGIH</option> <option value = '6.14.01'>6.14.01 BEBAN KLAIM PENJUALAN</option> <option value = '6.14.02'>6.14.02 BEBAN PINALTI PENJUALAN</option> <option value = '6.14.03'>6.14.03 BEBAN KOMISI PENJUALAN</option> <option value = '6.15.01'>6.15.01 BEBAN SAMPEL</option> <option value = '6.15.02'>6.15.02 BEBAN ENTERTAINMENT</option> <option value = '6.16.01'>6.16.01 BEBAN PEMELIHARAAN BANGUNAN</option> <option value = '6.16.11'>6.16.11 BEBAN PEMELIHARAAN INSTALASI LISTRIK</option> <option value = '6.16.12'>6.16.12 BEBAN PEMELIHARAAN INSTALASI AIR</option> <option value = '6.16.21'>6.16.21 BEBAN PEMELIHARAAN MESIN</option> <option value = '6.16.41'>6.16.41 BEBAN PEMELIHARAAN KENDARAAN</option> <option value = '6.16.51'>6.16.51 BEBAN PEMELIHARAAN PERALATAN KANTOR</option> <option value = '6.16.52'>6.16.52 BEBAN PEMELIHARAAN PERALATAN IT</option> <option value = '6.17.01'>6.17.01 BEBAN PENYUSUTAN BANGUNAN</option> <option value = '6.17.11'>6.17.11 BEBAN PENYUSUTAN INSTALASI LISTRIK</option> <option value = '6.17.12'>6.17.12 BEBAN PENYUSUTAN INSTALASI AIR</option> <option value = '6.17.21'>6.17.21 BEBAN PENYUSUTAN MESIN</option> <option value = '6.17.41'>6.17.41 BEBAN PENYUSUTAN KENDARAAN</option> <option value = '6.17.51'>6.17.51 BEBAN PENYUSUTAN PERALATAN KANTOR</option> <option value = '6.17.52'>6.17.52 BEBAN PENYUSUTAN PERALATAN IT</option> <option value = '6.17.91'>6.17.91 BEBAN AMORTISASI PERANGKAT LUNAK</option> <option value = '6.18.01'>6.18.01 BEBAN ASURANSI BANGUNAN</option> <option value = '6.18.11'>6.18.11 BEBAN ASURANSI INSTALASI LISTRIK</option> <option value = '6.18.12'>6.18.12 BEBAN ASURANSI INSTALASI AIR</option> <option value = '6.18.21'>6.18.21 BEBAN ASURANSI MESIN</option> <option value = '6.18.41'>6.18.41 BEBAN ASURANSI KENDARAAN</option> <option value = '6.18.51'>6.18.51 BEBAN ASURANSI PERALATAN KANTOR</option> <option value = '6.18.52'>6.18.52 BEBAN ASURANSI PERALATAN IT</option> <option value = '6.19.01'>6.19.01 BEBAN KEPERLUAN KANTOR</option> <option value = '6.19.02'>6.19.02 BEBAN PEMAKAIAN ATK</option> <option value = '6.19.03'>6.19.03 BEBAN FOTOKOPI</option> <option value = '6.20.01'>6.20.01 BEBAN TRAINING KARYAWAN</option> <option value = '6.21.01'>6.21.01 BEBAN TRANSPORTASI</option> <option value = '6.21.02'>6.21.02 BEBAN PERJALANAN DINAS</option> <option value = '6.22.01'>6.22.01 BEBAN RUMAH TANGGA KANTOR</option> <option value = '6.23.01'>6.23.01 BEBAN PERIZINAN</option> <option value = '6.23.02'>6.23.02 BEBAN RETRIBUSI</option> <option value = '6.23.03'>6.23.03 BEBAN IURAN</option> <option value = '6.23.04'>6.23.04 BEBAN SUMBANGAN</option> <option value = '6.24.01'>6.24.01 BEBAN SEWA KANTOR</option> <option value = '6.25.01'>6.25.01 BEBAN LISTRIK KANTOR</option> <option value = '6.26.01'>6.26.01 BEBAN TELEPON KANTOR</option> <option value = '6.26.02'>6.26.02 BEBAN INTERNET KANTOR</option> <option value = '6.28.01'>6.28.01 BEBAN JASA PROFESIONAL</option> <option value = '6.27.01'>6.27.01 BEBAN AIR KANTOR</option> <option value = '6.29.01'>6.29.01 BEBAN PENJUALAN LAINNYA</option> <option value = '7.30.01'>7.30.01 BEBAN GAJI & UPAH</option> <option value = '7.31.01'>7.31.01 BEBAN TUNJANGAN</option> <option value = '7.32.01'>7.32.01 BEBAN LEMBUR</option> <option value = '7.33.01'>7.33.01 BEBAN BPJS KETENAGAKERJAAN</option> <option value = '7.33.02'>7.33.02 BEBAN BPJS KESEHATAN</option> <option value = '7.34.01'>7.34.01 BEBAN THR</option> <option value = '7.34.02'>7.34.02 BEBAN BONUS</option> <option value = '7.35.01'>7.35.01 BEBAN MANFAAT KARYAWAN</option> <option value = '7.40.01'>7.40.01 BEBAN PAJAK</option> <option value = '7.41.01'>7.41.01 BEBAN JASA PROFESIONAL</option> <option value = '7.42.01'>7.42.01 BEBAN ENTERTAINMENT</option> <option value = '7.43.01'>7.43.01 BEBAN SEWA KANTOR</option> <option value = '7.43.02'>7.43.02 BEBAN SEWA PERALATAN KANTOR</option> <option value = '7.44.01'>7.44.01 BEBAN LISTRIK KANTOR</option> <option value = '7.45.01'>7.45.01 BEBAN TELEPON KANTOR</option> <option value = '7.45.02'>7.45.02 BEBAN INTERNET KANTOR</option> <option value = '7.46.01'>7.46.01 BEBAN AIR KANTOR</option> <option value = '7.47.01'>7.47.01 BEBAN PEMELIHARAAN BANGUNAN</option> <option value = '7.47.11'>7.47.11 BEBAN PEMELIHARAAN INSTALASI LISTRIK</option> <option value = '7.47.12'>7.47.12 BEBAN PEMELIHARAAN INSTALASI AIR</option> <option value = '7.47.21'>7.47.21 BEBAN PEMELIHARAAN MESIN</option> <option value = '7.47.41'>7.47.41 BEBAN PEMELIHARAAN KENDARAAN</option> <option value = '7.47.51'>7.47.51 BEBAN PEMELIHARAAN PERALATAN KANTOR</option> <option value = '7.47.52'>7.47.52 BEBAN PEMELIHARAAN PERALATAN IT</option> <option value = '7.48.01'>7.48.01 BEBAN PENYUSUTAN BANGUNAN</option> <option value = '7.48.11'>7.48.11 BEBAN PENYUSUTAN INSTALASI LISTRIK</option> <option value = '7.48.12'>7.48.12 BEBAN PENYUSUTAN INSTALASI AIR</option> <option value = '7.48.21'>7.48.21 BEBAN PENYUSUTAN MESIN</option> <option value = '7.48.41'>7.48.41 BEBAN PENYUSUTAN KENDARAAN</option> <option value = '7.48.51'>7.48.51 BEBAN PENYUSUTAN PERALATAN KANTOR</option> <option value = '7.48.52'>7.48.52 BEBAN PENYUSUTAN PERALATAN IT</option> <option value = '7.48.91'>7.48.91 BEBAN AMORTISASI PERANGKAT LUNAK</option> <option value = '7.49.01'>7.49.01 BEBAN ASURANSI BANGUNAN</option> <option value = '7.49.11'>7.49.11 BEBAN ASURANSI INSTALASI LISTRIK</option> <option value = '7.49.12'>7.49.12 BEBAN ASURANSI INSTALASI AIR</option> <option value = '7.49.21'>7.49.21 BEBAN ASURANSI MESIN</option> <option value = '7.49.41'>7.49.41 BEBAN ASURANSI KENDARAAN</option> <option value = '7.49.51'>7.49.51 BEBAN ASURANSI PERALATAN KANTOR</option> <option value = '7.49.52'>7.49.52 BEBAN ASURANSI PERALATAN IT</option> <option value = '7.50.01'>7.50.01 BEBAN KEPERLUAN KANTOR</option> <option value = '7.50.02'>7.50.02 BEBAN PEMAKAIAN ATK</option> <option value = '7.50.03'>7.50.03 BEBAN FOTOKOPI</option> <option value = '7.51.01'>7.51.01 BEBAN TRAINING KARYAWAN</option> <option value = '7.52.01'>7.52.01 BEBAN TRANSPORTASI</option> <option value = '7.52.02'>7.52.02 BEBAN PERJALANAN DINAS</option> <option value = '7.53.01'>7.53.01 BEBAN RUMAH TANGGA KANTOR</option> <option value = '7.54.01'>7.54.01 BEBAN PERIZINAN</option> <option value = '7.54.02'>7.54.02 BEBAN RETRIBUSI</option> <option value = '7.54.03'>7.54.03 BEBAN IURAN</option> <option value = '7.54.04'>7.54.04 BEBAN SUMBANGAN</option> <option value = '7.99.01'>7.99.01 BEBAN ADMINISTRASI & UMUM LAINNYA</option> <option value = '8.01.01'>8.01.01 LABA / (RUGI) PENJUALAN ASET TETAP</option> <option value = '8.07.01'>8.07.01 PENDAPATAN LAIN-LAIN</option> <option value = '8.02.01'>8.02.01 LABA / (RUGI) DISPOSISI ASET TETAP</option> <option value = '8.03.01'>8.03.01 PENJUALAN SPAREPARTS</option> <option value = '8.04.01'>8.04.01 PENJUALAN LAIN-LAIN</option> <option value = '8.05.01'>8.05.01 PENDAPATAN JASA GIRO</option> <option value = '8.06.01'>8.06.01 PENDAPATAN SEWA</option> <option value = '8.50.01'>8.50.01 BEBAN BUNGA BANK</option> <option value = '8.50.02'>8.50.02 BEBAN BUNGA PEMEGANG SAHAM/DIREKSI</option> <option value = '8.50.99'>8.50.99 BEBAN BUNGA LAIN-LAIN</option> <option value = '8.51.01'>8.51.01 BEBAN ADMINISTRASI BANK</option> <option value = '8.51.02'>8.51.02 BEBAN PROVISI BANK</option> <option value = '8.51.03'>8.51.03 BEBAN ADMINISTRASI REKENING</option> <option value = '8.52.01'>8.52.01 LABA / (RUGI) SELISIH KURS SUDAH TEREALISASI</option> <option value = '8.52.02'>8.52.02 LABA / (RUGI) SELISIH KURS BELUM TEREALISASI</option> <option value = '8.53.01'>8.53.01 PEMBULATAN</option> <option value = '8.54.01'>8.54.01 BEBAN LAIN-LAIN</option> <option value = '9.10.01'>9.10.01 PAJAK KINI</option> <option value = '9.10.02'>9.10.02 PAJAK TANGGUHAN</option> <option value = '1.90.02'>1.90.02 POS SILANG PIUTANG USAHA</option> <option value = '2.51.99'>2.51.99 BIAYA YANG MASIH HARUS DIBAYAR - LAIN-LAIN</option> <option value = '5.97.03'>5.97.03 BEBAN SELISIH KUANTITAS</option> <option value = '1.42.02'>1.42.02 PERSEDIAAN PAKAIAN JADI DEADSTOCK</option> <option value = '2.19.01'>2.19.01 UTANG LAIN-LAIN DIREKSI</option> <option value = '1.10.82'>1.10.82 BCA 008-412-6311</option> <option value = '7.40.02'>7.40.02 BEBAN PAJAK BUMI DAN BANGUNAN</option> <option value = '5.73.99'>5.73.99 BEBAN IMPOR LAIN-LAIN</option> <option value = '1.10.31'>1.10.31 MANDIRI 130-0002077777</option> <option value = '6.12.03'>6.12.03 BEBAN PREMI CUSTOM BOND</option> <option value = '5.85.02'>5.85.02 BEBAN ENTERTAINMENT</option> <option value = '2.18.02'>2.18.02 UTANG LAIN-LAIN - FORWARDER</option> <option value = '1.34.04'>1.34.04 PIUTANG LAIN-LAIN PIHAK KETIGA - FORWARDER</option></datalist>";

	// Form create_debitnote punya kolom Header 4-5 (tersimpan setelah migrasi
	// header4/header5 dijalankan), dan Header 1/2 baris memo di sana otomatis
	// diisi Supplier / Supplier Invoice. Halaman tanpa judul kolom Header 4
	// tetap memakai susunan kolom lama.
	var halaman_create = !!document.getElementById('h_header4');
	var kolom_header45 = halaman_create
		? '<td><input style="width: 200px" type="text" class="form-control" name="inputan6" autocomplete="off" readonly></td>' +
		  '<td><input style="width: 200px" type="text" class="form-control" name="inputan7" autocomplete="off" readonly></td>'
		: '';

	// Loader NAG di tabel detail create_debitnote (halaman lain: tidak ada efek).
	$('#dn-loader').addClass('show');
	$.ajax({
		url: "load_invoice_detail_memo/",
		type: "GET",
		dataType: "JSON",
		complete: function () {
			$('#dn-loader').removeClass('show');
		},
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';		
				trHTML += '<td><input style="width: 300px;word-wrap: break-word;" type="text" class="form-control" name="inputan0" placeholder="" autocomplete="off">';		
				// create_debitnote tidak punya kolom Supplier & Supplier Invoice
				// lagi - isinya masuk ke Header 1/2 di bawah.
				if (!halaman_create) {
					trHTML += '<td><input style="width: 250px;" class="form-control" value="'+ item.supplier +'" list="supp" name="supp"> <datalist id="supp"><option value="'+ item.supplier +'">'+ item.supplier +'</option></datalist></td>';
					trHTML += '<td><input style="width: 200px" type="text" class="form-control" name="inputan2" value="'+ item.no_invoice +'" placeholder="" autocomplete="off"></td>';
				}
				trHTML += '<td><input style="width: 200px" type="text" class="form-control" id="inputan3" name="inputan3" value="'+ (halaman_create ? item.supplier : '') +'" placeholder="" autocomplete="off" readonly></td>';
				trHTML += '<td><input style="width: 200px" type="text" class="form-control" id="inputan4" name="inputan4" value="'+ (halaman_create ? item.no_invoice : '') +'" placeholder="" autocomplete="off" readonly></td>';
				trHTML += '<td><input style="width: 200px" type="text" class="form-control" id="inputan5" name="inputan5" placeholder="" autocomplete="off" readonly></td>';
				trHTML += kolom_header45;
				trHTML += '<td><input  type="text" class="form-control" id="amt" name="amt" value="'+ item.total +'" style="text-align:right; width: 150px;" oninput="modal_input_amt_dn(value)" autocomplete="off"></td>';
				trHTML += '<td><input  type="text" class="form-control" id="amt_rate" name="amt_rate" style="text-align:right; width: 150px;" value="1" onkeypress="javascript:return isNumber(event)" oninput="modal_input_rate_dn(value)" autocomplete="off"></td>';										    					
				trHTML += '<td ><input style="width: 150px;text-align: right;" type="text" class="form-control" name="inputan8" value="'+ item.total +'" placeholder="" autocomplete="off" readonly></td>';
				trHTML += '<td>' + coa + '</td>';		
				trHTML += '<td><input name="chk_a[]" type="checkbox" class="checkall_a" value=""/></td>';											
				trHTML += '<td hidden><input type="checkbox" name="id_memo_det" id="id_memo_det" class="flat" value = ' + item.id + ' checked></td>';
				trHTML += '<td hidden><input style="width: 200px" type="text" class="form-control" name="text" value="'+ item.nm_memo +'" placeholder="" autocomplete="off"></td>';
				trHTML += '<td hidden><input style="width: 200px" type="text" class="form-control" name="text" value="'+ item.id +'" placeholder="" autocomplete="off"></td>';
				trHTML += '<td hidden><input style="width: 200px" type="text" class="form-control" name="text" value="'+ item.customer +'" placeholder="" autocomplete="off"></td>';
				trHTML += '</tr>';

			});
			$('#table-dn').append(trHTML);
			// create_debitnote: Header 1/2 otomatis jadi Supplier / Supplier Invoice.
			if (typeof dn_header_supplier_otomatis === 'function') { dn_header_supplier_otomatis(); }
                        //Grand Total SO Proforma
						// sum_grandtotal_proforma(); 

					},
					error: function (jqXHR, textStatus, errorThrown) {
						Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load memo details.' });
					}
				});  	  	

}




function update_memo_det(){
	//
	var cek_inv = document.getElementsByName("id_memo_det");	
	var dn_number    = $('[name="dn_number"]').val();
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_memo_det = cek_inv[i].value
                //
                var formData = {
                	"dn_number": dn_number,
                	"id_memo_det": id_memo_det,			
                };
                console.log(formData);
				//
				$.ajax({						
					url: "update_memo_det/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				// $('#modal-approve-invoicedp').modal('hide');
				// console.log(id_inv);  
				// window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}

	function export_list_dn() {
		var id_customer = $('#list_prof_customer').val();
		var from = dn_list_tanggal_iso('#filter_from');
		var to = dn_list_tanggal_iso('#filter_to');
		window.open(".../../export_excel_list_dn/" + from + "/" + to + "/" + "/" + id_customer + "/" );
	}


	function cari_dn_appv(){

		$('#table-dn-rvs tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_dn_appv/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.no_dn + "</td>";					
					trHTML += '<td>' + item.tgl_dn + "</td>";	
					trHTML += '<td>' + item.Supplier + "</td>";
					trHTML += '<td>' + item.attn + "</td>";
					trHTML += '<td>' + item.to_curr + ' '+ item.eqv_curr + "</td>";
					trHTML += '<td>' + item.status + "</td>";	
					trHTML += '<td>' + item.id + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_dn_rvs" id="pilih_dn_rvs" class="flat" value = ' + item.no_dn + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-dn-rvs').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


	function modal_show_reverse_dn() { 

		var cek_inv = document.getElementsByName("pilih_dn_rvs");	
		for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-reverse-dn').modal('show');  
		    } 
		}	
	}

	async function refresh_rvs_dn(){
		var result = await reverse_dn()
		console.log(result);
		var cek_inv = document.getElementsByName("pilih_dn_rvs");	
		for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
		    	var coba = parseInt(i + 1);		
		    }
		}
		alert(" Debitnote Successfully Reverse");
   // cari_invoice_manual_appv();
}


function reverse_dn(){
	//
	var cek_inv = document.getElementsByName("pilih_dn_rvs");
	var keter = $('[name="keter"]').val()	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,
                	"keter": keter,			
                };
				//
				$.ajax({						
					url: "reverse_dn/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-reverse-dn').modal('hide');
				console.log(id_inv);  
				window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function cari_sj_noncom(){

		$('#table-update_sj tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		console.log(from);

		$.ajax({
			url: "cari_sj_noncom/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.supplier + "</td>";					
					trHTML += '<td>' + item.no_so + "</td>";	
					trHTML += '<td>' + item.so_date + "</td>";
					trHTML += '<td>' + item.shipping_number + "</td>";
					trHTML += '<td>' + item.bppbdate + "</td>";
					trHTML += '<td>' + item.invno + "</td>";
					trHTML += '<td>' + item.curr + "</td>";	
					trHTML += '<td>' + item.qty_pcs + "</td>";
					trHTML += '<td>' + item.unit_price + "</td>";	
					trHTML += '<td>' + item.total + "</td>";	
					trHTML += '<td>' + item.id_bppb + "</td>";					
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_no_fg" id="pilih_no_fg" class="flat" value = ' + item.shipping_number + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-update_sj').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


	function modal_show_update_nofg() { 

		var cek_inv = document.getElementsByName("pilih_no_fg");	
		for (var i = 0; i < cek_inv.length; i++) {
		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {				   
		    	$('#modal-update_nofg').modal('show');  
		    } 
		}	
	}


	async function set_update_fg(){
		var result = await update_nofg()
		console.log(result);
		var cek_inv = document.getElementsByName("pilih_no_fg");	
		for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
		    	var coba = parseInt(i + 1);		
		    }
		}
		alert(" Update Successfully");
		cari_sj_noncom();
	}

	function update_nofg(){
	//
	var cek_sj = document.getElementsByName("pilih_no_fg");	
	for (var i = 0; i < cek_sj.length; i++) {

		    //Ceklist Invoice		
		    if (cek_sj[i].checked) {	
				//   
				var id_bppb = cek_sj[i].value
                //
                var formData = {
                	"id_bppb": id_bppb,			
                };
				//
				$.ajax({						
					url: "update_nofg/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update SJ'
						} else {
							msg = 'Error Update SJ'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				$('#modal-update_nofg').modal('hide');
				console.log(id_bppb);  
				// window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function cari_sj_noncom2(){

		$('#table-report_sj_notyet tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		console.log(from);

		$.ajax({
			url: "cari_sj_noncom/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);

				var trHTML = '';
				var kata = '';
				var jml_total = 0;
				var total_idr = 0;
				var jml_total_ship = 0;
				var total_idr_ship = 0;
				var rate = 0;
				$.each(response, function (i, item) { 
					kata = 'Total';
					if (item.curr == 'USD') {
						rate = parseFloat(item.rate);
					}else{
						rate = 1;
					}
					total_idr  = (parseFloat(item.total_price) * rate).toFixed(2);	
					total_idr_ship  = (parseFloat(item.total_price_ship) * rate).toFixed(2);	
					jml_total += parseFloat(item.ttl_price);
					jml_total_ship += parseFloat(item.ttl_price_ship);	

					trHTML += '<tr>';					
					trHTML += '<td>' + item.supplier + "</td>";					
					trHTML += '<td>' + item.no_so + "</td>";	
					trHTML += '<td>' + item.so_date + "</td>";
					trHTML += '<td>' + item.shipping_number + "</td>";
					trHTML += '<td>' + item.bppbdate + "</td>";
					trHTML += '<td>' + item.invno + "</td>";
					trHTML += '<td>' + item.styleno + "</td>";	
					trHTML += '<td>' + item.product_group + "</td>";	
					trHTML += '<td>' + item.product_item + "</td>";	
					trHTML += '<td>' + item.color + "</td>";	
					trHTML += '<td>' + item.size + "</td>";	
					trHTML += '<td>' + item.curr + "</td>";	
					trHTML += '<td>' + item.qty + "</td>";
					trHTML += '<td>' + item.uom + "</td>";
					trHTML += '<td>' + item.unit_price + "</td>";	
					trHTML += '<td>' + item.total + "</td>";
					trHTML += '<td>' + total_idr + "</td>";	
					trHTML += '<td>' + item.qty_ship + "</td>";
					trHTML += '<td>' + item.uom_ship + "</td>";
					trHTML += '<td>' + item.unit_price_ship + "</td>";	
					trHTML += '<td>' + item.total_ship + "</td>";
					trHTML += '<td>' + total_idr_ship + "</td>";	
					trHTML += '<td> Not Yet</td>';					
					trHTML += '</tr>';
				});

				trHTML += '<tr>';					
				trHTML += '<th colspan="16" style="text-align: center">' +kata+ "</th>";
				trHTML += '<th>' + formatMoney(jml_total) + "</th>";
				trHTML += '<th colspan="4" style="text-align: center">' + "</th>";
				trHTML += '<th>' + formatMoney(jml_total_ship) + "</th>";
				trHTML += '<th style="text-align: center"></th>';
				trHTML += '</tr>';

				$('#table-report_sj_notyet').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


	function loadTOPOptions() {
		var id_cust = $('#cust').val();
		if (!id_cust) return;
		// alert(idSupplier);

		$.ajax({
			url: BASE_URL + "arnag/cari_top",
			type: 'POST',
			data: { id_cust: id_cust },
			dataType: 'json',
			success: function(response) {
				$('#top_inv').empty();
				$('#top_inv').append('<option value="" disabled selected>Pilih TOP</option>');

				$.each(response, function(i, item) {
					$('#top_inv').append(
						'<option value="' + item.id + '" data-top="' + item.top + '">' +
						item.type + ' - ' + item.top + ' Days</option>'
						);
				});

            // Tambahkan pilihan "lainnya"
            $('#top_inv').append('<option value="lainnya">Lainnya (Input Manual)</option>');
            $('#top_manual').hide(); // hide input manual jika sebelumnya tampil
        },
        error: function(xhr) {
        	console.error('Gagal memuat TOP:', xhr.responseText);
        }
    });
	}


// 	function handleUpdate_BookInvoice() {
// 		let no_inv = $('#no_inv').val().trim();
// 		let no_inv_hide = $('#no_inv_hide').val().trim();

// 		if (no_inv !== no_inv_hide) {
//         // Jika ada perubahan nomor invoice
//         Swal.fire({
//         	title: 'Nomor Invoice berubah!',
//         	text: "Apakah Anda yakin ingin menyimpan perubahan ini?",
//         	icon: 'warning',
//         	customClass: 'swal2-red',
//         	showCancelButton: true,
//         	confirmButtonColor: '#3085d6',
//         	cancelButtonColor: '#d33',
//         	confirmButtonText: 'Ya, simpan!',
//         	cancelButtonText: 'Batal'
//         }).then((result) => {
//         	if (result.isConfirmed) {
//         		// $('#modal-update form').submit();
//         		$.post('<?= base_url("arnag/update_booking_invoice") ?>', formData, function(response) {
//         			$('#modal-update').modal('hide');
//         			loadbookinvoice(); 
//         		});
//         	}
//         });
//     } else {
//     	Swal.fire({
//     		title: 'Update Invoice!',
//     		text: "Apakah Anda yakin ingin menyimpan perubahan ini?",
//     		icon: 'warning',
//     		showCancelButton: true,
//     		confirmButtonColor: '#3085d6',
//     		cancelButtonColor: '#d33',
//     		confirmButtonText: 'Ya, simpan!',
//     		cancelButtonText: 'Batal'
//     	}).then((result) => {
//     		if (result.isConfirmed) {
//                 // $('#modal-update form').submit();
//                 $.post('<?= base_url("arnag/update_booking_invoice") ?>', formData, function(response) {
//                 	$('#modal-update').modal('hide');
//                 	loadbookinvoice(); 
//                 });
//             }
//         });
//     }
// }

function handleUpdate_BookInvoice() {
	let no_inv = $('#no_inv').val().trim();
	let no_inv_hide = $('#no_inv_hide').val().trim();

    // Normalisasi nilai amount sebelum kirim
    $('#amount').val($('#amount').val().replace(/[^0-9.-]+/g, ''));

    let formData = $('#modal-update form').serialize();

    if (no_inv !== no_inv_hide) {
        // Jika ada perubahan nomor invoice
        Swal.fire({
        	title: 'Nomor Invoice berubah!',
        	text: "Apakah Anda yakin ingin menyimpan perubahan ini?",
        	icon: 'warning',
        	customClass: 'swal2-red',
        	showCancelButton: true,
        	confirmButtonColor: '#3085d6',
        	cancelButtonColor: '#d33',
        	confirmButtonText: 'Ya, simpan!',
        	cancelButtonText: 'Batal'
        }).then((result) => {
        	if (result.isConfirmed) {
        		// $('#modal-update form').submit();
        		$.ajax({
        			url: "update_booking_invoice/",
        			type: 'POST',
        			data: formData,
        			dataType: 'json',
        			success: function(response) {
        				console.log(response);
        				if (response.status === 'ok') {
        					$('#modal-update').modal('hide');
        					loadbookinvoice();
        					Swal.fire('Tersimpan!', 'Data berhasil diperbarui.', 'success');
        				} else {
        					Swal.fire('Gagal!', 'Gagal menyimpan data.', 'error');
        				}
        			},
        			error: function(xhr, status, error) {
        				console.error('Error:', error);
        				Swal.fire('Gagal!', 'Terjadi kesalahan saat mengirim data.', 'error');
        			}
        		});
        	}
        });
    } else {
    	Swal.fire({
    		title: 'Update Invoice!',
    		text: "Apakah Anda yakin ingin menyimpan perubahan ini?",
    		icon: 'warning',
    		showCancelButton: true,
    		confirmButtonColor: '#3085d6',
    		cancelButtonColor: '#d33',
    		confirmButtonText: 'Ya, simpan!',
    		cancelButtonText: 'Batal'
    	}).then((result) => {
    		if (result.isConfirmed) {
                // $('#modal-update form').submit();
                $.ajax({
                	url: "update_booking_invoice/",
                	type: 'POST',
                	data: formData,
                	dataType: 'json',
                	success: function(response) {
                		console.log(response);
                		if (response.status === 'ok') {
                			$('#modal-update').modal('hide');
                			loadbookinvoice();
                			Swal.fire('Tersimpan!', 'Data berhasil diperbarui.', 'success');
                		} else {
                			Swal.fire('Gagal!', 'Gagal menyimpan data.', 'error');
                		}
                	},
                	error: function(xhr, status, error) {
                		console.error('Error:', error);
                		Swal.fire('Gagal!', 'Terjadi kesalahan saat mengirim data.', 'error');
                	}
                });
            }
        });
    }

}


function add_document_reverse() {
    // Ambil nilai dari select/input di halaman utama
    let cust_id = $('#rvs_cust').val();
    let cust_name = $('#rvs_cust option:selected').text().trim();
    let type_doc = $('#type_doc').val();
    let kode_type_doc = $('#type_doc option:selected').data('kode');


    // Validasi jika type_doc belum dipilih
    if (!type_doc) {
    	Swal.fire({
    		icon: 'warning',
    		title: 'Oops...',
    		text: 'Silakan pilih Type Document terlebih dahulu!'
    	});
    	return;
    }

    // Set ke input dalam modal
    $('#mdl_custmr').val(cust_id);
    $('#mdl_nama_custmr').val(cust_name);
    $('#mdl_type_doc').val(kode_type_doc);
    $('#mdl_type_doc_show').val(type_doc);

    // Kosongkan tabel jika perlu
    delete_data_doc_reverse();
    $('#table-doc-reverse tbody tr').remove();
    cari_data_doc_reverse();

    // Tampilkan modal
    $('#modal-add-docrvs').modal('show');
}


function cari_data_doc_reverse() { 

	$('#table-list-doc tbody tr').remove();	
		//Date range picker
		$('input[name="cobacoba"]').daterangepicker({
			autoUpdateInput: false,
			locale: {
				cancelLabel: 'Clear'
			}
		});

		$('input[name="cobacoba"]').on('apply.daterangepicker', function (ev, picker) {
			dt_dari_doc = picker.startDate.format('YYYY-MM-DD');
			dt_sampai_doc = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
		});


		var id_customer = $('#mdl_custmr').val();
		var doc_type = $('#mdl_type_doc').val();

		console.log(dt_dari_doc + ' ' + dt_sampai_doc + ' ' + id_customer + ' ' + doc_type);

		$.ajax({		
			url: "cari_data_doc_reverse/" + dt_dari_doc + "/" + dt_sampai_doc + "/" + id_customer + "/" + doc_type + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) { 								
					trHTML += '<tr>';					
					trHTML += '<td style="width: 15%;">' + item.no_document + "</td>";
					trHTML += '<td style="width: 10%;">' + item.tgl_document + "</td>";
					trHTML += '<td style="width: 20%;">' + item.customer + "</td>";	
					trHTML += '<td style="width: 10%;">' + item.curr + "</td>";
					trHTML += '<td style="width: 15%;">' + item.total + "</td>";		
					trHTML += '<td style="width: 24%;">' +
					'<textarea class="form-control ket_reverse" id="ket_reverse" name="ket_reverse" rows="2" style="width: 200px; text-align: left" readonly></textarea>' +
					'</td>';

					trHTML += '<td style="width: 6%;">' +
					'<input type="checkbox" class="cb_reverse" id="cb_reverse" name="cb_reverse" data-idcustomer="' + item.id_customer + '" onclick="toggleKetReverse(this)">' +
					'</td>';

					trHTML += '</tr>';
				});

				$('#table-list-doc').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				console.error('Error:', jqXHR.responseText);
			}
		});	

	}

	function toggleKetReverse(checkbox) {
		var textarea = $(checkbox).closest('tr').find('.ket_reverse');
		if (checkbox.checked) {
			textarea.prop('readonly', false);
		} else {
			textarea.prop('readonly', true).val('');
		}
	}


	function simpan_reverse_temp() {
		return new Promise(resolve => {
			setTimeout(() => {
				var msg;
				var data = [];

				$("#table-list-doc input[name='cb_reverse']:checked").each(function () {
					var rows = $(this).closest("tr")[0];
					let id_customer = $(this).data('idcustomer');

					$(this).closest('tr').find("textarea[name='ket_reverse']").each(function () {
						var deskripsi = this.value;

						data.push({
							"no_dokumen": rows.cells[0].innerHTML,
							"tgl_dokumen": rows.cells[1].innerHTML,
							"id_customer": id_customer,
							"curr": rows.cells[3].innerHTML,
							"total": rows.cells[4].innerHTML,
							"deskripsi": deskripsi,
						});
					});
				});

				var fdata = {
					'data_table': data
				};

				console.log(fdata);

				$.ajax({
					url: "simpan_reverse_temp/",
					type: "POST",
					data: fdata,
					dataType: "JSON",
					success: function (data) {
						console.log(data);
						if (data.status) {
							msg = 'Success Input Detail';
							Swal.fire({
								icon: 'success',
								title: 'Success',
								text: msg
							}).then(() => {
								load_doc_reverse_temp();
								$('#modal-add-docrvs').modal('hide');
							});
						} else {
							msg = 'Error Input Detail';
							Swal.fire({
								icon: 'error',
								title: 'Failed',
								text: msg
							});
						}

						resolve({ msg: msg });
					},
					error: function (jqXHR, textStatus, errorThrown) {
						// msg = 'Error Input Detail: ' + jqXHR.responseText;
						msg = 'Error Input Detail';
						Swal.fire({
							icon: 'error',
							title: 'Ajax Error',
							text: msg
						});

						resolve({ msg: msg });
					}
				});

			}, 100);
		});
	}

	function delete_data_doc_reverse(){ 

		$.ajax({						
			url: "delete_data_doc_reverse/",
			type: "GET",				
			dataType: "JSON",
			success: function (data) {

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});

	}


	function load_doc_reverse_temp(){ 

		$.ajax({		
			url: "load_doc_reverse_temp/",							
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';		
					trHTML += '<td style="width: 15%;">' + item.no_dokumen + "</td>";
					trHTML += '<td style="width: 10%;">' + item.tgl_dokumen + "</td>";
					trHTML += '<td style="width: 20%;">' + item.customer + "</td>";
					trHTML += '<td style="width: 10%;">' + item.curr + "</td>";
					trHTML += '<td style="width: 15%;">' + item.total + "</td>";
					trHTML += '<td style="width: 30%;">' + item.deskripsi + "</td>";
					trHTML += '<td hidden>' + item.id_customer + "</td>";
					trHTML += '</tr>';

				});
				$('#table-doc-reverse').append(trHTML);
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});  	  	

	}


	function simpan_data_reverse() {
		let header = {
			rvs_number: $('#rvs_number').val(),
			rvs_date: $('#rvs_date').val(),
			type_doc: $('#type_doc').val(),
			rvs_cust: $('#rvs_cust').val(),
			rvs_deskripsi: $('#rvs_deskripsi').val()
		};

		let detail = [];
		$('#table-doc-reverse tbody tr').each(function () {
			let row = $(this).find('td');
			detail.push({
				doc_number: row.eq(0).text(),
				doc_date: row.eq(1).text(),
				customer: row.eq(6).text(),
				currency: row.eq(3).text(),
				total: row.eq(4).text(),
				descriptions: row.eq(5).text()
			});
		});

		if (detail.length === 0) {
			Swal.fire('Oops', 'Silakan tambahkan minimal 1 data detail!', 'warning');
			return;
		}

		Swal.fire({
			title: 'Simpan Data?',
			text: "Pastikan semua data sudah benar.",
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Ya, Simpan!',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: "simpan_data_reverse/",
					method: 'POST',
					data: {
						header: header,
						detail: detail
					},
					dataType: 'json',
					success: function (response) {
						if (response.status === true) {
							Swal.fire('Sukses', response.message, 'success').then(() => {
								window.location.href = BASE_URL + 'arnag/reverse_document';
							});
						} else {
							Swal.fire('Gagal', response.message, 'error');
						}
					},
					error: function (xhr, status, error) {
						Swal.fire('Error', 'Terjadi kesalahan saat mengirim data.', 'error');
						console.error('Error:', xhr.responseText);
					}
				});
			}
		});
	}


	function cari_list_reverse() {

		$('#table-reverse tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		var doc_type = $('#doc_type').val();

		$.ajax({
			url: "cari_list_reverse/" + from + "/" + to + "/" + doc_type + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					if(item.status == 'DRAFT' ){				
						trHTML += '<tr>';					
						trHTML += '<td>' + item.rvs_number + "</td>";
						trHTML += '<td>' + item.rvs_date + "</td>";	
						trHTML += '<td>' + item.type_doc + "</td>";
						trHTML += '<td>' + item.status + "</td>";
						trHTML += '<td>' + item.deskripsi + "</td>";
						trHTML += '<td>' + item.created_by + "</td>";
						trHTML += '<td>' + item.created_date + "</td>";	
						trHTML += '<td><button id="inv_detail" name="inv_detail" type="button" class="btn btn-info btn-sm" onclick="cari_detail_reverse(' + item.id + ')" ><i class="fas fa-eye"></i> Detail</button> ' + '' 
						+ '<button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="pdf_reverse(' + item.id + ')"><i class="fa fa-print"></i> Print</button> ' + ''			
						+ ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="cancel_invoice(\'' + item.id + '\',\'' + item.rvs_number + '\',\'' + item.status + '\')"><i class="fas fa-trash-alt"></i> Cancel</button> </td>';

						trHTML += '</tr>';
					}else{
						trHTML += '<tr>';					
						trHTML += '<td>' + item.rvs_number + "</td>";
						trHTML += '<td>' + item.rvs_date + "</td>";	
						trHTML += '<td>' + item.type_doc + "</td>";
						trHTML += '<td>' + item.status + "</td>";
						trHTML += '<td>' + item.deskripsi + "</td>";
						trHTML += '<td>' + item.created_by + "</td>";
						trHTML += '<td>' + item.created_date + "</td>";	
						trHTML += '<td><button id="inv_detail" name="inv_detail" type="button" class="btn btn-info btn-sm" onclick="cari_detail_reverse(' + item.id + ')" ><i class="fas fa-eye"></i> Detail</button> ' + '' 
						+ ' <button id="print_inv" name="print_inv" type="button" class="btn btn-primary btn-sm" onclick="pdf_reverse(' + item.id + ')"><i class="fa fa-print"></i> Print</button></td>';

						trHTML += '</tr>';
					}
				});

				$('#table-reverse').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	

	}


	function cari_detail_reverse(id) { 

		$('#table-inv-detail tbody tr').remove();		
		$('#modal-inv-detail').modal('show');
		console.log(id)
		$.ajax({		
			url: "cari_detail_reverse/" + id + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) { 			
					trHTML += '<tr>';										
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.doc_date + "</td>";	
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.curr + "</td>";		
					trHTML += '<td align="right">' + item.total + "</td>";	
					trHTML += '<td>' + item.deskripsi + "</td>";				
					trHTML += '</tr>';
                //
                $('#inv_number_list').val(item.rvs_number)
				//				
			});

				$('#table-inv-detail').append(trHTML);

			// cari_inv_pot(id_inv);						

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

	}

	function pdf_reverse(id) {

		window.open(".../../pdf_reverse/" + id + "/" );  	

	}

	function cari_reverse_draft(){

		$('#table-approval-reverse tbody tr').remove();

		var from = $('#filter_from').val();
		var to = $('#filter_to').val();

		$.ajax({
			url: "cari_reverse_draft/" + from + "/" + to + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				$.each(response, function (i, item) { 					
					trHTML += '<tr>';					
					trHTML += '<td>' + item.rvs_number + "</td>";
					trHTML += '<td>' + item.rvs_date + "</td>";	
					trHTML += '<td>' + item.type_doc + "</td>";
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.deskripsi + "</td>";
					trHTML += '<td>' + item.created_by + "</td>";
					trHTML += '<td>' + item.created_date + "</td>";	
					trHTML += '<td><button id="inv_detail" name="inv_detail" type="button" class="btn btn-info btn-sm" onclick="cari_detail_reverse(' + item.id + ')" ><i class="fas fa-eye"></i> Detail</button>';
					trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_rvs_approv" id="pilih_rvs_approv" class="flat" value = ' + item.id + '></td>';										
				//trHTML += '<td><button id="approv_inv" name="approv_inv" type="button" class="btn btn-warning btn-sm" onclick="approve_invoice(\'' + item.no_invoice + '\' , \'' + item.id + '\')"><i class="fa fa-stamp"></i> Approved</td>';
				trHTML += '</tr>';

			});

				$('#table-approval-reverse').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}

	function check_approve_reverse(ele) { 

		var checkboxes = document.getElementsByTagName('input');
		if (ele.checked) {
			for (var i = 0; i < checkboxes.length; i++) {
				if (checkboxes[i].type == 'checkbox'  && !(checkboxes[i].disabled) ) {
					checkboxes[i].checked = true;
				}
			}
		} else {
			for (var i = 0; i < checkboxes.length; i++) {
				if (checkboxes[i].type == 'checkbox') {
					checkboxes[i].checked = false;
				}
			}
		}
	}


	// function modal_show_approve_reverse() { 

	// 	var cek_inv = document.getElementsByName("pilih_rvs_approv");	
	// 	for (var i = 0; i < cek_inv.length; i++) {
	// 	    //Ceklist Invoice		
	// 	    if (cek_inv[i].checked) {				   
	// 	    	$('#modal-approve-reverse').modal('show');  
	// 	    } 
	// 	}	
	// }

	function modal_show_approve_reverse() {
		let cek_inv = document.getElementsByName("pilih_rvs_approv");	
		let selected = [];

		for (let i = 0; i < cek_inv.length; i++) {
			if (cek_inv[i].checked) {
				selected.push(cek_inv[i].value);
			}
		}

		if (selected.length === 0) {
			Swal.fire({
				icon: 'warning',
				title: 'Pilih data terlebih dahulu!',
				text: 'Silakan centang minimal satu data yang akan di-approve.',
			});
			return;
		}

		Swal.fire({
			title: 'Yakin ingin Approve Reverse?',
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Ya, Approve!',
			cancelButtonText: 'Batal',
			reverseButtons: true
		}).then((result) => {
			if (result.isConfirmed) {
				refresh_reverse();
			}
		});
	}


	function modal_show_cancel_reverse() {
		let cek_inv = document.getElementsByName("pilih_rvs_approv");	
		let selected = [];

		for (let i = 0; i < cek_inv.length; i++) {
			if (cek_inv[i].checked) {
				selected.push(cek_inv[i].value);
			}
		}

		if (selected.length === 0) {
			Swal.fire({
				icon: 'warning',
				title: 'Pilih data terlebih dahulu!',
				text: 'Silakan centang minimal satu data yang akan di-cancel.',
			});
			return;
		}

		Swal.fire({
			title: 'Yakin ingin Cancel Reverse?',
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Ya, Cancel!',
			cancelButtonText: 'Batal',
			reverseButtons: true
		}).then((result) => {
			if (result.isConfirmed) {
				refresh_cancel_reverse();
			}
		});
	}



	async function refresh_cancel_reverse() {
		var result = await cancel_doc_reverse();
		console.log(result);

		var cek_inv = document.getElementsByName("pilih_rvs_approv");	
		for (var i = 0; i < cek_inv.length; i++) {
			if (cek_inv[i].checked) {
				var coba = parseInt(i + 1);
			}
		}

		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Reverse Successfully Canceled',
			confirmButtonText: 'OK'
		}).then(() => {
        cari_reverse_draft(); // Hanya dijalankan setelah klik OK
    });
	}



	async function refresh_reverse() {
		var result = await approve_doc_reverse();
		console.log(result);

		var cek_inv = document.getElementsByName("pilih_rvs_approv");	
		for (var i = 0; i < cek_inv.length; i++) {
			if (cek_inv[i].checked) {
				var coba = parseInt(i + 1);
			}
		}

		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Reverse Successfully Approved',
			confirmButtonText: 'OK'
		}).then(() => {
        cari_reverse_draft(); // Hanya dijalankan setelah klik OK
    });
	}



	function approve_doc_reverse(){
	//
	var cek_inv = document.getElementsByName("pilih_rvs_approv");	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,			
                };
				//
				$.ajax({						
					url: "approve_doc_reverse/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Approve'
						} else {
							msg = 'Error Update Invoice Approve'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				// $('#modal-approve-reverse').modal('hide');
				console.log(id_inv);  
				// window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}


	function cancel_doc_reverse(){
	//
	var cek_inv = document.getElementsByName("pilih_rvs_approv");	
	for (var i = 0; i < cek_inv.length; i++) {

		    //Ceklist Invoice		
		    if (cek_inv[i].checked) {	
				//   
				var id_inv = cek_inv[i].value
                //
                var formData = {
                	"id_inv": id_inv,			
                };
				//
				$.ajax({						
					url: "cancel_doc_reverse/",		
					type: "POST",	
					data: formData,			
					dataType: "JSON",
					success: function (data) {		

						if (data.status) //if success close modal and reload ajax table
						{
							msg = 'Success Update Invoice Cancel'
						} else {
							msg = 'Error Update Invoice Cancel'
						}
					},
					error: function (jqXHR, textStatus, errorThrown) {
						msg = 'Error Update Invoice Header' + jqXHR.text
					}
				});   	
				//
				// $('#modal-approve-reverse').modal('hide');
				console.log(id_inv);  
				// window.location.reload();
				// cari_invoice_post();

				//
			} 
		}

	}

	function export_sj_noncom2() {
		var from = $('#filter_from').val();
		var to = $('#filter_to').val();
		window.open(".../../export_sj_noncom2/" + from + "/" + to + "/");
	}

	function get_alamat_edit(kode){
$('.form-group').removeClass('has-error'); // clear error class
	$('.help-block').empty(); // clear error string
	//Ajax Load data from ajax
	$.ajax({
		url: BASE_URL + 'Arnag/get_alamat/' + kode, 
		type: "GET",
		dataType: "JSON",
		success: function (data) {
			$('[name="alamat"]').val(data.alamat);
			$('[name="nama_supp"]').val(data.Supplier);
			// getcoa_dn_edit();
			// $('[name="terbilang"]').val(bilang);
			// $('#update-kwt').modal('show'); // show bootstrap modal when complete loaded
			//
			
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load the consignee address.' });
		}
	});
}


async function handleUpdate_Debitnote() {
	let dn_number = $('#dn_number').val().trim();
	let dn_number_old = $('#dn_number_old').val().trim();
	let dn_duedate = $('#dn_duedate').val();
	let dn_date = $('#dn_date').val();
	let txt_attn = $('#txt_attn').val();

	if (dn_duedate < dn_date) {
		await Swal.fire({
			icon: 'error',
			title: "Tanggal Tidak Valid",
			text: "Tanggal Jatuh Tempo tidak boleh lebih kecil dari Tanggal Debit Note"
		});
		$("#dn_duedate").focus();
		return false;
	}

	if (txt_attn.trim() == "") {
		await Swal.fire({
			icon: 'warning',
			title: "Input Diperlukan",
			text: "Kolom Attn harus diisi"
		});
		$("#txt_attn").focus();
		return false;
	}


	let swalOptions = {
		title: '',
		text: '',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Ya, simpan!',
		cancelButtonText: 'Batal'
	};

	if (dn_number !== dn_number_old) {
		swalOptions.title = 'Nomor DebitNote berubah!';
		swalOptions.text = 'Apakah Anda yakin ingin menyimpan perubahan ini?';
	} else {
		swalOptions.title = 'Update DebitNote!';
		swalOptions.text = 'Apakah Anda yakin ingin menyimpan perubahan ini?';
	}

	const result = await Swal.fire(swalOptions);

	if (result.isConfirmed) {
		UpdateHeader_Debitnote();
	}
}





function UpdateHeader_Debitnote() {
	var id_dn = $('#id_dn').val();
	var dn_number = $('#dn_number').val();
	var dn_number_old = $('#dn_number_old').val();
	var dn_date = $('#dn_date').val();
	var dn_duedate = $('#dn_duedate').val();
	var customer = $('#customer').val();
	var txt_attn = $('#txt_attn').val();
	var alamat = $('#alamat').val();
	var profit_center_dn = $('#profit_center_dn').val();
	var akun = $('#akun').val();
	var curr1 = $('#curr1').val();
	var curr2 = $('#curr2').val();
	var txt_header1 = $('#txt_header1').val();
	var txt_header2 = $('#txt_header2').val();
	var txt_header3 = $('#txt_header3').val();

	console.log("id_dn:", id_dn);
	console.log("dn_number:", dn_number);
	console.log("dn_number_old:", dn_number_old);
	console.log("dn_date:", dn_date);
	console.log("dn_duedate:", dn_duedate);
	console.log("customer:", customer);
	console.log("txt_attn:", txt_attn);
	console.log("alamat:", alamat);
	console.log("profit_center_dn:", profit_center_dn);
	console.log("akun:", akun);
	console.log("curr1:", curr1);
	console.log("curr2:", curr1);
	console.log("txt_header1:", txt_header1);
	console.log("txt_header2:", txt_header2);
	console.log("txt_header3:", txt_header3);


	$.ajax({
		url: BASE_URL + 'Arnag/update_debitnote_h',
		method: 'POST',
		data: {
			id_dn: id_dn,
			dn_number: dn_number,
			dn_number_old: dn_number_old,
			dn_date: dn_date,
			dn_duedate: dn_duedate,
			customer: customer,
			txt_attn: txt_attn,
			alamat: alamat,
			profit_center_dn: profit_center_dn,
			akun: akun,
			curr1: curr1,
			curr2: curr2,
			txt_header1: txt_header1,
			txt_header2: txt_header2,
			txt_header3: txt_header3
		},
		dataType: 'json',
		success: function (response) {
			if (response.status) {
				Swal.fire({
					title: 'Berhasil!',
					text: 'Data berhasil diupdate.',
					icon: 'success',
					confirmButtonText: 'OK'
				}).then((result) => {
					if (result.isConfirmed) {
                location.reload(); // reload halaman setelah klik OK
            }
        });
			} else {
				Swal.fire({
					title: 'Gagal!',
					text: response.message,
					icon: 'error',
					confirmButtonText: 'Tutup'
				});
			}
		},
		error: function (xhr, status, error) {
			Swal.fire({
				title: 'Error Server!',
				text: 'Terjadi kesalahan: ' + xhr.responseText,
				icon: 'error'
			});
		}

	});
}

async function simpan_data_dn_detail() {
	let total = $('[name="total_value_h"]').val();
	let no_invoice = $('[name="dn_number"]').val();

	$('[name="no_debinote"]').val(no_invoice);

	if (total == 0 || total == '') {
		await Swal.fire({
			icon: 'warning',
			title: 'Total Tidak Valid',
			text: 'Jumlah tidak boleh kosong atau nol'
		});
	} else {
		let result = await Swal.fire({
			title: 'Simpan Detail?',
			text: "Apakah Anda yakin ingin menyimpan detail Debit Note?",
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Ya, simpan',
			cancelButtonText: 'Batal'
		});

		if (result.isConfirmed) {
			simpandn_det_edit();
		}
	}
}



async function simpandn_det_edit() {
	const no_dn = $('#dn_number').val();

	// Hapus detail lama dulu
	const hapusRes = await $.ajax({
		url: BASE_URL + "Arnag/hapus_dn_det/",
		type: "POST",
		data: { no_dn: no_dn },
		dataType: "JSON"
	});

	if (!hapusRes.status) {
		await Swal.fire({
			icon: 'error',
			title: 'Gagal Hapus',
			text: 'Gagal menghapus data detail sebelumnya.'
		});
		return false;
	}

	simpandn_det_total();
	// Kumpulkan data detail baru
	let data = [];
	const table = document.getElementById("table-dn");

	for (let i = 2; i < table.rows.length; i++) {
		const row = table.rows[i].cells;

		data.push({
			"no_dn": no_dn,
			"deskripsi": row[0].children[0].value,
			"supplier": row[1].children[0].value,
			"customer": row[14] ? (row[14].children[0].value || '') : '',
			"supplier_invoice": row[2].children[0].value,
			"header1": row[3].children[0].value,
			"header2": row[4].children[0].value,
			"header3": row[5].children[0].value,
			"value": row[6].children[0].value,
			"rate": row[7].children[0].value,
			"amount": row[8].children[0].value,
			"no_coa": row[9].children[0].value,
			"nm_memo": row[12].children[0].value || '',
			"id_memo_det": row[13].children[0].value || '',
			// Kaitan ke Invoice Export EXIM - dicari lewat name supaya tidak
			// bergantung pada nomor sel.
			"id_invoice_exim": (table.rows[i].querySelector('[name="dn_inv_exim_id"]') || {}).value || '',
			"no_invoice_exim": (table.rows[i].querySelector('[name="dn_inv_exim_no"]') || {}).value || ''
		});
	}

	if (data.length === 0) {
		await Swal.fire({
			icon: 'warning',
			title: 'Data Kosong',
			text: 'Tidak ada data detail yang disimpan.'
		});
		return false;
	}

	// Simpan data baru
	const simpanRes = await $.ajax({
		url: BASE_URL + "Arnag/simpandn_det/",
		type: "POST",
		data: { data_table: data },
		dataType: "JSON"
	});

	if (simpanRes.status) {
		await Swal.fire({
			icon: 'success',
			title: 'Berhasil',
			text: 'Data detail berhasil disimpan.'
		}).then((result) => {
			location.reload();
		});
	} else {
		await Swal.fire({
			icon: 'error',
			title: 'Gagal Simpan',
			text: 'Data detail gagal disimpan.'
		});
	}
}


function simpandn_det_total() {
	var id_dn = $('#id_dn').val();
	var dn_total = $('#total_value_h').val();
	var dn_total_eqv = $('#total_value_idr_h').val();

	console.log("id_dn:", id_dn);
	console.log("dn_total:", dn_total);
	console.log("dn_total_eqv:", dn_total_eqv);

	$.ajax({
		url: BASE_URL + 'Arnag/simpandn_det_total',
		method: 'POST',
		data: {
			id_dn: id_dn,
			dn_total: dn_total,
			dn_total_eqv: dn_total_eqv
		},
		dataType: 'json',
		success: function (response) {
		},
		error: function (xhr, status, error) {
		}

	});
}


function simpanOtherCharges() {
	const nama_biaya = $('#nama_biaya').val().trim();

	if (nama_biaya === '') {
		Swal.fire('Peringatan', 'Nama biaya tidak boleh kosong!', 'warning');
		return;
	}

	$.ajax({
		url: "simpan_other_charges/",
		type: "POST",
		data: { nama_biaya: nama_biaya },
		dataType: "json",
		success: function(response) {
			if (response.status === 'exists') {
				Swal.fire('Gagal', 'Nama biaya sudah ada!', 'error');
			} else if (response.status === 'success') {
				Swal.fire({
					icon: 'success',
					title: 'Berhasil',
					text: 'Other charge berhasil ditambahkan!'
				}).then(() => {
					$('#modalOtherCharges').modal('hide');
					cari_list_other_charges(); 
				});
			} else {
				Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
			}
		},
		error: function (xhr, status, error) {
			Swal.fire({
				title: 'Error Server!',
				text: 'Terjadi kesalahan: ' + xhr.responseText,
				icon: 'error'
			});
		}
	});
}

function cari_list_other_charges() { 

	$('#table-other-charges tbody tr').remove();	

	var status = $('#status').val();
	console.log("Status: " + status);

	$.ajax({		
		url: "cari_list_other_charges/" + status + "/",					
		type: "GET",
		dataType: "JSON",
		success: function (response) {

			var trHTML = '';
			$.each(response, function (i, item) { 					
				if(item.status == 'Y' ){				
					trHTML += '<tr>';					
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td>' + item.nama_pilihan + "</td>";	
					trHTML += '<td>' + item.status_show + "</td>";
					trHTML += '<td><button id="change_status" name="change_status" type="button" class="btn btn-warning btn-sm" onclick="Chage_status_Other_charge(' + item.id + ')" ><i class="fas fa-eye-slash"></i> Non-Active</button>' + ''			
					+ ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="Delete_other_charge(' + item.id + ')"><i class="fas fa-trash-alt"></i> Delete</button></td>';

					trHTML += '</tr>';
				}else{
					trHTML += '<tr>';					
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td>' + item.nama_pilihan + "</td>";	
					trHTML += '<td>' + item.status_show + "</td>";
					trHTML += '<td><button id="change_status" name="change_status" type="button" class="btn btn-info btn-sm" onclick="Chage_status_Other_charge(' + item.id + ')" ><i class="fas fa-eye"></i> Active</button>' + ''			
					+ ' <button type="button" class="btn btn-sm btn-danger" href="javascript:void(0)" onclick="Delete_other_charge(' + item.id + ')"><i class="fas fa-trash-alt"></i> Delete</button></td>';

					trHTML += '</tr>';
				}
			});

			$('#table-other-charges').append(trHTML);				

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

}


function Chage_status_Other_charge(id) {
	Swal.fire({
		title: "Ubah Status?",
		text: "Status akan diubah. Lanjutkan?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Ya, ubah!",
		cancelButtonText: "Batal"
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: "ubah_status_other_charges/" + id,
				type: "POST",
				dataType: "JSON",
				success: function(response) {
					if (response.status === true) {
						Swal.fire("Berhasil!", response.message, "success");
                        // Refresh list
                        cari_list_other_charges(); 
                    } else {
                    	Swal.fire("Gagal!", response.message, "error");
                    }
                },
                error: function() {
                	Swal.fire("Error!", "Terjadi kesalahan saat mengubah status.", "error");
                }
            });
		}
	});
}

function Delete_other_charge(id) {
	Swal.fire({
		title: "Hapus Data?",
		text: "Data yang dihapus tidak dapat dikembalikan!",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Ya, hapus!",
		cancelButtonText: "Batal"
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: "hapus_other_charge/" + id,
				type: "POST",
				dataType: "JSON",
				success: function(response) {
					if (response.status === true) {
						Swal.fire("Terhapus!", response.message, "success");
                        // Refresh list
                        cari_list_other_charges($('#filter_status').val()); 
                    } else {
                    	Swal.fire("Gagal!", response.message, "error");
                    }
                },
                error: function() {
                	Swal.fire("Error!", "Terjadi kesalahan saat menghapus data.", "error");
                }
            });
		}
	});
}

function export_list_other_charge() { 		
	var status = $('#status').val();	
	window.open(".../../export_list_other_charge/" + status + "/" ); 
}


function cari_book_inv_knitting() {

	$('#table-add-bookinvoice tbody tr').remove();	

		//Date range picker
		var dt_dari = $('#filter_from').val();
		var dt_sampai = $('#filter_to').val();

		$.ajax({		
			url: "cari_book_inv_knitting/" + dt_dari + "/" + dt_sampai + "/",		
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';	
					trHTML += '<td><button id="add_book_inv" name="add_book_inv" type="button" class="btn btn-success btn-sm" onclick="add_no_book_inv()">Add</td>';
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.customer + "</td>";			
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.doc_type + "</td>";
					trHTML += '<td>' + item.doc_number + "</td>";
					trHTML += '<td>' + item.tanggal + "</td>";
					trHTML += '<td>' + item.type + "</td>";
					trHTML += '<td>' + item.status + "</td>";
					trHTML += '<td>' + item.id_customer + "</td>";
					trHTML += '<td>' + item.id + "</td>";
					trHTML += '<td align="right">' + item.amount + "</td>";
					trHTML += '<td align="right">' + item.profit_center + "</td>";
					trHTML += '</tr>';
				});

				$('#table-add-bookinvoice').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});	
	}


	function cari_so_knitting() {

		$('#example4 tbody tr').remove();
		$('#table-sj-2 tbody tr').remove();
	// modal_clear_component();

		var from = $('#filter_from_so').val();
		var to = $('#filter_to_so').val();
		var buyer       = $('#buyer').val();
		var id_customer = $('#id_custm').val();
		var profit_center = $('#profit_ctr').val();

		console.log("from:", from);
		console.log("to:", to);
		console.log("id_customer:", id_customer);
		console.log("buyer:", buyer);
		console.log("profit_center:", profit_center);

		$.ajax({
			url: "cari_so_knitting/" + from + "/" + to + "/" + id_customer + "/" + buyer + "/" + profit_center + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';
				//trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sj" id="pilih_sj" class="flat" value = ' + item.id_so + ' onclick="tambah_sj()"></td>';									
				trHTML += '<td style="text-align:center"><input type="checkbox" name="pilih_sj" id="pilih_sj" class="flat" value = ' + item.id_so + ' onclick="tambah_sj_knitting(' + item.id_so + ')"></td>';									
				trHTML += '<td>' + item.so_no + "</td>";
				trHTML += '<td>' + item.so_date + "</td>";	
				trHTML += '<td>' + item.supplier + "</td>";
				trHTML += '<td>' + item.buyerno + "</td>";
				trHTML += '<td>' + item.so_type + "</td>";	
				trHTML += '<td>' + item.id_so + "</td>";			
				trHTML += '</tr>';
			});

				$('#example4').append(trHTML);				

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
				console.log(jqXHR.text);
			}
		});	

	}


	function tambah_sj_knitting() { 

		var cek_so = document.getElementsByName("pilih_sj");	
		for (var i = 0; i < cek_so.length; i++) {
		    //Ceklist		
		    if (cek_so[i].checked) {		

		    	$('#table-sj-2 tbody tr').remove();
				// modal_clear_component();

				var profit_center = $('#profit_ctr').val();
				
				$.ajax({		
					url: "cari_sj_knitting/" + cek_so[i].value + "/" + profit_center + "/",							
					type: "GET",
					dataType: "JSON",
					success: function (response) {

						var trHTML = '';
						$.each(response, function (i, item) {
							trHTML += '<tr>';	
							trHTML += '<td>' + item.id_bppb + "</td>";			
							trHTML += '<td>' + item.no_so + "</td>";
							trHTML += '<td>' + item.sj + "</td>";							
							//trHTML += '<td>' + item.bppbdate + "</td>";
							trHTML += '<td><input type="text" id="cek_tgl" name="cek_tgl" style="border:none; width:120px;" value = ' + item.bppbdate + ' readonly></td>';									
							trHTML += '<td>' + item.shipping_number + "</td>";		
							trHTML += '<td>' + item.ws + "</td>";	
							trHTML += '<td>' + item.styleno + "</td>";	
							trHTML += '<td>' + item.product_group + "</td>";
							trHTML += '<td>' + item.product_item + "</td>";	
							trHTML += '<td>' + item.color + "</td>";
							trHTML += '<td>' + item.size + "</td>";
							trHTML += '<td>' + item.curr + "</td>";	
							trHTML += '<td>' + item.uom_so + "</td>";
							trHTML += '<td>' + item.qty_so + "</td>";
							trHTML += '<td>' + item.unit_price_so + "</td>";				
							trHTML += '<td class="totalsj_so" align="right">' + item.total_price_so + "</td>";
							trHTML += '<td>' + item.uom + "</td>";
							trHTML += '<td>' + item.qty + "</td>";
							trHTML += '<td>' + item.unit_price + "</td>";				
							trHTML += '<td class="totalsj" align="right">' + item.total_price + "</td>";	
							trHTML += '<td><input type="text" class="form-control" id="mdl_disc" name="mdl_disc" style="width: 80%; text-align: center" onkeypress="javascript:return isNumber(event)" oninput="modal_input_discount_knitting(value)" readonly autocomplete="off"></td>';		
							trHTML += '<td><input type="checkbox" name="mdl_cek_sj" id="mdl_cek_sj" class="flat" value = ' + item.total_price + ' onclick="modal_sum_total_sj(' + item.total_price + ');modal_sum_total_sj_so(' + item.total_price + ')"> <input type="hidden" class="form-control" id="mdl_cek_sj_so" name="mdl_cek_sj_so" value = ' + item.total_price_so + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_grade" name="mdl_grade" value = ' + item.grade + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_tgl_inv" name="mdl_tgl_inv" value = ' + item.bppbdate + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden> <input type="text" class="form-control" id="mdl_curr" name="mdl_curr" value = ' + item.curr + ' style="width: 80%; text-align: center"  readonly autocomplete="off"></td>';
							trHTML += '<td hidden>' + item.po_konsumen + "</td>";
							trHTML += '<td hidden>' + item.kode_konsumen + "</td>";									
							trHTML += '</tr>';
						});

						$('#table-sj-2').append(trHTML);				
						
					},
					error: function (jqXHR, textStatus, errorThrown) {
						alert('Error get data from ajax');
					}
				});

			} else { 
				$('#table-sj-2 tbody tr').remove();
				// modal_clear_component();
			}					
		}
	}


	function modal_input_discount_knitting(value) {
		var input = document.getElementsByName("mdl_cek_sj");
		var input_so = document.getElementsByName("mdl_cek_sj_so");
		var arr = document.getElementsByName('mdl_disc');

		var tot = 0;
		var tot_so = 0;

		for (var i = 0; i < arr.length; i++) {
        // SJ biasa
        if (input[i] && input[i].checked) {
        	var total = parseFloat(input[i].value) || 0;
        	var disc = parseFloat(arr[i].value) || 0;
        	tot += disc / 100 * total;
        }

        // SJ SO
        if (input_so[i]) {
        	var total_so = parseFloat(input_so[i].value) || 0;
        	var disc_so = parseFloat(arr[i].value) || 0;
        	tot_so += disc_so / 100 * total_so;
        }
    }

    document.getElementById('mdl_discount').value = tot.toFixed(2);
    document.getElementById('mdl_discount_so').value = tot_so.toFixed(2);

    // Grand Total SJ Biasa
    var total_sj = parseFloat($('[name="mdl_total"]').val()) || 0;
    var discount = parseFloat($('[name="mdl_discount"]').val()) || 0;
    var dp = parseFloat($('[name="mdl_dp"]').val()) || 0;
    var retur = parseFloat($('[name="mdl_return"]').val()) || 0;
    var grand_total = total_sj - discount - dp - retur;

    document.getElementsByName("mdl_grandtotal")[0].value = grand_total.toFixed(2);
    document.getElementsByName("mdl_twot")[0].value = grand_total.toFixed(2);

    // Grand Total SJ SO
    var total_sj_so = parseFloat($('[name="mdl_total_so"]').val()) || 0;
    var discount_so = parseFloat($('[name="mdl_discount_so"]').val()) || 0;
    var dp_so = parseFloat($('[name="mdl_dp_so"]').val()) || 0;
    var retur_so = parseFloat($('[name="mdl_return_so"]').val()) || 0;
    var grand_total_so = total_sj_so - discount_so - dp_so - retur_so;

    document.getElementsByName("mdl_grandtotal_so")[0].value = grand_total_so.toFixed(2);
    document.getElementsByName("mdl_twot_so")[0].value = grand_total_so.toFixed(2);
}


function modal_input_dp_so(){ 
	var total_sj = $('[name="mdl_total_so"]').val();
	var discount = $('[name="mdl_discount_so"]').val();
	var dp = $('[name="mdl_dp_so"]').val(); 
	document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp).toFixed(2);
	document.getElementsByName("mdl_twot_so")[0].value = (total_sj- discount-dp).toFixed(2);
}

function modal_input_retur_so() { 
	var total_sj = $('[name="mdl_total_so"]').val();
	var discount = $('[name="mdl_discount_so"]').val();
	var dp = $('[name="mdl_dp_so"]').val(); 
	var retur = $('[name="mdl_return_so"]').val(); 
	document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp-retur).toFixed(2);
	document.getElementsByName("mdl_twot_so")[0].value = (total_sj- discount-dp-retur).toFixed(2);
}

//ubah september
function modal_input_dpcbd_so() { 
	var total_sj = $('[name="mdl_total_so"]').val();
	var discount = $('[name="mdl_discount_so"]').val();
	var dp = $('[name="mdl_dp_so"]').val() || 0; 
	var retur = $('[name="mdl_return_so"]').val() || 0; 
	var dp_cbd = $('[name="mdl_dpcbd_so"]').val(); 
	document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp-retur-dp_cbd).toFixed(2);
	document.getElementsByName("mdl_twot_so")[0].value = (total_sj- discount-dp-retur-dp_cbd).toFixed(2);
	// alert(dp_cbd);
}

function modal_input_vat_so(){ 

	var vat = 0.12; 
    //
    if ($('[name="check_vat_so"]').is(':checked')) {			
    	var total_sj = $('[name="mdl_total_so"]').val();
    	var discount = $('[name="mdl_discount_so"]').val();
    	var dp = $('[name="mdl_dp_so"]').val(); 
    	var retur = $('[name="mdl_return_so"]').val(); 	
    	var twot = (total_sj- discount-dp-retur).toFixed(2) * vat;
    	document.getElementsByName("mdl_vat_so")[0].value = (twot).toFixed(2);
			//document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-twot).toFixed(2);	
			document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp-retur+twot).toFixed(2);	
		} else { 		
			var total_sj = $('[name="mdl_total_so"]').val();
			var discount = $('[name="mdl_discount_so"]').val();
			var dp = $('[name="mdl_dp_so"]').val(); 
			var retur = $('[name="mdl_return_so"]').val(); 
			document.getElementsByName("mdl_vat_so")[0].value = "0.00";
			document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp-retur).toFixed(2);
		}
	}

	function modal_input_vat_baru_so(){ 
		var vat = 0.11; 
    //
    if ($('[name="check_vat_baru_so"]').is(':checked')) {			
    	var total_sj = $('[name="mdl_total_so"]').val();
    	var discount = $('[name="mdl_discount_so"]').val();
    	var dp = $('[name="mdl_dp_so"]').val(); 
    	var retur = $('[name="mdl_return_so"]').val(); 	
    	var twot = (total_sj- discount-dp-retur).toFixed(2) * vat;
    	document.getElementsByName("mdl_vat_so")[0].value = (twot).toFixed(2);
			//document.getElementsByName("mdl_grandtotal")[0].value = (total_sj- discount-dp-retur-twot).toFixed(2);	
			document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp-retur+twot).toFixed(2);	
		} else { 		
			var total_sj = $('[name="mdl_total_so"]').val();
			var discount = $('[name="mdl_discount_so"]').val();
			var dp = $('[name="mdl_dp_so"]').val(); 
			var retur = $('[name="mdl_return_so"]').val(); 
			document.getElementsByName("mdl_vat_so")[0].value = "0.00";
			document.getElementsByName("mdl_grandtotal_so")[0].value = (total_sj- discount-dp-retur).toFixed(2);
		}
	}


	function modal_sum_total_sj_so() {
		var hanya_baca = document.getElementsByName("mdl_disc");
		var mdl_grade = document.getElementsByName("mdl_grade");
		var mdl_tgl_inv = document.getElementsByName("mdl_tgl_inv");
		var mdl_curr = document.getElementsByName("mdl_curr");
		var input = document.getElementsByName("mdl_cek_sj");
		var input_so = document.getElementsByName("mdl_cek_sj_so");

		var total = 0;
		var grade = '';
		var tgl_inv = '';
		var curr = '';

		for (let i = 0; i < input.length; i++) {
			if (input[i].checked) {
				if (input_so[i]) {
					total += parseFloat(input_so[i].value || 0);

					if (mdl_grade[i]) grade = mdl_grade[i].value;
					if (mdl_tgl_inv[i]) tgl_inv = mdl_tgl_inv[i].value;
					if (mdl_curr[i]) curr = mdl_curr[i].value;
				}

			} else {
				if (hanya_baca[i]) {
					modal_input_discount_knitting();
				}
			}
		}

		var discount = parseFloat($('[name="mdl_discount_so"]').val() || 0);
		var dp = parseFloat($('[name="mdl_dp_so"]').val() || 0);
		var retur = parseFloat($('[name="mdl_return_so"]').val() || 0);
		var grand_total = total - discount - dp - retur;

		document.getElementsByName("grade_nya_so")[0].value = grade;
		document.getElementsByName("tanggal_nya_so")[0].value = tgl_inv;
		document.getElementsByName("curr_nya_so")[0].value = curr;
		document.getElementsByName("mdl_total_so")[0].value = total.toFixed(2);
		document.getElementsByName("mdl_grandtotal_so")[0].value = grand_total.toFixed(2);
		document.getElementsByName("mdl_twot_so")[0].value = grand_total.toFixed(2);
	}

	function duplicate_data_so_knitting(){ 

	//Tambah Data Potongan Invoice
	var total       = $('[name="mdl_total"]').val();
	var discount    = $('[name="mdl_discount"]').val();
	var dp          = $('[name="mdl_dp"]').val(); 
	var retur       = $('[name="mdl_return"]').val(); 
	var twot        = $('[name="mdl_twot"]').val(); 
	var vat         = $('[name="mdl_vat"]').val(); 
	var grand_total = $('[name="mdl_grandtotal"]').val(); 
	var grade_nya 	= $('[name="grade_nya"]').val();
	var tanggal_nya = $('[name="tanggal_nya"]').val();
	var curr_nya 	= $('[name="curr_nya"]').val(); 

	var total_so       = $('[name="mdl_total_so"]').val();
	var discount_so    = $('[name="mdl_discount_so"]').val();
	var dp_so          = $('[name="mdl_dp_so"]').val(); 
	var retur_so       = $('[name="mdl_return_so"]').val(); 
	var twot_so        = $('[name="mdl_twot_so"]').val(); 
	var vat_so         = $('[name="mdl_vat_so"]').val(); 
	var grand_total_so = $('[name="mdl_grandtotal_so"]').val(); 
	var grade_nya_so 	= $('[name="grade_nya_so"]').val();
	var tanggal_nya_so = $('[name="tanggal_nya_so"]').val();
	var curr_nya_so 	= $('[name="curr_nya_so"]').val(); 	

	$('[name="total"]').val(total);
	$('[name="discount"]').val(discount);
	$('[name="dp"]').val(dp); 
	$('[name="return"]').val(retur); 
	$('[name="twot"]').val(twot); 
	$('[name="vat"]').val(vat); 
	$('[name="grandtotal"]').val(grand_total);
	$('[name="grade"]').val(grade_nya); 
	$('[name="inv_date"]').val(tanggal_nya); 
	$('[name="inv_curr"]').val(curr_nya); 

	$('[name="total_so"]').val(total_so);
	$('[name="discount_so"]').val(discount_so);
	$('[name="dp_so"]').val(dp_so); 
	$('[name="return_so"]').val(retur_so); 
	$('[name="twot_so"]').val(twot_so); 
	$('[name="vat_so"]').val(vat_so); 
	$('[name="grandtotal_so"]').val(grand_total_so);
	//Simpan Table SJ Temp
	// delete_invoice_detail_temporary()	
	simpan_invoice_detail_knitting_temporary();	

}


function simpan_invoice_detail_knitting_temporary() {
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			$("#table-sj-2 input[name='mdl_cek_sj']:checked").each(function () {
				var rows = $(this).closest("tr")[0];

				$(this).closest('tr').find("input[name='mdl_disc']").each(function() {				
					var mdl_disc = this.value	

					$(this).closest('tr').find("input[name='cek_tgl']").each(function() {				
						var tgl_sj = this.value	

						data.push({			
							"id_bppb": rows.cells[0].innerHTML,				
							"so_number": rows.cells[1].innerHTML,
							"bppb_number": rows.cells[2].innerHTML,	
							"sj_date": tgl_sj,						
							"shipp_number": rows.cells[4].innerHTML,
							"ws": rows.cells[5].innerHTML,
							"styleno": rows.cells[6].innerHTML,
							"product_group": rows.cells[7].innerHTML,
							"product_item": rows.cells[8].innerHTML,
							"color": rows.cells[9].innerHTML,
							"size": rows.cells[10].innerHTML,
							"curr": rows.cells[11].innerHTML,
							"uom": rows.cells[12].innerHTML,
							"qty": rows.cells[13].innerHTML,
							"unit_price": rows.cells[14].innerHTML,			
							"total_price": rows.cells[15].innerHTML, 
							"uom_ship": rows.cells[16].innerHTML,
							"qty_ship": rows.cells[17].innerHTML,
							"unit_price_ship": rows.cells[18].innerHTML,			
							"total_price_ship": rows.cells[19].innerHTML, 				
							"disc": mdl_disc,
							"po_konsumen": rows.cells[25].innerHTML,			
							"id_konsumen": rows.cells[26].innerHTML,
						})	

					});

				});

			});

			console.log(data);
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_detail_knitting_temporary/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}

					//Load Data SJ Temporary
					load_invoice_detail_knitting_temporary();                   		
					$('#modal-add-so').modal('hide');

				},
				error: function (jqXHR, textStatus, errorThrown) {
					console.log(jqXHR.text);
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});
}


function load_invoice_detail_knitting_temporary() { 	

	$('#table-sj tbody tr').remove();
	$.ajax({		
		url: "load_invoice_detail_knitting_temporary/",							
		type: "GET",
		dataType: "JSON",
		success: function (response) {
			var trHTML = '';
			$.each(response, function (i, item) {
				trHTML += '<tr>';
				trHTML += '<td>' + item.id_bppb + "</td>";				
				trHTML += '<td>' + item.so_number + "</td>";
				trHTML += '<td>' + item.bppb_number + "</td>";							
				trHTML += '<td>' + item.sj_date + "</td>";						
				trHTML += '<td>' + item.shipp_number + "</td>";		
				trHTML += '<td>' + item.ws + "</td>";	
				trHTML += '<td>' + item.styleno + "</td>";	
				trHTML += '<td>' + item.product_group + "</td>";	
				trHTML += '<td>' + item.product_item + "</td>";
				trHTML += '<td>' + item.color + "</td>";
				trHTML += '<td>' + item.size + "</td>";
				trHTML += '<td>' + item.curr + "</td>";	
				trHTML += '<td>' + item.uom + "</td>";
				trHTML += '<td>' + item.qty + "</td>";
				trHTML += '<td>' + item.unit_price + "</td>";
				trHTML += '<td align="right">' + item.total_price + "</td>";	
				trHTML += '<td>' + item.uom_ship + "</td>";
				trHTML += '<td>' + item.qty_ship + "</td>";
				trHTML += '<td>' + item.unit_price_ship + "</td>";
				trHTML += '<td align="right">' + item.total_price_ship + "</td>";	
				trHTML += '<td>' + item.disc + "</td>";	
				trHTML += '<td hidden>' + item.po_konsumen + "</td>";
				trHTML += '<td hidden>' + item.id_konsumen + "</td>";
						// trHTML += '<td><input type="checkbox" name="cek_pilih_sj" id="cek_pilih_sj" class="flat" checked></td>';												
						trHTML += '</tr>';
					});
			$('#table-sj').append(trHTML);						
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});  	  

}

async function asyncCall_knitting() {
	add_data_invoice_knitting();
	const result = await ShowModal_SaveInvoice();
	console.log(result);

}


function add_data_invoice_knitting() { 

	let no_invoice   = $('[name="inv_number1"]').val();
	let profit_ctr   = $('[name="profit_ctr_h"]').val();
	let type_so   	 = $('[name="type_so"]').val();
	let top          = $('[name="top"]').val();
	let shipp 		 = $('[name="shipp"]').val();
	let type 		 = $('[name="type"]').val();
	let id_cust 	 = $('[name="id_cust"]').val();
	let cust 	 	 = $('[name="cust"]').val();
	let grade 	 	 = $('[name="grade"]').val();
	let inv_date 	 = $('[name="inv_date"]').val();
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let curr		 = $('[name="inv_curr"]').val();
	var kata1		 = "PENJUALAN";
	var kata2		 = "KE";
	let parts 		 = no_invoice.split('/');
	let kode_pc 	 = parts[2];

	if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
		cust_ctg = 'Related Party';
	}else{
		cust_ctg = 'Third Party';
	}

	if (no_invoice == "") {
		alert("Invoice Number is required");
		$("#inv_number1").focus();	
		return false;
	}

	if (top == "") {
		alert("Top is required");
		$("#top").focus();	
		return false;
	}  
	
	$no_invoice = $('[name="inv_number1"]').val()	
	$id_inv     = $('[name="id_inv"]').val()	
	$pph     = $('[name="pph"]').val()
	var keter = kata1 +' '+type_so +' '+kata2 +' '+cust;

	getcoa();
	// getcoa_credit();
	// getcoa_dp();
	// getcoa_pot();
	// getcoa_ppn();
	getrate();

	//
	$('[name="no_inv_post"]').val($no_invoice);
	$('[name="id_inv_post"]').val($id_inv);
	$('[name="pph_post"]').val($pph);
	$('[name="keterangan"]').val(keter);

	$('[name="txt_shipp"]').val(shipp);
	$('[name="txt_type_so"]').val(type_so);
	$('[name="txt_type"]').val(type);
	$('[name="txt_cust_ctg"]').val(cust_ctg);
	$('[name="txt_grade"]').val(grade);
	$('[name="txt_inv_date"]').val(inv_date);
	$('[name="txt_vat"]').val(vat);
	$('[name="txt_pot"]').val(diskon);
	$('[name="txt_curr"]').val(curr);
	$('[name="txt_mdl_pc"]').val(profit_ctr);
	console.log(keter);

	// $('#modal-simpan-invoice').modal('show')	

}


function ShowModal_SaveInvoice() {
	return new Promise(resolve => {
		setTimeout(() => {
			let no_invoice   = $('[name="inv_number1"]').val();
			let profit_ctr   = $('[name="profit_ctr_h"]').val();
			let type_so   	 = $('[name="type_so"]').val();
			let top          = $('[name="top"]').val();
			let shipp 		 = $('[name="shipp"]').val();
			let type 		 = $('[name="type"]').val();
			let id_cust 	 = $('[name="id_cust"]').val();
			let grade 	 	 = $('[name="grade"]').val();
			let inv_date 	 = $('[name="inv_date"]').val();
			let vat 		 = $('[name="vat"]').val();
			let diskon 		 = $('[name="discount"]').val();
			let curr		 = $('[name="inv_curr"]').val();

			if (id_cust == '524' || id_cust == '804' || id_cust == '366') {
				cust_ctg = 'Related Party';
			}else{
				cust_ctg = 'Third Party';
			}

			if (no_invoice == "") {
				return false;
			}

			if (top == "") {
				return false;
			}

			$('#modal-simpan-invoice').modal('show');
		}, 1000);
	});
}


function save_invoice_knitting() {
	
	let vat 		 = $('[name="vat"]').val();
	let diskon 		 = $('[name="discount"]').val();
	let dp		 	 = $('[name="dp"]').val();
	let profit_ctr	 = $('[name="txt_mdl_pc"]').val();
	update_invoice_header();
	update_status_bppb();
	simpan_invoice_detail_new();
	simpan_invoice_detail_knitting();
	simpan_invoice_pot();
	simpan_invoice_pot_knitting();
	simpan_other_charge_invoice();
	
	$('#modal-simpan-invoice').modal('hide');
	
}

function simpan_invoice_detail_new() 
{ 	
	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			var table = document.getElementById("table-sj");
			for (var i = 1; i < (table.rows.length); i++) {
				
				data.push({		
					"id_book_invoice": $('#id_inv').val(),
					"id_bppb": table.rows[i].cells[0].innerHTML,
					"so_number": table.rows[i].cells[1].innerHTML,
					"bppb_number": table.rows[i].cells[2].innerHTML,	
					"sj_date": table.rows[i].cells[3].innerHTML,					
					"shipp_number":table.rows[i].cells[4].innerHTML,
					"ws": table.rows[i].cells[5].innerHTML,
					"styleno": table.rows[i].cells[6].innerHTML,
					"product_group": table.rows[i].cells[7].innerHTML,
					"product_item": table.rows[i].cells[8].innerHTML,
					"color": table.rows[i].cells[9].innerHTML,
					"size": table.rows[i].cells[10].innerHTML,
					"curr": table.rows[i].cells[11].innerHTML,
					"uom": table.rows[i].cells[16].innerHTML,
					"qty": table.rows[i].cells[17].innerHTML,
					"unit_price": table.rows[i].cells[18].innerHTML,			
					"disc": table.rows[i].cells[20].innerHTML,	
					"total_price": table.rows[i].cells[19].innerHTML, 									

				})		
			}

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_detail/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});  

}


function simpan_invoice_detail_knitting() 
{ 	
	
	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		

			var table = document.getElementById("table-sj");
			for (var i = 1; i < (table.rows.length); i++) {
				
				data.push({		
					"id_book_invoice": $('#id_inv').val(),
					"id_bppb": table.rows[i].cells[0].innerHTML,
					"so_number": table.rows[i].cells[1].innerHTML,
					"bppb_number": table.rows[i].cells[2].innerHTML,	
					"sj_date": table.rows[i].cells[3].innerHTML,					
					"shipp_number":table.rows[i].cells[4].innerHTML,
					"ws": table.rows[i].cells[5].innerHTML,
					"styleno": table.rows[i].cells[6].innerHTML,
					"product_group": table.rows[i].cells[7].innerHTML,
					"product_item": table.rows[i].cells[8].innerHTML,
					"color": table.rows[i].cells[9].innerHTML,
					"size": table.rows[i].cells[10].innerHTML,
					"curr": table.rows[i].cells[11].innerHTML,
					"uom": table.rows[i].cells[12].innerHTML,
					"qty": table.rows[i].cells[13].innerHTML,
					"unit_price": table.rows[i].cells[14].innerHTML,			
					"total_price": table.rows[i].cells[15].innerHTML,
					"uom_ship": table.rows[i].cells[16].innerHTML,
					"qty_ship": table.rows[i].cells[17].innerHTML,
					"unit_price_ship": table.rows[i].cells[18].innerHTML,			
					"total_price_ship": table.rows[i].cells[19].innerHTML, 									
					"disc": table.rows[i].cells[20].innerHTML,	
					"po_konsumen": table.rows[i].cells[21].innerHTML,			
					"id_konsumen": table.rows[i].cells[22].innerHTML,

				})		
			}

			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_detail_knitting/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail' + jqXHR.text
				}
			});
			resolve({
				msg: msg,
			});

		}, 100);
	});  

}

function simpan_invoice_pot_knitting() { 

	return new Promise(resolve => {		
		setTimeout(() => {
			var msg
			var data = [];		
            //
            var id_book_invoice = $('#id_inv').val();
            var total           = $('#total_so').val();
            var discount        = $('#discount_so').val();
            var dp              = $('#dp_so').val();
            var retur           = $('#return_so').val();
            var twot            = $('#twot_so').val();
            var vat             = $('#vat_so').val();
            var other_charge_so = $('#other_charge_so').val();
            var grand_total     = $('#grandtotal_so').val();
			//			
			data.push({		
				"id_book_invoice": id_book_invoice,
				"total": total,
				"discount": discount,	
				"dp": dp,					
				"retur": retur,
				"twot": twot,
				"vat": vat,	
				"total_other": other_charge_so,
				"grand_total": grand_total,																
			})	
			
			var fdata = {
				'data_table': data
			}
			$.ajax({				
				url: "simpan_invoice_pot_knitting/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					
					if (data.status) //if success close modal and reload ajax table
					{
						msg = 'Success Input Detail'
					} else {
						msg = 'Error Input Detail'
					}
					// Delete Table Invoice Detail Temporary
					delete_invoice_detail_temporary();
					// Print Preview Invoice
					let id_invoice = $('[name="id_inv"]').val();
					// print_invoice_knitting(id_invoice);
					// print_invoice(id_invoice);
                    // Reload Page
                    window.location.href = window.location.href;

                },
                error: function (jqXHR, textStatus, errorThrown) {
                	msg = 'Error Input Detail' + jqXHR.text
                }
            });
			resolve({
				msg: msg,
			});

		}, 100);
	});

}

function simpan_other_charge_invoice() 
{ 	
	return new Promise(resolve => {		
		setTimeout(() => {
			let msg;
			let data = [];		

			let table = document.getElementById("table-add-charger");

			for (let i = 1; i < table.rows.length; i++) {
				let row = $(table.rows[i]);

				let id_ctg = row.find('select[name="category_oc[]"]').val(); // ambil value dari <select>
				let qty = row.find('input[name="qty_oc[]"]').val();          // ambil value dari input qty
				let price = row.find('input[name="price_oc[]"]').val();      // ambil value dari input price
				let total = row.find('input[name="total_oc[]"]').val();      // ambil value dari input total

				// pastikan konversi ke angka untuk menghindari null/NaN
				data.push({		
					"id_book_invoice": $('#id_inv').val(),
					"id_ctg": id_ctg || '',
					"qty": parseFloat(qty) || 0,
					"price": parseFloat(price) || 0,
					"total": parseFloat(total) || 0,
					"status": 'Y',
				})		
			}

			let fdata = {
				'data_table': data
			};

			$.ajax({				
				url: "simpan_other_charge_invoice/",
				type: "POST",
				data: fdata,
				dataType: "JSON",
				success: function (data) {
					msg = data.status ? 'Success Input Detail' : 'Error Input Detail';
				},
				error: function (jqXHR, textStatus, errorThrown) {
					msg = 'Error Input Detail: ' + errorThrown;
				}
			});

			resolve({ msg: msg });

		}, 100);
	});  
}


// Cetakan knitting desain baru (gaya Debit Note) - arnag/report_invoice_knitting_v2.
function print_invoice_knitting_v2(id) {

	window.open(".../../print_invoice_knitting_v2/" + id + "/" );

}

function print_invoice_knitting(id) {

	window.open(".../../print_invoice_knitting/" + id + "/" );  	

}


function cari_kartu_ar_new() { 

	$('#table-kartu_ar2 tbody tr').remove();
		// $('#bulan_1').val("");
		// $('#bulan_2').val('');
		// $('#bulan_3').val('');
		// $('#bulan_4').val('');
		// $('#bulan_5').val('');
		// $('#bulan_6').val('');	
		//Date range picker
		$('input[name="cobacoba"]').daterangepicker({
			autoUpdateInput: false,
			locale: {
				cancelLabel: 'Clear'
			}
		});

		$('input[name="cobacoba"]').on('apply.daterangepicker', function (ev, picker) {
			dt_dari_alk = picker.startDate.format('YYYY-MM-DD');
			dt_sampai_alk = picker.endDate.format('YYYY-MM-DD');
			$(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
		});

		$('input[name="cobacoba"]').on('cancel.daterangepicker', function (ev, picker) {
			$(this).val('');
			dt_dari_alk   = "undefined";
			dt_sampai_alk = "undefined";
		});

		var id_cus = $('#customer').val();
		const currentMonth = new Date(dt_sampai_alk);
		var tahun  = currentMonth.getFullYear()
		var bulan1 = currentMonth.getMonth();
		var bulan2 = currentMonth.getMonth() + 1;
		var bulan3 = currentMonth.getMonth() + 2;
		var bulan4 = currentMonth.getMonth() + 3;
		var bulan5 = currentMonth.getMonth() + 4;
		var bulan6 = currentMonth.getMonth() + 5;
		if (bulan1 > 11) {
			var tahun_1 = tahun +1;
		}else{
			var tahun_1 = tahun;
		}
		if (bulan2 > 11) {
			var tahun_2 = tahun +1;
		}else{
			var tahun_2 = tahun;
		}
		if (bulan3 > 11) {
			var tahun_3 = tahun +1;
		}else{
			var tahun_3 = tahun;
		}
		if (bulan4 > 11) {
			var tahun_4 = tahun +1;
		}else{
			var tahun_4 = tahun;
		}
		if (bulan5 > 11) {
			var tahun_5 = tahun +1;
		}else{
			var tahun_5 = tahun;
		}
		if (bulan6 > 11) {
			var tahun_6 = tahun +1;
		}else{
			var tahun_6 = tahun;
		}
		const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		var bulan_1 =  months[bulan1]; 
		var bulan_2 =  months[bulan2]; 
		var bulan_3 =  months[bulan3]; 
		var bulan_4 =  months[bulan4]; 
		var bulan_5 =  months[bulan5]; 
		var bulan_6 =  months[bulan6]; 		

		$.ajax({		
			url: "cari_kartu_ar_new/" + dt_dari_alk + "/" + dt_sampai_alk + "/" + id_cus + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {

				var trHTML = '';
				sal_awl = 0;
				tambah = 0;
				bayar = 0;
				total = 0;
				eqv_idr = 0;
				amt_aging_0 = 0;
				amt_aging_1 = 0;
				amt_aging_2 = 0;
				amt_aging_3 = 0;
				amt_aging_4 = 0;
				amt_aging_5 = 0;
				amt_aging_6 = 0;
				amt_aging_7 = 0;
				tot_aging = 0;
				readydue = 0;
				jml_bln1 = 0;
				jml_bln2 = 0;
				jml_bln3 = 0;
				jml_bln4 = 0;
				jml_bln5 = 0;
				jml_bln6 = 0;
				tot_jatem = 0;
				var kata = 'Total';

				$.each(response, function (i, item) { 

					sal_awl += parseFloat(item.sal_awl);
					tambah += parseFloat(item.tambah);
					bayar += parseFloat(item.bayar);
					total += parseFloat(item.total);
					eqv_idr += parseFloat(item.eqv_idr);
					amt_aging_0 += parseFloat(item.amt_aging_0);
					amt_aging_1 += parseFloat(item.amt_aging_1);
					amt_aging_2 += parseFloat(item.amt_aging_2);
					amt_aging_3 += parseFloat(item.amt_aging_3);
					amt_aging_4 += parseFloat(item.amt_aging_4);
					amt_aging_5 += parseFloat(item.amt_aging_5);
					amt_aging_6 += parseFloat(item.amt_aging_6);
					amt_aging_7 += parseFloat(item.amt_aging_7);
					tot_aging += parseFloat(item.tot_aging);
					readydue += parseFloat(item.readydue);
					jml_bln1 += parseFloat(item.hasil_bln1);
					jml_bln2 += parseFloat(item.hasil_bln2);
					jml_bln3 += parseFloat(item.hasil_bln3);
					jml_bln4 += parseFloat(item.hasil_bln4);
					jml_bln5 += parseFloat(item.hasil_bln5);
					jml_bln6 += parseFloat(item.hasil_bln6);
					tot_jatem += parseFloat(item.tot_jatem);

					trHTML += '<tr>';					
					trHTML += '<td>' + item.customer + "</td>";
					trHTML += '<td>' + item.no_invoice + "</td>";	
					trHTML += '<td>' + item.inv_date + "</td>";
					trHTML += '<td>' + item.shipp + "</td>";
					trHTML += '<td>' + item.duedate + "</td>";
					trHTML += '<td>' + item.duedate_update + "</td>";
					trHTML += '<td>' + item.top + "</td>";
					trHTML += '<td>' + item.curr + "</td>";
					trHTML += '<td>' + formatMoney(item.rate) + "</td>";
					trHTML += '<td>' + formatMoney(item.sal_awl) + "</td>";
					trHTML += '<td>' + formatMoney(item.tambah) + "</td>";	
					trHTML += '<td>' + formatMoney(item.bayar) + "</td>";	
					trHTML += '<td>' + formatMoney(item.total) + "</td>";
					trHTML += '<td>' + formatMoney(item.eqv_idr) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_0) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_1) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_2) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_3) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_4) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_5) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_6) + "</td>";
					trHTML += '<td>' + formatMoney(item.amt_aging_7) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_aging) + "</td>";
					trHTML += '<td></td>';
					trHTML += '<td>' + formatMoney(item.readydue) + "</td>";
					trHTML += '<td>' + formatMoney(item.hasil_bln1) + "</td>";
					trHTML += '<td>' + formatMoney(item.hasil_bln2) + "</td>";
					trHTML += '<td>' + formatMoney(item.hasil_bln3) + "</td>";
					trHTML += '<td>' + formatMoney(item.hasil_bln4) + "</td>";
					trHTML += '<td>' + formatMoney(item.hasil_bln5) + "</td>";
					trHTML += '<td>' + formatMoney(item.hasil_bln6) + "</td>";
					trHTML += '<td>' + formatMoney(item.tot_jatem) + "</td>";
					trHTML += '</tr>';
				});
				trHTML += '<tr>';					
				trHTML += '<th colspan="9" style="text-align: center">' +kata+ "</th>";
				trHTML += '<th>' + formatMoney(sal_awl) + "</th>";
				trHTML += '<th>' + formatMoney(tambah) + "</th>";	
				trHTML += '<th>' + formatMoney(bayar) + "</th>";	
				trHTML += '<th>' + formatMoney(total) + "</th>";
				trHTML += '<th>' + formatMoney(eqv_idr) + "</th>";
				trHTML += '<th>' + formatMoney(amt_aging_0) + "</th>";
				trHTML += '<th>' + formatMoney(amt_aging_1) + "</th>";
				trHTML += '<th>' + formatMoney(amt_aging_2) + "</th>";	
				trHTML += '<th>' + formatMoney(amt_aging_3) + "</th>";	
				trHTML += '<th>' + formatMoney(amt_aging_4) + "</th>";
				trHTML += '<th>' + formatMoney(amt_aging_5) + "</th>";
				trHTML += '<th>' + formatMoney(amt_aging_6) + "</th>";	
				trHTML += '<th>' + formatMoney(amt_aging_7) + "</th>";	
				trHTML += '<th>' + formatMoney(tot_aging) + "</th>";
				trHTML += '<th></th>';
				trHTML += '<th>' + formatMoney(readydue) + "</th>";
				trHTML += '<th>' + formatMoney(jml_bln1) + "</th>";	
				trHTML += '<th>' + formatMoney(jml_bln2) + "</th>";	
				trHTML += '<th>' + formatMoney(jml_bln3) + "</th>";
				trHTML += '<th>' + formatMoney(jml_bln4) + "</th>";
				trHTML += '<th>' + formatMoney(jml_bln5) + "</th>";	
				trHTML += '<th>' + formatMoney(jml_bln6) + "</th>";	
				trHTML += '<th>' + formatMoney(tot_jatem) + "</th>";
				trHTML += '</tr>';

				$('#table-kartu_ar2').append(trHTML);	
				$('#bulan_1').val(bulan_1 + ' ' + tahun_1);
				$('#bulan_2').val(bulan_2 + ' ' + tahun_2);
				$('#bulan_3').val(bulan_3 + ' ' + tahun_3);
				$('#bulan_4').val(bulan_4 + ' ' + tahun_4);
				$('#bulan_5').val(bulan_5 + ' ' + tahun_5);
				$('#bulan_6').val(bulan_6 + ' ' + tahun_6);			
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert(errorThrown);
			}
		});	

}


function export_kartu_ar_new() { 		
		var id_cus = $('#customer').val();
		const currentMonth = new Date(dt_sampai_alk);
		var tahun  = currentMonth.getFullYear()
		var bulan1 = currentMonth.getMonth();
		var bulan2 = currentMonth.getMonth() + 1;
		var bulan3 = currentMonth.getMonth() + 2;
		var bulan4 = currentMonth.getMonth() + 3;
		var bulan5 = currentMonth.getMonth() + 4;
		var bulan6 = currentMonth.getMonth() + 5;
		if (bulan1 > 11) {
			var tahun_1 = tahun +1;
		}else{
			var tahun_1 = tahun;
		}
		if (bulan2 > 11) {
			var tahun_2 = tahun +1;
		}else{
			var tahun_2 = tahun;
		}
		if (bulan3 > 11) {
			var tahun_3 = tahun +1;
		}else{
			var tahun_3 = tahun;
		}
		if (bulan4 > 11) {
			var tahun_4 = tahun +1;
		}else{
			var tahun_4 = tahun;
		}
		if (bulan5 > 11) {
			var tahun_5 = tahun +1;
		}else{
			var tahun_5 = tahun;
		}
		if (bulan6 > 11) {
			var tahun_6 = tahun +1;
		}else{
			var tahun_6 = tahun;
		}
		const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		var bulan_1 =  months[bulan1]; 
		var bulan_2 =  months[bulan2]; 
		var bulan_3 =  months[bulan3]; 
		var bulan_4 =  months[bulan4]; 
		var bulan_5 =  months[bulan5]; 
		var bulan_6 =  months[bulan6]; 

		$('#bulan_1').append(bulan_1 + ' ' + tahun_1);
		$('#bulan_2').append(bulan_2 + ' ' + tahun_2);
		$('#bulan_3').append(bulan_3 + ' ' + tahun_3);
		$('#bulan_4').append(bulan_4 + ' ' + tahun_4);
		$('#bulan_5').append(bulan_5 + ' ' + tahun_5);
		$('#bulan_6').append(bulan_6 + ' ' + tahun_6);		
		window.open(".../../export_kartu_ar_new/" + dt_dari_alk  + "/" + dt_sampai_alk  + "/" + "/" + id_cus + "/" + bulan_1  + "/" + bulan_2  + "/" + bulan_3  + "/" + bulan_4  + "/" + bulan_5  + "/" + bulan_6  + "/" + tahun_1  + "/" + tahun_2  + "/" + tahun_3  + "/" + tahun_4  + "/" + tahun_5  + "/" + tahun_6  + "/"); 
	}


	function add_document_duedate() {
    let cust_id = $('#duedate_cust').val();
    let cust_name = $('#duedate_cust option:selected').text().trim();
    let type_doc = $('#type_doc').val();
    let user = $('#user_login').val();
    let kode_type_doc = $('#type_doc option:selected').data('kode');
    // alert(user);

    // Validasi jika type_doc belum dipilih
    if (!type_doc) {
    	Swal.fire({
    		icon: 'warning',
    		title: 'Oops...',
    		text: 'Silakan pilih Type Document terlebih dahulu!'
    	});
    	return;
    }

    $('#mdl_custmr').val(cust_id);
    $('#mdl_nama_custmr').val(cust_name);
    $('#mdl_type_doc').val(kode_type_doc);
    $('#mdl_type_doc_show').val(type_doc);

    // Kosongkan tabel jika perlu
    delete_data_reff_duedate(user);
    $('#table-doc-duedate tbody tr').remove();
    cari_data_reff_duedate();

    // Tampilkan modal
    $('#modal-add-duedate').modal('show');
}

function toggleAllDate(cb) {
    var disabled = cb.checked;
    $('#filter_from, #filter_to').prop('disabled', disabled)
        .css('background-color', disabled ? '#e9ecef' : '');
}

function cari_data_reff_duedate() {

	$('#table-list-data tbody tr').remove();

		var allDate       = $('#chk_all_date').prop('checked');
		var dt_dari_doc   = allDate ? 'all' : ($('#filter_from').val() || 'all');
		var dt_sampai_doc = allDate ? 'all' : ($('#filter_to').val()   || 'all');

		var id_customer = $('#mdl_custmr').val();
		var doc_type    = $('#mdl_type_doc').val();

		$.ajax({
			url: "cari_data_reff_duedate/" + dt_dari_doc + "/" + dt_sampai_doc + "/" + id_customer + "/" + doc_type + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) { 								
					trHTML += '<tr>';					
					trHTML += '<td style="width: 15%;">' + item.no_invoice + "</td>";
					trHTML += '<td style="width: 10%;">' + item.inv_date + "</td>";
					trHTML += '<td style="width: 10%;">' + item.duedate + "</td>";
					trHTML += '<td style="width: 20%;">' + item.customer + "</td>";	
					trHTML += '<td style="width: 10%;">' + item.curr + "</td>";
					trHTML += '<td style="width: 15%;" data-total="'+item.total+'">' + formatMoney(item.total) + "</td>";

					trHTML += '<td style="width: 15%;"><input type="text" class="form-control amount_duedate" ' + 'data-total="'+item.total+'" ' + 'name="amount_duedate" value="" style="text-align:right; width:150px;" autocomplete="off" readonly></td>';	
					trHTML += '<td style="width: 24%;">' +
					'<textarea class="form-control ket_reverse" id="ket_duedate" name="ket_duedate" rows="2" style="width: 200px; text-align: left" readonly></textarea>' +
					'</td>';

					trHTML += '<td style="width: 6%;">' + '<input type="checkbox" class="cb_duedate" ' + 'data-idcustomer="' + item.id_customer + '" ' + 'onclick="toggleDuedate(this)">' +'</td>';

					trHTML += '</tr>';
				});

				$('#table-list-data').append(trHTML);

			},
			error: function (jqXHR, textStatus, errorThrown) {
				console.error('Error:', jqXHR.responseText);
			}
		});

	}

	function toggleDuedate(checkbox) {

    var row = $(checkbox).closest('tr');
    var textarea = row.find('.ket_reverse');
    var input = row.find('.amount_duedate');

    var total = parseFloat(input.data('total')) || 0;

    if (checkbox.checked) {
        input.prop('readonly', false);

        // isi otomatis total
        input.val(formatMoney(total));

        // Description selalu readonly — isi otomatis dari field Description di atas
        textarea.val($('#mdl_desc_all').val());

    } else {
        textarea.val('');
        input.prop('readonly', true).val('');
    }
}

// Ketik di field Description atas -> otomatis isi Description baris yang dicentang saja (tetap readonly)
$(document).on('input', '#mdl_desc_all', function () {
    var val = $(this).val();
    $('#table-list-data .cb_duedate:checked').each(function () {
        $(this).closest('tr').find('.ket_reverse').val(val);
    });
});


$(document).on('input', '.amount_duedate', function () {

    var input = $(this);
    var val = parseFloat(input.val().replace(/,/g,'')) || 0;
    var total = parseFloat(input.data('total')) || 0;

    if (val > total) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak boleh melebihi total!',
            text: 'Nilai input lebih besar dari total invoice'
        });

        input.val(total); // TANPA format dulu
    }
});


$(document).on('blur', '.amount_duedate', function () {

    var input = $(this);
    var val = parseFloat(input.val().replace(/,/g,'')) || 0;

    input.val(formatMoney(val));
});


$(document).on('focus', '.amount_duedate', function () {
    var val = $(this).val().replace(/,/g,'');
    $(this).val(val);
});

$(document).on('change', '#check_all_duedate', function () {

    var isChecked = $(this).prop('checked');

    $('.cb_duedate').each(function () {
        $(this).prop('checked', isChecked);

        // trigger toggle biar ikut isi amount & enable input
        toggleDuedate(this);
    });

});

$(document).on('change', '.cb_duedate', function () {

    if (!$(this).prop('checked')) {
        $('#check_all_duedate').prop('checked', false);
    } else {
        let total = $('.cb_duedate').length;
        let checked = $('.cb_duedate:checked').length;

        if (total === checked) {
            $('#check_all_duedate').prop('checked', true);
        }
    }

});

function simpan_duedate_temp() {

    return new Promise(resolve => {

        var msg;
        var data = [];
        var errorMsg = [];
        var isValid = true;
        let created_by = $('#user_login_temp').val();

        let now = new Date();
        let created_date = now.getFullYear() + '-' +
                String(now.getMonth() + 1).padStart(2, '0') + '-' +
                String(now.getDate()).padStart(2, '0') + ' ' +
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0');

        $("#table-list-data input.cb_duedate:checked").each(function () {

            var row = $(this).closest("tr");
            let id_customer = $(this).data('idcustomer');

            let no_inv   = row.find('td:eq(0)').text();
            let tgl_inv  = row.find('td:eq(1)').text();
            let duedate  = row.find('td:eq(2)').text();
            let curr     = row.find('td:eq(4)').text();

            let total = row.find('td:eq(5)').data('total') 
                      || row.find('td:eq(5)').text().replace(/,/g,'');

            let amount = (row.find(".amount_duedate").val() || '0').replace(/,/g,'');
            let ket    = row.find(".ket_reverse").val() || '';

            

            // VALIDASI
            if (!amount || amount == 0 || ket.trim() === '') {
                isValid = false;
                errorMsg.push(no_inv);
                return;
            }

            data.push({
                "no_dokumen": no_inv,
                "tgl_dokumen": tgl_inv,
                "duedate": duedate,
                "id_customer": id_customer,
                "curr": curr,
                "total_invoice": total,
                "amount": amount,
                "deskripsi": ket,
                "created_by": created_by,
                "created_date": created_date
            });

        });

        // â— tidak ada yang dipilih
        if (data.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak ada data!',
                text: 'Silakan pilih minimal 1 data'
            });
            resolve({ msg: 'No Data' });
            return;
        }

        // â— validasi gagal
        if (!isValid) {
            Swal.fire({
                icon: 'warning',
                title: 'Data belum lengkap!',
                html: 'Invoice berikut belum isi <b>Amount / Keterangan</b>:<br><br>' +
                      errorMsg.join('<br>')
            });
            resolve({ msg: 'Validation Error' });
            return;
        }

        $.ajax({
            url: "simpan_duedate_temp/",
            type: "POST",
            data: { data_table: data },
            dataType: "JSON",
            success: function (res) {

                if (res.status) {
                    msg = 'Success Input Detail';

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: msg
                    }).then(() => {
                        load_doc_duedate_temp();
                        $('#modal-add-duedate').modal('hide');
                    });

                } else {
                    msg = 'Error Input Detail';
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: msg
                    });
                }

                resolve({ msg: msg });
            },
            error: function () {

                msg = 'Error Input Detail';
                Swal.fire({
                    icon: 'error',
                    title: 'Ajax Error',
                    text: msg
                });

                resolve({ msg: msg });
            }
        });

    });
}



function delete_data_reff_duedate($user){ 

    let user = $user;

    $.ajax({						
        url: "delete_data_reff_duedate/" + user,
			type: "GET",				
			dataType: "JSON",
			success: function (data) {

			if (data.status) //if success close modal and reload ajax table
			{
				msg = 'Success Delete Table Temporary'			     
			} else {
				msg = 'Error Delete Table Temporary'				
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			msg = 'Error Delete Table Temporary' + jqXHR.text			
		}
	});

	}


	function load_doc_duedate_temp(){ 

		$.ajax({		
			url: "load_doc_duedate_temp/",							
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				var trHTML = '';
				$.each(response, function (i, item) {
					trHTML += '<tr>';		
					trHTML += '<td style="width: 15%;">' + item.no_dokumen + "</td>";
					trHTML += '<td style="width: 10%;">' + item.tgl_dokumen + "</td>";
					trHTML += '<td style="width: 20%;">' + item.duedate + "</td>";
					trHTML += '<td style="width: 20%;">' + item.customer + "</td>";
					trHTML += '<td style="width: 10%;">' + item.curr + "</td>";
					trHTML += '<td style="width: 15%;">' + formatMoney(item.amount) + "</td>";
					trHTML += '<td style="width: 30%;">' + item.deskripsi + "</td>";
					trHTML += '<td hidden>' + item.id_customer + "</td>";
					trHTML += '</tr>';

				});
				$('#table-doc-duedate').append(trHTML);
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});  	  	

	}



function simpan_data_duedate() {

    let header = {
        doc_number:    $('#duedate_number').val(),
        duedate_update: $('#duedate_to').val(),
        keterangan:    $('#duedate_deskripsi').val()
    };

    let detail   = [];
    let majuList = []; // invoice yang tanggalnya dimajukan (lebih awal dari sebelumnya)

    let duedate_new = $('#duedate_to').val();

    $('#table-doc-duedate tbody tr').each(function () {
        let row            = $(this).find('td');
        let no_inv         = row.eq(0).text();
        let duedate_before = row.eq(2).text();

        let before = new Date(duedate_before);
        let after  = new Date(duedate_new);

        if (after < before) {
            majuList.push('<b>' + no_inv + '</b> (' + duedate_before + ' &rarr; ' + duedate_new + ')');
        }

        detail.push({
            no_invoice:     no_inv,
            duedate_before: duedate_before,
            curr:           row.eq(4).text(),
            amount:         row.eq(5).text().replace(/,/g, ''),
            keterangan:     row.eq(6).text()
        });
    });

    if (detail.length === 0) {
        Swal.fire('Oops', 'Silakan tambahkan minimal 1 data detail!', 'warning');
        return;
    }

    function _doSave() {
        $.ajax({
            url: 'simpan_data_duedate/',
            method: 'POST',
            data: { header: header, detail: detail },
            dataType: 'json',
            success: function (response) {
                if (response.status === true) {
                    var msg = response.message;
                    if (response.doc_number) msg += '<br><small>No. Dokumen: <b>' + response.doc_number + '</b></small>';
                    Swal.fire({ icon: 'success', title: 'Sukses', html: msg }).then(() => {
                        window.location.href = BASE_URL + 'arnag/list_duedate_update';
                    });
                } else {
                    Swal.fire('Gagal', response.message, 'error');
                }
            },
            error: function (xhr) {
                Swal.fire('Error', 'Terjadi kesalahan saat mengirim data.', 'error');
                console.error('Error:', xhr.responseText);
            }
        });
    }

    if (majuList.length > 0) {
        // Ada tanggal yang dimajukan (dipercepat) — minta konfirmasi khusus
        Swal.fire({
            icon: 'warning',
            title: 'Due Date Dimajukan!',
            html: 'Due date berikut akan dipercepat ke tanggal lebih awal:<br><br>' +
                  majuList.join('<br>') +
                  '<br><br><b>Yakin ingin melanjutkan?</b>',
            showCancelButton: true,
            confirmButtonColor: '#e67e22',
            confirmButtonText: 'Ya, tetap simpan',
            cancelButtonText: 'Batal'
        }).then(function (res) {
            if (res.isConfirmed) _doSave();
        });
        return;
    }

    // Tidak ada yang dimajukan — konfirmasi biasa
    Swal.fire({
        title: 'Simpan Data?',
        text: 'Pastikan semua data sudah benar.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan!',
        cancelButtonText: 'Batal'
    }).then(function (result) {
        if (result.isConfirmed) _doSave();
    });
}




$(document).ready(function () {

    // load pertama kali TANPA FILTER
    cari_list_duedate_update();

});

function cari_list_duedate_update() {

    let dari = $('#filter_from').val() || 'all';
    let sampai = $('#filter_to').val() || 'all';

    $('#table-list-duedate-update').DataTable({
        destroy: true,
        processing: true,
        serverSide: false,
        ajax: {
            url: "cari_list_duedate_update/" + dari + "/" + sampai,
            type: "GET",
            dataSrc: ''
        },
        columns: [
    { data: 'doc_number', className: 'text-center' },
    { data: 'duedate_update', className: 'text-center' },
    { data: 'keterangan' },
    {
        data: 'status',
        className: 'text-center',
        render: function (data) {
            if (data === 'POST') {
                return '<span class="badge badge-success">POST</span>';
            } else {
                return '<span class="badge badge-secondary">' + data + '</span>';
            }
        }
    },
    { data: 'user_create' },
    {
        data: null,
        className: 'text-center',
        render: function (data, type, row) {

            let btnDetail = `
                <button class="btn btn-info btn-sm"
                    onclick="cari_detail_duedate_update(${row.id})">
                    <i class="fas fa-eye"></i> Detail
                </button>
            `;

            let btnCancel = '';

            if (row.status === 'POST') {
                btnCancel = `
                    <button class="btn btn-danger btn-sm"
                        onclick="cancel_duedate_update('${row.id}','${row.doc_number}','${row.status}')">
                        <i class="fas fa-trash-alt"></i> Cancel
                    </button>
                `;
            }

            return btnDetail + ' ' + btnCancel;
        }
    }
]
,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true
    });
}


function cari_detail_duedate_update(id) { 

		$('#table-duedate-detail tbody tr').remove();		
		$('#modal-duedate-detail').modal('show');
		console.log(id)
		$.ajax({		
			url: "cari_detail_duedate_update/" + id + "/",					
			type: "GET",
			dataType: "JSON",
			success: function (response) {
				console.log(response);
				var trHTML = '';
				$.each(response, function (i, item) { 			
					trHTML += '<tr>';										
					trHTML += '<td>' + item.no_invoice + "</td>";
					trHTML += '<td>' + item.sj_date + "</td>";	
					trHTML += '<td>' + item.duedate_update + "</td>";
					trHTML += '<td>' + item.customer + "</td>";	
					trHTML += '<td>' + item.curr + "</td>";		
					trHTML += '<td align="right">' + formatMoney(item.amount)+ "</td>";	
					trHTML += '<td>' + item.keterangan + "</td>";	
					trHTML += '<td>' + item.status + "</td>";				
					trHTML += '</tr>';
                //
                $('#inv_number_list').val(item.doc_number)
				//				
			});

				$('#table-duedate-detail').append(trHTML);

			// cari_inv_pot(id_inv);						

		},
		error: function (jqXHR, textStatus, errorThrown) {
			alert('Error get data from ajax');
		}
	});	

	}


	function cancel_duedate_update(id, doc_number, status) {

    Swal.fire({
        title: 'Cancel Document?',
        html: `
            <b>Doc Number:</b> ${doc_number}
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Cancel!',
        cancelButtonText: 'No'
    }).then((result) => {

        if (result.isConfirmed) {

            Swal.fire({
                title: 'Processing...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "cancel_duedate_update",
                type: "POST",
                dataType: "JSON",
                data: {
                    id: id,
                    doc_number: doc_number
                },
                success: function (res) {

                    Swal.close();

                    if (res.status === 'success') {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: res.message
                        });

                        // reload table
                        $('#table-list-duedate-update').DataTable().ajax.reload(null, false);

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: res.message
                        });

                    }
                },
                error: function () {

                    Swal.close();

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Server error!'
                    });

                }
            });

        }

    });
}







// Tombol Back di samping Save - kembali ke daftar Alokasi tanpa menyimpan.
function alo_kembali() {
	var tujuan = alo_tujuan_daftar();
	if (tujuan) { window.location.href = tujuan; }
}


/* ===================== Modal detail Alokasi =====================
   Dipakai layar daftar Alokasi: nomornya diklik, lalu seluruh isinya
   diambil sekali lewat arnag/alokasi_detail_json - kepala, baris yang
   dilunasi, dan jurnalnya. */

// Angka dengan pemisah ribuan & dua desimal. Yang bukan angka jadi 0.00.
function alo_d_angka(v) {
	var n = parseFloat(String(v === undefined || v === null ? '' : v).replace(/,/g, ''));
	if (isNaN(n)) { n = 0; }
	return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Teks yang kosong (termasuk tanggal nol dari MySQL) ditulis strip.
function alo_d_teks(v) {
	var s = String(v === undefined || v === null ? '' : v).trim();
	return (s === '' || s === '0000-00-00') ? '-' : s;
}

// Isi dari server tidak pernah dimasukkan sebagai HTML.
function alo_d_aman(v) {
	return $('<div>').text(alo_d_teks(v)).html();
}

// Sel angka; yang nol ditulis redup supaya sisi yang terisi langsung terbaca.
function alo_d_sel_angka(v) {
	var n = parseFloat(String(v === undefined || v === null ? '' : v).replace(/,/g, ''));
	if (isNaN(n)) { n = 0; }
	return '<td' + (n === 0 ? ' class="alo-d-nol"' : '') + '>' + alo_d_angka(n) + '</td>';
}

function alo_detail_gagal(pesan) {
	$('#alo-d-loader').prop('hidden', true);
	$('#alo-d-isi').prop('hidden', true);
	$('#alo-d-gagal').prop('hidden', false).text(pesan);
}

// Nomor alokasi diklik di daftar.
function alo_detail_buka(id) {
	var kotak = $('#modal-alo-detail');
	if (!kotak.length) { return; }
	$('#alo-d-loader').prop('hidden', false);
	$('#alo-d-isi').prop('hidden', true);
	$('#alo-d-gagal').prop('hidden', true);
	$('#alo-d-nomor').text('Allocation');
	$('#alo-d-status').prop('hidden', true);
	kotak.modal('show');

	return $.ajax({
		url: 'alokasi_detail_json/' + id,
		type: 'GET',
		dataType: 'JSON'
	}).done(function (j) {
		if (!j || !j.status) {
			alo_detail_gagal((j && j.message) || 'The allocation could not be loaded.');
			return;
		}
		alo_detail_isi(j);
	}).fail(function () {
		alo_detail_gagal('The allocation could not be loaded. Please try again.');
	});
}

function alo_detail_isi(j) {
	var k = (j && j.kepala) || {};

	$('#alo-d-nomor').text(alo_d_teks(k.no_alk));
	var st = alo_d_teks(k.status);
	var stAtas = st.toUpperCase();
	$('#alo-d-status').prop('hidden', st === '-').text(st)
		.toggleClass('is-post', stAtas === 'POST')
		.toggleClass('is-batal', stAtas === 'CANCEL' || stAtas === 'CANCELED');
	$('#alo-d-customer').text(alo_d_teks(k.customer));
	$('#alo-d-doc').text('Doc Number ' + alo_d_teks(k.doc_number));
	$('#alo-d-amount').text(alo_d_teks(k.curr) + ' ' + alo_d_angka(k.amount));
	$('#alo-d-eqv').text('Equivalent IDR ' + alo_d_angka(k.eqp_idr));
	$('#alo-d-tanggal').text(alo_d_teks(k.tgl_alk));
	$('#alo-d-bank').text(alo_d_teks(k.bank));
	$('#alo-d-account').text(alo_d_teks(k.account));
	$('#alo-d-curr').text(alo_d_teks(k.curr) + ' / ' + alo_d_angka(k.rate));
	$('#alo-d-dialokasikan').text(alo_d_angka(k.dialokasikan));

	// Sisa nol = uang banknya terpakai habis; itu keadaan yang diharapkan,
	// jadi warnanya beda dari sisa yang masih menggantung.
	var sisa = parseFloat(k.sisa);
	if (isNaN(sisa)) { sisa = 0; }
	var lunas = Math.abs(sisa) < 0.005;
	$('#alo-d-sisa').text(alo_d_angka(sisa))
		.toggleClass('is-sisa', !lunas)
		.toggleClass('is-lunas', lunas);
	$('#alo-d-dibuat').text(alo_d_teks(k.dibuat_oleh)
		+ (k.dibuat_tanggal ? ' \u00b7 ' + k.dibuat_tanggal : ''));

	// ---- tagihan yang dilunasi ----
	var baris = (j && j.baris) || [];
	$('#alo-d-jml-baris').text(baris.length);
	var isi = '';
	$.each(baris, function (i, b) {
		isi += '<tr>';
		isi += '<td>' + alo_d_aman(b.coa) + ' ' + alo_d_aman(b.nama_coa) + '</td>';
		isi += '<td>' + alo_d_aman(b.nama_cc) + '</td>';
		isi += '<td>' + alo_d_aman(b.no_ref) + '</td>';
		isi += '<td>' + alo_d_aman(b.ref_date) + '</td>';
		isi += '<td>' + alo_d_aman(b.due_date) + '</td>';
		isi += alo_d_sel_angka(b.total);
		isi += alo_d_sel_angka(b.eqp_idr);
		isi += alo_d_sel_angka(b.amount);
		isi += alo_d_sel_angka(b.sisa);
		isi += '<td>' + alo_d_aman(b.keterangan) + '</td>';
		isi += '<td>' + alo_d_aman(b.profit_center) + '</td>';
		isi += '</tr>';
	});
	if (!baris.length) {
		isi = '<tr><td colspan="11"><div class="alo-d-kosong">No allocation lines.</div></td></tr>';
	}
	$('#table-alo-detail tbody').html(isi);

	// ---- jurnalnya ----
	var jurnal = (j && j.jurnal) || [];
	var isiJ = '';
	var debitIdr = 0;
	var kreditIdr = 0;
	$.each(jurnal, function (i, r) {
		debitIdr += parseFloat(r.debit_idr) || 0;
		kreditIdr += parseFloat(r.credit_idr) || 0;
		isiJ += '<tr>';
		isiJ += '<td>' + alo_d_aman(r.no_coa) + '</td>';
		isiJ += '<td>' + alo_d_aman(r.nama_coa) + '</td>';
		isiJ += '<td>' + alo_d_aman(r.no_costcenter) + '</td>';
		isiJ += '<td>' + alo_d_aman(r.reff_doc) + '</td>';
		// Mata uang & kursnya ikut - jurnal mata uang asing tidak bisa dibaca
		// tanpa tahu kurs yang dipakai waktu itu.
		isiJ += '<td>' + alo_d_aman(r.curr) + '</td>';
		isiJ += alo_d_sel_angka(r.rate);
		isiJ += alo_d_sel_angka(r.debit);
		isiJ += alo_d_sel_angka(r.credit);
		isiJ += alo_d_sel_angka(r.debit_idr);
		isiJ += alo_d_sel_angka(r.credit_idr);
		isiJ += '</tr>';
	});
	if (!jurnal.length) {
		isiJ = '<tr><td colspan="10"><div class="alo-d-kosong">No journal for this allocation.</div></td></tr>';
	}
	$('#table-alo-jurnal tbody').html(isiJ);
	$('#alo-d-j-debit').text(alo_d_angka(j.jurnal_debit));
	$('#alo-d-j-kredit').text(alo_d_angka(j.jurnal_kredit));
	$('#alo-d-j-debit-idr').text(alo_d_angka(debitIdr));
	$('#alo-d-j-kredit-idr').text(alo_d_angka(kreditIdr));

	// Jurnal yang tidak seimbang harus kelihatan tanpa dihitung sendiri.
	var lencana = $('#alo-d-imbang');
	if (!jurnal.length) {
		lencana.prop('hidden', true);
	} else {
		lencana.prop('hidden', false)
			.text(j.jurnal_imbang ? 'Balanced' : 'Not balanced')
			// Kelas warnanya ikut yang sudah ada di skin DN.
			.toggleClass('is-second', !!j.jurnal_imbang)
			.toggleClass('is-batal', !j.jurnal_imbang);
	}

	$('#alo-d-cetak').off('click.alod').on('click.alod', function () {
		if (j.cetak_url) { window.open(j.cetak_url, '_blank'); }
	});

	$('#alo-d-loader').prop('hidden', true);
	$('#alo-d-gagal').prop('hidden', true);
	$('#alo-d-isi').prop('hidden', false);
}

/* ===================== Daftar Alokasi (arnag/alokasi_ar) =====================
   Tampilannya mengikuti List Invoice: DataTables dengan kotak Search sendiri,
   pilihan jumlah baris, dan loader selagi datanya diambil.

   Fungsi lama cari_alokasi() sengaja tidak diutak-atik - layar Reverse Alokasi
   masih memakainya untuk mengisi tabelnya sendiri. */

var ALO_LIST_DT = null;
var ALO_LIST_DATA = [];
var ALO_LIST_HALAMAN = -1;
var ALO_LIST_KUNCI = 'alo_list_filter';

function alo_list_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

// Sel yang boleh kosong diisi garis redup, supaya kolomnya tidak melompong.
function alo_list_isi(v) {
	var s = String(v === null || v === undefined ? '' : v).trim();
	return (s === '' || s === '-') ? '<span class="alo-kosong">-</span>' : alo_list_teks(s);
}

// Nomor alokasi = pintu ke detailnya.
function alo_list_nomor(item) {
	return '<span class="dn-no-link" role="button" tabindex="0" title="Show detail" onclick="alo_detail_buka('
		+ alo_list_teks(item.id) + ')">' + alo_list_teks(item.no_alk) + '</span>';
}

// Nama pembuatnya di atas, tanggalnya di bawah.
function alo_list_dibuat(item) {
	var nama = String(item.nama || '').trim();
	var tgl = String(item.tanggal_input || '').trim();
	if (!nama && !tgl) { return '<span class="alo-kosong">-</span>'; }
	return '<span class="alo-dibuat"><b>' + alo_list_teks(nama || '-') + '</b>'
		+ (tgl ? '<small>' + alo_list_teks(tgl) + '</small>' : '') + '</span>';
}

function alo_list_status(status) {
	var s = String(status || '').trim();
	if (!s) { return '<span class="alo-kosong">-</span>'; }
	var atas = s.toUpperCase();
	var kelas = 'dn-badge';
	if (atas === 'POST') { kelas += ' is-post'; }
	else if (atas === 'CANCEL' || atas === 'CANCELED') { kelas += ' is-batal'; }
	return '<span class="' + kelas + '">' + alo_list_teks(s) + '</span>';
}

function alo_list_aksi(item) {
	var id = alo_list_teks(item.id);
	var no = alo_list_teks(item.no_alk).replace(/'/g, '');
	var tombol = '<button type="button" class="btn btn-sm btn-primary" onclick="print_alokasi(' + id + ')">'
		+ '<i class="fa fa-print"></i> Print</button>';
	// Yang sudah dibatalkan tidak perlu tombol Cancel lagi.
	if (String(item.status || '').toUpperCase() !== 'CANCEL') {
		tombol += ' <button type="button" class="btn btn-sm btn-danger" onclick="cancel_alokasi(\'' + id + '\',\'' + no + '\')">'
			+ '<i class="fas fa-trash-alt"></i> Cancel</button>';
	}
	return tombol;
}

function alo_list_loading(tampil) {
	$('#alo-list-area').toggleClass('is-muat-ulang',
		!!tampil && !!ALO_LIST_DT && ALO_LIST_DT.rows().count() > 0);
	$('#alo-list-loader').toggleClass('show', !!tampil);
}

function alo_list_dt() {
	if (ALO_LIST_DT) { return ALO_LIST_DT; }

	// Nomor alokasinya juga bisa dibuka lewat papan ketik.
	$('#alo-list-area').off('keydown.alolist').on('keydown.alolist', '.dn-no-link', function (e) {
		if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
	});

	ALO_LIST_DT = $('#table-alokasi').DataTable({
		scrollX: true,
		autoWidth: false,
		// Kotak pencarian, urutan, jumlah baris & halaman diingat selama tab
		// browsernya masih terbuka, jadi kembali dari Create Alokasi tampilannya
		// sama seperti tadi.
		stateSave: true,
		stateDuration: -1,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		order: [[1, 'desc']],
		columnDefs: [
			// Sel nomor berisi tautan; yang dipakai mengurutkan & mencari cuma
			// nomornya.
			{
				targets: 0,
				render: function (data, type) {
					if (type === 'display' || type === 'export') { return data; }
					return $('<div>').html(data).text() || data;
				}
			},
			{ targets: [3, 4, 5], type: 'html' },
			{ targets: 6, className: 'dn-tengah' },
			// Angkanya sudah diberi pemisah ribuan oleh server - 'num-fmt' supaya
			// urutannya tetap urut angka, bukan urut huruf.
			{ targets: [7, 8, 9], className: 'dn-angka', type: 'num-fmt' },
			{
				targets: 10,
				render: function (data, type) {
					if (type === 'display' || type === 'export') { return data; }
					return $('<div>').html(data).text() || data;
				}
			},
			{ targets: 11, type: 'html', className: 'dn-tengah' },
			{ targets: 12, orderable: false, searchable: false }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No allocation matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-hand-holding-usd"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet - set the filter above, then click Search.</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	// Saringan Status bekerja di layar ini saja - datanya sudah ada.
	$('#status').off('change.alolist').on('change.alolist', alo_list_saring_status);

	if (ALO_LIST_DATA.length) { ALO_LIST_DT.rows.add(ALO_LIST_DATA).draw(); }
	ALO_LIST_DT.columns.adjust();

	// Lebar kolomnya dihitung ulang sesudah halaman benar-benar selesai
	// dipasang (sidebar, font) dan setiap kali layarnya diubah ukurannya.
	$(window).off('resize.alolist').on('resize.alolist', function () {
		if (ALO_LIST_DT) { ALO_LIST_DT.columns.adjust(); }
	});
	$(window).off('load.alolist').on('load.alolist', function () {
		if (ALO_LIST_DT) { ALO_LIST_DT.columns.adjust(); }
	});
	setTimeout(function () { if (ALO_LIST_DT) { ALO_LIST_DT.columns.adjust(); } }, 300);

	return ALO_LIST_DT;
}

function alo_list_saring_status() {
	if (!ALO_LIST_DT) { return; }
	var v = $('#status').val();
	// Dicocokkan utuh, supaya POST tidak ikut menarik baris lain yang
	// kebetulan memuat kata itu.
	ALO_LIST_DT.column(11).search(
		(!v || v === 'all_status') ? '' : '^' + v + '$', true, false).draw();
}

function alo_list_simpan_filter() {
	try {
		sessionStorage.setItem(ALO_LIST_KUNCI, JSON.stringify({
			customer: $('#customer').val(),
			status: $('#status').val(),
			from: $('#filter_from').val(),
			to: $('#filter_to').val()
		}));
	} catch (e) { /* penyimpanan browser dimatikan - biarkan saja */ }
}

function alo_list_baca_filter() {
	try {
		var isi = sessionStorage.getItem(ALO_LIST_KUNCI);
		return isi ? JSON.parse(isi) : null;
	} catch (e) { return null; }
}

// Dipanggil sekali waktu halaman dibuka: filter terakhir dipakai lagi, lalu
// daftarnya langsung diambil - jadi tidak perlu mengisi filter & menekan
// Search lagi sesudah kembali dari layar Create.
function alo_list_pulihkan() {
	var f = alo_list_baca_filter();
	if (!f) { return; }

	if (f.from) { $('#filter_from').val(f.from); }
	if (f.to) { $('#filter_to').val(f.to); }
	if (f.customer) { $('#customer').val(f.customer).trigger('change'); }
	if (f.status) { $('#status').val(f.status).trigger('change'); }

	var st = ALO_LIST_DT ? ALO_LIST_DT.state.loaded() : null;
	var panjang = ALO_LIST_DT ? ALO_LIST_DT.page.len() : 0;
	ALO_LIST_HALAMAN = (st && st.start && panjang > 0) ? Math.floor(st.start / panjang) : -1;

	alo_list_cari();
}

function alo_list_cari() {
	var from = $('#filter_from').val();
	var to = $('#filter_to').val();
	var customer = $('#customer').val();

	alo_list_dt();
	alo_list_simpan_filter();
	alo_list_loading(true);

	return $.ajax({
		url: 'cari_alokasi/' + from + '/' + to + '/' + customer + '/',
		type: 'GET',
		dataType: 'JSON'
	}).done(function (response) {
		var baris = [];
		$.each(response || [], function (i, item) {
			baris.push([
				alo_list_nomor(item),
				alo_list_teks(item.tgl_alk),
				alo_list_teks(item.supplier),
				alo_list_isi(item.doc_number),
				alo_list_isi(item.bank),
				alo_list_isi(item.account),
				alo_list_teks(item.curr),
				alo_list_teks(item.rate),
				alo_list_teks(item.amount),
				alo_list_teks(item.eqp_idr),
				alo_list_dibuat(item),
				alo_list_status(item.status),
				alo_list_aksi(item)
			]);
		});
		ALO_LIST_DATA = baris;

		ALO_LIST_DT.clear();
		if (baris.length) { ALO_LIST_DT.rows.add(baris); }
		ALO_LIST_DT.draw();
		// Halaman yang tadi dibuka dipulihkan setelah datanya masuk.
		if (ALO_LIST_HALAMAN > 0) { ALO_LIST_DT.page(ALO_LIST_HALAMAN).draw('page'); }
		ALO_LIST_HALAMAN = -1;
		alo_list_saring_status();
		ALO_LIST_DT.columns.adjust();
	}).fail(function () {
		nag_pesan('The allocation list could not be loaded. Please try again.', 'Load failed', 'error');
	}).always(function () {
		alo_list_loading(false);
	});
}

/* ===================== Report Mutasi Invoice DP & CBD =====================
   Sumbernya PI yang sekarang, potongannya dari alokasi - semuanya dihitung di
   SQL (arnag/mutasi_pi_json), jadi di sini tinggal memajang. Versi lamanya
   menghitung saldo awal & penambahan sendiri di browser dari dua angka
   pembayaran; itu yang dulu bikin angkanya sulit dicocokkan dengan alokasi. */

var MPI_DT = null;
var MPI_DATA = [];

function mpi_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

function mpi_angka(v) {
	var n = parseFloat(String(v === null || v === undefined ? '' : v).replace(/,/g, ''));
	if (isNaN(n)) { n = 0; }
	return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Nol ditulis sama saja dengan angka lain - dibuat redup malah lebih susah
// dibaca waktu satu kolom isinya nol semua.
function mpi_sel_angka(v) {
	return mpi_angka(v);
}

function mpi_tipe(v) {
	var s = String(v || '').trim();
	if (!s) { return '-'; }
	return '<span class="dn-badge mpi-tipe">' + mpi_teks(s) + '</span>';
}

function mpi_loading(tampil) {
	$('#mpi-list-area').toggleClass('is-muat-ulang', !!tampil && !!MPI_DT && MPI_DT.rows().count() > 0);
	$('#mpi-list-loader').toggleClass('show', !!tampil);
}

function mpi_dt() {
	if (MPI_DT) { return MPI_DT; }

	MPI_DT = $('#table-mutasi-pi').DataTable({
		scrollX: true,
		autoWidth: false,
		stateSave: true,
		stateDuration: -1,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		order: [[1, 'asc'], [0, 'asc']],
		columnDefs: [
			{ targets: 2, type: 'html', className: 'dn-tengah' },
			// Angkanya sudah berpemisah ribuan - 'num-fmt' supaya urutannya
			// tetap urut angka, bukan urut huruf.
			{ targets: [5, 6, 7, 8], className: 'dn-angka', type: 'num-fmt' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No invoice matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-chart-line"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet - set the period above, then click Search.</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	// Angka Deduction dibuka lewat satu pemasangan di wadahnya - barisnya
	// digambar ulang tiap pencarian, jadi tidak dipasang per baris.
	$('#mpi-list-area').off('click.mpided').on('click.mpided', '.mpi-ded-link', function () {
		mpi_deduction_buka($(this).data('pi'));
	});
	$('#mpi-list-area').off('keydown.mpided').on('keydown.mpided', '.mpi-ded-link', function (e) {
		if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
	});

	$(window).off('resize.mpi').on('resize.mpi', function () {
		if (MPI_DT) { MPI_DT.columns.adjust(); }
		mpi_luruskan_total();
	});
	$(window).off('load.mpi').on('load.mpi', function () {
		if (MPI_DT) { MPI_DT.columns.adjust(); }
	});
	setTimeout(function () { if (MPI_DT) { MPI_DT.columns.adjust(); } }, 300);

	MPI_DT.columns.adjust();
	return MPI_DT;
}

// Lebar sel baris jumlah disalin dari kolom kepalanya - lihat penjelasan di
// atas mpi_gambar_total(). Tanpa ini angkanya meleset dari kolomnya.
function mpi_luruskan_total() {
	var kepala = $('#mpi-list-area .dataTables_scrollHead thead th');
	var baris = $('#mpi-total tr');
	if (!kepala.length || !baris.length) { return; }

	// Tabel kakinya dibuat selebar tabel kepalanya dulu, baru tiap selnya.
	var tabelKepala = $('#mpi-list-area .dataTables_scrollHead table').first();
	var tabelKaki = $('#mpi-total').closest('table');
	if (tabelKepala.length && tabelKaki.length) {
		tabelKaki.css({ width: tabelKepala.outerWidth() + 'px', tableLayout: 'fixed' });
	}

	baris.each(function () {
		$(this).children('td').each(function (i) {
			if (i >= kepala.length) { return; }
			var lebar = kepala.eq(i).outerWidth();
			$(this).css({
				boxSizing: 'border-box',
				width: lebar + 'px',
				minWidth: lebar + 'px',
				maxWidth: lebar + 'px'
			});
		});
	});
}

// Jumlah per mata uang, dipasang di kaki tabelnya. Angkanya dihitung server
// dari baris yang sama dengan isi tabelnya, jadi tidak mungkin berbeda.
//
// Mata uangnya tidak lagi jadi kolom sendiri, jadi disebut di baris ini -
// satu baris untuk tiap mata uang.
function mpi_gambar_total(total) {
	if (!MPI_DT) { return; }

	// Selnya mengikuti kolom yang sedang terlihat, jadi tetap lurus dengan
	// kolom di atasnya kalau suatu saat ada kolom yang disembunyikan.
	var tampak = [];
	MPI_DT.columns().every(function (kol) {
		if (this.visible()) { tampak.push(kol); }
	});

	var nilai = { 5: 'beginning', 6: 'addition', 7: 'deduction', 8: 'ending' };

	var isi = '';
	$.each(total || [], function (i, t) {
		isi += '<tr>';
		$.each(tampak, function (k, kol) {
			if (kol === 0) {
				isi += '<td><span class="mpi-total-label">Total ' + mpi_teks(t.curr) + '</span></td>';
			} else if (nilai[kol]) {
				isi += '<td class="dn-angka">' + mpi_angka(t[nilai[kol]]) + '</td>';
			} else {
				isi += '<td></td>';
			}
		});
		isi += '</tr>';
	});
	$('#mpi-total').html(isi);
	mpi_luruskan_total();
}

function mpi_cari() {
	var dari = $('#filter_from').val();
	var sampai = $('#filter_to').val();
	var customer = $('#customer').val();

	mpi_dt();
	mpi_loading(true);

	return $.ajax({
		url: 'mutasi_pi_json/' + dari + '/' + sampai + '/' + customer,
		type: 'GET',
		dataType: 'JSON'
	}).done(function (j) {
		if (!j || !j.status) {
			nag_pesan((j && j.message) || 'The report could not be loaded.', 'Load failed', 'error');
			return;
		}
		var baris = [];
		$.each(j.baris || [], function (i, b) {
			baris.push([
				mpi_teks(b.no_invoice),
				mpi_teks(b.inv_date),
				mpi_tipe(b.type_pi),
				mpi_teks(b.customer),
				mpi_teks(b.billed_to),
				mpi_sel_angka(b.beginning),
				mpi_sel_angka(b.addition),
				mpi_sel_deduction(b),
				mpi_sel_angka(b.ending)
			]);
		});
		MPI_DATA = baris;

		MPI_DT.clear();
		if (baris.length) { MPI_DT.rows.add(baris); }
		MPI_DT.draw();
		// Baris jumlahnya diisi DULU, baru lebar kolomnya dihitung ulang -
		// kaki tabelnya tabel tersendiri, jadi kalau diisi sesudah hitungan
		// itu angkanya meleset dari kolomnya.
		mpi_gambar_total(j.total);
		MPI_DT.columns.adjust();
		// Hitung ulang kolom bisa menggeser lebarnya lagi - diluruskan sekali
		// lagi sesudahnya.
		mpi_luruskan_total();
	}).fail(function () {
		nag_pesan('The report could not be loaded. Please try again.', 'Load failed', 'error');
	}).always(function () {
		mpi_loading(false);
	});
}

function mpi_export() {
	var dari = $('#filter_from').val();
	var sampai = $('#filter_to').val();
	var customer = $('#customer').val();
	window.open('export_mutasi_pi/' + dari + '/' + sampai + '/' + customer, '_blank');
}

/* ---- Rincian Deduction ----
   Angka Deduction di laporan adalah jumlah yang dialokasikan ke PI itu di
   dalam periode. Di balik angkanya ada daftar alokasinya - dari nomor bank
   masuk atau memorial jurnal yang mana. */

// Nomor PI memuat garis miring; dipakai di alamat, jadi tiap ruasnya
// dikodekan sendiri supaya garis miringnya tetap jadi pemisah ruas.
function mpi_ruas_url(teks) {
	return String(teks === null || teks === undefined ? '' : teks)
		.split('/').map(encodeURIComponent).join('/');
}

function mpi_sel_deduction(b) {
	var n = parseFloat(String(b.deduction === null || b.deduction === undefined ? '' : b.deduction)
		.replace(/,/g, ''));
	if (isNaN(n)) { n = 0; }
	var angka = mpi_angka(n);
	// Yang nol tidak perlu dibuka - tidak ada alokasinya.
	if (n === 0) { return angka; }
	return '<span class="mpi-ded-link" role="button" tabindex="0" title="Show allocations"'
		+ ' data-pi="' + mpi_teks(b.no_invoice) + '">' + angka + '</span>';
}

function mpi_deduction_buka(noPi) {
	var kotak = $('#modal-mpi-ded');
	if (!kotak.length) { return; }

	var dari = $('#filter_from').val();
	var sampai = $('#filter_to').val();

	$('#mpi-ded-judul').text(noPi);
	$('#mpi-ded-no').text(noPi);
	$('#mpi-ded-periode').text(dari + ' s/d ' + sampai);
	$('#mpi-ded-total').text('0.00');
	$('#table-mpi-ded tbody').html('<tr><td colspan="8"><div class="mpi-ded-kosong">Loading...</div></td></tr>');
	$('#mpi-ded-kaki').empty();
	kotak.modal('show');

	return $.ajax({
		url: 'mutasi_pi_deduction_json/' + mpi_ruas_url(noPi) + '/' + dari + '/' + sampai,
		type: 'GET',
		dataType: 'JSON'
	}).done(function (j) {
		if (!j || !j.status) {
			$('#table-mpi-ded tbody').html('<tr><td colspan="8"><div class="mpi-ded-kosong">'
				+ mpi_teks((j && j.message) || 'The allocations could not be loaded.')
				+ '</div></td></tr>');
			return;
		}
		mpi_deduction_isi(j);
	}).fail(function () {
		$('#table-mpi-ded tbody').html('<tr><td colspan="8"><div class="mpi-ded-kosong">'
			+ 'The allocations could not be loaded. Please try again.</div></td></tr>');
	});
}

function mpi_deduction_isi(j) {
	var baris = (j && j.baris) || [];
	var isi = '';
	$.each(baris, function (i, r) {
		var sumber = String(r.sumber || '').toUpperCase();
		var kelas = sumber === 'BANK' ? 'mpi-sumber-bank'
			: (sumber === 'MEMORIAL' ? 'mpi-sumber-memorial' : '');
		isi += '<tr>';
		isi += '<td>' + mpi_teks(r.no_alokasi) + '</td>';
		isi += '<td>' + mpi_teks(r.tgl_alokasi) + '</td>';
		isi += '<td>' + (kelas
			? '<span class="dn-badge ' + kelas + '">' + mpi_teks(r.sumber) + '</span>'
			: mpi_teks(r.sumber)) + '</td>';
		isi += '<td>' + mpi_teks(r.doc_number) + '</td>';
		isi += '<td>' + mpi_teks(r.bank) + '</td>';
		isi += '<td>' + mpi_teks(r.account) + '</td>';
		isi += '<td>' + mpi_teks(r.curr) + '</td>';
		isi += '<td>' + mpi_angka(r.amount) + '</td>';
		isi += '</tr>';
	});
	if (!baris.length) {
		isi = '<tr><td colspan="8"><div class="mpi-ded-kosong">'
			+ 'No allocation in this period.</div></td></tr>';
	}
	$('#table-mpi-ded tbody').html(isi);

	$('#mpi-ded-total').text(mpi_angka(j.total));
	$('#mpi-ded-kaki').html(baris.length
		? '<tr><td colspan="7">Total</td><td>' + mpi_angka(j.total) + '</td></tr>'
		: '');
}

/* ========================== Unearned Revenue ================================
   Satu baris = satu uang muka (per COA, per dokumen, per customer). Angkanya
   dibaca dari buku besar lewat arnag/subledger_uang_muka_json, jadi di sini
   tinggal memajang. */

var UM_DT = null;

function um_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

function um_isi(v) {
	var s = String(v === null || v === undefined ? '' : v).trim();
	return s === '' ? '-' : um_teks(s);
}

function um_angka(v) {
	var n = parseFloat(String(v === null || v === undefined ? '' : v).replace(/,/g, ''));
	if (isNaN(n)) { n = 0; }
	return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function um_loading(tampil) {
	$('#um-list-area').toggleClass('is-muat-ulang', !!tampil && !!UM_DT && UM_DT.rows().count() > 0);
	$('#um-list-loader').toggleClass('show', !!tampil);
}

function um_dt() {
	if (UM_DT) { return UM_DT; }

	// Peta kolomnya (0-based):
	//   0 Coa Number  1 Coa Name  2 Profit Center  3 PI No  4 PI Date
	//   5 BM No  6 BM Date  7 Allocation No  8 Allocation Date
	//   9 Customer Name  10 Payer  11 Currency
	//   12-13 Beginning  14-15 Addition
	//   16-18 Deduction Invoice  19-21 Deduction Memorial
	//   22-23 Ending  24-30 Aging
	UM_DT = $('#table-uang-muka').DataTable({
		scrollX: true,
		autoWidth: false,
		stateSave: true,
		stateDuration: -1,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		order: [[0, 'asc'], [3, 'asc']],
		// TIAP KOLOM HANYA DISEBUT SEKALI di sini: columnDefs yang belakangan
		// MENIMPA className sebelumnya, bukan menambahkannya. Dulu definisi
		// kolom angka ditaruh terakhir dan menargetkan kolom yang sama dengan
		// definisi warna - akibatnya warna kelompok hilang di semua kolom
		// angka. Jadi warna, perataan & format angkanya ditulis sekaligus.
		//
		// 'num-fmt' dipakai karena angkanya berpemisah ribuan; tanpa itu
		// urutannya jadi urut huruf, bukan urut angka.
		columnDefs: [
			{ targets: 2, className: 'dn-tengah' },
			{ targets: 11, className: 'dn-tengah g-beg' },
			{ targets: [12, 13], className: 'dn-angka g-beg', type: 'num-fmt' },
			{ targets: [14, 15], className: 'dn-angka g-add', type: 'num-fmt' },
			{ targets: 16, className: 'g-dedi' },
			{ targets: [17, 18], className: 'dn-angka g-dedi', type: 'num-fmt' },
			{ targets: 19, className: 'g-dedm' },
			{ targets: [20, 21], className: 'dn-angka g-dedm', type: 'num-fmt' },
			{ targets: [22, 23], className: 'dn-angka g-end', type: 'num-fmt' },
			{ targets: [24, 25, 26, 27, 28, 29, 30], className: 'dn-angka g-age', type: 'num-fmt' }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No advance matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-wallet"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet - set the filter above, then click Search.</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	$(window).off('resize.um').on('resize.um', function () {
		if (UM_DT) { UM_DT.columns.adjust(); }
		um_luruskan_total();
	});
	$(window).off('load.um').on('load.um', function () {
		if (UM_DT) { UM_DT.columns.adjust(); }
	});
	setTimeout(function () { if (UM_DT) { UM_DT.columns.adjust(); } }, 300);

	UM_DT.columns.adjust();
	return UM_DT;
}

// Lebar sel baris jumlah disalin dari kolom kepalanya - kaki tabelnya tabel
// tersendiri waktu scrollX menyala, jadi tanpa ini angkanya meleset.
function um_luruskan_total() {
	// Sel kepala TIAP KOLOM - bukan baris kepala terakhir. Sepuluh kolom
	// keterangan di depan memakai rowspan, jadi barisnya tidak sama panjang
	// dengan jumlah kolomnya.
	var kepala = [];
	if (UM_DT) {
		UM_DT.columns().every(function (kol) {
			kepala.push($(this.header()));
		});
	}
	var baris = $('#um-total tr');
	if (!kepala.length || !baris.length) { return; }

	var tabelKepala = $('#um-list-area .dataTables_scrollHead table').first();
	var tabelKaki = $('#um-total').closest('table');
	if (tabelKepala.length && tabelKaki.length) {
		tabelKaki.css({ width: tabelKepala.outerWidth() + 'px', tableLayout: 'fixed' });
	}
	baris.each(function () {
		$(this).children('td').each(function (i) {
			if (i >= kepala.length) { return; }
			var lebar = kepala[i].outerWidth();
			$(this).css({ boxSizing: 'border-box', width: lebar + 'px',
				minWidth: lebar + 'px', maxWidth: lebar + 'px' });
		});
	});
}

// Jumlah per mata uang, dipasang di kaki tabelnya.
function um_gambar_total(total) {
	if (!UM_DT) { return; }

	var tampak = [];
	UM_DT.columns().every(function (kol) {
		if (this.visible()) { tampak.push(kol); }
	});
	// Kolom mana berisi apa - dipakai menaruh angkanya di tempat yang benar.
	var nilai = {
		12: 'beginning', 13: 'beginning_idr',
		14: 'addition', 15: 'addition_idr',
		17: 'deduction_invoice', 18: 'deduction_invoice_idr',
		20: 'deduction_gm', 21: 'deduction_gm_idr',
		22: 'ending', 23: 'ending_idr',
		24: 'aging_1_30', 25: 'aging_31_60', 26: 'aging_61_90', 27: 'aging_91_120',
		28: 'aging_121_180', 29: 'aging_181_360', 30: 'aging_lebih_360'
	};

	// Warna tiap kelompok, sama dengan kolomnya.
	var warna = {};
	$.each({ 'g-beg': [11, 12, 13], 'g-add': [14, 15], 'g-dedi': [16, 17, 18],
		'g-dedm': [19, 20, 21], 'g-end': [22, 23],
		'g-age': [24, 25, 26, 27, 28, 29, 30] }, function (kelas, kolom) {
		$.each(kolom, function (i, k) { warna[k] = kelas; });
	});

	var isi = '';
	$.each(total || [], function (i, t) {
		isi += '<tr>';
		$.each(tampak, function (k, kol) {
			var kls = warna[kol] ? ' ' + warna[kol] : '';
			if (kol === 0) {
				isi += '<td><span class="um-total-label">Total ' + um_teks(t.curr) + '</span></td>';
			} else if (nilai[kol]) {
				isi += '<td class="dn-angka' + kls + '">' + um_angka(t[nilai[kol]]) + '</td>';
			} else {
				isi += '<td class="' + $.trim(kls) + '"></td>';
			}
		});
		isi += '</tr>';
	});
	$('#um-total').html(isi);
	um_luruskan_total();
}

// 'all' dikirim waktu tanggalnya dikosongkan - alamatnya tidak boleh punya
// ruas kosong, nanti ruas berikutnya yang bergeser.
function um_ruas(v) {
	var s = String(v === null || v === undefined ? '' : v).trim();
	// 'all_coa' & 'all_customer' adalah nilai pilihan "All" di layarnya -
	// artinya sama dengan tanpa saringan, jadi alamatnya pun ditulis sama.
	if (s === '' || s === 'all_coa' || s === 'all_customer') { return 'all'; }
	return encodeURIComponent(s);
}

function um_alamat(awalan) {
	return awalan + '/' + um_ruas($('#filter_from').val())
		+ '/' + um_ruas($('#filter_to').val())
		+ '/' + um_ruas($('#coa_um').val())
		+ '/' + um_ruas($('#customer').val());
}

function um_cari() {
	um_dt();
	um_loading(true);

	return $.ajax({
		url: um_alamat('subledger_uang_muka_json'),
		type: 'GET',
		dataType: 'JSON'
	}).done(function (j) {
		if (!j || !j.status) {
			nag_pesan((j && j.message) || 'The report could not be loaded.', 'Load failed', 'error');
			return;
		}
		var baris = [];
		$.each(j.baris || [], function (i, b) {
			baris.push([
				um_teks(b.no_coa),
				um_teks(b.nama_coa),
				um_isi(b.profit_center),
				um_dok(b.no_pi),
				um_isi(b.tgl_pi),
				um_dok(b.no_bm),
				um_isi(b.tgl_bm),
				um_dok(b.no_alokasi),
				um_isi(b.tgl_alokasi),
				um_teks(b.customer),
				um_isi(b.payer),
				um_teks(b.curr),
				um_angka(b.beginning),
				um_angka(b.beginning_idr),
				um_angka(b.addition),
				um_angka(b.addition_idr),
				um_dok(b.doc_deduction),
				um_angka(b.deduction_invoice),
				um_angka(b.deduction_invoice_idr),
				um_dok(b.doc_deduction_gm),
				um_angka(b.deduction_gm),
				um_angka(b.deduction_gm_idr),
				um_angka(b.ending),
				um_angka(b.ending_idr),
				um_angka(b.aging_1_30),
				um_angka(b.aging_31_60),
				um_angka(b.aging_61_90),
				um_angka(b.aging_91_120),
				um_angka(b.aging_121_180),
				um_angka(b.aging_181_360),
				um_angka(b.aging_lebih_360)
			]);
		});

		UM_DT.clear();
		if (baris.length) { UM_DT.rows.add(baris); }
		UM_DT.draw();
		um_gambar_total(j.total);
		UM_DT.columns.adjust();
		um_luruskan_total();
	}).fail(function () {
		nag_pesan('The report could not be loaded. Please try again.', 'Load failed', 'error');
	}).always(function () {
		um_loading(false);
	});
}

function um_export() {
	window.open(um_alamat('export_subledger_uang_muka'), '_blank');
}

/* ---------- Rincian satu dokumen ----------
   Tiap nomor di laporan ini bisa diklik - jurnal, alokasi & pemakaiannya
   muncul di modal, jadi user tidak perlu membuka menu lain. */

function um_dok(v) {
	var s = String(v === null || v === undefined ? '' : v).trim();
	if (s === '' || s === '-') { return '-'; }
	// Satu sel bisa memuat beberapa nomor, dipisah koma.
	var keluar = [];
	$.each(s.split(','), function (i, n) {
		n = $.trim(n);
		if (n === '') { return; }
		keluar.push('<a class="um-dok" data-no="' + um_teks(n) + '">' + um_teks(n) + '</a>');
	});
	return keluar.length ? keluar.join(', ') : '-';
}

function um_dok_angka(v) {
	var n = parseFloat(String(v === null || v === undefined ? '' : v).replace(/,/g, ''));
	if (isNaN(n)) { n = 0; }
	return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Satu tabel di dalam modalnya: judul, kepala kolom, lalu barisnya.
function um_dok_tabel(judul, ikon, kolom, baris, isiBaris) {
	var isi = '<div class="um-dok-bagian"><div class="um-dok-judul">'
		+ '<i class="fas ' + ikon + '"></i>' + judul + '</div>';
	if (!baris || !baris.length) {
		return isi + '<div class="um-dok-kosong">Tidak ada data.</div></div>';
	}
	isi += '<div class="um-dok-wrap"><table><thead><tr>';
	$.each(kolom, function (i, k) {
		isi += '<th' + (k.angka ? ' class="angka"' : '') + '>' + k.nama + '</th>';
	});
	isi += '</tr></thead><tbody>';
	$.each(baris, function (i, b) { isi += '<tr>' + isiBaris(b) + '</tr>'; });
	return isi + '</tbody></table></div></div>';
}

function um_dok_buka(no) {
	$('#um-dok-no').text(no);
	$('#um-dok-isi').html('<div class="um-dok-kosong">Loading...</div>');
	$('#modal-um-dok').modal('show');

	// Nomornya DIKIRIM SEBAGAI DATA, bukan ditempel ke alamat: nomor dokumen
	// AR memuat garis miring, dan garis miring tidak bisa lewat di path -
	// Apache membalas 404 untuk %2F, jadi modalnya dulu selalu kosong.
	return $.ajax({
		url: 'dokumen_uang_muka_json',
		type: 'POST',
		data: { no_dok: no },
		dataType: 'JSON'
	}).done(function (j) {
		if (!j || !j.status) {
			$('#um-dok-isi').html('<div class="um-dok-kosong">'
				+ um_teks((j && j.message) || 'The detail could not be loaded.') + '</div>');
			return;
		}

		var isi = '';

		/* ---- jurnalnya ---- */
		var debit = 0, kredit = 0;
		$.each(j.jurnal || [], function (i, b) {
			debit += parseFloat(b.debit_idr) || 0;
			kredit += parseFloat(b.credit_idr) || 0;
		});
		isi += um_dok_tabel('Journal', 'fa-book', [
			{ nama: 'Date' }, { nama: 'COA' }, { nama: 'COA Name' }, { nama: 'Ref Doc' },
			{ nama: 'Curr' }, { nama: 'Rate', angka: true },
			{ nama: 'Debit', angka: true }, { nama: 'Credit', angka: true },
			{ nama: 'Debit IDR', angka: true }, { nama: 'Credit IDR', angka: true },
			{ nama: 'Description' }, { nama: 'Status' }
		], j.jurnal, function (b) {
			return '<td>' + um_teks(b.tgl_journal) + '</td>'
				+ '<td>' + um_teks(b.no_coa) + '</td>'
				+ '<td>' + um_teks(b.nama_coa) + '</td>'
				+ '<td>' + um_isi(b.reff_doc) + '</td>'
				+ '<td>' + um_teks(b.curr) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.rate) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.debit) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.credit) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.debit_idr) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.credit_idr) + '</td>'
				+ '<td>' + um_isi(b.keterangan) + '</td>'
				+ '<td>' + um_isi(b.status) + '</td>';
		});
		if ((j.jurnal || []).length) {
			// Jurnal yang benar selalu seimbang - kalau tidak, langsung kelihatan.
			isi = isi.replace('</div></div>',
				'</div><div class="um-dok-seimbang">Total debit <b>' + um_dok_angka(debit)
				+ '</b> &middot; total credit <b>' + um_dok_angka(kredit) + '</b>'
				+ (Math.abs(debit - kredit) < 0.5 ? ' &middot; balanced'
					: ' &middot; <b>not balanced</b>') + '</div></div>');
		}

		/* ---- alokasinya ---- */
		isi += um_dok_tabel('Allocation', 'fa-money-check-alt', [
			{ nama: 'Allocation No' }, { nama: 'Date' }, { nama: 'BM / GM No' },
			{ nama: 'Customer' }, { nama: 'COA' }, { nama: 'COA Name' },
			{ nama: 'Ref No' }, { nama: 'Curr' }, { nama: 'Rate', angka: true },
			{ nama: 'Bill', angka: true }, { nama: 'Allocated', angka: true },
			{ nama: 'Status' }
		], j.alokasi, function (b) {
			return '<td>' + um_teks(b.no_alk) + '</td>'
				+ '<td>' + um_teks(b.tgl_alk) + '</td>'
				+ '<td>' + um_teks(b.doc_number) + '</td>'
				+ '<td>' + um_teks(b.customer) + '</td>'
				+ '<td>' + um_teks(b.coa) + '</td>'
				+ '<td>' + um_teks(b.nama_coa) + '</td>'
				+ '<td>' + um_teks(b.no_ref) + '</td>'
				+ '<td>' + um_teks(b.curr) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.rate) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.total) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.amount) + '</td>'
				+ '<td>' + um_isi(b.status) + '</td>';
		});

		/* ---- pemakaiannya di invoice ---- */
		isi += um_dok_tabel('Used in Invoice', 'fa-file-invoice', [
			{ nama: 'Invoice No' }, { nama: 'Invoice Date' }, { nama: 'PI No' },
			{ nama: 'Type' }, { nama: 'Customer' }, { nama: 'Curr' },
			{ nama: 'PI Value', angka: true }, { nama: 'Used', angka: true },
			{ nama: 'Status' }
		], j.pemakaian, function (b) {
			return '<td>' + um_teks(b.no_invoice) + '</td>'
				+ '<td>' + um_teks(b.tgl_inv) + '</td>'
				+ '<td>' + um_teks(b.no_proforma_invoice) + '</td>'
				+ '<td>' + um_teks(b.type_pi) + '</td>'
				+ '<td>' + um_teks(b.customer) + '</td>'
				+ '<td>' + um_teks(b.curr) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.nilai_pi) + '</td>'
				+ '<td class="angka">' + um_dok_angka(b.amount) + '</td>'
				+ '<td>' + um_isi(b.status) + '</td>';
		});

		$('#um-dok-isi').html(isi);
	}).fail(function () {
		$('#um-dok-isi').html('<div class="um-dok-kosong">'
			+ 'The detail could not be loaded. Please try again.</div>');
	});
}

$(document).off('click.umdok').on('click.umdok', '#um-list-area a.um-dok', function (e) {
	e.preventDefault();
	um_dok_buka($(this).data('no'));
});

/* =====================================================================
 * AR Collection Realization & Variance Report
 *
 * Layarnya dibuka dari tombol "Realization" di daftar History Projection
 * Report, jadi nomor dokumennya sudah pasti ada di alamatnya (RV_DOC).
 *
 * Semua angkanya dihitung server - Model_report::realization_report().
 * Di sini tidak ada satu pun perhitungan ulang, supaya layar dan
 * unduhannya tidak mungkin berbeda angka.
 * ================================================================== */

var RV_DT = null;
var RV_DT_PROY = null;
var RV_DT_REAL = null;

function rv_teks(v) {
	return $('<div>').text((v === null || v === undefined) ? '' : v).html();
}

function rv_isi(v) {
	var s = String(v === null || v === undefined ? '' : v).trim();
	return s === '' ? '-' : rv_teks(s);
}

/* Angka minus diberi warna - yang dicari mata di laporan selisih memang
   yang minus. Nilainya sendiri tetap angka asli, bukan teks berformat,
   supaya pengurutan kolomnya tetap urut angka. */
function rv_render_angka(v, tipe) {
	if (v === null || v === undefined || v === '') { return tipe === 'display' ? '-' : 0; }
	var n = parseFloat(v);
	if (isNaN(n)) { return tipe === 'display' ? '-' : 0; }
	if (tipe !== 'display') { return n; }
	var teks = n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	return n < 0 ? '<span class="rv-minus">' + teks + '</span>' : teks;
}

function rv_render_persen(v, tipe) {
	if (v === null || v === undefined || v === '') { return tipe === 'display' ? '-' : 0; }
	var n = parseFloat(v);
	if (isNaN(n)) { return tipe === 'display' ? '-' : 0; }
	if (tipe !== 'display') { return n; }
	return (n * 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
}

/* Hari dibulatkan - minus berarti tertagih LEBIH CEPAT dari rencananya. */
function rv_render_hari(v, tipe) {
	if (v === null || v === undefined || v === '') { return tipe === 'display' ? '-' : 0; }
	var n = parseInt(v, 10);
	if (isNaN(n)) { return tipe === 'display' ? '-' : 0; }
	if (tipe !== 'display') { return n; }
	return n < 0 ? '<span class="rv-minus">' + n + '</span>' : String(n);
}

/* Mata uang & status ditulis sebagai keping kecil - bentuknya sama di
   ketiga tabel, jadi matanya tidak perlu menyesuaikan tiap pindah tab. */
function rv_kurs(v) {
	var t = String(v === null || v === undefined ? '' : v).trim();
	return t === '' ? '-' : '<span class="rv-kurs">' + rv_teks(t) + '</span>';
}

function rv_post(v) {
	var t = String(v === null || v === undefined ? '' : v).trim();
	if (t === '') { return '-'; }
	return '<span class="rv-post ' + (t.toUpperCase() === 'POST' ? 'is-post' : '') + '">'
		+ rv_teks(t) + '</span>';
}

/* "01 Sep 2026 - 30 Sep 2026 - 30 days". Jumlah harinya ikut ditulis karena
   itu yang membedakan dokumen mingguan dari bulanan sekali lihat. */
function rv_rentang(dari, sampai) {
	var a = String(dari || '').slice(0, 10);
	var b = String(sampai || '').slice(0, 10);
	if (!a && !b) { return '-'; }
	var teks = rv_teks(nag_tgl_inggris(a)) + ' &ndash; ' + rv_teks(nag_tgl_inggris(b));
	var ms = Date.parse(a + 'T00:00:00Z');
	var ns = Date.parse(b + 'T00:00:00Z');
	if (!isNaN(ms) && !isNaN(ns) && ns >= ms) {
		var hari = Math.round((ns - ms) / 86400000) + 1;
		teks += ' <span class="rv-nilai-ket">&middot; ' + hari + (hari === 1 ? ' day' : ' days') + '</span>';
	}
	return teks;
}

function rv_lencana(status) {
	var kelas = { 'Collected': 's-collected', 'Partially Collected': 's-partial',
		'Not Collected': 's-belum', 'Unplanned Collection': 's-unplanned' };
	var s = String(status || '').trim();
	if (s === '') { return '-'; }
	return '<span class="rv-status ' + (kelas[s] || '') + '">' + rv_teks(s) + '</span>';
}

function rv_loading(tampil) {
	$('#rv-list-area').toggleClass('is-muat-ulang', !!tampil && !!RV_DT && RV_DT.rows().count() > 0);
	$('#rv-list-loader').toggleClass('show', !!tampil);
}

/* Alamat endpoint lain di controller yang sama - ruas terakhir alamat
   halaman ini yang diganti, jadi tidak perlu tahu di folder mana aplikasi
   dipasang. */
function rv_alamat(nama) {
	return window.location.pathname.replace(/[^\/]*$/, nama);
}

function rv_dt() {
	if (RV_DT) { return RV_DT; }

	// Peta kolomnya (0-based):
	//   0 Customer  1 Invoice No  2 Invoice Date  3 Due Date  4 Currency
	//   5-8   Projection  : tanggal, OCY, rate, eqv IDR
	//   9-12  Realization : tanggal, OCY, rate, eqv IDR
	//   13-20 Result      : status, achievement, date variance, days past due,
	//                       explanation, variance excl FX, FX variance, total
	//
	// Tiap kolom HANYA disebut sekali: columnDefs yang belakangan MENIMPA
	// className sebelumnya, bukan menambahkannya.
	RV_DT = $('#table-realization').DataTable({
		scrollX: true,
		autoWidth: false,
		stateSave: true,
		stateDuration: -1,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		order: [[0, 'asc'], [1, 'asc']],
		columnDefs: [
			{ targets: [2, 3], className: 'dn-tengah' },
			{ targets: 4, className: 'dn-tengah' },
			{ targets: 5, className: 'dn-tengah g-proj rv-batas' },
			{ targets: [6, 7, 8], className: 'dn-angka g-proj', render: rv_render_angka },
			{ targets: 9, className: 'dn-tengah g-real rv-batas' },
			{ targets: [10, 11, 12], className: 'dn-angka g-real', render: rv_render_angka },
			{ targets: 13, className: 'dn-tengah g-hasil rv-batas' },
			{ targets: 14, className: 'dn-angka g-hasil', render: rv_render_persen },
			{ targets: [15, 16], className: 'dn-angka g-hasil', render: rv_render_hari },
			{ targets: 17, className: 'g-hasil' },
			{ targets: [18, 19, 20], className: 'dn-angka g-hasil', render: rv_render_angka }
		],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No invoice matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-balance-scale"></i></span>'
				+ '<div class="dn-kosong-judul">No data yet.</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	});

	$(window).off('resize.rv').on('resize.rv', function () {
		if (RV_DT) { RV_DT.columns.adjust(); }
		if (RV_DT_PROY) { RV_DT_PROY.columns.adjust(); }
		if (RV_DT_REAL) { RV_DT_REAL.columns.adjust(); }
		rv_luruskan_total();
	});
	setTimeout(function () { if (RV_DT) { RV_DT.columns.adjust(); } }, 300);

	RV_DT.columns.adjust();
	return RV_DT;
}

/* Setelan yang sama untuk tab Projection & Realization. Keduanya murni
   memajang: tidak ada kolom yang bisa diklik dan tidak ada baris jumlah -
   sama seperti lembarnya di unduhan. */
function rv_setelan_tabel(judulKosong) {
	return {
		scrollX: true,
		autoWidth: false,
		pageLength: 10,
		lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
		language: {
			search: '',
			searchPlaceholder: 'Search in list...',
			lengthMenu: 'Show _MENU_ rows',
			info: 'Showing _START_-_END_ of _TOTAL_',
			infoEmpty: 'No data',
			infoFiltered: '(filtered from _MAX_)',
			zeroRecords: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-search"></i></span>'
				+ '<div class="dn-kosong-judul">No row matches the search.</div></div>',
			emptyTable: '<div class="dn-kosong"><span class="dn-kosong-ikon"><i class="fas fa-table"></i></span>'
				+ '<div class="dn-kosong-judul">' + judulKosong + '</div></div>',
			paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Prev' }
		}
	};
}

/* Tab Projection - susunan kolomnya SAMA PERSIS dengan modal Detail di
   History Projection, dan dengan lembar Projection di unduhannya:

     0  No              6  Due Date                  12 Tax Base          \
     1  Customer        7  Expected Collection Date  13 VAT                |
     2  Invoice No      8  Payment Term              14 Total Invoice      | Receivable
     3  Invoice Date    9  Currency                  15 Income Tax Art 23  | Amount
     4  Destination    10  Invoice Amount            16 Collection Amount /
     5  Order Type     11  Rate                      17.. satu kolom per tanggal

   Kolom tanggalnya ikut panjang periode dokumennya, jadi kepalanya dirakit
   di sini - bukan ditulis tetap di view-nya. */

var RV_PROY_TGL = [];           // tanggal yang jadi kolom, buat baris TOTAL

function rv_proy_kepala(tanggal) {
	var tetap = ['No', 'Customer', 'Invoice No', 'Invoice Date', 'Destination',
		'Order Type', 'Due Date', 'Expected Collection Date', 'Payment Term',
		'Currency', 'Invoice Amount', 'Rate'];
	var recv = ['Tax Base', 'VAT', 'Total Invoice', 'Income Tax Art 23', 'Collection Amount'];

	var b1 = '<tr class="rv-grup">';
	$.each(tetap, function (i, t) {
		b1 += '<th rowspan="2" class="is-kosong">' + rv_teks(t) + '</th>';
	});
	b1 += '<th colspan="' + recv.length + '" class="g-recv">Receivable Amount</th>';
	if (tanggal.length) {
		b1 += '<th colspan="' + tanggal.length + '" class="g-inflow">'
			+ 'Projected Cash Inflow from Accounts Receivable</th>';
	}
	b1 += '</tr>';

	var b2 = '<tr>';
	$.each(recv, function (i, t) {
		b2 += '<th class="dn-angka' + (i === 0 ? ' rv-batas' : '') + '">' + rv_teks(t) + '</th>';
	});
	$.each(tanggal, function (i, t) {
		b2 += '<th class="dn-angka' + (i === 0 ? ' rv-batas' : '') + '">'
			+ rv_teks(nag_tgl_inggris(t)) + '</th>';
	});
	b2 += '</tr>';

	return b1 + b2;
}

function rv_dt_proyeksi(tanggal) {
	tanggal = tanggal || [];
	// Panjang periodenya bisa berbeda antar dokumen, jadi tabelnya dibongkar
	// dulu kalau jumlah kolom tanggalnya berubah.
	if (RV_DT_PROY && RV_PROY_TGL.join('|') === tanggal.join('|')) { return RV_DT_PROY; }
	if (RV_DT_PROY) { RV_DT_PROY.destroy(); RV_DT_PROY = null; }
	RV_PROY_TGL = tanggal.slice();

	// Isi tabelnya dibangun ulang dari nol, bukan sekadar diganti
	// kepalanya: destroy() pada tabel ber-scrollX tidak selalu
	// mengembalikan <tfoot> kosong ke tempatnya, dan tanpa tfoot baris
	// TOTAL-nya tidak punya tempat untuk dicetak.
	$('#table-rv-proyeksi').empty().append(
		'<thead>' + rv_proy_kepala(tanggal) + '</thead>'
		+ '<tbody></tbody><tfoot id="rv-proy-total"></tfoot>');

	var o = rv_setelan_tabel('No projection row yet.');
	o.order = [[0, 'asc']];
	o.columnDefs = [
		{ targets: 0, className: 'dn-angka', render: rv_render_hari },
		{ targets: [3, 4, 5, 6, 7, 9], className: 'dn-tengah' },
		{ targets: 8, className: 'dn-angka', render: rv_render_hari },
		{ targets: [10, 11], className: 'dn-angka', render: rv_render_angka },
		{ targets: [12, 13, 14, 15, 16], className: 'dn-angka g-recv', render: rv_render_angka },
		{ targets: 12, className: 'dn-angka g-recv rv-batas', render: rv_render_angka }
	];
	if (tanggal.length) {
		o.columnDefs.push({
			targets: rv_deret(17, tanggal.length),
			className: 'dn-angka g-inflow', render: rv_render_angka
		});
		o.columnDefs.push({ targets: 17, className: 'dn-angka g-inflow rv-batas', render: rv_render_angka });
	}
	RV_DT_PROY = $('#table-rv-proyeksi').DataTable(o);
	return RV_DT_PROY;
}

/* [mulai, mulai+1, ... ] - targets columnDefs tidak menerima rentang. */
function rv_deret(mulai, jumlah) {
	var a = [];
	for (var i = 0; i < jumlah; i++) { a.push(mulai + i); }
	return a;
}

/* Tanggal antara dua batas, satu per kolom. Dibatasi 400 seperti di
   unduhannya - dokumen dengan periode ngawur tidak boleh membekukan layar. */
function rv_proy_tanggal(dari, sampai) {
	var a = Date.parse(String(dari || '').slice(0, 10) + 'T00:00:00Z');
	var b = Date.parse(String(sampai || '').slice(0, 10) + 'T00:00:00Z');
	var out = [];
	if (isNaN(a) || isNaN(b) || b < a) { return out; }
	for (var t = a; t <= b && out.length < 400; t += 86400000) {
		out.push(new Date(t).toISOString().slice(0, 10));
	}
	return out;
}

/* Nilai yang jatuh di kolom tanggalnya = Collection Amount, dihitung
   amount_idr x (collection / total invoice) - rumus yang sama dengan modal
   Detail dan lembar unduhannya, bukan collection_amount langsung. */
function rv_proy_nilai(b) {
	var amt = parseFloat(b.amount_idr || 0);
	var ti  = parseFloat(b.total_invoice || 0);
	var col = parseFloat(b.collection_amount || 0);
	return ti !== 0 ? amt * col / ti : amt;
}

/* Tab Realization - satu baris per baris alokasi.
   Peta kolomnya (0-based):
     0 No Alokasi  1 Alokasi Date  2 Customer  3 Document Number  4 Bank
     5 Account  6 Curr  7 No Reference  8 Reference Date  9 Total  10 Rate
     11 Equivalent IDR  12 Amount Alokasi  13 Equivalent IDR
     14 Income Tax Art 23  15 Comission  16 Bank Adm  17 Others
     18 Collection Amount  19 Description  20 Create Date  21 Create By
     22 Status */
function rv_dt_realisasi() {
	if (RV_DT_REAL) { return RV_DT_REAL; }

	var o = rv_setelan_tabel('No allocation row yet.');
	o.order = [[0, 'asc'], [7, 'asc']];
	o.columnDefs = [
		{ targets: [1, 5, 6, 8, 20, 22], className: 'dn-tengah' },
		{ targets: [9, 10, 11, 12, 13, 14, 15, 16, 17, 18], className: 'dn-angka', render: rv_render_angka }
	];
	RV_DT_REAL = $('#table-rv-realisasi').DataTable(o);
	return RV_DT_REAL;
}

/* Tabel di tab yang masih tersembunyi lebarnya nol - DataTables menghitung
   kolomnya waktu dibuat, dan hasilnya baru benar sesudah tabnya kelihatan.
   Jadi tiap kali tabnya berganti, lebarnya dihitung ulang. */
function rv_tab() {
	$('#rv-tab a[data-toggle="tab"]').off('shown.bs.tab.rv').on('shown.bs.tab.rv', function (e) {
		var tujuan = $(e.target).attr('href');
		if (tujuan === '#rv-pane-utama' && RV_DT) {
			RV_DT.columns.adjust();
			rv_luruskan_total();
		} else if (tujuan === '#rv-pane-proyeksi' && RV_DT_PROY) {
			RV_DT_PROY.columns.adjust();
			rv_luruskan(RV_DT_PROY, '#rv-proy-total', '#rv-proy-area');
		} else if (tujuan === '#rv-pane-realisasi' && RV_DT_REAL) {
			RV_DT_REAL.columns.adjust();
		}
	});
}

/* Lebar sel baris jumlah disalin dari kolom kepalanya - kaki tabelnya tabel
   tersendiri waktu scrollX menyala, jadi tanpa ini angkanya meleset.

   Dipakai dua tabel (tab utama & tab Projection), jadi ditulis sekali di
   sini dengan tabelnya sebagai masukan. */
function rv_luruskan(dt, selKaki, selArea) {
	// Sel kepala TIAP KOLOM - bukan baris kepala terakhir. Kolom keterangan
	// di depan memakai rowspan, jadi baris kepala terakhir tidak sama panjang
	// dengan jumlah kolomnya.
	var kepala = [];
	if (dt) {
		dt.columns().every(function () { kepala.push($(this.header())); });
	}
	var baris = $(selKaki + ' tr');
	if (!kepala.length || !baris.length) { return; }

	var tabelKepala = $(selArea + ' .dataTables_scrollHead table').first();
	var tabelKaki = $(selKaki).closest('table');
	if (tabelKepala.length && tabelKaki.length) {
		tabelKaki.css({ width: tabelKepala.outerWidth() + 'px', tableLayout: 'fixed' });
	}
	baris.each(function () {
		$(this).children('td').each(function (i) {
			if (i >= kepala.length) { return; }
			var lebar = kepala[i].outerWidth();
			$(this).css({ boxSizing: 'border-box', width: lebar + 'px',
				minWidth: lebar + 'px', maxWidth: lebar + 'px' });
		});
	});
}

function rv_luruskan_total() {
	rv_luruskan(RV_DT, '#rv-total', '#rv-list-area');
	rv_luruskan(RV_DT_PROY, '#rv-proy-total', '#rv-proy-area');
}

/* ---------- Papan indikator ----------
   Delapan kartu, dua kelompok: empat angka yang paling sering ditanya di
   atas, empat rincian selisih di bawahnya. Reconciliation Check tidak ikut
   jadi kartu - angka itu cuma punya dua arti (pas / meleset), jadi dipajang
   sebagai tanda di kepala papannya.

   Angkanya tidak dihitung ulang di sini; semuanya datang jadi dari server.
   Yang diatur layar cuma cara menulisnya. */

var RV_RINGKAS = null;          // ringkasan terakhir, buat digambar ulang
var RV_FORMAT  = 'penuh';       // 'penuh' (30,773,027,674.69) atau 'ringkas' (30.77 B)

/* Pilihan Compact/Exact itu selera pembacanya, bukan bagian dari datanya -
   disimpan per browser supaya tiap orang dapat caranya sendiri. */
function rv_format_muat() {
	try {
		var p = localStorage.getItem('rv_format_angka');
		if (p === 'penuh' || p === 'ringkas') { RV_FORMAT = p; }
	} catch (e) {
		// Mode privat - pakai bawaannya saja.
	}
	return RV_FORMAT;
}

function rv_format_pakai(mode) {
	RV_FORMAT = (mode === 'ringkas') ? 'ringkas' : 'penuh';
	try { localStorage.setItem('rv_format_angka', RV_FORMAT); } catch (e) { /* abaikan */ }
	rv_gambar_papan(RV_RINGKAS);
}

/* Angka penuh, selalu dua desimal - ini yang dipakai di tabel & tooltip. */
function rv_uang_penuh(v) {
	return parseFloat(v || 0).toLocaleString('en-US',
		{ minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

/* Rupiah belasan digit susah dibandingkan sekilas, jadi bisa dipendekkan.
   Nilai pastinya tetap kelihatan waktu kartunya disorot. */
function rv_uang_ringkas(v) {
	var n = parseFloat(v || 0);
	var besar = Math.abs(n);
	var satuan = [[1e12, 'T'], [1e9, 'B'], [1e6, 'M'], [1e3, 'K']];
	for (var i = 0; i < satuan.length; i++) {
		if (besar >= satuan[i][0]) {
			return (n / satuan[i][0]).toLocaleString('en-US',
				{ minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + satuan[i][1];
		}
	}
	return rv_uang_penuh(n);
}

function rv_uang_papan(v) {
	return RV_FORMAT === 'ringkas' ? rv_uang_ringkas(v) : rv_uang_penuh(v);
}

function rv_persen_papan(v) {
	if (v === null || v === undefined) { return '-'; }
	return (parseFloat(v) * 100).toLocaleString('en-US',
		{ minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
}

/* Jumlah invoice itu cacah, bukan uang - tidak ikut dipendekkan dan tidak
   berdesimal. */
function rv_cacah_papan(v) {
	var n = parseInt(v, 10);
	return (isNaN(n) ? 0 : n).toLocaleString('en-US');
}

/* Satu kotak. `k` = { kelas, judul, nilai, pasti, kaki, ikon, lencana,
   kelas_lencana, bilah, kelas_bilah } - yang tidak diisi tidak dicetak. */
function rv_kartu(k) {
	var h = '<div class="rv-kartu ' + k.kelas + '">'
		+ '<div class="rv-k-atas">'
		+ '<span class="rv-k-judul">' + rv_teks(k.judul) + '</span>';
	if (k.lencana) {
		h += '<span class="rv-k-lencana ' + (k.kelas_lencana || '') + '">'
			+ rv_teks(k.lencana) + '</span>';
	} else if (k.ikon) {
		h += '<span class="rv-k-ikon"><i class="fas ' + k.ikon + '"></i></span>';
	}
	h += '</div>'
		+ '<span class="rv-k-nilai">' + rv_teks(k.nilai) + '</span>';
	if (k.bilah !== undefined && k.bilah !== null) {
		h += '<div class="rv-k-bilah ' + (k.kelas_bilah || '') + '">'
			+ '<span style="width:' + k.bilah + '%"></span></div>';
	}
	h += '<span class="rv-k-kaki">' + rv_teks(k.kaki) + '</span>';
	if (k.pasti) {
		h += '<span class="rv-k-pasti">' + rv_teks(k.pasti) + '</span>';
	}
	return h + '</div>';
}

function rv_gambar_papan(r) {
	RV_RINGKAS = r;
	if (!r) {
		$('#rv-papan, #rv-papan-2').empty();
		$('#rv-rekon').empty().removeClass('is-pas is-meleset');
		return;
	}

	$('#rv-format button').each(function () {
		$(this).toggleClass('is-aktif', $(this).data('format') === RV_FORMAT);
	});
	// Di mode Exact angkanya sudah penuh - petunjuk sorotnya tidak ada
	// gunanya, jadi disembunyikan daripada jadi kalimat yang menyesatkan.
	$('.rv-papan-petunjuk').toggleClass('is-sembunyi', RV_FORMAT !== 'ringkas');

	// Rekonsiliasi harus nol. Kalau tidak, ada baris yang hilang atau terhitung
	// dua kali - jadi dibuat kelihatan benar/salahnya, bukan cuma dipajang.
	// Selisihnya ditulis penuh walaupun angka lain sedang dipendekkan: yang
	// dicari di sini justru sennya.
	var meleset = Math.abs(parseFloat(r.rekonsiliasi || 0)) >= 0.01;
	$('#rv-rekon')
		.removeClass('is-pas is-meleset')
		.addClass(meleset ? 'is-meleset' : 'is-pas')
		.html('<span class="rv-rekon-label">Reconciliation</span>'
			+ '<i class="fas ' + (meleset ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i>'
			+ (meleset ? 'Off by ' + rv_uang_penuh(r.rekonsiliasi) : 'OK (0.00)'));

	// Achievement: bilahnya berhenti di 100% walaupun capaiannya lebih -
	// lebihnya sudah terbaca dari lencana selisihnya.
	var capai = (r.achievement === null || r.achievement === undefined)
		? null : parseFloat(r.achievement);
	var bilah = capai === null ? 0 : Math.max(0, Math.min(100, capai * 100));
	var kelas_bilah = capai === null ? '' : (capai >= 1 ? 'is-penuh' : 'is-kurang');
	var selisih_capai = capai === null ? null : (capai - 1) * 100;
	var lencana_capai = selisih_capai === null ? '' :
		(selisih_capai >= 0 ? '+' : '') + selisih_capai.toLocaleString('en-US',
			{ minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';

	// Jumlah invoicenya ditempel di kartu Not Collected, bukan jadi kartu
	// sendiri - dua cacah tidak sebanding duduk di antara angka rupiah.
	var belum = rv_cacah_papan(r.jml_not_collected);
	var sebagian = parseInt(r.jml_partial, 10) || 0;

	var utama = [
		{ kelas: 'rv-proj', ikon: 'fa-bullseye', judul: 'Projected Collection',
		  nilai: rv_uang_papan(r.projected), pasti: rv_uang_penuh(r.projected),
		  kaki: 'Projected IDR at projected rate' },
		{ kelas: 'rv-real', ikon: 'fa-wallet', judul: 'Actual Collection',
		  nilai: rv_uang_papan(r.actual), pasti: rv_uang_penuh(r.actual),
		  kaki: 'Actual IDR at actual rate' },
		{ kelas: 'rv-capai', judul: 'Collection Achievement',
		  lencana: lencana_capai, kelas_lencana: selisih_capai >= 0 ? 'is-naik' : 'is-turun',
		  nilai: rv_persen_papan(r.achievement),
		  bilah: bilah, kelas_bilah: kelas_bilah,
		  kaki: 'Includes FX impact' },
		{ kelas: 'rv-belum', judul: 'Not Collected',
		  lencana: belum + ' unpaid' + (sebagian ? ' / ' + sebagian + ' partial' : ''),
		  kelas_lencana: parseInt(r.jml_not_collected, 10) ? 'is-turun' : '',
		  nilai: rv_uang_papan(r.not_collected), pasti: rv_uang_penuh(r.not_collected),
		  kaki: 'Fully unpaid projected invoices' }
	];

	var kedua = [
		{ kelas: 'rv-var', ikon: 'fa-chart-bar', judul: 'Total Collection Variance',
		  nilai: rv_uang_papan(r.total_variance), pasti: rv_uang_penuh(r.total_variance),
		  kaki: 'Actual minus projected' },
		{ kelas: 'rv-var', ikon: 'fa-sliders-h', judul: 'Variance Excl. FX',
		  nilai: rv_uang_papan(r.variance_excl_fx), pasti: rv_uang_penuh(r.variance_excl_fx),
		  kaki: 'At projected rate' },
		{ kelas: 'rv-fx', ikon: 'fa-coins', judul: 'FX Variance',
		  nilai: rv_uang_papan(r.fx_variance), pasti: rv_uang_penuh(r.fx_variance),
		  kaki: 'On realized OCY' },
		{ kelas: 'rv-tak-rencana', ikon: 'fa-star', judul: 'Unplanned Collections',
		  nilai: rv_uang_papan(r.unplanned), pasti: rv_uang_penuh(r.unplanned),
		  kaki: 'Collection without planned date' }
	];

	var gambar = function (daftar) {
		var h = '';
		$.each(daftar, function (i, k) { h += rv_kartu(k); });
		return h;
	};
	$('#rv-papan').html(gambar(utama));
	$('#rv-papan-2').html(gambar(kedua));
}

$(document).off('click.rvformat').on('click.rvformat', '#rv-format button', function () {
	rv_format_pakai($(this).data('format'));
});

/* ---------- Dua bagian di tab pertama, masing-masing bisa ditutup ----------
   Pilihannya diingat per browser - tidak perlu ditutup lagi tiap buka. */

function rv_lipat_pakai(nama, tutup, diam) {
	if (!nama) { return; }
	$('.rv-lipat-kepala[data-lipat="' + nama + '"]').toggleClass('is-tutup', !!tutup);
	$('#rv-lipat-' + nama).toggleClass('is-tutup', !!tutup);
	if (diam) { return; }
	try {
		var p = JSON.parse(localStorage.getItem('rv_lipat') || '{}');
		p[nama] = !!tutup;
		localStorage.setItem('rv_lipat', JSON.stringify(p));
	} catch (e) { /* mode privat - pilihannya saja yang tidak teringat */ }
}

function rv_lipat_muat() {
	var p = null;
	try { p = JSON.parse(localStorage.getItem('rv_lipat') || '{}'); } catch (e) { p = null; }
	if (!p) { return; }
	$.each(p, function (nama, tutup) { rv_lipat_pakai(nama, tutup, true); });
}

$(document).off('click.rvlipat').on('click.rvlipat',
	'.rv-lipat-kepala .rv-lipat, .rv-lipat-kepala .rv-papan-judul, .rv-lipat-kepala .table-title',
	function () {
		var kepala = $(this).closest('.rv-lipat-kepala');
		rv_lipat_pakai(kepala.data('lipat'), !kepala.hasClass('is-tutup'));
	});

/* Rekap per buyer. Papan di atas menjawab "berapa", tabel ini menjawab
   "siapa" - buyer mana yang tertinggal dari rencananya.

   Angkanya tetap apa adanya dari server. Yang ditambahkan layar cuma dua
   penanda supaya tabel sepanjang ini bisa dibaca sekilas: titik & lencana
   capaian, dan bilah sebanding nilai realisasi terbesar. */

var RV_BUYER = null;            // ringkasan terakhir, buat digambar ulang

function rv_gambar_buyer(r) {
	RV_BUYER = r;
	rv_buyer_gambar();
}

function rv_buyer_gambar() {
	var tabel = $('#rv-buyer');
	if (!tabel.length) { return; }
	var r = RV_BUYER;

	var uang = function (v) {
		var n = parseFloat(v || 0);
		var teks = n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
		return n < 0 ? '<span class="rv-minus">' + teks + '</span>' : teks;
	};
	var persen = function (v) {
		if (v === null || v === undefined) { return '-'; }
		return (parseFloat(v) * 100).toLocaleString('en-US',
			{ minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
	};
	// Batasnya sengaja longgar: 100% ke atas tercapai, 80% ke atas masih
	// mepet, di bawah itu yang perlu ditengok duluan.
	var tingkat = function (v) {
		if (v === null || v === undefined) { return ''; }
		var n = parseFloat(v);
		if (n >= 1) { return 'is-capai'; }
		return n >= 0.8 ? 'is-hampir' : 'is-jauh';
	};

	var semua = (r && r.buyer) || [];
	if (!semua.length) {
		tabel.find('tbody').html('<tr><td colspan="5" class="rv-kosong">No data yet.</td></tr>');
		tabel.find('tfoot').empty();
		return;
	}

	var cari = $.trim(String($('#rv-buyer-cari').val() || '')).toLowerCase();
	var daftar = !cari ? semua : $.grep(semua, function (b) {
		return String(b.customer || '').toLowerCase().indexOf(cari) >= 0;
	});

	// Bilahnya dibandingkan ke realisasi terbesar dari SELURUH buyer, bukan
	// yang lolos saringan - supaya panjangnya tidak berubah-ubah sambil
	// diketik, dan tidak dibandingkan ke totalnya, karena kalau begitu semua
	// buyer kelihatan sama-sama kecil.
	var puncak = 0;
	$.each(semua, function (i, b) {
		puncak = Math.max(puncak, Math.abs(parseFloat(b.actual || 0)));
	});

	if (!daftar.length) {
		tabel.find('tbody').html('<tr><td colspan="5" class="rv-kosong">'
			+ 'No buyer matches the filter.</td></tr>');
		tabel.find('tfoot').empty();
		return;
	}

	var isi = '';
	$.each(daftar, function (i, b) {
		var kelas = tingkat(b.achievement);
		var lebar = puncak > 0 ? Math.abs(parseFloat(b.actual || 0)) / puncak * 100 : 0;
		// Bilahnya ditaruh di bawah NAMA, bukan di bawah angkanya: di kolom
		// yang rata kanan, garis selebar sel terbaca seperti coretan.
		isi += '<tr>'
			+ '<td><span class="rv-b-nama"><i class="rv-b-titik ' + kelas + '"></i>'
			+ rv_teks(b.customer) + '</span>'
			+ '<div class="rv-b-bilah"><span style="width:' + lebar.toFixed(2) + '%"></span></div></td>'
			+ '<td class="dn-angka">' + uang(b.projected) + '</td>'
			+ '<td class="dn-angka">' + uang(b.actual) + '</td>'
			+ '<td class="dn-angka">' + uang(b.variance) + '</td>'
			+ '<td class="dn-angka"><span class="rv-b-capai ' + kelas + '">'
			+ persen(b.achievement) + '</span></td>'
			+ '</tr>';
	});
	tabel.find('tbody').html(isi);

	// Tanpa saringan, jumlahnya diambil dari angka ringkasan yang sama dengan
	// papannya - bukan dijumlah ulang dari barisnya, supaya tidak mungkin
	// berselisih. Begitu disaring, yang dijumlah tentu yang kelihatan saja,
	// dan labelnya diberi tahu supaya tidak disangka total seluruhnya.
	var jum = { projected: r.projected, actual: r.actual,
		variance: r.total_variance, achievement: r.achievement };
	var label = 'TOTAL';
	if (cari) {
		jum = { projected: 0, actual: 0, variance: 0, achievement: null };
		$.each(daftar, function (i, b) {
			jum.projected += parseFloat(b.projected || 0);
			jum.actual    += parseFloat(b.actual || 0);
			jum.variance  += parseFloat(b.variance || 0);
		});
		jum.achievement = jum.projected ? jum.actual / jum.projected : null;
		label = 'TOTAL (' + daftar.length + ' of ' + semua.length + ')';
	}
	tabel.find('tfoot').html('<tr>'
		+ '<td>' + label + '</td>'
		+ '<td class="dn-angka">' + uang(jum.projected) + '</td>'
		+ '<td class="dn-angka">' + uang(jum.actual) + '</td>'
		+ '<td class="dn-angka">' + uang(jum.variance) + '</td>'
		+ '<td class="dn-angka"><span class="rv-b-capai ' + tingkat(jum.achievement) + '">'
		+ persen(jum.achievement) + '</span></td>'
		+ '</tr>');
}

$(document).off('input.rvbuyercari').on('input.rvbuyercari', '#rv-buyer-cari', function () {
	rv_buyer_gambar();
});

/* Baris jumlah tab Projection - satu <td> per kolom, bukan colspan, supaya
   lebarnya bisa diluruskan ke kepala tabelnya waktu scrollX menyala. */
function rv_gambar_proy_total(jml, jmlTgl, tanggal) {
	var kaki = $('#rv-proy-total');
	if (!kaki.length) { return; }

	var uang = function (v) {
		var n = parseFloat(v || 0);
		var teks = n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
		return n < 0 ? '<span class="rv-minus">' + teks + '</span>' : teks;
	};

	var h = '<tr><td><span class="rv-total-label">TOTAL</span></td>';
	// Sebelas kolom keterangan di depan dikosongkan, bukan digabung.
	for (var i = 0; i < 11; i++) { h += '<td></td>'; }
	h += '<td class="dn-angka g-recv rv-batas">' + uang(jml.tax_base) + '</td>'
		+ '<td class="dn-angka g-recv">' + uang(jml.tax_vat) + '</td>'
		+ '<td class="dn-angka g-recv">' + uang(jml.total_invoice) + '</td>'
		+ '<td class="dn-angka g-recv">' + uang(jml.income_tax_23) + '</td>'
		+ '<td class="dn-angka g-recv">' + uang(jml.collection_amount) + '</td>';
	$.each(tanggal || [], function (i, t) {
		h += '<td class="dn-angka g-inflow' + (i === 0 ? ' rv-batas' : '') + '">'
			+ uang(jmlTgl[t]) + '</td>';
	});
	kaki.html(h + '</tr>');
	rv_luruskan(RV_DT_PROY, '#rv-proy-total', '#rv-proy-area');
}

/* Baris jumlah di kaki tabel - diambil dari angka ringkasan yang sama
   dengan papan di atasnya, bukan dijumlah ulang dari barisnya. */
function rv_gambar_total(r) {
	if (!RV_DT) { return; }
	if (!r) { $('#rv-total').empty(); return; }

	var uang = function (v) {
		var n = parseFloat(v || 0);
		var teks = n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
		return n < 0 ? '<span class="rv-minus">' + teks + '</span>' : teks;
	};

	// Satu sel per kolom - TANPA colspan. Kaki tabelnya tabel tersendiri
	// waktu scrollX menyala; begitu ada colspan, lebarnya tidak bisa lagi
	// disalin per kolom dan angkanya meleset dari kepalanya.
	var nilai = { 8: 'projected', 12: 'actual', 18: 'variance_excl_fx',
		19: 'fx_variance', 20: 'total_variance' };
	var warna = {};
	$.each({ 'g-proj': [5, 6, 7, 8], 'g-real': [9, 10, 11, 12],
		'g-hasil': [13, 14, 15, 16, 17, 18, 19, 20] }, function (kelas, kolom) {
		$.each(kolom, function (i, k) { warna[k] = kelas; });
	});

	var tampak = [];
	RV_DT.columns().every(function (kol) { if (this.visible()) { tampak.push(kol); } });

	var isi = '<tr>';
	$.each(tampak, function (i, kol) {
		var kls = warna[kol] ? ' ' + warna[kol] : '';
		if (kol === 0) {
			isi += '<td><span class="rv-total-label">TOTAL</span></td>';
		} else if (nilai[kol]) {
			isi += '<td class="dn-angka' + kls + '">' + uang(r[nilai[kol]]) + '</td>';
		} else {
			isi += '<td class="' + $.trim(kls) + '"></td>';
		}
	});
	isi += '</tr>';

	$('#rv-total').html(isi);
	rv_luruskan_total();
}

function rv_muat() {
	rv_format_muat();
	rv_lipat_muat();
	rv_dt();
	rv_dt_realisasi();
	if (!RV_DOC) {
		nag_pesan('No projection document was selected.', 'Cannot open', 'warning');
		return;
	}
	rv_loading(true);

	return $.ajax({
		url: rv_alamat('get_realization_report'),
		type: 'POST',
		data: { doc_number: RV_DOC },
		dataType: 'JSON'
	}).done(function (j) {
		if (!j || j.status !== 'success') {
			nag_pesan((j && j.message) || 'The report could not be loaded.', 'Load failed', 'error');
			return;
		}

		var h = j.header || {};
		$('#rv-doc').text(h.doc_number || '-');

		// Jenis proyeksinya tersimpan di dokumennya tapi selama ini tidak pernah
		// dipajang - padahal itu yang membedakan dokumen harian, mingguan, dan
		// bulanan waktu angkanya dibandingkan.
		var tipe = String(h.type || '').trim().toLowerCase();
		$('#rv-tipe')
			.removeClass('is-daily is-weekly is-monthly')
			.addClass(tipe ? 'is-' + tipe : '')
			.text(tipe);

		// Tanggalnya ditulis seperti di daftar History Projection, bukan ISO -
		// layar ini dibukanya memang dari sana.
		$('#rv-periode').html(rv_rentang(h.periode_dari, h.periode_sampai));
		$('#rv-customer').text(h.id_customer && String(h.id_customer).toLowerCase() !== 'all'
			? h.id_customer : 'All Customer');
		$('#rv-oleh').html(rv_teks(h.created_by || '-')
			+ (h.created_at ? ' <span class="rv-nilai-ket">&middot; '
				+ rv_teks(nag_tgl_inggris(String(h.created_at).slice(0, 10))) + '</span>' : ''));

		var baris = [];
		$.each(j.invoice || [], function (i, b) {
			baris.push([
				rv_teks(b.customer),
				rv_teks(b.no_invoice),
				rv_isi(b.inv_date),
				rv_isi(b.due_date),
				rv_kurs(b.curr),
				rv_isi(b.proj_date),
				b.proj_ocy, b.proj_rate, b.proj_idr,
				rv_isi(b.real_date),
				b.real_ocy, b.real_rate, b.real_idr,
				rv_lencana(b.status),
				b.achievement, b.date_variance, b.days_past_due,
				rv_catat_sel(b.no_invoice, b.explanation),
				b.variance_excl_fx, b.fx_variance, b.total_variance
			]);
		});

		RV_DT.clear();
		if (baris.length) { RV_DT.rows.add(baris); }
		RV_DT.draw();
		rv_gambar_papan(j.ringkas);
		rv_gambar_buyer(j.ringkas);
		rv_gambar_total(j.ringkas);
		RV_DT.columns.adjust();

		// Tab Projection - susunan kolomnya sama dengan modal Detail di
		// History Projection, termasuk satu kolom per tanggal periodenya.
		// Nomornya ikut urutan baris dokumennya dan tetap bisa diurutkan,
		// supaya urutan aslinya selalu bisa dikembalikan.
		var tanggal = rv_proy_tanggal(h.periode_dari, h.periode_sampai);
		rv_dt_proyeksi(tanggal);

		var jmlProy = { tax_base: 0, tax_vat: 0, total_invoice: 0,
			income_tax_23: 0, collection_amount: 0 };
		var jmlTgl = {};
		$.each(tanggal, function (i, t) { jmlTgl[t] = 0; });

		var brsProy = [];
		$.each(j.proyeksi || [], function (i, b) {
			jmlProy.tax_base          += parseFloat(b.tax_base || 0);
			jmlProy.tax_vat           += parseFloat(b.tax_vat || 0);
			jmlProy.total_invoice     += parseFloat(b.total_invoice || 0);
			jmlProy.income_tax_23     += parseFloat(b.income_tax_23 || 0);
			jmlProy.collection_amount += parseFloat(b.collection_amount || 0);

			var baris = [
				i + 1,
				rv_teks(b.customer), rv_teks(b.no_invoice), rv_isi(b.inv_date),
				rv_isi(b.shipp), rv_isi(b.type_so),
				rv_isi(b.duedate), rv_isi(b.duedate_update),
				b.top, rv_kurs(b.curr),
				b.amount, b.rate, b.tax_base, b.tax_vat, b.total_invoice,
				b.income_tax_23, b.collection_amount
			];
			var jatuh = String(b.duedate_update || '').slice(0, 10);
			var nilai = rv_proy_nilai(b);
			$.each(tanggal, function (k, t) {
				var v = (t === jatuh) ? nilai : 0;
				if (v) { jmlTgl[t] += v; }
				baris.push(v);
			});
			brsProy.push(baris);
		});
		RV_DT_PROY.clear();
		if (brsProy.length) { RV_DT_PROY.rows.add(brsProy); }
		RV_DT_PROY.draw();
		rv_gambar_proy_total(jmlProy, jmlTgl, tanggal);

		// Tab Realization - sama dengan lembar Realization di unduhannya.
		var brsReal = [];
		$.each(j.realisasi || [], function (i, b) {
			brsReal.push([
				rv_teks(b.no_alk), rv_isi(b.tgl_alk), rv_teks(b.customer),
				rv_teks(b.doc_number), rv_teks(b.bank), rv_isi(b.account),
				rv_kurs(b.curr), rv_isi(b.no_ref), rv_isi(b.ref_date),
				b.total, b.rate, b.eqp_idr, b.amount, b.amount_idr,
				b.income_tax_23, b.comission, b.bank_adm, b.others,
				b.collection_amount,
				rv_teks(b.keterangan), rv_isi(b.create_date), rv_teks(b.create_by),
				rv_post(b.status)
			]);
		});
		RV_DT_REAL.clear();
		if (brsReal.length) { RV_DT_REAL.rows.add(brsReal); }
		RV_DT_REAL.draw();
	}).fail(function () {
		nag_pesan('The report could not be loaded. Please try again.', 'Load failed', 'error');
	}).always(function () {
		rv_loading(false);
	});
}

function rv_export() {
	if (!RV_DOC) { return; }
	window.open(rv_alamat('export_realization_excel') + '?doc_number=' + encodeURIComponent(RV_DOC), '_blank');
}

function rv_kembali() {
	window.location.href = rv_alamat('history_projection_report');
}

/* ---------- Variance Explanation ----------
   Satu-satunya kolom yang diketik tangan: di lembar kerja tim AR kolom ini
   memang tidak berumus. Disimpan per dokumen + per invoice, jadi penjelasan
   bulan September tidak terbawa ke dokumen bulan berikutnya. */

function rv_catat_sel(no_invoice, teks) {
	var isi = String(teks === null || teks === undefined ? '' : teks).trim();
	var kelas = isi === '' ? 'rv-catat is-kosong' : 'rv-catat';
	var tampil = isi === '' ? 'Click to add...' : isi;
	return '<a class="' + kelas + '" data-inv="' + rv_teks(no_invoice) + '">'
		+ rv_teks(tampil) + '</a>';
}

function rv_catat_buka(no_invoice, teks_lama) {
	if (typeof Swal === 'undefined') { return; }

	Swal.fire({
		title: 'Variance Explanation',
		html: '<div style="font-size:12px;color:#64748b;margin-bottom:8px;">'
			+ rv_teks(no_invoice) + '</div>',
		input: 'textarea',
		inputValue: teks_lama || '',
		inputAttributes: { rows: 4, placeholder: 'Why does this invoice differ from the plan?' },
		showCancelButton: true,
		confirmButtonText: 'Save',
		cancelButtonText: 'Cancel',
		customClass: { popup: 'dn-swal' },
		// Tombolnya dikunci selama kiriman belum dijawab, supaya tidak
		// tersimpan dua kali kalau diklik berkali-kali.
		showLoaderOnConfirm: true,
		allowOutsideClick: function () { return !Swal.isLoading(); },
		preConfirm: function (isi) {
			return $.ajax({
				url: rv_alamat('save_variance_explanation'),
				type: 'POST',
				data: { doc_number: RV_DOC, no_invoice: no_invoice, explanation: isi },
				dataType: 'JSON'
			}).then(function (j) {
				if (!j || j.status !== 'success') {
					throw new Error((j && j.message) || 'The explanation could not be saved.');
				}
				return isi;
			}, function () {
				throw new Error('The explanation could not be saved. Please try again.');
			}).catch(function (e) {
				Swal.showValidationMessage(e.message || 'The explanation could not be saved.');
			});
		}
	}).then(function (hasil) {
		if (!hasil || !hasil.isConfirmed) { return; }
		rv_catat_perbarui(no_invoice, hasil.value);
	});
}

/* Selnya diperbarui di tempat - tabelnya tidak perlu dimuat ulang, jadi
   halaman, urutan, dan kotak pencariannya tidak ikut terlempar. */
function rv_catat_perbarui(no_invoice, teks) {
	if (!RV_DT) { return; }
	RV_DT.rows().every(function () {
		var d = this.data();
		if (String(d[1]) !== rv_teks(no_invoice) && String(d[1]) !== String(no_invoice)) { return; }
		d[17] = rv_catat_sel(no_invoice, teks);
		this.data(d);
	});
	RV_DT.draw(false);
}

$(document).off('click.rvcatat').on('click.rvcatat', '#rv-list-area a.rv-catat', function (e) {
	e.preventDefault();
	var a = $(this);
	var lama = a.hasClass('is-kosong') ? '' : a.text();
	rv_catat_buka(a.data('inv'), lama);
});

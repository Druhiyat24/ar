<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Pengambil berkas lampiran dari aplikasi lain (AP & SIGNAL BIT/erp).
 *
 * Dipakai Arnag::tarik_dn_doc untuk menyalin lampiran Request DN / Memo ke
 * folder uploads/debitnote/ milik AR sendiri. Pengaturannya di
 * application/config/dok_sumber.php.
 *
 * Dua jalan, dicoba berurutan:
 *   1. folder di disk  - kalau AR satu server dengan aplikasi asalnya
 *   2. HTTP            - kalau tidak, atau berkasnya tidak ketemu di folder
 *
 * Berkasnya dituliskan ke berkas SEMENTARA, bukan ditahan di memori: lampiran
 * scan bisa ratusan MB dan PHP di server ini memory_limit-nya tidak sebesar itu.
 * Yang memanggil wajib memindahkan atau menghapus berkas sementaranya.
 */
class Dok_luar
{
    /** Jenis sumber yang dikenal -> awalan nama pengaturannya. */
    const JENIS = array('reqdn' => 'dok_reqdn', 'memo' => 'dok_memo');

    private $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
        // fail_gracefully: berkas pengaturannya belum ada = pakai bawaan di
        // bawah, bukan error 500 di tengah layar.
        $this->CI->config->load('dok_sumber', TRUE, TRUE);
    }

    /** Satu nilai pengaturan - environment menang atas berkas config. */
    private function _cfg($nama, $bawaan = '')
    {
        $env = getenv(strtoupper($nama));
        if ($env !== FALSE && trim($env) !== '') {
            return trim($env);
        }
        $isi = $this->CI->config->item($nama, 'dok_sumber');
        return ($isi === NULL || $isi === '') ? $bawaan : $isi;
    }

    /** Daftar folder yang dicoba untuk satu jenis sumber. */
    public function folder($jenis)
    {
        if (!isset(self::JENIS[$jenis])) {
            return array();
        }
        $isi = $this->_cfg(self::JENIS[$jenis] . '_dir', array());
        // Lewat environment isinya satu baris dipisah titik koma.
        if (!is_array($isi)) {
            $isi = explode(';', (string) $isi);
        }
        $hasil = array();
        foreach ($isi as $f) {
            $f = trim((string) $f);
            if ($f !== '') {
                $hasil[] = rtrim(str_replace('\\', '/', $f), '/') . '/';
            }
        }
        return $hasil;
    }

    /** Alamat HTTP dasar untuk satu jenis sumber (kosong = tidak lewat HTTP). */
    public function alamat($jenis)
    {
        if (!isset(self::JENIS[$jenis])) {
            return '';
        }
        $url = trim((string) $this->_cfg(self::JENIS[$jenis] . '_url', ''));
        return $url === '' ? '' : rtrim($url, '/') . '/';
    }

    /** Batas ukuran satu berkas (byte). */
    public function maks_byte()
    {
        return (int) $this->_cfg('dok_maks_byte', 104857600);
    }

    /**
     * Nama berkas yang aman dipakai sebagai nama berkas, apa adanya.
     *
     * Nama dari memo_file memang memuat '%' (nama aslinya di-rawurlencode saat
     * diunggah), jadi '%' TIDAK boleh dibuang. Yang dicegat cuma yang bisa
     * membawa keluar dari foldernya: pemisah folder, '..', dan byte nol.
     */
    private function _nama_aman($nama)
    {
        $nama = (string) $nama;
        if ($nama === '' || strpos($nama, "\0") !== FALSE) {
            return '';
        }
        if (strpos($nama, '/') !== FALSE || strpos($nama, '\\') !== FALSE) {
            return '';
        }
        if ($nama === '.' || $nama === '..' || strpos($nama, '..') !== FALSE) {
            return '';
        }
        return $nama;
    }

    /**
     * Ukuran berkas, kalau bisa diketahui tanpa menariknya.
     *
     * Cuma melihat folder - sengaja TIDAK menembak HTTP HEAD, karena ini
     * dipanggil untuk SETIAP lampiran tiap kali daftarnya disegarkan di layar.
     * Di server AR satu htdocs dengan AP & erp, jadi jalur folder ini yang
     * dipakai dan ukurannya selalu ketemu. 0 = tidak diketahui; layarnya
     * menampilkan nomor sumbernya sebagai ganti.
     */
    public function ukuran($jenis, $nama_file)
    {
        $nama = $this->_nama_aman($nama_file);
        if ($nama === '' || !isset(self::JENIS[$jenis])) {
            return 0;
        }
        foreach ($this->folder($jenis) as $dir) {
            if (is_file($dir . $nama)) {
                return (int) filesize($dir . $nama);
            }
        }
        return 0;
    }

    /**
     * Salin satu berkas ke berkas sementara.
     *
     * Hasil: array('ok', 'path', 'ukuran', 'lewat', 'pesan').
     * 'lewat' = 'folder' atau 'http' - dipakai buat pesan kalau gagal, supaya
     * kelihatan yang mana yang perlu dibetulkan.
     */
    public function ambil($jenis, $nama_file)
    {
        $nama = $this->_nama_aman($nama_file);
        if ($nama === '') {
            return $this->_gagal('The file name is not valid.');
        }
        if (!isset(self::JENIS[$jenis])) {
            return $this->_gagal('Unknown document source.');
        }

        foreach ($this->folder($jenis) as $dir) {
            $asal = $dir . $nama;
            if (!is_file($asal) || !is_readable($asal)) {
                continue;
            }
            $ukuran = (int) filesize($asal);
            if ($ukuran <= 0) {
                return $this->_gagal('The file is empty at the source.', 'folder');
            }
            if ($ukuran > $this->maks_byte()) {
                return $this->_gagal('The file is larger than ' . round($this->maks_byte() / 1048576) . ' MB.', 'folder');
            }
            $tmp = $this->_berkas_sementara();
            if ($tmp === '' || !@copy($asal, $tmp)) {
                @unlink($tmp);
                return $this->_gagal('Failed to copy the file from the source folder.', 'folder');
            }
            return array('ok' => TRUE, 'path' => $tmp, 'ukuran' => $ukuran, 'lewat' => 'folder', 'pesan' => '');
        }

        return $this->_ambil_http($jenis, $nama);
    }

    /** Ambil lewat HTTP, langsung ditulis ke berkas sementara. */
    private function _ambil_http($jenis, $nama)
    {
        $dasar = $this->alamat($jenis);
        if ($dasar === '') {
            return $this->_gagal('The file was not found in the source folder, and no source URL is configured.', 'folder');
        }
        if (!function_exists('curl_init')) {
            return $this->_gagal('PHP cURL is not enabled on this server, so AR cannot fetch the file.', 'http');
        }

        $tmp = $this->_berkas_sementara();
        if ($tmp === '') {
            return $this->_gagal('Temporary folder is not writable.', 'http');
        }
        $fh = @fopen($tmp, 'wb');
        if (!$fh) {
            @unlink($tmp);
            return $this->_gagal('Temporary folder is not writable.', 'http');
        }

        // rawurlencode SELURUH nama: '%' di nama berkas memo harus jadi '%25',
        // kalau tidak Apache men-decode '%20' jadi spasi lalu 404. Aturan yang
        // sama dipakai aplikasi asalnya (memo_file_url_name).
        $ch = curl_init($dasar . rawurlencode($nama));
        curl_setopt_array($ch, array(
            CURLOPT_FILE           => $fh,
            CURLOPT_FOLLOWLOCATION => TRUE,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT        => 120,
            CURLOPT_USERAGENT      => 'AR-NAG/1.0 (+debit note attachment)',
            CURLOPT_FAILONERROR    => FALSE,
        ));
        if (defined('CURLOPT_MAXFILESIZE')) {
            curl_setopt($ch, CURLOPT_MAXFILESIZE, $this->maks_byte());
        }

        $ok    = curl_exec($ch);
        $kode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $salah = $ok === FALSE ? curl_error($ch) : '';
        curl_close($ch);
        fclose($fh);

        clearstatcache(TRUE, $tmp);
        $ukuran = is_file($tmp) ? (int) filesize($tmp) : 0;

        if ($salah !== '') {
            @unlink($tmp);
            return $this->_gagal('The source system could not be reached (' . $salah . ').', 'http');
        }
        if ($kode !== 200) {
            @unlink($tmp);
            // 404 di sini hampir selalu berarti barisnya ada di database tapi
            // berkasnya memang tidak pernah tersimpan di aplikasi asalnya.
            return $this->_gagal($kode === 404
                ? 'The file no longer exists in the source system.'
                : 'The source system returned HTTP ' . $kode . '.', 'http');
        }
        if ($ukuran <= 0) {
            @unlink($tmp);
            return $this->_gagal('The file is empty at the source.', 'http');
        }
        if ($ukuran > $this->maks_byte()) {
            @unlink($tmp);
            return $this->_gagal('The file is larger than ' . round($this->maks_byte() / 1048576) . ' MB.', 'http');
        }

        return array('ok' => TRUE, 'path' => $tmp, 'ukuran' => $ukuran, 'lewat' => 'http', 'pesan' => '');
    }

    /** Berkas sementara di folder tmp milik AR sendiri (bukan tmp sistem). */
    private function _berkas_sementara()
    {
        $folder = FCPATH . 'uploads/debitnote/tmp';
        if (!is_dir($folder) && !@mkdir($folder, 0755, TRUE)) {
            return '';
        }
        $nama = $folder . '/tarik_' . (function_exists('random_bytes')
            ? bin2hex(random_bytes(12))
            : md5(uniqid(mt_rand(), TRUE))) . '.part';
        return @touch($nama) ? $nama : '';
    }

    private function _gagal($pesan, $lewat = '')
    {
        return array('ok' => FALSE, 'path' => '', 'ukuran' => 0, 'lewat' => $lewat, 'pesan' => $pesan);
    }
}

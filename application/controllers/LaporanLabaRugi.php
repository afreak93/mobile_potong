<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LaporanLabaRugi extends CI_Controller
{
    private $currentUser = null;
    private $currentJwt  = null;

    public function __construct()
    {
        parent::__construct();
        $this->_requireAuth();
    }

    private function _requireAuth()
    {
        $jwtKey = $this->config->item('jwt_key');
        $token  = $this->session->userdata($jwtKey);

        if (empty($token)) {
            $this->_unauthorized();
            return;
        }

        try {
            $jwt = JWT::decode($token, $jwtKey);
        } catch (Exception $e) {
            $this->_unauthorized();
            return;
        }

        $expectedHash = $this->config->item('session_hash', 'ion_auth');
        if (empty($jwt->user_id) || (!empty($expectedHash) && ($jwt->ion_auth_session_hash ?? '') !== $expectedHash)) {
            $this->_unauthorized();
            return;
        }

        $user = $this->ion_auth->user($jwt->user_id)->row();
        if (!$user) {
            $this->_unauthorized();
            return;
        }

        $this->currentJwt  = $jwt;
        $this->currentUser = $user;
    }

    private function _unauthorized()
    {
        if ($this->input->is_ajax_request()) {
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success'  => false,
                    'message'  => 'Sesi login telah berakhir.',
                    'redirect' => site_url('auth/login'),
                ]));
            exit;
        }
        redirect('auth/login', 'refresh');
        exit;
    }

    public function index()
    {
        // Fetch available years from pre-aggregated yearly table (instant O(1))
        $tahunRows = $this->db
            ->select('tahun')
            ->order_by('tahun', 'DESC')
            ->get('rekap_laba_rugi_tahunan')
            ->result();

        $tahunList = [];
        foreach ($tahunRows as $r) {
            $tahunList[] = (int) $r->tahun;
        }
        $currentYear = (int) date('Y');
        if (!in_array($currentYear, $tahunList, true)) {
            array_unshift($tahunList, $currentYear);
        }

        $data = [
            'title'         => 'Laporan Laba Rugi | Chicken APP',
            'tahun_list'    => $tahunList,
            'tahun_aktif'   => $currentYear,
            'bulan_aktif'   => (int) date('n'),
            'csrf_name'     => $this->security->get_csrf_token_name(),
            'csrf_hash'     => $this->security->get_csrf_hash(),
        ];

        $this->load->view('laporan_laba_rugi', $data);
    }

    /**
     * Fast pre-aggregated report API — NEVER scans raw transaksi / transaksi_detail!
     */
    public function data()
    {
        $t0    = microtime(true);
        $mode  = strtolower(trim((string) $this->input->get('mode', true)));
        $tahun = (int) $this->input->get('tahun', true) ?: (int) date('Y');
        $bulan = (int) $this->input->get('bulan', true) ?: (int) date('n');

        if (!in_array($mode, ['harian', 'bulanan', 'tahunan'], true)) {
            $mode = 'harian';
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $shortBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $rows = [];
        $summary = [
            'total_penjualan' => 0,
            'total_pembelian' => 0,
            'laba_rugi'       => 0,
            'margin_persen'   => 0,
            'ekor_beli'       => 0,
            'kg_beli'         => 0.0,
            'ekor_jual'       => 0,
            'kg_jual'         => 0.0,
            'jml_tx_beli'     => 0,
            'jml_tx_jual'     => 0,
        ];

        if ($mode === 'harian') {
            $result = $this->db
                ->where('tahun', $tahun)
                ->where('bulan', $bulan)
                ->order_by('tanggal', 'DESC')
                ->get('rekap_laba_rugi_harian')
                ->result();

            foreach ($result as $r) {
                $jual = (float) $r->total_penjualan;
                $beli = (float) $r->total_pembelian;
                $laba = (float) $r->laba_rugi;

                $rows[] = [
                    'key'             => $r->tanggal,
                    'label'           => date('d', strtotime($r->tanggal)) . ' ' . ($shortBulan[(int) $r->bulan] ?? ''),
                    'full_label'      => date('d', strtotime($r->tanggal)) . ' ' . ($namaBulan[(int) $r->bulan] ?? '') . ' ' . $r->tahun,
                    'total_penjualan' => $jual,
                    'total_pembelian' => $beli,
                    'laba_rugi'       => $laba,
                    'ekor_beli'       => (int) $r->ekor_beli,
                    'kg_beli'         => (float) $r->kg_beli,
                    'ekor_jual'       => (int) $r->ekor_jual,
                    'kg_jual'         => (float) $r->kg_jual,
                    'jml_tx_beli'     => (int) $r->jml_tx_beli,
                    'jml_tx_jual'     => (int) $r->jml_tx_jual,
                ];

                $summary['total_penjualan'] += $jual;
                $summary['total_pembelian'] += $beli;
                $summary['laba_rugi']       += $laba;
                $summary['ekor_beli']       += (int) $r->ekor_beli;
                $summary['kg_beli']         += (float) $r->kg_beli;
                $summary['ekor_jual']       += (int) $r->ekor_jual;
                $summary['kg_jual']         += (float) $r->kg_jual;
                $summary['jml_tx_beli']     += (int) $r->jml_tx_beli;
                $summary['jml_tx_jual']     += (int) $r->jml_tx_jual;
            }
        } elseif ($mode === 'bulanan') {
            $result = $this->db
                ->where('tahun', $tahun)
                ->order_by('bulan', 'ASC')
                ->get('rekap_laba_rugi_bulanan')
                ->result();

            foreach ($result as $r) {
                $jual = (float) $r->total_penjualan;
                $beli = (float) $r->total_pembelian;
                $laba = (float) $r->laba_rugi;
                $b    = (int) $r->bulan;

                $rows[] = [
                    'key'             => $r->tahun . '-' . str_pad((string) $b, 2, '0', STR_PAD_LEFT),
                    'label'           => $shortBulan[$b] ?? (string) $b,
                    'full_label'      => ($namaBulan[$b] ?? (string) $b) . ' ' . $r->tahun,
                    'total_penjualan' => $jual,
                    'total_pembelian' => $beli,
                    'laba_rugi'       => $laba,
                    'ekor_beli'       => (int) $r->ekor_beli,
                    'kg_beli'         => (float) $r->kg_beli,
                    'ekor_jual'       => (int) $r->ekor_jual,
                    'kg_jual'         => (float) $r->kg_jual,
                    'jml_tx_beli'     => (int) $r->jml_tx_beli,
                    'jml_tx_jual'     => (int) $r->jml_tx_jual,
                ];

                $summary['total_penjualan'] += $jual;
                $summary['total_pembelian'] += $beli;
                $summary['laba_rugi']       += $laba;
                $summary['ekor_beli']       += (int) $r->ekor_beli;
                $summary['kg_beli']         += (float) $r->kg_beli;
                $summary['ekor_jual']       += (int) $r->ekor_jual;
                $summary['kg_jual']         += (float) $r->kg_jual;
                $summary['jml_tx_beli']     += (int) $r->jml_tx_beli;
                $summary['jml_tx_jual']     += (int) $r->jml_tx_jual;
            }
        } else {
            $result = $this->db
                ->order_by('tahun', 'DESC')
                ->get('rekap_laba_rugi_tahunan')
                ->result();

            foreach ($result as $r) {
                $jual = (float) $r->total_penjualan;
                $beli = (float) $r->total_pembelian;
                $laba = (float) $r->laba_rugi;

                $rows[] = [
                    'key'             => (string) $r->tahun,
                    'label'           => (string) $r->tahun,
                    'full_label'      => 'Tahun ' . $r->tahun,
                    'total_penjualan' => $jual,
                    'total_pembelian' => $beli,
                    'laba_rugi'       => $laba,
                    'ekor_beli'       => (int) $r->ekor_beli,
                    'kg_beli'         => (float) $r->kg_beli,
                    'ekor_jual'       => (int) $r->ekor_jual,
                    'kg_jual'         => (float) $r->kg_jual,
                    'jml_tx_beli'     => (int) $r->jml_tx_beli,
                    'jml_tx_jual'     => (int) $r->jml_tx_jual,
                ];

                $summary['total_penjualan'] += $jual;
                $summary['total_pembelian'] += $beli;
                $summary['laba_rugi']       += $laba;
                $summary['ekor_beli']       += (int) $r->ekor_beli;
                $summary['kg_beli']         += (float) $r->kg_beli;
                $summary['ekor_jual']       += (int) $r->ekor_jual;
                $summary['kg_jual']         += (float) $r->kg_jual;
                $summary['jml_tx_beli']     += (int) $r->jml_tx_beli;
                $summary['jml_tx_jual']     += (int) $r->jml_tx_jual;
            }
        }

        if ($summary['total_penjualan'] > 0) {
            $summary['margin_persen'] = round(($summary['laba_rugi'] / $summary['total_penjualan']) * 100, 1);
        }

        $elapsedMs = round((microtime(true) - $t0) * 1000, 2);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success'    => true,
                'mode'       => $mode,
                'tahun'      => $tahun,
                'bulan'      => $bulan,
                'elapsed_ms' => $elapsedMs,
                'summary'    => $summary,
                'rows'       => $rows,
            ]));
    }

    /**
     * Optional manual rebuild utility (only used if DB was edited outside triggers)
     */
    public function sinkron()
    {
        $res = [
            'success'   => false,
            'message'   => 'Gagal menyinkronkan rekap.',
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash(),
        ];

        if ($this->input->method() !== 'post') {
            return $this->output->set_content_type('application/json')->set_output(json_encode($res));
        }

        $this->db->trans_begin();
        $this->db->query("DELETE FROM rekap_laba_rugi_harian");
        $this->db->query("DELETE FROM rekap_laba_rugi_bulanan");
        $this->db->query("DELETE FROM rekap_laba_rugi_tahunan");

        $this->db->query("
            INSERT INTO rekap_laba_rugi_harian
                (tanggal, tahun, bulan, total_pembelian, total_penjualan, ekor_beli, kg_beli, ekor_jual, kg_jual, jml_tx_beli, jml_tx_jual)
            SELECT
                DATE(t.tanggal), YEAR(t.tanggal), MONTH(t.tanggal),
                COALESCE(SUM(CASE WHEN t.arah = 'BELI' THEN d.subtotal ELSE 0 END), 0),
                COALESCE(SUM(CASE WHEN t.arah = 'JUAL' THEN d.subtotal ELSE 0 END), 0),
                COALESCE(SUM(CASE WHEN t.arah = 'BELI' THEN d.ekor_neto ELSE 0 END), 0),
                COALESCE(SUM(CASE WHEN t.arah = 'BELI' THEN d.kg_neto ELSE 0 END), 0),
                COALESCE(SUM(CASE WHEN t.arah = 'JUAL' THEN d.ekor_neto ELSE 0 END), 0),
                COALESCE(SUM(CASE WHEN t.arah = 'JUAL' THEN d.kg_neto ELSE 0 END), 0),
                COUNT(DISTINCT CASE WHEN t.arah = 'BELI' THEN t.id END),
                COUNT(DISTINCT CASE WHEN t.arah = 'JUAL' THEN t.id END)
            FROM transaksi t
            LEFT JOIN transaksi_detail d ON d.transaksi_id = t.id
            WHERE t.status = 'FINAL'
            GROUP BY DATE(t.tanggal)
        ");

        $this->db->query("
            INSERT INTO rekap_laba_rugi_bulanan
                (tahun, bulan, total_pembelian, total_penjualan, ekor_beli, kg_beli, ekor_jual, kg_jual, jml_tx_beli, jml_tx_jual)
            SELECT
                tahun, bulan,
                SUM(total_pembelian), SUM(total_penjualan),
                SUM(ekor_beli), SUM(kg_beli),
                SUM(ekor_jual), SUM(kg_jual),
                SUM(jml_tx_beli), SUM(jml_tx_jual)
            FROM rekap_laba_rugi_harian
            GROUP BY tahun, bulan
        ");

        $this->db->query("
            INSERT INTO rekap_laba_rugi_tahunan
                (tahun, total_pembelian, total_penjualan, ekor_beli, kg_beli, ekor_jual, kg_jual, jml_tx_beli, jml_tx_jual)
            SELECT
                tahun,
                SUM(total_pembelian), SUM(total_penjualan),
                SUM(ekor_beli), SUM(kg_beli),
                SUM(ekor_jual), SUM(kg_jual),
                SUM(jml_tx_beli), SUM(jml_tx_jual)
            FROM rekap_laba_rugi_bulanan
            GROUP BY tahun
        ");

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $res['success'] = true;
            $res['message'] = 'Rekap laba rugi berhasil disinkronkan.';
        }

        return $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }
}

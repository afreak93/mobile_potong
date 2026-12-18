<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BeliAyam extends CI_Controller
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
                    'success' => false,
                    'message' => 'Sesi login telah berakhir. Silakan masuk kembali.',
                    'redirect' => site_url('auth/login'),
                ]));
            exit;
        }
        redirect('auth/login', 'refresh');
        exit;
    }

    private function _generateNomorNota()
    {
        $prefix = 'BL-' . date('Ymd') . '-';
        $row = $this->db->query(
            "SELECT nomor_nota FROM transaksi WHERE nomor_nota LIKE ? ORDER BY id DESC LIMIT 1",
            [$prefix . '%']
        )->row();

        $next = 1;
        if ($row && preg_match('/(\d+)$/', $row->nomor_nota, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function _getRecentPembelian($limit = 10)
    {
        $sql = "
            SELECT
                t.id,
                t.nomor_nota,
                t.tanggal,
                t.cara_bayar,
                t.jatuh_tempo,
                t.status,
                t.catatan,
                m.nama AS nama_pemasok,
                COALESCE(SUM(d.ekor_neto), 0) AS total_ekor,
                COALESCE(SUM(d.kg_neto), 0) AS total_kg,
                COALESCE(SUM(d.subtotal), 0) AS total_nominal,
                COALESCE((SELECT SUM(p.nominal) FROM pembayaran p WHERE p.transaksi_id = t.id), 0) AS total_bayar
            FROM transaksi t
            INNER JOIN mitra m ON m.id = t.mitra_id
            LEFT JOIN transaksi_detail d ON d.transaksi_id = t.id
            WHERE t.arah = 'BELI'
            GROUP BY t.id
            ORDER BY t.tanggal DESC, t.id DESC
            LIMIT ?
        ";

        return $this->db->query($sql, [(int) $limit])->result();
    }

    public function index()
    {
        $pemasok = $this->db
            ->where('pemasok', 1)
            ->where('aktif', 1)
            ->order_by('nama', 'ASC')
            ->get('mitra')
            ->result();

        $data = [
            'title'            => 'Beli Ayam Hidup | Chicken APP',
            'nomor_nota'       => $this->_generateNomorNota(),
            'pemasok_list'     => $pemasok,
            'recent_pembelian' => $this->_getRecentPembelian(10),
            'csrf_name'        => $this->security->get_csrf_token_name(),
            'csrf_hash'        => $this->security->get_csrf_hash(),
        ];

        $this->load->view('beli_ayam_form', $data);
    }

    public function simpan()
    {
        $res = [
            'success'   => false,
            'message'   => 'Gagal menyimpan transaksi pembelian.',
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash(),
        ];

        if ($this->input->method() !== 'post') {
            $res['message'] = 'Metode request tidak valid.';
            return $this->_json($res);
        }

        $modePemasok   = $this->input->post('mode_pemasok', true) ?: 'existing';
        $mitraId       = (int) $this->input->post('mitra_id', true);
        $pemasokBaru   = trim((string) $this->input->post('pemasok_baru_nama', true));
        $pemasokTelp   = trim((string) $this->input->post('pemasok_baru_telepon', true));
        $nomorNota     = trim((string) $this->input->post('nomor_nota', true));
        $tanggalInput  = trim((string) $this->input->post('tanggal', true));
        $caraBayar     = strtoupper(trim((string) $this->input->post('cara_bayar', true)));
        $jatuhTempo    = trim((string) $this->input->post('jatuh_tempo', true));
        $nominalDpRaw  = preg_replace('/[^\d]/', '', (string) $this->input->post('nominal_dp', true));
        $nominalDp     = $nominalDpRaw !== '' ? (int) $nominalDpRaw : 0;
        $catatan       = trim((string) $this->input->post('catatan', true));

        $jenisArr      = $this->input->post('jenis_ayam');
        $ekorBrutoArr  = $this->input->post('ekor_bruto');
        $kgBrutoArr    = $this->input->post('kg_bruto');
        $hargaArr      = $this->input->post('harga_per_kg');

        // 1. Validate supplier
        if ($modePemasok === 'new') {
            if ($pemasokBaru === '') {
                $res['message'] = 'Nama pemasok baru wajib diisi.';
                return $this->_json($res);
            }
        } else {
            if ($mitraId <= 0) {
                $res['message'] = 'Silakan pilih pemasok atau tambahkan pemasok baru.';
                return $this->_json($res);
            }
            $exists = $this->db->where('id', $mitraId)->get('mitra')->row();
            if (!$exists) {
                $res['message'] = 'Data pemasok tidak ditemukan.';
                return $this->_json($res);
            }
        }

        // 2. Validate nota & tanggal
        if ($nomorNota === '') {
            $nomorNota = $this->_generateNomorNota();
        }

        $cekNota = $this->db->where('nomor_nota', $nomorNota)->get('transaksi')->row();
        if ($cekNota) {
            $nomorNota = $this->_generateNomorNota();
        }

        $tanggal = date('Y-m-d H:i:s');
        if ($tanggalInput !== '') {
            $ts = strtotime(str_replace('T', ' ', $tanggalInput));
            if ($ts !== false) {
                $tanggal = date('Y-m-d H:i:s', $ts);
            }
        }

        // 3. Validate payment method & due date
        if (!in_array($caraBayar, ['TUNAI', 'HUTANG'], true)) {
            $caraBayar = 'TUNAI';
        }

        $jatuhTempoDb = null;
        if ($caraBayar === 'HUTANG') {
            if ($jatuhTempo !== '') {
                $tglDate = substr($tanggal, 0, 10);
                if ($jatuhTempo < $tglDate) {
                    $res['message'] = 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal transaksi.';
                    return $this->_json($res);
                }
                $jatuhTempoDb = $jatuhTempo;
            }
        }

        // 4. Validate detail items against DB CHECK constraints
        if (!is_array($jenisArr) || count($jenisArr) === 0) {
            $res['message'] = 'Minimal harus ada 1 baris detail ayam hidup.';
            return $this->_json($res);
        }

        $details    = [];
        $grandTotal = 0;
        $totalEkor  = 0;
        $totalKg    = 0.0;

        for ($i = 0; $i < count($jenisArr); $i++) {
            $baris = $i + 1;
            $jenis = strtoupper(trim((string) ($jenisArr[$i] ?? 'NORMAL')));
            if (!in_array($jenis, ['NORMAL', 'AFKIR'], true)) {
                $jenis = 'NORMAL';
            }

            $ekorBruto = (int) ($ekorBrutoArr[$i] ?? 0);
            $kgBruto   = (float) str_replace(',', '.', (string) ($kgBrutoArr[$i] ?? 0));
            $hargaRaw  = preg_replace('/[^\d]/', '', (string) ($hargaArr[$i] ?? '0'));
            $hargaKg   = (int) $hargaRaw;

            if ($ekorBruto < 1) {
                $res['message'] = "Baris #{$baris}: Jumlah ekor minimal 1 ekor.";
                return $this->_json($res);
            }
            if ($kgBruto <= 0) {
                $res['message'] = "Baris #{$baris}: Berat (kg) harus lebih dari 0.";
                return $this->_json($res);
            }
            if ($hargaKg <= 0) {
                $res['message'] = "Baris #{$baris}: Harga per kg harus lebih dari 0.";
                return $this->_json($res);
            }

            $kgNeto   = round($kgBruto, 3);
            $subtotal = (int) round($kgNeto * $hargaKg);

            $totalEkor  += $ekorBruto;
            $totalKg    += $kgNeto;
            $grandTotal += $subtotal;

            $details[] = [
                'jenis_ayam'   => $jenis,
                'ekor_bruto'   => $ekorBruto,
                'ekor_mati'    => 0,
                'kg_bruto'     => number_format($kgBruto, 3, '.', ''),
                'kg_mati'      => '0.000',
                'harga_per_kg' => $hargaKg,
            ];
        }

        if ($caraBayar === 'HUTANG' && $nominalDp > $grandTotal) {
            $res['message'] = 'Nominal DP tidak boleh melebihi total pembelian.';
            return $this->_json($res);
        }

        // 5. Execute Atomic Database Transaction
        $this->db->trans_begin();

        $namaPemasokFinal = '';
        if ($modePemasok === 'new') {
            $this->db->insert('mitra', [
                'nama'      => $pemasokBaru,
                'telepon'   => $pemasokTelp !== '' ? $pemasokTelp : null,
                'pemasok'   => 1,
                'pelanggan' => 0,
                'aktif'     => 1,
            ]);
            $mitraId = (int) $this->db->insert_id();
            $namaPemasokFinal = $pemasokBaru;
        } else {
            $mRow = $this->db->where('id', $mitraId)->get('mitra')->row();
            $namaPemasokFinal = $mRow ? $mRow->nama : 'Pemasok';
        }

        $this->db->insert('transaksi', [
            'nomor_nota'  => $nomorNota,
            'arah'        => 'BELI',
            'mitra_id'    => $mitraId,
            'tanggal'     => $tanggal,
            'cara_bayar'  => $caraBayar,
            'jatuh_tempo' => $jatuhTempoDb,
            'status'      => 'FINAL',
            'catatan'     => $catatan !== '' ? $catatan : null,
        ]);
        $transaksiId = (int) $this->db->insert_id();

        foreach ($details as $row) {
            $row['transaksi_id'] = $transaksiId;
            $this->db->insert('transaksi_detail', $row);
        }

        $totalBayar = 0;
        if ($caraBayar === 'TUNAI' && $grandTotal > 0) {
            $this->db->insert('pembayaran', [
                'transaksi_id' => $transaksiId,
                'jenis'        => 'TUNAI',
                'waktu_bayar'  => $tanggal,
                'nominal'      => $grandTotal,
                'kode_bayar'   => 'TUNAI-' . $nomorNota,
            ]);
            $totalBayar = $grandTotal;
        } elseif ($caraBayar === 'HUTANG' && $nominalDp > 0) {
            $this->db->insert('pembayaran', [
                'transaksi_id' => $transaksiId,
                'jenis'        => 'DP',
                'waktu_bayar'  => $tanggal,
                'nominal'      => $nominalDp,
                'kode_bayar'   => 'DP-' . $nomorNota,
            ]);
            $totalBayar = $nominalDp;
        }

        if ($this->db->trans_status() === false) {
            $err = $this->db->error();
            $this->db->trans_rollback();
            $res['message'] = 'Gagal menyimpan ke database: ' . ($err['message'] ?? 'Kesalahan transaksi.');
            return $this->_json($res);
        }

        $this->db->trans_commit();

        $res['success']   = true;
        $res['message']   = "Transaksi {$nomorNota} berhasil disimpan!";
        $res['next_nota'] = $this->_generateNomorNota();
        $res['transaksi'] = [
            'id'            => $transaksiId,
            'nomor_nota'    => $nomorNota,
            'nama_pemasok'  => $namaPemasokFinal,
            'mitra_id'      => $mitraId,
            'tanggal'       => $tanggal,
            'cara_bayar'    => $caraBayar,
            'total_ekor'    => $totalEkor,
            'total_kg'      => round($totalKg, 3),
            'total_nominal' => $grandTotal,
            'total_bayar'   => $totalBayar,
        ];

        return $this->_json($res);
    }

    private function _json($payload)
    {
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }
}

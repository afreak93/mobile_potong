<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AkunJurnalModel extends MY_Model
{
    public $table       = 'akun_jurnal';
    public $primary_key = 'id_akun_jurnal';
    public $label       = 'id_trx';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_akun_jurnal'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
    }


    // get dataTable
    function getData() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'id_trx';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'account';
        $dataOrder[$i++] = 'debet';
        $dataOrder[$i++] = 'kredit'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('id_trx')) )
        {
            $where[] = " LOWER(id_trx) LIKE '%".strtolower($this->input->post('id_trx'))."%'";
        }
        if( !empty($this->input->post('tgl_transaksi_start')) )
        {
            $where[] = " tgl_transaksi >= '". $this->input->post('tgl_transaksi_start') . "'";
        }
        if( !empty($this->input->post('tgl_transaksi_end')) )
        {
            $where[] = " tgl_transaksi <= '". $this->input->post('tgl_transaksi_end') . "'";
        }
        if( !empty($this->input->post('account')) )
        {
            $where[] = " LOWER(account) LIKE '%".strtolower($this->input->post('account'))."%'";
        }
        if( !empty($this->input->post('debet')) )
        {
            $where[] = " LOWER(debet) LIKE '%".strtolower($this->input->post('debet'))."%'";
        }
        if( !empty($this->input->post('kredit')) )
        {
            $where[] = " LOWER(kredit) LIKE '%".strtolower($this->input->post('kredit'))."%'";
        }

        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $result['total_rows'] = $this->db->query($q)->num_rows();

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY created_at DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }

    public function delete_transaksi($column,$id)
    {
        $this->db->where($column, $id);
        $this->db->delete('akun_jurnal');
        return $this->db->affected_rows();
    }

    public function JurnalBebanUsaha($id_trx,$subid,$tgl,$jml,$uraian,$typeBeban)
    {
       $dataarray = [[
                'id_trx'        => $subid,
                'sub_id_trx'    => $id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => $typeBeban,
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $subid,
                'sub_id_trx'    => $id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
        $this->db->insert_batch('akun_jurnal', $dataarray);
    }


    public function JurnalPenjualanCass($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Penjualan',
                'debet'         => '0',
                'kredit'        => $jml, 
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id               
            ]];
        $this->db->insert_batch('akun_jurnal', $dataarray);

    }

    public function JurnalPiutangPelanggan($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Piutang Dagang',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
      return $this->db->insert_batch('akun_jurnal', $dataarray);

    }

    public function JurnalSetoranKas($id_trx,$subid,$tgl,$jml,$uraian)
    {
         $dataarray = [
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => '0',
                'kredit'        => $jml,
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id  
            ];
        $this->db->insert('akun_jurnal', $dataarray);
        return $this->db->affected_rows();
    }
    
      public function JurnalPiutangPelangganLangsung($id_trx,$sub_id_trx,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $sub_id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $sub_id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Piutang Dagang',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
        return $dataarray;

    }

      public function JurnalPiutangPelangganLangsungParon($id_trx,$sub_id_trx,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $sub_id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'KasParon',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $sub_id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Piutang Dagang',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
        return $dataarray;

    }



    public function JurnalPotongPiutangPelanggan($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'PiutangDagang',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
      return $this->db->insert_batch('potong_akun_jurnal', $dataarray);

    }
       public function JurnalPotongPiutangPelangganLangsung($id_trx,$sub_id_trx,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $sub_id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $sub_id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'PiutangDagang',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
        return $dataarray;

    }

     public function JurnalPotongPiutangPelangganAwal($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'PiutangDagang',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
      return $this->db->insert_batch('potong_akun_jurnal', $dataarray);

    }

         public function JurnalPotongHutangSuplierAwal($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'HutangDagang',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
      return $this->db->insert_batch('potong_akun_jurnal', $dataarray);

    }

     public function JurnalPotongPembelianCass($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Pembelian',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => $jml,
                'kredit'        => '0', 
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id               
            ]];
        $this->db->insert_batch('potong_akun_jurnal', $dataarray);

    }


    public function JurnalPotongPenjualanCass($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Penjualan',
                'debet'         => $jml,
                'kredit'        => '0', 
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id               
            ]];
        $this->db->insert_batch('potong_akun_jurnal', $dataarray);

    }


    public function JurnalPotongPembayaranHutangDagang($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [
            // [
            //     'id_trx'        => $id_trx,
            //     'sub_id_trx'    => $subid,
            //     'tgl_transaksi' => $tgl,
            //     'uraian'        => $uraian,
            //     'account'       => 'Kas',
            //     'debet'         => $jml,
            //     'kredit'        => '0',
            //     'status'        => '1',
            //     'created_at'    => date('Y-m-d H:i:s'),
            //     'created_by'    => $this->jwt->user_id

            // ],
            [
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'HutangDagang',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
      return $this->db->insert_batch('potong_akun_jurnal', $dataarray);

    }

    public function JurnalPotongPembayaranHutangDagangLangsung($id_trx,$subid,$tgl,$jml,$uraian)
    {
        $dataarray = [
            // [
            //     'id_trx'        => $id_trx,
            //     'sub_id_trx'    => $subid,
            //     'tgl_transaksi' => $tgl,
            //     'uraian'        => $uraian,
            //     'account'       => 'Kas',
            //     'debet'         => $jml,
            //     'kredit'        => '0',
            //     'status'        => '1',
            //     'created_at'    => date('Y-m-d H:i:s'),
            //     'created_by'    => $this->jwt->user_id

            // ],
            [
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'HutangDagang',
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
      return $dataarray;

    }

      public function JurnalPotongBebanUsaha($id_trx,$subid,$tgl,$jml,$uraian,$typeBeban)
    {
       $dataarray = [[
                'id_trx'        => $subid,
                'sub_id_trx'    => $id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => $typeBeban,
                'debet'         => '0',
                'kredit'        => $jml,
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $subid,
                'sub_id_trx'    => $id_trx,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => $jml,
                'kredit'        => '0',
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id                
            ]];
        $this->db->insert_batch('potong_akun_jurnal', $dataarray);
    }


    public function delete_potong_transaksi($column,$id)
    {
        $this->db->where($column, $id);
        $this->db->delete('potong_akun_jurnal');
        return $this->db->affected_rows();
    }
    
      public function JurnalPotongSetoranKas($id_trx,$subid,$tgl,$jml,$uraian)
    {
         $dataarray = [
                'id_trx'        => $id_trx,
                'sub_id_trx'    => $subid,
                'tgl_transaksi' => $tgl,
                'uraian'        => $uraian,
                'account'       => 'Kas',
                'debet'         => $jml,
                'kredit'        => '0',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id  
            ];
        $this->db->insert('potong_akun_jurnal', $dataarray);
        return $this->db->affected_rows();
    }

}

/* End of file AkunJurnalModel.php */
/* Location: ./application/models/AkunJurnalModel.php */
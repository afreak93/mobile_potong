<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class HutangSuplierModel extends MY_Model
{
    public $view       = 'v_hutang_pembelian';
    public $primary_key = 'id_transaksi';
    public $label       = 'no_transaksi';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_barang'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterBarang'] = array('masterBarangModel','id_master_barang','master_barang_id');
        $this->has_one['satuan'] = array('satuanModel','id_satuan','satuan_id');
        $this->has_one['masterGroupHarga'] = array('masterGroupHargaModel','id_master_group_harga','master_group_id');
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
        $dataOrder[$i++] = 'id_transaksi';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'harga';
        $dataOrder[$i++] = 'stok_awal'; 
        $dataOrder[$i++] = 'sub_total'; 

        $q = "SELECT * FROM $this->view ";
        
        if( !empty($this->input->post('master_barang_id')) )
        {
            $where[] = " master_barang_id = ". $this->input->post('master_barang_id');
        }
        if( !empty($this->input->post('satuan_id')) )
        {
            $where[] = " satuan_id = ". $this->input->post('satuan_id');
        }
        if( !empty($this->input->post('master_group_id')) )
        {
            $where[] = " master_group_id = ". $this->input->post('master_group_id');
        }
        if( !empty($this->input->post('harga')) )
        {
            $where[] = " LOWER(harga) LIKE '%".strtolower($this->input->post('harga'))."%'";
        }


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

    public function cekHargaBarang($barangId,$satuanId,$groupId)
    {
        $where=array('master_barang_id' => $barangId ,'satuan_id' => $satuanId,'master_group_id' => $groupId);
        $this->db->where($where);
        $q=$this->db->get('master_harga_satuan');
        return $this->cekRow($q);
    }

    public function getTagihanSuplier($transaksiId)
    {
        $this->db->select('*');
        $this->db->from('transaksi_hutang');
        $this->db->join('transaksi', 'transaksi.id_transaksi = transaksi_hutang.transaksi_id', 'inner');
        $this->db->join('transaksi_type_detail', 'transaksi_type_detail.transaksi_id = transaksi.id_transaksi', 'inner');
        $this->db->join('master_suplier', 'master_suplier.id_master_suplier = transaksi_type_detail.objek_transaksi', 'inner');
        $this->db->where('jml_kredit', '0');
        $this->db->where('transaksi.id_transaksi', $transaksiId);
        $q=$this->db->get();
        return $this->cekRow($q);
    }
    public function getPembayaranSuplier($transaksiId)
    {
        $where=array('transaksi_id'=>$transaksiId,'jml_debet'=>'0');
        $this->db->where($where);
        $q=$this->db->order_by('tgl_transaksi','desc')->get('transaksi_hutang');
        return $this->cekRows($q);
    }

    public function getSisaHutangSuplier($transaksiId)
    {
        $q=$this->db->get_where('v_hutang_pembelian',array('id_transaksi'=>$transaksiId));
        return $this->cekRow($q)->sisa_hutang;
    }

     public function cekHutangSuplier()
    {
        $q=$this->db->get('v_hutang_pembelian');
        return $this->cekRows($q);
    }
}

/* End of file MasterHargaSatuanModel.php */
/* Location: ./application/models/MasterHargaSatuanModel.php */
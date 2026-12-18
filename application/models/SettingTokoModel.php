<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class SettingTokoModel extends MY_Model
{
    public $table       = 'setting_toko';
    public $primary_key = 'id_setting_toko';
    public $label       = 'nama_toko';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_setting_toko'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'nama_toko';
        $dataOrder[$i++] = 'alamat_toko';
        $dataOrder[$i++] = 'telepon_toko';
        $dataOrder[$i++] = 'nama_pemilik';
        $dataOrder[$i++] = 'logo_img'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nama_toko')) )
        {
            $where[] = " LOWER(nama_toko) LIKE '%".strtolower($this->input->post('nama_toko'))."%'";
        }
        if( !empty($this->input->post('alamat_toko')) )
        {
            $where[] = " LOWER(alamat_toko) LIKE '%".strtolower($this->input->post('alamat_toko'))."%'";
        }
        if( !empty($this->input->post('telepon_toko')) )
        {
            $where[] = " LOWER(telepon_toko) LIKE '%".strtolower($this->input->post('telepon_toko'))."%'";
        }
        if( !empty($this->input->post('nama_pemilik')) )
        {
            $where[] = " LOWER(nama_pemilik) LIKE '%".strtolower($this->input->post('nama_pemilik'))."%'";
        }
        if( !empty($this->input->post('logo_img')) )
        {
            $where[] = " LOWER(logo_img) LIKE '%".strtolower($this->input->post('logo_img'))."%'";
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

}

/* End of file SettingTokoModel.php */
/* Location: ./application/models/SettingTokoModel.php */
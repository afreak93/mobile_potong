<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ModulModel extends MY_Model
{
    public $table       = 'modul';
    public $primary_key = 'id_modul';
    public $label       = 'nama_modul';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_modul'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'nama_modul'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nama_modul')) )
        {
            $where[] = " LOWER(nama_modul) LIKE '%".strtolower($this->input->post('nama_modul'))."%'";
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

    public function getModulDropDown()
    {
        $data = $this->db->query("SELECT modul.id_modul,modul.nama_modul FROM `modul`
INNER JOIN menu ON menu.modul_id=modul.id_modul
INNER JOIN group_access ON group_access.menu_id = menu.id_menu
INNER JOIN users_groups ON users_groups.group_id = group_access.group_id
INNER JOIN users ON users.id= users_groups.user_id
WHERE users.id='".$this->jwt->user_id."'
GROUP BY modul.id_modul");

        $res = array();
        foreach ($data->result() as $d) 
        {
            $res[$d->id_modul] = $d->nama_modul;
        }
        
        return $res;
    }

}

/* End of file ModulModel.php */
/* Location: ./application/models/ModulModel.php */
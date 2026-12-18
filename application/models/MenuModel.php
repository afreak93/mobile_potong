<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MenuModel extends MY_Model
{

    public $table       = 'menu';
    public $primary_key = 'id_menu';
    public $label       = 'nama_menu';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_menu'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
    }

    public function getsubmenu($parentId,$groupId)
    {
        $q = $this->db->query("SELECT * FROM menu INNER JOIN group_access ON group_access.menu_id = menu.id_menu AND group_id = '$groupId' and parent = '$parentId'");
        return $q;
    }

    public function getParent($link)
    {
        $q = $this->db->query("SELECT parent FROM menu where link = '$link'");
        return $q->row()->parent;
    }
    
    // get total rows
    function get_limit_data($limit, $start) {
        $order     = $this->input->post('order');
        $dataorder = array();
        $where     = array();

        $i=0;
        $dataorder[$i++] = $this->primary_key;
        $dataorder[$i++] = 'nama_menu';
        $dataorder[$i++] = 'link';
        $dataorder[$i++] = 'icon';
        $dataorder[$i++] = 'parent';
        $dataorder[$i++] = 'order';
        $dataorder[$i++] = 'creation_by';
        $dataorder[$i++] = 'creation_date';
        $dataorder[$i++] = 'last_update_by';
        $dataorder[$i++] = 'last_update_date';
        if(!empty($this->input->post('nama_menu'))){
            $where['LOWER(nama_menu) LIKE'] = '%'.strtolower($this->input->post('nama_menu')).'%';
        }
        if(!empty($this->input->post('link'))){
            $where['LOWER(link) LIKE'] = '%'.strtolower($this->input->post('link')).'%';
        }
        if(!empty($this->input->post('icon'))){
            $where['LOWER(icon) LIKE'] = '%'.strtolower($this->input->post('icon')).'%';
        }
        if(!empty($this->input->post('parent'))){
            $where['LOWER(parent) LIKE'] = '%'.strtolower($this->input->post('parent')).'%';
        }
        if(!empty($this->input->post('order'))){
            $where['LOWER(order) LIKE'] = '%'.strtolower($this->input->post('order')).'%';
        }
        if(!empty($this->input->post('creation_by'))){
            $where['LOWER(creation_by) LIKE'] = '%'.strtolower($this->input->post('creation_by')).'%';
        }
        if(!empty($this->input->post('creation_date'))){
            $where['LOWER(creation_date) LIKE'] = '%'.strtolower($this->input->post('creation_date')).'%';
        }
        if(!empty($this->input->post('last_update_by'))){
            $where['LOWER(last_update_by) LIKE'] = '%'.strtolower($this->input->post('last_update_by')).'%';
        }
        if(!empty($this->input->post('last_update_date'))){
            $where['LOWER(last_update_date) LIKE'] = '%'.strtolower($this->input->post('last_update_date')).'%';
        }

        $this->where($where);
        $result['total_rows'] = $this->count_rows();
        
        $this->where($where);
        if ($order) {
            $this->order_by( $dataorder[$order[0]["column"]],  $order[0]["dir"]);
        }
        $this->limit($start, $limit);
        $result['get_db']=$this
                            ->get_all();
        return $result;
    }

}

/* End of file Menu_model.php */
/* Location: ./application/models/Menu_model.php */
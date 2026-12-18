<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AkunJurnal extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AkunJurnal';
        $this->areaUrl = site_url('akunJurnal/');
        
        $this->load->model([
            'akunJurnalModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AkunJurnal/vList');
    }

    public function getDatatable()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->akunJurnalModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_akun_jurnal;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->id_trx),
					$d->tgl_transaksi,
					$d->account,
					$d->debet,
					$d->kredit,
                    btnEditTable($id)
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function read($id=null)
    {
        $this->cek_read();

        $row = $this->akunJurnalModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AkunJurnal/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();

        $data['action']    = $this->areaUrl.'store';
        $this->template('AkunJurnal/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('id_trx','id trx','trim');
		if(!empty($this->input->post('tgl_transaksi')))
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim|callback_check_date_format');
        $this->form_validation->set_rules('account','account','trim');
        $this->form_validation->set_rules('debet','debet','trim');
        $this->form_validation->set_rules('kredit','kredit','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'id_trx' => $this->input->post('id_trx'),
                        'tgl_transaksi' => sys_date($this->input->post('tgl_transaksi')),
                        'account' => $this->input->post('account'),
                        'debet' => $this->input->post('debet'),
                        'kredit' => $this->input->post('kredit'),
                    );
            if ($this->akunJurnalModel->insert($data))
            {
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->akunJurnalModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_akun_jurnal'] = $row->id_akun_jurnal;
            $this->template('AkunJurnal/vEdit',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }   

    public function update()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_akun_jurnal');
        $this->form_validation->set_rules('id_akun_jurnal','id akun jurnal','required');
        $this->form_validation->set_rules('id_trx','id trx','trim');
		if(!empty($this->input->post('tgl_transaksi')))
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim|callback_check_date_format');
        $this->form_validation->set_rules('account','account','trim');
        $this->form_validation->set_rules('debet','debet','trim');
        $this->form_validation->set_rules('kredit','kredit','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'id_trx' => $this->input->post('id_trx'),
                        'tgl_transaksi' => sys_date($this->input->post('tgl_transaksi')),
                        'account' => $this->input->post('account'),
                        'debet' => $this->input->post('debet'),
                        'kredit' => $this->input->post('kredit'),
                    );

            $row = $this->akunJurnalModel->get($id);
            if ($row) 
            {
                if ($this->akunJurnalModel->update($data, $id))
                {
                    
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 


    public function destroy()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->akunJurnalModel->get($id);

            if ($row) {
                $this->akunJurnalModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AkunJurnal.php */
/* Location: ./application/controllers/AkunJurnal.php */
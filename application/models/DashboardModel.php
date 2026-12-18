<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DashboardModel extends MY_Model
{

    public function getTtlPenjulan()
    {
        $q = "SELECT
                sum( total ) AS ttl_penjualan,
                ( SELECT sum( total ) FROM `transaksi` WHERE type_transaksi_id = '5' ) ttl_penjualan_retur 
            FROM
                `transaksi` 
            WHERE
                type_transaksi_id = '3'";
        return $this->cekRow($this->db->query($q));
    }
    public function getTtlPembelian()
    {
        $q = "SELECT
                sum( total ) AS ttl_penjualan,
                ( SELECT sum( total ) FROM `transaksi` WHERE type_transaksi_id = '4' ) ttl_penjualan_retur 
            FROM
                `transaksi` 
            WHERE
                type_transaksi_id = '2'";
        return $this->cekRow($this->db->query($q));
    }

    public function getTtlHtgPembelian()
    {
        $q = "SELECT SUM(jml_debet)-SUM(jml_kredit) as ttlhutang FROM `transaksi_hutang`
            WHERE jenis_transaksi_hutang = 'HutangPembelian'";
        return $this->cekRow($this->db->query($q));
    }

    public function getTtlHtgPenjualan()
    {
          $q = "SELECT SUM(jml_kredit)-SUM(jml_debet) as ttlhutang FROM `transaksi_hutang`
          WHERE jenis_transaksi_hutang = 'HutangPenjualan'";
        return $this->cekRow($this->db->query($q));
    }

    public function totalbulanan()
    {
        $year= date('Y');
        $q = "SELECT MONTH
                ( tgl_transaksi ) AS bulan,
                sum( total ) AS jumlah_bulanan 
            FROM
                transaksi 
            WHERE
                type_transaksi_id = '3' 
                and YEAR(tgl_transaksi) = '$year'
            GROUP BY
                MONTH ( tgl_transaksi )
            ORDER BY
            MONTH ( tgl_transaksi )";
        return $this->cekRows($this->db->query($q));
    }

    public function JualTonBulanan()
    {
    	$year= date('Y');
    	$q = "SELECT MONTH( tgl_transaksi ) AS bulan, ROUND(((SUM(jml_kredit)-SUM(jml_debet))/20),2) AS jumlah_ton  FROM transaksi_detail INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id WHERE transaksi.type_transaksi_id in ('3','5') and YEAR(tgl_transaksi) = '$year'
    	GROUP BY MONTH(tgl_transaksi)
    	ORDER BY MONTH(tgl_transaksi)";
    	return $this->cekRows($this->db->query($q));
    }

    public function JualTonTahunan()
    {
    	$year= date('Y');
    	$q = "SELECT ROUND(((SUM(jml_kredit)-SUM(jml_debet))/20),2) AS jumlah_ton  FROM transaksi_detail INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id WHERE transaksi.type_transaksi_id in ('3','5') and YEAR(tgl_transaksi) = '$year'";
    	return $this->cekRow($this->db->query($q));
    }

  public function BeliTonTahunan()
    {
    	$year= date('Y');
        $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");

            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
            
    	$q = "SELECT ROUND(((SUM(jml_debet)-SUM(jml_kredit))/20),2) AS jumlah_ton  FROM transaksi_detail INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id WHERE transaksi.type_transaksi_id in ('2','4') and YEAR(tgl_transaksi) = '$year' and master_barang_id NOT IN  ($kondisi)";
    	return $this->cekRow($this->db->query($q));
    }
      public function BeliDocTahunan()
    {
        $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 

        $year= date('Y');
        $q = "SELECT (SUM(jml_debet)-SUM(jml_kredit)) AS jumlah_dus  FROM transaksi_detail INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id WHERE transaksi.type_transaksi_id in ('2','4') and YEAR(tgl_transaksi) = '$year' and master_barang_id in ($kondisi) ";
        return $this->cekRow($this->db->query($q));
    }


     public function BeliTonBulanan()
    {
    	$year= date('Y');
    	$q = "SELECT MONTH( tgl_transaksi ) AS bulan, ROUND(((SUM(jml_debet)-SUM(jml_kredit))/20),2) AS jumlah_ton_beli  FROM transaksi_detail INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id WHERE transaksi.type_transaksi_id in ('2','4') and YEAR(tgl_transaksi) = '$year'
    	GROUP BY MONTH(tgl_transaksi)
    	ORDER BY MONTH(tgl_transaksi)";
    	return $this->cekRows($this->db->query($q));
    }

        public function PengeluaranKasBulanan()
    {
        $year= date('Y');
        $q = "SELECT MONTH( tgl_transaksi ) AS bulan, ROUND(SUM(kredit),2) AS jumlah_pengeluaran  FROM akun_jurnal WHERE account in ('Kas') AND YEAR(tgl_transaksi) = '$year'
        GROUP BY MONTH(tgl_transaksi)
        ORDER BY MONTH(tgl_transaksi)";
        return $this->cekRows($this->db->query($q));
    }

         public function PenerimaanKasBulanan()
    {
        $year= date('Y');
        $q = "SELECT MONTH( tgl_transaksi ) AS bulan, ROUND(SUM(debet),2) AS jumlah_penerimaan  FROM akun_jurnal WHERE account in ('Kas') AND YEAR(tgl_transaksi) = '$year'
        GROUP BY MONTH(tgl_transaksi)
        ORDER BY MONTH(tgl_transaksi)";
        return $this->cekRows($this->db->query($q));
    }




    public function totalTypeTransaksi()
    {
        $year= date('Y');
        $q = "SELECT
                type_transaksi.nama_type_transaksi,
                COUNT( id_transaksi ) AS ttl 
            FROM
                `transaksi`
                INNER JOIN type_transaksi ON type_transaksi.id_type_transaksi = transaksi.type_transaksi_id 
            WHERE
                YEAR ( tgl_transaksi ) = '$year' 
            GROUP BY
                type_transaksi_id";
        return $this->cekRows($this->db->query($q));
    }

    public function daftarpeternakdoc()
    {
         $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
        $q="SELECT COUNT(*) as total_panen FROM
                (SELECT
                transaksi_detail.master_barang_id,
                transaksi_detail.nm_barang,
                transaksi.id_transaksi,
                DATE(transaksi.tgl_transaksi) AS tgl_transaksi,
                (SUM(jml_kredit)-SUM(jml_debet)) AS total_doc,
                ((SUM(jml_kredit)-SUM(jml_debet))*100) AS total_ayam,
                DATEDIFF(CURRENT_DATE(),transaksi.tgl_transaksi) as usia,
                master_pelanggan.id_master_pelanggan,
                master_pelanggan.nama AS nm_pelanggan
                 
                FROM
                    `transaksi_detail`
                    INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id
                    INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi 
                    LEFT JOIN master_pelanggan ON master_pelanggan.id_master_pelanggan = transaksi_type_detail.objek_transaksi
                WHERE
                    transaksi.type_transaksi_id IN ( '3', '5' ) 
                    -- and transaksi.id_transaksi NOT IN ('2201105024453225')
                    AND master_barang_id IN ($kondisi) AND DATEDIFF(CURRENT_DATE(),transaksi.tgl_transaksi) < 60
                GROUP BY transaksi.id_transaksi) doc ";
        return $this->cekRow($this->db->query($q));
    }

//REPORT
    public function Penjualan($tgl_awal,$tgl_akhir)
    {
        if($this->input->post('doc')){
            $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
            $q="SELECT SUM(subtotal_kredit) as penjualan_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='3' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir' and master_barang_id IN ($kondisi)";
        }else{
            $q="SELECT SUM(subtotal_kredit) as penjualan_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='3' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        }
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
    public function ReturPenjualan($tgl_awal,$tgl_akhir)
    {
        if ($this->input->post('doc')) {
            $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
             $q="SELECT SUM(subtotal_debet) as retur_penjualan_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='5' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir' and master_barang_id IN ($kondisi)";
        }else{
             $q="SELECT SUM(subtotal_debet) as retur_penjualan_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='5' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir' ";
        }
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
    public function persediaanAwal($tahun,$bulan)
    {
        if ($this->input->post('doc')) {
             $q="SELECT SUM(jumlah) as persediaan_awal FROM `persediaan_doc` WHERE type_persediaan = 'Awal' and  tahun ='$tahun' and bulan ='$bulan'";
        }else{
            $q="SELECT SUM(jumlah) as persediaan_awal FROM `persediaan` WHERE type_persediaan = 'Awal' and  tahun ='$tahun' and bulan ='$bulan'";
        }
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
    public function Pembelian($tgl_awal,$tgl_akhir)
    {
        if ($this->input->post('doc')) {
            $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
            $q="SELECT SUM(subtotal_debet) as pembelian_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='2' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir' and master_barang_id IN ($kondisi)"; 
        }else{
           $q="SELECT SUM(subtotal_debet) as pembelian_barang FROM `transaksi`  INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='2' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'"; 
        }
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
     public function StokAwal($tgl_awal,$tgl_akhir)
    {
        if ($this->input->post('doc')) {
             $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
            $q="SELECT SUM(subtotal_debet) as stok_awal FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='1' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir' and master_barang_id IN ($kondisi)";
        }else{
            $q="SELECT SUM(subtotal_debet) as stok_awal FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='1' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        }
       
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
      public function BebanPembelian($tgl_awal,$tgl_akhir)
    {
        if ($this->input->post('doc')) {
             $q = "select 0 as beban_pembelian";
        }else{
             $q="SELECT SUM(jumlah) as beban_pembelian FROM `beban` WHERE type_beban ='BebanPembelian' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        }
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
     public function ReturPembelian($tgl_awal,$tgl_akhir)
    {
        if ($this->input->post('doc')) {
             $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 
             $q="SELECT SUM(subtotal_kredit) as retur_pembelian_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='4' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir' and master_barang_id IN ($kondisi)";
        }else{
            $q="SELECT SUM(subtotal_kredit) as retur_pembelian_barang FROM `transaksi` INNER JOIN transaksi_detail ON transaksi_detail.transaksi_id = transaksi.id_transaksi WHERE type_transaksi_id ='4' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        }
       
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }
     public function PersediaanAkhir($tahun,$bulan)
    {
        if ($this->input->post('doc')) {
            $q="SELECT SUM(jumlah) as persediaan_akhir FROM `persediaan_doc` WHERE type_persediaan = 'Akhir' and  tahun ='$tahun' and bulan ='$bulan'";
        }else{
            $q="SELECT SUM(jumlah) as persediaan_akhir FROM `persediaan` WHERE type_persediaan = 'Akhir' and  tahun ='$tahun' and bulan ='$bulan'";
        }
        
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }

      public function BebanUsaha($tgl_awal,$tgl_akhir)
    {
        if ($this->input->post('doc')) {
            $q = "select 0 as beban_usaha";
        }else{
             $q="SELECT SUM(jumlah) as beban_usaha FROM `beban` WHERE type_beban ='BebanUsaha' and tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        }
       
        $result = $this->db->query($q);
        return $this->cekRow($result);
    }


    public function getLapPenjualan($tgl_awal,$tgl_akhir,$ket)
    {
        $q = "SELECT * FROM v_penjualan where tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        if($ket==''){
            $q .= "";
        }else {
            $q .= " AND keterangan ='$ket'";
        }
        $result = $this->db->query($q);
        return $this->cekRows($result);
    }
      public function getLapPembelian($tgl_awal,$tgl_akhir,$ket)
    {
        $q = "SELECT * FROM v_pembelian where tgl_transaksi BETWEEN '$tgl_awal' and '$tgl_akhir'";
        if($ket==''){
            $q .= "";
        }else {
            $q .= " AND keterangan ='$ket'";
        }
        $result = $this->db->query($q);
        return $this->cekRows($result);
    }

    public function getLapPiutang($pel,$ket)
    {
        $where     = array();
        $q = "SELECT hutang.* FROM
            (SELECT X.*, IF(selisih > 0,'JatuhTempo','Kurang') as jatuh_tempo FROM 
            (
            SELECT
                transaksi.id_transaksi,
                transaksi.no_transaksi,
                transaksi.tgl_transaksi,
                transaksi.tgl_jatuh_tempo,
                datediff(current_date(),transaksi.tgl_jatuh_tempo) as selisih,
                SUM( jml_kredit ) AS total_hutang,
                SUM( jml_debet ) AS total_bayar,
                SUM( jml_kredit ) - SUM( jml_debet ) AS sisa_hutang,
                master_pelanggan.nama 
            FROM
                transaksi_hutang
                INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_hutang.transaksi_id
                INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi
                INNER JOIN master_pelanggan ON master_pelanggan.id_master_pelanggan = transaksi_type_detail.objek_transaksi 
            WHERE
                transaksi_hutang.jenis_transaksi_hutang = 'HutangPenjualan' 
                AND transaksi.type_transaksi_id='3'
                GROUP BY transaksi.id_transaksi
                ORDER BY transaksi.id_transaksi 
            ) X
            WHERE X.sisa_hutang > 0
            ) hutang
            ";
        if (!empty($pel)) {
            $where[] = " nama='$pel'";
        }
        if (!empty($ket)) {
            $where[] = " jatuh_tempo='$ket'";
        }
         
         if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
        $result = $this->db->query($q);
        
        return $this->cekRows($result);
    }
    public function GetPiutangPelanggan()
    {
       $q = "SELECT hutang.nama FROM
            (SELECT X.*, IF(selisih > 0,'JatuhTempo','Kurang') as jatuh_tempo FROM 
            (
            SELECT
                transaksi.id_transaksi,
                transaksi.no_transaksi,
                transaksi.tgl_transaksi,
                transaksi.tgl_jatuh_tempo,
                datediff(current_date(),transaksi.tgl_jatuh_tempo) as selisih,
                SUM( jml_kredit ) AS total_hutang,
                SUM( jml_debet ) AS total_bayar,
                SUM( jml_kredit ) - SUM( jml_debet ) AS sisa_hutang,
                master_pelanggan.nama 
            FROM
                transaksi_hutang
                INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_hutang.transaksi_id
                INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi
                INNER JOIN master_pelanggan ON master_pelanggan.id_master_pelanggan = transaksi_type_detail.objek_transaksi 
            WHERE
                transaksi_hutang.jenis_transaksi_hutang = 'HutangPenjualan' 
                AND transaksi.type_transaksi_id='3'
                GROUP BY transaksi.id_transaksi
                ORDER BY transaksi.id_transaksi 
            ) X
            WHERE X.sisa_hutang > 0
            ) hutang
            GROUP BY nama
            ";
            $result = $this->db->query($q);
        return $this->cekRows($result);
    }

    public function getLapHutang($sup,$ket)
    {
        $where     = array();
        $q = "SELECT hutang.* FROM
        (SELECT X.*, IF(selisih > 0,'JatuhTempo','Kurang') as jatuh_tempo FROM 
        (SELECT
            transaksi.id_transaksi,
            transaksi.no_transaksi,
            transaksi.tgl_transaksi,
            transaksi.tgl_jatuh_tempo,
            datediff(current_date(),transaksi.tgl_jatuh_tempo) as selisih,
            SUM( jml_debet ) AS total_hutang,
            SUM( jml_kredit ) AS total_bayar,
            SUM( jml_debet ) - SUM( jml_kredit ) AS sisa_hutang,
            master_suplier.nm_suplier 
        FROM
            transaksi_hutang
            INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_hutang.transaksi_id
            INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi
            INNER JOIN master_suplier ON master_suplier.id_master_suplier = transaksi_type_detail.objek_transaksi 
        WHERE
            transaksi_hutang.jenis_transaksi_hutang = 'HutangPembelian' 
            AND transaksi.type_transaksi_id='2'
            GROUP BY transaksi.id_transaksi
            ORDER BY transaksi.id_transaksi ) X
            WHERE X.sisa_hutang > 0
            ) hutang
          
                    ";
        if (!empty($sup)) {
            $where[] = " nm_suplier='$sup'";
        }
        if (!empty($ket)) {
            $where[] = " jatuh_tempo='$ket'";
        }
         
         if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
        $result = $this->db->query($q);
        return $this->cekRows($result);
    }
     public function getHutangSuplier()
    {
       $q = "SELECT hutang.nm_suplier FROM
        (SELECT X.*, IF(selisih > 0,'JatuhTempo','Kurang') as jatuh_tempo FROM 
        (SELECT
            transaksi.id_transaksi,
            transaksi.no_transaksi,
            transaksi.tgl_transaksi,
            transaksi.tgl_jatuh_tempo,
            datediff(current_date(),transaksi.tgl_jatuh_tempo) as selisih,
            SUM( jml_debet ) AS total_hutang,
            SUM( jml_kredit ) AS total_bayar,
            SUM( jml_debet ) - SUM( jml_kredit ) AS sisa_hutang,
            master_suplier.nm_suplier 
        FROM
            transaksi_hutang
            INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_hutang.transaksi_id
            INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi
            INNER JOIN master_suplier ON master_suplier.id_master_suplier = transaksi_type_detail.objek_transaksi 
        WHERE
            transaksi_hutang.jenis_transaksi_hutang = 'HutangPembelian' 
            AND transaksi.type_transaksi_id='2'
            GROUP BY transaksi.id_transaksi
            ORDER BY transaksi.id_transaksi ) X
            WHERE X.sisa_hutang > 0
            ) hutang
            GROUP BY nm_suplier
                    ";
        $result = $this->db->query($q);
        return $this->cekRows($result);
    }


     public function getLapKas($tgl_awal,$tgl_akhir,$kasir)
    {
        $where     = array();

        $q = "SELECT uraian,tgl_transaksi,account,debet,kredit FROM `akun_jurnal` WHERE account ='Kas' AND tgl_transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir' AND status = '1'";
        if(!empty($kasir)){
         $q .= " AND created_by = '$kasir'";   
        }
        $result = $this->db->query($q);
        
        return $this->cekRows($result);
    }
      public function getTotalLapKas($tgl_awal,$tgl_akhir,$kasir)
    {
        $where     = array();
        $q = "SELECT (SUM(debet)-SUM(kredit)) AS total FROM `akun_jurnal` WHERE account ='Kas' AND tgl_transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir' AND status = '1'";
        if(!empty($kasir)){
         $q .= " AND created_by = '$kasir'";   
        }
        $result = $this->db->query($q);
        
        return $this->cekRow($result);
    }

    public function getUsers($id)
    {
        $q = "SELECT * FROM users";
        if($this->jwt->group_id != 1 )
        {
            $q .= " WHERE id = '$id' ";
        }
        $result = $this->db->query($q);
        return $this->cekRows($result);
    }
    
     function getDataDashboardPenjualan() 
    {
        $year = date('Y');
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'id_master_barang';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'keterangan'; 

        if( !empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'ton' )
        {
            $kolom = 'ROUND(((SUM(jml_kredit)-SUM(jml_debet))/20),2)';
        }elseif (!empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'sak') {
            $kolom = 'SUM( jml_kredit )- SUM( jml_debet )';
        }
        elseif (!empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'nominal') {
            $kolom = 'SUM( subtotal_kredit )- SUM( subtotal_debet )';
        }else{
            $kolom = 'ROUND(((SUM(jml_kredit)-SUM(jml_debet))/20),2)';
        }
       

        $q = "SELECT
    id_master_barang,
    nm_barang,
    SUM(JANUARI) AS JANUARI,
    SUM(FEBRUARI) AS FEBRUARI,
    SUM(MARET) AS MARET ,
    SUM(APRIL) AS APRIL,
    SUM(MEI) AS MEI,
    SUM(JUNI) AS JUNI,
    SUM(JULI) AS JULI,
    SUM(AGUSTUS) AS AGUSTUS,
    SUM(SEPTEMBER) AS SEPTEMBER,
    SUM(OKTOBER) AS OKTOBER,
    SUM(NOVEMBER) AS NOVEMBER,
    SUM(DESEMBER) AS DESEMBER,
    SUM(TOTAL_PENJUALAN) AS TOTAL_PENJUALAN
    
FROM
    (
    SELECT
        master_barang.id_master_barang,
        master_barang.nm_barang,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '1', $kolom, 0 ) AS JANUARI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '2', $kolom, 0 ) AS FEBRUARI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '3', $kolom, 0 ) AS MARET,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '4', $kolom, 0 ) AS APRIL,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '5', $kolom, 0 ) AS MEI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '6', $kolom, 0 ) AS JUNI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '7', $kolom, 0 ) AS JULI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '8', $kolom, 0 ) AS AGUSTUS,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '9', $kolom, 0 ) AS SEPTEMBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '10', $kolom, 0 ) AS OKTOBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '11', $kolom, 0 ) AS NOVEMBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '12', $kolom, 0 ) AS DESEMBER,
        $kolom AS TOTAL_PENJUALAN 
    FROM
        `transaksi_detail`
        INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id 
        INNER JOIN master_barang ON master_barang.id_master_barang = transaksi_detail.master_barang_id
    WHERE
        transaksi.type_transaksi_id IN ( '3', '5' ) 
        AND YEAR ( transaksi.tgl_transaksi ) = '$year' 
    GROUP BY
        MONTH ( transaksi.tgl_transaksi ),
        master_barang.id_master_barang
    ) barang 
";
        
        if( !empty($this->input->post('doc')))
        {
            $doc = $this->input->post('doc');
            foreach ($doc as $key => $v) {
                $fill[] = "'$v'";  
            }
            $fillDoc = implode(',', $fill);
            $where[] = "id_master_barang IN (".$fillDoc.")";
        }



        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
       
        

        $result['total_rows'] = $this->db->query($q)->num_rows();
         $q .= "GROUP BY id_master_barang";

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

    function getDataDashboardPembelian() 
    {
        $year = date('Y');
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'id_master_barang';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'keterangan'; 

        if( !empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'ton' )
        {
            $kolom = 'ROUND(((SUM(jml_debet)-SUM(jml_kredit))/20),2)';
        }elseif (!empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'sak') {
            $kolom = 'SUM( jml_debet )- SUM( jml_kredit )';
        }
        elseif (!empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'nominal') {
            $kolom = 'SUM( subtotal_debet )- SUM( subtotal_kredit )';
        }else{
            $kolom = 'ROUND(((SUM(jml_debet)-SUM(jml_kredit))/20),2)';
        }

        $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''";
       

        $q = "SELECT
    id_master_suplier,
    id_master_barang,
    nm_barang,
    SUM(JANUARI) AS JANUARI,
    SUM(FEBRUARI) AS FEBRUARI,
    SUM(MARET) AS MARET ,
    SUM(APRIL) AS APRIL,
    SUM(MEI) AS MEI,
    SUM(JUNI) AS JUNI,
    SUM(JULI) AS JULI,
    SUM(AGUSTUS) AS AGUSTUS,
    SUM(SEPTEMBER) AS SEPTEMBER,
    SUM(OKTOBER) AS OKTOBER,
    SUM(NOVEMBER) AS NOVEMBER,
    SUM(DESEMBER) AS DESEMBER,
    SUM(TOTAL_PENJUALAN) AS TOTAL_PENJUALAN
    
FROM
    (
    SELECT
        master_suplier.id_master_suplier,
        master_barang.id_master_barang,
        master_barang.nm_barang,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '1', $kolom, 0 ) AS JANUARI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '2', $kolom, 0 ) AS FEBRUARI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '3', $kolom, 0 ) AS MARET,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '4', $kolom, 0 ) AS APRIL,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '5', $kolom, 0 ) AS MEI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '6', $kolom, 0 ) AS JUNI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '7', $kolom, 0 ) AS JULI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '8', $kolom, 0 ) AS AGUSTUS,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '9', $kolom, 0 ) AS SEPTEMBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '10', $kolom, 0 ) AS OKTOBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '11', $kolom, 0 ) AS NOVEMBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '12', $kolom, 0 ) AS DESEMBER,
        $kolom AS TOTAL_PENJUALAN 
    FROM
        `transaksi_detail`
        INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id 
        INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id=transaksi.id_transaksi
        LEFT JOIN master_suplier ON master_suplier.id_master_suplier = transaksi_type_detail.objek_transaksi
        INNER JOIN master_barang ON master_barang.id_master_barang = transaksi_detail.master_barang_id
    WHERE
        master_barang_id NOT IN ($kondisi) AND
        transaksi.type_transaksi_id IN ( '2', '4' ) 
        AND YEAR ( transaksi.tgl_transaksi ) = '$year' 
    GROUP BY
        MONTH ( transaksi.tgl_transaksi ),
        master_barang.id_master_barang,
        master_suplier.id_master_suplier
    ) barang 
";
        
        if( !empty($this->input->post('doc')))
        {
            $doc = $this->input->post('doc');
            foreach ($doc as $key => $v) {
                $fill[] = "'$v'";  
            }
            $fillDoc = implode(',', $fill);
            $where[] = "id_master_barang IN (".$fillDoc.")";
        }

        if(!empty($this->input->post('suplier'))){
            $where[] = "id_master_suplier='".$this->input->post('suplier')."'";
        }

        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
       
        

        $result['total_rows'] = $this->db->query($q)->num_rows();
        if(empty($this->input->post('suplier'))){
            $q .= "GROUP BY id_master_barang";    
        }else{
            $q .= "GROUP BY id_master_barang, id_master_suplier";
        }
        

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

 function getDataDashboardPembelianDoc() 
    {
        $year = date('Y');
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'id_master_barang';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'keterangan'; 

        if( !empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'ton' )
        {
            $kolom = 'ROUND(((SUM(jml_debet)-SUM(jml_kredit))/20),2)';
        }elseif (!empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'sak') {
            $kolom = 'SUM( jml_debet )- SUM( jml_kredit )';
        }
        elseif (!empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'nominal') {
            $kolom = 'SUM( subtotal_debet )- SUM( subtotal_kredit )';
        }else{
            $kolom = 'ROUND(((SUM(jml_debet)-SUM(jml_kredit))),2)';
        }

        $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''";
       

        $q = "SELECT
    id_master_barang,
    nm_barang,
    SUM(JANUARI) AS JANUARI,
    SUM(FEBRUARI) AS FEBRUARI,
    SUM(MARET) AS MARET ,
    SUM(APRIL) AS APRIL,
    SUM(MEI) AS MEI,
    SUM(JUNI) AS JUNI,
    SUM(JULI) AS JULI,
    SUM(AGUSTUS) AS AGUSTUS,
    SUM(SEPTEMBER) AS SEPTEMBER,
    SUM(OKTOBER) AS OKTOBER,
    SUM(NOVEMBER) AS NOVEMBER,
    SUM(DESEMBER) AS DESEMBER,
    SUM(TOTAL_PENJUALAN) AS TOTAL_PENJUALAN
    
FROM
    (
    SELECT
        master_barang.id_master_barang,
        master_barang.nm_barang,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '1', $kolom, 0 ) AS JANUARI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '2', $kolom, 0 ) AS FEBRUARI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '3', $kolom, 0 ) AS MARET,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '4', $kolom, 0 ) AS APRIL,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '5', $kolom, 0 ) AS MEI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '6', $kolom, 0 ) AS JUNI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '7', $kolom, 0 ) AS JULI,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '8', $kolom, 0 ) AS AGUSTUS,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '9', $kolom, 0 ) AS SEPTEMBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '10', $kolom, 0 ) AS OKTOBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '11', $kolom, 0 ) AS NOVEMBER,
    IF
        ( MONTH ( transaksi.tgl_transaksi )= '12', $kolom, 0 ) AS DESEMBER,
        $kolom AS TOTAL_PENJUALAN 
    FROM
        `transaksi_detail`
        INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id 
        INNER JOIN master_barang ON master_barang.id_master_barang = transaksi_detail.master_barang_id
    WHERE
        master_barang_id  IN ($kondisi) AND
        transaksi.type_transaksi_id IN ( '2', '4' ) 
        AND YEAR ( transaksi.tgl_transaksi ) = '$year' 
    GROUP BY
        MONTH ( transaksi.tgl_transaksi ),
        master_barang.id_master_barang
    ) barang 
";
        
        if( !empty($this->input->post('doc')))
        {
            $doc = $this->input->post('doc');
            foreach ($doc as $key => $v) {
                $fill[] = "'$v'";  
            }
            $fillDoc = implode(',', $fill);
            $where[] = "id_master_barang IN (".$fillDoc.")";
        }



        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
       
        

        $result['total_rows'] = $this->db->query($q)->num_rows();
         $q .= "GROUP BY id_master_barang";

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


function getDataDashboardPiutang() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
       
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'sisa_hutang'; 

        $q = "SELECT hutang.* from ( SELECT id_master_pelanggan,nama, SUM(sisa_hutang) as sisa_hutang FROM v_hutang_penjualan WHERE sisa_hutang > 0
        GROUP BY id_master_pelanggan) hutang";
        
        if( !empty($this->input->post('fsearch')) )
        {
            $where[] = " LOWER(nama) LIKE '%".strtolower($this->input->post('fsearch'))."%'";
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
            $q .= " ORDER BY sisa_hutang DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }

function getDataDashboardPanenDoc() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
       
        $dataOrder[$i++] = 'id_transaksi';
        $dataOrder[$i++] = 'master_barang_id';
        $dataOrder[$i++] = 'total_doc';
        $dataOrder[$i++] = 'total_ayam';
        $dataOrder[$i++] = 'usia';
        $dataOrder[$i++] = 'nm_pelanggan';

          $docId = $this->db->query("SELECT master_barang_id FROM master_barang_doc");
            $masterBarangId = array();
            foreach ($docId->result() as $value) {
                $masterBarangId[] = "'$value->master_barang_id'"; 
            }
            $kond = implode(',',$masterBarangId); 
            $kondisi = ($docId->num_rows() > 0 ) ? $kond : "''"; 

        $q = "SELECT * FROM
                (SELECT
                transaksi_detail.master_barang_id,
                transaksi_detail.nm_barang,
                transaksi.id_transaksi,
                DATE(transaksi.tgl_transaksi) AS tgl_transaksi,
                (SUM(jml_kredit)-SUM(jml_debet)) AS total_doc,
                ((SUM(jml_kredit)-SUM(jml_debet))*100) AS total_ayam,
                DATEDIFF(CURRENT_DATE(),transaksi.tgl_transaksi) as usia,
                master_pelanggan.id_master_pelanggan,
                master_pelanggan.nama AS nm_pelanggan
                 
                FROM
                    `transaksi_detail`
                    INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id
                    INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi 
                    LEFT JOIN master_pelanggan ON master_pelanggan.id_master_pelanggan = transaksi_type_detail.objek_transaksi
                WHERE
                    transaksi.type_transaksi_id IN ( '3', '5' ) 
                    -- and transaksi.id_transaksi NOT IN ('2201105024453225')
                    AND master_barang_id IN ($kondisi) AND DATEDIFF(CURRENT_DATE(),transaksi.tgl_transaksi) < 60
                GROUP BY transaksi.id_transaksi) doc ";
        
      
        if( !empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'pantau' )
        {
            $where[] = "usia BETWEEN '25' and '29'";
        }
        if( !empty($this->input->post('jenisview')) && $this->input->post('jenisview') == 'panen' )
        {
            $where[] = "usia > '30'";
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
            $q .= " ORDER BY sisa_hutang DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }



     public function getTtlHtgPotongPembelian()
    {
        $this->db->select('SUM(sisa_hutang) as ttlhutang');
        $q = $this->db->get('v_potong_hutang_pembelian');
        return $this->cekRow($q);
    }
      public function getTtlHtgPotongPenjualan()
    {
        $this->db->select('SUM(sisa_hutang) as ttlhutang');
        $q = $this->db->get('v_potong_hutang_penjualan');
        return $this->cekRow($q);
    }

    function getDataDashboardPotongPiutang() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
       
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'sisa_hutang'; 

        $q = "SELECT id_potong_pelanggan as id_master_pelanggan,nama_pelanggan as nama,sum(sisa_hutang) as sisa_hutang FROM v_potong_hutang_penjualan ";
        
        if( !empty($this->input->post('fsearch')) )
        {
            $where[] = " LOWER(nama_pelanggan) LIKE '%".strtolower($this->input->post('fsearch'))."%'";
        }

        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
         $q .= "GROUP BY id_potong_pelanggan";

        $result['total_rows'] = $this->db->query($q)->num_rows();

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY sisa_hutang DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }



    function getDataDashboardPotongHutang() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
       
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'sisa_hutang'; 

        $q = "SELECT id_potong_suplier as id_master_pelanggan,nama_suplier as nama,sum(sisa_hutang) as sisa_hutang FROM v_potong_hutang_pembelian ";
        
        if( !empty($this->input->post('fsearch')) )
        {
            $where[] = " LOWER(nama_suplier) LIKE '%".strtolower($this->input->post('fsearch'))."%'";
        }

        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
         $q .= "GROUP BY id_potong_suplier";

        $result['total_rows'] = $this->db->query($q)->num_rows();

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY sisa_hutang DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }
    
    
    
      public function getTotalPotonganLapKas($tgl_awal,$tgl_akhir,$kasir)
    {
        $where     = array();
        $q = "SELECT (SUM(kredit)-SUM(debet)) AS total FROM `potong_akun_jurnal` WHERE account ='Kas' AND tgl_transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir' AND status = '1'";
        if(!empty($kasir)){
         $q .= " AND created_by = '$kasir'";   
        }
        $result = $this->db->query($q);
        
        return $this->cekRow($result);
    }




     public function getPotonganLapKas($tgl_awal,$tgl_akhir,$kasir)
    {
        $where     = array();

        $q = "SELECT uraian,tgl_transaksi,account,ROUND(debet,2) as debet,ROUND(kredit,2) as kredit FROM `potong_akun_jurnal` WHERE account ='Kas' AND tgl_transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir' AND status = '1'";
        if(!empty($kasir)){
         $q .= " AND created_by = '$kasir'";   
        }
        $result = $this->db->query($q);
        
        return $this->cekRows($result);
    }

        public function PotongJualTonBulanan()
    {
        $year= date('Y');
        $q = "SELECT MONTH( tgl_transaksi ) AS bulan, ROUND(((SUM(jml))/1000),2) AS jumlah_ton  FROM potong_transaksi_detail INNER JOIN potong_transaksi ON potong_transaksi.id_potong_transaksi = potong_transaksi_detail.potong_transaksi_id WHERE potong_transaksi_detail.jns_trx in ('2') and YEAR(tgl_transaksi) = '$year'
        GROUP BY MONTH(potong_transaksi.tgl_transaksi)
        ORDER BY MONTH(potong_transaksi.tgl_transaksi)";
        return $this->cekRows($this->db->query($q));
    }

       public function PotongBeliTonBulanan()
    {
        $year= date('Y');
        $q = "SELECT MONTH( tgl_transaksi ) AS bulan, ROUND(((SUM(jml))/1000),2) AS jumlah_ton_beli  FROM potong_transaksi_detail INNER JOIN potong_transaksi ON potong_transaksi.id_potong_transaksi = potong_transaksi_detail.potong_transaksi_id WHERE potong_transaksi_detail.jns_trx in ('1') and YEAR(tgl_transaksi) = '$year'
        GROUP BY MONTH(potong_transaksi.tgl_transaksi)
        ORDER BY MONTH(potong_transaksi.tgl_transaksi)";
        return $this->cekRows($this->db->query($q));
    }


       public function getPotonganLapPembelian($tgl_awal,$tgl_akhir,$suplier)
    {
        $where     = array();

        $q = "SELECT tgl_transaksi,nota,nm_barang,jml_ayam,harga,jml,subtotal FROM `v_potong_pembelian` WHERE tgl_transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        if(!empty($suplier)){
         $q .= " AND id_potong_suplier = '$suplier'";   
        }
         $q .= " ORDER BY tgl_transaksi";
        $result = $this->db->query($q);
        
        return $this->cekRows($result);
    }













}

/* End of file GroupsModel.php */
/* Location: ./application/models/GroupsModel.php */
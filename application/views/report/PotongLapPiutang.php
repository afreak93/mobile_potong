<style type="text/css" media="screen">

    /* ===== TABLE MODERN ===== */
.nota-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
    font-size: 13px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

/* HEADER */
.nota-table thead tr {
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
}

.nota-table thead th {
    padding: 12px;
    text-align: center;
    font-weight: 600;
    color: #333;
    border-bottom: 1px solid #e5e7eb;
}

/* BODY */
.nota-table tbody td {
    padding: 12px 10px;
    border-bottom: 1px solid #f1f1f1;
}

/* ZEBRA */
.nota-table tbody tr:nth-child(even) {
    background: #fafafa;
}

/* HOVER */
.nota-table tbody tr:hover {
    background: #eef2ff;
    transition: 0.2s;
}

/* TEXT */
.text-right {
    text-align: right;
    font-weight: 500;
}

/* SALDO */
.nota-table td b {
    color: #3f51b5;
}

/* CARD */
.nota-block {
    background: #fff;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

/* HEADER NOTA */
.nota-header {
    font-weight: 600;
    margin-bottom: 12px;
    font-size: 14px;
    color: #222;
    border-left: 4px solid #3f51b5;
    padding-left: 10px;
}

/* ===== TAMBAHAN ELEGAN ===== */
.laporan-container {
    min-height: 250px;
}

.empty-state {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 250px;
    text-align: center;
    color: #777;
}

.empty-icon {
    font-size: 40px;
    margin-bottom: 10px;
    opacity: 0.7;
}

.empty-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.empty-subtitle {
    font-size: 13px;
    margin-top: 5px;
    color: #888;
}

.loading-state {
    text-align: center;
    padding: 30px;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #eee;
    border-top: 4px solid #3f51b5;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: auto;
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}

/* ANIMASI HASIL */
#hasilLaporan .nota-block {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}


/* ===== RESPONSIVE TABLE (ASLI KAMU) ===== */
@media 
only screen and (max-width: 760px),
(min-device-width: 768px) and (max-device-width: 1024px)  {

.content .portlet .portlet-body .tabel-mobile table { display: block; }
.content .portlet .portlet-body .tabel-mobile thead{ display: block; }
.content .portlet .portlet-body .tabel-mobile tbody{ display: block; }
.content .portlet .portlet-body .tabel-mobile th{ display: block; }
.content .portlet .portlet-body .tabel-mobile td{ display: block; }
.content .portlet .portlet-body .tabel-mobile tr{ display: block; }

.content .portlet .portlet-body .tabel-mobile  thead tr { 
    position: absolute;
    top: -9999px;
    left: -9999px;
}

.content .portlet .portlet-body .tabel-mobile  tr { border: 1px solid #ccc; }

.content .portlet .portlet-body .tabel-mobile  td { 
    border: none;
    border-bottom: 1px solid #eee; 
    position: relative;
    padding-left: 50%; 
    text-align: center; 
    font-size: 10px;
}

.content .portlet .portlet-body .tabel-mobile td:before { 
    position: absolute;
    top: 6px;
    left: 6px;
    width: 45%; 
    padding-right: 10px; 
    white-space: nowrap;
}

.content .portlet .portlet-body .tabel-mobile td:nth-of-type(1):before { content: "Tanggal";}
.content .portlet .portlet-body .tabel-mobile td:nth-of-type(2):before { content: "Uraian";}
.content .portlet .portlet-body .tabel-mobile td:nth-of-type(3):before { content: "Akun";}
.content .portlet .portlet-body .tabel-mobile td:nth-of-type(4):before { content: "Penerimaan";}
.content .portlet .portlet-body .tabel-mobile td:nth-of-type(5):before { content: "Pengeluaran";}
}



@media print {
    body {
        font-size: 12px;
    }

    .nota-block {
        box-shadow: none !important;
        border: 1px solid #ddd;
    }

    .nota-header {
        border-left: none;
    }
}

/* ===== TOOLBAR ACTION ===== */
.toolbar-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* BUTTON SEARCH */
.btn-search {
    background: #3f51b5;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    transition: 0.2s;
}

.btn-search:hover {
    background: #32408f;
}

/* BUTTON EXPORT */
.btn-export {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #ff5252, #e53935);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 500;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    transition: all 0.25s ease;
}

.btn-export:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    background: linear-gradient(135deg, #ff6b6b, #d32f2f);
}

/* ICON SIZE */
.btn-export i {
    font-size: 14px;
}
</style>


<section class='content'>
<div class='col-md-12'>
<div class='portlet light portlet-fit portlet-datatable bordered'>

<!-- <div class='portlet-title'> -->
    <div class='portlet-title' style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">

<div class="caption font-dark" style="flex:1;">
    <form id="form-filter" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">

        <div class="input-group input-large date-picker input-daterange">
            <input type="text" class="form-control" name="from" required value="<?= date('d-m-Y') ?>">
            <span class="input-group-addon"> sampai </span>
            <input type="text" class="form-control" name="to" required value="<?= date('d-m-Y') ?>">
        </div>

        <div class="input-group input-large">
            <select name='potong_pelanggan_id' id='potong_pelanggan_id'
                class='form-control select2-ajax'
                data-url='<?php echo site_url('Form/dd/PotongPelangganModel')?>' required>
            </select>
        </div>

        <button class="btn btn-primary btn-search">
            <i class="icon-magnifier"></i>
        </button>

    </form>
</div>

<div class="toolbar-actions">
    <button onclick="exportPDF()" class="btn-export">
        <i class="fa fa-file-pdf-o"></i>
        <span>Export PDF</span>
    </button>
</div>


</div>


<div class='portlet-body' style="padding:25px;">
    
    <div id="hasilLaporan" class="laporan-container">
        <div class="empty-state">
            <div class="empty-icon">📊</div>
            <div class="empty-title">Belum Ada Data</div>
            <div class="empty-subtitle">
                Silakan pilih filter terlebih dahulu
            </div>
        </div>
    </div>

</div>

</div>
</div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
$('#form-filter').submit(function(e){
    e.preventDefault();

    $.ajax({
        url: '<?= site_url("PotongLapPiutang/cekPiutang") ?>',
        type: 'GET',
        data: $(this).serialize(),

        beforeSend: function(){
            $('#hasilLaporan').html(`
                <div class="loading-state">
                    <div class="spinner"></div>
                    <div>Memuat data...</div>
                </div>
            `);
        }
    })
    .done(function(res){

        if(res.length == 0){
            $('#hasilLaporan').html(`
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <div class="empty-title">Tidak Ada Data</div>
                    <div class="empty-subtitle">
                        Coba ubah filter pencarian
                    </div>
                </div>
            `);
            return;
        }

        var html = "";

        $.each(res, function(i, nota){

            var h = nota.header;

            html += "<div class='nota-block'>";

            html += "<div class='nota-header'>" +
                "No: "+h.nota+
                " | Tgl: "+tglid(h.tgl)+
                " | Tonase: "+h.tonase+
                " | Harga: "+idr(h.harga)+
                " | Subtotal: "+idr(h.subtotal)+
            "</div>";

          html += "<table class='nota-table'>" +
    "<thead><tr>" +
        "<th>Tanggal</th>" +
        "<th>Hutang</th>" +
        "<th>Bayar</th>" +
        "<th>Sisa</th>" +
    "</tr></thead><tbody>";

$.each(nota.detail, function(x, d){

    html += "<tr>" +
        "<td>"+tglid(d.tgl)+"</td>" +
        "<td class='text-right'>"+(d.kredit > 0 ? idr(d.kredit) : '')+"</td>" +
        "<td class='text-right'>"+(d.debet > 0 ? idr(d.debet) : '')+"</td>" +
        "<td class='text-right'><b>Rp "+idr(d.saldo)+"</b></td>" +
    "</tr>";

});

html += "</tbody></table>";

            html += "</table>";

            var warna = nota.keterangan.includes('Lunas') ? 'green' : 'red';

            html += "<div style='margin-top:8px;font-weight:bold;color:"+warna+"'>" +
                "Keterangan: "+nota.keterangan+
            "</div>";

            html += "</div>";
        });

        $('#hasilLaporan').html(html);

    })
    .fail(function(){
        $('#hasilLaporan').html(`
            <div class="empty-state">
                <div class="empty-icon">⚠️</div>
                <div class="empty-title">Terjadi Kesalahan</div>
                <div class="empty-subtitle">
                    Silakan coba lagi
                </div>
            </div>
        `);
    });
});

function idr(angka){
    if(!angka) return 0;
    return parseInt(angka).toLocaleString('id-ID');
}

function tglid(tgl){
    if(!tgl) return '';

    var bulan = [
        "Jan","Feb","Mar","Apr","Mei","Jun",
        "Jul","Ags","Sep","Okt","Nov","Des"
    ];

    var x = tgl.split(/[-\/]/);

    // handle format: yyyy-mm-dd ATAU dd-mm-yyyy
    var tahun = x[0].length == 4 ? x[0] : x[2];
    var bulanIndex = x[0].length == 4 ? x[1]-1 : x[1]-1;
    var hari = x[0].length == 4 ? x[2] : x[0];

    return parseInt(hari) + " " + bulan[bulanIndex] + " " + tahun;
}

function exportPDF(){

    var element = document.getElementById('hasilLaporan');

    if(element.innerText.trim() === '' || element.innerText.includes('Belum Ada Data')){
        alert('Tidak ada data untuk di export');
        return;
    }

    var opt = {
        margin:       0.5,
        filename:     'Laporan_Piutang_'+new Date().getTime()+'.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save();
}

$('.input-daterange').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true,
    orientation: "bottom auto",  // ini bikin muncul di bawah, auto menyesuaikan
});
</script>
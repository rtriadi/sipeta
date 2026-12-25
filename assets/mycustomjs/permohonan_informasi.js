//let url = window.location.pathname;
let url;
let base_url = location.protocol + "//" + location.host + "/" + firsts + "/permohonaninformasi";
let status = 'tambah';

var table = $('#data-table').DataTable({
    processing: true,
    serverSide: true,
    bDestroy: true,
    responsive: true,
    ajax: {
        url: base_url + "/show",
        type: "POST",
        data: {},
    },
    columnDefs: [{
        targets: [0, -1],
        orderable: false,
    },
    {
        targets: [0, -1],
    },
    {
        width: '25%',
        targets: [-1],
    },
    {
        className: "dt-nowrap text-center",
        targets: [-1],
    }
    ]
})

function tambah() {
    status = 'tambah';
    $('.modal-title').text('Tambah Permohonan Informasi');
    $('#modal_form').modal('show');
    $('#bulan').removeAttr('readonly');
    $('#tahun').removeAttr('readonly');
    $('#prosedur_permohonan').removeAttr('readonly');
    $('#jenis_informasi').removeAttr('readonly');
    $('#form-permohonan-informasi')[0].reset();
}

function edit(id) {
    status = 'edit';
    $('.modal-title').text('Edit Permohonan Informasi');
    $('#modal_form').modal('show');
    $('#bulan').attr('readonly', 'readonly');
    $('#tahun').attr('readonly', 'readonly');
    $('#prosedur_permohonan').attr('readonly', 'readonly');
    $('#jenis_informasi').attr('readonly', 'readonly');
    $('#id').val(id);
    $.ajax({
        url: base_url + '/edit/' + id,
        type: 'POST',
        dataType: 'JSON',
        data: $('#form-permohonan-informasi').serialize(),
        success: function (x) {
            if (x.sukses == true) {
                $('#bulan').val(x.data.bulan);
                $('#tahun').val(x.data.tahun);
                $('#prosedur_permohonan').val(x.data.prosedur_permohonan);
                $('#jenis_informasi').val(x.data.jenis_informasi);
                $('#jumlah_permohonan').val(x.data.jumlah_permohonan);
                $('#non_hakim').val(x.data.non_hakim);
                $('#waktu_rata2_pelayanan').val(x.data.waktu_rata2_pelayanan);
                $('#sepenuhnya').val(x.data.sepenuhnya);
                $('#sebagian').val(x.data.sebagian);
                $('#jumlah_permohonan_ditolak').val(x.data.jumlah_permohonan_ditolak);
                $('#rahasia').val(x.data.rahasia);
                $('#belum_selesai').val(x.data.belum_selesai);
                $('#lainnya').val(x.data.lainnya);
            }
        }
    });
}

function hapus(id) {
    swal({
        title: "Hapus data ini?",
        text: "Data akan dihapus permanen!",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
        closeOnConfirm: false,
        closeOnCancel: false
    },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: base_url + '/destroy',
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        id: id
                    },
                    error: function () {
                        swal("Gagal!", "Data gagal dihapus", "error");
                    },
                    success: function (data) {
                        table.ajax.reload();
                        swal("Berhasil!", "Data berhasil dihapus!", "success");
                    }
                });
            } else {
                swal("Gagal!", "Data tidak jadi dihapus", "error");
            }
        });
}

function proses() {
    if (status == 'tambah') {
        url = base_url + "/store";
    } else if (status == 'edit') {
        url = base_url + "/update";
    } else {
        url = base_url + "/destroy";
    }
    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'JSON',
        data: $('#form-permohonan-informasi').serialize(),
        success: function (x) {
            if (x.sukses == true) {
                table.ajax.reload();
                swal("Berhasil!", "Data berhasil disimpan", "success");
                $('#modal_form').modal('hide');
            }
            if (x.sukses == false) {
                swal("Gagal!", "Data sudah pernah dibuat", "error");
                $('#modal_form').modal('hide');
            }
        }
    });
}

function detail(id) {
    $('.modal-title').text('Detail Permohonan Informasi');
    $('#modal_detail').modal('show');
    $.ajax({
        url: base_url + '/edit/' + id,
        type: 'POST',
        dataType: 'JSON',
        success: function (x) {
            if (x.sukses == true) {
                $('.bulan').text(x.data.bulan);
                $('.tahun').text(x.data.tahun);
                $('.prosedur_permohonan').text(x.data.prosedur_permohonan);
                $('.jenis_informasi').text(x.data.jenis_informasi);
                $('.jumlah_permohonan').text(x.data.jumlah_permohonan);
                $('.waktu_rata2_pelayanan').text(x.data.waktu_rata2_pelayanan);
                $('.sepenuhnya').text(x.data.sepenuhnya);
                $('.sebagian').text(x.data.sebagian);
                $('.jumlah_permohonan_ditolak').text(x.data.jumlah_permohonan_ditolak);
                $('.rahasia').text(x.data.rahasia);
                $('.belum_selesai').text(x.data.belum_selesai);
                $('.lainnya').text(x.data.lainnya);
            }
        }
    });
}
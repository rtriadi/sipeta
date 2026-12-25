//let url = window.location.pathname;
let url;
let base_url = location.protocol + "//" + location.host + "/pengaduan";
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
        width: '15%',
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
    $('.modal-title').text('Tambah Pengaduan');
    $('#modal_form').modal('show');
    $('#bulan').removeAttr('readonly');
    $('#tahun').removeAttr('readonly');
    $('#form-pengaduan')[0].reset();
}

function edit(id) {
    status = 'edit';
    $('.modal-title').text('Edit Pengaduan');
    $('#modal_form').modal('show');
    $('#bulan').attr('readonly', 'readonly');
    $('#tahun').attr('readonly', 'readonly');
    $('#id').val(id);
    $.ajax({
        url: base_url + '/edit',
        type: 'POST',
        dataType: 'JSON',
        data: $('#form-pengaduan').serialize(),
        success: function (x) {
            if (x.sukses == true) {
                $('#bulan').val(x.data.bulan);
                $('#tahun').val(x.data.tahun);
                $('#jumlah_pengaduan').val(x.data.jumlah_pengaduan);
                $('#jumlah_tindak_lanjut').val(x.data.jumlah_tindak_lanjut);
                $('#hakim').val(x.data.hakim);
                $('#non_hakim').val(x.data.non_hakim);
                $('#ket').val(x.data.ket);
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
    /*  var q = confirm('Hapus data ini?');
     if (q === true) {
         $.ajax({
             url: base_url + '/destroy',
             type: 'POST',
             dataType: 'JSON',
             data: {
                 id: id
             },
             success: function (x) {
                 if (x.sukses == true) {
                     table.ajax.reload();
                 }
             }
         });
     } */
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
        data: $('#form-pengaduan').serialize(),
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
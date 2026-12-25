let url;
let base_url = location.protocol + "//" + location.host + "/realisasipnbp";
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
    $('.modal-title').text('Tambah Realisasi PNBP');
    $('#modal_form').modal('show');
    $('#semester').removeAttr('readonly');
    $('#tahun').removeAttr('readonly');
    $('#form-realisasi_pnbp')[0].reset();
}

function edit(id) {
    status = 'edit';
    $('.modal-title').text('Edit Realisasi PNBP');
    $('#modal_form').modal('show');
    $('#semester').attr('readonly', 'readonly');
    $('#tahun').attr('readonly', 'readonly');
    $('#id').val(id);
    $.ajax({
        url: base_url + '/edit',
        type: 'POST',
        dataType: 'JSON',
        data: $('#form-realisasi_pnbp').serialize(),
        success: function (x) {
            if (x.sukses == true) {
                $('#semester').val(x.data.semester);
                $('#tahun').val(x.data.tahun);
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
        data: $('#form-realisasi_pnbp').serialize(),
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
    window.location.href = base_url + "/detail/" + id;
}
//let url = window.location.pathname;
let url;
let base_url = location.protocol + "//" + location.host + "/asetinventaris";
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
    $('.modal-title').text('Tambah Aset dan Inventaris');
    $('#modal_form').modal('show');
    $('#form-aset_inventaris')[0].reset();
}

function edit(id) {
    status = 'edit';
    $('.modal-title').text('Edit Aset dan Inventaris');
    $('#modal_form').modal('show');
    $('#id').val(id);
    $.ajax({
        url: base_url + '/edit',
        type: 'POST',
        dataType: 'JSON',
        data: $('#form-aset_inventaris').serialize(),
        success: function (x) {
            if (x.sukses == true) {
                $('#tahun').val(x.data.tahun);
                $('#nama').val(x.data.nama);
                $('#laporan').val(x.data.laporan);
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
        data: $('#form-aset_inventaris').serialize(),
        success: function (x) {
            if (x.sukses == true) {
                table.ajax.reload();
                swal("Berhasil!", "Data berhasil disimpan", "success");
                $('#modal_form').modal('hide');
            }
            if (x.sukses == false) {
                var i;
                var pesan = '';
                for (i = 0; i < x.pesan.length; ++i) {
                    pesan += x.pesan[i] + '\n';
                }
                swal("Gagal!", pesan, "error");
                $('#modal_form').modal('hide');
            }
        }
    });
}
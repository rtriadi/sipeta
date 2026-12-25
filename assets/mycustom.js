// global
var first = $(location).attr('pathname');
first.indexOf(1);
first.toLowerCase();
firsts = first.split('/')[1];

$('#dataTable').DataTable();
$('.select2').select2();
window.setTimeout(function () {
    $('.alert').fadeTo(500, 0).slideUp(500, function () {
        $(this).remove();
    });
}, 3000);

var lokasi_foto = location.protocol + "//" + location.host + "/uploads/foto/";
$(document).on("click", "#detail", function () {
    var nip = $(this).data("nip");
    var nama = $(this).data("nama");
    var jabatan = $(this).data("jabatan");
    var pangkat_gol = $(this).data("pangkat_gol");
    var foto = $(this).data("foto");
    $("#nip").text(nip);
    $("#nama").text(nama);
    $("#jabatan").text(jabatan);
    $("#pangkat_gol").text(pangkat_gol);
    $("#foto").attr("src", lokasi_foto + foto);
});

function previewImg() {
    const foto = document.querySelector("#foto");
    //const sampulLabel = document.querySelector(".custom-file-label");
    const imgPreview = document.querySelector(".img-preview");
    //sampulLabel.textContent = sampul.files[0].name;

    const fileFoto = new FileReader();
    fileFoto.readAsDataURL(foto.files[0]);

    fileFoto.onload = function (e) {
        imgPreview.src = e.target.result;
    };
}
var first = $(location).attr('pathname');
first.indexOf(1);
first.toLowerCase();
firsts = first.split('/')[1];

function getData() {
    var kode = location.pathname.split('/').pop();
    switch (kode) {
        case '':
            $('#semester').show();
            $('#bulan').show();
            $('#tahun').show();
            $('#container').empty();
            break;
        case '1':
            $('#laporan').val('lhkpn');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '2':
            $('#laporan').val('calk');
            var laporan = $('#laporan').val()
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '3':
            $('#laporan').val('dipa');
            var laporan = $('#laporan').val()
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '4':
            $('#laporan').val('neraca');
            var laporan = $('#laporan').val()
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '5':
            $('#laporan').val('rkakl');
            var laporan = $('#laporan').val()
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '6':
            $('#laporan').val('tahunan');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '7':
            $('#laporan').val('realisasi_anggaran');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').show();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&bulan=" + $('#bulan').val() + "&tahun=" + $('#tahun').val());
            break;
        case '8':
            $('#laporan').val('aset_inventaris');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '9':
            $('#laporan').val('informasi_publik');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '10':
            $('#laporan').val('lhkasn');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '11':
            $('#laporan').val('realisasi_pnbp');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').show();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&semester=" + $('#semester').val() + "&tahun=" + $('#tahun').val());
            break;
        case '12':
            $('#laporan').val('biaya_perkara');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '13':
            $('#laporan').val('keuangan');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').show();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case '14':
            $('#laporan').val('lkjip');
            var laporan = $('#laporan').val()
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
    }
}



//$('#laporan, #semester, #bulan, #tahun').bind('change', function () {
// var laporan = $(this).find(":selected").val();
/* var laporan = $('#laporan').val();
switch (laporan) {
    case '':
        $('#semester').show();
        $('#bulan').show();
        $('#tahun').show();
        $('#container').empty();
        break;
    case 'lhkpn':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'calk':
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'dipa':
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'neraca':
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'rkakl':
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'tahunan':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'realisasi_anggaran':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').show();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&bulan=" + $('#bulan').val() + "&tahun=" + $('#tahun').val());
        break;
    case 'aset_inventaris':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'informasi_publik':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').show();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&bulan=" + $('#bulan').val() + "&tahun=" + $('#tahun').val());
        break;
    case 'lhkasn':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
    case 'realisasi_pnbp':
        $('#dipa').hide();
        $('#semester').show();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&semester=" + $('#semester').val() + "&tahun=" + $('#tahun').val());
        break;
    case 'biaya_perkara':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').show();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&bulan=" + $('#bulan').val() + "&tahun=" + $('#tahun').val());
        break;
    case 'keuangan':
        $('#dipa').hide();
        $('#semester').show();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&semester=" + $('#semester').val() + "&tahun=" + $('#tahun').val());
        break;
    case 'lkjip':
        $('#dipa').hide();
        $('#semester').hide();
        $('#bulan').hide();
        $('#tahun').show();
        $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
        break;
} */
//});

window.onload = function () {
    $.ajax({    //create an ajax request to display.php
        type: "GET",
        url: location.protocol + "//" + location.host + "/home/getRating",
        dataType: "json",   //expect json to be returned                
        success: function (response) {
            var sangat_sulit = response[0].r1;
            var sulit = response[1].r2;
            var biasa = response[2].r3;
            var mudah = response[3].r4;
            var sangat_mudah = response[4].r5;
            //alert(response);
            var color = Chart.helpers.color;
            var barChartData = {
                labels: ['Sangat Sulit', 'Sulit', 'Biasa', 'Mudah', 'Sangat Mudah'],
                datasets: [{
                    label: 'Data',
                    backgroundColor: color(window.chartColors.blue).alpha(0.5).rgbString(),
                    borderColor: window.chartColors.blue,
                    borderWidth: 1,
                    data: [
                        sangat_sulit,
                        sulit,
                        biasa,
                        mudah,
                        sangat_mudah
                    ]
                }]

            };
            var ctx = document.getElementById('canvas').getContext('2d');
            window.myBar = new Chart(ctx, {
                type: 'bar',
                data: barChartData,
                options: {
                    responsive: true,
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Rating Aplikasi'
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                min: 0,
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }]
                    }
                }
            });

        }
    })
    getData();
    $('#semester, #bulan, #tahun').bind('change', function () {
        getData();
    })
};
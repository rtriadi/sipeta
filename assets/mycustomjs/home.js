$(function () {
    $('#laporan').trigger('bind');
})

$('#laporan, #semester, #bulan, #tahun').bind('change', function () {
    // var laporan = $(this).find(":selected").val();
    var laporan = $('#laporan').val();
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
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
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
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case 'keuangan':
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
        case 'lkjip':
            $('#dipa').hide();
            $('#semester').hide();
            $('#bulan').hide();
            $('#tahun').show();
            $('#container').load(location.protocol + "//" + location.host + "/home/cariData?laporan=" + laporan + "&tahun=" + $('#tahun').val());
            break;
    }
});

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
};
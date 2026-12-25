let url;
let base_url = location.protocol + "//" + location.host;

$("#searchButton").click(function () {
    /* res = base_url + '/monitoring/cariData'
    alert(res); */
    // alert($("#yearNumber").val());
    $.ajax({
        url: base_url + '/monitoring/cariData/' + $("#yearNumber").val(),
        type: 'POST',
        dataType: 'JSON',
        data: {},
        success: function (res) {
            if (res.lhkpn == null) {
                $("#lhkpn").empty()
                $("#lhkpn").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#lhkpn").empty()
                $("#lhkpn").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.calk == null) {
                $("#calk").empty()
                $("#calk").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#calk").empty()
                $("#calk").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.dipa == null) {
                $("#dipa").empty()
                $("#dipa").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#dipa").empty()
                // $("#dipa").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
                let dipa = []
                for (let i = 0; i < res.dipa.length; i++) {
                    if (res.dipa[i]['dipa']) {
                        dipa.push(res.dipa[i]['dipa'])
                    }
                }
                if (dipa.indexOf("01") !== -1) {
                    $("#dipa").append('<label class="label label-success"><i class="fa fa-check"></i> DIPA 01</label>');
                } else {
                    $("#dipa").append('<label class="label label-danger"><i class="fa fa-times"></i> DIPA 01</label>');
                }
                if (dipa.indexOf("04") !== -1) {
                    $("#dipa").append('<label class="label label-success"><i class="fa fa-check"></i> DIPA 04</label>');
                } else {
                    $("#dipa").append('<label class="label label-danger"><i class="fa fa-times"></i> DIPA 04</label>');
                }
            }

            if (res.neraca == null) {
                $("#neraca").empty()
                $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#neraca").empty()
                // $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label><br>');
                let januari = { 'dipa': [] }
                let februari = { 'dipa': [] }
                let maret = { 'dipa': [] }
                let april = { 'dipa': [] }
                let mei = { 'dipa': [] }
                let juni = { 'dipa': [] }
                let juli = { 'dipa': [] }
                let agustus = { 'dipa': [] }
                let september = { 'dipa': [] }
                let oktober = { 'dipa': [] }
                let november = { 'dipa': [] }
                let desember = { 'dipa': [] }
                for (let i = 0; i < res.neraca.length; i++) {
                    if (res.neraca[i]['bulan'] == 'Januari') {
                        januari['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Februari') {
                        februari['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Maret') {
                        maret['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'April') {
                        april['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Mei') {
                        mei['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Juni') {
                        juni['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Juli') {
                        juli['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Agustus') {
                        agustus['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'September') {
                        september['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Oktober') {
                        oktober['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'November') {
                        november['dipa'].push(res.neraca[i]['dipa'])
                    }
                    if (res.neraca[i]['bulan'] == 'Desember') {
                        desember['dipa'].push(res.neraca[i]['dipa'])
                    }
                }
                if (januari['dipa'].indexOf("01") !== -1 && januari['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Januari</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Januari</label>');
                }
                if (februari['dipa'].indexOf("01") !== -1 && februari['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Februari</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Februari</label>');
                }
                if (maret['dipa'].indexOf("01") !== -1 && maret['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Maret</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Maret</label>');
                }
                if (april['dipa'].indexOf("01") !== -1 && april['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> April</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> April</label>');
                }
                if (mei['dipa'].indexOf("01") !== -1 && mei['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Mei</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Mei</label>');
                }
                if (juni['dipa'].indexOf("01") !== -1 && juni['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Juni</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Juni</label>');
                }
                if (juli['dipa'].indexOf("01") !== -1 && juli['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Juli</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Juli</label>');
                }
                if (agustus['dipa'].indexOf("01") !== -1 && agustus['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Agustus</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Agustus</label>');
                }
                if (september['dipa'].indexOf("01") !== -1 && september['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> September</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> September</label>');
                }
                if (oktober['dipa'].indexOf("01") !== -1 && oktober['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Oktober</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Oktober</label>');
                }
                if (november['dipa'].indexOf("01") !== -1 && november['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> November</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> November</label>');
                }
                if (desember['dipa'].indexOf("01") !== -1 && desember['dipa'].indexOf("04") !== -1) {
                    $("#neraca").append('<label class="label label-success"><i class="fa fa-check"></i> Desember</label>');
                } else {
                    $("#neraca").append('<label class="label label-danger"><i class="fa fa-times"></i> Desember</label>');
                }
            }

            if (res.rkakl == null) {
                $("#rkakl").empty()
                $("#rkakl").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#rkakl").empty()
                // $("#rkakl").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
                let dipa = []
                for (let i = 0; i < res.rkakl.length; i++) {
                    if (res.rkakl[i]['dipa']) {
                        dipa.push(res.rkakl[i]['dipa'])
                    }
                }
                if (dipa.indexOf("01") !== -1) {
                    $("#rkakl").append('<label class="label label-success"><i class="fa fa-check"></i> DIPA 01</label>');
                } else {
                    $("#rkakl").append('<label class="label label-danger"><i class="fa fa-times"></i> DIPA 01</label>');
                }
                if (dipa.indexOf("04") !== -1) {
                    $("#rkakl").append('<label class="label label-success"><i class="fa fa-check"></i> DIPA 04</label>');
                } else {
                    $("#rkakl").append('<label class="label label-danger"><i class="fa fa-times"></i> DIPA 04</label>');
                }
            }

            if (res.tahunan.length === 0) {
                $("#tahunan").empty()
                $("#tahunan").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#tahunan").empty()
                $("#tahunan").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.realisasi_anggaran.length === 0) {
                $("#realisasi_anggaran").empty()
                $("#realisasi_anggaran").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#realisasi_anggaran").empty()
                $("#realisasi_anggaran").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.aset_inventaris.length === 0) {
                $("#aset_inventaris").empty()
                $("#aset_inventaris").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#aset_inventaris").empty()
                $("#aset_inventaris").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.informasi_publik == null) {
                $("#informasi_publik").empty()
                $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#informasi_publik").empty()
                // $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
                let bulan = []
                for (let i = 0; i < res.informasi_publik.length; i++) {
                    if (res.informasi_publik[i]['bulan']) {
                        bulan.push(res.informasi_publik[i]['bulan'])
                    }
                }
                if (bulan.indexOf("Januari") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Januari</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Januari</label>');
                }
                if (bulan.indexOf("Februari") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Februari</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Februari</label>');
                }
                if (bulan.indexOf("Maret") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Maret</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Maret</label>');
                }
                if (bulan.indexOf("April") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> April</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> April</label>');
                }
                if (bulan.indexOf("Mei") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Mei</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Mei</label>');
                }
                if (bulan.indexOf("Juni") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Juni</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Juni</label>');
                }
                if (bulan.indexOf("Juli") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Juli</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Juli</label>');
                }
                if (bulan.indexOf("Agustus") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Agustus</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Agustus</label>');
                }
                if (bulan.indexOf("September") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> September</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> September</label>');
                }
                if (bulan.indexOf("Oktober") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Oktober</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Oktober</label>');
                }
                if (bulan.indexOf("November") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> November</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> November</label>');
                }
                if (bulan.indexOf("Desember") !== -1) {
                    $("#informasi_publik").append('<label class="label label-success"><i class="fa fa-check"></i> Desember</label>');
                } else {
                    $("#informasi_publik").append('<label class="label label-danger"><i class="fa fa-times"></i> Desember</label>');
                }
            }

            if (res.lhkasn.length === 0) {
                $("#lhkasn").empty()
                $("#lhkasn").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#lhkasn").empty()
                $("#lhkasn").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.realisasi_pnbp.length === 0) {
                $("#realisasi_pnbp").empty()
                $("#realisasi_pnbp").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#realisasi_pnbp").empty()
                // $("#realisasi_pnbp").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
                let semester = []
                for (let i = 0; i < res.realisasi_pnbp.length; i++) {
                    if (res.realisasi_pnbp[i]['semester']) {
                        semester.push(res.realisasi_pnbp[i]['semester'])
                    }
                }
                if (semester.indexOf("Semester I") !== -1) {
                    $("#realisasi_pnbp").append('<label class="label label-success"><i class="fa fa-check"></i> Semester I</label>');
                } else {
                    $("#realisasi_pnbp").append('<label class="label label-danger"><i class="fa fa-times"></i> Semester I</label>');
                }
                if (semester.indexOf("Semester II") !== -1) {
                    $("#realisasi_pnbp").append('<label class="label label-success"><i class="fa fa-check"></i> Semester II</label>');
                } else {
                    $("#realisasi_pnbp").append('<label class="label label-danger"><i class="fa fa-times"></i> Semester II</label>');
                }
            }

            if (res.biaya_perkara == null) {
                $("#biaya_perkara").empty()
                $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#biaya_perkara").empty()
                // $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
                let bulan = []
                for (let i = 0; i < res.biaya_perkara.length; i++) {
                    if (res.biaya_perkara[i]['bulan']) {
                        bulan.push(res.biaya_perkara[i]['bulan'])
                    }
                }
                if (bulan.indexOf("Januari") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Januari</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Januari</label>');
                }
                if (bulan.indexOf("Februari") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Februari</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Februari</label>');
                }
                if (bulan.indexOf("Maret") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Maret</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Maret</label>');
                }
                if (bulan.indexOf("April") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> April</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> April</label>');
                }
                if (bulan.indexOf("Mei") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Mei</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Mei</label>');
                }
                if (bulan.indexOf("Juni") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Juni</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Juni</label>');
                }
                if (bulan.indexOf("Juli") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Juli</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Juli</label>');
                }
                if (bulan.indexOf("Agustus") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Agustus</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Agustus</label>');
                }
                if (bulan.indexOf("September") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> September</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> September</label>');
                }
                if (bulan.indexOf("Oktober") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Oktober</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Oktober</label>');
                }
                if (bulan.indexOf("November") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> November</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> November</label>');
                }
                if (bulan.indexOf("Desember") !== -1) {
                    $("#biaya_perkara").append('<label class="label label-success"><i class="fa fa-check"></i> Desember</label>');
                } else {
                    $("#biaya_perkara").append('<label class="label label-danger"><i class="fa fa-times"></i> Desember</label>');
                }
            }

            if (res.keuangan.length === 0) {
                $("#keuangan").empty()
                $("#keuangan").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#keuangan").empty()
                $("#keuangan").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }

            if (res.lkjip.length === 0) {
                $("#lkjip").empty()
                $("#lkjip").append('<label class="label label-danger"><i class="fa fa-times"></i> belum diupload</label>');
            } else {
                $("#lkjip").empty()
                $("#lkjip").append('<label class="label label-success"><i class="fa fa-check"></i> sudah diupload</label>');
            }
        }
    })
})
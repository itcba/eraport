const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var div_f = document.getElementById("card-form");
var title_f = document.getElementById("title_card");
var button_f = document.getElementById("button_f");
var id_hidden = document.getElementById("id_update");
const yearSelect = document.getElementById("tahun");
const monthSelect = document.getElementById("bulan");
periode();

function show() {
    title_f.textContent = "Form Tambah";
    button_f.textContent = "SIMPAN";
    id_hidden.value = "";
    div_f.style.display = "block";
    batal();
}

function handleSP1Input() {
    const sp1Input = document.getElementById('sp1-input');
    const sp2Input = document.getElementById('sp2-input');
    const sp3Input = document.getElementById('sp3-input');

    if (sp1Input.value === '1') {
        sp2Input.disabled = true;
        sp3Input.disabled = true;
        
        sp2Input.value = '0';
        sp3Input.value = '0';
    } else if (sp2Input.value === '1') {
        sp1Input.disabled = true;
        sp3Input.disabled = true;

        sp1Input.value = '0';
        sp3Input.value = '0';
    } else if (sp3Input.value === '1') {
        sp2Input.disabled = true;
        sp1Input.disabled = true;

        sp2Input.value = '0';
        sp1Input.value = '0';
    } else {
        sp1Input.disabled = false;
        sp2Input.disabled = false;
        sp3Input.disabled = false;
    }
}

function validateForm() {
    var karyawan = document.getElementById('karyawan').value;
    
    var sakit = document.getElementById('sakit-input').value;
    var terlambat = document.getElementById('terlambat-input').value;
    var izin = document.getElementById('izin-input').value;
    var alfa = document.getElementById('alfa-input').value;

    var sp1 = document.getElementById('sp1-input').value;
    var sp2 = document.getElementById('sp2-input').value;
    var sp3 = document.getElementById('sp3-input').value;

    var elearning = document.getElementById('elearning-input').value;
    var implementasi = document.getElementById('implementasi-input').value;
    var konten = document.getElementById('konten-input').value;

    var targetProduksi = document.getElementById('pemenuhan-target-produksi').value;
    var planVsReal = document.getElementById('plan-vs-real-input').value;
    var komplain = document.getElementById('komplain-input').value;
    var temuanAudit = document.getElementById('ketepatan-waktu').value;
    var yieldProduksi = document.getElementById('yield-produksi').value;
    var biayaRp = document.getElementById('biaya-rp-per-kg').value;
    var nilai5R = document.getElementById('nilai5r').value;

    var keterangan = document.getElementById('keterangan').value;

    if (parseFloat(sakit) < 0 || sakit === "") sakit = 0;
    if (parseFloat(terlambat) < 0 || terlambat === "") terlambat = 0;
    if (parseFloat(izin) < 0 || izin === "") izin = 0;
    if (parseFloat(alfa) < 0 || alfa === "") alfa = 0;

    if (parseFloat(sp1) < 0 || sp1 === "") sp1 = '0';
    if (parseFloat(sp2) < 0 || sp2 === "") sp2 = '0';
    if (parseFloat(sp3) < 0 || sp3 === "") sp3 = '0';

    if (parseFloat(elearning) < 0 || elearning === "") elearning = 0;
    if (parseFloat(implementasi) < 0 || implementasi === "") implementasi = 0;
    if (parseFloat(konten) < 0 || konten === "") konten = 0;

    if (parseFloat(targetProduksi) < 0 || targetProduksi === "") targetProduksi = 0;
    if (parseFloat(planVsReal) < 0 || planVsReal === "") planVsReal = 0;
    if (parseFloat(komplain) < 0 || komplain === "") komplain = 0;
    if (parseFloat(temuanAudit) < 0 || temuanAudit === "") temuanAudit = 0;
    if (parseFloat(yieldProduksi) < 0 || yieldProduksi === "") yieldProduksi = 0;
    if (parseFloat(biayaRp) < 0 || biayaRp === "") biayaRp = 0
    if (parseFloat(nilai5R) < 0 || nilai5R === "") nilai5R = 0;

    if (!keterangan || keterangan.trim() === "") keterangan = "-";

    const data = JSON.stringify({
        id: id_hidden.value,
        karyawan,
        sakit,terlambat,izin,alfa,
        sp1, sp2, sp3,
        elearning, implementasi, konten,
        targetProduksi, planVsReal, komplain, temuanAudit, yieldProduksi, biayaRp, nilai5R,
        keterangan
    });

    simpan(data);
}

function batal() {
    updateForm("", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "");
    div_f.style.display = "none";
}

function periode() {
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/periode', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(result => {
        var check = false;
        result.data.forEach((item) => {
            if (item.status === "1") {
                check = true;
                yearSelect.value = item.tahun;
                monthSelect.value = item.bulan;
                load(item.tahun, item.bulan);
            }
        });

        if (!check) {
            var now = new Date();
            var currentYear = now.getFullYear();
            var currentMonth = now.getMonth() + 1;

            yearSelect.value = currentYear;
            monthSelect.value = currentMonth;
            
            load(currentYear, currentMonth);
        }
    })
    .catch(error => {
        alert('Terjadi kesalahan saat mengambil data!');
    });
}

function load(tahun, bulan) {
    const data = JSON.stringify({
        tahun,
        bulan,
    });

    document.getElementById('loading').style.display = 'flex';
    fetch('/api/penilaian_filter', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: data
    })
    .then(response => response.json())
    .then(result => {
        fetch('/api/karyawan', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(resultKaryawan => {

            if (monthSelect) {
                monthSelect.removeEventListener('change', monthSelect);
            }

            if (yearSelect) {
                yearSelect.removeEventListener('change', yearSelect);
            }

            monthSelect.addEventListener('change', function() {
                load(yearSelect.value, monthSelect.value);
            });

            yearSelect.addEventListener('change', function() {
                load(yearSelect.value, monthSelect.value);
            });

            tampil(result.data, resultKaryawan.data);
        })
        .catch(error => {
            alert('Terjadi kesalahan saat mengambil data!');
        });
    })
    .catch(error => {
        alert('Terjadi kesalahan saat menyimpan data!');
    });
}


function tampil(data, dataK) {
    if ($.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable().clear().destroy();
    }

    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    var select = document.getElementById("karyawan");

    dataK.forEach((item) => {
        var option = document.createElement("option");
        option.textContent = item.name_karyawan;
        option.value = item.id;
        select.appendChild(option);
    });

    const monthNames = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    const kolomNilai = document.getElementById("kolom-nilai");
    kolomNilai.innerText = "Nilai " + monthNames[monthSelect.value - 1];

    var jalan = document.getElementById("jalan");
    jalan.addEventListener('click', function() {
        
        if (Array.isArray(data) && data.length > 0) {
            const header = [
                "Tahun", "Bulan", "Nama Lengkap", "Level", "Divisi",
                "Sakit", "Terlambat", "Izin", "Alfa", "Nilai Kehadiran",
                "SP1", "SP2", "SP3", "Nilai Kedisiplinan",
                "E-Learning", "Training", "Konten", "Nilai Kompetensi",
                "Nilai 3 K",
                "Target Produksi", "Komplain", "Value Stok NOK", "Closing Oracle", "Yield", "Rp/Kg", "Nilai 5R",
                "Nilai KPI", "Nilai " + monthNames[monthSelect.value - 1] , "Keterangan"
            ];

            const rows = data.map(item => [
                item.tahun,
                item.bulan,
                item.nama,
                item.level,
                item.divisi,
                item.sakit,
                item.terlambat,
                item.izin,
                item.alfa,
                parseFloat(item.nilai_kehadiran).toFixed(2),
                item.sp1,
                item.sp2,
                item.sp3,
                parseFloat(item.nilai_kedisiplinan).toFixed(2),
                item.elearning,
                item.training,
                item.konten,
                parseFloat(item.nilai_kompetensi).toFixed(2),
                parseFloat(item.nilai3k).toFixed(2),
                item.target_produksi,
                item.value_stock_nok,
                item.komplain,
                item.closing_oracle,
                item.yield,
                item.rp_per_kg,
                parseFloat(item.nilai5r).toFixed(2),
                parseFloat(item.nilai_kpi).toFixed(2),
                parseFloat(item.nilai).toFixed(2),
                item.keterangan
            ]);
            
            const dataArray = [header, ...rows];
            const ws = XLSX.utils.aoa_to_sheet(dataArray);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Data");
            XLSX.writeFile(wb, "data.xlsx");
        } else {
            alert('Data tidak valid atau kosong!');
        }
    });

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var aksi = document.createElement("td");
        var nama = document.createElement("td");
        var level = document.createElement("td");
        var divisi = document.createElement("td");
        var sakit = document.createElement("td");
        var terlambat = document.createElement("td");
        var izin = document.createElement("td");
        var alfa = document.createElement("td");
        var bobotKehadiran = document.createElement("td");
        var sp1 = document.createElement("td");
        var sp2 = document.createElement("td");
        var sp3 = document.createElement("td");
        var bobotKedisiplinan = document.createElement("td");
        var eLearning = document.createElement("td");
        var implementasi = document.createElement("td");
        var konten = document.createElement("td");
        var bobotKompetensi = document.createElement("td");
        var nilai3k = document.createElement("td");
        var pemenuhanTargetProduksi = document.createElement("td");
        var planVsRealValueStockNok = document.createElement("td");
        var komplain = document.createElement("td");
        var ketepatanWaktuDantemuanAuditClosing = document.createElement("td");
        var yieldProdukFinishGood = document.createElement("td");
        var biayanRpPerKg = document.createElement("td");
        var nilai5R = document.createElement("td");
        var bobotKpi = document.createElement("td");
        var nilai = document.createElement("td");
        var keterangan = document.createElement("td");

        no.className = 'text-xs text-secondary mb-0 text-center';
        aksi.className = 'text-xs text-secondary mb-0 text-center';
        nama.className = 'text-xs text-secondary mb-0 text-center';
        level.className = 'text-xs text-secondary mb-0 text-center';
        divisi.className = 'text-xs text-secondary mb-0 text-center';
        sakit.className = 'text-xs text-secondary mb-0 text-center';
        terlambat.className = 'text-xs text-secondary mb-0 text-center';
        izin.className = 'text-xs text-secondary mb-0 text-center';
        alfa.className = 'text-xs text-secondary mb-0 text-center';
        bobotKehadiran.className = 'text-xs text-secondary mb-0 text-center';
        sp1.className = 'text-xs text-secondary mb-0 text-center';
        sp2.className = 'text-xs text-secondary mb-0 text-center';
        sp3.className = 'text-xs text-secondary mb-0 text-center';
        bobotKedisiplinan.className = 'text-xs text-secondary mb-0 text-center';
        eLearning.className = 'text-xs text-secondary mb-0 text-center';
        implementasi.className = 'text-xs text-secondary mb-0 text-center';
        konten.className = 'text-xs text-secondary mb-0 text-center';
        bobotKompetensi.className = 'text-xs text-secondary mb-0 text-center';
        nilai3k.className = 'text-xs text-secondary mb-0 text-center';
        pemenuhanTargetProduksi.className = 'text-xs text-secondary mb-0 text-center';
        planVsRealValueStockNok.className = 'text-xs text-secondary mb-0 text-center';
        komplain.className = 'text-xs text-secondary mb-0 text-center';
        ketepatanWaktuDantemuanAuditClosing.className = 'text-xs text-secondary mb-0 text-center';
        yieldProdukFinishGood.className = 'text-xs text-secondary mb-0 text-center';
        biayanRpPerKg.className = 'text-xs text-secondary mb-0 text-center';
        nilai5R.className = 'text-xs text-secondary mb-0 text-center';
        bobotKpi.className = 'text-xs text-secondary mb-0 text-center';
        nilai.className = 'text-xs text-secondary mb-0 text-center';
        keterangan.className = 'text-xs text-secondary mb-0 text-center';

        no.textContent = index + 1;
        nama.textContent = item.nama;
        level.textContent = item.level;
        divisi.textContent = item.divisi;
        sakit.textContent = item.sakit;
        terlambat.textContent = item.terlambat;
        izin.textContent = item.izin;
        alfa.textContent = item.alfa;
        bobotKehadiran.textContent = parseFloat(item.nilai_kehadiran).toFixed(2) + " %";
        sp1.textContent = item.sp1;
        sp2.textContent = item.sp2;
        sp3.textContent = item.sp3;
        bobotKedisiplinan.textContent = parseFloat(item.nilai_kedisiplinan).toFixed(2) + " %";
        eLearning.textContent = parseFloat(item.elearning).toFixed(2);
        implementasi.textContent = parseFloat(item.training).toFixed(2);
        konten.textContent = parseFloat(item.konten).toFixed(2);
        bobotKompetensi.textContent = parseFloat(item.nilai_kompetensi).toFixed(2) + " %";
        nilai3k.textContent = parseFloat(item.nilai3k).toFixed(2) + " %";
        pemenuhanTargetProduksi.textContent = item.target_produksi;
        planVsRealValueStockNok.textContent = item.value_stock_nok;
        komplain.textContent = item.komplain;
        ketepatanWaktuDantemuanAuditClosing.textContent = item.closing_oracle;
        yieldProdukFinishGood.textContent = item.yield;
        biayanRpPerKg.textContent = item.rp_per_kg;
        nilai5R.textContent = item.nilai5r;
        bobotKpi.textContent = parseFloat(item.nilai_kpi).toFixed(2) + " %";
        nilai.textContent = parseFloat(item.nilai).toFixed(2) + " %";
        keterangan.textContent = item.keterangan;

        const buttonUpdate = document.createElement("button");
        buttonUpdate.className = (item.nilai === '0') ? 'btn btn-success' : 'btn btn-info';
        const iconUpdate = document.createElement("i");
        iconUpdate.className = (item.nilai === '0') ? 'fas fa-plus' : 'fas fa-edit';
        buttonUpdate.appendChild(iconUpdate);

        const buttonReset = document.createElement("button");
        buttonReset.className = 'btn btn-danger';
        const iconReset = document.createElement("i");
        iconReset.className = 'fas fa-sync';
        buttonReset.appendChild(iconReset);

        buttonReset.addEventListener('click', function() {
            const data = JSON.stringify({
                id: item.id
            });

            document.getElementById('loading').style.display = 'flex';
            fetch('/api/penilaian_reset', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: data
            })
            .then(response => response.json())
            .then(result => {
                document.getElementById('loading').style.display = 'none';
                Swal.fire({
                    title: 'Pesan',
                    text: result.message,
                    icon: result.success ? 'success' : 'error'
                });
                div_f.style.display = "none";
                periode();
            })
            .catch(error => {
                alert('Terjadi kesalahan saat menyimpan data!');
            });
        });

        buttonUpdate.addEventListener('click', function() {
            title_f.textContent = (item.nilai === '0') ? "Form Tambah" :"Form Ubah";
            button_f.textContent = (item.nilai === '0') ? "SIMPAN" : "UBAH";
            id_hidden.value = item.id;

            if (item.nilai === '0') {
                updateForm(item.id_karyawan, "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", item.divisi);
            } else {
                updateForm(
                    item.id_karyawan, 
                    item.sakit, 
                    item.terlambat, 
                    item.izin, 
                    item.alfa, 
                    item.sp1, 
                    item.sp2, 
                    item.sp3, 
                    item.elearning, 
                    item.training, 
                    item.konten, 
                    item.target_produksi, 
                    item.value_stock_nok, 
                    item.komplain, 
                    item.closing_oracle, 
                    item.yield, 
                    item.rp_per_kg, 
                    item.nilai5r,
                    item.keterangan,
                    item.divisi
                );
            }
            
            div_f.style.display = "block";
        });

        aksi.appendChild(buttonUpdate);
        aksi.appendChild(buttonReset);
        newRow.appendChild(no);
        newRow.appendChild(aksi);
        newRow.appendChild(nama);
        newRow.appendChild(level);
        newRow.appendChild(divisi);
        newRow.appendChild(sakit);
        newRow.appendChild(terlambat);
        newRow.appendChild(izin);
        newRow.appendChild(alfa);
        newRow.appendChild(bobotKehadiran);
        newRow.appendChild(sp1);
        newRow.appendChild(sp2);
        newRow.appendChild(sp3);
        newRow.appendChild(bobotKedisiplinan);
        newRow.appendChild(eLearning);
        newRow.appendChild(implementasi);
        newRow.appendChild(konten);
        newRow.appendChild(bobotKompetensi);
        newRow.appendChild(nilai3k);
        newRow.appendChild(pemenuhanTargetProduksi);
        newRow.appendChild(komplain);
        newRow.appendChild(planVsRealValueStockNok);
        newRow.appendChild(ketepatanWaktuDantemuanAuditClosing);
        newRow.appendChild(yieldProdukFinishGood);
        newRow.appendChild(biayanRpPerKg);
        newRow.appendChild(nilai5R);
        newRow.appendChild(bobotKpi);
        newRow.appendChild(nilai);
        newRow.appendChild(keterangan);

        tbody.appendChild(newRow);
    });

    $("#example1").DataTable({
        scrollX: true,
        scrollCollapse: true,
        "responsive": false,
        "buttons": ["colvis"],
        fixedColumns: {
            leftColumns: 3
        }
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    
    document.getElementById('loading').style.display = 'none';
    return;
}

function simpan(data) {
    document.getElementById('loading').style.display = 'flex';
    fetch((id_hidden.value === "") ? '/api/penilaian' : '/api/penilaian_update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: data
        })
        .then(response => response.json())
        .then(result => {
            document.getElementById('loading').style.display = 'none';
            Swal.fire({
                title: 'Pesan',
                text: result.message,
                icon: result.success ? 'success' : 'error'
            });
            div_f.style.display = "none";
            // periode();
            location.reload();
        })
        .catch(error => {
            alert('Terjadi kesalahan saat menyimpan data!');
        });
}

function updateForm(d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12, d13, d14, d15, d16, d17, d18, d19, d20) {
    document.getElementById('karyawan').value = d1;
    document.getElementById('sakit-input').value = d2;
    document.getElementById('terlambat-input').value = d3;
    document.getElementById('izin-input').value = d4;
    document.getElementById('alfa-input').value = d5;
    document.getElementById('sp1-input').value = d6;
    document.getElementById('sp2-input').value = d7;
    document.getElementById('sp3-input').value = d8;
    document.getElementById('elearning-input').value = d9;
    document.getElementById('implementasi-input').value = d10;
    document.getElementById('konten-input').value = d11;
    document.getElementById('pemenuhan-target-produksi').value = d12;
    document.getElementById('plan-vs-real-input').value = d13;
    document.getElementById('komplain-input').value = d14;
    document.getElementById('ketepatan-waktu').value = d15;
    document.getElementById('yield-produksi').value = d16;
    document.getElementById('biaya-rp-per-kg').value = d17;
    document.getElementById('nilai5r').value = d18;
    document.getElementById('keterangan').value = d19;
    document.getElementById('divisi-input').value = d20;
}
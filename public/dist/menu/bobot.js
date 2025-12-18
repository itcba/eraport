const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var div_f = document.getElementById("card-form");
var title_f = document.getElementById("title_card");
var button_f = document.getElementById("button_f");
var id_hidden = document.getElementById("id_update");
load();

function jalan(){
    fetch('/api/bobot', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(result => {
        const data = result.data;
        if (Array.isArray(data) && data.length > 0) {
            const header = Object.keys(data[0]);
            const rows = data.map(item => Object.values(item));
            const dataArray = [header, ...rows];
            const ws = XLSX.utils.aoa_to_sheet(dataArray);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Data");
            XLSX.writeFile(wb, "data.xlsx");
        } else {
            alert('Data tidak valid atau kosong!');
        }
    })
    .catch(error => {
        alert('Terjadi kesalahan saat mengambil data!' + error.message);
    });
}

function show() {
    title_f.textContent = "Form Tambah";
    button_f.textContent = "SIMPAN";
    id_hidden.value = "";
    div_f.style.display = "block";
    batal();
}

function validateForm() {
    const file_excel = document.getElementById('file_excel');
    const file = file_excel.files[0];
    const level = document.getElementById('level-input').value;
    const bobotKehadiran = document.getElementById('bobot-kehadiran').value;
    const sakit = document.getElementById('sakit-input').value;
    const terlambat = document.getElementById('terlambat-input').value;
    const izin = document.getElementById('izin-input').value;
    const alfa = document.getElementById('alfa-input').value;
    const bobotKedisiplinan = document.getElementById('bobot-kedisiplinan').value;
    const sp1 = document.getElementById('sp1-input').value;
    const sp2 = document.getElementById('sp2-input').value;
    const sp3 = document.getElementById('sp3-input').value;
    const bobotKompetensi = document.getElementById('bobot-kompetensi').value;
    const elearning = document.getElementById('elearning-input').value;
    const implementasi = document.getElementById('implementasi-input').value;
    const konten = document.getElementById('konten-input').value;
    const bobotKpi = document.getElementById('bobot-kpi').value;
    const targetProduksi = document.getElementById('pemenuhan-target-produksi').value;
    const planVsReal = document.getElementById('plan-vs-real-input').value;
    const komplain = document.getElementById('komplain-input').value;
    const temuanAudit = document.getElementById('ketepatan-waktu').value;
    const yieldProduksi = document.getElementById('yield-produksi').value;
    const biayaRp = document.getElementById('biaya-rp-per-kg').value;
    const nilai5R = document.getElementById('nilai5r').value;

    if (!file) {
        if (!level || level.trim() === "") {
            alert("Level tidak boleh kosong!");
            return false;
        }
        if (parseFloat(bobotKehadiran) < 0 || bobotKehadiran === "") {
            alert("Bobot Kehadiran tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(sakit) < 0 || sakit === "") {
            alert("Sakit tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(terlambat) < 0 || terlambat === "") {
            alert("Terlambat tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(izin) < 0 || izin === "") {
            alert("Izin tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(alfa) < 0 || alfa === "") {
            alert("Alfa tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(bobotKedisiplinan) < 0 || bobotKedisiplinan === "") {
            alert("Bobot Kedisiplinan tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(sp1) < 0 || sp1 === "") {
            alert("SP1 tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(sp2) < 0 || sp2 === "") {
            alert("SP2 tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(sp3) < 0 || sp3 === "") {
            alert("SP3 tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(bobotKompetensi) < 0 || bobotKompetensi === "") {
            alert("Bobot Kompetensi tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(elearning) < 0 || elearning === "") {
            alert("E-Learning tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(implementasi) < 0 || implementasi === "") {
            alert("Implementasi tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(konten) < 0 || konten === "") {
            alert("Konten tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(bobotKpi) < 0 || bobotKpi === "") {
            alert("Bobot KPI tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(targetProduksi) < 0 || targetProduksi === "") {
            alert("Pemenuhan Target Produksi tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(planVsReal) < 0 || planVsReal === "") {
            alert("Plan vs Real Value Stok Nok tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(komplain) < 0 || komplain === "") {
            alert("Komplain tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(temuanAudit) < 0 || temuanAudit === "") {
            alert("Ketepatan Waktu & Temuan Audit Closing tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(yieldProduksi) < 0 || yieldProduksi === "") {
            alert("Yield Produksi Finish Good tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(biayaRp) < 0 || biayaRp === "") {
            alert("Biaya Rp/Kg tidak boleh kosong atau negatif!");
            return false;
        }
        if (parseFloat(nilai5R) < 0 || nilai5R === "") {
            alert("Nilai 5R tidak boleh kosong atau negatif!");
            return false;
        }

        const data = JSON.stringify({
            id: id_hidden.value, level, bobotKehadiran, sakit, terlambat, izin, alfa, bobotKedisiplinan, sp1, sp2, sp3, bobotKompetensi, elearning, implementasi, konten, bobotKpi, targetProduksi, planVsReal, komplain, temuanAudit, yieldProduksi, biayaRp, nilai5R
        });

        simpan(data)
    } else {
        // Cek apakah file adalah Excel (ekstensi .xls atau .xlsx)
        let allowedExtensions = ["application/vnd.openxmlformats-officedocument.spreadsheetml.sheet", "application/vnd.ms-excel"];
        if (!allowedExtensions.includes(file.type)) {
            alert("File harus berformat Excel (.xls atau .xlsx)");
            return;
        }

        let formData = new FormData();
        formData.append("file", file);

        document.getElementById('loading').style.display = 'flex';
        fetch('/api/bobot', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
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
            })
            .catch(error => {
                alert('Terjadi kesalahan saat menyimpan data!');
            });
    }
}

function batal() {
    updateForm("", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "");
}

function load() {
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/bobot', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(result => {
            document.getElementById('loading').style.display = 'none';
            tampil(result.data);
        })
        .catch(error => {
            alert('Terjadi kesalahan saat mengambil data!');
        });
}

function tampil(data) {
    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    if ($.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable().destroy();
    }

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var aksi = document.createElement("td");
        var level = document.createElement("td");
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
        var pemenuhanTargetProduksi = document.createElement("td");
        var planVsRealValueStockNok = document.createElement("td");
        var komplain = document.createElement("td");
        var ketepatanWaktuDantemuanAuditClosing = document.createElement("td");
        var yieldProdukFinishGood = document.createElement("td");
        var biayanRpPerKg = document.createElement("td");
        var nilai5R = document.createElement("td");
        var bobotKpi = document.createElement("td");

        no.className = 'text-xs text-secondary mb-0 text-center';
        aksi.className = 'text-xs text-secondary mb-0 text-center';
        level.className = 'text-xs text-secondary mb-0 text-center';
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
        pemenuhanTargetProduksi.className = 'text-xs text-secondary mb-0 text-center';
        planVsRealValueStockNok.className = 'text-xs text-secondary mb-0 text-center';
        komplain.className = 'text-xs text-secondary mb-0 text-center';
        ketepatanWaktuDantemuanAuditClosing.className = 'text-xs text-secondary mb-0 text-center';
        yieldProdukFinishGood.className = 'text-xs text-secondary mb-0 text-center';
        biayanRpPerKg.className = 'text-xs text-secondary mb-0 text-center';
        nilai5R.className = 'text-xs text-secondary mb-0 text-center';
        bobotKpi.className = 'text-xs text-secondary mb-0 text-center';

        no.textContent = index + 1;
        level.textContent = item.level;
        sakit.textContent = item.sakit;
        terlambat.textContent = item.terlambat;
        izin.textContent = item.izin;
        alfa.textContent = item.alfa;
        bobotKehadiran.textContent = item.bobot_kehadiran;
        sp1.textContent = item.sp1;
        sp2.textContent = item.sp2;
        sp3.textContent = item.sp3;
        bobotKedisiplinan.textContent = item.bobot_kedisiplinan;
        eLearning.textContent = item.elearning;
        implementasi.textContent = item.implementasi;
        konten.textContent = item.konten;
        bobotKompetensi.textContent = item.bobot_kompetensi;
        pemenuhanTargetProduksi.textContent = item.pemenuhan_target_produksi;
        planVsRealValueStockNok.textContent = item.plan_vs_real_value_stock_nok;
        komplain.textContent = item.komplain;
        ketepatanWaktuDantemuanAuditClosing.textContent = item.ketepatan_waktu_dan_temuan_audit_closing;
        yieldProdukFinishGood.textContent = item.yield_produk_finish_good;
        biayanRpPerKg.textContent = item.biaya_rp_per_kg;
        nilai5R.textContent = item.nilai5r;
        bobotKpi.textContent = item.bobot_kpi;

        const buttonUpdate = document.createElement("button");
        buttonUpdate.className = 'btn btn-info mr-1';
        const iconUpdate = document.createElement("i");
        iconUpdate.className = 'fas fa-edit';
        buttonUpdate.appendChild(iconUpdate);

        const buttonHapus = document.createElement("button");
        buttonHapus.className = 'btn btn-danger';
        const iconHapus = document.createElement("i");
        iconHapus.className = 'fas fa-trash';
        buttonHapus.appendChild(iconHapus);

        buttonUpdate.addEventListener('click', function() {
            title_f.textContent = "Form Ubah";
            button_f.textContent = "UBAH";
            id_hidden.value = item.id;
            updateForm(item.level, item.sakit, item.terlambat, item.izin, item.alfa, item.bobot_kehadiran, item.sp1, item.sp2, item.sp3, item.bobot_kedisiplinan, item.elearning, item.implementasi, item.konten, item.bobot_kompetensi, item.pemenuhan_target_produksi, item.plan_vs_real_value_stock_nok, item.komplain, item.ketepatan_waktu_dan_temuan_audit_closing, item.yield_produk_finish_good, item.biaya_rp_per_kg, item.nilai5r, item.bobot_kpi);
            div_f.style.display = "block";
        });

        buttonHapus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id
            });

            Swal.fire({
                title: 'Apakah anda yakin ingin menghapus ' + item.level + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/api/bobot_delete', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: kirim
                    })
                    .then(response => response.json())
                    .then(result => {
                        load();
                        document.getElementById('loading').style.display = 'none';
                        Swal.fire({
                            title: 'Pesan',
                            text: result.message,
                            icon: result.success ? 'success' : 'error'
                        });
                    })
                    .catch(error => {
                        alert('Terjadi kesalahan saat menyimpan data!');
                    });
                }
            });
        });

        aksi.appendChild(buttonUpdate);
        aksi.appendChild(buttonHapus);
        newRow.appendChild(no);
        newRow.appendChild(aksi);
        newRow.appendChild(level);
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
        newRow.appendChild(pemenuhanTargetProduksi);
        newRow.appendChild(komplain);
        newRow.appendChild(planVsRealValueStockNok);
        newRow.appendChild(ketepatanWaktuDantemuanAuditClosing);
        newRow.appendChild(yieldProdukFinishGood);
        newRow.appendChild(biayanRpPerKg);
        newRow.appendChild(nilai5R);
        newRow.appendChild(bobotKpi);

        tbody.appendChild(newRow);
    });

    $("#example1").DataTable({
        scrollX: true,
        scrollCollapse: true,
        "autoWidth": true,
        "buttons": ["colvis"],
        fixedColumns: {
            leftColumns: 3
        }
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
}

function simpan(data) {
    document.getElementById('loading').style.display = 'flex';
    fetch((id_hidden.value === "") ? '/api/bobot' : '/api/bobot_update', {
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
            load();
        })
        .catch(error => {
            alert('Terjadi kesalahan saat menyimpan data!');
        });
}

function updateForm(d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12, d13, d14, d15, d16, d17, d18, d19, d20, d21, d22) {
    document.getElementById('level-input').value = d1;
    document.getElementById('bobot-kehadiran').value = d2;
    document.getElementById('sakit-input').value = d3;
    document.getElementById('terlambat-input').value = d4;
    document.getElementById('izin-input').value = d5;
    document.getElementById('alfa-input').value = d6;
    document.getElementById('bobot-kedisiplinan').value = d7;
    document.getElementById('sp1-input').value = d8;
    document.getElementById('sp2-input').value = d9;
    document.getElementById('sp3-input').value = d10;
    document.getElementById('bobot-kompetensi').value = d11;
    document.getElementById('elearning-input').value = d12;
    document.getElementById('implementasi-input').value = d13;
    document.getElementById('konten-input').value = d14;
    document.getElementById('bobot-kpi').value = d15;
    document.getElementById('pemenuhan-target-produksi').value = d16;
    document.getElementById('plan-vs-real-input').value = d17;
    document.getElementById('komplain-input').value = d18;
    document.getElementById('ketepatan-waktu').value = d19;
    document.getElementById('yield-produksi').value = d20;
    document.getElementById('biaya-rp-per-kg').value = d21;
    document.getElementById('nilai5r').value = d22;
}
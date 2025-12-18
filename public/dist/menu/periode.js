const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var div_f = document.getElementById("card-form");
var sta = document.getElementById("status_row");
var title_f = document.getElementById("title_card");
var button_f = document.getElementById("button_f");
var id_hidden = document.getElementById("id");
load();

document.addEventListener("DOMContentLoaded", function () {
    let bulanSelects = ["bulan"];
    let tahunSelects = ["tahun"];

    let bulanList = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    let tahunSekarang = new Date().getFullYear();
    let tahunList = [];
    for (let i = tahunSekarang - 5; i <= tahunSekarang + 5; i++) {
        tahunList.push(i);
    }

    bulanSelects.forEach(id => {
        let select = document.getElementById(id);
        bulanList.forEach((bulan, index) => {
            let option = document.createElement("option");
            option.value = index + 1;
            option.text = bulan;
            select.appendChild(option);
        });
    });

    // Isi dropdown tahun
    tahunSelects.forEach(id => {
        let select = document.getElementById(id);
        tahunList.forEach(tahun => {
            let option = document.createElement("option");
            option.value = tahun;
            option.text = tahun;
            select.appendChild(option);
        });
    });
});

function show() {
    title_f.textContent = "Form Tambah";
    button_f.textContent = "SIMPAN";
    id_hidden.value = "";
    div_f.style.display = "block";
    sta.style.display = "none";
    batal();
}

function validateForm() {
    const tahun = document.getElementById('tahun').value;
    const bulan = document.getElementById('bulan').value;
    const mulai = document.getElementById('mulai').value;
    const selesai = document.getElementById('selesai').value;
    const status = document.getElementById('status').value;
    const id = id_hidden.value;

    if (!tahun || tahun === "") {
        alert("Tahun tidak boleh kosong!");
        return false;
    }

    if (!bulan || bulan === "") {
        alert("Bulan tidak boleh kosong!");
        return false;
    }

    if (!mulai || mulai === "") {
        alert("Waktu Mulai tidak boleh kosong!");
        return false;
    }

    if (!selesai || selesai === "") {
        alert("Waktu selesai tidak boleh kosong!");
        return false;
    }

    if (new Date(selesai) <= new Date(mulai)) {
        alert("Waktu mulai tidak valid, karena lebih kecil dari waktu selesai!");
        return false;
    }

    if (id !== '' && status.value === '') {
        alert("Status tidak boleh kosong!");
        return false;
    }

    if (id !== '') {
        const data = JSON.stringify({
            tahun, bulan, mulai, selesai, status, id
        });

        simpan(data);
    } else {
        const data = JSON.stringify({
            tahun, bulan, mulai, selesai
        });

        simpan(data);
    }
}

function batal() {
    updateForm("", "", "", "", "");
}

function load() {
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
            document.getElementById('loading').style.display = 'none';
            tampil(result.data);
        })
        .catch(error => {
            alert('Terjadi kesalahan saat mengambil data!');
        });
}

function tampil(data) {
    if ($.fn.DataTable.isDataTable('#example2')) {
        $('#example2').DataTable().destroy();
    }

    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    let bulanList = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var aksi = document.createElement("td");
        var tahun = document.createElement("td");
        var bulan = document.createElement("td");
        var mulai = document.createElement("td");
        var selesai = document.createElement("td");
        var status = document.createElement("td");

        no.className = 'text-xs text-secondary mb-0 text-center';
        aksi.className = 'text-xs text-secondary mb-0 text-center';
        tahun.className = 'text-xs text-secondary mb-0 text-center';
        bulan.className = 'text-xs text-secondary mb-0 text-center';
        mulai.className = 'text-xs text-secondary mb-0 text-center';
        selesai.className = 'text-xs text-secondary mb-0 text-center';
        status.className = 'text-xs text-secondary mb-0 text-center';

        no.textContent = index + 1;
        tahun.textContent = item.tahun;
        bulan.textContent = bulanList[item.bulan - 1];
        mulai.textContent = item.mulai;
        selesai.textContent = item.selesai;

        const buttonStatus = document.createElement("button");
        buttonStatus.className = (item.status === '1') ? 'btn btn-info ' : 'btn btn-secondary';
        buttonStatus.textContent = (item.status === '1') ? "Aktif" : "Tidak Aktif";
        status.appendChild(buttonStatus);

        const buttonUpdate = document.createElement("button");
        buttonUpdate.className = 'btn btn-info mr-1';
        const iconUpdate = document.createElement("i");
        iconUpdate.className = 'fas fa-edit';
        buttonUpdate.appendChild(iconUpdate);

        const buttonHapus = document.createElement("button");
        buttonHapus.className = 'btn btn-danger mr-1';
        const iconHapus = document.createElement("i");
        iconHapus.className = 'fas fa-trash';
        buttonHapus.appendChild(iconHapus);

        const buttonTambah = document.createElement("button");
        buttonTambah.className = 'btn btn-warning';
        buttonTambah.setAttribute('data-toggle', 'modal');
        buttonTambah.setAttribute('data-target', '#modal-default');
        const iconTambah = document.createElement("i");
        iconTambah.className = 'fas fa-users';
        buttonTambah.appendChild(iconTambah);

        buttonStatus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id,
                status: (item.status === '1') ? '0' : '1'
            });

            document.getElementById('loading').style.display = 'flex';
            fetch('/api/periode_status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: kirim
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
        });

        buttonUpdate.addEventListener('click', function() {
            title_f.textContent = "Form Ubah";
            button_f.textContent = "UBAH";
            id_hidden.value = item.id;
            updateForm(item.tahun, item.bulan, item.mulai, item.selesai, item.status);
            div_f.style.display = "block";
            sta.style.display = "block";
        });

        buttonHapus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id
            });

            Swal.fire({
                title: 'Apakah anda yakin ingin menghapus periode tahun ' + item.tahun + ' bulan ' + bulanList[item.bulan - 1] + ' ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('loading').style.display = 'flex';
                    fetch('/api/periode_delete', {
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

        buttonTambah.addEventListener('click', function() {
            var title = document.getElementById("title_modal");
            title.textContent = 'Periode ' + item.tahun + ' bulan ' + bulanList[item.bulan - 1];
            loadData(item.id);
        });

        aksi.appendChild(buttonUpdate);
        aksi.appendChild(buttonHapus);
        // aksi.appendChild(buttonTambah);
        newRow.appendChild(no);
        newRow.appendChild(tahun);
        newRow.appendChild(bulan);
        newRow.appendChild(mulai);
        newRow.appendChild(selesai);
        newRow.appendChild(status);
        newRow.appendChild(aksi);

        tbody.appendChild(newRow);
    });

    $("#example2").DataTable({
        scrollX: true,
        scrollCollapse: true,
        "autoWidth": false,
        "buttons": ["colvis"],
        fixedColumns: {
            leftColumns: 3
        }
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');
}

function loadData(id){
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/daftar', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({id})
    })
    .then(response => response.json())
    .then(result => {
        document.getElementById('loading').style.display = 'none';
        loadPeriode(result);
    })
    .catch(error => {
        alert('Terjadi kesalahan saat menyimpan data!');
    });

    
}

function loadPeriode(result) {
    var tbody = document.getElementById("data_peserta");
    tbody.innerHTML = "";

    if ($.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable().destroy();
    }

    result.data.forEach((item, index) => {
        var row_peserta = document.createElement("tr");

        var no = document.createElement("td");
        var nama = document.createElement("td");
        var divisi = document.createElement("td");
        var belum = document.createElement("td");
        var sudah = document.createElement("td");
        var status = document.createElement("td");
        var statuss = document.createElement("td");

        const buttonStatusPeserta = document.createElement("button");
        buttonStatusPeserta.className = (item.status === '1') ? 'btn btn-info ' : 'btn btn-secondary';
        buttonStatusPeserta.textContent = (item.status === '1') ? "Aktif" : "Tidak Aktif";
        statuss.appendChild(buttonStatusPeserta);
        
        buttonStatusPeserta.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id,
                status: (item.status === '1') ? '0' : '1'
            });
            
            document.getElementById('loading').style.display = 'flex';
            fetch('/api/peserta_status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: kirim
            })
            .then(response => response.json())
            .then(result => {
                document.getElementById('loading').style.display = 'none';
                Swal.fire({
                    title: 'Pesan',
                    text: result.message,
                    icon: result.success ? 'success' : 'error'
                });
                loadData(id);
            })
            .catch(error => {
                alert('Terjadi kesalahan saat menyimpan data!');
            });
        });
        
        no.textContent = index + 1;
        nama.textContent = item.name_user;
        divisi.textContent = item.name_devisi;
        belum.textContent = item.belum;
        sudah.textContent = item.sudah;

        const buttonTugas = document.createElement("button");
        buttonTugas.className = (item.belum !== '0') ? 'btn btn-danger ' : 'btn btn-success';
        buttonTugas.textContent = (item.belum !== '0') ? "Belum" : "Selesai";
        status.appendChild(buttonTugas);

        row_peserta.appendChild(no);
        row_peserta.appendChild(nama);
        row_peserta.appendChild(divisi);
        row_peserta.appendChild(sudah);
        row_peserta.appendChild(belum);
        row_peserta.appendChild(status);
        row_peserta.appendChild(statuss);
        tbody.appendChild(row_peserta);
    });

    $("#example1").DataTable({
        scrollX: true,
        scrollCollapse: true,
        "autoWidth": false,
        "buttons": ["colvis"],
        fixedColumns: {
            leftColumns: 3
        }
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
}

function simpan(data) {
    document.getElementById('loading').style.display = 'flex';
    fetch((id_hidden.value === "") ? '/api/periode' : '/api/periode_update', {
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

function updateForm(d1, d2, d3, d4, d5) {
    document.getElementById('tahun').value = d1;
    document.getElementById('bulan').value = d2;
    document.getElementById('mulai').value = d3;
    document.getElementById('selesai').value = d4;
    document.getElementById('status').value = d5;
}
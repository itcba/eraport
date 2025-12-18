const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var div_f = document.getElementById("card-form");
var div_e = document.getElementById("card-excel");
var title_f = document.getElementById("title_card");
var title_e = document.getElementById("title_carde");
var button_f = document.getElementById("button_f");
var button_e = document.getElementById("button_e");
var id_hidden = document.getElementById("id_update");
load();

function show() {
    title_f.textContent = "Form Tambah";
    button_f.textContent = "SIMPAN";
    id_hidden.value = "";
    div_f.style.display = "block";
    batal();
}

function showExcel() {
    title_e.textContent = "Form Excel";
    button_e.textContent = "SIMPAN";
    div_e.style.display = "block";
}

function validateForm() {
    const id = document.getElementById('id_update').value;
    const kepala = document.getElementById('kepala').value;
    const nama = document.getElementById('name').value;
    const devisi = document.getElementById('devisi').value;
    const level = document.getElementById('level').value;
    const nip = document.getElementById('nip').value;

    const file_excel = document.getElementById('file_excel');
    const file = file_excel.files[0];

    if (file){
        // Cek apakah file adalah Excel (ekstensi .xls atau .xlsx)
        let allowedExtensions = ["application/vnd.openxmlformats-officedocument.spreadsheetml.sheet", "application/vnd.ms-excel"];
        if (!allowedExtensions.includes(file.type)) {
            alert("File harus berformat Excel (.xls atau .xlsx)");
            return;
        }

        const kepala = document.getElementById('kepalae').value;
        const devisi = document.getElementById('devisie').value;
        const level = document.getElementById('levele').value;

        if (!kepala || kepala.trim() === "") {
            alert("Silahkan pilih user kepala!");
            return false;
        }
        
        if (!devisi || devisi.trim() === "") {
            alert("Devisi tidak boleh kosong!");
            return false;
        }

        if (!level || level.trim() === "") {
            alert("Level tidak boleh kosong!");
            return false;
        }

        let formData = new FormData();
        formData.append("file", file);
        formData.append("id", kepala);
        formData.append("divisi", devisi);
        formData.append("level", level);

        document.getElementById('loading').style.display = 'flex';
        fetch('/api/karyawan', {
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
            load();
        })
        .catch(error => {
            alert('Terjadi kesalahan saat menyimpan data!');
        });
    } else {
        if (!kepala || kepala.trim() === "") {
            alert("Silahkan pilih user kepala!");
            return false;
        }

        if (!nama || nama.trim() === "") {
            alert("Nama tidak boleh kosong!");
            return false;
        }

        if (!devisi || devisi.trim() === "") {
            alert("Devisi tidak boleh kosong!");
            return false;
        }

        if (!level || level.trim() === "") {
            alert("Level tidak boleh kosong!");
            return false;
        }

        if (!nip || nip.trim() === "") {
            alert("NIP tidak boleh kosong!");
            return false;
        }

        const data = JSON.stringify({
            id, kepala, nama, nip, devisi, level
        });

        simpan(data)
    }
}

function jalan(){
    document.getElementById('downloadLink').click();
}

function batal() {
    updateForm("", "", "", "", "");
}

function load() {
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/karyawan', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(resultKaryawan => {
            fetch('/api/devisi', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(result => {
                fetch('/api/bobot', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(resultLevel => {
                    fetch('/api/user_karyawan', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                    .then(response => response.json())
                    .then(resultUser => {
                        document.getElementById('loading').style.display = 'none';
                        tampil(resultKaryawan.data, result.data, resultLevel.data, resultUser.data);
                    })
                    .catch(error => {
                        console.log(error);
                        alert('Terjadi kesalahan saat mengambil data!');
                    });
                })
                .catch(error => {
                    console.log(error);
                    alert('Terjadi kesalahan saat mengambil data!');
                });
            })
            .catch(error => {
                console.log(error);
                alert('Terjadi kesalahan saat mengambil data!');
            });
        })
        .catch(error => {
            console.log(error);
            alert('Terjadi kesalahan saat mengambil data!');
        });
}

function tampil(data, dataDevisi, dataLevel, dataKaryawan) {
    var selectK = document.getElementById("kepala");
    var selectE = document.getElementById("kepalae");

    var select = document.getElementById("devisi");
    var selecto = document.getElementById("devisie");

    var selectL = document.getElementById("level");
    var selectLE = document.getElementById("levele");

    select.innerHTML = '';
    selectK.innerHTML = '';
    selectL.innerHTML = '';

    if ($.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable().destroy();
    }

    dataDevisi.forEach((item) => {
        var option = document.createElement("option");
        option.textContent = item.name_devisi;
        option.value = item.id;
        select.appendChild(option);

        var option = document.createElement("option");
        option.textContent = item.name_devisi;
        option.value = item.id;
        selecto.appendChild(option);
    });
    
    dataKaryawan.forEach((item, number) => {
        var option = document.createElement("option");
        option.textContent = item.name_user;
        option.value = item.id;
        selectK.appendChild(option);

        var option = document.createElement("option");
        option.textContent = item.name_user;
        option.value = item.id;
        selectE.appendChild(option);

        if (number === 0) dataKaryawan.forEach(itemm => {
            if (itemm.id === item.id) {
                selecto.value = item.devisi;
            }
        });
    });

    selectK.addEventListener('change', function() {
        const selectedValue = selectK.value;
        if (selectedValue) {
            dataKaryawan.forEach(item => {
                if (item.id === selectedValue) {
                    select.value = item.devisi;
                }
            });
        } else {
            alert('Pilih Kepala terlebih dahulu!');
        }
    });

    selectE.addEventListener('change', function() {
        const selectedValue = selectE.value;
        if (selectedValue) {
            dataKaryawan.forEach(item => {
                if (item.id === selectedValue) {
                    selecto.value = item.devisi;
                }
            });
        } else {
            alert('Pilih Kepala terlebih dahulu!');
        }
    });

    dataDevisi.forEach((item) => {
        var option = document.createElement("option");
        option.textContent = item.name_devisi;
        option.value = item.id;
        select.appendChild(option);

        var option = document.createElement("option");
        option.textContent = item.name_devisi;
        option.value = item.id;
        selecto.appendChild(option);
    });

    dataLevel.forEach((item) => {
        var option = document.createElement("option");
        option.textContent = item.level;
        option.value = item.id;
        selectL.appendChild(option);

        var option = document.createElement("option");
        option.textContent = item.level;
        option.value = item.id;
        selectLE.appendChild(option);
    });

    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var aksi = document.createElement("td");
        var nama = document.createElement("td");
        var devisi = document.createElement("td");
        var level = document.createElement("td");
        var status = document.createElement("td");
        var nip = document.createElement("td");

        no.className = 'text-xs text-secondary mb-0 text-center align-middle';
        aksi.className = 'text-xs text-secondary mb-0 text-center align-middle';
        nama.className = 'text-xs text-secondary mb-0 text-center align-middle';
        devisi.className = 'text-xs text-secondary mb-0 text-center align-middle';
        level.className = 'text-xs text-secondary mb-0 text-center align-middle';
        status.className = 'text-xs text-secondary mb-0 text-center align-middle';
        nip.className = 'text-xs text-secondary mb-0 text-center align-middle';
        
        dataDevisi.forEach((itemD) => {
            if (itemD.id === item.devisi) devisi.textContent = itemD.name_devisi;
        });

        dataLevel.forEach((itemD) => {
            if (itemD.id === item.level) level.textContent = itemD.level;
        });

        no.textContent = index + 1;
        nama.textContent = item.name_karyawan;
        nip.textContent = item.nip_karyawan;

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

        const buttonStatus = document.createElement("button");
        buttonStatus.className = (item.status === '1') ? 'btn btn-warning ' : 'btn btn-secondary';
        buttonStatus.textContent = (item.status === '1') ? "Aktif" : "Tidak Aktif";
        status.appendChild(buttonStatus);

        buttonStatus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id,
                status: (item.status === '1') ? '0' : '1'
            });

            document.getElementById('loading').style.display = 'flex';
            fetch('/api/karyawan_status', {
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
            div_f.style.display = "block";
            dataKaryawan.forEach(uhuy => {
                if (uhuy.devisi === item.devisi) updateForm(item.name_karyawan, item.devisi, item.nip_karyawan, item.level, uhuy.id);
            });
        });

        buttonHapus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id
            });

            Swal.fire({
                title: 'Apakah anda yakin ingin menghapus ' + item.name_karyawan + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('loading').style.display = 'flex';
                    fetch('/api/karyawan_delete', {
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
        newRow.appendChild(nip);
        newRow.appendChild(nama);
        newRow.appendChild(devisi);
        newRow.appendChild(level);
        newRow.appendChild(status);
        newRow.appendChild(aksi);

        tbody.appendChild(newRow);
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
    fetch((id_hidden.value === "") ? '/api/karyawan' : '/api/karyawan_update', {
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
    document.getElementById('name').value = d1;
    document.getElementById('devisi').value = d2;
    document.getElementById('nip').value = d3;
    document.getElementById('level').value = d4;
    document.getElementById('kepala').value = d5;
}
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var div_f = document.getElementById("card-form");
var title_f = document.getElementById("title_card");
var button_f = document.getElementById("button_f");
var id_hidden = document.getElementById("id_update");
load();

function show() {
    title_f.textContent = "Form Tambah";
    button_f.textContent = "SIMPAN";
    id_hidden.value = "";
    div_f.style.display = "block";
    batal();
}

function validateForm() {
    const id = document.getElementById('id_update').value;
    const nama = document.getElementById('name').value;
    const file_excel = document.getElementById('file_excel');
    const file = file_excel.files[0];

    if (!file){
        if (!nama || nama.trim() === "") {
            alert("Nama Devisi tidak boleh kosong!");
            return false;
        }

        const data = JSON.stringify({
            id, nama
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
        fetch('/api/devisi', {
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
    updateForm("");
}

function load() {
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/devisi', {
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
    if ($.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable().destroy();
    }

    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var nama = document.createElement("td");
        var aksi = document.createElement("td");

        no.className = 'text-xs text-secondary mb-0 text-center';
        nama.className = 'text-xs text-secondary mb-0 text-center';
        aksi.className = 'text-xs text-secondary mb-0 text-center';
        
        no.textContent = index + 1;
        nama.textContent = item.name_devisi;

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
            updateForm(item.name_devisi);
            div_f.style.display = "block";
        });

        buttonHapus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id
            });

            Swal.fire({
                title: 'Apakah anda yakin ingin menghapus ' + item.name_devisi + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/api/devisi_delete', {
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
        newRow.appendChild(nama);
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
    fetch((id_hidden.value === "") ? '/api/devisi' : '/api/devisi_update', {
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

function updateForm(d1) {
    document.getElementById('name').value = d1;
}
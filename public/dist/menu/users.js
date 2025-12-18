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
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const nama = document.getElementById('name').value;
    const devisi = document.getElementById('devisi').value;
    const nip = document.getElementById('nip').value;
    const jabatan = document.getElementById('jabatan').value;

    if (!username || username.trim() === "") {
        alert("Username tidak boleh kosong!");
        return false;
    }

    if (!password || password.trim() === "") {
        alert("Password tidak boleh kosong!");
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

    if (!nip || nip.trim() === "") {
        alert("NIP tidak boleh kosong!");
        return false;
    }

    if (!jabatan || jabatan.trim() === "") {
        alert("Jabatan tidak boleh kosong!");
        return false;
    }

    const data = JSON.stringify({id, username, password, nama, nip, devisi, jabatan});
    simpan(data)
}

function batal() {
    updateForm("", "", "", "", "", "");
}

function load() {
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/user', {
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
                document.getElementById('loading').style.display = 'none';
                tampil(resultKaryawan.data, result.data);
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

function tampil(data, dataDevisi) {
    var select = document.getElementById("devisi");

    dataDevisi.forEach((item) => {
        var option = document.createElement("option");
        option.textContent = item.name_devisi;
        option.value = item.id;
        select.appendChild(option);
    });

    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var aksi = document.createElement("td");
        var nama = document.createElement("td");
        var devisi = document.createElement("td");
        var nip = document.createElement("td");
        var jabatan = document.createElement("td");
        var username = document.createElement("td");
        
        dataDevisi.forEach((itemD) => {
            if (itemD.id === item.devisi) devisi.textContent = itemD.name_devisi;
        });

        no.textContent = index + 1;
        nama.textContent = item.name_user;
        nip.textContent = item.nip;
        jabatan.textContent = item.jabatan;
        username.textContent = item.email;

        const buttonUpdate = document.createElement("button");
        buttonUpdate.className = 'btn btn-info';
        const iconUpdate = document.createElement("i");
        iconUpdate.className = 'fas fa-edit';
        buttonUpdate.appendChild(iconUpdate);

        const buttonHapus = document.createElement("button");
        buttonHapus.className = 'btn btn-danger';
        const iconHapus = document.createElement("i");
        iconHapus.className = 'fas fa-trash';
        buttonHapus.appendChild(iconHapus);

        const buttonLogin = document.createElement("button");
        const br = document.createElement("br");
        buttonLogin.className = 'btn btn-warning';
        const iconLogin = document.createElement("i");
        iconLogin.className = 'fas fa-sign-in-alt';
        buttonLogin.appendChild(iconLogin);

        buttonLogin.addEventListener('click', function() {
            window.location.href = "/login/" + item.id;
        });
        
        buttonUpdate.addEventListener('click', function() {
            title_f.textContent = "Form Ubah";
            button_f.textContent = "UBAH";
            id_hidden.value = item.id;
            updateForm(item.name_user, item.devisi, item.nip, item.jabatan, item.email, item.password);
            div_f.style.display = "block";
        });

        buttonHapus.addEventListener('click', function() {
            const kirim = JSON.stringify({
                id: item.id
            });

            Swal.fire({
                title: 'Apakah anda yakin ingin menghapus ' + item.name_user + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('loading').style.display = 'flex';
                    fetch('/api/user_delete', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: kirim
                    })
                    .then(response => response.json())
                    .then(result => {
                        newRow.remove();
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
        aksi.appendChild(br);
        aksi.appendChild(buttonLogin);
        newRow.appendChild(no);
        newRow.appendChild(aksi);
        newRow.appendChild(nama);
        newRow.appendChild(username);
        newRow.appendChild(devisi);
        newRow.appendChild(nip);
        newRow.appendChild(jabatan);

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
    fetch((id_hidden.value === "") ? '/api/user' : '/api/user_update', {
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
        })
        .catch(error => {
            alert('Terjadi kesalahan saat menyimpan data!');
        });
}

function updateForm(d1, d2, d3, d4, d5, d6) {
    document.getElementById('name').value = d1;
    document.getElementById('devisi').value = d2;
    document.getElementById('nip').value = d3;
    document.getElementById('jabatan').value = d4;
    document.getElementById('username').value = d5;
    document.getElementById('password').value = d6;
}
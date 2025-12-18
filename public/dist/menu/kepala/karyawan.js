const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var div_f = document.getElementById("card-form");
var title_f = document.getElementById("title_card");
var button_f = document.getElementById("button_f");
var id_hidden = document.getElementById("id_update");
load();

function jalan(){
    document.getElementById('downloadLink').click();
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
    .then(resul => {
        document.getElementById('loading').style.display = 'none';
        tampil(resul.data);
    })
    .catch(error => {
        console.log(error);
        alert('Terjadi kesalahan saat mengambil data!');
    });
}

function tampil(data) {
    var tbody = document.getElementById("data_row");
    tbody.innerHTML = "";

    data.forEach((item, index) => {
        var newRow = document.createElement("tr");

        var no = document.createElement("td");
        var nama = document.createElement("td");
        var devisi = document.createElement("td");
        var level = document.createElement("td");
        var nip = document.createElement("td");

        no.className = 'text-xs text-secondary mb-0 text-center';
        nama.className = 'text-xs text-secondary mb-0 text-center';
        devisi.className = 'text-xs text-secondary mb-0 text-center';
        level.className = 'text-xs text-secondary mb-0 text-center';
        nip.className = 'text-xs text-secondary mb-0 text-center';

        no.textContent = index + 1;
        nama.textContent = item.name_karyawan;
        nip.textContent = item.nik;
        devisi.textContent = item.divisi;
        level.textContent = item.level;

        newRow.appendChild(no);
        newRow.appendChild(nip);
        newRow.appendChild(nama);
        newRow.appendChild(devisi);
        newRow.appendChild(level);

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
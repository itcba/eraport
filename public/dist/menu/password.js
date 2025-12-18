const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function simpan(data) {
    const oldpassword = document.getElementById('old-password').value; 
    const password = document.getElementById('password').value; 
    const repassword = document.getElementById('re-password').value;

    if (oldpassword === '') {
        Swal.fire({
            title: 'Pesan',
            text: 'Password Lama Tidak Boleh Kosong',
            icon: 'error'
        });
    } else if (password === '') {
        Swal.fire({
            title: 'Pesan',
            text: 'Password Baru Tidak Boleh Kosong',
            icon: 'error'
        });
    } else if (repassword === '') {
        Swal.fire({
            title: 'Pesan',
            text: 'Ketik ulang password baru ada di kolom "Re Password"',
            icon: 'error'
        });
    } else if (oldpassword === password) {
        Swal.fire({
            title: 'Pesan',
            text: 'Password Lama tidak boleh sama dengan password baru',
            icon: 'error'
        });
    } else if (password !== repassword){
        Swal.fire({
            title: 'Pesan',
            text: 'Password Baru harus sama dengan kolom "Re Password"',
            icon: 'error'
        });
    } else {
        document.getElementById('loading').style.display = 'flex';
        fetch('/api/password', {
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
}
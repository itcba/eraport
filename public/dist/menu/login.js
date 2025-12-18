const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.getElementById('loginForm').addEventListener('keypress', function(event) {
  if (event.key === 'Enter') uhuy();
});

function uhuy() {
    const username = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!username || username.trim() === "") {
        Swal.fire({
            title: 'Pesan',
            text: "Username tidak boleh kosong!",
            icon: 'error'
        });
        return false;
    }

    if (!password || password.trim() === "") {
        Swal.fire({
            title: 'Pesan',
            text: "Password tidak boleh kosong!",
            icon: 'error'
        });
        return false;
    }

    const data = JSON.stringify({username, password});
    simpan(data);
}

function simpan(data) {
    document.getElementById('loading').style.display = 'flex';
    fetch('/api/login', {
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
                icon: result.action ? 'success' : 'error'
            });

            if (result.action) window.location.href = "/dashboard";
        })
        .catch(error => {
            alert('Terjadi kesalahan saat menyimpan data!');
            console.log(error);
        });
}
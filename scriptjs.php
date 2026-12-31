
window.addEventListener("load", function () {
    alert("Selamat datang di website Jelajah Indonesia!");
});

document.querySelector("form").addEventListener("submit", function(event) {
    const nama = document.querySelector('[name="nama"]').value.trim();
    const email = document.querySelector('[name="email"]').value.trim();
    const pesan = document.querySelector('[name="pesan"]').value.trim();

    if (!nama || !email || !pesan) {
        alert("Semua kolom harus diisi!");
        event.preventDefault();
    } else {
        alert("Pesan sedang dikirim!");
    }
});

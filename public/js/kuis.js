const daftarSoal = document.querySelectorAll('.soal');
const btnSelanjutnya = document.getElementById('btnSelanjutnya');
const btnSubmit = document.getElementById('btnSubmit');
let aktif = 0;

function tampilkan() {
    daftarSoal.forEach(function (el, i) {
        el.hidden = i !== aktif;
    });

    const terakhir = (aktif === daftarSoal.length - 1);
    btnSelanjutnya.hidden = terakhir;
    btnSubmit.hidden = !terakhir;
}

function sudahDijawab() {
    return daftarSoal[aktif].querySelector('input:checked') !== null;
}

btnSelanjutnya.addEventListener('click', function () {
    if (!sudahDijawab()) {
        alert('Pilih salah satu jawaban dulu.');
        return;
    }
    aktif++;
    tampilkan();
});

document.getElementById('formKuis').addEventListener('submit', function (e) {
    if (!sudahDijawab()) {
        e.preventDefault();
        alert('Pilih salah satu jawaban dulu.');
    }
});

tampilkan();

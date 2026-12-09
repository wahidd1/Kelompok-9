let nomorSoal = 1;
const daftarSoal = document.getElementById('daftarSoal');

document.getElementById('btnTambahSoal').addEventListener('click', function () {
    const html = document.getElementById('tplSoal').innerHTML.replaceAll('__I__', nomorSoal);
    nomorSoal++;
    daftarSoal.insertAdjacentHTML('beforeend', html);
});

daftarSoal.addEventListener('click', function (e) {
    if (!e.target.classList.contains('btn-hapus-soal')) {
        return;
    }

    if (daftarSoal.querySelectorAll('.blok-soal').length > 1) {
        e.target.closest('.blok-soal').remove();
    } else {
        alert('Minimal harus ada 1 soal.');
    }
});

if (document.getElementById('modalKuis').dataset.reopen === '1') {
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('modalKuis')).show();
    });
}

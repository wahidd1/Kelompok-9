function pilihRole(role) {
    document.getElementById('inputRole').value = role;

    document.getElementById('tabUser').classList.toggle('btn-primary', role === 'user');
    document.getElementById('tabUser').classList.toggle('btn-outline-primary', role !== 'user');

    document.getElementById('tabAdmin').classList.toggle('btn-primary', role === 'admin');
    document.getElementById('tabAdmin').classList.toggle('btn-outline-primary', role !== 'admin');
}

document.getElementById('tabUser').addEventListener('click', () => pilihRole('user'));
document.getElementById('tabAdmin').addEventListener('click', () => pilihRole('admin'));

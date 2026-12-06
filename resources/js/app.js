// Bootstrap JS (navbar collapse, dropdown, modal, alert) dari NPM
import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

// Konfirmasi sebelum menghapus data: <form data-confirm="Yakin hapus?">
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

// Pratinjau gambar sebelum diupload: <input type="file" data-preview="#idGambar">
document.addEventListener('change', (event) => {
    const input = event.target;
    if (!input.matches('input[type=file][data-preview]') || !input.files?.[0]) return;

    const img = document.querySelector(input.dataset.preview);
    if (img) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('d-none');
    }
});

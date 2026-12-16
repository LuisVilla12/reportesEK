

import Alpine from 'alpinejs';
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';
import Swal from 'sweetalert2'
window.Swal = Swal;

window.Alpine = Alpine;
Alpine.start();



const notyf = new Notyf({
    duration: 4000,
    position: {
        x: 'right',
        y: 'top',
    },
});

window.notyf = notyf;

// Leer mensajes de Laravel
const flash = document.getElementById('flash-messages');

if (flash) {
    if (flash.dataset.success) {
        notyf.success(flash.dataset.success);
    }

    if (flash.dataset.error) {
        notyf.error(flash.dataset.error);
    }
}

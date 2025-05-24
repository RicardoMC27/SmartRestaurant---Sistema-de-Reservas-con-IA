import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

Echo.channel('reservations')
    .listen('ReservationCreated', (e) => {
        alert(`✅ Reserva #${e.id} confirmada (${e.mesa} – ${e.fecha} ${e.hora})`);
    });

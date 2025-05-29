import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

Echo.channel("reservations").listen("ReservationCreated", (e) => {
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: `Reserva #${e.reservation.id} confirmada (${e.reservation.date} – ${e.reservation.time})`,
        showConfirmButton: false,
        timer: 3000,
    });
});

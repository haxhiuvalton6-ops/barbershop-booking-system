document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('appointment_date');
    const barberSelect = document.getElementById('barber_id');
    const slotsBox = document.getElementById('timeSlots');
    const timeInput = document.getElementById('appointment_time');

    function loadSlots() {
        const date = dateInput?.value;
        const barberId = barberSelect?.value;
        if (!date || !barberId || !slotsBox) return;

        slotsBox.innerHTML = '<div class="text-center py-2"><div class="spinner-border spinner-border-sm"></div></div>';
        if (timeInput) timeInput.value = '';
        fetch('api/slots.php?date=' + encodeURIComponent(date) + '&barber_id=' + encodeURIComponent(barberId))
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(data => {
                slotsBox.innerHTML = '';
                if (!data.slots.length) {
                    slotsBox.innerHTML = '<p class="text-muted text-center small">Nuk ka orare të lira.</p>';
                    return;
                }
                const row = document.createElement('div');
                row.className = 'row g-2';
                data.slots.forEach(s => {
                    const col = document.createElement('div');
                    col.className = 'col-4 col-md-3';
                    const div = document.createElement('div');
                    div.className = 'time-slot' + (s.booked ? ' booked' : '');
                    div.textContent = s.time;
                    div.dataset.time = s.time;
                    if (!s.booked) div.onclick = function () {
                        document.querySelectorAll('.time-slot').forEach(x => x.classList.remove('selected'));
                        this.classList.add('selected');
                        if (timeInput) timeInput.value = s.time;
                    };
                    col.appendChild(div);
                    row.appendChild(col);
                });
                slotsBox.appendChild(row);
            })
            .catch(() => { slotsBox.innerHTML = '<p class="text-danger text-center small">Oraret nuk u ngarkuan. Provoni përsëri.</p>'; });
    }

    dateInput?.addEventListener('change', loadSlots);
    barberSelect?.addEventListener('change', loadSlots);

    document.getElementById('bookForm')?.addEventListener('submit', e => {
        if (timeInput && !timeInput.value) { e.preventDefault(); alert('Zgjidhni një orar!'); }
    });
});

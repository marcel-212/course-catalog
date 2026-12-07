document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('exam-form');
    const timer = document.getElementById('exam-timer');

    if (!form || !timer) return;

    let remaining = Number(timer.dataset.seconds);
    let saving = Promise.resolve();
    let submitting = false;

    async function saveAnswers() {
        const response = await fetch(form.dataset.saveUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(new FormData(form)),
        });

        if (!response.ok) {
            throw new Error('Nie udało się zapisać odpowiedzi.');
        }
    }

    // Automatyczny zapis po zmianie odpowiedzi.
    form.addEventListener('change', event => {
        if (!event.target.matches('input[type="radio"]')) return;

        saving = saving.then(() => saveAnswers());
    });

    // Zakończenie egzaminu.
    form.addEventListener('submit', async event => {
        if (submitting) return;

        event.preventDefault();
        submitting = true;

        try {
            await saving;
            form.submit();
        } catch (error) {
            submitting = false;
            console.error(error);
            alert('Nie udało się zapisać odpowiedzi. Spróbuj ponownie.');
        }
    });

    // Timer.
    function updateTimer() {
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        timer.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        if (remaining <= 0) {
            if (!submitting) {
                submitting = true;
                saving.finally(() => form.submit());
            }

            return;
        }

        remaining--;
    }

    updateTimer();

    const interval = setInterval(() => {
        updateTimer();

        if (remaining <= 0) {
            clearInterval(interval);
        }
    }, 1000);
});
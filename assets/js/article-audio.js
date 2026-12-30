document.querySelectorAll('[data-article-audio]').forEach(player => {
    const audio = player.querySelector('audio');
    const button = player.querySelector('[data-audio-toggle]');
    const duration = player.querySelector('[data-audio-duration]');
    const errorMessage = player.querySelector('[data-audio-error]');
    if (!audio || !button || !duration || !errorMessage || typeof audio.play !== 'function') return;

    const updateButton = () => {
        const playing = !audio.paused && !audio.ended;
        button.classList.toggle('is-playing', playing);
        button.setAttribute('aria-pressed', String(playing));
    };

    const updateDuration = () => {
        if (!Number.isFinite(audio.duration) || audio.duration <= 0) return;
        const totalSeconds = Math.floor(audio.duration);
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor(totalSeconds / 60) % 60;
        const seconds = String(totalSeconds % 60).padStart(2, '0');
        duration.textContent = hours
            ? `${hours}:${String(minutes).padStart(2, '0')}:${seconds}`
            : `${minutes}:${seconds}`;
        duration.hidden = false;
    };

    button.addEventListener('click', async () => {
        errorMessage.hidden = true;
        if (!audio.paused && !audio.ended) {
            audio.pause();
            return;
        }

        try {
            await audio.play();
        } catch (error) {
            if (error.name !== 'AbortError') errorMessage.hidden = false;
            updateButton();
        }
    });

    ['play', 'pause', 'ended'].forEach(event => audio.addEventListener(event, updateButton));
    audio.addEventListener('durationchange', updateDuration);
    audio.addEventListener('error', () => {
        errorMessage.hidden = false;
        updateButton();
    });

    updateButton();
    updateDuration();
    audio.hidden = true;
    button.hidden = false;
});

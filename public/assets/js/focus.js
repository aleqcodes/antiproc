const autoStartForm = document.querySelector('[data-autostart-form]');
const autoStartCounter = document.querySelector('[data-autostart-counter]');

if (autoStartForm && autoStartCounter) {
  let seconds = Number(autoStartForm.dataset.autostartSeconds || 5);
  autoStartCounter.textContent = String(seconds);

  const interval = setInterval(() => {
    seconds -= 1;
    autoStartCounter.textContent = String(Math.max(seconds, 0));

    if (seconds <= 0) {
      clearInterval(interval);
      autoStartForm.submit();
    }
  }, 1000);
}

const timerNode = document.querySelector('[data-session-timer]');
if (timerNode) {
  let remaining = Number(timerNode.dataset.remainingSeconds || 0);
  if (!Number.isFinite(remaining) || remaining < 0) {
    remaining = 0;
  }

  const draw = () => {
    const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
    const seconds = String(remaining % 60).padStart(2, '0');
    timerNode.textContent = `${minutes}:${seconds}`;
  };

  draw();

  const interval = setInterval(() => {
    remaining = Math.max(remaining - 1, 0);
    draw();

    if (remaining <= 0) {
      clearInterval(interval);
    }
  }, 1000);
}

const warning = document.querySelector('[data-visibility-warning]');
if (warning) {
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      warning.hidden = false;
      playAlert();
      return;
    }

    warning.hidden = true;
  });
}

function playAlert() {
  if (!window.AudioContext && !window.webkitAudioContext) {
    return;
  }

  const AudioCtx = window.AudioContext || window.webkitAudioContext;
  const ctx = new AudioCtx();
  const oscillator = ctx.createOscillator();
  const gain = ctx.createGain();

  oscillator.type = 'square';
  oscillator.frequency.value = 680;
  gain.gain.value = 0.06;

  oscillator.connect(gain);
  gain.connect(ctx.destination);

  oscillator.start();
  oscillator.stop(ctx.currentTime + 0.25);
}

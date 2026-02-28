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
  const ringNode = document.querySelector('[data-focus-ring]');
  const progressValueNode = document.querySelector('[data-session-progress-value]');
  const progressBarNode = document.querySelector('[data-session-progress-bar]');
  const isPaused = timerNode.dataset.isPaused === '1';

  let remaining = Number(timerNode.dataset.remainingSeconds || 0);
  if (!Number.isFinite(remaining) || remaining < 0) {
    remaining = 0;
  }

  let total = Number(timerNode.dataset.totalSeconds || remaining || 1);
  if (!Number.isFinite(total) || total <= 0) {
    total = Math.max(remaining, 1);
  }

  const draw = () => {
    const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
    const seconds = String(remaining % 60).padStart(2, '0');
    timerNode.textContent = `${minutes}:${seconds}`;

    const elapsed = Math.max(total - remaining, 0);
    const progress = Math.min(100, Math.max(0, Math.round((elapsed / total) * 100)));

    if (ringNode) {
      ringNode.style.setProperty('--progress', String(progress));
    }

    if (progressValueNode) {
      progressValueNode.textContent = `${progress}%`;
    }

    if (progressBarNode) {
      progressBarNode.style.width = `${progress}%`;
    }
  };

  draw();

  if (!isPaused) {
    const interval = setInterval(() => {
      remaining = Math.max(remaining - 1, 0);
      draw();

      if (remaining <= 0) {
        clearInterval(interval);
      }
    }, 1000);
  }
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

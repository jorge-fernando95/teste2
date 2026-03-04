const CONFIG = {
    POMODORO: 25 * 60,
    SHORT: 5 * 60,
    LONG: 15 * 60
};

class Pomodoro {
    constructor() {
        this.mode = "pomodoro";
        this.time = CONFIG.POMODORO;
        this.interval = null;
        this.isRunning = false;

        this.cache();
        this.events();
        this.updateDisplay();
        this.pauseBtn.classList.add("d-none");
    }

    cache() {
        this.timer = document.getElementById("timer");
        this.progress = document.getElementById("progress-bar");

        this.startBtn = document.getElementById("startBtn");
        this.pauseBtn = document.getElementById("pauseBtn");
        this.resetBtn = document.getElementById("resetBtn");

        this.pomodoroBtn = document.getElementById("pomodoroBtn");
        this.shortBtn = document.getElementById("shortBtn");
        this.longBtn = document.getElementById("longBtn");

        this.addBtn = document.getElementById("addMinute");
        this.removeBtn = document.getElementById("removeMinute");

        this.focaEstudo = document.getElementById("foca-estudando-luz-acesa");
        this.focaPausa = document.getElementById("foca-luz-apagada");
        this.focaDiversao = document.getElementById("foca-divertindo");

        this.alarm = document.getElementById("alarmSound");

        if (this.alarm) {
            this.alarm.volume = 0.5;
        }
    }

    events() {
        this.startBtn.onclick = () => this.start();
        this.pauseBtn.onclick = () => this.pause();
        this.resetBtn.onclick = () => this.reset();

        this.addBtn.onclick = () => this.adjust(60);
        this.removeBtn.onclick = () => this.adjust(-60);

        this.pomodoroBtn.onclick = () => this.setMode("pomodoro");
        this.shortBtn.onclick = () => this.setMode("short");
        this.longBtn.onclick = () => this.setMode("long");
    }

    setMode(mode) {
        this.pause();
        this.mode = mode;

        if (mode === "pomodoro") this.time = CONFIG.POMODORO;
        if (mode === "short") this.time = CONFIG.SHORT;
        if (mode === "long") this.time = CONFIG.LONG;

        this.updateButtons();
        this.updateDisplay();
    }

    start() {
        if (this.isRunning) return;

        this.isRunning = true;
        this.startBtn.classList.add("d-none");
        this.pauseBtn.classList.remove("d-none");

        this.interval = setInterval(() => this.tick(), 1000);
    }

    pause() {
        this.isRunning = false;
        clearInterval(this.interval);
        this.startBtn.classList.remove("d-none");
        this.pauseBtn.classList.add("d-none");
    }

    reset() {
        this.setMode("pomodoro");
    }

    tick() {
        if (this.time <= 0) {
            this.complete();
            return;
        }

        this.time--;
        this.updateDisplay();
    }

    complete() {
        this.pause();

        if (this.alarm) {
            this.alarm.currentTime = 0;
            this.alarm.play().catch(() => {});
        }

        if (this.mode === "pomodoro") {
            this.setMode("short");
        } else {
            this.setMode("pomodoro");
        }
    }

    adjust(sec) {
        if (this.isRunning) return;
        this.time = Math.max(60, this.time + sec);
        this.updateDisplay();
    }

    updateDisplay() {
        const min = String(Math.floor(this.time / 60)).padStart(2, "0");
        const sec = String(this.time % 60).padStart(2, "0");
        this.timer.textContent = `${min}:${sec}`;

        const total =
            this.mode === "pomodoro"
                ? CONFIG.POMODORO
                : this.mode === "short"
                ? CONFIG.SHORT
                : CONFIG.LONG;

        const percent = this.time / total;
        const offset = 1539.38 * percent;
        this.progress.style.strokeDashoffset = offset;

        this.updateMascote();
    }

    updateMascote() {
        this.focaEstudo.classList.add("d-none");
        this.focaPausa.classList.add("d-none");
        this.focaDiversao.classList.add("d-none");

        if (this.mode === "pomodoro") {
            this.focaEstudo.classList.remove("d-none");
        } else if (this.mode === "short") {
            this.focaPausa.classList.remove("d-none");
        } else {
            this.focaDiversao.classList.remove("d-none");
        }
    }

    updateButtons() {
        this.pomodoroBtn.classList.remove("active");
        this.shortBtn.classList.remove("active");
        this.longBtn.classList.remove("active");

        if (this.mode === "pomodoro") this.pomodoroBtn.classList.add("active");
        if (this.mode === "short") this.shortBtn.classList.add("active");
        if (this.mode === "long") this.longBtn.classList.add("active");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    new Pomodoro();
});
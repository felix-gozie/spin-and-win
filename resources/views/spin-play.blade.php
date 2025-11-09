@extends('layouts.app')

@section('title', 'Spin & Win')

@section('content')
<div class="min-h-[90vh] flex flex-col items-center justify-center bg-gradient-to-br from-yellow-100 via-pink-100 to-purple-100 px-4">
    <h1 class="text-3xl md:text-4xl font-extrabold text-purple-700 mb-8 text-center">🎡 Spin & Win Game</h1>

    <div class="relative w-[300px] h-[300px] md:w-[400px] md:h-[400px] flex items-center justify-center">
        <canvas id="wheelCanvas" width="400" height="400" class="w-full h-full rounded-full shadow-2xl border-[10px] border-purple-600"></canvas>

        <button id="spinBtn"
            class="absolute w-20 h-20 md:w-24 md:h-24 bg-purple-600 text-white rounded-full font-bold text-lg flex items-center justify-center shadow-2xl hover:bg-purple-700 active:scale-95 transition-transform">
            SPIN
        </button>
    </div>

    <p id="result" class="mt-8 text-lg md:text-xl font-semibold text-slate-700 text-center"></p>

    <audio id="spinSound" src="https://cdn.pixabay.com/download/audio/2023/01/09/audio_2f82f1e8b2.mp3?filename=spin-wheel-110696.mp3"></audio>
    <audio id="winSound" src="https://cdn.pixabay.com/download/audio/2022/03/15/audio_bf9f95493a.mp3?filename=small-crowd-cheer-6713.mp3"></audio>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
const canvas = document.getElementById("wheelCanvas");
const ctx = canvas.getContext("2d");
const spinBtn = document.getElementById("spinBtn");
const resultText = document.getElementById("result");


const spinSound = new Audio("https://cdn.pixabay.com/download/audio/2023/01/09/audio_2f82f1e8b2.mp3?filename=spin-wheel-110696.mp3");
const winSound = new Audio("https://cdn.pixabay.com/download/audio/2022/03/15/audio_bf9f95493a.mp3?filename=small-crowd-cheer-6713.mp3");
const loseSound = new Audio("https://cdn.pixabay.com/download/audio/2022/03/15/audio_3f0b6b4b09.mp3?filename=fail-144746.mp3");


document.body.addEventListener('click', () => {
    spinSound.volume = 0.4;
    winSound.volume = 0.6;
    loseSound.volume = 0.6;
}, { once: true });

const rewards = ["₦100", "₦200", "₦500", "₦1000", "Free Spin", "Try Again"];
const colors = ["#FFB703", "#8ECAE6", "#FB8500", "#FF006E", "#8338EC", "#219EBC"];

let startAngle = 0;
let arc = Math.PI / (rewards.length / 2);
let spinTimeout = null;
let spinAngleStart = 0;
let spinTime = 0;
let spinTimeTotal = 0;

function drawWheel() {
    const outsideRadius = canvas.width / 2 - 10;
    const textRadius = outsideRadius - 50;
    const insideRadius = 30;

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.strokeStyle = "white";
    ctx.lineWidth = 4;
    ctx.font = "bold 18px 'Arial'";

    for (let i = 0; i < rewards.length; i++) {
        const angle = startAngle + i * arc;
        ctx.fillStyle = colors[i];
        ctx.beginPath();
        ctx.arc(canvas.width / 2, canvas.height / 2, outsideRadius, angle, angle + arc, false);
        ctx.arc(canvas.width / 2, canvas.height / 2, insideRadius, angle + arc, angle, true);
        ctx.fill();
        ctx.save();

        ctx.fillStyle = "white";
        ctx.translate(
            canvas.width / 2 + Math.cos(angle + arc / 2) * textRadius,
            canvas.height / 2 + Math.sin(angle + arc / 2) * textRadius
        );
        ctx.rotate(angle + arc / 2 + Math.PI / 2);
        const text = rewards[i];
        ctx.fillText(text, -ctx.measureText(text).width / 2, 0);
        ctx.restore();
    }

    ctx.beginPath();
    ctx.arc(canvas.width / 2, canvas.height / 2, insideRadius, 0, 2 * Math.PI);
    ctx.fillStyle = "#fff";
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = "#7e22ce";
    ctx.stroke();
    ctx.fillStyle = "#7e22ce";
    ctx.font = "bold 16px 'Arial'";
    ctx.fillText("🎯", canvas.width / 2 - 12, canvas.height / 2 + 6);
}

function rotateWheel() {
    const spinAngle = spinAngleStart - easeOut(spinTime, 0, spinAngleStart, spinTimeTotal);
    startAngle += (spinAngle * Math.PI) / 180;
    drawWheel();

    spinTime += 30;
    if (spinTime >= spinTimeTotal) {
        stopRotateWheel();
        return;
    }
    spinTimeout = setTimeout(rotateWheel, 30);
}

function stopRotateWheel() {
    const degrees = (startAngle * 180) / Math.PI + 90;
    const arcd = (arc * 180) / Math.PI;
    const index = Math.floor((360 - (degrees % 360)) / arcd) % rewards.length;
    const prize = rewards[index];

    spinSound.pause();
    spinSound.currentTime = 0;

    let message = "";
    let isWin = false;

    if (prize.includes("₦")) {
        message = `🎉 You won: <strong>${prize}</strong>`;
        isWin = true;
        winSound.play();
    } else if (prize === "Free Spin") {
        message = `🌀 You got a <strong>Free Spin!</strong>`;
        isWin = false;
        winSound.play();
    } else {
        message = `😅 <strong>Try again!</strong>`;
        loseSound.play();
    }

    resultText.innerHTML = message;

    if (isWin) {
        for (let i = 0; i < 5; i++) {
            setTimeout(() => {
                confetti({
                    particleCount: 80,
                    spread: 70,
                    origin: { y: 0.6 },
                });
            }, i * 300);
        }
    }

    const rewardValue = parseInt(prize.replace(/\D/g, "")) || 0;
    fetch("{{ route('spin.store') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json",
        },
        body: JSON.stringify({ reward: prize, value: rewardValue }),
    });

    spinBtn.disabled = false;
    spinBtn.style.opacity = 1;
}

function easeOut(t, b, c, d) {
    const ts = (t /= d) * t;
    const tc = ts * t;
    return b + c * (tc + -3 * ts + 3 * t);
}

spinBtn.addEventListener("click", () => {
    spinBtn.disabled = true;
    spinBtn.style.opacity = 0.7;
    resultText.textContent = "";

    spinSound.currentTime = 0;
    spinSound.play().catch(() => {});

    spinAngleStart = Math.random() * 10 + 10;
    spinTime = 0;
    spinTimeTotal = Math.random() * 3000 + 4000;
    rotateWheel();
});

drawWheel();
</script>

@endsection

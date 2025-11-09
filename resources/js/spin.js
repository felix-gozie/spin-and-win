const canvas = document.getElementById('wheel');


// handle crisp rendering on high DPR screens
function resizeCanvas() {
const dpr = window.devicePixelRatio || 1;
const rect = canvas.getBoundingClientRect();
canvas.width = rect.width * dpr;
canvas.height = rect.height * dpr;
ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
}


resizeCanvas();
window.addEventListener('resize', resizeCanvas);


const segments = [
{ label: '₦50', value: 5000 },
{ label: '₦100', value: 10000 },
{ label: 'Try Again', value: 0 },
{ label: '₦200', value: 20000 },
{ label: '₦500', value: 50000 },
{ label: '₦0', value: 0 },
{ label: '₦300', value: 30000 },
{ label: '₦1000', value: 100000 }
];


const colors = ['#FF6B6B', '#FFD93D', '#6BCB77', '#4D96FF', '#AA77FF', '#FF8AB3', '#FFB678', '#8EECF5'];


let startAngle = 0;
const segCount = segments.length;
const arc = (2 * Math.PI) / segCount;


function drawWheel() {
const cx = canvas.width / (2 * (window.devicePixelRatio||1));
const cy = canvas.height / (2 * (window.devicePixelRatio||1));
const radius = Math.min(cx, cy) - 8;


ctx.clearRect(0, 0, canvas.width, canvas.height);


for (let i = 0; i < segCount; i++) {
const angle = startAngle + i * arc;
ctx.beginPath();
ctx.moveTo(cx, cy);
ctx.arc(cx, cy, radius, angle, angle + arc);
ctx.closePath();
ctx.fillStyle = colors[i % colors.length];
ctx.fill();


// text
ctx.save();
ctx.translate(cx + Math.cos(angle + arc/2) * (radius * 0.6), cy + Math.sin(angle + arc/2) * (radius * 0.6));
ctx.rotate(angle + arc/2 + Math.PI/2);
ctx.fillStyle = '#06202A';
ctx.font = 'bold 14px system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue"';
ctx.text
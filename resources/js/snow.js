const canvas = document.getElementById('snow-canvas');
const ctx = canvas.getContext('2d');

const snowflakes = [];
const maxSnowflakes = 80;

function resizeCanvas() {
    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;
}

window.addEventListener('resize', resizeCanvas);
resizeCanvas();

class Snowflake {
    constructor() {
        this.reset();
    }

    reset() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * -canvas.height;
        this.radius = Math.random() * 3 + 1.5; // Tiny flakes
        this.speedY = Math.random() * 0.7 + 0.3;
        this.speedX = Math.random() * 0.5 - 0.25;
        this.angle = Math.random() * Math.PI * 2;
        this.angularSpeed = Math.random() * 0.01 - 0.005;
    }

    update() {
        this.angle += this.angularSpeed;
        this.x += Math.sin(this.angle) * 0.3 + this.speedX;
        this.y += this.speedY;

        if (this.y > canvas.height || this.x < 0 || this.x > canvas.width) {
            this.reset();
        }
    }

    draw() {
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(255, 255, 255, 0.8)';
        ctx.fill();
    }
}

function createSnowflakes() {
    while (snowflakes.length < maxSnowflakes) {
        snowflakes.push(new Snowflake());
    }
}

function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    snowflakes.forEach(flake => {
        flake.update();
        flake.draw();
    });
    requestAnimationFrame(animate);
}

createSnowflakes();
animate();

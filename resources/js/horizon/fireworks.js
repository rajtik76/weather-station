/**
 * Fireworks drawn as an engraving would: a rocket climbs on a dotted trail and bursts into dots that leave dotted trails.
 * The canvas runs only while there is something to draw.
 */

const PALETTES = [
    ["#ffd36b", "#fff1d6"],
    ["#ff5a4e", "#ffd36b"],
    ["#7be07a", "#fff1d6"],
    ["#7fb4ff", "#ffffff"],
    ["#ff8fd0", "#ffd36b"],
    ["#fff1d6", "#ff5a4e"],
];
const ROCKETS_PER_SECOND = 1.6;
const GRAVITY = 38;
const TRAIL_STEP = 0.045;
const TRAIL_DOTS = 7;

const pick = (list) => list[Math.floor(Math.random() * list.length)];
const between = (from, to) => from + Math.random() * (to - from);

/**
 * @param {HTMLCanvasElement} canvas
 * @returns {{setIntensity: (value: number) => void}}
 */
export function fireworks(canvas) {
    const context = canvas.getContext("2d");
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let intensity = 0;
    let width = 0;
    let height = 0;
    let frame = 0;
    let last = 0;
    const rockets = [];
    const sparks = [];

    function resize() {
        const ratio = Math.min(2, window.devicePixelRatio || 1);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
    }

    function launch() {
        const x = width * between(0.06, 0.94);
        rockets.push({
            x,
            y: height,
            fromX: x,
            fromY: height,
            toX: x + width * between(-0.04, 0.04),
            toY: height * between(0.15, 0.6),
            age: 0,
            climb: between(0.9, 1.4),
            colours: pick(PALETTES),
            trail: [],
        });
    }

    function burst(rocket) {
        const count = Math.round(between(34, 58));
        const reach = Math.max(36, width * between(0.035, 0.06));
        for (let k = 0; k < count; k++) {
            const angle = (k / count) * Math.PI * 2 + between(-0.08, 0.08);
            const speed = (reach / 0.75) * between(0.8, 1.1);
            sparks.push({
                x: rocket.x,
                y: rocket.y,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed,
                age: 0,
                life: between(1.5, 2.2),
                colour: k % 3 === 0 ? rocket.colours[1] : rocket.colours[0],
                trail: [],
                sampled: 0,
            });
        }
    }

    function dot(x, y, radius, colour, alpha) {
        context.globalAlpha = alpha;
        context.fillStyle = colour;
        context.beginPath();
        context.arc(x, y, radius, 0, Math.PI * 2);
        context.fill();
    }

    function step(seconds) {
        if (Math.random() < intensity * ROCKETS_PER_SECOND * seconds) {
            launch();
        }
        for (let index = rockets.length - 1; index >= 0; index--) {
            const rocket = rockets[index];
            rocket.age += seconds;
            const k = Math.min(1, rocket.age / rocket.climb);
            const eased = 1 - (1 - k) ** 2;
            rocket.x = rocket.fromX + (rocket.toX - rocket.fromX) * eased;
            rocket.y = rocket.fromY + (rocket.toY - rocket.fromY) * eased;
            if (rocket.trail.length === 0 || rocket.trail.at(-1).y - rocket.y > 9) {
                rocket.trail.push({ x: rocket.x, y: rocket.y });
            }
            if (k >= 1) {
                burst(rocket);
                rockets.splice(index, 1);
            }
        }
        for (let index = sparks.length - 1; index >= 0; index--) {
            const spark = sparks[index];
            spark.age += seconds;
            const drag = Math.exp(-1.6 * seconds);
            spark.vx *= drag;
            spark.vy = spark.vy * drag + GRAVITY * seconds;
            spark.x += spark.vx * seconds;
            spark.y += spark.vy * seconds;
            spark.sampled += seconds;
            if (spark.sampled >= TRAIL_STEP) {
                spark.sampled = 0;
                spark.trail.push({ x: spark.x, y: spark.y });
                if (spark.trail.length > TRAIL_DOTS) {
                    spark.trail.shift();
                }
            }
            if (spark.age >= spark.life) {
                sparks.splice(index, 1);
            }
        }
    }

    function draw() {
        context.clearRect(0, 0, width, height);
        for (const rocket of rockets) {
            rocket.trail.forEach((point, index) => {
                dot(
                    point.x,
                    point.y,
                    1.1,
                    rocket.colours[0],
                    ((index + 1) / rocket.trail.length) * 0.7,
                );
            });
            dot(rocket.x, rocket.y, 1.8, "#fff6e0", 1);
        }
        for (const spark of sparks) {
            const fade = Math.max(0, 1 - spark.age / spark.life);
            spark.trail.forEach((point, index) => {
                dot(
                    point.x,
                    point.y,
                    1.1,
                    spark.colour,
                    fade * ((index + 1) / (spark.trail.length + 1)) * 0.75,
                );
            });
            dot(spark.x, spark.y, 1.9, spark.colour, fade);
        }
        context.globalAlpha = 1;
    }

    function tick(time) {
        const seconds = Math.min(0.05, (time - last) / 1000);
        last = time;
        step(seconds);
        draw();
        if (intensity > 0 || rockets.length > 0 || sparks.length > 0) {
            frame = requestAnimationFrame(tick);
        } else {
            frame = 0;
        }
    }

    new ResizeObserver(resize).observe(canvas);
    resize();

    return {
        setIntensity(value) {
            intensity = reduced ? 0 : Math.max(0, Math.min(1, value));
            if (intensity > 0 && frame === 0) {
                last = performance.now();
                frame = requestAnimationFrame(tick);
            }
        },
    };
}

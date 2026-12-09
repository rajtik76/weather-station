/**
 * The Horizon sky: sun and moon over Plzeň and the day clock.
 */

import { pageLocale, t } from "../i18n";

const SITE = { latitude: 49.733242, longitude: 13.399911, zone: "Europe/Prague" };
const VIEW = { azimuthMin: 40, azimuthMax: 320, elevationMax: 66 };
const RAD = Math.PI / 180;
const DAY_MINUTES = 1440;
const MINUTE_MS = 60000;
const HORIZON_DIP = -0.833;

/** NOAA approximation, the same one as App\ValueObject\SolarPosition. */
function sun(ms) {
    const date = new Date(ms);
    const yearStart = Date.UTC(date.getUTCFullYear(), 0, 1);
    const dayOfYear = Math.floor((ms - yearStart) / 864e5) + 1;
    const hours = date.getUTCHours() + date.getUTCMinutes() / 60 + date.getUTCSeconds() / 3600;
    const g = ((2 * Math.PI) / 365) * (dayOfYear - 1 + (hours - 12) / 24);
    const equation =
        229.18 *
        (0.000075 +
            0.001868 * Math.cos(g) -
            0.032077 * Math.sin(g) -
            0.014615 * Math.cos(2 * g) -
            0.040849 * Math.sin(2 * g));
    const declination =
        0.006918 -
        0.399912 * Math.cos(g) +
        0.070257 * Math.sin(g) -
        0.006758 * Math.cos(2 * g) +
        0.000907 * Math.sin(2 * g) -
        0.002697 * Math.cos(3 * g) +
        0.00148 * Math.sin(3 * g);
    const hourAngle = ((hours * 60 + equation + 4 * SITE.longitude) / 4 - 180) * RAD;
    const latitude = SITE.latitude * RAD;
    const sineElevation =
        Math.sin(latitude) * Math.sin(declination) +
        Math.cos(latitude) * Math.cos(declination) * Math.cos(hourAngle);
    const azimuth =
        Math.atan2(
            Math.sin(hourAngle),
            Math.cos(hourAngle) * Math.sin(latitude) - Math.tan(declination) * Math.cos(latitude),
        ) /
            RAD +
        180;

    return { azimuth: (azimuth + 360) % 360, elevation: Math.asin(sineElevation) / RAD };
}

const zoneParts = new Intl.DateTimeFormat("en-GB", {
    timeZone: SITE.zone,
    hourCycle: "h23",
    year: "numeric",
    month: "2-digit",
    day: "2-digit",
    hour: "2-digit",
    minute: "2-digit",
    second: "2-digit",
});

function zoneOffsetMinutes(ms) {
    const parts = {};
    for (const part of zoneParts.formatToParts(new Date(ms))) {
        parts[part.type] = Number(part.value);
    }
    const asUtc = Date.UTC(
        parts.year,
        parts.month - 1,
        parts.day,
        parts.hour % 24,
        parts.minute,
        parts.second,
    );

    return Math.round((asUtc - ms) / MINUTE_MS);
}

function dayStart(ms) {
    const offset = zoneOffsetMinutes(ms) * MINUTE_MS;

    return Math.floor((ms + offset) / 864e5) * 864e5 - offset;
}

/** One local day: sunrise, sunset and solar noon in minutes after midnight, plus the path every 5 minutes. */
function day(ms) {
    const start = dayStart(ms);
    const path = [];
    let sunrise = null;
    let sunset = null;
    let noon = 0;
    let peak = -90;
    let previous = null;

    for (let minute = 0; minute <= DAY_MINUTES; minute++) {
        const position = sun(start + minute * MINUTE_MS);
        if (previous !== null && previous < HORIZON_DIP && position.elevation >= HORIZON_DIP) {
            sunrise = minute;
        }
        if (previous !== null && previous >= HORIZON_DIP && position.elevation < HORIZON_DIP) {
            sunset = minute;
        }
        if (position.elevation > peak) {
            peak = position.elevation;
            noon = minute;
        }
        if (minute % 5 === 0) {
            path.push({ minute, ...position, ...project(position.azimuth, position.elevation) });
        }
        previous = position.elevation;
    }

    return { start, sunrise, sunset, noon, peak, path };
}

/** Looking south: east on the left edge, west on the right, x and y as fractions of the sky box. */
function project(azimuth, elevation) {
    return {
        x: (azimuth - VIEW.azimuthMin) / (VIEW.azimuthMax - VIEW.azimuthMin),
        y: elevation / VIEW.elevationMax,
    };
}

function ramp(value, from, to) {
    const k = Math.min(1, Math.max(0, (value - from) / (to - from)));

    return k * k * (3 - 2 * k);
}

function stateAt(ms, today) {
    const position = sun(ms);
    const spot = project(position.azimuth, position.elevation);
    const minute = (ms - today.start) / MINUTE_MS;

    return {
        ms,
        minute,
        today,
        azimuth: position.azimuth,
        elevation: position.elevation,
        x: Math.min(1.15, Math.max(-0.15, spot.x)),
        y: spot.y,
        up: position.elevation > HORIZON_DIP,
        rising: minute < today.noon,
        daylight: ramp(position.elevation, -6, 6),
        night: 1 - ramp(position.elevation, -14, -3),
        golden: Math.exp(-(((position.elevation - 1) / 7) ** 2)),
    };
}

function channels(hex) {
    const value = parseInt(hex.slice(1), 16);

    return [(value >> 16) & 255, (value >> 8) & 255, value & 255];
}

/**
 * @param {Array<[number, string[]]>} stops elevation in degrees ascending, each with the same number of hex colours
 * @returns {string[]} one "r g b" triplet per colour, ready for rgb(var(--x))
 */
function palette(stops, elevation) {
    let lower = stops[0];
    let upper = stops[stops.length - 1];
    for (let i = 0; i < stops.length - 1; i++) {
        if (elevation >= stops[i][0] && elevation <= stops[i + 1][0]) {
            lower = stops[i];
            upper = stops[i + 1];
            break;
        }
    }
    if (elevation <= stops[0][0]) {
        upper = lower;
    }
    if (elevation >= stops[stops.length - 1][0]) {
        lower = upper;
    }
    const k = lower === upper ? 0 : (elevation - lower[0]) / (upper[0] - lower[0]);

    return lower[1].map((hex, index) => {
        const a = channels(hex);
        const b = channels(upper[1][index]);

        return a.map((channel, c) => Math.round(channel + (b[c] - channel) * k)).join(" ");
    });
}

function minuteLabel(minute) {
    const whole = ((Math.round(minute) % DAY_MINUTES) + DAY_MINUTES) % DAY_MINUTES;

    return (
        String(Math.floor(whole / 60)).padStart(2, "0") + ":" + String(whole % 60).padStart(2, "0")
    );
}

function figure(value, decimals = 0) {
    const text = Math.abs(value).toFixed(decimals).replace(".", ",");

    return value < 0 && Number(text.replace(",", ".")) !== 0 ? "−" + text : text;
}

const COMPASS = [
    "north",
    "north-east",
    "east",
    "south-east",
    "south",
    "south-west",
    "west",
    "north-west",
];

function compass(azimuth) {
    return t(`sky.compass.${COMPASS[Math.round(azimuth / 45) % 8]}`);
}

function phase(state) {
    if (state.elevation < -6) {
        return t("sky.night");
    }
    if (state.elevation < HORIZON_DIP) {
        return t(state.rising ? "sky.dawn" : "sky.dusk");
    }
    if (state.elevation < 6) {
        return t(state.rising ? "sky.sunrise" : "sky.sunset");
    }

    return t("sky.daylight");
}

/** "Sun 14° up in the south-west" or "Sun 23° below the horizon". */
function sentence(state) {
    const degrees = figure(Math.abs(state.elevation)) + "°";

    return state.up
        ? t("sky.sun_up", { degrees, direction: compass(state.azimuth) })
        : t("sky.sun_down", { degrees });
}

function random(seed) {
    let value = seed >>> 0;

    return function () {
        value = (value * 1664525 + 1013904223) >>> 0;

        return value / 4294967296;
    };
}

/** @returns {Array<{x: number, y: number, size: number, delay: number}>} percentages inside the sky box */
function scatter(count, seed = 7) {
    const next = random(seed);

    return Array.from({ length: count }, () => ({
        x: next() * 100,
        y: next() ** 1.4 * 78,
        size: 1 + next() * 1.8,
        delay: next() * 6,
    }));
}

/**
 * Runs the hero: a sweep from midnight to now on load unless `intro` is false, then real time, a time lapse or a scrubbed minute.
 *
 * @param {{root: HTMLElement, render: Function, range?: HTMLInputElement, play?: HTMLElement, now?: HTMLElement, intro?: boolean, introMs?: number, loopMs?: number}} options
 */
function clock(options) {
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const speed = DAY_MINUTES / (options.loopMs ?? 40000);
    let offset = 0;
    let today = day(Date.now());
    let mode = "live";
    let minute = 0;
    let frame = 0;
    let timer = 0;
    let last = 0;

    function emit(ms) {
        const state = stateAt(ms, today);
        state.mode = mode;
        minute = state.minute;
        options.root.dataset.mode = mode;
        if (options.range && document.activeElement !== options.range) {
            options.range.value = String(Math.round(minute));
        }
        if (options.range) {
            options.range.setAttribute("aria-valuetext", minuteLabel(minute));
        }
        if (options.play) {
            options.play.setAttribute("aria-pressed", String(mode === "play"));
            const label = options.play.querySelector("[data-label]");
            if (label) {
                label.textContent =
                    mode === "play"
                        ? options.play.dataset.pauseLabel
                        : options.play.dataset.playLabel;
            }
        }
        if (options.now) {
            options.now.hidden = mode === "live" || mode === "intro";
        }
        options.render(state);
    }

    function halt() {
        cancelAnimationFrame(frame);
        clearInterval(timer);
    }

    function current() {
        const ms = Date.now() + offset;
        if (ms < today.start || ms - today.start >= 864e5) {
            today = day(ms);
        }

        return ms;
    }

    function live() {
        halt();
        mode = "live";
        emit(current());
        timer = setInterval(() => emit(current()), 1000);
    }

    function play() {
        halt();
        mode = "play";
        last = performance.now();
        frame = requestAnimationFrame(function tick(time) {
            minute = (minute + (time - last) * speed) % DAY_MINUTES;
            last = time;
            emit(today.start + minute * MINUTE_MS);
            frame = requestAnimationFrame(tick);
        });
    }

    function scrub(value) {
        halt();
        mode = "scrub";
        emit(today.start + value * MINUTE_MS);
    }

    function intro() {
        if (reduced) {
            live();

            return;
        }
        mode = "intro";
        const target = (current() - today.start) / MINUTE_MS;
        const duration = options.introMs ?? 3800;
        let began = 0;
        frame = requestAnimationFrame(function step(time) {
            began = began || time;
            const k = Math.min(1, (time - began) / duration);
            const eased = k < 0.5 ? 4 * k * k * k : 1 - (-2 * k + 2) ** 3 / 2;
            emit(today.start + target * eased * MINUTE_MS);
            if (k < 1) {
                frame = requestAnimationFrame(step);
            } else {
                live();
            }
        });
    }

    if (options.range) {
        options.range.min = "0";
        options.range.max = String(DAY_MINUTES - 1);
        options.range.addEventListener("input", () => scrub(Number(options.range.value)));
    }
    if (options.play) {
        options.play.addEventListener("click", () => (mode === "play" ? scrub(minute) : play()));
    }
    if (options.now) {
        options.now.addEventListener("click", live);
    }

    /** Shifts the whole scene by `value` ms, keeping the mode and the time of day. */
    function setOffset(value) {
        offset = value;
        const ms = current();
        if (mode === "live") {
            emit(ms);
        } else if (mode === "scrub") {
            emit(today.start + minute * MINUTE_MS);
        }
    }

    if (options.intro === false) {
        live();
    } else {
        intro();
    }

    return { live, play, scrub, setOffset, today: () => today };
}

/** CSS gradient of the day, one stop per half hour, coloured by `colour(elevation)`. */
function dayGradient(today, colour) {
    const stops = today.path
        .filter((point) => point.minute % 30 === 0)
        .map(
            (point) =>
                `${colour(point.elevation)} ${((point.minute / DAY_MINUTES) * 100).toFixed(2)}%`,
        );

    return `linear-gradient(90deg, ${stops.join(", ")})`;
}

/** Points of the path above the horizon for an SVG with viewBox 0 0 1000 1000 stretched over the sky box. */
function arcPoints(today, untilMinute = DAY_MINUTES) {
    return today.path
        .filter((point) => point.elevation > -1.5 && point.minute <= untilMinute)
        .map((point) => `${(point.x * 1000).toFixed(1)},${((1 - point.y) * 1000).toFixed(1)}`)
        .join(" ");
}

/** Last ten-minute summary before now, the station's upload rhythm. */
function lastUpload(ms = Date.now()) {
    return minuteLabel(Math.floor((ms - dayStart(ms)) / MINUTE_MS / 10) * 10);
}

const J2000_MS = Date.UTC(2000, 0, 1, 12);
const OBLIQUITY = 23.4397 * RAD;
const SUN_DISTANCE_KM = 149598000;
const EARTH_RADIUS_KM = 6378.14;

function equatorial(longitude, latitude) {
    return {
        rightAscension: Math.atan2(
            Math.sin(longitude) * Math.cos(OBLIQUITY) - Math.tan(latitude) * Math.sin(OBLIQUITY),
            Math.cos(longitude),
        ),
        declination: Math.asin(
            Math.sin(latitude) * Math.cos(OBLIQUITY) +
                Math.cos(latitude) * Math.sin(OBLIQUITY) * Math.sin(longitude),
        ),
    };
}

function moonCoordinates(days) {
    const meanLongitude = (218.316 + 13.176396 * days) * RAD;
    const meanAnomaly = (134.963 + 13.064993 * days) * RAD;
    const meanDistance = (93.272 + 13.22935 * days) * RAD;

    return {
        ...equatorial(
            meanLongitude + 6.289 * RAD * Math.sin(meanAnomaly),
            5.128 * RAD * Math.sin(meanDistance),
        ),
        distance: 385001 - 20905 * Math.cos(meanAnomaly),
    };
}

function sunCoordinates(days) {
    const meanAnomaly = (357.5291 + 0.98560028 * days) * RAD;
    const centre =
        (1.9148 * Math.sin(meanAnomaly) +
            0.02 * Math.sin(2 * meanAnomaly) +
            0.0003 * Math.sin(3 * meanAnomaly)) *
        RAD;

    return equatorial(meanAnomaly + centre + 102.9372 * RAD + Math.PI, 0);
}

/**
 * Low-precision lunar theory (the SunCalc formulas) with topocentric parallax, good to about half a degree.
 * `limb` is the bright limb's angle from the zenith, counter-clockwise as seen in the sky.
 *
 * @returns {{azimuth: number, elevation: number, fraction: number, phase: number, limb: number, x: number, y: number}}
 */
function moon(ms) {
    const days = (ms - J2000_MS) / 864e5;
    const latitude = SITE.latitude * RAD;
    const body = moonCoordinates(days);
    const star = sunCoordinates(days);
    const hourAngle =
        (280.16 + 360.9856235 * days) * RAD + SITE.longitude * RAD - body.rightAscension;
    const geocentric = Math.asin(
        Math.sin(latitude) * Math.sin(body.declination) +
            Math.cos(latitude) * Math.cos(body.declination) * Math.cos(hourAngle),
    );
    const elevation =
        (geocentric - Math.asin(EARTH_RADIUS_KM / body.distance) * Math.cos(geocentric)) / RAD;
    const azimuth =
        Math.atan2(
            Math.sin(hourAngle),
            Math.cos(hourAngle) * Math.sin(latitude) -
                Math.tan(body.declination) * Math.cos(latitude),
        ) /
            RAD +
        180;
    const parallactic = Math.atan2(
        Math.sin(hourAngle),
        Math.tan(latitude) * Math.cos(body.declination) -
            Math.sin(body.declination) * Math.cos(hourAngle),
    );
    const separation = Math.acos(
        Math.sin(star.declination) * Math.sin(body.declination) +
            Math.cos(star.declination) *
                Math.cos(body.declination) *
                Math.cos(star.rightAscension - body.rightAscension),
    );
    const incidence = Math.atan2(
        SUN_DISTANCE_KM * Math.sin(separation),
        body.distance - SUN_DISTANCE_KM * Math.cos(separation),
    );
    const limbFromNorth = Math.atan2(
        Math.cos(star.declination) * Math.sin(star.rightAscension - body.rightAscension),
        Math.sin(star.declination) * Math.cos(body.declination) -
            Math.cos(star.declination) *
                Math.sin(body.declination) *
                Math.cos(star.rightAscension - body.rightAscension),
    );
    const normalised = ((azimuth % 360) + 360) % 360;

    return {
        azimuth: normalised,
        elevation,
        fraction: (1 + Math.cos(incidence)) / 2,
        phase: 0.5 + (0.5 * incidence * (limbFromNorth < 0 ? -1 : 1)) / Math.PI,
        limb: (limbFromNorth - parallactic) / RAD,
        ...project(normalised, elevation),
    };
}

const MOON_PHASES = [
    [0.03, "new"],
    [0.22, "waxing-crescent"],
    [0.28, "first-quarter"],
    [0.47, "waxing-gibbous"],
    [0.53, "full"],
    [0.72, "waning-gibbous"],
    [0.78, "last-quarter"],
    [0.97, "waning-crescent"],
];

function moonPhaseName(phase) {
    const match = MOON_PHASES.find(([limit]) => phase < limit);

    return t(`sky.moon_phases.${match ? match[1] : "new"}`);
}

/** Lit part of a disc centred on 0,0 with the bright limb pointing up; rotate it by -limb degrees. */
function moonShape(fraction, radius) {
    const terminator = (Math.abs(1 - 2 * fraction) * radius).toFixed(2);
    const sweep = fraction > 0.5 ? 1 : 0;

    return `M${-radius},0A${radius},${radius} 0 0 1 ${radius},0A${radius},${terminator} 0 0 ${sweep} ${-radius},0Z`;
}

const MOON_STEP_MS = 10 * MINUTE_MS;
let moonTrackCache = null;

/** Moon every 10 minutes from 12 h before the local day to 12 h after it. */
function moonTrack(today) {
    if (moonTrackCache === null || moonTrackCache.start !== today.start) {
        const points = [];
        for (let ms = today.start - 432e5; ms <= today.start + 1296e5; ms += MOON_STEP_MS) {
            points.push({ ms, ...moon(ms) });
        }
        moonTrackCache = { start: today.start, points };
    }

    return moonTrackCache.points;
}

/** The moon's current pass above the horizon as polyline points, empty while it is down. */
function moonArcPoints(today, ms) {
    const points = moonTrack(today);
    const index = Math.min(
        points.length - 1,
        Math.max(0, Math.round((ms - points[0].ms) / MOON_STEP_MS)),
    );
    const visible = (point) => point.elevation > -1.5 && point.x > -0.05 && point.x < 1.05;
    if (!visible(points[index])) {
        return "";
    }
    let from = index;
    let to = index;
    while (from > 0 && visible(points[from - 1])) {
        from--;
    }
    while (to < points.length - 1 && visible(points[to + 1])) {
        to++;
    }

    return points
        .slice(from, to + 1)
        .map((point) => `${(point.x * 1000).toFixed(1)},${((1 - point.y) * 1000).toFixed(1)}`)
        .join(" ");
}

/** @returns {number|null} ms of the next moonrise inside the track */
function nextMoonrise(today, ms) {
    const points = moonTrack(today);
    for (let i = 1; i < points.length; i++) {
        if (points[i].ms > ms && points[i - 1].elevation < 0 && points[i].elevation >= 0) {
            return points[i].ms;
        }
    }

    return null;
}

function timeLabel(ms) {
    return minuteLabel((ms - dayStart(ms)) / MINUTE_MS);
}

const calendarParts = new Intl.DateTimeFormat("en-GB", {
    timeZone: SITE.zone,
    day: "numeric",
    month: "numeric",
    year: "numeric",
});

const weekdayName = new Intl.DateTimeFormat(pageLocale(), { timeZone: SITE.zone, weekday: "long" });

/** @returns {{weekday: string, date: string, day: number, month: number, year: number}} date in the page's j.n.Y style */
function calendar(ms) {
    const parts = {};
    for (const part of calendarParts.formatToParts(new Date(ms))) {
        parts[part.type] = part.value;
    }

    return {
        weekday: weekdayName.format(new Date(ms)),
        date: `${Number(parts.day)}.${Number(parts.month)}.${parts.year}`,
        day: Number(parts.day),
        month: Number(parts.month),
        year: Number(parts.year),
    };
}

export const PlzenSky = {
    calendar,
    dayStart,
    moon,
    moonPhaseName,
    moonShape,
    moonArcPoints,
    nextMoonrise,
    timeLabel,
    SITE,
    VIEW,
    sun,
    day,
    project,
    palette,
    ramp,
    minuteLabel,
    figure,
    compass,
    phase,
    sentence,
    scatter,
    random,
    clock,
    dayGradient,
    arcPoints,
    lastUpload,
};

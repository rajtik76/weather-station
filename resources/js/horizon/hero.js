import { t } from "../i18n";
import { fireworks } from "./fireworks";
import { PlzenHolidays as H } from "./holidays";
import { PlzenSky as P } from "./sky";

/**
 * Drives the Horizon sky behind `[data-horizon]`. The scene, the clock and the day bar carry wire:ignore, so a
 * Livewire poll never reaches what this paints; the detected rain, its form and wind arrive by attribute on `[data-rain-state]`,
 * an element the page always renders so a morph changes the attribute instead of swapping the node.
 */

const SKY = [
    [-18, ["#04060e", "#070b1c", "#0b1230", "#111a3c"]],
    [-12, ["#060a1c", "#0c1436", "#16224f", "#25305f"]],
    [-6, ["#0d1638", "#222e69", "#5a4a88", "#c4667c"]],
    [-1, ["#18306a", "#4a519c", "#d17489", "#ffab6b"]],
    [4, ["#1f4c98", "#5f84c8", "#f0a882", "#ffd28e"]],
    [12, ["#1d5cb4", "#4f93dc", "#a5cdee", "#f2e4c8"]],
    [28, ["#1a5fbd", "#3f8fe0", "#8ec5f0", "#d8ecfb"]],
];
const CITY_INK = [
    [-18, ["#03050b"]],
    [-6, ["#0a0a1e"]],
    [-1, ["#150f2c"]],
    [4, ["#1a1836"]],
    [12, ["#172a4c"]],
    [28, ["#14294d"]],
];
const SUN = [
    [-4, ["#ff5f2e"]],
    [0, ["#ff8a42"]],
    [5, ["#ffbf6b"]],
    [12, ["#ffe9ae"]],
    [30, ["#fffbe8"]],
];
const MURK = [
    [0, ["#0a0d18"]],
    [1, ["#5c687c"]],
];
const CLOUD = [
    [-12, ["#1b2547"]],
    [-3, ["#c97a93"]],
    [2, ["#ffb9a0"]],
    [12, ["#ffffff"]],
];
const CLOUD_SPEED = { calm: 1, breeze: 3, strong: 7 };
const EVENING_START = 15 * 60;
const WINDOWS_FADE = 25;
const WINDOWS_OFF = [
    ["--windows-a", 22 * 60],
    ["--windows-b", 23 * 60 + 15],
    ["--windows-c", 24 * 60 + 45],
];
const LEAF_COLOURS = ["#d98a3a", "#b5651d", "#e0b04a", "#8a4b22"];
const PREVIEW_DAY_KEY = "horizon.preview-day";
/** Pinch-zoomed, every animated sky layer's backing store grows with the scale squared and iOS WebKit kills the tab. */
const PINCH_ZOOM_LIMIT = 1.05;
const RAIN_PREVIEWS = ["light", "heavy"];
const WIND_PREVIEWS = ["breeze", "strong"];

function mount(hero) {
    const root = document.documentElement;
    const scene = hero.querySelector("[data-scene]");
    const find = (name) => hero.querySelector(`[data-${name}]`);
    const text = (name, value) =>
        hero.querySelectorAll(`[data-${name}]`).forEach((node) => (node.textContent = value));

    find("stars").innerHTML = P.scatter(120)
        .map(
            (star) =>
                `<i style="left:${star.x}%;top:${star.y}%;width:${star.size}px;height:${star.size}px;opacity:${(0.4 + star.delay / 10).toFixed(2)}"></i>`,
        )
        .join("");
    find("leaves").innerHTML = P.scatter(16, 31)
        .map(
            (leaf, index) =>
                `<i style="--y:${(8 + leaf.y).toFixed(1)}%;--t:${(2.2 + leaf.size).toFixed(2)}s;--d:-${leaf.delay.toFixed(2)}s;--dy:${((leaf.x - 50) * 3).toFixed(0)}px;--c:${LEAF_COLOURS[index % 4]}"></i>`,
        )
        .join("");

    const arcDay = find("arc-day");
    const arcPassed = find("arc-passed");
    const arcMoon = find("arc-moon");
    const hours = find("hours");
    const moonTurn = find("moon-turn");
    const moonLit = find("moon-lit");
    const moonLabel = find("moon-label");
    const rail = find("rail");
    const newYearSign = find("new-year");
    const fireworksShow = fireworks(find("fireworks"));
    let signedYear = null;
    const holidayLayers = [...hero.querySelectorAll("[data-holiday-layer]")];
    const holidayName = find("holiday-name");
    const holidayHint = find("holiday-hint");
    const dayPick = find("day-pick");
    const holidayPick = find("holiday-pick");
    const rainPick = find("rain-pick");
    const fallPick = find("fall-pick");
    const windPick = find("wind-pick");
    let drawn = null;
    let shownHoliday;

    function showHoliday(holiday) {
        const key = holiday === null ? null : holiday.key;
        if (key === shownHoliday) {
            return;
        }
        shownHoliday = key;
        const layers = H.props(holiday);
        holidayLayers.forEach((layer) => (layer.innerHTML = layers[layer.dataset.holidayLayer]));
        if (holidayName) {
            holidayName.hidden = holiday === null;
            holidayName.textContent = holiday === null ? "" : holiday.name;
        }
        if (holidayHint) {
            holidayHint.hidden = holiday === null || !holiday.hint;
            holidayHint.textContent = holiday === null ? "" : holiday.hint || "";
        }
    }

    function drawDay(today) {
        arcDay?.setAttribute("points", P.arcPoints(today));
        if (hours) {
            hours.innerHTML = today.path
                .filter((point) => point.minute % 60 === 0 && point.elevation > 2)
                .map(
                    (point) =>
                        `<span class="hz-hour hz-pin" style="--px:${point.x};--py:${point.y}">${point.minute / 60}</span>`,
                )
                .join("");
        }
        if (rail) {
            rail.style.setProperty("--rise", (today.sunrise / 14.4).toFixed(2) + "%");
            rail.style.setProperty("--set", (today.sunset / 14.4).toFixed(2) + "%");
        }
        text("sunrise", P.minuteLabel(today.sunrise));
        text("sunset", P.minuteLabel(today.sunset));
    }

    function moonNote(state, moon, phase) {
        if (moon.elevation > 0) {
            return t("sky.moon_up", {
                degrees: `${P.figure(moon.elevation)}°`,
                direction: P.compass(moon.azimuth),
                phase: phase.toLowerCase(),
            });
        }
        const rise = P.nextMoonrise(state.today, state.ms);

        return (
            t("sky.moon_down", { phase }) +
            (rise === null ? "" : t("sky.moon_rises", { time: P.timeLabel(rise) }))
        );
    }

    function render(state) {
        if (state.today !== drawn) {
            drawDay(state.today);
            drawn = state.today;
        }
        const set = (name, value) => root.style.setProperty(name, value);
        P.palette(SKY, state.elevation).forEach((colour, index) => set("--s" + index, colour));
        set("--near", P.palette(CITY_INK, state.elevation)[0]);
        set("--sun", P.palette(SUN, state.elevation)[0]);
        set("--cloud", P.palette(CLOUD, state.elevation)[0]);
        set("--sun-x", state.x.toFixed(4));
        set("--sun-y", state.y.toFixed(4));
        set("--stars", state.night.toFixed(3));
        set("--daylight", state.daylight.toFixed(3));
        set("--murk", P.palette(MURK, state.daylight)[0]);
        set("--lights", (1 - P.ramp(state.elevation, -6, 2)).toFixed(3));
        const sinceEvening = (state.minute - EVENING_START + 24 * 60) % (24 * 60);
        WINDOWS_OFF.forEach(([name, off]) => {
            const offAfter = off - EVENING_START;
            set(name, (1 - P.ramp(sinceEvening, offAfter - WINDOWS_FADE, offAfter)).toFixed(3));
        });
        set("--golden", (state.golden * 0.9).toFixed(3));
        set("--sun-glow", Math.max(state.golden * 0.85, state.daylight * 0.5).toFixed(3));
        set("--day-ui", (1 - state.night).toFixed(3));
        const holiday = H.at(state.ms);
        showHoliday(holiday);
        scene.dataset.decor = H.decorAt(state.ms);
        const candles = H.adventCandles(state.ms);
        scene.dataset.advent = String(candles);
        set("--advent", String(candles));
        const darkness = 1 - P.ramp(state.elevation, -6, 2);
        fireworksShow.setIntensity(H.fireworksAt(state.ms, state.minute) * darkness);
        const year = H.newYearAt(state.ms);
        if (newYearSign && year !== signedYear) {
            signedYear = year;
            newYearSign.hidden = year === null;
            newYearSign.textContent = year === null ? "" : t("new_year_sign", { year });
        }
        const comet = H.cometProgress(holiday, state.minute);
        set("--comet-on", comet === null ? "0" : "1");
        if (comet !== null) {
            set("--comet-x", (0.05 + 0.9 * comet).toFixed(4));
            set("--comet-y", (0.76 + 0.1 * Math.sin(Math.PI * comet)).toFixed(4));
            set("--comet-tilt", (-8 * Math.cos(Math.PI * comet)).toFixed(2) + "deg");
        }
        arcPassed?.setAttribute("points", state.up ? P.arcPoints(state.today, state.minute) : "");
        text("time", P.minuteLabel(state.minute));
        const calendar = P.calendar(state.ms);
        text("weekday", calendar.weekday);
        text("date", calendar.date);

        const moon = P.moon(state.ms);
        const phase = t("sky.moon_lit", {
            phase: P.moonPhaseName(moon.phase),
            percent: P.figure(moon.fraction * 100),
        });
        const moonShown = moon.elevation > -1.5 ? 1 - P.ramp(state.elevation, -5, 2) : 0;
        set("--moon-x", Math.min(1.15, Math.max(-0.15, moon.x)).toFixed(4));
        set("--moon-y", moon.y.toFixed(4));
        set("--moon-on", moonShown.toFixed(3));
        set("--moon-lit", moon.fraction.toFixed(3));
        moonLit?.setAttribute("d", P.moonShape(moon.fraction, 20));
        moonTurn?.setAttribute("transform", `rotate(${(-moon.limb).toFixed(1)})`);
        if (moonLabel) {
            moonLabel.textContent = phase;
        }
        arcMoon?.setAttribute(
            "points",
            moonShown > 0 ? P.moonArcPoints(state.today, state.ms) : "",
        );
        text(
            "sun",
            state.up
                ? P.sentence(state) + ", azimuth " + P.figure(state.azimuth) + "°"
                : moonNote(state, moon, phase),
        );
        scene.dataset.ready = "";
    }

    function detected(name, fallback) {
        return (
            hero.querySelector(`[data-${name}-state]`)?.getAttribute(`data-${name}-state`) ||
            fallback
        );
    }

    function showPreview(name, text) {
        const chip = find(`preview-${name}`);
        if (chip) {
            chip.hidden = !text;
            chip.querySelector("span").textContent = text || "";
        }
    }

    function picked(pick) {
        return pick && pick.value !== "detected" ? pick.value : null;
    }

    function showWeather() {
        const rainPreview = picked(rainPick);
        const fallPreview = picked(fallPick);
        const windPreview = picked(windPick);
        const rain = rainPreview ?? detected("rain", "none");
        const fall = fallPreview ?? detected("fall", "rain");
        const wind = windPreview ?? detected("wind", "calm");
        scene.dataset.rain = rain;
        scene.dataset.fall = fall;
        scene.dataset.wind = wind;
        showPreview(
            "rain",
            (rainPreview || fallPreview) && RAIN_PREVIEWS.includes(rain)
                ? t(`preview.${rain}.${fall}`)
                : null,
        );
        showPreview(
            "wind",
            WIND_PREVIEWS.includes(windPreview) ? t(`preview.${windPreview}`) : null,
        );
        scene.querySelectorAll(".hz-cloud").forEach((cloud) => {
            cloud
                .getAnimations?.()
                .forEach((animation) => (animation.playbackRate = CLOUD_SPEED[wind]));
        });
    }

    const previewing = hero.hasAttribute("data-preview");

    function storedPreviewDay() {
        try {
            return previewing ? localStorage.getItem(PREVIEW_DAY_KEY) : null;
        } catch {
            return null;
        }
    }

    function offsetTo(isoDay) {
        if (!isoDay) {
            return 0;
        }
        const [year, month, day] = isoDay.split("-").map(Number);

        return P.dayStart(Date.UTC(year, month - 1, day, 12)) - P.dayStart(Date.now());
    }

    const previewDay = storedPreviewDay();

    const clock = P.clock({
        root: find("clock") ?? scene,
        render,
        range: find("scrub"),
        play: find("play"),
        now: find("now"),
        intro: hero.hasAttribute("data-intro"),
        offset: offsetTo(previewDay),
    });

    function showPickedDay(isoDay) {
        if (dayPick) {
            dayPick.value = isoDay ?? "";
        }
        if (holidayPick) {
            const listed = [...holidayPick.options].some((option) => option.value === isoDay);
            holidayPick.value = listed ? isoDay : "";
        }
    }

    function pickDay(isoDay) {
        try {
            if (isoDay) {
                localStorage.setItem(PREVIEW_DAY_KEY, isoDay);
            } else {
                localStorage.removeItem(PREVIEW_DAY_KEY);
            }
        } catch {
            // storage blocked: the preview stays page-local
        }
        showPickedDay(isoDay);
        clock.setOffset(offsetTo(isoDay));
    }

    if (holidayPick) {
        const iso = (holiday) =>
            `${holiday.year}-${String(holiday.month).padStart(2, "0")}-${String(holiday.day).padStart(2, "0")}`;
        holidayPick.insertAdjacentHTML(
            "beforeend",
            H.upcoming(Date.now())
                .map(
                    (holiday) =>
                        `<option value="${iso(holiday)}">${holiday.day}.${holiday.month}.${holiday.year} ${holiday.name}</option>`,
                )
                .join(""),
        );
        holidayPick.addEventListener("change", () => pickDay(holidayPick.value || null));
    }
    dayPick?.addEventListener("change", () => pickDay(dayPick.value || null));
    showPickedDay(previewDay);
    rainPick?.addEventListener("change", showWeather);
    fallPick?.addEventListener("change", showWeather);
    windPick?.addEventListener("change", showWeather);
    new MutationObserver(showWeather).observe(hero, {
        subtree: true,
        attributes: true,
        attributeFilter: ["data-rain-state", "data-fall-state", "data-wind-state"],
    });
    showWeather();

    const showPinchZoom = () =>
        scene.toggleAttribute(
            "data-zoomed",
            (window.visualViewport?.scale ?? 1) > PINCH_ZOOM_LIMIT,
        );
    window.visualViewport?.addEventListener("resize", showPinchZoom);
    showPinchZoom();
}

document.querySelectorAll("[data-horizon]").forEach(mount);

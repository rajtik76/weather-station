import { t } from "../i18n";

const numberFormats = new Map();

export function formatNumber(value, decimals) {
    if (!numberFormats.has(decimals)) {
        numberFormats.set(
            decimals,
            new Intl.NumberFormat("cs-CZ", {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals,
            }),
        );
    }

    return numberFormats.get(decimals).format(value);
}

export function formatValue(value, channel) {
    return value === null
        ? t("not_available")
        : `${formatNumber(value, channel.decimals)} ${channel.unit}`;
}

export function formatStamp(wallClockMs) {
    const date = new Date(wallClockMs);
    const pad = (part) => String(part).padStart(2, "0");

    return (
        `${date.getUTCDate()}.${date.getUTCMonth() + 1}.${date.getUTCFullYear()} ` +
        `${pad(date.getUTCHours())}:${pad(date.getUTCMinutes())}`
    );
}

export function formatLevel(value, unit) {
    return value === null ? t("not_available") : `${formatNumber(value, 1)} ${unit}`;
}

export function formatLux(value) {
    if (value === null) {
        return t("not_available");
    }

    const decimals = value < 10 ? 2 : value < 100 ? 1 : 0;

    return `${formatNumber(value, decimals)} lx`;
}

export function escapeHtml(text) {
    const node = document.createElement("span");
    node.textContent = text;

    return node.innerHTML;
}

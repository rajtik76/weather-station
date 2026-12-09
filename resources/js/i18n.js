/** Lines of lang/{locale}/js.php, printed by the layout into #translations. */
let lines;

function dictionary() {
    if (lines === undefined) {
        const node =
            typeof document === "undefined" ? null : document.getElementById("translations");
        lines = node ? JSON.parse(node.textContent) : {};
    }

    return lines;
}

/** Dotted key into js.php with Laravel's :placeholder replacements; an unknown key comes back as is. */
export function t(key, replacements = {}) {
    const line = key.split(".").reduce((node, part) => node?.[part], dictionary());
    const text = typeof line === "string" ? line : key;

    return Object.entries(replacements).reduce(
        (result, [name, value]) => result.replaceAll(`:${name}`, String(value)),
        text,
    );
}

export function pageLocale() {
    return (typeof document === "undefined" ? "" : document.documentElement.lang) || "en";
}

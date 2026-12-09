import { t } from "../../i18n";
import { COMPARISON_COLUMN } from "../rows";
import { difference, differenceStrip } from "./difference";

/** |shade reference − in use| − |shade reference − retrained|, °C; positive = retrained closer. */
export function improvement(row) {
    const current = difference(row, COMPARISON_COLUMN.estimated);
    const retrained = difference(row, COMPARISON_COLUMN.candidate);

    return current === null || retrained === null ? null : Math.abs(current) - Math.abs(retrained);
}

export const improvementStrip = differenceStrip({
    key: "improvement",
    lines: [{ label: t("comparison.improvement"), colourKey: "r", value: improvement }],
    markZero: true,
});

import { t } from "../../i18n";
import { COMPARISON_COLUMN } from "../rows";
import { difference, differenceStrip } from "./difference";

export const comparisonStrip = differenceStrip({
    key: "comparison",
    lines: [
        {
            label: t("comparison.reference"),
            colourKey: "m",
            value: (row) => difference(row),
        },
        {
            label: t("comparison.mikulka"),
            colourKey: "c",
            dashed: true,
            value: (row) => difference(row, COMPARISON_COLUMN.estimated, COMPARISON_COLUMN.mikulka),
        },
    ],
});

import { expect, it } from "vite-plus/test";
import { PlzenHolidays as H } from "./holidays";

it("names the holiday on its Prague calendar date", () => {
    expect(H.at(Date.UTC(2026, 11, 24, 12)).key).toBe("christmas-eve");
    expect(H.at(Date.UTC(2027, 2, 29, 12)).key).toBe("easter-monday");
    expect(H.at(Date.UTC(2027, 0, 6, 12)).key).toBe("epiphany");
    expect(H.at(Date.UTC(2026, 10, 18, 12))).toBeNull();
});

it("draws no snow at Christmas and nothing on an ordinary day", () => {
    const christmas = H.props(H.at(Date.UTC(2026, 11, 25, 12)));

    expect(Object.values(christmas).join("")).not.toContain("snow");
    expect(H.props(null)).toEqual({ sky: "", mid: "", near: "" });
});

it("keeps flags in the parallax layer of the building they stand on", () => {
    const victory = H.props(H.at(Date.UTC(2026, 4, 8, 12)));

    expect(victory.mid).toContain("hol-wave");
    expect(victory.near).toContain("hol-wave");
    expect(victory.sky).toBe("");
});

it("moves the comet across the three Christmas days only", () => {
    const christmasEve = H.at(Date.UTC(2026, 11, 24, 12));
    const stStephen = H.at(Date.UTC(2026, 11, 26, 12));

    expect(H.cometProgress(christmasEve, 0)).toBe(0);
    expect(H.cometProgress(stStephen, 1439)).toBeCloseTo(1, 3);
    expect(H.cometProgress(H.at(Date.UTC(2026, 11, 25, 12)), 720)).toBeCloseTo(0.5, 6);
    expect(H.cometProgress(H.at(Date.UTC(2026, 11, 27, 12)), 0)).toBeNull();
    expect(H.cometProgress(H.at(Date.UTC(2027, 0, 1, 12)), 0)).toBeNull();
});

it("keeps the Christmas tree from 24 December to 6 January", () => {
    expect(H.decorAt(Date.UTC(2026, 11, 23, 22, 59))).toBe("none");
    expect(H.decorAt(Date.UTC(2026, 11, 23, 23, 0))).toBe("christmas");
    expect(H.decorAt(Date.UTC(2026, 11, 29, 12))).toBe("christmas");
    expect(H.decorAt(Date.UTC(2027, 0, 5, 22, 59))).toBe("christmas");
    expect(H.decorAt(Date.UTC(2027, 0, 6, 22, 59))).toBe("epiphany");
    expect(H.decorAt(Date.UTC(2027, 0, 6, 23, 0))).toBe("none");
});

it("sends the Three Kings along the hills on Twelfth Night only", () => {
    expect(H.decorAt(Date.UTC(2027, 0, 5, 23, 0))).toBe("epiphany");
    expect(H.decorAt(Date.UTC(2026, 0, 6, 12))).toBe("epiphany");
});

it("builds the New Year's fireworks to midnight and lets them die out by dawn", () => {
    const eve = Date.UTC(2026, 11, 31, 12);
    const newYear = Date.UTC(2027, 0, 1, 12);

    expect(H.fireworksAt(eve, 17 * 60)).toBe(0);
    expect(H.fireworksAt(eve, 18 * 60)).toBeCloseTo(0.12, 6);
    expect(H.fireworksAt(eve, 23 * 60 + 59)).toBeGreaterThan(0.95);
    expect(H.fireworksAt(newYear, 10)).toBe(1);
    expect(H.fireworksAt(newYear, 3 * 60)).toBeCloseTo(0.15, 6);
    expect(H.fireworksAt(newYear, 12 * 60)).toBeCloseTo(0.12, 6);
    expect(H.fireworksAt(Date.UTC(2027, 0, 2, 12), 0)).toBe(0);
});

it("greets the new year on 1 January only", () => {
    expect(H.newYearAt(Date.UTC(2027, 0, 1, 12))).toBe(2027);
    expect(H.newYearAt(Date.UTC(2026, 11, 31, 12))).toBeNull();
});

it("lights one more Advent candle each Advent Sunday until Christmas Eve ends", () => {
    const local = (month, day) => Date.UTC(2026, month - 1, day) - 3600e3;

    expect(H.adventCandles(local(11, 28) + 86399e3)).toBe(0);
    expect(H.adventCandles(local(11, 29))).toBe(1);
    expect(H.adventCandles(local(12, 5))).toBe(1);
    expect(H.adventCandles(local(12, 6))).toBe(2);
    expect(H.adventCandles(local(12, 13))).toBe(3);
    expect(H.adventCandles(local(12, 20))).toBe(4);
    expect(H.adventCandles(local(12, 24) + 86399e3)).toBe(4);
    expect(H.adventCandles(local(12, 25))).toBe(0);
    expect(H.adventCandles(local(10, 31))).toBe(0);
});

it("makes Christmas Eve the fourth Advent Sunday when it falls on a Sunday", () => {
    const local = (month, day) => Date.UTC(2023, month - 1, day) - 3600e3;

    expect(H.adventCandles(local(12, 2))).toBe(0);
    expect(H.adventCandles(local(12, 3))).toBe(1);
    expect(H.adventCandles(local(12, 23))).toBe(3);
    expect(H.adventCandles(local(12, 24))).toBe(4);
});

it("names the Advent Sundays and lets Christmas Eve keep its name on a Sunday", () => {
    expect(H.at(Date.UTC(2026, 10, 29, 12)).key).toBe("advent-1");
    expect(H.at(Date.UTC(2026, 11, 13, 12)).key).toBe("advent-3");
    expect(H.at(Date.UTC(2026, 11, 20, 12)).key).toBe("advent-4");
    expect(H.at(Date.UTC(2026, 11, 21, 12))).toBeNull();
    expect(H.at(Date.UTC(2023, 11, 3, 12)).key).toBe("advent-1");
    expect(H.at(Date.UTC(2023, 11, 24, 12)).key).toBe("christmas-eve");
});

it("lists the coming days even when next year has no fourth Advent Sunday of its own", () => {
    const keys = H.upcoming(Date.UTC(2027, 11, 20, 12)).map((holiday) => holiday.key);

    expect(keys).not.toContain(undefined);
    expect(keys).not.toContain("advent-4");
    expect(keys).toContain("christmas-eve");
});

it("lists next year's fourth Advent Sunday after this one fell on Christmas Eve", () => {
    const coming = H.upcoming(Date.UTC(2023, 11, 26, 12));

    expect(coming.find((holiday) => holiday.key === "advent-4")).toMatchObject({
        year: 2024,
        month: 12,
        day: 22,
    });
});

it("lists Easter of next year once this year's has passed", () => {
    const coming = H.upcoming(Date.UTC(2029, 3, 10, 12));

    expect(coming.find((holiday) => holiday.key === "easter-monday")).toMatchObject({
        year: 2030,
        month: 4,
        day: 22,
    });
});

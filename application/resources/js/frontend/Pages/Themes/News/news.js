// Helpers of the news website.
import { locale, localDigits, t } from "../../../Shared/i18n.js";

const lang = () => (locale.value === "bn" ? "bn-BD" : "en-GB");
const ZONE = "Asia/Dhaka";

/** "25 minutes ago" for today's news, the date for older news */
export function ago(value) {
  if (!value) return "";
  const minutes = Math.floor((Date.now() - new Date(value)) / 60000);
  if (minutes < 1) return t("এইমাত্র");
  if (minutes < 60) return localDigits(t("{n} মিনিট আগে", { n: minutes }));
  if (minutes < 1440) return localDigits(t("{n} ঘণ্টা আগে", { n: Math.floor(minutes / 60) }));
  return day(value);
}
export const day = (value) => (value ? new Date(value).toLocaleDateString(lang(), { day: "numeric", month: "long", year: "numeric", timeZone: ZONE }) : "");
export const moment = (value) => (value ? new Date(value).toLocaleString(lang(), { day: "numeric", month: "long", year: "numeric", hour: "numeric", minute: "2-digit", timeZone: ZONE }) : "");
export const today = () => new Date().toLocaleDateString(lang(), { weekday: "long", day: "numeric", month: "long", year: "numeric", timeZone: ZONE });
export const isoToday = () => new Date().toLocaleDateString("en-CA", { timeZone: ZONE });
export const num = (value) => Number(value || 0).toLocaleString(lang());
export const tel = (value) => String(value || "").replace(/[^\d+]/g, "");

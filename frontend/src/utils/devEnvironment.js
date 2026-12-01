const DEV_LOG_STORAGE_KEY = "movingbazaar:dev-message-log";
const MAX_DEV_LOGS = 100;

export const isDevOtpWhatsappDisabled = () =>
  process.env.NODE_ENV !== "production" &&
  process.env.NEXT_PUBLIC_DISABLE_OTP_WHATSAPP_IN_DEV === "true";

export function logDevMessage(event, payload = {}) {
  if (!isDevOtpWhatsappDisabled()) return;

  const entry = {
    event,
    payload,
    timestamp: new Date().toISOString(),
  };

  console.info("[MovingBazaar dev]", event, payload);

  if (typeof window === "undefined") return;

  try {
    const currentLogs = JSON.parse(
      window.localStorage.getItem(DEV_LOG_STORAGE_KEY) || "[]",
    );
    const nextLogs = [entry, ...currentLogs].slice(0, MAX_DEV_LOGS);

    window.localStorage.setItem(DEV_LOG_STORAGE_KEY, JSON.stringify(nextLogs));
    window.__movingBazaarDevLogs = nextLogs;
  } catch (error) {
    console.warn("[MovingBazaar dev] Unable to persist dev log", error);
  }
}

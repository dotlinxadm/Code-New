const STATUS_STYLES = {
  placed: "bg-blue-50 text-blue-700 ring-1 ring-blue-200",
  shipped: "bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200",
  "out for delivery": "bg-amber-50 text-amber-700 ring-1 ring-amber-200",
  delivered: "bg-green-50 text-green-700 ring-1 ring-green-200",
  cancelled: "bg-red-50 text-red-700 ring-1 ring-red-200",
};

const FALLBACK_STYLE = "bg-gray-100 text-gray-700 ring-1 ring-gray-200";

/** Case-insensitive order_status -> color classes, reusable where a page needs custom label text. */
export function getStatusToneClasses(status) {
  const key = (status || "").toLowerCase().trim();
  return STATUS_STYLES[key] || FALLBACK_STYLE;
}

/**
 * Renders a status label as a color-coded pill. Purely presentational —
 * maps the existing order_status string to a color, case-insensitively.
 */
export function StatusBadge({ status, className = "" }) {
  const style = getStatusToneClasses(status);

  return (
    <span
      className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium capitalize whitespace-nowrap ${style} ${className}`}
    >
      {status || "Unknown"}
    </span>
  );
}

export default function Badge({ children, className = "", tone = "gray" }) {
  const TONE_STYLES = {
    gray: FALLBACK_STYLE,
    red: STATUS_STYLES.cancelled,
    green: STATUS_STYLES.delivered,
    amber: STATUS_STYLES["out for delivery"],
  };

  return (
    <span
      className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ${TONE_STYLES[tone] || FALLBACK_STYLE} ${className}`}
    >
      {children}
    </span>
  );
}

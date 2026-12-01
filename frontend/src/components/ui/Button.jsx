const VARIANT_CLASSES = {
  primary:
    "bg-primary text-white hover:bg-secondary disabled:bg-gray-300 disabled:text-gray-500",
  outline:
    "border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 disabled:text-gray-400 disabled:bg-gray-50",
  ghost:
    "text-gray-700 hover:bg-gray-100 disabled:text-gray-400",
};

const SIZE_CLASSES = {
  sm: "px-3 py-1.5 text-sm",
  md: "px-4 py-2.5 text-base",
  lg: "px-6 py-3 text-lg",
};

export default function Button({
  variant = "primary",
  size = "md",
  loading = false,
  disabled = false,
  className = "",
  children,
  type = "button",
  ...props
}) {
  return (
    <button
      type={type}
      disabled={disabled || loading}
      className={`inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-colors cursor-pointer disabled:cursor-not-allowed ${VARIANT_CLASSES[variant]} ${SIZE_CLASSES[size]} ${className}`}
      {...props}
    >
      {loading ? (
        <span className="w-5 h-5 border-2 border-current border-t-transparent rounded-full animate-spin" />
      ) : (
        children
      )}
    </button>
  );
}

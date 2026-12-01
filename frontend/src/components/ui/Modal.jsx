import { X } from "lucide-react";

/**
 * Shared overlay/panel wrapper to standardize the previously inconsistent
 * modal backdrops across the app (bg-black/70, /60, /40, /30, white/10+blur).
 * Backdrop click calls onClose (matches the existing ProductModal pattern);
 * pass onClose={undefined} to disable backdrop-close for confirm dialogs
 * that require an explicit action.
 */
export default function Modal({
  isOpen,
  onClose,
  children,
  panelClassName = "",
  showCloseButton = false,
  zIndex = "z-50",
  align = "center",
}) {
  if (!isOpen) return null;

  const isBottomSheet = align === "bottom";

  return (
    <div
      className={`fixed inset-0 ${zIndex} flex ${
        isBottomSheet ? "items-end" : "items-center"
      } justify-center bg-black/50 backdrop-blur-sm ${
        isBottomSheet ? "" : "p-4"
      }`}
      onClick={onClose}
    >
      <div
        className={`relative bg-white border border-gray-100 w-full ${
          isBottomSheet
            ? "rounded-t-2xl max-h-[80vh] overflow-y-auto"
            : "max-w-md rounded-2xl"
        } ${panelClassName}`}
        onClick={(e) => e.stopPropagation()}
      >
        {showCloseButton && (
          <button
            type="button"
            onClick={onClose}
            aria-label="Close"
            className="absolute top-3 right-3 z-10 p-1.5 rounded-full bg-white border border-gray-200 text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors cursor-pointer"
          >
            <X size={20} />
          </button>
        )}
        {children}
      </div>
    </div>
  );
}

/**
 * Material Symbols (Google Fonts icons) wrapper.
 * Icon names: https://fonts.google.com/icons  (e.g. "filter_list", "close", "undo")
 */
export function Icon({
  name,
  size = 20,
  filled = false,
  weight = 400,
  className,
}: {
  name: string;
  size?: number;
  filled?: boolean;
  weight?: number;
  className?: string;
}) {
  return (
    <span
      aria-hidden="true"
      className={`material-symbols-outlined select-none leading-none ${className ?? ""}`}
      style={{
        fontSize: `${size}px`,
        fontVariationSettings: `'FILL' ${filled ? 1 : 0}, 'wght' ${weight}, 'GRAD' 0, 'opsz' ${size}`,
      }}
    >
      {name}
    </span>
  );
}

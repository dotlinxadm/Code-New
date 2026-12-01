import Link from "next/link";
import { ChevronRight } from "lucide-react";

const SectionHeader = ({ title, ctaText, ctaHref }) => {
  return (
    <div className="flex flex-row justify-between items-center mb-5 md:mb-7 lg:mb-8">
      <h2 className="font-extrabold tracking-tight text-lg sm:text-xl md:text-2xl text-gray-900">{title}</h2>
      {ctaText && (
        <Link
          href={ctaHref}
          className="flex items-center gap-0.5 text-primary font-semibold text-sm sm:text-base hover:underline cursor-pointer"
        >
          {ctaText}
          <ChevronRight size={18} />
        </Link>
      )}
    </div>
  );
};

export default SectionHeader;
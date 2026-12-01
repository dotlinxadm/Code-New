import Image from "next/image";
import { useRouter } from "next/navigation";
import { ArrowRight } from "lucide-react";

const ShopCard = ({ id, src, name, location }) => {
  const router = useRouter();
  return (
    <div
      className="group flex flex-col bg-white border border-gray-100 rounded-2xl overflow-hidden hover:border-gray-300 transition-all cursor-pointer"
      key={id}
      onClick={() => router.push(`/category/${id}`)}
    >
      <div className="relative w-full aspect-[16/10] bg-gray-100">
        <Image
          src={src}
          alt={name || "shop"}
          fill
          className="object-cover group-hover:scale-105 transition-transform duration-300"
          sizes="(max-width: 1024px) 50vw, 25vw"
        />
      </div>
      <div className="px-4 py-3.5 flex items-center justify-between gap-2">
        <div className="min-w-0">
          <div className="text-base sm:text-lg font-bold text-gray-900 tracking-tight truncate">{name}</div>
          <div className="text-sm text-gray-500 truncate">{location}</div>
        </div>
        <ArrowRight
          size={18}
          className="flex-shrink-0 text-gray-300 group-hover:text-primary group-hover:translate-x-1 transition-all"
        />
      </div>
    </div>
  );
};

export default ShopCard;

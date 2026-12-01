"use client";

import { useState, useEffect } from "react";
import Image from "next/image";
import { fetchPartners } from "@/services/homeService";

export default function Partners() {
  const [partners, setPartners] = useState([]);
  const [sectionTitle, setSectionTitle] = useState("Partners");
  const [isLoading, setIsLoading] = useState(true);

  const getPartners = async () => {
    const { status, data } = await fetchPartners();
    if (status) {
      setPartners(data?.partner?.length ? data.partner : []);
      setSectionTitle(data?.section_title || "Partners");
    } else {
      setPartners([]);
    }
    setIsLoading(false);
  };

  useEffect(() => {
    getPartners();
  }, []);

  // While loading, reserve the section's footprint with a skeleton so the
  // footer doesn't jump once partner logos arrive. Collapse cleanly only
  // once we know for certain there are no partners to show.
  if (!isLoading && !partners?.length) return null;

  return (
    <div className="bg-gray-50 border-t border-gray-100 mt-12 md:mt-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 md:py-16">
        <p className="text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
          {isLoading ? "Partners" : sectionTitle}
        </p>
        <div className="mt-8 flex flex-wrap items-center justify-center gap-x-12 gap-y-8">
          {isLoading
            ? Array.from({ length: 5 }).map((_, i) => (
                <div key={i} className="h-14 w-28 rounded bg-gray-200 animate-pulse" />
              ))
            : partners.map((partner) => (
            <div
              key={partner.partner_id}
              className="relative h-14 w-28 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
            >
              <Image
                src={partner.partner_logo}
                alt={partner.partner_name || "Partner logo"}
                fill
                className="object-contain"
                sizes="112px"
              />
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

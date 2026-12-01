"use client";

import { useState, useEffect } from "react";
import { useRouter } from "next/navigation";
import Image from "next/image";
import SectionHeader from "@/components/SectionHeader";
import { fetchServices } from "@/services/homeService";

const MarketList = () => {
  const router = useRouter();
  const [services, setServices] = useState([]);
  const [isLoading, setIsLoading] = useState(true);

  const getServices = async () => {
    const { status, data } = await fetchServices();
    if (status) {
      setServices(data?.length ? data : []);
    } else {
      setServices([]);
    }
    setIsLoading(false);
  };

  useEffect(() => {
    getServices();
  }, []);

  return (
    <div className="mt-8 md:mt-10 lg:mt-12 px-4 sm:px-6 lg:px-8">
      <SectionHeader title={"List of Market"} />

      <div
        className="overflow-x-auto overflow-y-hidden snap-x snap-mandatory [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
      >
        <div className="flex gap-4 sm:gap-6">
          {isLoading
            ? Array.from({ length: 6 }).map((_, i) => (
                <div key={i} className="flex flex-col items-center gap-2 md:gap-3 flex-shrink-0 w-20 sm:w-24 md:w-28">
                  <div className="w-full aspect-square rounded-full bg-gray-100 animate-pulse" />
                  <div className="h-3 w-3/4 rounded bg-gray-100 animate-pulse" />
                </div>
              ))
            : services?.length
            ? services.map((serv) => (
                <div
                  key={serv.service_id}
                  className="group flex flex-col items-center gap-2 md:gap-3 cursor-pointer flex-shrink-0 snap-start w-20 sm:w-24 md:w-28"
                  onClick={() =>
                    router.push(
                      `/market/${serv.service_id}?name=${serv.service_name}`
                    )
                  }
                >
                  <div className="relative w-full aspect-square rounded-full overflow-hidden bg-gray-50 ring-1 ring-gray-100 group-hover:ring-primary/40 group-hover:scale-105 transition-all">
                    <Image
                      src={serv.service_image}
                      alt={serv.service_name}
                      fill
                      className="object-cover"
                      sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
                    />
                  </div>
                  <div className="text-center text-xs sm:text-sm md:text-base font-medium text-gray-700 line-clamp-2">
                    {serv.service_name}
                  </div>
                </div>
              ))
            : null}
        </div>
      </div>
    </div>
  );
};

export default MarketList;

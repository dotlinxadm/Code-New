"use client";

import { useState, useEffect } from "react";
import { usePathname } from "next/navigation";

import ShopCard from "@/components/Card/ShopCard";
import SectionHeader from "@/components/SectionHeader";
import { fetchShops } from "@/services/homeService";

const Shops = () => {
  const pathname = usePathname();
  const [shops, setShops] = useState([]);
  const [isLoading, setIsLoading] = useState(true);
  const isShopPage = pathname === "/shops";

  const getShops = async () => {
    const { status, data } = await fetchShops({ page: 0 });
    if (status) {
      setShops(data?.length ? data : []);
    } else {
      setShops([]);
    }
    setIsLoading(false);
  };

  useEffect(() => {
    getShops();
  }, []);
  return (
    <div className="mt-8 md:mt-10 lg:mt-12 px-4 sm:px-6 lg:px-8">
      <SectionHeader
        title={"Shops"}
        ctaText={!isShopPage ? "View more" : null}
        ctaHref={!isShopPage ? "/shops" : null}
      />
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">
        {isLoading
          ? Array.from({ length: 4 }).map((_, i) => (
              <div key={i} className="rounded-2xl border border-gray-100 overflow-hidden">
                <div className="w-full aspect-[16/10] bg-gray-100 animate-pulse" />
                <div className="p-4 space-y-2">
                  <div className="h-4 w-2/3 rounded bg-gray-100 animate-pulse" />
                  <div className="h-3 w-1/2 rounded bg-gray-100 animate-pulse" />
                </div>
              </div>
            ))
          : shops?.length
          ? shops.map((shop) => (
              <ShopCard
                id={shop.shop_id}
                location={shop.shop_location}
                name={shop.shop_name}
                src={shop.shop_image}
                key={shop.shop_id}
              />
            ))
          : null}
      </div>
    </div>
  );
};

export default Shops;

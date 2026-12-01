"use client";

import { useState, useEffect } from "react";

import { fetchBannerShops } from "@/services/homeService";
import ShopCard from "@/components/Card/ShopCard";
import SectionHeader from "@/components/SectionHeader";

const BannerShop = ({ id }) => {
  const [bannerShops, setBannerShops] = useState([]);

  const getBannerShops = async () => {
    const { status, data } = await fetchBannerShops({ banner_id: id, page: 0 });
    if (status) {
      setBannerShops(data?.length ? data : []);
    } else {
      setBannerShops([]);
    }
  };

  useEffect(() => {
    getBannerShops();
  }, []);
  return (
    <>
      <div className="mt-8 md:mt-10 lg:mt-12 px-4 sm:px-6 lg:px-8">
        {bannerShops?.length ? (
          <>
            <SectionHeader title={"Shops"} />
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
              {bannerShops.map((shop) => (
                <ShopCard
                  id={shop.shop_id}
                  location={shop.shop_location}
                  name={shop.shop_name}
                  src={shop.shop_image}
                  key={shop.shop_id}
                />
              ))}
            </div>
          </>
        ) : (
          <div className="text-center text-gray-500 text-lg py-12">No shops found.</div>
        )}
      </div>
    </>
  );
};

export default BannerShop;

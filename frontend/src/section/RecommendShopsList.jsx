"use client";

import { useState, useEffect } from "react";
import "swiper/css";

import { fetchRecommendShops } from "@/services/homeService";
import ShopCard from "@/components/Card/ShopCard";
import SectionHeader from "@/components/SectionHeader";

const RecommendShopList = () => {
  const [recommendShops, setRecommendShops] = useState([]);

  const getRecommendShops = async () => {
    const { status, data } = await fetchRecommendShops();
    if (status) {
      setRecommendShops(data?.length ? data : []);
    } else {
      setRecommendShops([]);
    }
  };

  useEffect(() => {
    getRecommendShops();
  }, []);
  return (
    <>
      {recommendShops?.length ? (
        <div className="mt-8 md:mt-10 lg:mt-12 px-4 sm:px-6 lg:px-8">
          <SectionHeader title={"Top shops"} />
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
            {recommendShops.map((shop) => (
              <ShopCard
                id={shop.shop_id}
                location={shop.shop_location}
                name={shop.shop_name}
                src={shop.shop_image}
                key={shop.shop_id}
              />
            ))}
          </div>
        </div>
      ) : (
        <div className="text-center text-gray-500 text-lg py-12">No shops found.</div>
      )}
    </>
  );
};

export default RecommendShopList;

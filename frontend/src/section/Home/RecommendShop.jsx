"use client";

import { useState, useEffect } from "react";
import { Swiper, SwiperSlide } from "swiper/react";
import "swiper/css";

import { fetchRecommendShops } from "@/services/homeService";
import ShopCard from "@/components/Card/ShopCard";
import SectionHeader from "@/components/SectionHeader";

const RecommendShop = () => {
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
          <SectionHeader
            title={"Top shops"}
            ctaText={"View more"}
            ctaHref={"/top-shops"}
          />
          <Swiper
            className="rounded-xl overflow-hidden"
            slidesPerView={1}
            spaceBetween={15}
            breakpoints={{
              640: {
                slidesPerView: 2,
                spaceBetween: 20,
              },
              768: {
                slidesPerView: 3,
                spaceBetween: 20,
              },
              1024: {
                slidesPerView: 4,
                spaceBetween: 15,
              },
            }}
          >
            {recommendShops.map((shop) => (
              <SwiperSlide key={shop.shop_id}>
                <ShopCard
                  id={shop.shop_id}
                  name={shop.shop_name}
                  location={shop.shop_location}
                  src={shop.shop_image}
                />
              </SwiperSlide>
            ))}
          </Swiper>
        </div>
      ) : null}
    </>
  );
};

export default RecommendShop;

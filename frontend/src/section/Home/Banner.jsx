"use client";

import { useState, useEffect } from "react";
import { Swiper, SwiperSlide } from "swiper/react";
import { Pagination, Autoplay } from "swiper/modules";
import { useRouter } from "next/navigation";
import Image from "next/image";
import "swiper/css";
import "swiper/css/pagination";
import { fetchBanners } from "@/services/homeService";

const Banner = () => {
  const router = useRouter();
  const [banners, setBanners] = useState([]);
  const [isLoading, setIsLoading] = useState(true);

  const getBanners = async () => {
    const { status, data } = await fetchBanners();
    if (status) {
      setBanners(
        data?.banner?.length
          ? data.banner.filter((banner) => banner.banner_location === 0)
          : []
      );
    } else {
      setBanners([]);
    }
    setIsLoading(false);
  };

  useEffect(() => {
    getBanners();
  }, []);

  // Reserve the banner's footprint immediately so the page doesn't jump once
  // the banner data arrives (avoids layout shift on every load).
  if (isLoading) {
    return (
      <div className="mt-6 md:mt-8 lg:mt-10">
        <div className="w-full aspect-[21/9] md:aspect-[21/6] rounded-2xl bg-gray-100 animate-pulse" />
      </div>
    );
  }

  return banners.length ? (
    <div className="mt-6 md:mt-8 lg:mt-10">
      {/* Main swiper container */}
      <div className="relative">
        <Swiper
          autoplay={{
            delay: 4500,
            disableOnInteraction: false,
          }}
          className="w-full aspect-[21/9] md:aspect-[21/6] rounded-2xl overflow-hidden"
          modules={[Pagination, Autoplay]}
          pagination={{
            clickable: true,
            el: ".banner-pagination",
          }}
        >
          {banners?.length
            ? banners.map((banner, index) => (
                <SwiperSlide key={banner.banner_id}>
                  <div
                    className="relative w-full h-full cursor-pointer"
                    onClick={() => {
                      router.push(`/banner-shops/${banner.banner_id}`);
                    }}
                  >
                    <Image
                      src={banner.banner_image}
                      alt="banner"
                      fill
                      className="object-cover"
                      sizes="(max-width: 768px) 100vw, (max-width: 1200px) 80vw, 1200px"
                      priority={index === 0}
                    />
                  </div>
                </SwiperSlide>
              ))
            : null}
        </Swiper>

        {/* External pagination container - positioned below image */}
        <div className="banner-pagination mt-4 flex justify-center gap-1.5 [&_.swiper-pagination-bullet]:bg-gray-300 [&_.swiper-pagination-bullet]:opacity-100 [&_.swiper-pagination-bullet]:transition-all [&_.swiper-pagination-bullet-active]:bg-primary [&_.swiper-pagination-bullet-active]:w-5 [&_.swiper-pagination-bullet-active]:rounded-full" />
      </div>
    </div>
  ) : null;
};

export default Banner;

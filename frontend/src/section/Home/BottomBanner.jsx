"use client";

import { useState, useEffect } from "react";
import { Swiper, SwiperSlide } from "swiper/react";
import Image from "next/image";
import { Pagination } from "swiper/modules";
import { useRouter } from "next/navigation";
import "swiper/css";
import "swiper/css/pagination";
import { fetchBanners } from "@/services/homeService";

const BottomBanner = () => {
  const router = useRouter();
  const [banners, setBanners] = useState([]);

  const getBanners = async () => {
    const { status, data } = await fetchBanners();
    if (status) {
      setBanners(
        data?.banner?.length
          ? data.banner.filter((banner) => banner.banner_location === 1)
          : []
      );
    } else {
      setBanners([]);
    }
  };

  useEffect(() => {
    getBanners();
  }, []);

  return banners?.length ? (
    <div className="mt-6 md:mt-8 lg:mt-10">
      {/* Main swiper container */}
      <div className="relative">
        <Swiper
          className="w-full aspect-[3/1] md:aspect-[5/1] xl:aspect-[6/1] rounded-xl overflow-hidden"
          modules={[Pagination]}
          pagination={{
            clickable: true,
            el: ".bottom-banner-pagination",
          }}
        >
          {banners?.length
            ? banners.map((banner) => (
                <SwiperSlide key={banner.banner_id}>
                  <div
                    className="relative w-full h-full"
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
                    />
                  </div>
                </SwiperSlide>
              ))
            : null}
        </Swiper>

        {/* External pagination container - positioned below image */}
        <div className="bottom-banner-pagination mt-4 flex justify-center gap-1.5" />
      </div>
    </div>
  ) : null;
};

export default BottomBanner;

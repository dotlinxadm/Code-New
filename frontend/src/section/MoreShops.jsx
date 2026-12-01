"use client";

import { useState } from "react";
import InfiniteScroll from "react-infinite-scroll-component";

import ShopCard from "@/components/Card/ShopCard";
import SectionHeader from "@/components/SectionHeader";
import { fetchShops, fetchShopsOff } from "@/services/homeService";

const MoreShops = () => {
  const [shops, setShops] = useState([]);
  const [onShopsPage, setOnShopsPage] = useState(0);
  const [offShopsPage, setOffShopsPage] = useState(0);
  const [hasMore, setHasMore] = useState(true);
  const [isLoading, setIsLoading] = useState(false);

  const getShops = async () => {
    if (isLoading || !hasMore) return;

    setIsLoading(true);
    try {
      // Try fetching ON shops first
      const responseOn = await fetchShops({ page: onShopsPage });

      if (responseOn?.status && responseOn.data?.length) {
        setShops((prev) => [...prev, ...responseOn.data]);
        setOnShopsPage((prev) => prev + 1);
      } else {
        // If no more ON shops, try OFF shops
        const responseOff = await fetchShopsOff({ page: offShopsPage });

        if (responseOff?.status && responseOff.data?.length) {
          setShops((prev) => [...prev, ...responseOff.data]);
          setOffShopsPage((prev) => prev + 1);
        } else {
          setHasMore(false); // Both APIs returned empty
        }
      }
    } catch (error) {
      console.error("Error fetching shops:", error);
      setHasMore(false);
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="mt-8 md:mt-10 lg:mt-12 px-4 sm:px-6 lg:px-8">
      <SectionHeader title={"Shops"} />
      <InfiniteScroll
        dataLength={shops.length}
        next={getShops}
        hasMore={hasMore}
        loader={<p className="text-center mt-4 text-sm text-gray-500">Loading more shops...</p>}
      >
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
          {shops.map((shop) => (
            <ShopCard
              id={shop.shop_id}
              location={shop.shop_location}
              name={shop.shop_name}
              src={shop.shop_image}
              key={shop.shop_id}
            />
          ))}
        </div>
      </InfiniteScroll>
    </div>
  );
};

export default MoreShops;

"use client";

import { useState, useEffect } from "react";
import { useSearchParams } from "next/navigation";
import InfiniteScroll from "react-infinite-scroll-component";

import {
  fetchServiceShopOn,
  fetchServiceShopOff,
} from "@/services/productService";
import ShopCard from "@/components/Card/ShopCard";

const MarketWiseShopList = ({ id }) => {
  const searchParams = useSearchParams();
  const marketName = searchParams.get("name");

  const [shops, setShops] = useState([]);
  const [onShopsPage, setOnShopsPage] = useState(0);
  const [offShopsPage, setOffShopPage] = useState(0);
  const [hasMore, setHasMore] = useState(true);
  const [isLoading, setIsLoading] = useState(false);

  const fetchShops = async () => {
    if (isLoading || !hasMore) return;
    setIsLoading(true);

    try {
      const response = await fetchServiceShopOn({
        service_id: id,
        page: onShopsPage,
      });

      if (response?.data?.length && response.status) {
        setShops((prev) => [...prev, ...response.data]);
        setOnShopsPage((prev) => prev + 1);
      } else {
        const responseOffShops = await fetchServiceShopOff({
          service_id: id,
          page: offShopsPage,
        });

        if (responseOffShops?.data?.length && responseOffShops.status) {
          setShops((prev) => [...prev, ...responseOffShops.data]);
          setOffShopPage((prev) => prev + 1);
        } else {
          setHasMore(false);
        }
      }
    } catch (error) {
      setHasMore(false);
      console.error("Error fetching more items:", error);
    } finally {
      setIsLoading(false);
    }
  };

  const fetchInitialShops = async () => {
    setIsLoading(true);
    try {
      const response = await fetchServiceShopOn({
        service_id: id,
        page: 0,
      });

      if (response?.data?.length && response.status) {
        setShops(response.data);
        setOnShopsPage(1);
      } else {
        const responseOffShops = await fetchServiceShopOff({
          service_id: id,
          page: 0,
        });

        if (responseOffShops?.data?.length && responseOffShops.status) {
          setShops(responseOffShops.data);
          setOffShopPage(1);
        } else {
          setHasMore(false);
        }
      }
    } catch (error) {
      setHasMore(false);
      console.error("Error fetching initial items:", error);
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    fetchInitialShops();
  }, [id]);

  return (
    <div className="px-4 md:px-6 lg:px-8 xl:px-12 mt-6 sm:mt-8 md:mt-10">
      <h2 className="font-bold text-lg sm:text-xl md:text-2xl text-gray-900 mb-6 md:mb-8">
        {marketName}
      </h2>

      <InfiniteScroll
        dataLength={shops.length}
        next={fetchShops}
        hasMore={hasMore}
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

export default MarketWiseShopList;

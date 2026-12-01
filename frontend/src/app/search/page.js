"use client";

import ProductList from "@/section/Category/ProductList";
import ShopCard from "@/components/Card/ShopCard";
import { fetchSearchProduct } from "@/services/productService";
import { searchShops } from "@/services/homeService";
import { useSearchParams } from "next/navigation";
import { useEffect, useState } from "react";
import { SearchX } from "lucide-react";

const SearchedPage = () => {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);
    const searchParams = useSearchParams();

    const query = searchParams.get("q");
    const type = searchParams.get("type");

    const fetchSearchResults = async () => {
        setLoading(true);
        try {
            if (type === "products") {
                const prodRes = await fetchSearchProduct({
                    search_keyword: query,
                });
                if (prodRes?.status && prodRes?.data?.length) {
                    setItems(prodRes.data);
                } else {
                    setItems([]);
                }
            } else if (type === "shops") {
                const shopRes = await searchShops({
                    search_keyword: query,
                });
                if (shopRes?.status && shopRes?.data?.length) {
                    setItems(shopRes.data);
                } else {
                    setItems([]);
                }
            } else {
                setItems([]);
            }
        } catch (error) {
            setItems([]);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        if (query && (type === "products" || type === "shops")) {
            fetchSearchResults();
        }
    }, [query, type]);

    if (!query || (type !== "products" && type !== "shops")) {
        return (
            <div className="min-h-[60vh] flex items-center justify-center">
                <p className="text-gray-500">No search query provided</p>
            </div>
        );
    }

    if (loading) {
        return (
            <div className="min-h-[60vh] flex flex-col items-center justify-center gap-3">
                <span className="w-8 h-8 border-2 border-gray-200 border-t-primary rounded-full animate-spin" />
                <p className="text-sm font-medium text-gray-500">
                    Searching {type === "shops" ? "shops" : "products"}...
                </p>
            </div>
        );
    }

    if (!items.length) {
        return (
            <div className="min-h-[60vh] flex flex-col items-center justify-center gap-4 text-center px-4">
                <div className="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                    <SearchX size={28} className="text-gray-400" />
                </div>
                <p className="text-lg font-medium text-gray-700">
                    No {type === "shops" ? "shops" : "products"} found
                </p>
                <p className="text-sm text-gray-500">
                    Try a different search term for &quot;{query}&quot;
                </p>
            </div>
        );
    }
    
    return (
        <>
            <div className="px-4 md:px-6 lg:px-8 xl:px-12 mt-6 sm:mt-8 md:mt-10 mb-10">
                {type === "products" ? (
                    <ProductList data={items} />
                ) : (
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
                        {items.map((shop) => (
                            <ShopCard
                                id={shop.shop_id}
                                location={shop.shop_location}
                                name={shop.shop_name}
                                src={shop.shop_image}
                                key={shop.shop_id}
                            />
                        ))}
                    </div>
                )}
            </div>
        </>
    );
};

export default SearchedPage;

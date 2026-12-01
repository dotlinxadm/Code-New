"use client";

import { useState } from "react";
import Image from "next/image";
import { ChevronRight, PackageSearch } from "lucide-react";
import ProductCard from "@/components/Card/ProductCard";
import ProductModal from "@/components/ProductModal";
import { useSearchParams, usePathname } from "next/navigation";

const ProductList = ({ data }) => {
  const [isProductModalOpen, setIsProductModalOpen] = useState(false);
  const [selectedProduct, setSelectedProduct] = useState(null);

  const searchParams = useSearchParams();

  const query = searchParams.get("q");
  const pathname = usePathname();

  const openProductModal = (product) => {
    setSelectedProduct(product);
    setIsProductModalOpen(true);
  };

  const closeProductModal = () => {
    setIsProductModalOpen(false);
    setSelectedProduct(null);
  };

  return (
    <div className="relative">
      <ProductModal
        isOpen={isProductModalOpen}
        onClose={closeProductModal}
        product={selectedProduct}
      />

      <div className="flex items-center gap-2 mt-6 md:mt-0 flex-wrap">
        {data?.length && pathname != "/search" ? (
          <>
            {data[0]?.shop_image && (
              <div className="bg-gray-100 rounded-full w-14 h-14 p-2.5 flex-shrink-0">
                <Image
                  src={data[0]?.shop_image}
                  alt="logo secondary"
                  width={36}
                  height={36}
                  className="object-cover w-full h-full"
                />
              </div>
            )}
            <div className="text-base md:text-lg font-semibold text-gray-900">
              {data[0]?.service?.service_name}
            </div>
            <ChevronRight size={18} className="text-gray-400" />
            <div className="font-medium text-sm md:text-base text-gray-600">
              {data[0]?.shop_name}
            </div>
            <ChevronRight size={18} className="text-gray-400" />
            <div className="font-medium text-sm md:text-base text-gray-600">
              {data[0]?.category?.category_name}
            </div>
          </>
        ) :
          data?.length && pathname == "/search" ?
            <div className="text-lg md:text-xl font-semibold text-gray-900">
              Search results for "{query}"
            </div>
            :
            null
        }
      </div>

      <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-5 mt-6">
        {data?.length ? (
          data.map((pro) => (
            <ProductCard
              product={pro}
              modalHandler={openProductModal}
              key={pro.product_id}
            />
          ))
        ) : (
          <div className="col-span-full flex flex-col items-center justify-center py-16 text-center">
            <div className="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
              <PackageSearch size={28} className="text-gray-400" />
            </div>
            <p className="text-gray-500 font-medium">No products found</p>
          </div>
        )}
      </div>
    </div>
  );
};

export default ProductList;

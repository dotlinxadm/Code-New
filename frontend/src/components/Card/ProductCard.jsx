"use client";

import Image from "next/image";
import { Plus, Minus } from "lucide-react";
import { useDispatch, useSelector } from "react-redux";
import { useRouter } from "next/navigation";
import { toast } from "react-toastify";
import {
  addToCart,
  removeFromCart,
  fetchCart,
} from "@/store/features/cart/cartSlice";
import { isUserLoggedIn } from "@/utils/auth/clientAuth";

const ProductCard = ({ modalHandler, product }) => {
  const dispatch = useDispatch();
  const router = useRouter();
  const cartItems = useSelector((state) => state.cart.items);

  const isOutOfStock =
    product.status == 0 ||
    product.product_status == 0 ||
    product.product_price.every(
      (variation) => parseInt(variation.availability, 10) <= 0
    );

  const firstVariation = product?.product_price?.[0];
  const unitLabel = [firstVariation?.product_variation_name, firstVariation?.product_variation_unit_name]
    .filter(Boolean)
    .join(" ");

  const cartEntry = cartItems?.find(
    (item) =>
      item.product_id == product.product_id &&
      item.product_variation_id == firstVariation?.product_variation_id
  );
  const qty = cartEntry ? Number(cartEntry.qty) : 0;

  const buildPayload = (newQty) => ({
    product_id: product.product_id,
    variation_id: firstVariation.product_variation_id,
    qty: newQty,
    shop_id: product.shop_id,
    city_id: product.city_id,
  });

  const handleIncrement = (e) => {
    e.stopPropagation();
    if (!firstVariation) return;

    if (!isUserLoggedIn()) {
      toast.error("Please log in to add items to your cart.");
      setTimeout(() => router.push("/signin"), 1500);
      return;
    }

    const newQty = qty + 1;
    if (newQty > firstVariation.availability) return;

    dispatch(addToCart(buildPayload(newQty))).then(() => {
      dispatch(fetchCart());
    });
  };

  const handleDecrement = (e) => {
    e.stopPropagation();
    if (!firstVariation) return;

    const newQty = qty - 1;
    if (newQty < 1) {
      dispatch(removeFromCart({ cart_id: cartEntry.cart_id })).then(() => {
        dispatch(fetchCart());
      });
    } else {
      dispatch(addToCart(buildPayload(newQty))).then(() => {
        dispatch(fetchCart());
      });
    }
  };

  return (
    <div
      key={product.product_id}
      className="group flex flex-col bg-white rounded-2xl border border-gray-100 hover:border-gray-300 transition-colors overflow-hidden cursor-pointer"
      onClick={() => modalHandler(product)}
    >
      {/* Image wrapper */}
      <div className="relative w-full aspect-square bg-gray-50">
        <Image
          src={product.product_image}
          alt={product.product_name}
          fill
          className={`object-cover p-3 transition-transform duration-300 ${
            isOutOfStock ? "opacity-50 grayscale" : "group-hover:scale-105"
          }`}
          sizes="(max-width: 1024px) 50vw,
                 25vw"
        />

        {isOutOfStock && (
          <span className="absolute top-2 left-2 bg-gray-900/80 text-white font-medium text-[11px] px-2.5 py-1 rounded-full">
            Out of Stock
          </span>
        )}

        {/* Quick add / stepper - overlaps bottom-right of image, Blinkit-style */}
        {isOutOfStock ? (
          <span className="absolute bottom-2 right-2 bg-gray-100 text-gray-400 text-xs font-bold px-4 py-1.5 rounded-lg uppercase tracking-wide">
            Add
          </span>
        ) : qty > 0 ? (
          <div
            className="absolute bottom-2 right-2 flex items-center gap-2.5 bg-primary text-white text-xs font-bold px-2 py-1.5 rounded-lg uppercase tracking-wide"
            onClick={(e) => e.stopPropagation()}
          >
            <button
              onClick={handleDecrement}
              className="cursor-pointer flex items-center justify-center"
              aria-label="Decrease quantity"
            >
              <Minus size={13} strokeWidth={3} />
            </button>
            <span className="min-w-[1ch] text-center">{qty}</span>
            <button
              onClick={handleIncrement}
              className="cursor-pointer flex items-center justify-center"
              aria-label="Increase quantity"
              disabled={qty >= firstVariation?.availability}
            >
              <Plus size={13} strokeWidth={3} />
            </button>
          </div>
        ) : (
          <button
            onClick={handleIncrement}
            className="absolute bottom-2 right-2 flex items-center gap-1 bg-white border-2 border-primary text-primary text-xs font-bold px-3 py-1.5 rounded-lg hover:bg-primary hover:text-white transition-colors cursor-pointer uppercase tracking-wide"
          >
            <Plus size={13} strokeWidth={3} />
            Add
          </button>
        )}
      </div>

      {/* Product Info */}
      <div className="p-3 flex flex-col gap-1 flex-1">
        <div className="text-sm text-gray-900 font-medium line-clamp-2 min-h-[2.5em]">
          {product.product_name}
        </div>
        {unitLabel && <div className="text-xs text-gray-400">{unitLabel}</div>}
        <div className="mt-auto pt-1 text-base font-bold text-gray-900">
          AED {firstVariation?.purchasing_amount}
        </div>
      </div>
    </div>
  );
};

export default ProductCard;

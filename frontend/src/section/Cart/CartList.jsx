"use client";

import { useDispatch } from "react-redux";
import Image from "next/image";
import { toast } from "react-toastify";
import { Trash2, Minus, Plus } from "lucide-react";
import { removeFromCart, addToCart } from "@/store/features/cart/cartSlice";

const CartList = ({
  total,
  subTotal,
  cartItems,
  deliveryCharge,
  getCartItems,
}) => {
  const dispatch = useDispatch();

  const handleQtyChange = async (type, item) => {
    try {
      const currentQty = Number(item.qty);

      // Handle remove case when decreasing from 1
      if (type === "dec" && currentQty === 1) {
        return handleRemoveFromCart(item.cart_id);
      }

      // Prevent increasing beyond stock
      if (type === "inc" && currentQty >= Number(item.availability)) {
        return;
      }

      // Calculate new quantity
      const newQty = type === "inc" ? currentQty + 1 : currentQty - 1;

      // Build payload once
      const payload = {
        product_id: item.product_id,
        variation_id: item.product_variation_id,
        qty: newQty,
        shop_id: item.shop_id,
        city_id: item.city_id,
      };

      // Update cart and refresh
      dispatch(addToCart(payload)).then(() => {
        getCartItems();
      });
    } catch (error) {
      console.error("Error updating quantity:", error);
    }
  };

  const handleRemoveFromCart = (cartItemId) => {
    dispatch(removeFromCart({ cart_id: cartItemId })).then(() => {
      getCartItems();
      toast.success("Item removed from cart!");
    });
  };

  return (
    <div className="@container bg-white border border-gray-100 rounded-2xl px-5 sm:px-6 py-6 sm:py-8">
      <div className="text-lg font-bold text-gray-900 mb-6">Order Summary</div>
      {cartItems?.length
        ? cartItems.map((cart) => (
            <div
              key={cart?.cart_id}
              className="flex flex-col @md:flex-row gap-4 mb-5 border-b border-gray-100 pb-5"
            >
              {/* Left side */}
              <div className="flex flex-1 gap-4 min-w-0">
                <Image
                  src={cart?.product_image}
                  alt="cart images"
                  width={100}
                  height={100}
                  className="w-20 h-20 sm:w-[100px] sm:h-[100px] object-cover rounded-xl shrink-0"
                />
                <div className="min-w-0">
                  <div className="font-medium text-base sm:text-lg break-words line-clamp-2 text-gray-900">
                    {cart?.product_name} -{" "}
                    <span className="text-gray-500">
                      {cart?.product_variation_name}
                    </span>
                  </div>
                  <div className="text-gray-500 text-sm break-words line-clamp-2">
                    Shop name: {cart?.shop_name}
                  </div>
                  <div className="flex items-center gap-3 border border-gray-200 rounded-full w-fit mt-3 px-1 py-1">
                    <button
                      onClick={() => handleQtyChange("dec", cart)}
                      className="w-7 h-7 flex items-center justify-center rounded-full hover:bg-gray-100 cursor-pointer transition-colors"
                    >
                      <Minus size={14} />
                    </button>
                    <div className="font-semibold text-sm sm:text-base w-4 text-center">
                      {cart?.qty}
                    </div>
                    <button
                      onClick={() => handleQtyChange("inc", cart)}
                      className="w-7 h-7 flex items-center justify-center rounded-full hover:bg-gray-100 cursor-pointer transition-colors"
                    >
                      <Plus size={14} />
                    </button>
                  </div>
                </div>
              </div>

              {/* Right side */}
              <div className="w-full @md:w-40 text-right flex-shrink-0">
                <div className="text-sm text-gray-500 mb-1 sm:mb-2">
                  AED {cart?.variation_purchasing_amount} x {cart?.qty}
                </div>
                <div className="text-lg font-bold text-gray-900">
                  AED{" "}
                  {(
                    Number(cart?.variation_purchasing_amount) *
                    Number(cart?.qty)
                  ).toFixed(2)}
                </div>
                <div className="flex justify-end mt-2">
                  <button
                    onClick={() => handleRemoveFromCart(cart?.cart_id)}
                    className="text-gray-400 hover:text-red-500 transition-colors cursor-pointer"
                  >
                    <Trash2 className="w-5 h-5" />
                  </button>
                </div>
              </div>
            </div>
          ))
        : null}

      <div className="flex items-center justify-between text-gray-600 border-b border-gray-100 pb-4 text-base">
        <div>Shipping</div>
        <div>AED {deliveryCharge?.toFixed(2)}</div>
      </div>
      <div className="flex items-center justify-between text-gray-600 border-b border-gray-100 py-4 text-base">
        <div>Subtotal</div>
        <div>AED {subTotal?.toFixed(2)}</div>
      </div>
      <div className="flex items-center justify-between font-bold text-xl sm:text-2xl text-gray-900 pt-4">
        <div>Total</div>
        <div>AED {total?.toFixed(2)}</div>
      </div>
    </div>
  );
};

export default CartList;

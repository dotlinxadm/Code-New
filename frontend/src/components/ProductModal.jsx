"use client";

import { useDispatch, useSelector } from "react-redux";
import { useState, useEffect } from "react";
import Image from "next/image";
import { toast } from "react-toastify";
import { Minus, Plus } from "lucide-react";
import {
  addToCart,
  fetchCart,
  removeFromCart,
} from "@/store/features/cart/cartSlice";
import { isUserLoggedIn } from "@/utils/auth/clientAuth";
import { useRouter } from "next/navigation";
import Modal from "@/components/ui/Modal";
import Button from "@/components/ui/Button";

const ProductModal = ({ isOpen, onClose, product }) => {
  const dispatch = useDispatch();
  const cartItems = useSelector((state) => state.cart.items);

  const [selectedVariation, setSelectedVariation] = useState(null);
  const [qty, setQty] = useState(1);
  const [isInCart, setIsInCart] = useState(false);
  const [cartItemId, setCartItemId] = useState(null); // to call remove API
  const router = useRouter();

  useEffect(() => {
    if (!isOpen || !product) return;

    dispatch(fetchCart());
  }, [isOpen, product]);

  useEffect(() => {
    if (product?.product_price?.length) {
      setSelectedVariation(product.product_price[0]);
      setQty(1);
    }
  }, [product]);

  const handleVariationChange = (e) => {
    const variationId = e.target.value;
    const variation = product?.product_price.find(
      (p) => p.product_variation_id.toString() === variationId
    );
    setSelectedVariation(variation);
    setQty(1); // Reset quantity when variation changes
  };

  useEffect(() => {
    if (!selectedVariation) return;

    const found = cartItems?.find(
      (item) =>
        item.product_variation_id == selectedVariation.product_variation_id &&
        item.product_id == product?.product_id
    );

    if (found) {
      setQty(Number(found.qty));
      setIsInCart(true);
      setCartItemId(found.cart_id);
    } else {
      setQty(1);
      setIsInCart(false);
      setCartItemId(null);
    }
  }, [selectedVariation, cartItems]);

  const handleQtyChange = (type) => {
    if (!selectedVariation) return;

    if (type === "inc") {
      if (qty >= selectedVariation.availability) return;

      const newQty = qty + 1;
      setQty(newQty);

      if (isInCart) {
        const payload = {
          product_id: product.product_id,
          variation_id: selectedVariation.product_variation_id,
          qty: newQty,
          shop_id: product.shop_id,
          city_id: product.city_id,
        };
        dispatch(addToCart(payload)).then(() => {
          dispatch(fetchCart());
        });
      }
    }

    if (type === "dec") {
      const newQty = qty - 1;

      if (isInCart) {
        if (newQty < 1) {
          handleRemoveFromCart(); // Call remove if qty < 1
        } else {
          setQty(newQty);

          const payload = {
            product_id: product.product_id,
            variation_id: selectedVariation.product_variation_id,
            qty: newQty,
            shop_id: product.shop_id,
            city_id: product.city_id,
          };

          dispatch(addToCart(payload)).then(() => {
            dispatch(fetchCart());
          });
        }
      } else {
        if (newQty >= 1) {
          setQty(newQty);
        }
      }
    }
  };

  const handleAddToCart = () => {
    const isLoggedIn = isUserLoggedIn();

    if (isLoggedIn) {
      if (!selectedVariation || selectedVariation.availability === 0) return;

      const payload = {
        product_id: product.product_id,
        variation_id: selectedVariation.product_variation_id,
        qty,
        shop_id: product.shop_id,
        city_id: product.city_id,
        product_id: product.product_id,
      };

      dispatch(addToCart(payload)).then(() => {
        dispatch(fetchCart());
        // onClose();
        toast.success("Item added to cart!");
      });
    } else {
      toast.error("Please log in to add items to your cart.");
      setTimeout(() => {
        router.push("/signin");
      }, 1500);
    }
  };

  const handleRemoveFromCart = () => {
    if (!cartItemId) return;
    dispatch(removeFromCart({ cart_id: cartItemId })).then(() => {
      setIsInCart(false);
      setQty(1);
      dispatch(fetchCart());
      toast.success("Item removed from cart!");
    });
  };

  const isOutOfStock =
    selectedVariation?.availability <= 0 || product?.status == 0;

  if (!isOpen || !product) return null;

  return (
    <Modal isOpen={isOpen} onClose={onClose} showCloseButton align="bottom">
      <div className="px-2 py-4">
        <div className="relative w-full aspect-[3/2] mb-2">
          <Image
            src={product?.product_image}
            alt={product?.product_name}
            fill
            className="object-cover rounded-xl"
          />
        </div>

        <div className="px-4">
          <div className="font-medium text-xl text-gray-900">{product?.product_name}</div>
          <div className="text-3xl font-bold text-primary mb-1">
            AED {selectedVariation?.purchasing_amount}
          </div>

          <hr className="border-gray-200" />

          <div className="flex items-center gap-5 my-3">
            <div className="text-gray-600">Quantity: </div>
            <select
              className="border border-gray-300 rounded-lg px-2 py-1.5 w-38 focus:outline-none focus:border-primary transition-colors"
              onChange={handleVariationChange}
              value={selectedVariation?.product_variation_id || ""}
            >
              {product?.product_price?.map((price, index) => (
                <option
                  value={price?.product_variation_id}
                  key={index}
                  disabled={price.availability <= 0}
                >
                  {price.product_variation_name}{" "}
                  {price.product_variation_unit_name}{" "}
                  {price.availability <= 0 ? "(Out of Stock)" : ""}
                </option>
              ))}
            </select>
          </div>

          <hr className="border-gray-200" />

          <div className="flex items-center justify-center my-3">
            <div className="flex items-center gap-4 border border-gray-200 rounded-full px-2 py-1">
              <button
                onClick={() => handleQtyChange("dec")}
                className="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 cursor-pointer transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                disabled={!isInCart && qty === 1}
              >
                <Minus size={16} />
              </button>
              <div className="font-semibold text-lg w-4 text-center">
                {qty}
              </div>
              <button
                onClick={() => handleQtyChange("inc")}
                className="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 cursor-pointer transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                disabled={qty >= selectedVariation?.availability}
              >
                <Plus size={16} />
              </button>
            </div>
          </div>

          {isOutOfStock ? (
            <Button variant="outline" disabled className="w-full">
              Out of Stock
            </Button>
          ) : !isInCart ? (
            <Button variant="primary" className="w-full" onClick={handleAddToCart}>
              <Image
                src={"/icons/cart-fill.svg"}
                alt="cart icon"
                width={20}
                height={20}
              />
              Add to cart
            </Button>
          ) : (
            <Button
              variant="primary"
              className="w-full !bg-red-600 hover:!bg-red-700"
              onClick={handleRemoveFromCart}
            >
              Remove from cart
            </Button>
          )}
        </div>
      </div>
    </Modal>
  );
};

export default ProductModal;

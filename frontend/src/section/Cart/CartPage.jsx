"use client";

import { useState, useEffect, useRef } from "react";
import { useDispatch, useSelector } from "react-redux";
import { useRouter } from "next/navigation";
import {
  fetchCart,
  clearCart,
  removeFromCart,
} from "@/store/features/cart/cartSlice";
import { createOrder, createPayment, createStripePayment } from "@/services/cartService";
import { fetchUserInfo } from "@/services/userService";
import Address from "./Address";
import Payment from "./Payment";
import CartList from "./CartList";
import { toast } from "react-toastify";
import ToastProvider from "@/components/ToastContainer";
import Modal from "@/components/ui/Modal";
import Button from "@/components/ui/Button";
import { PartyPopper, ShoppingBag } from "lucide-react";

const CartPage = () => {
  const dispatch = useDispatch();
  const router = useRouter();

  const cartItems = useSelector((state) => state.cart.items);
  const deliveryCharge = useSelector((state) => state.cart.deliveryCharge);

  const [selectedAddressId, setSelectedAddressId] = useState(null);
  const [paymentId, setPaymentId] = useState(1);
  const [subTotal, setSubTotal] = useState(0);
  const [total, setTotal] = useState(0);
  const [orderSuccess, setOrderSuccess] = useState(false);
  const [orderId, setOrderId] = useState(null);
  const [orderNumber, setOrderNumber] = useState(null);
  const [outOfStockItems, setOutOfStockItems] = useState([]);
  const pollRef = useRef(null);
  const [isPlacingOrder, setIsPlacingOrder] = useState(false);

  const getCartItems = async () => {
    dispatch(fetchCart());
  };

  const checkAvailability = async () => {
    await getCartItems();
    const unavailable = cartItems.filter((item) => item.out_of_stock === true);

    if (unavailable.length > 0) {
      setOutOfStockItems(unavailable);
    }
    return unavailable.length;
  };

  // Remove all out-of-stock products
  const handleRemoveOutOfStock = async () => {
    for (const item of outOfStockItems) {
      await dispatch(removeFromCart({ cart_id: item.cart_id })).unwrap();
    }
    setOutOfStockItems([]);
    await getCartItems();
    toast.info("Removed all out of stock items.");
  };

  const getCustomerName = async () => {
    const { status, data } = await fetchUserInfo();
    return status && data?.user_name ? data.user_name : "Guest User";
  };

  const createOnlinePayment = async (order_id) => {
    const customer_name = await getCustomerName();
    const payload = {
      from: 2,
      order_string: order_id,
      amount: Number(total),
      customer_name,
    };
    const paymentResponse = await createPayment(payload);

    if (paymentResponse.status) {
      if (paymentResponse.response?.payment_url) {
        window.location.href = paymentResponse.response.payment_url;
      } else {
        toast.error("Payment URL not provided by the server.");
      }
    } else {
      const errorMsg = paymentResponse.message || "Something Went Wrong! Kindly Proceed with COD";
      toast.error(errorMsg);
    }
  };

  const createStripeOnlinePayment = async (order_id) => {
    const customer_name = await getCustomerName();
    const payload = {
      from: 2,
      order_string: order_id,
      amount: Number(total),
      customer_name,
    };
    const paymentResponse = await createStripePayment(payload);

    if (paymentResponse.status) {
      if (paymentResponse.response?.payment_url) {
        window.location.href = paymentResponse.response.payment_url;
      } else {
        toast.error("Stripe payment URL not provided by the server.");
      }
    } else {
      const errorMsg = paymentResponse.message || "Stripe payment failed. Please try another method.";
      toast.error(errorMsg);
    }
  };

  const createOrderHandler = async () => {
    if (isPlacingOrder) return; // prevent double click

    try {
      setIsPlacingOrder(true);
      const isOutOfStock = await checkAvailability();
      if (isOutOfStock) {
        toast.error(
          "Some products are out of stock. Please remove them first."
        );
        return;
      }

      if (!selectedAddressId) {
        return toast.error("Please select the delivery address");
      }

      const payload = {
        address_id: selectedAddressId,
        payment_method: paymentId, // 1 - COD, 2 - Online
        from: 2, // 0 - IOS, 1 - Andriod, 2 - Website
        product_total: subTotal,
        delivery_charge: deliveryCharge,
        order_total: total,
      };

      const { status, response } = await createOrder(payload);

      if (status && response?.order_id) {
        if (paymentId == 1) {
          setOrderId(response.order_id);
          setOrderSuccess(true); // show popup
          setOrderNumber(response?.order_string);
        } else if (paymentId == 2) {
          await createOnlinePayment(response?.order_string);
        } else if (paymentId == 3) {
          await createStripeOnlinePayment(response?.order_string);
        }
      } else {
        toast.error("Failed to place order");
      }
    } catch (error) {
      console.log(error, "error at order creating");
      toast.error("Something went wrong!");
    } finally {
      setIsPlacingOrder(false);
    }
  };

  // On mount — fetch cart & start polling
  useEffect(() => {
    getCartItems();
    pollRef.current = setInterval(checkAvailability, 30000); // every 30 sec

    return () => {
      if (pollRef.current) clearInterval(pollRef.current);
    };
  }, []);

  // Calculate subtotal and total
  useEffect(() => {
    if (cartItems?.length) {
      const calculatedSubtotal = cartItems.reduce(
        (acc, item) =>
          acc + Number(item.variation_purchasing_amount) * Number(item.qty),
        0
      );
      setSubTotal(calculatedSubtotal);
      setTotal(calculatedSubtotal + deliveryCharge);
    } else {
      setSubTotal(0);
      setTotal(deliveryCharge);
    }
  }, [cartItems, deliveryCharge]);

  return (
    <>
      <ToastProvider />
      <div className="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-10 md:py-16">
        {!cartItems?.length ? (
          <div className="flex flex-col items-center justify-center text-center py-16 px-4">
            <img
              src="/icons/empty-cart.svg"
              alt="Empty cart"
              className="w-32 h-32 mb-6 opacity-80"
            />
            <h2 className="text-2xl font-semibold text-gray-700 mb-2">
              Your Cart is Empty
            </h2>
            <p className="text-gray-500 mb-6">
              Looks like you haven’t added anything to your cart yet.
            </p>
            <Button variant="primary" size="lg" onClick={() => router.push("/")}>
              Continue Shopping
            </Button>
          </div>
        ) : (
          <div className="grid grid-cols-1 xl:grid-cols-12 gap-8 xl:gap-12">
            {/* CartList - shows first on small screens */}
            <div className="order-1 xl:order-2 xl:col-span-5">
              <CartList
                subTotal={subTotal}
                total={total}
                getCartItems={getCartItems}
                deliveryCharge={deliveryCharge}
                cartItems={cartItems}
              />
            </div>

            {/* Address + Payment */}
            <div className="order-2 xl:order-1 xl:col-span-7 flex flex-col gap-6">
              <Address
                setSelectedAddressId={setSelectedAddressId}
                selectedAddressId={selectedAddressId}
              />
              <Payment setPaymentId={setPaymentId} paymentId={paymentId} />
              <Button
                variant="primary"
                size="lg"
                disabled={!selectedAddressId}
                loading={isPlacingOrder}
                className="w-full"
                onClick={createOrderHandler}
              >
                {isPlacingOrder ? "Placing Order..." : "Place Order"}
              </Button>
            </div>
          </div>
        )}
      </div>
      <Modal isOpen={orderSuccess} panelClassName="max-w-md text-center p-8">
        <div className="w-14 h-14 rounded-full bg-green-50 flex items-center justify-center mx-auto mb-4">
          <PartyPopper size={28} className="text-green-600" />
        </div>
        <h2 className="text-2xl font-bold text-gray-900 mb-3">
          Order Placed Successfully
        </h2>
        <p className="text-gray-600 mb-6">
          Your order <span className="font-semibold">#{orderNumber}</span>{" "}
          has been placed successfully.
        </p>
        <div className="flex gap-3 justify-center">
          <Button
            variant="outline"
            onClick={() => {
              router.push("/");
              dispatch(clearCart());
            }}
          >
            Home Page
          </Button>
          <Button
            variant="primary"
            onClick={() => {
              router.push(`/orders/${orderId}`);
              dispatch(clearCart());
            }}
          >
            View Order
          </Button>
        </div>
      </Modal>

      <Modal
        isOpen={outOfStockItems.length > 0}
        zIndex="z-[60]"
        panelClassName="max-w-lg text-center p-6"
      >
        <div className="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
          <ShoppingBag size={26} className="text-red-500" />
        </div>
        <h2 className="text-xl font-bold text-gray-900 mb-3">
          Out of Stock Items
        </h2>
        <p className="text-gray-600 mb-4">
          The following products are out of stock:
        </p>
        <ul className="list-disc list-inside text-left mb-6 text-gray-700 space-y-1">
          {outOfStockItems.map((item) => (
            <li key={item.cart_id}>
              {item.product_name} ({item.product_variation_name})
            </li>
          ))}
        </ul>
        <Button
          variant="primary"
          className="!bg-red-500 hover:!bg-red-600 w-full"
          onClick={handleRemoveOutOfStock}
        >
          Remove All Out of Stock Items
        </Button>
      </Modal>
    </>
  );
};

export default CartPage;

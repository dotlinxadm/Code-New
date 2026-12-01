"use client";
import { useEffect, useState } from "react";
import { useParams } from "next/navigation";
import { fetchSingleOrders, cancelOrder } from "@/services/userService";
import Link from "next/link";
import { ChevronRight } from "lucide-react";
import Button from "@/components/ui/Button";
import { getStatusToneClasses } from "@/components/ui/Badge";

export default function OrderDetailsPage() {
  const { orderId } = useParams();

  const [order, setOrder] = useState(null);
  const [loading, setLoading] = useState(true);
  const [cancelling, setCancelling] = useState(false);
  const [confirmingCancel, setConfirmingCancel] = useState(false);
  const [cancelReason, setCancelReason] = useState("");

  const cancelReasons = [
    "Ordered by mistake",
    "Found a better price elsewhere",
    "Delivery is taking too long",
    "Changed my mind",
    "Other",
  ];

  // const placeholderImage = "/images/placeholder.png"; // store a placeholder in public/images

  useEffect(() => {
    if (orderId) {
      getOrderDetails(orderId);
    }
  }, [orderId]);

  const statusSteps = [
    { key: "placed", label: "Order Confirmed", otheKey : "delivery partner assigned" },
    // { key: "delivery partner assigned", label: "Assigned to Delivery" },
    { key: "shipped", label: "Shipped" },
    { key: "out for delivery", label: "Out For Delivery" },
    { key: "delivered", label: "Delivered" },
  ];

  const currentIndex = statusSteps.findIndex(
    (step) => step.key === order?.order_status?.toLowerCase() ||  step?.otheKey === order?.order_status?.toLowerCase()
  );

  const getOrderDetails = async (id) => {
    setLoading(true);
    const { status, data } = await fetchSingleOrders({ order_id: id });
    if (status) {
      setOrder(data);
    }
    setLoading(false);
  };

  const handleCancelOrder = async () => {
    if (!cancelReason) return;
    setCancelling(true);
    const { status, message } = await cancelOrder({ order_id: orderId, comment: cancelReason });
    setCancelling(false);
    setConfirmingCancel(false);
    if (status) {
      setCancelReason("");
      getOrderDetails(orderId);
    } else {
      alert(message || "This order can no longer be cancelled.");
    }
  };

  if (loading) {
    return (
      <div className="min-h-[50vh] flex items-center justify-center">
        <span className="w-8 h-8 border-2 border-gray-200 border-t-primary rounded-full animate-spin" />
      </div>
    );
  }
  if (!order) return <p className="p-6 text-gray-500">Order not found.</p>;

  return (
    <div className="max-w-4xl mx-auto py-8 px-4">
      <div className="text-sm text-gray-500 flex items-center gap-1.5 mb-4">
        <Link href="/" className="hover:text-primary transition-colors">
          Home
        </Link>
        <ChevronRight size={14} />
        <Link href="/orders" className="hover:text-primary transition-colors">
          Orders
        </Link>
        <ChevronRight size={14} />
        <span className="text-gray-800 font-medium">
          ID {order?.order_string}
        </span>
      </div>

      <h1 className="text-2xl font-bold text-gray-900 mb-2">
        Order ID: {order?.order_string}
      </h1>
      <p className="text-gray-600 mb-2">Order Date: {order?.order_date}</p>

      {order?.can_cancel && (
        <div className="mb-6">
          {confirmingCancel ? (
            <div className="flex flex-col gap-3 max-w-sm bg-gray-50 border border-gray-100 rounded-xl p-4">
              <label className="text-sm text-gray-700">
                Please tell us why you&apos;re cancelling:
              </label>
              <select
                value={cancelReason}
                onChange={(e) => setCancelReason(e.target.value)}
                disabled={cancelling}
                className="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
              >
                <option value="">Select a reason...</option>
                {cancelReasons.map((reason) => (
                  <option key={reason} value={reason}>
                    {reason}
                  </option>
                ))}
              </select>
              <div className="flex items-center gap-3">
                <Button
                  size="sm"
                  variant="primary"
                  className="!bg-red-600 hover:!bg-red-700"
                  loading={cancelling}
                  disabled={!cancelReason}
                  onClick={handleCancelOrder}
                >
                  Yes, Cancel Order
                </Button>
                <Button
                  size="sm"
                  variant="outline"
                  disabled={cancelling}
                  onClick={() => {
                    setConfirmingCancel(false);
                    setCancelReason("");
                  }}
                >
                  Keep Order
                </Button>
              </div>
            </div>
          ) : (
            <Button
              size="sm"
              variant="outline"
              className="!text-red-600 !border-red-200 hover:!bg-red-50"
              onClick={() => setConfirmingCancel(true)}
            >
              Cancel Order
            </Button>
          )}
        </div>
      )}

      {/* Progress bar */}
      {order?.order_status === "Cancelled" ? (
        <div className="flex items-center gap-2 mb-6">
          <span className={`inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium ${getStatusToneClasses("cancelled")}`}>
            Order Cancelled
          </span>
        </div>
      ) : (
        <div className="relative flex flex-col sm:flex-row sm:items-center justify-between mb-10 w-full">
          {statusSteps.map((step, index) => {
            const isCompleted = index <= currentIndex;
            const isLast = index === statusSteps.length - 1;

            return (
              <div
                key={step.key}
                className="flex flex-col items-center flex-1 relative sm:mb-0 mb-6"
              >
                {/* Circle */}
                <div
                  className={`w-6 h-6 sm:w-5 sm:h-5 rounded-full border-2 flex items-center justify-center z-10 ${isCompleted
                      ? "bg-primary border-primary"
                      : "bg-gray-200 border-gray-200"
                    }`}
                ></div>

                {/* Connector Line */}
                {!isLast && (
                  <>
                    {/* Horizontal line for desktop */}
                    <div
                      className={`hidden sm:block absolute top-2 left-1/2 w-full h-0.5 ${index < currentIndex ? "bg-primary" : "bg-gray-200"
                        }`}
                    ></div>

                    {/* Vertical line for mobile */}
                    <div
                      className={`sm:hidden absolute top-0 left-1/2 w-0.5 h-full transform -translate-x-1/2 ${index < currentIndex ? "bg-primary" : "bg-gray-200"
                        }`}
                      style={{
                        top: "50%",
                        height: "100%",
                      }}
                    ></div>
                  </>
                )}

                {/* Label */}
                <span className="mt-2 text-xs sm:text-sm text-center font-medium text-gray-700 z-1000">
                  {step.label}
                </span>
              </div>
            );
          })}
        </div>
      )}

      {/* Products */}
      <div className="space-y-3 mb-6">
        {order?.product?.map((item, i) => (
          <div
            key={i}
            className="flex justify-between items-center border border-gray-100 rounded-2xl p-4 bg-white"
          >
            <div className="flex items-center gap-4">
              <img
                src={item.product_image}
                alt={item.product_name}
                className="w-16 h-16 object-cover rounded-xl"
              />
              <div>
                <p className="font-medium text-gray-900">
                  {item.product_name}:{" "}
                  <span className="text-gray-600">{item.product_variation_name}</span>{" "}
                </p>
                <p className="text-sm text-gray-500">
                  Shop name: {item.shop_name}
                </p>
                <p className="text-sm text-gray-500">Qty: {item.quantity}</p>
              </div>
            </div>
            <div>
              <p className="text-sm mb-2 text-gray-500 text-right">
                AED {Number(item.product_price)} x {item.quantity}
              </p>
              <p className="font-bold text-gray-900 text-right">
                AED {Number(item.product_price) * item.quantity}
              </p>
            </div>
          </div>
        ))}
      </div>

      {/* Delivery Address & Payment */}
      <div className="grid md:grid-cols-2 gap-6">
        <div className="border border-gray-100 rounded-2xl p-4 bg-gray-50">
          <h4 className="font-semibold mb-2 text-lg text-gray-900">Delivery Address</h4>
          <p className="text-sm text-gray-700">
            {order?.delivery_location?.name}
          </p>
          <p className="text-sm text-gray-600">
            {order?.delivery_location?.address}
          </p>
          <p className="text-sm text-gray-600">
            Phone: {order?.delivery_location?.user_phone_number}
          </p>
        </div>

        <div className="border border-gray-100 rounded-2xl p-4 bg-gray-50">
          <h4 className="font-semibold mb-2 text-lg text-gray-900">Payment Info</h4>
          <p className="text-sm text-gray-600">
            Mode: {order?.payment_mode?.payment_mode_name}
          </p>
          <p className="text-sm text-gray-600">
            Total: AED {order?.total_amount}
          </p>
          <p className="text-sm text-gray-600">
            Delivery: AED {order?.delivery_charge}
          </p>
        </div>
      </div>
    </div>
  );
}

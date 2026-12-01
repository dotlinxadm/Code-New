"use client";
import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { fetchOrders } from "@/services/userService";
import { getStatusToneClasses } from "@/components/ui/Badge";

export default function OrdersPage() {
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const router = useRouter();

  useEffect(() => {
    getUserOrders();
  }, []);

  const getUserOrders = async () => {
    setLoading(true);
    const { status, data } = await fetchOrders();
    if (status) {
      setOrders(data);
    }
    setLoading(false);
  };

  if (loading) {
    return (
      <div className="min-h-[50vh] flex items-center justify-center">
        <span className="w-8 h-8 border-2 border-gray-200 border-t-primary rounded-full animate-spin" />
      </div>
    );
  }

  return (
    <div className="max-w-4xl mx-auto p-6">
      <h1 className="text-xl sm:text-2xl font-bold text-gray-900 mb-6">Order History</h1>
      {orders.length ? (
        <div className="space-y-3">
          {orders.map((order) => (
            <div
              key={order.order_id}
              className="bg-white border border-gray-100 rounded-2xl p-4 flex justify-between items-center cursor-pointer hover:border-gray-300 transition-colors"
              onClick={() => router.push(`/orders/${order.order_id}`)}
            >
              <div>
                <p className="text-md font-medium text-gray-900">Order ID: {order.order_string}</p>
                <p className="text-sm text-gray-600">
                  Order Date: <strong>{order.order_date}</strong>
                </p>
                <p className="text-sm text-gray-600">
                  Order Time: <strong>{order.order_time}</strong>
                </p>
                <p className="text-sm text-gray-500">Payment Mode: {order.payment_mode}</p>
              </div>
              <div className="text-right">
                <span
                  className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium mb-2 whitespace-nowrap ${getStatusToneClasses(order.order_status)}`}
                >
                  {order.order_status}
                </span>
                <div className="flex justify-end items-center gap-1">
                  <p className="text-sm font-semibold text-gray-600">Total:</p>
                  <p className="text-base font-bold text-gray-900">
                    AED {order.total_amount}
                  </p>
                </div>
              </div>
            </div>
          ))}
        </div>
      ) : (
        <p className="text-gray-500 text-sm">No orders found.</p>
      )}
    </div>
  );
}

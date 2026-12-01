"use client";

import { useSearchParams, useRouter } from "next/navigation";
import { useEffect, useState, Suspense } from "react";
import { paymentReturn, stripePaymentReturn } from "@/services/cartService";
import { toast } from "react-toastify";
import { useDispatch } from "react-redux";
import { clearCart } from "@/store/features/cart/cartSlice";
import { CheckCircle2, XCircle } from "lucide-react";
import Button from "@/components/ui/Button";

export default function PaymentRedirect() {
  const searchParams = useSearchParams();

  // Telr params
  const OrderRef = searchParams.get("OrderRef") || searchParams.get("ref") || searchParams.get("cartid");
  // Stripe params
  const stripeSessionId = searchParams.get("stripe_session_id");
  const stripeStatus    = searchParams.get("stripe_status"); // 'cancelled' when user cancels

  const router = useRouter();
  const dispatch = useDispatch();

  const [isPaymentSuccess, setIsPaymentSuccess] = useState(null);

  const redirectPayment = async () => {
    try {
      let status = false;

      if (stripeSessionId) {
        // Stripe flow
        if (stripeStatus === "cancelled") {
          setIsPaymentSuccess(false);
          return;
        }
        const result = await stripePaymentReturn({ stripe_session_id: stripeSessionId });
        status = result.status;
      } else if (OrderRef) {
        // Telr flow
        const result = await paymentReturn({ OrderRef });
        status = result.status;
      }

      setIsPaymentSuccess(status);
    } catch (error) {
      setIsPaymentSuccess(false);
      toast.error("Something went wrong");
      console.error(error, "error at payment");
    }
  };

  useEffect(() => {
    if (stripeSessionId || OrderRef) {
      redirectPayment();
    }
  }, [OrderRef, stripeSessionId]);

  return (
    <Suspense>
      <div className="flex items-center justify-center min-h-[60vh] p-4 my-12">
        <div className="text-center max-w-sm">
          {isPaymentSuccess === null ? (
            <>
              <span className="w-10 h-10 border-2 border-gray-200 border-t-primary rounded-full animate-spin mx-auto block mb-4" />
              <p className="text-gray-500 text-lg">Processing your payment...</p>
            </>
          ) : isPaymentSuccess ? (
            <>
              <div className="w-16 h-16 rounded-full bg-green-50 flex items-center justify-center mx-auto mb-4">
                <CheckCircle2 size={32} className="text-green-600" />
              </div>
              <h2 className="text-2xl font-bold text-gray-900 mb-3">
                Payment Successful
              </h2>
              <p className="text-gray-500 mb-6">
                Thank you! Your order has been placed successfully.
              </p>
            </>
          ) : (
            <>
              <div className="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
                <XCircle size={32} className="text-red-500" />
              </div>
              <h2 className="text-2xl font-bold text-gray-900 mb-3">
                Payment Failed
              </h2>
              <p className="text-gray-500 mb-6">
                Oops! Something went wrong with your payment.
              </p>
            </>
          )}

          {isPaymentSuccess !== null && (
            <div className="flex gap-3 justify-center">
              <Button
                variant="outline"
                onClick={() => {
                  router.push("/");
                  dispatch(clearCart());
                }}
              >
                Home
              </Button>
              <Button
                variant="primary"
                onClick={() => {
                  router.push("/orders");
                  dispatch(clearCart());
                }}
              >
                My Orders
              </Button>
            </div>
          )}
        </div>
      </div>
    </Suspense>
  );
}

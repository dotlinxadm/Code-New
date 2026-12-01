import { Banknote, CreditCard, CheckCircle2, Circle } from "lucide-react";

const Payment = ({ setPaymentId, paymentId }) => {
  return (
    <div className="bg-white border border-gray-100 rounded-2xl px-5 sm:px-6 py-6 sm:py-8">
      <div className="text-lg font-bold text-gray-900 mb-5">Payment Method</div>

      <div className="flex flex-col gap-3">
        {/* Cash On Delivery */}
        <div
          className={`border rounded-xl p-4 cursor-pointer flex items-center gap-3 transition-colors ${
            paymentId === 1
              ? "border-primary bg-primary/5"
              : "border-gray-200 hover:border-gray-300"
          }`}
          onClick={() => setPaymentId(1)}
        >
          <Banknote size={20} className="text-gray-500 flex-shrink-0" />
          <div className="font-medium text-gray-900 flex-1">Cash On Delivery</div>
          {paymentId === 1 ? (
            <CheckCircle2 size={20} className="text-primary" />
          ) : (
            <Circle size={20} className="text-gray-300" />
          )}
        </div>

        {/* Stripe */}
        <div
          className={`border rounded-xl p-4 cursor-pointer flex items-center gap-3 transition-colors ${
            paymentId === 3
              ? "border-primary bg-primary/5"
              : "border-gray-200 hover:border-gray-300"
          }`}
          onClick={() => setPaymentId(3)}
        >
          <CreditCard size={20} className="text-gray-500 flex-shrink-0" />
          <div className="font-medium text-gray-900 flex-1">Online Payment (Stripe)</div>
          {paymentId === 3 ? (
            <CheckCircle2 size={20} className="text-primary" />
          ) : (
            <Circle size={20} className="text-gray-300" />
          )}
        </div>
      </div>
    </div>
  );
};

export default Payment;

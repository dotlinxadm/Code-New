import PaymentRedirect from "@/section/PaymentRedirect";
import { Suspense } from "react";

export const metadata = {
  title: "Payment Status",
  robots: { index: false, follow: false },
};

export default function PaymentRedirectPage() {
  return (
    <Suspense>
      <PaymentRedirect />
    </Suspense>
  );
}

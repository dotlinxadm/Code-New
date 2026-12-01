import Image from "next/image";
import { Suspense } from "react";
import OTPForm from "@/section/User/OTPForm";

export const metadata = {
  title: "Verify OTP",
  robots: { index: false, follow: false },
};

export default function OTPPage() {
  return (
    <Suspense>
      <main className="min-h-[80vh] bg-gray-50 flex items-center justify-center px-4 py-12">
        <div className="flex flex-col md:flex-row items-center bg-white border border-gray-100 rounded-2xl max-w-3xl w-full overflow-hidden">
          <div className="md:w-1/2 hidden justify-center items-center mb-8 md:mb-0 md:flex flex-col bg-gradient-to-br from-primary to-secondary p-10 self-stretch text-center">
            <Image
              src="/images/signin.svg"
              alt="OTP Illustration"
              width={300}
              height={300}
              className="rounded"
            />
            <p className="text-white font-semibold text-lg mt-6">
              Almost there!
            </p>
            <p className="text-white/80 text-sm mt-1">
              Enter the code we sent to verify your number
            </p>
          </div>

          <div className="md:w-1/2 flex justify-center p-8 md:p-10">
            <OTPForm />
          </div>
        </div>
      </main>
    </Suspense>
  );
}

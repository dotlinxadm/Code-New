import Image from "next/image";
import SignInForm from "@/section/User/SignInForm";

export const metadata = {
  title: "Log In",
  description: "Log in to your Moving Bazaar account to shop and track your orders.",
  robots: { index: false, follow: true },
};

export default function SignInPage() {
  return (
    <main className="min-h-[80vh] bg-gray-50 flex items-center justify-center px-4 py-12">
      <div className="flex flex-col md:flex-row items-center bg-white border border-gray-100 rounded-2xl max-w-3xl w-full overflow-hidden">
        <div className="md:w-1/2 hidden md:flex flex-col justify-center items-center bg-gradient-to-br from-primary to-secondary p-10 self-stretch text-center">
          <Image
            src="/images/signin.svg"
            alt="login product"
            width={300}
            height={300}
            className="rounded"
          />
          <p className="text-white font-semibold text-lg mt-6">
            Everything you need, delivered fast
          </p>
          <p className="text-white/80 text-sm mt-1">
            Groceries, fashion & more across the UAE
          </p>
        </div>
        <div className="md:w-1/2 flex justify-center p-8 md:p-10">
          <SignInForm />
        </div>
      </div>
    </main>
  );
}

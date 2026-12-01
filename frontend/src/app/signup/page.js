import Image from "next/image";
import SignUpForm from "@/section/User/SignUpForm";

export const metadata = {
  title: "Sign Up",
  description: "Create a Moving Bazaar account to start shopping across the UAE.",
  robots: { index: false, follow: true },
};

export default function SignUpPage() {
  return (
    <main className="min-h-[80vh] bg-gray-50 flex items-center justify-center px-4 py-12">
      <div className="flex flex-col md:flex-row items-center bg-white border border-gray-100 rounded-2xl max-w-3xl w-full overflow-hidden">
        <div className="md:w-1/2 hidden md:flex flex-col justify-center items-center bg-gray-50 p-10 self-stretch text-center">
          <Image
            src="/images/signup.svg"
            alt="Sign up visual"
            width={280}
            height={280}
            className="rounded-2xl"
          />
          <p className="text-gray-900 font-semibold text-lg mt-6">
            Join thousands shopping smarter
          </p>
          <p className="text-gray-500 text-sm mt-1">
            Fast delivery from trusted local shops
          </p>
        </div>

        <div className="md:w-1/2 flex justify-center p-8 md:p-10">
          <SignUpForm />
        </div>
      </div>
    </main>
  );
}

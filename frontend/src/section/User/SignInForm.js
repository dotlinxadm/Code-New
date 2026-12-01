"use client";

import { useState } from "react";
import Link from "next/link";
import Image from "next/image";
import { useRouter } from 'next/navigation';
import { fetchUser } from "@/services/userService";
import Button from "@/components/ui/Button";

import { toast, ToastContainer } from "react-toastify";
import 'react-toastify/dist/ReactToastify.css';

export default function SignInForm() {
  const [phone, setPhone] = useState("");
  const [error, setError] = useState("");
  const router = useRouter();
  const [loading, setLoading] = useState(false);

  const getUser = async (number) => {
    setLoading(true);
    try {
      const { status, response } = await fetchUser({ mobile: `${process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"}${number}`, from: 2 });

      if (status && response.token) {
        router.push("/otp?source=signin");
      } else {
        toast.error("Login failed: Invalid number or user not found.");
      }
    } catch (err) {
      toast.error("Something went wrong during login.");
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();

    if (!phone.trim()) {
      setError("Please enter your phone number.");
      return;
    }
    getUser(phone)
    setError("");
  };

  const handlePhoneChange = (e) => {
    const input = e.target.value;

    // Allow only digits and leading +
    if (/^\+?\d*$/.test(input)) {
      setPhone(input);
      if (input) setError("");
    }
  };
  return (
    <form
      onSubmit={handleSubmit}
      className="w-full max-w-sm bg-white relative"
    >
      <div className="flex items-center justify-between mb-2">
        <h2 className="text-3xl font-extrabold text-gray-900">Log In</h2>
      </div>
      <p className="text-gray-500 mb-8">Welcome back! Enter your number to continue.</p>

      {error && <p className="text-red-500 text-sm mb-2">{error}</p>}
      <div className="flex items-center border border-gray-300 rounded-xl mb-8 px-3 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-colors">
        {/* Country Code */}
        <span className="text-gray-500 mr-2 font-medium">
          {process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"}
        </span>

        {/* Phone Number Input */}
        <input
          type="text"
          inputMode="numeric"
          placeholder="Phone number"
          className="flex-1 border-0 py-3 focus:outline-none"
          value={phone}
          onChange={handlePhoneChange}
        />
      </div>

      <Button type="submit" variant="primary" loading={loading} className="w-full">
        Log In
      </Button>

      <p className="text-sm mt-6 text-center text-gray-600">
        Don’t have an account?{" "}
        <Link href="/signup" className="text-primary font-medium hover:underline">
          Sign up
        </Link>
      </p>
      <ToastContainer position="top-right" autoClose={2000} />
    </form>
  );
}

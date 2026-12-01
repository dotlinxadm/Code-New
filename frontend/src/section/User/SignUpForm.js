"use client";

import Link from "next/link";
import Image from "next/image";
import { useState } from "react";
import { useRouter } from 'next/navigation';
import 'react-toastify/dist/ReactToastify.css';
import { fetchUser } from "@/services/userService";
import { toast, ToastContainer } from "react-toastify";
import Button from "@/components/ui/Button";


export default function SignUpForm() {
  const router = useRouter();
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    name: "",
    phone: "",
    altPhone: "",
    agreed: false,
  });
  const [errors, setErrors] = useState({});

  const handleChange = (e) => {
    const { name, value, type, checked } = e.target;

    if ((name === "phone" || name === "altPhone") && !/^\d*$/.test(value)) {
      return;
    }

    setForm((prev) => ({
      ...prev,
      [name]: type === "checkbox" ? checked : value,
    }));

    setErrors((prev) => ({ ...prev, [name]: "" }));
  };

  const createUser = async (data) => {
    setLoading(true);
    try {
      const { status, response } = await fetchUser({ name: data?.name, mobile: `${process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"}${data?.phone}`, alt_mobile: `${process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"}${data.altPhone}`, from: 2 });

      if (status && response.token) {
        router.push("/otp?source=signup");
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

    const newErrors = {};
    if (!form.name.trim()) {
      newErrors.name = "Please enter your name.";
    }

    if (!form.phone.trim()) {
      newErrors.phone = "Please enter your phone number.";
    }

    if (!form.agreed) {
      newErrors.agreed = "You must agree to the Privacy Policy and Terms.";
    }

    setErrors(newErrors);

    if (Object.keys(newErrors).length > 0) return;

    createUser(form);
    console.log("Signing up with:", form);
  };


  return (
    <form
      onSubmit={handleSubmit}
      className="w-full max-w-sm bg-white relative"
    >
      <div className="flex items-center justify-between mb-2">
        <h2 className="text-3xl font-extrabold text-gray-900">Sign up</h2>
      </div>
      <p className="text-gray-500 mb-8">Create an account to start shopping.</p>

      {errors.name && <p className="text-red-500 text-sm mb-1">{errors.name}</p>}
      <input
        type="text"
        name="name"
        placeholder="Name"
        value={form.name}
        onChange={handleChange}
        className="w-full border border-gray-300 rounded-xl mb-6 px-3 py-3 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors"
      />

      {errors.phone && (
        <p className="text-red-500 text-sm mb-1">{errors.phone}</p>
      )}
      <div className="flex items-center border border-gray-300 rounded-xl mb-6 px-3 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-colors">
        <span className="text-gray-500 mr-2 font-medium">
          {process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"}
        </span>
        <input
          type="tel"
          name="phone"
          placeholder="Phone number"
          value={form.phone}
          onChange={handleChange}
          inputMode="numeric"
          className="flex-1 border-0 py-3 focus:outline-none"
        />
      </div>

      <div className="flex items-center border border-gray-300 rounded-xl mb-6 px-3 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-colors">
        <span className="text-gray-500 mr-2 font-medium">
          {process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"}
        </span>
        <input
          type="tel"
          name="altPhone"
          placeholder="Alternate Phone number"
          value={form.altPhone}
          onChange={handleChange}
          inputMode="numeric"
          className="flex-1 border-0 py-3 focus:outline-none"
        />
      </div>

      {errors.agreed && (
        <p className="text-red-500 text-sm mb-1">{errors.agreed}</p>
      )}
      <label className="flex items-center text-sm text-gray-600 mb-8">
        <input
          type="checkbox"
          name="agreed"
          checked={form.agreed}
          onChange={handleChange}
          className="mr-2 accent-primary"
        />
        <p>
          I agree with <span className="text-gray-950">Privacy Policy </span> and <span className="text-gray-950"> Terms of Use</span>
        </p>
      </label>

      <Button type="submit" variant="primary" loading={loading} className="w-full">
        Sign Up
      </Button>

      <p className="text-sm mt-6 text-center text-gray-600">
        Already have an account?{" "}
        <Link href="/signin" className="text-primary font-medium hover:underline">
          Log in
        </Link>
      </p>
      <ToastContainer position="top-right" autoClose={2000} />
    </form>
  );
}

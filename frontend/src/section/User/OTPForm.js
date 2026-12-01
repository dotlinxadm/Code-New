"use client";

import Cookies from "js-cookie";
import { useState, useRef } from "react";
import 'react-toastify/dist/ReactToastify.css';
import { verifyUser } from "@/services/userService";
import { toast, ToastContainer } from "react-toastify";
import { useSearchParams, useRouter } from "next/navigation";
import Button from "@/components/ui/Button";

export default function OTPForm() {
  const router = useRouter();
  const searchParams = useSearchParams();
  const source = searchParams.get("source");
  const [loading, setLoading] = useState(false);
  const [otp, setOtp] = useState(["", "", "", ""]);
  const [agreed, setAgreed] = useState(false);
  const [errors, setErrors] = useState({});
  const inputsRef = useRef([]);

  const handleChange = (i, val) => {
    if (!/^\d?$/.test(val)) return;

    const newOtp = [...otp];
    newOtp[i] = val;
    setOtp(newOtp);

    if (val && i < 3) inputsRef.current[i + 1]?.focus();
    setErrors((prev) => ({ ...prev, otp: "" }));
  };

  const validateUser = async (otp) => {
    setLoading(true);
    try {
      const { status, response } = await verifyUser({ otp, from: 2 });

      if (status && response) {
        toast.success("Verification successful!");

        Cookies.set("is_verified", "true", {
          expires: 7,
          secure: process.env.NODE_ENV === "production",
          sameSite: "Strict",
        });

        window.dispatchEvent(new Event("authChange"));
        setTimeout(() => {
          router.push("/");
        }, 1500);
      } else {
        toast.error("Verification failed: Invalid otp.");
      }
    } catch (err) {
      toast.error("Something went wrong during verification.");
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    const newErrors = {};
    if (otp.some((d) => d === "")) newErrors.otp = "Enter complete OTP.";
    if (!agreed) newErrors.agreed = "You must agree to continue.";

    setErrors(newErrors);
    if (Object.keys(newErrors).length > 0) return;

    validateUser(otp.join(""))
  };

  return (
    <form onSubmit={handleSubmit} className="w-full max-w-sm">
      <h2 className="text-3xl font-extrabold text-gray-900 mb-2">Enter OTP</h2>
      <p className="text-sm text-gray-500 mb-6">We’ve sent a 4-digit code to your phone</p>

      <div className="flex justify-between mb-2 gap-2">
        {otp.map((d, i) => (
          <input
            key={i}
            ref={(el) => (inputsRef.current[i] = el)}
            maxLength="1"
            value={d}
            onChange={(e) => handleChange(i, e.target.value)}
            className="w-14 h-14 text-center border-2 border-gray-200 rounded-xl text-xl font-semibold focus:outline-none focus:border-primary transition-colors"
          />
        ))}
      </div>
      {errors.otp && <p className="text-red-500 text-sm mb-4">{errors.otp}</p>}

      <label className="flex items-start text-sm mb-4 mt-4 text-gray-600">
        <input
          type="checkbox"
          checked={agreed}
          onChange={(e) => {
            setAgreed(e.target.checked);
            if (e.target.checked) setErrors((prev) => ({ ...prev, agreed: "" }));
          }}
          className="mt-1 mr-2 accent-primary"
        />
        <span>
          I agree with <span className="text-gray-900 font-medium">Privacy Policy</span> and{" "}
          <span className="text-gray-900 font-medium">Terms of Use</span>
        </span>
      </label>
      {errors.agreed && <p className="text-red-500 text-sm mb-4">{errors.agreed}</p>}

      <Button type="submit" variant="primary" loading={loading} className="w-full">
        {source === "signin" ? "Log In" : "Sign Up"}
      </Button>
      <ToastContainer position="top-right" autoClose={2000} />
    </form>
  );
}

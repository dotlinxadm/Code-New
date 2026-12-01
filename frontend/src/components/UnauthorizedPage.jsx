"use client";

import Link from "next/link";
import { Lock } from "lucide-react";
import Button from "@/components/ui/Button";

export default function UnauthorizedPage() {
  return (
    <div className="min-h-[80vh] flex flex-col items-center justify-center text-center px-4">
      <div className="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-6">
        <Lock size={28} className="text-gray-400" />
      </div>
      <h1 className="text-2xl md:text-3xl font-bold text-gray-900 mb-3">
        Unauthorized Access
      </h1>
      <p className="text-gray-500 mb-8">
        You are not logged in yet. Please log in to access this page.
      </p>

      <div className="flex gap-3">
        <Link href="/signin">
          <Button variant="primary">Sign In</Button>
        </Link>
        <Link href="/">
          <Button variant="outline">Back to Home</Button>
        </Link>
      </div>
    </div>
  );
}

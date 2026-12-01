import Link from "next/link";

export default function NotFoundPage() {
  return (
    <div className="flex flex-col items-center justify-center min-h-[80vh] text-center px-4">
      <h1 className="text-6xl font-bold text-gray-800">404</h1>
      <p className="mt-4 text-lg text-gray-600">
        Oops! The page you’re looking for doesn’t exist.
      </p>
      <div className="mt-6 flex gap-4">
        <Link
          href="/"
          className="px-5 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition"
        >
          Back to Home
        </Link>
      </div>
    </div>
  );
}

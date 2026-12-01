/** @type {import('next').NextConfig} */
const nextConfig = {
  images: {
    remotePatterns: [
      {
        protocol: "https",
        hostname: "**", // Allows all HTTPS hosts (not recommended for prod)
      },
    ],
  },
};

export default nextConfig;

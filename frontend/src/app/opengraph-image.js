import { ImageResponse } from "next/og";

export const runtime = "edge";
export const alt = "Moving Bazaar - Online Shopping in UAE";
export const size = { width: 1200, height: 630 };
export const contentType = "image/png";

export default async function Image() {
  return new ImageResponse(
    (
      <div
        style={{
          width: "100%",
          height: "100%",
          display: "flex",
          flexDirection: "column",
          alignItems: "center",
          justifyContent: "center",
          background: "linear-gradient(135deg, #0090D4 0%, #005C88 100%)",
          color: "#fff",
          fontFamily: "sans-serif",
        }}
      >
        <div style={{ display: "flex", fontSize: 88, fontWeight: 800, letterSpacing: -2 }}>
          moving bazaar
        </div>
        <div style={{ display: "flex", fontSize: 32, marginTop: 24, opacity: 0.9 }}>
          Shop groceries, fashion & more across the UAE
        </div>
      </div>
    ),
    { ...size }
  );
}

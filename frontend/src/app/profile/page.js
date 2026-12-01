import { redirect } from "next/navigation";
import Profile from "@/section/User/Profile";
import { cookies as getCookies } from "next/headers";
import UnauthorizedPage from "@/components/UnauthorizedPage";

export const metadata = {
  title: "My Account",
  robots: { index: false, follow: false },
};


export default async function ProfilePage() {
  const cookieStore = await getCookies();
  const token = cookieStore.get("token")?.value;

  if (!token) {
    return <UnauthorizedPage />;
  }

  return (
    <main className="flex flex-col justify-between">
      <div className="flex flex-col md:flex-row items-center justify-center py-8 px-4">
        <div className="md:w-1/2 flex justify-center">
          <Profile token={token} />
        </div>
      </div>
    </main>
  );
}

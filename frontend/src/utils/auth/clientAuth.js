import Cookies from "js-cookie";

export const isUserLoggedIn = () => {
  const token = Cookies.get("token");
  const is_verified = Cookies.get("is_verified");
  return Boolean(token && is_verified === "true");
};

import Cookies from "js-cookie";
import { GetAPIEndPoints } from "./apiEndPoints";
import { isDevOtpWhatsappDisabled, logDevMessage } from "./devEnvironment";

const API_BASE_URL = process.env.NEXT_PUBLIC_BASE_API_URL;

const isLocalApiBaseUrl = () => {
  try {
    const apiUrl = new URL(API_BASE_URL);
    return ["localhost", "127.0.0.1", "::1"].includes(apiUrl.hostname);
  } catch {
    return false;
  }
};

const shouldBypassOtpInFrontend = () =>
  isDevOtpWhatsappDisabled() && !isLocalApiBaseUrl();

export async function callAPI(
  endpoint,
  method = "GET",
  data = null,
  isFormData = false,
  params = {},
) {
  if (shouldBypassOtpInFrontend() && endpoint === "LOGIN") {
    const devToken = `dev-token-${Date.now()}`;

    Cookies.set("token", devToken, {
      expires: 7,
      secure: false,
      sameSite: "Strict",
    });

    logDevMessage("OTP/WhatsApp login skipped", {
      endpoint,
      mobile: data?.mobile,
      alt_mobile: data?.alt_mobile,
      name: data?.name,
      from: data?.from,
      token: devToken,
    });

    return {
      status: true,
      message: "Dev mode: OTP/WhatsApp send skipped.",
      data: { token: devToken, devMode: true },
      response: { token: devToken, devMode: true },
    };
  }

  if (shouldBypassOtpInFrontend() && endpoint === "VERIFY") {
    Cookies.set("is_verified", "true", {
      expires: 7,
      secure: false,
      sameSite: "Strict",
    });

    logDevMessage("OTP verification bypassed", {
      endpoint,
      otp: data?.otp,
      from: data?.from,
    });

    return {
      status: true,
      message: "Dev mode: OTP verification bypassed.",
      data: { verified: true, devMode: true },
      response: { verified: true, devMode: true },
    };
  }

  let url = `${API_BASE_URL}/api/user${GetAPIEndPoints(endpoint)}`;
  const token = Cookies.get("token");
  const is_verified = Cookies.get("is_verified");

  // Define endpoints that require Authorization header
  const protectedEndpoints = [
    "GET_USER_INFO",
    "UPDATE_USER_INFO",
    "VERIFY",
    "ADD_USER_ADDRESS",
    "GET_USER_ADDRESS",
    "DELETE_USER_ADDRESS",
    "ADD_CART_ITEM",
    "REMOVE_CART_ITEM",
    "CLEAR_CART",
    "GET_CART",
    "CREATE_ORDER",
    "GET_USER_ORDER",
    "GET_SINGLE_ORDER",
    "CANCEL_ORDER",
    "CREATE_PAYMENT",
    "PAYMENT_RETURN",
    "CREATE_STRIPE_PAYMENT",
    "STRIPE_PAYMENT_RETURN",
  ];

  // Append query params if provided
  if (params && Object.keys(params).length > 0) {
    const queryString = new URLSearchParams(params).toString();
    url += `?${queryString}`;
  }

  const options = {
    method,
    headers: {},
  };

  // 🔹 Use URLSearchParams for POST requests (x-www-form-urlencoded)
  // which is most compatible with older/PHP backends and simpler for CORS
  // If the POST request doesn't have custom headers, it remains a "Simple Request"
  // and doesn't trigger a Preflight (OPTIONS) call.
  if (data) {
    if (isFormData) {
      options.body = data;
    } else {
      options.headers["Content-Type"] = "application/json";
      options.body = JSON.stringify(data);
    }
  }

  // 🔹 Only add Authorization for protected endpoints
  if (token && protectedEndpoints.includes(endpoint)) {
    // The server reports it supports both 'Authorization' and 'authentication'
    options.headers["Authorization"] = token;
    // Adding as lowercase too as many PHP setups prefer this
    options.headers["authentication"] = token;
  }

  if (endpoint !== "SEARCH_SHOPS" && endpoint !== "GET_BANNERS") {
    // 🔹 Start Loading
    document.body.classList.add("loading");
  }

  try {
    const response = await fetch(url, options);

    // Log failures to console for easier debugging
    if (!response.ok) {
      console.error(
        `API Request failed (${endpoint}):`,
        response.status,
        response.statusText,
      );
    }

    const result = await response.json();

    if (endpoint === "LOGIN" && result.token) {
      Cookies.set("token", result.token, {
        expires: 7, // 7 days
        secure: process.env.NODE_ENV === "production",
        sameSite: "Strict",
      });
    }

    return {
      status: result.status,
      message: result?.message,
      data: result?.responseData,
      response: result,
    };
  } catch (error) {
    console.error(`API Error (${endpoint}):`, error);
    return { error: true, message: error?.message || "Unknown error occurred" };
  } finally {
    // 🔹 Stop Loading
    document.body.classList.remove("loading");
  }
}

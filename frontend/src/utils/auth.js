// utils/auth.js

// ✅ Save token
export const login = (token) => {
  localStorage.setItem("authToken", token);
};

// ✅ Remove token (for logout)
export const logout = () => {
  localStorage.removeItem("authToken");
};

// ✅ Get token
export const getToken = () => {
  return localStorage.getItem("authToken");
};

// ✅ Check if authenticated (used by ProtectedRoute)
export const isAuthenticated = () => {
  const token = getToken();
  return !!token; // true if token exists
};

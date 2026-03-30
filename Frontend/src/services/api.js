import axios from "axios";

// ✅ Axios instance with base URL matching Laravel artisan serve
const api = axios.create({
  baseURL: "http://127.0.0.1:8000/api",
  headers: {
    Accept: "application/json",
  },
});

// ===============================
//  SERVICE APIs
// ===============================

// GET all services
export const getServices = () => {
  return api.get("/services");
};

// CREATE service (supports FormData with image upload)
export const createService = (data) => {
  if (!(data instanceof FormData)) {
    const formData = new FormData();
    for (const key in data) {
      formData.append(key, data[key]);
    }
    data = formData;
  }

  return api.post("/services", data, {
    headers: {
      "Content-Type": "multipart/form-data",
    },
  });
};

// UPDATE service (supports FormData + file upload)
export const updateService = (id, data) => {
  if (!(data instanceof FormData)) {
    const formData = new FormData();
    for (const key in data) {
      formData.append(key, data[key]);
    }
    data = formData;
  }

  // Laravel requires POST + _method=PUT for file uploads
  return api.post(`/services/${id}?_method=PUT`, data, {
    headers: {
      "Content-Type": "multipart/form-data",
    },
  });
};

// DELETE service
export const deleteService = (id) => {
  return api.delete(`/services/${id}`);
};

// ===============================
//  REPORT APIs (Monthly Income)
// ===============================

// GET full monthly income report
export const getMonthlyReport = () => {
  return api.get("/v1/reports/services");
};

// GET report for a single service (optional)
export const getServiceReport = (id) => {
  return api.get(`/v1/reports/services/${id}`);
};

// POST/PUT/DELETE for reports (not usually needed)
export const storeReport = (data) => api.post("/v1/reports/services", data);
export const updateReport = (id, data) => api.put(`/v1/reports/services/${id}`, data);
export const deleteReport = (id) => api.delete(`/v1/reports/services/${id}`);

export default api;

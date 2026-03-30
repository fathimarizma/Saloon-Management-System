export default [
  {
    // Base Layout for Admin Pages
    path: "/",
    component: import("@/layouts/default.vue"),
    children: [
      {
        // Report Management
        path: "/admin/reports/customers",
        component: import("@/views/AdminSide/reportsManagement/CustomerReport.vue"),
        meta: { pageTitle: "Customer Report" },
      },
      {
        // Employee Report
        path: "/admin/reports/employees",
        component: import("@/views/AdminSide/reportsManagement/EmployeeReport.vue"),
        meta: { pageTitle: "Employee Report" },
      },
      {
        // Daily Appointment
        path: "/admin/reports/daily-appointments",
        component: import("@/views/AdminSide/reportsManagement/DailyAppointment.vue"),
        meta: { pageTitle: "Daily Appointment" },
      },
      {
        // Monthly Appointment
        path: "/admin/reports/monthly-appointments",
        component: import("@/views/AdminSide/reportsManagement/MonthlyAppointment.vue"),
        meta: { pageTitle: "Monthly Appointment" },
      },
      {
        // Monthly Income
        path: "/admin/reports/monthly-income",
        component: import("@/views/AdminSide/reportsManagement/MonthlyIncome.vue"),
        meta: { pageTitle: "Monthly Income" },
      },
      {
        // Payment Status
        path: "/admin/reports/payment-status",
        component: import("@/views/AdminSide/reportsManagement/PaymentStatus.vue"),
        meta: { pageTitle: "Payment Status" },
      },
    ],
  },
];

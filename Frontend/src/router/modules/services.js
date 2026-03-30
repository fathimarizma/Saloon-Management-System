export default [
  {
    path: "/",
    component: () => import("@/layouts/default.vue"),
    children: [
      {
        path: "admin/services", //   URL
        name: "ServiceManagement",
        component: () =>
          import("@/views/AdminSide/serviceManagement/index.vue"),
        meta: {
          pageTitle: "Service Management",
        },
      },
    ],
  },
]

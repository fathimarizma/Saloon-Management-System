 
 export default [
  {
    path: "/",
    component: import("@/layouts/default.vue"),
    children: [
        {
            // Customer Management
            path: "/admin/customers",
            component: import("@/views/AdminSide/customerManagement/index.vue"),
            meta: {
                pageTitle: "Customers Management",
            },
        },        
    ],
  },
    ]
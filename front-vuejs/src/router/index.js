import { createRouter, createWebHistory } from "vue-router";

import Home from "../pages/Home.vue";
import Login from "../pages/Login.vue";
import Dashboard from "../pages/Dashboard.vue";
import ProductList from "../pages/products/ProductList.vue";

const isLoggedIn = () => {
    return localStorage.getItem("token");
};

const routes = [
    {
        path: "/",
        name: "Home",
        component: Home,
    },
    {
        path: "/products/:slug?",
        name: "Products",
        component: ProductList,
        props: true,
    },

    {
        path: "/login",
        name: "Login",
        component: Login,
        meta: { guest: true }
    },

    {
        path: "/dashboard",
        name: "Dashboard",
        component: Dashboard,
        meta: { requiresAuth: true }
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// NAVIGATION GUARD
router.beforeEach((to, from, next) => {
    const auth = isLoggedIn();

    // Must be logged in
    if (to.meta.requiresAuth && !auth) {
        return next({ name: "Login" });
    }

    // Already logged in → cannot access guest pages
    if (to.meta.guest && auth) {
        return next({ name: "Dashboard" });
    }

    next();
});

export default router;

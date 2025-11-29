<template>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
      <div class="container">
  
        <router-link to="/" class="navbar-brand">
          MyShop
        </router-link>
  
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarMenu"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
  
        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">
          <ul class="navbar-nav ms-auto align-items-center">
  
            <!-- Home -->
            <li class="nav-item">
              <router-link to="/" class="nav-link">Home</router-link>
            </li>
  
            <!-- Cart -->
            <li class="nav-item">
              <router-link to="/cart" class="nav-link">
                Cart ({{ cartCount }})
              </router-link>
            </li>
  
            <!-- If Not Logged In -->
            <template v-if="!isLoggedIn">
              <li class="nav-item">
                <router-link to="/login" class="nav-link">Login</router-link>
              </li>
  
              <li class="nav-item">
                <router-link to="/register" class="nav-link">Register</router-link>
              </li>
            </template>
  
            <!-- If Logged In -->
            <template v-else>
              <li class="nav-item">
                <router-link to="/dashboard" class="nav-link">
                  {{ userName }}
                </router-link>
              </li>
  
              <li class="nav-item">
                <button class="btn btn-outline-danger btn-sm ms-2" @click="logout">
                  Logout
                </button>
              </li>
            </template>
  
          </ul>
        </div>
      </div>
    </nav>
  </template>
  
  <script>
  export default {
    name: "HeaderMenu",
  
    data() {
      return {
        userName: null,
        cartCount: 0
      };
    },
  
    computed: {
      isLoggedIn() {
        return !!localStorage.getItem("user_token");
      }
    },
  
    mounted() {
      this.loadUser();
      this.loadCart();
    },
  
    methods: {
      loadUser() {
        this.userName = localStorage.getItem("user_name") || "User";
      },
  
      loadCart() {
        const cartData = JSON.parse(localStorage.getItem("cart") || "[]");
        this.cartCount = cartData.length;
      },
  
      logout() {
        localStorage.removeItem("user_token");
        localStorage.removeItem("user_name");
        this.$router.push("/login");
      }
    }
  };
  </script>
  
  
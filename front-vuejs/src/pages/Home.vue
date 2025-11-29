<template>
  <div class="login-top">
    <Header />
  </div>
    <nav class="navbar navbar-expand-lg navbar-back">
    <CategoryMenu />
    </nav>
  </template>
  
  <script>
  import CategoryMenu from "../components/products/CategoryMenu.vue";
  import Header from "../components/include/header.vue"
  
  export default {
    components: { CategoryMenu, Header }
  };
  </script>
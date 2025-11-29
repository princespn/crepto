<template>
    <div class="login-top">
      <Header />
    </div>
      <nav class="navbar navbar-expand-lg navbar-back">
      <CategoryMenu />
      </nav>
      <ProductList/>

    </template>
    
    <script>
    import CategoryMenu from "../../components/products/CategoryMenu.vue";
    import Header from  "../../components/include/header.vue";
    import ProductList from  "../../components/products/ProductList.vue";
    
    export default {
      components: { CategoryMenu, Header , ProductList}
    };
    </script>
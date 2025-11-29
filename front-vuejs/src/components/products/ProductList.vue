<template>
  <div class="container py-4">

    <h3 class="mb-4">Products</h3>

    <!-- Loader -->
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border"></div>
    </div>

    <!-- Error -->
    <div v-if="error" class="alert alert-danger">
      {{ error }}
    </div>

    <!-- Product Grid -->
    <div class="row g-4" v-if="!loading && !error">
      <div
        class="col-6 col-md-4 col-lg-3"
        v-for="product in products"
        :key="product.id"
      >
        <div class="card shadow-sm h-100">

          <img
            :src="product.thumbnail_image || defaultImg"
            class="card-img-top"
            alt="Product"
            style="height: 180px; object-fit: cover;"
          />

          <div class="card-body d-flex flex-column">

            <h6 class="card-title">{{ product.name }}</h6>

            <p class="text-muted mb-2">
              {{ currency(product.selling_price) }}
            </p>

            <router-link
              :to="`/product/${product.slug}`"
              class="btn btn-outline-primary btn-sm w-100 mt-auto"
            >
              View Details
            </router-link>

          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import api from "@/api/axios";

export default {
  name: "ProductList",

  data() {
    return {
      loading: true,
      error: null,
      products: [],
      defaultImg: "/no-image.png"
    };
  },

  async mounted() {
    await this.fetchProducts();
  },


  methods: {
    /* async fetchProducts() {
      try {
        const res = await api.get("/products");

        // Handle API response formats
        this.products = res.data.data || res.data;

      } catch (err) {
        this.error = "Unable to load products.";
        console.error("Product API error:", err);
      } finally {
        this.loading = false;
      }
    },*/

    async fetchProducts() {
  this.loading = true;

  const slug = this.$route.params.slug;

  const url = slug 
    ? `/products/${slug}` 
    : "/products";

  try {
    const res = await api.get(url);
    this.products = res.data.data.data; // pagination structure
  } catch (err) {
    this.error = "Unable to load products.";
  } finally {
    this.loading = false;
  }
},

    currency(num) {
      if (!num) return "₹0.00";
      return "₹" + Number(num).toFixed(2);
    }
  }
};
</script>

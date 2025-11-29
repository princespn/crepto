<template>
  <div class="container-fluid">
    <div class="nav-item dropdown" v-for="cat in categories" :key="cat.id">

      <!-- Parent Category -->
      <router-link
        class="nav-link dropdown-toggle"
        :to="'/products/' + cat.slug"
        data-bs-toggle="dropdown"
      >
        {{ cat.name }}
      </router-link>

      <!-- Child Categories -->
      <ul class="dropdown-menu shadow" v-if="cat.children && cat.children.length">
        <CategoryItem
          v-for="child in cat.children"
          :key="child.id"
          :item="child"
        />
      </ul>

    </div>
  </div>
</template>

<script>
import api from "@/api/axios";
import CategoryItem from "./CategoryItem.vue";

export default {
  name: "CategoryMenu",
  components: { CategoryItem },

  data() {
    return {
      categories: []
    };
  },

  async mounted() {
    await this.fetchCategories();
  },

  methods: {
    async fetchCategories() {
      try {
        const res = await api.get("/category");
        this.categories = res.data.data || res.data;
      } catch (error) {
        console.error("Category fetch error:", error);
      }
    }
  }
};
</script>

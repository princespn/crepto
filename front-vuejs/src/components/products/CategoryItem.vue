<template>
  <li v-if="item.children.length" class="dropdown dropend">

    <router-link
      class="dropdown-item dropdown-toggle"
      :to="'/products/' + item.slug"
      data-bs-toggle="dropdown"
    >
      {{ item.name }}
    </router-link>

    <ul class="dropdown-menu shadow">
      <CategoryItem
        v-for="child in item.children"
        :key="child.id"
        :item="child"
      />
    </ul>

  </li>

  <li v-else>
    <router-link class="dropdown-item" :to="'/products/' + item.slug">
      {{ item.name }}
    </router-link>
  </li>
</template>

<script>
export default {
  name: "CategoryItem",
  props: { item: Object }
};
</script>

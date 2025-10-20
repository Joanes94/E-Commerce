<template>
  <div>
    <!-- Navbar visible sauf sur login / register -->
    <Navbar v-if="showNavbar" />

    <!-- Ici s’affichent toutes les pages -->
    <router-view />
  </div>
</template>

<script setup>
import Navbar from './components/Navbar.vue';
import { useRoute } from 'vue-router';
import { computed } from 'vue';

const route = useRoute();

// 👇 La navbar s’affiche sur toutes les pages sauf login et register
const showNavbar = computed(() => !['/login', '/register'].includes(route.path));
</script>


<style>
body {
  background-color: #f8fafc;
  font-family: sans-serif;
}
.container {
  max-width: 700px;
  margin: 50px auto;
  padding: 20px;
}
</style>

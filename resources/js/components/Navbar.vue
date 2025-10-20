<template>
  <nav class="navbar">
    <div class="logo" @click="$router.push('/dashboard')">🛍️ MyMarket</div>

    <ul class="nav-links">
      <li><a @click.prevent="$router.push('/dashboard')">Accueil</a></li>
      <li><a @click.prevent="$router.push('/orders')">Mes commandes</a></li>
      <li><a @click.prevent="$router.push('/new-order')">Nouvelle commande</a></li>
      <li><a @click.prevent="$router.push('/profile')">Mon profil</a></li>
      <li><a @click.prevent="logout" class="logout">Déconnexion</a></li>
    </ul>
  </nav>
</template>

<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

const logout = () => {
  localStorage.removeItem('token');
  localStorage.removeItem('user');
  router.push('/login');
};
</script>

<style scoped>
.navbar {
  background-color: #1e3a8a;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 24px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}
.logo {
  font-weight: bold;
  font-size: 20px;
  cursor: pointer;
}
.nav-links {
  display: flex;
  gap: 20px;
  list-style: none;
}
.nav-links li a {
  color: white;
  text-decoration: none;
  cursor: pointer;
  transition: 0.2s;
}
.nav-links li a:hover {
  text-decoration: underline;
}
.logout {
  background-color: #ef4444;
  padding: 6px 12px;
  border-radius: 6px;
}
.logout:hover {
  background-color: #b91c1c;
}
</style>

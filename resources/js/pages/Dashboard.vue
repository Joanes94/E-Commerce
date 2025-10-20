<template>
  <div>

    <Navbar /> <!-- ✅ Ajout ici -->
    
    <div class="header">
      
      <h2>👋 Bienvenue sur ton tableau de bord, {{ user.firstname || 'Client' }}</h2>
      <button @click="logout" class="logout">🚪 Déconnexion</button>
    </div>

    <h3 class="section-title">🛍️ Articles disponibles</h3>

    <div v-if="loading" class="loading">Chargement des produits...</div>

    <div v-else class="products-grid">
      <div v-for="p in products" :key="p.id" class="product-card">
        <img :src="getImageUrl(p.image_url)" alt="Image produit" />
        <h4>{{ p.name }}</h4>
        <p>{{ p.description }}</p>
        <p class="price">{{ p.price }} FCFA</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const products = ref([]);
const user = ref({});
const loading = ref(true);

const getImageUrl = (url) => {
  if (!url) return 'https://via.placeholder.com/200x150?text=Image';
  if (url.startsWith('http')) return url;
  return `http://127.0.0.1:8000/${url}`;
};

const fetchProducts = async () => {
  try {
    const response = await axios.get('/products');
    products.value = response.data;
  } catch (error) {
    alert('Erreur lors du chargement des produits.');
  } finally {
    loading.value = false;
  }
};

const getUser = async () => {
  try {
    // Dans un vrai projet, tu pourrais avoir une route /api/me
    // Pour l’instant, on récupère juste le nom depuis le localStorage
    const userData = JSON.parse(localStorage.getItem('user') || '{}');
    user.value = userData;
  } catch {
    user.value = {};
  }
};

const logout = () => {
  localStorage.removeItem('token');
  localStorage.removeItem('user');
  router.push('/login');
};

onMounted(() => {
  getUser();
  fetchProducts();
});
</script>

<style scoped>
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.logout {
  background-color: #ef4444;
  color: white;
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
}
.logout:hover {
  background-color: #b91c1c;
}
.section-title {
  font-size: 20px;
  margin-bottom: 15px;
}
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
}
.product-card {
  background: white;
  padding: 15px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  text-align: center;
}
.product-card img {
  width: 100%;
  border-radius: 8px;
}
.price {
  color: #2563eb;
  font-weight: bold;
  margin-top: 8px;
}
.loading {
  text-align: center;
  color: gray;
}
</style>

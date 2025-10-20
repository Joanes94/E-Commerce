<template>
  <div>
    <h2>🛒 Passer une commande</h2>

    <div v-if="loading" class="loading">Chargement des produits...</div>

    <div v-else class="products-grid">
      <div v-for="p in products" :key="p.id" class="product-card">
        <img :src="p.image_url && p.image_url.trim() !== '' ? p.image_url : 'https://via.placeholder.com/200'" />
        <h4>{{ p.name }}</h4>
        <p>{{ p.price }} FCFA</p>
        <button @click="addToCart(p)">Ajouter</button>
      </div>
    </div>

    <div class="cart" v-if="cart.length">
      <h3>🧺 Panier</h3>
      <ul>
        <li v-for="item in cart" :key="item.id">
          {{ item.name }} (x{{ item.quantity }}) — {{ item.price * item.quantity }} FCFA
        </li>
      </ul>
      <p><b>Total :</b> {{ total }} FCFA</p>
      <button @click="submitOrder" class="order-btn">✅ Passer commande</button>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios';
import { ref, onMounted, computed } from 'vue';

const products = ref([]);
const cart = ref([]);
const loading = ref(true);

const fetchProducts = async () => {
  try {
    const res = await axios.get('/products');
    products.value = res.data;
  } finally {
    loading.value = false;
  }
};

const addToCart = (p) => {
  const existing = cart.value.find((item) => item.id === p.id);
  if (existing) existing.quantity++;
  else cart.value.push({ ...p, quantity: 1 });
};

const total = computed(() => cart.value.reduce((acc, item) => acc + item.price * item.quantity, 0));

const submitOrder = async () => {
  const payload = {
    items: cart.value.map((c) => ({
      product_id: c.id,
      quantity: c.quantity,
      price: c.price,
    })),
    total: total.value,
  };

  try {
    await axios.post('/orders', payload);
    alert('✅ Commande envoyée avec succès !');
    cart.value = [];
  } catch (e) {
    alert('❌ Erreur : commande non envoyée.');
  }
};

onMounted(fetchProducts);
</script>

<style scoped>
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
}
.product-card {
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 10px;
  background: white;
  text-align: center;
}
.product-card img {
  width: 100%;
  border-radius: 8px;
}
.order-btn {
  background-color: #10b981;
  color: white;
  padding: 10px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
</style>

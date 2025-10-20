<template>
  <div>
    <div class="header">
      <h2>🧾 Mes commandes</h2>
      <button @click="$router.push('/dashboard')" class="back-btn">⬅ Retour</button>
    </div>

    <div v-if="loading" class="loading">Chargement des commandes...</div>

    <div v-else>
      <div v-if="orders.length === 0" class="empty">Aucune commande trouvée 😕</div>

      <div v-for="order in orders" :key="order.id" class="order-card">
        <h3>Commande #{{ order.id }}</h3>
        <p><b>Total :</b> {{ order.total }} FCFA</p>
        <p><b>Statut :</b> {{ order.status }}</p>
        <p><b>Paiement :</b> {{ order.payment_status || 'unpaid' }}</p>

        <button v-if="order.payment_status !== 'paid'" @click="goToPayment(order.id)" class="pay-btn">
          💳 Payer maintenant
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios';
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const orders = ref([]);
const loading = ref(true);

const fetchOrders = async () => {
  try {
    const response = await axios.get('/my-orders');
    orders.value = response.data;
  } catch (error) {
    alert('Erreur de chargement des commandes');
  } finally {
    loading.value = false;
  }
};

const goToPayment = (id) => {
  router.push(`/payment/${id}`);
};

onMounted(fetchOrders);
</script>

<style scoped>
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.order-card {
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 12px;
  margin-top: 10px;
  background: #fff;
}
.pay-btn {
  background-color: #2563eb;
  color: white;
  padding: 8px 14px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.back-btn {
  background-color: #e5e7eb;
  border: none;
  border-radius: 6px;
  padding: 8px 14px;
  cursor: pointer;
}
.loading,
.empty {
  text-align: center;
  margin-top: 30px;
  color: gray;
}
</style>

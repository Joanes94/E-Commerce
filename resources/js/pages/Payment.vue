<template>
  <div class="payment-container">
    <h2>💳 Paiement de la commande #{{ id }}</h2>
    <p>Montant à payer : <b>{{ total }} FCFA</b></p>
    <button @click="payOrder">Confirmer le paiement</button>
    <button class="back" @click="$router.push('/orders')">⬅ Retour</button>
  </div>
</template>

<script setup>
import axios from 'axios';
import { useRoute, useRouter } from 'vue-router';
import { ref, onMounted } from 'vue';

const route = useRoute();
const router = useRouter();
const id = route.params.id;
const total = ref(0);

onMounted(async () => {
  try {
    const res = await axios.get(`/orders/${id}`);
    total.value = res.data.order.total;
  } catch {
    alert('Erreur : commande introuvable.');
    router.push('/orders');
  }
});

const payOrder = async () => {
  try {
    await axios.put(`/orders/${id}/pay`);
    alert('✅ Paiement simulé avec succès !');
    router.push('/orders');
  } catch {
    alert('❌ Échec du paiement.');
  }
};
</script>

<style scoped>
.payment-container {
  text-align: center;
  margin-top: 50px;
}
button {
  padding: 10px 20px;
  margin: 10px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
}
button:first-of-type {
  background: #16a34a;
  color: white;
}
.back {
  background: #e5e7eb;
}
</style>

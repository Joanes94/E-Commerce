<template>
  <div class="container">
    <h2 class="title">🛍️ Ajouter un produit</h2>

    <form @submit.prevent="addProduct">
      <input v-model="form.name" placeholder="Nom du produit" required />
      <input v-model="form.price" type="number" placeholder="Prix" required />
      <input v-model="form.category" placeholder="Catégorie" required />
      <textarea v-model="form.description" placeholder="Description" required></textarea>

      <div class="file-upload">
        <label>🖼️ Image du produit</label>
        <input type="file" @change="onFileChange" accept="image/*" />
      </div>

      <button type="submit" :disabled="loading">
        {{ loading ? "⏳ Envoi en cours..." : "Ajouter le produit" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { storage } from '../firebase.js';
import { ref as storageRef, uploadBytes, getDownloadURL } from 'firebase/storage';

const form = ref({
  name: '',
  price: '',
  category: '',
  description: '',
  image_url: ''
});

const file = ref(null);
const loading = ref(false);

const onFileChange = (e) => {
  file.value = e.target.files[0];
};

// 🔥 Fonction pour uploader l'image et ajouter le produit
const addProduct = async () => {
  try {
    loading.value = true;

    // Étape 1️⃣ : upload de l’image sur Firebase Storage
    let imageUrl = '';
    if (file.value) {
      const imgRef = storageRef(storage, `products/${Date.now()}_${file.value.name}`);
      await uploadBytes(imgRef, file.value);
      imageUrl = await getDownloadURL(imgRef);
    }

    // Étape 2️⃣ : envoi des infos à l’API Laravel
    const token = localStorage.getItem('token');
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

    const response = await axios.post('/api/products', {
      ...form.value,
      image_url: imageUrl
    });

    alert('✅ Produit ajouté avec succès !');
    console.log('✅ Firestore:', response.data);

    // Réinitialiser le formulaire
    form.value = { name: '', price: '', category: '', description: '', image_url: '' };
    file.value = null;
  } catch (error) {
    console.error(error);
    alert('❌ Erreur : ' + (error.response?.data?.message || error.message));
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.container {
  max-width: 600px;
  margin: 40px auto;
  padding: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
.title {
  text-align: center;
  font-size: 24px;
  margin-bottom: 20px;
}
input,
textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  background-color: #2563eb;
  color: white;
  border: none;
  padding: 12px;
  width: 100%;
  border-radius: 6px;
  cursor: pointer;
}
button:hover {
  background-color: #1d4ed8;
}
.file-upload {
  margin-bottom: 12px;
}
</style>

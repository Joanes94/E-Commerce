<template>
  <div>
    <Navbar />

    <div class="container">
      <h2>👤 Mon profil</h2>

      <form @submit.prevent="updateProfile">
        <label>Nom</label>
        <input v-model="form.firstname" placeholder="Nom" required />

        <label>Prénoms</label>
        <input v-model="form.lastname" placeholder="Prénoms" required />

        <label>Sexe</label>
        <select v-model="form.gender">
          <option value="Homme">Homme</option>
          <option value="Femme">Femme</option>
        </select>

        <label>Email</label>
        <input v-model="form.email" type="email" required />

        <label>Adresse</label>
        <input v-model="form.address" placeholder="Adresse" />

        <label>Téléphone</label>
        <input v-model="form.phone" placeholder="Téléphone" />

        <button type="submit" class="update-btn">💾 Mettre à jour</button>
      </form>

      <hr />

      <div class="delete-section">
        <h3>❌ Supprimer mon compte</h3>
        <p>Attention : cette action est irréversible.</p>
        <button @click="deleteAccount" class="delete-btn">Supprimer le compte</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios';
import Navbar from '../components/Navbar.vue';
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const form = ref({
  firstname: '',
  lastname: '',
  gender: '',
  email: '',
  address: '',
  phone: '',
});

onMounted(() => {
  const userData = JSON.parse(localStorage.getItem('user') || '{}');
  form.value = { ...userData };
});

const updateProfile = async () => {
  try {
    const res = await axios.put('/user/update', form.value);
    alert('✅ Profil mis à jour avec succès !');
    localStorage.setItem('user', JSON.stringify(res.data.user));
  } catch (error) {
    alert('❌ Erreur lors de la mise à jour.');
  }
};

const deleteAccount = async () => {
  if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer votre compte ?')) return;

  try {
    await axios.delete('/user/delete');
    alert('✅ Compte supprimé avec succès.');
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    router.push('/register');
  } catch {
    alert('❌ Erreur : impossible de supprimer le compte.');
  }
};
</script>

<style scoped>
.container {
  max-width: 500px;
  margin: 30px auto;
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
h2 {
  text-align: center;
  margin-bottom: 20px;
}
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
input, select {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ddd;
  margin-top: 5px;
}
.update-btn {
  margin-top: 15px;
  background: #10b981;
  color: white;
  padding: 10px;
  border: none;
  border-radius: 8px;
  width: 100%;
  cursor: pointer;
}
.update-btn:hover {
  background: #059669;
}
.delete-section {
  text-align: center;
  margin-top: 25px;
}
.delete-btn {
  background-color: #ef4444;
  color: white;
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
}
.delete-btn:hover {
  background-color: #b91c1c;
}
</style>

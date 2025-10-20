<template>
  <div>
    <h2 class="title">📝 Inscription</h2>

    <form @submit.prevent="registerUser">
      <input v-model="form.firstname" placeholder="Nom" required />
      <input v-model="form.lastname" placeholder="Prénoms" required />
      <select v-model="form.gender">
        <option value="Homme">Homme</option>
        <option value="Femme">Femme</option>
      </select>
      <input v-model="form.email" placeholder="Email" required />
      <input v-model="form.address" placeholder="Adresse" required />
      <input v-model="form.phone" placeholder="Téléphone" required />
      <input v-model="form.password" type="password" placeholder="Mot de passe" required />

      <button type="submit">Créer mon compte</button>
    </form>

    <p class="mt">
      Déjà inscrit ? 
      <a @click.prevent="$router.push('/login')" href="#">Connecte-toi</a>
    </p>
  </div>
</template>

<script setup>
import axios from 'axios';
import { ref } from 'vue';

const form = ref({
  firstname: '',
  lastname: '',
  gender: 'Homme',
  email: '',
  address: '',
  phone: '',
  password: '',
});

const registerUser = async () => {
  try {
    const response = await axios.post('/register', form.value);
    alert(response.data.message);
  } catch (error) {
    alert('❌ Erreur : ' + (error.response?.data?.message || 'Inscription échouée.'));
  }
};
</script>

<style scoped>
.title {
  text-align: center;
  font-size: 24px;
  margin-bottom: 20px;
}
input, select {
  display: block;
  width: 100%;
  padding: 10px;
  margin: 8px 0;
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
  background-color: #1e40af;
}
.mt {
  text-align: center;
  margin-top: 10px;
}
</style>

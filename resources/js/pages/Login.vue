<template>
  <div>
    <h2 class="title">🔐 Connexion</h2>

    <form @submit.prevent="loginUser">
      <input v-model="form.email" placeholder="Email" required />
      <input v-model="form.password" type="password" placeholder="Mot de passe" required />
      <button type="submit">Se connecter</button>
    </form>

    <p class="mt">
      Pas encore de compte ? 
      <a @click.prevent="$router.push('/register')" href="#">Inscris-toi</a>
    </p>
  </div>
</template>

<script setup>
import axios from 'axios';
import { ref } from 'vue';
import { useRouter } from 'vue-router'; // ✅ Import du routeur

const router = useRouter(); // ✅ Initialisation du routeur

const form = ref({
  email: '',
  password: '',
});

const loginUser = async () => {
  try {
    const response = await axios.post('/login', form.value);
    const token = response.data.token;
    const userData = response.data.user;

    // ✅ Sauvegarde du token et des infos utilisateur
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(userData));
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

    // ✅ Redirection selon le rôle
    if (userData.role === 'admin') {
      alert('✅ Connexion réussie ! Bienvenue Administrateur 👨‍💼');
      router.push('/admin');
    } else {
      alert('✅ Connexion réussie ! Bienvenue sur ton tableau de bord 👋');
      router.push('/dashboard');
    }
  } catch (error) {
    console.error(error);
    alert('❌ Erreur : ' + (error.response?.data?.message || 'Connexion échouée.'));
  }
};
</script>

<style scoped>
.title {
  text-align: center;
  font-size: 24px;
  margin-bottom: 20px;
}
input {
  display: block;
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  background-color: #10b981;
  color: white;
  border: none;
  padding: 12px;
  width: 100%;
  border-radius: 6px;
  cursor: pointer;
}
button:hover {
  background-color: #059669;
}
.mt {
  text-align: center;
  margin-top: 10px;
}
</style>

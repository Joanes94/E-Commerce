<template>
  <div class="text-center">
    <h1 class="text-3xl font-bold text-blue-600 mb-6">🛒 Bienvenue sur E-Commerce</h1>

    <button @click="$router.push('/register')" class="btn">
      📝 Inscription
    </button>

    <button @click="$router.push('/login')" class="btn btn-secondary">
      🔑 Connexion
    </button>
  </div>
</template>

<style scoped>
.text-center {
  text-align: center;
  margin-top: 100px;
}
.btn {
  background-color: #2563eb;
  color: white;
  padding: 12px 20px;
  border: none;
  border-radius: 8px;
  margin: 10px;
  cursor: pointer;
  font-size: 16px;
}
.btn:hover {
  background-color: #1e40af;
}
.btn-secondary {
  background-color: #10b981;
}
.btn-secondary:hover {
  background-color: #059669;
}
</style>

<template>
  <div class="admin-dashboard">
    <!-- 🔹 SIDEBAR -->
    <aside class="sidebar">
      <h2 class="logo">🛒 Admin Panel</h2>
      <ul>
        <li :class="{ active: tab === 'products' }" @click="tab = 'products'">📦 Produits</li>
        <li :class="{ active: tab === 'orders' }" @click="tab = 'orders'">🧾 Commandes</li>
        <li :class="{ active: tab === 'users' }" @click="tab = 'users'">👥 Utilisateurs</li>
      </ul>

      <div class="divider"></div>
      <button class="client-btn" @click="goToClient">👤 Voir comme Client</button>
    </aside>

    <!-- 🔹 CONTENU PRINCIPAL -->
    <main class="content">
      <div class="header">
        <h2>👨‍💼 Tableau de bord Administrateur</h2>
      </div>

      <!-- ========== PRODUITS ========== -->
      <section v-if="tab === 'products'">
        <div class="section-header">
          <h3>🛍️ Gestion des produits</h3>
          <button class="add-btn" @click="showAddModal = true">➕ Ajouter</button>
        </div>

        <div v-if="products.length === 0" class="empty">Aucun produit trouvé</div>
        <div class="products-grid">
          <div v-for="p in products" :key="p.id" class="product-card">
            <img :src="getImageUrl(p.image_url)" alt="Image produit" />
            <h4>{{ p.name }}</h4>
            <p>{{ p.price }} FCFA</p>
            <p class="category">{{ p.category }}</p>
            <div class="actions">
              <button class="edit-btn" @click="startEdit(p)">✏️</button>
              <button class="delete-btn" @click="deleteProduct(p.id)">🗑️</button>
            </div>
          </div>
        </div>
      </section>

      <!-- ========== COMMANDES ========== -->
      <section v-if="tab === 'orders'">
        <h3>📋 Historique des commandes</h3>
        <div v-if="orders.length === 0" class="empty">Aucune commande enregistrée</div>

        <div v-for="order in orders" :key="order.id" class="order-card">
          <p><b>ID :</b> {{ order.id }}</p>
          <p><b>Client :</b> {{ order.user?.firstname }} {{ order.user?.lastname }}</p>
          <p><b>Total :</b> {{ order.total }} FCFA</p>
          <p><b>Statut :</b>
            <select v-model="order.status" @change="updateStatus(order.id, order.status)">
              <option value="pending">En attente</option>
              <option value="confirmed">Confirmée</option>
              <option value="shipped">Expédiée</option>
              <option value="delivered">Livrée</option>
            </select>
          </p>
        </div>
      </section>

      <!-- ========== UTILISATEURS ========== -->
      <section v-if="tab === 'users'">
        <h3>👥 Liste des utilisateurs</h3>
        <div v-if="users.length === 0" class="empty">Aucun utilisateur trouvé</div>
        <table class="users-table" v-else>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Prénoms</th>
              <th>Sexe</th>
              <th>Email</th>
              <th>Adresse</th>
              <th>Téléphone</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="u in users" :key="u.id">
              <td>{{ u.firstname }}</td>
              <td>{{ u.lastname }}</td>
              <td>{{ u.gender }}</td>
              <td>{{ u.email }}</td>
              <td>{{ u.address }}</td>
              <td>{{ u.phone }}</td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>

    <!-- 🔹 MODAL AJOUT PRODUIT -->
    <div v-if="showAddModal" class="modal-overlay">
      <div class="modal">
        <h3>➕ Ajouter un produit</h3>
        <form @submit.prevent="addProduct">
          <input v-model="newProduct.name" placeholder="Nom" required />
          <input v-model="newProduct.price" type="number" placeholder="Prix" required />
          <input v-model="newProduct.category" placeholder="Catégorie" required />
          <textarea v-model="newProduct.description" placeholder="Description"></textarea>
          <input type="file" @change="onFileChange" accept="image/*" />
          <button type="submit">✅ Ajouter</button>
          <button type="button" class="cancel" @click="showAddModal = false">Annuler</button>
        </form>
      </div>
    </div>

    <!-- 🔹 MODAL MODIFIER PRODUIT -->
    <div v-if="editingProduct" class="modal-overlay">
      <div class="modal">
        <h3>✏️ Modifier le produit</h3>
        <input v-model="editingProduct.name" placeholder="Nom" />
        <input v-model="editingProduct.price" type="number" placeholder="Prix" />
        <input v-model="editingProduct.category" placeholder="Catégorie" />
        <textarea v-model="editingProduct.description" placeholder="Description"></textarea>
        <input type="file" @change="onEditFileChange" accept="image/*" />
        <button @click="updateProduct">💾 Sauvegarder</button>
        <button class="cancel" @click="cancelEdit">Annuler</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const tab = ref("products");
const placeholder = "https://via.placeholder.com/200x150?text=Image";
const products = ref([]);
const orders = ref([]);
const users = ref([]);
const showAddModal = ref(false);
const newProduct = ref({});
const editingProduct = ref(null);
const file = ref(null);
const editFile = ref(null);

// === BASE URL (évite /api/api/xxx) ===
axios.defaults.baseURL = "http://127.0.0.1:8000/api";

// === AUTH ===
const token = localStorage.getItem("token");
if (token) axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;

const getImageUrl = (url) => {
  if (!url) return 'https://via.placeholder.com/200x150?text=Image';
  if (url.startsWith('http')) return url;
  return `http://127.0.0.1:8000/${url}`; // 👈 pour gérer les chemins relatifs
};



// === CRUD PRODUITS ===
const onFileChange = (e) => (file.value = e.target.files[0]);
const onEditFileChange = (e) => (editFile.value = e.target.files[0]);
const startEdit = (product) => (editingProduct.value = { ...product });
const cancelEdit = () => (editingProduct.value = null);

const addProduct = async () => {
  const formData = new FormData();
  for (const key in newProduct.value) formData.append(key, newProduct.value[key]);
  if (file.value) formData.append("image", file.value);

  await axios.post("/products", formData, {
    headers: { "Content-Type": "multipart/form-data" },
  });

  showAddModal.value = false;
  fetchProducts();
};

const updateProduct = async () => {
  const formData = new FormData();
  for (const key in editingProduct.value) formData.append(key, editingProduct.value[key]);
  if (editFile.value) formData.append("image", editFile.value);

  await axios.post(`/products/${editingProduct.value.id}?_method=PUT`, formData, {
    headers: { "Content-Type": "multipart/form-data" },
  });

  editingProduct.value = null;
  fetchProducts();
};

const deleteProduct = async (id) => {
  if (confirm("Supprimer ce produit ?")) {
    await axios.delete(`/products/${id}`);
    fetchProducts();
  }
};

const fetchProducts = async () => {
  const res = await axios.get("/products");
  products.value = res.data;
};

// === COMMANDES ===
const fetchOrders = async () => {
  const res = await axios.get("/admin/orders");
  orders.value = res.data;
};

const updateStatus = async (id, status) => {
  await axios.put(`/admin/orders/${id}/status`, { status });
  fetchOrders();
};

// === UTILISATEURS ===
const fetchUsers = async () => {
  const res = await axios.get("/admin/users");
  users.value = res.data;
};

const goToClient = () => router.push("/dashboard");

onMounted(() => {
  fetchProducts();
  fetchOrders();
  fetchUsers();
});
</script>


<style scoped>
.admin-dashboard {
  display: flex;
  min-height: 100vh;
  background: #f3f4f6;
}

/* === SIDEBAR === */
.sidebar {
  width: 230px;
  background: #1f2937;
  color: white;
  display: flex;
  flex-direction: column;
  padding: 20px;
}
.sidebar .logo {
  font-size: 22px;
  margin-bottom: 20px;
}
.sidebar ul {
  list-style: none;
  padding: 0;
}
.sidebar li {
  padding: 10px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 6px;
  transition: 0.3s;
}
.sidebar li:hover,
.sidebar li.active {
  background: #2563eb;
}
.client-btn {
  background: #10b981;
  border: none;
  padding: 10px;
  border-radius: 8px;
  color: white;
  cursor: pointer;
  margin-top: auto;
}
.divider {
  border-top: 1px solid #4b5563;
  margin: 15px 0;
}

/* === MAIN CONTENT === */
.content {
  flex: 1;
  padding: 20px;
}
.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.add-btn {
  background: #2563eb;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
}
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
  gap: 15px;
  margin-top: 20px;
}
.product-card {
  background: white;
  border-radius: 10px;
  padding: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  text-align: center;
}
.product-card img {
  width: 100%;
  height: 150px;
  object-fit: cover;
  border-radius: 8px;
}
.actions {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-top: 10px;
}
.edit-btn {
  background: #3b82f6;
  border: none;
  padding: 6px 10px;
  color: white;
  border-radius: 6px;
  cursor: pointer;
}
.delete-btn {
  background: #dc2626;
  border: none;
  padding: 6px 10px;
  color: white;
  border-radius: 6px;
  cursor: pointer;
}
.order-card {
  background: white;
  border-radius: 8px;
  padding: 12px;
  margin-bottom: 10px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}
.users-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
.users-table th, .users-table td {
  border: 1px solid #ddd;
  padding: 8px;
}
.users-table th {
  background: #2563eb;
  color: white;
}
.modal-overlay {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(0,0,0,0.4);
}
.modal {
  background: white;
  padding: 20px;
  border-radius: 10px;
  width: 400px;
}
.modal input, .modal textarea {
  width: 100%;
  margin-top: 8px;
  padding: 8px;
}
.modal button {
  margin-top: 10px;
  width: 100%;
  padding: 10px;
  border: none;
  color: white;
  border-radius: 6px;
  cursor: pointer;
}
.modal button.cancel {
  background: #9ca3af;
}
.modal button:not(.cancel) {
  background: #2563eb;
}
.empty {
  text-align: center;
  color: gray;
  margin-top: 20px;
}

/* Responsive */
@media (max-width: 768px) {
  .admin-dashboard {
    flex-direction: column;
  }
  .sidebar {
    width: 100%;
    flex-direction: row;
    justify-content: space-around;
  }
}
</style>

import { createRouter, createWebHistory } from 'vue-router';
import Home from '../pages/Home.vue';
import Register from '../pages/Register.vue';
import Login from '../pages/Login.vue';
import Dashboard from '../pages/Dashboard.vue';
import Orders from '../pages/Orders.vue';
import NewOrders from '../pages/NewOrders.vue';
import Payment from '../pages/Payment.vue';
import Profile from '../pages/Profile.vue';
import AdminDashboard from '../pages/AdminDashboard.vue';

const routes = [
  { path: '/', component: Home },
  { path: '/register', component: Register },
  { path: '/login', component: Login },
  { path : '/dashboard', component : Dashboard},
  { path: '/orders', component: Orders },
  { path: '/new-order', component: NewOrders },
  { path: '/payment/:id', component: Payment },
  { path : '/profile', component : Profile},
  { path: '/admin', component: AdminDashboard },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;

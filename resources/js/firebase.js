// Import the functions you need from the SDKs you need
import { initializeApp } from "firebase/app";
import { getAnalytics } from "firebase/analytics";
import { getStorage } from "firebase/storage";
// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

// Your web app's Firebase configuration
// For Firebase JS SDK v7.20.0 and later, measurementId is optional
const firebaseConfig = {
  apiKey: "AIzaSyDhbZBZLgWigXRIUOIZuI4GNLTm6DDShHc",
  authDomain: "e-commerce-bbd5e.firebaseapp.com",
  projectId: "e-commerce-bbd5e",
  storageBucket: "e-commerce-bbd5e.firebasestorage.app",
  messagingSenderId: "392763747735",
  appId: "1:392763747735:web:b613037997a4cbd3d2a8d2",
  measurementId: "G-VJ89BLGZ8W"
};

// 🔥 Initialisation de Firebase
const app = initializeApp(firebaseConfig);

const analytics = getAnalytics(app);

// ✅ Initialisation du Storage
const storage = getStorage(app);

// 🧩 Export du storage
export { storage };

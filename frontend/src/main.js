import { createApp } from 'vue'
import App from './App.vue'
// import "@/assets/style.css";
import { router } from './router/routes';
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import 'bootstrap-icons/font/bootstrap-icons.css'



const app = createApp(App);
app.use(router);
app.mount("#app");

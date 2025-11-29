//import './assets/css/material-dashboard.css'

import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import "./assets/main.css";

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';


const app = createApp(App).use(router).mount('#app')

//app.use(router)

//app.mount('#app')

import './bootstrap';
import { createApp } from 'vue/dist/vue.esm-bundler.js';
import SendMessage from './components/SendMessage.vue';
import ChatMessage from './components/ChatMessage.vue';


const app = createApp({});
app.component('send-message', SendMessage);
app.component('chat-message', ChatMessage);
app.mount('#app');

import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();  
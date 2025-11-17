import './bootstrap';
import { createApp } from 'vue';
import WalletApp from './pages/WalletApp.vue';

const app = createApp(WalletApp);

app.mount('#app');

import { createRouter, createWebHistory } from 'vue-router';
import EnvoiReception from '../views/envoiReception.vue';
import ItineraireVoiture from '../views/ItineraireVoiture.vue';
import Recette from '../views/recette.vue';
import Recherche from '../views/recherche.vue';
import Edition from '../views/Edition.vue';

const routes = [
  { path: '/', name: 'EnvoiReception', component: EnvoiReception },
  { path: '/Itineraire', name: 'Itineraire', component: ItineraireVoiture },
  { path: '/recherche', name: 'Recherche', component: Recherche },
  { path: '/recette', name: 'Recette', component: Recette },
  { path: '/Edition', name: 'Edition', component: Edition }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;
<template>
  <div class="min-h-screen bg-white p-6 text-gray-800">
    <div class="text-center mb-8 border-b pb-4">
      <h2 class="text-2xl font-bold text-blue-950">Module de Recherche Avancée</h2>
      <p class="text-sm text-gray-500 mt-1">Recherchez vos colis par identifiant, désignation ou par plage de dates</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-start">
      
      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
        <h3 class="text-lg font-bold text-blue-950 mb-4 flex items-center gap-2">
          🔍 <span>Recherche par ID ou Désignation</span>
        </h3>
        
        <div class="flex gap-2 mb-6">
          <div class="relative flex-1">
            <input 
              type="text" 
              placeholder="Ex: IDEnvoi ou désignation du colis..." 
              v-model="variable"
              class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-xs"
              @keyup.enter="afficherRecherche"
            >
          </div>
          <button 
            @click="afficherRecherche"
            class="bg-blue-950 hover:bg-blue-900 text-white font-medium px-5 py-3 rounded-xl transition text-sm shadow-sm cursor-pointer whitespace-nowrap"
          >
            Rechercher
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse bg-white rounded-xl overflow-hidden shadow-xs">
            <thead>
              <tr class="bg-blue-950 text-white text-xs uppercase tracking-wider">
                <th class="p-3">ID Envoi</th>
                <th class="p-3">Colis</th>
                <th class="p-3">Envoyeur</th>
                <th class="p-3">Date Envoi</th>
                <th class="p-3">Récepteur</th>
                <th class="p-3">Contact</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
              <tr v-for="listeEnvoi in Envoi" :key="listeEnvoi.idenvoi" class="hover:bg-gray-50 transition">
                <td class="p-3 font-semibold text-blue-950 font-mono">{{ listeEnvoi.idenvoi }}</td>
                <td class="p-3 text-gray-700 font-medium">{{ listeEnvoi.colis }}</td>
                <td class="p-3 text-gray-600">{{ listeEnvoi.nomEnvoyeur }}</td>
                <td class="p-3 text-gray-500 font-mono text-xs">{{ listeEnvoi.dateEnvoi }}</td>
                <td class="p-3 text-gray-600">{{ listeEnvoi.nomRecepteur }}</td>
                <td class="p-3 text-gray-500 font-mono text-xs">{{ listeEnvoi.contactRecepteur }}</td>
              </tr>
              <tr v-if="Envoi.length === 0">
                <td colspan="6" class="p-4 text-center text-gray-400 italic">Aucun colis trouvé pour cette recherche.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
        <h3 class="text-lg font-bold text-blue-950 mb-4 flex items-center gap-2">
          📅 <span>Recherche par Intervalle de Dates</span>
        </h3>
        
        <div class="flex flex-col sm:flex-row gap-3 mb-6 items-end">
          <div class="w-full sm:flex-1">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Date de début</label>
            <VueDatePicker v-model="date1" :enable-time-picker="false" placeholder="Sélectionner le début" />
          </div>
          <div class="w-full sm:flex-1">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Date de fin</label>
            <VueDatePicker v-model="date2" :enable-time-picker="false" placeholder="Sélectionner la fin" />
          </div>
          <button 
            @click="RechercherDate"
            class="w-full sm:w-auto bg-blue-950 hover:bg-blue-900 text-white font-medium px-5 py-2.5 rounded-xl transition text-sm shadow-sm cursor-pointer h-[42px]"
          >
            Filtrer
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse bg-white rounded-xl overflow-hidden shadow-xs">
            <thead>
              <tr class="bg-blue-950 text-white text-xs uppercase tracking-wider">
                <th class="p-3">ID Envoi</th>
                <th class="p-3">Colis</th>
                <th class="p-3">Envoyeur</th>
                <th class="p-3">Date Envoi</th>
                <th class="p-3">Récepteur</th>
                <th class="p-3">Contact</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
              <tr v-for="listeEnvoi in Envoi2" :key="listeEnvoi.idenvoi" class="hover:bg-gray-50 transition">
                <td class="p-3 font-semibold text-blue-950 font-mono">{{ listeEnvoi.idenvoi }}</td>
                <td class="p-3 text-gray-700 font-medium">{{ listeEnvoi.colis }}</td>
                <td class="p-3 text-gray-600">{{ listeEnvoi.nomEnvoyeur }}</td>
                <td class="p-3 text-gray-500 font-mono text-xs">{{ listeEnvoi.dateEnvoi }}</td>
                <td class="p-3 text-gray-600">{{ listeEnvoi.nomRecepteur }}</td>
                <td class="p-3 text-gray-500 font-mono text-xs">{{ listeEnvoi.contactRecepteur }}</td>
              </tr>
              <tr v-if="Envoi2.length === 0">
                <td colspan="6" class="p-4 text-center text-gray-400 italic">Aucun colis trouvé sur cette période.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
import { VueDatePicker } from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'; // S'assure que le style de base du datepicker se charge bien
import axios from 'axios';

export default {
    components: {
        VueDatePicker
    },
    data() {
        return {
            idenvoi: '',
            date: '',
            variable: '',
            date1: null,
            date2: null,
            idReception: '',
            idvoit: '',
            colis: '',
            nomEnvoyeur: '',
            emailEnvoyeur: '',
            dateEnvoi: '',
            dateReception: '',
            fraisEnvoi: '',
            nomRecepteur: '',
            contactRecepteur: '',
            message: '',
            Envoi: [],
            Envoi2: [],
            Reception: [],
        }
    },
    methods: {
        afficherRecherche() {
            if (!this.variable.trim()) return;

            axios.get("http://localhost/back-php/Rechercher.php", {
                params: { variable: this.variable }
            }).then((response) => {
                this.Envoi = Array.isArray(response.data) ? response.data : [];
            }).catch((error) => {
                this.Envoi = [];
                this.gererErreur(error);
            });
        },
        RechercherDate() {
            axios.get("http://localhost/back-php/RechercherDate.php", {
                params: { date1: this.date1, date2: this.date2 }
            }).then((response) => {
                this.Envoi2 = Array.isArray(response.data) ? response.data : [];
            }).catch((error) => {
                this.Envoi2 = [];
                this.gererErreur(error);
            });
        },
        gererErreur(error) {
            if (error.response) {
                console.log(error.response.data);
                this.message = error.response.data.message || "Erreur Serveur";
                alert(this.message);
            } else {
                console.log(error.message);
                this.message = "Erreur réseau : " + error.message;
                alert(this.message);
            }
        }
    }
}
</script>

<style scoped>
/* Alignement global et harmonisation avec le style de l'application */
</style>
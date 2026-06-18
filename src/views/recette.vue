<template>
  <div class="min-h-screen bg-white p-6 text-gray-800">
    <div class="text-center mb-8 border-b pb-4">
      <h2 class="text-2xl font-bold text-blue-950">Suivi des Recettes Financières</h2>
      <p class="text-sm text-gray-500 mt-1">Vue d'ensemble des gains générés par les transports et trajets</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Recette Totale</p>
          <h3 class="text-3xl font-mono font-bold text-blue-950 mt-1">{{ calculerRecetteTotale() }} Ar</h3>
        </div>
        <div class="p-3 bg-blue-950 text-white rounded-xl text-xl font-bold">
          $
        </div>
      </div>

      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Véhicules Actifs</p>
          <h3 class="text-3xl font-bold text-blue-950 mt-1">{{ recettes.length }}</h3>
        </div>
        <div class="p-3 bg-blue-950 text-white rounded-xl text-sm font-bold">
          🚗
        </div>
      </div>

      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Frais Moyen</p>
          <h3 class="text-3xl font-mono font-bold text-blue-950 mt-1">{{ calculerFraisMoyen() }} Ar</h3>
        </div>
        <div class="p-3 bg-blue-950 text-white rounded-xl text-sm font-bold">
          📊
        </div>
      </div>
    </div>

    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
        <h3 class="text-xl font-bold text-blue-950">Détails des recettes par transport</h3>
        <span class="text-xs bg-blue-950 text-white px-3 py-1 rounded-full font-medium">Données synchronisées</span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse bg-white rounded-xl overflow-hidden shadow-sm">
          <thead>
            <tr class="bg-blue-950 text-white text-sm uppercase tracking-wider">
              <th class="p-4">ID Voiture</th>
              <th class="p-4">Désignation Véhicule</th>
              <th class="p-4">Code Itinéraire</th>
              <th class="p-4 text-right">Frais perçus (Recette)</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 text-sm">
            <tr v-for="recette in recettes" :key="recette.idvoit" class="hover:bg-gray-50 transition">
              <td class="p-4 font-semibold text-blue-950">{{ recette.idvoit }}</td>
              <td class="p-4 text-gray-600">{{ recette.Design }}</td>
              <td class="p-4">
                <span class="bg-gray-100 text-blue-950 px-2 py-1 rounded text-xs font-bold font-mono border border-gray-200">
                  {{ recette.codeit }}
                </span>
              </td>
              <td class="p-4 text-right font-mono font-bold text-blue-950">
                {{ formatArgent(recette.frais) }} Ar
              </td>
            </tr>
            <tr v-if="recettes.length === 0">
              <td colspan="4" class="p-6 text-center text-gray-400 italic bg-white">
                Aucune donnée reçue ou serveur PHP injoignable.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      recettes: [], // Reçoit directement les données du serveur
      message: ''
    };
  },
  mounted() {
    this.recupererRecettes();
  },
  methods: {
    recupererRecettes() {
      // Appel strict vers ton script PHP "afficherVoiture.php"
      axios.get("http://localhost/back-php/afficherVoiture.php")
        .then((response) => {
          // Si le back répond bien, on vérifie que c'est un tableau avant d'assigner
          this.recettes = Array.isArray(response.data) ? response.data : [];
        })
        .catch((error) => {
          console.error("Erreur réseau ou serveur : ", error);
          this.recettes = []; // On force le tableau vide pour éviter les erreurs d'affichage
        });
    },
    calculerRecetteTotale() {
      if (!this.recettes || this.recettes.length === 0) return "0";
      
      let total = 0;
      this.recettes.forEach(r => {
        total += Number(r.frais || 0);
      });
      return this.formatArgent(total);
    },
    calculerFraisMoyen() {
      if (!this.recettes || this.recettes.length === 0) return "0";
      
      let total = 0;
      this.recettes.forEach(r => {
        total += Number(r.frais || 0);
      });
      return this.formatArgent(Math.round(total / this.recettes.length));
    },
    formatArgent(valeur) {
      return new Intl.NumberFormat('fr-FR').format(valeur);
    }
  }
};
</script>
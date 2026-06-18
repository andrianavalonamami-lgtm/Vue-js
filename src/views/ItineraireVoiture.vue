<template>
  <div class="min-h-screen bg-white p-6 text-gray-800">
    <div class="text-center mb-8 border-b pb-4">
      <h2 class="text-2xl font-bold text-blue-950">Gestion des Itinéraires & Transports</h2>
      <p class="text-sm text-gray-500 mt-1">Configurez les trajets et affectez les véhicules disponibles</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
      
      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
        <h3 class="text-lg font-bold text-blue-950 mb-4 flex items-center justify-between">
          <span>🗺️ Table ITINERAIRE</span>
          <span class="text-xs bg-blue-950 text-white px-2 py-1 rounded-full font-mono">{{ itineraires.length }} éléments</span>
        </h3>

        <div class="overflow-x-auto mb-6">
          <table class="w-full text-left border-collapse bg-white rounded-xl overflow-hidden shadow-xs">
            <thead>
              <tr class="bg-blue-950 text-white text-xs uppercase tracking-wider">
                <th class="p-3">Code</th>
                <th class="p-3">Départ</th>
                <th class="p-3">Arrivée</th>
                <th class="p-3 text-center">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
              <tr v-for="itineraire in itineraires" :key="itineraire.codeit" class="hover:bg-gray-50 transition">
                <td class="p-3 font-bold text-blue-950 font-mono">{{ itineraire.codeit }}</td>
                <td class="p-3 text-gray-700">{{ itineraire.villedep }}</td>
                <td class="p-3 text-gray-700">{{ itineraire.villearr }}</td>
                <td class="p-3 text-center space-x-1 whitespace-nowrap">
                  <button 
                    @click="ValeurModifier(itineraire.codeit, itineraire.villedep, itineraire.villearr)"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                  >
                    Edit
                  </button>
                  <button 
                    @click="supprimerItineraire(itineraire.codeit)"
                    class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="itineraires.length === 0">
                <td colspan="4" class="p-4 text-center text-gray-400 italic">Aucun itinéraire enregistré.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-2xs">
          <h4 class="text-sm font-bold text-blue-950 uppercase tracking-wider mb-3">Nouveau Itinéraire</h4>
          <div class="space-y-3">
            <div>
              <input type="text" placeholder="Code Itinéraire" v-model="codeit" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
            </div>
            <div>
              <input type="text" placeholder="Ville de départ" v-model="villedep" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
            </div>
            <div>
              <input type="text" placeholder="Ville d'arrivée" v-model="villearr" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
            </div>
            <button @click="insererItineraire" class="w-full bg-blue-950 hover:bg-blue-900 text-white font-medium py-2 rounded-xl transition text-sm cursor-pointer shadow-sm">
              Ajouter l'Itinéraire
            </button>
          </div>
        </div>
      </div>

      <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-sm">
        <h3 class="text-lg font-bold text-blue-950 mb-4 flex items-center justify-between">
          <span>🚗 Page VOITURE</span>
          <span class="text-xs bg-blue-950 text-white px-2 py-1 rounded-full font-mono">{{ voitures.length }} éléments</span>
        </h3>

        <div class="overflow-x-auto mb-6">
          <table class="w-full text-left border-collapse bg-white rounded-xl overflow-hidden shadow-xs">
            <thead>
              <tr class="bg-blue-950 text-white text-xs uppercase tracking-wider">
                <th class="p-3">ID Voiture</th>
                <th class="p-3">Désignation</th>
                <th class="p-3">Frais</th>
                <th class="p-3">Itinéraire</th>
                <th class="p-3 text-center">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
              <tr v-for="voiture in voitures" :key="voiture.idvoit" class="hover:bg-gray-50 transition">
                <td class="p-3 font-bold text-blue-950 font-mono">{{ voiture.idvoit }}</td>
                <td class="p-3 text-gray-700 font-medium">{{ voiture.Design }}</td>
                <td class="p-3 font-mono font-semibold text-gray-900">{{ voiture.fraisVoiture }} Ar</td>
                <td class="p-3">
                  <span class="bg-gray-100 text-blue-950 px-2 py-0.5 rounded text-xs font-bold border border-gray-200 font-mono">
                    {{ voiture.codeit }}
                  </span>
                </td>
                <td class="p-3 text-center space-x-1 whitespace-nowrap">
                  <button 
                    @click="ValeurVoiture(voiture.idvoit, voiture.Design, voiture.fraisVoiture, voiture.codeit)"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                  >
                    Edit
                  </button>
                  <button 
                    @click="SupprimerVoiture(voiture.idvoit)"
                    class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="voitures.length === 0">
                <td colspan="5" class="p-4 text-center text-gray-400 italic">Aucun véhicule enregistré.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-2xs">
          <h4 class="text-sm font-bold text-blue-950 uppercase tracking-wider mb-3">Nouvelle Voiture</h4>
          <div class="space-y-3">
            <div>
              <input type="text" placeholder="Identifiant Voiture" v-model="idvoit" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
            </div>
            <div>
              <input type="text" placeholder="Design" v-model="Design" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
            </div>
            <div>
              <input type="text" placeholder="Frais" v-model="fraisVoiture" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Code Itineraire</label>
              <select v-model="codeitVoiture" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white shadow-2xs">
                <option value="" disabled selected>-- Choisir un itinéraire --</option>
                <option v-for="itineraire in itineraires" :key="itineraire.codeit" :value="itineraire.codeit">
                  {{ itineraire.codeit }}
                </option>
              </select>
            </div>
            <button @click="insererVoiture" class="w-full bg-blue-950 hover:bg-blue-900 text-white font-medium py-2 rounded-xl transition text-sm cursor-pointer shadow-sm">
              Ajouter la voiture
            </button>
          </div>
        </div>
      </div>

    </div>

    <div v-if="afficher" class="fixed inset-0 bg-blue-950/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
      <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xl max-w-md w-full">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
          <h3 class="text-lg font-bold text-blue-950">Formulaires de Modification Itineraire</h3>
          <button @click="afficher = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Code Itinéraire</label>
            <p class="w-full bg-gray-100 border border-gray-200 text-blue-950 font-bold font-mono rounded-xl p-2.5 text-sm">{{ codeitModifier }}</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Ville de Depart</label>
            <input type="text" v-model="villedepModifier" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white">
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Ville Arriver</label>
            <input type="text" v-model="villearrModifier" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white">
          </div>
          <div class="flex gap-2 pt-2">
            <button @click="afficher = false" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 rounded-xl transition text-sm cursor-pointer">Annuler</button>
            <button @click="modifierItineraire" class="flex-1 bg-blue-950 hover:bg-blue-900 text-white font-medium py-2 rounded-xl transition text-sm cursor-pointer shadow-sm">Modifier</button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="afficher2" class="fixed inset-0 bg-blue-950/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
      <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xl max-w-md w-full">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
          <h3 class="text-lg font-bold text-blue-950">Formulaires de modification Voiture</h3>
          <button @click="afficher2 = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Identifiant Voiture</label>
            <input type="text" v-model="idvoitModifier" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white">
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Design</label>
            <input type="text" v-model="DesignModifier" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white">
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Frais</label>
            <input type="text" v-model="fraisVoitureModifier" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white">
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Code Itineraire</label>
            <select v-model="codeitVoitureModifier" class="w-full border border-gray-300 rounded-xl p-2.5 text-sm focus:outline-none focus:border-blue-950 bg-white">
              <option v-for="itineraire in itineraires" :key="itineraire.codeit" :value="itineraire.codeit">
                {{ itineraire.codeit }}
              </option>
            </select>
          </div>
          <div class="flex gap-2 pt-2">
            <button @click="afficher2 = false" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 rounded-xl transition text-sm cursor-pointer">Annuler</button>
            <button @click="modifierVoiture" class="flex-1 bg-blue-950 hover:bg-blue-900 text-white font-medium py-2 rounded-xl transition text-sm cursor-pointer shadow-sm">Modifier</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      codeit: '',
      villearr: '',
      villedep: '',
      idvoit: '',
      Design: '',
      fraisVoiture: '',
      codeitVoiture: '',
      itineraires: [],
      voitures: [],
      afficher: false,
      afficher2: false,
      message: '',
      idvoitModifier: '',
      ancienIdvoit: '',
      DesignModifier: '',
      fraisVoitureModifier: '',
      codeitModifier: '',
      villedepModifier: '',
      villearrModifier: '',
      codeitVoitureModifier: ''
    };
  },
  mounted() {
    this.chargerDonnerItineraire();
    this.chargerDonnerVoiture();
  },
  methods: {
    chargerDonnerItineraire() {
      axios.get("http://localhost/back-php/afficher.php")
        .then((response) => {
          this.itineraires = Array.isArray(response.data) ? response.data : [];
        })
        .catch((error) => {
          this.itineraires = [];
          this.gererErreur(error);
        });
    },
    chargerDonnerVoiture() {
      axios.get("http://localhost/back-php/afficherVoiture.php")
        .then((response) => {
          this.voitures = Array.isArray(response.data) ? response.data : [];
        })
        .catch((error) => {
          this.voitures = [];
          this.gererErreur(error);
        });
    },
    insererItineraire() {
      if (!this.codeit.trim()) return;
      axios.post("http://localhost/back-php/insertItineraire.php", {
        codeit: this.codeit,
        villedep: this.villedep,
        villearr: this.villearr
      }).then((response) => {
        this.message = response.data.message;
        this.codeit = ''; this.villedep = ''; this.villearr = '';
        this.chargerDonnerItineraire();
      }).catch((error) => this.gererErreur(error));
    },
    supprimerItineraire(id) {
      if (!confirm("Voulez-vous vraiment supprimer cet itinéraire ?")) return;
      axios.post("http://localhost/back-php/supprimerItineraire.php", {
        codeit: id
      }).then((response) => {
        this.message = response.data.message;
        this.chargerDonnerItineraire();
      }).catch((error) => this.gererErreur(error));
    },
    ValeurModifier(id, villed, villea) {
      this.codeit = id;
      this.codeitModifier = id;
      this.villedepModifier = villed;
      this.villearrModifier = villea;
      this.afficher = true;
    },
    modifierItineraire() {
      axios.post("http://localhost/back-php/ModifierItineraire.php", {
        oldcodeit: this.codeit,
        newcodeit: this.codeitModifier,
        villedep: this.villedepModifier,
        villearr: this.villearrModifier
      }).then((response) => {
        this.message = response.data.message;
        this.afficher = false;
        this.chargerDonnerItineraire();
      }).catch((error) => this.gererErreur(error));
    },
    insererVoiture() {
      if (!this.idvoit.trim()) return;
      axios.post("http://localhost/back-php/insererVoiture.php", {
        idvoit: this.idvoit,
        Design: this.Design,
        fraisVoiture: this.fraisVoiture,
        codeitVoiture: this.codeitVoiture
      }).then((response) => {
        this.message = response.data.message;
        this.idvoit = ''; this.Design = ''; this.fraisVoiture = ''; this.codeitVoiture = '';
        this.chargerDonnerVoiture();
      }).catch((error) => this.gererErreur(error));
    },
    SupprimerVoiture(id) {
      if (!confirm("Voulez-vous vraiment supprimer ce véhicule ?")) return;
      axios.post("http://localhost/back-php/SupprimerVoiture.php", {
        idvoit: id
      }).then((response) => {
        this.message = response.data.message;
        this.chargerDonnerVoiture();
      }).catch((error) => this.gererErreur(error));
    },
    ValeurVoiture(id, Design, Frais, codeit) {
      this.ancienIdvoit = id;
      this.idvoitModifier = id;
      this.DesignModifier = Design;
      this.fraisVoitureModifier = Frais;
      this.codeitVoitureModifier = codeit;
      this.afficher2 = true;
    },
    modifierVoiture() {
      axios.post("http://localhost/back-php/ModifierVoiture.php", {
        oldidvoit: this.ancienIdvoit,
        newidvoit: this.idvoitModifier,
        Design: this.DesignModifier,
        fraisVoiture: this.fraisVoitureModifier,
        codeit: this.codeitVoitureModifier
      }).then((response) => {
        this.message = response.data.message;
        this.afficher2 = false;
        this.chargerDonnerVoiture();
      }).catch((error) => this.gererErreur(error));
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
};
</script>
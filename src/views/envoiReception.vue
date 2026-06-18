<template>
    <div class="min-h-screen bg-gray-50 p-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <span class="text-xl">📦</span>
                    <h2 class="text-sm font-semibold text-blue-950 uppercase tracking-widest">Table Envoi</h2>
                </div>

                <div class="overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-blue-950 text-blue-200 text-xs uppercase tracking-wider">
                                <th class="px-4 py-3 font-medium">ID</th>
                                <th class="px-4 py-3 font-medium">Voiture</th>
                                <th class="px-4 py-3 font-medium">Colis</th>
                                <th class="px-4 py-3 font-medium">Envoyeur</th>
                                <th class="px-4 py-3 font-medium hidden xl:table-cell">Email</th>
                                <th class="px-4 py-3 font-medium whitespace-nowrap">Date</th>
                                <th class="px-4 py-3 font-medium">Frais</th>
                                <th class="px-4 py-3 font-medium">Récepteur</th>
                                <th class="px-4 py-3 font-medium hidden xl:table-cell">Contact</th>
                                <th class="px-4 py-3 font-medium text-center" colspan="3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            <tr v-for="listeEnvoi in Envoi" :key="listeEnvoi.idenvoi"
                                class="hover:bg-blue-50 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs font-semibold bg-blue-50 text-blue-800 px-2 py-0.5 rounded-md">{{ listeEnvoi.idenvoi }}</span>
                                </td>
                                <td class="px-4 py-3 font-mono text-gray-500 text-xs">{{ listeEnvoi.idvoit }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-green-50 text-green-800 text-xs px-2 py-0.5 rounded-full font-medium">{{ listeEnvoi.colis }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 font-medium">{{ listeEnvoi.nomEnvoyeur }}</td>
                                <td class="px-4 py-3 text-gray-400 font-mono text-xs hidden xl:table-cell">{{ listeEnvoi.emailEnvoyeur }}</td>
                                <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ listeEnvoi.dateEnvoi }}</td>
                                <td class="px-4 py-3 font-semibold text-green-700">{{ listeEnvoi.fraisEnvoi }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ listeEnvoi.nomRecepteur }}</td>
                                <td class="px-4 py-3 font-mono text-gray-500 text-xs hidden xl:table-cell">{{ listeEnvoi.contactRecepteur }}</td>
                                <td class="px-2 py-3 text-center">
                                    <button
                                        class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                                        @click="ValeurModifier(listeEnvoi.idenvoi, listeEnvoi.idvoit, listeEnvoi.colis, listeEnvoi.nomEnvoyeur, listeEnvoi.emailEnvoyeur, listeEnvoi.dateEnvoi, listeEnvoi.fraisEnvoi, listeEnvoi.nomRecepteur, listeEnvoi.contactRecepteur)">
                                        ✏️ Éditer
                                    </button>
                                </td>
                                <td class="px-2 py-3 text-center">
                                    <button
                                        class="inline-flex items-center gap-1 bg-red-50 text-red-800 hover:bg-red-100 text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                                        @click="supprimerEnvoi(listeEnvoi.idenvoi)">
                                        🗑 Suppr.
                                    </button>
                                </td>
                                <td class="px-2 py-3 text-center">
                                    <button
                                        class="inline-flex items-center gap-1 bg-blue-50 text-blue-800 hover:bg-blue-100 text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                                        @click="GenererRecu(listeEnvoi.idenvoi)">
                                        🧾 Reçu
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-gray-50 border-t border-gray-200 px-6 py-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Formulaire de saisie — Envoi</p>
                    <form method="POST" action="insererEnvoi.php" class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Voiture</label>
                            <select v-model="idvoit"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 bg-white text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition">
                                <option v-for="voiture in voitures" :key="voiture.idvoit" :value="voiture.idvoit">
                                    {{ voiture.idvoit }} — {{ voiture.Design }}
                                </option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Colis</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Description" v-model="colis">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Frais d'envoi</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="ex: 10 000 Ar" v-model="fraisEnvoi">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nom envoyeur</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Nom complet" v-model="nomEnvoyeur">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Email envoyeur</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="email@exemple.mg" v-model="emailEnvoyeur">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Date d'envoi</label>
                            <VueDatePicker v-model="dateEnvoi" :min-date="new Date()" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nom récepteur</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Nom complet" v-model="nomRecepteur">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Contact récepteur</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="03X XX XXX XX" v-model="contactRecepteur">
                            </div>
                        </div>
                        <input type="button"
                            class="w-full mt-1 bg-blue-950 hover:bg-blue-900 text-blue-100 font-medium py-2.5 rounded-lg transition text-sm cursor-pointer tracking-wide"
                            @click="insererEnvoi" value="Insérer l'envoi">
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <span class="text-xl"></span>
                    <h2 class="text-sm font-semibold text-blue-950 uppercase tracking-widest">Réception</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-blue-950 text-blue-200 text-xs uppercase tracking-wider">
                                <th class="px-4 py-3 font-medium">ID Réception</th>
                                <th class="px-4 py-3 font-medium">ID Envoi</th>
                                <th class="px-4 py-3 font-medium whitespace-nowrap">Date réception</th>
                                <th class="px-4 py-3 font-medium text-center" colspan="2">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            <tr v-for="liste in Reception" :key="liste.idReception"
                                class="hover:bg-blue-50 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs font-semibold bg-blue-50 text-blue-800 px-2 py-0.5 rounded-md">{{ liste.idReception }}</span>
                                </td>
                                <td class="px-4 py-3 font-mono text-gray-500 text-xs">{{ liste.idenvoi }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap text-xs">{{ liste.dateReception }}</td>
                                <td class="px-2 py-3 text-center">
                                    <input type="button"
                                        class="bg-emerald-50 text-emerald-800 hover:bg-emerald-100 text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                                        @click="valeurReception(liste.idReception, liste.idenvoi, liste.dateReception)"
                                        value="✏️ Éditer" />
                                </td>
                                <td class="px-2 py-3 text-center">
                                    <input type="button"
                                        class="bg-red-50 text-red-800 hover:bg-red-100 text-xs font-medium px-2.5 py-1 rounded-md transition cursor-pointer"
                                        @click="SupprimerReception(liste.idReception)" value="🗑 Suppr." />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-gray-50 border-t border-gray-200 px-6 py-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Formulaire de saisie — Réception</p>
                    <form method="POST" action="insererReception.php" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Identifiant envoi</label>
                            <select v-model="idenvoi"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 bg-white text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition">
                                <option v-for="listeEnvoi in Envoi" :key="listeEnvoi.idenvoi" :value="listeEnvoi.idenvoi">
                                    {{ listeEnvoi.idenvoi }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Date de réception</label>
                            <VueDatePicker v-model="dateReception" :min-date="new Date()" />
                        </div>
                        <input type="button"
                            class="w-full bg-blue-950 hover:bg-blue-900 text-blue-100 font-medium py-2.5 rounded-lg transition text-sm cursor-pointer tracking-wide"
                            @click="insererReception" value="Insérer la réception">
                    </form>
                </div>
            </div>
        </div>

        <div class="fixed inset-0 bg-blue-950/40 backdrop-blur-sm flex items-center justify-center p-4 z-50"
            v-if="Afficher">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✏️</span>
                        <h2 class="text-sm font-semibold text-blue-950 uppercase tracking-wider">Modification — Envoi</h2>
                    </div>
                    <button @click="Afficher = false"
                        class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 w-7 h-7 rounded-full flex items-center justify-center text-lg leading-none cursor-pointer transition">×</button>
                </div>
                <div class="px-6 py-5">
                    <form method="POST" action="insererEnvoi.php" class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Voiture</label>
                            <select v-model="idvoit"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 bg-white text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition">
                                <option v-for="voiture in voitures" :key="voiture.idvoit" :value="voiture.idvoit">
                                    {{ voiture.idvoit }} — {{ voiture.Design }}
                                </option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Colis</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Colis" v-model="colisModifier">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Frais d'envoi</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Frais" v-model="fraisEnvoiModifier">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nom envoyeur</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Nom" v-model="nomEnvoyeurModifier">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Email" v-model="emailEnvoyeurModifier">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Date d'envoi</label>
                            <VueDatePicker v-model="dateEnvoiModifier" text-input />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Récepteur</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Récepteur" v-model="nomRecepteurModifier">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Contact</label>
                                <input type="text"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition"
                                    placeholder="Contact" v-model="contactRecepteurModifier">
                            </div>
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button type="button" @click="Afficher = false"
                                class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium py-2.5 rounded-lg transition text-sm cursor-pointer">
                                Fermer
                            </button>
                            <input type="button"
                                class="flex-1 bg-blue-950 hover:bg-blue-900 text-blue-100 font-medium py-2.5 rounded-lg transition text-sm cursor-pointer"
                                @click="modifierEnvoi" value="Enregistrer">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="fixed inset-0 bg-blue-950/40 backdrop-blur-sm flex items-center justify-center p-4 z-50"
            v-if="Afficher2">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xl max-w-md w-full">
                <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✏️</span>
                        <h2 class="text-sm font-semibold text-blue-950 uppercase tracking-wider">Modification — Réception</h2>
                    </div>
                    <button @click="Afficher2 = false"
                        class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 w-7 h-7 rounded-full flex items-center justify-center text-lg leading-none cursor-pointer transition">×</button>
                </div>
                <div class="px-6 py-5">
                    <form method="POST" action="insererReception.php" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Identifiant envoi</label>
                            <select v-model="idenvoiModifier"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 bg-white text-sm focus:outline-none focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition">
                                <option v-for="listeEnvoi in Envoi" :key="listeEnvoi.idenvoi" :value="listeEnvoi.idenvoi">
                                    {{ listeEnvoi.idenvoi }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Date de réception</label>
                            <VueDatePicker v-model="dateReceptionModifier" text-input />
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button type="button" @click="Afficher2 = false"
                                class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium py-2.5 rounded-lg transition text-sm cursor-pointer">
                                Fermer
                            </button>
                            <input type="button"
                                class="flex-1 bg-blue-950 hover:bg-blue-900 text-blue-100 font-medium py-2.5 rounded-lg transition text-sm cursor-pointer"
                                @click="modifierReception" value="Enregistrer">
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { VueDatePicker } from '@vuepic/vue-datepicker';
import axios from 'axios';

export default {
    data() {
        return {
            idenvoi: '',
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
            Reception: [],
            voitures: [],
            donne:[],
            Afficher: false,
            Afficher2: false
        }
    },
    mounted() {
        this.chargerDonnerEnvoi();
        this.chargerDonnerReception();
        this.chargerDonnerVoiture();
    },
    methods: {
        chargerDonnerVoiture() {
            axios.get("http://localhost/back-php/afficherVoiture.php", {}).
                then((response) => {
                    this.voitures = response.data;
                })
                .catch((error) => {
                    this.afficherErreur(error);
                });
        },
        chargerDonnerEnvoi() {
            axios.get("http://localhost/back-php/afficherEnvoi.php", {}).
                then((response) => {
                    this.Envoi = response.data;
                })
                .catch((error) => {
                    this.afficherErreur(error);
                });
        },
        chargerDonnerReception() {
            axios.get("http://localhost/back-php/afficherReception.php", {}).
                then((response) => {
                    this.Reception = response.data;
                })
                .catch((error) => {
                    this.afficherErreur(error);
                });
        },
        insererEnvoi() {
            axios.post("http://localhost/back-php/insererEnvoi.php", {
                idenvoi: this.idenvoi,
                idvoit: this.idvoit,
                colis: this.colis,
                nomEnvoyeur: this.nomEnvoyeur,
                emailEnvoyeur: this.emailEnvoyeur,
                dateEnvoi: this.dateEnvoi,
                fraisEnvoi: this.fraisEnvoi,
                nomRecepteur: this.nomRecepteur,
                contact: this.contactRecepteur
            }).then((response) => {
                this.message = response.data.message;
                this.chargerDonnerEnvoi();
            }).catch((error) => {
                this.afficherErreur(error);
            })
        },
        supprimerEnvoi(id) {
            axios.post("http://localhost/back-php/supprimerEnvoi.php", {
                idenvoi: id
            }).then((response) => {
                this.message = response.data.message;
                this.chargerDonnerEnvoi();
            }).catch((error) => {
                this.afficherErreur(error);
            })
        },
        ValeurModifier(idenvoi, idvoit, colis, nomEnvoyeur, emailEnvoyeur, dateEnvoi, fraisEnvoi, nomRecepteur, contactRecepteur) {
            this.Afficher = !this.Afficher;
            this.idenvoi = idenvoi;
            this.idenvoiModifier = idenvoi;
            this.idvoit = idvoit;
            this.colisModifier = colis;
            this.nomEnvoyeurModifier = nomEnvoyeur;
            this.emailEnvoyeurModifier = emailEnvoyeur;
            this.dateEnvoiModifier = dateEnvoi;
            this.fraisEnvoiModifier = fraisEnvoi;
            this.nomRecepteurModifier = nomRecepteur;
            this.contactRecepteurModifier = contactRecepteur;
        },
        modifierEnvoi() {
            this.Afficher = !this.Afficher;
            axios.post("http://localhost/back-php/modifierEnvoi.php", {
                oldidenvoi: this.idenvoi,
                newidenvoi: this.idenvoiModifier,
                idvoit: this.idvoit,
                colis: this.colisModifier,
                nomEnvoyeur: this.nomEnvoyeurModifier,
                emailEnvoyeur: this.emailEnvoyeurModifier,
                dateEnvoi: this.dateEnvoiModifier,
                fraisEnvoi: this.fraisEnvoiModifier,
                nomRecepteur: this.nomRecepteurModifier,
                contactRecepteur: this.contactRecepteurModifier
            }).then((response) => {
                this.message = response.data;
                this.chargerDonnerEnvoi();
            }).catch((error) => {
                this.afficherErreur(error);
            });
        },
        insererReception() {
            axios.post("http://localhost/back-php/insererReception.php", {
                idReception: this.idReception,
                idenvoi: this.idenvoi,
                dateReception: this.dateReception
            }).then((response) => {
                this.message = response.data.message;
                this.chargerDonnerReception();
            }).catch((error) => {
                this.afficherErreur(error);
            });
        },
        SupprimerReception(id) {
            axios.post("http://localhost/back-php/supprimerReception.php", {
                idReception: id
            }).then((response) => {
                this.message = response.data.message;
                this.chargerDonnerReception();
            }).catch((error) => {
                this.afficherErreur(error);
            })
        },
        valeurReception(idReception, idEnvoi, dateReception) {
            this.Afficher2 = !this.Afficher2;
            this.idReception = idReception;
            this.idReceptionModifier = idReception;
            this.idenvoiModifier = idEnvoi;
            this.dateReceptionModifier = dateReception;
        },
        modifierReception() {
            this.Afficher2 = !this.Afficher2;
            axios.post("http://localhost/back-php/ModifierReception.php", {
                oldidRecept: this.idReception,
                newidRecept: this.idReceptionModifier,
                idenvoi: this.idenvoiModifier,
                dateReception: this.dateReceptionModifier
            }).then((response) => {
                this.message = response.data.message;
                this.chargerDonnerReception();
            }).catch((error) => {
                this.afficherErreur(error);
            });
        },
        GenererRecu(id){
            axios.get("http://localhost/back-php/RecupererDonner.php",{
                params:{idenvoi:id}
            }).then((response)=>{
                this.donne =response.data;
            }).catch((error) => {
                this.afficherErreur(error);
            });
        },
        afficherErreur(error) {
            if (error.response) {
                console.log(error.response.data);
                this.message = error.response.data.message || "Erreur Serveur ";
                alert(this.message);
            }
            else {
                console.log(error.message);
                this.message = "Erreur réseau : " + error.message;
                alert(this.message);
            }
        }
    } 
}
</script>

<style></style>
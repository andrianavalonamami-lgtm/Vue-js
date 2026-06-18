<template>
    <h1>Formulaires de saisie</h1><br>
    <form method="POST" action="insertItineraire.php">
        Code Itineraire <input type="text" class="border m-2" placeholder="Code Itineraire" v-model="codeit"><br>
        Ville de Depart <input type="text" class="border m-2" placeholder="Ville de depart" v-model="villedep"><br>
        Ville Arriver <input typie="text" class="border m-2" placeholder="Ville Arriver" v-model="villearr"><br>
        <input type="button" class=" bg-blue-950" @click="modifierItineraire()" value="inserer">
    </form>
</template>
<script>
import axios from 'axios';
export default {
    data() {
        return {
            codeit:'',
            villearr: '',
            villedep: ''
        };
    },
    methods: {
        modifierItineraire() {
            axios.post("http://localhost/back-php/ModifierItineraire.php", {
                codeit: this.codeit,
                villedep: this.villedep,
                villearr: this.villearr
            }).then((response) => {
                this.message = response.data.message;

            }).catch((error) => {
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
            });
        }

    }
}
</script>
<style></style>
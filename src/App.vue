<template>
  <div class="min-h-screen bg-gray-50 flex flex-col font-sans">
    
    <header class="bg-blue-950 text-white shadow-md sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
        
        <div class="flex items-center gap-3">
          <span class="text-2xl">📦</span>
          <div>
            <h1 class="text-lg font-bold tracking-wide uppercase">Gestion de Colis</h1>
            <p class="text-xs text-gray-400">Système de Suivi & Transports</p>
          </div>
        </div>

        <nav class="flex flex-wrap items-center justify-center gap-2">
          
          <router-link 
            to="/" 
            class="px-4 py-2 rounded-xl text-sm font-medium transition duration-200 hover:bg-white/10 text-white no-underline"
            active-class="bg-white text-blue-950 shadow-sm hover:bg-white"
            exact>
            Envoi / Réception
          </router-link>

          <router-link 
            to="/Itineraire" 
            class="px-4 py-2 rounded-xl text-sm font-medium transition duration-200 hover:bg-white/10 text-white no-underline"
            active-class="bg-white text-blue-950 shadow-sm hover:bg-white">
            Itinéraire / Voiture
          </router-link>

          <router-link 
            to="/recherche" 
            class="px-4 py-2 rounded-xl text-sm font-medium transition duration-200 hover:bg-white/10 text-white no-underline"
            active-class="bg-white text-blue-950 shadow-sm hover:bg-white">
            Recherche
          </router-link>

          <router-link 
            to="/recette" 
            class="px-4 py-2 rounded-xl text-sm font-medium transition duration-200 hover:bg-white/10 text-white no-underline"
            active-class="bg-white text-blue-950 shadow-sm hover:bg-white">
            Recette
          </router-link>

        </nav>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 md:p-6 bg-white shadow-sm my-4 md:my-6 rounded-2xl">
      <router-view></router-view>
    </main>

  </div>
</template>

<script setup>
// Configuration standard pour Vue 3
</script>

<style scoped>
/* Suppression des animations css qui bloquaient le routeur */
</style>
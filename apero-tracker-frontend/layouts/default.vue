<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors">
    <nav class="bg-white dark:bg-gray-800 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex justify-between items-center">
          <NuxtLink to="/" class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
              🍻 Apéro Tracker
            </h1>
          </NuxtLink>

          <div class="flex items-center gap-4">
            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-2">
              <NuxtLink
                to="/"
                class="px-4 py-2 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                active-class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400"
              >
                Vote
              </NuxtLink>
              <NuxtLink
                to="/suggest"
                class="px-4 py-2 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                active-class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400"
              >
                Suggest
              </NuxtLink>
              <NuxtLink
                to="/history"
                class="px-4 py-2 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                active-class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400"
              >
                History
              </NuxtLink>
            </div>

            <!-- Mobile Menu Button -->
            <button
              @click="mobileMenuOpen = !mobileMenuOpen"
              class="md:hidden p-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
              aria-label="Toggle menu"
            >
              <span class="text-2xl" v-if="!mobileMenuOpen">☰</span>
              <span class="text-2xl" v-else>✕</span>
            </button>

            <ColorModeToggle />
          </div>
        </div>

        <!-- Mobile Menu -->
        <div
          v-if="mobileMenuOpen"
          class="md:hidden mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 space-y-2"
        >
          <NuxtLink
            to="/"
            @click="mobileMenuOpen = false"
            class="block px-4 py-3 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            active-class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400"
          >
            🗳️ Vote
          </NuxtLink>
          <NuxtLink
            to="/suggest"
            @click="mobileMenuOpen = false"
            class="block px-4 py-3 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            active-class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400"
          >
            💡 Suggest
          </NuxtLink>
          <NuxtLink
            to="/history"
            @click="mobileMenuOpen = false"
            class="block px-4 py-3 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            active-class="bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400"
          >
            🏆 History
          </NuxtLink>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <slot />
    </main>

    <footer class="mt-16 py-8 border-t border-gray-200 dark:border-gray-700">
      <div
        class="max-w-7xl mx-auto px-4 text-center text-gray-600 dark:text-gray-400"
      >
        <p class="text-sm">
          Made with ❤️ (and probably too much coffee)
        </p>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
const mobileMenuOpen = ref(false);
</script>

<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors">
    <!-- Skip Link for Keyboard Users -->
    <a
      href="#main-content"
      class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-primary-600 focus:text-white focus:rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
    >
      Skip to main content
    </a>

    <nav
      class="bg-white dark:bg-gray-800 shadow-sm"
      role="navigation"
      aria-label="Main navigation"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex justify-between items-center">
          <NuxtLink to="/" class="flex items-center gap-3" aria-label="Apéro Tracker - Home">
            <span class="text-2xl font-bold text-gray-900 dark:text-white">
              🍻 Apéro Tracker
            </span>
          </NuxtLink>

          <div class="flex items-center gap-4">
            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-2" role="menubar">
              <NuxtLink
                to="/"
                class="px-4 py-2 rounded-lg font-medium text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                active-class="bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400"
                role="menuitem"
              >
                Vote
              </NuxtLink>
              <NuxtLink
                to="/suggest"
                class="px-4 py-2 rounded-lg font-medium text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                active-class="bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400"
                role="menuitem"
              >
                Suggest
              </NuxtLink>
              <NuxtLink
                to="/history"
                class="px-4 py-2 rounded-lg font-medium text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                active-class="bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400"
                role="menuitem"
              >
                History
              </NuxtLink>
            </div>

            <!-- Mobile Menu Button -->
            <button
              @click="mobileMenuOpen = !mobileMenuOpen"
              class="md:hidden p-2 rounded-lg text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800"
              :aria-label="mobileMenuOpen ? 'Close menu' : 'Open menu'"
              :aria-expanded="mobileMenuOpen"
              aria-controls="mobile-menu"
            >
              <span class="text-2xl" v-if="!mobileMenuOpen" aria-hidden="true">☰</span>
              <span class="text-2xl" v-else aria-hidden="true">✕</span>
            </button>

            <ColorModeToggle />
          </div>
        </div>

        <!-- Mobile Menu -->
        <div
          v-if="mobileMenuOpen"
          id="mobile-menu"
          class="md:hidden mt-4 pt-4 border-t border-gray-200 dark:border-gray-600 space-y-2"
          role="menu"
        >
          <NuxtLink
            to="/"
            @click="mobileMenuOpen = false"
            class="block px-4 py-3 rounded-lg font-medium text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800"
            active-class="bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400"
            role="menuitem"
          >
            <span aria-hidden="true">🗳️</span> Vote
          </NuxtLink>
          <NuxtLink
            to="/suggest"
            @click="mobileMenuOpen = false"
            class="block px-4 py-3 rounded-lg font-medium text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800"
            active-class="bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400"
            role="menuitem"
          >
            <span aria-hidden="true">💡</span> Suggest
          </NuxtLink>
          <NuxtLink
            to="/history"
            @click="mobileMenuOpen = false"
            class="block px-4 py-3 rounded-lg font-medium text-gray-700 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800"
            active-class="bg-primary-100 dark:bg-gray-700 text-primary-600 dark:text-primary-400"
            role="menuitem"
          >
            <span aria-hidden="true">🏆</span> History
          </NuxtLink>
        </div>
      </div>
    </nav>

    <main id="main-content" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" role="main">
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

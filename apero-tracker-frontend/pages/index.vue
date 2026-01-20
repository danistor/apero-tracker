<template>
  <div>
    <!-- Header -->
    <div class="text-center mb-12">
      <h1
        v-motion
        :initial="{ opacity: 0, y: -20 }"
        :visible="{ opacity: 1, y: 0 }"
        class="text-5xl font-extrabold text-gray-900 dark:text-white mb-4"
      >
        What's on Tap for Friday? 🍻
      </h1>
      <p class="text-xl text-gray-600 dark:text-gray-400">
        Democracy in action. Vote for your favorite apéro!
      </p>
    </div>

    <!-- Category Filter -->
    <CategoryFilter v-model="selectedCategory" />

    <!-- Loading State -->
    <div
      v-if="pending"
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
      aria-busy="true"
      aria-label="Loading suggestions"
    >
      <div
        v-for="n in 6"
        :key="n"
        class="bg-white dark:bg-gray-800 rounded-xl p-6 animate-pulse"
        role="status"
        aria-label="Loading"
      >
        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mb-4"></div>
        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded mb-2"></div>
        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-5/6"></div>
        <span class="sr-only">Loading suggestion...</span>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-12" role="alert" aria-live="assertive">
      <p class="text-2xl text-gray-600 dark:text-gray-400 mb-4">
        <span aria-hidden="true">🤦</span> Oops! The tubes are clogged.
      </p>
      <p class="text-gray-500 mb-4">{{ error.message }}</p>
      <button
        @click="refresh()"
        class="px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
      >
        Try Again
      </button>
    </div>

    <!-- Apero Grid -->
    <section
      v-else-if="filteredAperos.length > 0"
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
      aria-label="Apéro suggestions"
    >
      <AperoCard
        v-for="apero in filteredAperos"
        :key="apero.id"
        :suggestion="apero"
        @voted="handleVote(apero.id)"
      />
    </section>

    <!-- Empty State -->
    <div v-else class="text-center py-20" role="status">
      <p class="text-4xl mb-4" aria-hidden="true">🌵</p>
      <p class="text-2xl text-gray-600 dark:text-gray-400 mb-2">
        No suggestions yet
      </p>
      <p class="text-gray-500">Be the hero. Suggest something!</p>
      <NuxtLink
        to="/suggest"
        class="inline-block mt-4 px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
      >
        Add a suggestion
      </NuxtLink>
    </div>

    <!-- Stats Section -->
    <section
      v-if="aperos && aperos.length > 0"
      class="mt-16 p-8 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-gray-800 dark:to-gray-700 rounded-2xl"
      aria-labelledby="stats-heading"
    >
      <h2 id="stats-heading" class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
        <span aria-hidden="true">📊</span> This Week's Stats
      </h2>
      <dl class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="text-center">
          <dt class="text-gray-600 dark:text-gray-400 order-2">Total Votes</dt>
          <dd class="text-4xl font-bold text-primary-600 order-1">{{ totalVotes }}</dd>
        </div>
        <div class="text-center">
          <dt class="text-gray-600 dark:text-gray-400 order-2">Top Category</dt>
          <dd class="text-4xl font-bold text-secondary-600 order-1">{{ topCategory }}</dd>
        </div>
        <div class="text-center">
          <dt class="text-gray-600 dark:text-gray-400 order-2">Active Ideas</dt>
          <dd class="text-4xl font-bold text-green-600 order-1">{{ filteredAperos.length }}</dd>
        </div>
      </dl>
    </section>
  </div>
</template>

<script setup lang="ts">
const { getAllAperos, voteForApero } = useAperos();

const selectedCategory = ref('all');
const {
  data: aperos,
  pending,
  error,
  refresh,
} = await useAsyncData('aperos', () => getAllAperos());

const filteredAperos = computed(() => {
  if (!aperos.value) return [];
  if (selectedCategory.value === 'all') return aperos.value;
  return aperos.value.filter((a) => a.category.value === selectedCategory.value);
});

const totalVotes = computed(() => {
  if (!aperos.value) return 0;
  return aperos.value.reduce((sum, a) => sum + a.votes, 0);
});

const topCategory = computed(() => {
  if (!aperos.value || aperos.value.length === 0) return 'N/A';
  const categories = aperos.value.reduce((acc, a) => {
    const cat = a.category.label;
    acc[cat] = (acc[cat] || 0) + 1;
    return acc;
  }, {} as Record<string, number>);
  return Object.keys(categories).reduce((a, b) =>
    categories[a] > categories[b] ? a : b
  );
});

const handleVote = async (id: string) => {
  try {
    // Optimistic update
    const apero = aperos.value?.find((a) => a.id === id);
    if (apero) {
      apero.votes++;
    }

    // Call voting API
    await voteForApero(id);

    // Refresh data to ensure consistency
    await refresh();
  } catch (error) {
    console.error('Vote error:', error);
    // Revert optimistic update on error
    await refresh();
  }
};

useHead({
  title: 'Apéro Tracker - Vote for Friday!',
  meta: [
    {
      name: 'description',
      content: 'Vote for your favorite Friday apéro idea',
    },
  ],
});
</script>

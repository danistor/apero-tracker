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
        Hall of Fame 🏆
      </h1>
      <p class="text-xl text-gray-600 dark:text-gray-400">
        The legendary apéros that won our hearts (and votes)
      </p>
    </div>

    <!-- Loading State -->
    <div
      v-if="pending"
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
      aria-busy="true"
      aria-label="Loading winners"
    >
      <div
        v-for="n in 6"
        :key="n"
        class="bg-white dark:bg-gray-800 rounded-xl p-6 animate-pulse"
        role="status"
      >
        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mb-4"></div>
        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded mb-2"></div>
        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-5/6"></div>
        <span class="sr-only">Loading winner...</span>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-12" role="alert" aria-live="assertive">
      <p class="text-2xl text-gray-600 dark:text-gray-400 mb-4">
        <span aria-hidden="true">🤦</span> Oops! The history books are closed.
      </p>
      <p class="text-gray-500 mb-4">{{ error.message }}</p>
      <button
        @click="refresh()"
        class="px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
      >
        Try Again
      </button>
    </div>

    <!-- Winners Grid -->
    <div
      v-else-if="winners && winners.length > 0"
      class="space-y-12"
    >
      <!-- Stats Banner -->
      <section
        class="p-8 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20 rounded-2xl border-2 border-yellow-400 dark:border-yellow-600"
        aria-labelledby="stats-heading"
      >
        <h2 id="stats-heading" class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
          <span aria-hidden="true">📊</span>
          <span>By the Numbers</span>
        </h2>
        <dl class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div class="text-center">
            <dt class="text-gray-600 dark:text-gray-400 order-2">Total Winners</dt>
            <dd class="text-4xl font-bold text-yellow-600 dark:text-yellow-400 order-1">
              {{ winners.length }}
            </dd>
          </div>
          <div class="text-center">
            <dt class="text-gray-600 dark:text-gray-400 order-2">Combined Votes</dt>
            <dd class="text-4xl font-bold text-orange-600 dark:text-orange-400 order-1">
              {{ totalWinnerVotes }}
            </dd>
          </div>
          <div class="text-center">
            <dt class="text-gray-600 dark:text-gray-400 order-2">Top Category</dt>
            <dd class="text-4xl font-bold text-red-600 dark:text-red-400 order-1">
              {{ topWinnerCategory }}
            </dd>
          </div>
          <div class="text-center">
            <dt class="text-gray-600 dark:text-gray-400 order-2">Highest Votes</dt>
            <dd class="text-4xl font-bold text-purple-600 dark:text-purple-400 order-1">
              {{ mostPopularWinner?.votes || 0 }}
            </dd>
          </div>
        </dl>
      </section>

      <!-- Winners by Date -->
      <section
        v-for="(group, date) in winnersByDate"
        :key="date"
        class="space-y-4"
        :aria-label="`Winners from ${formatDate(date)}`"
      >
        <div class="flex items-center gap-4">
          <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
            {{ formatDate(date) }}
          </h3>
          <div class="flex-1 h-px bg-gray-200 dark:bg-gray-700" aria-hidden="true"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <WinnerCard
            v-for="winner in group"
            :key="winner.id"
            :winner="winner"
          />
        </div>
      </section>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-20" role="status">
      <p class="text-6xl mb-4" aria-hidden="true">🏆</p>
      <p class="text-2xl text-gray-600 dark:text-gray-400 mb-2">
        No Winners Yet
      </p>
      <p class="text-gray-500 mb-6">
        The hall of fame awaits its first champion!
      </p>
      <NuxtLink
        to="/"
        class="inline-block px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
      >
        Vote Now
      </NuxtLink>
    </div>
  </div>
</template>

<script setup lang="ts">
const { getWinners } = useAperos();

const {
  data: winners,
  pending,
  error,
  refresh,
} = await useAsyncData('winners', () => getWinners());

const winnersByDate = computed(() => {
  if (!winners.value) return {};

  // Group winners by date (newest first)
  const grouped = winners.value.reduce((acc, winner) => {
    const date = winner.date;
    if (!acc[date]) {
      acc[date] = [];
    }
    acc[date].push(winner);
    return acc;
  }, {} as Record<string, typeof winners.value>);

  // Sort dates descending and sort winners within each date by votes
  return Object.keys(grouped)
    .sort((a, b) => new Date(b).getTime() - new Date(a).getTime())
    .reduce((acc, date) => {
      acc[date] = grouped[date].sort((a, b) => b.votes - a.votes);
      return acc;
    }, {} as Record<string, typeof winners.value>);
});

const totalWinnerVotes = computed(() => {
  if (!winners.value) return 0;
  return winners.value.reduce((sum, w) => sum + w.votes, 0);
});

const topWinnerCategory = computed(() => {
  if (!winners.value || winners.value.length === 0) return 'N/A';

  const categories = winners.value.reduce((acc, w) => {
    const cat = w.category.label;
    acc[cat] = (acc[cat] || 0) + 1;
    return acc;
  }, {} as Record<string, number>);

  return Object.keys(categories).reduce((a, b) =>
    categories[a] > categories[b] ? a : b
  );
});

const mostPopularWinner = computed(() => {
  if (!winners.value || winners.value.length === 0) return null;
  return winners.value.reduce((max, w) => (w.votes > max.votes ? w : max));
});

const formatDate = (dateString: string): string => {
  const date = new Date(dateString);
  const options: Intl.DateTimeFormatOptions = {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  };
  return date.toLocaleDateString('en-US', options);
};

useHead({
  title: 'History - Apéro Tracker',
  meta: [
    {
      name: 'description',
      content: 'Past winners of the Friday apéro voting',
    },
  ],
});
</script>

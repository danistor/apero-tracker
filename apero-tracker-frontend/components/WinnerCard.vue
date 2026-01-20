<template>
  <article
    v-motion
    :initial="{ opacity: 0, scale: 0.9 }"
    :visible="{ opacity: 1, scale: 1 }"
    class="relative bg-gradient-to-br from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-yellow-400 dark:border-yellow-600"
    role="article"
    :aria-label="`Winner: ${winner.title} with ${winner.votes} votes`"
  >
    <!-- Winner Badge -->
    <div
      class="absolute top-4 right-4 bg-yellow-400 dark:bg-yellow-500 text-yellow-900 px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1 shadow-lg"
      aria-hidden="true"
    >
      <span>🏆</span>
      <span>Winner</span>
    </div>

    <!-- Card Content -->
    <div class="p-6">
      <!-- Category Badge -->
      <div class="flex items-center gap-2 mb-3">
        <span class="text-2xl">{{ categoryEmoji }}</span>
        <span
          class="text-xs font-semibold px-3 py-1 rounded-full bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300"
        >
          {{ winner.category.label }}
        </span>
      </div>

      <!-- Title -->
      <h3
        class="text-2xl font-bold text-gray-900 dark:text-white mb-3 leading-tight"
      >
        {{ winner.title }}
      </h3>

      <!-- Description -->
      <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
        {{ winner.description }}
      </p>

      <!-- Fun Fact -->
      <div
        v-if="winner.fun_fact"
        class="p-3 bg-white/80 dark:bg-gray-800/80 rounded-lg mb-4 border border-yellow-200 dark:border-yellow-800"
      >
        <p class="text-sm text-gray-700 dark:text-gray-300 flex items-start gap-2">
          <span class="text-lg flex-shrink-0">💡</span>
          <span>{{ winner.fun_fact }}</span>
        </p>
      </div>

      <!-- Footer  -->
      <div class="flex items-center justify-between pt-4 border-t border-yellow-200 dark:border-yellow-800">
        <!-- Suggested By -->
        <div class="flex items-center gap-2">
          <span class="text-sm text-gray-500 dark:text-gray-400">by</span>
          <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
            {{ winner.suggested_by }}
          </span>
        </div>

        <!-- Votes -->
        <div
          class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-yellow-400 to-orange-400 dark:from-yellow-600 dark:to-orange-600 rounded-full"
        >
          <span class="text-lg">🔥</span>
          <span class="font-bold text-yellow-900 dark:text-white">
            {{ winner.votes }}
          </span>
        </div>
      </div>
    </div>

    <!-- Decorative Element -->
    <div
      class="absolute -bottom-2 -right-2 text-8xl opacity-10 pointer-events-none"
      aria-hidden="true"
    >
      🏆
    </div>
  </article>
</template>

<script setup lang="ts">
import type { AperoSuggestion } from '~/composables/useAperos';

const props = defineProps<{
  winner: AperoSuggestion;
}>();

const categoryEmoji = computed(() => {
  const emojiMap: Record<string, string> = {
    drinks: '🍷',
    snacks: '🧀',
    theme: '🎭',
    combo: '🍾',
  };
  return emojiMap[props.winner.category.value] || '🍻';
});
</script>

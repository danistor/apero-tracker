<template>
  <article
    v-motion
    :initial="{ opacity: 0, y: 20 }"
    :visible="{ opacity: 1, y: 0 }"
    class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group"
    role="article"
    :aria-label="suggestion.title"
  >
    <!-- Category Badge -->
    <div class="p-4 pb-0">
      <span
        class="inline-block px-3 py-1 rounded-full text-xs font-semibold"
        :class="categoryColor(suggestion.category.value)"
      >
        {{ categoryEmoji(suggestion.category.value) }} {{ suggestion.category.label }}
      </span>
    </div>

    <!-- Content -->
    <div class="p-6">
      <h3
        class="text-xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 transition-colors"
      >
        {{ suggestion.title }}
      </h3>

      <p class="text-gray-600 dark:text-gray-300 mb-4">
        {{ suggestion.description }}
      </p>

      <!-- Fun Fact (if exists) -->
      <div
        v-if="suggestion.fun_fact"
        class="mb-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border-l-4 border-yellow-400"
      >
        <p class="text-sm text-gray-700 dark:text-gray-300">
          💡 <strong>Fun Fact:</strong> {{ suggestion.fun_fact }}
        </p>
      </div>

      <!-- Footer -->
      <div class="flex items-center justify-between">
        <div class="text-sm text-gray-500 dark:text-gray-400">
          Suggested by <strong>{{ suggestion.suggested_by }}</strong>
        </div>

        <VoteButton
          :votes="suggestion.votes"
          :suggestion-id="suggestion.id"
          @voted="handleVote"
        />
      </div>
    </div>
  </article>
</template>

<script setup lang="ts">
import type { AperoSuggestion } from '~/composables/useAperos';

const props = defineProps<{
  suggestion: AperoSuggestion;
}>();

const emit = defineEmits<{
  voted: [id: string];
}>();

const categoryColor = (category: string) => {
  const colors: Record<string, string> = {
    drinks: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    snacks: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    theme: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
    combo: 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200',
  };
  return colors[category] || colors.drinks;
};

const categoryEmoji = (category: string) => {
  const emojis: Record<string, string> = {
    drinks: '🍷',
    snacks: '🧀',
    theme: '🎭',
    combo: '🍾',
  };
  return emojis[category] || '🍻';
};

const handleVote = () => {
  emit('voted', props.suggestion.id);
};
</script>

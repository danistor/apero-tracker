<template>
  <div
    class="flex flex-wrap gap-3 mb-8"
    role="radiogroup"
    aria-label="Filter suggestions by category"
  >
    <button
      v-for="cat in categories"
      :key="cat.value"
      @click="selectCategory(cat.value)"
      :class="[
        'px-6 py-3 rounded-full font-medium transition-all duration-300 transform focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2',
        activeCategory === cat.value
          ? 'bg-gradient-to-r from-primary-500 to-secondary-500 text-white scale-105 shadow-lg'
          : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:scale-105 hover:shadow-md',
      ]"
      role="radio"
      :aria-checked="activeCategory === cat.value"
      :aria-label="`Filter by ${cat.label}`"
    >
      <span class="flex items-center gap-2">
        <span class="text-xl" aria-hidden="true">{{ cat.emoji }}</span>
        <span>{{ cat.label }}</span>
      </span>
    </button>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{
  modelValue: string;
}>();

const emit = defineEmits<{
  'update:modelValue': [value: string];
}>();

const activeCategory = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
});

const categories = [
  { value: 'all', label: 'All', emoji: '🍻' },
  { value: 'drinks', label: 'Drinks', emoji: '🍷' },
  { value: 'snacks', label: 'Snacks', emoji: '🧀' },
  { value: 'theme', label: 'Themes', emoji: '🎭' },
  { value: 'combo', label: 'Full Experience', emoji: '🍾' },
];

const selectCategory = (category: string) => {
  activeCategory.value = category;
};
</script>

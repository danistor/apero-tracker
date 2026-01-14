<template>
  <button
    @click="handleVote"
    :disabled="isVoting"
    class="relative px-6 py-3 rounded-lg font-semibold text-white bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 transition-all duration-300 transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
    :aria-label="`Vote for this suggestion. Current votes: ${votes}`"
  >
    <span class="flex items-center gap-2">
      <span class="text-lg" v-if="!isVoting">🔥</span>
      <span v-else class="animate-spin">⏳</span>
      <span class="font-bold" :key="votes">{{ votes }}</span>
    </span>
  </button>
</template>

<script setup lang="ts">
import confetti from 'canvas-confetti';

const props = defineProps<{
  votes: number;
  suggestionId: string;
}>();

const emit = defineEmits<{
  voted: [];
}>();

const isVoting = ref(false);

const handleVote = async () => {
  if (isVoting.value) return;

  isVoting.value = true;

  try {
    emit('voted');

    // Confetti celebration!
    confetti({
      particleCount: 100,
      spread: 70,
      origin: { y: 0.6 },
    });
  } catch (error) {
    console.error('Vote failed:', error);
  } finally {
    setTimeout(() => {
      isVoting.value = false;
    }, 1000);
  }
};
</script>

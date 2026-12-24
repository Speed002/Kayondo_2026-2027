<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
    src: { type: String, default: null },
    name: { type: String, default: '' },
    rounded: { type: String, default: 'rounded-full' },
    text: { type: String, default: 'text-sm' },
});

const failed = ref(false);
watch(() => props.src, () => (failed.value = false));

// A real photo only: the old generated-avatar service is replaced by local initials.
const photo = computed(() => (props.src && !props.src.includes('ui-avatars.com') && !failed.value ? props.src : null));

const initials = computed(() =>
    (props.name || '?')
        .replace(/\(.*?\)/g, '')
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => w[0])
        .join('')
        .toUpperCase() || '?'
);

const palette = ['from-sky-500 to-brand-600', 'from-emerald-500 to-brand-600', 'from-indigo-500 to-brand-600', 'from-amber-500 to-brand-700', 'from-rose-500 to-brand-700', 'from-cyan-500 to-brand-600'];
const tone = computed(() => palette[[...(props.name || '')].reduce((a, c) => a + c.charCodeAt(0), 0) % palette.length]);
</script>

<template>
    <img v-if="photo" :src="photo" :alt="name" :class="['object-cover', rounded]" @error="failed = true" />
    <span v-else :class="['inline-flex shrink-0 select-none items-center justify-center bg-gradient-to-br font-semibold text-white', tone, rounded, text]" :aria-label="name">
        {{ initials }}
    </span>
</template>

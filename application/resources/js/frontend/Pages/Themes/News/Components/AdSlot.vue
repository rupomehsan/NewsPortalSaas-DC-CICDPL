<template>
  <aside v-if="ad" class="nw-ad" :class="place" :aria-label="$t('বিজ্ঞাপন')">
    <small>{{ $t("বিজ্ঞাপন") }}</small>
    <component :is="ad.linked ? 'a' : 'span'" v-bind="ad.linked ? { href: `/ad/${ad.slug}`, target: '_blank', rel: 'sponsored noopener' } : {}"><img :src="url(ad.image)" :alt="ad.title" loading="lazy" /></component>
  </aside>
</template>

<script setup>
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import { url } from "../../Business/cart.js";

/** One of the advertisements of this place; a different one on each visit when there are several */
const props = defineProps({ place: { type: String, required: true } });
const page = usePage();
const turn = Math.random();
const ad = computed(() => {
  const list = page.props.shop?.ads?.[props.place] || [];
  return list[Math.floor(turn * list.length)] || null;
});
</script>

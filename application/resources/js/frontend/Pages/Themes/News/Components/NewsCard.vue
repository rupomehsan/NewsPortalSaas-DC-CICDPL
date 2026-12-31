<template>
  <article class="nw-card" :class="look">
    <Link v-if="look !== 'text'" :href="href" class="nw-pic" tabindex="-1" aria-hidden="true">
      <img v-if="n.image && !broken" :src="url(n.image)" alt="" :loading="look === 'lead' ? 'eager' : 'lazy'" @error="broken = true" />
      <i v-else class="fa-regular fa-newspaper" aria-hidden="true"></i>
      <span v-if="n.has_video" class="nw-play"><i class="fa-solid fa-play" aria-hidden="true"></i></span>
    </Link>
    <div class="nw-words">
      <Link v-if="category && n.category" :href="`/category/${n.category.slug}`" class="nw-cat" :style="{ '--cat': n.category.color }">{{ n.category.name }}</Link>
      <component :is="look === 'lead' ? 'h2' : 'h3'"><Link :href="href"><span v-if="n.kicker" class="nw-kicker">{{ n.kicker }}</span>{{ n.title }}</Link></component>
      <p v-if="n.summary && (look === 'lead' || summary)">{{ n.summary }}</p>
      <time :datetime="n.at">{{ ago(n.at) }}</time>
    </div>
  </article>
</template>

<script setup>
import { computed, ref } from "vue";
import { url } from "../../Business/cart.js";
import { ago } from "../news.js";

/** look: lead (large), stack (picture on top), row (small picture beside), text (no picture) */
const props = defineProps({ n: { type: Object, required: true }, look: { type: String, default: "stack" }, category: { type: Boolean, default: true }, summary: Boolean });
const broken = ref(false);
const href = computed(() => `/news/${props.n.slug}`);
</script>

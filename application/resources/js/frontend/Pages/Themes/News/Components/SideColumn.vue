<template>
  <aside class="nw-side">
    <AdSlot place="sidebar" />
    <div v-if="newest.length" class="nw-tabs">
      <div role="tablist">
        <button v-for="x in tabs" :key="x.key" type="button" role="tab" :aria-selected="tab === x.key" :class="{ on: tab === x.key }" @click="tab = x.key">{{ $t(x.text) }}</button>
      </div>
      <ol>
        <li v-for="(n, i) in lists[tab]" :key="n.slug"><b aria-hidden="true">{{ localDigits(i + 1) }}</b><div><Link :href="`/news/${n.slug}`">{{ n.title }}</Link><time :datetime="n.at">{{ ago(n.at) }}</time></div></li>
      </ol>
    </div>
    <slot />
  </aside>
</template>

<script setup>
import { computed, ref } from "vue";
import AdSlot from "./AdSlot.vue";
import { localDigits } from "../../../../Shared/i18n.js";
import { ago } from "../news.js";

const props = defineProps({ newest: { type: Array, default: () => [] }, popular: { type: Array, default: () => [] } });
const tabs = [{ key: "newest", text: "সর্বশেষ" }, { key: "popular", text: "জনপ্রিয়" }];
const tab = ref("newest");
const lists = computed(() => ({ newest: props.newest, popular: props.popular }));
</script>

<template>
  <Shell :title="$t('ই-পেপার')">
    <div class="bz-wrap bz-section tight">
      <header class="nw-head"><h1>{{ $t("ই-পেপার") }}</h1><p v-if="edition">{{ edition.title }}, {{ date(edition.date) }}</p></header>
      <div v-if="edition" class="nw-paper">
        <div>
          <iframe v-if="edition.pdf" :key="edition.slug" :src="url(edition.pdf)" :title="edition.title"></iframe>
          <img v-else-if="edition.cover" :src="url(edition.cover)" :alt="edition.title" />
          <p v-if="edition.pdf"><a class="bz-btn" :href="url(edition.pdf)" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i> {{ $t("পুরো পাতায় খুলুন") }}</a></p>
        </div>
        <aside><BlockTitle :text="$t('আগের সংখ্যা')" /><div class="nw-editions"><Link v-for="e in editions" :key="e.slug" :href="`/epaper/${e.slug}`" :class="{ on: e.slug === edition.slug }"><img v-if="e.cover" :src="url(e.cover)" alt="" loading="lazy" /><span>{{ date(e.date) }}</span></Link></div></aside>
      </div>
      <div v-else class="bz-empty"><h2>{{ $t("এখনো কোনো সংখ্যা যোগ হয়নি") }}</h2></div>
    </div>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import BlockTitle from "./Components/BlockTitle.vue";
import { url } from "../Business/cart.js";
import { day } from "./news.js";

defineProps({ shop: Object, edition: Object, editions: { type: Array, default: () => [] } });
const date = (d) => day(`${d}T12:00:00+06:00`);
</script>

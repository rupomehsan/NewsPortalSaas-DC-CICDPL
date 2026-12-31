<template>
  <Shell :description="shop.settings.meta_description || shop.settings.about || ''">
    <h1 class="nw-hidden">{{ shop.settings.site_name }}</h1>
    <div v-if="!top.length" class="bz-wrap bz-section"><div class="bz-empty"><span class="bz-empty-ico"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span><h2>{{ $t("শিগগিরই খবর আসছে") }}</h2><p>{{ $t("প্রথম খবর প্রকাশ হলেই এখানে দেখা যাবে।") }}</p></div></div>

    <template v-else>
      <div class="bz-wrap nw-front">
        <div class="nw-lead"><NewsCard :n="top[0]" look="lead" /><div class="nw-pair"><NewsCard v-for="n in top.slice(1, 3)" :key="n.slug" :n="n" /></div></div>
        <div class="nw-second"><NewsCard v-for="n in top.slice(3, 9)" :key="n.slug" :n="n" look="row" /></div>
        <SideColumn :newest="newest" :popular="popular" />
      </div>

      <section v-if="picks.length" class="nw-picks"><div class="bz-wrap"><BlockTitle :text="$t('সম্পাদকের বাছাই')" /><div class="nw-four"><NewsCard v-for="n in picks" :key="n.slug" :n="n" /></div></div></section>

      <div class="bz-wrap nw-blocks">
        <template v-for="(b, i) in blocks" :key="b.category.slug">
          <section class="nw-block">
            <BlockTitle :text="b.category.name" :href="`/category/${b.category.slug}`" :color="b.category.color" />
            <NewsCard :n="b.news[0]" :category="false" summary />
            <NewsCard v-for="n in b.news.slice(1)" :key="n.slug" :n="n" look="text" :category="false" />
          </section>
          <AdSlot v-if="i === adAfter" place="home" />
        </template>
      </div>

      <section v-if="shownVideos.length" class="nw-videos"><div class="bz-wrap">
        <BlockTitle :text="$t('ভিডিও')" href="/page/videos" />
        <div class="nw-four"><a v-for="v in shownVideos" :key="v.id" :href="v.url" target="_blank" rel="noopener"><span class="nw-pic"><img :src="`https://i.ytimg.com/vi/${v.youtube}/hqdefault.jpg`" alt="" loading="lazy" /><span class="nw-play"><i class="fa-solid fa-play" aria-hidden="true"></i></span></span><h3>{{ v.title }}</h3></a></div>
      </div></section>
    </template>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import Shell from "./Components/Shell.vue";
import NewsCard from "./Components/NewsCard.vue";
import SideColumn from "./Components/SideColumn.vue";
import BlockTitle from "./Components/BlockTitle.vue";
import AdSlot from "./Components/AdSlot.vue";
import { youtubeId } from "../Business/helpers.js";

const props = defineProps({ shop: Object, top: { type: Array, default: () => [] }, picks: { type: Array, default: () => [] }, blocks: { type: Array, default: () => [] }, videos: { type: Array, default: () => [] }, newest: { type: Array, default: () => [] }, popular: { type: Array, default: () => [] } });
const adAfter = computed(() => Math.min(2, props.blocks.length - 1));
const shownVideos = computed(() => props.videos.map((v) => ({ ...v, youtube: youtubeId(v.url) })).filter((v) => v.youtube));
</script>

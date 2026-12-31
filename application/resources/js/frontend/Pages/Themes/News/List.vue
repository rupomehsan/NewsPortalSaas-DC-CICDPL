<template>
  <Shell :title="title" :description="about.text || ''">
    <div class="bz-wrap nw-page">
      <div>
        <header class="nw-head">
          <Link v-if="about.parent" :href="`/category/${about.parent.slug}`" class="nw-cat" :style="{ '--cat': about.parent.color }">{{ about.parent.name }}</Link>
          <div v-if="about.reporter" class="nw-person">
            <span class="nw-face"><img v-if="about.reporter.photo" :src="url(about.reporter.photo)" :alt="about.reporter.name" /><template v-else>{{ Array.from(about.reporter.name)[0] }}</template></span>
            <div><h1>{{ about.reporter.name }}</h1><p v-if="about.reporter.designation">{{ about.reporter.designation }}</p><p v-if="about.reporter.bio">{{ about.reporter.bio }}</p></div>
          </div>
          <h1 v-else>{{ title }}</h1>
          <p v-if="about.text">{{ about.text }}</p>
          <nav v-if="about.children?.length" class="nw-chips"><Link v-for="c in about.children" :key="c.slug" :href="`/category/${c.slug}`">{{ c.name }}</Link></nav>
          <label v-if="about.kind === 'latest'" class="nw-date">{{ $t("তারিখ বেছে নিন") }} <input type="date" class="bz-input" :value="about.date || ''" :max="isoToday()" @change="pick($event.target.value)" /><Link v-if="about.date" href="/latest" class="bz-link">{{ $t("সব দিন") }}</Link></label>
        </header>

        <div v-if="news.data.length" class="nw-list">
          <NewsCard v-for="(n, i) in news.data" :key="n.slug" :n="n" :look="i === 0 && news.current_page === 1 ? 'lead' : 'row'" :category="about.kind !== 'category'" summary />
        </div>
        <div v-else class="bz-empty"><span class="bz-empty-ico"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span><h2>{{ $t("কোনো খবর পাওয়া যায়নি") }}</h2><p>{{ $t(about.kind === "search" ? "অন্য শব্দ দিয়ে খুঁজে দেখুন।" : "কিছুদিন পর আবার দেখুন।") }}</p></div>
        <Pager :data="news" />
      </div>
      <SideColumn :newest="newest" :popular="popular" />
    </div>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import { router } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import NewsCard from "./Components/NewsCard.vue";
import SideColumn from "./Components/SideColumn.vue";
import Pager from "../Business/Components/Pager.vue";
import { url } from "../Business/cart.js";
import { t } from "../../../Shared/i18n.js";
import { day, isoToday } from "./news.js";

/** Category, tag, reporter, search results and the archive: the same list with another heading */
const props = defineProps({ shop: Object, about: Object, news: Object, newest: { type: Array, default: () => [] }, popular: { type: Array, default: () => [] } });
const title = computed(() => {
  const a = props.about;
  if (a.kind === "latest") return a.date ? t("{day} তারিখের খবর", { day: day(`${a.date}T12:00:00+06:00`) }) : t("সর্বশেষ খবর");
  if (a.kind === "search") return a.title ? t("“{q}” নিয়ে খবর", { q: a.title }) : t("খবর খুঁজুন");
  return a.kind === "tag" ? `#${a.title}` : a.title;
});
const pick = (date) => router.get("/latest", date ? { date } : {});
</script>

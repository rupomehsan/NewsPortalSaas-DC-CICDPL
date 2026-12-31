<template>
  <Shell :title="seo.title || a.title" :description="seo.description || ''">
    <div class="bz-wrap nw-page">
      <article class="nw-article">
        <nav class="nw-crumb" :aria-label="$t('আপনি এখানে')"><Link href="/">{{ $t("প্রচ্ছদ") }}</Link><Link v-if="a.category" :href="`/category/${a.category.slug}`">{{ a.category.name }}</Link></nav>
        <header>
          <h1><span v-if="a.kicker" class="nw-kicker">{{ a.kicker }}</span>{{ a.title }}</h1>
          <p v-if="a.summary" class="nw-standfirst">{{ a.summary }}</p>
          <div class="nw-meta">
            <div>
              <p><Link v-if="reporter" :href="`/reporter/${reporter.slug}`"><b>{{ reporter.name }}</b></Link><b v-else>{{ shop.settings.site_name }}</b><template v-if="a.location">, {{ a.location }}</template></p>
              <p><time :datetime="a.at">{{ $t("প্রকাশ") }}: {{ moment(a.at) }}</time><template v-if="a.updated"> · <time :datetime="a.updated">{{ $t("হালনাগাদ") }}: {{ moment(a.updated) }}</time></template></p>
            </div>
            <div class="nw-share">
              <a v-for="x in share" :key="x.name" :href="x.href" target="_blank" rel="noopener" :aria-label="$t('{name}-এ শেয়ার করুন', { name: x.name })"><i :class="x.icon" aria-hidden="true"></i></a>
              <button type="button" :aria-label="$t('লিংক কপি করুন')" @click="copy"><i :class="copied ? 'fa-solid fa-check' : 'fa-solid fa-link'" aria-hidden="true"></i></button>
              <button type="button" :aria-label="$t('ছোট লেখা')" :disabled="size <= 0" @click="size--">{{ $t("অ-") }}</button>
              <button type="button" :aria-label="$t('বড় লেখা')" :disabled="size >= 3" @click="size++">{{ $t("অ+") }}</button>
            </div>
          </div>
        </header>

        <div v-if="youtube" class="nw-frame"><iframe :src="`https://www.youtube-nocookie.com/embed/${youtube}`" :title="a.title" allowfullscreen></iframe></div>
        <figure v-else-if="a.image"><img :src="url(a.image)" :alt="a.caption || a.title" /><figcaption v-if="a.caption">{{ a.caption }}</figcaption></figure>

        <div class="bz-text nw-body" :style="{ fontSize: `${18 + size * 2}px` }" v-html="a.body"></div>
        <p v-if="a.video && !youtube"><a class="bz-btn outline" :href="a.video" target="_blank" rel="noopener"><i class="fa-solid fa-play" aria-hidden="true"></i> {{ $t("ভিডিও দেখুন") }}</a></p>
        <p v-if="a.source" class="nw-source">{{ $t("সূত্র") }}: {{ a.source }}</p>

        <div v-if="a.images.length" class="nw-gallery"><a v-for="src in a.images" :key="src" :href="url(src)" target="_blank" rel="noopener"><img :src="url(src)" :alt="a.title" loading="lazy" /></a></div>
        <nav v-if="a.tags.length" class="nw-chips" :aria-label="$t('বিষয়')"><Link v-for="x in a.tags" :key="x" :href="`/tag/${encodeURIComponent(x)}`">#{{ x }}</Link></nav>
        <AdSlot place="article" />
        <CommentBox v-if="a.talk" :key="a.slug" :slug="a.slug" :comments="comments" />
      </article>
      <SideColumn :newest="newest" :popular="popular" />
    </div>
    <section v-if="related.length" class="nw-picks"><div class="bz-wrap"><BlockTitle :text="$t('আরও পড়ুন')" /><div class="nw-three"><NewsCard v-for="n in related" :key="n.slug" :n="n" look="row" /></div></div></section>
  </Shell>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import axios from "axios";
import Shell from "./Components/Shell.vue";
import NewsCard from "./Components/NewsCard.vue";
import SideColumn from "./Components/SideColumn.vue";
import BlockTitle from "./Components/BlockTitle.vue";
import CommentBox from "./Components/CommentBox.vue";
import AdSlot from "./Components/AdSlot.vue";
import { url } from "../Business/cart.js";
import { youtubeId } from "../Business/helpers.js";
import { moment } from "./news.js";

const props = defineProps({ shop: Object, article: Object, reporter: Object, comments: { type: Array, default: () => [] }, related: { type: Array, default: () => [] }, newest: { type: Array, default: () => [] }, popular: { type: Array, default: () => [] }, seo: { type: Object, default: () => ({}) } });
const a = computed(() => props.article);
const youtube = computed(() => youtubeId(a.value.video));

const link = computed(() => `${window.location.origin}/news/${a.value.slug}`);
const share = computed(() => {
  const [u, title] = [encodeURIComponent(link.value), encodeURIComponent(a.value.title)];
  return [
    { name: "Facebook", icon: "fa-brands fa-facebook-f", href: `https://www.facebook.com/sharer/sharer.php?u=${u}` },
    { name: "WhatsApp", icon: "fa-brands fa-whatsapp", href: `https://wa.me/?text=${title}%20${u}` },
    { name: "X", icon: "fa-brands fa-x-twitter", href: `https://twitter.com/intent/tweet?url=${u}&text=${title}` },
  ];
});
const copied = ref(false);
async function copy() {
  try {
    await navigator.clipboard.writeText(link.value);
  } catch {
    window.prompt("", link.value);        // no clipboard without https
  }
  copied.value = true;
  setTimeout(() => (copied.value = false), 2000);
}
const size = ref(0);

/* counted once per visit; going from one news to the next keeps this page open, so the slug is watched */
watch(() => a.value.slug, (slug) => {
  const key = `read:${slug}`;
  try {
    if (sessionStorage.getItem(key)) return;
    sessionStorage.setItem(key, "1");
  } catch {
    /* private mode */
  }
  axios.post(`/news/${slug}/view`, null, { baseURL: "/" }).catch(() => {});
}, { immediate: true });
</script>

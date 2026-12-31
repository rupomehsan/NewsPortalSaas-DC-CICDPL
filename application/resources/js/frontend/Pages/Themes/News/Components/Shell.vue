<template>
  <Head :title="pageTitle">
    <meta v-if="metaDesc" head-key="description" name="description" :content="metaDesc" />
    <meta head-key="theme-color" name="theme-color" :content="brand" />
    <link head-key="feed" rel="alternate" type="application/rss+xml" :title="name" href="/feed" />
  </Head>

  <div class="theme-business theme-news" :style="vars">
    <a class="bz-skip" href="#main">{{ $t("মূল অংশে যান") }}</a>

    <div class="nw-top"><div class="bz-wrap">
      <span>{{ today() }}</span>
      <div>
        <Link v-if="shop.has_epaper" href="/epaper">{{ $t("ই-পেপার") }}</Link>
        <Link href="/latest">{{ $t("আর্কাইভ") }}</Link>
        <LangSwitch />
      </div>
    </div></div>

    <div class="nw-mast"><div class="bz-wrap">
      <Link href="/" class="nw-brand">
        <img v-if="logo" :src="logo" :alt="name" @error="logoFailed = true" />
        <span v-else>{{ name }}</span>
      </Link>
      <AdSlot place="header" />
    </div></div>

    <header class="nw-bar">
      <div class="bz-wrap">
        <button type="button" class="nw-burger" :aria-label="open ? $t('মেনু বন্ধ করুন') : $t('মেনু খুলুন')" :aria-expanded="open" @click="open = !open"><i :class="open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'" aria-hidden="true"></i></button>
        <nav class="nw-nav" :aria-label="$t('মেনু')">
          <Link href="/" :class="{ on: path === '/' }">{{ $t("প্রচ্ছদ") }}</Link>
          <div v-for="c in menu.slice(0, 9)" :key="c.slug" class="nw-item">
            <Link :href="`/category/${c.slug}`" :class="{ on: here(c) }">{{ c.name }}<i v-if="c.children.length" class="fa-solid fa-angle-down" aria-hidden="true"></i></Link>
            <div v-if="c.children.length" class="nw-drop"><Link v-for="x in c.children" :key="x.slug" :href="`/category/${x.slug}`">{{ x.name }}</Link></div>
          </div>
          <Link v-if="shop.info?.includes('videos')" href="/page/videos" :class="{ on: path === '/page/videos' }">{{ $t("ভিডিও") }}</Link>
        </nav>
        <form class="nw-search" role="search" @submit.prevent="find"><input v-model.trim="words" type="search" name="q" maxlength="100" :placeholder="$t('খবর খুঁজুন')" :aria-label="$t('খবর খুঁজুন')" /><button :aria-label="$t('খুঁজুন')"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button></form>
      </div>
      <nav v-if="open" class="nw-all" :aria-label="$t('সব বিভাগ')"><div class="bz-wrap">
        <div v-for="c in menu" :key="c.slug"><Link :href="`/category/${c.slug}`"><b>{{ c.name }}</b></Link><Link v-for="x in c.children" :key="x.slug" :href="`/category/${x.slug}`">{{ x.name }}</Link></div>
        <div><b>{{ $t("অন্যান্য") }}</b><Link v-for="l in links" :key="l.href" :href="l.href">{{ l.text }}</Link></div>
      </div></nav>
    </header>

    <div v-if="shop.breaking?.length" class="nw-break"><div class="bz-wrap">
      <b>{{ $t("ব্রেকিং") }}</b>
      <div class="nw-run" :class="{ still: shop.breaking.length < 2 }"><div>
        <Link v-for="n in shop.breaking" :key="n.slug" :href="`/news/${n.slug}`">{{ n.title }}</Link>
        <template v-if="shop.breaking.length > 1"><Link v-for="n in shop.breaking" :key="`again-${n.slug}`" :href="`/news/${n.slug}`" tabindex="-1" aria-hidden="true">{{ n.title }}</Link></template>
      </div></div>
    </div></div>

    <main id="main" class="bz-main"><slot /></main>

    <div class="bz-wrap"><AdSlot place="footer" /></div>
    <footer class="nw-foot">
      <div class="bz-wrap">
        <div>
          <Link href="/" class="nw-brand"><img v-if="footLogo" :src="footLogo" :alt="name" @error="footLogoFailed = true" /><span v-else>{{ name }}</span></Link>
          <p v-if="s.about">{{ s.about }}</p>
          <div v-if="socials.length" class="nw-social"><a v-for="x in socials" :key="x.key" :href="x.url" target="_blank" rel="noopener" :aria-label="x.name"><i :class="x.icon" aria-hidden="true"></i></a></div>
        </div>
        <div v-if="menu.length"><h3>{{ $t("বিভাগ") }}</h3><ul class="two"><li v-for="c in menu.slice(0, 12)" :key="c.slug"><Link :href="`/category/${c.slug}`">{{ c.name }}</Link></li></ul></div>
        <div><h3>{{ $t("তথ্য") }}</h3><ul><li v-for="l in links" :key="l.href"><Link :href="l.href">{{ l.text }}</Link></li><li><a href="/feed">RSS</a></li></ul></div>
        <div v-if="s.address || phone || s.email"><h3>{{ $t("যোগাযোগ") }}</h3><ul>
          <li v-if="s.address">{{ s.address }}</li><li v-if="phone"><a :href="`tel:${tel(phone)}`">{{ phone }}</a></li><li v-if="s.email"><a :href="`mailto:${s.email}`">{{ s.email }}</a></li>
        </ul></div>
      </div>
      <p class="nw-copy">{{ s.copyright || `© ${new Date().getFullYear()} ${name}. ${$t("সর্বস্বত্ব সংরক্ষিত।")}` }}</p>
    </footer>
  </div>
</template>

<script setup>
import "../../Business/theme.css";
import "../news.css";
import "../lang/en.js";
import { computed, ref } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import AdSlot from "./AdSlot.vue";
import LangSwitch from "../../Business/Components/LangSwitch.vue";
import { url } from "../../Business/cart.js";
import { INFO, inkFor, socialLinks } from "../../Business/helpers.js";
import { t, useShopDefault } from "../../../../Shared/i18n.js";
import { tel, today } from "../news.js";

const props = defineProps({ title: { type: String, default: "" }, description: { type: String, default: "" } });

const page = usePage();
const shop = computed(() => page.props.shop);
const s = computed(() => shop.value.settings || {});
useShopDefault(s.value.default_language);

const open = ref(false);
const words = ref(new URLSearchParams(page.url.split("?")[1] || "").get("q") || "");
const find = () => words.value && router.get("/search", { q: words.value });

const menu = computed(() => shop.value.menu || []);
const path = computed(() => decodeURI(page.url.split("?")[0]));
const here = (c) => [c, ...c.children].some((x) => path.value === `/category/${x.slug}`);
const name = computed(() => s.value.site_name || "News");
const phone = computed(() => String(s.value.phone || "").split(/[,/;|]/)[0].trim());
/* a link is offered only when there is something behind it */
const links = computed(() => [
  shop.value.has_reporters && { href: "/reporters", text: t("আমাদের রিপোর্টার") },
  ...(shop.value.info || []).filter((k) => INFO[k]).map((k) => ({ href: `/page/${k}`, text: t(INFO[k]) })),
  ...(shop.value.pages || []).map((p) => ({ href: `/page/${p.slug}`, text: p.page_title })),
  { href: "/contact", text: t("যোগাযোগ ও খবরের তথ্য") },
].filter(Boolean));
const socials = computed(() => socialLinks(s.value));

const logoFailed = ref(false);
const footLogoFailed = ref(false);
const logo = computed(() => (logoFailed.value ? null : url(s.value.logo)));
const footLogo = computed(() => (footLogoFailed.value ? null : url(s.value.footer_logo)));
const pageTitle = computed(() => (props.title ? `${props.title} | ${name.value}` : s.value.meta_title || name.value));
const metaDesc = computed(() => props.description || s.value.meta_description || "");
const brand = computed(() => (/^#[0-9a-f]{6}$/i.test(shop.value.theme?.brand || "") ? shop.value.theme.brand : "#b3131b"));
const vars = computed(() => ({ "--brand": brand.value, "--brand-ink": inkFor(brand.value) }));
</script>

<template>
  <div class="dashboard" translate="no">
    <page-header :title="greeting" :subtitle="today">
      <template #actions>
        <router-link v-if="can('news-create')" class="btn btn-primary btn-sm" :to="{ name: 'CreateNews' }"><i class="fa-solid fa-plus" aria-hidden="true"></i> {{ say("Write news", "নতুন খবর লিখুন") }}</router-link>
        <button type="button" class="btn btn-light btn-sm" :disabled="loading" @click="load"><i class="fa-solid fa-rotate-right" :class="{ 'fa-spin': loading }" aria-hidden="true"></i> {{ say("Refresh", "রিফ্রেশ") }}</button>
      </template>
    </page-header>

    <div v-if="error" class="alert alert-danger">
      <span>{{ say("Dashboard data couldn't be loaded.", "ড্যাশবোর্ডের ডেটা আনা যায়নি।") }}</span>
      <button type="button" class="btn btn-link btn-xs ms-auto" @click="load">{{ say("Try again", "আবার চেষ্টা করুন") }}</button>
    </div>

    <template v-if="d">
      <section v-if="cards.length" class="ed-cards"><stat-card v-for="c in cards" :key="c.label" v-bind="c" /></section>
      <empty-state v-else icon="fa-solid fa-newspaper" :title="say('Welcome', 'স্বাগতম')" :text="say('Choose a page from the menu to start.', 'শুরু করতে মেনু থেকে একটা পেজ বেছে নিন।')" />

      <div v-if="d.news || d.messages" class="ed-row">
        <div v-if="d.news" class="card">
          <div class="card-header"><h5 class="card-title">{{ say("Latest news", "সর্বশেষ খবর") }}</h5><router-link :to="{ name: 'AllNews' }">{{ say("See all", "সব দেখুন") }}</router-link></div>
          <div v-if="d.news.latest.length" class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>{{ say("Headline", "শিরোনাম") }}</th><th>{{ say("Category", "ক্যাটাগরি") }}</th><th>{{ say("State", "অবস্থা") }}</th><th>{{ say("Views", "পড়া হয়েছে") }}</th></tr></thead>
              <tbody><tr v-for="n in d.news.latest" :key="n.slug">
                <td><router-link v-if="can('news-edit')" :to="{ name: 'EditNews', params: { id: n.slug } }">{{ n.title }}</router-link><template v-else>{{ n.title }}</template></td>
                <td>{{ n.category || "—" }}</td><td>{{ state(n) }}</td><td>{{ num(n.views) }}</td>
              </tr></tbody>
            </table>
          </div>
          <div v-else class="card-body">{{ say("Nothing written yet. Add your categories first, then write the first news.", "এখনো কিছু লেখা হয়নি। আগে ক্যাটাগরি যোগ করুন, তারপর প্রথম খবরটা লিখুন।") }}</div>
        </div>
        <div class="ed-stack">
          <div v-if="d.news?.waiting.length" class="card">
            <div class="card-header"><h5 class="card-title">{{ say("Waiting for review", "রিভিউয়ের অপেক্ষায়") }}</h5></div>
            <ul class="card-body ed-list"><li v-for="n in d.news.waiting" :key="n.slug"><router-link :to="{ name: can('news-edit') ? 'EditNews' : 'AllNews', params: can('news-edit') ? { id: n.slug } : {} }">{{ n.title }}</router-link><small>{{ day(n.at) }}</small></li></ul>
          </div>
          <div v-if="d.news?.popular.length" class="card">
            <div class="card-header"><h5 class="card-title">{{ say("Most read", "সবচেয়ে বেশি পড়া") }}</h5></div>
            <ul class="card-body ed-list"><li v-for="n in d.news.popular" :key="n.slug">{{ n.title }}<small>{{ say(`${num(n.views)} views`, `${num(n.views)} বার`) }}</small></li></ul>
          </div>
          <div v-if="d.messages?.latest.length" class="card">
            <div class="card-header"><h5 class="card-title">{{ say("Reader messages", "পাঠকের মেসেজ") }}</h5><router-link :to="{ name: 'AllReaderMessage' }">{{ say("See all", "সব দেখুন") }}</router-link></div>
            <ul class="card-body ed-list"><li v-for="m in d.messages.latest" :key="m.slug"><router-link v-if="can('reader-message-details')" :to="{ name: 'DetailsReaderMessage', params: { id: m.slug } }">{{ m.name }}</router-link><template v-else>{{ m.name }}</template><small>{{ say(...(KINDS[m.type] || [m.type, m.type])) }} · {{ day(m.at) }}</small></li></ul>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";
import axios from "axios";
import { auth_store } from "../../../GlobalStore/auth_store";
import { locale } from "../../../plugins/i18n";

const STATES = { draft: ["Draft", "খসড়া"], review: ["Waiting for review", "রিভিউয়ের অপেক্ষায়"], published: ["Published", "প্রকাশিত"] };
const KINDS = { general: ["General", "সাধারণ"], news_tip: ["News tip", "খবরের তথ্য"], correction: ["Correction", "সংশোধন"], advertising: ["Advertising", "বিজ্ঞাপন"] };

const auth = auth_store();
const can = (slug) => auth.has_permission(slug);
const say = (en, bn) => (locale.value === "bn" ? bn : en);
const lang = () => (locale.value === "bn" ? "bn-BD" : "en-GB");
const day = (v) => new Date(v).toLocaleDateString(lang(), { day: "numeric", month: "short" });
const num = (v) => Number(v || 0).toLocaleString(lang());
const state = (n) => (n.state === "published" && new Date(n.at) > new Date() ? say("Scheduled", "নির্ধারিত সময়ে") : say(...(STATES[n.state] || [n.state, n.state])));

const d = ref(null);
const loading = ref(false);
const error = ref(false);
async function load() {
  loading.value = true;
  error.value = false;
  try {
    d.value = (await axios.get("get-all-dashboard-data", { noCache: true })).data.data;
  } catch (e) {
    error.value = true;
    console.error("Dashboard data failed to load", e);
  } finally {
    loading.value = false;
  }
}
load();

const greeting = computed(() => `${say("Hello", "স্বাগতম")}${auth.auth_info?.name ? ", " + auth.auth_info.name : ""}`);
const today = computed(() => new Date().toLocaleDateString(lang(), { weekday: "long", day: "numeric", month: "long", year: "numeric" }));
const cards = computed(() => {
  const n = d.value?.news;
  const c = d.value?.comments;
  const m = d.value?.messages;
  return [
    n && { label: say("Published today", "আজ প্রকাশিত"), value: n.today, icon: "fa-solid fa-newspaper", tone: "primary", hint: say(`${n.published} on the website`, `ওয়েবসাইটে মোট ${n.published}টি`), to: { name: "AllNews" } },
    n && { label: say("Waiting for review", "রিভিউয়ের অপেক্ষায়"), value: n.review, icon: "fa-solid fa-hourglass-half", tone: "warning", hint: say(`${n.drafts} drafts, ${n.scheduled} scheduled`, `${n.drafts}টি খসড়া, ${n.scheduled}টি নির্ধারিত`), to: { name: "AllNews" } },
    n && { label: say("News read", "খবর পড়া হয়েছে"), value: num(n.views), icon: "fa-solid fa-eye", tone: "success", hint: say("All time", "শুরু থেকে") },
    c && { label: say("Comments waiting", "মন্তব্য অপেক্ষায়"), value: c.waiting, icon: "fa-solid fa-comments", tone: "info", hint: say("Shown after you approve", "অনুমোদনের পর দেখা যায়"), to: { name: "AllNewsComment" } },
    m && { label: say("New messages", "নতুন মেসেজ"), value: m.new, icon: "fa-solid fa-envelope-open-text", tone: "danger", hint: say("From your readers", "পাঠকদের কাছ থেকে"), to: { name: "AllReaderMessage" } },
    d.value?.reporters !== undefined && { label: say("Reporters", "রিপোর্টার"), value: d.value.reporters, icon: "fa-solid fa-user-pen", tone: "primary", to: { name: "AllReporter" } },
  ].filter(Boolean);
});
</script>

<style scoped>
.ed-cards { display: grid; gap: 16px; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); margin-bottom: 20px; }
.ed-row { display: grid; gap: 20px; align-items: start; }
@media (min-width: 1100px) { .ed-row { grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr); } }
.ed-stack { display: grid; gap: 20px; }
.ed-list { list-style: none; margin: 0; display: grid; gap: 12px; }
.ed-list small { display: block; opacity: 0.7; }
</style>

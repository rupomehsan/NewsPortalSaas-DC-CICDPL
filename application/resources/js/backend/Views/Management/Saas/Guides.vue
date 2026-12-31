<template>
  <div class="gd">
    <page-header title="Help & guides" subtitle="How to use your panel, step by step." />
    <div v-if="!guides" class="card"><div class="card-body"><span class="skeleton"></span></div></div>
    <div v-else-if="!guides.length" class="card"><div class="card-body text-muted">No guides yet.</div></div>
    <template v-else>
      <div class="gd-search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input v-model="q" type="search" class="form-control" placeholder="Search the guides…" aria-label="Search the guides…" />
      </div>
      <p v-if="!chapters.length" class="text-muted">Nothing found.</p>
      <section v-for="c in chapters" :key="c.key" class="card mb-3">
        <div class="card-header"><h5 class="card-title mb-0"><i :class="c.icon" aria-hidden="true"></i> <span>{{ c.label }}</span></h5></div>
        <div class="gd-list">
          <details v-for="g in c.items" :key="g.id" :open="g.id === first || Boolean(q.trim())">
            <summary><span translate="no">{{ word(g.title) }}</span><small v-if="g.video_url"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> <span>Video</span></small><i class="fa-solid fa-chevron-down gd-arrow" aria-hidden="true"></i></summary>
            <div class="gd-body">
              <guide-video v-if="g.video_url" :url="g.video_url" :title="word(g.title)" />
              <p v-if="word(g.body)" translate="no"><template v-for="(part, i) in parts(word(g.body))" :key="i"><a v-if="part.link" :href="part.text" target="_blank" rel="noopener">{{ part.text }}</a><template v-else>{{ part.text }}</template></template></p>
            </div>
          </details>
        </div>
      </section>
    </template>
  </div>
</template>

<script>
import axios from "axios";
import GuideVideo from "./GuideVideo.vue";
import { SECTIONS } from "./guide_sections.js";
import { locale } from "../../../plugins/i18n/index.js";

/** Written by the platform owner, for the package of this shop. */
export default {
  components: { GuideVideo },
  data: () => ({ guides: null, q: "" }),
  computed: {
    first() {
      return this.guides[0]?.id;
    },
    chapters() {
      const q = this.q.trim().toLowerCase();
      const found = this.guides.filter((g) => !q || [...Object.values(g.title || {}), ...Object.values(g.body || {})].join(" ").toLowerCase().includes(q));
      return Object.entries(SECTIONS).map(([key, s]) => ({ key, ...s, items: found.filter((g) => g.section === key) })).filter((c) => c.items.length);
    },
  },
  async created() {
    this.guides = (await axios.get("saas/guides")).data.data;
  },
  methods: {
    word: (t) => t?.[locale.value] || t?.bn || t?.en || "",
    parts: (text) => text.split(/(https?:\/\/[^\s<>"]+)/).map((t, i) => ({ text: t, link: i % 2 === 1 })),
  },
};
</script>

<style scoped>
.gd-search { position: relative; max-width: 420px; margin-bottom: 16px; }
.gd-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); opacity: 0.5; }
.gd-search input { padding-left: 38px; }
.card-title i { width: 22px; opacity: 0.75; }
.gd-list details + details { border-top: 1px solid var(--border, rgba(128, 128, 128, 0.2)); }
.gd-list summary { display: flex; align-items: center; gap: 12px; padding: 14px 20px; font-weight: 600; cursor: pointer; list-style: none; }
.gd-list summary::-webkit-details-marker { display: none; }
.gd-list summary > span { flex: 1; min-width: 0; }
.gd-list summary small { font-weight: 500; opacity: 0.75; white-space: nowrap; }
.gd-arrow { font-size: 12px; opacity: 0.6; transition: transform 0.2s; }
.gd-list details[open] .gd-arrow { transform: rotate(180deg); }
.gd-body { display: grid; gap: 14px; padding: 2px 20px 20px; }
.gd-body p { margin: 0; white-space: pre-line; line-height: 1.75; overflow-wrap: anywhere; max-width: 760px; }
</style>

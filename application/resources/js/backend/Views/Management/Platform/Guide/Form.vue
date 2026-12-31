<template>
  <form class="crud-form" @submit.prevent="submit">
    <page-header :title="id ? 'Edit guide' : 'New guide'" subtitle="Shown in the admin panel of the shops, under Help & guides.">
      <template #actions>
        <router-link class="btn btn-light btn-sm" :to="{ name: 'AllPlatformGuide' }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list</router-link>
      </template>
    </page-header>

    <div v-if="!form" class="card"><div class="card-body"><span class="skeleton"></span></div></div>
    <div v-else class="card">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <span class="form-label d-block">Which packages see it</span>
            <div class="d-flex flex-wrap gap-3 pt-1">
              <div v-for="(label, key) in PACKAGES" :key="key" class="form-check"><input :id="`g-${key}`" v-model="form.packages" type="checkbox" :value="key" class="form-check-input" /><label class="form-check-label" :for="`g-${key}`">{{ label }}</label></div>
            </div>
            <field-error :errors="errors.packages" />
          </div>
          <div class="col-md-4">
            <label class="form-label" for="g-section">Chapter</label>
            <select id="g-section" v-model="form.section" class="form-select"><option v-for="(s, key) in SECTIONS" :key="key" :value="key">{{ s.label }}</option></select>
            <field-error :errors="errors.section" />
          </div>
          <div class="col-md-2"><label class="form-label" for="g-sort">Order on the page</label><input id="g-sort" v-model="form.sort_order" type="number" min="0" class="form-control" /></div>
          <div class="col-12"><both-languages id="g-title" v-model="form.title" label="Title" :maxlength="150" /><field-error :errors="errors['title.bn'] || errors['title.en']" /></div>
          <div class="col-12"><both-languages id="g-body" v-model="form.body" label="Instructions" :rows="12" :maxlength="20000" /><small class="text-muted">Lines stay as you write them; links become clickable. One language is enough.</small><field-error :errors="errors['body.bn'] || errors['body.en']" /></div>
          <div class="col-12">
            <label class="form-label" for="g-video">Video link</label>
            <input id="g-video" v-model.trim="form.video_url" type="url" class="form-control" maxlength="300" placeholder="https://www.youtube.com/watch?v=…" />
            <small class="text-muted">YouTube, Vimeo or an mp4 link plays inside the panel; other links open in a new tab.</small>
            <field-error :errors="errors.video_url" />
          </div>
          <div v-if="form.video_url" class="col-md-6"><guide-video :url="form.video_url" title="Video" /></div>
          <div class="col-12"><div class="form-check"><input id="g-published" v-model="form.is_published" type="checkbox" class="form-check-input" /><label class="form-check-label" for="g-published">Show to the shops</label></div></div>
        </div>
      </div>
      <div class="card-footer form-actions">
        <router-link class="btn btn-light" :to="{ name: 'AllPlatformGuide' }">Cancel</router-link>
        <button type="submit" class="btn btn-primary" :disabled="saving"><i class="fa-solid fa-check" aria-hidden="true"></i> Save changes</button>
      </div>
    </div>
  </form>
</template>

<script>
import api, { errorMessage } from "../api.js";
import BothLanguages from "../components/BothLanguages.vue";
import FieldError from "../components/FieldError.vue";
import GuideVideo from "../../Saas/GuideVideo.vue";
import { PACKAGES } from "../Plan/fields.js";
import { SECTIONS } from "./fields.js";

export default {
  components: { BothLanguages, FieldError, GuideVideo },
  props: { id: { type: String, default: null } },
  data: () => ({ form: null, errors: {}, saving: false, PACKAGES, SECTIONS }),
  async created() {
    const g = this.id ? (await api.get(`guides/${this.id}`)).data.data : {};
    this.form = {
      section: g.section || "start", packages: g.packages || Object.keys(PACKAGES), title: g.title || { bn: "", en: "" }, body: g.body || { bn: "", en: "" },
      video_url: g.video_url || "", sort_order: g.sort_order || 0, is_published: g.is_published ?? true,
    };
  },
  methods: {
    async submit() {
      this.saving = true;
      this.errors = {};
      try {
        await (this.id ? api.put(`guides/${this.id}`, this.form) : api.post("guides", this.form));
        window.s_alert("Saved");
        this.$router.push({ name: "AllPlatformGuide" });
      } catch (e) {
        this.errors = e.response?.data?.errors || {};
        window.s_alert(errorMessage(e), "error");
      } finally {
        this.saving = false;
      }
    },
  },
};
</script>

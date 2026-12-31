<template>
  <list-page
    ref="list"
    title="Help & guides"
    subtitle="Instructions and videos for the shops. Every shop sees those of its own package."
    endpoint="guides"
    :columns="columns"
    :tabs="tabs"
    search-placeholder="Search title…"
  >
    <template #actions>
      <router-link :to="{ name: 'CreatePlatformGuide' }" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus" aria-hidden="true"></i> New guide</router-link>
    </template>
    <template #title="{ row }"><router-link class="cell-strong" :to="{ name: 'EditPlatformGuide', params: { id: row.id } }" translate="no">{{ name(row) }}</router-link></template>
    <template #section="{ row }">{{ SECTIONS[row.section]?.label || row.section }}</template>
    <template #packages="{ row }"><span v-for="p in row.packages" :key="p" class="badge bg-light text-dark me-1">{{ PACKAGES[p] || p }}</span></template>
    <template #video="{ row }"><a v-if="row.video_url" :href="row.video_url" target="_blank" rel="noopener"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> Video</a><span v-else class="text-muted">—</span></template>
    <template #status="{ row }"><status-badge :status="row.is_published ? 'active' : 'inactive'" /></template>
    <template #menu="{ row }">
      <router-link class="dropdown-item" :to="{ name: 'EditPlatformGuide', params: { id: row.id } }"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit</router-link>
      <button type="button" class="dropdown-item is-danger" @click="remove(row)"><i class="fa-solid fa-trash" aria-hidden="true"></i> Delete</button>
    </template>
  </list-page>
</template>

<script>
import api, { errorMessage } from "../api.js";
import ListPage from "../components/ListPage.vue";
import StatusBadge from "../components/StatusBadge.vue";
import { PACKAGES } from "../Plan/fields.js";
import { SECTIONS } from "./fields.js";
import { locale } from "../../../../plugins/i18n/index.js";

const name = (row) => row.title?.[locale.value] || row.title?.bn || row.title?.en;

export default {
  components: { ListPage, StatusBadge },
  data: () => ({
    PACKAGES,
    SECTIONS,
    columns: [
      { key: "title", label: "Title", csv: name },
      { key: "section", label: "Chapter", csv: (row) => SECTIONS[row.section]?.label },
      { key: "packages", label: "Package", csv: (row) => row.packages.map((p) => PACKAGES[p]).join(", ") },
      { key: "video", label: "Video", csv: (row) => row.video_url || "" },
      { key: "sort_order", label: "Order" },
      { key: "status", label: "Status", csv: (row) => (row.is_published ? "Published" : "Hidden") },
    ],
    tabs: [
      { value: "", label: "All", icon: "fa-solid fa-list" },
      ...Object.entries(PACKAGES).map(([value, label]) => ({ value, label, icon: "fa-solid fa-box-open" })),
      { value: "hidden", label: "Hidden", icon: "fa-regular fa-eye-slash" },
    ],
  }),
  methods: {
    name,
    async remove(row) {
      if (!(await window.s_confirm("Delete this guide? Shops will no longer see it."))) return;
      try {
        await api.delete(`guides/${row.id}`);
        window.s_alert("Deleted");
        this.$refs.list.load();
      } catch (e) {
        window.s_alert(errorMessage(e), "error");
      }
    },
  },
};
</script>

<template>
  <header class="nw-title" :style="{ '--cat': color }"><h2><Link v-if="href" :href="href">{{ text }}</Link><template v-else>{{ text }}</template></h2><Link v-if="href" :href="href" class="more">{{ $t("আরও") }} <i class="fa-solid fa-angle-right" aria-hidden="true"></i></Link></header>
</template>

<script setup>
defineProps({ text: { type: String, required: true }, href: { type: String, default: "" }, color: { type: String, default: null } });
</script>

<template>
  <Shell :title="$t('আমাদের রিপোর্টার')">
    <div class="bz-wrap bz-section tight">
      <header class="nw-head"><h1>{{ $t("আমাদের রিপোর্টার") }}</h1></header>
      <div v-if="reporters.length" class="nw-people">
        <Link v-for="r in reporters" :key="r.slug" :href="`/reporter/${r.slug}`" class="nw-person"><span class="nw-face"><img v-if="r.photo" :src="url(r.photo)" alt="" loading="lazy" /><template v-else>{{ Array.from(r.name)[0] }}</template></span><div><h2>{{ r.name }}</h2><p v-if="r.designation">{{ r.designation }}</p></div></Link>
      </div>
      <div v-else class="bz-empty"><h2>{{ $t("এখনো কাউকে যোগ করা হয়নি") }}</h2></div>
    </div>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import { url } from "../Business/cart.js";

defineProps({ shop: Object, reporters: { type: Array, default: () => [] } });
</script>

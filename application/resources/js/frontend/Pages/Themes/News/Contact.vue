<template>
  <Shell :title="$t('যোগাযোগ')">
    <div class="bz-wrap nw-contact">
      <div>
        <header class="nw-head"><h1>{{ $t("যোগাযোগ") }}</h1><p>{{ $t("খবরের তথ্য দিন, ভুল ধরিয়ে দিন বা বিজ্ঞাপনের কথা বলুন।") }}</p></header>
        <dl>
          <div v-if="s.phone"><dt>{{ $t("ফোন") }}</dt><dd><a :href="`tel:${tel(String(s.phone).split(/[,/;|]/)[0])}`">{{ s.phone }}</a></dd></div>
          <div v-if="s.email"><dt>{{ $t("ইমেইল") }}</dt><dd><a :href="`mailto:${s.email}`">{{ s.email }}</a></dd></div>
          <div v-if="s.address"><dt>{{ $t("ঠিকানা") }}</dt><dd>{{ s.address }}</dd></div>
        </dl>
      </div>
      <p v-if="sent" class="nw-sent" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ $t("ধন্যবাদ! আপনার মেসেজ পেয়েছি।") }} <button type="button" class="bz-link" @click="sent = false">{{ $t("আরেকটা পাঠান") }}</button></p>
      <form v-else class="nw-form" @submit.prevent="send">
        <label class="wide">{{ $t("কী বিষয়ে") }}<select v-model="form.message_type" class="bz-input" name="message_type"><option value="general">{{ $t("সাধারণ প্রশ্ন") }}</option><option value="news_tip">{{ $t("খবরের তথ্য") }}</option><option value="correction">{{ $t("খবরে ভুল আছে") }}</option><option value="advertising">{{ $t("বিজ্ঞাপন") }}</option></select></label>
        <label class="wide">{{ $t("নাম") }}<input v-model.trim="form.name" class="bz-input" name="name" required maxlength="150" autocomplete="name" /><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
        <label>{{ $t("ফোন") }}<input v-model.trim="form.phone" class="bz-input" name="phone" type="tel" :required="!form.email" maxlength="30" autocomplete="tel" /><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label>
        <label>{{ $t("অথবা ইমেইল") }}<input v-model.trim="form.email" class="bz-input" name="email" type="email" :required="!form.phone" maxlength="150" autocomplete="email" /><small v-if="form.errors.email">{{ form.errors.email }}</small></label>
        <label class="wide">{{ $t("মেসেজ") }}<textarea v-model.trim="form.message" class="bz-input" name="message" rows="6" required minlength="5" maxlength="3000"></textarea><small v-if="form.errors.message">{{ form.errors.message }}</small></label>
        <!-- people do not see this one, robots fill it in -->
        <input v-model="form.website" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position: absolute; left: -9999px" />
        <button class="bz-btn" :disabled="form.processing">{{ form.processing ? $t("অপেক্ষা করুন…") : $t("পাঠান") }}</button>
      </form>
    </div>
  </Shell>
</template>

<script setup>
import { computed, ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import { trackWhenReady } from "../../../Shared/marketing.js";
import { tel } from "./news.js";

const props = defineProps({ shop: Object });
const s = computed(() => props.shop.settings || {});
const form = useForm({ name: "", phone: "", email: "", message_type: "general", message: "", website: "" });
const sent = ref(false);
const send = () => form.post("/message", { preserveScroll: true, preserveState: true, onSuccess: () => { sent.value = true; trackWhenReady("Lead", { content_name: form.message_type }); form.reset("message"); } });
</script>

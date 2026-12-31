<template>
  <section class="nw-comments" aria-labelledby="comments">
    <BlockTitle id="comments" :text="comments.length ? `${$t('মন্তব্য')} (${localDigits(comments.length)})` : $t('মন্তব্য')" />
    <ul v-if="comments.length"><li v-for="c in comments" :key="c.id"><b>{{ c.name }}</b> <time :datetime="c.at">{{ ago(c.at) }}</time><p>{{ c.text }}</p></li></ul>
    <p v-if="sent" class="nw-sent" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ $t("ধন্যবাদ! দেখে নেওয়ার পর আপনার মন্তব্য এখানে আসবে।") }}</p>
    <form v-else class="nw-form" @submit.prevent="send">
      <label>{{ $t("নাম") }}<input v-model.trim="form.name" class="bz-input" name="name" required maxlength="100" autocomplete="name" /><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
      <label>{{ $t("ইমেইল (দেখানো হবে না, না দিলেও চলবে)") }}<input v-model.trim="form.email" class="bz-input" name="email" type="email" maxlength="150" autocomplete="email" /><small v-if="form.errors.email">{{ form.errors.email }}</small></label>
      <label class="wide">{{ $t("আপনার মন্তব্য") }}<textarea v-model.trim="form.comment" class="bz-input" name="comment" rows="4" required maxlength="2000"></textarea><small v-if="form.errors.comment">{{ form.errors.comment }}</small></label>
      <!-- people do not see this one, robots fill it in -->
      <input v-model="form.website" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position: absolute; left: -9999px" />
      <button class="bz-btn" :disabled="form.processing">{{ form.processing ? $t("অপেক্ষা করুন…") : $t("মন্তব্য পাঠান") }}</button>
    </form>
  </section>
</template>

<script setup>
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import BlockTitle from "./BlockTitle.vue";
import { localDigits } from "../../../../Shared/i18n.js";
import { ago } from "../news.js";

const props = defineProps({ slug: { type: String, required: true }, comments: { type: Array, default: () => [] } });
const form = useForm({ name: "", email: "", comment: "", website: "" });
const sent = ref(false);
const send = () => form.post(`/news/${props.slug}/comment`, { preserveScroll: true, preserveState: true, onSuccess: () => { sent.value = true; form.reset("comment"); } });
</script>

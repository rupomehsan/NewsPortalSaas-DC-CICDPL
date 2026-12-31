<template>
  <Shell :title="$t('যোগাযোগ')" :description="$t('ফোন, WhatsApp, Messenger বা ইমেইল: যেভাবে সুবিধা, সেভাবেই {name}-এর সঙ্গে কথা বলুন।', { name: s.site_name || '' })">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('যোগাযোগ') }]" />

    <section class="bz-wrap bz-section">
      <header class="bz-cthead">
        <h1 class="bz-pagehead">{{ $t("যোগাযোগ করুন") }}</h1>
        <p>{{ $t("অর্ডার, পণ্য বা ডেলিভারি নিয়ে যেকোনো প্রশ্নে আমরা পাশে আছি।") }}</p>
      </header>

      <!-- every way to reach the shop that the owner has filled in -->
      <ul v-if="ways.length" class="bz-ways">
        <li v-for="w in ways" :key="w.key" :class="w.key">
          <span class="ico"><i :class="w.icon" aria-hidden="true"></i></span>
          <div>
            <h2>{{ w.title }}</h2>
            <p v-if="w.note">{{ w.note }}</p>
            <a v-for="l in w.links" :key="l.href" :href="l.href" v-bind="/^http/.test(l.href) ? { target: '_blank', rel: 'noopener' } : {}">{{ l.text }}</a>
          </div>
        </li>
      </ul>

      <div class="bz-ctgrid" :class="{ one: !hasSide }">
        <div class="bz-ctbox">
        <template v-if="sent">
          <h2>{{ $t("মেসেজ পাঠানো হয়েছে") }}</h2>
          <p class="sub" role="status">{{ $t("ধন্যবাদ! আমরা শিগগিরই আপনার সঙ্গে যোগাযোগ করব।") }}</p>
          <Link href="/shop" class="bz-btn lg">{{ $t("সব পণ্য") }}</Link>
        </template>
        <template v-else>
          <h2>{{ $t("আমাদের লিখুন") }}</h2>
          <p class="sub">{{ $t("প্রশ্ন, অভিযোগ বা পাইকারি অর্ডার, যা-ই হোক জানান।") }}</p>
          <form @submit.prevent="submit">
            <label class="bz-field"><span class="req-text">{{ $t("নাম") }}</span>
              <input v-model.trim="form.name" class="bz-input" name="name" required maxlength="120" autocomplete="name" />
              <small v-if="form.errors.name" class="bz-error">{{ form.errors.name }}</small>
            </label>
            <label class="bz-field"><span class="req-text">{{ $t("মোবাইল নম্বর") }}</span>
              <input v-model.trim="form.phone" class="bz-input" name="phone" required type="tel" inputmode="tel" autocomplete="tel" placeholder="01XXXXXXXXX" />
              <small v-if="form.errors.phone" class="bz-error">{{ form.errors.phone }}</small>
            </label>
            <label class="bz-field"><span class="req-text">{{ $t("কী বিষয়ে") }}</span>
              <select v-model="form.topic" class="bz-input" name="topic">
                <option value="question">{{ $t("প্রশ্ন") }}</option><option value="complaint">{{ $t("অভিযোগ") }}</option><option value="wholesale">{{ $t("পাইকারি") }}</option><option value="other">{{ $t("অন্যান্য") }}</option>
              </select>
            </label>
            <label class="bz-field"><span class="req-text">{{ $t("আপনার মেসেজ") }}</span>
              <textarea v-model.trim="form.message" class="bz-input" name="message" required minlength="5" maxlength="2000" rows="5"></textarea>
              <small v-if="form.errors.message" class="bz-error">{{ form.errors.message }}</small>
            </label>
            <!-- people do not see this one, robots fill it in -->
            <input v-model="form.website" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position: absolute; left: -9999px" />
            <button class="bz-btn lg block" :disabled="form.processing">{{ form.processing ? $t("অপেক্ষা করুন…") : $t("মেসেজ পাঠান") }}</button>
          </form>
        </template>
        </div>

        <aside v-if="hasSide" class="bz-ctside">
          <div v-if="s.address || s.hours || contact.fax" class="bz-ctbox">
            <h2>{{ $t("ঠিকানা ও সময়") }}</h2>
            <ul class="bz-ctlist">
              <li v-if="s.address"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ s.address }}</span></li>
              <li v-if="s.hours"><i class="fa-regular fa-clock" aria-hidden="true"></i><span>{{ s.hours }}</span></li>
              <li v-if="contact.fax"><i class="fa-solid fa-fax" aria-hidden="true"></i><span>{{ contact.fax }}</span></li>
            </ul>
            <iframe v-if="mapFrame" class="bz-ctmap" :src="mapFrame" :title="$t('ম্যাপে দেখুন')" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            <a v-if="mapLink" class="bz-btn sm outline" :href="mapLink" target="_blank" rel="noopener"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> {{ $t("ম্যাপে দেখুন") }}</a>
          </div>

          <div v-if="socials.length" class="bz-ctbox">
            <h2>{{ $t("সোশ্যাল মিডিয়ায় আমরা") }}</h2>
            <ul class="bz-ctsocial">
              <li v-for="l in socials" :key="l.key"><a :href="l.url" :class="l.key" target="_blank" rel="noopener"><i :class="l.icon" aria-hidden="true"></i>{{ l.name }}</a></li>
            </ul>
          </div>
        </aside>
      </div>

      <template v-if="contact.outlets?.length">
        <h2 class="bz-ctsub">{{ $t("আমাদের শো-রুম") }}</h2>
        <ul class="bz-ctshops">
          <li v-for="o in contact.outlets" :key="o.id" class="bz-ctbox">
            <h3>{{ o.title }}</h3>
            <ul class="bz-ctlist">
              <li v-if="o.address"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ o.address }}</span></li>
              <li v-if="o.opening"><i class="fa-regular fa-clock" aria-hidden="true"></i><span>{{ o.opening }}</span></li>
              <li v-for="phone in o.phones" :key="phone"><i class="fa-solid fa-phone" aria-hidden="true"></i><a :href="tel(phone)">{{ phone }}</a></li>
            </ul>
          </li>
        </ul>
      </template>

      <p v-if="(shop.info || []).includes('faq')" class="bz-ctfaq">
        <i class="fa-regular fa-circle-question" aria-hidden="true"></i> {{ $t("উত্তরটা হয়তো আগেই লেখা আছে।") }}
        <Link href="/page/faq" class="bz-link">{{ $t("সাধারণ প্রশ্ন") }}</Link>
      </p>
    </section>
  </Shell>
</template>

<script setup>
import { computed, ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import { messengerPage } from "../../../Shared/chat.js";
import { t } from "../../../Shared/i18n.js";
import { isMapEmbed, socialLinks } from "./helpers.js";

const props = defineProps({ shop: Object, contact: { type: Object, default: () => ({}) }, visitor: { type: Object, default: null } });
const s = computed(() => props.shop.settings || {});
const tel = (phone) => `tel:${String(phone).replace(/[^\d+]/g, "")}`;

const ways = computed(() => {
  const chat = messengerPage(s.value.messenger) || messengerPage(s.value.facebook);
  const phones = props.contact.phones || [];
  const emails = props.contact.emails || [];
  const hello = encodeURIComponent(t("আসসালামু আলাইকুম, আমি কিছু জানতে চাই।"));
  return [
    { key: "call", icon: "fa-solid fa-phone", title: t("ফোন করুন"), note: s.value.hours, links: phones.map((p) => ({ text: p, href: tel(p) })) },
    { key: "whatsapp", icon: "fa-brands fa-whatsapp", title: "WhatsApp", note: t("সরাসরি চ্যাট করুন"), links: s.value.whatsapp ? [{ text: `+${s.value.whatsapp}`, href: `https://wa.me/${s.value.whatsapp}?text=${hello}` }] : [] },
    { key: "messenger", icon: "fa-brands fa-facebook-messenger", title: "Messenger", note: t("Facebook থেকে মেসেজ দিন"), links: chat ? [{ text: t("চ্যাট শুরু করুন"), href: `https://m.me/${chat}` }] : [] },
    { key: "telegram", icon: "fa-brands fa-telegram", title: "Telegram", note: t("সরাসরি চ্যাট করুন"), links: /^https?:/.test(s.value.telegram || "") ? [{ text: t("চ্যাট শুরু করুন"), href: s.value.telegram }] : [] },
    { key: "email", icon: "fa-regular fa-envelope", title: t("ইমেইল"), note: t("বিস্তারিত লিখে পাঠান"), links: emails.map((e) => ({ text: e, href: `mailto:${e}` })) },
  ].filter((w) => w.links.length);
});

/* Telegram has its own card above */
const socials = computed(() => socialLinks(s.value).filter((l) => l.key !== "telegram"));

/* the owner's own map, else a map of the address */
const byAddress = computed(() => (s.value.address ? encodeURIComponent(s.value.address) : ""));
const mapFrame = computed(() => (isMapEmbed(props.contact.map) ? props.contact.map : !props.contact.map && byAddress.value ? `https://www.google.com/maps?q=${byAddress.value}&output=embed` : ""));
const mapLink = computed(() => (props.contact.map && !isMapEmbed(props.contact.map) ? props.contact.map : byAddress.value && `https://www.google.com/maps/search/?api=1&query=${byAddress.value}`));
const hasSide = computed(() => !!(s.value.address || s.value.hours || props.contact.fax || socials.value.length));

const form = useForm({ name: props.visitor?.name || "", phone: props.visitor?.phone || "", topic: "question", message: "", website: "" });
const sent = ref(false);
const submit = () => form.post("/contact", { preserveScroll: true, onSuccess: () => (sent.value = true) });
</script>

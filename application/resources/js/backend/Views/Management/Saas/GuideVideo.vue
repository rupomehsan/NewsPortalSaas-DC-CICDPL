<template>
  <div v-if="embed || file" class="gv">
    <iframe v-if="embed" :src="embed" :title="title" loading="lazy" allow="fullscreen; picture-in-picture; encrypted-media" allowfullscreen></iframe>
    <video v-else :src="file" controls preload="metadata" playsinline></video>
  </div>
  <a v-else-if="/^https?:\/\//i.test(url || '')" class="btn btn-light btn-sm" :href="url" target="_blank" rel="noopener"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> <span>Watch the video</span></a>
</template>

<script>
/** A YouTube, Vimeo or mp4 link plays here; any other link opens in a new tab. */
export default {
  props: { url: { type: String, default: "" }, title: { type: String, default: "" } },
  computed: {
    embed() {
      const yt = /(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/|v\/))([\w-]{11})/.exec(this.url || "");
      if (yt) return `https://www.youtube-nocookie.com/embed/${yt[1]}`;
      const vimeo = /vimeo\.com\/(?:video\/)?(\d+)/.exec(this.url || "");
      return vimeo ? `https://player.vimeo.com/video/${vimeo[1]}` : "";
    },
    file() {
      return /^https?:\/\/\S+\.(mp4|webm)(\?|$)/i.test(this.url || "") ? this.url : "";
    },
  },
};
</script>

<style scoped>
.gv { aspect-ratio: 16 / 9; width: 100%; max-width: 760px; border-radius: 10px; overflow: hidden; background: #000; }
.gv iframe, .gv video { width: 100%; height: 100%; border: 0; display: block; }
</style>

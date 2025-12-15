<script setup lang="ts">defineProps<{ title: string; description?: string }>();</script><template><div><h3>{{ title }}</h3><p v-if="description">{{ description }}</p></div></template>

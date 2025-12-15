<script setup lang="ts">import { Head } from "@inertiajs/vue3"; defineProps<{ title?: string; breadcrumbs?: any[] }>();</script><template><div><Head :title="title" /><slot /></div></template>

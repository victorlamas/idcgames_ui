<template>
    <img v-if="source" :src="source" alt="" aria-hidden="true" class="fi navbar-flag" @error="useOriginal">
    <span v-else class="fi" :class="original ? 'fi-' + code : null" aria-hidden="true"></span>
</template>

<script setup>
import { ref, watchEffect } from 'vue'

const props = defineProps({ code: { type: String, required: true } })
const optimized = import.meta.glob('./flags/*.webp', { query: '?url', import: 'default' })
const source = ref(null)
const original = ref(false)

function useOriginal() {
    source.value = null
    original.value = true
}

watchEffect(onCleanup => {
    const load = optimized['./flags/' + props.code + '.webp']
    source.value = null
    original.value = !load
    if (!load) return

    let current = true
    onCleanup(() => { current = false })
    load().then(
        url => { if (current) source.value = url },
        () => { if (current) useOriginal() },
    )
})
</script>

<style scoped>
.navbar-flag {
    height: 1em;
    object-fit: contain;
}
</style>

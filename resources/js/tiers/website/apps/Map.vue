<script setup lang="ts">
type Props = {
    location: string

}
const { location } = defineProps<Props>()
console.log('location', location);
</script>
<template>
    <div class="map-container">
        <iframe
            width="600"
            height="450"
            style="border:0"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            :src="`https://www.google.com/maps/embed/v1/place?key=AIzaSyDUPv8Jn5mDY8HhBsrMRnvAwiPp2nZ3fE8&q=${location}&q=Space+Needle,Seattle+WA`"
        ></iframe>
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper, { Autoplay } from 'swiper';

type Props = {
    list: any[]
}

const props = defineProps<Props>()


const swiper = ref<any>(null)
const swiperElt = ref<any>(null);


onMounted(() => {

    swiper.value = new Swiper(swiperElt.value, {
        modules: [Autoplay],
        slidesPerView: 1,
        slidesPerGroup: 1,
        loop: false,
        speed: 1200,
        effect: 'fade',
        autoplay: {
            delay: 2500,
            pauseOnMouseEnter: false,
        },
        // spaceBetween: 15,
        breakpoints: {
            0: {
                slidesPerView: 1.3,
                slidesPerGroup: 1,
            },
            768: {
                slidesPerView: 2.6,
                slidesPerGroup: 1,
            },
            992: {
                slidesPerView: 3.25,
                slidesPerGroup: 1,
            }
        }
    });
})
</script>
<style scoped lang="scss"></style>
<template>
    <div ref="swiperElt" class="swiper projects-swiper">
        <div class="swiper-wrapper">
            <div v-if="props.list.length > 0" v-for="(item, i) in props.list" :key="i" class="swiper-slide">
                <a :href="item.url" class="content">
                    <div class="img">
                        <img :src="item.attrs.thumbnail.url" alt="lavajet">
                    </div>
                    <p>{{ item.local.title }}</p>
                    <div class="overlay"></div>
                </a>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import Swiper, { Autoplay } from 'swiper';
import { metadata } from '@/lib/metadata';

type Props = {
    images: any[],
    default: any,
}
const props = defineProps<Props>();
const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const baseUrl = metadata()?.url?.base.absolute;


onMounted(() => {
    swiper.value = new Swiper(swiperElt.value, {
        modules: [Autoplay],
        slidesPerView: 3,
        spaceBetween: 30,
        slidesPerGroup: 2,
        loopedSlides: 3,
        loop: true,
        speed: 1500,
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        autoplay: {
            delay: 3500,
            pauseOnMouseEnter: false,
        },
        breakpoints: {
            576: {
                slidesPerView: 3,
                loopedSlides: 3,
            },
            768: {
                slidesPerView: 4,
                loopedSlides: 4,
            },
            992: {
                slidesPerView: 5,
                loopedSlides: 5,
            }
        }
    });

})

const goToNextSlide = () => {
    if (swiper.value) {
        swiper.value.slideNext();
    }
};

const goToPrevSlide = () => {
    if (swiper.value) {
        swiper.value.slidePrev();
    }
};

</script>
<style scoped lang="scss">
.swiper {

    .swiper-wrapper {
        align-items: center;
        cursor: pointer;

        .swiper-slide {
            display: flex;

            .cont {
                margin: auto;
                display: flex;

                img {
                    margin: auto;
                    max-width: 90%;
                    object-fit: contain;
                }
            }
        }
    }
}
</style>
<template>
    <div class="head"  data-aos="fade">
        <div class="title">
            <h1>{{ props.default.attrs.partners_title }}</h1>
        </div>
        <div class="navs">
            <p>{{ props.default.attrs.partners_light_text }}</p>
            <div class="prev" @click="goToPrevSlide()">
                <img :src="baseUrl + '/images/slide-prev.svg'" alt="">
            </div>
            <div class="next" @click="goToNextSlide()">
                <img :src="baseUrl + '/images/slide-next.svg'" alt="">
            </div>
        </div>
    </div>
    <div v-if="props.images.length > 0" ref="swiperElt" class="swiper projects-swiper" data-aos="fade">
        <div class="swiper-wrapper">
            <div v-for="(image, i) in props.images" :key="i" class="swiper-slide">
                <div class="cont">
                    <img :src="image.url" alt="img">
                </div>
            </div>
            <div v-for="(image, i) in props.images" :key="i" class="swiper-slide">
                <div class="cont">
                    <img :src="image.url" alt="img">
                </div>
            </div>
        </div>
    </div>
</template>
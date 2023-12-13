<script setup lang="ts">
import { ref, onMounted } from 'vue';
import Swiper, { Pagination } from 'swiper';
import { nl2br } from '@/lib/helper/strings';

type Props = {
    says: any[]
}
const {
    says
} = defineProps<Props>();

const swiper = ref<any>(null)
const swiperElt = ref<any>(null)
const swiperPagination = ref<any>(null)

onMounted(() => {
    console.log(says);

    swiper.value = new Swiper(swiperElt.value, {
        modules: [Pagination],
        slidesPerGroup: 1,
        speed: 500,
        spaceBetween: 0,
        slidesPerView: 1,
        pagination: {
            el: swiperPagination.value,
            type: 'bullets',
            clickable: true,
        }
    });
})
</script>
<template>
    <div ref="swiperElt" class="swiper says-swiper">
        <div v-if="says.length > 0" class="swiper-wrapper">
            <template v-for="(say, i) in says" :key="i">
                <div class="swiper-slide">
                    <div class="row">
                        <div class="col col-12 col-md-4">
                            <div class="img">
                                <img :src="say.attrs.image.url" alt="pp">
                            </div>
                        </div>
                        <div class="col col-12 col-md-8">
                            <div class="cont">

                                <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M15.4351 4.6472C9.34624 8.58721 6.38952 12.6535 6.38952 19.4475C6.79043 19.3212 7.14123 19.3212 7.49203 19.3212C10.6743 19.3212 13.7563 21.4933 13.7563 25.4081C13.7563 29.4743 11.1754 32 7.49203 32C2.73121 32 0 28.161 0 21.266C0 11.6685 4.38497 4.77348 12.5786 0L15.4351 4.6472ZM32.9749 4.6472C26.8861 8.58721 23.9294 12.6535 23.9294 19.4475C24.3303 19.3212 24.6811 19.3212 25.0319 19.3212C28.2141 19.3212 31.2961 21.4933 31.2961 25.4081C31.2961 29.4743 28.7153 32 25.0319 32C20.2961 32 17.5649 28.161 17.5649 21.266C17.5649 11.6685 21.9499 4.77348 30.1435 0L33 4.6472H32.9749Z"
                                        fill="black" />
                                </svg>

                                <p>{{ nl2br(say.attrs.say) }}</p>
                                <div class="after">
                                    <h3><b>John Smith</b> - Executive Chief</h3>
                                    <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M17.5649 27.3528C23.6538 23.4128 26.6105 19.3465 26.6105 12.5525C26.2096 12.6788 25.8588 12.6788 25.508 12.6788C22.3257 12.6788 19.2437 10.5067 19.2437 6.59195C19.2437 2.52565 21.8246 0 25.508 0C30.2688 0 33 3.83899 33 10.734C33 20.3315 28.615 27.2265 20.4214 32L17.5649 27.3528ZM0.0250587 27.3528C6.1139 23.4128 9.07062 19.3465 9.07062 12.5525C8.6697 12.6788 8.31891 12.6788 7.96811 12.6788C4.78588 12.6788 1.70387 10.5067 1.70387 6.59195C1.70387 2.52565 4.28474 0 7.96811 0C12.7039 0 15.4351 3.83899 15.4351 10.734C15.4351 20.3315 11.0501 27.2265 2.85649 32L0 27.3528H0.0250587Z"
                                            fill="black" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div ref="swiperPagination" class="swiper-pagination"></div>
    </div>
</template>
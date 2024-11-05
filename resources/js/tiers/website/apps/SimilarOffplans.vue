<script setup lang="ts">
import { ref, onMounted, nextTick, Teleport } from 'vue';
import Swiper, { Autoplay } from 'swiper';
import { metadata } from '@/lib/metadata';
import { api } from '@/lib/api';
import { numberWithCommas } from '@/lib/helper/numbers';
import { addToWishlist } from '@/lib/helper/property';
import { nl2br } from '@/lib/helper/strings';

type Props = {
    developer: string,
    listing: number
}
const props = defineProps<Props>();
const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const baseUrl = metadata()?.url?.base.absolute;
const apartments = ref<any[]>([]);
const popup = ref<boolean>(false)
const fetchLatestApartments = () => {
    api().post('/similar-offplans', { developer: props.developer, listing: props.listing }).then(({ data }: any) => {
        apartments.value = data;

        nextTick(() => {
            create()
        })
    });
};

fetchLatestApartments();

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

const create = () => {
    swiper.value = new Swiper(swiperElt.value, {
        slidesPerGroup: 1,
        speed: 1500,
        effect: 'fade',
        spaceBetween: 15,
        autoHeight: true,
        breakpoints: {
            0: {
                slidesPerView: 1.4,
            },
            768: {
                slidesPerView: 3,
            },
            992: {
                slidesPerView: 4,
            }
        }
    });
}

</script>
<style scoped lang="scss">
.swiper {

    .swiper-wrapper {
        align-items: center;
        cursor: pointer;

        .swiper-slide {
            display: flex;

            .apapartment {
                .image {
                    .purpose {
                        p {
                            text-transform: capitalize;
                        }
                    }
                }
            }

            .cont {
                display: flex;

                p {
                    max-height: 10.5em;
                    overflow: hidden;
                    line-height: 1.5;
                    display: -webkit-box;
                    -webkit-box-orient: vertical;
                    -webkit-line-clamp: 8;
                    text-overflow: ellipsis;
                }

            }
        }
    }
}
</style>
<template>
    <div
        class="container"
        v-if="apartments.length > 0"
    >
        <div
            class="head"
            data-aos="fade"
        >
            <div class="title">
                <h1>More from similar developer</h1>
            </div>
            <div class="navs">
                <div
                    class="prev"
                    @click="goToPrevSlide()"
                >
                    <img
                        :src="baseUrl + '/images/slide-prev.svg'"
                        alt=""
                    >
                </div>
                <div
                    class="next"
                    @click="goToNextSlide()"
                >
                    <img
                        :src="baseUrl + '/images/slide-next.svg'"
                        alt=""
                    >
                </div>
            </div>
        </div>
        <div
            class="swiper listings-swiper"
            ref="swiperElt"
            data-aos="fade"
        >
            <div
                v-if="apartments.length > 0"
                class="swiper-wrapper"
            >
                <div
                    v-for="(offplan, i) in apartments"
                    :key="i"
                    class="swiper-slide"
                >
                    <a :href="offplan?.url">
                        <div
                            class="offplan"
                            data-aos="fade-up"
                        >
                            <div class="image">
                                <!-- Image Handling with Fallback -->
                                <template v-if="offplan.attrs.photos && offplan.attrs.photos.split(',').length > 0 && offplan.attrs.photos.split(',')[0] !== ''">
                                    <img
                                        class="img"
                                        :src="offplan.attrs.photos.split(',')[0]"
                                        alt=""
                                    >
                                </template>
                                <template v-else-if="Array.isArray(offplan.attrs.images) && offplan.attrs.images.length > 0">
                                    <img
                                        class="img"
                                        :src="offplan.attrs.images[0]?.image?.url"
                                        alt=""
                                    >
                                </template>
                            </div>
                            <div class="content">
                                <div class="white-area">
                                    <!-- Developer Logo with Fallback -->
                                    <img
                                        :src="offplan.attrs.developerLogo?.url || '/path/to/default-logo.png'"
                                        alt=""
                                    >
                                </div>
                                <div class="cont">
                                    <h3>{{ offplan.local.title }}</h3>
                                    <div class="location">
                                        <div class="icon"></div>
                                        <div>{{ offplan.attrs.region }}</div>
                                    </div>
                                    <div class="details">
                                        <div class="detail">
                                            <div class="title">Developer:</div>
                                            <div class="result">{{ offplan.attrs.developer }}</div>
                                        </div>
                                        <div class="detail">
                                            <div class="title">Price:</div>
                                            <div class="result">AED {{ offplan.attrs.price }}</div>
                                        </div>
                                        <div class="detail">
                                            <div class="title">Handover Date:</div>
                                            <div class="result">{{ offplan.attrs.handoverTime }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>
>

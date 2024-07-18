<script setup lang="ts">
import { ref, onMounted, nextTick, Teleport } from 'vue';
import Swiper, { Autoplay } from 'swiper';
import { metadata } from '@/lib/metadata';
import { api } from '@/lib/api';
import { numberWithCommas } from '@/lib/helper/numbers';
import { addToWishlist } from '@/lib/helper/property';

type Props = {
    categories: any,
    wishlistItems: any[]
}
const props = defineProps<Props>();
const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const baseUrl = metadata()?.url?.base.absolute;
const apartments = ref<any[]>([]);
const popup = ref<boolean>(false)
const fetchLatestApartments = () => {
    api().post('/similar-properties', { categories: props.categories }).then(({ data }: any) => {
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


            }
        }
    }
}
</style>
<template>
    <div class="container">
        <div class="head" data-aos="fade">
            <div class="title">
                <h1>Similar Properties</h1>
            </div>
            <div class="navs">
                <p>> Explore Similar Properties</p>
                <div class="prev" @click="goToPrevSlide()">
                    <img :src="baseUrl + '/images/slide-prev.svg'" alt="">
                </div>
                <div class="next" @click="goToNextSlide()">
                    <img :src="baseUrl + '/images/slide-next.svg'" alt="">
                </div>
            </div>
        </div>
        <div class="swiper listings-swiper" ref="swiperElt" data-aos="fade">
            <div v-if="apartments.length > 0" class="swiper-wrapper">
                <div v-for="(apartment, i) in apartments" :key="i" class="swiper-slide">
                    <div class="apartment">
                        <a :href="apartment.url">
                            <div class="image">
                                <template
                                    v-if="apartment.attrs.photos != null && apartment.attrs.photos.split(',').length > 0 && apartment.attrs.photos.split(',')[0] != ''">
                                    <img class="img" :src="apartment.attrs.photos.split(',')[0]" alt="">
                                </template>
                                <template v-else>
                                    <template v-if="apartment.attrs.images">
                                        <img class="img" :src="apartment.attrs.images[0].image.url" alt="">
                                    </template>
                                </template>
                                <div class="purpose">
                                    <p>{{ apartment.listingType.toLowerCase() }}</p>
                                    <img :src="baseUrl + '/images/purposeTab.svg'" alt="">
                                </div>
                                <div class="favorite" @click="addToWishlist(apartment.id, $event)">
                                    <svg width="20" height="19" viewBox="0 0 20 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        :class="{ 'active': props.wishlistItems.includes(apartment.id) }">
                                        <path
                                            d="M10 18.35L8.55 17.05C6.86667 15.5333 5.475 14.225 4.375 13.125C3.275 12.025 2.4 11.0373 1.75 10.162C1.1 9.28733 0.646 8.48333 0.388 7.75C0.13 7.01667 0.000666667 6.26667 0 5.5C0 3.93333 0.525 2.625 1.575 1.575C2.625 0.525 3.93333 0 5.5 0C6.36667 0 7.19167 0.183333 7.975 0.55C8.75833 0.916667 9.43333 1.43333 10 2.1C10.5667 1.43333 11.2417 0.916667 12.025 0.55C12.8083 0.183333 13.6333 0 14.5 0C16.0667 0 17.375 0.525 18.425 1.575C19.475 2.625 20 3.93333 20 5.5C20 6.26667 19.8707 7.01667 19.612 7.75C19.3533 8.48333 18.8993 9.28733 18.25 10.162C17.6 11.0373 16.725 12.025 15.625 13.125C14.525 14.225 13.1333 15.5333 11.45 17.05L10 18.35Z"
                                            fill="white" />
                                    </svg>
                                </div>
                            </div>
                            <div class="content">
                                <div class="white-area">
                                    <p class="type">{{ apartment.propertyType.toLowerCase() }}</p>
                                    <p class="area">{{ apartment.attrs.size }} sq.ft</p>
                                </div>
                                <div class="cont">
                                    <h3>{{ apartment.local.title }}</h3>
                                    <p>{{ apartment.attrs.community }}</p>
                                </div>
                            </div>
                            <div class="feet">
                                <div class="rooms">
                                    <p class="bedrooms">{{ apartment.attrs.bedRooms }}</p>
                                    <p class="bathrooms">{{ apartment.attrs.bathrooms }}</p>
                                </div>
                                <div class="price">
                                    <template v-if="apartment.listingType == 'SELL'">
                                        <template v-if="apartment.attrs.priceType && apartment.attrs.priceType != ''">
                                            <h4>AED {{ numberWithCommas(apartment.attrs.price) }} / {{
                    apartment.attrs.priceType
                }}</h4>
                                        </template>
                                        <template v-else>
                                            <h4>AED {{ numberWithCommas(apartment.attrs.price) }}</h4>
                                        </template>
                                    </template>
                                    <template v-else>
                                        <h4>AED {{ numberWithCommas(apartment.attrs.price) }} / {{
                                            apartment.attrs.priceType }}
                                        </h4>
                                    </template>
                                    <a :href="apartment.url"></a>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
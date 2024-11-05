<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper, { Navigation, Pagination } from 'swiper';
import Modal from '@/modules/bootstrap/components/Modal.vue';


type Props = {
    listing: any;
}

const { listing } = defineProps<Props>();
console.log('listing model', listing);

const modalElt = ref<any>(null);
const open = () => {

    if (
        listing.attrs.floorPlans &&
        listing.attrs.floorPlans.some((photo: any) => photo.planImages && photo.planImages !== '')
    ) {
        modalElt.value?.open();
    } else {
        console.log('No valid images found to display');
    }
}

onMounted(() => {
    new Swiper('#modal-swiper', {
        modules: [Pagination, Navigation],
        slidesPerGroup: 1,
        speed: 500,
        spaceBetween: 0,
        slidesPerView: 1,
        pagination: {
            el: '#modal-swiper-pagination',
            type: 'bullets',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
})


</script>

<template>
    <div
        class="fit-layout-row"
        id="layout"
        @click="open"
    ></div>
    <Modal
        ref="modalElt"
        noHeader
        noFooter
        fullscreen
        addClose
        class="clickyOne"
    >
        <div
            :id="'modal-swiper'"
            class="swiper listings-swiper"
        >
            <div
                v-if="listing.attrs.floorPlans != null"
                class="swiper-wrapper"
            >
                <template
                    v-for="(photo, i) in listing.attrs.floorPlans"
                    :key="i"
                >
                    <div
                        v-if="photo.planImages != ''"
                        class="swiper-slide"
                    >
                        <img
                            :src="photo.planImages"
                            alt="img"
                        >
                    </div>
                </template>

            </div>
            <div
                :id="'modal-swiper-pagination'"
                class="swiper-pagination"
            ></div>

        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </Modal>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper, { Navigation, Pagination } from 'swiper';
import Modal from '@/modules/bootstrap/components/Modal.vue';


type Props = {
    listing: any
}
const {
    listing,
} = defineProps<Props>();

const modalElt = ref<any>(null)


const open = () => {
    if ((listing.attrs.photos && listing.attrs.photos.length > 0)) {
        modalElt.value?.open();
    } else {
        console.log('No valid images found to display');
    }
};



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
<style scoped lang="scss"></style>
<template>
    <div
        class="fit-row"
        @click="open"
    ></div>
    <Modal
        ref="modalElt"
        noHeader
        noFooter
        fullscreen
        addClose
        class="clickyOne"
        v-if="listing.attrs.photos || (listing.attrs.images && listing.attrs.images.length > 0)"
    >
        <div
            :id="'modal-swiper'"
            class="swiper listings-swiper"
        >
            <div
                v-if="(listing.attrs.photos && listing.attrs.photos.split(',').length > 0) || (listing.attrs.images && listing.attrs.images.length > 0)"
                class="swiper-wrapper"
            >

                <template v-if="listing.attrs.photos">
                    <template
                        v-for="(photo, i) in listing.attrs.photos.split(',')"
                        :key="i"
                    >
                        <div
                            v-if="photo.trim() !== ''"
                            class="swiper-slide"
                        >
                            <img
                                :src="photo.trim()"
                                alt="img"
                            >
                        </div>
                    </template>
                </template>


                <template v-if="listing.attrs.images && listing.attrs.images.length > 0">
                    <div
                        v-for="(row, i) in listing.attrs.images"
                        :key="i + (listing.attrs.photos ? listing.attrs.photos.split(',').length : 0)"
                    >
                        <img
                            v-if="row && row.image.url != ''"
                            :src="row.image.url"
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

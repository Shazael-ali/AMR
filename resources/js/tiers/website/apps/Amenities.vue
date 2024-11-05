<!-- <script setup lang="ts">
import { onMounted, ref, inject } from 'vue';
import { Splide, SplideSlide } from "@splidejs/vue-splide"
import "@splidejs/vue-splide/css"
import "@splidejs/vue-splide/css/core"
// import Swiper, { Navigation, Pagination, Autoplay } from 'swiper';

// import 'swiper/swiper-bundle.css'; // Make sure to import Swiper styles
// import { contentHeight } from '../../../lib/helper/html';
// import DropdownDivider from '@/modules/bootstrap/components/DropdownDivider.vue';


// const swiper = ref<any>(null);
// const swiperElt = ref<any>(null);

// onMounted(() => {

//     swiper.value = new Swiper(swiperElt.value, {
//         modules: [Navigation],
//         navigation: {
//             nextEl: '.swiper-button-next',
//             prevEl: '.swiper-button-prev',
//         },
//         slidesPerView: 3, // Keep it simple for testing
//     });
// });
</script>

<!-- <template>
    <div class="amenities">
        <div
            ref="swiperElt"
            class="swiper listings-swiper"
        >
            <div class="swiper-wrapper">
                <div class="swiper-slide ">
                    <div class="const">
                        <div>
                            <p>
                                Private Graden / Lawn or Graden
                            </p>

                        </div>

                    </div>

                </div>
                <div class="swiper-slide amenities">
                    <div class="const">
                        <div>
                            <p>
                                Private Graden / Lawn or Graden
                            </p>

                        </div>
                    </div>

                </div>
                <div class="swiper-slide amenities">
                    <div class="const">
                        <div>
                            <p>
                                Near to shooping mall
                            </p>

                        </div>
                    </div>

                </div>
                <div class="swiper-slide amenities">
                    <div class="const">
                        <div>
                            <p>
                                centrally Air-Conditioned
                            </p>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class='arrows'>
            <div class="swiper-button-next custom-next"></div>
            <div class="swiper-button-prev custom-prev"></div>
        </div>
    </div>

</template> -->

<script setup lang="ts">
import { computed, ref, onMounted } from 'vue';
import { Splide, SplideSlide } from "@splidejs/vue-splide"
import "@splidejs/vue-splide/css"
import "@splidejs/vue-splide/css/core"

type Props = {
    amenities: any


}
import AOS from "aos";

onMounted(() => {
    AOS.init();
})

const { amenities } = defineProps<Props>()


const amenitiesList = computed(() => {
    if (typeof amenities.attrs.amenities === 'string') {
        return amenities.attrs.amenities.split(',').map(item => item.trim());
    }
    return Array.isArray(amenities.attrs.amenities) ? amenities.attrs.amenities : [];
});

const splide = ref();



const slideLeft = () => {
    splide.value.go('-1');
};
const slideRight = () => {
    splide.value.go('+1');

};
</script>


<template>
    <div class="splide-conatiner">
        <Splide
            ref="splide"
            data-splide='{"type":"loop","perPage":3
            , "arrows": false ,
        "pauseOnHover": false,  "disableOnInteraction": false ,"pagination": false,"gap":8}'
            class="width-splide"
            data-aos="fade-right"
            data-aos-duration="3000"
        >



            <SplideSlide
                v-for="item in amenitiesList"
                :key="item.id"
                class="amenities-slide"
            >
                <div class="edge">
                    <div class="title">
                        <p>{{ item }} </p>
                    </div>
                </div>

            </SplideSlide>



        </Splide>

        <div class="container-arrow">
            <div class="arrow">
                <div class="pagination">
                    <div
                        class="arrow-left"
                        @click="slideLeft()"
                    ></div>
                    <div
                        class="arrow-right"
                        @click="slideRight()"
                    ></div>

                </div>

            </div>
        </div>
    </div>


</template>
<style lang="scss">
@import "@scss/bootstrap";


.splide__slide {
    @include max-screen(990px) {
        width: 57% !important;
    }

}

.edge {
    font-size: 20px;
    background-image: url("#{$imagesPath}/background-slider.png");
    background-size: contain;
    background-repeat: no-repeat;
    width: 100%;
    height: 160px;
    font-weight: 600;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-right: 30%;

    @include max-screen(990px) {
        font-size: 15px;
    }

    .title {
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;

    }
}

.container-arrow {

    display: flex;
    justify-content: space-around;
    margin-top: 30px;

    .arrow {
        display: flex;


        @include max-screen(750px) {
            display: none;
        }

        .pagination {
            display: flex;

            justify-content: center;
            margin: 20px auto;

            .arrow-left {
                background: url("#{$imagesPath}/arrow-left-icon.svg") no-repeat left center;
                width: 50px;
                margin-bottom: 15px;
                height: 40px;
                background-size: contain;
                margin: 0 5px;
            }

            .arrow-right {
                background: url("#{$imagesPath}/arrow-right-icon.svg") no-repeat left center;
                width: 50px;
                margin-bottom: 15px;
                height: 40px;
                background-size: contain;
                margin: 0 5px;



            }
        }
    }
}
</style>

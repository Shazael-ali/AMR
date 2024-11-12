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
            data-splide='{"perPage":3
            ,"arrows": false ,
             "pauseOnHover": false,
             "disableOnInteraction": false ,
             "pagination": false,"gap":8}'
            class="width-splide"
            data-aos="fade-right"
            data-aos-duration="3000"
        >

            <SplideSlide
                v-for="item in amenitiesList"
                :key="item.id"
                class="amenities-slide"
            >


                <div class="container-edge">
                    <div class="edge">
                        <div class="title">
                            <p>{{ item }} </p>
                        </div>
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
    width: 37% !important;



    @include max-screen(990px) {
        width: 67% !important;
    }

    @include min-screen(1600px) {
        width: 26% !important;
    }

    @include xs {
        width: 90% !important;
    }

    .container-edge {
        width: 360px;
        height: 170px;

        .edge {
            font-size: 20px;
            background-image: url("#{$imagesPath}/backgroud_slider.png");
            background-repeat: no-repeat;
            width: 100%;
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            background-size: contain;

            @include max-screen(1600px) {
                font-size: 17px;
            }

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
                cursor: pointer;
            }

            .arrow-right {
                background: url("#{$imagesPath}/arrow-right-icon.svg") no-repeat left center;
                width: 50px;
                margin-bottom: 15px;
                height: 40px;
                background-size: contain;
                margin: 0 5px;
                cursor: pointer;

            }
        }
    }
}
</style>

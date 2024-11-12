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
    background-repeat: no-repeat;
    width: 100%;
    padding-right: 30%;
    background-size: contain;
    height: 160px;
    font-weight: 600;
    display: flex;
    justify-content: center;
    align-items: center;



    @include max-screen(1600px) {
        background-size: contain;
        height: 142px;
        font-size: 17px;
        padding-right: 10%;
    }

    @include max-screen(990px) {
        font-size: 15px;
    }

    @include max-screen(578px) {
        height: 85px;
        font-size: 11px;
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

<!-- <script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper, { Navigation, Pagination, Autoplay } from 'swiper';
import 'swiper/swiper-bundle.css'; // Make sure to import Swiper styles
import { contentHeight } from '../../../lib/helper/html';
import DropdownDivider from '@/modules/bootstrap/components/DropdownDivider.vue';


const swiper = ref<any>(null);
const swiperElt = ref<any>(null);

onMounted(() => {

swiper.value = new Swiper(swiperElt.value, {
  modules: [Navigation],
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  slidesPerView:3, // Keep it simple for testing
});
});
</script>

<template>
 <div class="amenities">
  <div ref="swiperElt" class="swiper listings-swiper">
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
</script>
<template>

</template>

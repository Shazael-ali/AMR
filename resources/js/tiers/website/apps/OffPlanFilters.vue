<script setup lang="ts">
import { numberWithCommas } from '@/lib/helper/numbers';
import Filter from '../components/OffPlan/Filter.vue';
import MobileFilters from '../components/OffPlan/MobileFilters.vue';

import View from '../components/OffPlan/View.vue';
import { useOffPlaneStore } from '../store/offPlan';
const offPlanStore = useOffPlaneStore();


</script>

<template>
    <div class="container">
        <div class='row'>
            <div class="head">
                <h1>Properties for Offplan</h1>
                <p> {{ numberWithCommas(offPlanStore.total) }} Properties found in</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="offPlanFilters">
                    <Filter />
                </div>

                <div class="offPlanMobileFilters">
                    <MobileFilters />
                </div>

            </div>
            <div class="col-md-12">
                <View />
            </div>

        </div>
    </div>

</template>

<style lang="scss">
@import '@scss/bootstrap';

.offPlanFilters {
    display: block;

    @include max-screen(1600px) {
        display: none;
    }
}

.offPlanMobileFilters {
    display: none;

    @include max-screen(1600px) {
        display: block;
    }
}
</style>

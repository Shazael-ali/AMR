<script setup lang="ts">
import Filter from '../components/OffPlan/Filter.vue';
import MobileFilters from '../components/OffPlan/MobileFilters.vue';

import View from '../components/OffPlan/View.vue';


</script>

<template>
    <div class="container">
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

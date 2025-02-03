<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import { mdiFilterMultiple } from '@/lib/icons';
import { ref } from 'vue';
import Filter from './Filter.vue';

const toggleRef = ref(false);
const toggleFilter = () => {
    toggleRef.value = !toggleRef.value;
    document.body.style.overflow = toggleRef.value ? 'hidden' : '';
};
</script>

<template>
    <div class="mobileFilters">
        <div class="icon my-5">
            <Icon
                :path="mdiFilterMultiple"
                color="dark"
                @click="toggleFilter"
                aria-label="Toggle filters"
            />
        </div>
        <div
            class="sideFilter"
            :class="{ 'active': toggleRef }"
            aria-hidden="!toggleRef"
        >
            <Filter />
        </div>
    </div>
</template>

<style lang="scss">
@import '@scss/bootstrap';

.mobileFilters {
    position: relative;

    .icon {
        float: right;
        cursor: pointer;
    }

    .sideFilter {
        position: fixed;
        right: 0;
        top: 18%;
        width: 400px;
        height: 690px;
        overflow-y: auto;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        background-color: $gray;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        border-radius: 10px 0 0 10px;

        &.active {
            transform: translateX(0);
        }
    }
}
</style>

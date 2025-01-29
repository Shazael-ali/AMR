<script setup lang="ts">
import { onMounted } from 'vue';
import { useOffPlaneStore } from '../../store/offPlan';
const useOFFPlan = useOffPlaneStore()

onMounted(() => {
    // useOFFPlan.applyFilters();
})
</script>

<template>
    <div
        class="container off-plan-container "
        v-if="useOFFPlan.contents.length > 0"
    >
        <div v-for='offPlan in useOFFPlan.contents'>
            <div
                class="offplan"
                data-aos="fade-up"
            >
                <a :href="offPlan.url">
                    <div class="image">
                        <img
                            class="img"
                            :src="offPlan.attrs.photos.split(',')[0]"
                            alt="off plan image"
                            v-if="offPlan.attrs.photos != null && offPlan.attrs.photos.split(',').length > 0 || offPlan.attrs.images && offPlan.attrs.images.length > 0"
                        >
                        <img
                            v-else
                            :src="offPlan.attrs.images[0].image.url"
                        >
                    </div>
                    <div class="content">
                        <div class="white-area">
                            <img
                                v-if="offPlan.attrs.developerLogo.url"
                                :src="offPlan.attrs.developerLogo.url"
                                alt=""
                            >
                            <img
                                v-else
                                :src="offPlan.attrs.developerLogo"
                            >
                        </div>
                        <div class="cont">
                            <h3>{{ offPlan.local.title }}</h3>
                            <div
                                class="location"
                                v-if="offPlan.attrs.region"
                            >
                                <div class="icon"></div>
                                <div>{{ offPlan.attrs.region }}</div>
                            </div>
                            <div class="details">
                                <div
                                    class="detail"
                                    v-if="offPlan.attrs.developer"
                                >
                                    <div class="title">Developer:</div>
                                    <div class="result">{{ offPlan.attrs.developer }}</div>
                                </div>
                                <div
                                    class="detail"
                                    v-if="offPlan.attrs.price"
                                >
                                    <div class="title">
                                        Starting Price:
                                    </div>

                                    <div class="result">AED
                                        {{ offPlan.attrs.price }}
                                    </div>
                                </div>
                                <div
                                    class="detail"
                                    v-if="offPlan.attrs.handoverTime"
                                >

                                    <div class="title">Handover Date:</div>
                                    <div class="result">{{ offPlan.attrs.handoverTime }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <div
        v-else
        class="text-center message"
    >
        <h1> Can't find your property?<b>Please contact us</b></h1>

    </div>
    <!--Button Load More -->
    <div class="container-loadMore">
        <button
            class="btn-loadMore"
            v-if="useOFFPlan.page < useOFFPlan.pages"
            @click="useOFFPlan.loadMore"
        >
            Load More
        </button>
    </div>

    {{ useOFFPlan.page }}
    {{ useOFFPlan.pages }}

</template>

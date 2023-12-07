<script setup lang="ts">
import { ref } from 'vue';


type Props = {
    offices: any[]
}
const {
    offices
} = defineProps<Props>();

const activeOffice = ref<any>(offices[0])

const setActive = (office: any) => {
    activeOffice.value = office
}

</script>
<template>
    <section class="offices-section">
        <div class="container">
            <h1>Our Offices</h1>
            <div class="row">
                <div class="col col-6 col-md-3">
                    <ul v-if="offices.length > 0">
                        <li v-for="(office, i) in offices" :key="office.id"
                            :class="{ 'active': office.id == activeOffice.id }" @click="setActive(office)">
                            {{ office.local.title }}
                        </li>
                    </ul>
                </div>
                <div class="col col-6 col-md-3">
                    <div v-if="activeOffice" class="details">
                        <div class="detail">
                            <h6>Address</h6>
                            <a :href="activeOffice.attrs.location_link">{{ activeOffice.attrs.address }}</a>
                        </div>
                        <div class="detail">
                            <h6>Phone</h6>
                            <a :href="'tel:' + activeOffice.attrs.phone">{{ activeOffice.attrs.phone }}</a>
                        </div>
                    </div>
                </div>
                <div class="col col-12 col-md-6">
                    <div v-if="activeOffice" class="map">
                        <iframe :src="activeOffice.attrs.map_link" width="600" height="450" style="border:0;" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
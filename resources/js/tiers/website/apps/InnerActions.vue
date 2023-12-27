<script setup lang="ts">
import { addToWishlist } from '@/lib/helper/property';
import Modal from '@/modules/bootstrap/components/Modal.vue';
import { ref, onMounted } from "vue";
import { api } from '@/lib/api';
import { metadata } from '@/lib/metadata';
import { numberWithCommas } from '@/lib/helper/numbers';

type Props = {
    listing: any,
    wishlistItems: any[]
}
const props = defineProps<Props>();
const compareModal = ref<any>(null)
const compareListings = ref<any[]>([])
const searchListings = ref<any[]>([])
const searchInput = ref<any>(null)
const baseUrl = metadata()?.url?.base.absolute;

const compare = () => {
    compareModal.value.open()
}

// const closeCompareModal = (event: MouseEvent) => {
//     if (compareModal.value && !compareModal.value.$el.contains(event.target as Node)) {
//         // Close the modal if the click is outside the modal
//         compareModal.value.close();
//     }
// };

const fetchItems = () => {
    api().post(`/listings-compare`, { listing: props.listing.id }).then(({ data }: any) => {
        compareListings.value = data
    });
}

const search = () => {
    let title = searchInput.value.value
    if (title != '') {
        const filteredListings = compareListings.value.filter(item => {
            return item.local.title.toLowerCase().includes(title.toLowerCase());
        });
        searchListings.value = filteredListings;
    } else {
        searchListings.value = []
    }
}

onMounted(() => {
    // document.addEventListener('click', closeCompareModal);
    fetchItems()
})
</script>
<template>
    <div class="favorite" @click="addToWishlist(props.listing.id, $event)">
        <svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg"
            :class="{ 'active': wishlistItems.includes(props.listing.id) }">
            <path
                d="M10 18.35L8.55 17.05C6.86667 15.5333 5.475 14.225 4.375 13.125C3.275 12.025 2.4 11.0373 1.75 10.162C1.1 9.28733 0.646 8.48333 0.388 7.75C0.13 7.01667 0.000666667 6.26667 0 5.5C0 3.93333 0.525 2.625 1.575 1.575C2.625 0.525 3.93333 0 5.5 0C6.36667 0 7.19167 0.183333 7.975 0.55C8.75833 0.916667 9.43333 1.43333 10 2.1C10.5667 1.43333 11.2417 0.916667 12.025 0.55C12.8083 0.183333 13.6333 0 14.5 0C16.0667 0 17.375 0.525 18.425 1.575C19.475 2.625 20 3.93333 20 5.5C20 6.26667 19.8707 7.01667 19.612 7.75C19.3533 8.48333 18.8993 9.28733 18.25 10.162C17.6 11.0373 16.725 12.025 15.625 13.125C14.525 14.225 13.1333 15.5333 11.45 17.05L10 18.35Z"
                fill="white" />
        </svg>
    </div>
    <div class="compare" @click="compare">
        <svg width="18" height="15" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M13.1752 0.314883C12.734 -0.104961 12.0187 -0.104961 11.5775 0.314883C11.1364 0.734728 11.1364 1.41543 11.5775 1.83527L14.1653 4.28717H1.12513C0.503736 4.28717 8.23921e-08 4.76654 8.23921e-08 5.35787C8.23921e-08 5.9492 0.503736 6.42857 1.12513 6.42857H16.8769C17.3311 6.42641 17.7394 6.16456 17.912 5.76474C18.0882 5.36601 17.995 4.90557 17.6757 4.59768L13.1752 0.314883ZM16.8749 8.57143H1.12312C0.6689 8.57359 0.260598 8.83536 0.0880001 9.23507C-0.0881908 9.63368 0.00502819 10.094 0.324276 10.4018L4.82478 14.6834C5.03604 14.886 5.32362 15 5.62362 15C5.92362 15 6.2112 14.886 6.42246 14.6834C6.63546 14.4824 6.75527 14.2088 6.75527 13.9234C6.75527 13.638 6.63546 13.3644 6.42246 13.1634L3.83467 10.7122H16.8749C17.4963 10.7122 18 10.233 18 9.64182C18 9.05066 17.4963 8.57143 16.8749 8.57143Z"
                fill="white" />
        </svg>
    </div>
    <Modal ref="compareModal" size="lg" class="compareModal" noFooter title="Compare With..." center>
        <div class="search">
            <input ref="searchInput" type="text" placeholder="Search" @input="search">
            <button type="button" class="btn btn-primary"><svg width="22" height="21" viewBox="0 0 22 21" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M20.5045 20L16.0185 15.506M18.5045 9.5C18.5045 11.7543 17.609 13.9163 16.0149 15.5104C14.4209 17.1045 12.2589 18 10.0045 18C7.75018 18 5.58817 17.1045 3.99411 15.5104C2.40005 13.9163 1.50452 11.7543 1.50452 9.5C1.50452 7.24566 2.40005 5.08365 3.99411 3.48959C5.58817 1.89553 7.75018 1 10.0045 1C12.2589 1 14.4209 1.89553 16.0149 3.48959C17.609 5.08365 18.5045 7.24566 18.5045 9.5Z"
                        stroke="white" stroke-width="2" stroke-linecap="round"></path>
                </svg></button>
        </div>
        <template v-if="searchListings.length > 0">
            <div class="items">
                <div v-for="(item, i) in searchListings" class="item row" :key="item.id">
                    <div class="col col-12 col-md-5">
                        <div class="image">
                            <template
                                v-if="item.attrs.photos != null && item.attrs.photos.split(',').length > 0 && item.attrs.photos.split(',')[0] != ''">
                                <img class="img" :src="item.attrs.photos.split(',')[0]" alt="AMR">
                            </template>
                            <template v-else>
                                <template v-if="item.attrs.images">
                                    <img class="img" :src="item.attrs.images[0].image.url" alt="AMR">
                                </template>
                            </template>
                            <div class="purpose">
                                <p>{{ item.listingType.toLowerCase() }}</p>
                                <img :src="baseUrl + '/images/purposeTab.svg'" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col col-12 col-md-7">
                        <div class="cont">
                            <h3>{{ item.local.title }}</h3>
                            <template v-if="item.listingType == 'SELL'">
                                <template v-if="item.attrs.priceType && item.attrs.priceType != ''">
                                    <h4>AED {{ numberWithCommas(item.attrs.price) }} / {{ item.attrs.priceType
                                    }}</h4>
                                </template>
                                <template v-else>
                                    <h4>AED {{ numberWithCommas(item.attrs.price) }}</h4>
                                </template>
                            </template>
                            <template v-else>
                                <h4>AED {{ numberWithCommas(item.attrs.price) }} / {{ item.attrs.priceType
                                }}</h4>
                            </template>
                            <a :href="baseUrl + '/compare/' + props.listing.id + '/' + item.id">Compare</a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <template v-else>
            <div v-if="compareListings.length > 0" class="items">
                <div v-for="(item, i) in compareListings" class="item row" :key="item.id">
                    <div class="col col-12 col-md-5">
                        <div class="image">
                            <template
                                v-if="item.attrs.photos != null && item.attrs.photos.split(',').length > 0 && item.attrs.photos.split(',')[0] != ''">
                                <img class="img" :src="item.attrs.photos.split(',')[0]" alt="AMR">
                            </template>
                            <template v-else>
                                <template v-if="item.attrs.images">
                                    <img class="img" :src="item.attrs.images[0].image.url" alt="AMR">
                                </template>
                            </template>
                            <div class="purpose">
                                <p>{{ item.listingType.toLowerCase() }}</p>
                                <img :src="baseUrl + '/images/purposeTab.svg'" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col col-12 col-md-7">
                        <div class="cont">
                            <h3>{{ item.local.title }}</h3>
                            <template v-if="item.listingType == 'SELL'">
                                <template v-if="item.attrs.priceType && item.attrs.priceType != ''">
                                    <h4>AED {{ numberWithCommas(item.attrs.price) }} / {{ item.attrs.priceType
                                    }}</h4>
                                </template>
                                <template v-else>
                                    <h4>AED {{ numberWithCommas(item.attrs.price) }}</h4>
                                </template>
                            </template>
                            <template v-else>
                                <h4>AED {{ numberWithCommas(item.attrs.price) }} / {{ item.attrs.priceType
                                }}</h4>
                            </template>
                            <a :href="baseUrl + '/compare/' + props.listing.id + '/' + item.id">Compare</a>
                        </div>
                    </div>
                </div>
            </div>
        </template>

    </Modal>
</template>

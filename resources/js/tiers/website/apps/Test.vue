<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { ListingsFilter } from '@/forms/listings-filter';
import { ref, onMounted, nextTick } from 'vue';
import Swiper, { Navigation, Pagination } from 'swiper';
import { api } from '@/lib/api';
import { numberWithCommas } from '@/lib/helper/numbers';
import { beds, baths, prices } from '@/lib/helper/property';
import { areas } from '@/lib/vars';
import { metadata } from '@/lib/metadata';
import { addToWishlist } from '@/lib/helper/property';
import Button from '@/modules/bootstrap/components/Button.vue';
import AOS from 'aos';
import ToggleButton from '@/modules/bootstrap/components/ToggleButton.vue';
import Modal from '@/modules/bootstrap/components/Modal.vue';


type Props = {
    listings: any[],
    // wishlistItems: any[],
    // listingsCount: number,
    // isThereMore: boolean,
    // countries: Item[],
    // propertyTypes: Item[],
    // listingTypes: Item[],
    // activeCategory: any,
    // residentials: any[],
    // commertials: any[]
}
const props = defineProps<Props>();

const listings = ref<any[]>(props.listings)
// const listingsCount = ref<number>(props.listingsCount)
// const isThereMore = ref<boolean>(props.isThereMore)
const displayFlex = ref<boolean>(false)
const baseUrl = metadata()?.url?.base.absolute;
const btnElt = ref<any>(null)
const numPage = ref<number>(1);
// const activeCategoryTitle = ref<string>(props.activeCategory.title)
const [model, newModel, destroyModel] = createModel(ListingsFilter)
// const residentials = ref<any[]>(props.residentials)
// const commertials = ref<any[]>(props.commertials)

interface Item {
    value: any;
    label: string;
}

// const activeListingType = ref<any>(
//     props.listingTypes.find((item) => item.value === props.activeCategory.category_id) ||
//     props.listingTypes[0]
// )
const activePropertyType = ref<any>('Property Type')
const activeCountry = ref<any>('Country')
const activePrice = ref<any>('Price Max')
const activeArea = ref<any>('Area')
const activeBeds = ref<any>(null)
const activeBaths = ref<any>(null)
const activeBedsLabel = ref<any>(null)
const activeBathsLabel = ref<any>(null)
const ToggleButtonElt = ref<any>(null)

const activeDropDown = ref<any>(null)

const lngRef = ref<number>(0)
const latRef = ref<number>(0)

const areasList = ref<any[]>(areas)

const contactModal = ref<any>(null)
const activeAgent = ref<any>(null)

const displayAsRows = () => {
    displayFlex.value = false
}
const displayAsGrid = () => {
    displayFlex.value = true
}

const create = (target: string) => {
    new Swiper(target, {
        modules: [Pagination, Navigation],
        slidesPerGroup: 1,
        speed: 500,
        spaceBetween: 0,
        slidesPerView: 1,
        pagination: {
            el: target + '-pagination',
            type: 'bullets',
            clickable: true,
        },
        navigation: {
            nextEl: target + ' .swiper-button-next',
            prevEl: target + ' .swiper-button-prev',
        },
    });
}

const refresh = (loadMore = false) => {
    api().post(`/listings/${numPage.value}`, { data: model.value?.data, lng: lngRef.value, lat: latRef.value }).then(({ data }: any) => {
        if (loadMore) {
            listings.value = [...listings.value, ...data.listings];
            btnElt.value.stop()
        } else {
            listings.value = data.listings;
        }
        AOS.init({
            once: true,
            duration: 650, // values from 0 to 3000, with step 50ms
        });
        // isThereMore.value = data.isThereMore;
    });
}

const loadMore = () => {
    numPage.value += 1
    btnElt.value.start()
    refresh(true)
    setTimeout(function () {
        initSwipers()
    }, 2000);
}

const initSwipers = () => {
    listings.value?.forEach(listing => {
        if (listing.attrs.photos != null || listing.attrs.images) {
            create('#swiper-' + listing.id)
        }
    });
}

const setActive = (active: string) => {
    if (active == 'listingCountry' || active == 'listingType') {
        if (ToggleButtonElt.value) {
            ToggleButtonElt.value.closed()
        }
    }
    console.log('activeDropDown', active);
    activeDropDown.value = activeDropDown.value === active ? null : active;
};

const setFieldValue = (field: string, value: any) => {
    activeDropDown.value = null
    if (model.value && field in model.value) {

        if (field != 'beds' && field != 'baths') {
            model.value[field].update(value);
        } else {
            if (model.value[field].value == value) {
                model.value[field].update(null);
                if (field == 'beds') {
                    activeBeds.value = null;
                    activeBedsLabel.value = null;
                }
                if (field == 'baths') {
                    activeBaths.value = null;
                    activeBathsLabel.value = null;
                }

            } else {
                model.value[field].update(value);
                if (field == 'beds') {
                    activeBeds.value = value;
                    if (value == "studio") {
                        activeBedsLabel.value = "Studio";
                    } else if (value == "1") {
                        activeBedsLabel.value = "1 Bed";
                    } else {
                        activeBedsLabel.value = value + " Beds";
                    }
                }
                if (field == 'baths') {
                    activeBaths.value = value;
                    if (value == "1") {
                        activeBathsLabel.value = "1 Bath";
                    } else {
                        activeBathsLabel.value = value + " Baths";
                    }
                }
            }
        }

        // if (field === 'listingType') {
        //     const newActiveListingType = props.listingTypes.find((item) => item.value === value);
        //     // Update activeListingType ref
        //     if (newActiveListingType) {
        //         activeListingType.value = newActiveListingType;
        //         activeCategoryTitle.value = newActiveListingType.label
        //     } else {
        //         activeListingType.value = 'Listing Type'
        //     }
        // }

        // if (field === 'propertyType') {

        //     const newActivePropertyTypeRes = props.residentials.find((item) => item.label === value);
        //     console.log(newActivePropertyTypeRes)
        //     if (newActivePropertyTypeRes) {
        //         activePropertyType.value = newActivePropertyTypeRes;

        //     } else {
        //         const newActivePropertyTypeComm = props.commertials.find((item) => item.value === value);
        //         if (newActivePropertyTypeComm) {
        //             activePropertyType.value = newActivePropertyTypeComm;
        //         } else {
        //             activePropertyType.value = 'Property Type'
        //         }
        //     }


        // }

        // if (field === 'listingCountry') {
        //     const newlistingCountry = props.countries.find((item) => item.value === value);

        //     if (newlistingCountry) {
        //         activeCountry.value = newlistingCountry;
        //     } else {
        //         activeCountry.value = 'Country'
        //     }
        // }

        if (field === 'price') {
            const newPrice = prices.find((item) => item.value === value);

            if (newPrice) {
                activePrice.value = newPrice;
            } else {
                activePrice.value = 'Price Max'
            }
        }

        if (field === 'area') {
            if (value) {
                activeArea.value = value;
            } else {
                activeArea.value = 'Area'
            }
        }

        nextTick(() => {
            refresh()
        })
    } else {
        console.error(`Field "${field}" does not exist in the model.`);
    }
}

let map: any = null
let marker: any = null
let defaultLocation: any = { lat: 25.201034002031054, lng: 55.26900789794918 }





const searchArea = (event) => {
    const sourceValue = event.target.value;
    const filteredList = areas.filter(area => {
        const areaName = area.toLowerCase();
        return areaName.includes(sourceValue);
    });
    areasList.value = []
    nextTick(() => {
        areasList.value = filteredList
    })
}

const showContact = (agentName: string, agentPhoto: string, phone: string) => {
    activeAgent.value = {
        agentName: agentName,
        agentPhoto: agentPhoto,
        phone: phone
    }
    contactModal.value.open()
}

onMounted(() => {


    initSwipers()
})

// newModel({ listingType: props.activeCategory.category_id })
</script>

<template>
    <div class="container">

    </div>



</template>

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
import { mdiCloseCircle, mdiFilterMultiple } from '@/lib/icons';
import Icon from '@/components/Icon.vue';

const toggleRef = ref(false);
const toggleFilter = () => {
    toggleRef.value = !toggleRef.value;
    document.body.style.overflow = toggleRef.value ? 'hidden' : '';
};


type Props = {
    listings: any[],
    wishlistItems: any[],
    listingsCount: number,
    isThereMore: boolean,
    countries: Item[],
    propertyTypes: Item[],
    listingTypes: Item[],
    activeCategory: any,
    residentials: any[],
    commertials: any[]
}
const props = defineProps<Props>();

const listings = ref<any[]>(props.listings)
const listingsCount = ref<number>(props.listingsCount)
const isThereMore = ref<boolean>(props.isThereMore)
const displayFlex = ref<boolean>(false)
const baseUrl = metadata()?.url?.base.absolute;
const btnElt = ref<any>(null)
const numPage = ref<number>(1);
const activeCategoryTitle = ref<string>(props.activeCategory.title)
const [model, newModel, destroyModel] = createModel(ListingsFilter)
const residentials = ref<any[]>(props.residentials)
const commertials = ref<any[]>(props.commertials)

interface Item {
    value: any;
    label: string;
}

const activeListingType = ref<any>(
    props.listingTypes.find((item) => item.value === props.activeCategory.category_id) ||
    props.listingTypes[0]
)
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
        isThereMore.value = data.isThereMore;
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
    listings.value.forEach(listing => {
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

        if (field === 'listingType') {
            const newActiveListingType = props.listingTypes.find((item) => item.value === value);
            // Update activeListingType ref
            if (newActiveListingType) {
                activeListingType.value = newActiveListingType;
                activeCategoryTitle.value = newActiveListingType.label
            } else {
                activeListingType.value = 'Listing Type'
            }
        }

        if (field === 'propertyType') {

            const newActivePropertyTypeRes = props.residentials.find((item) => item.label === value);
            console.log(newActivePropertyTypeRes)
            if (newActivePropertyTypeRes) {
                activePropertyType.value = newActivePropertyTypeRes;

            } else {
                const newActivePropertyTypeComm = props.commertials.find((item) => item.value === value);
                if (newActivePropertyTypeComm) {
                    activePropertyType.value = newActivePropertyTypeComm;
                } else {
                    activePropertyType.value = 'Property Type'
                }
            }


        }

        if (field === 'listingCountry') {
            const newlistingCountry = props.countries.find((item) => item.value === value);

            if (newlistingCountry) {
                activeCountry.value = newlistingCountry;
            } else {
                activeCountry.value = 'Country'
            }
        }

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

const initMap = () => {
    // Initialize the map
    map = new window.google.maps.Map(document.getElementById('map'), {
        center: defaultLocation,
        zoom: 12
    });

    // Add a marker for the default location
    marker = new window.google.maps.Marker({
        position: defaultLocation,
        map: map,
        draggable: true
    });

    // Add a listener to update marker position when dragged
    window.google.maps.event.addListener(marker, 'dragend', () => {
        updateMarkerPosition(marker.getPosition().lat(), marker.getPosition().lng());
    });
}

const updateMarkerPosition = (lat, lng) => {
    latRef.value = lat
    lngRef.value = lng

    refresh()
}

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
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=AIzaSyBnhBGLXzjPZ1ThPCkGex5LMc5Fx6R7VF4&libraries=places`;
    script.async = true;
    script.defer = true;
    script.onload = initMap;
    document.head.appendChild(script);

    initSwipers()
})

newModel({ listingType: props.activeCategory.category_id })
console.log(props.activeCategory.category_id)
</script>
<style scoped lang="scss">
#map {
    height: 400px;
    width: 100%;
}
</style>
<template>
    <div class="container">
        <div class="head">

            <h1>Properties for {{ activeCategoryTitle.toLowerCase() }}</h1>
            <p> {{ numberWithCommas(listingsCount) }} Properties found in</p>
        </div>
        <!--web view -->
        <div class='nonemobileFilter'>
            <div
                v-if="model"
                class="filters "
            >
                <div
                    v-if="props.listingTypes.length > 0"
                    class="filter"
                    :class="{ 'active': activeDropDown == 'listingType' }"
                >
                    <div
                        class="select"
                        @click="setActive('listingType')"
                    >
                        <template v-if="activeListingType.label">
                            <p>{{ activeListingType.label }}</p>
                        </template>
                        <template v-else>
                            <p>{{ activeListingType }}</p>
                        </template>
                    </div>
                    <div
                        class="dropdown"
                        :class="{ 'active': activeDropDown == 'listingType' }"
                    >
                        <div
                            class="dropdown-item"
                            :class="{ 'active': activeListingType == 'Listing Type' }"
                            @click="setFieldValue('listingType', null)"
                        >
                            <span>Listing Type</span>
                        </div>
                        <div
                            v-for="(item, i) in props.listingTypes"
                            :key="i"
                            class="dropdown-item"
                            :class="{ 'active': activeListingType.value == item.value }"
                            @click="setFieldValue('listingType', item.value)"
                        >
                            <span>{{ item.label }}</span>
                        </div>
                    </div>
                </div>
                <!--<SelectInput class="parent-filter" no-label :options="props.listingTypes" :field="model?.listingType"
                @update="refresh" prompt="All">
            </SelectInput>-->
                <div
                    v-if="props.countries.length > 0"
                    class="filter"
                    :class="{ 'active': activeDropDown == 'listingCountry' }"
                >
                    <div
                        class="select"
                        @click="setActive('listingCountry')"
                    >
                        <template v-if="activeCountry.label">
                            <p>{{ activeCountry.label }}</p>
                        </template>
                        <template v-else>
                            <p>{{ activeCountry }}</p>
                        </template>
                    </div>
                    <div
                        class="dropdown"
                        :class="{ 'active': activeDropDown == 'listingCountry' }"
                    >
                        <div
                            class="dropdown-item"
                            :class="{ 'active': activeCountry == 'Country' }"
                            @click="setFieldValue('listingCountry', null)"
                        >
                            <span>Country</span>
                        </div>
                        <div
                            v-for="(item, i) in props.countries"
                            :key="i"
                            class="dropdown-item"
                            :class="{ 'active': activeCountry.value == item.value }"
                            @click="setFieldValue('listingCountry', item.value)"
                        >
                            <span>{{ item.label }}</span>
                        </div>
                    </div>
                </div>
                <!--<SelectInput class="parent-filter" no-label :options="props.countries" :field="model?.listingCountry"
                @update="refresh" prompt="Country"></SelectInput>-->
                <div
                    class="filter location display-none"
                    :class="{ 'active': activeDropDown == 'map' }"
                >
                    <div
                        class="select"
                        @click="setActive('map')"
                    >
                        <p>Location</p>
                    </div>
                </div>


                <div
                    v-if="props.propertyTypes.length > 0"
                    class="filter property-type-split"
                    :class="{ 'active': activeDropDown == 'propertyTypeSplit' || activeDropDown == 'propertyTypeResidential' || activeDropDown == 'propertyTypeCommertial' }"
                >
                    <div
                        class="select"
                        @click="setActive('propertyTypeSplit')"
                    >
                        <template v-if="activePropertyType.value">
                            <p>{{ activePropertyType.value }}</p>
                        </template>
                        <template v-else>
                            <p>{{ activePropertyType }}</p>
                        </template>
                    </div>
                    <div
                        class="dropdown"
                        style="min-width: 350px;"
                        :class="{ 'active': activeDropDown == 'propertyTypeSplit' || activeDropDown == 'propertyTypeResidential' || activeDropDown == 'propertyTypeCommertial' }"
                    >

                        <div
                            class="row"
                            style="margin-top: 0"
                        >
                            <div class="col-6">
                                <div
                                    class="filter"
                                    :class="{ 'active': activeDropDown == 'propertyTypeResidential' }"
                                >
                                    <div
                                        class="select"
                                        @click="setActive('propertyTypeResidential')"
                                    >
                                        <p>Residential</p>
                                    </div>
                                    <div
                                        class="dropdown"
                                        :class="{ 'active': activeDropDown == 'propertyTypeResidential' }"
                                    >
                                        <div
                                            v-for="(item, i) in residentials"
                                            :key="i"
                                            class="dropdown-item"
                                            :class="{ 'active': activePropertyType.value == item.value }"
                                            @click="setFieldValue('propertyType', item.label)"
                                        >
                                            <span>{{ item.value }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div
                                    class="filter"
                                    :class="{ 'active': activeDropDown == 'propertyTypeCommertial' }"
                                >
                                    <div
                                        class="select"
                                        @click="setActive('propertyTypeCommertial')"
                                    >
                                        <p>Commercial</p>
                                    </div>
                                    <div
                                        class="dropdown"
                                        :class="{ 'active': activeDropDown == 'propertyTypeCommertial' }"
                                    >
                                        <div
                                            v-for="(item, i) in commertials"
                                            :key="i"
                                            class="dropdown-item"
                                            :class="{ 'active': activePropertyType.value == item.value }"
                                            @click="setFieldValue('propertyType', item.label)"
                                        >
                                            <span>{{ item.value }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button
                                    class="reset-button"
                                    @click="setFieldValue('propertyType', null)"
                                >Reset</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!--<SelectInput class="parent-filter" no-label :options="props.propertyTypes" :field="model?.propertyType"
                prompt="Property Type" @update="refresh">
            </SelectInput>-->


                <div
                    class="filter"
                    :class="{ 'active': activeDropDown == 'beds&baths' }"
                >
                    <div
                        class="select"
                        @click="setActive('beds&baths')"
                    >
                        <p>
                            <template v-if="activeBeds || activeBaths">
                                <span v-if="activeBeds">{{ activeBedsLabel }}</span>
                                <span v-if="activeBeds && activeBaths"> & </span>
                                <span v-if="activeBaths">{{ activeBathsLabel }}</span>
                            </template>
                            <template v-else>
                                Beds & Baths
                            </template>
                        </p>
                    </div>
                    <div
                        class="dropdown"
                        :class="{ 'active': activeDropDown == 'beds&baths' }"
                    >
                        <div
                            v-if="beds.length > 0"
                            class="beds"
                        >
                            <h3>Beds</h3>
                            <div class="options">
                                <div
                                    v-for="(bed, e) in beds"
                                    :key="e"
                                    class="option"
                                    :class="{ 'active': activeBeds == bed.value }"
                                    @click="setFieldValue('beds', bed.value)"
                                >
                                    <span>{{ bed.label }}</span>
                                </div>
                            </div>
                        </div>
                        <div
                            v-if="baths.length > 0"
                            class="beds"
                        >
                            <h3>Baths</h3>
                            <div class="options">
                                <div
                                    v-for="(bath, e) in baths"
                                    :key="e"
                                    class="option"
                                    :class="{ 'active': activeBaths == bath.value }"
                                    @click="setFieldValue('baths', bath.value)"
                                >
                                    <span>{{ bath.label }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--<SelectInput class="parent-filter" no-label :options="beds" :field="model?.beds" prompt="Beds"
                @update="refresh"></SelectInput>
            <SelectInput class="parent-filter" no-label :options="baths" :field="model?.baths" prompt="Baths"
                @update="refresh"></SelectInput>-->


                <div
                    v-if="prices.length > 0"
                    class="filter"
                    :class="{ 'active': activeDropDown == 'price' }"
                >
                    <div
                        class="select"
                        @click="setActive('price')"
                    >
                        <template v-if="activePrice.label">
                            <p>{{ activePrice.label }}</p>
                        </template>
                        <template v-else>
                            <p>{{ activePrice }}</p>
                        </template>
                    </div>
                    <div
                        class="dropdown"
                        :class="{ 'active': activeDropDown == 'price' }"
                    >
                        <div
                            class="dropdown-item"
                            :class="{ 'active': activePrice == 'Price Max' }"
                            @click="setFieldValue('price', null)"
                        >

                            <span>Price Max</span>
                        </div>
                        <div
                            v-for="(item, i) in prices"
                            :key="i"
                            class="dropdown-item"
                            :class="{ 'active': activePrice.value == item.value }"
                            @click="setFieldValue('price', item.value)"
                        >
                            <span>{{ item.label }}</span>
                        </div>
                    </div>
                </div>

                <div
                    v-if="areas.length > 0"
                    class="filter search-icon"
                    :class="{ 'active': activeDropDown == 'area' }"
                >
                    <div
                        class="select"
                        @click="setActive('area')"
                    >
                        <p>{{ activeArea }}</p>
                    </div>
                    <div
                        class="dropdown"
                        :class="{ 'active': activeDropDown == 'area' }"
                    >
                        <div
                            class="dropdown-item"
                            :class="{ 'active': activeArea == 'Area' }"
                            @click="setFieldValue('area', null)"
                        >
                            <span>Any Area</span>
                        </div>
                        <div class="area-search">
                            <input
                                type="text"
                                placeholder="Search"
                                @input="searchArea($event)"
                            >
                        </div>
                        <template v-if="areasList.length > 0">
                            <div
                                v-for="(item, i) in areasList"
                                :key="i"
                                class="dropdown-item"
                                :class="{ 'active': activeArea == item }"
                                @click="setFieldValue('area', item)"
                            >
                                <span>{{ item }}</span>
                            </div>
                        </template>
                    </div>
                </div>
                <!--<SelectInput class="parent-filter" no-label :options="prices" :field="model?.price" prompt="Price Max"
                @update="refresh">
            </SelectInput>-->





                <div
                    v-if="props.propertyTypes.length > 0"
                    class="filter display-none"
                    :class="{ 'active': activeDropDown == 'propertyType' }"
                >
                    <div
                        class="select"
                        @click="setActive('propertyType')"
                    >
                        <template v-if="activePropertyType.label">
                            <p>{{ activePropertyType.label }}</p>
                        </template>
                        <template v-else>
                            <p>{{ activePropertyType }}</p>
                        </template>
                    </div>
                    <div
                        class="dropdown propertyTypes"
                        :class="{ 'active': activeDropDown == 'propertyType' }"
                    >
                        <div class="row">
                            <div class="col-6">
                                <h3>Residential</h3>
                                <div
                                    v-for="(item, i) in residentials"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType.value == item.value }"
                                    @click="setFieldValue('propertyType', item.value)"
                                >
                                    <span>{{ item.label }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <h3>Commertial</h3>
                                <div
                                    v-for="(item, i) in commertials"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType.value == item.value }"
                                    @click="setFieldValue('propertyType', item.value)"
                                >
                                    <span>{{ item.label }}</span>
                                </div>
                            </div>
                            <button @click="setFieldValue('propertyType', null)">Reset</button>
                        </div>
                    </div>
                    <!--<div class="dropdown" :class="{ 'active': activeDropDown == 'propertyType' }">
                    <div class="dropdown-item" :class="{ 'active': activePropertyType == 'Property Type' }"
                        @click="setFieldValue('propertyType', null)">
                        <span>Property Type</span>
                    </div>
                    <div v-for="(item, i) in props.propertyTypes" :key="i" class="dropdown-item"
                        :class="{ 'active': activePropertyType.value == item.value }"
                        @click="setFieldValue('propertyType', item.value)">
                        <span>{{ item.label }}</span>
                    </div>
                </div>-->
                </div>

                <div class="more-filters filter display-none">
                    <ToggleButton
                        ref="ToggleButtonElt"
                        @opened="setActive('more')"
                    >More Filters
                        <template #content>
                            <div
                                v-if="props.propertyTypes.length > 0"
                                class="filter"
                                :class="{ 'active': activeDropDown == 'propertyType' }"
                            >
                                <div
                                    class="select"
                                    @click="setActive('propertyType')"
                                >
                                    <template v-if="activePropertyType.label">
                                        <p>{{ activePropertyType.label }}</p>
                                    </template>
                                    <template v-else>
                                        <p>{{ activePropertyType }}</p>
                                    </template>
                                </div>
                                <div
                                    class="dropdown propertyTypes"
                                    :class="{ 'active': activeDropDown == 'propertyType' }"
                                >
                                    <div class="row">
                                        <div class="col-6">
                                            <h3>Residential</h3>
                                            <div
                                                v-for="(item, i) in residentials"
                                                :key="i"
                                                class="dropdown-item"
                                                :class="{ 'active': activePropertyType.value == item.value }"
                                                @click="setFieldValue('propertyType', item.value)"
                                            >
                                                <span>{{ item.label }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h3>Commertial</h3>
                                            <div
                                                v-for="(item, i) in commertials"
                                                :key="i"
                                                class="dropdown-item"
                                                :class="{ 'active': activePropertyType.value == item.value }"
                                                @click="setFieldValue('propertyType', item.value)"
                                            >
                                                <span>{{ item.label }}</span>
                                            </div>
                                        </div>
                                        <button @click="setFieldValue('propertyType', null)">Reset</button>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="filter"
                                :class="{ 'active': activeDropDown == 'beds&baths' }"
                            >
                                <div
                                    class="select"
                                    @click="setActive('beds&baths')"
                                >
                                    <p>Beds & Baths</p>
                                </div>
                                <div
                                    class="dropdown"
                                    :class="{ 'active': activeDropDown == 'beds&baths' }"
                                >
                                    <div
                                        v-if="beds.length > 0"
                                        class="beds"
                                    >
                                        <h3>Beds</h3>
                                        <div class="options">
                                            <div
                                                v-for="(bed, e) in beds"
                                                :key="e"
                                                class="option"
                                                :class="{ 'active': activeBeds == bed.value }"
                                                @click="setFieldValue('beds', bed.value)"
                                            >
                                                <span>{{ bed.label }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        v-if="baths.length > 0"
                                        class="beds"
                                    >
                                        <h3>Baths</h3>
                                        <div class="options">
                                            <div
                                                v-for="(bath, e) in baths"
                                                :key="e"
                                                class="option"
                                                :class="{ 'active': activeBaths == bath.value }"
                                                @click="setFieldValue('baths', bath.value)"
                                            >
                                                <span>{{ bath.label }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="prices.length > 0"
                                class="filter"
                                :class="{ 'active': activeDropDown == 'price' }"
                            >
                                <div
                                    class="select"
                                    @click="setActive('price')"
                                >
                                    <template v-if="activePrice.label">
                                        <p>{{ activePrice.label }}</p>
                                    </template>
                                    <template v-else>
                                        <p>{{ activePrice }}</p>
                                    </template>
                                </div>
                                <div
                                    class="dropdown"
                                    :class="{ 'active': activeDropDown == 'price' }"
                                >
                                    <div
                                        class="dropdown-item"
                                        :class="{ 'active': activePrice == 'Price Max' }"
                                        @click="setFieldValue('price', null)"
                                    >
                                        <span>Price Max</span>
                                    </div>
                                    <div
                                        v-for="(item, i) in prices"
                                        :key="i"
                                        class="dropdown-item"
                                        :class="{ 'active': activePrice.value == item.value }"
                                        @click="setFieldValue('price', item.value)"
                                    >
                                        <span>{{ item.label }}</span>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="areas.length > 0"
                                class="filter"
                                :class="{ 'active': activeDropDown == 'area' }"
                            >
                                <div
                                    class="select"
                                    @click="setActive('area')"
                                >
                                    <p>{{ activeArea }}</p>
                                </div>
                                <div
                                    class="dropdown"
                                    :class="{ 'active': activeDropDown == 'area' }"
                                >
                                    <div
                                        class="dropdown-item"
                                        :class="{ 'active': activeArea == 'Area' }"
                                        @click="setFieldValue('area', null)"
                                    >
                                        <span>Area</span>
                                    </div>
                                    <div class="area-search">
                                        <input
                                            type="text"
                                            placeholder="Search"
                                            @input="searchArea($event)"
                                        >
                                    </div>
                                    <template v-if="areasList.length > 0">
                                        <div
                                            v-for="(item, i) in areasList"
                                            :key="i"
                                            class="dropdown-item"
                                            :class="{ 'active': activeArea == item }"
                                            @click="setFieldValue('area', item)"
                                        >
                                            <span>{{ item }}</span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <!--<SelectInput no-label :options="props.propertyTypes" :field="model?.propertyType"
                            prompt="Property Type" @update="refresh">
                        </SelectInput>
                        <SelectInput no-label :options="beds" :field="model?.beds" prompt="Beds" @update="refresh">
                        </SelectInput>
                        <SelectInput no-label :options="baths" :field="model?.baths" prompt="Baths" @update="refresh">
                        </SelectInput>
                        <SelectInput no-label :options="prices" :field="model?.price" prompt="Price Max" @update="refresh">
                        </SelectInput>-->
                        </template>
                    </ToggleButton>
                </div>
            </div>
        </div>

        <!--Mobile  Filters Vue -->
        <div class="mobileFilter">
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
                <div class="close">
                    <span>Filters </span>
                    <Icon
                        :path="mdiCloseCircle"
                        color="dark"
                        @click="toggleFilter"
                        aria-label="Close "
                    >
                    </Icon>
                </div>

                <div
                    v-if="model"
                    class="filters"
                >
                    <div
                        v-if="props.listingTypes.length > 0"
                        class="filter"
                        :class="{ 'active': activeDropDown == 'listingType' }"
                    >
                        <div
                            class="select"
                            @click="setActive('listingType')"
                        >
                            <template v-if="activeListingType.label">
                                <p>{{ activeListingType.label }}</p>
                            </template>
                            <template v-else>
                                <p>{{ activeListingType }}</p>
                            </template>
                        </div>
                        <div
                            class="dropdown"
                            :class="{ 'active': activeDropDown == 'listingType' }"
                        >
                            <div
                                class="dropdown-item"
                                :class="{ 'active': activeListingType == 'Listing Type' }"
                                @click="setFieldValue('listingType', null)"
                            >
                                <span>Listing Type</span>
                            </div>
                            <div
                                v-for="(item, i) in props.listingTypes"
                                :key="i"
                                class="dropdown-item"
                                :class="{ 'active': activeListingType.value == item.value }"
                                @click="setFieldValue('listingType', item.value)"
                            >
                                <span>{{ item.label }}</span>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="props.countries.length > 0"
                        class="filter"
                        :class="{ 'active': activeDropDown == 'listingCountry' }"
                    >
                        <div
                            class="select"
                            @click="setActive('listingCountry')"
                        >
                            <template v-if="activeCountry.label">
                                <p>{{ activeCountry.label }}</p>
                            </template>
                            <template v-else>
                                <p>{{ activeCountry }}</p>
                            </template>
                        </div>
                        <div
                            class="dropdown"
                            :class="{ 'active': activeDropDown == 'listingCountry' }"
                        >
                            <div
                                class="dropdown-item"
                                :class="{ 'active': activeCountry == 'Country' }"
                                @click="setFieldValue('listingCountry', null)"
                            >
                                <span>Country</span>
                            </div>
                            <div
                                v-for="(item, i) in props.countries"
                                :key="i"
                                class="dropdown-item"
                                :class="{ 'active': activeCountry.value == item.value }"
                                @click="setFieldValue('listingCountry', item.value)"
                            >
                                <span>{{ item.label }}</span>
                            </div>
                        </div>
                    </div>


                    <div
                        class="filter location display-none"
                        :class="{ 'active': activeDropDown == 'map' }"
                    >
                        <div
                            class="select"
                            @click="setActive('map')"
                        >
                            <p>Location</p>
                        </div>
                    </div>


                    <div
                        v-if="props.propertyTypes.length > 0"
                        class="filter property-type-split"
                        :class="{ 'active': activeDropDown == 'propertyTypeSplit' || activeDropDown == 'propertyTypeResidential' || activeDropDown == 'propertyTypeCommertial' }"
                    >
                        <div
                            class="select"
                            @click="setActive('propertyTypeSplit')"
                        >
                            <template v-if="activePropertyType.value">
                                <p>{{ activePropertyType.value }}</p>
                            </template>
                            <template v-else>
                                <p>{{ activePropertyType }}</p>
                            </template>
                        </div>
                        <div
                            class="dropdown"
                            style="min-width: 350px;"
                            :class="{ 'active': activeDropDown == 'propertyTypeSplit' || activeDropDown == 'propertyTypeResidential' || activeDropDown == 'propertyTypeCommertial' }"
                        >

                            <div
                                class="row"
                                style="margin-top: 0"
                            >
                                <div class="col-6">
                                    <div
                                        class="filter"
                                        :class="{ 'active': activeDropDown == 'propertyTypeResidential' }"
                                    >
                                        <div
                                            class="select"
                                            @click="setActive('propertyTypeResidential')"
                                        >
                                            <p>Residential</p>
                                        </div>
                                        <div
                                            class="dropdown"
                                            :class="{ 'active': activeDropDown == 'propertyTypeResidential' }"
                                        >
                                            <div
                                                v-for="(item, i) in residentials"
                                                :key="i"
                                                class="dropdown-item"
                                                :class="{ 'active': activePropertyType.value == item.value }"
                                                @click="setFieldValue('propertyType', item.label)"
                                            >
                                                <span>{{ item.value }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div
                                        class="filter"
                                        :class="{ 'active': activeDropDown == 'propertyTypeCommertial' }"
                                    >
                                        <div
                                            class="select"
                                            @click="setActive('propertyTypeCommertial')"
                                        >
                                            <p>Commercial</p>
                                        </div>
                                        <div
                                            class="dropdown"
                                            :class="{ 'active': activeDropDown == 'propertyTypeCommertial' }"
                                        >
                                            <div
                                                v-for="(item, i) in commertials"
                                                :key="i"
                                                class="dropdown-item"
                                                :class="{ 'active': activePropertyType.value == item.value }"
                                                @click="setFieldValue('propertyType', item.label)"
                                            >
                                                <span>{{ item.value }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button
                                        class="reset-button"
                                        @click="setFieldValue('propertyType', null)"
                                    >Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div
                        class="filter"
                        :class="{ 'active': activeDropDown == 'beds&baths' }"
                    >
                        <div
                            class="select"
                            @click="setActive('beds&baths')"
                        >
                            <p>
                                <template v-if="activeBeds || activeBaths">
                                    <span v-if="activeBeds">{{ activeBedsLabel }}</span>
                                    <span v-if="activeBeds && activeBaths"> & </span>
                                    <span v-if="activeBaths">{{ activeBathsLabel }}</span>
                                </template>
                                <template v-else>
                                    Beds & Baths
                                </template>
                            </p>
                        </div>
                        <div
                            class="dropdown"
                            :class="{ 'active': activeDropDown == 'beds&baths' }"
                        >
                            <div
                                v-if="beds.length > 0"
                                class="beds"
                            >
                                <h3>Beds</h3>
                                <div class="options">
                                    <div
                                        v-for="(bed, e) in beds"
                                        :key="e"
                                        class="option"
                                        :class="{ 'active': activeBeds == bed.value }"
                                        @click="setFieldValue('beds', bed.value)"
                                    >
                                        <span>{{ bed.label }}</span>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="baths.length > 0"
                                class="beds"
                            >
                                <h3>Baths</h3>
                                <div class="options">
                                    <div
                                        v-for="(bath, e) in baths"
                                        :key="e"
                                        class="option"
                                        :class="{ 'active': activeBaths == bath.value }"
                                        @click="setFieldValue('baths', bath.value)"
                                    >
                                        <span>{{ bath.label }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="prices.length > 0"
                        class="filter"
                        :class="{ 'active': activeDropDown == 'price' }"
                    >
                        <div
                            class="select"
                            @click="setActive('price')"
                        >
                            <template v-if="activePrice.label">
                                <p>{{ activePrice.label }}</p>
                            </template>
                            <template v-else>
                                <p>{{ activePrice }}</p>
                            </template>
                        </div>
                        <div
                            class="dropdown"
                            :class="{ 'active': activeDropDown == 'price' }"
                        >
                            <div
                                class="dropdown-item"
                                :class="{ 'active': activePrice == 'Price Max' }"
                                @click="setFieldValue('price', null)"
                            >

                                <span>Price Max</span>
                            </div>
                            <div
                                v-for="(item, i) in prices"
                                :key="i"
                                class="dropdown-item"
                                :class="{ 'active': activePrice.value == item.value }"
                                @click="setFieldValue('price', item.value)"
                            >
                                <span>{{ item.label }}</span>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="areas.length > 0"
                        class="filter search-icon"
                        :class="{ 'active': activeDropDown == 'area' }"
                    >
                        <div
                            class="select"
                            @click="setActive('area')"
                        >
                            <p>{{ activeArea }}</p>
                        </div>
                        <div
                            class="dropdown"
                            :class="{ 'active': activeDropDown == 'area' }"
                        >
                            <div
                                class="dropdown-item"
                                :class="{ 'active': activeArea == 'Area' }"
                                @click="setFieldValue('area', null)"
                            >
                                <span>Any Area</span>
                            </div>
                            <div class="area-search">
                                <input
                                    type="text"
                                    placeholder="Search"
                                    @input="searchArea($event)"
                                >
                            </div>
                            <template v-if="areasList.length > 0">
                                <div
                                    v-for="(item, i) in areasList"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activeArea == item }"
                                    @click="setFieldValue('area', item)"
                                >
                                    <span>{{ item }}</span>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div
                        v-if="props.propertyTypes.length > 0"
                        class="filter display-none"
                        :class="{ 'active': activeDropDown == 'propertyType' }"
                    >
                        <div
                            class="select"
                            @click="setActive('propertyType')"
                        >
                            <template v-if="activePropertyType.label">
                                <p>{{ activePropertyType.label }}</p>
                            </template>
                            <template v-else>
                                <p>{{ activePropertyType }}</p>
                            </template>
                        </div>
                        <div
                            class="dropdown propertyTypes"
                            :class="{ 'active': activeDropDown == 'propertyType' }"
                        >
                            <div class="row">
                                <div class="col-6">
                                    <h3>Residential</h3>
                                    <div
                                        v-for="(item, i) in residentials"
                                        :key="i"
                                        class="dropdown-item"
                                        :class="{ 'active': activePropertyType.value == item.value }"
                                        @click="setFieldValue('propertyType', item.value)"
                                    >
                                        <span>{{ item.label }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h3>Commertial</h3>
                                    <div
                                        v-for="(item, i) in commertials"
                                        :key="i"
                                        class="dropdown-item"
                                        :class="{ 'active': activePropertyType.value == item.value }"
                                        @click="setFieldValue('propertyType', item.value)"
                                    >
                                        <span>{{ item.label }}</span>
                                    </div>
                                </div>
                                <button @click="setFieldValue('propertyType', null)">Reset</button>
                            </div>
                        </div>

                    </div>

                    <div class="more-filters filter display-none">
                        <ToggleButton
                            ref="ToggleButtonElt"
                            @opened="setActive('more')"
                        >More Filters
                            <template #content>
                                <div
                                    v-if="props.propertyTypes.length > 0"
                                    class="filter"
                                    :class="{ 'active': activeDropDown == 'propertyType' }"
                                >
                                    <div
                                        class="select"
                                        @click="setActive('propertyType')"
                                    >
                                        <template v-if="activePropertyType.label">
                                            <p>{{ activePropertyType.label }}</p>
                                        </template>
                                        <template v-else>
                                            <p>{{ activePropertyType }}</p>
                                        </template>
                                    </div>
                                    <div
                                        class="dropdown propertyTypes"
                                        :class="{ 'active': activeDropDown == 'propertyType' }"
                                    >
                                        <div class="row">
                                            <div class="col-6">
                                                <h3>Residential</h3>
                                                <div
                                                    v-for="(item, i) in residentials"
                                                    :key="i"
                                                    class="dropdown-item"
                                                    :class="{ 'active': activePropertyType.value == item.value }"
                                                    @click="setFieldValue('propertyType', item.value)"
                                                >
                                                    <span>{{ item.label }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <h3>Commertial</h3>
                                                <div
                                                    v-for="(item, i) in commertials"
                                                    :key="i"
                                                    class="dropdown-item"
                                                    :class="{ 'active': activePropertyType.value == item.value }"
                                                    @click="setFieldValue('propertyType', item.value)"
                                                >
                                                    <span>{{ item.label }}</span>
                                                </div>
                                            </div>
                                            <button @click="setFieldValue('propertyType', null)">Reset</button>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="filter"
                                    :class="{ 'active': activeDropDown == 'beds&baths' }"
                                >
                                    <div
                                        class="select"
                                        @click="setActive('beds&baths')"
                                    >
                                        <p>Beds & Baths</p>
                                    </div>
                                    <div
                                        class="dropdown"
                                        :class="{ 'active': activeDropDown == 'beds&baths' }"
                                    >
                                        <div
                                            v-if="beds.length > 0"
                                            class="beds"
                                        >
                                            <h3>Beds</h3>
                                            <div class="options">
                                                <div
                                                    v-for="(bed, e) in beds"
                                                    :key="e"
                                                    class="option"
                                                    :class="{ 'active': activeBeds == bed.value }"
                                                    @click="setFieldValue('beds', bed.value)"
                                                >
                                                    <span>{{ bed.label }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            v-if="baths.length > 0"
                                            class="beds"
                                        >
                                            <h3>Baths</h3>
                                            <div class="options">
                                                <div
                                                    v-for="(bath, e) in baths"
                                                    :key="e"
                                                    class="option"
                                                    :class="{ 'active': activeBaths == bath.value }"
                                                    @click="setFieldValue('baths', bath.value)"
                                                >
                                                    <span>{{ bath.label }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    v-if="prices.length > 0"
                                    class="filter"
                                    :class="{ 'active': activeDropDown == 'price' }"
                                >
                                    <div
                                        class="select"
                                        @click="setActive('price')"
                                    >
                                        <template v-if="activePrice.label">
                                            <p>{{ activePrice.label }}</p>
                                        </template>
                                        <template v-else>
                                            <p>{{ activePrice }}</p>
                                        </template>
                                    </div>
                                    <div
                                        class="dropdown"
                                        :class="{ 'active': activeDropDown == 'price' }"
                                    >
                                        <div
                                            class="dropdown-item"
                                            :class="{ 'active': activePrice == 'Price Max' }"
                                            @click="setFieldValue('price', null)"
                                        >
                                            <span>Price Max</span>
                                        </div>
                                        <div
                                            v-for="(item, i) in prices"
                                            :key="i"
                                            class="dropdown-item"
                                            :class="{ 'active': activePrice.value == item.value }"
                                            @click="setFieldValue('price', item.value)"
                                        >
                                            <span>{{ item.label }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    v-if="areas.length > 0"
                                    class="filter"
                                    :class="{ 'active': activeDropDown == 'area' }"
                                >
                                    <div
                                        class="select"
                                        @click="setActive('area')"
                                    >
                                        <p>{{ activeArea }}</p>
                                    </div>
                                    <div
                                        class="dropdown"
                                        :class="{ 'active': activeDropDown == 'area' }"
                                    >
                                        <div
                                            class="dropdown-item"
                                            :class="{ 'active': activeArea == 'Area' }"
                                            @click="setFieldValue('area', null)"
                                        >
                                            <span>Area</span>
                                        </div>
                                        <div class="area-search">
                                            <input
                                                type="text"
                                                placeholder="Search"
                                                @input="searchArea($event)"
                                            >
                                        </div>
                                        <template v-if="areasList.length > 0">
                                            <div
                                                v-for="(item, i) in areasList"
                                                :key="i"
                                                class="dropdown-item"
                                                :class="{ 'active': activeArea == item }"
                                                @click="setFieldValue('area', item)"
                                            >
                                                <span>{{ item }}</span>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                            </template>
                        </ToggleButton>
                    </div>
                </div>

            </div>

        </div>

        <div
            id="map"
            :class="{ 'active': activeDropDown == 'map' }"
        ></div>
        <div class="display-options">
            <div
                class="option grid"
                :class="{ 'active': displayFlex }"
                @click="displayAsGrid"
            >
                <svg
                    width="22"
                    height="22"
                    viewBox="0 0 29 29"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    style="border-radius: 10px;"
                >
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M0 10C0 4.47715 4.47715 0 10 0H19C24.5228 0 29 4.47715 29 10V19C29 24.5228 24.5228 29 19 29H10C4.47715 29 0 24.5228 0 19V10ZM6 7H13V14H6V7ZM13 16H6V23H13V16ZM16 7H23V14H16V7ZM23 16H16V23H23V16Z"
                        fill="#F5F5F5"
                    />
                </svg>
            </div>
            <div
                class="option rows"
                :class="{ 'active': !displayFlex }"
                @click="displayAsRows"
            >
                <svg
                    width="22"
                    height="22"
                    viewBox="0 0 29 29"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    style="border-radius: 10px;"
                >
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M10 0C4.47715 0 0 4.47715 0 10V19C0 24.5228 4.47715 29 10 29H19C24.5228 29 29 24.5228 29 19V10C29 4.47715 24.5228 0 19 0H10ZM24 20H6V22H24V20ZM6 14H24V16H6V14ZM24 8H6V10H24V8Z"
                        fill="#3C3C3C"
                    />
                </svg>
            </div>
        </div>
        <template v-if="listings.length > 0">
            <div class="row">
                <template
                    v-for="(listing, i) in listings "
                    :key="listing.id"
                >
                    <div
                        class="listing col-12"
                        :class="{ 'col-md-4 vertically': displayFlex, 'horizantally': displayFlex == false }"
                        :data-aos="i > 3 ? 'fade-up' : null"
                    >
                        <div class="cont">
                            <div class="swiper-area">
                                <div
                                    :id="'swiper-' + listing.id"
                                    class="swiper listings-swiper"
                                >
                                    <div
                                        v-if="listing.attrs.photos != null && listing.attrs.photos.split(',').length > 0 || listing.attrs.images && listing.attrs.images.length > 0"
                                        class="swiper-wrapper"
                                    >
                                        <template
                                            v-for="(photo, i) in listing.attrs.photos.split(',')"
                                            :key="i"
                                        >
                                            <div
                                                v-if="photo != ''"
                                                class="swiper-slide"
                                            >
                                                <img
                                                    :src="photo"
                                                    alt="img"
                                                >
                                            </div>
                                        </template>
                                        <template v-if="listing.attrs.images && listing.attrs.images[0].image.url && listing.attrs.images.length > 0">
                                            <div
                                                v-for="(row, i) in listing.attrs.images"
                                                :key="i + listing.attrs.photos.split(',').length"
                                                class="swiper-slide"
                                            >
                                                <img
                                                    :src="row.image.url"
                                                    alt="img"
                                                >
                                            </div>
                                        </template>
                                    </div>
                                    <div
                                        :id="'swiper-' + listing.id + '-pagination'"
                                        class="swiper-pagination"
                                    ></div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                                <div class="purpose">
                                    <p>{{ listing.listingType.toLowerCase() }}</p>
                                    <img
                                        :src="baseUrl + '/images/purposeTab.svg'"
                                        alt=""
                                    >
                                </div>
                                <div class="media-count">
                                    <img
                                        :src="baseUrl + '/images/media.svg'"
                                        alt=""
                                    >
                                    <span>
                                        <template v-if="listing.attrs.images && listing.attrs.photos != null && listing.attrs.images[0].image.url && listing.attrs.images.length > 0 && listing.attrs.photos.split(',').length > 0 && listing.attrs.photos.split(',')[0] != ''">
                                            {{ listing.attrs.images.length + listing.attrs.photos.split(',').length }}
                                        </template>
                                        <template v-if="listing.attrs.images && listing.attrs.images[0].image.url && listing.attrs.images.length > 0 && listing.attrs.photos == ''">
                                            {{ listing.attrs.images.length }}
                                        </template>
                                        <template v-if="listing.attrs.photos != null && (!listing.attrs.images || !listing.attrs.images[0].image.url || listing.attrs.images.length == 0) && listing.attrs.photos.split(',').length > 0">
                                            {{ listing.attrs.photos.split(',').length }}
                                        </template>
                                    </span>
                                </div>
                            </div>
                            <div class="content-area">
                                <a :href="listing.url">
                                    <div class="head-data">
                                        <div class="title">
                                            <a :href="listing.url">
                                                <h2>{{ listing.local.title }}</h2>
                                            </a>
                                            <p>{{ listing.attrs.community }}</p>
                                        </div>
                                        <div
                                            class="favorite"
                                            @click.prevent="addToWishlist(listing.id, $event)"
                                        >
                                            <svg
                                                width="20"
                                                height="19"
                                                viewBox="0 0 20 19"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                :class="{ 'active': wishlistItems.includes(listing.id) }"
                                            >
                                                <path
                                                    d="M10 18.35L8.55 17.05C6.86667 15.5333 5.475 14.225 4.375 13.125C3.275 12.025 2.4 11.0373 1.75 10.162C1.1 9.28733 0.646 8.48333 0.388 7.75C0.13 7.01667 0.000666667 6.26667 0 5.5C0 3.93333 0.525 2.625 1.575 1.575C2.625 0.525 3.93333 0 5.5 0C6.36667 0 7.19167 0.183333 7.975 0.55C8.75833 0.916667 9.43333 1.43333 10 2.1C10.5667 1.43333 11.2417 0.916667 12.025 0.55C12.8083 0.183333 13.6333 0 14.5 0C16.0667 0 17.375 0.525 18.425 1.575C19.475 2.625 20 3.93333 20 5.5C20 6.26667 19.8707 7.01667 19.612 7.75C19.3533 8.48333 18.8993 9.28733 18.25 10.162C17.6 11.0373 16.725 12.025 15.625 13.125C14.525 14.225 13.1333 15.5333 11.45 17.05L10 18.35Z"
                                                    fill="white"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="rooms">
                                        <p
                                            class="area"
                                            v-if="numberWithCommas(listing.attrs.size) !== ''"
                                        >
                                            {{ numberWithCommas(listing.attrs.size) }}
                                            sq.ft
                                        </p>
                                        <p
                                            class="area"
                                            v-else-if="numberWithCommas(listing.attrs.plotsize) !== ''"
                                        >
                                            {{ numberWithCommas(listing.attrs.plotsize) }} sq.ft
                                        </p>

                                        <p v-else>N/P</p>
                                        <p class="bedrooms">{{ listing.attrs.bedRooms }}</p>
                                        <p class="bathrooms">{{ listing.attrs.bathrooms }}</p>
                                    </div>
                                    <div class="line"></div>
                                    <div class="price">
                                        <p>{{ listing.attrs.bedRooms }} bedrooms apartment {{
                                            numberWithCommas(listing.attrs.size) }} sqft</p>
                                        <template v-if="listing.listingType == 'SELL'">
                                            <template v-if="listing.attrs.priceType && listing.attrs.priceType != ''">
                                                <h4>AED {{ numberWithCommas(listing.attrs.price) }} / {{
                                                    listing.attrs.priceType
                                                }}</h4>
                                            </template>
                                            <template v-else>
                                                <h4>AED {{ numberWithCommas(listing.attrs.price) }}</h4>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <h4>AED {{ numberWithCommas(listing.attrs.price) }} / {{
                                                listing.attrs.priceType
                                            }}</h4>
                                        </template>
                                    </div>
                                </a>
                                <div class="agent">
                                    <div class="profile">
                                        <img
                                            :src="listing.attrs.agentAvatar.url"
                                            alt=""
                                        >
                                        <h5>{{ listing.attrs.agentName }}</h5>
                                    </div>
                                    <div class="contact-agent">
                                        <template v-if="!displayFlex">
                                            <a
                                                :href="'https://wa.me/' + listing.attrs.agentPhone"
                                                class="whatsapp"
                                                target="blank"
                                            >
                                                <span>Whatsapp</span>
                                            </a>
                                            <a
                                                :href="'tel:' + listing.attrs.agentPhone"
                                                class="call"
                                                @click.prevent="showContact(listing.attrs.agentName, listing.attrs.agentAvatar.url, listing.attrs.agentPhone)"
                                            >
                                                <span>Call Agent</span>
                                            </a>
                                        </template>
                                        <template v-else>
                                            <a
                                                :href="'https://wa.me/' + listing.attrs.agentPhone"
                                                class="whatsapp"
                                                target="blank"
                                                @click.prevent="showContact(listing.attrs.agentName, listing.attrs.agentAvatar.url, listing.attrs.agentPhone)"
                                            ></a>
                                            <a
                                                :href="'tel:' + listing.attrs.agentPhone"
                                                class="call"
                                            ></a>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </template>
        <template v-else>
            <h6>Can't find your property? Please <a
                    :href="baseUrl + '/contact'"
                    style="font-weight: 700;"
                >contact
                    us</a>
            </h6>
        </template>
        <template v-if="isThereMore">
            <Button
                class="loadMore"
                ref="btnElt"
                @click="loadMore"
            >Load More</Button>
        </template>
    </div>
    <Modal
        ref="contactModal"
        center
        noFooter
        title="Call Agent"
        class="agent-modal"
    >
        <template v-if="activeAgent">
            <div class="agent">
                <div class="profile">
                    <img
                        :src="activeAgent.agentPhoto"
                        alt=""
                    >
                </div>
                <div class="contact-agent">
                    <h5>{{ activeAgent.agentName }}</h5>
                    <a
                        :href="'tel:' + activeAgent.phone"
                        class="call"
                    >
                        <svg
                            width="18"
                            height="17"
                            viewBox="0 0 18 17"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M4.57625 0.789737C4.24447 0.0388143 3.8953 0.0236619 3.57979 0.0104928C3.32143 -0.000835503 3.02608 1.44713e-05 2.73101 1.44713e-05C2.43566 1.44713e-05 1.95579 0.113156 1.55017 0.564163C1.14413 1.01559 0 2.10651 0 4.32529C0 6.54422 1.58702 8.68852 1.80825 8.98971C2.02976 9.29033 4.87201 13.9893 9.37345 15.797C13.1145 17.2993 13.8759 17.0005 14.6878 16.9252C15.4999 16.8501 17.3081 15.8345 17.677 14.7814C18.0462 13.7285 18.0462 12.8259 17.9355 12.6373C17.8248 12.4494 17.5295 12.3365 17.0866 12.1111C16.6436 11.8855 14.4663 10.7944 14.0604 10.6439C13.6544 10.4935 13.3591 10.4185 13.0638 10.8701C12.7684 11.3209 11.9204 12.3365 11.6619 12.6373C11.4036 12.9387 11.1451 12.9763 10.7024 12.7507C10.2592 12.5244 8.83295 12.0488 7.14081 10.5125C5.82425 9.3171 4.93542 7.84088 4.67706 7.38931C4.4187 6.93844 4.64939 6.69403 4.87146 6.46931C5.07045 6.26724 5.31448 5.94269 5.53613 5.67945C5.75695 5.41606 5.83065 5.22815 5.97832 4.92739C6.12614 4.62634 6.05216 4.36296 5.94161 4.13738C5.83065 3.91181 4.97005 1.68141 4.57625 0.789737Z"
                                fill="white"
                            />
                        </svg>
                        <p>{{ activeAgent.phone }}</p>
                    </a>
                </div>
            </div>
        </template>
    </Modal>
</template>

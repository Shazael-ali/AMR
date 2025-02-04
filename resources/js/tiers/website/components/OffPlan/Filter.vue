<script setup lang="ts">
import { numberWithCommas } from '@/lib/helper/numbers';
import { useOffPlaneStore } from '@apps/website/store/offPlan';
import { onUnmounted, onMounted, ref } from 'vue';
const offPlanStore = useOffPlaneStore();
const activeDropdown = ref('');
const activePropertyType = ref<string>('Property Type');
const selectedDeveloper = ref<string>('Developer');
const selectedHandoverYear = ref<string>('Hand Hover');
const selectedPaymentPlan = ref<string>('Payment Plan');
const selectedRooms = ref<string>('Room');
const selectedArea = ref<string>('Area');
const selectedPrice = ref<string>('Select price');
const selectMinPrice = ref<string>('')
const selectMaxPrice = ref<string>('')
const displayFlex = ref<boolean>(false)

onMounted(() => {
    offPlanStore.getDevelopers();
    offPlanStore.getResidentials();
    offPlanStore.getCommercials();
});

const toggleDropdown = (dropdownName: string) => {
    if (activeDropdown.value === dropdownName) {
        activeDropdown.value = '';
    } else {
        activeDropdown.value = dropdownName;
    }
};

const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;
    if (!target.closest('.filter')) {
        activeDropdown.value = '';
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

const setActive = (dropdownName: string) => {
    if (activeDropdown.value === dropdownName) {
        activeDropdown.value = '';
    } else {
        activeDropdown.value = dropdownName;
    }
};

const setFieldValue = (field: string, value: any) => {
    switch (field) {
        case 'propertyType':
            activePropertyType.value = value || 'propertyTypeSplit';
            break;
        case 'developer':
            selectedDeveloper.value = value?.name || 'Developer';
            break;
        case 'handHover':
            selectedHandoverYear.value = value || 'Hand Hover';
            break;
        case 'PosthandHover':
            selectedPaymentPlan.value = value || 'Payment Plan';
            break;
        case 'room':
            selectedRooms.value = value || 'Room';
            break;
        case 'area':
            selectedArea.value = value || 'Area';
            break;
        case 'minPrice':
            selectMinPrice.value = value || 'minPrice';
            break;
        case 'maxPrice':
            selectMaxPrice.value = value || 'maxPrice';
            break;
    }
    offPlanStore.setFieldValue(field, value);
    activeDropdown.value = '';
};

const resetDropdown = (field: string) => {
    switch (field) {
        case 'developer':
            selectedDeveloper.value = 'Developer';
            offPlanStore.setFieldValue('developer', null);
            break;
        case 'handHover':
            selectedHandoverYear.value = 'Hand Hover';
            offPlanStore.setFieldValue('handHover', null);
            break;
        case 'PosthandHover':
            selectedPaymentPlan.value = 'Payment Plan';
            offPlanStore.setFieldValue('PosthandHover', null);
            break;
        case 'room':
            selectedRooms.value = 'Room';
            offPlanStore.setFieldValue('room', null);
            break;
        case 'area':
            selectedArea.value = 'Area';
            offPlanStore.setFieldValue('area', null);
            break;
        case 'price':
            selectedPrice.value = 'Select Price';
            selectMinPrice.value = '';
            selectMaxPrice.value = '';
            offPlanStore.setFieldValue('minPrice', null);
            offPlanStore.setFieldValue('maxPrice', null);
            break;
        case 'propertyType':
            activePropertyType.value = 'Property Type';
            offPlanStore.setFieldValue('propertyType', null);
            break;
    }
    activeDropdown.value = '';
};

const displayAsRows = () => {
    displayFlex.value = false
}
const displayAsGrid = () => {
    displayFlex.value = true
}
</script>

<template>
    <div class="head">
        <h1>Properties for Offplan</h1>
        <p> {{ numberWithCommas(offPlanStore.total) }} Properties found in</p>
    </div>

    <div class="filters offPlan">
        <!-- Developers Filter -->
        <div class="filter">
            <div
                class="select"
                :class="{ 'active': activeDropdown === 'developers' }"
                @click.stop="toggleDropdown('developers')"
            >
                <p>{{ selectedDeveloper }}</p>
            </div>
            <div
                class="dropdown"
                :class="{ 'visible': activeDropdown === 'developers' }"
            >
                <template v-if="offPlanStore.developersContent">
                    <div class="search">
                        <input
                            type="text"
                            placeholder="Search"
                            @input="offPlanStore.filterDeveloper($event)"
                            @click.stop
                        />
                    </div>
                    <button
                        class="reset-button"
                        @click.stop="resetDropdown('developer')"
                    >Reset</button>
                    <template v-if="offPlanStore.filteredDevelopers.length > 0">
                        <div
                            class="item"
                            v-for="developer in offPlanStore.filteredDevelopers"
                            :key="developer.id"
                        >
                            <div @click.stop="setFieldValue('developer', developer)">
                                <span>{{ developer.name }}</span>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="item">No developers found</div>
                    </template>
                </template>
            </div>
        </div>

        <!-- Handover Year Filter -->
        <div class="filter">
            <div
                class="select"
                :class="{ 'active': activeDropdown === 'handover' }"
                @click.stop="toggleDropdown('handover')"
            >
                <p>{{ selectedHandoverYear }}</p>
            </div>
            <div
                class="dropdown"
                :class="{ 'visible': activeDropdown === 'handover' }"
            >
                <button
                    class="reset-button"
                    @click.stop="resetDropdown('handHover')"
                >Reset</button>
                <template v-if="offPlanStore.getYearRange().length > 0">
                    <div
                        class="items"
                        v-for="year in offPlanStore.getYearRange()"
                        :key="year"
                    >
                        <div
                            class="item"
                            @click.stop="setFieldValue('handHover', year)"
                        >
                            <span>{{ year }}</span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Payment Plans Filter -->
        <div class="filter">
            <div
                class="select"
                :class="{ 'active': activeDropdown === 'payments' }"
                @click.stop="toggleDropdown('payments')"
            >
                <p>{{ selectedPaymentPlan }}</p>
            </div>
            <div
                class="dropdown"
                :class="{ 'visible': activeDropdown === 'payments' }"
            >
                <button
                    class="reset-button"
                    @click.stop="resetDropdown('PosthandHover')"
                >Reset</button>
                <div class="items">
                    <div
                        class="item"
                        @click.stop="setFieldValue('PosthandHover', 'PostHandHover')"
                    >
                        <span>Post HandOver</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rooms Filter -->
        <div class="filter">
            <div
                class="select"
                :class="{ 'active': activeDropdown === 'rooms' }"
                @click.stop="toggleDropdown('rooms')"
            >
                <p>{{ selectedRooms }}</p>
            </div>
            <div
                class="dropdown"
                :class="{ 'visible': activeDropdown === 'rooms' }"
            >
                <button
                    class="reset-button"
                    @click.stop="resetDropdown('room')"
                >Reset</button>
                <div
                    v-for="room in offPlanStore.roomList"
                    :key="room.label"
                    class="item"
                >
                    <div @click.stop="setFieldValue('room', room.label)">
                        <span> {{ room.value }}</span>

                    </div>
                </div>
            </div>
        </div>

        <!-- Area/City Filter -->
        <div class="filter">
            <div
                class="select"
                :class="{ 'active': activeDropdown === 'area' }"
                @click.stop="toggleDropdown('area')"
            >
                <p>{{ selectedArea }}</p>
            </div>
            <div
                class="dropdown"
                :class="{ 'visible': activeDropdown === 'area' }"
            >
                <div class="search">
                    <input
                        type="text"
                        placeholder="Search Area"
                        @input="offPlanStore.filterByArea($event)"
                        @click.stop
                    />
                </div>
                <button
                    class="reset-button"
                    @click.stop="resetDropdown('area')"
                >Reset</button>
                <div
                    v-for="area in offPlanStore.filterAreas"
                    class="item"
                >
                    <div @click.stop="setFieldValue('area', area)">
                        <span>{{ area }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Property Type Split Filter -->
        <div
            class="filter property-type-split"
            :class="{ 'active': activeDropdown === 'propertyTypeSplit' || activeDropdown === 'propertyTypeResidential' || activeDropdown === 'propertyTypeCommercial' }"
        >
            <div
                class="select"
                @click.stop="toggleDropdown('propertyTypeSplit')"
                :class="{ 'active': activeDropdown === 'propertyTypeSplit' || activeDropdown === 'propertyTypeResidential' || activeDropdown === 'propertyTypeCommercial' }"
            >
                <p>{{ activePropertyType }}</p>
            </div>
            <div
                class="dropdown"
                style="min-width: 385px;"
                :class="{ 'active': activeDropdown === 'propertyTypeSplit' || activeDropdown === 'propertyTypeResidential' || activeDropdown === 'propertyTypeCommercial' }"
            >
                <div
                    class="row"
                    style="margin-top: 0"
                >
                    <div class="split">
                        <div class="filter">
                            <div
                                class="select"
                                @click.stop="setActive('propertyTypeResidential')"
                                :class="{ 'active': activeDropdown === 'propertyTypeResidential' }"
                            >
                                <p>Residential</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'propertyTypeResidential' }"
                            >
                                <div class="search">
                                    <input
                                        type="text"
                                        placeholder="Search"
                                        @input="offPlanStore.filterResidential($event)"
                                        @click.stop
                                    />
                                </div>
                                <div
                                    v-for="(item, i) in offPlanStore.filterResidenstial"
                                    :key="i"
                                    class="item"
                                    :class="{ 'active': activePropertyType === item.value }"
                                    @click.stop="setFieldValue('propertyType', item.label)"
                                >

                                    <span>{{ item.value }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="filter">
                            <div
                                class="select"
                                @click.stop="setActive('propertyTypeCommercial')"
                                :class="{ 'active': activeDropdown === 'propertyTypeCommercial' }"
                            >
                                <p>Commercial</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'propertyTypeCommercial' }"
                            >
                                <div class="search">
                                    <input
                                        type="text"
                                        placeholder="Search"
                                        @input="offPlanStore.filterCommercial($event)"
                                        @click.stop
                                    />
                                </div>
                                <div
                                    v-for="(item, i) in offPlanStore.filterCommertial"
                                    :key="i"
                                    class="item"
                                    :class="{ 'active': activePropertyType === item.value }"
                                    @click.stop="setFieldValue('propertyType', item.label)"
                                >

                                    <span>{{ item.value }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <button
                            class="reset-button"
                            @click.stop="resetDropdown('propertyType')"
                        >Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Price Split Filter -->
        <div
            class="filter property-type-split"
            :class="{ 'active': activeDropdown === 'priceSplit' || activeDropdown === 'minPrice' || activeDropdown === 'maxPrice' }"
        >
            <div
                class="select"
                @click.stop="toggleDropdown('priceSplit')"
                :class="{ 'active': activeDropdown === 'priceSplit' || activeDropdown === 'minPrice' || activeDropdown === 'maxPrice' }"
            >
                <p v-if="selectMinPrice && selectMaxPrice">
                    {{ parseInt(selectMinPrice).toLocaleString() }} - {{ parseInt(selectMaxPrice).toLocaleString() }}
                </p>
                <p v-else-if="selectMinPrice">
                    From To {{ parseInt(selectMinPrice).toLocaleString() }}
                </p>
                <p v-else-if='selectMaxPrice'>
                    Up to {{ parseInt(selectMaxPrice).toLocaleString() }}
                </p>
                <p v-else>{{ selectedPrice }}</p>
            </div>
            <div
                class="dropdown"
                style="min-width: 350px;"
                :class="{ 'active': activeDropdown === 'priceSplit' || activeDropdown === 'minPrice' || activeDropdown === 'maxPrice' }"
            >
                <div
                    class="row"
                    style="margin-top: 0"
                >
                    <div class="split">
                        <div class="filter">
                            <div
                                class="select"
                                @click.stop="setActive('minPrice')"
                                :class="{ 'active': activeDropdown === 'minPrice' }"
                            >
                                <p>Min Price</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'minPrice' }"
                            >
                                <div class="search">
                                    <input
                                        type="text"
                                        placeholder="Search"
                                        @input="offPlanStore.filterMinPrice($event)"
                                        @click.stop
                                    />
                                </div>
                                ,

                                <div
                                    v-for="(item, i) in offPlanStore.filterminPrice"
                                    :key="i"
                                    class="item"
                                    :class="{ 'active': activePropertyType === item.value }"
                                    @click.stop="setFieldValue('minPrice', item.label)"
                                >

                                    <span>{{ item.value }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="filter">
                            <div
                                class="select"
                                @click.stop="setActive('maxPrice')"
                                :class="{ 'active': activeDropdown === 'maxPrice' }"
                            >
                                <p>Max Price</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'maxPrice' }"
                            >
                                <div class="search">
                                    <input
                                        type="text"
                                        placeholder="Search"
                                        @input="offPlanStore.filterMaxPrice($event)"
                                        @click.stop
                                    />
                                </div>
                                <div
                                    v-for="(item, i) in offPlanStore.filtermaxPrice"
                                    :key="i"
                                    class="item"
                                    :class="{ 'active': activePropertyType === item.value }"
                                    @click.stop="setFieldValue('maxPrice', item.label)"
                                >

                                    <span>{{ item.value }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <button
                            class="reset-button"
                            @click.stop="resetDropdown('price')"
                        >Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</template>

<style lang="scss">
@import '@scss/bootstrap';

.head {
    margin: 3rem 0;
    display: flex;
    align-items: center;
    justify-content: space-between;

    h1 {
        font-size: 3.5rem;
        font-weight: 500;
        color: $black;
        text-transform: capitalize;
        width: fit-content;
    }

    p {
        color: $gray-font;
        font-size: 1.8rem;
        letter-spacing: 2px;
    }

    @include sm() {
        align-items: unset;
        justify-content: unset;
        flex-direction: column;

        p {
            margin-top: 2rem;
        }
    }
}

.filters {
    margin: 3rem 0;
    display: flex;
    justify-content: space-between;
    background-color: $gray;
    width: 100%;
    gap: 26px;
    padding: 20px 14px;
    border-radius: 10px;

    &.offPlan {
        @include max-screen(1600px) {
            margin: 0rem 0;
            flex-direction: column;
        }
    }


    .split {
        display: flex;
        gap: 10px;

        .filter {
            &.active::after {
                transform: rotate(180deg);
            }

            .item {
                font-size: 2rem;
                padding: 1.2rem 2rem;
                border-radius: 10px;
                transition: 0.3s;
                cursor: pointer;

                span {
                    font-size: 2rem;
                    font-weight: 500;
                    color: $light-black;
                }

                &.active {
                    background-color: $gray;
                }

                &:hover {
                    background-color: $gray;
                }
            }
        }
    }

    .filter {
        max-width: 100%;
        color: $black;
        position: relative;

        .select {
            border-radius: 10px;
            background-color: $white;
            padding: 1rem 2rem;
            border: none;
            box-shadow: #959da533 0 3px 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2.5rem;

            p {
                font-size: 2rem;
                font-weight: 500;
                color: $light-black;
                max-width: 12ch;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            &::after {
                content: "";
                display: block;
                position: relative;
                background: url("#{$imagesPath}/arrow-minus.svg") no-repeat center;
                background-position: center;
                background-size: contain;
                width: 2.2rem;
                height: 2.2rem;
                align-self: center;
                margin: auto 0 auto auto;
                transition: transform 0.3s ease;
            }

            &::before {
                content: "";
                display: none;
                position: absolute;
                top: 100%;
                left: 50%;
                transform: translateX(-50%) rotate(45deg);
                width: 20px;
                height: 20px;
                background-color: $white;
            }

            &.active::before {
                display: block;
            }

            &.active::after {
                transform: rotate(180deg);
            }
        }

        .dropdown {
            position: absolute;
            top: 125%;
            left: 0;
            width: 150%;
            max-height: 200px;
            overflow-y: auto;
            opacity: 0;
            transition: 0.5s;
            background-color: $white;
            padding: 1rem;
            border: none;
            box-shadow: rgba(120, 126, 132, 0.2) 0px 3px 10px;
            display: none;
            flex-direction: column;
            gap: 1rem;
            border-radius: 10px;
            z-index: 1;

            @include max-screen(1600px) {
                width: 100%;

            }

            &.visible,
            &.active {
                opacity: 1;
                display: flex;
            }

            .item {
                font-size: 2rem;
                padding: 1.2rem 2rem;
                border-radius: 10px;
                transition: 0.3s;
                cursor: pointer;

                span {
                    font-size: 2rem;
                    font-weight: 500;
                    color: $light-black;
                }

                &.active {
                    background-color: $gray;
                }

                &:hover {
                    background-color: $gray;
                }
            }

            .search {
                border-radius: 10px;
                transition: 0.3s;
                cursor: pointer;
                position: relative;

                input {
                    font-size: 1.5rem !important;
                    font-weight: 500;
                    color: $light-black;
                    width: 100%;
                    border: 1px solid $gray;
                    padding: 1rem 2rem;
                    border-radius: 10px;

                    &:focus {
                        outline: 0;
                        box-shadow: none;
                    }

                    &::placeholder {
                        font-size: 1.5rem;
                        font-weight: 500;
                        color: $light-black;
                    }
                }

                &::after {
                    content: '';
                    display: block;
                    width: 15px;
                    height: 15px;
                    background: url("#{$imagesPath}/black-search.svg") no-repeat center;
                    background-position: center;
                    background-size: contain;
                    position: absolute;
                    right: 2.4rem;
                    top: 50%;
                    transform: translateY(-50%);
                    pointer-events: none;
                }
            }

            .reset-button {
                width: 100%;
                height: fit-content;
                background-color: $black;
                color: $white;
                border-radius: 10px;
                margin-top: 1rem;
                font-size: 2rem;
                font-weight: 500;
                text-transform: uppercase;
                padding: 1.4rem 3rem;
                transition: .5s;
            }

            &::-webkit-scrollbar {
                display: none;
            }
        }

        &.property-type-split {
            >.dropdown.active {
                overflow-y: visible;
            }
        }
    }
}

.display-options {
    display: flex;

    .option {
        width: 22px;
        height: 22px;
        position: relative;
        border-radius: 10px;
        cursor: pointer;
        background-color: $light-black;

        svg {
            width: 100%;
            object-fit: contain;

            path {
                fill: $gray;
                transition: 0.4s;
            }
        }

        &.active {
            background-color: $gray;

            svg {
                path {
                    fill: $light-black;
                }
            }
        }
    }

    .rows {
        margin-left: 1rem;
    }
}
</style>

<script setup lang="ts">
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

onMounted(() => {
    offPlanStore.getDevelopers();
    offPlanStore.getResidentials();
    offPlanStore.getCommercials();
});

// Function to toggle dropdown visibility
const toggleDropdown = (dropdownName: string) => {
    if (activeDropdown.value === dropdownName) {
        activeDropdown.value = '';
    } else {
        activeDropdown.value = dropdownName;
    }
};

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;
    if (!target.closest('.filter')) {
        activeDropdown.value = '';
    }
};

// Add click outside listener
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

// Clean up listener
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Set active dropdown
const setActive = (dropdownName: string) => {
    activeDropdown.value = dropdownName;
};


// Set field value and update active property type
const setFieldValue = (field: string, value: any) => {
    switch (field) {
        case 'propertyType':
            activePropertyType.value = value || 'Property Type';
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

            selectMinPrice.value = value || 'Select Price';
            break;
        case 'maxPrice':
            selectMaxPrice.value = value || 'Select Price';
            break;


    }
    offPlanStore.setFieldValue(field, value);
    activeDropdown.value = ''; // Close dropdown after selection
};

// Reset specific dropdown value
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
};
</script>

<template>
    <div class="filters">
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
                                {{ developer.name }}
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
                            {{ year }}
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
                        Post HandOver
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
                        {{ room.value }}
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
                        {{ area }}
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
                @click="setActive('propertyTypeSplit')"
            >
                <p>{{ activePropertyType }}</p>
            </div>
            <div
                class="dropdown"
                style="min-width: 350px;"
                :class="{ 'active': activeDropdown === 'propertyTypeSplit' || activeDropdown === 'propertyTypeResidential' || activeDropdown === 'propertyTypeCommercial' }"
            >
                <div
                    class="row"
                    style="margin-top: 0"
                >
                    <div class="col-6">
                        <div
                            class="filter"
                            :class="{ 'active': activeDropdown === 'propertyTypeResidential' }"
                        >
                            <div
                                class="select"
                                @click="setActive('propertyTypeResidential')"
                            >
                                <p>Residential</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'propertyTypeResidential' }"
                            >
                                <div
                                    v-for="(item, i) in offPlanStore.residentialList"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType === item.value }"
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
                            :class="{ 'active': activeDropdown === 'propertyTypeCommercial' }"
                        >
                            <div
                                class="select"
                                @click="setActive('propertyTypeCommercial')"
                            >
                                <p>Commercial</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'propertyTypeCommercial' }"
                            >
                                <div
                                    v-for="(item, i) in offPlanStore.commertialList"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType === item.value }"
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
                            @click="resetDropdown('propertyType')"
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
                @click="setActive('priceSplit')"
            >
                <p v-if="selectMinPrice && selectMaxPrice">
                    {{ parseInt(selectMinPrice).toLocaleString() }} - {{ parseInt(selectMaxPrice).toLocaleString() }}
                </p>
                <p v-else-if="selectMinPrice">
                    Up to {{ parseInt(selectMinPrice).toLocaleString() }}
                </p>
                <p v-else-if='selectMaxPrice'>
                    From To {{ parseInt(selectMaxPrice).toLocaleString() }}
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
                        <div
                            class="filter"
                            :class="{ 'active': activeDropdown === 'minPrice' }"
                        >
                            <div
                                class="select"
                                @click="setActive('minPrice')"
                            >
                                <p>Min Price</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'minPrice' }"
                            >
                                <div
                                    v-for="(item, i) in offPlanStore.priceList"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType === item.value }"
                                    @click="setFieldValue('minPrice', item.label)"
                                >
                                    <span>{{ item.value }}</span>
                                </div>
                            </div>
                        </div>


                        <div
                            class="filter"
                            :class="{ 'active': activeDropdown === 'maxPrice' }"
                        >
                            <div
                                class="select"
                                @click="setActive('maxPrice')"
                            >
                                <p>Max Price</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropdown === 'maxPrice' }"
                            >
                                <div
                                    v-for="(item, i) in offPlanStore.priceList"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType === item.value }"
                                    @click="setFieldValue('maxPrice', item.label)"
                                >
                                    <span>{{ item.value }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <button
                            class="reset-button"
                            @click="resetDropdown('price')"
                        >Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style lang="scss">
@import '@scss/bootstrap';

.filters {
    margin: 6rem 0;
    display: flex;
    justify-content: space-between;
    background-color: $gray;
    width: 100%;
    height: 85px;
    gap: 5px;
    padding: 20px 14px;
    border-radius: 10px;
    $gap: 20px;
    $columns: 5;

    .split {
        display: flex;
        gap: 10px;
    }

    .filter {
        color: $black;
        position: relative;

        .select {
            min-width: flexGapWidth($columns, $gap);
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
            box-shadow: rgba(149, 157, 165, 0.2) 0px 3px 10px;
            display: none;
            flex-direction: column;
            gap: 1rem;
            border-radius: 10px;
            z-index: 1;

            &.visible {
                opacity: 1;
                display: flex;
            }

            .item {
                font-size: 1.5rem;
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

            .beds,
            .baths {
                padding: 1rem 0.7rem;
                display: flex;
                flex-direction: column;

                h3 {
                    font-size: 2rem;
                    font-weight: 500;
                    color: $light-black;
                    padding-bottom: 1rem;
                    width: 100%;
                    border-bottom: 1px solid $gray;
                }

                .options {
                    margin-top: 1rem;

                    .option {
                        margin-top: 1rem;
                        padding: 1rem 1.8rem;
                        border: 1px solid $gray;
                        background-color: $white;
                        cursor: pointer;
                        width: fit-content;
                        border-radius: 50px;
                        display: inline-block;

                        span {
                            font-size: 1.7rem;
                            font-weight: 300;
                            color: $light-black;
                            width: fit-content;
                        }

                        &.active {
                            background-color: $gray;
                        }

                        &:not(:first-child) {
                            margin-left: 1rem;
                        }
                    }
                }
            }

            &.active {
                display: flex;
                opacity: 1;
            }

            &::-webkit-scrollbar {
                display: none;
            }

            &.propertyTypes {
                width: 425px;

                .row {
                    margin-top: unset;

                    .col-6 {
                        display: flex;
                        flex-direction: column;

                        h3 {
                            padding: 1.2rem 2rem;
                            font-size: 2.2rem;
                            font-weight: 700;
                            color: #3c3c3c;
                            border-bottom: 1px solid #e4d3d3;
                            margin-bottom: 1rem;
                            text-align: center;
                        }

                        .dropdown-item {
                            border: 1px solid $light-black;
                            margin-bottom: .5rem;
                            width: 96%;
                            text-align: center;

                            span {
                                font-size: 1.8rem;
                            }
                        }

                        &:last-child {
                            .dropdown-item {
                                margin-left: auto;
                            }
                        }
                    }

                    button {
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
                }

                @include xs() {
                    width: 300px;
                }
            }
        }

        &.property-type-split {
            >.dropdown.active {
                overflow-y: visible;

                .select {
                    &.active::after {
                        transform: rotate(180deg);
                    }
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
        }
    }
}
</style>

<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { nextTick, ref } from 'vue';
import { confirm } from '@/modules/bootstrap/lib/confirm';
import { metadata } from '@/lib/metadata';
import { api } from '@/lib/api';
import { dangerToast, successToast, warningToast } from '@/modules/bootstrap/lib/toast';
import Swiper from 'swiper';
import Modal from '@/modules/bootstrap/components/Modal.vue';
import Icon from "@/components/Icon.vue";
import { mdiCheck } from "@mdi/js";
import Button from '@/modules/bootstrap/components/Button.vue';
import StringInput from '@/modules/form/components/StringInput.vue';
import { ChangePassword } from '@/forms/change-password';
import { mdiOfficeBuilding } from "@mdi/js";

type Props = {
    client: any,
    username: string,
    wishlistItems: any[],
    wishlistItemsModels: any[],
    bookings: any[]
}
const {
    client,
    username,
    wishlistItems,
    wishlistItemsModels,
    bookings
} = defineProps<Props>();

const [model, newModel, destroyModel] = createModel(ChangePassword)

const tabs = ['Profile', 'Favorites', 'Submitted Listings', 'Booking History']
const activeTab = ref<string | null>(tabs[0])
const baseUrl = metadata()?.url?.base.absolute;
const buttonElt = ref<any>(null)

const setActive = (tab: string) => {
    activeTab.value = tab
    nextTick(() => {
        if (tab == 'Favorites') {
            create()
        }
    })
}
const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const passwordModal = ref<any>(null)

const goToNextSlide = () => {
    if (swiper.value) {
        swiper.value.slideNext();
    }
};

const goToPrevSlide = () => {
    if (swiper.value) {
        swiper.value.slidePrev();
    }
};

function numberWithCommas(number: number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

const create = () => {
    swiper.value = new Swiper(swiperElt.value, {
        slidesPerGroup: 1,
        speed: 1500,
        effect: 'fade',
        spaceBetween: 15,
        autoHeight: true,
        breakpoints: {
            0: {
                slidesPerView: 1.4,
            },
            768: {
                slidesPerView: 3,
            },
            992: {
                slidesPerView: 4,
            }
        }
    });
}

const addToWishlist = (id: number, event) => {
    api().post("/add-to-wishlist", { 'id': id }).then((response: any) => {
        switch (response.data) {
            case 1:
                successToast(
                    `Item added to Your Wishlist`
                );
                var childElement = event.target.querySelector('svg');
                childElement.classList.add('active');
                break;
            case 0:
                warningToast(
                    `Item has been removed to Your Wishlist`
                );
                var childElement = event.target.querySelector('svg');
                childElement.classList.remove('active');
                break;
            case -1:
                confirm(`You Must be logged in`, "Click Yes Button to redirect into The Login's Page").then((confirmed: boolean) => {
                    if (confirmed) {
                        window.location.href = baseUrl + '/Login';
                    }
                });
                break;
            default:
                console.log('default');
        }
    });
}

const openPasswordModal = () => {
    newModel({ client: client.id })
    passwordModal.value.open()
}

const dismiss = () => {
    passwordModal.value.close()
}

const property = (data: any) => {
    window.open(data.propertyUrl, '_blank')
};

const changePassword = () => {
    model.value?.validate()?.then((valid: boolean) => {
        if (valid) {
            const data: any = model.value?.data
            buttonElt.value.start()
            api().track().post("/change-password", { 'data': data }).then((response: any) => {
                successToast(
                    `Password Changed Successfully`
                );
                buttonElt.value.stop()
                passwordModal.value.close()
                destroyModel()
            }).catch(() => {
                buttonElt.value.stop()
            });
        } else {
            dangerToast('Missing Required Parameter');
        }
    });
}

const getStatusClass = (status) => {
    switch (status) {
        case 'reserved':
            return 'reserved-status';
        case 'done':
            return 'done-status';
        case 'deleted':
            return 'deleted-status';
        default:
            return '';
    }
}
</script>
<style scoped>
.reserved-status {
    color: #FFA500;
    /* Orange */
}

.done-status {
    color: #008000;
    /* Green */
}

.deleted-status {
    color: #FF0000;
    /* Red */
}

/* Add any other custom styles for your table here */
.booking-history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.booking-history-table th,
.booking-history-table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
    font-size: 2rem;
}

.booking-history-table th {
    background-color: #f2f2f2;
}

.booking-history-table tbody tr:hover {
    background-color: #f5f5f5;
}

@media (max-width: 600px) {
    .booking-history-table {
        display: block;
        width: 100%;
        overflow-x: auto;
    }

    .booking-history-table th,
    .booking-history-table td {
        white-space: nowrap;
    }

    .table-container {
        overflow-x: auto;
    }
}
</style>
<template>
    <section class="user-profile">
        <div class="container">
            <h1>Hello
                {{ client.name }},</h1>
            <nav>
                <a v-for="(tab, i) in tabs" :key="i" class="nav-item" :class="{ 'active': activeTab == tab }"
                    @click="setActive(tab)">
                    {{ tab }}
                </a>
                <a class="logout" :href="baseUrl + '/default/logout'">
                    <p>Logout</p>
                </a>
            </nav>
            <div class="content">
                <template v-if="activeTab == 'Profile'">
                    <div class="line">
                        <span>Name:</span>
                        <p>{{ client.name }}</p>
                    </div>
                    <div class="line">
                        <span>Email:</span>
                        <p>{{ username }}</p>
                    </div>
                    <div class="line">
                        <span>Phone Number:</span>
                        <p>{{ client.phone }}</p>
                    </div>
                    <div class="actions">
                        <button @click="openPasswordModal">Change Password</button>
                    </div>
                </template>
                <template v-if="activeTab == 'Favorites'">
                    <div>
                        <div class="head">

                            <div class="navs">
                                <p>Your wishlist items</p>
                                <div class="prev" @click="goToPrevSlide()">
                                    <img :src="baseUrl + '/images/slide-prev.svg'" alt="">
                                </div>
                                <div class="next" @click="goToNextSlide()">
                                    <img :src="baseUrl + '/images/slide-next.svg'" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="swiper listings-swiper" ref="swiperElt" data-aos="fade">
                            <div v-if="wishlistItemsModels.length > 0" class="swiper-wrapper">
                                <div v-for="(apartment, i) in wishlistItemsModels" :key="i" class="swiper-slide">
                                    <div class="apartment">
                                        <div class="image">
                                            <template
                                                v-if="apartment.attrs.photos != null && apartment.attrs.photos.split(',').length > 0 && apartment.attrs.photos.split(',')[0] != ''">
                                                <img class="img" :src="apartment.attrs.photos.split(',')[0]" alt="">
                                            </template>
                                            <template v-else>
                                                <template v-if="apartment.attrs.images">
                                                    <img class="img" :src="apartment.attrs.images[0].image.url" alt="">
                                                </template>
                                            </template>
                                            <div class="purpose">
                                                <p>{{ apartment.listingType.toLowerCase() }}</p>
                                                <img :src="baseUrl + '/images/purposeTab.svg'" alt="">
                                            </div>
                                            <div class="favorite" @click="addToWishlist(apartment.id, $event)">
                                                <svg width="20" height="19" viewBox="0 0 20 19" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    :class="{ 'active': wishlistItems.includes(apartment.id) }">
                                                    <path
                                                        d="M10 18.35L8.55 17.05C6.86667 15.5333 5.475 14.225 4.375 13.125C3.275 12.025 2.4 11.0373 1.75 10.162C1.1 9.28733 0.646 8.48333 0.388 7.75C0.13 7.01667 0.000666667 6.26667 0 5.5C0 3.93333 0.525 2.625 1.575 1.575C2.625 0.525 3.93333 0 5.5 0C6.36667 0 7.19167 0.183333 7.975 0.55C8.75833 0.916667 9.43333 1.43333 10 2.1C10.5667 1.43333 11.2417 0.916667 12.025 0.55C12.8083 0.183333 13.6333 0 14.5 0C16.0667 0 17.375 0.525 18.425 1.575C19.475 2.625 20 3.93333 20 5.5C20 6.26667 19.8707 7.01667 19.612 7.75C19.3533 8.48333 18.8993 9.28733 18.25 10.162C17.6 11.0373 16.725 12.025 15.625 13.125C14.525 14.225 13.1333 15.5333 11.45 17.05L10 18.35Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        </div>

                                        <div class="content">
                                            <div class="white-area">
                                                <p class="type">{{ apartment.propertyType.toLowerCase() }}</p>
                                                <p class="area">{{ apartment.attrs.size }} sq.ft</p>
                                            </div>
                                            <div class="cont">
                                                <h3>{{ apartment.local.title }}</h3>
                                                <p>{{ apartment.attrs.community }}</p>
                                            </div>
                                        </div>
                                        <div class="feet">
                                            <div class="rooms">
                                                <p class="bedrooms">{{ apartment.attrs.bedRooms }}</p>
                                                <p class="bathrooms">{{ apartment.attrs.bathrooms }}</p>
                                            </div>
                                            <div class="price">
                                                <template v-if="apartment.listingType == 'SELL'">
                                                    <template
                                                        v-if="apartment.attrs.priceType && apartment.attrs.priceType != ''">
                                                        <h4>AED {{ numberWithCommas(apartment.attrs.price) }} / {{
                                                            apartment.attrs.priceType
                                                        }}</h4>
                                                    </template>
                                                    <template v-else>
                                                        <h4>AED {{ numberWithCommas(apartment.attrs.price) }}</h4>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <h4>AED {{ numberWithCommas(apartment.attrs.price) }} / {{
                                                        apartment.attrs.priceType }}</h4>
                                                </template>
                                                <a :href="apartment.url"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </template>
                <template v-if="activeTab == 'Submitted Listings'">

                </template>
                <template v-if="activeTab == 'Booking History'">
                    <template v-if="bookings.length > 0">
                        <div class="table-container">
                            <table class="booking-history-table">
                                <thead>
                                    <tr>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                        <th>Type</th>
                                        <th>Property</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="booking in bookings" :key="booking.id">
                                        <td>{{ booking.from }}</td>
                                        <td>{{ booking.to }}</td>
                                        <td>{{ booking.day }}</td>
                                        <td :class="getStatusClass(booking.status)">{{ booking.status }}</td>
                                        <td>{{ booking.type }}</td>
                                        <td>
                                            <Button color="warning" size="sm" @click="property(booking)">
                                                <Icon :path="mdiOfficeBuilding" color="light" />
                                            </Button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </template>
                    <template v-else>
                        <p>No bookings available.</p>
                    </template>
                </template>
            </div>
        </div>
    </section>
    <Modal class="change-password" ref="passwordModal" center size="lg" noHeader noClose>
        <h3>Change Password</h3>
        <form v-if="model">
            <!-- <StringInput type="password" :field="model?.oldPassword"></StringInput>-->
            <StringInput type="password" :field="model?.password" noLabel></StringInput>
            <StringInput type="password" :field="model?.confirmPassword" noLabel></StringInput>
        </form>
        <template #buttons>
            <Button color="dark" data-bs-dismiss="modal" @click="dismiss">
                Close
            </Button>
            <Button ref="buttonElt" @click="changePassword">
                Submit
            </Button>
        </template>
    </Modal>
</template>

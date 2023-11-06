<script setup lang="ts">
import { Day, getNextNDays, formatTime } from '@/lib/helper/calender';
import Swiper from 'swiper';
import { onMounted, ref } from 'vue';
import { confirm } from '@/modules/bootstrap/lib/confirm';
import { metadata } from '@/lib/metadata';
import { api } from '@/lib/api';
import { successToast, warningToast } from '@/modules/bootstrap/lib/toast';
import Button from '@/modules/bootstrap/components/Button.vue';

type Props = {
    property: number
    client: number,
}
const {
    property,
    client = 0
} = defineProps<Props>();
const baseUrl = metadata()?.url?.base.absolute;

const type = ref<string>('on-site')
const selectedDay = ref<string>('')
const activeDay = ref<any>(-1)

const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const daysList = ref<Day[]>(getNextNDays(0, 60))
const availableTimes = ref<any[]>([])
const timeInput = ref<any>(null)
const btnElt = ref<any>(null)

const selectDay = (day: Day, active: number) => {
    if (client == 0) {
        confirm(`You Must be logged in`, "Click Yes Button to redirect into The Login's Page").then((confirmed: boolean) => {
            if (confirmed) {
                window.location.href = baseUrl + '/Login';
            }
        });
    } else {
        selectedDay.value = day.fullDate;
        activeDay.value = active

        api().get(`/available-times?day=${selectedDay.value}`).then(({ data }: any) => {
            if (!data || data.length == 0) {
                availableTimes.value=[]
                warningToast('No times Available')
            } else {
                availableTimes.value = data.map(apiItem => {
                    const fromTime = formatTime(apiItem.from);
                    const toTime = formatTime(apiItem.to);

                    const label = `${fromTime} - ${toTime}`;

                    return {
                        value: apiItem.id,
                        label,
                    };
                });
                console.log(availableTimes.value);
            }
        });
    }
}

const setType=(newType : string)=>{
    type.value=newType;
}

const submit = () => {
    btnElt.value.start()
    let selectedTime = timeInput.value.value
    api().post(`/schedule-view`, { client: client, property: property, booking: selectedTime,type:type.value }).then(({ data }: any) => {
        if (data) {
            successToast(`View Scheduled Successfuly`)
        } else {
            warningToast('This time is already reserved')
        }
        btnElt.value.stop()
        selectedDay.value = ''
        activeDay.value = -1
    });

}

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

onMounted(() => {

    swiper.value = new Swiper(swiperElt.value, {
        slidesPerView: 1,
        slidesPerGroup: 1,
        speed: 1200,
        effect: 'fade',

        spaceBetween: 30,
        breakpoints: {
            0: {
                slidesPerView: 4,
                slidesPerGroup: 3,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 6,
                slidesPerGroup: 3,
            },
            992: {
                slidesPerView: 9,
                slidesPerGroup: 3,
            },
            1800: {
                slidesPerView: 10,
                slidesPerGroup: 3,
            }
        }
    });
})
</script>
<style scoped lang="scss"></style>
<template>
    <div class="types">
        <div class="type" :class="{ 'active': type == 'on-site' }" @click="setType('on-site')"  data-aos="fade-right"> 
            <p>On Site</p>
        </div>
        <div class="type" :class="{ 'active': type == 'video-call' }" @click="setType('video-call')"  data-aos="fade-left">
            <p>Video Call</p>
        </div>
    </div>
    <div class="days"  data-aos="fade">
        <div class="arrow" @click="goToPrevSlide()"></div>
        <div ref="swiperElt" class="swiper days-swiper">
            <div class="swiper-wrapper">
                <div v-if="daysList.length > 0" v-for="(day, i) in daysList" :key="i" class="swiper-slide"
                    @click="selectDay(day, i)" :class="{ 'active': i == activeDay }">
                    <p class="dayName">{{ day.dayName }}</p>
                    <p class="dayNum">{{ day.dayNumber }}</p>
                    <p class="month">{{ day.month }}</p>
                    <div class="check"></div>
                </div>
            </div>
        </div>
        <div class="arrow" @click="goToNextSlide()"></div>
    </div>
    <div v-if="activeDay != -1 && availableTimes.length > 0" class="time">
        <div class="row">
            <div class="col col-12 col-md-4">
                <h3>Choose a time that suits you the best</h3>
            </div>
            <div class="col col-12 col-md-8">
                <select ref="timeInput">
                    <template v-for="(time, t) in availableTimes">
                        <option :value="time.value">{{ time.label }}</option>
                    </template>
                </select>
            </div>
        </div>
        <Button class="submit" ref="btnElt" @click="submit">Submit</Button>
    </div>
    
</template>
<script lang="ts">
export default {
    name: "Offcanvas",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
import { onMounted, onUnmounted, ref, Teleport, nextTick } from 'vue';
import { Offcanvas } from 'bootstrap';
import $ from 'jquery';
import { metadata } from '@/lib/metadata';

interface Props {
    title?: string | false;
    type?: string;
    fullScreen?: boolean;
    label?: string;
    empty?: boolean;
    buttonAttrs?: any;
    backdrop?: boolean;
    keyborad?: boolean;
    scroll?: boolean;

}
const {
    title = '',
    type = 'end',
    fullScreen = false,
    empty = false,
    label = 'Offcanvas',
    buttonAttrs = {},
    backdrop = true,
    keyborad = true,
    scroll = true,
} = defineProps<Props>();

const offElement = ref<any>(null)
const offcanvas = ref<any>(null)
const btnElt = ref<any>(null)
const baseUrl = metadata()?.url?.base.absolute;
const isAuth = metadata()?.isAuth

// let mainLayout = document.querySelector('.main-wrapper');
// let header = document.querySelector('.header-wrapper');
// let footer = document.querySelector('.footer-wrapper');


const createOffcanvas = () => {
    offcanvas.value = new Offcanvas(offElement.value, {
        backdrop: backdrop,
        keyborad: keyborad,
        scroll: scroll,
    })
}

const open = () => {
    // console.log('X')
    // mainLayout?.classList.add('blur');
    // header?.classList.add('blur');
    // footer?.classList.add('blur');
    offcanvas.value.show()
}

const close = () => {
    // console.log('Close')
    // mainLayout?.classList.remove('blur');
    // header?.classList.remove('blur');
    // footer?.classList.remove('blur');
    offcanvas.value.hide()
}
//The function defineExpose give to possibality of use  some component functions from outside 
defineExpose({ open, close })

onMounted(() => {
    $(btnElt.value).off('dblclick')
    createOffcanvas()
})
onUnmounted(() => {
    offcanvas.value?.dispose()
})
</script>
<style scoped lang="scss">
.fullScreen {
    width: 100%;
    height: 100%;
}

.btn {
    border: none;
    outline: none;

    &:focus {
        border: none;
        outline: none;
    }
}

.offcanvas-body {
    padding: 0;
}
</style>
<style scoped lang="scss">
.btn-close {
    padding: 0;
    box-shadow: none;

    &:focus {
        box-shadow: none;
    }
}
</style>
<template>
    <button @click.prevent.stop="open" class="btn" v-bind="buttonAttrs" type="button" ref="btnElt">
        <slot name="button">{{ label }}</slot>
    </button>
    <Teleport to="body">
        <div tabindex="-1" :class="[{ 'fullScreen': fullScreen }, 'offcanvas offcanvas-' + type]" ref="offElement"
            v-bind="$attrs">
            <div v-if="!empty" class="offcanvas-header">
                <h5 v-if="title">{{ title }}</h5>
                <button @click.prevent.stop="close" type="button" class="btn-close btn-close"></button>
            </div>
            <div class="offcanvas-header">
                <div class="actions">
                    <a class="list-with" :href="baseUrl + '/list-with-us'">
                        <p>List with us</p>
                    </a>
                    <template v-if="isAuth">
                        <a class="login" :href='baseUrl + "/profile"'>
                            <p>Profile</p>
                        </a>
                        <a :href='baseUrl + "/wishlist"' class="favorite">
                            <svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="active">
                                <path
                                    d="M10 18.35L8.55 17.05C6.86667 15.5333 5.475 14.225 4.375 13.125C3.275 12.025 2.4 11.0373 1.75 10.162C1.1 9.28733 0.646 8.48333 0.388 7.75C0.13 7.01667 0.000666667 6.26667 0 5.5C0 3.93333 0.525 2.625 1.575 1.575C2.625 0.525 3.93333 0 5.5 0C6.36667 0 7.19167 0.183333 7.975 0.55C8.75833 0.916667 9.43333 1.43333 10 2.1C10.5667 1.43333 11.2417 0.916667 12.025 0.55C12.8083 0.183333 13.6333 0 14.5 0C16.0667 0 17.375 0.525 18.425 1.575C19.475 2.625 20 3.93333 20 5.5C20 6.26667 19.8707 7.01667 19.612 7.75C19.3533 8.48333 18.8993 9.28733 18.25 10.162C17.6 11.0373 16.725 12.025 15.625 13.125C14.525 14.225 13.1333 15.5333 11.45 17.05L10 18.35Z"
                                    fill="white" />
                            </svg>
                        </a>
                    </template>
                    <template v-else>
                        <a class="login" :href='baseUrl + "/Login"'>
                            <p>Login</p>
                        </a>
                    </template>

                </div>
                <button @click.prevent.stop="close" type="button" class="btn-close btn-close"></button>

            </div>
            <div class="offcanvas-body">
                <slot></slot>
            </div>
        </div>
    </Teleport>
</template>
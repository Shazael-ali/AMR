<script lang="ts">
export default {
    name: "Menu",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
import { metadata } from '@/lib/metadata';
import Menu from '@apps/website/apps/Menu.vue';
import { onMounted, ref } from 'vue';


interface Item {
    label: string;
    url: string;
    sub: Item[];
    active?: boolean;
}

type Props = {
    list: Item[];
    location?: string;
    sub?: boolean;
    socials?: boolean;
    click?: boolean
}

const {
    list,
    location = '',
    sub = false,
    socials = false,
    click = false,
} = defineProps<Props>();

const data = ref<Item[]>(list.map((item: Item) => {
    item.active = false
    return item
}))

const toggle = (index: number, item: Item) => {
    console.log('1');

    if (data.value[index].sub?.length > 0) {
        console.log('2');

        if (!data.value[index].active) {
            console.log('3');
            data.value.map(item => {
                item.active = false;
            });
        }
        console.log('4');
        data.value[index].active = !data.value[index].active

    } else {
        console.log('5');
        if (click) {
            console.log('6');
            // document.location.href = item.url
        }
    }

}


</script>
<style scoped lang="scss">
@import "@scss/bootstrap";
@import "@scss/mixins/responsive";

ul {
    padding: 0;
}

.social-medias {
    .facebook {
        &::before {
            content: "";
            width: 3rem;
            height: 3rem;
            display: block;
            background: url('#{$imagesPath}/icon-facebook.svg') no-repeat center;
            background-size: contain;
            position: relative;
        }
    }

    .linkedin {
        &::before {
            content: "";
            width: 3rem;
            height: 3rem;
            display: block;
            background: url('#{$imagesPath}/icon-linkedin.svg') no-repeat center;
            background-size: contain;
            position: relative;
        }
    }

    .twitter {
        &::before {
            content: "";
            width: 3rem;
            height: 3rem;
            display: block;
            background: url('#{$imagesPath}/icon-twitter.svg') no-repeat center;
            background-size: contain;
            position: relative;
        }
    }
}
</style>
<template>
    <ul v-if="sub" class="sub-menu" v-bind="$attrs">
        <li v-for="(item, i) in  data" :key="i" class="menu-item sub-menu-item">
            <template v-if="click">
                <a @click.prevent="toggle(i, item)" :class="{ 'active': item.active }" :href="item.url">{{ item.label }}
                </a>
            </template>
            <template v-else>
                <a @mouseover="toggle(i, item)" @mouseleave="toggle(i, item)" :class="{ 'active': item.active }"
                    :href="item.url">{{ item.label }}
                </a>
            </template>

            <!-- <Menu v-show="data[i].active && data[i].sub?.length > 0" :list="item.sub" sub></Menu> -->
            <Menu v-if="data[i].sub?.length > 0" :class="{ 'opened': data[i].active && data[i].sub?.length > 0 }"
                :list="item.sub" sub></Menu>
        </li>
    </ul>
    <div v-else class="menu" :class="[location != '' ? location + '-menu' : 'main-menu']">
        <div class="container-menu">
            <ul class="parent-menu">
                <template v-for="(item, i) in  data" :key="i">
                    <li class="menu-item" :class="{ 'menu-item-active': item.active }">
                        <template v-if="click">
                            <a @click.prevent="toggle(i, item)" :class="{ 'active': item.active }" :href="item.url">{{
                                item.label }}
                            </a>
                        </template>
                        <template v-else>
                            <a @mouseover="toggle(i, item)" @mouseleave="toggle(i, item)" :class="{ 'active': item.active }"
                                :href="item.url">{{ item.label }}
                            </a>
                        </template>

                        <!-- <Menu v-show="data[i].active && data[i].sub?.length > 0" :list="item.sub" sub></Menu> -->
                        <Menu v-if="data[i].sub?.length > 0"
                            :class="{ 'opened': data[i].active && data[i].sub?.length > 0 }" :list="item.sub" sub>
                        </Menu>
                    </li>
                </template>
            </ul>
            <template v-if="socials">
                <div class="social-medias">
                    <a href="https://www.instagram.com/codendot.cnd/" class="facebook" target="_blank"></a>
                    <a href="https://www.facebook.com/CodenDot" class="linkedin" target="_blank"></a>
                    <a href="https://www.linkedin.com/company/codendot" class="twitter" target="_blank"></a>
                </div>
            </template>
        </div>
    </div>
</template>

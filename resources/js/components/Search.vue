<script setup lang="ts">
import { translate } from "@/lib/metadata";
import Icon from "@/components/Icon.vue";
import { mdiClose, mdiSearchWeb } from "@mdi/js";
import { ref } from "vue";

type Props = {
  modelValue: string;
  placeholder?: any;
};

const { modelValue, placeholder = '' } = defineProps<Props>();

const emit = defineEmits(["update:modelValue", "clear", "search", "focus"]);

const changeValue = (event) => {
  emit("update:modelValue", event.target.value.trim());
};
const clear = () => {
  emit("clear");
};
const search = () => {
  emit("search");
};

const focus = () => {
  emit("focus");
};
</script>
<template>
  <div class="input-group search-input-group">
    <template v-if="$slots['start-search']">
      <slot name="start-search"> </slot>
    </template>
    <button v-if="modelValue !== ''" type="button" class="btn btn-primary" @click="clear">
      <Icon :path="mdiClose" />
    </button>
    <template v-if="$slots['before-search']">
      <slot name="before-search"> </slot>
    </template>
    <input type="text" class="form-control" :placeholder="placeholder == '' ? translate('Search...') : placeholder"
      :value="modelValue" @input="changeValue($event)" @keydown.stop.enter="search" @keydown.stop.esc="clear"
      @focus="focus" />
    <template v-if="$slots['after-search']">
      <slot name="after-search"> </slot>
    </template>
    <button type="button" class="btn btn-primary" @click.prevent="search">

      <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M20.5045 20L16.0185 15.506M18.5045 9.5C18.5045 11.7543 17.609 13.9163 16.0149 15.5104C14.4209 17.1045 12.2589 18 10.0045 18C7.75018 18 5.58817 17.1045 3.99411 15.5104C2.40005 13.9163 1.50452 11.7543 1.50452 9.5C1.50452 7.24566 2.40005 5.08365 3.99411 3.48959C5.58817 1.89553 7.75018 1 10.0045 1C12.2589 1 14.4209 1.89553 16.0149 3.48959C17.609 5.08365 18.5045 7.24566 18.5045 9.5Z"
          stroke="white" stroke-width="2" stroke-linecap="round" />
      </svg>

    </button>
    <template v-if="$slots['end-search']">
      <slot name="end-search"> </slot>
    </template>
  </div>
</template>

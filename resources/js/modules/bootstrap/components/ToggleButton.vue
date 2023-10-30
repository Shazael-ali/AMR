<script setup lang="ts">
import Button from "@/modules/bootstrap/components/Button.vue";
import { ref, onMounted, nextTick } from "vue";

defineOptions({
  inheritAttrs: false,
});

type Slots = {
  default: any;
  content(props: { element: (el: any) => void, closed: () => void }): any;
};
defineSlots<Slots>();
  const emit = defineEmits(["opened","closed"]);

const elementRef = ref<any>(null);
const opened = ref<boolean>(false);

const open = () => {
  if (opened.value) {
    opened.value = false;
    emit("closed")
  } else {
    opened.value = true;
    emit("opened")
  }
  nextTick(() => {
    elementRef.value?.open?.();
    nextTick(() => {
      elementRef.value?.update?.();
    })
  });
};

const elementRefHandler = (el: any) => {
  elementRef.value = el;
};

const closed = () => {
  opened.value = false;
}
defineExpose({ open,closed });

onMounted(() => { });
</script>
<template>
  <Button @click="open" v-bind="$attrs">
    <slot></slot>
  </Button>
  <template v-if="opened">
    <div class="content toggle-content">
      <slot name="content" :element="elementRefHandler" :closed="closed"></slot>
    </div>
  </template>
</template>

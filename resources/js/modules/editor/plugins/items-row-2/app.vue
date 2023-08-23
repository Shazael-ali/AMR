<script setup lang="ts">
import { ref } from 'vue';
import { createModel } from '@/modules/form/hooks/model';
import { ItemsRowTwo } from './model';
import TextInput from '@/modules/form/components/TextInput.vue';
import StringInput from '@/modules/form/components/StringInput.vue';
import ImageInput from '@/modules/upload/components/form/ImageInput.vue';
import RadioInput from '@/modules/form/components/RadioInput.vue';
import RangeInput from '@/modules/form/components/RangeInput.vue';

interface Items {
    value: any;
    label: string;
}

type Props = {
    data: any
}

const props = defineProps<Props>()

const [model, newModel, destroyModel] = createModel(ItemsRowTwo)

const image = ref<any>(props.data?.image ?? null)
const name = ref<any>(props.data?.name ?? "")
const directions: Items[] = [
    { label: 'Right', value: 'right' },
    { label: 'Left', value: 'left' },
]

const widthOptions: string[] = [
    '2',
    '3',
    '4',
    '5',
    '6',
    '7',
    '8',
    '9',
    '10',
]

newModel(props.data)

defineExpose({ validate: () => model.value?.validate(), form: () => model.value?.data })

</script>
<style scoped lang="scss" >
@import "@scss/bootstrap";

.row {
    padding: 1rem 0;
    margin-bottom: 1.2rem;
    border: 1px dashed $gray-font-3;
    border-radius: 10px;
    margin-left: 1rem;

    .field-wrapper {
        &:not(:last-child) {
            margin-bottom: .6rem;
        }


    }
}
</style>
<template>
    <template v-if="model">
        <form @submit.prevent>
            <template v-if="model.data.direction === 'right'">
                <div class="row">
                    <div class="col-7">
                        <StringInput :field="model.title" />
                        <TextInput :field="model.text" style="height:102px" />
                    </div>
                    <div class="col-5">
                        <ImageInput :field="model.image"></ImageInput>
                        <RadioInput :field="model.direction" :options="directions" inline></RadioInput>
                        <RangeInput :field="model.widthOptions" :options="widthOptions" inline :min="2" :max="10">
                        </RangeInput>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="row">
                    <div class="col-5">
                        <ImageInput :accept="['image/png', 'image/jpeg']" :field="model.image"></ImageInput>
                        <RadioInput :field="model.direction" :options="directions" inline></RadioInput>
                        <RangeInput :field="model.widthOptions" :options="widthOptions" inline :min="2" :max="10">
                        </RangeInput>
                    </div>
                    <div class="col-7">
                        <StringInput :field="model.title" />
                        <TextInput :field="model.text" style="height:102px" />
                    </div>
                </div>
            </template>
        </form>
    </template>
</template>
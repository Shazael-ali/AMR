<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { Card } from '@/modules/editor/plugins/card/model';
import TextInput from '@/modules/form/components/TextInput.vue';
import StringInput from '@/modules/form/components/StringInput.vue';
import ImageInput from '@/modules/upload/components/form/ImageInput.vue';
import RadioInput from '@/modules/form/components/RadioInput.vue';

type Props = {
    data: any
}
interface Items {
    value: any;
    label: string;
}

const props = defineProps<Props>()

const [model, newModel, destroyModel] = createModel(Card)
const directions: Items[] = [
    { label: 'Top', value: 'top' },
    { label: 'Bottom', value: 'botoom' },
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
            <div class="row">
                <template v-if="model.data.direction === 'top'">
                    <div class="col-8">
                        <ImageInput :accept="['image/png', 'image/jpeg']" :field="model.image"></ImageInput>
                        <StringInput :field="model.title" />
                        <TextInput :field="model.text" style="height:102px" />
                    </div>
                </template>
                <template v-else>
                    <div class="col-8">
                        <StringInput :field="model.title" />
                        <TextInput :field="model.text" style="height:102px" />
                        <ImageInput :accept="['image/png', 'image/jpeg']" :field="model.image"></ImageInput>
                    </div>
                </template>
                <div class="col-4">
                    <RadioInput :field="model.direction" :options="directions" inline></RadioInput>
                </div>
            </div>
        </form>
    </template>
</template>
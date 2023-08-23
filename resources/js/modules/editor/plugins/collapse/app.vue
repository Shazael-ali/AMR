<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { Collapse } from './model';
import TextInput from '@/modules/form/components/TextInput.vue';
import StringInput from '@/modules/form/components/StringInput.vue';

type Props = {
    data: any
}

const props = defineProps<Props>()

const [model, newModel, destroyModel] = createModel(Collapse)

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
                <div class="col-5">
                    <StringInput :field="model.label" />
                </div>
                <div class="col-7">
                    <TextInput :field="model.content" style="height:102px" />
                </div>
            </div>

        </form>
    </template>
</template>
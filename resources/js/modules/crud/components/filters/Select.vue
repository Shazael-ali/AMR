<script
    setup
    lang="ts"
    generic="S extends string = string"
>
import { createModel } from '@/modules/form/hooks/model';
import { Field as CrudField } from '../../lib/crud';
import { Field } from '@/modules/form/lib/field';
import { Model } from '@/modules/form/lib/model';
import { onMounted, onUnmounted } from 'vue';
import SelectInput from '@/modules/form/components/SelectInput.vue';

type Props = {
    field: CrudField<S>;
        options: any
}
const { field, options } = defineProps<Props>()

type Emits = {
    filter: [field: CrudField<S>, filter: any]
}
const emit = defineEmits<Emits>()

class SelectFilter extends Model {

    get value(): Field {
        return this.field('value', field.label, this.initData?.value ?? '');
    }

    get rules(): any[] {
        return [];
    }
}

const [model, newModel, destroyModel] = createModel<SelectFilter>(SelectFilter)

const send = () => {
    if (model.value) {
        const filter: any = {};
        filter.and = [{ [field.name]: model.value.value.value }];
        emit('filter', field, filter);
    }
}

onMounted(() => {
    newModel();
})

onUnmounted(() => {
    destroyModel();
})
</script>
<template>
    <form
        v-if="model"
        @submit.prevent="send"
    >
        <div class="mb-4">
            <SelectInput
                :field="model.value"
                :options="options"
            />
        </div>
        <slot></slot>
    </form>
</template>

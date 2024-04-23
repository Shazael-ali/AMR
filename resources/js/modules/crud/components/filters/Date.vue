<script setup lang="ts" generic="S extends string = string">
import { Field as CrudField } from '../../lib/crud';
import { Field } from '@/modules/form/lib/field';
import { Model } from '@/modules/form/lib/model';
import DateInput from '@/modules/calendar/components/DateInput.vue';
import { createModel } from '@/modules/form/hooks/model';
import { onMounted, onUnmounted } from 'vue';

type Props = {
    field: CrudField<S>;
}
const { field } = defineProps<Props>()

type Emits = {
    filter: [field: CrudField<S>, filter: any]
}
const emit = defineEmits<Emits>()

class DateFilter extends Model {

    get fromDate(): Field {
        return this.field('fromDate', 'From Date', this.initData?.fromDate ?? '');
    }

    get toDate(): Field {
        return this.field('toDate', 'To Date', this.initData?.toDate ?? '');
    }

    get rules(): any[] {
        return [];
    }
}

const [model, newModel, destroyModel] = createModel<DateFilter>(DateFilter)

const send = () => {
    if (model.value) {
        const filter: any = {};
        filter.and = [];
        filter.and.push({ [field.name]: { gte: encodeURI(`${model.value.fromDate.value}`) } })
        filter.and.push({ [field.name]: { lte: encodeURI(`${model.value.toDate.value}`) } })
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
    <form v-if="model" @submit.prevent="send">
        <div class="mb-4">
            <DateInput :field="model.fromDate" popover cleanable />
        </div>
        <div class="mb-4">
            <DateInput :field="model.toDate" popover cleanable />
        </div>
        <slot></slot>
    </form>
</template>

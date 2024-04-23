<script
    setup
    lang="ts"
    generic="S extends string = string"
>
import Icon from '@/components/Icon.vue';
import { Field } from '../lib/crud';
import { mdiFilter } from '@mdi/js';
import { computed, shallowRef } from 'vue';
import Popover from '@/modules/bootstrap/components/Popover.vue';
import { translate } from '@/lib/metadata';
import Button from '@/modules/bootstrap/components/Button.vue';

// filters
import Date from './filters/Date.vue';
import Select from './filters/Select.vue';
import Text from './filters/Text.vue';
import Number from './filters/Number.vue';

type Props = {
    field: Field<S>;
}
const { field } = defineProps<Props>()

type Emits = {
    filter: [field: Field<S>, filter: any]
}
const emit = defineEmits<Emits>()

const popover = shallowRef<typeof Popover>()

const components = {
    date: Date,
    select: Select,
    text: Text,
    number: Number,
}

const component = computed(() => components[`${field?.filter?.type}`] ?? null)

const open = () => {
    popover.value?.open?.()
}

const close = () => {
    popover.value?.close?.()
}

const sendFiltration = (field, filter: any) => {
    emit('filter', field, filter);
}

</script>
<template>
    <template v-if="field?.filter">
        <Popover
            ref="popover"
            :title="field.label"
            trigger="manual"
        >
            <template #="{ element }">
                <span :ref="element" role="button">
                    <Icon
                        :path="mdiFilter"
                        @click.stop.prevent="open"
                    />
                </span>
            </template>
            <template #content="{ element }">
                <div
                    :ref="element"
                    class="d-flex flex-column gap-3 w-100 align-items-center"
                >
                    <slot>
                        <component
                            :is="component"
                            :field="field"
                            v-bind="field?.filter.props"
                            @filter="sendFiltration"
                        >
                            <div class="d-flex gap-3 align-content-center">
                                <Button
                                    @click="close"
                                    size="sm"
                                    color="secondary"
                                    outline
                                >
                                    {{ translate('Cancel') }}
                                </Button>
                                <Button
                                    type="submit"
                                    size="sm"
                                    class="text-white"
                                >
                                    {{ translate('Ok') }}
                                </Button>
                            </div>
                        </component>
                    </slot>
                </div>
            </template>
        </Popover>
    </template>
</template>

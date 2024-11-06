<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { AssessmentForm } from '@/forms/assessment-form';
import { api } from '@/lib/api';
import { nextTick, ref } from 'vue';
import { dangerToast, successToast } from '@/modules/bootstrap/lib/toast';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
import RecaptchaInput from '@/modules/form/components/RecaptchaInput.vue';

const [model, newModel, destroyModel] = createModel(AssessmentForm)

const buttonElt = ref<any>(null)

interface Item {
    value: any;
    label: string;
}

const types: Item[] = [
    { label: 'Sale', value: 'sale' },
    { label: 'Rent', value: 'rent' },
]

const activeDropDown = ref<any>(null)
const activeType = ref<any>(types[0].label)

const send = () => {
    model.value?.validate()?.then((valid: boolean) => {
        if (valid) {
            const data: any = model.value?.data
            buttonElt.value.start()
            api().track().post("/list-property", { 'data': data }).then((response: any) => {
                successToast(
                    `Your form has submitted successfuly`
                );
                destroyModel()
                nextTick(() => {
                    newModel()
                })
                //  buttonElt.value.stop()
            });
        } else {
            dangerToast('Missing Required Parameter');
        }
    });
}

const setActive = (active: string) => {
    activeDropDown.value = activeDropDown.value === active ? null : active;
};

const setFieldValue = (field: string, value: any) => {
    activeDropDown.value = null
    if (model.value && field in model.value) {

        model.value[field].update(value);

        if (field === 'type') {
            if (value) {
                activeType.value = value.label;
            }
        }
    }
}

newModel()
</script>
<template>
    <div class="form-body">
        <form
            @submit.prevent="send"
            v-if="model"
        >
            <div class="row">
                <div class="field col-6">
                    <StringInput
                        noLabel
                        :field="model?.first_name"
                        :placeholder="model.first_name.label + '*'"
                    >
                    </StringInput>
                </div>
                <div class="field col-6">
                    <StringInput
                        noLabel
                        :field="model?.last_name"
                        :placeholder="model.last_name.label + '*'"
                    >
                    </StringInput>
                </div>
                <div class="field col-6">
                    <StringInput
                        noLabel
                        :field="model?.email"
                        :placeholder="model.email.label + '*'"
                    ></StringInput>
                </div>
                <div class="field col-6">
                    <PhoneInput
                        noLabel
                        :field="model?.phone"
                        :placeholder="model.phone.label + '*'"
                        defaultCountry="AE"
                        defaultCallingCode="971"
                    >
                    </PhoneInput>
                </div>
                <div class="field col-12">
                    <div
                        v-if="types.length > 0"
                        class="filter"
                        :class="{ 'active': activeDropDown == 'type' }"
                    >
                        <div
                            class="select"
                            @click="setActive('type')"
                        >
                            <p>{{ activeType }}</p>
                        </div>
                        <div
                            class="dropdown"
                            :class="{ 'active': activeDropDown == 'type' }"
                        >
                            <div
                                v-for="(item, i) in types"
                                :key="i"
                                class="dropdown-item"
                                :class="{ 'active': activeType == item.label }"
                                @click="setFieldValue('type', item)"
                            >
                                <span>{{ item.label }}</span>
                            </div>
                        </div>
                    </div>
                    <!--<SelectInput noLabel :field="model?.type" :options="types" :placeholder="model.type.label + '*'">
                    </SelectInput>-->
                </div>
                <div class="field col-12">
                    <StringInput
                        noLabel
                        :field="model?.property_address"
                        :placeholder="model.property_address.label + '*'"
                    >
                    </StringInput>
                </div>
            </div>
            <RecaptchaInput :field="model.recap">
            </RecaptchaInput>

            <div class="feet">
                <Button
                    type="submit"
                    ref="buttonElt"
                    :text="''"
                    :loading-text="'SENDING...'"
                >Submit</Button>
                <span class="txt">By clicking Submit, you agree to our Terms & Privacy Policy.</span>
            </div>
        </form>
    </div>
</template>

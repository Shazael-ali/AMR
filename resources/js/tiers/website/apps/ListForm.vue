<script setup lang="ts">

import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { ListForm } from '@/forms/list-form';
import { api } from '@/lib/api';
import { nextTick, ref } from 'vue';
import { dangerToast, successToast } from '@/modules/bootstrap/lib/toast';
import { Item } from '@/modules/form/components/checkInput.vue';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
import { metadata } from '@/lib/metadata';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import RecaptchaInput from '@/modules/form/components/RecaptchaInput.vue';

const [model, newModel, destroyModel] = createModel(ListForm)

const buttonElt = ref<any>(null)
const options: Item[] = [
    { label: '', value: 1 }
]

const types: Item[] = [
    { label: 'Sale', value: 'sale' },
    { label: 'Rent', value: 'rent' },
]

const propertyTypes: Item[] = [
    { label: 'Residential', value: 'residential' },
    { label: 'Commertial', value: 'commertial' },
]

const activeDropDown = ref<any>(null)
const activeType = ref<any>(types[0].label)
const activePropertyType = ref<any>(propertyTypes[0].label)

const save = () => {
    model.value?.validate()?.then((valid: boolean) => {
        if (valid) {
            const data: any = model.value?.data
            buttonElt.value.start()
            api().track().post("/list-with-us", { 'data': data }).then((response: any) => {
                successToast(
                    `Request sent Successfully`
                );

                destroyModel()
                nextTick(() => {
                    newModel()
                })

                // buttonElt.value.stop()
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
        if (field === 'propertyType') {
            if (value) {
                activePropertyType.value = value.label;
            }
        }
    }
}

newModel()
</script>
<template>
    <div class="list-property-box">
        <h1>List Your Property</h1>
        <div class="form-body">
            <form
                @submit.prevent="save"
                v-if="model"
            >
                <div class="row">
                    <div class="field col-12">
                        <StringInput
                            noLabel
                            :field="model?.full_name"
                            :placeholder="model.full_name.label + '*'"
                        >
                        </StringInput>
                    </div>
                    <div class="field col-12">
                        <StringInput
                            noLabel
                            :field="model?.email"
                            :placeholder="model.email.label + '*'"
                        ></StringInput>
                    </div>
                    <div class="field col-12">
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
                        <div
                            v-if="propertyTypes.length > 0"
                            class="filter"
                            :class="{ 'active': activeDropDown == 'propertyType' }"
                        >
                            <div
                                class="select"
                                @click="setActive('propertyType')"
                            >
                                <p>{{ activePropertyType }}</p>
                            </div>
                            <div
                                class="dropdown"
                                :class="{ 'active': activeDropDown == 'propertyType' }"
                            >
                                <div
                                    v-for="(item, i) in propertyTypes"
                                    :key="i"
                                    class="dropdown-item"
                                    :class="{ 'active': activePropertyType == item.label }"
                                    @click="setFieldValue('propertyType', item)"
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
                <RecaptchaInput :field="model.recap"></RecaptchaInput>
                <Button
                    type="submit"
                    ref="buttonElt"
                    :text="''"
                    :loading-text="'SENDING...'"
                >Submit Details</Button>
            </form>
        </div>
    </div>
</template>

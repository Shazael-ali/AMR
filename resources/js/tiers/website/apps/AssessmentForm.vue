<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { AssessmentForm } from '@/forms/assessment-form';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { successToast } from '@/modules/bootstrap/lib/toast';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';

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


const send = () => {

    const data: any = model.value?.data
    buttonElt.value.start()
    api().track().post("/list-property", { 'data': data }).then((response: any) => {
        successToast(
            `Your form has submitted successfuly`
        );
        buttonElt.value.stop()
    });
}

newModel()
</script>
<template>
    <div class="form-body">
        <form @submit.prevent="send" v-if="model">
            <div class="row">
                <div class="field col-6">
                    <StringInput noLabel :field="model?.first_name" :placeholder="model.first_name.label + '*'">
                    </StringInput>
                </div>
                <div class="field col-6">
                    <StringInput noLabel :field="model?.last_name" :placeholder="model.last_name.label + '*'"></StringInput>
                </div>
                <div class="field col-6">
                    <StringInput noLabel :field="model?.email" :placeholder="model.email.label + '*'"></StringInput>
                </div>
                <div class="field col-6">
                    <PhoneInput noLabel :field="model?.phone" :placeholder="model.phone.label + '*'" defaultCountry="AE"
                        defaultCallingCode="971">
                    </PhoneInput>
                </div>
                <div class="field col-12">
                    <SelectInput noLabel :field="model?.type" :options="types" :placeholder="model.type.label + '*'">
                    </SelectInput>
                </div>
                <div class="field col-12">
                    <StringInput noLabel :field="model?.property_address" :placeholder="model.property_address.label + '*'">
                    </StringInput>
                </div>
            </div>
            <div class="feet">
                <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Submit</Button>
                <span class="txt">By clicking Submit, you agree to our Terms & Privacy Policy.</span>
            </div>
        </form>
    </div>
</template>
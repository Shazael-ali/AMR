<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { AssessmentForm } from '@/forms/assessment-form';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { successToast } from '@/modules/bootstrap/lib/toast';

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
    console.log('testtttt');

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
                    <StringInput noLabel :field="model?.firstName" :placeholder="model.firstName.label + '*'"></StringInput>
                </div>
                <div class="field col-6">
                    <StringInput noLabel :field="model?.lastName" :placeholder="model.lastName.label + '*'"></StringInput>
                </div>
                <div class="field col-6">
                    <StringInput noLabel :field="model?.email" :placeholder="model.email.label + '*'"></StringInput>
                </div>
                <div class="field col-6">
                    <StringInput noLabel :field="model?.phoneNumber" :placeholder="model.phoneNumber.label + '*'">
                    </StringInput>
                </div>
                <div class="field col-12">
                    <SelectInput noLabel :field="model?.listingType" :options="types"
                        :placeholder="model.listingType.label + '*'">
                    </SelectInput>
                </div>
                <div class="field col-12">
                    <StringInput noLabel :field="model?.propertyAddress" :placeholder="model.propertyAddress.label + '*'">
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
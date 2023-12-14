<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { CareerForm } from '@/forms/career-form';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { successToast } from '@/modules/bootstrap/lib/toast';
import TextInput from '@/modules/form/components/TextInput.vue';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
import FileInput from '@/modules/upload/components/form/FileInput.vue';

const [model, newModel, destroyModel] = createModel(CareerForm)

type Props = {
    position: string;
};
const { position } = defineProps<Props>();

const buttonElt = ref<any>(null)

interface Item {
    value: any;
    label: string;
}

const languages: Item[] = [
    { label: 'Choose conversation preferred language', value: '' },
    { label: 'Arabic', value: 'arabic' },
    { label: 'English', value: 'english' },
]


const send = () => {

    const data: any = model.value?.data
    buttonElt.value.start()
    api().track().post("/contact-form", { 'data': data }).then((response: any) => {
        successToast(
            `Your form has submitted successfuly`
        );
        buttonElt.value.stop()
    });
}

newModel()
</script>
<template>
    <section class="career-form-section">
        <div class="container">
            <p><b>Interested in our job?</b> Apply Now</p>
            <div class="form-body">
                <form @submit.prevent="send" v-if="model">
                    <div class="row">
                        <div class="field col-12 col-md-4">
                            <StringInput noLabel :field="model?.fullName" :placeholder="model.fullName.label + '*'">
                            </StringInput>
                        </div>
                        <div class="field col-12 col-md-4">
                            <StringInput noLabel :field="model?.email" :placeholder="model.email.label + '*'"></StringInput>
                        </div>
                        <div class="field col-12 col-md-4">
                            <PhoneInput noLabel :field="model?.phoneNumber" :placeholder="model.phoneNumber.label + '*'"
                                defaultCountry="AE" defaultCallingCode="971">
                            </PhoneInput>
                        </div>
                        <div class="field col-12">
                            <SelectInput noLabel :field="model?.language" :options="languages"
                                :placeholder="model.language.label + '*'">
                            </SelectInput>
                        </div>
                        <div class="field col-12 col-md-4">
                            <FileInput noLabel :field="model?.cv" :placeholder="model.cv.label + '*'">
                            </FileInput>
                        </div>
                    </div>
                    <div class="feet">
                        <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Send</Button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>
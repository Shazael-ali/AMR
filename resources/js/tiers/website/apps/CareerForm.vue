<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { CareerForm } from '@/forms/career-form';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { dangerToast, successToast } from '@/modules/bootstrap/lib/toast';
import TextInput from '@/modules/form/components/TextInput.vue';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
import FileInput from '@/modules/upload/components/form/FileInput.vue';
import { metadata } from '@/lib/metadata';
import RecaptchaInput from '@/modules/form/components/RecaptchaInput.vue';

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
const activeDropDown = ref<any>(null)
const activeLanguage = ref<any>(languages[0].label)


const send = () => {
    model.value?.validate()?.then((valid: boolean) => {
        if (valid) {
            const data: any = model.value?.data
            buttonElt.value.start()
            api().track().post("/career-form", { 'data': data }).then((response: any) => {
                successToast(
                    `Your application has submitted successfuly`
                );
                buttonElt.value.stop()
                setTimeout(function () {
                    window.location.replace(metadata()?.url?.base.absolute + '/careers') // Replace with your desired URL
                }, 3000);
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
    if (model.value && field in model.value) {

        model.value[field].update(value);

        if (field === 'language') {
            if (value) {
                activeLanguage.value = value.label;
            }
            activeDropDown.value = value
        }
    }
}

newModel({
    title: position
})
</script>
<template>
    <section class="career-form-section">
        <div class="container">
            <p><b>Interested in our job?</b> Apply Now</p>
            <div class="form-body">
                <form
                    @submit.prevent="send"
                    v-if="model"
                >
                    <div class="row">
                        <div class="field col-12 col-md-4">
                            <StringInput
                                noLabel
                                :field="model?.fullName"
                                :placeholder="model.fullName.label + '*'"
                            >
                            </StringInput>
                        </div>
                        <div class="field col-12 col-md-4">
                            <StringInput
                                noLabel
                                :field="model?.email"
                                :placeholder="model.email.label + '*'"
                            >
                            </StringInput>
                        </div>
                        <div class="field col-12 col-md-4">
                            <PhoneInput
                                noLabel
                                :field="model?.phoneNumber"
                                :placeholder="model.phoneNumber.label + '*'"
                                defaultCountry="AE"
                                defaultCallingCode="971"
                            >
                            </PhoneInput>
                        </div>
                        <div class="field col-12">
                            <div
                                v-if="languages.length > 0"
                                class="filter"
                                :class="{ 'active': activeDropDown == 'language' }"
                            >
                                <div
                                    class="select"
                                    @click="setActive('type')"
                                >
                                    <p>{{ activeLanguage }}</p>
                                </div>
                                <div
                                    class="dropdown"
                                    :class="{ 'active': activeDropDown == 'type' }"
                                >
                                    <div
                                        v-for="(item, i) in languages"
                                        :key="i"
                                        class="dropdown-item"
                                        :class="{ 'active': activeLanguage == item.label }"
                                        @click="setFieldValue('language', item)"
                                    >
                                        <span>{{ item.label }}</span>
                                    </div>
                                </div>
                            </div>
                            <!--<SelectInput noLabel :field="model?.language" :options="languages"
                                :placeholder="model.language.label + '*'">
                            </SelectInput>-->
                        </div>
                        <div class="field col-12 col-md-4">
                            <FileInput
                                noLabel
                                :field="model?.cv"
                                :placeholder="model.cv.label + '*'"
                            >
                            </FileInput>
                        </div>
                    </div>

                    <RecaptchaInput :field="model.recap"></RecaptchaInput>

                    <div class="feet">
                        <Button
                            type="submit"
                            ref="buttonElt"
                            :text="''"
                            :loading-text="'SENDING...'"
                        >Send</Button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>

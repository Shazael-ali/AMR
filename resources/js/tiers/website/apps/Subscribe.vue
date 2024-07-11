<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import TextInput from '@/modules/form/components/TextInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { Subscribe } from '@/forms/subscribe';
import { api } from '@/lib/api';
import { nextTick, ref } from 'vue';
import { dangerToast, successToast } from '@/modules/bootstrap/lib/toast';

const [model, newModel, destroyModel] = createModel(Subscribe)

const buttonElt = ref<any>(null)

const send = () => {
    model.value?.validate()?.then((valid: boolean) => {
        if (valid) {
            const data: any = model.value?.data
            buttonElt.value.start()
            api().track().post("/subscribe", { 'data': data }).then((response: any) => {
                console.log(response);
                if (response.data == 0) {
                    successToast(
                        `Email added successfully`
                    );
                } else {
                    successToast(
                        `Your email already exists`
                    );
                }
                destroyModel()
                nextTick(() => {
                    newModel()
                })
                buttonElt.value.stop()
            });
        }
    });
}


newModel()
</script>
<template>
    <div class="form-body">
        <form @submit.prevent="send" v-if="model">
            <div class="row">
                <div class="field col-9">
                    <StringInput noLabel :field="model?.email" :placeholder="model.email.label + '*'" ref="emailstr">
                    </StringInput>
                </div>
                <div class="field col-3">
                    <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Submit</Button>
                </div>
            </div>
        </form>
    </div>
</template>
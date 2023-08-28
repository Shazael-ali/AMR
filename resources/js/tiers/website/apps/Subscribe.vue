<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import TextInput from '@/modules/form/components/TextInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { Subscribe } from '@/forms/subscribe';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { successToast } from '@/modules/bootstrap/lib/toast';

const [model, newModel, destroyModel] = createModel(Subscribe)

const buttonElt = ref<any>(null)

const send = () => {
    const data: any = model.value?.data
    buttonElt.value.start()
    api().track().post("/send-form", { 'data': data }).then((response: any) => {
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
                <div class="field col-9">
                    <StringInput noLabel :field="model?.email" :placeholder="model.email.label"></StringInput>
                </div>
                <div class="field col-3">
                    <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Submit</Button>
                </div>
            </div>
        </form>
    </div>
</template>
<script setup lang="ts">

import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import TextInput from '@/modules/form/components/TextInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { Client } from '@/forms/check-email';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { dangerToast, successToast } from '@/modules/bootstrap/lib/toast';
import checkInput, { Item } from '@/modules/form/components/checkInput.vue';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
import { metadata } from '@/lib/metadata';

const [model, newModel, destroyModel] = createModel(Client)

const buttonElt = ref<any>(null)
const options: Item[] = [
  { label: '', value: 1 }
]

const forgotpassword = () => {
  model.value?.validate()?.then((valid: boolean) => {
    if (valid) {
      const data: any = model.value?.data
      const iddd = "emailform"


      buttonElt.value.start()
      api().track().post("/sendforgotemail", { 'data': data }).then((response: any) => {
        if (response.data == 0) {
          successToast(
            'User account not found')
        } else {
          successToast(
            'Check your email for the Forgot password link')
          setTimeout(function () {
            window.location.replace(metadata()?.url?.base.absolute + '/Login')  // Replace with your desired URL
          }, 3000);
        }

        console.log(response)
        buttonElt.value.stop()
        //  window.location.replace(metadata()?.url?.base.absolute + '/Login')
      });
    } else {
      dangerToast('Missing Required Parameter');
    }
  });
}

newModel()
</script>
<template>
  <div class="client-forgot-password-box">
    <h1>Forgot password</h1>
    <p class="subtitle">Email</p>
    <div class="form-body" id="emailform">
      <form @submit.prevent="forgotpassword" v-if="model">
        <div class="row">

          <div class="field col-12">
            <StringInput noLabel :field="model?.username" :placeholder="model.username.label"></StringInput>
          </div>

        </div>

        <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Send</Button>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">

import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import TextInput from '@/modules/form/components/TextInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { Client } from '@/forms/check-password';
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

type Props = {
  token: any[],
}
const props = defineProps<Props>();
const token = ref<any[]>(props.token)
console.log(token.value);

const changepassword = () => {
  model.value?.validate()?.then((valid: boolean) => {
    if (valid) {
      const data: any = model.value?.data
      buttonElt.value.start()
      api().track().post("/setnewpassword", { 'data': data, 'token': token.value }).then((response: any) => {
        if (response.data == 0) {
          successToast(
            'Password reset token you provided is invalid. Please try again by requesting a new password reset link')

          setTimeout(function () {
            window.location.replace(metadata()?.url?.base.absolute + '/forgotpassword') // Replace with your desired URL
          }, 3000);

        } else {
          successToast(
            'The password has been updated successfully')
          setTimeout(function () {
            window.location.replace(metadata()?.url?.base.absolute + '/Login')  // Replace with your desired URL
          }, 2000);

        }

        buttonElt.value.stop()
        // window.location.replace(metadata()?.url?.base.absolute + '/Login')
      });
    } else {
      dangerToast('Missing Required Parameter');
    }
  });
}

newModel()
</script>
<template>
  <div class="client-change-password-box">
    <h1>Change Password</h1>
    <p class="subtitle">Change Password</p>
    <div class="form-body">
      <form @submit.prevent="changepassword" v-if="model">
        <div class="row">

          <div class="field col-12">
            <StringInput type="password" noLabel :field="model?.password" :placeholder="model.password.label">
            </StringInput>
          </div>
          <div class="field col-12">
            <StringInput type="password" noLabel :field="model?.confirmPassword"
              :placeholder="model.confirmPassword.label"></StringInput>
          </div>
        </div>

        <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Signup</Button>
      </form>
    </div>
  </div>
</template>

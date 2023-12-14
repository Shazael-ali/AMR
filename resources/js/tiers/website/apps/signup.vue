<script setup lang="ts">

import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import TextInput from '@/modules/form/components/TextInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { Client } from '@/forms/client';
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

const signup = () => {
  model.value?.validate()?.then((valid: boolean) => {
    if (valid) {
      const data: any = model.value?.data
      buttonElt.value.start()
      api().track().post("/signup", { 'data': data }).then((response: any) => {
        successToast(
          `Account Created Successfully`
        );
        buttonElt.value.stop()
        window.location.replace(metadata()?.url?.base.absolute + '/Login')
      });
    } else {
      dangerToast('Missing Required Parameter');
    }
  });
}

newModel()
</script>
<template>
  <div class="client-signup-box">
    <h1>Sign up</h1>
    <p class="subtitle">Create an account</p>
    <div class="form-body">
      <form @submit.prevent="signup" v-if="model">
        <div class="row">
          <div class="field col-12">
            <StringInput noLabel :field="model?.name" :placeholder="model.name.label"></StringInput>
          </div>
          <div class="field col-12">
            <StringInput noLabel :field="model?.username" :placeholder="model.username.label"></StringInput>
          </div>
          <div class="field col-12">
            <PhoneInput noLabel :field="model?.phone" :placeholder="model.phone.label + '*'" defaultCountry="AE"
              defaultCallingCode="971">
            </PhoneInput>
          </div>
          <div class="field col-12">
            <StringInput type="password" noLabel :field="model?.password" :placeholder="model.password.label">
            </StringInput>
          </div>
          <div class="field col-12">
            <StringInput type="password" noLabel :field="model?.confirmPassword"
              :placeholder="model.confirmPassword.label"></StringInput>
          </div>
        </div>
        <div class="feet">
          <checkInput :options="options" noLabel :field="model?.privacy"></checkInput>
          <p>
            I agree on AMR <b><a href="">Privacy Policy</a></b> and <b><a href="">Terms & Conditions</a></b>
          </p>
        </div>
        <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Signup</Button>
      </form>
    </div>
  </div>
</template>

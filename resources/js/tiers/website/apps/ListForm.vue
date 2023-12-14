<script setup lang="ts">

import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { ListForm } from '@/forms/list-form';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { dangerToast, successToast } from '@/modules/bootstrap/lib/toast';
import { Item } from '@/modules/form/components/checkInput.vue';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
import { metadata } from '@/lib/metadata';
import SelectInput from '@/modules/form/components/SelectInput.vue';

const [model, newModel, destroyModel] = createModel(ListForm)

const buttonElt = ref<any>(null)
const options: Item[] = [
  { label: '', value: 1 }
]

const types: Item[] = [
  { label: 'Sale', value: 'sale' },
  { label: 'Rent', value: 'rent' },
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
  <div class="list-property-box">
    <h1>List Your Property</h1>
    <div class="form-body">
      <form @submit.prevent="signup" v-if="model">
        <div class="row">
          <div class="field col-12">
            <StringInput noLabel :field="model?.full_name" :placeholder="model.full_name.label + '*'">
            </StringInput>
          </div>
          <div class="field col-12">
            <StringInput noLabel :field="model?.email" :placeholder="model.email.label + '*'"></StringInput>
          </div>
          <div class="field col-12">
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

        <Button type="submit" ref="buttonElt" :text="''" :loading-text="'SENDING...'">Submit Details</Button>
      </form>
    </div>
  </div>
</template>

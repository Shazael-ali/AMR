<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import StringInput from '@/modules/form/components/StringInput.vue';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import Button from '@/modules/bootstrap/components/Button.vue';
import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model";
import { api } from '@/lib/api';
import { ref } from 'vue';
import { successToast } from '@/modules/bootstrap/lib/toast';
import PhoneInput from '@/modules/form/components/PhoneInput.vue';
class InterestForm extends Model {



    get fullName (): Field {
        return this.field("fullName", "Full Name", this.initData?.fullName ?? '')
    }

    get email (): Field {
        return this.field("email", 'Email Address', this.initData?.email ?? '')
    }

    get phoneNumber (): Field {
        return this.field("phoneNumber", 'Phone Number', this.initData?.phoneNumber ?? '')
    }
    // get modelId (): Field {
    //     return this.field("modelId", 'Model ID', this.initData?.modelId ?? '')
    // }
    get rules (): any[] {
        return []
    }
}


const [model, newModel, destroyModel] = createModel(InterestForm)

type Props = {
    offplan: object;
};
const { offplan } = defineProps<Props>();

const buttonElt = ref<any>(null)


console.log('offplan', offplan);

const send = () => {
    const data: any = model.value?.data
    buttonElt.value.start()
    api().track().post("/interest-form", { 'data': data, offplan: offplan }).then((response: any) => {

        successToast(
            `Your interest has registered successfuly`
        );
        buttonElt.value.stop()
    });
}

newModel()
</script>
<template>
    <div class="InterestForm">
        <h3>Register your interest</h3>
        <div class="form-body">
            <form
                @submit.prevent="send"
                v-if="model"
            >
                <StringInput
                    noLabel
                    :field="model?.fullName"
                    :placeholder="model.fullName.label + '*'"
                >
                </StringInput>
                <StringInput
                    noLabel
                    :field="model?.email"
                    :placeholder="model.email.label + '*'"
                ></StringInput>
                <PhoneInput
                    noLabel
                    :field="model?.phoneNumber"
                    :placeholder="model.phoneNumber.label + '*'"
                    defaultCountry="AE"
                    defaultCallingCode="971"
                >
                </PhoneInput>
                <div class="feet">
                    <Button
                        type="submit"
                        ref="buttonElt"
                        :text="''"
                        :loading-text="'SENDING...'"
                    >SUBMIT</Button>
                </div>
            </form>
        </div>
    </div>
</template>

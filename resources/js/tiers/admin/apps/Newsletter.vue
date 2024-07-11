<script setup lang="ts">
import { api } from "@/lib/api";
import Crud from "@/modules/crud/components/Crud.vue";
import { createFields, fetch } from "@/modules/crud/lib/crud";
import { ref } from "vue";
import { FieldType } from "@/modules/crud/lib/crud";
import { successToast } from '@/modules/bootstrap/lib/toast';
import { RequiredRule } from "@/modules/form/rules/required";
import { Model } from "@/modules/form/lib/model";
import { Field } from "@/modules/form/lib/field";
import { createModel } from "@/modules/form/hooks/model";
import { TypeList, TypeListItem, metadata } from "@/lib/metadata";
import Button from "@/modules/bootstrap/components/Button.vue";
import ModalForm from "@/modules/form/components/helper/ModalForm.vue";
import Icon from "@/components/Icon.vue";
import { mdiCardAccountMail, mdiOfficeBuilding, mdiPencil, mdiPlusThick } from "@mdi/js";
import StringInput from "@/modules/form/components/StringInput.vue";
import RadioInput from "@/modules/form/components/RadioInput.vue";
import HiddenInput from "@/modules/form/components/HiddenInput.vue";
import TextInput from "@/modules/form/components/TextInput.vue";
import { confirm } from "@/modules/bootstrap/lib/confirm";
import DateInput from "@/modules/calendar/components/DateInput.vue";

const selectedType = ref<TypeListItem>((metadata()?.typeList as TypeList)[0])
const modal = ref<any>()
const crud = ref<any>()


class TypeListModel extends Model {
    get id(): Field {
        return this.field("id", "id", this.initData?.id ?? 0);
    }
    get title(): Field {
        return this.field("title", "title", this.initData?.title ?? "");
    }
    get subject(): Field {
        return this.field("subject", "Subject", this.initData?.subject ?? "");
    }
    get message(): Field {
        return this.field("message", "Message", this.initData?.message ?? "");
    }
    get schedule_date(): Field {
        return this.field("schedule_date", "Schedule Date", this.initData?.message ?? "");
    }
    get status(): Field {
        return this.field("status", "Status", this.initData?.status ?? "");
    }


    get rules(): any[] {
        return [

            [[this.title], RequiredRule],
            [[this.subject], RequiredRule],
            [[this.status], RequiredRule],
        ];
    }
}


const button = ref<any>(null);

const [model, newModel, destroyModel] = createModel(TypeListModel);


interface SItem {
    value: any;
    label: string;
}

const status: SItem[] = [
    { label: 'Activated', value: 'activated' },
    { label: 'Pending', value: 'pending' },
    { label: 'Deleted', value: 'deleted' },

]

type Item = {
    id?: number;
    title?: string;
    subject?: string;
    status?: string;
    created_at?: string;
};

const fields = createFields(
    {
        type: FieldType.Number,
        name: "id",
        label: "ID",
        fitable: true,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "title",
        label: "Title",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "subject",
        label: "Subject",
        fitable: false,
        sortable: true,
        searchable: true,
    },

    {
        type: FieldType.String,
        name: "schedule_date",
        label: "Schedule Date",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "status",
        label: "Status",
        fitable: false,
        sortable: true,
        searchable: true,
    }
);

const add = () => {
    if (!selectedType.value) {
        alert('Please select Type ')
    } else {
        modal.value?.open({
            type: selectedType?.value['name']
        })
    }

}

const edit = (data: any) => {

    modal.value?.open?.(data);
};

const send = (data: any) => {

    modal.value?.open?.(data);
};

const sendemail = (data: any) => {
    if (data.status == 'activated') {
        confirm(`Are you sure you want to send this Newsletter`).then((confirmed: boolean) => {
            if (confirmed) {
                if (confirmed) {
                    api().track().post("/sendnewsletter", { 'data': data }).then((response: any) => {
                        successToast(
                            `Your form has submitted successfuly`
                        );
                        crud.value?.refresh();
                    });
                }

            }
        });
    } else {
        alert("You must activate this newsletter before sending it")
    }

};
const save = (model: TypeListModel, done: () => void) => {
    let request;

    if (model.isNewRecord) {
        request = api().post("/addnewsletter", { 'data': model.data });
    } else {

        request = api().post(`/updatenewsletter`, { 'data': model.data });
    }

    request.then(() => {
        successToast(`Booking Saved Successfully`);
        crud.value?.refresh();
        done();
    });
};




</script>

<template>
    <Crud ref="crud" :fields="fields" :fetch="fetch<Item>('/newsletter')">


        <template #topActions>
            <Button color="primary" @click="add">
                <Icon :path="mdiPlusThick" color="light" /> Add New Type
            </Button>
        </template>
        <template #actions="{ item }">
            <Button color="info" size="sm" @click="edit(item)">
                <Icon :path="mdiPencil" color="light" />
                <span class="text-light">Edit</span>
            </Button>
            <Button color="primary" @click="sendemail(item)">
                <Icon :path="mdiCardAccountMail" color="light" />send Email
            </Button>
        </template>
    </Crud>


    <ModalForm name="TypeListModel" :model-class="TypeListModel" size="lg" ref="modal" @save="save">
        <template #="{ model }">
            <div class="row mb-4">
                <div class="col-md-6">
                    <StringInput :field="model.title" />
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <StringInput :field="model.subject" />
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <DateInput :field="model.schedule_date" />
                </div>
            </div>
            <div class="row mb-12">
                <div class="col-md-12">
                    <TextInput :field="model.message" :style="[{ height: '350px' }]" />
                </div>
            </div>

            <div>
                <RadioInput :field="model.status" :options="[
        {
            value: 'activated',
            label: 'Activated',
        },
        {
            value: 'pending',
            label: 'Pending',
        },
        {
            value: 'deleted',
            label: 'Deleted',
        },
    ]" inline />
            </div>
        </template>
    </ModalForm>

</template>
<style lang="scss">
select {
    background-color: transparent;
    outline: none;
}
</style>

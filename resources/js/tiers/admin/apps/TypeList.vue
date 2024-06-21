<script setup lang="ts">
import { api } from "@/lib/api";
import Crud from "@/modules/crud/components/Crud.vue";
import { createFields, fetch } from "@/modules/crud/lib/crud";
import { nextTick, ref, shallowRef } from "vue";
import { FieldType } from "@/modules/crud/lib/crud";
import { successToast } from '@/modules/bootstrap/lib/toast';
import { RequiredRule } from "@/modules/form/rules/required";
import { StringRule } from "@/modules/form/rules/string";
import { Model } from "@/modules/form/lib/model";
import { Field } from "@/modules/form/lib/field";
import { createModel } from "@/modules/form/hooks/model";
import { TypeList, TypeListItem, metadata } from "@/lib/metadata";
import Button from "@/modules/bootstrap/components/Button.vue";
import ButtonGroup from "@/modules/bootstrap/components/ButtonGroup.vue";
import ModalForm from "@/modules/form/components/helper/ModalForm.vue";
import itemsRow2 from "@/modules/editor/views/items-row-2";
import Icon from "@/components/Icon.vue";
import { mdiAccount, mdiOfficeBuilding, mdiPencil, mdiPlusThick } from "@mdi/js";
import TextInput from "@/modules/form/components/StringInput.vue";
import RadioInput from "@/modules/form/components/RadioInput.vue";
import HiddenInput from "@/modules/form/components/HiddenInput.vue";
import Label from "@/modules/form/components/base/Label.vue";
import Modal from "@/modules/bootstrap/components/Modal.vue";
import Form from "@apps/website/bootstrap/Form";



const selectedType = ref<TypeListItem>((metadata()?.typeList as TypeList)[0])
const modal = ref<any>()
const crud = ref<any>()

class TypeListModel extends Model {
    get id(): Field {
        return this.field("id", "id", this.initData?.id ?? 0);
    }
    get type(): Field {
        return this.field("type", "", this.initData?.type ?? "");
    }
    get label(): Field {
        return this.field("label", "Label", this.initData?.label ?? "");
    }
    get value(): Field {
        return this.field("value", "Value", this.initData?.value ?? "");
    }

    get status(): Field {
        return this.field("status", "Status", this.initData?.status ?? "");
    }


    get rules(): any[] {
        return [
        [[this.label], RequiredRule],
        [[this.value], RequiredRule],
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

const statuses: SItem[] = [
    { label: 'Accepted', value: 'accepted' },
    { label: 'Pending', value: 'pending' },
    { label: 'Deleted', value: 'deleted' },
    { label: 'Rejected', value: 'rejected' },
]

type Item = {
    id?: number;
    type?: string;
    label?: string;
    value?: string;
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
        name: "type",
        label: "Type",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "label",
        label: "Label",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "value",
        label: "Value",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "status",
        label: "Status",
        fitable: true,
        sortable: true,
        searchable: true,
    }
);

const add = () => {
    if (!selectedType.value){
        alert('Please select Type ')
    } else{
        modal.value?.open({
        type: selectedType?.value['name']        
    })
    }

}

const edit = (data: any) => {
modal.value?.open?.(data);
};

const save = (model: TypeListModel, done: () => void) => {
    let request; 

    if (model.isNewRecord) {   
        request = api().post("/type-list", model.data);
    } else {
        request = api().put(`/type-list/${model.id.value}`, model.data);
    }
    request.then(() => {
        successToast(`Booking Saved Successfully`);
        crud.value?.refresh();
        done();
    });
};

const select = (item: TypeListItem) => {
    selectedType.value = item;
}


</script>

<template>
    <Crud :key="selectedType.value" ref="crud" :fields="fields" :fetch="fetch<Item>('/type-list','',{filter: { type: selectedType.value }})">

        <template #start>
            <ButtonGroup>
                <template v-for="item in (metadata()?.typeList as Array<TypeListItem>)" :key="item.value">
                    
                    <Button @click="select(item)"
                        :color="selectedType?.value === item.value ? 'primary' : 'secondary'">{{
        item.name }}</Button>
        
                </template>
                
            </ButtonGroup>
        </template>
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

    </template>
    </Crud>


    <ModalForm name="TypeListModel" :model-class="TypeListModel" size="lg" ref="modal" @save="save">
    <template #="{ model }">
        <HiddenInput :field="model.type" />

        <div class="row mb-4">
            <div class="col-md-6">
            <TextInput :field="model.label" />
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
            <TextInput :field="model.value" />
            </div>       
        </div>
        <div>
        <RadioInput :field="model.status" :options="[
        {
        value: 'accepted',
        label: 'Accepted',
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
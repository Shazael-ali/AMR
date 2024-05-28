<script setup lang="ts">
import { api } from "@/lib/api";
import Crud from "@/modules/crud/components/Crud.vue";
import { createFields, fetch } from "@/modules/crud/lib/crud";
import { nextTick, ref } from "vue";
import { FieldType } from "@/modules/crud/lib/crud";
import { successToast } from '@/modules/bootstrap/lib/toast';
import { Model } from "@/modules/form/lib/model";
import { Field } from "@/modules/form/lib/field";
import { createModel } from "@/modules/form/hooks/model";

class Request extends Model {
    get id(): Field {
        return this.field("id", "Id", this.initData?.id ?? 0);
    }
    get first_name(): Field {
        return this.field("first_name", "first_name", this.initData?.first_name ?? "");
    }
    get last_name(): Field {
        return this.field("last_name", "last_name", this.initData?.last_name ?? "");
    }
    get email(): Field {
        return this.field("email", "email", this.initData?.email ?? "");
    }
    get phone(): Field {
        return this.field("phone", "phone", this.initData?.phone ?? "");
    }

    get type(): Field {
        return this.field("type", "type", this.initData?.type ?? "");
    } get property_type(): Field {
        return this.field("property_type", "property_type", this.initData?.property_type ?? "");
    }
    get property_address(): Field {
        return this.field("property_address", "property_address", this.initData?.property_address ?? "");
    }
    get status(): Field {
        return this.field("status", "status", this.initData?.status ?? "");
    }


    get rules(): any[] {
        return [

        ];
    }
}
const button = ref<any>(null);

const [model, newModel, destroyModel] = createModel(Request);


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
    first_name?: string;
    last_name?: string;
    email?: string;
    phone?: string;
    type?: string;
    property_addresss?: string;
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
        name: "first_name",
        label: "First Name",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "last_name",
        label: "Last Name",
        fitable: false,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "email",
        label: "Email",
        fitable: true,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "phone",
        label: "Phone",
        fitable: true,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "type",
        label: "Type",
        fitable: true,
        sortable: true,
        searchable: true,
    }, {
    type: FieldType.String,
    name: "property_type",
    label: "Property Type",
    fitable: true,
    sortable: true,
    searchable: true,
},
    {
        type: FieldType.String,
        name: "property_address",
        label: "Property Address",
        fitable: true,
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

const crud = ref<any>(null);

const save = async (item, event) => {
    newModel()
    const selectedValue = event.target.value;
    model.value?.updateData(item)
    model.value?.status.update(selectedValue)
    //console.log('val', model.value?.status.value);

    event.target.className = '';
    event.target.className = selectedValue == 'accepted' ? 'text-success' : selectedValue == 'pending' ? 'text-warning' : 'text-danger';

    let request;
    request = api().put(`/listing-requests/${item.id}`, model.value?.data ?? {});
    request.then(() => {
        successToast('Status Changed Successfully');
        crud.value?.refresh();
        destroyModel()
    });
};


</script>
<template>
    <Crud ref="crud" :fields="fields" :fetch="fetch<Item>('/listing-requests')">
        <template #statusValue="{ item }">
            <select @change="save(item, $event)" :value="item.status"
                :class="{ 'text-success': item.status === 'accepted', 'text-warning': item.status === 'pending', 'text-danger': item.status === 'deleted' || item.status === 'rejected' }">
                <option v-for="(status, i) in statuses"
                    :class="{ 'text-success': status.value === 'accepted', 'text-warning': status.value === 'pending', 'text-danger': status.value === 'deleted' || status.value === 'rejected' }"
                    :value="status.value" :key="i">{{ status.label }}</option>
            </select>
        </template>
    </Crud>
</template>
<style lang="scss">
select {
    background-color: transparent;
    outline: none;
}
</style>
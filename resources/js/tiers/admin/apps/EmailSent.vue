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

    get email(): Field {
        return this.field("email", "email", this.initData?.email ?? "");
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
    { label: 'Activated', value: 'activated' },
    { label: 'Pending', value: 'pending' },
    { label: 'Deleted', value: 'deleted' },
]

type Item = {
    id?: number;
    email?: string;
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
        name: "newsletter_id",
        label: "Newsletter ID",
        fitable: true,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "title",
        label: "Email Title",
        fitable: true,
        sortable: true,
        searchable: true,
    },
    {
        type: FieldType.String,
        name: "subscriber_id",
        label: "Subscriber ID",
        fitable: true,
        sortable: true,
        searchable: true,
    },

    {
        type: FieldType.String,
        name: "email",
        label: "User Email",
        fitable: true,
        sortable: true,
        searchable: true,
    },

{
    type: FieldType.String,
    name: "date_sent",
    label: "Date Sent",
    fitable: true,
    sortable: true,
    searchable: true,
}
);

const crud = ref<any>(null);




</script>
<template>
    <Crud ref="crud" :fields="fields" :fetch="fetch<Item>('/emailsent')">

    </Crud>
</template>
<style lang="scss">
select {
    background-color: transparent;
    outline: none;
}

#Subscriber {
    width: 100%;
    max-width: 900px;
}
</style>
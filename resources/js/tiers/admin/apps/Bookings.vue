<script setup lang="ts">
import { User } from "@/forms/user";
import { api } from "@/lib/api";
import { metadata, translate } from "@/lib/metadata";
import Button from "@/modules/bootstrap/components/Button.vue";
import SelectItem from "@/modules/bootstrap/components/Dropdown.vue";
import Crud from "@/modules/crud/components/Crud.vue";
import { createFields, fetch } from "@/modules/crud/lib/crud";
import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { RequiredRule } from "@/modules/form/rules/required";
import { StringRule } from "@/modules/form/rules/string";
import { DataList } from "@/modules/form/types";
import Icon from "@/components/Icon.vue";
import { mdiAccount, mdiOfficeBuilding, mdiPencil, mdiPlusThick } from "@mdi/js";
import ModalForm from "@/modules/form/components/helper/ModalForm.vue";
import { ref } from "vue";
import TimeInput from "@/modules/form/components/TimeInput.vue";
import RadioInput from "@/modules/form/components/RadioInput.vue";
import { FieldType } from "@/modules/crud/lib/crud";
import { successToast } from '@/modules/bootstrap/lib/toast';
import DateInput from "@/modules/calendar/components/DateInput.vue";
import Modal from "@/modules/bootstrap/components/Modal.vue";

const fields = createFields(
  {
    type: FieldType.String,
    name: "id",
    label: "ID",
    fitable: true,
    sortable: false,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "name",
    label: "Name",
    fitable: true,
    sortable: false,
    searchable: true,
    filter: {
      type: 'text',
    }
  },
  {
    type: FieldType.String,
    name: "email",
    label: "Email",
    fitable: true,
    sortable: false,
    searchable: true,
    filter: {
      type: 'text',
    }
  },
  {
    type: FieldType.String,
    name: "day",
    label: "Day",
    fitable: true,
    sortable: false,
    searchable: false,
    filter: {
      type: 'date',
      props: {},
    }
  },
  {
    type: FieldType.String,
    name: "from",
    label: "From",
    fitable: true,
    sortable: false,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "to",
    label: "To",
    fitable: true,
    sortable: false,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "type",
    label: "Type",
    fitable: true,
    sortable: false,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "status",
    label: "Status",
    fitable: true,
    sortable: false,
    searchable: true,
    filter: {
      type: 'select',
      props: {
        options: [{ value: '', label: '' },
        { value: 'available', label: 'Available' },
        { value: 'reserved', label: 'Reserved' },
        { value: 'done', label: 'Done' },
        { value: 'deleted', label: 'Delete' }
        ]
      },


    }
  }
);

class Booking extends Model {
  get id(): Field {
    return this.field("id", translate("ID"), this.initData?.id ?? "");
  }

  get client_id(): Field {
    return this.field("client_id", translate("Client ID"), this.initData?.client_id ?? "");
  }

  get property_id(): Field {
    return this.field("property_id", translate("Property ID"), this.initData?.property_id ?? "");
  }

  get day(): Field {
    return this.field("day", translate("Day"), this.initData?.day ?? "");
  }

  get from(): Field {
    return this.field("from", translate("From"), this.initData?.from ?? "");
  }

  get to(): Field {
    return this.field("to", translate("To"), this.initData?.to ?? "");
  }

  get status(): Field {
    return this.field("status", translate("Status"), this.initData?.status ?? "available");
  }
  get client(): any {
    return this.field("client", translate("Client"), this.initData?.client ?? "");
  }
  get property(): any {
    return this.field("property", translate("Property"), this.initData?.property ?? "");
  }
  get rules(): any[] {
    return [];
  }
}

const crud = ref<any>(null);
const modal = ref<any>(null);
const clientModal = ref<any>(null);

const clientObj = ref<any>(null)

const add = () => {

  modal.value?.open?.();
};



const edit = (data: any) => {
  modal.value?.open?.(data);
};

const client = (data: any) => {
  clientObj.value = data.client
  console.log(clientObj.value);

  clientModal.value?.open?.();
};

const property = (data: any) => {
  window.open(data.property.url, '_blank')
};

const save = (model: Booking, done: () => void) => {
  let request;
  if (model.isNewRecord) {
    request = api().post("/bookings", model.data);
  } else {
    request = api().put(`/bookings/${model.id.value}`, model.data);
  }
  request.then(() => {
    successToast(`Booking Saved Successfully`);
    crud.value?.refresh();
    done();
  });
};

</script>
<template>
  <Crud ref="crud" :fields="fields" :fetch="fetch<any>('/bookings', 'client,property')" :keyName="'day'">
    <template #nameValue="{ item }">
      <div v-if="item.client">
        {{ item['client']['name'] }}
      </div>
    </template>

    <template #emailValue="{ item }">
      <div v-if="item.client">
        {{ item['client']['email'] }}
      </div>
    </template>

    <template #statusValue="{ item }">
      <span style="text-transform: uppercase;"
        :class="{ 'text-success': item?.status === 'reserved', 'text-warning': item?.status === 'available', 'text-danger': item?.status === 'deleted' }">{{
    item?.status }}</span>
    </template>
    <template #actions="{ item }">
      <Button color="info" size="sm" @click="edit(item)">
        <Icon :path="mdiPencil" color="light" />
        <span class="text-light">Edit</span>
      </Button>
      <template v-if="item.status == 'reserved'">
        <template v-if="item.client_id">
          <Button color="danger" size="sm" @click="client(item)">
            <Icon :path="mdiAccount" color="light" />
          </Button>
        </template>
        <template v-if="item.property_id">
          <Button color="warning" size="sm" @click="property(item)">
            <Icon :path="mdiOfficeBuilding" color="light" />
          </Button>
        </template>
      </template>
    </template>

    <template #topActions>
      <Button color="primary" @click="add">
        <Icon :path="mdiPlusThick" color="light" /> Add New Booking
      </Button>
    </template>


  </Crud>
  <ModalForm name="Booking" :model-class="Booking" size="lg" ref="modal" @save="save">
    <template #="{ model }">
      <div class="mb-4">
        <DateInput :field="model.day" />
      </div>
      <div class="row mb-4">
        <div class="col-md-6">
          <TimeInput :field="model.from" />
        </div>
        <div class="col-md-6">
          <TimeInput :field="model.to" />
        </div>
      </div>
      <div>
        <RadioInput :field="model.status" :options="[
    {
      value: 'available',
      label: 'Available',
    },
    {
      value: 'reserved',
      label: 'Reserved',
    },
    {
      value: 'done',
      label: 'Done',
    },
    {
      value: 'deleted',
      label: 'Deleted',
    },
  ]" inline />
      </div>
    </template>
  </ModalForm>
  <Modal ref="clientModal" title="Client">
    <template v-if="clientObj">
      <h3>{{ clientObj.name }}</h3>
      <h3>{{ clientObj.email }}</h3>
      <h3>{{ clientObj.phone }}</h3>
    </template>
  </Modal>
</template>
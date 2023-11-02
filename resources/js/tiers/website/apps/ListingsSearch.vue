
<script setup lang="ts">
import Search from '@/components/Search.vue';
import { onMounted, ref } from 'vue';
import { createModel } from '@/modules/form/hooks/model';
import { ListingsFilter } from '@/forms/listings-filter';
import { api } from '@/lib/api';
import SelectInput from '@/modules/form/components/SelectInput.vue';
import { metadata } from '@/lib/metadata';
import ToggleButton from '@/modules/bootstrap/components/ToggleButton.vue';
import { beds, baths, prices } from '@/lib/helper/property';

interface Item {
  value: any;
  label: string;
}

type Props = {
  listingTypes: Item[],
  propertyTypes: Item[],
}
const props = defineProps<Props>();

const listings = ref<any[]>([])
const keywords = ref<any>("");
const baseUrl = metadata()?.url?.base.absolute;
const activePT = ref<any>(props.propertyTypes[0].value)
const toggleElt = ref<any>(null)
const [model, newModel, destroyModel] = createModel(ListingsFilter)

const search = () => {
  refresh()
}
const update = () => {
  if (keywords.value == '')
    clear()
  else refresh()
}

const clear = () => {
  keywords.value = ""
  listings.value = []
}

const setPropertyTypes = (type) => {
  model.value?.propertyType.update(type.value)
  activePT.value = model.value?.propertyType.value
  if (keywords.value != '')
    refresh()
}

const refresh = () => {
  if (keywords.value != '') {
    api().post(`/listings/1`, { data: model.value?.data, keywords: keywords.value }).then(({ data }: any) => {
      listings.value = data.listings;
    });
  }
}

onMounted(() => {
  document.addEventListener('click', function (event) {
    let target = event.target as HTMLElement
    if (!(target?.classList.contains('more-filters') || target?.classList.contains('toggle-select') || target?.classList.contains('btn-filters') || target?.classList.contains('toggle-content'))) {
      toggleElt.value.closed()
    }
  });
})

newModel({ listingType: props.listingTypes[0].value, propertyType: props.propertyTypes[0].value })
</script>
<style scoped lang="scss"></style>
<template>
  <template v-if="model">
    <div class="buttons">
      <template v-for="(type, x) in props.propertyTypes" :key="x">
        <a @click.pervent="setPropertyTypes(type)" :class="activePT == type.value ? 'active' : ''">{{ type.label.toLowerCase() }}</a>
      </template>
      <a :href="baseUrl + '/off-plan'">Off-Plan</a>
    </div>
    <div class="search-area">
      <Search v-model="keywords" @clear="clear" @search="search" @update:modelValue="update"
        placeholder="Search a Property">
        <template #before-search>
          <SelectInput class="parent-filter" no-label :options="props.listingTypes" :field="model?.listingType"
            @update="refresh">
          </SelectInput>
        </template>

      </Search>
      <div class="more-filters">
        <ToggleButton class="btn-filters" ref="toggleElt">Filter
          <template #content>
            <SelectInput class="toggle-select" no-label :options="props.propertyTypes" :field="model?.propertyType"
              prompt="Property Type" @update="refresh">
            </SelectInput>
            <SelectInput class="toggle-select" no-label :options="beds" :field="model?.beds" prompt="Beds"
              @update="refresh">
            </SelectInput>
            <SelectInput class="toggle-select" no-label :options="baths" :field="model?.baths" prompt="Baths"
              @update="refresh">
            </SelectInput>
            <SelectInput class="toggle-select" no-label :options="prices" :field="model?.price" prompt="Price Max"
              @update="refresh">
            </SelectInput>
          </template>
        </ToggleButton>
      </div>
    </div>
  </template>
  <div v-if="listings.length > 0" class="search-results">
    <template v-for="(listing, i) in listings" :key="listing.id">
      <div class="serch-result">
        <div class="img">
          <template v-if="listing.attrs.photos.split(',').length > 0 && listing.attrs.photos.split(',')[0] != ''">
            <img class="img" :src="listing.attrs.photos.split(',')[0]" alt="">
          </template>
          <template v-else>
            <img class="img" :src="listing.attrs.images[0].image.url" alt="">
          </template>
        </div>
        <a :href="listing.url">{{ listing.local.title }}</a>
      </div>
    </template>
  </div>
</template>

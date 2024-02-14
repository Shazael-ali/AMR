
<script setup lang="ts">
import Search from '@/components/Search.vue';
import { onMounted, ref, nextTick } from 'vue';
import { createModel } from '@/modules/form/hooks/model';
import { ListingsFilter } from '@/forms/listings-filter';
import { api } from '@/lib/api';
import { areas } from '@/lib/vars';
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
  countries: Item[]
}
const props = defineProps<Props>();

const listings = ref<any[]>([])
const keywords = ref<any>("");
const baseUrl = metadata()?.url?.base.absolute;
const activePT = ref<any>(props.propertyTypes[0].value)
const toggleElt = ref<any>(null)
const [model, newModel, destroyModel] = createModel(ListingsFilter)

const activeListingType = ref<any>(props.listingTypes[0])
const activePropertyType = ref<any>(props.propertyTypes[0])
const activeCountry = ref<any>('Country')
const activePrice = ref<any>('Price Max')
const activeArea = ref<any>('Area')
const activeBeds = ref<any>(null)
const activeBaths = ref<any>(null)
const activeDropDown = ref<any>(null)

const areasList = ref<any[]>(areas)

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

const setActive = (active: string) => {
  if (active == 'listingType' || active == 'search') {
    if (toggleElt.value) {
      toggleElt.value.closed()
    }
  }
  activeDropDown.value = activeDropDown.value === active ? null : active;
};

const setFieldValue = (field: string, value: any) => {
  activeDropDown.value = null;

  if (model.value && field in model.value) {

    if (field != 'beds' && field != 'baths') {
      model.value[field].update(value);
    } else {
      if (model.value[field].value == value) {
        model.value[field].update(null);
        if (field == 'beds') {
          activeBeds.value = null
        }
        if (field == 'baths') {
          activeBaths.value = null
        }

      } else {
        model.value[field].update(value);
        if (field == 'beds') {
          activeBeds.value = value
        }
        if (field == 'baths') {
          activeBaths.value = value
        }
      }
    }

    if (field === 'listingType') {
      const newActiveListingType = props.listingTypes.find((item) => item.value === value);

      // Update activeListingType ref
      if (newActiveListingType) {
        activeListingType.value = newActiveListingType;
      } else {
        activeListingType.value = 'Listing Type'
      }
    }

    if (field === 'propertyType') {
      const newActivePropertyType = props.propertyTypes.find((item) => item.value === value);

      if (newActivePropertyType) {
        activePropertyType.value = newActivePropertyType;
      } else {
        activePropertyType.value = 'Property Type'
      }
    }

    if (field === 'listingCountry') {
      const newlistingCountry = props.countries.find((item) => item.value === value);

      if (newlistingCountry) {
        activeCountry.value = newlistingCountry;
      } else {
        activeCountry.value = 'Country'
      }
    }

    if (field === 'price') {
      const newPrice = prices.find((item) => item.value === value);

      if (newPrice) {
        activePrice.value = newPrice;
      } else {
        activePrice.value = 'Price Max'
      }
    }

    if (field === 'area') {
      if (value) {
        activeArea.value = value;
      } else {
        activeArea.value = 'Area'
      }
    }

    nextTick(() => {
      refresh()
    })
  } else {
    console.error(`Field "${field}" does not exist in the model.`);
  }
}

const searchArea = (event) => {
  const sourceValue = event.target.value;
  const filteredList = areas.filter(area => {
    const areaName = area.toLowerCase();
    return areaName.includes(sourceValue);
  });
  areasList.value = []
  nextTick(() => {
    areasList.value = filteredList
  })
}

onMounted(() => {

  function handleOutsideClick(event) {
    var listingsSearchDiv = document.getElementById('ListingsSearch') as HTMLElement;
    if (!listingsSearchDiv.contains(event.target)) {
      activeDropDown.value = null
    }
  }

  // Attach click event listener to the entire document
  document.addEventListener('click', handleOutsideClick);

  // document.addEventListener('click', function (event) {
  //   let target = event.target as HTMLElement
  //   if (!(target?.classList.contains('more-filters') || target?.classList.contains('toggle-select') || target?.classList.contains('btn-filters') || target?.classList.contains('toggle-content'))) {
  //     toggleElt.value.closed()
  //   }
  // });
})

newModel({ listingType: props.listingTypes[0].value, propertyType: props.propertyTypes[0].value })
</script>
<style scoped lang="scss"></style>
<template>
  <template v-if="model">
    <div class="buttons">
      <template v-for="(type, x) in props.propertyTypes" :key="x">
        <a @click.pervent="setPropertyTypes(type)" :class="activePT == type.value ? 'active' : ''">{{
          type.label.toLowerCase() }}</a>
      </template>
      <a :href="baseUrl + '/off-plan'">Off-Plan</a>
    </div>
    <div class="search-area">
      <Search v-model="keywords" @clear="clear" @search="search" @update:modelValue="update" @focus="setActive('search')"
        placeholder="Search a Property">
        <template #before-search>
          <div v-if="props.listingTypes.length > 0" class="filter" :class="{ 'active': activeDropDown == 'listingType' }">
            <div class="select" @click="setActive('listingType')">
              <template v-if="activeListingType.label">
                <p>{{ activeListingType.label }}</p>
              </template>
              <template v-else>
                <p>{{ activeListingType }}</p>
              </template>
            </div>
            <div class="dropdown" :class="{ 'active': activeDropDown == 'listingType' }">
              <div v-for="(item, i) in props.listingTypes" :key="i" class="dropdown-item"
                :class="{ 'active': activeListingType.value == item.value }"
                @click="setFieldValue('listingType', item.value)">
                <span>{{ item.label }}</span>
              </div>
            </div>
          </div>
          <!-- <SelectInput class="parent-filter" no-label :options="props.listingTypes" :field="model?.listingType"
            @update="refresh">
          </SelectInput>-->
        </template>

      </Search>
      <div class="more-filters">
        <ToggleButton class="btn-filters" ref="toggleElt" @opened="setActive('more')">Filter

          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="14.1461" cy="14.2929" r="13.6415" fill="#3C3C3C" />
            <path
              d="M11.7339 8.66481C11.5207 8.66481 11.3162 8.74951 11.1654 8.9003C11.0146 9.05108 10.9299 9.25558 10.9299 9.46882C10.9299 9.68206 11.0146 9.88656 11.1654 10.0373C11.3162 10.1881 11.5207 10.2728 11.7339 10.2728C11.9472 10.2728 12.1517 10.1881 12.3025 10.0373C12.4532 9.88656 12.5379 9.68206 12.5379 9.46882C12.5379 9.25558 12.4532 9.05108 12.3025 8.9003C12.1517 8.74951 11.9472 8.66481 11.7339 8.66481ZM9.45858 8.66481C9.62469 8.19403 9.93273 7.78637 10.3403 7.49801C10.7478 7.20966 11.2347 7.05481 11.7339 7.05481C12.2332 7.05481 12.7201 7.20966 13.1276 7.49801C13.5351 7.78637 13.8432 8.19403 14.0093 8.66481H19.7741C19.9873 8.66481 20.1918 8.74951 20.3426 8.9003C20.4934 9.05108 20.5781 9.25558 20.5781 9.46882C20.5781 9.68206 20.4934 9.88656 20.3426 10.0373C20.1918 10.1881 19.9873 10.2728 19.7741 10.2728H14.0093C13.8432 10.7436 13.5351 11.1513 13.1276 11.4396C12.7201 11.728 12.2332 11.8828 11.7339 11.8828C11.2347 11.8828 10.7478 11.728 10.3403 11.4396C9.93273 11.1513 9.62469 10.7436 9.45858 10.2728H8.51788C8.30464 10.2728 8.10014 10.1881 7.94936 10.0373C7.79858 9.88656 7.71387 9.68206 7.71387 9.46882C7.71387 9.25558 7.79858 9.05108 7.94936 8.9003C8.10014 8.74951 8.30464 8.66481 8.51788 8.66481H9.45858ZM16.558 13.4889C16.3448 13.4889 16.1403 13.5736 15.9895 13.7244C15.8387 13.8752 15.754 14.0797 15.754 14.2929C15.754 14.5061 15.8387 14.7106 15.9895 14.8614C16.1403 15.0122 16.3448 15.0969 16.558 15.0969C16.7712 15.0969 16.9758 15.0122 17.1265 14.8614C17.2773 14.7106 17.362 14.5061 17.362 14.2929C17.362 14.0797 17.2773 13.8752 17.1265 13.7244C16.9758 13.5736 16.7712 13.4889 16.558 13.4889ZM14.2827 13.4889C14.4488 13.0181 14.7568 12.6104 15.1643 12.3221C15.5719 12.0337 16.0588 11.8789 16.558 11.8789C17.0572 11.8789 17.5442 12.0337 17.9517 12.3221C18.3592 12.6104 18.6673 13.0181 18.8334 13.4889H19.7741C19.9873 13.4889 20.1918 13.5736 20.3426 13.7244C20.4934 13.8752 20.5781 14.0797 20.5781 14.2929C20.5781 14.5061 20.4934 14.7106 20.3426 14.8614C20.1918 15.0122 19.9873 15.0969 19.7741 15.0969H18.8334C18.6673 15.5677 18.3592 15.9753 17.9517 16.2637C17.5442 16.5521 17.0572 16.7069 16.558 16.7069C16.0588 16.7069 15.5719 16.5521 15.1643 16.2637C14.7568 15.9753 14.4488 15.5677 14.2827 15.0969H8.51788C8.30464 15.0969 8.10014 15.0122 7.94936 14.8614C7.79858 14.7106 7.71387 14.5061 7.71387 14.2929C7.71387 14.0797 7.79858 13.8752 7.94936 13.7244C8.10014 13.5736 8.30464 13.4889 8.51788 13.4889H14.2827ZM11.7339 18.313C11.5207 18.313 11.3162 18.3977 11.1654 18.5485C11.0146 18.6992 10.9299 18.9037 10.9299 19.117C10.9299 19.3302 11.0146 19.5347 11.1654 19.6855C11.3162 19.8363 11.5207 19.921 11.7339 19.921C11.9472 19.921 12.1517 19.8363 12.3025 19.6855C12.4532 19.5347 12.5379 19.3302 12.5379 19.117C12.5379 18.9037 12.4532 18.6992 12.3025 18.5485C12.1517 18.3977 11.9472 18.313 11.7339 18.313ZM9.45858 18.313C9.62469 17.8422 9.93273 17.4345 10.3403 17.1462C10.7478 16.8578 11.2347 16.703 11.7339 16.703C12.2332 16.703 12.7201 16.8578 13.1276 17.1462C13.5351 17.4345 13.8432 17.8422 14.0093 18.313H19.7741C19.9873 18.313 20.1918 18.3977 20.3426 18.5485C20.4934 18.6992 20.5781 18.9037 20.5781 19.117C20.5781 19.3302 20.4934 19.5347 20.3426 19.6855C20.1918 19.8363 19.9873 19.921 19.7741 19.921H14.0093C13.8432 20.3918 13.5351 20.7994 13.1276 21.0878C12.7201 21.3761 12.2332 21.531 11.7339 21.531C11.2347 21.531 10.7478 21.3761 10.3403 21.0878C9.93273 20.7994 9.62469 20.3918 9.45858 19.921H8.51788C8.30464 19.921 8.10014 19.8363 7.94936 19.6855C7.79858 19.5347 7.71387 19.3302 7.71387 19.117C7.71387 18.9037 7.79858 18.6992 7.94936 18.5485C8.10014 18.3977 8.30464 18.313 8.51788 18.313H9.45858Z"
              fill="white" />
          </svg>

          <template #content>
            <div v-if="props.countries.length > 0" class="filter"
              :class="{ 'active': activeDropDown == 'listingCountry' }">
              <div class="select" @click="setActive('listingCountry')">
                <template v-if="activeCountry.label">
                  <p>{{ activeCountry.label }}</p>
                </template>
                <template v-else>
                  <p>{{ activeCountry }}</p>
                </template>
              </div>
              <div class="dropdown" :class="{ 'active': activeDropDown == 'listingCountry' }">
                <div class="dropdown-item" :class="{ 'active': activeCountry == 'Country' }"
                  @click="setFieldValue('listingCountry', null)">
                  <span>Country</span>
                </div>
                <div v-for="(item, i) in props.countries" :key="i" class="dropdown-item"
                  :class="{ 'active': activeCountry.value == item.value }"
                  @click="setFieldValue('listingCountry', item.value)">
                  <span>{{ item.label }}</span>
                </div>
              </div>
            </div>
            <div class="filter" :class="{ 'active': activeDropDown == 'beds&baths' }">
              <div class="select" @click="setActive('beds&baths')">
                <p>Beds & Baths</p>
              </div>
              <div class="dropdown" :class="{ 'active': activeDropDown == 'beds&baths' }">
                <div v-if="beds.length > 0" class="beds">
                  <h3>Beds</h3>
                  <div class="options">
                    <div v-for="(bed, e) in beds" :key="e" class="option" :class="{ 'active': activeBeds == bed.value }"
                      @click="setFieldValue('beds', bed.value)">
                      <span>{{ bed.label }}</span>
                    </div>
                  </div>
                </div>
                <div v-if="baths.length > 0" class="beds">
                  <h3>Baths</h3>
                  <div class="options">
                    <div v-for="(bath, e) in baths" :key="e" class="option"
                      :class="{ 'active': activeBaths == bath.value }" @click="setFieldValue('baths', bath.value)">
                      <span>{{ bath.label }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div v-if="prices.length > 0" class="filter" :class="{ 'active': activeDropDown == 'price' }">
              <div class="select" @click="setActive('price')">
                <template v-if="activePrice.label">
                  <p>{{ activePrice.label }}</p>
                </template>
                <template v-else>
                  <p>{{ activePrice }}</p>
                </template>
              </div>
              <div class="dropdown" :class="{ 'active': activeDropDown == 'price' }">
                <div class="dropdown-item" :class="{ 'active': activePrice == 'Price Max' }"
                  @click="setFieldValue('price', null)">
                  <span>Price Max</span>
                </div>
                <div v-for="(item, i) in prices" :key="i" class="dropdown-item"
                  :class="{ 'active': activePrice.value == item.value }" @click="setFieldValue('price', item.value)">
                  <span>{{ item.label }}</span>
                </div>
              </div>
            </div>
            <div v-if="areas.length > 0" class="filter" :class="{ 'active': activeDropDown == 'area' }">
              <div class="select" @click="setActive('area')">
                <p>{{ activeArea }}</p>
              </div>
              <div class="dropdown" :class="{ 'active': activeDropDown == 'area' }">
                <div class="dropdown-item" :class="{ 'active': activeArea == 'Area' }"
                  @click="setFieldValue('area', null)">
                  <span>Area</span>
                </div>
                <div class="area-search">
                  <input type="text" placeholder="Search" @input="searchArea($event)">
                </div>
                <template v-if="areasList.length > 0">
                  <div v-for="(item, i) in areasList" :key="i" class="dropdown-item"
                    :class="{ 'active': activeArea == item }" @click="setFieldValue('area', item)">
                    <span>{{ item }}</span>
                  </div>
                </template>
              </div>
            </div>
            <!-- <SelectInput class="toggle-select" no-label :options="props.propertyTypes" :field="model?.propertyType"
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
            </SelectInput>-->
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

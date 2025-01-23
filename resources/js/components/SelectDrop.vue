<script setup lang="ts">
defineProps<{
    isVisible: boolean;
    items: any[];
    selectedItem?: any;
    placeholder?: string;
    searchable?: boolean;
    onSearch?: (event: Event) => void;
}>();

const emit = defineEmits(['select']);
</script>

<template>
    <div
        class="dropdown"
        :class="{ visible: isVisible }"
    >
        <div
            v-if="searchable"
            class="search"
        >
            <input
                type="text"
                :placeholder="placeholder"
                @input="onSearch"
                @click.stop
            />
        </div>
        <template v-if="items.length > 0">
            <div
                v-for="item in items"
                :key="item.id || item.label"
                class="item"
                @click.stop="emit('select', item)"
            >
                {{ item.name || item.value || item }}
            </div>
        </template>
        <template v-else>
            <div class="item">No items found</div>
        </template>
    </div>
</template>

<style scoped>
.dropdown {
    position: absolute;
    top: 125%;
    left: 0;
    width: 150%;
    max-height: 200px;
    overflow-y: auto;
    opacity: 0;
    transition: 0.5s;
    background-color: white;
    padding: 1rem;
    border: none;
    box-shadow: rgba(149, 157, 165, 0.2) 0px 3px 10px;
    display: none;
    flex-direction: column;
    gap: 1rem;
    border-radius: 10px;
    z-index: 1;

    &.visible {
        opacity: 1;
        display: flex;
    }

    .item {
        font-size: 1.5rem;
        padding: 1.2rem 2rem;
        border-radius: 10px;
        transition: 0.3s;
        cursor: pointer;

        &:hover {
            background-color: #f0f0f0;
        }
    }

    .search {
        input {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 10px;
        }
    }
}
</style>


<script setup lang="ts">

// type Props = {
//     list: Item[];
// }

// const {
//     list,
//     location = '',
// } = defineProps<Props>();

</script>
<style scoped lang="scss"></style>
<template>
    <Offcanvas empty :scroll="false" :backdrop="false" fullScreen>
        <template #button>
            <div class="burger cnd-burger">
                <div class="lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>

            </div>
        </template>

        <Menu :list="list" :location="location" socials click></Menu>
        <div class="feet">
            <p>Powered By <a href="https://codendot.com/"></a>Codendot</p>
        </div>
    </Offcanvas>
</template>

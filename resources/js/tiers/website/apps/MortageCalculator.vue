<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { ref } from 'vue';
import StringInput from '@/modules/form/components/StringInput.vue';
import { CalculatorForm } from '@/forms/calculator';


const [model, newModel, destroyModel] = createModel(CalculatorForm)

const monthlyRepayment = ref<number>(0)
const payementsInYear = ref<number>(0)
const payementsInMonth = ref<number>(0)
const payementPerMonth = ref<number>(0)
const sumOfPayment = ref<number>(0)
const interestCost = ref<number>(0)

</script>
<template>
    <div class="calculator">

    </div>
</template>
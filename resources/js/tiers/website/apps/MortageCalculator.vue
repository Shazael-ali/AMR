<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { onMounted, ref } from 'vue';
import StringInput from '@/modules/form/components/StringInput.vue';
import { CalculatorForm } from '@/forms/calculator';
import { Model } from '@/modules/form/lib/model';
import RangeInput from '@/modules/form/components/RangeInput.vue';


type Props = {
    price: number;
}

const {
    price = 5000000
} = defineProps<Props>();


const [model, newModel, destroyModel] = createModel(CalculatorForm)

const monthlyRepaymentStr = ref<string>('20,240')
// const payementsInYear = ref<number>(0)
// const payementsInMonth = ref<number>(0)
// const payementPerMonth = ref<number>(0)
// const sumOfPayment = ref<number>(0)
const interestRateValue = ref<number>(0.036)
const downPaymentStr = ref<string>('AED 1,000,000 (20% min)')
const loanDurationStr = ref<string>('25 Years (max)')


const updatePrice = () => {
    const data = model.value;
    const cleanedInput = data?.propertyPrice.value.replace(/[^0-9]/g, '');
    // Add commas as thousands separators
    const formattedInput = numberWithCommas(cleanedInput);
    data?.propertyPrice.update(formattedInput)
    updateDownPayment()
}

const updateDownPayment = () => {
    const data = model.value;
    let downPayment: number;
    downPayment = Math.round(data?.downPayment.value * parseFloat(data?.propertyPrice.value.replace(/,/g, '')) / 100)
    if (isNaN(downPayment)) {
        downPaymentStr.value = "AED " + '0' + ' (' + (data?.downPayment.value > 20 ? data?.downPayment.value + '%' : data?.downPayment.value + '% min') + ')'
    } else {
        downPaymentStr.value = "AED " + downPayment.toLocaleString() + ' (' + (data?.downPayment.value > 20 ? data?.downPayment.value + '%' : data?.downPayment.value + '% min') + ')'
    }
    updateMonthlyRepayment()
}
const updateLoanDuration = () => {
    const loanDuration = model.value?.loanDuration.value;
    if (loanDuration < 25) {
        loanDurationStr.value = loanDuration + " Years"
    } else {
        loanDurationStr.value = loanDuration + " Years (max)"
    }
    updateMonthlyRepayment()
}

const incrementInterest = () => {
    model.value?.interestRate.update(roundAndTrim(Number(model.value?.interestRate.value + 1), 3))
    updateInterestRate()
}

const decrementInterest = () => {
    if (Number(model.value?.interestRate.value) > 0.9) {
        model.value?.interestRate.update(roundAndTrim(Number(model.value?.interestRate.value - 1), 3))
        updateInterestRate()
    }
}

const updateInterestRate = () => {
    const data = model.value;
    interestRateValue.value = data?.interestRate.value / 100
    updateMonthlyRepayment()
}

const updateMonthlyRepayment = () => {
    const data = model.value;
    console.log(interestRateValue.value);

    let Pv = parseFloat(data?.propertyPrice.value.replace(/,/g, '')) - (data?.downPayment.value * parseFloat(data?.propertyPrice.value.replace(/,/g, '')) / 100) //Present Value (starting value of the loan)
    let R = interestRateValue.value / 12  //Periodic Interest Rate = APR/number of interest periods per year
    let n = 12 * data?.loanDuration.value //Total number of interest periods (interest periods per year * number of years)
    let monthlyRepayment: number;
    monthlyRepayment = Math.round((Pv * R) / (1 - Math.pow((1 + R), (- n))))
    if (isNaN(monthlyRepayment)) {
        monthlyRepaymentStr.value = '0'
    } else {
        monthlyRepaymentStr.value = monthlyRepayment.toLocaleString()
    }
}

function roundAndTrim(number: number, fixedTo: number): number {
    const roundedNumber = Number(number.toFixed(fixedTo));
    return roundedNumber;
}

function numberWithCommas(number: number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

newModel({ propertyPrice: numberWithCommas(price) })

onMounted(() => {
    updatePrice()
    const input = document.getElementById('interest-input') as HTMLInputElement
    input.focus()
    input.blur()
})

</script>
<template>
    <div v-if="model" class="calculator" data-aos="zoom-in">
        <div class="input-line number">
            <p>Property Price</p>
            <StringInput @update="updatePrice" type='text' noLabel :field="model?.propertyPrice"
                :placeholder="model.propertyPrice.label" class="price">
            </StringInput>
        </div>
        <div class="input-line">
            <p>Down Payment</p>
            <span class="value">{{ downPaymentStr }}</span>
            <RangeInput :min="20" :max="80" :field="model?.downPayment" noLabel @update="updateDownPayment"></RangeInput>
        </div>
        <div class="input-line">
            <p>Loan Duration</p>
            <span class="value">{{ loanDurationStr }}</span>
            <RangeInput :min="1" :max="25" :field="model?.loanDuration" noLabel @update="updateLoanDuration"></RangeInput>
        </div>
        <div class="input-line number">
            <p>Interest Rate</p>
            <div class="interest">
                <StringInput id="interest-input" @update="updateInterestRate" type='number' noLabel
                    :field="model?.interestRate" :placeholder="model.interestRate.label" class="interest-rate">
                </StringInput>
                <div class="arrows">
                    <div class="plus" @click.prevent="incrementInterest"></div>
                    <div class="minus" @click.prevent="decrementInterest"></div>
                </div>
            </div>
        </div>
        <div class="results">
            <h3>Monthly Repayment</h3>
            <span>AED {{ monthlyRepaymentStr }}</span>
            <p>* Estimated initial monthly payments based on a AED {{ model.propertyPrice.value }} purchase price with a
                {{ model.interestRate.value }}% fixed interest rate.
            </p>
        </div>
    </div>
</template>

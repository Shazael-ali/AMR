<script setup lang="ts">
import { createModel } from '@/modules/form/hooks/model';
import { ref } from 'vue';
import StringInput from '@/modules/form/components/StringInput.vue';
import { CalculatorForm } from '@/forms/calculator';
import { Model } from '@/modules/form/lib/model';
import RangeInput from '@/modules/form/components/RangeInput.vue';

const [model, newModel, destroyModel] = createModel(CalculatorForm)

const monthlyRepayment = ref<number>(4584)
// const payementsInYear = ref<number>(0)
// const payementsInMonth = ref<number>(0)
// const payementPerMonth = ref<number>(0)
// const sumOfPayment = ref<number>(0)
// const interestCost = ref<number>(0)
const downPaymentStr = ref<string>('AED 200,000 (20% min)')
const loanDurationStr = ref<string>('25 Years (max)')



const updateDownPayment = () => {
    const data = model.value;
    let downPayment: number;
    downPayment = data?.downPayment.value * data?.propertyPrice.value / 100
    downPaymentStr.value = "AED " + downPayment + ' (' + (data?.downPayment.value > 20 ? data?.downPayment.value + '%' : data?.downPayment.value + '% min') + ')'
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
    updateMonthlyRepayment()
}

const decrementInterest = () => {
    if (Number(model.value?.interestRate.value) > 0.9) {
        model.value?.interestRate.update(roundAndTrim(Number(model.value?.interestRate.value - 1), 3))
        updateMonthlyRepayment()
    }
}

const updateMonthlyRepayment = () => {
    const data = model.value;

    let Pv = data?.propertyPrice.value - (data?.downPayment.value * data?.propertyPrice.value / 100) //Present Value (starting value of the loan)
    let R = data?.interestRate.value / 12  //Periodic Interest Rate = APR/number of interest periods per year
    let n = 12 * data?.loanDuration.value //Total number of interest periods (interest periods per year * number of years)
    monthlyRepayment.value = Math.round((Pv * R) / (1 - Math.pow((1 + R), -n)))
}

function roundAndTrim(number: number, fixedTo: number): number {
    const roundedNumber = Number(number.toFixed(fixedTo));
    return roundedNumber;
}

newModel()
</script>
<template>
    <div v-if="model" class="calculator">
        <div class="input-line">
            <p>Property Price</p>
            <StringInput @update="updateMonthlyRepayment" type='number' noLabel :field="model?.propertyPrice"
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
        <div class="input-line">
            <p>Interest Rate</p>
            <div class="interest">
                <StringInput @update="updateMonthlyRepayment" type='number' noLabel :field="model?.interestRate"
                    :placeholder="model.interestRate.label" class="interest-rate">
                </StringInput>
                <div class="arrows">
                    <div class="plus" @click.prevent="incrementInterest">plus</div>
                    <div class="minus" @click.prevent="decrementInterest">minus</div>
                </div>
            </div>
        </div>
        <div class="results">
            <h3>Monthly Repayment</h3>
            <span>AED {{ monthlyRepayment }}</span>
            <p>* Estimated initial monthly payments based on a AED {{ model.propertyPrice.value }} purchase price with a
                {{ model.interestRate.value }}% fixed interest rate.
            </p>
        </div>
    </div>
</template>

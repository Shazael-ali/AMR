import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"

export class CalculatorForm extends Model {

    get propertyPrice(): Field {
        return this.field("propertyPrice", "Property Price", this.initData?.propertyPrice ?? 1000000)
    }

    get downPayment(): Field {
        return this.field("downPayment", "Down Payment", this.initData?.downPayment ?? 20)
    }

    get loanDuration(): Field {
        return this.field("loanDuration", "Loan Duration", this.initData?.loanDuration ?? 1)
    }

    get interestRate(): Field {
        return this.field("interestRate", "Interest Rate", this.initData?.interestRate ?? 3.6)
    }

    get rules(): any[] {
        return []
    }
}
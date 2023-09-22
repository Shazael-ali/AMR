import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"

export class CalculatorForm extends Model {
    get defaultPrice(): number {
        return 5000000
    }
    get propertyPrice(): Field {
        return this.field("propertyPrice", "Property Price", this.initData?.propertyPrice ?? this.defaultPrice.toLocaleString())
    }

    get downPayment(): Field {
        return this.field("downPayment", "Down Payment", this.initData?.downPayment ?? 20)
    }

    get loanDuration(): Field {
        return this.field("loanDuration", "Loan Duration", this.initData?.loanDuration ?? 25)
    }

    get interestRate(): Field {
        return this.field("interestRate", "Interest Rate", this.initData?.interestRate ?? 0.036)
    }

    get rules(): any[] {
        return []
    }
}
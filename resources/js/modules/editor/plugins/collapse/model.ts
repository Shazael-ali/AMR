import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { RequiredRule } from "@/modules/form/rules/required"

export class Collapse extends Model {

    get label(): Field {
        return this.field('label', 'Label', this.initData?.label ?? "")
    }

    get content(): Field {
        return this.field('content', 'Content', this.initData?.content ?? "")
    }


    get rules(): any[] {
        return [
            [[this.label], RequiredRule]
        ]
    }
}
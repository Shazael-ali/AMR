import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { RequiredRule } from "@/modules/form/rules/required"

export class Card extends Model {

    get title(): Field {
        return this.field('title', 'Title', this.initData?.title ?? "")
    }

    get text(): Field {
        return this.field('text', 'Text', this.initData?.text ?? "")
    }
    get image(): Field {
        return this.field('iamge', 'Image', this.initData?.text ?? null)
    }
    get direction(): Field {
        return this.field('direction', 'Image Location', this.initData?.direction ?? 'top')
    }
    get rules(): any[] {
        return [
        ]
    }
}
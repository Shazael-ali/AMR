import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { RequiredRule } from "@/modules/form/rules/required"

export class ItemsRowTwo extends Model {

    get title(): Field {
        return this.field('title', 'Title', this.initData?.title ?? "")
    }

    get text(): Field {
        return this.field('text', 'Text', this.initData?.text ?? "")
    }

    get image(): Field {
        return this.field('image', 'Image', this.initData?.image ?? null)
    }

    get direction(): Field {
        return this.field('direction', 'Image Location', this.initData?.direction ?? 'right')
    }

    get widthOptions(): Field {
        return this.field('widthOptions', `Text Column width ( image width= 12 - x )`, this.initData?.widthOptions ?? 6)
    }

    get rules(): any[] {
        return [
            [[this.title], RequiredRule]
        ]
    }
}
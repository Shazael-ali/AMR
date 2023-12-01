import { translate } from "@/lib/metadata"
import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { CompareRule } from "@/modules/form/rules/compare"
import { PasswordRule } from "@/modules/form/rules/password"
import { RequiredRule } from "@/modules/form/rules/required"
import { StringRule } from "@/modules/form/rules/string"

export class ChangePassword extends Model {
    get client(): Field {
        return this.field("client", translate("client"), "")
    }

    get oldPassword(): Field {
        return this.field("oldPassword", translate("Old Password"), "")
    }

    get password(): Field {
        return this.field("password", translate("Password"), "")
    }

    get confirmPassword(): Field {
        return this.field("confirm_password", translate("Confirm Password"), "")
    }

    get rules(): any[] {
        return [
            [
                [this.oldPassword, this.password, this.confirmPassword],
                StringRule,
            ],
            [[this.password], PasswordRule],
            [
                [this.oldPassword, this.password, this.confirmPassword],
                RequiredRule,
            ],
            [
                [this.confirmPassword],
                CompareRule,
                (compare: CompareRule) => compare.compareWith(this.password),
            ],
        ]
    }
}

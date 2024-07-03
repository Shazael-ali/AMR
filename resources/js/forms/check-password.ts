import { translate } from "@/lib/metadata";
import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { CompareRule } from "@/modules/form/rules/compare";
import { EmailRule } from "@/modules/form/rules/email";
import { RequiredRule } from "@/modules/form/rules/required";
import { PasswordRule } from "@/modules/form/rules/password";
import { StringRule } from "@/modules/form/rules/string";

export class Client extends Model {
  get password(): Field {
    return this.field("password", translate("Password"), "");
  }

  get confirmPassword(): Field {
    return this.field("confirmPassword", translate("Confirm Password"), "");
  }

  get rules(): any[] {
    return [
      [[this.password, this.confirmPassword], StringRule],

      [[this.password], PasswordRule],
      [
        [this.password, this.confirmPassword],
        RequiredRule,
        (required: RequiredRule) => required.enabled(() => this.isNewRecord),
      ],
      [
        [this.confirmPassword],
        CompareRule,
        (compare: CompareRule) => compare.compareWith(this.password),
      ],
    ];
  }
}

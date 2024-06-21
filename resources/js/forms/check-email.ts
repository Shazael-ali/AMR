import { translate } from "@/lib/metadata";
import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { CompareRule } from "@/modules/form/rules/compare";
import { EmailRule } from "@/modules/form/rules/email";
import { RequiredRule } from "@/modules/form/rules/required";
import { PasswordRule } from "@/modules/form/rules/password";
import { StringRule } from "@/modules/form/rules/string";

export class Client extends Model {
  get username(): Field {
    return this.field(
      "username",
      translate("Email"),
      this.initData?.username ?? ""
    );
  }

  get rules(): any[] {
    return [
      [[this.username], RequiredRule],
      [[this.username], EmailRule],
    ];
  }
}
